<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?if (!empty($arResult)):?>
<div class="more-list">
	<?
	$previousLevel = 0;
	foreach($arResult as $arItem):?>
	<a
		href="<?=$arItem["LINK"]?>"
		class="more-item bg-gradient"
		><span><?=$arItem["TEXT"]?></span
		><svg
			width="28"
			height="28"
			viewBox="0 0 28 28"
			fill="none"
			xmlns="http://www.w3.org/2000/svg"
		>
			<path
				d="M2.33317 15.1669L2.33301 12.8337H21.2002L16.5922 8.2256L18.2421 6.57568L25.6668 14.0003L18.2421 21.425L16.5922 19.775L21.2003 15.167L2.33317 15.1669Z"
				fill="#071C2F"
			/></svg
	></a>
	<?endforeach;?>
</div>
<?endif;?>