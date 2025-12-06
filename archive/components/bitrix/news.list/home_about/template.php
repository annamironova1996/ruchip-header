<?php

if(!$arResult['ITEMS'])return;

$item = $arResult['ITEMS'][0];
?>

<section class="about-section">
	<div class="container">
		<div class="about-section__inner">
			<div class="about-section__content">
				<div class="title-row">
					<h2 class="about-section__title">
						<?=$item['NAME'];?>
					</h2>
				</div>
				<picture class="about-section__mobimage">
					<source
						media="(max-width: 992px)"
						srcset="<?=$item['PREVIEW_PICTURE']['SRC'];?>"
					/>
					<img class="lazy" width="<?=$item['PREVIEW_PICTURE']['WIDTH'];?>" height="<?=$item['PREVIEW_PICTURE']['HEIGHT'];?>" data-src="<?=$item['PREVIEW_PICTURE']['SRC'];?>" alt="<?=$item['PREVIEW_PICTURE']['ALT'];?>" />
				</picture>
				<div class="about-section__subtitle">
					<?=$item['PREVIEW_TEXT'];?>
				</div>
				<div class="about-section__text">
					<?=$item['DETAIL_TEXT'];?>
				</div>
				<?if($item['PROPERTIES']['COUNTERS']['VALUE']):?>
				<ul class="about-section__list">
					<?foreach($item['PROPERTIES']['COUNTERS']['VALUE'] AS $index => $value):?>
					<li>
						<span><?=$value;?></span>
						<p><?=$item['PROPERTIES']['COUNTERS']['DESCRIPTION'][$index];?></p>
					</li>
					<?endforeach;?>
				</ul>
				<?endif;?>
				<a
					href="/about/"
					class="blue-btn max-w"
					>Подробнее о компании</a
				>
			</div>
			<picture class="about-section__image">
				<source
					media="(min-width: 992px)"
					srcset="<?=$item['DETAIL_PICTURE']['SRC'];?>"
				/>
				<img src="<?=$item['DETAIL_PICTURE']['SRC'];?>" alt="<?=$item['DETAIL_PICTURE']['ALT'];?>" />
			</picture>
		</div>
	</div>
</section>