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
if(!$arResult['SECTIONS'])return;
?>
<ul class="subcategories">
	<?foreach ($arResult['SECTIONS'] as &$arSection){
	$this->AddEditAction($arSection['ID'], $arSection['EDIT_LINK'], $strSectionEdit);
	$this->AddDeleteAction($arSection['ID'], $arSection['DELETE_LINK'], $strSectionDelete, $arSectionDeleteParams);
	
	if(!$arSection['UF_PRODUCTS']) continue;
	?>
	<li>
		<a href="<? echo $arSection['SECTION_PAGE_URL']; ?>" title="<? echo $arSection['NAME']; ?>"><? echo $arSection['NAME']; ?></a
		><span>(<?=$arSection['UF_PRODUCTS'];?>)</span>
	</li>
	<?
	}
	?>
</ul>