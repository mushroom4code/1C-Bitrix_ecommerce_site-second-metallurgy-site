<?php
require_once('conf.php');
function num_decline($number, $declination_array)
{
    $ostatok = $number % 100;
    if ($ostatok >= 11 && $ostatok <= 19) {
        $ending = $declination_array[2];
    } else {
        $i = $number % 10;
        switch ($i) {
            case (1):
                $ending = $declination_array[0];
                break;
            case (2):
            case (3):
            case (4):
                $ending = $declination_array[1];
                break;
            default:
                $ending = $declination_array[2];
        }
    }
    return /*$number . ' ' . */ $ending;
}

function IBlockElementAfterSaveHandler($arg1, $arg2 = false)
{

    static $use_handler = true;

    if ($use_handler) {
        CModule::IncludeModule("iblock");
        CModule::IncludeModule("catalog");

        $ELEMENT_ID = false;

        if (is_int($arg1) && isset($arg2["QUANTITY"])) {
            $ELEMENT_ID = $arg1;
        } elseif (is_array($arg1) && $arg1["ID"] > 0) {
            $arElementFields = CIBlockElement::GetByID($arg1["ID"])->GetNext();
            if (in_array($arElementFields["IBLOCK_ID"], array(5))) {
                $ELEMENT_ID = $arg1["ID"];
            }
        }

        if ($ELEMENT_ID) {
            $base_price = CPrice::GetBasePrice($ELEMENT_ID);
            if (!$base_price) {
                CIBlockElement::SetPropertyValuesEx($ELEMENT_ID, false, array('NO_PRICE' => 'Y'));
                $use_handler = false;
                CPrice::DeleteByProduct($ELEMENT_ID);
                $arPriceFields = array(
                    "PRODUCT_ID" => $ELEMENT_ID,
                    "CATALOG_GROUP_ID" => 1,
                    "PRICE" => 0,
                    "CURRENCY" => 'RUB',
                    "QUANTITY_FROM" => false,
                    "QUANTITY_TO" => false,
                );
                CPrice::Add($arPriceFields);
                $use_handler = true;
            } else {
                if (floatval($base_price['PRICE']) == 0) {
                    CIBlockElement::SetPropertyValuesEx($ELEMENT_ID, false, array('NO_PRICE' => 'Y'));
                } else {
                    CIBlockElement::SetPropertyValuesEx($ELEMENT_ID, false, array('NO_PRICE' => 'N'));
                }
            }
        }
    }
}

const arProductCountries = [' Россия', ' Китай', ' Европа'];
function IBlockElementBeforeSaveHandler(&$arFields) {
    $params = array(
        "max_len" => "200",
        "change_case" => "L",
        "replace_space" => "_",
        "replace_other" => "_",
        "delete_repeat_replace" => "true",
        "use_google" => "false",
    );

    if (strlen($arFields["NAME"])>0 && strlen($arFields["CODE"])<=0 && $arFields["IBLOCK_ID"] == 5) {
        $arFields['CODE'] = CUtil::translit($arFields["NAME"], "ru", $params);
    }

    foreach (arProductCountries as $country) {
        $arFields['NAME'] = str_replace($country, "", $arFields['NAME']);
    }
}

AddEventHandler("iblock", "OnAfterIBlockElementUpdate", "IBlockElementAfterSaveHandler");
AddEventHandler("iblock", "OnAfterIBlockElementAdd", "IBlockElementAfterSaveHandler");

AddEventHandler("catalog", "OnPriceAdd", "IBlockElementAfterSaveHandler");
AddEventHandler("catalog", "OnPriceUpdate", "IBlockElementAfterSaveHandler");
AddEventHandler("catalog", "OnProductUpdate", "IBlockElementAfterSaveHandler");

AddEventHandler("iblock", "OnBeforeIBlockElementUpdate", "IBlockElementBeforeSaveHandler");
AddEventHandler("iblock", "OnBeforeIblockElementAdd", "IBlockElementBeforeSaveHandler");

function BeforeIndexHandler($arFields)
{
    if(!CModule::IncludeModule("iblock"))
        return $arFields;
    if($arFields["MODULE_ID"] == "iblock")
    {
        $db_props = CIBlockElement::GetProperty(                        // Запросим свойства индексируемого элемента
            $arFields["PARAM2"],         // BLOCK_ID индексируемого свойства
            $arFields["ITEM_ID"],          // ID индексируемого свойства
            array("sort" => "asc"),       // Сортировка (можно упустить)
            Array("CODE"=>"CML2_ARTICLE")); // CODE свойства (в данном случае артикул)
        if($ar_props = $db_props->Fetch())
            $arFields["TITLE"] .= " ".$ar_props["VALUE"];   // Добавим свойство в конец заголовка индексируемого элемента
    }
    return $arFields; // вернём изменения
}

AddEventHandler("search", "BeforeIndex", "BeforeIndexHandler");

function setImagesToSectionAndElements() {
    if(CModule::IncludeModule("iblock"))
    {
        $bs = new CIBlockSection;
        $el = new CIBlockElement;

        $rsSect = CIBlockSection::GetList(array(), ['DEPTH_LEVEL' => 3, 'PICTURE' => false]);
        while ($arSect = $rsSect->GetNext())
        {
            $rsElem = CIBlockElement::GetList(array(), ['SECTION_ID' => $arSect['ID']]);
            while ($arElem = $rsElem->GetNext()) {
                if ($arElem['PREVIEW_PICTURE']){
                    $updateResult = $bs->Update($arSect['ID'], ['PICTURE' => CFile::MakeFileArray($arElem["PREVIEW_PICTURE"])]);
                    break;
                }
            }
        }

        $arSections = [];
        $rsElement = CIBlockElement::GetList([], ['IBLOCK_ID' => 5, "PREVIEW_PICTURE" => false, "DETAIL_PICTURE" => false]);
        while ($arElement = $rsElement->GetNext()) {
            if (array_key_exists($arElement['IBLOCK_SECTION_ID'], $arSections) && $arSections[$arElement['IBLOCK_SECTION_ID']]) {
                $el->Update(
                    $arElement['ID'],
                    [
                        'PREVIEW_PICTURE' => CFile::MakeFileArray($arSections[$arElement['IBLOCK_SECTION_ID']]),
                        'DETAIL_PICTURE' => CFile::MakeFileArray($arSections[$arElement['IBLOCK_SECTION_ID']])
                    ]
                );
            } else {
                $rsSection = CIBlockSection::GetList([],['ID' => $arElement['IBLOCK_SECTION_ID'], '!PICTURE' => false ]);
                if ($arSection = $rsSection->GetNext()) {
                    $el->Update(
                        $arElement['ID'],
                        [
                            'PREVIEW_PICTURE' => CFile::MakeFileArray($arSection['PICTURE']),
                            'DETAIL_PICTURE' => CFile::MakeFileArray($arSection['PICTURE'])
                        ]
                    );
                    $arSections[$arElement['IBLOCK_SECTION_ID']] = $arSection['PICTURE'];
                } else {
                    $arSections[$arElement['IBLOCK_SECTION_ID']] = false;
                }
            }
        }
    }
    return "setImagesToSectionAndElements();";
}


AddEventHandler("main", "OnBeforeUserRegister", "addPhoneOnReg");
function addPhoneOnReg(&$arParams)
{
    global $APPLICATION;
    if (strlen($_REQUEST["PERSONAL_PHONE"]) > 0) {
        if (preg_match('/^\+7\(\d{3}\)\d{3}-\d{2}-\d{2}$/', $_REQUEST["PERSONAL_PHONE"])) {
            $arParams['PERSONAL_PHONE'] = htmlspecialcharsbx($_REQUEST["PERSONAL_PHONE"]);
        } else {
            $APPLICATION->ThrowException("Неверный номер телефона.");
            return false;
        }
    }
}
