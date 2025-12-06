<?php

if(!$arResult['ITEMS'])return;
?>
<section class="certificates">
	<div class="container">
		<div class="title-row title-center">
			<h2>Сертификаты</h2>
			<div class="slider-buttons">
				<button
					type="button"
					class="slider-button slider-button-prev bg-gradient"
				>
					<svg
						width="28"
						height="28"
						viewBox="0 0 28 28"
						fill="none"
						xmlns="http://www.w3.org/2000/svg"
					>
						<path
							d="M25.6668 12.8337L25.667 15.167L6.79978 15.167L11.4078 19.775L9.75786 21.4249L2.33319 14.0003L9.75786 6.57563L11.4078 8.22565L6.79966 12.8336L25.6668 12.8337Z"
							fill="#071C2F"
						/>
					</svg>
				</button>
				<button
					type="button"
					class="slider-button slider-button-next bg-gradient"
				>
					<svg
						width="28"
						height="28"
						viewBox="0 0 28 28"
						fill="none"
						xmlns="http://www.w3.org/2000/svg"
					>
						<path
							d="M2.33317 15.1667L2.33301 12.8335H21.2002L16.5922 8.22547L18.2421 6.57556L25.6668 14.0002L18.2421 21.4249L16.5922 19.7748L21.2003 15.1669L2.33317 15.1667Z"
							fill="#071C2F"
						/>
					</svg>
				</button>
			</div>
		</div>
		<div class="certificates-list images-magnific">
			<?foreach($arResult['ITEMS'] AS $arItem):?>
			<a
				class="certificates-item bg-gradient"
				title="<?=$arItem['NAME'];?>"
				href="<?=$arItem['PREVIEW_PICTURE']['SRC'];?>"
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