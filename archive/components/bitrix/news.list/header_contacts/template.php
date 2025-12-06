<?php

if(!$arResult['ITEMS'])return;

$item = $arResult['ITEMS'][0];
$props = $item['PROPERTIES'];
?>
<?if($props['PHONES']['VALUE']):?>
<div class="header-modal__contact">
	<p class="header-modal__contact-title">Телефон:</p>
	<ul class="header-modal__contact-list phone">
		<?foreach($props['PHONES']['VALUE'] AS $i => $phone):?>
		<li>
			<a href="tel:<?=clearPhone($phone);?>"
				><?=$phone;?></a
			>
			<?if($props['PHONES']['DESCRIPTION'][$i]):?>
			<p><?=$props['PHONES']['DESCRIPTION'][$i];?></p>
			<?endif;?>
		</li>
		<?endforeach;?>
	</ul>
</div>
<?endif;?>
<?if($props['EMAILS']['VALUE']):?>
<div class="header-modal__contact">
	<p class="header-modal__contact-title">
		Электронная почта:
	</p>
	<ul class="header-modal__contact-list mail">
		<?foreach($props['EMAILS']['VALUE'] AS $i => $email):?>
		<li>
			<a href="mailto:<?=$email;?>"
				><?=$email;?></a
			>
			<?if($props['PHONES']['DESCRIPTION'][$i]):?>
			<p><?=$props['PHONES']['DESCRIPTION'][$i];?></p>
			<?endif;?>
		</li>
		<?endforeach;?>
	</ul>
</div>
<?endif;?>