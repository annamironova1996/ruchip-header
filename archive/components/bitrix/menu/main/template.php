<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?if (!empty($arResult)):?>
<nav class="header-nav" itemscope itemtype="http://schema.org/SiteNavigationElement">
<ul itemscope itemtype="http://schema.org/ItemList" itemscope itemtype="http://schema.org/ItemList">
<?
$previousLevel = 0;
foreach($arResult as $arItem):
	$label = $arItem['PARAMS']['LABEL'] ?? false;
	?>

	<?if ($previousLevel && $arItem["DEPTH_LEVEL"] < $previousLevel):?>
		<?=str_repeat("</ul></li>", ($previousLevel - $arItem["DEPTH_LEVEL"]));?>
	<?endif?>

	<?if ($arItem["IS_PARENT"]):?>

		<?if ($arItem["DEPTH_LEVEL"] == 1):?>
			<li class="parent<?if($label):?> label_new<?endif;?>" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ItemList">
				<a itemprop="url" href="<?=$arItem["LINK"]?>" class="<?if ($arItem["SELECTED"]):?>root-item-selected<?else:?>root-item<?endif?>"><?=$arItem["TEXT"]?></a><meta itemprop="name" content="<?=$arItem["TEXT"]?>" />
				<ul>
		<?else:?>
			<li itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ItemList" class="<?if ($arItem["SELECTED"]):?>item-selected<?endif?><?if($label):?> label_new<?endif;?>">
				<a itemprop="url" href="<?=$arItem["LINK"]?>" class="parent"><?=$arItem["TEXT"]?></a><meta itemprop="name" content="<?=$arItem["TEXT"]?>" />
			<ul>
		<?endif?>

	<?else:?>

		<?if ($arItem["DEPTH_LEVEL"] == 1):?>
			<li <?if($label):?>class="label_new" <?endif;?>itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ItemList"><a itemprop="url" href="<?=$arItem["LINK"]?>" class="<?if ($arItem["SELECTED"]):?>root-item-selected<?else:?>root-item<?endif?>"><?=$arItem["TEXT"]?></a><meta itemprop="name" content="<?=$arItem["TEXT"]?>" /></li>
		<?else:?>
			<li <?if($label):?>class="label_new" <?endif;?>itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ItemList" class="<?if ($arItem["SELECTED"]):?>item-selected<?endif?>"><a itemprop="url" href="<?=$arItem["LINK"]?>"><?=$arItem["TEXT"]?></a><meta itemprop="name" content="<?=$arItem["TEXT"]?>" /></li>
		<?endif?>

	<?endif?>

	<?$previousLevel = $arItem["DEPTH_LEVEL"];?>

<?endforeach?>

<?if ($previousLevel > 1)://close last item tags?>
	<?=str_repeat("</ul></li>", ($previousLevel-1) );?>
<?endif?>
</ul>
</nav>
<?endif?>