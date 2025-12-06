<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();?>
<?
$arResult["ITEMS"] = [];
$arResult["SECTIONS"] = [];
if($arResult["SEARCH"] )
{
	$products = [];
	foreach($arResult["SEARCH"] as $key => $arSearch)
	{
		// if(strpos($arSearch["URL_WO_PARAMS"], "#YEAR#") !== false)
		// {
			// if($arSearch["DATE_CHANGE"])
			// {
				// if($arDateTime = ParseDateTime($arSearch["DATE_CHANGE"], FORMAT_DATETIME))
				// {
					// $url = str_replace("#YEAR#", $arDateTime['YYYY'], $arSearch["URL_WO_PARAMS"]);
					// if($arResult["NAV_RESULT"]->url_add_params)
						// $url.= "?".implode("&", $arResult["NAV_RESULT"]->url_add_params);
					// $arResult["SEARCH"][$key]["URL"] = $url;
				// }
			// }
		// }
		
		if($arSearch['MODULE_ID'] === 'iblock'
		&& $arSearch['PARAM1'] == 'catalog'
		&& $arSearch['PARAM2'] == IBLOCK_ID_CATALOG)
		{
			$products[] = $arSearch['ITEM_ID'];
		}
	}
	if($products)
	{
		$res = \CIBlockElement::GetList([], [
			'IBLOCK_ID' => IBLOCK_ID_CATALOG,
			'ACTIVE' 	=> "Y",
			'!IBLOCK_SECTION_ID' 	=> false,
			'ID' 		=> $products
		], false, false, ["ID", "IBLOCK_SECTION_ID"]);
		while($item = $res->Fetch())
		{
			if(!$arResult["ITEMS"][$item['IBLOCK_SECTION_ID']])
			{
				$arResult["ITEMS"][$item['IBLOCK_SECTION_ID']] = [];
			}
			$arResult["ITEMS"][$item['IBLOCK_SECTION_ID']][] = $item['ID'];
		}
		
		$sections = array_unique(array_keys($arResult["ITEMS"]));
		if($sections)
		{
			$res = \CIBlockSection::GetList(['sort' => 'asc'], [
				'IBLOCK_ID' => IBLOCK_ID_CATALOG,
				'ACTIVE' 	=> "Y",
				'ID' 		=> $sections
			], false, ["ID", "NAME", "UF_PRODUCTS", "SECTION_PAGE_URL"]);
			while($section = $res->GetNext())
			{
				$arResult["SECTIONS"][] = $section;
			}
		}
	}
	else
	{
		$arResult["SEARCH"] = [];
	}
}
