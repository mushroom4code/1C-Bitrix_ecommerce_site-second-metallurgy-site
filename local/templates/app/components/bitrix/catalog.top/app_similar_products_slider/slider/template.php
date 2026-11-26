<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Catalog\ProductTable;

/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $elementEdit */
/** @var string $elementDelete */
/** @var string $elementDeleteParams */
/** @var string $componentPath */
/** @var CBitrixComponent $component */
/** @var array $skuTemplate */
/** @var array $templateData */
$this->setFrameMode(true);
?>

<?php if (!empty($arResult['RAW_ITEMS'])): ?>
    <div class="similar-products">
        <h2 class="title__text">Похожие товары</h2>
        <p class="subtext">Обозначение "Аналог товара" — не является на 100% гарантией, что аналог будет точной копией
            исходного изделия (по техническим параметрам, по цветовой палитре и т.д.). Для избежания ошибок, рекомендуем
            Вам
            проконсультироваться с нашими специалистами</p>
        <div class="row d-flex justify-content-center">
            <div class="col-12 col-xl-12 col-lg-11 position-relative">
                <div class="swiper swiper-related-products">
                    <div class="swiper-wrapper d-flex justify-content-between">
                        <?php foreach ($arResult['RAW_ITEMS'] as $product): ?>
                            <div class="swiper-slide">
                                <div class="product-card">
                                    <!-- <div class="col-6 col-md-3 product-item-small-card" rel="3"> -->
                                    <?php
                                    $uniqueId = $this->GetEditAreaId($product['ID'].'_'.md5($this->randString().$component->getAction()));
                                    $this->AddEditAction($uniqueId, $product['EDIT_LINK'], $elementEdit);
                                    $this->AddDeleteAction($uniqueId, $product['DELETE_LINK'], $elementDelete, $elementDeleteParams);

                                    $APPLICATION->IncludeComponent(
                                        'bitrix:catalog.item',
                                        '<<Заменено для анонимности>>_list_item',
                                        array(
                                            'RESULT' => array(
                                                'ITEM' => $product,
                                                'AREA_ID' => $uniqueId,
                                                'TYPE' => 'CARD',
                                                'BIG_LABEL' => 'N',
                                                'BIG_DISCOUNT_PERCENT' => 'N',
                                                'BIG_BUTTONS' => 'N',
                                                'SCALABLE' => 'N'
                                            ),
                                            'PARAMS' => $arParams,
                                        ),
                                        $component,
                                        array('HIDE_ICONS' => 'Y')
                                    );
//                                    $generalParams + $itemParameters[$item['ID']]
                                    ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="swiper-btns d-none d-lg-block">
                    <div class="swiper-button-prev btn swiper-related-products-prev">
                        <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M4.325 9L9.925 14.6L8.5 16L0.5 8L8.5 0L9.925 1.4L4.325 7H16.5V9H4.325Z"
                                  fill="#333333"/>
                        </svg>
                    </div>
                    <div class="swiper-button-next btn swiper-related-products-next">
                        <svg width="17" height="16" viewBox="0 0 17 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12.675 7L7.075 1.4L8.5 -6.99382e-07L16.5 8L8.5 16L7.075 14.6L12.675 9L0.500001 9L0.500001 7L12.675 7Z"
                                  fill="#333333"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php endif; ?>
