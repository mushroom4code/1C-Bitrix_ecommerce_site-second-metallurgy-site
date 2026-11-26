<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetPageProperty("title", "<<Заменено для анонимности>> - Производитель и дистрибьютор крепежа и метизов с 2006 года");
$APPLICATION->SetTitle("Интернет-магазин \"<<Заменено для анонимности>>\"");
?>

    <div class="banner">
        <div class="container">
            <div class="row d-flex justify-content-center position-relative">
                <div class="col-lg-11 px-lg-5">
                    <div class="swiper swiper-banner">
                        <div class="swiper-wrapper">
                            <?php
                            $arSelectBann = array("ID", "NAME", "PREVIEW_PICTURE", "PREVIEW_TEXT", "PROPERTY_LINK");
                            $arSortBann = array("date_active_from" => "desc");
                            $arFilterBann = array('IBLOCK_ID' => "4", 'ACTIVE' => 'Y', 'GLOBAL_ACTIVE' => 'Y');

                            $db_list_bann = CIBlockElement::GetList($arSortBann, $arFilterBann, false, false, $arSelectBann);

                            $res_rows = intval($db_list_bann->SelectedRowsCount());

                            if ($res_rows > 0) {

                                while ($ar_result_bann = $db_list_bann->GetNext()) {
                                    if (isset($ar_result_bann)) {
                                        $bannPath = CFile::GetPath($ar_result_bann["PREVIEW_PICTURE"]);
                                        $bannText = $ar_result_bann['PREVIEW_TEXT'];
                                        $bannLink = $ar_result_bann['PROPERTY_LINK_VALUE'];
                                        ?>
                                        <div class="swiper-slide">
                                            <div class="banner-item d-flex align-items-center position-relative">
                                                <a href="<?php echo $bannLink; ?>"
                                                   class="position-absolute top-0 start-0 w-100 h-100 z-3"></a>
                                                <img src="<?= $bannPath; ?>" alt="" class="banner-item-bg"/>
                                                <div class="position-relative z-2">
                                                    <?= $bannText; ?>
                                                </div>
                                            </div>
                                        </div>
                                        <?php
                                    }
                                }
                            }
                            ?>
                        </div>
                    </div>
                    <div class="swiper-btns d-none d-lg-block">
                        <div class="swiper-button-prev btn swiper-banner-prev">
                            <svg width="17" height="16" viewBox="0 0 17 16" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M4.325 9L9.925 14.6L8.5 16L0.5 8L8.5 0L9.925 1.4L4.325 7H16.5V9H4.325Z"
                                      fill="#333333"/>
                            </svg>
                        </div>
                        <div class="swiper-button-next btn swiper-banner-next">
                            <svg width="17" height="16" viewBox="0 0 17 16" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                <path d="M12.675 7L7.075 1.4L8.5 -6.99382e-07L16.5 8L8.5 16L7.075 14.6L12.675 9L0.500001 9L0.500001 7L12.675 7Z"
                                      fill="#333333"/>
                            </svg>
                        </div>
                    </div>
                    <div class="swiper-banner-pagination pagination justify-content-center d-none d-sm-flex"></div>
                </div>
            </div>
            <div class="row d-sm-none">
                <div class="col-12">
                    <ul class="banner-nav d-flex justify-content-between">
                        <li><a href="#">
                                <svg width="23" height="16" viewBox="0 0 23 16" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M1.0797 1.19886C1.0797 0.895752 1.19559 0.605062 1.40188 0.390735C1.60817 0.176408 1.88796 0.0559998 2.1797 0.0559998H17.5797C17.8714 0.0559998 18.1512 0.176408 18.3575 0.390735C18.5638 0.605062 18.6797 0.895752 18.6797 1.19886C18.6797 1.50196 18.5638 1.79265 18.3575 2.00698C18.1512 2.22131 17.8714 2.34171 17.5797 2.34171H2.1797C1.88796 2.34171 1.60817 2.22131 1.40188 2.00698C1.19559 1.79265 1.0797 1.50196 1.0797 1.19886ZM21.598 13.9931C21.7984 14.2087 21.9092 14.4974 21.9067 14.797C21.9042 15.0967 21.7885 15.3833 21.5846 15.5952C21.3806 15.8071 21.1048 15.9273 20.8163 15.9299C20.5279 15.9325 20.2501 15.8173 20.0426 15.6091L18.5686 14.1234C17.5386 14.7968 16.3059 15.0523 15.106 14.8412C13.9061 14.6301 12.8231 13.9671 12.0639 12.979C11.3047 11.9908 10.9224 10.7467 10.9901 9.48431C11.0579 8.22189 11.5708 7.02963 12.4311 6.13526C13.2913 5.24089 14.4385 4.7071 15.6535 4.63584C16.8685 4.56459 18.0662 4.96086 19.0179 5.74896C19.9695 6.53707 20.6084 7.66178 20.8124 8.90826C21.0164 10.1547 20.7714 11.4356 20.124 12.5063L21.598 13.992V13.9931ZM2.1797 5.77029C1.88796 5.77029 1.60817 5.89069 1.40188 6.10502C1.19559 6.31935 1.0797 6.61004 1.0797 6.91314C1.0797 7.21625 1.19559 7.50694 1.40188 7.72126C1.60817 7.93559 1.88796 8.056 2.1797 8.056H8.7676C9.05933 8.056 9.33912 7.93559 9.54541 7.72126C9.7517 7.50694 9.8676 7.21625 9.8676 6.91314C9.8676 6.61004 9.7517 6.31935 9.54541 6.10502C9.33912 5.89069 9.05933 5.77029 8.7676 5.77029H2.1797ZM1.0797 12.6274C1.0797 12.3243 1.19559 12.0336 1.40188 11.8193C1.60817 11.605 1.88796 11.4846 2.1797 11.4846H8.7797C9.07143 11.4846 9.35122 11.605 9.55751 11.8193C9.7638 12.0336 9.8797 12.3243 9.8797 12.6274C9.8797 12.9305 9.7638 13.2212 9.55751 13.4355C9.35122 13.6499 9.07143 13.7703 8.7797 13.7703H2.1797C1.88796 13.7703 1.60817 13.6499 1.40188 13.4355C1.19559 13.2212 1.0797 12.9305 1.0797 12.6274ZM19.2297 9.77028C19.2297 10.2205 19.1443 10.6664 18.9785 11.0823C18.8127 11.4983 18.5696 11.8763 18.2631 12.1947C17.9567 12.513 17.5929 12.7656 17.1926 12.9379C16.7922 13.1102 16.3631 13.1989 15.9297 13.1989C15.4963 13.1989 15.0672 13.1102 14.6668 12.9379C14.2665 12.7656 13.9027 12.513 13.5962 12.1947C13.2898 11.8763 13.0467 11.4983 12.8809 11.0823C12.7151 10.6664 12.6297 10.2205 12.6297 9.77028C12.6297 8.86097 12.9774 7.9889 13.5962 7.34592C14.2151 6.70294 15.0545 6.34171 15.9297 6.34171C16.8049 6.34171 17.6443 6.70294 18.2631 7.34592C18.882 7.9889 19.2297 8.86097 19.2297 9.77028Z"
                                          fill="#0F0F0F"/>
                                </svg>
                                <span>Каталог</span>
                            </a></li>
                        <li><a href="#">
                                <svg width="27" height="28" viewBox="0 0 27 28" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path d="M10.5833 8.16665C11.5517 8.16665 12.3333 8.94832 12.3333 9.91665C12.3333 10.885 11.5517 11.6667 10.5833 11.6667C9.61501 11.6667 8.83334 10.885 8.83334 9.91665C8.83334 8.94832 9.61501 8.16665 10.5833 8.16665ZM16.4167 16.3333C17.385 16.3333 18.1667 17.115 18.1667 18.0833C18.1667 19.0517 17.385 19.8333 16.4167 19.8333C15.4483 19.8333 14.6667 19.0517 14.6667 18.0833C14.6667 17.115 15.4483 16.3333 16.4167 16.3333ZM9.31167 19.8333L7.66667 18.1883L17.6883 8.16665L19.3333 9.81165L9.31167 19.8333ZM21.2583 3.32499L21.97 7.82832L26.065 9.91665L24 14L26.0767 18.0833L21.9467 20.1717L21.235 24.675L16.6967 23.9633L13.465 27.195L10.2217 23.9167L5.71834 24.6633L4.99501 20.125L0.92334 18.0483L3.00001 13.965L0.935006 9.91665L5.03001 7.80499L5.74167 3.34832L10.2567 4.08332L13.5 0.810822L16.72 4.03665L21.2583 3.32499ZM22.95 10.9317L19.9167 9.33332L19.3333 5.96165L15.95 6.45165L13.5 4.08332L11.05 6.45165L7.66667 5.96165L7.08334 9.33332L4.05001 10.9317L5.56667 14L4.05001 17.0683L7.08334 18.6667L7.66667 22.0383L11.05 21.5483L13.5 23.9167L15.95 21.5483L19.3333 22.0383L19.9167 18.6667L22.95 17.0683L21.4333 14L22.95 10.9317Z"
                                          fill="#0F0F0F"/>
                                </svg>
                                <span>Акции</span>
                            </a></li>
                        <li><a href="#">
                                <svg width="29" height="28" viewBox="0 0 29 28" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <g clip-path="url(#clip0_559_687)">
                                        <path d="M27.4033 17.8889L24.23 14L27.3411 10.1889C27.5113 9.9804 27.6185 9.72772 27.6502 9.46048C27.6819 9.19323 27.6367 8.92249 27.52 8.68C27.4018 8.40819 27.2057 8.17747 26.9566 8.01691C26.7075 7.85635 26.4164 7.77314 26.12 7.77777H2.00889C1.8138 7.77469 1.62001 7.81006 1.43859 7.88188C1.25717 7.95369 1.09167 8.06055 0.951555 8.19633C0.811437 8.33211 0.699441 8.49417 0.621962 8.67325C0.544483 8.85232 0.50304 9.0449 0.5 9.24L0.5 18.7678C0.508175 19.1604 0.671501 19.5339 0.954261 19.8064C1.23702 20.079 1.6162 20.2285 2.00889 20.2222H26.2056C26.492 20.227 26.7738 20.1497 27.0178 19.9995C27.2617 19.8493 27.4576 19.6324 27.5822 19.3744C27.6942 19.1348 27.7367 18.8687 27.7051 18.6061C27.6735 18.3435 27.5689 18.0951 27.4033 17.8889ZM2.05556 18.6667V9.33333H25.9956L22.2311 13.9456L26.05 18.6667H2.05556Z"
                                              fill="#0F0F0F"/>
                                        <path d="M7.80336 15.05L5.2678 11.6667H4.38892V16.4733H5.2678V13.0978L7.80336 16.4733H8.67447V11.6667H7.80336V15.05Z"
                                              fill="black"/>
                                        <path d="M9.97339 16.4733H13.5978V15.68H10.8523V14.4278H13.3334V13.6267H10.8523V12.4678H13.5978V11.6667H9.97339V16.4733Z"
                                              fill="black"/>
                                        <path d="M19.5712 15.1122L18.4357 11.6667H17.4868L16.3434 15.1122L15.3168 11.6667H14.3601L15.8846 16.4733H16.7479L17.9612 12.9033L19.1668 16.4733H20.0457L21.5623 11.6667H20.6057L19.5712 15.1122Z"
                                              fill="black"/>
                                    </g>
                                    <defs>
                                        <clipPath id="clip0_559_687">
                                            <rect width="28" height="28" fill="white" transform="translate(0.5)"/>
                                        </clipPath>
                                    </defs>
                                </svg>
                                <span>Новинки</span>
                            </a></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

<?php
$APPLICATION->IncludeComponent(
    "bitrix:catalog.section.list",
    "<<Заменено для анонимности>>_main_categories",
    array(
        "IBLOCK_TYPE" => "1c_catalog",
        "IBLOCK_ID" => "5",
        "SECTION_ID" => "16",
        "SECTION_CODE" => "kategorii",
        "CACHE_TYPE" => "A",
        "CACHE_TIME" => "36000000",
        "CACHE_GROUPS" => "Y",
        "COUNT_ELEMENTS" => "N",
        "TOP_DEPTH" => "1",
//    "SECTION_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["section"],
        "VIEW_MODE" => "TILE",
        "SHOW_PARENT_NAME" => "Y",
        "HIDE_SECTION_NAME" => "N",
        "ADD_SECTIONS_CHAIN" => "Y"
    )
); ?>

<?php
global $onSaleFilter;
$onSaleFilter = ['PROPERTY_ON_SALE' => 'Y'];
?>
<?php $APPLICATION->IncludeComponent(
    "bitrix:catalog.top",
    "<<Заменено для анонимности>>_special_products_slider",
    array(
        "ACTION_VARIABLE" => "action",
        "ADD_PICT_PROP" => "MORE_PHOTO",
        "ADD_PROPERTIES_TO_BASKET" => "Y",
        "ADD_TO_BASKET_ACTION" => "ADD",
        "BASKET_URL" => "/personal/basket.php",
        "BRAND_PROPERTY" => "BRAND_REF",
        "CACHE_FILTER" => "N",
        //                "CACHE_GROUPS" => "Y",
        //                "CACHE_TIME" => "36000000",
        //                "CACHE_TYPE" => "A",
        "COMPARE_NAME" => "CATALOG_COMPARE_LIST",
        "COMPARE_PATH" => "",
        "COMPATIBLE_MODE" => "N",
        "CONVERT_CURRENCY" => "Y",
        "CURRENCY_ID" => "RUB",
        "CUSTOM_FILTER" => "",
        "DATA_LAYER_NAME" => "dataLayer",
        "DETAIL_URL" => "",
        "DISCOUNT_PERCENT_POSITION" => "bottom-right",
        "DISPLAY_COMPARE" => "N",
        "ELEMENT_COUNT" => "9",
        "ELEMENT_SORT_FIELD" => "PROPERTY_ON_SALE_IN_SALE",
        "ELEMENT_SORT_FIELD2" => "sort",
        "ELEMENT_SORT_ORDER" => "desc,nulls",
        "ELEMENT_SORT_ORDER2" => "desc",
        "ENLARGE_PRODUCT" => "STRICT",
        "FILTER_NAME" => "onSaleFilter",
        "HIDE_NOT_AVAILABLE" => "L",
        "HIDE_NOT_AVAILABLE_OFFERS" => "L",
        "IBLOCK_ID" => "5",
        "IBLOCK_TYPE" => "catalog",
        "LABEL_PROP" => array("SALELEADER"),
        "LABEL_PROP_MOBILE" => array(),
        "LABEL_PROP_POSITION" => "top-left",
        "LINE_ELEMENT_COUNT" => "",
        "MESS_BTN_ADD_TO_BASKET" => "В корзину",
        "MESS_BTN_BUY" => "Купить",
        "MESS_BTN_COMPARE" => "Сравнить",
        "MESS_BTN_DETAIL" => "Подробнее",
        "MESS_NOT_AVAILABLE" => "Нет в наличии",
        "MESS_NOT_AVAILABLE_SERVICE" => "Недоступно",
        "MESS_RELATIVE_QUANTITY_FEW" => "мало",
        "MESS_RELATIVE_QUANTITY_MANY" => "много",
        "MESS_SHOW_MAX_QUANTITY" => "Наличие",
        "OFFERS_CART_PROPERTIES" => array("COLOR_REF", "SIZES_SHOES", "SIZES_CLOTHES"),
        "OFFERS_FIELD_CODE" => array("", ""),
        "OFFERS_LIMIT" => "5",
        "OFFERS_PROPERTY_CODE" => array("SIZES_SHOES", "SIZES_CLOTHES", "MORE_PHOTO", ""),
        "OFFERS_SORT_FIELD" => "sort",
        "OFFERS_SORT_FIELD2" => "id",
        "OFFERS_SORT_ORDER" => "asc",
        "OFFERS_SORT_ORDER2" => "desc",
        "OFFER_ADD_PICT_PROP" => "MORE_PHOTO",
        "OFFER_TREE_PROPS" => array("COLOR_REF", "SIZES_SHOES"),
        "PARTIAL_PRODUCT_PROPERTIES" => "N",
        "PRICE_CODE" => array(
            0 => "РОЗНИЦА с НДС",
        ),
        "PRICE_VAT_INCLUDE" => "Y",
        "USE_PRICE_COUNT" => "N",
        "PRODUCT_BLOCKS_ORDER" => "price,props,sku,quantityLimit,quantity,buttons,compare",
        "PRODUCT_DISPLAY_MODE" => "Y",
        "PRODUCT_ID_VARIABLE" => "id",
        "PRODUCT_PROPERTIES" => array("NEWPRODUCT"),
        "PRODUCT_PROPS_VARIABLE" => "prop",
        "PRODUCT_QUANTITY_VARIABLE" => "",
        "PRODUCT_ROW_VARIANTS" => "",
        "PRODUCT_SUBSCRIPTION" => "Y",
        "PROPERTY_CODE" => array("MANUFACTURER", "MATERIAL", ""),
        "PROPERTY_CODE_MOBILE" => array(),
        "RELATIVE_QUANTITY_FACTOR" => "5",
        "ROTATE_TIMER" => "30",
        "SECTION_URL" => "",
        "SEF_MODE" => "N",
        "SEF_RULE" => "",
        "SHOW_CLOSE_POPUP" => "N",
        "SHOW_DISCOUNT_PERCENT" => "Y",
        "SHOW_MAX_QUANTITY" => "N",
        "SHOW_OLD_PRICE" => "Y",
        "SHOW_PAGINATION" => "Y",
        "SHOW_PRICE_COUNT" => "1",
        "SHOW_SLIDER" => "Y",
        "SLIDER_INTERVAL" => "3000",
        "SLIDER_PROGRESS" => "N",
        "TEMPLATE_THEME" => "blue",
        "USE_ENHANCED_ECOMMERCE" => "Y",
        "USE_PRICE_COUNT" => "N",
        "USE_PRODUCT_QUANTITY" => "Y",
        "VIEW_MODE" => "SECTION"
    )
); ?>


<?php $APPLICATION->IncludeComponent(
    "bitrix:catalog.top",
    "<<Заменено для анонимности>>_new_products_slider",
    array(
        "ACTION_VARIABLE" => "action",
        "ADD_PICT_PROP" => "MORE_PHOTO",
        "ADD_PROPERTIES_TO_BASKET" => "Y",
        "ADD_TO_BASKET_ACTION" => "ADD",
        "BASKET_URL" => "/personal/basket.php",
        "BRAND_PROPERTY" => "BRAND_REF",
        "CACHE_FILTER" => "N",
        //                "CACHE_GROUPS" => "Y",
        //                "CACHE_TIME" => "36000000",
        //                "CACHE_TYPE" => "A",
        "COMPARE_NAME" => "CATALOG_COMPARE_LIST",
        "COMPARE_PATH" => "",
        "COMPATIBLE_MODE" => "N",
        "CONVERT_CURRENCY" => "Y",
        "CURRENCY_ID" => "RUB",
        "CUSTOM_FILTER" => "",
        "DATA_LAYER_NAME" => "dataLayer",
        "DETAIL_URL" => "",
        "DISCOUNT_PERCENT_POSITION" => "bottom-right",
        "DISPLAY_COMPARE" => "N",
        "ELEMENT_COUNT" => "9",
        "ELEMENT_SORT_FIELD" => "sort",
        "ELEMENT_SORT_FIELD2" => "id",
        "ELEMENT_SORT_ORDER" => "asc",
        "ELEMENT_SORT_ORDER2" => "desc",
        "ENLARGE_PRODUCT" => "STRICT",
        "FILTER_NAME" => "recommendedFilter",
        "HIDE_NOT_AVAILABLE" => "L",
        "HIDE_NOT_AVAILABLE_OFFERS" => "L",
        "IBLOCK_ID" => "5",
        "IBLOCK_TYPE" => "catalog",
        "LABEL_PROP" => array("SALELEADER"),
        "LABEL_PROP_MOBILE" => array(),
        "LABEL_PROP_POSITION" => "top-left",
        "LINE_ELEMENT_COUNT" => "",
        "MESS_BTN_ADD_TO_BASKET" => "В корзину",
        "MESS_BTN_BUY" => "Купить",
        "MESS_BTN_COMPARE" => "Сравнить",
        "MESS_BTN_DETAIL" => "Подробнее",
        "MESS_NOT_AVAILABLE" => "Нет в наличии",
        "MESS_NOT_AVAILABLE_SERVICE" => "Недоступно",
        "MESS_RELATIVE_QUANTITY_FEW" => "мало",
        "MESS_RELATIVE_QUANTITY_MANY" => "много",
        "MESS_SHOW_MAX_QUANTITY" => "Наличие",
        "OFFERS_CART_PROPERTIES" => array("COLOR_REF", "SIZES_SHOES", "SIZES_CLOTHES"),
        "OFFERS_FIELD_CODE" => array("", ""),
        "OFFERS_LIMIT" => "5",
        "OFFERS_PROPERTY_CODE" => array("SIZES_SHOES", "SIZES_CLOTHES", "MORE_PHOTO", ""),
        "OFFERS_SORT_FIELD" => "sort",
        "OFFERS_SORT_FIELD2" => "id",
        "OFFERS_SORT_ORDER" => "asc",
        "OFFERS_SORT_ORDER2" => "desc",
        "OFFER_ADD_PICT_PROP" => "MORE_PHOTO",
        "OFFER_TREE_PROPS" => array("COLOR_REF", "SIZES_SHOES"),
        "PARTIAL_PRODUCT_PROPERTIES" => "N",
        "PRICE_CODE" => array(
            0 => "РОЗНИЦА с НДС",
        ),
        "PRICE_VAT_INCLUDE" => "Y",
        "USE_PRICE_COUNT" => "N",
        "PRODUCT_BLOCKS_ORDER" => "price,props,sku,quantityLimit,quantity,buttons,compare",
        "PRODUCT_DISPLAY_MODE" => "Y",
        "PRODUCT_ID_VARIABLE" => "id",
        "PRODUCT_PROPERTIES" => array("NEWPRODUCT"),
        "PRODUCT_PROPS_VARIABLE" => "prop",
        "PRODUCT_QUANTITY_VARIABLE" => "",
        "PRODUCT_ROW_VARIANTS" => "",
        "PRODUCT_SUBSCRIPTION" => "Y",
        "PROPERTY_CODE" => array("MANUFACTURER", "MATERIAL", ""),
        "PROPERTY_CODE_MOBILE" => array(),
        "RELATIVE_QUANTITY_FACTOR" => "5",
        "ROTATE_TIMER" => "30",
        "SECTION_URL" => "",
        "SEF_MODE" => "N",
        "SEF_RULE" => "",
        "SHOW_CLOSE_POPUP" => "N",
        "SHOW_DISCOUNT_PERCENT" => "Y",
        "SHOW_MAX_QUANTITY" => "N",
        "SHOW_OLD_PRICE" => "Y",
        "SHOW_PAGINATION" => "Y",
        "SHOW_PRICE_COUNT" => "1",
        "SHOW_SLIDER" => "Y",
        "SLIDER_INTERVAL" => "3000",
        "SLIDER_PROGRESS" => "N",
        "TEMPLATE_THEME" => "blue",
        "USE_ENHANCED_ECOMMERCE" => "Y",
        "USE_PRICE_COUNT" => "N",
        "USE_PRODUCT_QUANTITY" => "Y",
        "VIEW_MODE" => "SECTION"
    )
); ?>

<?php if ($USER->IsAuthorized()): ?>
    <div class="offers d-none">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <h2 class="title__text">Предложения для вас</h2>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="swiper swiper-offers-head swiper-initialized swiper-horizontal swiper-pointer-events swiper-backface-hidden">
                        <div class="swiper-wrapper" id="swiper-wrapper-6af19e067e9573f3" aria-live="polite"
                             style="transform: translate3d(0px, 0px, 0px);">
                            <div class="swiper-slide swiper-slide-active" role="group" aria-label="1 / 2"
                                 style="width: 625px; margin-right: 30px;">
                                <div class="offers-head-card d-flex align-items-end">
                                    <img src="assets/img/png/o1.png" alt="" class="offers-head-card__img">
                                    <div class="">
                                        <h6 class="offers-head-card__title">Lorem ipsum dolor sit amet </h6>
                                        <a href="#" class="offers-head-card__text">Lorem ipsum dolor sit amet
                                            consectetur. Mauris viverra ornare phasellus est sed. Turpis sem a at
                                            scelerisque sit odio. Risus turpis ut id condimentum in. Eu in aliquam
                                            senectus lectus sollicitudin.</a>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide swiper-slide-next" role="group" aria-label="2 / 2"
                                 style="width: 625px; margin-right: 30px;">
                                <div class="offers-head-card d-flex align-items-end">
                                    <img src="assets/img/png/o2.png" alt="" class="offers-head-card__img">
                                    <div class="">
                                        <h6 class="offers-head-card__title">Lorem ipsum dolor sit amet </h6>
                                        <a href="#" class="offers-head-card__text">Lorem ipsum dolor sit amet
                                            consectetur. Mauris viverra ornare phasellus est sed. Turpis sem a at
                                            scelerisque sit odio. Risus turpis ut id condimentum in. Eu in aliquam
                                            senectus lectus sollicitudin.</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span></div>
                </div>
            </div>

            <div class="row">
                <div class="col-12">

                    <div class="swiper swiper-product swiper-initialized swiper-horizontal swiper-pointer-events">
                        <div class="swiper-wrapper d-flex justify-content-between" id="swiper-wrapper-a9f5a3f12c15fb27"
                             aria-live="polite"
                             style="transform: translate3d(-1280px, 0px, 0px); transition-duration: 0ms;">
                            <div class="swiper-slide swiper-slide-duplicate swiper-slide-duplicate-next"
                                 data-swiper-slide-index="1" role="group" aria-label="2 / 6" style="width: 256px;">
                                <div class="product-card d-flex flex-column justify-content-between">
                                    <div class="">
                                        <div class="position-relative">
                                            <a href="#" class="stretched-link"></a>
                                            <img src="assets/img/png/c2.png" alt="" class="product-card__img">
                                        </div>
                                        <a href="#" class="product-card__text">Название товара в одну, две или даже три
                                            строчки две или даже Название товара в одну, две или даже три строчки две
                                            или даже </a>
                                    </div>
                                    <div class="d-flex flex-column justify-content-between">
                                        <div class="product-card-price">
                                            <span class="title">Цена за штуку</span>
                                            <span class="sum">699 ₽</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <button class="add-basket">В корзину</button>
                                            <div class="amount d-flex align-items-center">
                                                <button class="amount-minus">
                                                    <svg width="14" height="2" viewBox="0 0 14 2" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M0 2V0H14V2H0Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                                <input class="amount-val" type="text" disabled="" value="1">
                                                <button class="amount-plus">
                                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M6 8H0V6H6V0H8V6H14V8H8V14H6V8Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide swiper-slide-duplicate" data-swiper-slide-index="2" role="group"
                                 aria-label="3 / 6" style="width: 256px;">
                                <div class="product-card d-flex flex-column justify-content-between">
                                    <div class="">
                                        <div class="position-relative">
                                            <a href="#" class="stretched-link"></a>
                                            <img src="assets/img/png/c2.png" alt="" class="product-card__img">
                                        </div>
                                        <a href="#" class="product-card__text">Название товара в одну, две или даже три
                                            строчки две или даже </a>
                                    </div>
                                    <div class="d-flex flex-column justify-content-between">
                                        <div class="product-card-price">
                                            <span class="title">Цена за штуку</span>
                                            <span class="sum">699 ₽</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <button class="add-basket">В корзину</button>
                                            <div class="amount d-flex align-items-center">
                                                <button class="amount-minus">
                                                    <svg width="14" height="2" viewBox="0 0 14 2" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M0 2V0H14V2H0Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                                <input class="amount-val" type="text" disabled="" value="1">
                                                <button class="amount-plus">
                                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M6 8H0V6H6V0H8V6H14V8H8V14H6V8Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide swiper-slide-duplicate" data-swiper-slide-index="3" role="group"
                                 aria-label="4 / 6" style="width: 256px;">
                                <div class="product-card d-flex flex-column justify-content-between">
                                    <div class="">
                                        <div class="position-relative">
                                            <a href="#" class="stretched-link"></a>
                                            <img src="assets/img/png/c2.png" alt="" class="product-card__img">
                                        </div>
                                        <a href="#" class="product-card__text">Название товара в одну, две или даже три
                                            строчки две или даже Название товара в одну, две или даже три строчки две
                                            или даже </a>
                                    </div>
                                    <div class="d-flex flex-column justify-content-between">
                                        <div class="product-card-price">
                                            <span class="title">Цена за штуку</span>
                                            <span class="sum">699 ₽</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <button class="add-basket">В корзину</button>
                                            <div class="amount d-flex align-items-center">
                                                <button class="amount-minus">
                                                    <svg width="14" height="2" viewBox="0 0 14 2" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M0 2V0H14V2H0Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                                <input class="amount-val" type="text" disabled="" value="1">
                                                <button class="amount-plus">
                                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M6 8H0V6H6V0H8V6H14V8H8V14H6V8Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide swiper-slide-duplicate" data-swiper-slide-index="4" role="group"
                                 aria-label="5 / 6" style="width: 256px;">
                                <div class="product-card d-flex flex-column justify-content-between">
                                    <div class="">
                                        <div class="position-relative">
                                            <a href="#" class="stretched-link"></a>
                                            <img src="assets/img/png/c2.png" alt="" class="product-card__img">
                                        </div>
                                        <a href="#" class="product-card__text">Название товара в одну, две или даже три
                                            строчки две или даже </a>
                                    </div>
                                    <div class="d-flex flex-column justify-content-between">
                                        <div class="product-card-price">
                                            <span class="title">Цена за штуку</span>
                                            <span class="sum">699 ₽</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <button class="add-basket">В корзину</button>
                                            <div class="amount d-flex align-items-center">
                                                <button class="amount-minus">
                                                    <svg width="14" height="2" viewBox="0 0 14 2" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M0 2V0H14V2H0Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                                <input class="amount-val" type="text" disabled="" value="1">
                                                <button class="amount-plus">
                                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M6 8H0V6H6V0H8V6H14V8H8V14H6V8Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide swiper-slide-duplicate swiper-slide-prev"
                                 data-swiper-slide-index="5" role="group" aria-label="6 / 6" style="width: 256px;">
                                <div class="product-card d-flex flex-column justify-content-between">
                                    <div class="">
                                        <div class="position-relative">
                                            <a href="#" class="stretched-link"></a>
                                            <img src="assets/img/png/c2.png" alt="" class="product-card__img">
                                        </div>
                                        <a href="#" class="product-card__text">Название товара в одну, две или даже три
                                            строчки две или даже Название товара в одну, две или даже три строчки две
                                            или даже </a>
                                    </div>
                                    <div class="d-flex flex-column justify-content-between">
                                        <div class="product-card-price">
                                            <span class="title">Цена за штуку</span>
                                            <span class="sum">699 ₽</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <button class="add-basket">В корзину</button>
                                            <div class="amount d-flex align-items-center">
                                                <button class="amount-minus">
                                                    <svg width="14" height="2" viewBox="0 0 14 2" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M0 2V0H14V2H0Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                                <input class="amount-val" type="text" disabled="" value="1">
                                                <button class="amount-plus">
                                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M6 8H0V6H6V0H8V6H14V8H8V14H6V8Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide swiper-slide-active" data-swiper-slide-index="0" role="group"
                                 aria-label="1 / 6" style="width: 256px;">
                                <div class="product-card d-flex flex-column justify-content-between">
                                    <div class="">
                                        <div class="position-relative">
                                            <a href="#" class="stretched-link"></a>
                                            <img src="assets/img/png/c2.png" alt="" class="product-card__img">
                                        </div>
                                        <a href="#" class="product-card__text">Название товара в одну, две или даже три
                                            строчки две или даже </a>
                                    </div>
                                    <div class="d-flex flex-column justify-content-between">
                                        <div class="product-card-price">
                                            <span class="title">Цена за штуку</span>
                                            <span class="sum">699 ₽</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <button class="add-basket">В корзину</button>
                                            <div class="amount d-flex align-items-center">
                                                <button class="amount-minus">
                                                    <svg width="14" height="2" viewBox="0 0 14 2" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M0 2V0H14V2H0Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                                <input class="amount-val" type="text" disabled="" value="1">
                                                <button class="amount-plus">
                                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M6 8H0V6H6V0H8V6H14V8H8V14H6V8Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide swiper-slide-next" data-swiper-slide-index="1" role="group"
                                 aria-label="2 / 6" style="width: 256px;">
                                <div class="product-card d-flex flex-column justify-content-between">
                                    <div class="">
                                        <div class="position-relative">
                                            <a href="#" class="stretched-link"></a>
                                            <img src="assets/img/png/c2.png" alt="" class="product-card__img">
                                        </div>
                                        <a href="#" class="product-card__text">Название товара в одну, две или даже три
                                            строчки две или даже Название товара в одну, две или даже три строчки две
                                            или даже </a>
                                    </div>
                                    <div class="d-flex flex-column justify-content-between">
                                        <div class="product-card-price">
                                            <span class="title">Цена за штуку</span>
                                            <span class="sum">699 ₽</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <button class="add-basket">В корзину</button>
                                            <div class="amount d-flex align-items-center">
                                                <button class="amount-minus">
                                                    <svg width="14" height="2" viewBox="0 0 14 2" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M0 2V0H14V2H0Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                                <input class="amount-val" type="text" disabled="" value="1">
                                                <button class="amount-plus">
                                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M6 8H0V6H6V0H8V6H14V8H8V14H6V8Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide" data-swiper-slide-index="2" role="group" aria-label="3 / 6"
                                 style="width: 256px;">
                                <div class="product-card d-flex flex-column justify-content-between">
                                    <div class="">
                                        <div class="position-relative">
                                            <a href="#" class="stretched-link"></a>
                                            <img src="assets/img/png/c2.png" alt="" class="product-card__img">
                                        </div>
                                        <a href="#" class="product-card__text">Название товара в одну, две или даже три
                                            строчки две или даже </a>
                                    </div>
                                    <div class="d-flex flex-column justify-content-between">
                                        <div class="product-card-price">
                                            <span class="title">Цена за штуку</span>
                                            <span class="sum">699 ₽</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <button class="add-basket">В корзину</button>
                                            <div class="amount d-flex align-items-center">
                                                <button class="amount-minus">
                                                    <svg width="14" height="2" viewBox="0 0 14 2" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M0 2V0H14V2H0Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                                <input class="amount-val" type="text" disabled="" value="1">
                                                <button class="amount-plus">
                                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M6 8H0V6H6V0H8V6H14V8H8V14H6V8Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide" data-swiper-slide-index="3" role="group" aria-label="4 / 6"
                                 style="width: 256px;">
                                <div class="product-card d-flex flex-column justify-content-between">
                                    <div class="">
                                        <div class="position-relative">
                                            <a href="#" class="stretched-link"></a>
                                            <img src="assets/img/png/c2.png" alt="" class="product-card__img">
                                        </div>
                                        <a href="#" class="product-card__text">Название товара в одну, две или даже три
                                            строчки две или даже Название товара в одну, две или даже три строчки две
                                            или даже </a>
                                    </div>
                                    <div class="d-flex flex-column justify-content-between">
                                        <div class="product-card-price">
                                            <span class="title">Цена за штуку</span>
                                            <span class="sum">699 ₽</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <button class="add-basket">В корзину</button>
                                            <div class="amount d-flex align-items-center">
                                                <button class="amount-minus">
                                                    <svg width="14" height="2" viewBox="0 0 14 2" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M0 2V0H14V2H0Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                                <input class="amount-val" type="text" disabled="" value="1">
                                                <button class="amount-plus">
                                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M6 8H0V6H6V0H8V6H14V8H8V14H6V8Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide" data-swiper-slide-index="4" role="group" aria-label="5 / 6"
                                 style="width: 256px;">
                                <div class="product-card d-flex flex-column justify-content-between">
                                    <div class="">
                                        <div class="position-relative">
                                            <a href="#" class="stretched-link"></a>
                                            <img src="assets/img/png/c2.png" alt="" class="product-card__img">
                                        </div>
                                        <a href="#" class="product-card__text">Название товара в одну, две или даже три
                                            строчки две или даже </a>
                                    </div>
                                    <div class="d-flex flex-column justify-content-between">
                                        <div class="product-card-price">
                                            <span class="title">Цена за штуку</span>
                                            <span class="sum">699 ₽</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <button class="add-basket">В корзину</button>
                                            <div class="amount d-flex align-items-center">
                                                <button class="amount-minus">
                                                    <svg width="14" height="2" viewBox="0 0 14 2" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M0 2V0H14V2H0Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                                <input class="amount-val" type="text" disabled="" value="1">
                                                <button class="amount-plus">
                                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M6 8H0V6H6V0H8V6H14V8H8V14H6V8Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide swiper-slide-duplicate-prev" data-swiper-slide-index="5"
                                 role="group" aria-label="6 / 6" style="width: 256px;">
                                <div class="product-card d-flex flex-column justify-content-between">
                                    <div class="">
                                        <div class="position-relative">
                                            <a href="#" class="stretched-link"></a>
                                            <img src="assets/img/png/c2.png" alt="" class="product-card__img">
                                        </div>
                                        <a href="#" class="product-card__text">Название товара в одну, две или даже три
                                            строчки две или даже Название товара в одну, две или даже три строчки две
                                            или даже </a>
                                    </div>
                                    <div class="d-flex flex-column justify-content-between">
                                        <div class="product-card-price">
                                            <span class="title">Цена за штуку</span>
                                            <span class="sum">699 ₽</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <button class="add-basket">В корзину</button>
                                            <div class="amount d-flex align-items-center">
                                                <button class="amount-minus">
                                                    <svg width="14" height="2" viewBox="0 0 14 2" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M0 2V0H14V2H0Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                                <input class="amount-val" type="text" disabled="" value="1">
                                                <button class="amount-plus">
                                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M6 8H0V6H6V0H8V6H14V8H8V14H6V8Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide swiper-slide-duplicate swiper-slide-duplicate-active"
                                 data-swiper-slide-index="0" role="group" aria-label="1 / 6" style="width: 256px;">
                                <div class="product-card d-flex flex-column justify-content-between">
                                    <div class="">
                                        <div class="position-relative">
                                            <a href="#" class="stretched-link"></a>
                                            <img src="assets/img/png/c2.png" alt="" class="product-card__img">
                                        </div>
                                        <a href="#" class="product-card__text">Название товара в одну, две или даже три
                                            строчки две или даже </a>
                                    </div>
                                    <div class="d-flex flex-column justify-content-between">
                                        <div class="product-card-price">
                                            <span class="title">Цена за штуку</span>
                                            <span class="sum">699 ₽</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <button class="add-basket">В корзину</button>
                                            <div class="amount d-flex align-items-center">
                                                <button class="amount-minus">
                                                    <svg width="14" height="2" viewBox="0 0 14 2" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M0 2V0H14V2H0Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                                <input class="amount-val" type="text" disabled="" value="1">
                                                <button class="amount-plus">
                                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M6 8H0V6H6V0H8V6H14V8H8V14H6V8Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide swiper-slide-duplicate swiper-slide-duplicate-next"
                                 data-swiper-slide-index="1" role="group" aria-label="2 / 6" style="width: 256px;">
                                <div class="product-card d-flex flex-column justify-content-between">
                                    <div class="">
                                        <div class="position-relative">
                                            <a href="#" class="stretched-link"></a>
                                            <img src="assets/img/png/c2.png" alt="" class="product-card__img">
                                        </div>
                                        <a href="#" class="product-card__text">Название товара в одну, две или даже три
                                            строчки две или даже Название товара в одну, две или даже три строчки две
                                            или даже </a>
                                    </div>
                                    <div class="d-flex flex-column justify-content-between">
                                        <div class="product-card-price">
                                            <span class="title">Цена за штуку</span>
                                            <span class="sum">699 ₽</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <button class="add-basket">В корзину</button>
                                            <div class="amount d-flex align-items-center">
                                                <button class="amount-minus">
                                                    <svg width="14" height="2" viewBox="0 0 14 2" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M0 2V0H14V2H0Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                                <input class="amount-val" type="text" disabled="" value="1">
                                                <button class="amount-plus">
                                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M6 8H0V6H6V0H8V6H14V8H8V14H6V8Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide swiper-slide-duplicate" data-swiper-slide-index="2" role="group"
                                 aria-label="3 / 6" style="width: 256px;">
                                <div class="product-card d-flex flex-column justify-content-between">
                                    <div class="">
                                        <div class="position-relative">
                                            <a href="#" class="stretched-link"></a>
                                            <img src="assets/img/png/c2.png" alt="" class="product-card__img">
                                        </div>
                                        <a href="#" class="product-card__text">Название товара в одну, две или даже три
                                            строчки две или даже </a>
                                    </div>
                                    <div class="d-flex flex-column justify-content-between">
                                        <div class="product-card-price">
                                            <span class="title">Цена за штуку</span>
                                            <span class="sum">699 ₽</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <button class="add-basket">В корзину</button>
                                            <div class="amount d-flex align-items-center">
                                                <button class="amount-minus">
                                                    <svg width="14" height="2" viewBox="0 0 14 2" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M0 2V0H14V2H0Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                                <input class="amount-val" type="text" disabled="" value="1">
                                                <button class="amount-plus">
                                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M6 8H0V6H6V0H8V6H14V8H8V14H6V8Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide swiper-slide-duplicate" data-swiper-slide-index="3" role="group"
                                 aria-label="4 / 6" style="width: 256px;">
                                <div class="product-card d-flex flex-column justify-content-between">
                                    <div class="">
                                        <div class="position-relative">
                                            <a href="#" class="stretched-link"></a>
                                            <img src="assets/img/png/c2.png" alt="" class="product-card__img">
                                        </div>
                                        <a href="#" class="product-card__text">Название товара в одну, две или даже три
                                            строчки две или даже Название товара в одну, две или даже три строчки две
                                            или даже </a>
                                    </div>
                                    <div class="d-flex flex-column justify-content-between">
                                        <div class="product-card-price">
                                            <span class="title">Цена за штуку</span>
                                            <span class="sum">699 ₽</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <button class="add-basket">В корзину</button>
                                            <div class="amount d-flex align-items-center">
                                                <button class="amount-minus">
                                                    <svg width="14" height="2" viewBox="0 0 14 2" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M0 2V0H14V2H0Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                                <input class="amount-val" type="text" disabled="" value="1">
                                                <button class="amount-plus">
                                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M6 8H0V6H6V0H8V6H14V8H8V14H6V8Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="swiper-slide swiper-slide-duplicate" data-swiper-slide-index="4" role="group"
                                 aria-label="5 / 6" style="width: 256px;">
                                <div class="product-card d-flex flex-column justify-content-between">
                                    <div class="">
                                        <div class="position-relative">
                                            <a href="#" class="stretched-link"></a>
                                            <img src="assets/img/png/c2.png" alt="" class="product-card__img">
                                        </div>
                                        <a href="#" class="product-card__text">Название товара в одну, две или даже три
                                            строчки две или даже </a>
                                    </div>
                                    <div class="d-flex flex-column justify-content-between">
                                        <div class="product-card-price">
                                            <span class="title">Цена за штуку</span>
                                            <span class="sum">699 ₽</span>
                                        </div>
                                        <div class="d-flex align-items-center justify-content-between">
                                            <button class="add-basket">В корзину</button>
                                            <div class="amount d-flex align-items-center">
                                                <button class="amount-minus">
                                                    <svg width="14" height="2" viewBox="0 0 14 2" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M0 2V0H14V2H0Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                                <input class="amount-val" type="text" disabled="" value="1">
                                                <button class="amount-plus">
                                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none"
                                                         xmlns="http://www.w3.org/2000/svg">
                                                        <path d="M6 8H0V6H6V0H8V6H14V8H8V14H6V8Z" fill="#333333"></path>
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span></div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
<?php
$rsNews = CIBlockElement::GetList(['date_active_from' => 'desc', 'timestamp_x' => 'desc'], ['IBLOCK_ID' => 1], false, ['nTopCount' => 1]);
$rsArticles = CIBlockElement::GetList(['date_active_from' => 'desc', 'timestamp_x' => 'desc'], ['IBLOCK_ID' => 6], false, ['nTopCount' => 1]);
$lastNews = $rsNews->GetNext();
$lastArticle = $rsArticles->GetNext();
?>
<?php if ($lastNews || $lastArticle): ?>
    <div class="blog">
        <div class="container">
            <div class="row">
                <div class="col-12">
                    <div class="swiper swiper-blog swiper-initialized swiper-horizontal swiper-pointer-events swiper-backface-hidden">
                        <div class="swiper-wrapper" id="swiper-wrapper-9e64f49584b65312" aria-live="polite"
                             style="transform: translate3d(0px, 0px, 0px);">
                            <?php if ($lastNews): ?>
                                <div class="swiper-slide swiper-slide-active" role="group" aria-label="1 / 3"
                                     style="width: 406.667px; margin-right: 30px;">
                                    <div class="blog-card">
                                        <h3 class="title__text">Новости</h3>
                                        <div class="position-relative ">
                                            <a href="#" class="position-absolute top-0 start-0 w-100 h-100"></a>
                                            <img src="<?= CFile::GetPath($lastNews['PREVIEW_PICTURE']) ?>" alt=""
                                                 class="blog-card__img">
                                        </div>
                                        <a href="#" class="blog-card__text"><?= $lastNews["NAME"] ?></a>
                                    </div>
                                </div>
                            <?php endif; ?>
                            <?php if ($lastArticle): ?>
                                <div class="swiper-slide swiper-slide-next" role="group" aria-label="2 / 3"
                                     style="width: 406.667px; margin-right: 30px;">
                                    <div class="blog-card">
                                        <h3 class="title__text">Статьи</h3>
                                        <div class="position-relative ">
                                            <a href="#" class="position-absolute top-0 start-0 w-100 h-100"></a>
                                            <img src="<?= CFile::GetPath($lastArticle['PREVIEW_PICTURE']) ?>" alt=""
                                                 class="blog-card__img">
                                        </div>
                                        <a href="#" class="blog-card__text"><?= $lastArticle["NAME"] ?></a>
                                    </div>
                                </div>
                            <?php endif; ?>
                        </div>
                        <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span></div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>

    <div class="about-company">
        <div class="container">
            <div class="row d-flex flex-row-reverse align-items-center">
                <div class="col-xl-7 col-lg-6 ps-lg-5 position-relative h-100">
                    <div class="about-company-logo d-flex align-items-center justify-content-center position-relative">
                        <!--                            <img src="-->
                        <?php //=SITE_TEMPLATE_PATH?><!--/images/logo.png" alt="" class="logo"/>-->

                        <div class="mp-player-area">
                            <div>
                                <video class="main-video" width="100%" controls="controls" muted autoplay loop>
                                    <source src="/local/templates/<<Заменено для анонимности>>/videos/main_<<Заменено для анонимности>>_vid_subtitles.mp4"
                                            type='video/mp4; codecs="avc1.42E01E, mp4a.40.2"'>
                                </video>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="col-xl-5 col-lg-6">
                    <?
                    $APPLICATION->IncludeFile(
                        SITE_DIR . "include/about-main-page.php",
                        array(),
                        array("MODE" => "html")
                    );
                    ?>
                </div>
            </div>
        </div>
    </div>

    <div class="photogallery">
        <div class="row">
            <div class="col-12 d-flex justify-content-between align-items-center">
                <h2 class="title__text">Примеры крепежа</h2>
            </div>
        </div>

        <?php
        $dir = __DIR__ . '/local/templates/<<Заменено для анонимности>>/images/photogallery/';
        $handle = opendir($dir);

        if ($handle) {
            ?>
            <div class="row">
                <?php
                while (($file = readdir($handle)) !== false) {
                    if ($file == "." || $file == "..")
                        continue;
                    ?>
                    <div class="col-12 col-lg-3 col-md-3 col-sm-3 text-center">
                        <div class="el-item bordered position-relative">
                            <a data-fancybox="gallery" class="fancy-img"
                               href="<?= SITE_TEMPLATE_PATH . '/images/photogallery/' . $file; ?>"><img
                                        src="<?= SITE_TEMPLATE_PATH . '/images/photogallery/' . $file; ?>"
                                        class="img-fluid"/></a>
                        </div>
                    </div>
                    <?php
                }
                closedir($handle);
                ?>
            </div>
            <?php
        }
        ?>
    </div>

    <div class="map">
        <div class="container">
            <div class="row">
                <div class="col-12 d-flex justify-content-between align-items-center">
                    <h2 class="title__text">Мы на карте</h2>
                    <button class="map-info__btn d-md-none">Выбрать магазин</button>
                </div>
            </div>
            <div class="row">
                <div class="col-12">
                    <div class="map-box" id="map-main-page"></div>
                </div>
            </div>
        </div>
    </div>

<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>