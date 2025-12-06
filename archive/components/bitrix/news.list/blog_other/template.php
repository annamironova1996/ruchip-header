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
<section class="blog">
	<div class="container">
		<div class="title-row">
			<h2>Читайте так же</h2>
		</div>
		<div class="blog-cards">
		<?foreach($arResult["ITEMS"] as $arItem):?>
		<?
		$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
		$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

		$title = $arItem['IPROPERTY_VALUES']['ELEMENT_PREVIEW_PICTURE_FILE_TITLE'] ?: $arItem['NAME'];
		$alt = $arItem['IPROPERTY_VALUES']['ELEMENT_PREVIEW_PICTURE_FILE_ALT'] ?: $arItem['PREVIEW_PICTURE']['ALT'];
		?>
		<article class="blog-card">
			<a data-id="<?=$arItem['ID'];?>"
			title="<?=htmlspecialcharsEx($arItem['NAME']);?>"
			href="<?=$arItem['DETAIL_PAGE_URL'];?>" class="blog-card__image"
				><img src="<?=$arItem['PREVIEW_PICTURE']['SRC'];?>" alt="<?=$arItem['PREVIEW_PICTURE']['ALT'];?>"
			/></a>
			<div class="blog-card__content">
				<span class="blog-card__content-datetime"><?=$arItem['DISPLAY_ACTIVE_FROM'];?></span>
				<a href="<?=$arItem['DETAIL_PAGE_URL'];?>" class="blog-card__content-title">
					<h4><?=$arItem['NAME'];?></h4>
				</a>
				<div class="blog-card__content-text">
					<p>
						<?=$arItem['PREVIEW_TEXT'];?>
					</p>
				</div>
			</div>
		</article>
		<?endforeach;?>
		</div>
	</div>
</section>