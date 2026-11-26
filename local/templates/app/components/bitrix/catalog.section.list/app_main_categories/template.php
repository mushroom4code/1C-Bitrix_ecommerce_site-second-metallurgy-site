<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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

$arViewModeList = $arResult['VIEW_MODE_LIST'];

$arViewStyles = array(
	'LIST' => array(
		'CONT' => 'bx_sitemap',
		'TITLE' => 'bx_sitemap_title',
		'LIST' => 'catalog-section-list-list',
	),
	'LINE' => array(
		'TITLE' => 'catalog-section-list-item-title',
		'LIST' =>  'catalog-section-list-line-list mb-4',
		'EMPTY_IMG' => $this->GetFolder().'/images/line-empty.png'
	),
	'TEXT' => array(
		'TITLE' => 'catalog-section-list-item-title',
		'LIST' =>  'catalog-section-list-text-list row mb-4'
	),
	'TILE' => array(
		'TITLE' => 'catalog-section-list-item-title',
		'LIST' =>  'catalog-section-list-tile-list row mb-4',
		'EMPTY_IMG' => $this->GetFolder().'/images/tile-empty.png'
	)
);
$arCurView = $arViewStyles[$arParams['VIEW_MODE']];

switch ($arParams['LIST_COLUMNS_COUNT'])
{
	case "1":
		$listColumsClass = "col-12";
		break;
	case "2":
		$listColumsClass = "col-6";
		break;
	case "3":
		$listColumsClass = "col-sm-4 col-6";
		break;
	case "4":
		$listColumsClass = "col-md-3 col-sm-4 col-6";
		break;
	case "6":
		$listColumsClass = "col-lg-2 col-md-3 col-sm-4 col-6";
		break;
	case "12":
		$listColumsClass = "col-lg-1 col-md-3 col-sm-4 col-6";
		break;
}

$strSectionEdit = CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "SECTION_EDIT");
$strSectionDelete = CIBlock::GetArrayByID($arParams["IBLOCK_ID"], "SECTION_DELETE");
$arSectionDeleteParams = array("CONFIRM" => GetMessage('CT_BCSL_ELEMENT_DELETE_CONFIRM'));

?>

<div class="categories">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="title__text">Категории товаров</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-12 d-flex flex-wrap categories-box">
                <?php
                use \Bitrix\Conversion\Internals\MobileDetect;

                $detect = new MobileDetect;
                $is_mobile = $detect->isMobile();

                $section_counter = 1;?>
                <?php foreach ($arResult['SECTIONS'] as $sectionGroupKey => $sectionGroup) {
                        foreach ($sectionGroup as &$arSection)
                        {
                            $activeElements = CIBlockSection::GetSectionElementsCount($arSection["ID"], Array("CNT_ACTIVE"=>"Y"));
                            if ($activeElements > 0){
                                $this->AddEditAction($arSection['ID'], $arSection['EDIT_LINK'], $strSectionEdit);
                                $this->AddDeleteAction($arSection['ID'], $arSection['DELETE_LINK'], $strSectionDelete, $arSectionDeleteParams);

                                if (false === $arSection['PICTURE'])
                                    $arSection['PICTURE'] = array(
                                        'SRC' => $arCurView['EMPTY_IMG'],
                                        'ALT' => (
                                        '' != $arSection["IPROPERTY_VALUES"]["SECTION_PICTURE_FILE_ALT"]
                                            ? $arSection["IPROPERTY_VALUES"]["SECTION_PICTURE_FILE_ALT"]
                                            : $arSection["NAME"]
                                        ),
                                        'TITLE' => (
                                        '' != $arSection["IPROPERTY_VALUES"]["SECTION_PICTURE_FILE_TITLE"]
                                            ? $arSection["IPROPERTY_VALUES"]["SECTION_PICTURE_FILE_TITLE"]
                                            : $arSection["NAME"]
                                        )
                                    );

                                if (!isset($arSection['ELEMENT_CNT'])):
                                    $countElementsInSection = (new CIBlockSection)->GetSectionElementsCount(
                                        $arSection['ID'],
                                        ['CNT_ACTIVE' => 'Y']
                                    );
                                else:
                                    $countElementsInSection = $arSection['ELEMENT_CNT'];
                                endif;

                                $comm = array(
                                    0 => "товар", // 1 товар
                                    1 => "товара", // 4 товара
                                    2 => "товаров" // 5 товаров
                                );

                                $count_items = num_decline($countElementsInSection, $comm);

                                ?>

                                <div class="categories-card d-flex justify-content-between flex-column position-relative <?= !$is_mobile ? (($section_counter > 10) ? 'd-none' : '') : (($section_counter > 6) ? 'd-none' : '')  ?>"
                                     id="<?= $this->GetEditAreaId($arSection['ID']); ?>">
                                    <a href="<?= $arSection['SECTION_PAGE_URL']; ?>" class="stretched-link"></a>
                                    <div class="">
                                        <img src="<?= $arSection['PICTURE']['SRC'] ?>" alt="<?= $arSection['PICTURE']['ALT'] ?>" title="<?= $arSection['PICTURE']['TITLE'] ?>" class="categories-card__img">
                                        <p class="categories-card__text"><?= $arSection['NAME']; ?></p>
                                    </div>
                                    <span class="categories-card__info"><span><?= $countElementsInSection; ?></span> <?= $count_items;?></span>
                                </div>

                                <?php
                                $section_counter++;
                            }
                        }
                }

					unset($arSection);
					?>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <button class="categories-showMore <?= !$is_mobile ? (($section_counter > 10) ? '' : 'd-none') : (($section_counter > 6) ? '' : 'd-none') ?>">Показать больше</button>
            </div>
        </div>
    </div>
</div>

<script>
    $('.categories-showMore').click(function (event) {
        $('.categories .categories-card.d-none').each(function (index) {
            if (index < <?= !$is_mobile ? 10 : 6 ?>) {
                $(this).removeClass('d-none');
            }
        });
        if (!$('.categories .categories-card.d-none').length) {
            $('.categories-showMore').addClass('d-none');
        }
    });
</script>