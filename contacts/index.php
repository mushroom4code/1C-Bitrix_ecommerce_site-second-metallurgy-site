<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Контакты");
?>

    <div class="row">
        <div class="col-12">
            <div class="map-box" id="map-main-page"></div>
        </div>
    </div>
    <div class="row h-100 mt-5">
        <?php
        $APPLICATION->IncludeFile(
            SITE_DIR . "include/contacts_content.php",
            array(),
            array("MODE" => "html")
        );
        ?>
    </div>
<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php") ?>