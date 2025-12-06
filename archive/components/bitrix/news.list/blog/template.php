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

if(!$arResult["ITEMS"])return;
?>

<div itemscope itemtype="http://schema.org/Blog">
<meta itemprop="description" content="<?=$arResult["NAME"];?>" />
<div class="blog-cards blog-page-cards">
<?foreach($arResult["ITEMS"] as $arItem):?>
	<?
	$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
	$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

	$title = $arItem['IPROPERTY_VALUES']['ELEMENT_PREVIEW_PICTURE_FILE_TITLE'] ?: $arItem['NAME'];
	$alt = $arItem['IPROPERTY_VALUES']['ELEMENT_PREVIEW_PICTURE_FILE_ALT'] ?: $arItem['PREVIEW_PICTURE']['ALT'];
	?>
	<article class="blog-card" itemprop="blogPosts" itemscope itemtype="http://schema.org/BlogPosting" data-id="<?=$arItem['ID'];?>">
		<meta itemprop="datePublished" content="<?=date("Y-m-d\TH:i:sP", strtotime($arItem['ACTIVE_FROM']));?>" />
		<meta itemprop="description" content="<?=$arItem['PREVIEW_TEXT'];?>" /> 
		<meta itemprop="author" content="РуЧип" /> 
		<?if($arItem['PREVIEW_PICTURE']):?>
		<a href="<?=$arItem['DETAIL_PAGE_URL'];?>" title="<?=$arItem['NAME'];?>" class="blog-card__image" >
		<img
			itemprop="image"
			src="<?=$arItem['PREVIEW_PICTURE']['SRC'];?>"
			title="<?=$arItem['NAME'];?>"
			alt="<?=$alt;?>"
		/>
		</a>
		<?endif;?>
		<div class="blog-card__content">
			<span class="blog-card__content-datetime"><?=$arItem['DISPLAY_ACTIVE_FROM'];?></span>
			<a href="<?=$arItem['DETAIL_PAGE_URL'];?>" title="<?=$arItem['NAME'];?>" class="blog-card__content-title">
				<h4><?=$arItem['NAME'];?></h4>
			</a>
			<div class="blog-card__content-text">
				<p>
					<?=$arItem['PREVIEW_TEXT'];?>
				</p>
			</div>
		</div>
		<div itemprop="publisher" itemscope itemtype="https://schema.org/Organization">
			<div itemprop="logo" itemscope itemtype="https://schema.org/ImageObject">
				<meta itemprop="url image" content="https://ruchips.ru/local/templates/ruchips/images/header-logo.webp"> 
			</div>
			<meta itemprop="name" content="РуЧип"> 
			<meta itemprop="address" content="<?=getAddress();?>" />
			<meta itemprop="telephone" content="<?=getPhone();?>" />	
		</div>
		<meta itemprop="dateModified" content="<?=date("Y-m-d\TH:i:sP", strtotime($arItem['TIMESTAMP_X']));?>">
		<meta itemscope itemprop="mainEntityOfPage" itemType="https://schema.org/WebPage" itemid="https://<?=SITE_SERVER_NAME.$arItem['DETAIL_PAGE_URL'];?>"/>
	</article>
<?endforeach;?>
</div>
<?if($arParams["DISPLAY_BOTTOM_PAGER"]):?>
	<?=$arResult["NAV_STRING"]?>
<?endif;?>
</div>