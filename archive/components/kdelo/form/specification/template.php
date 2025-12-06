<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();
$this->setFrameMode(false);
use \Bitrix\Main\Localization\Loc;
?>
<section class="specification inline form_wr<?=($arResult['isFormNote'] == 'Y' ? ' success' : '')?><?=($arResult['isFormErrors'] == 'Y' ? ' error' : '')?>">
	<div class="container">
		<div class="specification-card">
			<h4>Мы можем найти нужный товар у наших поставщиков</h4>
			<div class="specification-card__text">
				<p>
					Для этого заполните форму ниже и наш сотрудник
					<strong
						>свяжется с вами в течение 24 часов</strong
					>
				</p>
			</div>
			<?if ($arResult["isFormNote"] == "Y"):?>
			<div class="form-send-result">
				<div class="form-send__icon">
					<?=Kdelo\Chip\Site::showSpriteIconSvg(SITE_TEMPLATE_PATH.'/images/svg/form_icons.svg#success-80-80', 'fill-more-theme', ['WIDTH' => 80,'HEIGHT' => 80]);?>
				</div>
				<div class="form-send__info">
					<div class="form-send__info-title switcher-title font_24"><?=Loc::getMessage("PHANKS_TEXT")?></div>
					<div class="form-send__info-text">
						<?if ($arResult["isFormErrors"] == "Y"):?>
							<?=$arResult["FORM_ERRORS_TEXT"]?>
						<?else:?>
							<?if ($arParams["SUCCESS_MESSAGE"]):?>
								<?=$arParams["~SUCCESS_MESSAGE"];?>
							<?else:?>
								<?=Loc::getMessage("SUCCESS_SUBMIT_FORM");?>
							<?endif;?>
							<script>
								if (arSiteOptions['USE_FORMS_GOALS'] !== 'NONE') {
									var id = '_'+'<?=$arParams["IBLOCK_ID"]?>';
									var eventdata = {goal: 'goal_webform_success' + (arSiteOptions['USE_FORMS_GOALS'] === 'COMMON' ? '' : id), params: <?=CUtil::PhpToJSObject($arParams, false)?>};
									BX.onCustomEvent('onCounterGoals', [eventdata]);
								}
							</script>
						<?endif;?>
					</div>
				</div>
			</div>
			<?endif;?>
			<?=$arResult["FORM_HEADER"]?>
				<?if (is_array($arResult["QUESTIONS"])):?>
				<?foreach($arResult["QUESTIONS"] as $FIELD_SID => $arQuestion) {
					if ($arQuestion['STRUCTURE'][0]['FIELD_TYPE'] == 'hidden') {
						echo $arQuestion["HTML_CODE"];
					}else{?>
					<div class="form-inner <?=(strpos($FIELD_SID, 'HIDDEN') !== false ? 'hidden' : '');?><?if($arQuestion['STRUCTURE'][0]['FIELD_TYPE'] == 'file'):?> file-inner<?endif;?>" data-SID="<?=$FIELD_SID?>">
						<?=str_replace('id="', 'id="INLINE_', $arQuestion["HTML_CODE"])?>
					</div>
					<?}
					}?>
				<?endif;?>
				<?if ($arResult["isUseCaptcha"] === "Y"):?>
					<div class="captcha-row">
						<?=$arResult["CAPTCHA_CAPTION"];?>
						<div class="captcha_image">
							<img src="/bitrix/tools/captcha.php?captcha_sid=<?=htmlspecialcharsbx($arResult["CAPTCHACode"])?>" class="captcha_img" />
							<input type="hidden" name="captcha_sid" class="captcha_sid" value="<?=htmlspecialcharsbx($arResult["CAPTCHACode"])?>" />
							<div class="captcha_reload"></div>
							<span class="refresh"><a href="javascript:;" rel="nofollow"><?=GetMessage("REFRESH")?></a></span>
						</div>
						<div class="captcha_input">
							<input type="text" class="inputtext form-control captcha" name="captcha_word" size="30" maxlength="50" value="" required />
						</div>
					</div>
					<script type="text/javascript">BX.onCustomEvent("onRenderCaptcha");</script>
				<?endif;?>
				<input type="hidden" value="web_form_submit" name="web_form_submit">
				<?if ($arParams["SHOW_LICENCE"] == "Y"):?>
				<p class="form-policy">
					<?include(str_replace('//', '/', $_SERVER['DOCUMENT_ROOT'].SITE_DIR."include/licenses_text.php"));?>
				</p>
				<?endif;?>
				<?=str_replace('class="', 'class="blue-btn ', $arResult["SUBMIT_BUTTON"])?>
			<?=$arResult["FORM_FOOTER"]?>
		</div>
	</div>
</section>

<script>

	$(function() {
		$('.inline form[name="<?=$arResult["IBLOCK_CODE"]?>"]').validate({
			ignore: ".ignore",
			submitHandler: function(form) {
				if ($('.inline form[name="<?=$arResult["IBLOCK_CODE"]?>"]').valid()) {
					$(form).find('button[type="submit"]').attr('disabled', 'disabled');

					BX.onCustomEvent('onSubmitForm', [{
						type: 'form_submit',
						form: form,
						form_name: '<?=$arResult["IBLOCK_CODE"]?>',
					}]);
				}
			},
			messages:{
				licenses_popup: {
					required : BX.message('JS_REQUIRED_LICENSES')
				}
			}
		});
		
		$('.inline form[name="<?=$arResult["IBLOCK_CODE"]?>"] input[type=file]').uniform({
			fileButtonHtml: BX.message('JS_FILE_BUTTON_NAME'),
			fileDefaultHtml: BX.message('FORM_FILE_DEFAULT'),
		});
		
		$(document).on('change', '.inline form[name="<?=$arResult["IBLOCK_CODE"]?>"] input[type=file]', function() {
			if ($(this).val()) {
				$(this).closest('.uploader').addClass('files_add');
				$(this).valid();
			}
			else {
				$(this).closest('.uploader').removeClass('files_add');
			}
		});
	});
</script>