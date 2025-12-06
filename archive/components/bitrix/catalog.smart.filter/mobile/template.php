<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
$this->setFrameMode(true);
use \Bitrix\Main\Localization\Loc;
if($arResult["ITEMS"]){?>
	<?global $filter_exists;?>
	<?$filter_exists = "filter_exists";?>
	<?$bActiveFilter = Kdelo\Chip\Site::checkActiveFilterPage([
		'SEF_URL' => $arParams["SEF_RULE_FILTER"],
		'GLOBAL_FILTER' => $arParams['FILTER_NAME']
	]);
	$applyCount = 0;
	if($bActiveFilter)
	{
		foreach($arResult["ITEMS"] as $key => $arItem){
			if (isset($arItem["VALUES"]) && $arItem["VALUES"]) {
				foreach($arItem["VALUES"] AS $ar)
				{
					if($ar["CHECKED"])
					{
						$applyCount += 1;
						break;
					}
				}
			}
		}
	}
	?>
	<button type="button" class="filters-button">
		<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg">
			<path d="M4.14258 14.0003C4.48577 13.0293 5.41181 12.3337 6.50032 12.3337C7.58882 12.3337 8.51491 13.0293 8.85807 14.0003H17.3337V15.667H8.85807C8.51491 16.638 7.58882 17.3337 6.50032 17.3337C5.41181 17.3337 4.48577 16.638 4.14258 15.667H0.666992V14.0003H4.14258ZM9.14257 8.16699C9.48574 7.196 10.4118 6.50032 11.5003 6.50032C12.5888 6.50032 13.5149 7.196 13.8581 8.16699H17.3337V9.83366H13.8581C13.5149 10.8047 12.5888 11.5003 11.5003 11.5003C10.4118 11.5003 9.48574 10.8047 9.14257 9.83366H0.666992V8.16699H9.14257ZM4.14258 2.33366C4.48577 1.36267 5.41181 0.666992 6.50032 0.666992C7.58882 0.666992 8.51491 1.36267 8.85807 2.33366H17.3337V4.00032H8.85807C8.51491 4.97132 7.58882 5.66699 6.50032 5.66699C5.41181 5.66699 4.48577 4.97132 4.14258 4.00032H0.666992V2.33366H4.14258ZM6.50032 4.00032C6.96056 4.00032 7.33366 3.62722 7.33366 3.16699C7.33366 2.70676 6.96056 2.33366 6.50032 2.33366C6.04009 2.33366 5.66699 2.70676 5.66699 3.16699C5.66699 3.62722 6.04009 4.00032 6.50032 4.00032ZM11.5003 9.83366C11.9606 9.83366 12.3337 9.46057 12.3337 9.00032C12.3337 8.54007 11.9606 8.16699 11.5003 8.16699C11.0401 8.16699 10.667 8.54007 10.667 9.00032C10.667 9.46057 11.0401 9.83366 11.5003 9.83366ZM6.50032 15.667C6.96056 15.667 7.33366 15.2939 7.33366 14.8337C7.33366 14.3734 6.96056 14.0003 6.50032 14.0003C6.04009 14.0003 5.66699 14.3734 5.66699 14.8337C5.66699 15.2939 6.04009 15.667 6.50032 15.667Z" fill="black"></path>
		</svg>
		<span>Фильтры<?if($applyCount):?> (<?=$applyCount;?>)<?endif;?></span>
	</button>
	<div class="filters-mob bx_filter compact">
		<button type="button" class="mob-title">
			<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
				<path d="M6.52337 9.16658H16.6663V10.8332H6.52337L10.9933 15.3032L9.81484 16.4817L3.33301 9.99992L9.81484 3.51807L10.9933 4.69657L6.52337 9.16658Z" fill="#071C2F"></path></svg><span>Фильтры</span>
		</button>
		<div class="filters-search__inner">
		<form class="filters-search" parent-delete>
			<input type="search" name="query" value="<?=htmlspecialcharsEx($_GET['query']);?>" placeholder="Поиск по категории">
			<button type="button" class="filters-search__delete" button-delete style="display: none">
				<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
					<g opacity="0.4">
						<path d="M9.99935 18.3333C5.39697 18.3333 1.66602 14.6023 1.66602 9.99996C1.66602 5.39758 5.39697 1.66663 9.99935 1.66663C14.6017 1.66663 18.3327 5.39758 18.3327 9.99996C18.3327 14.6023 14.6017 18.3333 9.99935 18.3333ZM9.99935 8.82146L7.64232 6.46443L6.46381 7.64293L8.82085 9.99996L6.46381 12.357L7.64232 13.5355L9.99935 11.1785L12.3563 13.5355L13.5348 12.357L11.1778 9.99996L13.5348 7.64293L12.3563 6.46443L9.99935 8.82146Z" fill="#071C2F" />
					</g>
				</svg>
			</button>
		</form>
		<form id="filterForm" name="<?echo $arResult["FILTER_NAME"]."_form"?>" action="<?echo $arResult["FORM_ACTION"]?>" method="get" class="smartfilter">
			
			<div class="bx_filter_parameters filters-list">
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
					<div class="filters-item bx_filter_parameters_box prop_type_<?=$arItem["PROPERTY_TYPE"];?><?=(isset($arItem['PROPERTY_SET']) && $arItem['PROPERTY_SET'] == 'Y' ? ' set opened' : '');?> dropdown-select <?= $arItem['IS_PROP_INLINE'] ? '' : 'dropdown-select--with-dropdown'; ?>" data-prop_code="<?=strtolower($arItem["CODE"]);?>" data-check_prop_inline="<?= $arItem['IS_PROP_INLINE'] ? 'true' : 'false'; ?>" data-property_id="<?=$arItem["ID"]?>" data-visible_by_class="#mobilefilter-overlay">
					
						<?if( !$arItem['IS_PROP_INLINE'] ):?>
							<button
								type="button"
								data-title="<?=htmlspecialcharsEx($arItem["NAME"]);?>"
								class="filters-title"
							>
								<span><?=$arItem["NAME"]?><span class="count_selected"><?=(isset($arItem['COUNT_SELECTED']) && $arItem['COUNT_SELECTED'] ? ' ('.$arItem['COUNT_SELECTED'] . ')' : '');?></span></span>
								<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
									<path d="M5 8L10 13L15 8" stroke="#071C2F" stroke-width="1.3"></path>
								</svg>
							</button>
						<?endif;?>
						<?$style = "";
						if( $arItem['IS_PROP_INLINE'] ){
							$style = "style='display:block;'";
						}?>
						<div class="filters-show bx_filter_block<?= $arItem['IS_PROP_INLINE'] ? " limited_block" : ' dropdown-select__list dropdown-menu-wrapper';?> <?= $bWithFilterHint ? " bx_filter_block--whint" : '';?>" <?= $style; ?>>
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
									<?}?>
								</div>
							</div>
						</div>
					</div>
				<?}?>
				<div class="filters-buttons" style="display:grid;">
					<button class="filters-all-drop " type="reset" id="del_filter" name="del_filter" data-href="">
						<span><?=Loc::getMessage("CT_BCSF_DEL_FILTER")?></span>
					</button>
					<!-- noindex -->
					<button id="set_filter" type="button" href="<?echo $arResult["FORM_ACTION"]?>" class="blue-btn filters-all-submit" rel="nofollow" title="<?echo GetMessage("CT_BCSF_FILTER_SHOW")?>">
						Применить
					</button>
					<!-- /noindex -->
				</div>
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
			</div>
		</form>
		<script>
			var smartFilter = new JCSmartFilter('<?echo CUtil::JSEscape($arResult["FORM_ACTION"])?>', '<?=$arParams["VIEW_MODE"];?>', <?=CUtil::PhpToJSObject($arResult["JS_FILTER_PARAMS"])?>);
			BX.message({SELECTED: '<? echo GetMessage("SELECTED"); ?>'});
		</script>
	</div>
	</div>
<?}?>