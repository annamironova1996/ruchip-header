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
?>
<div class="subcategory-list">
<?foreach($arResult["ITEMS"] as $arItem):?>
	<?
	$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
	$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
	
	$picture = SITE_TEMPLATE_PATH . "/images/noimage_product.png";
	$alt = $arItem['NAME'];
	if($arItem['PREVIEW_PICTURE'])
	{
		$picture = $arItem['PREVIEW_PICTURE']['SRC'];
	}
	else if($arItem['DETAIL_PICTURE'])
	{
		$picture = $arItem['DETAIL_PICTURE']['SRC'];
	}
	
	if($arItem['IPROPERTY_VALUES']['SECTION_PICTURE_FILE_ALT'])
	{
		$alt = $arItem['IPROPERTY_VALUES']['SECTION_PICTURE_FILE_ALT'];
	}
	
	$price = in_array('PROPERTY_CODE', $arParams['PROPERTY_CODE']) && $arItem['PROPERTIES']['MIN_PRICE']['VALUE'];
	$props = [];
	
	if($arItem['PROPERTIES']['PROIZVODITEL']['VALUE'] && $arResult['VENDORS'])
	{
		$arItemVendors = [];
		foreach($arItem['PROPERTIES']['PROIZVODITEL']['VALUE'] AS $vendorId)
		{
			if(!array_key_exists($vendorId, $arResult['VENDORS']))continue;
			
			$arItemVendors[] = $arResult['VENDORS'][$vendorId]['NAME'];
		}
		$props[] = implode(", ", $arItemVendors);
	}
	
	// if($arItem['PROPERTIES']['SERIYA']['VALUE'])
	// {
		// $props[] = is_array($arItem['PROPERTIES']['SERIYA']['VALUE'])
		// ? implode(",", $arItem['PROPERTIES']['SERIYA']['VALUE'])
		// : $arItem['PROPERTIES']['SERIYA']['VALUE'];
	// }
	
	$artNumber = getArtNumber($arItem);
	
	$minQuantity = (int)$arItem['PROPERTIES']['MIN_QUANTITY']['VALUE'] ?: 1;
	$stepQuantity = (int)$arItem['PROPERTIES']['QUANTITY_STEP']['VALUE'] ?: 1;
	
	$dataItem = Kdelo\Chip\Site::getDataItem($arItem);
	?>
	<div class="subcategory js-popup-block" data-id="<?=$arItem['ID'];?>">
		<div class="subcategory-slider slider-product">
			<div class="subcategory-slide">
				<a href="<?=$arItem['DETAIL_PAGE_URL'];?>">
				<img
					class="js-popup-image"
					src="<?=$picture;?>"
					alt="<?=$alt;?>"
				/>
				</a>
			</div>
		</div>
		<div class="subcategory-info">
			<div class="subcategory-wrapper">
				<a href="<?=$arItem['DETAIL_PAGE_URL'];?>"
					><h4 class="js-popup-title">
						<?=$arItem['NAME'];?>
					</h4></a
				>
				<?if($props || $arItem['PREVIEW_TEXT']):?>
				<ul>
					<?if($props):?>
					<li><?=$artNumber;?></li>
					<?foreach($props AS $prop):?>
					<li><?=$prop;?></li>
					<?endforeach;?>
					<?endif;?>
					<?if($arItem['PREVIEW_TEXT']):?>
					<li><?=$arItem['PREVIEW_TEXT'];?></li>
					<?endif;?>
				</ul>
				<?endif;?>
			</div>
			<button
				type="button"
				data-action="favorite"
				data-id="<?=(int)$arItem['ID'];?>"
				title="В избранное"
				data-title="В избранное"
				data-title_added="В избранном"
				data-notice="1"
				class="add-favorites add-favorites-mob js-item-action"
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
		<?if($price && $arItem['PROPERTIES']['PRICES']['VALUE']):?>
		<div class="subcategory-wholesale">
			<div class="wholesale">
				<?foreach($arItem['PROPERTIES']['PRICES']['VALUE'] AS $index => $_price):?>
				<p><b><?=formatCurrency((float)$_price);?></b> – от <?=(int)$arItem['PROPERTIES']['PRICES']['DESCRIPTION'][$index];?> шт</p>
				<?endforeach;?>
			</div>
		</div>
		<?endif;?>
		<div class="subcategory-ui buy_block" data-item="<?=$dataItem; ?>">
			<div class="subcategory-details">
				<?if($price):?>
				<p class="subcategory-price"><?=formatCurrency($price);?></p>
				<div class="subcategory-more">
					<button
						type="button"
						class="subcategory-more__open"
					>
						<svg
							width="14"
							height="14"
							viewBox="0 0 14 14"
							fill="none"
							xmlns="http://www.w3.org/2000/svg"
						>
							<path
								d="M6.99967 13.3333C3.31777 13.3333 0.333008 10.3485 0.333008 6.66667C0.333008 2.98477 3.31777 0 6.99967 0C10.6815 0 13.6663 2.98477 13.6663 6.66667C13.6663 10.3485 10.6815 13.3333 6.99967 13.3333ZM6.33301 6V10H7.66634V6H6.33301ZM6.33301 3.33333V4.66667H7.66634V3.33333H6.33301Z"
								fill="#E6332A"
							/>
						</svg>
					</button>
					<div class="subcategory-more__modal">
						<button
							type="button"
							class="subcategory-more__modal-close"
						>
							<svg
								width="12"
								height="12"
								viewBox="0 0 12 12"
								fill="none"
								xmlns="http://www.w3.org/2000/svg"
							>
								<path
									d="M7.06012 5.99996L11.4801 1.57996C11.5538 1.5113 11.6129 1.4285 11.6539 1.3365C11.6949 1.2445 11.7169 1.14518 11.7187 1.04448C11.7205 0.943778 11.702 0.843749 11.6642 0.750361C11.6265 0.656973 11.5704 0.572139 11.4992 0.50092C11.4279 0.429701 11.3431 0.373557 11.2497 0.335836C11.1563 0.298115 11.0563 0.27959 10.9556 0.281367C10.8549 0.283144 10.7556 0.305186 10.6636 0.346177C10.5716 0.387169 10.4888 0.446272 10.4201 0.519958L6.00012 4.93996L1.58012 0.519958C1.43795 0.387478 1.2499 0.315355 1.0556 0.318783C0.861298 0.322211 0.675912 0.400924 0.538499 0.538337C0.401086 0.67575 0.322374 0.861135 0.318946 1.05544C0.315518 1.24974 0.387641 1.43778 0.520121 1.57996L4.94012 5.99996L0.520121 10.42C0.379671 10.5606 0.300781 10.7512 0.300781 10.95C0.300781 11.1487 0.379671 11.3393 0.520121 11.48C0.660746 11.6204 0.851371 11.6993 1.05012 11.6993C1.24887 11.6993 1.4395 11.6204 1.58012 11.48L6.00012 7.05996L10.4201 11.48C10.5607 11.6204 10.7514 11.6993 10.9501 11.6993C11.1489 11.6993 11.3395 11.6204 11.4801 11.48C11.6206 11.3393 11.6995 11.1487 11.6995 10.95C11.6995 10.7512 11.6206 10.5606 11.4801 10.42L7.06012 5.99996Z"
									fill="white"
								/>
							</svg>
						</button>
						<?if($arItem['PROPERTIES']['PRICES']['VALUE']):?>
						<p
							class="subcategory-more__modal-title"
						>
							Цена товара зависит от
							количества
						</p>
						<ul
							class="subcategory-more__modal-list"
						>
							<?foreach($arItem['PROPERTIES']['PRICES']['VALUE'] AS $index => $_price):?>
							<p><b><?=formatCurrency((float)$_price);?></b> – от <?=(int)$arItem['PROPERTIES']['PRICES']['DESCRIPTION'][$index];?> шт</p>
							<?endforeach;?>
						</ul>
						<?endif;?>
					</div>
				</div>
				<?else:?>
				<p class="subcategory-request">Добавьте в корзину чтобы запросить цену</p>
				<?endif;?>
				<span>Кол-во в заказе кратно <?=$stepQuantity;?></span>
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
					<span data-ratio="<?=$stepQuantity;?>" data-min="<?=$minQuantity;?>" class="count-input"><?=$minQuantity;?></span>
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
					data-id="<?=(int)$arItem['ID'];?>"
					data-ratio="<?=$stepQuantity;?>"
					data-float_ratio=""
					data-quantity="<?=$minQuantity;?>"
					data-min="<?=$minQuantity;?>"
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
					data-id="<?=(int)$arItem['ID'];?>"
					title="В избранное"
					data-title="В избранное"
					data-title_added="В избранном"
					data-notice="1"
					class="add-favorites add-favorites-desk js-item-action"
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
		</div>
	</div>
<?endforeach;?>
</div>
<?if($arParams["DISPLAY_BOTTOM_PAGER"]):?>
	<?=$arResult["NAV_STRING"]?>
<?endif;?>