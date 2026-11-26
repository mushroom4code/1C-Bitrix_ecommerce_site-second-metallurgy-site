<?php 
die;
require_once($_SERVER['DOCUMENT_ROOT'] . "/bitrix/modules/main/include/prolog_before.php");
\Bitrix\Main\Loader::includeModule('iblock');
/*if (mail("info@<<Заменено для анонимности>>.org","Test","\r\nВерсия PHP \r\nТестовое письмо!")){
    echo "Отправлено";
}*/

if ( $USER->IsAuthorized() )
{
    if ($USER->GetID() == '1') {
        
        echo "<table border='1' aling='left' cellpadding='3' cellspacing='3'>";
        
        $row = 1;
        if (($handle = fopen("photo_art_<<Заменено для анонимности>>.csv", "r")) !== FALSE) {
            $i = 1;
            while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
                $num = count($data);
                $row++;
                
                /*echo "<pre>";
                 print_r($data);
                 echo "</pre>";*/
                // die;
                
                for ($c=0; $c < $num; $c++) {
                    
                    if ($c == 1)
                    {
                        $art = $data[$c];
                    }
                    if ($c == 2)
                    {
                        $name = $data[$c];
                    }
                    if ($c == 3)
                    {
                        $photo = $data[$c];
                    }
                    
                }
                
                
                if (!empty($art)){
                    
                    $arSelect = Array("ID", "XML_ID", "NAME", "DETAIL_PAGE_URL", "PREVIEW_PICTURE", "DETAIL_PICTURE");
                    $arSort = array('NAME'=>'ASC');
                    
                    $arFilter = array('IBLOCK_ID' => 5, "PROPERTY_27" => $art,  'ACTIVE'=>'Y');
                    
                    $res = CIBlockElement::GetList($arSort, $arFilter, false, false, $arSelect);
                    
                    echo "<tr>";
                    echo "<td>".$art."</td>";
                    echo "<td>".$name."</td>";
                    echo "<td>".$photo."</td>";
                    
                    
                    if ( $res->SelectedRowsCount() > 0 ){
                        echo "<td>";
                        while($ar_result_in = $res->GetNext()) {
                            echo "<pre>";
                            print_r($ar_result_in);
                            echo "</pre>";
                            
                            /*$el = new CIBlockElement;
                            $arLoadProductArray = Array(
                                "MODIFIED_BY"    => $USER->GetID(),
                                "PREVIEW_PICTURE" => CFile::MakeFileArray($_SERVER["DOCUMENT_ROOT"]."/upload/for<<Заменено для анонимности>>/".$photo),
                                "DETAIL_PICTURE" => CFile::MakeFileArray($_SERVER["DOCUMENT_ROOT"]."/upload/for<<Заменено для анонимности>>/".$photo)
                            );
                            $PRODUCT_ID = $ar_result_in['ID'];
                            $result = $el->Update($PRODUCT_ID, $arLoadProductArray);*/
                        }
                        echo "</td>";
                    }
                    echo "</tr>";
                    
                }
                
                unset($art);
                unset($name);
                unset($photo);
                //die;
                
            }
        }
        
        echo "</table>";
        
    }
}

die;
if ( $USER->IsAuthorized() )
{
    if ($USER->GetID() == '1') {
        
        /*все товары*/
        
        $arSelectRs = Array("ID", "NAME", "DETAIL_PAGE_URL", "DETAIL_PICTURE", "PROPERTY_27");
        $arSortRs = array();
        
        $arFilterRs = array('IBLOCK_ID'=>"5");
        $db_list_inRs = CIBlockElement::GetList($arSortRs, $arFilterRs, false, false, $arSelectRs);
        
        $res_rows = intval($db_list_inRs->SelectedRowsCount());
        
        if ($res_rows > 0) {
            echo "<table border='1'>";
            while($ar_result_inRs = $db_list_inRs->GetNext()){
                //echo $ar_result_inRs['NAME']." -- ".$ar_result_inRs['PROPERTY_27_VALUE'];
                //echo "<br>";
                echo "<tr>";
                echo "<td>".$ar_result_inRs['PROPERTY_27_VALUE']."</td>";
                echo "</tr>";
            }
            echo "</table>";
        }
        
    }
}
die;
if ( $USER->IsAuthorized() )
{
    $new_array = array();
    //echo var_dump($new_array);
    $property_enums = CIBlockPropertyEnum::GetList(Array("DEF"=>"DESC", "SORT"=>"ASC"), Array("IBLOCK_ID"=>'5', "CODE"=>"DLINA"));
    while($enum_fields = $property_enums->GetNext())
    {
        //if ($enum_fields['ID'] == '15851') {
        if ($enum_fields['VALUE'] != '0'){
            //echo $enum_fields["ID"]." - ".$enum_fields["VALUE"]."<br>";
            
            /*echo "<pre>";
             print_r($enum_fields);
             echo "</pre>";*/
            
            $new_array[] = array (
                'ID' => $enum_fields['ID'],
                'VALUE' => str_replace(",",".",$enum_fields['VALUE']),
                'SORT' => $enum_fields['SORT']);
            
        }
        //}
        //die;
    }
    
    
    /* echo "<pre>";
     print_r($new_array);
     echo "</pre>";*/
    
    usort($new_array, function($a, $b) {
        $a = $a['VALUE'];
        $b = $b['VALUE'];
        
        
        if ($a == $b) {
            return 0;
        } elseif (($a < $b)) {
            return empty($a) ? 1 : -1;
        } else {
            return empty($b) ? -1 : 1;
        }
    });
        $i = 10;
        foreach($new_array as $k => $v)
        {
            //echo $v['ID'];
            echo $v['VALUE'];
            //echo $v['SORT'];
            echo "<br>";
            echo $i;
            
            if (!empty($v['ID'])) {
                /*$ibpenum = new CIBlockPropertyEnum;
                 $ibpenum->Update($v['ID'], Array('SORT'=>$i));*/
                $i+=10;
            }
            
            
            echo "<br>";
        }
        
        echo "<pre>";
        print_r($new_array);
        echo "</pre>";
        
}

?>