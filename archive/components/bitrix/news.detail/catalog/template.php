<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);

$price = 0;//$arResult['PROPERTIES']['MIN_PRICE']['VALUE'];

$dataItem = Kdelo\Chip\Site::getDataItem($arResult);

$artNumber = getArtNumber($arItem);
	
$minQuantity = (int)$arResult['PROPERTIES']['MIN_QUANTITY']['VALUE'] ?: 1;
$stepQuantity = (int)$arResult['PROPERTIES']['QUANTITY_STEP']['VALUE'] ?: 1;
?>
<?php
// add to viewed
Kdelo\Chip\Site::addViewed([
	'ITEM' => $arResult,
]);
?>
<section class="product<?if($price):?> product-with-price<?endif;?> js-popup-block">
	<div class="container">
		<div class="product-top" data-item="<?=$dataItem; ?>">
			<div class="product-slider slider-product js-detail-img">
				<?if($arResult['DETAIL_PICTURE']):?>
				<div class="product-slide">
					<img
						class="detail-info__image"
						src="<?=$arResult['DETAIL_PICTURE']['SRC'];?>"
						alt="<?=$arResult['DETAIL_PICTURE']['ALT'];?>"
					/>
				</div>
				<?elseif($arResult['PREVIEW_PICTURE']):?>
				<div class="product-slide">
					<img
						class="detail-info__image"
						src="<?=$arResult['PREVIEW_PICTURE']['SRC'];?>"
						alt="<?=$arResult['PREVIEW_PICTURE']['ALT'];?>"
					/>
				</div>
				<?else:?>
				<div class="product-slide">
					<img
						class="detail-info__image"
						src="<?=SITE_TEMPLATE_PATH;?>/images/noimage_product.png"
						alt="Картинка товара по умолчанию"
					/>
				</div>
				<?endif;?>
			</div>
			<div class="product-info buy_block">
				<h1 class="js-popup-title">
					<?=$arResult['NAME'];?>
				</h1>
				<div class="product-details">
					<ul class="product-list">
						<?if($arResult['PROPERTIES']['PROIZVODITEL']['VALUE']):?>
						<li>
							<p>Производитель:</p>
							<span><?=strip_tags(is_array($arResult['PROPERTIES']['PROIZVODITEL']['VALUE']) ? implode(", ", (is_array($arResult['DISPLAY_PROPERTIES']['PROIZVODITEL']['DISPLAY_VALUE']) ? $arResult['DISPLAY_PROPERTIES']['PROIZVODITEL']['DISPLAY_VALUE'] : [$arResult['DISPLAY_PROPERTIES']['PROIZVODITEL']['DISPLAY_VALUE']])) : $arResult['DISPLAY_PROPERTIES']['PROIZVODITEL']['DISPLAY_VALUE'])?></span>
						</li>
						<?endif;?>
						<?if($arResult['DETAIL_TEXT']):?>
						<li>
							<p>Описание:</p>
							<span><?=$arResult['DETAIL_TEXT'];?></span>
						</li>
						<?endif;?>
					</ul>
					<?if($price && $arResult['PROPERTIES']['PRICES']['VALUE']):?>
					<div class="wholesale">
						<?foreach($arResult['PROPERTIES']['PRICES']['VALUE'] AS $index => $_price):?>
						<p><b><?=formatCurrency((float)$_price);?></b> – от <?=(int)$arResult['PROPERTIES']['PRICES']['DESCRIPTION'][$index];?> шт</p>
						<?endforeach;?>
					</div>
					<?endif;?>
				</div>
				<div class="ui item-action in_cart">
					<div class="count">
						<button
							type="button"
							class="count-button minus"
						>
							<svg
								width="24"
								height="24"
								viewBox="0 0 24 24"
								fill="none"
								xmlns="http://www.w3.org/2000/svg"
							>
								<path
									d="M20 13H4C3.73478 13 3.48043 12.8946 3.29289 12.7071C3.10536 12.5196 3 12.2652 3 12C3 11.7348 3.10536 11.4804 3.29289 11.2929C3.48043 11.1054 3.73478 11 4 11H20C20.2652 11 20.5196 11.1054 20.7071 11.2929C20.8946 11.4804 21 11.7348 21 12C21 12.2652 20.8946 12.5196 20.7071 12.7071C20.5196 12.8946 20.2652 13 20 13Z"
									fill="#E6332A"
								/>
							</svg>
						</button>
						<span class="count-input" data-ratio="<?=$stepQuantity;?>"><?=$minQuantity;?></span>
						<button
							type="button"
							class="count-button plus"
						>
							<svg
								width="24"
								height="24"
								viewBox="0 0 24 24"
								fill="none"
								xmlns="http://www.w3.org/2000/svg"
							>
								<path
									d="M12.75 11.25V5C12.75 4.80109 12.671 4.61032 12.5303 4.46967C12.3897 4.32902 12.1989 4.25 12 4.25C11.8011 4.25 11.6103 4.32902 11.4697 4.46967C11.329 4.61032 11.25 4.80109 11.25 5V11.25H5C4.80109 11.25 4.61032 11.329 4.46967 11.4697C4.32902 11.6103 4.25 11.8011 4.25 12C4.25 12.1989 4.32902 12.3897 4.46967 12.5303C4.61032 12.671 4.80109 12.75 5 12.75H11.25V19C11.2526 19.1981 11.3324 19.3874 11.4725 19.5275C11.6126 19.6676 11.8019 19.7474 12 19.75C12.1989 19.75 12.3897 19.671 12.5303 19.5303C12.671 19.3897 12.75 19.1989 12.75 19V12.75H19C19.1989 12.75 19.3897 12.671 19.5303 12.5303C19.671 12.3897 19.75 12.1989 19.75 12C19.7474 11.8019 19.6676 11.6126 19.5275 11.4725C19.3874 11.3324 19.1981 11.2526 19 11.25H12.75Z"
									fill="#E6332A"
								/>
							</svg>
						</button>
					</div>
					<button
						type="button"
						data-action="basket"
						data-id="<?=(int)$arResult['ID'];?>"
						data-ratio="<?=$stepQuantity;?>"
						data-float_ratio=""
						data-quantity="<?=$minQuantity;?>"
						data-max="9999999"
						data-props=""
						data-add_props="N"
						data-part_props="N"
						data-empty_props="Y"
						data-offers=""
						title="В корзину"
						data-title="В корзину"
						data-title_added="Уже в корзине"
						data-notice="1"
						class="add-cart js-item-action to_cart"
					>
						В корзину
					</button>
					<a
						href="/cart/"
						class="add-cart add-cart_link"
					>
						Уже в корзине
					</a>
					<button
						type="button"
						data-action="favorite"
						data-id="<?=(int)$arResult['ID'];?>"
						title="В избранное"
						data-title="В избранное"
						data-title_added="В избранном"
						data-notice="1"
						class="add-favorites js-item-action"
						><svg
							width="28"
							height="28"
							viewBox="0 0 28 28"
							fill="none"
							xmlns="http://www.w3.org/2000/svg"
						>
							<path
								d="M14.0018 5.28329C16.7423 2.82333 20.9773 2.905 23.617 5.55025C26.2568 8.19551 26.3475 12.4098 23.8923 15.1585L14.0005 25.0658L4.10893 15.1585C1.65387 12.4098 1.74564 8.18885 4.38424 5.55025C7.02581 2.90868 11.2534 2.81968 14.0018 5.28329ZM21.9655 7.19845C20.2165 5.44593 17.3928 5.37485 15.5605 7.01968L14.0029 8.41778L12.4444 7.02078C10.6068 5.37363 7.78822 5.44609 6.03415 7.20017C4.29612 8.9382 4.20886 11.7219 5.81057 13.5604L14.0005 21.7634L22.1908 13.5604C23.7931 11.7212 23.7061 8.94279 21.9655 7.19845Z"
								fill="#071C2F"
							/>
						</svg>
						<img
							src="<?=SITE_TEMPLATE_PATH;?>/images/icons/hart-active.svg"
							alt="иконка"
						/>
					</button>
				</div>
				<div class="information">
					<?if(!$price):?>
					<p>
						<b
							>Добавьте в корзину чтобы запросить
							цену</b
						>
					</p>
					<?else:?>
					<p class="information-price"><?=formatCurrency((float)$price);?></p>
					<?endif;?>
					<span>Мин.заказ <?=$minQuantity;?> шт, кратно <?=$stepQuantity;?></span>
				</div>
			</div>
		</div>
		<div class="product-center mt-80">
			<div class="subtitle-row">
				<h4>Характеристики</h4>
			</div>
			<table class="product-characteristics">
				<?foreach($arParams['CHARS'] AS $propCpde):
				if(!array_key_exists($propCpde, $arResult['PROPERTIES']))continue;
				if(!$arResult['PROPERTIES'][$propCpde]['VALUE'])continue;
				?>
				<tr>
					<td><?=$arResult['PROPERTIES'][$propCpde]['NAME'];?>:</td>
					<td><?=$arResult['PROPERTIES'][$propCpde]['VALUE'];?></td>
				</tr>
				<?endforeach;?>
				<?if($arResult['PROPERTIES']['CHARS']['VALUE']):?>
				<?foreach($arResult['PROPERTIES']['CHARS']['VALUE'] AS $index => $charValue):?>
					<tr>
						<td><?=$arResult['PROPERTIES']['CHARS']['DESCRIPTION'][$index];?></td>
						<td><?=$charValue;?></td>
					</tr>
				<?endforeach;?>
				<?endif;?>
				
			</table>
		</div>
		<?if($arResult['PROPERTIES']['DOC']['VALUE']):
		$arFile = \CFile::GetFileArray($arResult['PROPERTIES']['DOC']['VALUE']);
		?>
		<div class="product-bottom mt-80">
			<div class="subtitle-row">
				<h4>Техническая документация</h4>
			</div>
			<ul class="product-documents">
				<li>
					<a
						href="<?=$arFile['SRC'];?>"
						download
					>
						<img
							src="<?=SITE_TEMPLATE_PATH;?>/images/icons/pdf.svg"
							alt="иконка"
						/>
						<div>
							<p><?=$arFile['ORIGINAL_NAME'];?></p>
							<span><?=formatSize($arFile['FILE_SIZE'], 0);?></span>
						</div>
					</a>
				</li>
			</ul>
		</div>
		<?endif;?>
	</div>
</section>