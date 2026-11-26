<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Conversion\Internals\MobileDetect;
CModule::IncludeModule('iblock');
CJSCore::Init(array("jquery"));
//\Bitrix\Main\UI\Extension::load(["ui.fonts.opensans"]);

$curPage = $APPLICATION->GetCurPage(true);

?><!DOCTYPE html><!--[if lt ie 7]>
<html class="no-js lt-ie9 lt-ie8 lt-ie7"> <![endif]--><!--[if ie 7]>
<html class="no-js lt-ie9 lt-ie8"> <![endif]--><!--[if ie 8]>
<html class="no-js lt-ie9"> <![endif]--><!--[if gt ie 8]><!-->
<html xml:lang="<?= LANGUAGE_ID ?>" lang="<?= LANGUAGE_ID ?>">
<head>
    <title><? $APPLICATION->ShowTitle() ?></title>
    <meta http-equiv="X-UA-Compatible" content="IE=edge"/>
    <meta name="viewport" content="user-scalable=no, initial-scale=1.0, maximum-scale=1.0, width=device-width">
    <meta name="yandex-verification" content="ed9db67d04e88ded" />
    <link rel="icon" href="<?= SITE_TEMPLATE_PATH ?>/images/favicons/favicon.ico" sizes="32x32">
    <!--    <link rel="icon" href="-->
    <?php //= SITE_TEMPLATE_PATH ?><!--/images/favicons/icon.svg" type="image/svg+xml">-->
    <link rel="apple-touch-icon" href="<?= SITE_TEMPLATE_PATH ?>/images/favicons/apple-icon-180x180.png">
    <link rel="manifest" href="<?= SITE_TEMPLATE_PATH ?>/images/favicons/manifest.webmanifest">
    <? $APPLICATION->ShowHead(); ?>
    <? $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH . "/css/plugin/bootstrap.css"); ?>
    <? $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH . "/css/all.min.css"); ?>
    <? $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH . "/css/plugin/swiper.css"); ?>
    <? $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH . "/css/plugin/magnific-popup.css"); ?>
    <? $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH . "/css/jquery.fancybox.min.css"); ?>
    <? $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH . "/css/main.css"); ?>
    <? $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH . "/css/jquery.mb.YTPlayer.min.css"); ?>
    <? $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH . "/css/custom.css"); ?>
    <? $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH . "/css/responsive.css"); ?>
    <? $APPLICATION->SetAdditionalCSS(SITE_TEMPLATE_PATH . "/css/custom_preloader.css"); ?>
</head>
<body>
<div id="panel"><? $APPLICATION->ShowPanel(); ?></div>
<div class="bx-wrapper" id="bx_eshop_wrap">

    <header class="header">
        <div class="header-top d-none d-md-block">
            <div class="container">
                <div class="row">
                    <div class="col-12 d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <?
                            $APPLICATION->IncludeFile(
                                SITE_DIR . "include/phone.php",
                                array(),
                                array("MODE" => "html")
                            );
                            ?>

                            <?
                            $APPLICATION->IncludeFile(
                                SITE_DIR . "include/header-mail.php",
                                array(),
                                array("MODE" => "html")
                            );
                            ?>

                        </div>
                        <div class="header-top-work_time d-flex align-items-center">
                            <span><?
                                $APPLICATION->IncludeFile(
                                    SITE_DIR . "include/worktime.php",
                                    array(),
                                    array("MODE" => "html")
                                );
                                ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="header-middle">
            <div class="container">
                <div class="row">
                    <div class="col-12 d-flex align-items-center justify-content-between main-header">
                        <div class="d-flex align-items-center">
                            <div class="menu-btn d-lg-none">
                                <svg width="22" height="15" viewBox="0 0 22 15" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path d="M0.5 14.5V12.1667H21.5V14.5H0.5ZM0.5 8.66667V6.33333H21.5V8.66667H0.5ZM0.5 2.83333V0.5H21.5V2.83333H0.5Z"
                                          fill="#333333"/>
                                </svg>
                            </div>
                            <a href="/" class="header-logo">
                                <img src="<?= SITE_TEMPLATE_PATH ?>/images/logo.png" alt=""/>
                                <span class="d-none">Какой-то слоган</span>
                            </a>
                        </div>
                        <?php

                        $detect = new MobileDetect;
                        $is_mobile = $detect->isMobile();
                        if (!$is_mobile) {
                            $APPLICATION->IncludeComponent("bitrix:search.title", "<<Заменено для анонимности>>_header_search", array(
                                "NUM_CATEGORIES" => "1",
                                "TOP_COUNT" => "5",
                                "CHECK_DATES" => "N",
                                "SHOW_OTHERS" => "Y",
                                "PAGE" => SITE_DIR . "catalog/kategorii/",
                                "CATEGORY_0_TITLE" => GetMessage("SEARCH_GOODS"),
                                "CATEGORY_0" => array(
                                    0 => "iblock_catalog",
                                ),
                                "CATEGORY_0_iblock_catalog" => array(
                                    0 => "all",
                                ),
                                "CATEGORY_OTHERS_TITLE" => GetMessage("SEARCH_OTHER"),
                                "SHOW_INPUT" => "Y",
                                "INPUT_ID" => "title-search-input",
                                "CONTAINER_ID" => "search"
                            ),
                                false
                            );
                        } ?>
                        <!-- <div class="header-middle-box d-flex align-items-center justify-content-end justify-content-lg-between">-->
                        <div class="header-middle-box d-flex align-items-center justify-content-end justify-content-lg-between">
                            <?php if ($is_mobile): ?>
                                <button class="search-btn">
                                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path d="M17.6106 15.9129L13.4526 11.5884C14.5221 10.3195 15.1083 8.71322 15.1075 7.05374C15.1075 3.16437 11.9431 0 8.05374 0C4.16437 0 1 3.16437 1 7.05374C1 10.9431 4.16437 14.1075 8.05374 14.1075C9.51387 14.1075 10.9053 13.6671 12.0949 12.8311L16.2845 17.1884C16.4597 17.3703 16.6952 17.4706 16.9476 17.4706C17.1865 17.4706 17.4131 17.3795 17.5852 17.2139C17.7608 17.0446 17.8621 16.8126 17.8669 16.5687C17.8716 16.3248 17.7795 16.089 17.6106 15.9129ZM8.05374 1.84011C10.9286 1.84011 13.2674 4.17888 13.2674 7.05374C13.2674 9.9286 10.9286 12.2674 8.05374 12.2674C5.17888 12.2674 2.84011 9.9286 2.84011 7.05374C2.84011 4.17888 5.17888 1.84011 8.05374 1.84011Z"
                                              fill="#333333"/>
                                    </svg>
                                </button>
                            <?php endif ?>
                            <div class="request-call">
                                <a href="#callback-popup" class="open-popup-callback">
                                    <i class="fas fa-phone-alt"></i>
                                    <!-- <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M14.625 15.5C12.8889 15.5 11.1736 15.1215 9.47917 14.3646C7.78472 13.6076 6.24306 12.5347 4.85417 11.1458C3.46528 9.75694 2.39236 8.21528 1.63542 6.52083C0.878472 4.82639 0.5 3.11111 0.5 1.375C0.5 1.125 0.583333 0.916667 0.75 0.75C0.916667 0.583333 1.125 0.5 1.375 0.5H4.75C4.94444 0.5 5.11806 0.565972 5.27083 0.697917C5.42361 0.829861 5.51389 0.986111 5.54167 1.16667L6.08333 4.08333C6.11111 4.30556 6.10417 4.49306 6.0625 4.64583C6.02083 4.79861 5.94444 4.93056 5.83333 5.04167L3.8125 7.08333C4.09028 7.59722 4.42014 8.09375 4.80208 8.57292C5.18403 9.05208 5.60417 9.51389 6.0625 9.95833C6.49306 10.3889 6.94444 10.7882 7.41667 11.1562C7.88889 11.5243 8.38889 11.8611 8.91667 12.1667L10.875 10.2083C11 10.0833 11.1632 9.98958 11.3646 9.92708C11.566 9.86458 11.7639 9.84722 11.9583 9.875L14.8333 10.4583C15.0278 10.5139 15.1875 10.6146 15.3125 10.7604C15.4375 10.9062 15.5 11.0694 15.5 11.25V14.625C15.5 14.875 15.4167 15.0833 15.25 15.25C15.0833 15.4167 14.875 15.5 14.625 15.5Z" fill="#333333"/>
                                    </svg>-->
                                    <span>Связаться с нами</span>
                                </a>
                            </div>
                            <div class="d-flex align-items-center">
                                <div id="basket_top">
                                <?php if (!CSite::InDir('/personal/cart/') && !CSite::InDir('/personal/order/')):?>
                                    <?php $APPLICATION->IncludeComponent(
                                        "bitrix:main.include",
                                        "",
                                        Array(
                                            "AREA_FILE_SHOW" => "file",
                                            "PATH" => "/include/basket.php",
                                            "EDIT_TEMPLATE" => ""
                                        )
                                    );?>
                                <?php endif; ?>
                                </div>

                                <?php if ($USER->IsAuthorized()): ?>
                                    <a href="/personal/" class="to-come-btn auth grey-btn">
                                        <svg width="20" height="21" viewBox="0 0 20 21" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path d="M10 10.5C8.65938 10.5 7.51172 10.0227 6.55703 9.06797C5.60234 8.11328 5.125 6.96562 5.125 5.625C5.125 4.28437 5.60234 3.13672 6.55703 2.18203C7.51172 1.22734 8.65938 0.75 10 0.75C11.3406 0.75 12.4883 1.22734 13.443 2.18203C14.3977 3.13672 14.875 4.28437 14.875 5.625C14.875 6.96562 14.3977 8.11328 13.443 9.06797C12.4883 10.0227 11.3406 10.5 10 10.5ZM0.25 20.25V16.8375C0.25 16.1469 0.427734 15.5121 0.783203 14.9332C1.13867 14.3543 1.61094 13.9125 2.2 13.6078C3.45937 12.9781 4.73906 12.5059 6.03906 12.191C7.33906 11.8762 8.65938 11.7188 10 11.7188C11.3406 11.7188 12.6609 11.8762 13.9609 12.191C15.2609 12.5059 16.5406 12.9781 17.8 13.6078C18.3891 13.9125 18.8613 14.3543 19.2168 14.9332C19.5723 15.5121 19.75 16.1469 19.75 16.8375V20.25H0.25ZM2.6875 17.8125H17.3125V16.8375C17.3125 16.6141 17.2566 16.4109 17.1449 16.2281C17.0332 16.0453 16.8859 15.9031 16.7031 15.8016C15.6062 15.2531 14.4992 14.8418 13.382 14.5676C12.2648 14.2934 11.1375 14.1562 10 14.1562C8.8625 14.1562 7.73516 14.2934 6.61797 14.5676C5.50078 14.8418 4.39375 15.2531 3.29688 15.8016C3.11406 15.9031 2.9668 16.0453 2.85508 16.2281C2.74336 16.4109 2.6875 16.6141 2.6875 16.8375V17.8125ZM10 8.0625C10.6703 8.0625 11.2441 7.82383 11.7215 7.34648C12.1988 6.86914 12.4375 6.29531 12.4375 5.625C12.4375 4.95469 12.1988 4.38086 11.7215 3.90352C11.2441 3.42617 10.6703 3.1875 10 3.1875C9.32969 3.1875 8.75586 3.42617 8.27852 3.90352C7.80117 4.38086 7.5625 4.95469 7.5625 5.625C7.5625 6.29531 7.80117 6.86914 8.27852 7.34648C8.75586 7.82383 9.32969 8.0625 10 8.0625Z"
                                                  fill="#333333"/>
                                        </svg>
                                        <span>Личный кабинет</span>
                                    </a>
                                <?php else: ?>
                                    <a href="#partner-login" class="to-come-btn user-login-callback grey-btn">
                                        <svg width="20" height="21" viewBox="0 0 20 21" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <path d="M10 10.5C8.65938 10.5 7.51172 10.0227 6.55703 9.06797C5.60234 8.11328 5.125 6.96562 5.125 5.625C5.125 4.28437 5.60234 3.13672 6.55703 2.18203C7.51172 1.22734 8.65938 0.75 10 0.75C11.3406 0.75 12.4883 1.22734 13.443 2.18203C14.3977 3.13672 14.875 4.28437 14.875 5.625C14.875 6.96562 14.3977 8.11328 13.443 9.06797C12.4883 10.0227 11.3406 10.5 10 10.5ZM0.25 20.25V16.8375C0.25 16.1469 0.427734 15.5121 0.783203 14.9332C1.13867 14.3543 1.61094 13.9125 2.2 13.6078C3.45937 12.9781 4.73906 12.5059 6.03906 12.191C7.33906 11.8762 8.65938 11.7188 10 11.7188C11.3406 11.7188 12.6609 11.8762 13.9609 12.191C15.2609 12.5059 16.5406 12.9781 17.8 13.6078C18.3891 13.9125 18.8613 14.3543 19.2168 14.9332C19.5723 15.5121 19.75 16.1469 19.75 16.8375V20.25H0.25ZM2.6875 17.8125H17.3125V16.8375C17.3125 16.6141 17.2566 16.4109 17.1449 16.2281C17.0332 16.0453 16.8859 15.9031 16.7031 15.8016C15.6062 15.2531 14.4992 14.8418 13.382 14.5676C12.2648 14.2934 11.1375 14.1562 10 14.1562C8.8625 14.1562 7.73516 14.2934 6.61797 14.5676C5.50078 14.8418 4.39375 15.2531 3.29688 15.8016C3.11406 15.9031 2.9668 16.0453 2.85508 16.2281C2.74336 16.4109 2.6875 16.6141 2.6875 16.8375V17.8125ZM10 8.0625C10.6703 8.0625 11.2441 7.82383 11.7215 7.34648C12.1988 6.86914 12.4375 6.29531 12.4375 5.625C12.4375 4.95469 12.1988 4.38086 11.7215 3.90352C11.2441 3.42617 10.6703 3.1875 10 3.1875C9.32969 3.1875 8.75586 3.42617 8.27852 3.90352C7.80117 4.38086 7.5625 4.95469 7.5625 5.625C7.5625 6.29531 7.80117 6.86914 8.27852 7.34648C8.75586 7.82383 9.32969 8.0625 10 8.0625Z"
                                                  fill="#333333"/>
                                        </svg>
                                        <span>Войти</span>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <?php if ($is_mobile): ?>
                        <div class="search-mobile-block d-none">
                            <?php $APPLICATION->IncludeComponent("bitrix:search.title", "<<Заменено для анонимности>>_header_search", array(
                                "NUM_CATEGORIES" => "1",
                                "TOP_COUNT" => "5",
                                "CHECK_DATES" => "N",
                                "SHOW_OTHERS" => "Y",
                                "PAGE" => SITE_DIR . "catalog/",
                                "CATEGORY_0_TITLE" => GetMessage("SEARCH_GOODS"),
                                "CATEGORY_0" => array(
                                    0 => "iblock_catalog",
                                ),
                                "CATEGORY_0_iblock_catalog" => array(
                                    0 => "all",
                                ),
                                "CATEGORY_OTHERS_TITLE" => GetMessage("SEARCH_OTHER"),
                                "SHOW_INPUT" => "Y",
                                "INPUT_ID" => "title-search-input",
                                "CONTAINER_ID" => "search"
                            ),
                                false
                            ); ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="header-nav d-none d-lg-block">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <ul class="nav d-flex align-items-center justify-content-between flex-nowrap">
                            <li class="nav-list catalogs_btn">
                                <span>Каталог</span>
                                <svg width="23" height="16" viewBox="0 0 23 16" fill="none"
                                     xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd" clip-rule="evenodd"
                                          d="M1.0797 1.19886C1.0797 0.895752 1.19559 0.605062 1.40188 0.390735C1.60817 0.176408 1.88796 0.0559998 2.1797 0.0559998H17.5797C17.8714 0.0559998 18.1512 0.176408 18.3575 0.390735C18.5638 0.605062 18.6797 0.895752 18.6797 1.19886C18.6797 1.50196 18.5638 1.79265 18.3575 2.00698C18.1512 2.22131 17.8714 2.34171 17.5797 2.34171H2.1797C1.88796 2.34171 1.60817 2.22131 1.40188 2.00698C1.19559 1.79265 1.0797 1.50196 1.0797 1.19886ZM21.598 13.9931C21.7984 14.2087 21.9092 14.4974 21.9067 14.797C21.9042 15.0967 21.7885 15.3833 21.5846 15.5952C21.3806 15.8071 21.1048 15.9273 20.8163 15.9299C20.5279 15.9325 20.2501 15.8173 20.0426 15.6091L18.5686 14.1234C17.5386 14.7968 16.3059 15.0523 15.106 14.8412C13.9061 14.6301 12.8231 13.9671 12.0639 12.979C11.3047 11.9908 10.9224 10.7467 10.9901 9.48431C11.0579 8.22189 11.5708 7.02963 12.4311 6.13526C13.2913 5.24089 14.4385 4.7071 15.6535 4.63584C16.8685 4.56459 18.0662 4.96086 19.0179 5.74896C19.9695 6.53707 20.6084 7.66178 20.8124 8.90826C21.0164 10.1547 20.7714 11.4356 20.124 12.5063L21.598 13.992V13.9931ZM2.1797 5.77029C1.88796 5.77029 1.60817 5.89069 1.40188 6.10502C1.19559 6.31935 1.0797 6.61004 1.0797 6.91314C1.0797 7.21625 1.19559 7.50694 1.40188 7.72126C1.60817 7.93559 1.88796 8.056 2.1797 8.056H8.7676C9.05933 8.056 9.33912 7.93559 9.54541 7.72126C9.7517 7.50694 9.8676 7.21625 9.8676 6.91314C9.8676 6.61004 9.7517 6.31935 9.54541 6.10502C9.33912 5.89069 9.05933 5.77029 8.7676 5.77029H2.1797ZM1.0797 12.6274C1.0797 12.3243 1.19559 12.0336 1.40188 11.8193C1.60817 11.605 1.88796 11.4846 2.1797 11.4846H8.7797C9.07143 11.4846 9.35122 11.605 9.55751 11.8193C9.7638 12.0336 9.8797 12.3243 9.8797 12.6274C9.8797 12.9305 9.7638 13.2212 9.55751 13.4355C9.35122 13.6499 9.07143 13.7703 8.7797 13.7703H2.1797C1.88796 13.7703 1.60817 13.6499 1.40188 13.4355C1.19559 13.2212 1.0797 12.9305 1.0797 12.6274ZM19.2297 9.77028C19.2297 10.2205 19.1443 10.6664 18.9785 11.0823C18.8127 11.4983 18.5696 11.8763 18.2631 12.1947C17.9567 12.513 17.5929 12.7656 17.1926 12.9379C16.7922 13.1102 16.3631 13.1989 15.9297 13.1989C15.4963 13.1989 15.0672 13.1102 14.6668 12.9379C14.2665 12.7656 13.9027 12.513 13.5962 12.1947C13.2898 11.8763 13.0467 11.4983 12.8809 11.0823C12.7151 10.6664 12.6297 10.2205 12.6297 9.77028C12.6297 8.86097 12.9774 7.9889 13.5962 7.34592C14.2151 6.70294 15.0545 6.34171 15.9297 6.34171C16.8049 6.34171 17.6443 6.70294 18.2631 7.34592C18.882 7.9889 19.2297 8.86097 19.2297 9.77028Z"
                                          fill="white"/>
                                </svg>
                            </li>

                            <? $APPLICATION->IncludeComponent(
                                "bitrix:menu",
                                "main_menu",
                                array(
                                    "ROOT_MENU_TYPE" => "mainmenu",
                                    "MAX_LEVEL" => "1",
                                    "MENU_CACHE_TYPE" => "A",
                                    "CACHE_SELECTED_ITEMS" => "N",
                                    "MENU_CACHE_TIME" => "36000000",
                                    "MENU_CACHE_USE_GROUPS" => "Y",
                                    "MENU_CACHE_GET_VARS" => array(),
                                ),
                                false
                            ); ?>

                            <li class="nav-list">
                                <a href="/catalog/kategorii/rasprodazha/">Распродажа</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

        <?php
        $APPLICATION->IncludeComponent(
            "bitrix:menu",
            "<<Заменено для анонимности>>_vertical_multilevel_2024",
            array(
                "ALLOW_MULTI_SELECT" => "N",
                "CHILD_MENU_TYPE" => "left",
                "COMPONENT_TEMPLATE" => "<<Заменено для анонимности>>_vertical_multilevel_2024",
                "DELAY" => "N",
                "MAX_LEVEL" => "3",
                "MENU_CACHE_GET_VARS" => array(),
                "MENU_CACHE_TIME" => "3600",
                "MENU_CACHE_TYPE" => "A",
                "MENU_CACHE_USE_GROUPS" => "N",
                "ROOT_MENU_TYPE" => "left",
                "USE_EXT" => "Y",
                "CACHE_SELECTED_ITEMS" => "N",
                "MENU_CACHE_USE_USERS" => "N",
                "MENU_THEME" => "site"
            ),
            false
        );
        ?>
    </header>

    <div class="menu d-none">
        <div class="menu-content d-flex flex-column justify-content-between">
            <div class="">
                <div class="d-flex align-items-center justify-content-between">
                    <button class="to-come-btn">Войти в кабинет</button>
                    <span class="menu__close">
                        <svg width="12" height="13" viewBox="0 0 12 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M6.66294 6.50003L11.8627 1.30023C12.0458 1.11716 12.0458 0.820349 11.8627 0.637303C11.6796 0.454256 11.3828 0.454232 11.1998 0.637303L5.99999 5.8371L0.80023 0.637303C0.61716 0.454232 0.320349 0.454232 0.137302 0.637303C-0.045744 0.820373 -0.0457674 1.11719 0.137302 1.30023L5.33706 6.5L0.137302 11.6998C-0.0457674 11.8829 -0.0457674 12.1797 0.137302 12.3627C0.228825 12.4543 0.348802 12.5 0.468778 12.5C0.588754 12.5 0.708707 12.4543 0.800254 12.3627L5.99999 7.16296L11.1997 12.3627C11.2913 12.4543 11.4112 12.5 11.5312 12.5C11.6512 12.5 11.7712 12.4543 11.8627 12.3627C12.0458 12.1797 12.0458 11.8828 11.8627 11.6998L6.66294 6.50003Z"
                                  fill="#333333"/>
                        </svg>
                    </span>
                </div>

                <ul class="menu-nav d-flex flex-column">
                    <li class="nav-list catalog-mob_btn">Каталог товаров</li>
                    <!--                    <li class="nav-list"><a href="">Спец. предложения</a></li>-->
                    <li class="nav-list"><a href="/news/">Новости</a></li>
                    <li class="nav-list"><a href="/articles/">Статьи</a></li>
                    <li class="nav-list"><a href="/about/">О компании</a></li>
                    <li class="nav-list"><a href="/tipy-krepezha/">Типы крепежа</a></li>
                    <li class="nav-list"><a href="/delivery/">Доставка</a></li>
                    <li class="nav-list"><a href="/payment/">Оплата</a></li>
                    <li class="nav-list"><a href="/contacts/">Контакты</a></li>
                    <!--                    <li class="nav-list"><a href="#">Акции</a></li>-->
                    <li class="nav-list d-none"><a href="#">Новинки</a></li>
                </ul>
            </div>
            <div class="d-flex flex-column">
                <a href="#callback-popup" class="open-popup-callback">
                    <button class="request-call">Связаться с нами</button>
                </a>
                <?
                $APPLICATION->IncludeFile(
                    SITE_DIR . "include/phone.php",
                    array(),
                    array("MODE" => "html")
                );
                ?>
                <?
                $APPLICATION->IncludeFile(
                    SITE_DIR . "include/header-mail.php",
                    array(),
                    array("MODE" => "html")
                );
                ?>
                <div class="menu-work_time d-flex align-items-center">
                    <span><?
                        $APPLICATION->IncludeFile(
                            SITE_DIR . "include/worktime.php",
                            array(),
                            array("MODE" => "html")
                        );
                        ?></span>
                </div>
            </div>
        </div>
    </div>

    <?php
    $APPLICATION->IncludeComponent(
        "bitrix:menu",
        "<<Заменено для анонимности>>_multilevel_mobile",
        array(
            "ALLOW_MULTI_SELECT" => "N",
            "CHILD_MENU_TYPE" => "left",
            "COMPONENT_TEMPLATE" => "<<Заменено для анонимности>>_multilevel_mobile",
            "DELAY" => "N",
            "MAX_LEVEL" => "3",
            "MENU_CACHE_GET_VARS" => array(),
            "MENU_CACHE_TIME" => "3600",
            "MENU_CACHE_TYPE" => "A",
            "MENU_CACHE_USE_GROUPS" => "N",
            "ROOT_MENU_TYPE" => "left",
            "USE_EXT" => "Y",
            "CACHE_SELECTED_ITEMS" => "N",
            "MENU_CACHE_USE_USERS" => "N",
            "MENU_THEME" => "site"
        ),
        false
    );
    ?>



    <?php
    if ($APPLICATION->GetCurPage(false) === '/') {
        $main_style_check = "";
        $main_style_content = "";
    } else {

        if (CSite::InDir('/catalog/')) {
            $main_style_check = "";
            $main_style_content = "";
        } else {
            $main_style_check = "main-in";
            $main_style_content = "main-content";
        }
    }
    ?>

    <main class="main <?php echo $main_style_check; ?>">
        <?php
        if (CSite::InDir('/catalog/')) {
        if (CSite::InDir('/catalog/product/')) {
        ?>
        <div class="product-page">
            <?php
            } else {
            ?>
            <div class="catalog">
                <?php
                }
                }

                ?>
                <div class="container <?php echo $main_style_content; ?>">

                    <? if ($curPage != SITE_DIR . "index.php" && !CSite::InDir('/catalog/')
                        && !CSite::InDir('/articles/') && !CSite::InDir('/news/')): ?>
                        <div class="row mb-4">
                            <div class="col" id="navigation">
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
                        </div>
                        <h1 id="pagetitle"><? $APPLICATION->ShowTitle(false); ?></h1>
                    <? endif ?>
	