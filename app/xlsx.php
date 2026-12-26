<?php
declare(strict_types=1);
if(!defined('AUTOHUOLTO')){http_response_code(403);exit;} /* suora avaus selaimella estetty */

/**
 * app/xlsx.php – xlsx-tiedoston rakennus ilman ulkoisia kirjastoja (ZipArchive + oma XML).
 *
 * Tyylit (vaaleat toimistovärit), oikeat päivämäärä- ja lukusolut, sarakeleveydet, jäädytetty otsikkorivi, suodatin,
 * summarivi, tulostusasetukset (vaaka, sovita leveyteen, otsikkorivi toistuu) ja valinnainen logo.
 * Sivun rakenne: xlsxTable() muuntaa otsikkorivillisen taulukon arkiksi, xlsxCell()/xlsxSheet() rakentavat vapaamman asettelun
 * (Yhteenveto-välilehti), outputXlsx() kirjoittaa työkirjan ja lähettää sen selaimelle.
 */

/* ------------------------------ Värit ja tyylit ------------------------------ */
const XLSX_INK    = '1F3864'; /* tumma sininen teksti */
const XLSX_BANNER = 'DDEBF7'; /* otsikkopalkki */
const XLSX_HEAD   = 'BDD7EE'; /* taulukon otsikkorivi */
const XLSX_ZEBRA  = 'F6F9FD'; /* joka toinen rivi */
const XLSX_LINE   = 'D0D7E2'; /* ohuet viivat */
const XLSX_LABEL  = 'EEF3F9'; /* selitesolut */
const XLSX_MUTED  = '5F6B7A';
/** Tilavärit: [täyttö, teksti]. Kaikki vaaleita, tekstit tummia luettavuuden vuoksi. */
function xlsxColor(string $key): ?array {
    static $c=[
        'type_scheduled'=>['E2EFDA','375623'],'type_repair'=>['FCE4D6','843C0C'],'type_inspection'=>['FFF2CC','7F6000'],
        'type_tyres'=>['DDEBF7','1F4E79'],'type_other'=>['EDEDED','404040'],
        'st_due'=>['F8CBAD','9C0006'],'st_soon'=>['FFE699','7F6000'],'st_ok'=>['C6E0B4','375623'],'st_neutral'=>['EDEDED','404040'],'st_unknown'=>['EDEDED','404040'],
        'warn'=>['FFE699','7F6000'],'bad'=>['F8CBAD','9C0006'],'good'=>['C6E0B4','375623'],'info'=>['DDEBF7','1F4E79'],
    ];
    return $c[$key]??null;
}
/** Tyylirekisteri: yksi pyyntö = yksi työkirja (outputXlsx päättää pyynnön), joten staattinen tila riittää. */
function xlsxReg(?string $op=null,mixed $arg=null): mixed {
    static $fonts=[],$fills=[],$borders=[],$fmts=[],$xfs=[],$init=false;
    if(!$init){$init=true;$fonts=[['sz'=>11,'color'=>'000000']];$borders=[[]];xlsxReg('style',[]);} /* xf 0 = oletustyyli */
    if($op==='style'){
        $s=(array)$arg;$font=['sz'=>(int)($s['sz']??11),'color'=>(string)($s['color']??'000000')];if(!empty($s['b']))$font['b']=1;if(!empty($s['i']))$font['i']=1;
        $fi=array_search($font,$fonts,true);if($fi===false){$fonts[]=$font;$fi=count($fonts)-1;}
        $fl=0;if(!empty($s['fill'])){$fa=array_search((string)$s['fill'],$fills,true);if($fa===false){$fills[]=(string)$s['fill'];$fa=count($fills)-1;}$fl=$fa+2;}
        $bd=0;if(!empty($s['border'])){$b=['color'=>XLSX_LINE];$ba=array_search($b,$borders,true);if($ba===false){$borders[]=$b;$ba=count($borders)-1;}$bd=$ba;}
        if(!empty($s['bborder'])){$b=['bottom'=>(string)$s['bborder']];$ba=array_search($b,$borders,true);if($ba===false){$borders[]=$b;$ba=count($borders)-1;}$bd=$ba;}
        $nf=0;if(!empty($s['fmt'])){$fa=array_search((string)$s['fmt'],$fmts,true);if($fa===false){$fmts[]=(string)$s['fmt'];$fa=count($fmts)-1;}$nf=164+$fa;}
        $xf=['f'=>$fi,'fl'=>$fl,'b'=>$bd,'n'=>$nf,'h'=>(string)($s['h']??''),'v'=>(string)($s['v']??''),'w'=>!empty($s['wrap'])?1:0,'ind'=>(int)($s['indent']??0)];
        $xa=array_search($xf,$xfs,true);if($xa===false){$xfs[]=$xf;$xa=count($xfs)-1;}return $xa;
    }
    if($op==='xml'){
        $o='<?xml version="1.0" encoding="UTF-8" standalone="yes"?><styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">';
        if($fmts){$o.='<numFmts count="'.count($fmts).'">';foreach($fmts as $i=>$f)$o.='<numFmt numFmtId="'.(164+$i).'" formatCode="'.xlsxXml($f).'"/>';$o.='</numFmts>';}
        $o.='<fonts count="'.count($fonts).'">';foreach($fonts as $f)$o.='<font>'.(!empty($f['b'])?'<b/>':'').(!empty($f['i'])?'<i/>':'').'<sz val="'.$f['sz'].'"/><color rgb="FF'.$f['color'].'"/><name val="Calibri"/><family val="2"/></font>';$o.='</fonts>';
        $o.='<fills count="'.(count($fills)+2).'"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill>';foreach($fills as $f)$o.='<fill><patternFill patternType="solid"><fgColor rgb="FF'.$f.'"/><bgColor indexed="64"/></patternFill></fill>';$o.='</fills>';
        $o.='<borders count="'.count($borders).'">';foreach($borders as $b){
            if(!$b){$o.='<border><left/><right/><top/><bottom/><diagonal/></border>';continue;}
            if(isset($b['bottom'])){$o.='<border><left/><right/><top/><bottom style="medium"><color rgb="FF'.$b['bottom'].'"/></bottom><diagonal/></border>';continue;}
            $c='<color rgb="FF'.$b['color'].'"/>';$o.='<border><left style="thin">'.$c.'</left><right style="thin">'.$c.'</right><top style="thin">'.$c.'</top><bottom style="thin">'.$c.'</bottom><diagonal/></border>';
        }$o.='</borders>';
        $o.='<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="'.count($xfs).'">';
        foreach($xfs as $x){
            $al='';if($x['h']!==''||$x['v']!==''||$x['w']||$x['ind'])$al='<alignment'.($x['h']!==''?' horizontal="'.$x['h'].'"':'').($x['v']!==''?' vertical="'.$x['v'].'"':'').($x['w']?' wrapText="1"':'').($x['ind']?' indent="'.$x['ind'].'"':'').'/>';
            $o.='<xf numFmtId="'.$x['n'].'" fontId="'.$x['f'].'" fillId="'.$x['fl'].'" borderId="'.$x['b'].'" xfId="0"'.($x['n']?' applyNumberFormat="1"':'').' applyFont="1"'.($x['fl']?' applyFill="1"':'').($x['b']?' applyBorder="1"':'').($al!==''?' applyAlignment="1">'.$al.'</xf>':'/>');
        }
        return $o.'</cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>';
    }
    return null;
}
function xlsxStyle(array $spec): int { return (int)xlsxReg('style',$spec); }
function xlsxFmt(string $kind): string {
    return match($kind){'date'=>'dd\\.mm\\.yyyy','datetime'=>'dd\\.mm\\.yyyy\\ hh:mm','money'=>'#,##0.00\\ "'.(defined('CURRENCY')?CURRENCY:'€').'"','int'=>'#,##0','km'=>'#,##0','permil'=>'#,##0.00',default=>''};
}

/* ------------------------------ Apufunktiot ------------------------------ */
function xlsxXml(string $v): string { $v=preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u','',$v)??''; return htmlspecialchars($v,ENT_XML1|ENT_QUOTES,'UTF-8'); }
function xlsxCol(int $n): string { $s=''; while($n>0){$n--; $s=chr(65+($n%26)).$s; $n=intdiv($n,26);} return $s; }
function xlsxSafeSheetName(string $name,array $used=[]): string {
    $name=preg_replace('/[\\\\\\/\\?\\*\\[\\]\\:]+/u',' ',$name)??t('export.sheet_default'); $name=trim(preg_replace('/\\s+/u',' ',$name)??t('export.sheet_default')); if($name==='')$name=t('export.sheet_default');
    $base=mb_substr($name,0,31,'UTF-8'); $try=$base; $i=2;
    while(in_array(mb_strtolower($try,'UTF-8'),array_map(fn($x)=>mb_strtolower($x,'UTF-8'),$used),true)){ $suffix=' '.$i++; $try=mb_substr($base,0,max(1,31-mb_strlen($suffix,'UTF-8')),'UTF-8').$suffix; }
    return $try;
}
/** "21.12.2026" tai "21.12.2026 08:15" → Excel-sarjanumero. Palauttaa [sarjanumero, onkoKellonaika] tai null. */
function xlsxParseDate(string $s): ?array {
    if(!preg_match('/^(\d{1,2})\.(\d{1,2})\.(\d{4})(?:\s+(\d{1,2}):(\d{2}))?$/',trim($s),$m))return null;
    if(!checkdate((int)$m[2],(int)$m[1],(int)$m[3]))return null;
    $days=(int)floor(gmmktime(0,0,0,(int)$m[2],(int)$m[1],(int)$m[3])/86400)+25569;$hasTime=isset($m[4]);
    return [$days+($hasTime?((int)$m[4]*60+(int)$m[5])/1440:0),$hasTime];
}
function xlsxIsoSerial(string $iso): ?float { $p=xlsxParseDate(preg_match('/^(\d{4})-(\d{2})-(\d{2})/',$iso,$m)?($m[3].'.'.$m[2].'.'.$m[1]):''); return $p?$p[0]:null; }

/**
 * Solu: ['v'=>arvo,'k'=>tyyppi (s|n|d|f),'s'=>tyylinumero,'f'=>kaava (k=f)]. Käytä xlsxCell().
 */
function xlsxCell(mixed $v,array $style=[],string $kind='auto'): array {
    if($kind==='auto'){$kind=(is_int($v)||is_float($v))?'n':'s';}
    $raw=$v;
    if($kind==='date'){$p=is_string($v)?xlsxParseDate($v):null;if($p===null)$kind='s';else{$v=$p[0];$kind='n';$style['fmt']=xlsxFmt($p[1]?'datetime':'date');$style+=['h'=>'left'];}}
    elseif($kind==='money'||$kind==='int'||$kind==='km'){if(!is_int($v)&&!is_float($v))$kind='s';else{$style['fmt']=xlsxFmt($kind);$kind='n';}}
    elseif($kind==='dec'){if(!is_int($v)&&!is_float($v))$kind='s';else$kind='n';}
    return ['v'=>$v,'k'=>$kind,'s'=>xlsxStyle($style),'raw'=>$raw];
}

/** Tyhjä arkki vapaata asettelua varten. */
function xlsxSheet(array $o=[]): array {
    return $o+['cells'=>[],'cols'=>[],'merges'=>[],'heights'=>[],'freeze'=>0,'filter'=>'','landscape'=>true,'titles'=>'','tab'=>'','logo'=>null,'footer'=>''];
}
function xlsxPut(array &$sheet,int $row,int $col,array $cell): void { $sheet['cells'][$row][$col]=$cell; }

/**
 * Otsikkorivillinen taulukko → arkki. $rows[0] on otsikkorivi.
 * $o: title, subtitle, types[] (text|date|datetime|km|int|dec|money|auto), colors[dataRowIdx][colIdx]=värin avain, totals[] (sarakeindeksit),
 *     totals_label, tab (välilehden väri), logo
 */
function xlsxTable(array $rows,array $o=[]): array {
    $head=array_values($rows[0]??[]);$data=array_slice($rows,1);$n=max(1,count($head));foreach($data as $r)$n=max($n,count($r));
    $types=(array)($o['types']??[]);
    /* Tyyppien päättely, jos sarakkeelle ei annettu tyyppiä. */
    for($c=0;$c<$n;$c++){
        if(isset($types[$c])&&$types[$c]!=='auto')continue;
        $seen=0;$allDate=true;$allTime=true;$allInt=true;$allNum=true;
        foreach($data as $r){$v=array_values($r)[$c]??'';if($v===''||$v===null)continue;$seen++;
            $p=is_string($v)?xlsxParseDate($v):null;if($p===null){$allDate=false;$allTime=false;}elseif(!$p[1])$allTime=false;
            if(!is_int($v)&&!is_float($v)){$allInt=false;$allNum=false;}elseif(!is_int($v))$allInt=false;}
        $types[$c]=$seen===0?'text':($allDate?'date':($allNum?($allInt?'int':'dec'):'text'));
    }
    $sheet=xlsxSheet(['landscape'=>true,'tab'=>(string)($o['tab']??'5B9BD5'),'logo'=>$o['logo']??null]);
    $title=(string)($o['title']??'');$sub=(string)($o['subtitle']??'');$hr=0; /* otsikkorivin numero */
    $banner=['b'=>1,'sz'=>15,'color'=>XLSX_INK,'fill'=>XLSX_BANNER,'v'=>'center'];
    if($title!==''){$hr++;xlsxPut($sheet,$hr,1,xlsxCell($title,$banner));for($c=2;$c<=$n;$c++)xlsxPut($sheet,$hr,$c,xlsxCell('',['fill'=>XLSX_BANNER]));$sheet['merges'][]='A'.$hr.':'.xlsxCol($n).$hr;$sheet['heights'][$hr]=!empty($o['logo'])?42:26;}
    if($sub!==''){$hr++;xlsxPut($sheet,$hr,1,xlsxCell($sub,['sz'=>10,'color'=>XLSX_MUTED,'fill'=>XLSX_BANNER,'v'=>'center']));for($c=2;$c<=$n;$c++)xlsxPut($sheet,$hr,$c,xlsxCell('',['fill'=>XLSX_BANNER]));$sheet['merges'][]='A'.$hr.':'.xlsxCol($n).$hr;$sheet['heights'][$hr]=17;}
    $hr++;$headRow=$hr;
    $hs=['b'=>1,'color'=>XLSX_INK,'fill'=>XLSX_HEAD,'wrap'=>1,'h'=>'center','v'=>'center','border'=>1];
    for($c=0;$c<$n;$c++)xlsxPut($sheet,$headRow,$c+1,xlsxCell((string)($head[$c]??''),$hs));
    $sheet['heights'][$headRow]=34;
    $widths=[];for($c=0;$c<$n;$c++){$hl=mb_strlen((string)($head[$c]??''));$widths[$c]=min(18,max(6,$hl))+2;}
    $colors=(array)($o['colors']??[]);$sums=[];$first=$headRow+1;$rn=$headRow;
    foreach($data as $di=>$r){
        $rn++;$r=array_values($r);$zebra=($di%2===1);
        for($c=0;$c<$n;$c++){
            $v=$r[$c]??'';$t=(string)($types[$c]??'text');
            $st=['border'=>1,'v'=>'top'];if($zebra)$st['fill']=XLSX_ZEBRA;
            $ck=$colors[$di][$c]??null;if($ck!==null&&($cc=xlsxColor((string)$ck))){$st['fill']=$cc[0];$st['color']=$cc[1];$st['b']=1;$st['h']='center';$st['wrap']=1;}
            if($v===''||$v===null){xlsxPut($sheet,$rn,$c+1,xlsxCell('',$st));continue;}
            $len=0;
            if($t==='date'||$t==='datetime'){$cell=xlsxCell((string)$v,$st,'date');$len=$cell['k']==='n'?(str_contains((string)($v),':')?16:12):mb_strlen((string)$v);if($cell['k']==='s'){$cell=xlsxCell((string)$v,$st+['wrap'=>1]);}}
            elseif(in_array($t,['money','int','km'],true)&&(is_int($v)||is_float($v))){$st['h']='right';$cell=xlsxCell($v,$st,$t);$len=$t==='money'?13:max(8,strlen((string)(int)$v)+3);if(in_array($c,(array)($o['totals']??[]),true))$sums[$c]=($sums[$c]??0)+(float)$v;}
            elseif($t==='dec'&&(is_int($v)||is_float($v))){$st['h']='right';$cell=xlsxCell($v,$st,'dec');$len=strlen((string)$v)+2;if(in_array($c,(array)($o['totals']??[]),true))$sums[$c]=($sums[$c]??0)+(float)$v;}
            else{$s=(string)$v;$len=mb_strlen($s);$st['wrap']=1;$cell=xlsxCell($s,$st);}
            xlsxPut($sheet,$rn,$c+1,$cell);
            $widths[$c]=max($widths[$c],min(48,$len+2));
        }
    }
    $last=$rn;
    /* Sarakeleveydet: tyyppikohtaiset vähimmäisleveydet. */
    foreach($widths as $c=>$w){$t=(string)($types[$c]??'text');$min=match($t){'date'=>12,'datetime'=>16,'money'=>13,'km','int'=>10,'dec'=>9,default=>9};$sheet['cols'][$c+1]=max($min,min(50,$w));}
    if(!empty($o['widths']))foreach((array)$o['widths'] as $c=>$w)$sheet['cols'][$c+1]=(float)$w;
    if($data){$sheet['filter']='A'.$headRow.':'.xlsxCol($n).$last;}
    /* Summarivi: oikea SUM-kaava + välimuistiarvo. */
    if(!empty($o['totals'])&&$data){
        $tr=$last+1;$ts=['b'=>1,'color'=>XLSX_INK,'fill'=>XLSX_HEAD,'border'=>1];
        for($c=0;$c<$n;$c++)xlsxPut($sheet,$tr,$c+1,xlsxCell('',$ts));
        xlsxPut($sheet,$tr,1,xlsxCell((string)($o['totals_label']??''),$ts));
        foreach((array)$o['totals'] as $c){$t=(string)($types[$c]??'money');$cell=xlsxCell(round((float)($sums[$c]??0),2),$ts+['h'=>'right'],in_array($t,['money','int','km'],true)?$t:'dec');$cell['k']='f';$cell['f']='SUM('.xlsxCol($c+1).$first.':'.xlsxCol($c+1).$last.')';xlsxPut($sheet,$tr,$c+1,$cell);}
    }
    $sheet['freeze']=$headRow;$sheet['titles']=$headRow.':'.$headRow;
    return $sheet;
}

/* ------------------------------ Arkin XML ------------------------------ */
function xlsxSheetXml(array $sh,string $sheetTitle,?int $logoRid=null): string {
    $maxC=1;$maxR=1;foreach($sh['cells'] as $r=>$cols){$maxR=max($maxR,$r);foreach($cols as $c=>$_)$maxC=max($maxC,$c);}
    $out='<?xml version="1.0" encoding="UTF-8" standalone="yes"?><worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">';
    $out.='<sheetPr>'.($sh['tab']!==''?'<tabColor rgb="FF'.$sh['tab'].'"/>':'').'<pageSetUpPr fitToPage="1"/></sheetPr><dimension ref="A1:'.xlsxCol($maxC).$maxR.'"/>';
    $out.='<sheetViews><sheetView workbookViewId="0" showGridLines="0">';
    if((int)$sh['freeze']>0){$fr=(int)$sh['freeze'];$out.='<pane ySplit="'.$fr.'" topLeftCell="A'.($fr+1).'" activePane="bottomLeft" state="frozen"/><selection pane="bottomLeft" activeCell="A'.($fr+1).'" sqref="A'.($fr+1).'"/>';}
    $out.='</sheetView></sheetViews><sheetFormatPr defaultRowHeight="15"/>';
    if($sh['cols']){$out.='<cols>';ksort($sh['cols']);foreach($sh['cols'] as $c=>$w)$out.='<col min="'.$c.'" max="'.$c.'" width="'.round((float)$w,2).'" customWidth="1"/>';$out.='</cols>';}
    $out.='<sheetData>';ksort($sh['cells']);
    foreach($sh['cells'] as $r=>$cols){
        ksort($cols);$h=$sh['heights'][$r]??null;
        $out.='<row r="'.$r.'"'.($h!==null?' ht="'.$h.'" customHeight="1"':'').'>';
        foreach($cols as $c=>$cell){
            $ref=xlsxCol($c).$r;$s=(int)$cell['s'];$k=$cell['k'];$v=$cell['v'];
            if($k==='n')$out.='<c r="'.$ref.'" s="'.$s.'"><v>'.xlsxXml((string)(is_float($v)?rtrim(rtrim(sprintf('%.10F',$v),'0'),'.'):$v)).'</v></c>';
            elseif($k==='f')$out.='<c r="'.$ref.'" s="'.$s.'"><f>'.xlsxXml((string)$cell['f']).'</f><v>'.xlsxXml((string)$v).'</v></c>';
            elseif($v===''||$v===null)$out.='<c r="'.$ref.'" s="'.$s.'"/>';
            else $out.='<c r="'.$ref.'" s="'.$s.'" t="inlineStr"><is><t xml:space="preserve">'.xlsxXml((string)$v).'</t></is></c>';
        }
        $out.='</row>';
    }
    $out.='</sheetData>';
    if($sh['filter']!=='')$out.='<autoFilter ref="'.$sh['filter'].'"/>';
    if($sh['merges']){$out.='<mergeCells count="'.count($sh['merges']).'">';foreach($sh['merges'] as $m)$out.='<mergeCell ref="'.$m.'"/>';$out.='</mergeCells>';}
    $out.='<printOptions horizontalCentered="1"/><pageMargins left="0.4" right="0.4" top="0.7" bottom="0.7" header="0.3" footer="0.3"/>';
    $out.='<pageSetup paperSize="9" orientation="'.($sh['landscape']?'landscape':'portrait').'" fitToWidth="1" fitToHeight="0"/>';
    $out.='<headerFooter><oddHeader>&amp;L&amp;"Calibri,Bold"'.xlsxXml(str_replace('&','&&',$sheetTitle)).'</oddHeader><oddFooter>&amp;L'.xlsxXml(str_replace('&','&&',(string)$sh['footer'])).'&amp;R'.xlsxXml(t('export.page_x_of_y')).'</oddFooter></headerFooter>';
    if($logoRid!==null)$out.='<drawing r:id="rId'.$logoRid.'"/>';
    return $out.'</worksheet>';
}

/** Arkki takaisin pelkiksi riveiksi (CSV-varavalinta, jos ZipArchive puuttuu). */
function xlsxToRows(array $sheet): array {
    $rows=[];ksort($sheet['cells']);
    foreach($sheet['cells'] as $r=>$cols){$line=[];$max=$cols?max(array_keys($cols)):0;for($c=1;$c<=$max;$c++)$line[]=isset($cols[$c])?(string)($cols[$c]['raw']??$cols[$c]['v']):'';if(array_filter($line,fn($v)=>$v!==''))$rows[]=$line;}
    return $rows;
}
/** Logon mitat ja tyyppi Excel-käyttöön (vain JPEG/PNG; WebP:tä Excel ei tue). */
function xlsxLogoInfo(?string $absPath,int $maxW=180,int $maxH=44): ?array {
    if(!$absPath||!is_file($absPath)||filesize($absPath)>2*1024*1024)return null;
    $info=@getimagesize($absPath);if(!$info)return null;
    $ext=match($info[2]??0){IMAGETYPE_PNG=>'png',IMAGETYPE_JPEG=>'jpeg',default=>null};if($ext===null)return null;
    $w=(int)$info[0];$h=(int)$info[1];if($w<=0||$h<=0)return null;$scale=min($maxW/$w,$maxH/$h,1.0);
    return ['path'=>$absPath,'ext'=>$ext,'w'=>max(1,(int)round($w*$scale)),'h'=>max(1,(int)round($h*$scale))];
}

/**
 * Kirjoittaa työkirjan ja lähettää sen. $sheets: nimi => rivit (otsikkorivillinen taulukko, tyylitetään automaattisesti) tai valmis arkki (xlsxSheet/xlsxTable).
 * Ilman ZipArchivea lähetetään CSV.
 */
function outputXlsx(string $filename,array $sheets,array $csvFallback=[]): never {
    if(!class_exists('ZipArchive')){
        $csv=$csvFallback ?: (array_values($sheets)[0]??[]);
        if(isset($csv['cells']))$csv=xlsxToRows($csv);
        $filename=preg_replace('/\\.xlsx$/i','.csv',$filename)??($filename.'.csv');
        header('Content-Type: text/csv; charset=UTF-8'); header('Content-Disposition: attachment; filename="'.$filename.'"'); header('Cache-Control:no-store');
        echo "\xEF\xBB\xBF"; $fh=fopen('php://output','wb'); foreach($csv as $row)fputcsv($fh,array_map(fn($v)=>is_scalar($v)||$v===null?(string)$v:'',(array)$row),';'); fclose($fh); exit;
    }
    $used=[];$normalized=[];
    foreach($sheets as $name=>$rows){$safe=xlsxSafeSheetName((string)$name,$used);$used[]=$safe;$normalized[$safe]=isset($rows['cells'])?$rows:xlsxTable($rows,['title'=>$safe]);}
    $tmp=tempnam(sys_get_temp_dir(),'huolto-xlsx-'); if($tmp===false)throw new RuntimeException(t('export.err_tmp_file')); @unlink($tmp); $tmp.='.xlsx';
    $zip=new ZipArchive(); if($zip->open($tmp,ZipArchive::CREATE|ZipArchive::OVERWRITE)!==true)throw new RuntimeException(t('export.err_create_file'));
    $ct='<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Default Extension="png" ContentType="image/png"/><Default Extension="jpeg" ContentType="image/jpeg"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/><Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/><Override PartName="/docProps/core.xml" ContentType="application/vnd.openxmlformats-package.core-properties+xml"/>';
    $wb='<?xml version="1.0" encoding="UTF-8" standalone="yes"?><workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships"><bookViews><workbookView activeTab="0"/></bookViews><sheets>';
    $rels='<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">';
    $defined='';$i=1;$drawingN=0;$media=[];
    foreach($normalized as $name=>$sh){
        $ct.='<Override PartName="/xl/worksheets/sheet'.$i.'.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        $wb.='<sheet name="'.xlsxXml($name).'" sheetId="'.$i.'" r:id="rId'.$i.'"/>';
        $rels.='<Relationship Id="rId'.$i.'" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet'.$i.'.xml"/>';
        $q="'".str_replace("'","''",$name)."'";
        if($sh['titles']!=='')$defined.='<definedName name="_xlnm.Print_Titles" localSheetId="'.($i-1).'">'.xlsxXml($q.'!'.preg_replace('/(\d+):(\d+)/','$$1:$$2',$sh['titles'])).'</definedName>';
        $logoRid=null;$logo=$sh['logo']??null;
        if(is_array($logo)&&is_file((string)$logo['path'])){
            $drawingN++;$logoRid=1;$mediaName='image'.$drawingN.'.'.$logo['ext'];$media[$mediaName]=$logo['path'];
            $cx=(int)round($logo['w']*9525);$cy=(int)round($logo['h']*9525);
            $drawing='<?xml version="1.0" encoding="UTF-8" standalone="yes"?><xdr:wsDr xmlns:xdr="http://schemas.openxmlformats.org/drawingml/2006/spreadsheetDrawing" xmlns:a="http://schemas.openxmlformats.org/drawingml/2006/main"><xdr:oneCellAnchor><xdr:from><xdr:col>'.(int)$logo['col'].'</xdr:col><xdr:colOff>'.(int)round(max(0,(int)$logo['dx'])*9525).'</xdr:colOff><xdr:row>0</xdr:row><xdr:rowOff>'.(int)round(4*9525).'</xdr:rowOff></xdr:from><xdr:ext cx="'.$cx.'" cy="'.$cy.'"/><xdr:pic><xdr:nvPicPr><xdr:cNvPr id="2" name="Logo"/><xdr:cNvPicPr><a:picLocks noChangeAspect="1"/></xdr:cNvPicPr></xdr:nvPicPr><xdr:blipFill><a:blip xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships" r:embed="rId1"/><a:stretch><a:fillRect/></a:stretch></xdr:blipFill><xdr:spPr><a:xfrm><a:off x="0" y="0"/><a:ext cx="'.$cx.'" cy="'.$cy.'"/></a:xfrm><a:prstGeom prst="rect"><a:avLst/></a:prstGeom></xdr:spPr></xdr:pic><xdr:clientData/></xdr:oneCellAnchor></xdr:wsDr>';
            $zip->addFromString('xl/drawings/drawing'.$drawingN.'.xml',$drawing);
            $zip->addFromString('xl/drawings/_rels/drawing'.$drawingN.'.xml.rels','<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/image" Target="../media/'.$mediaName.'"/></Relationships>');
            $zip->addFromString('xl/worksheets/_rels/sheet'.$i.'.xml.rels','<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/drawing" Target="../drawings/drawing'.$drawingN.'.xml"/></Relationships>');
            $ct.='<Override PartName="/xl/drawings/drawing'.$drawingN.'.xml" ContentType="application/vnd.openxmlformats-officedocument.drawing+xml"/>';
        }
        $zip->addFromString('xl/worksheets/sheet'.$i.'.xml',xlsxSheetXml($sh,$name,$logoRid));
        $i++;
    }
    foreach($media as $mn=>$path)$zip->addFile($path,'xl/media/'.$mn);
    $rels.='<Relationship Id="rId'.$i.'" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/></Relationships>';
    $ct.='</Types>';$wb.='</sheets>'.($defined!==''?'<definedNames>'.$defined.'</definedNames>':'').'</workbook>';
    $zip->addFromString('[Content_Types].xml',$ct);
    $zip->addFromString('_rels/.rels','<?xml version="1.0" encoding="UTF-8" standalone="yes"?><Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/><Relationship Id="rId2" Type="http://schemas.openxmlformats.org/package/2006/relationships/metadata/core-properties" Target="docProps/core.xml"/></Relationships>');
    $zip->addFromString('docProps/core.xml','<?xml version="1.0" encoding="UTF-8" standalone="yes"?><cp:coreProperties xmlns:cp="http://schemas.openxmlformats.org/package/2006/metadata/core-properties" xmlns:dc="http://purl.org/dc/elements/1.1/" xmlns:dcterms="http://purl.org/dc/terms/" xmlns:xsi="http://www.w3.org/2001/XMLSchema-instance"><dc:title>'.xlsxXml($filename).'</dc:title><dc:creator>Autonhuolto</dc:creator><dcterms:created xsi:type="dcterms:W3CDTF">'.gmdate('Y-m-d\TH:i:s\Z').'</dcterms:created></cp:coreProperties>');
    $zip->addFromString('xl/workbook.xml',$wb);$zip->addFromString('xl/_rels/workbook.xml.rels',$rels);$zip->addFromString('xl/styles.xml',(string)xlsxReg('xml'));
    $zip->close();
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'); header('Content-Disposition: attachment; filename="'.$filename.'"'); header('Content-Length: '.filesize($tmp)); header('Cache-Control:no-store'); readfile($tmp); @unlink($tmp); exit;
}
