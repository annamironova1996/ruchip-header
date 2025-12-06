<?php

$vendors = [];
$arResult['VENDORS'] = [];
if($arResult['ITEMS'])
{
	foreach($arResult['ITEMS'] AS $item)
	{
		if(!$item['PROPERTIES']['PROIZVODITEL']['VALUE'])continue;
		
		$vendors = array_merge($vendors, $item['PROPERTIES']['PROIZVODITEL']['VALUE']);
	}
	
	$vendors = array_unique($vendors);
	
	if($vendors)
	{
		$res =  \CIBlockElement::GetList([], [
			'IBLOCK_ID' => IBLOCK_ID_VENDORS,
			'ID'		=> $vendors
		], false, false, ['ID', 'NAME']);
		while($vendor = $res->Fetch())
		{
			$arResult['VENDORS'][$vendor['ID']] = $vendor;
		}
	}
}