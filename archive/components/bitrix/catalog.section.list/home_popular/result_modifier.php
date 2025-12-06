<?php


if($arResult['SECTIONS'])
{
	foreach($arResult['SECTIONS'] as $index => $arSection)
	{
		$arResult['SECTIONS'][$index]['SUB_SECTION_COUNT'] = \CIBlockSection::GetCount(
			[
				'GLOBAL_ACTIVE' => 'Y',
				'ACTIVE' => 'Y',
				'SECTION_ID' => $arSection['ID'],
				'IBLOCK_ID' => $arParmas['IBLOCK_ID'],
			]
		);
	}
}