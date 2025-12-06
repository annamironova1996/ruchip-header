<?
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();
$this->setFrameMode(true);

$INPUT_ID = trim($arParams["~INPUT_ID"]);
if(strlen($INPUT_ID) <= 0)
	$INPUT_ID = "title-search-input";
$INPUT_ID = CUtil::JSEscape($INPUT_ID);
$CONTAINER_ID = trim($arParams["~CONTAINER_ID"]);
if(strlen($CONTAINER_ID) <= 0)
	$CONTAINER_ID = "title-search";
$CONTAINER_ID = CUtil::JSEscape($CONTAINER_ID);

global $isFixedTopSearch;
$INPUT_ID_TMP = $INPUT_ID;
if(isset($isFixedTopSearch) && $isFixedTopSearch)
{
	$CONTAINER_ID .= 'tf';
	$INPUT_ID .= 'tf';
	$isFixedTopSearch = false;
}
?>
<?if($arParams["SHOW_INPUT"] !== "N"):?>
	<div class="header-search" id="<?=$CONTAINER_ID?>">
		<form action="/search/" class="header-search-form">
		<input
			id="<?=$INPUT_ID?>" type="search" name="q" value=""
			autocomplete="off"
			placeholder="Поиск по партномеру среди 12 000 000 млн товаров"
		/>
		</form>
	</div>
<?endif;?>

<script type="text/javascript">
	/*var jsControl;
	BX.ready(function(){
		
		jsControl = new JCTitleSearch2({
			'AJAX_PAGE' : '<?=CUtil::JSEscape(POST_FORM_ACTION_URI)?>',
			'CONTAINER_ID': '<?=$CONTAINER_ID?>',
			'INPUT_ID': '<?=$INPUT_ID?>',
			'INPUT_ID_TMP': '<?=$INPUT_ID?>',
			'MIN_QUERY_LEN': 2
		});
			
	})*/
</script>