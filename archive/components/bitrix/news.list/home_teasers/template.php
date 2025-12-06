<?php

if(!$arResult['ITEMS'])return;?>
<div class="main-section__advantages">
	<?foreach($arResult['ITEMS'] AS $index => $arItem):
	$icon = $arItem['PROPERTIES']['ICON']['VALUE']
	? \CFile::GetPath($arItem['PROPERTIES']['ICON']['VALUE'])
	: null;
	?>
	<a
		data-id="<?=(int)$arItem['ID'];?>"
		href="<?=$arItem['PROPERTIES']['LINK']['VALUE'];?>"
		title="<?=htmlspecialcharsEx($arItem['NAME']);?>"
		class="main-section__advantage"
	>
		<div class="main-section__advantage-image">
			<?if($icon):?>
			<img
				width="35"
				height="35"
				src="<?=$icon;?>"
				alt="Иконка <?=htmlspecialcharsEx($arItem['NAME']);?>"
			/>
			<?endif;?>
		</div>
		<div class="main-section__advantage-info">
			<h5 class="main-section__advantage-title">
				<?=$arItem['NAME'];?>
				<svg
					width="24"
					height="24"
					viewBox="0 0 24 24"
					fill="none"
					xmlns="http://www.w3.org/2000/svg"
				>
					<path
						d="M1.99977 13.0001L1.99963 11.0002H18.1715L14.2218 7.05044L15.636 5.63623L22 12.0002L15.636 18.3642L14.2218 16.9499L18.1716 13.0002L1.99977 13.0001Z"
						fill="#071C2F"
					/>
				</svg>
			</h5>
			<p class="main-section__advantage-text">
				<?=$arItem['PREVIEW_TEXT'];?>
			</p>
		</div>
	</a>
	<?endforeach;?>
</div>