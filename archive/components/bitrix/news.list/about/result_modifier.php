<?

if($arResult['ITEMS'])
{
	foreach($arResult['ITEMS'] AS $index => $arItem)
	{
		$arResult['ITEMS'][$index]['ADVANTAGES'] = [];
		if($arItem['PROPERTIES']['ADVANTAGES']['VALUE'])
		{
			$res = \CIBlockElement::GetList(['id' => $arItem['PROPERTIES']['ADVANTAGES']['VALUE']], [
				'IBLOCK_ID' => $arItem['PROPERTIES']['ADVANTAGES']['LINK_IBLOCK_ID'],
				'ID' => $arItem['PROPERTIES']['ADVANTAGES']['VALUE'],
			], false, false, ['ID', 'NAME', 'PREVIEW_TEXT', 'PROPERTY_ICON']);
			while($adv = $res->Fetch())
			{
				$adv['ICON'] = null;
				if($adv['PROPERTY_ICON_VALUE'])
				{
					$adv['ICON'] = \CFile::GetFileArray($adv['PROPERTY_ICON_VALUE']);
				}
				$arResult['ITEMS'][$index]['ADVANTAGES'][] = $adv;
			}
		}
		
		break;
	}
}