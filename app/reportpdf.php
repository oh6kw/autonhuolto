<?php
declare(strict_types=1);
if(!defined('AUTOHUOLTO')){http_response_code(403);exit;} /* suora avaus selaimella estetty */

/**
 * app/reportpdf.php – huoltosivun ja huoltotilanteen PDF (lataus ja sähköpostin liite).
 * Käyttää app/pdf.php:n PdfDocument-kirjoitinta. Vain funktiot; mitään ei suoriteta latauksessa.
 */

const RPDF_L=15.0;
const RPDF_R=195.0;
const RPDF_BOTTOM=280.0;
const RPDF_BLUE=[31,78,121];
const RPDF_BAND=[221,235,247];
const RPDF_GREY=[95,95,95];
const RPDF_LINE=[210,210,210];
const RPDF_TYPE=['scheduled'=>[198,224,180],'repair'=>[248,203,173],'inspection'=>[255,230,153],'tyres'=>[189,215,238],'other'=>[226,226,226]];

/** Huoltotilanteen yhteenveto: [näytettävät rivit, myöhässä olevat, seuraavaksi tulevat (4), ilman lähtötietoa olevat nimet]. */
function maintenanceSummary(array $maintenance): array {
    $now=[];$next=[];$unknown=[];$rows=[];
    foreach($maintenance as $state){
        if(!$state['enabled'])continue;$st=(string)($state['due']['status']??'');
        if(!$state['last']&&($st==='unknown'||$st==='neutral')){$unknown[]=(string)$state['item']['label'];continue;}
        $rows[]=$state;
        if($st==='due')$now[]=$state;elseif(maintenanceWhen($state)!=='')$next[]=$state;
    }
    usort($next,fn($a,$b)=>maintenanceWhen($a)<=>maintenanceWhen($b));
    return [$rows,$now,array_slice($next,0,4),$unknown];
}
function maintenanceWhen(array $s): string { return (string)(($s['forecast']['date']??'')?:($s['due']['due_date']??'')); }

/** Tiiviin historian "työt ja osat" -teksti yhdelle huollolle. */
function compactWorksText(array $r): string {
    $works=[];
    foreach($r['actions'] as $a)$works[]=(string)$a['label'].((string)$a['action']!=='replaced'&&(string)$a['item_key']!=='inspection'?' ('.mb_strtolower(serviceActionLabel($a),'UTF-8').')':'');
    foreach($r['custom_actions'] as $a)$works[]=(string)$a['description'];
    return implode(', ',$works)?:'—';
}

/** Valokuva PDF:ään: [leveys, korkeus, JPEG-data] tai null. Kuva pienennetään, jotta liite pysyy kohtuullisena. */
function pdfPhotoData(string $rel): ?array {
    $abs=photoAbsolutePath(photoDisplayRelative($rel,'web'));if(!$abs||!is_file($abs))return null;
    $info=@getimagesize($abs);if(!$info)return null;$mime=(string)($info['mime']??'');
    if(extension_loaded('gd')&&function_exists('imagejpeg')){
        $src=null;
        if($mime==='image/jpeg'&&function_exists('imagecreatefromjpeg'))$src=@imagecreatefromjpeg($abs);
        elseif($mime==='image/png'&&function_exists('imagecreatefrompng'))$src=@imagecreatefrompng($abs);
        elseif($mime==='image/webp'&&function_exists('imagecreatefromwebp'))$src=@imagecreatefromwebp($abs);
        if($src){
            $src=imageApplyExifOrientation($src,$abs,$mime);
            $sw=imagesx($src);$sh=imagesy($src);$k=min(1.0,1200/max(1,$sw,$sh));$w=max(1,(int)round($sw*$k));$h=max(1,(int)round($sh*$k));
            $dst=imagecreatetruecolor($w,$h);imagefill($dst,0,0,imagecolorallocate($dst,255,255,255));
            imagecopyresampled($dst,$src,0,0,0,0,$w,$h,$sw,$sh);
            ob_start();imagejpeg($dst,null,76);$data=(string)ob_get_clean();
            imagedestroy($dst);imagedestroy($src);
            return [$w,$h,$data];
        }
    }
    /* Ilman GD:tä vain tavallinen RGB-JPEG voidaan upottaa sellaisenaan. */
    if($mime==='image/jpeg'&&(int)($info['channels']??3)===3)return [(int)$info[0],(int)$info[1],(string)file_get_contents($abs)];
    return null;
}

/** Pieni taittoapu: pitää kirjaa y-kohdasta ja vaihtaa sivua tarvittaessa. */
final class ReportPdf {
    public PdfDocument $pdf;
    public float $y=14.0;
    public function __construct(string $title){ $this->pdf=new PdfDocument($title); }
    public static function lh(float $size): float { return $size*0.45; }
    public function need(float $h,?callable $onNewPage=null): void {
        if($this->y+$h<=RPDF_BOTTOM)return;
        $this->pdf->addPage();$this->y=14.0;if($onNewPage)$onNewPage();
    }
    public function logo(array $app,bool $show,float $maxH=20.0): void {
        $rel=trim((string)($app['logo_path']??''));if(!$show||$rel==='')return;
        $ld=pdfLogoData($rel);if(!$ld)return;
        [$w,$h,$raw]=$ld;$k=min(55.0/$w,$maxH/$h);
        $this->pdf->image($this->pdf->addImage($w,$h,$raw),RPDF_L,$this->y,$w*$k,$h*$k);$this->y+=$h*$k+4;
    }
    /** Väripalkki: otsikko, alarivit [teksti, koko, lihavointi] ja oikean reunan rivit. */
    public function band(string $title,array $sub,array $right=[]): void {
        $rw=0.0;foreach($right as $r)$rw=max($rw,PdfDocument::width($r[0],$r[1],$r[2]));
        $tw=RPDF_R-RPDF_L-10-($rw?$rw+6:0);
        $lines=[];foreach(PdfDocument::wrap($title,19,true,$tw) as $l)$lines[]=[$l,19,true,RPDF_BLUE];
        foreach($sub as [$s,$size,$bold])foreach(PdfDocument::wrap($s,$size,$bold,$tw) as $l)$lines[]=[$l,$size,$bold,$bold?[20,20,20]:RPDF_GREY];
        $h=5.0;foreach($lines as $l)$h+=self::lh($l[1])+0.8;
        $this->need($h);
        $this->pdf->rect(RPDF_L,$this->y,RPDF_R-RPDF_L,$h,RPDF_BAND);$this->pdf->rect(RPDF_L,$this->y,1.8,$h,[46,117,182]);
        $yy=$this->y+3;foreach($lines as [$l,$size,$bold,$c]){$this->pdf->text(RPDF_L+5,$yy,$l,$size,$bold,'l',$c);$yy+=self::lh($size)+0.8;}
        $yy=$this->y+3.5;foreach($right as [$r,$size,$bold]){$this->pdf->text(RPDF_R-4,$yy,$r,$size,$bold,'r');$yy+=self::lh($size)+1.2;}
        $this->y+=$h+4;
    }
    public function heading(string $s): void {
        $this->need(20);$this->y+=2;
        $this->pdf->text(RPDF_L,$this->y,$s,12.5,true,'l',RPDF_BLUE);$this->y+=6.2;
        $this->pdf->line(RPDF_L,$this->y,RPDF_R,$this->y,1.0,[157,195,230]);$this->y+=1.5;
    }
    public function paragraph(string $s,float $size=9.5,array $color=[0,0,0],bool $bold=false): void {
        foreach(PdfDocument::wrap($s,$size,$bold,RPDF_R-RPDF_L) as $l){$this->need(self::lh($size)+1);$this->pdf->text(RPDF_L,$this->y,$l,$size,$bold,'l',$color);$this->y+=self::lh($size)+0.6;}
    }
    /**
     * Taulukkorivi. $cells = [[leveys mm, [[teksti, koko, lihavointi, väri|null, merkin tausta|null], …]], …].
     * Palauttaa rivin korkeuden; $draw=false vain mittaa.
     */
    public function row(array $cells,bool $draw=true,?array $fill=null,?array $accent=null): float {
        $h=0.0;$prepared=[];
        foreach($cells as [$w,$items]){
            $lines=[];$ch=0.0;
            foreach($items as $it){
                [$text,$size,$bold]=$it;$color=$it[3]??[0,0,0];$chip=$it[4]??null;
                if((string)$text==='')continue;
                foreach(PdfDocument::wrap((string)$text,$size,$bold,$w-($chip?6:3)) as $l){$lines[]=[$l,$size,$bold,$color,$chip];$ch+=self::lh($size)+($chip?1.8:0.6);}
            }
            $prepared[]=[$w,$lines];$h=max($h,$ch);
        }
        $h+=2.2;if(!$draw)return $h;
        if($fill)$this->pdf->rect(RPDF_L,$this->y,RPDF_R-RPDF_L,$h,$fill);
        if($accent)$this->pdf->rect(RPDF_L,$this->y,1.4,$h,$accent);
        $x=RPDF_L;
        foreach($prepared as [$w,$lines]){
            $yy=$this->y+1.2;
            foreach($lines as [$l,$size,$bold,$color,$chip]){
                if($chip){$this->pdf->rect($x+1.5,$yy-0.3,PdfDocument::width($l,$size,$bold)+3,self::lh($size)+1.2,$chip);$this->pdf->text($x+3,$yy+0.3,$l,$size,$bold,'l',$color);$yy+=self::lh($size)+1.8;}
                else{$this->pdf->text($x+1.8,$yy,$l,$size,$bold,'l',$color);$yy+=self::lh($size)+0.6;}
            }
            $x+=$w;
        }
        $this->y+=$h;$this->pdf->line(RPDF_L,$this->y,RPDF_R,$this->y,0.3,RPDF_LINE);
        return $h;
    }
    /** Taulukko, jonka otsikkorivi toistuu sivunvaihdossa. */
    public function table(array $widths,array $heads,array $rows): void {
        $head=[];foreach($heads as $i=>$s)$head[]=[$widths[$i],[[$s,8.5,true,RPDF_BLUE]]];
        $drawHead=function() use ($head): void { $this->row($head,true,RPDF_BAND); };
        $first=true;
        foreach($rows as $i=>$r){
            $cells=[];foreach($r['cells'] as $k=>$items)$cells[]=[$widths[$k],$items];
            $h=$this->row($cells,false);
            if($first){$this->need($h+$this->row($head,false));$drawHead();$first=false;}
            else $this->need($h,$drawHead);
            $this->row($cells,true,$i%2?[245,248,252]:null,$r['accent']??null);
        }
        $this->y+=3;
    }
    public function finish(string $appName): string {
        $time=date('d.m.Y H:i');
        $this->pdf->footer=fn(PdfDocument $p,int $n,int $total)=>[
            $p->text(RPDF_L,286,t('print.printed_footer',['time'=>$time,'app'=>$appName,'version'=>APP_VERSION]),7.5,false,'l',RPDF_GREY),
            $p->text(RPDF_R,286,$n.' / '.$total,7.5,false,'r',RPDF_GREY)];
        return $this->pdf->output();
    }
}

function reportPdfAppName(array $app): string { return trim((string)($app['shop_name']??''))?:DEFAULT_APP_NAME; }

/** Huoltosivu PDF:nä: työt, työaika, huomautukset ja kuvat. Hintoja ja omia kustannuksia ei näytetä (kuten sähköpostissakaan). */
function servicePdf(PDO $db,array $app,int $sid,bool $withPhotos=true): string {
    $s=serviceWithDetails($db,$sid);if(!$s)throw new RuntimeException(t('print.err_service_not_found'));
    $type=validServiceType((string)($s['service_type']??'scheduled'));
    $car=trim(($s['reg_plate']?:$s['nickname']).' · '.$s['make'].' '.$s['model'],' ·');
    $r=new ReportPdf($car.' – '.$s['title']);
    $r->logo($app,($app['show_logo_service_print']??'1')==='1');
    $sub=[[$car,11,true]];
    $cust=trim((string)($s['customer_name_snapshot']??''));if($cust!=='')$sub[]=[t('print.customer_owner',['name'=>$cust]),9.5,false];
    if(trim((string)$s['workshop'])!=='')$sub[]=[t('print.workshop_line',['name'=>(string)$s['workshop']]),9.5,false];
    if(!empty($s['mechanic_name_snapshot']))$sub[]=[t('print.mechanic_label').' '.mechanicLabel($s['mechanic_name_snapshot']),9.5,false];
    $r->band((string)$s['title'],$sub,[[fiDate($s['service_date']),12,true],[recordedKm((int)$s['odometer']),10,false],[serviceTypeLabel($type),9,false]]);
    $r->pdf->rect(RPDF_L,$r->y-4,RPDF_R-RPDF_L,1.2,RPDF_TYPE[$type]??RPDF_TYPE['other']);
    $W=[112.0,68.0];
    if($s['actions']){
        $r->heading(t('print.works_done'));
        foreach($s['actions'] as $a){
            $left=[[(string)$a['label'],10,true]];
            if($iv=actionIntervalText($a))$left[]=[$iv,8.5,false,RPDF_GREY];
            if(trim((string)$a['notes'])!=='')$left[]=[trim((string)$a['notes']),8.5,false,RPDF_GREY];
            $right=implode(' · ',array_filter([serviceActionLabel($a),serviceActionQuantityText($a),$a['brand'],$a['supplier_sku'],$a['oem_number'],serviceIntervalNote($a)],fn($v)=>$v!==null&&$v!==''));
            $cells=[[$W[0],$left],[$W[1],[[$right,9.5,false]]]];
            $r->need($r->row($cells,false));$r->row($cells);
        }
    }
    if($s['custom_actions']){
        $r->heading(t('print.works_other'));
        foreach($s['custom_actions'] as $a){
            $left=[[(string)$a['description'],10,true]];if(trim((string)$a['notes'])!=='')$left[]=[trim((string)$a['notes']),8.5,false,RPDF_GREY];
            $cells=[[180.0,$left]];$r->need($r->row($cells,false));$r->row($cells);
        }
    }
    $times=[];
    if((int)($s['actual_work_seconds']??0)>0)$times[]=strip_tags(t('print.actual_time',['time'=>formatDuration((int)$s['actual_work_seconds'])]));
    if((float)($s['labor_hours']??0)>0)$times[]=strip_tags(t('print.billable_time',['hours'=>dec((float)$s['labor_hours'],2)]));
    if($times){$r->heading(t('print.work_time'));foreach($times as $x)$r->paragraph($x);}
    if(trim((string)$s['notes'])!==''){$r->heading(t('print.notes_heading'));$r->paragraph(trim((string)$s['notes']));}
    if($withPhotos&&!empty($s['photos'])){
        $items=[];foreach($s['photos'] as $ph){$d=pdfPhotoData((string)$ph['file_path']);if($d)$items[]=[$d,trim((string)($ph['caption']??''))];}
        $boxW=87.0;$boxH=65.0;$started=false;
        foreach(array_chunk($items,2) as $pair){
            $size=[];$rowH=0.0;
            foreach($pair as [$d,$cap]){
                $k=min($boxW/$d[0],$boxH/$d[1]);$caps=$cap===''?[]:PdfDocument::wrap($cap,8.5,false,$boxW);
                $size[]=[$d[0]*$k,$d[1]*$k,$caps];$rowH=max($rowH,$d[1]*$k+count($caps)*ReportPdf::lh(8.5)+count($caps)*0.6);
            }
            if(!$started){$r->need($rowH+14);$r->heading(t('print.photos_heading'));$r->y+=1;$started=true;}
            else $r->need($rowH+4);
            foreach($pair as $i=>[$d,$cap]){
                [$w,$h,$caps]=$size[$i];$x=RPDF_L+$i*($boxW+6);
                $r->pdf->image($r->pdf->addJpeg($d[0],$d[1],$d[2]),$x,$r->y,$w,$h);
                foreach($caps as $n=>$c)$r->pdf->text($x,$r->y+$h+1+$n*(ReportPdf::lh(8.5)+0.6),$c,8.5,false,'l',RPDF_GREY);
            }
            $r->y+=$rowH+5;
        }
    }
    return $r->finish(reportPdfAppName($app));
}

/** Huoltotilanne PDF:nä; $withHistory lisää loppuun tiiviin huoltohistorian. */
function statusPdf(PDO $db,array $app,int $carId,bool $withHistory=false): string {
    $car=getCar($db,$carId);if(!$car)throw new RuntimeException(t('print.err_car_not_found'));
    $drive=drivingRateEstimate($db,$car);
    [$rows,$now,$next,$unknown]=maintenanceSummary(calculateMaintenanceStatus($db,$car,null,null,null,$drive));
    $r=new ReportPdf(t('print.title_maintenance',['car'=>carName($car)]));
    $r->logo($app,($app['show_logo_car_history']??'1')==='1',14.0);
    $r->band(t('print.maint_heading'),[[trim((string)$car['reg_plate'].' · '.carName($car),' ·'),11,true],
        [t('print.maint_meta',['app'=>reportPdfAppName($app),'version'=>APP_VERSION,'date'=>fiDate(date('Y-m-d')),'km'=>km((int)$car['current_km'])]),9,false]]);

    /* Yhteenvetolaatikot rinnakkain */
    $box=function(array $items,string $title,string $empty) : array {
        $lines=[[$title,10,true,null]];
        foreach($items as [$l,$rt]){
            $rw=$rt===''?0:PdfDocument::width($rt,8.5)+3;
            foreach(PdfDocument::wrap($l,9,true,max(30.0,84-$rw)) as $i=>$ln)$lines[]=[$ln,9,true,$i===0?$rt:''];
        }
        if(!$items)$lines[]=[$empty,9,false,''];
        return $lines;
    };
    $a=$box(array_map(fn($s)=>[(string)$s['item']['label'],(string)($s['due']['remain']??'')],$now),t('print.sum_now',['n'=>count($now)]),t('print.sum_none'));
    $b=$box(array_map(fn($s)=>[(string)$s['item']['label'],t('print.forecast_short',['date'=>fiDate(maintenanceWhen($s))])],$next),t('print.sum_next'),'—');
    $h=max(count($a),count($b))*5.0+4;$r->need($h);
    foreach([[$a,RPDF_L,$now?[252,228,228]:[234,243,227]],[$b,RPDF_L+92,[234,243,227]]] as [$lines,$x,$bg]){
        $r->pdf->rect($x,$r->y,88,$h,$bg);$yy=$r->y+2.2;
        foreach($lines as [$l,$size,$bold,$rt]){$r->pdf->text($x+2.5,$yy,$l,$size,$bold);if($rt)$r->pdf->text($x+85.5,$yy,$rt,8.5,false,'r');$yy+=5.0;}
    }
    $r->y+=$h+4;

    $chipCol=['due'=>[244,182,182],'soon'=>[255,230,153],'ok'=>[198,224,180]];
    $body=[];
    foreach($rows as $state){
        $last=$state['last'];$due=$state['due'];
        $fc=$due['status']!=='due'&&!empty($state['forecast']['date'])?t('print.forecast_short',['date'=>fiDate($state['forecast']['date'])]):'';
        $body[]=['cells'=>[
            [[(string)$state['item']['label'],9,true],[(string)$state['item']['section'],7.5,false,RPDF_GREY]],
            $last?[[fiDate($last['service_date']),8.5,false],[recordedKm((int)$last['odometer']),8.5,false]]:[['—',8.5,false]],
            [[(string)($state['actual']['text']?:'—'),8,false]],
            [[(string)($state['elapsed']['km']?:'—'),8.5,true],[(string)($state['elapsed']['time']?:($last?t('print.time_unknown'):t('print.no_baseline'))),7.5,false,RPDF_GREY],[(string)($state['warning']??''),7.5,false,RPDF_GREY]],
            [[(string)($due['detail']?:'—'),8,false]],
            [[(string)$due['text'],8,true,[20,20,20],$chipCol[$due['status']]??[235,235,235]],[(string)($due['remain']??''),7.5,false,RPDF_GREY],[$fc,8,true]],
        ]];
    }
    $r->table([33,21,24,25,37,40],[t('print.col_item'),t('print.col_last'),t('print.col_actual_interval'),t('print.col_since_last'),t('print.col_next'),t('print.col_status')],$body);
    if($unknown)$r->paragraph(t('print.unknown_items',['n'=>count($unknown)]).' '.implode(', ',$unknown),8.5,RPDF_GREY);
    $r->paragraph(strip_tags(t('print.maint_note')),8,RPDF_GREY);
    if(!empty($drive['available']))$r->paragraph(strip_tags(t('print.drive_estimate',['km'=>number_format((int)$drive['annual_km'],0,',',' '),'sample'=>$drive['sample_text']])),8,RPDF_GREY);

    if($withHistory){
        $st=$db->prepare('SELECT * FROM services WHERE car_id=? ORDER BY service_date DESC,id DESC');$st->execute([$carId]);
        $hist=[];
        foreach($st->fetchAll() as $s){
            $s['actions']=getServiceActions($db,(int)$s['id']);$s['custom_actions']=getCustomActions($db,(int)$s['id']);
            $type=validServiceType((string)($s['service_type']??'scheduled'));$label=serviceTypeLabel($type);
            $ev=[[(string)$s['title'],8.5,true]];if($label!==(string)$s['title'])$ev[]=[$label,7.5,false,RPDF_GREY];
            $hist[]=['accent'=>RPDF_TYPE[$type]??RPDF_TYPE['other'],'cells'=>[[[fiDate($s['service_date']),8.5,true]],[[recordedKm((int)$s['odometer']),8.5,false]],$ev,[[compactWorksText($s),8.5,false]]]];
        }
        if($hist){
            $r->heading(t('print.title_car_history',['car'=>carName($car)]));
            $r->table([23,23,40,94],[t('print.col_date'),t('print.col_km'),t('print.col_event'),t('print.works_and_parts')],$hist);
        }
    }
    return $r->finish(reportPdfAppName($app));
}

/** Liitteen ja latauksen tiedostonimi (vain ASCII). */
function reportPdfFileName(string $kind,string $plate,string $date): string {
    $p=preg_replace('/[^A-Za-z0-9_-]+/','-',$plate)?:'auto';
    return ($kind==='status'?'Huoltotilanne':'Huolto').'_'.$p.'_'.$date.'.pdf';
}
