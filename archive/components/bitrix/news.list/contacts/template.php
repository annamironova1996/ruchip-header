<?php

if(!$arResult['ITEMS'])return;

$item = $arResult['ITEMS'][0];
$props =&$item['PROPERTIES'];
?>

<div class="contacts-wrapper" itemscope="" itemtype="http://schema.org/Organization">
	<meta itemprop="name" content="<?=$item['NAME'];?>">
	<meta itemprop="address" content="<?=$props['ADDRESS']['VALUE'];?>">   
	<meta itemprop="logo" content="https://ruchips.ru/local/templates/ruchips/images/header-logo.webp">
	<meta itemprop="legalName" content="<?=$props['ADDRESS']['VALUE'];?>">
	<link itemprop="url" href="url-страницы" content="https://ruchips.ru">
	
	<?if($props['PHONES']['VALUE']):?>
	<div class="contacts-info__item">
		<p class="contacts-info__item-title">
			Телефон:
		</p>
		<ul class="contacts-info__item-list phone">
			<?foreach($props['PHONES']['VALUE'] AS $i => $phone):?>
			<li>
				<a href="tel:<?=clearPhone($phone);?>"
					><?=$phone;?></a
				>
				<meta itemprop="telephone" content="<?=$phone;?>">
				<?if($props['PHONES']['DESCRIPTION'][$i]):?>
				<p><?=$props['PHONES']['DESCRIPTION'][$i];?></p>
				<?endif;?>
			</li>
			<?endforeach;?>
		</ul>
	</div>
	<?endif;?>
	<?if($props['EMAILS']['VALUE']):?>
	<div class="contacts-info__item">
		<p class="contacts-info__item-title">
			Электронная почта:
		</p>
		<ul class="contacts-info__item-list mail">
			<?foreach($props['EMAILS']['VALUE'] AS $i => $email):?>
			<li>
				<a href="mailto:<?=$email;?>"
					><?=$email;?></a
				>
				<meta itemprop="email" content="<?=$email;?>">
				<?if($props['PHONES']['DESCRIPTION'][$i]):?>
				<p><?=$props['PHONES']['DESCRIPTION'][$i];?></p>
				<?endif;?>
			</li>
			<?endforeach;?>
		</ul>
	</div>
	<?endif;?>
</div>