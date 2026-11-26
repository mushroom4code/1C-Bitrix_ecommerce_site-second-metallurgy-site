<?
if(!defined("B_PROLOG_INCLUDED")||B_PROLOG_INCLUDED!==true)die();

CModule::IncludeModule('iblock');

$arSelectBann = Array("ID", "NAME", "PREVIEW_PICTURE", "PREVIEW_TEXT", "PROPERTY_LINK");
$arSortBann = array( "date_active_from" => "desc" );
$arFilterBann = array('IBLOCK_ID'=>"4", 'ACTIVE'=>'Y', 'GLOBAL_ACTIVE'=>'Y');

$db_list_bann = CIBlockElement::GetList($arSortBann, $arFilterBann, false, false, $arSelectBann);

$res_rows = intval($db_list_bann->SelectedRowsCount());

if ($res_rows > 0) {
    
    while($ar_result_bann = $db_list_bann->GetNext())
    {
        if (isset($ar_result_bann)){
            $bannPath = CFile::GetPath($ar_result_bann["PREVIEW_PICTURE"]);
            $bannText = $ar_result_bann['PREVIEW_TEXT'];
            $bannLink = $ar_result_bann['PROPERTY_LINK_VALUE'];
            
            $arResult['utp_menu'][$i]['bannPath'] = $bannPath;
            $arResult['utp_menu'][$i]['bannText'] = $bannText;
            $arResult['utp_menu'][$i]['bannLink'] = $bannLink;
            $arResult['utp_menu'][$i]["Y"] = $this->sqr(2);
                                 }
                                 }
                            }
$this->IncludeComponentTemplate();

?>