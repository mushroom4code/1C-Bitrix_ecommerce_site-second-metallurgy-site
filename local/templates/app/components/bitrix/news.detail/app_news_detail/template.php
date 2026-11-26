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
