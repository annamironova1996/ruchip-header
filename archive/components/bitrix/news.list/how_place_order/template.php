<?php

if(!$arResult['ITEMS'])return;?>
<section class="blocks blocks-with-nums">
	<div class="container">
		<div class="blocks-list">
			<?foreach($arResult['ITEMS'] AS $index => $arItem):?>
			<div class="block">
				<div class="block-num">
					<span><?=$index + 1;?></span>
				</div>
				<div class="block-info">
					<h5><?=$arItem['NAME'];?></h5>
					<?=$arItem['PREVIEW_TEXT'];?>
				</div>
			</div>
			<?endforeach;?>
		</div>
	</div>
</div>