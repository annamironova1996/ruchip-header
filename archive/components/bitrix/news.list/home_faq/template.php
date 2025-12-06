<?php

if(!$arResult['ITEMS'])return;?>
<section class="faq">
	<div class="container">
		<div class="title-row">
			<h2>Вопросы и ответы</h2>
		</div>
		<div class="faq-inner">
			<?foreach($arResult['ITEMS'] AS $index => $arItem):?>
			<div data-id="<?=$arItem["ID"];?>" class="faq-item bg-gradient">
				<p class="faq-question">
					<?=$arItem["NAME"];?>
				</p>
				<div class="faq-answer">
					<?=$arItem["PREVIEW_TEXT"];?>
				</div>
			</div>
			<?endforeach;?>
		</div>
	</div>
</section>