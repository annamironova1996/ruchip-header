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
<section class="article" itemscope itemtype="http://schema.org/Article">
	<meta itemprop="headline" content="title" />
	<meta itemprop="url" content="https://<?=SITE_SERVER_NAME.$arResult['DETAIL_PAGE_URL'];?>" />
	<meta itemscope itemprop="mainEntityOfPage" itemType="https://schema.org/WebPage" itemid="https://<?=SITE_SERVER_NAME.$arResult['DETAIL_PAGE_URL'];?>" content="<?=$arResult['NAME'];?>" />
	<meta itemprop="datePublished" content="<?=date("Y-m-d\TH:i:sP", strtotime($arItem['ACTIVE_FROM']));?>" />
    <meta itemprop="dateModified" content="<?=date("Y-m-d\TH:i:sP", strtotime($arItem['TIMESTAMP_X']));?>" />
    <meta itemprop="inLanguage" content="ru-RU" />
	<div class="container">
		<div
			class="article-banner"
			<?if($arResult['DETAIL_PICTURE']):?>style="background-image: url('<?=$arResult['DETAIL_PICTURE']['SRC'];?>')"<?endif;?>
		>
			<div class="article-banner__content">
				<span class="article-banner__date"><?=$arResult['DISPLAY_ACTIVE_FROM'];?></span>
				<h1 itemprop="name">
					<?=$arResult['NAME'];?>
				</h1>
			</div>
		</div>
		<div class="article-text" itemprop="articleBody">
			<?=$arResult['DETAIL_TEXT'];?>
		</div>
		<div itemprop="author" itemscope itemtype="http://schema.org/Person">
			<meta itemprop="name" content="РуЧип">
		</div>
		<div itemprop="publisher" itemscope itemtype="https://schema.org/Organization">
		<div itemprop="logo" itemscope itemtype="https://schema.org/ImageObject">
		<meta itemprop="url image" content="https://ruchips.ru/local/templates/ruchips/images/header-logo.webp"> 

		</div>
		<meta itemprop="name" content="РуЧип" />
		<meta itemprop="address" content="<?=getAddress();?>" />
		<meta itemprop="telephone" content="<?=getPhone();?>" />
		<meta itemprop="url" content="https://<?=SITE_SERVER_NAME;?>" />        
		</div>
		</div>
</section>