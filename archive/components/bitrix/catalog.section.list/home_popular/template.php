<?php
use Bitrix\Main\Web\Json;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) {
    exit;
}
$this->setFrameMode(true);

if (empty($arResult['SECTIONS'])) {
    return;
}
?>
<section class="popular-banner pt-120">
	<div class="container">
		<div class="title-row">
			<h2>Популярные категории</h2>
			<a
				href="/catalog/"
				class="red"
			>
				<span>Все категории</span>
				<svg
					width="24"
					height="24"
					viewBox="0 0 24 24"
					fill="none"
					xmlns="http://www.w3.org/2000/svg"
				>
					<path
						d="M1.99977 13.0001L1.99963 11.0002H18.1715L14.2218 7.05044L15.636 5.63623L22 12.0002L15.636 18.3642L14.2218 16.9499L18.1716 13.0002L1.99977 13.0001Z"
						fill="#E6332A"
					/></svg
			></a>
		</div>
		<div class="popular-list">
			<?foreach ($arResult['SECTIONS'] as $arSection):
			$this->AddEditAction($arSection['ID'], $arSection['EDIT_LINK'], CIBlock::GetArrayByID($arSection['IBLOCK_ID'], 'SECTION_EDIT'));
			$this->AddDeleteAction($arSection['ID'], $arSection['DELETE_LINK'], CIBlock::GetArrayByID($arSection['IBLOCK_ID'], 'SECTION_DELETE'), ['CONFIRM' => GetMessage('CT_BNL_SECTION_DELETE_CONFIRM')]);
			
			if(!$arSection['UF_PRODUCTS']) continue;
			?>
			<a
				href="<?=$arSection['SECTION_PAGE_URL'];?>"
				class="popular-card bg-gradient"
			>
				<div class="popular-card__content">
					<h6><?=$arSection['NAME'];?></h6>
					<ul class="popular-card__list">
						<li><?=$arSection['SUB_SECTION_COUNT'];?> <?=plural($arSection['SUB_SECTION_COUNT'], ['подкатегория', 'подкатегории', 'подкатегорий']);?></li>
						<li><?=number_format($arSection['UF_PRODUCTS'], 0, '.', ' ');?> <?=plural($arSection['UF_PRODUCTS'], ['товар', 'товара', 'товаров']);?></li>
					</ul>
				</div>
				<div class="popular-card__image">
					<img src="<?=$arSection['PICTURE']['SRC'];?>"
						loading="lazy"
						width="<?=$arSection['PICTURE']['WIDTH'];?>"
						height="<?=$arSection['PICTURE']['HEIGHT'];?>"
						alt="<?=$arSection['NAME'];?>"
						title="<?=$arSection['NAME'];?>"
						decoding="async"
						class=""
					>
				</div>
			</a>
			<?endforeach;?>
			<?$APPLICATION->IncludeFile(SITE_DIR."include/specification_block.php", Array(
				"WRAP_CLASS" => "offer-bg banner-col banner",
			), Array(
					"MODE" => "php",
					"NAME" => "",
					"TEMPLATE" => "include_area.php",
				)
			);?>
		</div>
	</div>
</section>