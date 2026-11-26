<?php if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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

<div class="post-page">
    <div class="container">
        <div class="row">
            <div class="col-lg-11 offset-lg-1">
                <?$APPLICATION->IncludeComponent(
                    "bitrix:breadcrumb",
                    "<<Заменено для анонимности>>_breadcrumbs",
                    array(
                        "START_FROM" => "0",
                        "PATH" => "",
                        "SITE_ID" => "-"
                    ),
                    false,
                    Array('HIDE_ICONS' => 'Y')
                );?>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6 offset-lg-1">
                <div class="post-info">
                    <h1 class="subtitle"><?= $arResult['NAME']?></h1>
                    <div class="d-flex justify-content-between">
                        <span class="date">
                            <?php if ($arResult['DATE_ACTIVE_FROM']): ?>
                                <?= FormatDate('j F, Y г, G:i', MakeTimeStamp($arResult['DATE_ACTIVE_FROM'])) ?>
                            <?php else: ?>
                                <?= FormatDate('j F, Y г, G:i', MakeTimeStamp($arResult['IBLOCK']['TIMESTAMP_X'])) ?>
                            <?php endif; ?>
                        </span>
                        <?php if ($arResult['SHOW_COUNTER']): ?>
                            <span class="view">Просмотров: <?= $arResult['SHOW_COUNTER'] ?></span>
                        <?php endif; ?>
                    </div>
                    <img src="<?= $arResult['DETAIL_PICTURE']['SRC'] ?>" alt="<?= $arResult['DETAIL_PICTURE']['ALT'] ?>" class="post-info-img">
                    <div class="content d-lg-none mb-4 position-relative top-0">
                        <h3 class="content-title">Содержание статьи</h3>
                        <ul class="content-list">
                        </ul>
                    </div>
                    <?= $arResult['DETAIL_TEXT'] ?>
                    </div>
                </div>
            <div class="col-lg-4 ps-lg-5 d-none d-lg-block">
                <div class="content">
                    <h3 class="content-title">Содержание статьи</h3>
                    <ul class="content-list">
                    </ul>
                </div>
            </div>
        </div>

<!--        <div class="row articles d-none d-lg-flex justify-content-center position-relative">-->
<!--            <div class="col-lg-11">-->
<!--                <h3 class="subtitle">Похожие статьи</h3>-->
<!--                <div class="swiper swiper-articles">-->
<!--                    <div class="swiper-wrapper">-->
<!--                        <div class="swiper-slide">-->
<!--                            <div class="post">-->
<!--                                <a href="#" class="post-img">-->
<!--                                    <img src="assets/img/png/a1.png" alt="">-->
<!--                                </a>-->
<!--                                <span class="post-date">12 февраля, 2024 г.</span>-->
<!--                                <h3 class="post-title"><a href="#">-->
<!--                                        Для чего смазывают саморезы?-->
<!--                                    </a></h3>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                        <div class="swiper-slide">-->
<!--                            <div class="post">-->
<!--                                <a href="#" class="post-img">-->
<!--                                    <img src="assets/img/png/a2.png" alt="">-->
<!--                                </a>-->
<!--                                <span class="post-date">12 февраля, 2024 г.</span>-->
<!--                                <h3 class="post-title"><a href="#">-->
<!--                                        Крепеж для вагонки. Чем крепят вагонку: виды крепежа-->
<!--                                    </a></h3>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                        <div class="swiper-slide">-->
<!--                            <div class="post">-->
<!--                                <a href="#" class="post-img">-->
<!--                                    <img src="assets/img/png/a3.png" alt="">-->
<!--                                </a>-->
<!--                                <span class="post-date">12 февраля, 2024 г.</span>-->
<!--                                <h3 class="post-title"><a href="#">-->
<!--                                        Правильное использование саморезов: техники и советы-->
<!--                                    </a></h3>-->
<!--                            </div>-->
<!--                        </div>-->
<!--                    </div>-->
<!--                </div>-->
<!--            </div>-->
<!--            <div class="swiper-btns">-->
<!--                <div class="swiper-button-prev btn swiper-articles-prev">-->
<!--                    <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">-->
<!--                        <path d="M4.325 9L9.925 14.6L8.5 16L0.5 8L8.5 0L9.925 1.4L4.325 7H16.5V9H4.325Z" fill="#333333"/>-->
<!--                    </svg>-->
<!--                </div>-->
<!--                <div class="swiper-button-next btn swiper-articles-next">-->
<!--                    <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">-->
<!--                        <path d="M12.675 7L7.075 1.4L8.5 -6.99382e-07L16.5 8L8.5 16L7.075 14.6L12.675 9L0.500001 9L0.500001 7L12.675 7Z" fill="#333333"/>-->
<!--                    </svg>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
    </div>
</div>
<script>
    $('h3.post-info__title').each(function (index) {
        var section_title = $(this);
        section_title.attr('id',   'section' + index);
        $('ul.content-list').each(function (i) {
            $(this).append('<li><a href="#section' + index + '">' + section_title.text() + '</a></li>');
        });
    })
</script>
