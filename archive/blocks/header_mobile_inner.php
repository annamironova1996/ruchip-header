<div class="header-inner">
	<div class="header-top">
		<? $APPLICATION->IncludeComponent(
			"bitrix:menu",
			"main",
			array(
				"ROOT_MENU_TYPE" => "main",
				"MENU_CACHE_TYPE" => "A",
				"MENU_CACHE_TIME" => "86400000",
				"MENU_CACHE_USE_GROUPS" => "N",
				"MENU_CACHE_GET_VARS" => array(),
				"CACHE_SELECTED_ITEMS" => "N",
				"MAX_LEVEL" => 1,
				"CHILD_MENU_TYPE" => "",
				"USE_EXT" => "N",
				"DELAY" => "N",
				"ALLOW_MULTI_SELECT" => "N"
			),
			false
		); ?>
		<?$APPLICATION->IncludeComponent(
			"bitrix:news.list",
			"header_phones",
			Array(
				"ACTIVE_DATE_FORMAT" => "j M Y",
				"ADD_SECTIONS_CHAIN" => "N",
				"AJAX_MODE" => "N",
				"AJAX_OPTION_ADDITIONAL" => "",
				"AJAX_OPTION_HISTORY" => "N",
				"AJAX_OPTION_JUMP" => "N",
				"AJAX_OPTION_STYLE" => "N",
				"CACHE_FILTER" => "Y",
				"CACHE_GROUPS" => "Y",
				"CACHE_TIME" => "36000000",
				"CACHE_TYPE" => "A",
				"CHECK_DATES" => "Y",
				"DETAIL_URL" => "",
				"DISPLAY_BOTTOM_PAGER" => "N",
				"DISPLAY_DATE" => "N",
				"DISPLAY_NAME" => "N",
				"DISPLAY_PICTURE" => "N",
				"DISPLAY_PREVIEW_TEXT" => "N",
				"DISPLAY_TOP_PAGER" => "N",
				"FIELD_CODE" => array("ID"),
				"FILTER_NAME" => "",
				"HIDE_LINK_WHEN_NO_DETAIL" => "N",
				"IBLOCK_ID" => 8,
				"IBLOCK_TYPE" => "info",
				"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
				"INCLUDE_SUBSECTIONS" => "Y",
				"MESSAGE_404" => "",
				"NEWS_COUNT" => "50",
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
				"PROPERTY_CODE" => ["PHONES"],
				"SET_BROWSER_TITLE" => "N",
				"SET_LAST_MODIFIED" => "N",
				"SET_META_DESCRIPTION" => "N",
				"SET_META_KEYWORDS" => "N",
				"SET_STATUS_404" => "N",
				"SET_TITLE" => "N",
				"SHOW_404" => "N",
				"SORT_BY1" => "SORT",
				"SORT_BY2" => "ID",
				"SORT_ORDER1" => "ASC",
				"SORT_ORDER2" => "ASC",
				"STRICT_SECTION_CHECK" => "N"
			)
		);?>
	</div>
	<div class="header-bottom">
		<div class="header-catalog">
			<button
				type="button"
				class="header-catalog__button"
			>
				Каталог товаров
			</button>
		</div>
		<?$APPLICATION->IncludeComponent(
			"arturgolubev:search.title",
			"main_suggest",
			Array(
				"CATEGORY_0" => array("no"),
				"CATEGORY_0_TITLE" => "",
				"CATEGORY_0_iblock_1c_catalog" => array(),
				"CATEGORY_0_iblock_aspro_scorp_content" => array("all"),
				"CATEGORY_1" => array(),
				"CATEGORY_1_TITLE" => GetMessage("S_CATALOG"),
				"CATEGORY_1_iblock_aspro_scorp_catalog" => array("all"),
				"CATEGORY_OTHERS_TITLE" => "",
				"CHECK_DATES" => "Y",
				"CONTAINER_ID" => "title-search",
				"CONVERT_CURRENCY" => "N",
				"INPUT_ID" => "title-search-input",
				"NUM_CATEGORIES" => "1",
				"ORDER" => "date",
				"PAGE" => SITE_DIR."search/",
				"PREVIEW_HEIGHT" => "25",
				"PREVIEW_TRUNCATE_LEN" => "",
				"PREVIEW_WIDTH" => "25",
				"PRICE_CODE" => array(),
				"PRICE_VAT_INCLUDE" => "Y",
				"THEME_CLASS" => "red",
				"SHOW_INPUT" => "Y",
				"SHOW_OTHERS" => "Y",
				"SHOW_PREVIEW" => "Y",
				"TOP_COUNT" => "10",
				"USE_LANGUAGE_GUESS" => "Y",
				"INPUT_PLACEHOLDER" => "Поиск по партномеру среди 12 000 000 млн товаров"
			)
		);?>
		<nav class="header-links">
			<ul>
				<li>
					<a href="/specification/">
						<svg
							width="28"
							height="28"
							viewBox="0 0 28 28"
							fill="none"
							xmlns="http://www.w3.org/2000/svg"
						>
							<path
								d="M21.0381 19.3881L26.0327 24.3827L24.3828 26.0326L19.3882 21.038C17.5921 22.4745 15.3135 23.3333 12.8334 23.3333C8.7087 23.3333 5.14135 20.958 3.42392 17.5H7.00004H10.5L8.97867 20.0356C10.1267 20.651 11.4391 21 12.8334 21C15.0449 21 17.0504 20.1221 18.5206 18.6955L18.6955 18.5206C20.1221 17.0504 21 15.0449 21 12.8333C21 12.0225 20.882 11.2393 20.6622 10.5H23.0734C23.2435 11.2504 23.3334 12.0314 23.3334 12.8333C23.3334 15.3134 22.4746 17.592 21.0381 19.3881ZM22.2428 8.16666H15.1667L16.688 5.63105C15.54 5.01564 14.2277 4.66666 12.8334 4.66666C8.32129 4.66666 4.66671 8.32125 4.66671 12.8333C4.66671 13.6442 4.78474 14.4273 5.00457 15.1667H2.5933C2.42318 14.4163 2.33337 13.6353 2.33337 12.8333C2.33337 7.03208 7.03212 2.33333 12.8334 2.33333C16.958 2.33333 20.5254 4.70863 22.2428 8.16666Z"
								fill="#071C2F"
							/>
						</svg>
						<p>Поиск товара</p>
					</a>
				</li>
				<li>
					<?=\Kdelo\Chip\Site::ShowFavoriteLink();?>
				</li>
				<li>
					<?=\Kdelo\Chip\Site::showBasketLink("header-cart");?>
				</li>
			</ul>
		</nav>
	</div>
</div>