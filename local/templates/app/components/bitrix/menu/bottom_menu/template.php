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

<?
$i = 0;
foreach($arResult as $itemIdex => $arItem){
	$i++;
	if ($i == 1) {
	    ?><ul class="footer-nav"><?php 
	}?>
		<li>
			<a href="<?=htmlspecialcharsbx($arItem["LINK"])?>"><?=htmlspecialcharsbx($arItem["TEXT"], ENT_COMPAT, false)?></a>
		</li>
	<?
	 if ($i % 3 == 0) {
	    ?></ul><ul class="footer-nav"><?php
	    $i=0;
	}
}?>
