<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

/**
 * @var array $arParams
 */
?>
<script id="basket-total-template" type="text/html">
	<div class="basket-checkout-container" data-entity="basket-checkout-aligner">
		<?
		if ($arParams['HIDE_COUPON'] !== 'Y')
		{
			?>
			<div class="basket-coupon-section">
				<div class="basket-coupon-block-field">
					<div class="basket-coupon-block-field-description">
						<?=Loc::getMessage('SBB_COUPON_ENTER')?>:
					</div>
					<div class="form">
						<div class="form-group" style="position: relative;">
							<input type="text" class="form-control" id="" placeholder="" data-entity="basket-coupon-input">
							<span class=" basket-coupon-block-coupon-btn"></span>
						</div>
					</div>

				</div>
			</div>
			<?
		}
		?>
		<div class="basket-checkout-section">
			<div class="basket-checkout-section-inner">
				<div class="basket-checkout-block basket-checkout-block-total">
					<div class="basket-checkout-block-total-inner">
						<div class="basket-checkout-block-total-title"><?=Loc::getMessage('SBB_TOTAL')?>:</div>
						<div class="basket-checkout-block-total-description">
							{{#WEIGHT_FORMATED}}
								<?=Loc::getMessage('SBB_WEIGHT')?>: {{{WEIGHT_FORMATED}}}
								{{#SHOW_VAT}}<br>{{/SHOW_VAT}}
							{{/WEIGHT_FORMATED}}
							{{#SHOW_VAT}}
								<?=Loc::getMessage('SBB_VAT')?>: {{{VAT_SUM_FORMATED}}}
							{{/SHOW_VAT}}
						</div>
					</div>
				</div>

				<div class="basket-checkout-block basket-checkout-block-total-price">
					<div class="basket-checkout-block-total-price-inner">
						{{#DISCOUNT_PRICE_FORMATED}}
							<div class="basket-coupon-block-total-price-old">
								{{{PRICE_WITHOUT_DISCOUNT_FORMATED}}}
							</div>
						{{/DISCOUNT_PRICE_FORMATED}}

						<div class="basket-coupon-block-total-price-current" data-entity="basket-total-price">
							{{{PRICE_FORMATED}}}
						</div>

						{{#DISCOUNT_PRICE_FORMATED}}
							<div class="basket-coupon-block-total-price-difference">
								<?=Loc::getMessage('SBB_BASKET_ITEM_ECONOMY')?>
								<span style="white-space: nowrap;">{{{DISCOUNT_PRICE_FORMATED}}}</span>
							</div>
						{{/DISCOUNT_PRICE_FORMATED}}
					</div>
				</div>

                <div class="basket-checkout-block basket-checkout-block-btn">
                    <a href="<?= $USER->IsAuthorized() ? '/include/one_click_order.php' : '#one-click-user-data' ?>" class="btn btn-lg base-ui-button one-click-button basket-btn-checkout{{#DISABLE_CHECKOUT}} disabled{{/DISABLE_CHECKOUT}}">
<!--                        href="/include/one_click_order.php"-->
                        Оформить заказ в 1 клик
                    </a>
                </div>

				<div class="basket-checkout-block basket-checkout-block-btn">
					<button class="btn btn-lg base-ui-button basket-btn-checkout{{#DISABLE_CHECKOUT}} disabled{{/DISABLE_CHECKOUT}}"
						data-entity="basket-checkout-button">
						<?=Loc::getMessage('SBB_ORDER')?>
					</button>
				</div>
			</div>
		</div>

		<?
		if ($arParams['HIDE_COUPON'] !== 'Y')
		{
		?>
			<div class="basket-coupon-alert-section">
				<div class="basket-coupon-alert-inner">
					{{#COUPON_LIST}}
					<div class="basket-coupon-alert text-{{CLASS}}">
						<span class="basket-coupon-text">
							<strong>{{COUPON}}</strong> - <?=Loc::getMessage('SBB_COUPON')?> {{JS_CHECK_CODE}}
							{{#DISCOUNT_NAME}}({{DISCOUNT_NAME}}){{/DISCOUNT_NAME}}
						</span>
						<span class="close-link" data-entity="basket-coupon-delete" data-coupon="{{COUPON}}">
							<?=Loc::getMessage('SBB_DELETE')?>
						</span>
					</div>
					{{/COUPON_LIST}}
				</div>
			</div>
			<?
		}
		?>
	</div>
</script>
<?php if (!$USER->IsAuthorized()): ?>
<div id="one-click-user-data" class="white-popup mfp-hide">
    <div class="bx-system-auth-form">
        <form name="one-click-user-data" class="slam-easyform form" method="post" target="_top" action="/include/one_click_order.php">
            <div class="row">
                <div class="col-12 col-sm-12 col-md-12 col-lg-12 popup-title mb-3 text-center">Данные пользователя</div>
                <div class="col-xs-12">
                    <div class="form-group">
                        <label class="control-label" for="USER_NAME">ФИО:</label><br>
                        <input required class="form-control" type="text" id="USER_NAME" name="USER_NAME" maxlength="50" value="" size="17">
                    </div>
                </div>
                <div class="col-xs-12">
                    <div class="form-group">
                        <label class="control-label" for="USER_EMAIL">E-mail:</label><br>
                        <input required class="form-control" type="text" id="USER_EMAIL" name="USER_EMAIL" maxlength="255" size="17">
                    </div>
                </div>
                <div class="col-xs-12">
                    <div class="form-group">
                        <label class="control-label" for="USER_PHONE">Телефон:</label><br>
                        <input required class="form-control" type="tel" id="USER_PHONE" name="USER_PHONE" maxlength="255" size="17">
                    </div>
                </div>
                <div class="col-xs-12">
                    <div class="btn-fix-group">
                        <button type="submit" name="Send" class="btn-fix btn-orange submit-button" data-default="Отправить">Отправить</button>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <button title="Close (Esc)" type="button" class="mfp-close">×</button></div>
<script>
    document.addEventListener('DOMContentLoaded', function (event) {
            IMask(
                document.getElementById('USER_PHONE'),
                {
                    mask: '+{7}(000)000-00-00'
                }
            );
            IMask(
                document.getElementById('USER_EMAIL'),
                {
                    mask: /^\S*@?\S*$/
                }
            )
        }
    );
    $(function() {
        $('.one-click-button').magnificPopup({
            type: 'inline',
            midClick: true
        });
    });
</script>
<?php endif; ?>