<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true) die();

if ($arResult['ITEMS']) {
    foreach ($arResult['ITEMS'] as $key => $item) {
        $new_key = $item['PRODUCT_ID'];
        unset($arResult['ITEMS'][$key]);
        $arResult['ITEMS'][$new_key] = $item;
    }

    $rsItems = CIBlockElement::GetList(
        [],
        ['ID' => array_keys($arResult['ITEMS'])],
        false,
        false,
        ['ID', 'PREVIEW_PICTURE']
    );
    while ($arItem = $rsItems->GetNext()) {
        if ($arItem['PREVIEW_PICTURE']) {
            $arResult['ITEMS'][$arItem['ID']]['PREVIEW_PICTURE'] = CFile::GetPath($arItem['PREVIEW_PICTURE']);
        } else {
            $arResult['ITEMS'][$arItem['ID']]['PREVIEW_PICTURE'] = false;
        }
    }
}
?>