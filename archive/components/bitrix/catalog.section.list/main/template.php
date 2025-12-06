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


$arCurViewEmptyImage = $this->GetFolder().'/images/tile-empty.png';
?>


<div class="categories-list categories-with-banner grid">
<?foreach ($arResult['SECTIONS'] as $inedex => &$arSection){
	if($arParams["SECTION_COUNT"] > 0 && $inedex >= (int)$arParams["SECTION_COUNT"])break;
	
	$this->AddEditAction($arSection['ID'], $arSection['EDIT_LINK'], $strSectionEdit);
	$this->AddDeleteAction($arSection['ID'], $arSection['DELETE_LINK'], $strSectionDelete, $arSectionDeleteParams);
	
	if(!$arSection['UF_PRODUCTS']) continue;
	
	if (false === $arSection['PICTURE'])
	{
		$altValue = (string)($arSection['IPROPERTY_VALUES']['SECTION_PICTURE_FILE_ALT'] ?? '');
		if ($altValue === '')
		{
			$altValue = $arSection['NAME'];
		}
		$titleValue = (string)($arSection['IPROPERTY_VALUES']['SECTION_PICTURE_FILE_TITLE'] ?? '');
		if ($titleValue === '')
		{
			$titleValue = $arSection['NAME'];
		}
		$arSection['PICTURE'] = array(
			'SRC' => $arCurViewEmptyImage,
			'ALT' => $altValue,
			'TITLE' => $titleValue,
		);
		unset($titleValue, $altValue);
	}
	?>
	<a
		href="<? echo $arSection['SECTION_PAGE_URL']; ?>"
		title="<? echo $arSection['PICTURE']['TITLE']; ?>"
		class="categories-item bg-gradient grid-item"
	>
		<div class="categories-item__info">
			<h6><? echo $arSection['NAME']; ?></h6>
			<ul>
				<li><?=$arSection['SUB_SECTION_COUNT'];?> <?=plural($arSection['SUB_SECTION_COUNT'], ['подкатегория', 'подкатегории', 'подкатегорий']);?></li>
				<li><?=number_format($arSection['UF_PRODUCTS'], 0, '.', ' ');?> <?=plural($arSection['UF_PRODUCTS'], ['товар', 'товара', 'товаров']);?></li>
			</ul>
		</div>
		<?if($arSection['PICTURE']):?>
		<div class="categories-item__image">
			<img
				src="<?=$arSection['PICTURE']['SRC']; ?>"
				alt="изображение"
			/>
		</div>
		<?endif;?>
	</a>
<?	
}
?>
</div>