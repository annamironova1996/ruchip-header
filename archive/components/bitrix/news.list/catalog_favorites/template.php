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
<div class="checked-row">
	<button
		type="button"
		id="checkedAll"
		class="checked-all"
	>
		Выбрать все
	</button>
	<button
		type="button"
		data-action="deleteAll"
		class="checked-delete-all"
	>
		<svg
			width="22"
			height="22"
			viewBox="0 0 22 22"
			fill="none"
			xmlns="http://www.w3.org/2000/svg"
		>
			<path
				d="M15.5835 5.50065H20.1668V7.33398H18.3335V19.2507C18.3335 19.7569 17.9231 20.1673 17.4168 20.1673H4.5835C4.07724 20.1673 3.66683 19.7569 3.66683 19.2507V7.33398H1.8335V5.50065H6.41683V2.75065C6.41683 2.24439 6.82724 1.83398 7.3335 1.83398H14.6668C15.1731 1.83398 15.5835 2.24439 15.5835 2.75065V5.50065ZM16.5002 7.33398H5.50016V18.334H16.5002V7.33398ZM12.2965 12.8337L13.917 14.4542L12.6206 15.7505L11.0002 14.1301L9.37968 15.7505L8.08335 14.4542L9.70381 12.8337L8.08335 11.2133L9.37968 9.91697L11.0002 11.5374L12.6206 9.91697L13.917 11.2133L12.2965 12.8337ZM8.25016 3.66732V5.50065H13.7502V3.66732H8.25016Z"
				fill="#071C2F"
			/>
		</svg>
		<span>Удалить все</span>
	</button>
</div>
<div class="checked-list form_wr" data-loading>
<?foreach($arResult["ITEMS"] as $arItem):?>
	<?
	$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
	$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
	
	$picture = SITE_TEMPLATE_PATH . "/images/product.webp";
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
	
	$price = $arItem['PROPERTIES']['MIN_PRICE']['VALUE'];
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
	
	$artNumber = getArtNumber($arItem);
	
	$minQuantity = (int)$arItem['PROPERTIES']['MIN_QUANTITY']['VALUE'] ?: 1;
	$stepQuantity = (int)$arItem['PROPERTIES']['QUANTITY_STEP']['VALUE'] ?: 1;
	
	$dataItem = Kdelo\Chip\Site::getDataItem($arItem);
	?>
	<div class="checked js-popup-block" data-id="<?=$arItem['ID'];?>">
		<div class="checked-inner">
			<div class="checked-checkbox">
				<input
					data-cb
					value="<?=$arItem['ID'];?>"
					type="checkbox"
					id="cb<?=$arItem['ID'];?>"
				/>
				<label for="cb<?=$arItem['ID'];?>"></label>
			</div>
			<div class="checked-slider slider-product">
				<div class="checked-slide">
					<img
						class="js-popup-image"
						src="<?=$picture;?>"
						alt="<?=$alt;?>"
					/>
				</div>
			</div>
			<div class="checked-info">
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
		</div>
		<?if($price && $arItem['PROPERTIES']['PRICES']['VALUE']):?>
		<div class="checked-wholesale">
			<div class="wholesale">
				<?foreach($arItem['PROPERTIES']['PRICES']['VALUE'] AS $index => $_price):?>
				<p><b><?=formatCurrency((float)$_price);?></b> – от <?=(int)$arItem['PROPERTIES']['PRICES']['DESCRIPTION'][$index];?> шт</p>
				<?endforeach;?>
			</div>
		</div>
		<?endif;?>
		<div class="checked-ui buy_block" data-item="<?=$dataItem;?>">
			<div class="checked-details">
				<div class="checked-detail">
					<?if($price):?>
					<p class="checked-price"><?=formatCurrency($price);?></p>
					<div class="checked-more">
						<button
							type="button"
							class="checked-more__open"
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
						<div class="checked-more__modal">
							<button
								type="button"
								class="checked-more__modal-close"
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
								class="checked-more__modal-title"
							>
								Цена товара зависит от
								количества
							</p>
							<ul
								class="checked-more__modal-list"
							>
								<?foreach($arItem['PROPERTIES']['PRICES']['VALUE'] AS $index => $_price):?>
								<p><b><?=formatCurrency((float)$_price);?></b> – от <?=(int)$arItem['PROPERTIES']['PRICES']['DESCRIPTION'][$index];?> шт</p>
								<?endforeach;?>
							</ul>
							<?endif;?>
						</div>
					</div>
					<?else:?>
					<p class="checked-request">Добавьте в корзину чтобы запросить цену</p>
					<?endif;?>
					<span>Кол-во в заказе кратно <?=$stepQuantity;?></span>
				</div>
				<button
					type="button"
					data-action="favorite"
					data-id="<?=(int)$arItem['ID'];?>"
					title="В избранное"
					data-title="В избранное"
					data-title_added="В избранном"
					class="checked-delete js-item-action checked-delete-desk active"
					><svg
						width="24"
						height="24"
						viewBox="0 0 24 24"
						fill="none"
						xmlns="http://www.w3.org/2000/svg"
					>
						<path
							d="M17 6H22V8H20V21C20 21.5523 19.5523 22 19 22H5C4.44772 22 4 21.5523 4 21V8H2V6H7V3C7 2.44772 7.44772 2 8 2H16C16.5523 2 17 2.44772 17 3V6ZM18 8H6V20H18V8ZM13.4142 13.9997L15.182 15.7675L13.7678 17.1817L12 15.4139L10.2322 17.1817L8.81802 15.7675L10.5858 13.9997L8.81802 12.232L10.2322 10.8178L12 12.5855L13.7678 10.8178L15.182 12.232L13.4142 13.9997ZM9 4V6H15V4H9Z"
							fill="#071C2F"
						/></svg
				></button>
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
				<span
					class="add-favorites add-favorites-desk active"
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
				</span>
			</div>
		</div>
	</div>
<?endforeach;?>
</div>
<?if($arParams["DISPLAY_BOTTOM_PAGER"]):?>
	<?=$arResult["NAV_STRING"]?>
<?endif;?>