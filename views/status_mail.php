<?php
declare(strict_types=1);
if(!defined('AUTOHUOLTO')){http_response_code(403);exit;} /* suora avaus selaimella estetty */
/* Huoltotilanteen lähetys sähköpostilla PDF-liitteenä (versio 1.4.0). Ladataan views/car.php:stä; muuttujat $car, $carId, $app, $appName ovat käytössä. */
if(!canAction('send_status_email'))return;
$stShop=trim((string)($app['shop_name']??''))?:$appName;
$stCar=trim(trim((string)(($car['reg_plate']??'')?:($car['nickname']??''))).' '.trim((string)($car['make']??'').' '.(string)($car['model']??'')));
$stTo=trim((string)($car['current_customer']['email']??''));
?>
<details class="clean service-mail status-mail" style="margin:0 0 14px"><summary class="btn2">✉ <?=t('car.status_mail_summary')?></summary><div class="inside">
<?php if(!mailConfigured($app)):?>
<div class="flash warn"><?=t('invoice.mail_not_configured')?><?php if(canAction('save_app_settings')):?> <a href="?view=settings#sahkoposti"><?=t('invoice.mail_open_settings')?></a><?php endif;?></div>
<?php else:?>
<form method="post"><input type="hidden" name="csrf" value="<?=h(csrf())?>"><input type="hidden" name="action" value="send_status_email"><input type="hidden" name="car_id" value="<?=$carId?>">
<div class="grid grid2"><div><label for="st_to"><?=t('invoice.mail_to')?></label><input id="st_to" name="mail_to" value="<?=h($stTo)?>" required placeholder="<?=h(t('invoice.mail_to_placeholder'))?>"></div><div><label for="st_subject"><?=t('invoice.mail_subject')?></label><input id="st_subject" name="mail_subject" value="<?=h(t('mail.status_subject',['car'=>$stCar,'shop'=>$stShop]))?>" required maxlength="200"></div></div>
<label for="st_msg"><?=t('invoice.mail_message')?></label><textarea id="st_msg" name="mail_message" rows="6" maxlength="5000"><?=h(t('mail.status_body',['car'=>$stCar,'date'=>fiDate(date('Y-m-d')),'shop'=>$stShop]))?></textarea>
<div class="mail-opts"><label><input type="checkbox" name="mail_with_history" value="1"> <?=t('car.status_mail_history')?></label></div>
<p class="tiny"><?=t('car.status_mail_note')?></p>
<div class="form-actions"><button class="btn" onclick="return confirm('<?=h(addcslashes(t('car.status_mail_confirm'),"'\\"))?>')"><?=t('car.status_mail_send')?></button></div>
</form>
<?php endif;?>
</div></details>
