<?php

if(!$arResult['ITEMS'])return;?>
<div class="main-section__cards" id="mobileSlider" style="height:850px;">
	<?foreach($arResult['ITEMS'] AS $index => $arItem):?>
	<div
		data-id="<?=$arItem["ID"];?>"
		class="main-section__card<?if($index > 0):?> toggle<?endif;?><?if($index == 1):?> active<?endif;?>"
		<?if($index > 0):?>
		style="background-color:<?=$arItem["PROPERTIES"]["COLOR"]["VALUE"];?>"
        data-image="<?=$arItem["PREVIEW_PICTURE"]["SRC"];?>"
		<?else:?>
		style="
			background-image: url('<?=$arItem["PREVIEW_PICTURE"]["SRC"];?>');
		"
		<?endif;?>
	>
		<div class="main-section__card-info">
			<?if($index):?><h2><?else:?><h1><?endif;?>
				<?=$arItem["NAME"];?>
			<?if($index):?></h2><?else:?></h1><?endif;?>
			<?=$arItem["PREVIEW_TEXT"];?>
		</div>
		<?if($arItem["PROPERTIES"]["LINK"]["VALUE"]):?>
		<a
			href="<?=$arItem["PROPERTIES"]["LINK"]["VALUE"];?>"
			class="blue-btn"
			><?=$arItem["PROPERTIES"]["LINK_TEXT"]["~VALUE"] ?: "Перейти";?></a
		>
		<?endif;?>
		<?if($index):?>
		<span class="main-section__card-num"
			><?=sprintf("%02d", $index);?> <b></b
		></span>
		<?endif;?>
	</div>
	<?endforeach;?>
</div>
<script>(function(){document.querySelector('#mobileSlider').style.height='auto';})();</script>