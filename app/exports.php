<?php
declare(strict_types=1);
if(!defined('AUTOHUOLTO')){http_response_code(403);exit;} /* suora avaus selaimella estetty */

/**
 * app/exports.php – Excel-viennit (.xlsx).
 * Viennin sisältö: yhden auton vienti, kaikkien autojen vienti, varastovienti ja laskuvienti.
 * xlsx-tiedoston rakennus, tyylit ja värit ovat app/xlsx.php:ssä (ei ulkoisia kirjastoja).
 * Vain funktiot. Ladataan index.php:n alussa; viennit käynnistetään app/actions.php:n GET-käsittelystä.
 */

/** Viennin otsikkotiedot: aktiivisen profiilin nimi ja logo (jos JPEG/PNG). */
function exportBranding(PDO $db): array {
    $app=appSettings($db);$name=trim((string)($app['shop_name']??DEFAULT_APP_NAME))?:DEFAULT_APP_NAME;$logo=null;$lp=(string)($app['logo_path']??'');
    if($lp!==''){
        $cands=[$lp];try{$d=ensureLogoDerivatives($lp);foreach(['header','web'] as $k)if(!empty($d[$k]))$cands[]=(string)$d[$k];}catch(Throwable){}
        foreach($cands as $c){$abs=logoAbsolutePath($c);$info=$abs?xlsxLogoInfo($abs):null;if($info){$logo=$info;break;}}
    }
    return ['name'=>$name,'logo'=>$logo,'app'=>$app];
}
function exportOriginLabel(string $o): string { return match($o){'own'=>t('car.origin_own'),'external'=>t('car.origin_external'),'legacy'=>t('car.origin_legacy_undefined'),default=>$o}; }
function exportLevelColor(string $level): string { return $level==='error'?'bad':($level==='warn'?'warn':'info'); }
/** Yhteenveto-välilehden pieni apu: kirjoittaa otsikkopalkin ja palauttaa seuraavan vapaan rivin. */
function xlsxBanner(array &$sheet,int $cols,array $lines,?array $logo=null,float $colWidthChars=28.0): int {
    $r=0;$styles=[['b'=>1,'sz'=>16,'color'=>XLSX_INK],['b'=>1,'sz'=>12,'color'=>XLSX_INK],['sz'=>10,'color'=>XLSX_MUTED]];
    foreach($lines as $i=>$text){$r++;$st=($styles[$i]??$styles[2])+['fill'=>XLSX_BANNER,'v'=>'center'];
        xlsxPut($sheet,$r,1,xlsxCell((string)$text,$st));for($c=2;$c<=$cols;$c++)xlsxPut($sheet,$r,$c,xlsxCell('',['fill'=>XLSX_BANNER]));
        $sheet['merges'][]='A'.$r.':'.xlsxCol($cols-($logo&&$i===0?1:0)).$r;$sheet['heights'][$r]=$i===0?($logo?44:28):($i===1?20:16);}
    if($logo){$px=(int)round($colWidthChars*7+5);$sheet['logo']=$logo+['col'=>$cols-1,'dx'=>max(0,$px-(int)$logo['w']-6)];}
    return $r+1;
}
/** Kaksisarakkeinen selite/arvo-lohko. $pairs: [label,value,kind,colorKey?]. Palauttaa seuraavan rivin. */
function xlsxKv(array &$sheet,int $row,int $col,array $pairs): int {
    foreach($pairs as $p){
        [$label,$val,$kind]=[$p[0],$p[1],$p[2]??'auto'];$ck=$p[3]??null;
        xlsxPut($sheet,$row,$col,xlsxCell((string)$label,['fill'=>XLSX_LABEL,'color'=>XLSX_INK,'border'=>1,'v'=>'top','wrap'=>1]));
        $st=['border'=>1,'v'=>'top','h'=>'left','wrap'=>1,'b'=>1];if($ck&&($cc=xlsxColor((string)$ck))){$st['fill']=$cc[0];$st['color']=$cc[1];}
        if($val===''||$val===null)$val='–';
        xlsxPut($sheet,$row,$col+1,xlsxCell($val,$st,$kind==='auto'?'auto':$kind));$row++;
    }
    return $row;
}
function xlsxSection(array &$sheet,int $row,int $col,int $span,string $text): void {
    $st=['b'=>1,'color'=>XLSX_INK,'fill'=>XLSX_HEAD,'border'=>1,'v'=>'center'];
    for($i=0;$i<$span;$i++)xlsxPut($sheet,$row,$col+$i,xlsxCell($i===0?$text:'',$st));
    if($span>1)$sheet['merges'][]=xlsxCol($col).$row.':'.xlsxCol($col+$span-1).$row;$sheet['heights'][$row]=20;
}
function carExportSheets(PDO $db,int $carId): array {
    $car=getCar($db,$carId); if(!$car)throw new RuntimeException(t('export.err_car_not_found'));
    $brand=exportBranding($db);$exportApp=$brand['app'];$exportAppName=$brand['name'];$exportCustomer=currentCustomerForCar($db,$carId);
    $plate=trim((string)($car['reg_plate']?:$car['nickname']));$carTitle=trim($plate.' · '.trim((string)$car['make'].' '.(string)$car['model']),' ·');
    $sub=$exportAppName.' · '.t('export.created_on',['date'=>date('d.m.Y')]);
    $st=$db->prepare("SELECT * FROM services WHERE car_id=? ORDER BY service_date DESC,id DESC");$st->execute([$carId]);$services=$st->fetchAll();
    $first=$services?end($services):null; if($services)reset($services); $latest=$services[0]??null; $exportServices=array_reverse($services);
    $drive=drivingRateEstimate($db,$car);
    $settings=[];$st=$db->prepare("SELECT * FROM car_item_settings WHERE car_id=?");$st->execute([$carId]);foreach($st->fetchAll() as $r)$settings[$r['item_key']]=$r;$settings=normalizeBeltSettings($settings);
    $events=lastItemEvents($db,$carId);$maintenance=calculateMaintenanceStatus($db,$car,null,$settings,$events,$drive);
    /* --- Huolto-ohjelma --- */
    $program=[[t('export.col_item'),t('export.col_group'),t('export.col_goal'),t('export.col_last'),t('export.col_last_km'),t('export.col_interval_km'),t('export.col_interval_months'),t('export.col_next_km'),t('export.col_next_date'),t('export.col_status'),t('export.col_remaining'),t('export.col_forecast'),t('export.col_first_due'),t('export.col_driven_since'),t('export.col_time_since'),t('export.col_actual_interval'),t('export.col_calc_note')]];
    $programColors=[];$cnt=['due'=>0,'soon'=>0,'ok'=>0];$dueList=[];
    foreach(allItems($db,true) as $it){
        $set=$settings[$it['item_key']]??[];if(isset($set['enabled'])&&(int)$set['enabled']!==1)continue;
        $state=$maintenance[$it['item_key']];$last=$state['last'];$due=$state['due'];$fc=$state['forecast'];$status=(string)($due['status']??'unknown');
        $firstLabel=($fc['first']??'')==='km'?t('export.first_km'):(($fc['first']??'')==='time'?t('export.first_time'):(($fc['first']??'')==='due'?t('export.first_due'):''));
        $program[]=[(string)$it['label'],(string)$it['section'],scheduleTypes()[validScheduleType((string)($set['schedule_type']??'replace'))],$last?fiDate((string)$last['service_date']):'',$last?(int)$last['odometer']:'',(int)($set['interval_km']??0)?:'',(int)($set['interval_months']??0)?:'',(int)($due['due_km']??0)?:'',!empty($due['due_date'])?fiDate($due['due_date']):'',(string)$due['text'],(string)($due['remain']??''),!empty($fc['date'])?fiDate((string)$fc['date']):(string)($fc['text']??''),$firstLabel,$state['elapsed']['km'],$state['elapsed']['time'],$state['actual']['text'],$state['warning']];
        $di=count($program)-2;$programColors[$di]=[9=>'st_'.$status,10=>'st_'.$status];
        if($status==='due'){$cnt['due']++;}elseif($status==='soon'){$cnt['soon']++;}elseif($status==='ok'){$cnt['ok']++;}
        if($status==='due'||$status==='soon')$dueList[]=['label'=>(string)$it['label'],'status'=>$status,'text'=>(string)$due['text'],'when'=>trim((!empty($due['due_km'])?km((int)$due['due_km']):'').(!empty($due['due_date'])?(!empty($due['due_km'])?' / ':'').fiDate($due['due_date']):'')),'remain'=>(string)($due['remain']??'')];
    }
    usort($dueList,fn($a,$b)=>[$a['status']==='due'?0:1,$a['label']]<=>[$b['status']==='due'?0:1,$b['label']]);
    /* --- Historia ja rivit --- */
    $history=[[t('export.col_date'),t('export.col_km'),t('export.col_gap_km'),t('export.col_gap_time'),t('export.col_event_type'),t('export.col_service_name'),t('export.col_works'),t('export.col_workshop'),t('export.col_origin'),t('export.col_customer_snapshot'),t('export.col_mechanic'),t('export.col_actual_time'),t('export.col_billable_hours'),t('export.col_remarks'),t('export.col_own_costs'),t('export.col_photos')]];
    $lines=[[t('export.col_date'),t('export.col_km'),t('export.col_event_type'),t('export.col_service_name'),t('export.col_service_item'),t('export.col_action'),t('export.col_interval_starts'),t('export.col_qty'),t('export.col_unit'),t('export.col_make'),t('export.col_part_number'),t('export.col_oem'),t('export.col_remark'),t('export.col_price_net'),t('export.col_vat_percent'),t('export.col_price_gross'),t('export.col_item_interval')]];
    $histColors=[];$lineColors=[];
    foreach($exportServices as &$svc)$svc['actions']=getServiceActions($db,(int)$svc['id']);unset($svc);
    attachServiceIntervals($db,$exportServices);
    foreach($exportServices as $i=>$svc){
        $actions=$svc['actions'];$custom=getCustomActions($db,(int)$svc['id']);$photos=getServicePhotos($db,(int)$svc['id']);$gap=intervalInfo($svc,$exportServices[$i-1]??null);
        $type=(string)($svc['service_type']??'scheduled');$typeLabel=serviceTypeLabel($type);
        $work=array_map(fn($a)=>(string)$a['label'],$actions);foreach($custom as $a)$work[]=(string)$a['description'];
        $gapKm=''; if(!empty($gap['km']))$gapKm=(int)str_replace([' ','km'],['',''],$gap['km']);
        $history[]=[fiDate($svc['service_date']),(int)$svc['odometer'],$gapKm,$gap['time']??'',$typeLabel,(string)$svc['title'],implode(', ',$work),(string)$svc['workshop'],exportOriginLabel((string)($svc['service_origin']??'')),(string)($svc['customer_name_snapshot']??''),mechanicLabel((string)($svc['mechanic_name_snapshot']??'')),(int)($svc['actual_work_seconds']??0)>0?formatDuration((int)$svc['actual_work_seconds']):'',(float)($svc['labor_hours']??0)>0?(float)$svc['labor_hours']:'',(string)$svc['notes'],$svc['total_cost']!==null&&(float)$svc['total_cost']!==0.0?(float)$svc['total_cost']:'',count($photos)?:''];
        $histColors[count($history)-2]=[4=>'type_'.$type];
        foreach($actions as $a){$pn=$a['price_net']!==null?(float)$a['price_net']:null;$lines[]=[fiDate($svc['service_date']),(int)$svc['odometer'],$typeLabel,(string)$svc['title'],(string)$a['label'],serviceActionLabel($a),in_array(intervalTrackingKey($a),intervalStartKeys($a),true)?t('export.yes'):t('export.no'),$a['quantity']!==null?(float)$a['quantity']:'',(($a['unit']??'')===''?'':unitLabel((string)$a['unit'])),(string)$a['brand'],(string)$a['supplier_sku'],(string)$a['oem_number'],(string)$a['notes'],$pn??'',$pn!==null?(float)($a['vat_rate']??appVatRate($exportApp)):'',$pn!==null?round($pn*(1+(float)($a['vat_rate']??appVatRate($exportApp))/100),2):'',actionIntervalText($a)];$lineColors[count($lines)-2]=[2=>'type_'.$type];}
        foreach($custom as $a){$pn=$a['price_net']!==null?(float)$a['price_net']:null;$lines[]=[fiDate($svc['service_date']),(int)$svc['odometer'],$typeLabel,(string)$svc['title'],t('export.work_other'),actionLabel('done'),t('export.no'),'','','','','',(string)$a['description'].(($a['notes']??'')!==''?' · '.$a['notes']:''),$pn??'',$pn!==null?(float)($a['vat_rate']??appVatRate($exportApp)):'',$pn!==null?round($pn*(1+(float)($a['vat_rate']??appVatRate($exportApp))/100),2):'',actionIntervalText($a)];$lineColors[count($lines)-2]=[2=>'type_'.$type];}
    }
    /* --- Varaosat, kilometrit, tarkistukset --- */
    $exApp=$exportApp;
    $parts=[[t('export.col_item'),t('export.col_name'),t('export.col_make'),t('export.col_part_number'),t('export.col_oem'),t('export.col_compat'),t('export.col_link'),t('export.col_notes'),t('export.col_stock_qty'),t('export.col_unit'),t('export.col_shelf'),t('export.col_reorder'),t('export.col_purchase_net'),t('export.col_purchase_gross',['vat'=>dec(appVatRate($exApp),1)])]];
    $st=$db->prepare("SELECT p.*,ic.label item_label FROM parts p LEFT JOIN item_catalog ic ON ic.item_key=p.item_key WHERE EXISTS (SELECT 1 FROM part_car_compatibility pc WHERE pc.part_id=p.id AND pc.car_id=?) ORDER BY COALESCE(ic.sort_order,99999),p.part_name,p.id");$st->execute([$carId]);
    foreach($st->fetchAll() as $r)$parts[]=[($r['item_label']!==null?itemLabelOf((string)$r['item_key'],(string)$r['item_label']):''),(string)$r['part_name'],(string)$r['brand'],(string)$r['supplier_sku'],(string)$r['oem_number'],partCompatibilityText($db,(int)$r['id']),(string)$r['url'],noteLabel((string)$r['notes']),(float)($r['stock_qty']??0),unitLabel((string)($r['stock_unit']??'')),(string)($r['shelf_location']??''),$r['reorder_level']!==null?(float)$r['reorder_level']:'',...array_map(fn($v)=>$v??'',purchasePriceNetGross($exApp,$r['purchase_price']!==null?(float)$r['purchase_price']:null))];
    $odometer=[[t('export.col_datetime'),t('export.col_km'),t('export.col_source'),t('export.col_event_note'),t('export.col_deviation')]];$odoColors=[];
    foreach(kilometerHistoryEntries($db,$carId,false) as $pt){$src=(string)$pt['source'];$time=($src==='service'||$src==='old')?fiDate((string)$pt['date']):date('d.m.Y H:i',strtotime((string)$pt['datetime']));$odometer[]=[$time,(int)$pt['km']>0?(int)$pt['km']:'',(string)$pt['source_label'],(string)($pt['note']??''),!empty($pt['warning'])?(string)$pt['warning_text']:''];if(!empty($pt['warning']))$odoColors[count($odometer)-2]=[4=>'warn'];}
    $checks=[[t('export.col_level'),t('export.col_title'),t('export.col_remark')]];$checkColors=[];
    foreach(dataCheckIssues($db) as $i){$u=(string)($i['url']??'');if(str_contains($u,'car='.$carId)){$checks[]=[(string)$i['level'],(string)$i['title'],(string)$i['detail']];$checkColors[count($checks)-2]=[0=>exportLevelColor((string)$i['level'])];}}
    /* --- Yhteenveto-välilehti --- */
    $cost=carCostSummary($db,$carId);
    $sum=xlsxSheet(['cols'=>[1=>28,2=>30,3=>28,4=>30],'tab'=>'2E75B6','landscape'=>false,'footer'=>$carTitle]);
    $r=xlsxBanner($sum,4,[$exportAppName,$carTitle,t('export.sheet_summary_sub',['date'=>date('d.m.Y')])],$brand['logo'],30);
    $r++;xlsxSection($sum,$r,1,2,t('export.sec_car'));xlsxSection($sum,$r,3,2,t('export.sec_figures'));$r++;
    $insp=nextInspectionDate($maintenance);$inspKey=null;$inspDays=null;
    if($insp!==''&&validOptionalIsoDate($insp)){$inspDays=dueDaysBetween(date('Y-m-d'),$insp);$inspKey=$inspDays<0?'bad':($inspDays<=dueWindowDays($exportApp)?'warn':'good');}
    $left=[[t('export.col_reg'),(string)$car['reg_plate']],[t('export.col_nickname'),(string)$car['nickname']],[t('export.col_customer'),$exportCustomer?(string)$exportCustomer['name']:''],[t('export.col_customer_number'),$exportCustomer?(string)$exportCustomer['customer_number']:''],
        [t('export.col_make'),(string)$car['make']],[t('export.col_model'),(string)$car['model']],[t('export.col_year'),(string)$car['year']],[t('export.col_first_reg'),!empty($car['first_registration_date'])?fiDate((string)$car['first_registration_date']):'','date'],
        [t('export.col_vin'),(string)$car['vin']],[t('export.col_engine'),(string)$car['engine']],[t('export.col_current_km'),(int)$car['current_km']>0?(int)$car['current_km']:'','km'],
        [t('export.sum_inspection_due'),$insp!==''?fiDate($insp):'','date',$inspKey]];
    $right=[[t('export.col_services_count'),count($services),'int'],[t('export.col_first_service'),$first?fiDate((string)$first['service_date']):'','date'],[t('export.col_latest_service'),$latest?fiDate((string)$latest['service_date']):'','date'],[t('export.col_latest_service_km'),$latest&&(int)$latest['odometer']>0?(int)$latest['odometer']:'','km'],
        [t('export.sum_cost_total'),!empty($cost['available'])?round((float)$cost['total'],2):'','money'],[t('export.sum_cost_12m'),!empty($cost['available'])?round((float)$cost['last12'],2):'','money'],[t('export.sum_cost_year'),!empty($cost['available'])&&$cost['per_year']!==null?round((float)$cost['per_year'],2):'','money'],[t('export.sum_cost_km'),!empty($cost['available'])&&$cost['per_km']!==null?round((float)$cost['per_km'],3):'','permil'],
        [t('export.col_drive_estimate'),$drive['available']?(int)$drive['annual_km']:'','km'],
        [t('export.sum_prog_due'),$cnt['due'],'int',$cnt['due']>0?'st_due':'st_ok'],[t('export.sum_prog_soon'),$cnt['soon'],'int',$cnt['soon']>0?'st_soon':'st_ok'],[t('export.sum_prog_ok'),$cnt['ok'],'int']];
    $r1=xlsxKv($sum,$r,1,$left);$r2=xlsxKv($sum,$r,3,$right);$r=max($r1,$r2)+1;
    /* Nesteet ja hinnat */
    $fl=function($cap,$spec){$p=[];if($cap!==null&&$cap!=='')$p[]=dec((float)$cap,1).' L';if(trim((string)$spec)!=='')$p[]=trim((string)$spec);return implode(' · ',$p);};
    xlsxSection($sum,$r,1,2,t('export.sec_fluids'));xlsxSection($sum,$r,3,2,t('export.sec_prices'));$r++;
    $r1=xlsxKv($sum,$r,1,[[t('export.fluid_engine_oil'),$fl($car['engine_oil_capacity'],$car['engine_oil_spec']??'')],[t('export.fluid_gearbox_oil'),$fl($car['gearbox_oil_capacity'],$car['gearbox_oil_spec']??'')],[t('export.fluid_coolant'),$fl($car['coolant_capacity'],$car['coolant_spec']??'')]]);
    $r2=xlsxKv($sum,$r,3,[[t('export.col_price_mode'),priceInputMode($exportApp)==='gross'?t('export.price_mode_gross'):t('export.price_mode_net')],[t('export.col_vat_percent'),appVatRate($exportApp),'dec'],[t('export.col_drive_sample'),$drive['available']?(string)$drive['sample_text']:t('export.no_history')]]);
    $r=max($r1,$r2)+1;
    /* Ajankohtaiset huollot */
    xlsxSection($sum,$r,1,4,t('export.sec_due'));$r++;
    if(!$dueList){xlsxPut($sum,$r,1,xlsxCell(t('export.due_none'),['fill'=>'C6E0B4','color'=>'375623','b'=>1,'border'=>1]));for($c=2;$c<=4;$c++)xlsxPut($sum,$r,$c,xlsxCell('',['fill'=>'C6E0B4','border'=>1]));$sum['merges'][]='A'.$r.':D'.$r;$r++;}
    else{
        foreach([t('export.col_item'),t('export.col_status'),t('export.sum_due_when'),t('export.col_remaining')] as $ci=>$h)xlsxPut($sum,$r,$ci+1,xlsxCell($h,['b'=>1,'color'=>XLSX_INK,'fill'=>XLSX_LABEL,'border'=>1,'h'=>'center']));$r++;
        foreach($dueList as $d){$cc=xlsxColor('st_'.$d['status']);
            xlsxPut($sum,$r,1,xlsxCell($d['label'],['border'=>1,'wrap'=>1,'v'=>'top']));
            xlsxPut($sum,$r,2,xlsxCell($d['text'],['border'=>1,'fill'=>$cc[0],'color'=>$cc[1],'b'=>1,'h'=>'center','wrap'=>1,'v'=>'top']));
            xlsxPut($sum,$r,3,xlsxCell($d['when'],['border'=>1,'wrap'=>1,'v'=>'top']));xlsxPut($sum,$r,4,xlsxCell($d['remain'],['border'=>1,'wrap'=>1,'v'=>'top']));$r++;}
    }
    $r++;
    if(trim((string)$car['notes'])!==''){xlsxSection($sum,$r,1,4,t('export.col_notes_summary'));$r++;$note=trim((string)$car['notes']);xlsxPut($sum,$r,1,xlsxCell($note,['border'=>1,'wrap'=>1,'v'=>'top']));for($c=2;$c<=4;$c++)xlsxPut($sum,$r,$c,xlsxCell('',['border'=>1]));$sum['merges'][]='A'.$r.':D'.$r;$sum['heights'][$r]=max(18,15*(int)ceil(mb_strlen($note)/110+substr_count($note,"\n")));}
    $tbl=function(array $rows,string $titleKey,array $o)use($carTitle,$sub){return xlsxTable($rows,$o+['title'=>t($titleKey).' – '.$carTitle,'subtitle'=>$sub]);};
    $sheets=[t('export.sheet_summary')=>$sum,
        t('export.sheet_history')=>$tbl($history,'export.sheet_history',['types'=>['date','km','km','text','text','text','text','text','text','text','text','text','dec','text','money','int'],'colors'=>$histColors,'totals'=>[14],'totals_label'=>t('export.inv_total'),'tab'=>'70AD47','widths'=>[5=>26,6=>44,13=>34]]),
        t('export.sheet_lines')=>$tbl($lines,'export.sheet_lines',['types'=>['date','km','text','text','text','text','text','dec','text','text','text','text','text','money','dec','money','text'],'colors'=>$lineColors,'totals'=>[13,15],'totals_label'=>t('export.inv_total'),'tab'=>'70AD47']),
        t('export.sheet_program')=>$tbl($program,'export.sheet_program',['types'=>['text','text','text','date','km','km','int','km','date','text','text','date','text','text','text','text','text'],'colors'=>$programColors,'tab'=>'ED7D31','widths'=>[9=>22,10=>34,15=>26,16=>30]]),
        t('export.sheet_odometer')=>$tbl($odometer,'export.sheet_odometer',['types'=>['datetime','km','text','text','text'],'colors'=>$odoColors,'tab'=>'5B9BD5']),
        t('export.sheet_parts')=>$tbl($parts,'export.sheet_parts',['types'=>['text','text','text','text','text','text','text','text','dec','text','text','dec','money','money'],'tab'=>'A5A5A5'])];
    if(count($checks)>1)$sheets[t('export.sheet_checks')]=$tbl($checks,'export.sheet_checks',['colors'=>$checkColors,'tab'=>'FFC000']);
    return $sheets;
}
function exportCarXlsx(PDO $db,int $carId): never {
    $car=getCar($db,$carId); if(!$car){http_response_code(404);exit(t('export.err_car_not_found'));}
    $base=preg_replace('/[^A-Za-z0-9_-]+/','-',strtoupper((string)($car['reg_plate']?:$car['nickname'])))?:t('export.file_car_fallback',['id'=>$carId]);
    $sheets=carExportSheets($db,$carId); outputXlsx(t('export.file_car_history',['base'=>$base,'car'=>preg_replace('/[^A-Za-z0-9_-]+/','-',trim($car['make'].'_'.$car['model'])),'date'=>date('Y-m-d')]),$sheets,$sheets[t('export.sheet_history')]??[]);
}
function inventoryExportPartRows(PDO $db,string $q='',int $carFilter=0,bool $lowOnly=false,string $sort='car',string $dir='asc'): array {
    $sort=in_array($sort,['car','part','shelf','stock','reorder','price','value'],true)?$sort:'car';$dir=$dir==='desc'?'desc':'asc';
    $rows=inventoryPartRows($db);
    $rows=array_values(array_filter($rows,function(array $r)use($q,$carFilter,$lowOnly):bool{
        if($carFilter>0&&!in_array($carFilter,array_map('intval',array_filter(explode(',',(string)($r['compat_car_ids']??'')))),true))return false;
        if($lowOnly&&($r['reorder_level']===null||(float)$r['stock_qty']>(float)$r['reorder_level']))return false;
        if($q!==''){$hay=implode(' ',[(string)$r['part_name'],(string)$r['brand'],(string)$r['supplier_sku'],(string)$r['oem_number'],(string)$r['shelf_location'],(string)($r['compat_search']??'')]);if(mb_stripos($hay,$q,0,'UTF-8')===false)return false;}
        return true;
    }));
    $value=function(array $r,string $key):mixed{return match($key){'car'=>mb_strtolower((string)($r['compat_labels']??''),'UTF-8'),'part'=>mb_strtolower(trim((string)$r['part_name'].' '.$r['brand'].' '.$r['supplier_sku'].' '.$r['oem_number']),'UTF-8'),'shelf'=>mb_strtolower((string)$r['shelf_location'],'UTF-8'),'stock'=>(float)$r['stock_qty'],'reorder'=>$r['reorder_level']===null?null:(float)$r['reorder_level'],'price'=>$r['purchase_price']===null?null:(float)$r['purchase_price'],'value'=>(float)$r['stock_qty']*(float)($r['purchase_price']??0),default=>''};};
    usort($rows,function(array $a,array $b)use($value,$sort,$dir):int{$av=$value($a,$sort);$bv=$value($b,$sort);if($av===null&&$bv===null)$c=0;elseif($av===null)$c=1;elseif($bv===null)$c=-1;elseif(is_float($av)||is_int($av))$c=$av<=>$bv;else$c=strnatcasecmp((string)$av,(string)$bv);if($c===0)$c=(int)$a['id']<=>(int)$b['id'];return $dir==='desc'?-$c:$c;});
    return $rows;
}
function inventoryExportSheets(PDO $db,array $partRows,?string $title=null,array $filters=[]): array {
    $title??=t('export.inventory_title');$items=itemMap($db);$invApp=appSettings($db);$vatTxt=dec(appVatRate($invApp),1);$parts=[[t('export.col_service_item'),t('export.col_part'),t('export.col_make'),t('export.col_part_number'),t('export.col_oem'),t('export.col_compat'),t('export.col_shelf'),t('export.col_stock'),t('export.col_unit'),t('export.col_reorder'),t('export.col_purchase_net'),t('export.col_purchase_gross',['vat'=>$vatTxt]),t('export.col_stock_value_net'),t('export.col_stock_value_gross',['vat'=>$vatTxt]),t('export.col_status'),t('export.col_product_link'),t('export.col_notes')]];
    $totalValue=0.0;$totalValueGross=0.0;$lowCount=0;$partIds=[];
    foreach($partRows as $r){$pid=(int)$r['id'];$partIds[]=$pid;$qty=(float)($r['stock_qty']??0);[$priceNet,$priceGross]=purchasePriceNetGross($invApp,$r['purchase_price']!==null?(float)$r['purchase_price']:null);$stockValue=$priceNet!==null?round($qty*$priceNet,2):null;$stockValueGross=$priceGross!==null?round($qty*$priceGross,2):null;$low=$r['reorder_level']!==null&&$qty<=(float)$r['reorder_level'];if($stockValue!==null){$totalValue+=$stockValue;$totalValueGross+=$stockValueGross;}if($low)$lowCount++;$parts[]=[(string)($items[(string)$r['item_key']]['label']??$r['item_key']),(string)$r['part_name'],(string)$r['brand'],(string)$r['supplier_sku'],(string)$r['oem_number'],(string)($r['compat_labels']??partCompatibilityText($db,$pid)),(string)$r['shelf_location'],$qty,unitLabel((string)$r['stock_unit']),$r['reorder_level']!==null?(float)$r['reorder_level']:'',$priceNet??'',$priceGross??'',$stockValue??'',$stockValueGross??'',$low?t('export.low_stock'):t('export.status_ok'),(string)$r['url'],noteLabel((string)$r['notes'])];}
    $summary=[[t('export.summary_title'),''],[t('export.col_title'),$title],[t('export.col_created'),date('d.m.Y H:i')],[t('export.col_item_count'),count($partRows)],[t('export.low_stock'),$lowCount],[t('export.col_stock_value_net'),round($totalValue,2)],[t('export.col_stock_value_gross',['vat'=>$vatTxt]),round($totalValueGross,2)]];foreach($filters as $label=>$val){if((string)$val!=='')$summary[]=[$label,(string)$val];}
    $inventoryApp=appSettings($db);if(!empty($inventoryApp['inventory_history_cleared_at'])){$summary[]=[t('export.log_cleared'),date('d.m.Y H:i',strtotime($inventoryApp['inventory_history_cleared_at']))];$summary[]=[t('export.log_cleared_by'),$inventoryApp['inventory_history_cleared_by']??''];}
    $transactions=[[t('export.col_datetime'),t('export.col_part'),t('export.col_make'),t('export.col_part_number'),t('export.col_oem'),t('export.col_compat'),t('export.col_shelf'),t('export.col_change'),t('export.col_unit'),t('export.col_event'),t('export.col_balance_after'),t('export.col_remark')]];
    if($partIds){$marks=implode(',',array_fill(0,count($partIds),'?'));$st=$db->prepare("SELECT t.*,p.part_name,p.brand,p.supplier_sku,p.oem_number,p.stock_unit,p.shelf_location,p.stock_qty current_stock FROM inventory_transactions t JOIN parts p ON p.id=t.part_id WHERE t.part_id IN ($marks) ORDER BY t.created_at ASC,t.id ASC");$st->execute($partIds);$txRows=$st->fetchAll();$sum=[];$current=[];foreach($txRows as $t){$pid=(int)$t['part_id'];$sum[$pid]=($sum[$pid]??0.0)+(float)$t['quantity_change'];$current[$pid]=(float)$t['current_stock'];}$running=[];foreach($sum as $pid=>$delta)$running[$pid]=($current[$pid]??0.0)-$delta;foreach($txRows as $t){$pid=(int)$t['part_id'];$running[$pid]=($running[$pid]??0.0)+(float)$t['quantity_change'];$transactions[]=[date('d.m.Y H:i',strtotime((string)$t['created_at'])),(string)$t['part_name'],(string)$t['brand'],(string)$t['supplier_sku'],(string)$t['oem_number'],partCompatibilityText($db,$pid),(string)$t['shelf_location'],(float)$t['quantity_change'],unitLabel((string)$t['stock_unit']),inventoryEventLabel((string)$t['event_type']),(float)$running[$pid],noteLabel((string)$t['note'])];}}
    $brand=exportBranding($db);$sub=$brand['name'].' · '.t('export.created_on',['date'=>date('d.m.Y')]);
    $sumSheet=xlsxSheet(['cols'=>[1=>34,2=>42],'tab'=>'2E75B6','landscape'=>false]);
    $r=xlsxBanner($sumSheet,2,[$brand['name'],$title,$sub],$brand['logo'],42)+1;
    $kv=[];foreach(array_slice($summary,1) as $i=>$row){$kind=match($i){2,3=>'int',4,5=>'money',default=>'auto'};$ck=($i===3&&(int)$row[1]>0)?'warn':null;$kv[]=[(string)$row[0],$row[1],$kind,$ck];}
    xlsxKv($sumSheet,$r,1,$kv);
    $partColors=[];foreach(array_slice($parts,1) as $di=>$row)$partColors[$di]=[14=>($row[14]===t('export.low_stock'))?'warn':'good'];
    $tbl=fn(array $rows,string $name,array $o)=>xlsxTable($rows,$o+['title'=>$title.' – '.$name,'subtitle'=>$sub]);
    return [t('export.sheet_summary')=>$sumSheet,
        t('export.sheet_parts')=>$tbl($parts,t('export.sheet_parts'),['types'=>['text','text','text','text','text','text','text','dec','text','dec','money','money','money','money','text','text','text'],'colors'=>$partColors,'totals'=>[12,13],'totals_label'=>t('export.inv_total'),'tab'=>'A5A5A5']),
        t('export.sheet_inventory_transactions')=>$tbl($transactions,t('export.sheet_inventory_transactions'),['types'=>['datetime','text','text','text','text','text','text','dec','text','text','dec','text'],'tab'=>'5B9BD5'])];
}
function exportInventoryXlsx(PDO $db): never {
    $q=trim((string)($_GET['q']??''));$carFilter=(int)($_GET['car_id']??0);$lowOnly=(string)($_GET['low']??'')==='1';$sort=(string)($_GET['sort']??'car');$dir=(string)($_GET['dir']??'asc');
    $rows=inventoryExportPartRows($db,$q,$carFilter,$lowOnly,$sort,$dir);$filters=[];if($q!=='')$filters[t('export.filter_search')]=$q;if($carFilter>0){$c=getCar($db,$carFilter);if($c)$filters[t('export.filter_car')]=trim((string)($c['reg_plate']?:$c['nickname']).' · '.trim((string)$c['make'].' '.(string)$c['model']));}if($lowOnly)$filters[t('export.filter_limit')]=t('export.filter_low_only');
    $sheets=inventoryExportSheets($db,$rows,t('export.inventory_title'),$filters);$app=appSettings($db);$name=trim((string)($app['shop_name']??DEFAULT_APP_NAME))?:DEFAULT_APP_NAME;$ascii=@iconv('UTF-8','ASCII//TRANSLIT',$name);$ascii=$ascii!==false?$ascii:$name;$base=trim((string)(preg_replace('/[^A-Za-z0-9_-]+/','-',$ascii)??''),'-_')?:'Autonhuolto';outputXlsx(t('export.file_inventory',['base'=>$base,'date'=>date('Y-m-d')]),$sheets,$sheets[t('export.sheet_parts')]??[]);
}
function exportAllCarsXlsx(PDO $db): never {
    $cars=$db->query("SELECT c.*,cu.name current_customer_name,cu.customer_number current_customer_number FROM cars c LEFT JOIN customers cu ON cu.id=c.current_customer_id ORDER BY COALESCE(NULLIF(cu.name,''),'~'),COALESCE(NULLIF(c.nickname,''),c.reg_plate),c.id")->fetchAll();
    $carRows=[[t('export.col_reg'),t('export.col_nickname'),t('export.col_customer'),t('export.col_customer_number'),t('export.col_make'),t('export.col_model'),t('export.col_year'),t('export.col_first_reg'),t('export.col_vin'),t('export.col_engine'),t('export.col_current_km'),t('export.col_services_count'),t('export.col_latest_service_short')]];
    $sheets=[];$allBrand=exportBranding($db);$allSub=$allBrand['name'].' · '.t('export.created_on',['date'=>date('d.m.Y')]);$carStats=[];
    foreach($cars as $car){
        $cid=(int)$car['id'];
        $st=$db->prepare("SELECT * FROM services WHERE car_id=? ORDER BY service_date DESC,id DESC");$st->execute([$cid]);$servicesDesc=$st->fetchAll();$latest=$servicesDesc[0]??null;
        $services=array_reverse($servicesDesc);
        $cs=carCostSummary($db,$cid);$mt=calculateMaintenanceStatus($db,$car);$nDue=0;$nSoon=0;foreach($mt as $mst){if(empty($mst['enabled']))continue;$sst=(string)($mst['due']['status']??'');if($sst==='due')$nDue++;elseif($sst==='soon')$nSoon++;}
        $carStats[]=['car'=>$car,'count'=>count($servicesDesc),'latest'=>$latest?fiDate((string)$latest['service_date']):'','cost'=>!empty($cs['available'])?round((float)$cs['total'],2):'','cost12'=>!empty($cs['available'])?round((float)$cs['last12'],2):'','due'=>$nDue,'soon'=>$nSoon,'inspection'=>nextInspectionDate($mt)];
        $carRows[]=[(string)$car['reg_plate'],(string)$car['nickname'],(string)($car['current_customer_name']??''),(string)($car['current_customer_number']??''),(string)$car['make'],(string)$car['model'],(string)$car['year'],fiDate((string)($car['first_registration_date']??'')),(string)$car['vin'],(string)$car['engine'],(int)$car['current_km'],count($servicesDesc),$latest?fiDate((string)$latest['service_date']):''];
        $carSheet=[[t('export.col_date'),t('export.col_km'),t('export.col_type'),t('export.col_service_name'),t('export.col_works'),t('export.col_mechanic'),t('export.col_actual_time'),t('export.col_remarks_alt'),t('export.col_costs')]];$carSheetColors=[];
        foreach($services as $svc){
            $acts=getServiceActions($db,(int)$svc['id']);$custom=getCustomActions($db,(int)$svc['id']);$work=array_map(fn($a)=>(string)$a['label'],$acts);foreach($custom as $a)$work[]=(string)$a['description'];
            $carSheet[]=[fiDate((string)$svc['service_date']),(int)$svc['odometer'],serviceTypeLabel((string)$svc['service_type']),(string)$svc['title'],implode(', ',$work),mechanicLabel((string)($svc['mechanic_name_snapshot']??'')),(int)($svc['actual_work_seconds']??0)>0?formatDuration((int)$svc['actual_work_seconds']):'',(string)$svc['notes'],$svc['total_cost']!==null&&(float)$svc['total_cost']!==0.0?(float)$svc['total_cost']:''];$carSheetColors[count($carSheet)-2]=[2=>'type_'.(string)$svc['service_type']];
        }
        $sheetName=trim((string)($car['reg_plate']?:$car['nickname']?:t('export.car_sheet_fallback',['id'=>$cid])));$sheets[$sheetName]=xlsxTable($carSheet,['title'=>$sheetName.' · '.trim((string)$car['make'].' '.(string)$car['model']),'subtitle'=>$allSub,'types'=>['date','km','text','text','text','text','text','text','money'],'colors'=>$carSheetColors,'totals'=>[8],'totals_label'=>t('export.inv_total'),'tab'=>'C9C9C9']);
    }

    // Yhteiset huolto- ja huoltorivivälilehdet ovat aidosti kronologisia kaikkien autojen kesken.
    $allHistory=[[t('export.col_reg'),t('export.col_car'),t('export.col_customer_snapshot'),t('export.col_date'),t('export.col_km'),t('export.col_event_type'),t('export.col_service_name'),t('export.col_works'),t('export.col_workshop'),t('export.col_mechanic'),t('export.col_actual_time'),t('export.col_remarks'),t('export.col_costs')]];
    $allLines=[[t('export.col_reg'),t('export.col_car'),t('export.col_date'),t('export.col_km'),t('export.col_service_item'),t('export.col_action'),t('export.col_qty'),t('export.col_unit'),t('export.col_make'),t('export.col_part_number'),t('export.col_oem'),t('export.col_remark'),t('export.col_item_interval')]];
    $allHistoryColors=[];
    $q=$db->query("SELECT s.*,c.reg_plate,c.nickname,c.make,c.model FROM services s JOIN cars c ON c.id=s.car_id ORDER BY s.service_date ASC,s.id ASC");
    $exportAllServices=$q->fetchAll();foreach($exportAllServices as &$svc)$svc['actions']=getServiceActions($db,(int)$svc['id']);unset($svc);attachServiceIntervals($db,$exportAllServices);
    foreach($exportAllServices as $svc){
        $acts=$svc['actions'];$custom=getCustomActions($db,(int)$svc['id']);$work=array_map(fn($a)=>(string)$a['label'],$acts);foreach($custom as $a)$work[]=(string)$a['description'];
        $auto=trim((string)($svc['nickname']?:$svc['reg_plate']));$mm=trim((string)$svc['make'].' '.(string)$svc['model']);if($mm!=='')$auto=$auto!==''?$auto.' · '.$mm:$mm;
        $allHistory[]=[(string)$svc['reg_plate'],$auto,(string)($svc['customer_name_snapshot']??''),fiDate((string)$svc['service_date']),(int)$svc['odometer'],serviceTypeLabel((string)$svc['service_type']),(string)$svc['title'],implode(', ',$work),(string)$svc['workshop'],mechanicLabel((string)($svc['mechanic_name_snapshot']??'')),(int)($svc['actual_work_seconds']??0)>0?formatDuration((int)$svc['actual_work_seconds']):'',(string)$svc['notes'],$svc['total_cost']!==null?(float)$svc['total_cost']:''];$allHistoryColors[count($allHistory)-2]=[5=>'type_'.(string)$svc['service_type']];
        foreach($acts as $a)$allLines[]=[(string)$svc['reg_plate'],$auto,fiDate((string)$svc['service_date']),(int)$svc['odometer'],(string)$a['label'],actionLabel((string)$a['action']),$a['quantity']!==null?(float)$a['quantity']:'',($a['unit']===''?'':unitLabel((string)$a['unit'])),(string)$a['brand'],(string)$a['supplier_sku'],(string)$a['oem_number'],(string)$a['notes'],actionIntervalText($a)];
    }
    $allOdometer=[[t('export.col_reg'),t('export.col_car'),t('export.col_datetime'),t('export.col_km'),t('export.col_source'),t('export.col_event_note'),t('export.col_deviation')]];$odoRows=[];
    foreach($cars as $oc){$cid=(int)$oc['id'];$auto=trim((string)($oc['nickname']?:$oc['reg_plate']));$mm=trim((string)$oc['make'].' '.(string)$oc['model']);if($mm!=='')$auto=$auto!==''?$auto.' · '.$mm:$mm;foreach(kilometerHistoryEntries($db,$cid,false) as $pt)$odoRows[]=['reg'=>(string)$oc['reg_plate'],'auto'=>$auto,'pt'=>$pt];}
    usort($odoRows,fn($a,$b)=>strcmp((string)$a['pt']['datetime'],(string)$b['pt']['datetime'])?:strcmp((string)$a['reg'],(string)$b['reg']));
    foreach($odoRows as $or){$pt=$or['pt'];$src=(string)$pt['source'];$time=($src==='service'||$src==='old')?fiDate((string)$pt['date']):date('d.m.Y H:i',strtotime((string)$pt['datetime']));$allOdometer[]=[$or['reg'],$or['auto'],$time,(int)$pt['km']>0?(int)$pt['km']:'',(string)$pt['source_label'],(string)($pt['note']??''),!empty($pt['warning'])?(string)$pt['warning_text']:''];}
        $tb=fn(array $rows,string $name,array $o)=>xlsxTable($rows,$o+['title'=>$name,'subtitle'=>$allSub]);
    /* Yhteenveto: tunnusluvut + autokohtainen taulukko */
    $ov=xlsxSheet(['cols'=>[1=>22,2=>26,3=>26,4=>16,5=>14,6=>12,7=>14,8=>14,9=>12,10=>16],'tab'=>'2E75B6','landscape'=>true]);
    $r=xlsxBanner($ov,10,[$allBrand['name'],t('export.sheet_summary').' – '.t('export.sheet_all_cars'),t('export.sheet_summary_sub',['date'=>date('d.m.Y')])],$allBrand['logo'],14);
    $totCost=0.0;$tot12=0.0;$totDue=0;$totSoon=0;$totSvc=0;foreach($carStats as $cst){$totCost+=(float)($cst['cost']?:0);$tot12+=(float)($cst['cost12']?:0);$totDue+=$cst['due'];$totSoon+=$cst['soon'];$totSvc+=$cst['count'];}
    $r++;xlsxSection($ov,$r,1,4,t('export.sec_figures'));$r++;
    $kpiL=xlsxKv($ov,$r,1,[[t('export.sum_cars'),count($cars),'int'],[t('export.col_services_count'),$totSvc,'int']]);
    xlsxKv($ov,$r,3,[[t('export.sum_cost_total'),round($totCost,2),'money'],[t('export.sum_cost_12m'),round($tot12,2),'money']]);
    $r=$kpiL;
    xlsxKv($ov,$r,1,[[t('export.sum_prog_due'),$totDue,'int',$totDue>0?'st_due':'st_ok']]);xlsxKv($ov,$r,3,[[t('export.sum_prog_soon'),$totSoon,'int',$totSoon>0?'st_soon':'st_ok']]);
    $r+=2;xlsxSection($ov,$r,1,10,t('export.sheet_all_cars'));$r++;
    $hdr=[t('export.col_reg'),t('export.col_car'),t('export.col_customer'),t('export.col_current_km'),t('export.col_latest_service_short'),t('export.col_services_count'),t('export.sum_cost_total'),t('export.sum_cost_12m'),t('export.sum_prog_due_short'),t('export.sum_inspection_due')];
    foreach($hdr as $ci=>$h)xlsxPut($ov,$r,$ci+1,xlsxCell($h,['b'=>1,'color'=>XLSX_INK,'fill'=>XLSX_LABEL,'border'=>1,'h'=>'center','v'=>'center','wrap'=>1]));$ov['heights'][$r]=32;$r++;
    foreach($carStats as $ci=>$cst){$c=$cst['car'];$z=($ci%2===1)?['fill'=>XLSX_ZEBRA]:[];$b=['border'=>1,'v'=>'top']+$z;
        $ins=$cst['inspection'];$ik=null;if($ins!==''&&validOptionalIsoDate($ins)){$idd=dueDaysBetween(date('Y-m-d'),$ins);$ik=$idd<0?'bad':($idd<=dueWindowDays($allBrand['app'])?'warn':null);}
        $stDue=$cst['due']>0?'st_due':($cst['soon']>0?'st_soon':'st_ok');$ds=xlsxColor($stDue);
        xlsxPut($ov,$r,1,xlsxCell((string)$c['reg_plate'],$b+['b'=>1]));
        xlsxPut($ov,$r,2,xlsxCell(trim((string)$c['make'].' '.(string)$c['model']),$b+['wrap'=>1]));
        xlsxPut($ov,$r,3,xlsxCell((string)($c['current_customer_name']??''),$b+['wrap'=>1]));
        xlsxPut($ov,$r,4,xlsxCell((int)$c['current_km']>0?(int)$c['current_km']:'',$b+['h'=>'right'],(int)$c['current_km']>0?'km':'auto'));
        xlsxPut($ov,$r,5,xlsxCell($cst['latest'],$b,'date'));
        xlsxPut($ov,$r,6,xlsxCell($cst['count'],$b+['h'=>'right'],'int'));
        xlsxPut($ov,$r,7,xlsxCell($cst['cost'],$b+['h'=>'right'],$cst['cost']===''?'auto':'money'));
        xlsxPut($ov,$r,8,xlsxCell($cst['cost12'],$b+['h'=>'right'],$cst['cost12']===''?'auto':'money'));
        xlsxPut($ov,$r,9,xlsxCell($cst['due'].($cst['soon']>0?' + '.$cst['soon']:''),['border'=>1,'v'=>'top','h'=>'center','b'=>1,'fill'=>$ds[0],'color'=>$ds[1]]));
        $icell=['border'=>1,'v'=>'top','h'=>'center']+$z;if($ik&&($cc=xlsxColor($ik))){$icell['fill']=$cc[0];$icell['color']=$cc[1];$icell['b']=1;}
        xlsxPut($ov,$r,10,xlsxCell($ins!==''?fiDate($ins):'',$icell,'date'));$r++;}
    $ov['footer']=$allBrand['name'];
    $inventoryTyped=inventoryExportSheets($db,inventoryExportPartRows($db),t('export.inventory_title_all'));
    $sheets=[t('export.sheet_summary')=>$ov,
        t('export.sheet_all_cars')=>$tb($carRows,t('export.sheet_all_cars'),['types'=>['text','text','text','text','text','text','text','date','text','text','km','int','date'],'tab'=>'70AD47']),
        t('export.sheet_all_history')=>$tb($allHistory,t('export.sheet_all_history'),['types'=>['text','text','text','date','km','text','text','text','text','text','text','text','money'],'colors'=>$allHistoryColors,'totals'=>[12],'totals_label'=>t('export.inv_total'),'tab'=>'70AD47']),
        t('export.sheet_all_lines')=>$tb($allLines,t('export.sheet_all_lines'),['types'=>['text','text','date','km','text','text','dec','text','text','text','text','text','text'],'tab'=>'70AD47']),
        t('export.sheet_all_odometer')=>$tb($allOdometer,t('export.sheet_all_odometer'),['types'=>['text','text','datetime','km','text','text','text'],'tab'=>'5B9BD5']),
        t('export.sheet_inventory_summary')=>$inventoryTyped[t('export.sheet_summary')],t('export.sheet_parts')=>$inventoryTyped[t('export.sheet_parts')],t('export.sheet_inventory_transactions')=>$inventoryTyped[t('export.sheet_inventory_transactions')]]+$sheets;
    $exportApp=appSettings($db);$exportName=trim((string)($exportApp['shop_name']??DEFAULT_APP_NAME))?:DEFAULT_APP_NAME;
    $ascii=@iconv('UTF-8','ASCII//TRANSLIT',$exportName);$ascii=$ascii!==false?$ascii:$exportName;
    $fileBase=trim((string)(preg_replace('/[^A-Za-z0-9_-]+/','-',$ascii)??''),'-_')?:'Autonhuolto';
    outputXlsx(t('export.file_all_cars',['base'=>$fileBase,'date'=>date('Y-m-d')]),$sheets,$allHistory);
}

/** Laskujen vienti Exceliin (kirjanpitoa varten): välilehdet Laskut ja Laskurivit. Suodattimet samat kuin laskulistassa (q, status, list_year). */
function exportInvoicesXlsx(PDO $db): never {
    $q=trim((string)($_GET['q']??''));$status=vocabMatch('invstatus',(string)($_GET['status']??''))??'';$year=preg_match('/^\d{4}$/',(string)($_GET['list_year']??''))?(string)$_GET['list_year']:'';
    $where=['1=1'];$params=[];
    if($status!==''){$where[]='i.status=?';$params[]=$status;}
    if($year!==''){$where[]='substr(i.issue_date,1,4)=?';$params[]=$year;}
    if($q!==''){$where[]='(i.invoice_number LIKE ? OR i.customer_name LIKE ? OR c.reg_plate LIKE ? OR c.nickname LIKE ? OR c.make LIKE ? OR c.model LIKE ?)';$like='%'.$q.'%';array_push($params,$like,$like,$like,$like,$like,$like);}
    $st=$db->prepare("SELECT i.*,s.title,s.service_date,c.reg_plate,c.nickname,c.make,c.model,COALESCE((SELECT SUM(il.qty*il.unit_price_net) FROM invoice_lines il WHERE il.invoice_id=i.id),0) net_total,COALESCE((SELECT SUM(il.qty*il.unit_price_net*il.vat_rate/100.0) FROM invoice_lines il WHERE il.invoice_id=i.id),0) vat_total FROM invoices i JOIN services s ON s.id=i.service_id JOIN cars c ON c.id=s.car_id WHERE ".implode(' AND ',$where)." ORDER BY i.issue_date,i.id");
    $st->execute($params);$rows=$st->fetchAll();
    $dt=fn(string $v)=>$v===''?'':date('d.m.Y H:i',strtotime($v));
    $inv=[[t('export.inv_number'),t('export.inv_issue'),t('export.inv_due'),t('export.inv_status'),t('export.inv_customer'),t('export.inv_customer_bid'),t('export.inv_customer_email'),t('export.inv_car'),t('export.inv_work'),t('export.inv_net'),t('export.inv_vat'),t('export.inv_gross'),t('export.inv_reference'),t('export.inv_sent'),t('export.inv_paid'),t('export.inv_credited'),t('export.inv_note')]];
    $lines=[[t('export.inv_number'),t('export.inv_issue'),t('export.inv_customer'),t('export.line_desc'),t('export.line_qty'),t('export.line_unit'),t('export.line_price'),t('export.line_vat_pct'),t('export.line_net'),t('export.line_vat'),t('export.line_gross')]];
    $lst=$db->prepare('SELECT * FROM invoice_lines WHERE invoice_id=? ORDER BY sort_order,id');
    $sumNet=$sumVat=0.0;$invColors=[];
    foreach($rows as $r){
        $net=round((float)$r['net_total'],2);$vat=round((float)$r['vat_total'],2);$sumNet+=$net;$sumVat+=$vat;
        $inv[]=[(string)$r['invoice_number'],fiDate((string)$r['issue_date']),fiDate((string)$r['due_date']),invoiceStatusLabel((string)$r['status']),(string)$r['customer_name'],(string)$r['customer_business_id'],(string)$r['customer_email'],trim(($r['reg_plate']?:$r['nickname']).' '.$r['make'].' '.$r['model']),(string)$r['title'],$net,$vat,round($net+$vat,2),(string)$r['reference'],$dt((string)$r['sent_at']),$dt((string)$r['paid_at']),$dt((string)$r['credited_at']),(string)$r['note']];
        $invColors[count($inv)-2]=[3=>match((string)$r['status']){'paid'=>'good','sent'=>'info','credited'=>'warn',default=>'st_neutral'}];
        $lst->execute([(int)$r['id']]);
        foreach($lst->fetchAll() as $l){$ln=(float)$l['qty']*(float)$l['unit_price_net'];$lv=$ln*(float)$l['vat_rate']/100;$lines[]=[(string)$r['invoice_number'],fiDate((string)$r['issue_date']),(string)$r['customer_name'],(string)$l['description'],(float)$l['qty'],unitLabel((string)$l['unit']),(float)$l['unit_price_net'],(float)$l['vat_rate'],round($ln,2),round($lv,2),round($ln+$lv,2)];}
    }
    $app=appSettings($db);$name=trim((string)($app['shop_name']??DEFAULT_APP_NAME))?:DEFAULT_APP_NAME;$ascii=@iconv('UTF-8','ASCII//TRANSLIT',$name);$ascii=$ascii!==false?$ascii:$name;
    $base=trim((string)(preg_replace('/[^A-Za-z0-9_-]+/','-',$ascii)??''),'-_')?:'Autonhuolto';
    $ib=exportBranding($db);$isub=$ib['name'].' · '.t('export.created_on',['date'=>date('d.m.Y')]);
    $ti=fn(array $rows,string $name,array $o)=>xlsxTable($rows,$o+['title'=>$name,'subtitle'=>$isub,'logo'=>null,'tab'=>'ED7D31']);
    $invSheet=$ti($inv,t('export.sheet_invoices'),['types'=>['text','date','date','text','text','text','text','text','text','money','money','money','text','datetime','datetime','datetime','text'],'colors'=>$invColors,'totals'=>[9,10,11],'totals_label'=>t('export.inv_total')]);
    $lineSheet=$ti($lines,t('export.sheet_invoice_lines'),['types'=>['text','date','text','text','dec','text','money','dec','money','money','money'],'totals'=>[8,9,10],'totals_label'=>t('export.inv_total')]);
    outputXlsx(t('export.file_invoices',['base'=>$base,'year'=>$year!==''?$year:t('export.all_years'),'date'=>date('Y-m-d')]),[t('export.sheet_invoices')=>$invSheet,t('export.sheet_invoice_lines')=>$lineSheet],$inv);
}
