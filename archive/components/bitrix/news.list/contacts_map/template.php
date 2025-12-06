<?php

if(!$arResult['ITEMS'])return;

$item = $arResult['ITEMS'][0];
$props =&$item['PROPERTIES'];
if(!$props['LOCATION']['VALUE'])return;
?>
<iframe class="map app" src="https://yandex.ru/map-widget/v1/?z=12&ol=biz&oid=1449180441" width="100%" height="631" frameborder="0"></iframe>
<?/*<div class="map app" id="contactsMap" data-contacts_map data-location="<?=$props['LOCATION']['VALUE'];?>"></div>*/?>