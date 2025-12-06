<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;
?>

<section class="empty">
	<div class="container">
		<div class="title-row">
			<h1>Корзина</h1>
		</div>
		<div class="gray-block">
			<h5>Сейчас в корзине пусто</h5>
			<p>
				<a href="/catalog/">Перейдите в каталог</a>
				или воспользуйтесь поиском чтобы добавить товар
			</p>
		</div>
	</div>
</section>

<?$APPLICATION->IncludeComponent(
	"bitrix:catalog.section.list",
	"home_popular",
	Array(
		"ADDITIONAL_COUNT_ELEMENTS_FILTER" => "additionalCountFilter",
		"ADD_SECTIONS_CHAIN" => "N",
		"CACHE_FILTER" => "Y",
		"CACHE_GROUPS" => "Y",
		"CACHE_TIME" => "36000000",
		"CACHE_TYPE" => "A",
		"COUNT_ELEMENTS" => "N",
		"COUNT_ELEMENTS_FILTER" => "CNT_ACTIVE",
		"FILTER_NAME" => "sectionsFilter",
		"HIDE_SECTIONS_WITH_ZERO_COUNT_ELEMENTS" => "Y",
		"HIDE_SECTION_NAME" => "Y",
		"IBLOCK_ID" => "1",
		"IBLOCK_TYPE" => "catalog",
		"SECTION_CODE" => "",
		"SECTION_FIELDS" => array("ID", "CODE", "NAME", "SORT", "PICTURE", ""),
		"SECTION_ID" => "",
		"SECTION_URL" => "",
		"SECTION_USER_FIELDS" => array("UF_PRODUCTS", ""),
		"SHOW_PARENT_NAME" => "Y",
		"TOP_DEPTH" => "1",
		"VIEW_MODE" => "TILE"
	)
);?>