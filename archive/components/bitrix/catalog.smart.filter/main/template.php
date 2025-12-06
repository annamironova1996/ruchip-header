<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
$this->setFrameMode(true);
use \Bitrix\Main\Localization\Loc;
if($arResult["ITEMS"]){?>
	<?global $filter_exists;?>
	<?$filter_exists = "filter_exists";?>
	<?$bActiveFilter = Kdelo\Chip\Site::checkActiveFilterPage([
		'SEF_URL' => $arParams["SEF_RULE_FILTER"],
		'GLOBAL_FILTER' => $arParams['FILTER_NAME']
	]);?>
	
	<div class="bx_filter compact">
		<form id="filterForm" name="<?echo $arResult["FILTER_NAME"]."_form"?>" action="<?echo $arResult["FORM_ACTION"]?>" method="get" class="smartfilter">
			
			<div class="bx_filter_parameters filters-desk">
				<input type="hidden" name="del_url" id="del_url" value="<?echo str_replace('/filter/clear/apply/','/',$arResult["SEF_DEL_FILTER_URL"]);?>" />
				<?foreach($arResult["HIDDEN"] as $arItem):?>
					<input type="hidden" name="<?echo $arItem["CONTROL_NAME"]?>" id="<?echo $arItem["CONTROL_ID"]?>" value="<?echo $arItem["HTML_VALUE"]?>" />
				<?endforeach;
				$isFilter = $titlePrice = false;
				$numVisiblePropValues = 9999;
				$cntPrices = 0;

				foreach($arResult["ITEMS"] as $key => $arItem){
					if (isset($arItem["PRICE"])) {
						if ($arItem["VALUES"]["MAX"]["VALUE"] - $arItem["VALUES"]["MIN"]["VALUE"] > 0) {
							$titlePrice = true;
							$cntPrices++;
						}
					}
				}
				//not prices
				foreach($arResult["ITEMS"] as $key=>$arItem)
				{							
					if (empty($arItem["VALUES"]) || isset($arItem["PRICE"])) continue;

					if (
						$arItem["DISPLAY_TYPE"] == "A"
						&& (
							$arItem["VALUES"]["MAX"]["VALUE"] - $arItem["VALUES"]["MIN"]["VALUE"] <= 0
						)
					)
						continue;
					$class="";
					$isFilter=true;

					if(!$arItem["FILTER_HINT"]){
						$prop = CIBlockProperty::GetByID($arItem["ID"], $arParams["IBLOCK_ID"])->GetNext();
						$arItem["FILTER_HINT"]=$prop["HINT"];
					}

					$bWithFilterHint = strlen($arItem['FILTER_HINT']) && $arParams['SHOW_HINTS'] == 'Y' && strpos( $arItem["FILTER_HINT"],'line')===false;
					?>
					<div class="filter bx_filter_parameters_box prop_type_<?=$arItem["PROPERTY_TYPE"];?><?=(isset($arItem['PROPERTY_SET']) && $arItem['PROPERTY_SET'] == 'Y' ? ' set opened' : '');?> dropdown-select <?= $arItem['IS_PROP_INLINE'] ? '' : 'dropdown-select--with-dropdown'; ?>" data-prop_code="<?=strtolower($arItem["CODE"]);?>" data-check_prop_inline="<?= $arItem['IS_PROP_INLINE'] ? 'true' : 'false'; ?>" data-property_id="<?=$arItem["ID"]?>" data-visible_by_class="#mobilefilter-overlay">
					
						<?if( !$arItem['IS_PROP_INLINE'] ):?>
							<button
								type="button"
								data-title="<?=htmlspecialcharsEx($arItem["NAME"]);?>"
								class="filter-button"
							>
								<span><?=$arItem["NAME"]?><span class="count_selected"><?=(isset($arItem['COUNT_SELECTED']) && $arItem['COUNT_SELECTED'] ? ' ('.$arItem['COUNT_SELECTED'] . ')' : '');?></span></span>
								<svg
									width="22"
									height="22"
									viewBox="0 0 22 22"
									fill="none"
									xmlns="http://www.w3.org/2000/svg"
								>
									<path
										d="M6 9L11 14L16 9"
										stroke="#071C2F"
										stroke-width="1.3"
									/>
								</svg>
							</button>
						<?endif;?>
						<?$style = "";
						if( $arItem['IS_PROP_INLINE'] ){
							$style = "style='display:block;'";
						}?>
						<div class="filter-show bx_filter_block<?= $arItem['IS_PROP_INLINE'] ? " limited_block" : ' dropdown-select__list dropdown-menu-wrapper';?> <?= $bWithFilterHint ? " bx_filter_block--whint" : '';?>" <?= $style; ?>>
							<div class="filter-search">
								<input
									type="text"
									placeholder=""
								/>
							</div>
							<div class="filter-list <?=(!$arItem['IS_PROP_INLINE'] ? 'filter_values' : '');?>">
								<div class="filter-container filter-scroll bx_filter_parameters_box_container <?=(in_array($arItem["DISPLAY_TYPE"], ["G", "H"]) ? 'scrolled scrollbar' : '');?>">
									<?
									$arCur = current($arItem["VALUES"]);
									switch ($arItem["DISPLAY_TYPE"]){
										case "A"://NUMBERS_WITH_SLIDER
											?>
											<?$isConvert=false;
											if($arItem["CODE"] == "MINIMUM_PRICE" && $arParams["CONVERT_CURRENCY"]=="Y"){
												$isConvert=true;
											}
											$value1 = $arItem["VALUES"]["MIN"]["VALUE"];
											$value2 = $arItem["VALUES"]["MIN"]["VALUE"] + round(($arItem["VALUES"]["MAX"]["VALUE"] - $arItem["VALUES"]["MIN"]["VALUE"])/4);
											$value3 = $arItem["VALUES"]["MIN"]["VALUE"] + round(($arItem["VALUES"]["MAX"]["VALUE"] - $arItem["VALUES"]["MIN"]["VALUE"])/2);
											$value4 = $arItem["VALUES"]["MIN"]["VALUE"] + round((($arItem["VALUES"]["MAX"]["VALUE"] - $arItem["VALUES"]["MIN"]["VALUE"])*3)/4);
											$value5 = $arItem["VALUES"]["MAX"]["VALUE"];
											if($isConvert){
												$value1 =SaleFormatCurrency($value1, $arParams["CURRENCY_ID"], true);
												$value2 =SaleFormatCurrency($value2, $arParams["CURRENCY_ID"], true);
												$value3 =SaleFormatCurrency($value3, $arParams["CURRENCY_ID"], true);
												$value4 =SaleFormatCurrency($value4, $arParams["CURRENCY_ID"], true);
												$value5 =SaleFormatCurrency($value5, $arParams["CURRENCY_ID"], true);
											}?>
											<div class="wrapp_change_inputs iblock">
												<div class="flexbox flexbox--row form-control">
													<input
														class="min-price"
														type="text"
														name="<?echo $arItem["VALUES"]["MIN"]["CONTROL_NAME"]?>"
														id="<?echo $arItem["VALUES"]["MIN"]["CONTROL_ID"]?>"
														value="<?echo $arItem["VALUES"]["MIN"]["HTML_VALUE"]?>"
														size="5"
														placeholder="<?echo $value1;?>"
														onkeyup="smartFilter.keyup(this)"
														autocomplete="off"
													/>
													<input
														class="max-price"
														type="text"
														name="<?echo $arItem["VALUES"]["MAX"]["CONTROL_NAME"]?>"
														id="<?echo $arItem["VALUES"]["MAX"]["CONTROL_ID"]?>"
														value="<?echo $arItem["VALUES"]["MAX"]["HTML_VALUE"]?>"
														size="5"
														placeholder="<?echo $value5;?>"
														onkeyup="smartFilter.keyup(this)"
														autocomplete="off"
													/>
												</div>
											</div>
											<div class="wrapp_slider iblock">
												<div class="bx_ui_slider_track" id="drag_track_<?=$key?>">

													<div class="bx_ui_slider_part first p1"><span><?=$value1?></span></div>
													<div class="bx_ui_slider_part p2"><span><?=$value2?></span></div>
													<div class="bx_ui_slider_part p3"><span><?=$value3?></span></div>
													<div class="bx_ui_slider_part p4"><span><?=$value4?></span></div>
													<div class="bx_ui_slider_part last p5"><span><?=$value5?></span></div>

													<div class="bx_ui_slider_pricebar_VD" style="left: 0;right: 0;" id="colorUnavailableActive_<?=$key?>"></div>
													<div class="bx_ui_slider_pricebar_VN" style="left: 0;right: 0;" id="colorAvailableInactive_<?=$key?>"></div>
													<div class="bx_ui_slider_pricebar_V"  style="left: 0;right: 0;" id="colorAvailableActive_<?=$key?>"></div>
													<div class="bx_ui_slider_range" 	id="drag_tracker_<?=$key?>"  style="left: 0;right: 0;">
														<a class="bx_ui_slider_handle left"  style="left:0;" href="javascript:void(0)" id="left_slider_<?=$key?>"></a>
														<a class="bx_ui_slider_handle right" style="right:0;" href="javascript:void(0)" id="right_slider_<?=$key?>"></a>
													</div>
												</div>
												<?
												$arJsParams = array(
													"leftSlider" => 'left_slider_'.$key,
													"rightSlider" => 'right_slider_'.$key,
													"tracker" => "drag_tracker_".$key,
													"trackerWrap" => "drag_track_".$key,
													"minInputId" => $arItem["VALUES"]["MIN"]["CONTROL_ID"],
													"maxInputId" => $arItem["VALUES"]["MAX"]["CONTROL_ID"],
													"minPrice" => $arItem["VALUES"]["MIN"]["VALUE"],
													"maxPrice" => $arItem["VALUES"]["MAX"]["VALUE"],
													"curMinPrice" => $arItem["VALUES"]["MIN"]["HTML_VALUE"],
													"curMaxPrice" => $arItem["VALUES"]["MAX"]["HTML_VALUE"],
													"fltMinPrice" => intval($arItem["VALUES"]["MIN"]["FILTERED_VALUE"]) ? $arItem["VALUES"]["MIN"]["FILTERED_VALUE"] : $arItem["VALUES"]["MIN"]["VALUE"] ,
													"fltMaxPrice" => intval($arItem["VALUES"]["MAX"]["FILTERED_VALUE"]) ? $arItem["VALUES"]["MAX"]["FILTERED_VALUE"] : $arItem["VALUES"]["MAX"]["VALUE"],
													"precision" => $arItem["DECIMALS"]? $arItem["DECIMALS"]: 0,
													"colorUnavailableActive" => 'colorUnavailableActive_'.$key,
													"colorAvailableActive" => 'colorAvailableActive_'.$key,
													"colorAvailableInactive" => 'colorAvailableInactive_'.$key,
												);
												?>
												<script type="text/javascript">
													BX.ready(function(){
														if(typeof window['trackBarOptions'] === 'undefined'){
															window['trackBarOptions'] = {}
														}
														window['trackBarOptions']['<?=$key?>'] = <?=CUtil::PhpToJSObject($arJsParams)?>;
														window['trackBar<?=$key?>'] = new BX.Iblock.SmartFilter(window['trackBarOptions']['<?=$key?>']);
													});
												</script>
											</div>
											<?
											break;
										case "B"://NUMBERS
											?>
											<div class="wrapp_change_inputs iblock">
												<div class="flexbox flexbox--row form-control">
													<input
														class="min-price"
														type="text"
														name="<?echo $arItem["VALUES"]["MIN"]["CONTROL_NAME"]?>"
														id="<?echo $arItem["VALUES"]["MIN"]["CONTROL_ID"]?>"
														value="<?echo $arItem["VALUES"]["MIN"]["HTML_VALUE"]?>"
														placeholder="<?echo $arItem["VALUES"]["MIN"]["VALUE"];?>"
														size="5"
														onkeyup="smartFilter.keyup(this)"
														autocomplete="off"
														/>
													<input
														class="max-price"
														type="text"
														name="<?echo $arItem["VALUES"]["MAX"]["CONTROL_NAME"]?>"
														id="<?echo $arItem["VALUES"]["MAX"]["CONTROL_ID"]?>"
														value="<?echo $arItem["VALUES"]["MAX"]["HTML_VALUE"]?>"
														placeholder="<?echo $arItem["VALUES"]["MAX"]["VALUE"];?>"
														size="5"
														onkeyup="smartFilter.keyup(this)"
														autocomplete="off"
														/>
												</div>
											</div>
											<?
											break;
										case "P"://DROPDOWN
											$checkedItemExist = false;
											?>
											<div class="bx_filter_select_container">
												<div class="bx_filter_select_block" onclick="smartFilter.showDropDownPopup(this, '<?=CUtil::JSEscape($key)?>')">
													<div class="bx_filter_select_text" data-role="currentOption">
														<?
														foreach ($arItem["VALUES"] as $val => $ar)
														{
															if ($ar["CHECKED"])
															{
																echo $ar["VALUE"];
																$checkedItemExist = true;
															}
														}
														if (!$checkedItemExist)
														{
															echo Loc::getMessage("CT_BCSF_FILTER_ALL");
														}
														?>
													</div>
													<div class="bx_filter_select_arrow">
													</div>
													<input
														style="display: none"
														type="radio"
														name="<?=$arCur["CONTROL_NAME_ALT"]?>"
														id="<? echo "all_".$arCur["CONTROL_ID"] ?>"
														value=""
														autocomplete="off"
													/>
													<?foreach ($arItem["VALUES"] as $val => $ar):?>
														<input
															style="display: none"
															type="radio"
															name="<?=$ar["CONTROL_NAME_ALT"]?>"
															id="<?=$ar["CONTROL_ID"]?>"
															value="<? echo $ar["HTML_VALUE_ALT"] ?>"
															autocomplete="off"
															<? echo $ar["DISABLED"] ? 'disabled class="disabled"': '' ?>
															<? echo $ar["CHECKED"]? 'checked="checked"': '' ?>
														/>
													<?endforeach?>
													<div class="bx_filter_select_popup " data-role="dropdownContent" style="display: none;">
														<div class="dropdown-select1 flexbox gap gap--2">
															<div class="font_14 dropdown-select__list-item">
																<label for="<?="all_".$arCur["CONTROL_ID"]?>" class="bx_filter_param_label dropdown-menu-item dark_link color_222" data-role="all_label_<?=$arCur["CONTROL_ID"]?>" onclick="smartFilter.selectDropDownItem(this, '<?=CUtil::JSEscape("all_".$arCur["CONTROL_ID"])?>')">
																	<? echo Loc::getMessage("CT_BCSF_FILTER_ALL"); ?>
																</label>
															</div>
															<?
															foreach ($arItem["VALUES"] as $val => $ar):
																$class = "";
																if ($ar["CHECKED"])
																	$class.= " dropdown-menu-item--current";
																if ($ar["DISABLED"])
																	$class.= " disabled";
															?>
																<div class="font_14 dropdown-select__list-item">
																	<label for="<?=$ar["CONTROL_ID"]?>" class="bx_filter_param_label<?=$class?> dropdown-menu-item dark_link color_222" data-role="label_<?=$ar["CONTROL_ID"]?>" onclick="smartFilter.selectDropDownItem(this, '<?=CUtil::JSEscape($ar["CONTROL_ID"])?>')"><?=$ar["VALUE"]?></label>
																</div>
															<?endforeach?>
														</div>
													</div>
												</div>
											</div>
											<?
											break;
										case "K"://RADIO_BUTTONS
											?>
											<div class="scrolled scrollbar">
												<div class="form-radiobox">
													<input
														type="radio"
														value=""
														name="<? echo $arCur["CONTROL_NAME_ALT"] ?>"
														id="<? echo "all_".$arCur["CONTROL_ID"] ?>"
														onclick="smartFilter.click(this)"
														class="form-radiobox__input"
														autocomplete="off"
													/>
													<label data-role="all_label_<?=$arCur["CONTROL_ID"]?>" class="bx_filter_param_label form-radiobox__label color-theme-hover " for="<? echo "all_".$arCur["CONTROL_ID"] ?>">
														<span class="bx_filter_input_checkbox"><span><? echo Loc::getMessage("CT_BCSF_FILTER_ALL"); ?></span></span>
														<span class="form-radiobox__box"></span>
													</label>
												</div>
												<?$j=1;
												$isHidden = false;?>
												<?foreach($arItem["VALUES"] as $val => $ar):?>
													<?if($j > $numVisiblePropValues && !$isHidden):
														$isHidden = true;?>
														<div class="hidden_values">
													<?endif;?>
													<div class="form-radiobox">
														<input
															type="radio"
															value="<? echo $ar["HTML_VALUE_ALT"] ?>"
															name="<? echo $ar["CONTROL_NAME_ALT"] ?>"
															id="<? echo $ar["CONTROL_ID"] ?>"
															<? echo $ar["DISABLED"] ? 'disabled': '' ?>
															<? echo $ar["CHECKED"]? 'checked="checked"': '' ?>
															onclick="smartFilter.click(this)"
															class="form-radiobox__input"
															autocomplete="off"
														/>
														<?$class = "";
														if ($ar["CHECKED"])
															$class.= " selected";
														if ($ar["DISABLED"])
															$class.= " disabled";?>
														<label data-role="label_<?=$ar["CONTROL_ID"]?>" class="bx_filter_param_label form-radiobox__label color-theme-hover <?=$class;?>" for="<? echo $ar["CONTROL_ID"] ?>">
															<span class="bx_filter_input_checkbox">

																<span class="bx_filter_param_text1" title="<?=$ar["VALUE"];?>"><?=$ar["VALUE"];?><?
																if ($arParams["DISPLAY_ELEMENT_COUNT"] !== "N" && isset($ar["ELEMENT_COUNT"])):
																	?> (<span data-role="count_<?=$ar["CONTROL_ID"]?>"><? echo $ar["ELEMENT_COUNT"]; ?></span>)<?
																endif;?></span>
															</span>
															<span class="form-radiobox__box"></span>
														</label>
													</div>
													<?$j++;?>
												<?endforeach;?>
												<?if($isHidden):?>
													</div>
													<div class="inner_expand_text font_13"><span class="expand_block dotted link-opacity-color link-opacity-color--hover"><?=Loc::getMessage("FILTER_EXPAND_VALUES");?></span></div>
												<?endif;?>
											</div>
											<?
											break;
										default://CHECKBOXES
											$count=count($arItem["VALUES"]);
											$i=1;
											if($arItem["IBLOCK_ID"]!=$arParams["IBLOCK_ID"] && strpos($arItem["FILTER_HINT"],'line')!==false){
												$isSize=true;
											}else{
												$isSize=false;
											}?>
											<?$j=1;
											$isHidden = false;?>

											<? if($arItem['IS_PROP_INLINE']): ?>
												<div class="bx_filter_parameters_box_title title dropdown-select__title font_14 bordered rounded-x prices1">
											<? endif; ?>

											<?if ($count):?>
												<div class="form-checkbox <?=(!$arItem['IS_PROP_INLINE'] ? 'form-checkbox--margined scrolled scrollbar' : '');?>">
											<?endif;?>

											<?if ($isSize):?>
												<div class="line-block line-block--flex-wrap line-block--gap line-block--gap-6">
											<?endif;?>

											<?foreach($arItem["VALUES"] as $val => $ar):?>
												<?$classLabel = 'form-checkbox__label color-theme-hover'?>
												<?if($j > $numVisiblePropValues && !$isHidden && !$isSize):
													$isHidden = true;?>
													<div class="hidden_values">
												<?endif;?>
												<?if ($isSize):?>
													<div class="line-block__item">
														<?$classLabel = 'sku-props__value sku-props__value--text-lg font_14 ';
														if ($ar["CHECKED"]) $classLabel .= ' sku-props__value--active';?>
												<?endif;?>
												<div class="filter-item">
													<input
														data-label="<?= $arItem['IS_PROP_INLINE'] ? $arItem['NAME'] : $ar["VALUE"]; ?>"
														type="checkbox"
														value="<? echo $ar["HTML_VALUE"] ?>"
														name="<? echo $ar["CONTROL_NAME"] ?>"
														id="<? echo $ar["CONTROL_ID"] ?>"
														<? echo $ar["DISABLED"] ? 'disabled': '' ?>
														<? echo $ar["CHECKED"]? 'checked="checked"': '' ?>
														onclick="smartFilter.click(this)"
														class="form-checkbox__input"
														autocomplete="off"
													/>
													<label data-role="label_<?=$ar["CONTROL_ID"]?>" class="bx_filter_param_label <?=$classLabel;?> <?=($arItem['IS_PROP_INLINE'] ? "form-checkbox__label--toggle" : "");?> <?=($i==$count ? "last" : "");?> <? echo $ar["DISABLED"] ? 'disabled': '' ?>" for="<? echo $ar["CONTROL_ID"] ?>">
														<span class="bx_filter_input_checkbox">

															<span class="bx_filter_param_text" title="<?= $arItem['IS_PROP_INLINE'] ? $arItem['NAME'] : $ar["VALUE"]; ?>"><?= $arItem['IS_PROP_INLINE'] ? '<div class="dropdown-select__title-text">'.$arItem['NAME'].'</div>' : $ar["VALUE"]; ?><?
															if ($arParams["DISPLAY_ELEMENT_COUNT"] !== "N" && isset($ar["ELEMENT_COUNT"]) && !$isSize):
																?><span> (<span data-role="count_<?=$ar["CONTROL_ID"]?>"><? echo $ar["ELEMENT_COUNT"]; ?></span>)</span><?
															endif;?></span>
														</span>
														<?if (!$isSize):?>
														<span class="form-checkbox__box form-box"></span>
														<?endif;?>
													</label>
												</div>
												<?$i++;?>
												<?$j++;?>

												<?if ($isSize):?>
													</div>
												<?endif;?>
											<?endforeach;?>
											<?if ($count):?>
												<?if($isHidden):?>
													</div>
													<div class="inner_expand_text font_13"><span class="expand_block dotted link-opacity-color link-opacity-color--hover"><?=Loc::getMessage("FILTER_EXPAND_VALUES");?></span></div>
												<?endif;?>
												</div>
											<?endif;?>

											<?if ($isSize):?>
												</div>
											<?endif;?>

											<? if( $arItem['IS_PROP_INLINE'] ): ?>
												<span class="delete_filter" title="<?=Loc::getMessage("CLEAR_VALUE")?>">Clear
												</span>
												</div>
											<? endif; ?>
									<?}?>
								</div>
								<? if( !$arItem['IS_PROP_INLINE'] ): ?>
									<div class="bx_filter_button_box active">
										<button type="button" data-f="<?=Loc::getMessage('CT_BCSF_SET_FILTER')?>" data-fi="<?=Loc::getMessage('CT_BCSF_SET_FILTER_TI')?>" data-fr="<?=Loc::getMessage('CT_BCSF_SET_FILTER_TR')?>" data-frm="<?=Loc::getMessage('CT_BCSF_SET_FILTER_TRM')?>" class="blue-btn filter-submit bx_filter_container_modef btn btn-default btn-secondary-black btn-sm btn-wide "><?=Loc::getMessage("CT_BCSF_SET_FILTER")?> <span></span></button>
									</div>
								<? endif; ?>
							</div>
						</div>
					</div>
				<?}?>
				<?if($isFilter):?>
					<button class="blue-btn filter-submit bx_filter_search_reset btn-link-text font_14 dotted link-opacity-color link-opacity-color--hover<?=($bActiveFilter && $bActiveFilter[1] != 'clear' ? '' : ' hidden');?>" type="reset" id="del_filter" name="del_filter" data-href="">
						<span><?=Loc::getMessage("CT_BCSF_DEL_FILTER")?></span>
					</button>
				<?endif;?>
			</div>

			<?if ($isFilter):?>
				<div class="bx_filter_button_box active hidden">
					<div class="bx_filter_block">
						<div class="bx_filter_parameters_box_container flexbox flexbox--direction-row gap gap--12">
							<?if($arParams["FILTER_VIEW_MODE"] == "HORIZONTAL"):?>
								<div class="bx_filter_popup_result right" id="modef_mobile" <?if(!isset($arResult["ELEMENT_COUNT"])) echo 'style="display:none"';?>>
									<?echo GetMessage("CT_BCSF_FILTER_COUNT", array("#ELEMENT_COUNT#" => '<span id="modef_num_mobile">'.intval($arResult["ELEMENT_COUNT"]).'</span>'));?>
									<a href="<?echo $arResult["FILTER_URL"]?>" class="button white_bg"><?echo GetMessage("CT_BCSF_FILTER_SHOW")?></a>
								</div>
							<?endif?>
							<div class="bx_filter_popup_result right font_14" id="modef" <?if(!isset($arResult["ELEMENT_COUNT"])) echo 'style="display:none"';?>>
								<?echo GetMessage("CT_BCSF_FILTER_COUNT", array("#ELEMENT_COUNT#" => '<span id="modef_num">'.intval($arResult["ELEMENT_COUNT"]).'</span>'));?>
								<!-- noindex -->
								<a href="<?echo $arResult["FORM_ACTION"]?>" class="popup-result-link animate-arrow-hover" rel="nofollow" title="<?echo GetMessage("CT_BCSF_FILTER_SHOW")?>">
									<span class="arrow-all arrow-all--light-stroke">
										<span class="arrow-all__item-line arrow-all--light-bgcolor"></span>
									</span>
								</a>
								<!-- /noindex -->
							</div>
							<input class="bx_filter_search_button btn btn-default btn-elg" type="submit" id="set_filter" name="set_filter"  value="<?=GetMessage("CT_BCSF_SET_FILTER")?>" />
							
						</div>
					</div>
				</div>
			<?endif;?>
		</form>
		<script>
			var smartFilter = new JCSmartFilter('<?echo CUtil::JSEscape($arResult["FORM_ACTION"])?>', '<?=$arParams["VIEW_MODE"];?>', <?=CUtil::PhpToJSObject($arResult["JS_FILTER_PARAMS"])?>);
			BX.message({SELECTED: '<? echo GetMessage("SELECTED"); ?>'});
			BX.ready(() => smartFilter.buildSelectedFilters())
		</script>
	</div>
<?}?>