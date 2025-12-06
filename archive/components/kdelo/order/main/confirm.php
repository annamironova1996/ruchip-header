<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

/**
 * @var array $arParams
 * @var array $arResult
 * @var $APPLICATION CMain
 */

if ($arParams["SET_TITLE"] == "Y")
{
	$APPLICATION->SetTitle(Loc::getMessage("SOA_ORDER_COMPLETE"));
}
?>
<section class="success pb-140">
	<div class="container">
<? if (!empty($arResult["ORDER"])): ?>
				
		<div class="success-card gray-block">
			<h2>Заявка № <?=$arResult["ORDER"]["CODE"];?> успешно отправлена</h2>
			<p>
				Рассчитаем стоимость товаров и
				<strong>свяжемся с вами в течение 24 часов</strong>
				<br />Вы всегда можете задать любые вопросы,
				позвонив на горячую линию или написав письмо на нашу
				почту
			</p>
			<div class="success-wrapper">
				<div class="success-info__item">
					<p class="success-info__item-title">Телефон:</p>
					<ul class="success-info__item-list phone">
						<li>
							<a href="tel:88123726842"
								>+7 (812) 372-68-42</a
							>
							<span>ежедневно, 9:00 – 21:00 МСК</span>
						</li>
						<li>
							<a href="tel:+74956854898"
								>+7 (495) 685-48-98</a
							>
							<span>ежедневно, 9:00 – 21:00 МСК</span>
						</li>
					</ul>
				</div>
				<div class="success-info__item">
					<p class="success-info__item-title">
						Электронная почта:
					</p>
					<ul class="success-info__item-list mail">
						<li>
							<a href="mailto:sales@ruchips.ru"
								>sales@ruchips.ru</a
							>
							<span>все, что связано с заказами</span>
						</li>
					</ul>
				</div>
			</div>
		</div>
		<div class="success-links">
			<a
				href="/catalog/"
				class="red-btn"
				>Перейти в каталог</a
			>
			<a
				href="/"
				class="blue-btn"
				>Вернуться на главную</a
			>
		</div>
<? else: ?>

	<b><?=Loc::getMessage("SOA_ERROR_ORDER")?></b>
	<br /><br />

	<table class="sale_order_full_table">
		<tr>
			<td>
				<?=Loc::getMessage("SOA_ERROR_ORDER_LOST", ["#ORDER_ID#" => htmlspecialcharsbx($arResult["ACCOUNT_NUMBER"])])?>
				<?=Loc::getMessage("SOA_ERROR_ORDER_LOST1")?>
			</td>
		</tr>
	</table>

<? endif ?>
	</div>
</section>