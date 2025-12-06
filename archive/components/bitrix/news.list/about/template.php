<?php

if(!$arResult['ITEMS'])return;

$item = $arResult['ITEMS'][0];
?>

<section class="info">
	<div class="container">
		<div class="info-inner">
			<div class="info-content">
				<?=$item['PREVIEW_TEXT'];?>
				<?=$item['DETAIL_TEXT'];?>
			</div>
		</div>
	</div>
</section>
<section class="blocks blocks-with-icons">
	<div class="container">
		<div class="blocks-list">
			<?if($item['ADVANTAGES']):?>
			<?foreach($item['ADVANTAGES'] AS $adv):?>
			<div class="block" data-id="<?=$adv['ID'];?>">
				<div class="block-icon">
					<img
						src="<?=$adv['ICON']['SRC'];?>"
						alt="<?=$adv['ICON']['ALT'];?>"
					/>
				</div>
				<div class="block-info">
					<h5>
						<?=$adv['NAME'];?>
					</h5>
					<p>
						<?=$adv['PREVIEW_TEXT'];?>
					</p>
				</div>
			</div>
			<?endforeach;?>
			<?endif;?>
			<?$APPLICATION->IncludeFile(SITE_DIR."include/specification_block.php", Array(
				"WRAP_CLASS" => "offer-bg banner-col banner",
			), Array(
					"MODE" => "php",
					"NAME" => "",
					"TEMPLATE" => "include_area.php",
				)
			);?>
		</div>
	</div>
</section>