<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<?
if (!empty($arResult["CATEGORIES"]) && $arResult['CATEGORIES_ITEMS_EXISTS']):?>
    <div class="title-search-result-block">

        <? foreach ($arResult["CATEGORIES"] as $category_id => $arCategory): ?>
            <? foreach ($arCategory["ITEMS"] as $i => $arItem): ?>
                <? if ($category_id === "all"): ?>
                    <div class="title-search-result-item all_result">
                        <div class="element-block">
                            <span class="all_result_title">
                                <a href="<? echo $arItem["URL"] ?>"><? echo $arItem["NAME"] ?></a>
                            </span>
                        </div>
                    </div>
                <? elseif (isset($arItem["ICON"])): ?>
                    <?php
                    $grab = GetIBlockElement($arItem["ITEM_ID"]);
                    $image_prw = CFile::GetPath($grab["PREVIEW_PICTURE"]);
                    ?>
                    <div class="title-search-result-item">
                        <div class="image-block">
                            <div class="image" style="background-image: url('<?= $image_prw ?>')"></div>
                        </div>
                        <div class="element-block">
                            <a href="<? echo $arItem["URL"] ?>"><?php echo str_replace(array('<b>', '</b>'), "", $arItem['NAME']) ?></a>
                            <i id="search_result29276_detail_opener" class="fa fa-angle-right" aria-hidden="true"
                               tabindex="0"></i>
                        </div>
                    </div>
                <? else: ?>
                    <div class="title-search-result-item">
                        <a href="<? echo $arItem["URL"] ?>"><? echo $arItem["NAME"] ?></a>
                    </div>
                <? endif; ?>

            <? endforeach; ?>
        <? endforeach; ?>
    </div>

    <!--	<table class="title-search-result">-->
    <!--		--><?//foreach($arResult["CATEGORIES"] as $category_id => $arCategory):
    ?>
    <!--			<tr>-->
    <!--				<th class="title-search-separator">&nbsp;</th>-->
    <!--				<td class="title-search-separator">&nbsp;</td>-->
    <!--			</tr>-->
    <!--			--><?//foreach($arCategory["ITEMS"] as $i => $arItem):
    ?>
    <!--			<tr>-->
    <!--				--><?//if($i == 0):
    ?>
    <!--					<th>&nbsp;--><?//echo $arCategory["TITLE"]
    ?><!--</th>-->
    <!--				--><?//else:
    ?>
    <!--					<th>&nbsp;</th>-->
    <!--				--><?//endif
    ?>
    <!---->
    <!--				--><?//if($category_id === "all"):
    ?>
    <!--					<td class="title-search-all"><a href="--><?//echo $arItem["URL"]
    ?><!--">--><?//echo $arItem["NAME"]
    ?><!--</a></td>-->
    <!--				--><?//elseif(isset($arItem["ICON"])):
    ?>
    <!--					<td class="title-search-item"><a href="--><?//echo $arItem["URL"]
    ?><!--"><img src="--><?//echo $arItem["ICON"]
    ?><!--">--><?//echo $arItem["NAME"]
    ?><!--</a></td>-->
    <!--				--><?//else:
    ?>
    <!--					<td class="title-search-more"><a href="--><?//echo $arItem["URL"]
    ?><!--">--><?//echo $arItem["NAME"]
    ?><!--</a></td>-->
    <!--				--><?//endif;
    ?>
    <!--			</tr>-->
    <!--			--><?//endforeach;
    ?>
    <!--		--><?//endforeach;
    ?>
    <!--		<tr>-->
    <!--			<th class="title-search-separator">&nbsp;</th>-->
    <!--			<td class="title-search-separator">&nbsp;</td>-->
    <!--		</tr>-->
    <!--	</table>-->
    <div class="title-search-fader"></div>
<?endif;
?>