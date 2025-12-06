<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc,
	Bitrix\Main\Loader;

Loc::loadMessages(__FILE__);
$this->setFrameMode(false);

$arItems = Kdelo\Chip\Itemaction\Favorite::getItems();
?>
<section class="checked-products">
	<div class="container js_append">
	<?
	$bAjax = $arParams['IS_AJAX'] == 'Y';
	if ($bAjax) {
		$GLOBALS['APPLICATION']->RestartBuffer();
	}
	?>
	<?if ($arItems):?>
		<?

		$GLOBALS['arrFavoritItems'] = [
			'ID' => $arItems,
		];		
		?>
		<?$APPLICATION->IncludeComponent(
			"bitrix:news.list",
			"catalog_favorites",
			Array(
				"TITLE" => "Аналоги",
				"CUSTOM_ELEMENT_SORT" => ['id' => $arElement['PROPERTY_ANALOGS_VALUE']],
				"ACTIVE_DATE_FORMAT" => "j M Y",
				"ADD_SECTIONS_CHAIN" => "N",
				"AJAX_MODE" => "N",
				"AJAX_OPTION_ADDITIONAL" => "",
				"AJAX_OPTION_HISTORY" => "N",
				"AJAX_OPTION_JUMP" => "N",
				"AJAX_OPTION_STYLE" => "N",
				"CACHE_TYPE" => $arParams["CACHE_TYPE"],
				"CACHE_TIME" => $arParams["CACHE_TIME"],
				"CACHE_FILTER" => $arParams["CACHE_FILTER"],
				"CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
				"CHECK_DATES" => "Y",
				"DETAIL_URL" => "",
				"DISPLAY_BOTTOM_PAGER" => "N",
				"DISPLAY_DATE" => "N",
				"DISPLAY_NAME" => "N",
				"DISPLAY_PICTURE" => "N",
				"DISPLAY_PREVIEW_TEXT" => "N",
				"DISPLAY_TOP_PAGER" => "N",
				"FIELD_CODE" => array("ID", "NAME", "CPODE", "SORT", "PREVIEW_PICTURE", "DETAIL_PICTURE", "ACTIVE_FROM", "PREVIEW_TEXT", "DETAIL_TEXT"),
				"FILTER_NAME" => "arrFavoritItems",
				"USE_FILTER" => "Y",
				"AJAX_REQUEST" => $arParams['IS_AJAX'],
				"HIDE_LINK_WHEN_NO_DETAIL" => "N",
				"IBLOCK_ID" => $arParams['CATALOG_IBLOCK_ID'] ?? IBLOCK_ID_CATALOG,
				"IBLOCK_TYPE" => "catalog",
				"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
				"INCLUDE_SUBSECTIONS" => "Y",
				"MESSAGE_404" => "",
				"NEWS_COUNT" => $arParams['ELEMENT_COUNT'],
				"PAGER_BASE_LINK_ENABLE" => "N",
				"PAGER_DESC_NUMBERING" => "N",
				"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
				"PAGER_SHOW_ALL" => "N",
				"PAGER_SHOW_ALWAYS" => "N",
				"PAGER_TEMPLATE" => ".default",
				"PAGER_TITLE" => "Новости",
				"PARENT_SECTION" => "",
				"PARENT_SECTION_CODE" => "",
				"PREVIEW_TRUNCATE_LEN" => "",
				"PROPERTY_CODE" => array("PROIZVODITEL", "MIN_QUANTITY", "QUANTITY_STEP", "PRICES", "MIN_PRICE"),
				"SET_BROWSER_TITLE" => "N",
				"SET_LAST_MODIFIED" => "N",
				"SET_META_DESCRIPTION" => "N",
				"SET_META_KEYWORDS" => "N",
				"SET_STATUS_404" => "N",
				"SET_TITLE" => "N",
				"SHOW_404" => "N",
				"SORT_BY1" => "ACTIVE_FROM",
				"SORT_BY2" => "SORT",
				"SORT_ORDER1" => "DESC",
				"SORT_ORDER2" => "ASC",
				"STRICT_SECTION_CHECK" => "N"
			), false, array('HIDE_ICONS' => 'Y')
		);?>
	<?else:?>
		<div class="gray-block">
			<h5>Сейчас в списке избранных товаров пусто</h5>
			<p><a href="/catalog/">Перейдите в каталог</a> или воспользуйтесь поиском чтобы добавить товар</p>
		</div>
	<?endif;?>
	<?
	if ($bAjax) {
		die();
	}
	?>
	</div>
</section>
