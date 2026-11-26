<?php

$arResult["PERSONAL_PHONE"] = strlen($_REQUEST["PERSONAL_PHONE"]) > 0 ? $_REQUEST["PERSONAL_PHONE"] : "";
$arResult["PERSONAL_PHONE"] = htmlspecialcharsbx($arResult["PERSONAL_PHONE"]);
