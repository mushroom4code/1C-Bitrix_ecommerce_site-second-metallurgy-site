<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
$this->setFrameMode(true);
?>


<div class="row">
    <div class="col-12">
        <?php $APPLICATION->IncludeComponent(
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
    <div class="row">
        <div class="col-12">
            <h1 class="title-text"><?php $APPLICATION->ShowTitle(false); ?></h1>
        </div>
    </div>
    <?php
    use \Bitrix\Conversion\Internals\MobileDetect;

    $detect = new MobileDetect;
    ?>
    <?php if (!empty($arResult["ITEMS"])): ?>
        <?php if (!$detect->isMobile() && (count($arResult['ITEMS']) > 2)): ?>
            <div class="row ">
                <div class="col-12">
                    <div class="post-head d-flex justify-content-between flex-wrap">
                        <div class="post-big">
                            <a href="<?= $arResult['ITEMS'][0]['DETAIL_PAGE_URL'] ?>" class="post-img">
                                <img src="<?= $arResult['ITEMS'][0]['PREVIEW_PICTURE']['SRC'] ?>"
                                     alt="<?= $arResult['ITEMS'][0]['PREVIEW_PICTURE']['ALT'] ?>">
                            </a>
                            <span class="post-date">
                                <?php if ($arResult['ITEMS'][0]['DATE_ACTIVE_FROM']): ?>
                                    <?= FormatDate('j F, Y г.', MakeTimeStamp($arResult['ITEMS'][0]['DATE_ACTIVE_FROM'])) ?>
                                <?php else: ?>
                                    <?= FormatDate('j F, Y г.', MakeTimeStamp($arResult['ITEMS'][0]['IBLOCK']['TIMESTAMP_X'])) ?>
                                <?php endif; ?>
                            </span>
                            <h3 class="post-title">
                                <a href="<?= $arResult['ITEMS'][0]['DETAIL_PAGE_URL'] ?>">
                                    <?= $arResult['ITEMS'][0]['NAME'] ?>
                                </a>
                            </h3>
                        </div>
                        <div class="right-posts d-flex flex-column justify-content-between">
                            <div class="post">
                                <a href="<?= $arResult['ITEMS'][1]['DETAIL_PAGE_URL'] ?>" class="post-img">
                                    <img src="<?= $arResult['ITEMS'][1]['PREVIEW_PICTURE']['SRC'] ?>"
                                         alt="<?= $arResult['ITEMS'][1]['PREVIEW_PICTURE']['ALT'] ?>">
                                </a>
                                <span class="post-date">
                                    <?php if ($arResult['ITEMS'][1]['DATE_ACTIVE_FROM']): ?>
                                        <?= FormatDate('j F, Y г.', MakeTimeStamp($arResult['ITEMS'][1]['DATE_ACTIVE_FROM'])) ?>
                                    <?php else: ?>
                                        <?= FormatDate('j F, Y г.', MakeTimeStamp($arResult['ITEMS'][1]['IBLOCK']['TIMESTAMP_X'])) ?>
                                    <?php endif; ?>
                                </span>
                                <h3 class="post-title">
                                    <a href="<?= $arResult['ITEMS'][1]['DETAIL_PAGE_URL'] ?>">
                                        <?= $arResult['ITEMS'][1]['NAME'] ?>
                                    </a>
                                </h3>
                            </div>
                            <div class="post">
                                <a href="<?= $arResult['ITEMS'][2]['DETAIL_PAGE_URL'] ?>" class="post-img">
                                    <img src="<?= $arResult['ITEMS'][2]['PREVIEW_PICTURE']['SRC'] ?>"
                                         alt="<?= $arResult['ITEMS'][2]['PREVIEW_PICTURE']['ALT'] ?>">
                                </a>
                                <span class="post-date">
                                    <?php if ($arResult['ITEMS'][2]['DATE_ACTIVE_FROM']): ?>
                                        <?= FormatDate('j F, Y г.', MakeTimeStamp($arResult['ITEMS'][2]['DATE_ACTIVE_FROM'])) ?>
                                    <?php else: ?>
                                        <?= FormatDate('j F, Y г.', MakeTimeStamp($arResult['ITEMS'][2]['IBLOCK']['TIMESTAMP_X'])) ?>
                                    <?php endif; ?>
                                </span>
                                <h3 class="post-title">
                                    <a href="<?= $arResult['ITEMS'][2]['DETAIL_PAGE_URL'] ?>">
                                        <?= $arResult['ITEMS'][2]['NAME'] ?>
                                    </a>
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php unset($arResult['ITEMS'][0], $arResult['ITEMS'][1], $arResult['ITEMS'][2]); ?>
        <?php endif; ?>
        <?php if (!empty($arResult['ITEMS'])): ?>
            <div class="row">
                <div class="col-12">
                    <div class="posts">
                        <?php foreach ($arResult["ITEMS"] as $arItem): ?>
                            <div class="post">
                                <a href="<?= $arItem['DETAIL_PAGE_URL'] ?>" class="post-img">
                                    <img src="<?= $arItem['PREVIEW_PICTURE']['SRC'] ?>"
                                         alt="<?= $arItem['PREVIEW_PICTURE']['ALT'] ?>">
                                </a>
                                <span class="post-date">
                                    <?php if ($arItem['DATE_ACTIVE_FROM']): ?>
                                        <?= FormatDate('j F, Y г.', MakeTimeStamp($arItem['DATE_ACTIVE_FROM'])) ?>
                                    <?php else: ?>
                                        <?= FormatDate('j F, Y г.', MakeTimeStamp($arItem['IBLOCK']['TIMESTAMP_X'])) ?>
                                    <?php endif; ?>
                                </span>
                                <h3 class="post-title">
                                    <a href="<?= $arItem['DETAIL_PAGE_URL'] ?>"><?= $arItem['NAME'] ?></a>
                                </h3>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <?php if ($arParams["DISPLAY_BOTTOM_PAGER"]): ?>
        <br/><?= $arResult["NAV_STRING"] ?>
    <?php endif; ?>
