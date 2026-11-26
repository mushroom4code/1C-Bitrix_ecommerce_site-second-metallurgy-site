<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?php if (!empty($arResult)):?>

<?php
$firstLevel = [];
$secondLevel = [];
foreach($arResult as $arItemKey => $arItem) {
    if ($arItem['PARAMS']['IBLOCK_SECTION_ID'] == 16 && $arItem['PARAMS']['DEPTH_LEVEL'] == 2 && $arItem['PARAMS']['COUNT_ELEMENTS'] > 0){
        $firstLevel[$arItemKey] = $arItem;
        $sectionId = $arItem['PARAMS']['SECTION_ID'];
    }

    if ($arItem['PARAMS']['DEPTH_LEVEL'] == 3 && $arItem['PARAMS']['COUNT_ELEMENTS'] > 0){
        $secondLevel[$sectionId][$arItemKey] = $arItem;
    }
}
?>

<div class="catalog-menu d-none">
    <div class="catalogs-mob">
        <div class="catalogs-mob-head d-flex justify-content-center">
                <span class="back-menu-base back_base">
                    <svg width="12" height="20" viewBox="0 0 12 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M10.1911 1.74921e-06L12 1.775L3.61783 10L12 18.225L10.1911 20L-1.03312e-06 10L10.1911 1.74921e-06Z" fill="#828282"></path>
                    </svg>
                </span>
            <h6 class="catalogs-mob-head__title">Каталог товаров</h6>
            <span class="catalog-menu__close">
                    <svg width="11" height="12" viewBox="0 0 12 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M6.66294 6.50003L11.8627 1.30023C12.0458 1.11716 12.0458 0.820349 11.8627 0.637303C11.6796 0.454256 11.3828 0.454232 11.1998 0.637303L5.99999 5.8371L0.80023 0.637303C0.61716 0.454232 0.320349 0.454232 0.137302 0.637303C-0.045744 0.820373 -0.0457674 1.11719 0.137302 1.30023L5.33706 6.5L0.137302 11.6998C-0.0457674 11.8829 -0.0457674 12.1797 0.137302 12.3627C0.228825 12.4543 0.348802 12.5 0.468778 12.5C0.588754 12.5 0.708707 12.4543 0.800254 12.3627L5.99999 7.16296L11.1997 12.3627C11.2913 12.4543 11.4112 12.5 11.5312 12.5C11.6512 12.5 11.7712 12.4543 11.8627 12.3627C12.0458 12.1797 12.0458 11.8828 11.8627 11.6998L6.66294 6.50003Z" fill="#333333"></path>
                    </svg>
                </span>
        </div>
        <ul class="catalog-mob-item">
            <?php foreach ($firstLevel as $firstLevelElement): ?>
                <li class="catalog-mob-list">
                    <div class="catalog d-flex align-items-center justify-content-between w-100">
                        <a href="<?= $firstLevelElement['LINK'];?>"><span><?= $firstLevelElement['TEXT'] ?></span></a>
                        <svg width="12" height="20" viewBox="0 0 12 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M1.92536 20L0.166687 18.225L8.31601 10L0.166687 1.775L1.92536 0L11.8334 10L1.92536 20Z"
                                  fill="#333333"/>
                        </svg>
                    </div>
                    <div class="catalogs-mob">
                        <div class="catalogs-mob-head d-flex justify-content-center">
                                <span class="back-menu-base">
                                    <svg width="12" height="20" viewBox="0 0 12 20" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path d="M10.1911 1.74921e-06L12 1.775L3.61783 10L12 18.225L10.1911 20L-1.03312e-06 10L10.1911 1.74921e-06Z"
                                              fill="#828282"/>
                                    </svg>
                                </span>
                            <h6 class="catalogs-mob-head__title"><?= $firstLevelElement['TEXT']?></h6>
                            <span class="catalog-menu__close">
                                    <svg width="11" height="12" viewBox="0 0 12 13" fill="none"
                                         xmlns="http://www.w3.org/2000/svg">
                                        <path d="M6.66294 6.50003L11.8627 1.30023C12.0458 1.11716 12.0458 0.820349 11.8627 0.637303C11.6796 0.454256 11.3828 0.454232 11.1998 0.637303L5.99999 5.8371L0.80023 0.637303C0.61716 0.454232 0.320349 0.454232 0.137302 0.637303C-0.045744 0.820373 -0.0457674 1.11719 0.137302 1.30023L5.33706 6.5L0.137302 11.6998C-0.0457674 11.8829 -0.0457674 12.1797 0.137302 12.3627C0.228825 12.4543 0.348802 12.5 0.468778 12.5C0.588754 12.5 0.708707 12.4543 0.800254 12.3627L5.99999 7.16296L11.1997 12.3627C11.2913 12.4543 11.4112 12.5 11.5312 12.5C11.6512 12.5 11.7712 12.4543 11.8627 12.3627C12.0458 12.1797 12.0458 11.8828 11.8627 11.6998L6.66294 6.50003Z"
                                              fill="#333333"/>
                                    </svg>
                            </span>
                        </div>
                        <ul class="catalog-mob-item">
                            <?php foreach ($secondLevel[$firstLevelElement['PARAMS']['SECTION_ID']] as $secondLevelElement): ?>
                                <li class="catalog-mob-list">
                                    <div class="catalog d-flex align-items-center justify-content-between w-100">
                                        <a href="<?= $secondLevelElement['LINK'];?>"><span><?= $secondLevelElement['TEXT'] ?></span></a>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>
</div>

<?php endif; ?>