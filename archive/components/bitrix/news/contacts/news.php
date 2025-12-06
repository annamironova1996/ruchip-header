<?if(!checkIndexBot()):?>
<section class="contacts">
	<div class="container">
		<?if($arParams["TITLE"]):?>
		<div class="title-row">
			<h2><?=$arParams["TITLE"];?></h2>
		</div>
		<?endif;?>
		<div class="contacts-inner">
			<div class="contacts-info">
				<?$APPLICATION->IncludeComponent(
					"bitrix:news.list",
					"contacts",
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
						"FIELD_CODE" => array("ID", "NAME", "SORT", "PREVIEW_PICTURE", "ACTIVE_FROM"),
						"FILTER_NAME" => "",
						"HIDE_LINK_WHEN_NO_DETAIL" => "N",
						"IBLOCK_ID" => $arParams['IBLOCK_ID'],
						"IBLOCK_TYPE" => $arParams['IBLOCK_TYPE'],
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
						"PROPERTY_CODE" => $arParams['LIST_PROPERTY_CODE'],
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
				<!-- карта для моб версии -->
				<div class="map-mobile app" data-contacts_map><iframe src="https://yandex.ru/map-widget/v1/?z=12&ol=biz&oid=1449180441" width="100%" height="631" frameborder="0"></iframe></div>
				<a id="feedback"></a>
				<?$APPLICATION->IncludeComponent(
					"kdelo:form", "feedback",
					Array(
						"USE_RECAPTCHA" => "Y",
						"IBLOCK_TYPE" => "forms",
						"IBLOCK_ID" => 9,
						"AJAX_MODE" => "Y",
						"AJAX_OPTION_JUMP" => "N",
						"AJAX_OPTION_STYLE" => "N",
						"AJAX_OPTION_HISTORY" => "N",
						"CACHE_TYPE" => "A",
						"CACHE_TIME" => "100000",
						"AJAX_OPTION_ADDITIONAL" => "",
						"SUCCESS_MESSAGE" => '<p>Наш менеджер перезвонит вам в ближайшее время.</p>',
						"SEND_BUTTON_NAME" => "Отправить",
						"SEND_BUTTON_CLASS" => "btn btn-default",
						"DISPLAY_CLOSE_BUTTON" => "N",
						"POPUP" => "N",
						"CLOSE_BUTTON_NAME" => "",
						"CLOSE_BUTTON_CLASS" => "",
						"IS_PLACEHOLDER" => "Y",
						"FORM_CLASS" => "form border-form contacts-form"
					)
				);?>
			</div>
			<?$APPLICATION->IncludeComponent(
				"bitrix:news.list",
				"contacts_map",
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
					"FIELD_CODE" => array("ID", "NAME", "SORT", "PREVIEW_PICTURE", "ACTIVE_FROM"),
					"FILTER_NAME" => "",
					"HIDE_LINK_WHEN_NO_DETAIL" => "N",
					"IBLOCK_ID" => $arParams['IBLOCK_ID'],
					"IBLOCK_TYPE" => $arParams['IBLOCK_TYPE'],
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
					"PROPERTY_CODE" => $arParams['LIST_PROPERTY_CODE'],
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
	</div>
</section>
<?endif;?>