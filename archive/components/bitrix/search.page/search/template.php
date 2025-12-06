<?if( !defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true ) die();
$APPLICATION->SetTitle("Результаты поиска по запросу «".$arResult["REQUEST"]["~QUERY"]."»");
?>

<?if($arResult["REQUEST"]["QUERY"] === false && $arResult["REQUEST"]["TAGS"] === false):?>
<?elseif($arResult["ERROR_CODE"]!=0):?>
	
<?elseif(count($arResult["SEARCH"])>0):?>
<?if($arResult["SECTIONS"]):?>
<section class="search-result pb-40">
	<div class="container">
		<ul class="subcategories">
			<?foreach($arResult["SECTIONS"] AS $arSection):?>
			<li>
				<a href="<?=$arSection['SECTION_PAGE_URL'];?>"><?=$arSection['NAME'];?></a
				><span>(<?=$arSection['UF_PRODUCTS'];?>)</span>
			</li>
			<?endforeach;?>
		</ul>
	</div>
</section>
<?endif;?>
<?if($arResult["ITEMS"]):
foreach($arResult["SECTIONS"] AS $arSection)
{
	$ids = $arResult["ITEMS"][$arSection['ID']];
	?>
	<section class="search-group">
		<div class="container">
			<div class="search-row title-row">
				<h2><?=$arResult["REQUEST"]["~QUERY"];?> в группе «<?=$arSection['NAME'];?>»</h2>
				<p>Всего найдено: <b><?=count($ids);?></b></p>
			</div>
	<?
	global $arFilter;
	$arFilter = [
		"ID" => $ids,
		"IBLOCK_SECTION_ID" => (int)$arSection['ID']
	];
	?>
	<?$APPLICATION->IncludeComponent(
		"bitrix:news.list",
		"catalog",
		Array(
			// "CUSTOM_ELEMENT_SORT" => ['ID' => $ids],
			"IBLOCK_TYPE" => "catalog",
			"IBLOCK_ID" => IBLOCK_ID_CATALOG,
			"NEWS_COUNT" => 20,
			"SORT_BY1" => "id",
			"SORT_ORDER1" => "asc",
			"SORT_BY2" => "sort",
			"SORT_ORDER2" => "desc",
			"FIELD_CODE" => array(),
			"PROPERTY_CODE" => ['MIN_PRICE', 'PRICES', 'PROIZVODITEL', 'SERIYA', "MIN_QUANTITY", "QUANTITY_STEP"],
			"INCLUDE_SUBSECTIONS" => "N",
			"SET_TITLE" => "N",
			"SET_LAST_MODIFIED" => "N",
			"MESSAGE_404" => "N",
			"SET_STATUS_404" => "N",
			"SHOW_404" => "N",
			"FILE_404" => "",
			"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
			"ADD_SECTIONS_CHAIN" => "N",
			"CACHE_TYPE" => "A",
			"CACHE_TIME" => "86400000",
			"CACHE_FILTER" => "Y",
			"CACHE_GROUPS" => "N",
			"DISPLAY_TOP_PAGER" => "N",
			"DISPLAY_BOTTOM_PAGER" => "N",
			"PAGER_TITLE" => "",
			"PAGER_TEMPLATE" => $arParams["PAGER_TEMPLATE"],
			"PAGER_SHOW_ALWAYS" => $arParams["PAGER_SHOW_ALWAYS"],
			"PAGER_DESC_NUMBERING" => $arParams["PAGER_DESC_NUMBERING"],
			"PAGER_DESC_NUMBERING_CACHE_TIME" => $arParams["PAGER_DESC_NUMBERING_CACHE_TIME"],
			"PAGER_SHOW_ALL" => $arParams["PAGER_SHOW_ALL"],
			"PAGER_BASE_LINK_ENABLE" => $arParams["PAGER_BASE_LINK_ENABLE"],
			"PAGER_BASE_LINK" => $arParams["PAGER_BASE_LINK"],
			"PAGER_PARAMS_NAME" => $arParams["PAGER_PARAMS_NAME"],
			"DISPLAY_DATE" => $arParams["DISPLAY_DATE"],
			"DISPLAY_NAME" => "Y",
			"DISPLAY_PICTURE" => $arParams["DISPLAY_PICTURE"],
			"DISPLAY_PREVIEW_TEXT" => $arParams["DISPLAY_PREVIEW_TEXT"],
			"PREVIEW_TRUNCATE_LEN" => $arParams["PREVIEW_TRUNCATE_LEN"],
			"ACTIVE_DATE_FORMAT" => $arParams["LIST_ACTIVE_DATE_FORMAT"],
			"USE_PERMISSIONS" => $arParams["USE_PERMISSIONS"],
			"GROUP_PERMISSIONS" => $arParams["GROUP_PERMISSIONS"],
			"FILTER_NAME" => "arFilter",
			"HIDE_LINK_WHEN_NO_DETAIL" => $arParams["HIDE_LINK_WHEN_NO_DETAIL"],
			"CHECK_DATES" => "N",
			"STRICT_SECTION_CHECK" => "N",

			// "PARENT_SECTION" => (int)$arSection['ID'],
			"PARENT_SECTION_CODE" => "",
			"DETAIL_URL" => "",
		),
		$component
	);?>
		<a href="<?=$arSection['SECTION_PAGE_URL'];?>" class="blue-btn search-link">Смотреть все <?=$arSection['UF_PRODUCTS'];?> товара в категории</a>
		</div>
	</section>
	<?
}?>
<?endif;?>
<?else:
?>
<section class="search-result">
	<div class="container">
		<div class="gray-block">
			<h5>К сожалению, товары не найдены.</h5>
			<ul>
				<li>
					Попробуйте оставить только заводскую маркировку
					изделия
				</li>
				<li>Попробуйте оставить только характеристику</li>
				<li>
					Проверьте правильность написания запроса на
					отсутствие опечаток
				</li>
			</ul>
		</div>
	</div>
</section>
<?endif;?>