<?if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?if (!empty($arResult)):?>

<?php 
$firstLevel = [];
$secondLevel = [];
foreach($arResult as $arItemKey => $arItem){
    if ($arItem['PARAMS']['IBLOCK_SECTION_ID'] == 16 && $arItem['PARAMS']['DEPTH_LEVEL'] == 2 && $arItem['PARAMS']['COUNT_ELEMENTS'] > 0){
        $firstLevel[$arItemKey] = $arItem;
        $sectionId = $arItem['PARAMS']['SECTION_ID'];
    }
    
    if ($arItem['PARAMS']['DEPTH_LEVEL'] == 3 && $arItem['PARAMS']['COUNT_ELEMENTS'] > 0){
        $secondLevel[$sectionId][$arItemKey] = $arItem;
    }
}
/*
if ( $USER->IsAuthorized() )
{
    if ($USER->GetID() == '1') {
        echo "<pre>";
            print_r($secondLevel);
        echo "</pre>";
    }
}
*/
?>

        <div class="catalogs">
            <div class="container">
                <div class="row">
                    <div class="col-12 position-relative">
                        <div class="catalog-nav">
                            <div class="catalog-nav-left">
                                <ul class="catalog-nav-item">
                                
                                <?php 
                                foreach ($firstLevel as $itemFirst){
                                    ?>
                                        <li class="catalog-nav-base" data-catalog="catalog_<?php echo $itemFirst['PARAMS']['SECTION_ID'];?>">
                                            <a href="<?php echo $itemFirst['LINK'];?>"><?php echo $itemFirst['TEXT'];?></a>
                                        </li>
                                    <?php 
                                }
                                ?>
                                </ul>
                            </div>
                            
                            <!-- ///////////// -->
                            <div class="catalog-nav-right">
                            <?php 
                            
                            foreach ($secondLevel as $secondFirstKey => $secondFirstVal){
                                ?>
                                <div class="catalog-nav-info catalog_<?= $secondFirstKey;?>" style="<?= count($secondFirstVal) > 12 ? 'height: 100%;' : 'height: auto;' ?>">
                                    <?php foreach ($secondFirstVal as $key=>$val): ?>
                                        <a href="<?= $val['LINK'];?>" class="catalog-nav-list__link">
                                            <div class="catalog-nav-list">
                                                <h6 class="catalog-nav-list__title"><?= $val['TEXT'];?></h6>
                                            </div>
                                        </a>
                                    <?php endforeach; ?>
                                </div>
                                <?php 
                            }
                                    ?>
                                    </div>
                            <!-- //////////// -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
<?php 
endif;
?>
