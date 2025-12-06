<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?if (!empty($arResult)):?>
<div class="header-catalog__menu">
	<div class="container">
		<div class="header-catalog__menu-grid">
			<nav class="menu">
				<ul>
				<?
				$menuIndex = 0;
				foreach($arResult as $index => $arItem):?>
					<li>
						<a href="<?=$arItem["LINK"]?>" class="<?if ($arItem["SELECTED"]):?>root-item-selected<?endif?>" data-menu="menu<?=$menuIndex;?>"><?=$arItem["TEXT"]?></a>
					</li>
					<?
					$menuIndex += 1;
					?>
				<?endforeach?>
				</ul>
			</nav>
			<div class="submenu">
				<?
				$menuIndex = 0;
				foreach($arResult as $index => $arItem):?>
					<div class="submenu-item" data-submenu="menu<?=$menuIndex;?>">
					<?if($arItem['CHILD']):?>
					<?foreach($arItem['CHILD'] AS $arSubItem):?>
					<nav>
						<a class="<?if ($arSubItem["SELECTED"]):?>selected<?endif?>" href="<?=$arSubItem['LINK'];?>"><?=$arSubItem['TEXT'];?></a>
						<?if($arSubItem['CHILD']):?>
						<ul>
							<?foreach($arSubItem['CHILD'] AS $arSubSubItem):?>
							<li class="<?if ($arSubSubItem["SELECTED"]):?>selected<?endif?>"><a href="<?=$arSubSubItem['LINK'];?>"><?=$arSubSubItem['TEXT'];?></a></li>
							<?endforeach;?>
						</ul>
						<a href="<?=$arSubItem['LINK'];?>" data-link>Все подкатегории</a>
						<?endif;?>
					</nav>
					<?endforeach;?>
					<?endif;?>
					</div>
					<?
					$menuIndex += 1;
					?>
				<?endforeach?>
			</div>
		</div>
	</div>
</div>
<?endif?>