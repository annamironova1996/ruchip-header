<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
    die();


use Bitrix\Main\Page\Asset;
use Bitrix\Main\Localization\Loc;

global $USER;
global $is404;

// CAjax::Init();
if($APPLICATION->GetCurPage(false) !== '/proizvodstvo-pechatnykh-plat/')
{
	CJSCore::Init([
		'jquery3',
		'core',
		'currency',
		'ajax',
		'fx',
	]);
}

$curPage = $APPLICATION->GetCurPage(false);
$isHomePage = $APPLICATION->GetCurPage(false) === "/";
$hideH1 = $APPLICATION->GetDirProperty('HIDE_H1') === "Y";
$textPage = $APPLICATION->GetDirProperty('TEXT_PAGE') === "Y";
$isAuth = $USER->IsAuthorized();
Loc::loadMessages(__FILE__);

$is404 = defined('ERROR_404') && ERROR_404 === 'Y';

if(!checkIndexBot())
{
	Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/css/fonts.css");
}
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/css/jquery.mCustomScrollbar.min.css");
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/css/magnific-popup.css");
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/css/slick.css");
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/css/template_styles.css");
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/css/styles.css");
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/css/notice.css");
Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/css/custom.css");

if(!checkIndexBot())
{
	Asset::getInstance()->addJs("https://api-maps.yandex.ru/v3/?apikey=cf676914-d3d9-4d2f-bc7a-a61706dde8fd&lang=ru_RU");
	Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/customization.js");
	Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/jquery.mCustomScrollbar.concat.min.js");
		
}
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/jquery.validate.min.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/jquery.magnific-popup.min.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/jquery.uniform.min.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/slick.min.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/imask.min.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/custom.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/app.js");
if(!$isHomePage && !checkIndexBot())
{
	Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/notice.js");
	Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/item-action.js");
}
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/js/index.js");

$arSiteOptions = include("site_options.php");
$canonicalUrl = "https://" . SITE_SERVER_NAME . ($APPLICATION->GetCurPage(false) !== '/' ? $APPLICATION->GetCurPage(false) : '');
?>
<!DOCTYPE html>
<html lang="<?= LANGUAGE_ID ?>">
<head>
	<? global $APPLICATION; ?>
	<? IncludeTemplateLangFile(__FILE__); ?>
	<meta charset="UTF-8" />
	<meta
		name="viewport"
		content="width=device-width, initial-scale=1.0"
	/>
	<title><? $APPLICATION->ShowTitle(); ?></title>
	<? Asset::getInstance()->addString('<script>BX.message(' . CUtil::PhpToJSObject($MESS, false) . ')</script>', true); ?>
	<script data-skip-moving="true">
		var arSiteOptions = <?= CUtil::PhpToJSObject($arSiteOptions, false); ?>;
	</script>
	<link rel="canonical" href="<?=$canonicalUrl;?>" />
	<?if(!checkIndexBot()):?>
	<script data-skip-moving="true" src="https://www.google.com/recaptcha/api.js?render=<?=RECAPTCHA_PUBLIC_KEY;?>"></script>
	<?endif;?>
	<?
	Kdelo\Chip\Site::Start();
	$APPLICATION->ShowCSS();
	$APPLICATION->ShowHeadStrings();
	$APPLICATION->ShowMeta('description');
	?>
	<?php $APPLICATION->ShowHeadScripts(); ?>
<link rel="icon" type="image/png" href="/favicon-96x96.png" sizes="96x96" />
<link rel="icon" type="image/svg+xml" href="/favicon.svg" />
<link rel="shortcut icon" href="/favicon.ico" />
<link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png" />
<meta name="apple-mobile-web-app-title" content="ruchips.ru" />
<link rel="manifest" href="/site.webmanifest" />
</head>
<body>
	<div id="adminPanel"><? $APPLICATION->ShowPanel(); ?></div>
	<header class="header">
		<div class="container">
			<div class="header-wrapper">
				<?
				include "blocks/header_mobile.php";
				include "blocks/header_mobile_menu.php";
				//include "blocks/header_mobile_search.php";
				include "blocks/header_mobile_inner.php";
				?>
			</div>
		</div>
		<div class="header-catalog__menu-inner">
			<? $APPLICATION->IncludeComponent(
				"bitrix:menu",
				"catalog",
				array(
					"ROOT_MENU_TYPE" => "catalog",
					"MENU_CACHE_TYPE" => "A",
					"MENU_CACHE_TIME" => "86400000",
					"MENU_CACHE_USE_GROUPS" => "N",
					"MENU_CACHE_GET_VARS" => array(),
					"CACHE_SELECTED_ITEMS" => "N",
					"MAX_LEVEL" => 4,
					"CHILD_MENU_TYPE" => "",
					"USE_EXT" => "Y",
					"DELAY" => "N",
					"ALLOW_MULTI_SELECT" => "N"
				),
				false
			); ?>
		</div>
	</header>
	<main class="main">
	<?$APPLICATION->IncludeComponent(
		"bitrix:main.include",
		"",
		Array(
			"AREA_FILE_RECURSIVE" => "Y",
			"AREA_FILE_SHOW" => "sect",
			"AREA_FILE_SUFFIX" => "top",
			"EDIT_TEMPLATE" => ""
		)
	);?>
	<?if($isHomePage):?>
	<section class="main-section">
		<div class="container">
			<div class="main-section__inner">
				<?$APPLICATION->IncludeComponent(
					"bitrix:news.list",
					isMobile() ? "home_slider_mobile" : "home_slider",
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
						"FIELD_CODE" => array("ID", "NAME", "SORT", "PREVIEW_TEXT", "PREVIEW_PICTURE"),
						"FILTER_NAME" => "",
						"HIDE_LINK_WHEN_NO_DETAIL" => "N",
						"IBLOCK_ID" => "3",
						"IBLOCK_TYPE" => "content",
						"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
						"INCLUDE_SUBSECTIONS" => "Y",
						"MESSAGE_404" => "",
						"NEWS_COUNT" => "20",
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
						"PROPERTY_CODE" => array("LINK", "LINK_TEXT", ""),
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
				<?
				global $arTeasersFilter;
				$arTeasersFilter = [
					'IBLOCK_SECTION_ID' => false
				];
				$APPLICATION->IncludeComponent(
					"bitrix:news.list",
					"home_teasers",
					Array(
						"ACTIVE_DATE_FORMAT" => "j M Y",
						"ADD_SECTIONS_CHAIN" => "N",
						"AJAX_MODE" => "N",
						"AJAX_OPTION_ADDITIONAL" => "",
						"AJAX_OPTION_HISTORY" => "N",
						"AJAX_OPTION_JUMP" => "N",
						"AJAX_OPTION_STYLE" => "N",
						"CACHE_FILTER" => "Y",
						"CACHE_GROUPS" => "N",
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
						"FIELD_CODE" => array("ID", "NAME", "SORT", "PREVIEW_TEXT", "PREVIEW_PICTURE"),
						"FILTER_NAME" => "arTeasersFilter",
						"HIDE_LINK_WHEN_NO_DETAIL" => "N",
						"IBLOCK_ID" => "4",
						"IBLOCK_TYPE" => "content",
						"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
						"INCLUDE_SUBSECTIONS" => "N",
						"MESSAGE_404" => "",
						"NEWS_COUNT" => "3",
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
						"PROPERTY_CODE" => array("LINK", "ICON", ""),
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
	<?else:?>
	<? $APPLICATION->IncludeComponent("bitrix:breadcrumb", "main", array(
		"START_FROM" => "0",
		"PATH" => "",
		"SITE_ID" => "s1"
	)); ?>
	<?if(!$hideH1):?>
	<div class="container">
		<div class="title-row2">
			<h1><? $APPLICATION->ShowTitle(false); ?></h1>
		</div>
	</div>
	<?endif;?>
	<?endif;?>
	<?if($textPage):?>
	<div class="text-page">
	<div class="container">
	<?endif;?>
	<?Kdelo\Chip\Site::checkRestartBuffer();?>
