<?php
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['type'])) {
        $session = \Bitrix\Main\Application::getInstance()->getSession();
        $session->set('CATALOG_ITEM_TYPE', $_POST['type']);
    }
}