<?php

if(!$arResult['ITEMS'])return;?>
<section class="blocks blocks-with-icons product-blocks grid">
	<div class="container">
		<div class="blocks-list">
			<?foreach($arResult['ITEMS'] AS $index => $arItem):
			$icon = $arItem['PROPERTIES']['ICON']['VALUE']
			? \CFile::GetPath($arItem['PROPERTIES']['ICON']['VALUE'])
			: null;
			?>
			<div class="block grid-item">
				<div class="block-icon">
					<?if($icon):?>
					<img
						width="35"
						height="35"
						src="<?=$icon;?>"
						alt="Иконка <?=htmlspecialcharsEx($arItem['NAME']);?>"
					/>
					<?endif;?>
				</div>
				<div class="block-info">
					<h5><?=$arItem['NAME'];?></h5>
					<p>
						<?=$arItem['PREVIEW_TEXT'];?>
					</p>
				</div>
			</div>
			<?endforeach;?>
		</div>
	</div>
</section>