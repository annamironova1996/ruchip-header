<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
?>
<section class="subcategory-section">
	<div class="container">

<?if($arParams["USE_FILTER"]=="Y"):?>
<?if($arResult['VARIABLES']['SECTION_CODE'] !== 'other'):?>
<?$APPLICATION->IncludeComponent(
'bitrix:catalog.smart.filter', isMobile() ? 'mobile' : 'main',
[
	'IBLOCK_TYPE' => $arParams['IBLOCK_TYPE'],
	'IBLOCK_ID' => $arParams['IBLOCK_ID'],
	"SECTION_ID" => $arCurSection['ID'],
	'PREFILTER_NAME' => 'preFilterCatalog',
	'FILTER_NAME' => $arParams['FILTER_NAME'],
	'PRICE_CODE' => '',
	'CACHE_TYPE' => $arParams['CACHE_TYPE'],
	'CACHE_TIME' => $arParams['CACHE_TIME'],
	'CACHE_GROUPS' => $arParams['CACHE_GROUPS'],
	'SAVE_IN_SESSION' => 'N',
	'FILTER_VIEW_MODE' => 'HORIZONTAL',
	'DISPLAY_ELEMENT_COUNT' => 'Y',
	'POPUP_POSITION' => 'left',
	'AJAX' => "N",
	'INSTANT_RELOAD' => 'N',
	'XML_EXPORT' => 'N',
	'TEMPLATE_THEME' => $arParams['TEMPLATE_THEME'],
	'SORT_HTML' => '',
	'SHOW_HINTS' => 'N',
	'CONVERT_CURRENCY' => $arParams['CONVERT_CURRENCY'],
	'CURRENCY_ID' => $arParams['CURRENCY_ID'],
	'SEF_MODE' => (strlen($arResult['URL_TEMPLATES']['smart_filter']) ? 'Y' : 'N'),
	'SEF_RULE' => $arResult['FOLDER'].$arResult['URL_TEMPLATES']['smart_filter'],
	'SMART_FILTER_PATH' => $arResult['VARIABLES']['SMART_FILTER_PATH'],
	'HIDE_NOT_AVAILABLE' => "N",
	'SEF_RULE_FILTER' => $arResult['URL_TEMPLATES']['smart_filter'],
	'HIDE_SMART_SEO' => 'Y',
],
$component
);
endif;

if($_GET['query'])
{
	$query = trim($_GET['query']);
	$GLOBALS[$arParams['FILTER_NAME']]["%NAME"] = $query;
}
$f = $GLOBALS[$arParams['FILTER_NAME']];
$total = $arCurSection['UF_PRODUCTS'];
if($arResult['VARIABLES']['SECTION_CODE'] === 'other')
{
	$arParams["INCLUDE_SUBSECTIONS"] = "N";
	$arParams["CHECK_DATES"] = "N";
}
else if($arResult['URL_TEMPLATES']['smart_filter'] && $arCurSection['ID'])
{
	$f['IBLOCK_SECTION_ID'] = $arCurSection['ID'];
	$total = \CIBlockElement::GetList([], $f, []);
}
?>
<?
endif;
?>
<div class="filters-row">
	<div class="filters-info">
		<p class="filters-count">
			Всего товаров: <b><?=$total;?></b>
		</p>
		<div class="filters-show" id="filtersShow"></div>
	</div>
	<div class="filters-search__inner">
		<form class="filters-search" parent-delete>
			<input
				type="search"
				value="<?=htmlspecialcharsEx($query);?>"
				name="query"
				placeholder="Поиск по категории"
			/>
			<button type="button" class="filters-search__delete" button-delete style="display: none">
				<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
					<g opacity="0.4">
						<path d="M9.99935 18.3333C5.39697 18.3333 1.66602 14.6023 1.66602 9.99996C1.66602 5.39758 5.39697 1.66663 9.99935 1.66663C14.6017 1.66663 18.3327 5.39758 18.3327 9.99996C18.3327 14.6023 14.6017 18.3333 9.99935 18.3333ZM9.99935 8.82146L7.64232 6.46443L6.46381 7.64293L8.82085 9.99996L6.46381 12.357L7.64232 13.5355L9.99935 11.1785L12.3563 13.5355L13.5348 12.357L11.1778 9.99996L13.5348 7.64293L12.3563 6.46443L9.99935 8.82146Z" fill="#071C2F" />
					</g>
				</svg>
			</button>
		</form>
	</div>
</div>
<?$APPLICATION->IncludeComponent(
	"bitrix:news.list",
	"catalog",
	Array(
		"INCLUDE_SUBSECTIONS" => $arParams["INCLUDE_SUBSECTIONS"],
		"IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
		"IBLOCK_ID" => $arParams["IBLOCK_ID"],
		"NEWS_COUNT" => $arParams["NEWS_COUNT"],
		"SORT_BY1" => $arParams["SORT_BY1"],
		"SORT_ORDER1" => $arParams["SORT_ORDER1"],
		"SORT_BY2" => $arParams["SORT_BY2"],
		"SORT_ORDER2" => $arParams["SORT_ORDER2"],
		"FIELD_CODE" => $arParams["LIST_FIELD_CODE"],
		"PROPERTY_CODE" => ['PRICES', 'PROIZVODITEL', 'SERIYA', "MIN_QUANTITY", "QUANTITY_STEP"],
		"SET_TITLE" => $arParams["SET_TITLE"],
		"SET_LAST_MODIFIED" => $arParams["SET_LAST_MODIFIED"],
		"MESSAGE_404" => $arParams["MESSAGE_404"],
		"SET_STATUS_404" => $arParams["SET_STATUS_404"],
		"SHOW_404" => $arParams["SHOW_404"],
		"FILE_404" => $arParams["FILE_404"],
		"INCLUDE_IBLOCK_INTO_CHAIN" => $arParams["INCLUDE_IBLOCK_INTO_CHAIN"],
		"ADD_SECTIONS_CHAIN" => $arParams["ADD_SECTIONS_CHAIN"],
		"CACHE_TYPE" => $arParams["CACHE_TYPE"],
		"CACHE_TIME" => $arParams["CACHE_TIME"],
		"CACHE_FILTER" => $arParams["CACHE_FILTER"],
		"CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
		"DISPLAY_TOP_PAGER" => $arParams["DISPLAY_TOP_PAGER"],
		"DISPLAY_BOTTOM_PAGER" => $arParams["DISPLAY_BOTTOM_PAGER"],
		"PAGER_TITLE" => $arParams["PAGER_TITLE"],
		"PAGER_TEMPLATE" => $arParams["PAGER_TEMPLATE"],
		"PAGER_SHOW_ALWAYS" => $arParams["PAGER_SHOW_ALWAYS"],
		"PAGER_DESC_NUMBERING" => $arParams["PAGER_DESC_NUMBERING"],
		"PAGER_DESC_NUMBERING_CACHE_TIME" => $arParams["PAGER_DESC_NUMBERING_CACHE_TIME"],
		"PAGER_SHOW_ALL" => "N",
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
		"FILTER_NAME" => $arParams["FILTER_NAME"],
		"HIDE_LINK_WHEN_NO_DETAIL" => $arParams["HIDE_LINK_WHEN_NO_DETAIL"],
		"CHECK_DATES" => $arParams["CHECK_DATES"],
		"STRICT_SECTION_CHECK" => $arParams["STRICT_SECTION_CHECK"],

		"PARENT_SECTION" => $arResult["VARIABLES"]["SECTION_ID"],
		"PARENT_SECTION_CODE" => $arResult["VARIABLES"]["SECTION_CODE"],
		"DETAIL_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["element"],
		"SECTION_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["section"],
		"IBLOCK_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["news"],
	),
	$component
);?>
	</div>
</section>
<?if($arCurSection["DESCRIPTION"]):?>
<section class="category">
	<div class="container">
		<div class="category-info">
			<?=$arCurSection["DESCRIPTION"];?>
		</div>
		<?$APPLICATION->IncludeFile(SITE_DIR."include/specification_block.php", Array(
			"WRAP_CLASS" => "categories-bg banner-row banner mt-80 banner-categories",
			"TITLE" => "Не нашли нужный товар? Найдем его для вас за 24 часа"
		), Array(
				"MODE" => "php",
				"NAME" => "",
				"TEMPLATE" => "include_area.php",
			)
		);?>
	</div>
</section>
<? endif;?>
<section class="categories">
	<div class="container">
		<div class="title-row">
			<h2>Другие категории</h2>
		</div>
		<?
		global $arOtherSectionsFilter;
		$arOtherSectionsFilter = [
			'!ID' => $arCurSection["ID"]
		];
		$sectionListParams = array(
			"SECTION_ID" => $arCurSection['IBLOCK_SECTION_ID'],
			"FILTER_NAME" => "arOtherSectionsFilter",
			"SECTION_FIELDS" => array("ID", "CODE", "NAME", "SORT", "PICTURE", ""),
			"SECTION_USER_FIELDS" => array("UF_PRODUCTS", ""),
			"IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
			"IBLOCK_ID" => $arParams["IBLOCK_ID"],
			"CACHE_TYPE" => $arParams["CACHE_TYPE"],
			"CACHE_TIME" => $arParams["CACHE_TIME"],
			"CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
			"COUNT_ELEMENTS" => "N",
			"TOP_DEPTH" => 1,//$arCurSection["DEPTH_LEVEL"] - 1,
			"SECTION_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["section"],
			"SHOW_PARENT_NAME" => "N",
			"HIDE_SECTION_NAME" => ($arParams["SECTIONS_HIDE_SECTION_NAME"] ?? "N"),
			"ADD_SECTIONS_CHAIN" => "N",
		);
			$APPLICATION->IncludeComponent(
				"bitrix:catalog.section.list",
				"subsections",
				$sectionListParams,
				$component,
				($arParams["SHOW_TOP_ELEMENTS"] !== "N" ? array("HIDE_ICONS" => "Y") : array())
			);
		unset($sectionListParams);?>
	</div>
</section>
