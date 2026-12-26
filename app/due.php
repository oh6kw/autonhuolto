<?php
declare(strict_types=1);
if(!defined('AUTOHUOLTO')){http_response_code(403);exit;} /* suora avaus selaimella estetty */
/**
 * app/due.php – pääsivun "Ajankohtaiset huollot" -kortti.
 * Kerää kaikkien autojen huoltokohteista (myös Katsastus-kohde) ne, jotka ovat myöhässä tai erääntyvät
 * valitun rajan (oletus 30 päivää) sisällä. Käyttää samaa laskentaa kuin auton huolto-ohjelma (calculateMaintenanceStatus).
 * Kilometripohjainen kohde otetaan mukaan vain, jos ajotahtiarvion mukainen ennustepäivä osuu rajan sisään.
 */
function dueWindowDays(array $app): int { return max(1,min(365,(int)($app['due_days']??30))); }
function dueDaysBetween(string $from,string $to): int { $a=strtotime($from);$b=strtotime($to);return ($a===false||$b===false)?PHP_INT_MAX:(int)floor(($b-$a)/86400); }
/**
 * Palauttaa rivit: ['car'=>auto, 'kind'=>'service', 'level'=>'overdue'|'soon', 'label'=>kohteen nimi,
 * 'date'=>ISO-päivä tai '', 'days'=>päiviä rajapäivään (negatiivinen = myöhässä) tai null, 'remain'=>teksti, 'sort'=>lajitteluavain].
 * Järjestys: myöhässä olevat ensin, sitten päivämäärän mukaan.
 */
function dueSoonRows(PDO $db,array $cars,int $windowDays): array {
    $today=date('Y-m-d');$items=allItems($db,true);$rows=[];
    foreach($cars as $car){
        $cid=(int)$car['id'];
        if((int)($car['current_km']??0)<=0&&!$items)continue;
        foreach(calculateMaintenanceStatus($db,$car,$items) as $state){
            if(empty($state['enabled']))continue;
            $due=$state['due'];$status=(string)($due['status']??'');
            if($status==='unknown'||$status==='neutral'||$status==='ok'||$status==='soon'){
                /* 'soon' = auton oma varoitusraja (km/kk); kortti käyttää omaa päivärajaansa ja ennustetta. */
                $dueDate=(string)($due['due_date']??'');$fDate=(string)($state['forecast']['km_date']??'');
                $d=null;$when='';
                if($dueDate!==''){$dd=dueDaysBetween($today,$dueDate);if($dd<=$windowDays){$d=$dd;$when=$dueDate;}}
                if($fDate!==''){$fd=dueDaysBetween($today,$fDate);if($fd<=$windowDays&&($d===null||$fd<$d)){$d=$fd;$when=$fDate;}}
                if($d===null)continue;
                $rows[]=['car'=>$car,'kind'=>'service','level'=>'soon','label'=>(string)$state['item']['label'],'date'=>$when,'days'=>$d,'remain'=>(string)($due['remain']??''),'sort'=>$d];
                continue;
            }
            if($status==='due'){
                /* Myöhässä: näytetään vain se raja, joka on oikeasti ylittynyt (km tai päivä). */
                $why=[];$passed='';$dueKm=(int)($due['due_km']??0);$dueDate=(string)($due['due_date']??'');$cur=(int)($car['current_km']??0);
                if($dueKm>0&&$cur>=$dueKm)$why[]=t('maint.km_over',['n'=>number_format($cur-$dueKm,0,',',' ')]);
                if($dueDate!==''&&$today>=$dueDate){$passed=$dueDate;$why[]=t('maint.days_over',['n'=>abs(dueDaysBetween($today,$dueDate))]);}
                $rows[]=['car'=>$car,'kind'=>'service','level'=>'overdue','label'=>(string)$state['item']['label'],'date'=>$passed,'days'=>null,'remain'=>implode(' · ',$why),'sort'=>-100000];
            }
        }
    }
    usort($rows,function($a,$b){
        $la=$a['level']==='overdue'?0:1;$lb=$b['level']==='overdue'?0:1;
        return [$la,$a['sort'],(string)$a['car']['reg_plate'],$a['label']]<=>[$lb,$b['sort'],(string)$b['car']['reg_plate'],$b['label']];
    });
    return $rows;
}
/** Ryhmittelee rivit autoittain: [auto-id => ['car'=>auto,'rows'=>[...],'overdue'=>n,'soon'=>n]], järjestys säilyy. */
function dueByCar(array $rows): array {
    $out=[];
    foreach($rows as $r){$id=(int)$r['car']['id'];if(!isset($out[$id]))$out[$id]=['car'=>$r['car'],'rows'=>[],'overdue'=>0,'soon'=>0];$out[$id]['rows'][]=$r;$out[$id][$r['level']==='overdue'?'overdue':'soon']++;}
    return $out;
}
/** Seuraavan katsastuksen päivä huolto-ohjelman Katsastus-kohteesta (tyhjä, jos kohde ei ole käytössä tai päivää ei voi laskea). */
function nextInspectionDate(array $maintenance): string {
    $st=$maintenance['inspection']??null;
    return ($st&&!empty($st['enabled']))?(string)($st['due']['due_date']??''):'';
}
