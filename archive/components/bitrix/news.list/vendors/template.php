<?php

if(!$arResult['ITEMS'])return;
?>
<section class="suppliers gray-section">
	<div class="container">
		<div class="title-row">
			<h2>Наши поставщики</h2>
			<a
				href="/catalog/"
				class="red"
			>
				<span>Перейти в каталог</span>
				<svg
					width="24"
					height="24"
					viewBox="0 0 24 24"
					fill="none"
					xmlns="http://www.w3.org/2000/svg"
				>
					<path
						d="M1.99977 13.0001L1.99963 11.0002H18.1715L14.2218 7.05044L15.636 5.63623L22 12.0002L15.636 18.3642L14.2218 16.9499L18.1716 13.0002L1.99977 13.0001Z"
						fill="#E6332A"
					/></svg
			></a>
		</div>
		<div class="suppliers-list">
			<?foreach($arResult['ITEMS'] AS $arItem):?>
			<a
				title="<?=$arItem['NAME'];?>"
				href="<?=$arItem['DETAIL_PAGE_URL'];?>"
				target="_blank"
				class="supplier"
			>
				<img
					src="<?=$arItem['PREVIEW_PICTURE']['SRC'];?>"
					alt="<?=$arItem['PREVIEW_PICTURE']['ALT'];?>"
				/>
			</a>
			<?endforeach;?>
		</div>
	</div>
</section>