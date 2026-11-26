<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader;
use Bitrix\Main\ModuleManager;
use \Bitrix\Conversion\Internals\MobileDetect;

/**
 * @global CMain $APPLICATION
 * @var CBitrixComponent $component
 * @var array $arParams
 * @var array $arResult
 * @var array $arCurSection
 */
global $arrFilter;

$searchQuery = '';
if (isset($_REQUEST['q']) && is_string($_REQUEST['q']))
    $searchQuery = trim($_REQUEST['q']);
if ($searchQuery !== '') {
    $arrFilter = [
        '*SEARCHABLE_CONTENT' => $searchQuery
    ];
}
if (isset($arParams['USE_COMMON_SETTINGS_BASKET_POPUP']) && $arParams['USE_COMMON_SETTINGS_BASKET_POPUP'] == 'Y') {
    $basketAction = $arParams['COMMON_ADD_TO_BASKET_ACTION'] ?? '';
} else {
    $basketAction = $arParams['SECTION_ADD_TO_BASKET_ACTION'] ?? '';
}


if ($isSidebar) {
    $contentBlockClass = ($isSidebarLeft ? "col-md-9 col-sm-8 order-1 order-sm-2" : "col-md-9 col-sm-8 order-1");
} else {
    $contentBlockClass = "col";
}

$detect = new MobileDetect;
$is_mobile = $detect->isMobile();
?>

<div class="row">
    <div class="col-12 d-flex">
        <div class="catalog-body">
            <div class="categories-item d-none d-lg-block col-2 mb-5">
                <h3 class="categories-item__title">Категории</h3>

                <? $APPLICATION->IncludeComponent(
                    "bitrix:menu",
                    "catalog_left_menu",
                    array(
                        "ROOT_MENU_TYPE" => "catalog_left_menu",
                        "MAX_LEVEL" => "1",
                        "MENU_CACHE_TYPE" => "A",
                        "CACHE_SELECTED_ITEMS" => "N",
                        "MENU_CACHE_TIME" => "36000000",
                        "MENU_CACHE_USE_GROUPS" => "Y",
                        "MENU_CACHE_GET_VARS" => array(),
                        "COMPONENT_TEMPLATE" => "catalog_left_menu",
                        "CHILD_MENU_TYPE" => "catalog_left_menu",
                        "USE_EXT" => "Y",
                        "DELAY" => "N",
                        "ALLOW_MULTI_SELECT" => "N"
                    ),
                    false
                ); ?>

                <button class="categories-item__view-all d-none">Показать все</button>
            </div>
            <?php if (($isFilter || $isSidebar) && !(isset($_REQUEST['q']) && is_string($_REQUEST['q']))): ?>
                <div class="product-types col-2">
                    <!-- <div class="col-lg-3 col-md-4 col-sm-5<?= (isset($arParams['FILTER_HIDE_ON_MOBILE']) && $arParams['FILTER_HIDE_ON_MOBILE'] === 'Y' ? ' d-none d-sm-block' : '') ?>">-->
                    <div class="bx-sidebar-block">
                        <?php
                        $APPLICATION->IncludeComponent("bitrix:catalog.smart.filter",
                            $is_mobile ? '<<Заменено для анонимности>>_filter_mobile' : '<<Заменено для анонимности>>_filter',
                            array(
                                "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
                                "IBLOCK_ID" => $arParams["IBLOCK_ID"],
                                "SECTION_ID" => $arCurSection['ID'],
                                "FILTER_NAME" => $arParams["FILTER_NAME"],
                                "PRICE_CODE" => $arParams["~PRICE_CODE"],
                                "CACHE_TYPE" => $arParams["CACHE_TYPE"],
                                "CACHE_TIME" => $arParams["CACHE_TIME"],
                                "CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
                                "SAVE_IN_SESSION" => "N",
                                "FILTER_VIEW_MODE" => $arParams["FILTER_VIEW_MODE"],
                                "XML_EXPORT" => "N",
                                "SECTION_TITLE" => "NAME",
                                "SECTION_DESCRIPTION" => "DESCRIPTION",
                                'HIDE_NOT_AVAILABLE' => $arParams["HIDE_NOT_AVAILABLE"],
                                "TEMPLATE_THEME" => $arParams["TEMPLATE_THEME"],
                                'CONVERT_CURRENCY' => $arParams['CONVERT_CURRENCY'],
                                'CURRENCY_ID' => $arParams['CURRENCY_ID'],
                                "SEF_MODE" => $arParams["SEF_MODE"],
                                "SEF_RULE" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["smart_filter"],
                                "SMART_FILTER_PATH" => $arResult["VARIABLES"]["SMART_FILTER_PATH"],
                                "PAGER_PARAMS_NAME" => $arParams["PAGER_PARAMS_NAME"],
                                "INSTANT_RELOAD" => $arParams["INSTANT_RELOAD"],
                            ),
                            $component,
                            array('HIDE_ICONS' => 'Y')
                        );
                        ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>


        <div>
            <?php if (!isset($_REQUEST['q']) && !is_string($_REQUEST['q'])): ?>
                <div class="categories-box mb-3">
                    <? $APPLICATION->IncludeComponent(
                        "bitrix:breadcrumb",
                        "<<Заменено для анонимности>>_breadcrumbs",
                        array(
                            "START_FROM" => "0",
                            "PATH" => "",
                            "SITE_ID" => "-"
                        ),
                        false,
                        array('HIDE_ICONS' => 'Y')
                    ); ?>

                    <?php
                    //region Catalog Section
                    $sectionListParams = array(
                        "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
                        "IBLOCK_ID" => $arParams["IBLOCK_ID"],
                        "SECTION_ID" => $arResult["VARIABLES"]["SECTION_ID"],
                        "SECTION_CODE" => $arResult["VARIABLES"]["SECTION_CODE"],
                        "CACHE_TYPE" => $arParams["CACHE_TYPE"],
                        "CACHE_TIME" => $arParams["CACHE_TIME"],
                        "CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
                        "COUNT_ELEMENTS" => $arParams["SECTION_COUNT_ELEMENTS"],
                        "TOP_DEPTH" => $arParams["SECTION_TOP_DEPTH"],
                        "SECTION_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["section"],
                        "VIEW_MODE" => $arParams["SECTIONS_VIEW_MODE"],
                        "SHOW_PARENT_NAME" => $arParams["SECTIONS_SHOW_PARENT_NAME"],
                        "HIDE_SECTION_NAME" => (isset($arParams["SECTIONS_HIDE_SECTION_NAME"]) ? $arParams["SECTIONS_HIDE_SECTION_NAME"] : "N"),
                        "ADD_SECTIONS_CHAIN" => (isset($arParams["ADD_SECTIONS_CHAIN"]) ? $arParams["ADD_SECTIONS_CHAIN"] : '')
                    );
                    if ($sectionListParams["COUNT_ELEMENTS"] === "Y") {
                        $sectionListParams["COUNT_ELEMENTS_FILTER"] = "CNT_ACTIVE";
                        if ($arParams["HIDE_NOT_AVAILABLE"] == "Y") {
                            $sectionListParams["COUNT_ELEMENTS_FILTER"] = "CNT_AVAILABLE";
                        }
                    }
                    $APPLICATION->IncludeComponent(
                        "bitrix:catalog.section.list",
                        "catalog_list",
                        $sectionListParams,
                        $component,
                        array("HIDE_ICONS" => "Y")
                    );
                    unset($sectionListParams);
                    //endregion
                    ?>

                </div>
            <?php endif; ?>

            <div class="catalog-body d-flex">
                <?php $session = \Bitrix\Main\Application::getInstance()->getSession(); ?>
                <duv class="product-filter">
                    <?php if (isset($_REQUEST['q']) && is_string($_REQUEST['q'])): ?>
                        <div class="categories-box">
                            <? $APPLICATION->IncludeComponent(
                                "bitrix:breadcrumb",
                                "<<Заменено для анонимности>>_breadcrumbs",
                                array(
                                    "START_FROM" => "0",
                                    "PATH" => "",
                                    "SITE_ID" => "-"
                                ),
                                false,
                                array('HIDE_ICONS' => 'Y')
                            ); ?>
                        </div>
                    <?php endif; ?>
                    <div class="filter d-flex align-items-center justify-content-between">
                        <div class="filter-sort d-flex align-items-center" id="catalog_sort" method="POST"
                             action="/local/ajax/sort.php">
                            <h6 class="filter-sort__title d-none d-md-block">Сортировать по:</h6>
                            <div class="sort">
                                <label for="sort1"
                                       class="js-catalog-sort <? echo $session['sortten'] === 'CATALOG_QUANTITY' ? 'checked' : ' '; ?>"
                                       data-sort="CATALOG_QUANTITY">
                                    <svg width="19" height="15" viewBox="0 0 19 15" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path d="M14.6252 1.375C14.6252 1.20924 14.691 1.05027 14.8082 0.933057C14.9255 0.815847 15.0844 0.75 15.2502 0.75C15.4159 0.75 15.5749 0.815847 15.6921 0.933058C15.8093 1.05027 15.8752 1.20924 15.8752 1.375L15.8752 12.3662L17.3077 10.9325C17.3658 10.8744 17.4348 10.8283 17.5107 10.7968C17.5866 10.7654 17.668 10.7492 17.7502 10.7492C17.8324 10.7492 17.9137 10.7654 17.9897 10.7968C18.0656 10.8283 18.1346 10.8744 18.1927 10.9325C18.2508 10.9906 18.2969 11.0596 18.3283 11.1355C18.3598 11.2114 18.376 11.2928 18.376 11.375C18.376 11.4572 18.3598 11.5386 18.3283 11.6145C18.2969 11.6904 18.2508 11.7594 18.1927 11.8175L15.6927 14.3162L15.6839 14.325C15.5666 14.4394 15.4088 14.5028 15.2449 14.5014C15.081 14.5 14.9243 14.4339 14.8089 14.3175L12.3089 11.8175C12.1916 11.7003 12.1256 11.5413 12.1255 11.3754C12.1253 11.2096 12.1911 11.0505 12.3083 10.9331C12.4255 10.8158 12.5845 10.7498 12.7504 10.7497C12.9162 10.7495 13.0753 10.8153 13.1927 10.9325L14.6252 12.3662L14.6252 1.375ZM9.62519 12C9.79095 12 9.94992 12.0658 10.0671 12.1831C10.1843 12.3003 10.2502 12.4592 10.2502 12.625C10.2502 12.7908 10.1843 12.9497 10.0671 13.0669C9.94992 13.1842 9.79095 13.25 9.62519 13.25L8.37519 13.25C8.20943 13.25 8.05045 13.1842 7.93324 13.0669C7.81603 12.9497 7.75019 12.7908 7.75019 12.625C7.75019 12.4592 7.81603 12.3003 7.93324 12.1831C8.05046 12.0658 8.20943 12 8.37519 12L9.62519 12ZM9.62519 8.25C9.79095 8.25 9.94992 8.31585 10.0671 8.43306C10.1843 8.55027 10.2502 8.70924 10.2502 8.875C10.2502 9.04076 10.1843 9.19973 10.0671 9.31694C9.94992 9.43415 9.79095 9.5 9.62519 9.5L5.87519 9.5C5.70943 9.5 5.55046 9.43415 5.43325 9.31694C5.31604 9.19973 5.25019 9.04076 5.25019 8.875C5.25019 8.70924 5.31604 8.55027 5.43325 8.43306C5.55046 8.31585 5.70943 8.25 5.87519 8.25L9.62519 8.25ZM9.62519 4.5C9.79095 4.5 9.94992 4.56585 10.0671 4.68306C10.1843 4.80027 10.2502 4.95924 10.2502 5.125C10.2502 5.29076 10.1843 5.44973 10.0671 5.56694C9.94992 5.68415 9.79095 5.75 9.62519 5.75L3.37519 5.75C3.20943 5.75 3.05046 5.68415 2.93325 5.56694C2.81604 5.44973 2.75019 5.29076 2.75019 5.125C2.75019 4.95924 2.81604 4.80027 2.93325 4.68306C3.05046 4.56585 3.20943 4.5 3.37519 4.5L9.62519 4.5ZM10.2502 1.375C10.2502 1.20924 10.1843 1.05027 10.0671 0.933057C9.94992 0.815847 9.79095 0.749999 9.62519 0.749999L0.875189 0.749998C0.709429 0.749998 0.550457 0.815846 0.433247 0.933056C0.316036 1.05027 0.250189 1.20924 0.250189 1.375C0.250189 1.54076 0.316036 1.69973 0.433247 1.81694C0.550457 1.93415 0.709429 2 0.875189 2L9.62519 2C9.79095 2 9.94992 1.93415 10.0671 1.81694C10.1843 1.69973 10.2502 1.54076 10.2502 1.375Z"
                                              fill="#333333"/>
                                    </svg>
                                    <span>По наличию</span>
                                </label>
                            </div>
                            <div class="sort">
                                <label for="sort2"
                                       class="js-catalog-sort <? echo $session['sortten'] === 'propertysort_DIAMETR' ? 'checked' : ' '; ?>"
                                       data-sort="propertysort_DIAMETR">
                                    <svg width="19" height="15" viewBox="0 0 19 15" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path d="M15.8763 13.8765C15.8763 14.0422 15.8104 14.2012 15.6932 14.3184C15.576 14.4356 15.417 14.5015 15.2513 14.5015C15.0855 14.5015 14.9265 14.4356 14.8093 14.3184C14.6921 14.2012 14.6263 14.0422 14.6263 13.8765L14.6263 2.88521L13.1938 4.31896C13.1356 4.37707 13.0667 4.42316 12.9907 4.45461C12.9148 4.48606 12.8334 4.50225 12.7513 4.50225C12.6691 4.50225 12.5877 4.48606 12.5118 4.45461C12.4359 4.42316 12.3669 4.37707 12.3088 4.31896C12.2506 4.26085 12.2045 4.19186 12.1731 4.11594C12.1417 4.04001 12.1255 3.95864 12.1255 3.87646C12.1255 3.79428 12.1417 3.7129 12.1731 3.63698C12.2045 3.56106 12.2506 3.49207 12.3088 3.43396L14.8088 0.93521L14.8175 0.92646C14.9348 0.812036 15.0927 0.748618 15.2565 0.750023C15.4204 0.751427 15.5771 0.817541 15.6925 0.933959L18.1925 3.43396C18.3099 3.55115 18.3759 3.71017 18.376 3.87602C18.3761 4.04187 18.3103 4.20098 18.1931 4.31834C18.0759 4.43569 17.9169 4.50169 17.7511 4.50181C17.5852 4.50193 17.4261 4.43615 17.3088 4.31896L15.8763 2.88521L15.8763 13.8765ZM9.62519 12C9.79095 12 9.94992 12.0658 10.0671 12.1831C10.1843 12.3003 10.2502 12.4592 10.2502 12.625C10.2502 12.7908 10.1843 12.9497 10.0671 13.0669C9.94992 13.1842 9.79095 13.25 9.62519 13.25L8.37519 13.25C8.20943 13.25 8.05045 13.1842 7.93324 13.0669C7.81603 12.9497 7.75019 12.7908 7.75019 12.625C7.75019 12.4592 7.81603 12.3003 7.93324 12.1831C8.05046 12.0658 8.20943 12 8.37519 12L9.62519 12ZM9.62519 8.25C9.79095 8.25 9.94992 8.31585 10.0671 8.43306C10.1843 8.55027 10.2502 8.70924 10.2502 8.875C10.2502 9.04076 10.1843 9.19973 10.0671 9.31694C9.94992 9.43415 9.79095 9.5 9.62519 9.5L5.87519 9.5C5.70943 9.5 5.55046 9.43415 5.43325 9.31694C5.31604 9.19973 5.25019 9.04076 5.25019 8.875C5.25019 8.70924 5.31604 8.55027 5.43325 8.43306C5.55046 8.31585 5.70943 8.25 5.87519 8.25L9.62519 8.25ZM9.62519 4.5C9.79095 4.5 9.94992 4.56585 10.0671 4.68306C10.1843 4.80027 10.2502 4.95924 10.2502 5.125C10.2502 5.29076 10.1843 5.44973 10.0671 5.56694C9.94992 5.68415 9.79095 5.75 9.62519 5.75L3.37519 5.75C3.20943 5.75 3.05046 5.68415 2.93325 5.56694C2.81604 5.44973 2.75019 5.29076 2.75019 5.125C2.75019 4.95924 2.81604 4.80027 2.93325 4.68306C3.05046 4.56585 3.20943 4.5 3.37519 4.5L9.62519 4.5ZM10.2502 1.375C10.2502 1.20924 10.1843 1.05027 10.0671 0.933057C9.94992 0.815847 9.79095 0.749999 9.62519 0.749999L0.875189 0.749998C0.709429 0.749998 0.550457 0.815846 0.433247 0.933056C0.316036 1.05027 0.250189 1.20924 0.250189 1.375C0.250189 1.54076 0.316036 1.69973 0.433247 1.81694C0.550457 1.93415 0.709429 2 0.875189 2L9.62519 2C9.79095 2 9.94992 1.93415 10.0671 1.81694C10.1843 1.69973 10.2502 1.54076 10.2502 1.375Z"
                                              fill="#333333"/>
                                    </svg>
                                    <span>По размеру</span>
                                </label>
                            </div>
                        </div>
                        <div class="filter-grid d-none d-lg-block">
                            <button class="js-grid-set grid-col <?= $session['CATALOG_ITEM_TYPE'] !== 'line' ? 'active' : '' ?>"
                                    data-type="card">
                                <svg width="22" height="22" viewBox="0 0 22 22" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path d="M21.5 9.83333L21.5 0.5L12.1667 0.499999L12.1667 9.83333L21.5 9.83333ZM21.5 21.5L21.5 12.1667L12.1667 12.1667L12.1667 21.5L21.5 21.5ZM9.83333 9.83333L9.83333 0.499999L0.5 0.499998L0.499999 9.83333L9.83333 9.83333ZM9.83333 21.5L9.83333 12.1667L0.499999 12.1667L0.499998 21.5L9.83333 21.5ZM19.1667 7.5L14.5 7.5L14.5 2.83333L19.1667 2.83333L19.1667 7.5ZM7.5 7.5L2.83333 7.5L2.83333 2.83333L7.5 2.83333L7.5 7.5ZM7.5 19.1667L2.83333 19.1667L2.83333 14.5L7.5 14.5L7.5 19.1667ZM19.1667 19.1667L14.5 19.1667L14.5 14.5L19.1667 14.5L19.1667 19.1667Z"
                                          fill="#FF6600"/>
                                </svg>
                            </button>
                            <button class="js-grid-set grid-row <?= $session['CATALOG_ITEM_TYPE'] === 'line' ? 'active' : '' ?>"
                                    data-type="line">
                                <svg width="22" height="20" viewBox="0 0 22 20" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path d="M14.5 18.1667L14.5 15.8333L0.499999 15.8333L0.499998 18.1667L14.5 18.1667ZM14.5 11.1667L14.5 8.83332L0.499999 8.83332L0.499999 11.1667L14.5 11.1667ZM14.5 4.16666L14.5 1.83332L0.5 1.83332L0.5 4.16665L14.5 4.16666ZM19.1667 19.3333C19.8083 19.3333 20.3576 19.1049 20.8146 18.6479C21.2715 18.191 21.5 17.6417 21.5 17C21.5 16.3583 21.2715 15.809 20.8146 15.3521C20.3576 14.8951 19.8083 14.6667 19.1667 14.6667C18.525 14.6667 17.9757 14.8951 17.5187 15.3521C17.0618 15.809 16.8333 16.3583 16.8333 17C16.8333 17.6417 17.0618 18.191 17.5187 18.6479C17.9757 19.1049 18.525 19.3333 19.1667 19.3333ZM19.1667 12.3333C19.8083 12.3333 20.3576 12.1049 20.8146 11.6479C21.2715 11.191 21.5 10.6417 21.5 9.99999C21.5 9.35832 21.2715 8.80902 20.8146 8.35207C20.3576 7.89513 19.8083 7.66666 19.1667 7.66666C18.525 7.66666 17.9757 7.89513 17.5187 8.35207C17.0618 8.80902 16.8333 9.35832 16.8333 9.99999C16.8333 10.6417 17.0618 11.191 17.5187 11.6479C17.9757 12.1049 18.525 12.3333 19.1667 12.3333ZM19.1667 5.33332C19.8083 5.33332 20.3576 5.10485 20.8146 4.64791C21.2715 4.19096 21.5 3.64166 21.5 2.99999C21.5 2.35832 21.2715 1.80902 20.8146 1.35207C20.3576 0.895129 19.8083 0.666656 19.1667 0.666656C18.525 0.666656 17.9757 0.895128 17.5187 1.35207C17.0618 1.80902 16.8333 2.35832 16.8333 2.99999C16.8333 3.64166 17.0618 4.19096 17.5187 4.64791C17.9757 5.10485 18.525 5.33332 19.1667 5.33332Z"
                                          fill="#333333"/>
                                </svg>
                            </button>
                        </div>
                        <div class="d-flex d-lg-none">
                            <button class="filter-btn">
                                <svg width="24" height="20" viewBox="0 0 24 20" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path d="M5.29183 0.375002C6.51683 0.375001 7.55224 0.797918 8.39808 1.64375C9.24391 2.48959 9.66683 3.525 9.66683 4.75C9.66683 5.975 9.24391 7.01042 8.39808 7.85625C7.55224 8.70208 6.51683 9.125 5.29183 9.125C4.06683 9.125 3.03141 8.70208 2.18558 7.85625C1.33974 7.01042 0.916827 5.975 0.916827 4.75C0.916827 3.525 1.33974 2.48959 2.18558 1.64375C3.03141 0.797918 4.06683 0.375002 5.29183 0.375002ZM5.29183 2.70834C4.72794 2.70834 4.24669 2.90764 3.84807 3.30625C3.44946 3.70486 3.25016 4.18611 3.25016 4.75C3.25016 5.31389 3.44946 5.79514 3.84807 6.19375C4.24669 6.59236 4.72794 6.79167 5.29183 6.79167C5.85572 6.79167 6.33697 6.59236 6.73558 6.19375C7.13419 5.79514 7.33349 5.31389 7.33349 4.75C7.33349 4.18611 7.13419 3.70486 6.73558 3.30625C6.33697 2.90764 5.85572 2.70834 5.29183 2.70834ZM21.3335 3.58333L21.3335 5.91667L12.0002 5.91667L12.0002 3.58333L21.3335 3.58333ZM18.7085 10.875C19.9335 10.875 20.9689 11.2979 21.8147 12.1438C22.6606 12.9896 23.0835 14.025 23.0835 15.25C23.0835 16.475 22.6606 17.5104 21.8147 18.3563C20.9689 19.2021 19.9335 19.625 18.7085 19.625C17.4835 19.625 16.4481 19.2021 15.6022 18.3563C14.7564 17.5104 14.3335 16.475 14.3335 15.25C14.3335 14.025 14.7564 12.9896 15.6022 12.1438C16.4481 11.2979 17.4835 10.875 18.7085 10.875ZM18.7085 13.2083C18.1446 13.2083 17.6634 13.4076 17.2647 13.8063C16.8661 14.2049 16.6668 14.6861 16.6668 15.25C16.6668 15.8139 16.8661 16.2951 17.2647 16.6938C17.6634 17.0924 18.1446 17.2917 18.7085 17.2917C19.2724 17.2917 19.7536 17.0924 20.1522 16.6938C20.5509 16.2951 20.7502 15.8139 20.7502 15.25C20.7502 14.6861 20.5509 14.2049 20.1522 13.8063C19.7536 13.4076 19.2724 13.2083 18.7085 13.2083ZM12.0002 14.0833L12.0002 16.4167L2.66683 16.4167L2.66683 14.0833L12.0002 14.0833Z"
                                          fill="#FF6600"/>
                                </svg>
                            </button>
                            <button class="js-grid-set grid-mob-btn <?= $session['CATALOG_ITEM_TYPE'] === 'line' ? 'clickedBtn' : '' ?>"
                                    data-type="<?= $_SESSION['CATALOG_ITEM_TYPE'] === 'line' ? 'card' : 'line' ?>">
                                <svg width="22" height="22" viewBox="0 0 22 22" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path d="M21.5 9.83333L21.5 0.5L12.1667 0.499999L12.1667 9.83333L21.5 9.83333ZM21.5 21.5L21.5 12.1667L12.1667 12.1667L12.1667 21.5L21.5 21.5ZM9.83333 9.83333L9.83333 0.499999L0.5 0.499998L0.499999 9.83333L9.83333 9.83333ZM9.83333 21.5L9.83333 12.1667L0.499999 12.1667L0.499998 21.5L9.83333 21.5ZM19.1667 7.5L14.5 7.5L14.5 2.83333L19.1667 2.83333L19.1667 7.5ZM7.5 7.5L2.83333 7.5L2.83333 2.83333L7.5 2.83333L7.5 7.5ZM7.5 19.1667L2.83333 19.1667L2.83333 14.5L7.5 14.5L7.5 19.1667ZM19.1667 19.1667L14.5 19.1667L14.5 14.5L19.1667 14.5L19.1667 19.1667Z"
                                          fill="#FF6600"/>
                                </svg>
                                <svg width="22" height="20" viewBox="0 0 22 20" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path d="M14.5 18.1667L14.5 15.8333L0.499999 15.8333L0.499998 18.1667L14.5 18.1667ZM14.5 11.1667L14.5 8.83332L0.499999 8.83332L0.499999 11.1667L14.5 11.1667ZM14.5 4.16666L14.5 1.83332L0.5 1.83332L0.5 4.16665L14.5 4.16666ZM19.1667 19.3333C19.8083 19.3333 20.3576 19.1049 20.8146 18.6479C21.2715 18.191 21.5 17.6417 21.5 17C21.5 16.3583 21.2715 15.809 20.8146 15.3521C20.3576 14.8951 19.8083 14.6667 19.1667 14.6667C18.525 14.6667 17.9757 14.8951 17.5187 15.3521C17.0618 15.809 16.8333 16.3583 16.8333 17C16.8333 17.6417 17.0618 18.191 17.5187 18.6479C17.9757 19.1049 18.525 19.3333 19.1667 19.3333ZM19.1667 12.3333C19.8083 12.3333 20.3576 12.1049 20.8146 11.6479C21.2715 11.191 21.5 10.6417 21.5 9.99999C21.5 9.35832 21.2715 8.80902 20.8146 8.35207C20.3576 7.89513 19.8083 7.66666 19.1667 7.66666C18.525 7.66666 17.9757 7.89513 17.5187 8.35207C17.0618 8.80902 16.8333 9.35832 16.8333 9.99999C16.8333 10.6417 17.0618 11.191 17.5187 11.6479C17.9757 12.1049 18.525 12.3333 19.1667 12.3333ZM19.1667 5.33332C19.8083 5.33332 20.3576 5.10485 20.8146 4.64791C21.2715 4.19096 21.5 3.64166 21.5 2.99999C21.5 2.35832 21.2715 1.80902 20.8146 1.35207C20.3576 0.895129 19.8083 0.666656 19.1667 0.666656C18.525 0.666656 17.9757 0.895128 17.5187 1.35207C17.0618 1.80902 16.8333 2.35832 16.8333 2.99999C16.8333 3.64166 17.0618 4.19096 17.5187 4.64791C17.9757 5.10485 18.525 5.33332 19.1667 5.33332Z"
                                          fill="#FF6600"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <?
                    if (ModuleManager::isModuleInstalled("sale")) {
                        $arRecomData = array();
                        $recomCacheID = array('IBLOCK_ID' => $arParams['IBLOCK_ID']);
                        $obCache = new CPHPCache();
                        if ($obCache->InitCache(36000, serialize($recomCacheID), "/sale/bestsellers")) {
                            $arRecomData = $obCache->GetVars();
                        } elseif ($obCache->StartDataCache()) {
                            if (Loader::includeModule("catalog")) {
                                $arSKU = CCatalogSku::GetInfoByProductIBlock($arParams['IBLOCK_ID']);
                                $arRecomData['OFFER_IBLOCK_ID'] = (!empty($arSKU) ? $arSKU['IBLOCK_ID'] : 0);
                            }
                            $obCache->EndDataCache($arRecomData);
                        }
                    }


                    //region Compare List
                    if ($arParams["USE_COMPARE"] == "Y") {
                        $APPLICATION->IncludeComponent(
                            "bitrix:catalog.compare.list",
                            "bootstrap_v4", array(
                            "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
                            "IBLOCK_ID" => $arParams["IBLOCK_ID"],
                            "NAME" => $arParams["COMPARE_NAME"],
                            "DETAIL_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["element"],
                            "COMPARE_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["compare"],
                            "ACTION_VARIABLE" => (!empty($arParams["ACTION_VARIABLE"]) ? $arParams["ACTION_VARIABLE"] : "action"),
                            "PRODUCT_ID_VARIABLE" => $arParams["PRODUCT_ID_VARIABLE"],
                            'POSITION_FIXED' => isset($arParams['COMPARE_POSITION_FIXED']) ? $arParams['COMPARE_POSITION_FIXED'] : '',
                            'POSITION' => isset($arParams['COMPARE_POSITION']) ? $arParams['COMPARE_POSITION'] : ''
                        ),
                            $component,
                            array("HIDE_ICONS" => "Y")
                        );
                    }
                    //endregion
                    if (!empty($session['sortten'])) {
                        $sort = $session['sortten'];
                    } else {
                        $sort = $arParams["ELEMENT_SORT_FIELD"];
                    }
                    ?>
                    <div>
                        <?php
                        $is_rasprodazha = CSite::InDir('/catalog/kategorii/rasprodazha/');
                        $intSectionID = $APPLICATION->IncludeComponent(
                            "bitrix:catalog.section",
                            "<<Заменено для анонимности>>", array(
                            "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
                            "IBLOCK_ID" => $arParams["IBLOCK_ID"],
                            "ELEMENT_SORT_FIELD" => $is_rasprodazha ? "PROPERTY_ON_SALE_IN_SALE" : "PROPERTY_NO_PRICE",
                            "ELEMENT_SORT_ORDER" => $is_rasprodazha ? "desc,nulls" : "asc",
                            "ELEMENT_SORT_FIELD2" => $sort,
                            "ELEMENT_SORT_ORDER2" => ($session['sortten'] === 'CATALOG_QUANTITY') ? 'desc' : 'asc',
                            "PROPERTY_CODE" => (isset($arParams["LIST_PROPERTY_CODE"]) ? $arParams["LIST_PROPERTY_CODE"] : []),
                            "PROPERTY_CODE_MOBILE" => $arParams["LIST_PROPERTY_CODE_MOBILE"],
                            "META_KEYWORDS" => $arParams["LIST_META_KEYWORDS"],
                            "META_DESCRIPTION" => $arParams["LIST_META_DESCRIPTION"],
                            "BROWSER_TITLE" => $arParams["LIST_BROWSER_TITLE"],
                            "SET_LAST_MODIFIED" => $arParams["SET_LAST_MODIFIED"],
                            "INCLUDE_SUBSECTIONS" => $arParams["INCLUDE_SUBSECTIONS"],
                            "BASKET_URL" => $arParams["BASKET_URL"],
                            "ACTION_VARIABLE" => $arParams["ACTION_VARIABLE"],
                            "PRODUCT_ID_VARIABLE" => $arParams["PRODUCT_ID_VARIABLE"],
                            "SECTION_ID_VARIABLE" => $arParams["SECTION_ID_VARIABLE"],
                            "PRODUCT_QUANTITY_VARIABLE" => $arParams["PRODUCT_QUANTITY_VARIABLE"],
                            "PRODUCT_PROPS_VARIABLE" => $arParams["PRODUCT_PROPS_VARIABLE"],
                            "FILTER_NAME" => $arParams["FILTER_NAME"],
                            "CACHE_TYPE" => "N",
                            "CACHE_TIME" => $arParams["CACHE_TIME"],
                            "CACHE_FILTER" => $arParams["CACHE_FILTER"],
                            "CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
                            "SET_TITLE" => $arParams["SET_TITLE"],
                            "MESSAGE_404" => $arParams["~MESSAGE_404"],
                            "SET_STATUS_404" => $arParams["SET_STATUS_404"],
                            "SHOW_404" => $arParams["SHOW_404"],
                            "FILE_404" => $arParams["FILE_404"],
                            "DISPLAY_COMPARE" => $arParams["USE_COMPARE"],
                            "PAGE_ELEMENT_COUNT" => $arParams["PAGE_ELEMENT_COUNT"],
                            "LINE_ELEMENT_COUNT" => $arParams["LINE_ELEMENT_COUNT"],
                            "PRICE_CODE" => $arParams["~PRICE_CODE"],
                            "USE_PRICE_COUNT" => $arParams["USE_PRICE_COUNT"],
                            "SHOW_PRICE_COUNT" => $arParams["SHOW_PRICE_COUNT"],

                            "PRICE_VAT_INCLUDE" => $arParams["PRICE_VAT_INCLUDE"],
                            "USE_PRODUCT_QUANTITY" => $arParams['USE_PRODUCT_QUANTITY'],
                            "ADD_PROPERTIES_TO_BASKET" => (isset($arParams["ADD_PROPERTIES_TO_BASKET"]) ? $arParams["ADD_PROPERTIES_TO_BASKET"] : ''),
                            "PARTIAL_PRODUCT_PROPERTIES" => (isset($arParams["PARTIAL_PRODUCT_PROPERTIES"]) ? $arParams["PARTIAL_PRODUCT_PROPERTIES"] : ''),
                            "PRODUCT_PROPERTIES" => (isset($arParams["PRODUCT_PROPERTIES"]) ? $arParams["PRODUCT_PROPERTIES"] : []),

                            "DISPLAY_TOP_PAGER" => $arParams["DISPLAY_TOP_PAGER"],
                            "DISPLAY_BOTTOM_PAGER" => $arParams["DISPLAY_BOTTOM_PAGER"],
                            "PAGER_TITLE" => $arParams["PAGER_TITLE"],
                            "PAGER_SHOW_ALWAYS" => $arParams["PAGER_SHOW_ALWAYS"],
                            "PAGER_TEMPLATE" => $arParams["PAGER_TEMPLATE"],
                            "PAGER_DESC_NUMBERING" => $arParams["PAGER_DESC_NUMBERING"],
                            "PAGER_DESC_NUMBERING_CACHE_TIME" => $arParams["PAGER_DESC_NUMBERING_CACHE_TIME"],
                            "PAGER_SHOW_ALL" => $arParams["PAGER_SHOW_ALL"],
                            "PAGER_BASE_LINK_ENABLE" => $arParams["PAGER_BASE_LINK_ENABLE"],
                            "PAGER_BASE_LINK" => $arParams["PAGER_BASE_LINK"],
                            "PAGER_PARAMS_NAME" => $arParams["PAGER_PARAMS_NAME"],
                            "LAZY_LOAD" => $arParams["LAZY_LOAD"],
                            "MESS_BTN_LAZY_LOAD" => $arParams["~MESS_BTN_LAZY_LOAD"],
                            "LOAD_ON_SCROLL" => $arParams["LOAD_ON_SCROLL"],

                            "OFFERS_CART_PROPERTIES" => (isset($arParams["OFFERS_CART_PROPERTIES"]) ? $arParams["OFFERS_CART_PROPERTIES"] : []),
                            "OFFERS_FIELD_CODE" => $arParams["LIST_OFFERS_FIELD_CODE"],
                            "OFFERS_PROPERTY_CODE" => (isset($arParams["LIST_OFFERS_PROPERTY_CODE"]) ? $arParams["LIST_OFFERS_PROPERTY_CODE"] : []),
                            "OFFERS_SORT_FIELD" => $arParams["OFFERS_SORT_FIELD"],
                            "OFFERS_SORT_ORDER" => $arParams["OFFERS_SORT_ORDER"],
                            "OFFERS_SORT_FIELD2" => $arParams["OFFERS_SORT_FIELD2"],
                            "OFFERS_SORT_ORDER2" => $arParams["OFFERS_SORT_ORDER2"],
                            "OFFERS_LIMIT" => (isset($arParams["LIST_OFFERS_LIMIT"]) ? $arParams["LIST_OFFERS_LIMIT"] : 0),

                            "SECTION_ID" => $arResult["VARIABLES"]["SECTION_ID"],
                            "SECTION_CODE" => $arResult["VARIABLES"]["SECTION_CODE"],
                            "SECTION_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["section"],
                            "DETAIL_URL" => $arResult["FOLDER"] . $arResult["URL_TEMPLATES"]["element"],
                            "USE_MAIN_ELEMENT_SECTION" => $arParams["USE_MAIN_ELEMENT_SECTION"],
                            'CONVERT_CURRENCY' => $arParams['CONVERT_CURRENCY'],
                            'CURRENCY_ID' => $arParams['CURRENCY_ID'],
                            'HIDE_NOT_AVAILABLE' => $arParams["HIDE_NOT_AVAILABLE"],
                            'HIDE_NOT_AVAILABLE_OFFERS' => $arParams["HIDE_NOT_AVAILABLE_OFFERS"],

                            'LABEL_PROP' => $arParams['LABEL_PROP'],
                            'LABEL_PROP_MOBILE' => $arParams['LABEL_PROP_MOBILE'],
                            'LABEL_PROP_POSITION' => $arParams['LABEL_PROP_POSITION'],
                            'ADD_PICT_PROP' => $arParams['ADD_PICT_PROP'] ?? '',
                            'PRODUCT_DISPLAY_MODE' => $arParams['PRODUCT_DISPLAY_MODE'],
                            'PRODUCT_BLOCKS_ORDER' => $arParams['LIST_PRODUCT_BLOCKS_ORDER'],
                            'PRODUCT_ROW_VARIANTS' => $arParams['LIST_PRODUCT_ROW_VARIANTS'],
                            'ENLARGE_PRODUCT' => $arParams['LIST_ENLARGE_PRODUCT'],
                            'ENLARGE_PROP' => isset($arParams['LIST_ENLARGE_PROP']) ? $arParams['LIST_ENLARGE_PROP'] : '',
                            'SHOW_SLIDER' => $arParams['LIST_SHOW_SLIDER'],
                            'SLIDER_INTERVAL' => isset($arParams['LIST_SLIDER_INTERVAL']) ? $arParams['LIST_SLIDER_INTERVAL'] : '',
                            'SLIDER_PROGRESS' => isset($arParams['LIST_SLIDER_PROGRESS']) ? $arParams['LIST_SLIDER_PROGRESS'] : '',

                            'OFFER_ADD_PICT_PROP' => $arParams['OFFER_ADD_PICT_PROP'],
                            'OFFER_TREE_PROPS' => (isset($arParams['OFFER_TREE_PROPS']) ? $arParams['OFFER_TREE_PROPS'] : []),
                            'PRODUCT_SUBSCRIPTION' => $arParams['PRODUCT_SUBSCRIPTION'],
                            'SHOW_DISCOUNT_PERCENT' => $arParams['SHOW_DISCOUNT_PERCENT'],
                            'DISCOUNT_PERCENT_POSITION' => $arParams['DISCOUNT_PERCENT_POSITION'],
                            'SHOW_OLD_PRICE' => $arParams['SHOW_OLD_PRICE'],
                            'SHOW_MAX_QUANTITY' => $arParams['SHOW_MAX_QUANTITY'],
                            'MESS_SHOW_MAX_QUANTITY' => (isset($arParams['~MESS_SHOW_MAX_QUANTITY']) ? $arParams['~MESS_SHOW_MAX_QUANTITY'] : ''),
                            'RELATIVE_QUANTITY_FACTOR' => (isset($arParams['RELATIVE_QUANTITY_FACTOR']) ? $arParams['RELATIVE_QUANTITY_FACTOR'] : ''),
                            'MESS_RELATIVE_QUANTITY_MANY' => (isset($arParams['~MESS_RELATIVE_QUANTITY_MANY']) ? $arParams['~MESS_RELATIVE_QUANTITY_MANY'] : ''),
                            'MESS_RELATIVE_QUANTITY_FEW' => (isset($arParams['~MESS_RELATIVE_QUANTITY_FEW']) ? $arParams['~MESS_RELATIVE_QUANTITY_FEW'] : ''),
                            'MESS_BTN_BUY' => (isset($arParams['~MESS_BTN_BUY']) ? $arParams['~MESS_BTN_BUY'] : ''),
                            'MESS_BTN_ADD_TO_BASKET' => (isset($arParams['~MESS_BTN_ADD_TO_BASKET']) ? $arParams['~MESS_BTN_ADD_TO_BASKET'] : ''),
                            'MESS_BTN_SUBSCRIBE' => (isset($arParams['~MESS_BTN_SUBSCRIBE']) ? $arParams['~MESS_BTN_SUBSCRIBE'] : ''),
                            'MESS_BTN_DETAIL' => (isset($arParams['~MESS_BTN_DETAIL']) ? $arParams['~MESS_BTN_DETAIL'] : ''),
                            'MESS_NOT_AVAILABLE' => $arParams['~MESS_NOT_AVAILABLE'] ?? '',
                            'MESS_NOT_AVAILABLE_SERVICE' => $arParams['~MESS_NOT_AVAILABLE_SERVICE'] ?? '',
                            'MESS_BTN_COMPARE' => (isset($arParams['~MESS_BTN_COMPARE']) ? $arParams['~MESS_BTN_COMPARE'] : ''),

                            'USE_ENHANCED_ECOMMERCE' => (isset($arParams['USE_ENHANCED_ECOMMERCE']) ? $arParams['USE_ENHANCED_ECOMMERCE'] : ''),
                            'DATA_LAYER_NAME' => (isset($arParams['DATA_LAYER_NAME']) ? $arParams['DATA_LAYER_NAME'] : ''),
                            'BRAND_PROPERTY' => (isset($arParams['BRAND_PROPERTY']) ? $arParams['BRAND_PROPERTY'] : ''),

                            'TEMPLATE_THEME' => (isset($arParams['TEMPLATE_THEME']) ? $arParams['TEMPLATE_THEME'] : ''),
                            "ADD_SECTIONS_CHAIN" => "N",
                            'ADD_TO_BASKET_ACTION' => $basketAction,
                            'SHOW_CLOSE_POPUP' => isset($arParams['COMMON_SHOW_CLOSE_POPUP']) ? $arParams['COMMON_SHOW_CLOSE_POPUP'] : '',
                            'COMPARE_PATH' => $arResult['FOLDER'] . $arResult['URL_TEMPLATES']['compare'],
                            'COMPARE_NAME' => $arParams['COMPARE_NAME'],
                            'USE_COMPARE_LIST' => 'Y',
                            'BACKGROUND_IMAGE' => (isset($arParams['SECTION_BACKGROUND_IMAGE']) ? $arParams['SECTION_BACKGROUND_IMAGE'] : ''),
                            'COMPATIBLE_MODE' => (isset($arParams['COMPATIBLE_MODE']) ? $arParams['COMPATIBLE_MODE'] : ''),
                            'DISABLE_INIT_JS_IN_COMPONENT' => (isset($arParams['DISABLE_INIT_JS_IN_COMPONENT']) ? $arParams['DISABLE_INIT_JS_IN_COMPONENT'] : ''),
                            'HIDE_SECTION_DESCRIPTION' => 'Y'
                        ),
                            $component
                        );
                        ?>
                    </div>
                    <?php
                    $GLOBALS['CATALOG_CURRENT_SECTION_ID'] = $intSectionID;
                    ?>
                    <?php if (!(isset($_REQUEST['q']) && is_string($_REQUEST['q']))): ?>
                        <?php $sectionWithDescription = CIBlockSection::GetList(
                            [],
                            [
                                'ID' => $arResult['VARIABLES']['SECTION_ID'],
                                '!DESCRIPTION' => false
                            ],
                            false,
                            ['DESCRIPTION']
                        )->fetch();
                        ?>
                        <?php if ($sectionWithDescription && $sectionWithDescription['DESCRIPTION']): ?>
                            <div class="row mb-4">
                                <div class="col catalog-section-description">
                                    <!--                                <h2 style="text-align: justify;">Описание&nbsp;</h2>-->
                                    <?= $sectionWithDescription['DESCRIPTION']; ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    <?php endif; ?>

                    <?php
                    if (ModuleManager::isModuleInstalled("sale")) {
                        /*if (!empty($arRecomData))
                        {
                            if (!isset($arParams['USE_BIG_DATA']) || $arParams['USE_BIG_DATA'] != 'N')
                            {
                                ?>
                                <div class="row mb-3">
                                    <div class="col" data-entity="parent-container">
                                        <div class="catalog-block-header" data-entity="header" data-showed="false" style="display: none; opacity: 0;">
                                            <?=GetMessage('CATALOG_PERSONAL_RECOM')?>
                                        </div>
                                        <? $APPLICATION->IncludeComponent("bitrix:catalog.section", "bootstrap_v4", array(
                                                "IBLOCK_TYPE" => $arParams["IBLOCK_TYPE"],
                                                "IBLOCK_ID" => $arParams["IBLOCK_ID"],
                                                "ELEMENT_SORT_FIELD" => $arParams["ELEMENT_SORT_FIELD"],
                                                "ELEMENT_SORT_ORDER" => $arParams["ELEMENT_SORT_ORDER"],
                                                "ELEMENT_SORT_FIELD2" => $arParams["ELEMENT_SORT_FIELD2"],
                                                "ELEMENT_SORT_ORDER2" => $arParams["ELEMENT_SORT_ORDER2"],
                                                "PROPERTY_CODE" => (isset($arParams["LIST_PROPERTY_CODE"]) ? $arParams["LIST_PROPERTY_CODE"] : []),
                                                "PROPERTY_CODE_MOBILE" => $arParams["LIST_PROPERTY_CODE_MOBILE"],
                                                "INCLUDE_SUBSECTIONS" => $arParams["INCLUDE_SUBSECTIONS"],
                                                "BASKET_URL" => $arParams["BASKET_URL"],
                                                "ACTION_VARIABLE" => $arParams["ACTION_VARIABLE"],
                                                "PRODUCT_ID_VARIABLE" => $arParams["PRODUCT_ID_VARIABLE"],
                                                "SECTION_ID_VARIABLE" => $arParams["SECTION_ID_VARIABLE"],
                                                "PRODUCT_QUANTITY_VARIABLE" => $arParams["PRODUCT_QUANTITY_VARIABLE"],
                                                "PRODUCT_PROPS_VARIABLE" => $arParams["PRODUCT_PROPS_VARIABLE"],
                                                "CACHE_TYPE" => $arParams["CACHE_TYPE"],
                                                "CACHE_TIME" => $arParams["CACHE_TIME"],
                                                "CACHE_FILTER" => $arParams["CACHE_FILTER"],
                                                "CACHE_GROUPS" => $arParams["CACHE_GROUPS"],
                                                "DISPLAY_COMPARE" => $arParams["USE_COMPARE"],
                                                "PAGE_ELEMENT_COUNT" => 0,
                                                "PRICE_CODE" => $arParams["~PRICE_CODE"],
                                                "USE_PRICE_COUNT" => $arParams["USE_PRICE_COUNT"],
                                                "SHOW_PRICE_COUNT" => $arParams["SHOW_PRICE_COUNT"],

                                                "SET_BROWSER_TITLE" => "N",
                                                "SET_META_KEYWORDS" => "N",
                                                "SET_META_DESCRIPTION" => "N",
                                                "SET_LAST_MODIFIED" => "N",
                                                "ADD_SECTIONS_CHAIN" => "N",

                                                "PRICE_VAT_INCLUDE" => $arParams["PRICE_VAT_INCLUDE"],
                                                "USE_PRODUCT_QUANTITY" => $arParams['USE_PRODUCT_QUANTITY'],
                                                "ADD_PROPERTIES_TO_BASKET" => (isset($arParams["ADD_PROPERTIES_TO_BASKET"]) ? $arParams["ADD_PROPERTIES_TO_BASKET"] : ''),
                                                "PARTIAL_PRODUCT_PROPERTIES" => (isset($arParams["PARTIAL_PRODUCT_PROPERTIES"]) ? $arParams["PARTIAL_PRODUCT_PROPERTIES"] : ''),
                                                "PRODUCT_PROPERTIES" => (isset($arParams["PRODUCT_PROPERTIES"]) ? $arParams["PRODUCT_PROPERTIES"] : []),

                                                "OFFERS_CART_PROPERTIES" => (isset($arParams["OFFERS_CART_PROPERTIES"]) ? $arParams["OFFERS_CART_PROPERTIES"] : []),
                                                "OFFERS_FIELD_CODE" => $arParams["LIST_OFFERS_FIELD_CODE"],
                                                "OFFERS_PROPERTY_CODE" => (isset($arParams["LIST_OFFERS_PROPERTY_CODE"]) ? $arParams["LIST_OFFERS_PROPERTY_CODE"] : []),
                                                "OFFERS_SORT_FIELD" => $arParams["OFFERS_SORT_FIELD"],
                                                "OFFERS_SORT_ORDER" => $arParams["OFFERS_SORT_ORDER"],
                                                "OFFERS_SORT_FIELD2" => $arParams["OFFERS_SORT_FIELD2"],
                                                "OFFERS_SORT_ORDER2" => $arParams["OFFERS_SORT_ORDER2"],
                                                "OFFERS_LIMIT" => (isset($arParams["LIST_OFFERS_LIMIT"]) ? $arParams["LIST_OFFERS_LIMIT"] : 0),

                                                "SECTION_ID" => $intSectionID,
                                                "SECTION_CODE" => "",
                                                "SECTION_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["section"],
                                                "DETAIL_URL" => $arResult["FOLDER"].$arResult["URL_TEMPLATES"]["element"],
                                                "USE_MAIN_ELEMENT_SECTION" => $arParams["USE_MAIN_ELEMENT_SECTION"],
                                                'CONVERT_CURRENCY' => $arParams['CONVERT_CURRENCY'],
                                                'CURRENCY_ID' => $arParams['CURRENCY_ID'],
                                                'HIDE_NOT_AVAILABLE' => $arParams["HIDE_NOT_AVAILABLE"],
                                                'HIDE_NOT_AVAILABLE_OFFERS' => $arParams["HIDE_NOT_AVAILABLE_OFFERS"],

                                                'LABEL_PROP' => $arParams['LABEL_PROP'],
                                                'LABEL_PROP_MOBILE' => $arParams['LABEL_PROP_MOBILE'],
                                                'LABEL_PROP_POSITION' => $arParams['LABEL_PROP_POSITION'],
                                                'ADD_PICT_PROP' => $arParams['ADD_PICT_PROP'],
                                                'PRODUCT_DISPLAY_MODE' => $arParams['PRODUCT_DISPLAY_MODE'],
                                                'PRODUCT_BLOCKS_ORDER' => $arParams['LIST_PRODUCT_BLOCKS_ORDER'],
                                                'PRODUCT_ROW_VARIANTS' => "[{'VARIANT':'3','BIG_DATA':true}]",
                                                'ENLARGE_PRODUCT' => $arParams['LIST_ENLARGE_PRODUCT'],
                                                'ENLARGE_PROP' => isset($arParams['LIST_ENLARGE_PROP']) ? $arParams['LIST_ENLARGE_PROP'] : '',
                                                'SHOW_SLIDER' => $arParams['LIST_SHOW_SLIDER'],
                                                'SLIDER_INTERVAL' => isset($arParams['LIST_SLIDER_INTERVAL']) ? $arParams['LIST_SLIDER_INTERVAL'] : '',
                                                'SLIDER_PROGRESS' => isset($arParams['LIST_SLIDER_PROGRESS']) ? $arParams['LIST_SLIDER_PROGRESS'] : '',

                                                "DISPLAY_TOP_PAGER" => 'N',
                                                "DISPLAY_BOTTOM_PAGER" => 'N',
                                                "HIDE_SECTION_DESCRIPTION" => "Y",

                                                "RCM_TYPE" => isset($arParams['BIG_DATA_RCM_TYPE']) ? $arParams['BIG_DATA_RCM_TYPE'] : '',
                                                "SHOW_FROM_SECTION" => 'Y',

                                                'OFFER_ADD_PICT_PROP' => $arParams['OFFER_ADD_PICT_PROP'],
                                                'OFFER_TREE_PROPS' => (isset($arParams['OFFER_TREE_PROPS']) ? $arParams['OFFER_TREE_PROPS'] : []),
                                                'PRODUCT_SUBSCRIPTION' => $arParams['PRODUCT_SUBSCRIPTION'],
                                                'SHOW_DISCOUNT_PERCENT' => $arParams['SHOW_DISCOUNT_PERCENT'],
                                                'DISCOUNT_PERCENT_POSITION' => $arParams['DISCOUNT_PERCENT_POSITION'],
                                                'SHOW_OLD_PRICE' => $arParams['SHOW_OLD_PRICE'],
                                                'SHOW_MAX_QUANTITY' => $arParams['SHOW_MAX_QUANTITY'],
                                                'MESS_SHOW_MAX_QUANTITY' => (isset($arParams['~MESS_SHOW_MAX_QUANTITY']) ? $arParams['~MESS_SHOW_MAX_QUANTITY'] : ''),
                                                'RELATIVE_QUANTITY_FACTOR' => (isset($arParams['RELATIVE_QUANTITY_FACTOR']) ? $arParams['RELATIVE_QUANTITY_FACTOR'] : ''),
                                                'MESS_RELATIVE_QUANTITY_MANY' => (isset($arParams['~MESS_RELATIVE_QUANTITY_MANY']) ? $arParams['~MESS_RELATIVE_QUANTITY_MANY'] : ''),
                                                'MESS_RELATIVE_QUANTITY_FEW' => (isset($arParams['~MESS_RELATIVE_QUANTITY_FEW']) ? $arParams['~MESS_RELATIVE_QUANTITY_FEW'] : ''),
                                                'MESS_BTN_BUY' => (isset($arParams['~MESS_BTN_BUY']) ? $arParams['~MESS_BTN_BUY'] : ''),
                                                'MESS_BTN_ADD_TO_BASKET' => (isset($arParams['~MESS_BTN_ADD_TO_BASKET']) ? $arParams['~MESS_BTN_ADD_TO_BASKET'] : ''),
                                                'MESS_BTN_SUBSCRIBE' => (isset($arParams['~MESS_BTN_SUBSCRIBE']) ? $arParams['~MESS_BTN_SUBSCRIBE'] : ''),
                                                'MESS_BTN_DETAIL' => (isset($arParams['~MESS_BTN_DETAIL']) ? $arParams['~MESS_BTN_DETAIL'] : ''),
                                                'MESS_NOT_AVAILABLE' => $arParams['~MESS_NOT_AVAILABLE'] ?? '',
                                                'MESS_NOT_AVAILABLE_SERVICE' => $arParams['~MESS_NOT_AVAILABLE_SERVICE'] ?? '',
                                                'MESS_BTN_COMPARE' => (isset($arParams['~MESS_BTN_COMPARE']) ? $arParams['~MESS_BTN_COMPARE'] : ''),

                                                'USE_ENHANCED_ECOMMERCE' => (isset($arParams['USE_ENHANCED_ECOMMERCE']) ? $arParams['USE_ENHANCED_ECOMMERCE'] : ''),
                                                'DATA_LAYER_NAME' => (isset($arParams['DATA_LAYER_NAME']) ? $arParams['DATA_LAYER_NAME'] : ''),
                                                'BRAND_PROPERTY' => (isset($arParams['BRAND_PROPERTY']) ? $arParams['BRAND_PROPERTY'] : ''),

                                                'TEMPLATE_THEME' => (isset($arParams['TEMPLATE_THEME']) ? $arParams['TEMPLATE_THEME'] : ''),
                                                'ADD_TO_BASKET_ACTION' => $basketAction,
                                                'SHOW_CLOSE_POPUP' => isset($arParams['COMMON_SHOW_CLOSE_POPUP']) ? $arParams['COMMON_SHOW_CLOSE_POPUP'] : '',
                                                'COMPARE_PATH' => $arResult['FOLDER'].$arResult['URL_TEMPLATES']['compare'],
                                                'COMPARE_NAME' => $arParams['COMPARE_NAME'],
                                                'USE_COMPARE_LIST' => 'Y',
                                                'BACKGROUND_IMAGE' => '',
                                                'DISABLE_INIT_JS_IN_COMPONENT' => (isset($arParams['DISABLE_INIT_JS_IN_COMPONENT']) ? $arParams['DISABLE_INIT_JS_IN_COMPONENT'] : '')
                                            ),
                                            $component
                                        );
                                        ?>
                                    </div>
                                </div>
                                <?
                            }
                        }*/
                    }
                    ?>
                    <!-- </div> -->
                </
                >
            </div>
        </div>
    </div>
    <script>
        var options = document.querySelectorAll('.type-select .option'),
            typeHeads = document.querySelectorAll('.type-head'),
            showSelect = document.querySelectorAll('.show-select'),
            clearAllCheck = document.querySelectorAll('.clear-all-check')

        options.forEach(option => {
            option.addEventListener('click', () => {
                option.querySelector('input.checkbox').checked ^= 1;
                option.querySelector('input.checkbox').dispatchEvent(new Event('click'));

                option.classList.toggle('checked')
            })
        });

        typeHeads.forEach(type => {
            type.addEventListener('click', () => {
                type.parentElement.classList.toggle('hideType')
            })
        });

        showSelect.forEach(btn => {
            let show = 0;
            btn.addEventListener('click', () => {
                if (show == 0) {
                    btn.previousElementSibling.classList.add('showAllSelect');
                    btn.textContent = 'Скрывать';
                    return show = 1;
                } else {
                    btn.previousElementSibling.classList.remove('showAllSelect');
                    btn.textContent = 'Показать все';
                    return show = 0;
                }
            });
        });

        clearAllCheck.forEach(clear => {
            clear.addEventListener('click', () => {
                options.forEach(option => {
                    option.classList.remove('checked')
                });
            });
        })

        var closeFilter = document.querySelector('.close-filter'),
            backFilter = document.querySelector('.back-filter'),
            filterBtn = document.querySelector('.filter-btn'),
            filterMenu = document.querySelector('.filter-menu');

        filterBtn.addEventListener('click', () => {
            filterMenu.classList.remove('d-none');
            document.querySelector('div.product-types').classList.add('mobile');
        });
        <?php if ($is_mobile): ?>
        closeFilter.addEventListener('click', () => {
            filterMenu.classList.add('d-none');
            document.querySelector('div.product-types').classList.remove('mobile');
        });
        backFilter.addEventListener('click', () => {
            filterMenu.classList.add('d-none');
            document.querySelector('div.product-types').classList.remove('mobile');
        });
        <?php endif; ?>

        $(function () {

            $("label.js-catalog-sort").click(function (event) {
                event.preventDefault();
                $('body').addClass('loading_body');
                BX.showWait();
                $.ajax({
                    url: '/local/ajax/sort.php',
                    type: 'POST',
                    data: {sortten: event.currentTarget.dataset.sort},
                    success: function (response) {
                        location.reload();
                    },
                    error: function () {
                        console.log("Произошла ошибка при отправке запроса.");
                        BX.closeWait();
                    }
                });
            });

            $(".js-grid-set").click(function (event) {
                event.preventDefault();
                BX.showWait();
                $.ajax({
                    url: '/local/ajax/set_catalog_grid.php',
                    type: 'POST',
                    data: {type: event.currentTarget.dataset.type},
                    success: function (response) {
                        location.reload();
                    },
                    error: function () {
                        console.log("Произошла ошибка при отправке запроса.");
                        BX.closeWait();
                    }
                });
            });
        });
    </script>