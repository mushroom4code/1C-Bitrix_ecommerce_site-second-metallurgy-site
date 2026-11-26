<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/modules/main/include/prolog_before.php");
?>

<?php
CModule::IncludeModule("sale");
CModule::IncludeModule("catalog");
/* Addition of the goods in a basket at addition in a basket */
if ($_POST["ajaxaddid"] && $_POST["ajaxaction"] == 'add') {
    Add2BasketByProductID($_POST["ajaxaddid"], 1, array());
}
/* Goods removal at pressing on to remove in a small basket */
if ($_POST["ajaxdeleteid"] && $_POST["ajaxaction"] == 'delete') {
    CSaleBasket::Delete($_POST["ajaxdeleteid"]);
}
/* Changes of quantity of the goods after receipt of inquiry from a small basket */
if ($_POST["ajaxbasketcountid"] && $_POST["ajaxbasketcount"] && $_POST["ajaxaction"] == 'update') {
    $arFields = array(
        "QUANTITY" => $_POST["ajaxbasketcount"]
    );
    CSaleBasket::Update($_POST["ajaxbasketcountid"], $arFields);
}

if (!CModule::IncludeModule("sale")) {
    ShowError(GetMessage("SALE_MODULE_NOT_INSTALL"));
    return;
}
$arParams["PATH_TO_BASKET"] = "/personal/cart/";
$arParams["PATH_TO_ORDER"] = "/personal/order/";
$arParams['SHOW_DELAY'] = (isset($arParams['SHOW_DELAY']) && $arParams['SHOW_DELAY'] == 'N' ? 'N' : 'Y');
$arParams['SHOW_NOTAVAIL'] = (isset($arParams['SHOW_NOTAVAIL']) && $arParams['SHOW_NOTAVAIL'] == 'N' ? 'N' : 'Y');
$arParams['SHOW_SUBSCRIBE'] = (isset($arParams['SHOW_SUBSCRIBE']) && $arParams['SHOW_SUBSCRIBE'] == 'N' ? 'N' : 'Y');

$bReady = false;
$bDelay = false;
$bNotAvail = false;
$bSubscribe = false;
$arItems = array();
$arReadyItems = array();
$allSum = 0.0;
$allWeight = 0.0;
$arBasketItems = array();
$arSetParentWeight = array();

$fuserId = (int)CSaleBasket::GetBasketUserID(true);
if ($fuserId > 0) {
    $rsBaskets = CSaleBasket::GetList(
        array("ID" => "ASC"),
        array("FUSER_ID" => $fuserId, "LID" => SITE_ID, "ORDER_ID" => "NULL"),
        false,
        false,
        array(
            "ID", "NAME", "CALLBACK_FUNC", "MODULE", "PRODUCT_ID", "QUANTITY", "DELAY", "CAN_BUY",
            "PRICE", "WEIGHT", "DETAIL_PAGE_URL", "NOTES", "CURRENCY", "VAT_RATE", "CATALOG_XML_ID",
            "PRODUCT_XML_ID", "SUBSCRIBE", "DISCOUNT_PRICE", "PRODUCT_PROVIDER_CLASS", "TYPE", "SET_PARENT_ID",
            "PRODUCT_PRICE_ID", 'CUSTOM_PRICE', 'BASE_PRICE'
        )
    );
    while ($arItem = $rsBaskets->GetNext()) {
        $arBasketItems[] = $arItem;

        if (CSaleBasketHelper::isSetItem($arItem))
            $arSetParentWeight[$arItem["SET_PARENT_ID"]] += $arItem["WEIGHT"] * $arItem['QUANTITY'];
    }
}
if (!empty($arBasketItems)) {
    // count weight for set parent products
    foreach ($arBasketItems as &$arItem) {
        if (CSaleBasketHelper::isSetParent($arItem))
            $arItem["WEIGHT"] = $arSetParentWeight[$arItem["ID"]] / $arItem["QUANTITY"];
    }
    unset($arItem);

    foreach ($arBasketItems as &$arItem) {
        if (CSaleBasketHelper::isSetItem($arItem))
            continue;

        $boolOneReady = false;
        if ($arItem["DELAY"] == "N" && $arItem["CAN_BUY"] == "Y") {
            $boolOneReady = true;
            $bReady = true;
            $allSum += ($arItem["PRICE"] * $arItem["QUANTITY"]);
            $allWeight += ($arItem["WEIGHT"] * $arItem["QUANTITY"]);
        } elseif ($arItem["DELAY"] == "Y" && $arItem["CAN_BUY"] == "Y") {
            if ('N' == $arParams['SHOW_DELAY'])
                continue;
            $bDelay = true;
        } elseif ($arItem["CAN_BUY"] == "N" && $arItem["SUBSCRIBE"] == "N") {
            if ('N' == $arParams['SHOW_NOTAVAIL'])
                continue;
            $bNotAvail = true;
        } elseif ($arItem["CAN_BUY"] == "N" && $arItem["SUBSCRIBE"] == "Y") {
            if ('N' == $arParams['SHOW_SUBSCRIBE'])
                continue;
            $bSubscribe = true;
        }

        if (!$boolOneReady) {
            $arItem["PRICE_FORMATED"] = SaleFormatCurrency($arItem["PRICE"], $arItem["CURRENCY"]);
            $arItems[] = $arItem;
        } else {
            $arReadyItems[] = $arItem;
        }
    }
}

if (!empty($arReadyItems)) {
    $arOrder = array(
        'SITE_ID' => SITE_ID,
        'USER_ID' => $USER->GetID(),
        'ORDER_PRICE' => $allSum,
        'ORDER_WEIGHT' => $allWeight,
        'BASKET_ITEMS' => $arReadyItems
    );

    $arOptions = array();

    $arErrors = array();

    CSaleDiscount::DoProcessOrder($arOrder, $arOptions, $arErrors);

    foreach ($arOrder['BASKET_ITEMS'] as &$arOneItem) {
        $arOneItem["PRICE_FORMATED"] = SaleFormatCurrency($arOneItem["PRICE"], $arOneItem["CURRENCY"]);
    }
    if (isset($arOneItem))
        unset($arOneItem);

    $arItems = array_merge($arOrder['BASKET_ITEMS'], $arItems);
}

$arResult = array(
    'READY' => ($bReady ? "Y" : "N"),
    'DELAY' => ($bDelay ? "Y" : "N"),
    'NOTAVAIL' => ($bNotAvail ? "Y" : "N"),
    'SUBSCRIBE' => ($bSubscribe ? "Y" : "N"),
    'ITEMS' => $arItems
);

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

$sum = 0;
$quantity = 0;

foreach ($arResult["ITEMS"] as $itemres) {
    $sum += $itemres["QUANTITY"] * $itemres["PRICE"];
//    $quantity = $quantity + $itemres["QUANTITY"];
    $quantity++;
}

ob_start();
?>
<?php if ($arResult["ITEMS"]): ?>
    <div id="basket-top-products" class="cart-modal__body">
        <div class="cart-modal__body-tabs">
            <div class="cart-tab-list">
                <div class="cart-tab-list__header">
                    <span class="cart-tab-list__header-title">Основные товары <?= (int)$quantity ?></span>
                    <span class="cart-tab-list__header-remove-btn" id="basketdelete">Очистить корзину</span>
                </div>
                <?php foreach ($arResult['ITEMS'] as $arItem): ?>
                    <div class="cart-product-wrapper">
                        <div class="cart-product">
                            <a href="<?= $arItem['DETAIL_PAGE_URL'] ?>">
                                <div class="cart-product__img-container">
                                    <img class="cart-product__img" src="<?= $arItem['PREVIEW_PICTURE'] ?>">
                                </div>
                            </a>
                            <div class="cart-product__info">
                                <div class="cart-product__main-info">
                                    <a href="<?= $arItem['DETAIL_PAGE_URL'] ?>">
                                        <div class="cart-product__name">
                                            <?= $arItem['NAME'] ?>
                                            <span class="cart-product__number"><?= (int)$arItem['QUANTITY'] ?> шт.</span>
                                        </div>
                                    </a>
                                    <div class="cart-product__product-delete">
                                        <div class="cart-product__price">
                                            <?= $arItem['PRICE_FORMATED'] ?>
                                        </div>
                                        <button class="cart-product__delete"
                                                id="ajaxaction=delete&ajaxdeleteid=<?= $arItem['ID']; ?>">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 width="21" height="20"
                                                 viewBox="0 0 21 20" fill="none">
                                                <path d="M12.1663 3.125C12.5115 3.125 12.7913 2.84518 12.7913 2.5C12.7913 2.15482 12.5115 1.875 12.1663 1.875H8.83301C8.48783 1.875 8.20801 2.15482 8.20801 2.5C8.20801 2.84518 8.48783 3.125 8.83301 3.125L12.1663 3.125Z"
                                                      fill="#AFAFAF"></path>
                                                <path d="M17.7913 5C17.7913 5.34518 17.5115 5.625 17.1663 5.625L3.83301 5.625C3.48783 5.625 3.20801 5.34518 3.20801 5C3.20801 4.65482 3.48783 4.375 3.83301 4.375L17.1663 4.375C17.5115 4.375 17.7913 4.65482 17.7913 5Z"
                                                      fill="#AFAFAF"></path>
                                                <path d="M5.49967 7.70833C5.84485 7.70833 6.12467 7.98816 6.12467 8.33333V15.8333C6.12467 16.4086 6.59104 16.875 7.16634 16.875H13.833C14.4083 16.875 14.8747 16.4086 14.8747 15.8333V8.33333C14.8747 7.98816 15.1545 7.70833 15.4997 7.70833C15.8449 7.70833 16.1247 7.98816 16.1247 8.33333V15.8333C16.1247 17.099 15.0987 18.125 13.833 18.125H7.16634C5.90069 18.125 4.87467 17.099 4.87467 15.8333V8.33333C4.87467 7.98816 5.1545 7.70833 5.49967 7.70833Z"
                                                      fill="#AFAFAF"></path>
                                                <path d="M8.83301 9.375C9.17819 9.375 9.45801 9.65482 9.45801 10V14.1667C9.45801 14.5118 9.17819 14.7917 8.83301 14.7917C8.48783 14.7917 8.20801 14.5118 8.20801 14.1667V10C8.20801 9.65482 8.48783 9.375 8.83301 9.375Z"
                                                      fill="#AFAFAF"></path>
                                                <path d="M12.7913 10C12.7913 9.65482 12.5115 9.375 12.1663 9.375C11.8212 9.375 11.5413 9.65482 11.5413 10V14.1667C11.5413 14.5118 11.8212 14.7917 12.1663 14.7917C12.5115 14.7917 12.7913 14.5118 12.7913 14.1667V10Z"
                                                      fill="#AFAFAF"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <div class="cart-product__addition-info">
                                    <div class="cart-additions-wrapper">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="cart-modal__footer">
            <div class="cart-summary">
                <div class="cart-summary__price">
                    <span>Итого:</span>
                    <div class="cart-summary__value"><?= $sum . " &#8381;" ?></div>
                </div>
            </div>
            <div class="cart-modal__footer-buttons">
                <!--                    <button class="base-ui-button-second base-ui-button_medium_uIe base-ui-button_white_yBU base-ui-button_ico-none_M-8 cart-modal__footer-buttons_checkout"-->
                <!--                            data-loading="false" style="width: auto;">-->
                <!--                        <span class="base-ui-button__text_6Sd">Оформить заказ</span>-->
                <!--                    </button>-->
                <a href="/personal/cart"
                   class="base-ui-button base-ui-button_medium_uIe base-ui-button_brand_avQ base-ui-button_ico-none_M-8"
                   data-loading="false" style="width: auto;">
                    <span class="base-ui-button__text_6Sd">В корзину</span>
                    <!--v-if-->
                </a>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php
$productsHtml = ob_get_contents();
ob_end_clean();

echo json_encode(['products_quantity' => $quantity, 'products_html' => $productsHtml]);
?>




