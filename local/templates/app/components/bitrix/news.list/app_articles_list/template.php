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
            Array('HIDE_ICONS' => 'Y')
        );?>
</div>
<div class="row">
    <div class="col-12">
        <h1 class="title-text"><?php $APPLICATION->ShowTitle(false); ?></h1>
    </div>
</div>
<div class="row">
    <div class="col-12">
        <div class="posts article-posts">
            <?php foreach ($arResult["ITEMS"] as $arItem): ?>
                <div class="post">
                    <a href="<?= $arItem['DETAIL_PAGE_URL'] ?>" class="post-img">
                        <img src="<?= $arItem['PREVIEW_PICTURE']['SRC']?>" alt="<?= $arItem['PREVIEW_PICTURE']['ALT'] ?>">
                    </a>
                    <span class="post-date">
                        <?php if ($arItem['DATE_ACTIVE_FROM']): ?>
                            <?= FormatDate('j F, Y г.', MakeTimeStamp($arItem['DATE_ACTIVE_FROM'])) ?>
                        <?php else: ?>
                            <?= FormatDate('j F, Y г.', MakeTimeStamp($arItem['IBLOCK']['TIMESTAMP_X'])) ?>
                        <?php endif; ?>
                        <?php if ($arItem['PROPERTIES']['READING_TIME']['VALUE']): ?>
                            <span>|</span>
                            <span class="">Чтение: <?= $arItem['PROPERTIES']['READING_TIME']['VALUE'] ?></span>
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

<?php if ($arParams["DISPLAY_BOTTOM_PAGER"]): ?>
    <br/><?= $arResult["NAV_STRING"] ?>
<?php endif; ?>
