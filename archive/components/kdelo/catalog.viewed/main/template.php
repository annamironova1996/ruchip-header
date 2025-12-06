<?
use Bitrix\Main\Localization\Loc;

if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

$arParams['TITLE_BLOCK'] = strlen($arParams['TITLE_BLOCK']) ? $arParams['TITLE_BLOCK'] : Loc::getMessage('CATALOG_VIEWED_TITLE');
?>
<?if (strlen($arResult['ERROR'])):?>
	<?ShowError($arResult['ERROR']);?>
<?else:?>
	<?if ($arResult['ITEMS']):?>
	<?
	$countSlides = count($arResult['ITEMS']);
	?>
	<section class="watch">
		<div class="container">
			<div class="title-row title-center">
				<h2><?=$arParams['TITLE_BLOCK'];?></h2>
				<div class="slider-buttons slider-buttons--square">
					<button type="button" class="slider-button slider-button-prev bg-gradient slick-arrow slick-disabled" aria-disabled="true" style="">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M10.8276 11.9993L15.7773 16.9491L14.3631 18.3633L7.99916 11.9993L14.3631 5.6354L15.7773 7.0496L10.8276 11.9993Z" fill="#0F518D"></path>
						</svg>
					</button>
					<button type="button" class="slider-button slider-button-next bg-gradient slick-arrow" aria-disabled="false" style="">
						<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
							<path d="M13.1724 12.0007L8.22266 7.05093L9.63688 5.63672L16.0008 12.0007L9.63688 18.3646L8.22266 16.9504L13.1724 12.0007Z" fill="#0F518D"></path>
						</svg>
					</button>
				</div>
			</div>
			<div class="watch-slider">
				<?foreach ($arResult['ITEMS'] as $arItem):?>
				<?
				$arButtons = CIBlock::GetPanelButtons($arItem['IBLOCK_ID'], $arItem['PRODUCT_ID'], 0, array('SESSID' => false, 'CATALOG' => true));
				$this->AddEditAction($arItem['PRODUCT_ID'], $arButtons['edit']['edit_element']['ACTION_URL'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_EDIT'));
				$this->AddDeleteAction($arItem['PRODUCT_ID'], $arButtons['edit']['delete_element']['ACTION_URL'], CIBlock::GetArrayByID($arItem['IBLOCK_ID'], 'ELEMENT_DELETE'), array('CONFIRM' => Loc::getMessage('CT_BCS_ELEMENT_DELETE_CONFIRM')));
				?>
				<article class="watch-product__wrapper" data-id="<?=$arItem['PRODUCT_ID'];?>" data-picture='<?=str_replace('\'', '"', CUtil::PhpToJSObject($arItem['PICTURE']))?>'>
					<div class="watch-product">
						<a href="<?=$arItem['DETAIL_PAGE_URL'];?>" class="watch-product__image skeleton-item"></a>
						<div class="watch-product__info" style="width:100%;max-width:330px">
							<a style="height:40px;width:100%;" href="<?=$arItem['DETAIL_PAGE_URL'];?>" class="watch-product__title skeleton-item"></a>
							<ul class="watch-product__list">
								<li class="skeleton-item" style="height:22px;width:60%;"></li>
								<li class="skeleton-item" style="height:22px;width:30%;"></li>
							</ul>
						</div>
					</div>
				</article>
				<?endforeach;?>
			</div>
		</div>
	</section>
	<script>
	BX.Kdelo.Loader.once({
		appear: ['.watch-slider'],
		add: {
			// ext: ['viewed'],
			js: '<?=$GLOBALS['APPLICATION']->oAsset->getFullAssetPath($this->__folder.'/template.js')?>',
		},
	}).then(() => {
		BX.message({
			CATALOG_FROM_VIEWED: '<?=Loc::getMessage('CATALOG_FROM')?>',
		});	
		
		showViewedItems(
			document.querySelector('.watch-slider'),
			<?=CUtil::PhpToJSObject($arResult['ITEMS'], false) ?>,
			<?=CUtil::PhpToJSObject([
				'SHOW_MEASURE' => $arParams['SHOW_MEASURE'] !== 'N' ? 'Y' : 'N',
				'SHOW_BONUS' => 'N',
			], false)?>
		);
	});
	</script>
	<?endif;?>
<?endif;?>