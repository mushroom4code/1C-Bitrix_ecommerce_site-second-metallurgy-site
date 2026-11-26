<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Политика конфиденциальности");
?>
    <div class="row height-100 mt-5">
        <?php
        $APPLICATION->IncludeFile(
            SITE_DIR . "include/private_policy_content.php",
            array(),
            array("MODE" => "html")
        );
        ?>
    </div>

<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php");


