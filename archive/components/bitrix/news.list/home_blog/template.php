<?php

if(!$arResult['ITEMS'])return;?>
<section class="blog">
	<div class="container">
		<div class="title-row">
			<h2>Блог</h2>
			<a
				href="/blog/"
				class="red"
			>
				<span>Все статьи</span>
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
		<div class="blog-cards-slider">
			<?foreach($arResult['ITEMS'] AS $index => $arItem):?>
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