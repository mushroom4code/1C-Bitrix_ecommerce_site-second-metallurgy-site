<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

/** @var array $arParams */
/** @var array $arResult */
/** @var CBitrixComponentTemplate $this */

$this->setFrameMode(true);

if(!$arResult["NavShowAlways"])
{
	if ($arResult["NavRecordCount"] == 0 || ($arResult["NavPageCount"] == 1 && $arResult["NavShowAll"] == false))
		return;
}

$strNavQueryString = ($arResult["NavQueryString"] != "" ? $arResult["NavQueryString"]."&amp;" : "");
$strNavQueryStringFull = ($arResult["NavQueryString"] != "" ? "?".$arResult["NavQueryString"] : "");

$colorSchemes = array(
	"green" => "bx-green",
	"yellow" => "bx-yellow",
	"red" => "bx-red",
	"blue" => "bx-blue",
);
$colorScheme = $colorSchemes[$arParams["TEMPLATE_THEME"] ?? ''] ?? '';
?>

<div class="row">
    <div class="col-12">
        <ul class="pagination">
<?if($arResult["bDescPageNumbering"] === true):?>

	<?if ($arResult["NavPageNomer"] < $arResult["NavPageCount"]):?>
		<?if($arResult["bSavePage"]):?>
			<li class="prev-btn">
                <a href="<?=$arResult["sUrlPath"]?>?<?=$strNavQueryString?>PAGEN_<?=$arResult["NavNum"]?>=<?=($arResult["NavPageNomer"]+1)?>">
                    <svg width="10" height="18" viewBox="0 0 10 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.49257 17.3333L10 15.8541L3.01486 8.99996L10 2.14579L8.49257 0.666626L-1.90735e-06 8.99996L8.49257 17.3333Z"
                              fill="#333333"/>
                    </svg>
                </a>
            </li>
			<li class=""><a href="<?=$arResult["sUrlPath"]?>?<?=$strNavQueryString?>PAGEN_<?=$arResult["NavNum"]?>=<?=($arResult["NavPageNomer"]+1)?>"><span>1</span></a></li>
		<?else:?>
			<?if (($arResult["NavPageNomer"]+1) == $arResult["NavPageCount"]):?>
				<li class="prev-btn">
                    <a href="<?=$arResult["sUrlPath"]?><?=$strNavQueryStringFull?>">
                        <svg width="10" height="18" viewBox="0 0 10 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8.49257 17.3333L10 15.8541L3.01486 8.99996L10 2.14579L8.49257 0.666626L-1.90735e-06 8.99996L8.49257 17.3333Z"
                                  fill="#333333"/>
                        </svg>
                    </a>
                </li>
			<?else:?>
				<li class="prev-btn">
                    <a href="<?=$arResult["sUrlPath"]?>?<?=$strNavQueryString?>PAGEN_<?=$arResult["NavNum"]?>=<?=($arResult["NavPageNomer"]+1)?>">
                        <svg width="10" height="18" viewBox="0 0 10 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8.49257 17.3333L10 15.8541L3.01486 8.99996L10 2.14579L8.49257 0.666626L-1.90735e-06 8.99996L8.49257 17.3333Z"
                                  fill="#333333"/>
                        </svg>
                    </a>
                </li>
			<?endif?>
			<li class=""><a href="<?=$arResult["sUrlPath"]?><?=$strNavQueryStringFull?>"><span>1</span></a></li>
		<?endif?>
	<?else:?>
			<li class="prev-btn">
                <a href="#top">
                    <svg width="10" height="18" viewBox="0 0 10 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.49257 17.3333L10 15.8541L3.01486 8.99996L10 2.14579L8.49257 0.666626L-1.90735e-06 8.99996L8.49257 17.3333Z"
                              fill="#333333"/>
                    </svg>
                </a>
            </li>
			<li>
                <a class="active" href="#top"><span>1</span></a>
            </li>
	<?endif?>

	<?
	$arResult["nStartPage"]--;
	while($arResult["nStartPage"] >= $arResult["nEndPage"]+1):
	?>
		<?$NavRecordGroupPrint = $arResult["NavPageCount"] - $arResult["nStartPage"] + 1;?>

		<?if ($arResult["nStartPage"] == $arResult["NavPageNomer"]):?>
        <li><a class="active" href="#top"><span><?=$NavRecordGroupPrint?></span></a></li>
		<?else:?>
			<li class=""><a href="<?=$arResult["sUrlPath"]?>?<?=$strNavQueryString?>PAGEN_<?=$arResult["NavNum"]?>=<?=$arResult["nStartPage"]?>"><span><?=$NavRecordGroupPrint?></span></a></li>
		<?endif?>

		<?$arResult["nStartPage"]--?>
	<?endwhile?>

	<?if ($arResult["NavPageNomer"] > 1):?>
		<?if($arResult["NavPageCount"] > 1):?>
			<li class=""><a href="<?=$arResult["sUrlPath"]?>?<?=$strNavQueryString?>PAGEN_<?=$arResult["NavNum"]?>=1"><span><?=$arResult["NavPageCount"]?></span></a></li>
		<?endif?>
			<li class="next-btn">
                <a href="<?=$arResult["sUrlPath"]?>?<?=$strNavQueryString?>PAGEN_<?=$arResult["NavNum"]?>=<?=($arResult["NavPageNomer"]-1)?>">
                    <svg width="11" height="18" viewBox="0 0 11 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.68742 17.3333L0.208252 15.8541L7.06242 8.99996L0.208252 2.14579L1.68742 0.666626L10.0208 8.99996L1.68742 17.3333Z"
                              fill="#333333"/>
                    </svg>
                </a>
            </li>
	<?else:?>
		<?if($arResult["NavPageCount"] > 1):?>
			<li><a class="active" href="#top"><span><?=$arResult["NavPageCount"]?></span></a></li>
		<?endif?>
			<li class="next-btn">
                <a href="#top">
                    <svg width="11" height="18" viewBox="0 0 11 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.68742 17.3333L0.208252 15.8541L7.06242 8.99996L0.208252 2.14579L1.68742 0.666626L10.0208 8.99996L1.68742 17.3333Z"
                              fill="#333333"/>
                    </svg>
                </a>
            </li>
	<?endif?>

<?else:?>

	<?if ($arResult["NavPageNomer"] > 1):?>
		<?if($arResult["bSavePage"]):?>
			<li class="prev-btn">
                <a href="<?=$arResult["sUrlPath"]?>?<?=$strNavQueryString?>PAGEN_<?=$arResult["NavNum"]?>=<?=($arResult["NavPageNomer"]-1)?>">
                    <svg width="10" height="18" viewBox="0 0 10 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.49257 17.3333L10 15.8541L3.01486 8.99996L10 2.14579L8.49257 0.666626L-1.90735e-06 8.99996L8.49257 17.3333Z"
                              fill="#333333"/>
                    </svg>
                </a>
            </li>
			<li class=""><a href="<?=$arResult["sUrlPath"]?>?<?=$strNavQueryString?>PAGEN_<?=$arResult["NavNum"]?>=1"><span>1</span></a></li>
		<?else:?>
			<?if ($arResult["NavPageNomer"] > 2):?>
				<li class="prev-btn">
                    <a href="<?=$arResult["sUrlPath"]?>?<?=$strNavQueryString?>PAGEN_<?=$arResult["NavNum"]?>=<?=($arResult["NavPageNomer"]-1)?>">
                        <svg width="10" height="18" viewBox="0 0 10 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8.49257 17.3333L10 15.8541L3.01486 8.99996L10 2.14579L8.49257 0.666626L-1.90735e-06 8.99996L8.49257 17.3333Z"
                                  fill="#333333"/>
                        </svg>
                    </a>
                </li>
			<?else:?>
				<li class="prev-btn">
                    <a href="<?=$arResult["sUrlPath"]?><?=$strNavQueryStringFull?>">
                        <svg width="10" height="18" viewBox="0 0 10 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M8.49257 17.3333L10 15.8541L3.01486 8.99996L10 2.14579L8.49257 0.666626L-1.90735e-06 8.99996L8.49257 17.3333Z"
                                  fill="#333333"/>
                        </svg>
                    </a>
                </li>
			<?endif?>
			<li class=""><a href="<?=$arResult["sUrlPath"]?><?=$strNavQueryStringFull?>"><span>1</span></a></li>
		<?endif?>
	<?else:?>
			<li class="prev-btn">
                <a href="#top">
                    <svg width="10" height="18" viewBox="0 0 10 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M8.49257 17.3333L10 15.8541L3.01486 8.99996L10 2.14579L8.49257 0.666626L-1.90735e-06 8.99996L8.49257 17.3333Z"
                              fill="#333333"/>
                    </svg>
                </a>
            </li>
            <li><a class="active" href="#top"><span>1</span></a></li>
	<?endif?>

	<?
	$arResult["nStartPage"]++;
	while($arResult["nStartPage"] <= $arResult["nEndPage"]-1):
	?>
		<?if ($arResult["nStartPage"] == $arResult["NavPageNomer"]):?>
        <li><a class="active" href="#top"><span><?=$arResult["nStartPage"]?></span></a></li>
		<?else:?>
			<li class=""><a href="<?=$arResult["sUrlPath"]?>?<?=$strNavQueryString?>PAGEN_<?=$arResult["NavNum"]?>=<?=$arResult["nStartPage"]?>"><span><?=$arResult["nStartPage"]?></span></a></li>
		<?endif?>
		<?$arResult["nStartPage"]++?>
	<?endwhile?>

	<?if($arResult["NavPageNomer"] < $arResult["NavPageCount"]):?>
		<?if($arResult["NavPageCount"] > 1):?>
			<li class=""><a href="<?=$arResult["sUrlPath"]?>?<?=$strNavQueryString?>PAGEN_<?=$arResult["NavNum"]?>=<?=$arResult["NavPageCount"]?>"><span><?=$arResult["NavPageCount"]?></span></a></li>
		<?endif?>
			<li class="next-btn">
                <a href="<?=$arResult["sUrlPath"]?>?<?=$strNavQueryString?>PAGEN_<?=$arResult["NavNum"]?>=<?=($arResult["NavPageNomer"]+1)?>">
                    <svg width="11" height="18" viewBox="0 0 11 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.68742 17.3333L0.208252 15.8541L7.06242 8.99996L0.208252 2.14579L1.68742 0.666626L10.0208 8.99996L1.68742 17.3333Z"
                              fill="#333333"/>
                    </svg>
                </a>
            </li>
	<?else:?>
		<?if($arResult["NavPageCount"] > 1):?>
            <li><a class="active" href="#top"><span><?=$arResult["NavPageCount"]?></span></a></li>
		<?endif?>
			<li class="next-btn">
                <a href="#top">
                    <svg width="11" height="18" viewBox="0 0 11 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M1.68742 17.3333L0.208252 15.8541L7.06242 8.99996L0.208252 2.14579L1.68742 0.666626L10.0208 8.99996L1.68742 17.3333Z"
                              fill="#333333"/>
                    </svg>
                </a>
            </li>
	<?endif?>
<?endif?>

<?if ($arResult["bShowAll"]):?>
	<?if ($arResult["NavShowAll"]):?>
			<li class="bx-pag-all"><a href="<?=$arResult["sUrlPath"]?>?<?=$strNavQueryString?>SHOWALL_<?=$arResult["NavNum"]?>=0" rel="nofollow"><span><?echo GetMessage("round_nav_pages")?></span></a></li>
	<?else:?>
			<li class="bx-pag-all"><a href="<?=$arResult["sUrlPath"]?>?<?=$strNavQueryString?>SHOWALL_<?=$arResult["NavNum"]?>=1" rel="nofollow"><span><?echo GetMessage("round_nav_all")?></span></a></li>
	<?endif?>
<?endif?>
        </ul>
    </div>
</div>
