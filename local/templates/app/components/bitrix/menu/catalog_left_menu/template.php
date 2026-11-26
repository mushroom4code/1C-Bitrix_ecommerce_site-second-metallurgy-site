<?
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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

if (empty($arResult))
	return;
?>
<ul class="categories-item-list">
<?

foreach($arResult as $itemIdex => $arItem){
    if ($arItem['PARAMS']['IBLOCK_SECTION_ID'] == 16 && $arItem['PARAMS']['COUNT_ELEMENTS'] > 0){
    ?>
		<li>
			<a href="<?=htmlspecialcharsbx($arItem["LINK"])?>"><?=htmlspecialcharsbx($arItem["TEXT"], ENT_COMPAT, false)?></a>
		</li>
	<?
    }
}?>
</ul>
