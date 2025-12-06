<?php

if(!$arResult['ITEMS'])return;

$arItem = $arResult['ITEMS'][0];
?>
<section class="seo" data-id="<?=$arItem["ID"];?>">
	<div class="container">
		<?if($arItem["PROPERTIES"]['TITLE']['VALUE']):?>
		<div class="title-row">
			<h2><?=$arItem["PROPERTIES"]['TITLE']['VALUE'];?></h2>
		</div>
		<?endif;?>
		<div class="seo-content bg">
			<?if($arItem["PROPERTIES"]['PREVIEW_TEXT']['VALUE'] && $arItem["PROPERTIES"]['PREVIEW_TEXT']['VALUE']['TEXT']):?>
				<?=$arItem["PROPERTIES"]['PREVIEW_TEXT']['~VALUE']['TEXT'];?>
			<?endif;?>
			<?if($arItem['PREVIEW_TEXT'] || $arItem['PREVIEW_PICTURE']):?>
			<div class="seo-grid">
				<?if($arItem['PREVIEW_TEXT']):?>
				<div class="seo-grid__text">
					<?=$arItem['PREVIEW_TEXT'];?>
				</div>
				<?endif;?>
				<?if($arItem['PREVIEW_PICTURE']):?>
				<div class="seo-image">
					<img src="<?=$arItem['PREVIEW_PICTURE']['SRC'];?>" alt="<?=$arItem['PREVIEW_PICTURE']['ALT'];?>" />
				</div>
				<?endif;?>
			</div>
			<?endif;?>
			<?if($arItem['DETAIL_TEXT']):?>
			<div class="seo-text">
				<?=$arItem['DETAIL_TEXT'];?>
			</div>
			<?endif;?>
		</div>
		<button type="button" class="blue-btn seo-btn">Развернуть</button>
	</div>
</section>