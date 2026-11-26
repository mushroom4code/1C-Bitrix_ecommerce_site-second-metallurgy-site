<?php if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
<?php
$sum = 0;
$quantity = 0;

?>
<?php foreach ($arResult["ITEMS"] as $itemres): ?>
    <?php
    $sum += $itemres["QUANTITY"] * $itemres["PRICE"];
//    $quantity = $quantity + $itemres["QUANTITY"];
    $quantity++;
    ?>
<?php endforeach; ?>

<div class="basket-btn-container">
    <a class="basket-btn" href="/personal/cart/">
        <span class="basket-counter-container">
            <?php if($quantity): ?>
            <span class="basket-counter" id="basket-counter">
                <?= (int) $quantity ?>
            </span>
            <?php endif; ?>
            <svg width="24" height="25" viewBox="0 0 24 25" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                <path d="M7.16663 24.1667C6.52496 24.1667 5.97565 23.9382 5.51871 23.4813C5.06176 23.0243 4.83329 22.475 4.83329 21.8333C4.83329 21.1917 5.06176 20.6424 5.51871 20.1854C5.97565 19.7285 6.52496 19.5 7.16663 19.5C7.80829 19.5 8.3576 19.7285 8.81454 20.1854C9.27149 20.6424 9.49996 21.1917 9.49996 21.8333C9.49996 22.475 9.27149 23.0243 8.81454 23.4813C8.3576 23.9382 7.80829 24.1667 7.16663 24.1667ZM18.8333 24.1667C18.1916 24.1667 17.6423 23.9382 17.1854 23.4813C16.7284 23.0243 16.5 22.475 16.5 21.8333C16.5 21.1917 16.7284 20.6424 17.1854 20.1854C17.6423 19.7285 18.1916 19.5 18.8333 19.5C19.475 19.5 20.0243 19.7285 20.4812 20.1854C20.9382 20.6424 21.1666 21.1917 21.1666 21.8333C21.1666 22.475 20.9382 23.0243 20.4812 23.4813C20.0243 23.9382 19.475 24.1667 18.8333 24.1667ZM6.17496 5.5L8.97496 11.3333H17.1416L20.35 5.5H6.17496ZM5.06663 3.16667H22.275C22.7222 3.16667 23.0625 3.36597 23.2958 3.76458C23.5291 4.16319 23.5388 4.56667 23.325 4.975L19.1833 12.4417C18.9694 12.8306 18.6826 13.1319 18.3229 13.3458C17.9632 13.5597 17.5694 13.6667 17.1416 13.6667H8.44996L7.16663 16H21.1666V18.3333H7.16663C6.29163 18.3333 5.63052 17.9493 5.18329 17.1812C4.73607 16.4132 4.71663 15.65 5.12496 14.8917L6.69996 12.0333L2.49996 3.16667H0.166626V0.833333H3.95829L5.06663 3.16667Z"
                      fill="#333333"/>
            </svg>
        </span>
        <span>Корзина</span>
    </a>
    <?php if ($arResult["ITEMS"]): ?>
    <div class="cart-modal cart-link-counter__modal d-none" data-role="modal"
         id="app-cart-modal" tabindex="0">
        <div id="basket-top-products" class="cart-modal__body">
            <div class="cart-modal__body-tabs">
                <div class="cart-tab-list">
                    <div class="cart-tab-list__header">
                        <span class="cart-tab-list__header-title">Основные товары <?= (int) $quantity ?></span>
                        <span class="cart-tab-list__header-remove-btn" id="basketdelete">Очистить корзину</span>
                    </div>
                    <?php foreach ($arResult['ITEMS'] as $arItem): ?>
                    <div class="cart-product-wrapper">
                        <div class="cart-product">
                            <a href="<?= $arItem['DETAIL_PAGE_URL'] ?>">
                                <div class="cart-product__img-container">
                                    <img class="cart-product__img" src="<?= $arItem['PREVIEW_PICTURE'] ?>">
                                </div>
                            </a>
                            <div class="cart-product__info">
                                <div class="cart-product__main-info">
                                    <a href="<?= $arItem['DETAIL_PAGE_URL'] ?>">
                                        <div class="cart-product__name">
                                            <?= $arItem['NAME']?>
                                            <span class="cart-product__number"><?= (int) $arItem['QUANTITY'] ?> шт.</span>
                                        </div>
                                    </a>
                                    <div class="cart-product__product-delete">
                                        <div class="cart-product__price">
                                            <?= $arItem['PRICE_FORMATED'] ?>
                                        </div>
                                        <button class="cart-product__delete" id="ajaxaction=delete&ajaxdeleteid=<?=$arItem['ID'];?>">
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 width="21" height="20"
                                                 viewBox="0 0 21 20" fill="none">
                                                <path d="M12.1663 3.125C12.5115 3.125 12.7913 2.84518 12.7913 2.5C12.7913 2.15482 12.5115 1.875 12.1663 1.875H8.83301C8.48783 1.875 8.20801 2.15482 8.20801 2.5C8.20801 2.84518 8.48783 3.125 8.83301 3.125L12.1663 3.125Z"
                                                      fill="#AFAFAF"></path>
                                                <path d="M17.7913 5C17.7913 5.34518 17.5115 5.625 17.1663 5.625L3.83301 5.625C3.48783 5.625 3.20801 5.34518 3.20801 5C3.20801 4.65482 3.48783 4.375 3.83301 4.375L17.1663 4.375C17.5115 4.375 17.7913 4.65482 17.7913 5Z"
                                                      fill="#AFAFAF"></path>
                                                <path d="M5.49967 7.70833C5.84485 7.70833 6.12467 7.98816 6.12467 8.33333V15.8333C6.12467 16.4086 6.59104 16.875 7.16634 16.875H13.833C14.4083 16.875 14.8747 16.4086 14.8747 15.8333V8.33333C14.8747 7.98816 15.1545 7.70833 15.4997 7.70833C15.8449 7.70833 16.1247 7.98816 16.1247 8.33333V15.8333C16.1247 17.099 15.0987 18.125 13.833 18.125H7.16634C5.90069 18.125 4.87467 17.099 4.87467 15.8333V8.33333C4.87467 7.98816 5.1545 7.70833 5.49967 7.70833Z"
                                                      fill="#AFAFAF"></path>
                                                <path d="M8.83301 9.375C9.17819 9.375 9.45801 9.65482 9.45801 10V14.1667C9.45801 14.5118 9.17819 14.7917 8.83301 14.7917C8.48783 14.7917 8.20801 14.5118 8.20801 14.1667V10C8.20801 9.65482 8.48783 9.375 8.83301 9.375Z"
                                                      fill="#AFAFAF"></path>
                                                <path d="M12.7913 10C12.7913 9.65482 12.5115 9.375 12.1663 9.375C11.8212 9.375 11.5413 9.65482 11.5413 10V14.1667C11.5413 14.5118 11.8212 14.7917 12.1663 14.7917C12.5115 14.7917 12.7913 14.5118 12.7913 14.1667V10Z"
                                                      fill="#AFAFAF"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                                <div class="cart-product__addition-info">
                                    <div class="cart-additions-wrapper">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="cart-modal__footer">
                <div class="cart-summary">
                    <div class="cart-summary__price">
                        <span>Итого:</span>
                        <div class="cart-summary__value"><?= $sum." &#8381;"?></div>
                    </div>
                </div>
                <div class="cart-modal__footer-buttons">
<!--                    <button class="base-ui-button-second base-ui-button_medium_uIe base-ui-button_white_yBU base-ui-button_ico-none_M-8 cart-modal__footer-buttons_checkout"-->
<!--                            data-loading="false" style="width: auto;">-->
<!--                        <span class="base-ui-button__text_6Sd">Оформить заказ</span>-->
<!--                    </button>-->
                    <a href="/personal/cart"
                       class="base-ui-button base-ui-button_medium_uIe base-ui-button_brand_avQ base-ui-button_ico-none_M-8"
                       data-loading="false" style="width: auto;">
                        <span class="base-ui-button__text_6Sd">В корзину</span>
                        <!--v-if-->
                    </a>
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>
<script>
    var basket_btn_container = $('.basket-btn-container'),
        cart_modal = $('.cart-modal');
    basket_btn_container.on( "mouseenter", function (event) {
        // console.log('mousenter')
        cart_modal.removeClass('d-none');
    });
    basket_btn_container.on("mouseleave", function (event) {
       cart_modal.addClass('d-none');
    });


    function ajaxPostShow(urlres, datares, wherecontent ){
        $.ajax({
            type: "POST",
            url: urlres,
            data: datares,
            dataType: "html",
            success: function(fillter){
                $(wherecontent).html(fillter);
                BX.closeWait();
            }
        });
    }

    function ajaxPostShowProducts(urlres, datares, wherecontent ){
        $(wherecontent).html('<svg class="basket-top-loader" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="xMidYMid" width="150" height="150" style="shape-rendering: auto; display: block; background: transparent;" xmlns:xlink="http://www.w3.org/1999/xlink"><g><circle stroke-dasharray="94.24777960769379 33.41592653589793" r="20" stroke-width="6" stroke="#FF6600" fill="none" cy="50" cx="50">'+
            '<animateTransform keyTimes="0;1" values="0 50 50;360 50 50" dur="1s" repeatCount="indefinite" type="rotate" attributeName="transform"></animateTransform>'+
            '</circle><g></g></g></svg>');
        $.ajax({
            type: "POST",
            url: urlres,
            data: datares,
            dataType: "html",
            success: function(fillter){
                fillter = JSON.parse(fillter);
                console.log(fillter);
                if (fillter['products_quantity'] > 0) {
                    $('#basket-counter').html(fillter['products_quantity']);
                    $(wherecontent).html(fillter['products_html']);
                    $('#basket_top .cart-product__delete').on("click",function(){
                        var deletebasketid = $(this).attr('id');
                        ajaxPostShowProducts("/include/basket_products.php", deletebasketid, "#basket-top-products" );
                        return false;
                    });
                } else {
                    $('#basket-counter').remove();
                    $('#app-cart-modal').remove();
                }
            }
        });
    }
    // $('.input-basket-submit').live("click",function(){
    //     var addbasketid = $(this).attr('id');
    //     ajaxpostshow("/include/ajax/basket.php", addbasketid, ".basket" );
    //     return false;
    // });

    $('#basket_top .cart-product__delete').on("click",function(){
        var deletebasketid = $(this).attr('id');
        ajaxPostShowProducts("/include/basket_products.php", deletebasketid, "#basket-top-products" );
        return false;
    });
    $('#basket_top .cart-tab-list__header-remove-btn').on("click", function() {
        BX.showWait();

        var deletebasket = $(this).attr('id');
        ajaxPostShow("/include/basket.php", deletebasket, "#basket_top");
    });
    /* Inquiry ajax at change of quantity of the goods */
    // $(".basket  .basket-count-update").live("change", function(){
    //     var countbasketid = $(this).attr('id');
    //     var countbasketcount = $(this).val();
    //     var ajaxcount = countbasketid + '&ajaxbasketcount=' + countbasketcount;
    //     ajaxpostshow("/include/ajax/basket.php", ajaxcount, ".basket" );
    //     return false;
    // });
</script>