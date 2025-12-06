<?php

if(!$arResult['ITEMS'])return;

$item = $arResult['ITEMS'][0];
$props = $item['PROPERTIES'];

if(!$props['PHONES']['VALUE'])return;
?>
<ul class="header-phones">
	<?foreach($props['PHONES']['VALUE'] AS $i => $phone):?>
	<li>
		<a href="tel:<?=clearPhone($phone);?>"
			><?=$phone;?></a
		>
	</li>
	<?endforeach;?>
</ul>