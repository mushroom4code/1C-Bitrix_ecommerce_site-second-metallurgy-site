<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die(); ?>
</div>
<?php
if (CSite::InDir('/catalog/')) {
    ?>
    </div>
    <?php
}
?>
</main>

<footer class="footer">
    <div class="container">
        <div class="row">
            <div class="col-12 col-xl-2 col-lg-2 col-md-2">
                <div class="footer-item">
                    <a href="/" class="footer-logo">
                        <img src="<?= SITE_TEMPLATE_PATH ?>/images/logo.png" alt="">
                        <span>
                            <? $APPLICATION->IncludeFile(
                                SITE_DIR . "include/footer-left.php",
                                array(),
                                array("MODE" => "html")
                            ); ?>
                        </span>
                    </a>
                </div>
            </div>
            <div class="col-12 col-xl-3 col-lg-3 col-md-3 offset-xl-1 offset-lg-1 offset-md-1">
                <div class="footer-item">
                    <h6 class="footer-item__title">Информация</h6>
                    <div class="d-flex justify-content-between flex-column flex-md-row">

                        <? $APPLICATION->IncludeComponent(
                            "bitrix:menu",
                            "bottom_menu",
                            array(
                                "ROOT_MENU_TYPE" => "bottom",
                                "MAX_LEVEL" => "1",
                                "MENU_CACHE_TYPE" => "A",
                                "CACHE_SELECTED_ITEMS" => "N",
                                "MENU_CACHE_TIME" => "36000000",
                                "MENU_CACHE_USE_GROUPS" => "Y",
                                "MENU_CACHE_GET_VARS" => array(),
                            ),
                            false
                        ); ?>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-2 col-lg-2 col-md-2 offset-xl-1 offset-lg-1 offset-md-1">
                <div class="footer-item">
                    <h6 class="footer-item__title">Контакты</h6>
                    <div class="footer-contact align-items-center align-items-sm-start d-flex flex-sm-column">
                        <div class="contacts-item">
                            <a href="tel:<<Заменено для анонимности>>">
                                <i class="fas fa-phone-alt"></i>
                                <span><<Заменено для анонимности>></span>
                            </a>
                            <a href="mailto:info@<<Заменено для анонимности>>.org">
                                <i class="fas fa-envelope"></i>
                                <span>info@<<Заменено для анонимности>>.org</span>
                            </a>
                        </div>
                        <div class="social d-none">
                            <a href="#"></a>
                            <a href="#"></a>
                            <a href="#"></a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-xl-2 col-lg-2 col-md-2 offset-xl-1 offset-lg-1 offset-md-1">
                <div class="footer-item">
                    <h6 class="footer-item__title"><<Заменено для анонимности>></h6>
                    <p class="footer__text"><?php echo date("Y"); ?> ©
                        <?
                        $APPLICATION->IncludeFile(
                            SITE_DIR . "include/footer-right.php",
                            array(),
                            array("MODE" => "html")
                        );
                        ?>
                    </p>
                </div>
            </div>
        </div>
    </div>
    </div>
</footer>

<div id="callback-popup" class="white-popup mfp-hide">

    <? $APPLICATION->IncludeComponent(
	"slam:easyform", 
	"<<Заменено для анонимности>>", 
	array(
		"COMPONENT_TEMPLATE" => "<<Заменено для анонимности>>",
		"FORM_ID" => "FORM1",
		"FORM_NAME" => "Обратный звонок",
		"WIDTH_FORM" => "450px",
		"DISPLAY_FIELDS" => array(
			0 => "TITLE",
			1 => "PHONE",
			2 => "CUR_URL",
			3 => "",
		),
		"REQUIRED_FIELDS" => array(
			0 => "TITLE",
			1 => "PHONE",
		),
		"FIELDS_ORDER" => "TITLE,PHONE,CUR_URL",
		"FORM_AUTOCOMPLETE" => "Y",
		"HIDE_FIELD_NAME" => "N",
		"HIDE_ASTERISK" => "N",
		"FORM_SUBMIT_VALUE" => "Отправить",
		"SEND_AJAX" => "Y",
		"SHOW_MODAL" => "N",
		"_CALLBACKS" => "",
		"TITLE_SHOW_MODAL" => "Спасибо!",
		"OK_TEXT" => "Ваше сообщение отправлено. Мы свяжемся с вами в течение ближайшего рабочего часа",
		"ERROR_TEXT" => "Произошла ошибка. Сообщение не отправлено.",
		"ENABLE_SEND_MAIL" => "Y",
		"CREATE_SEND_MAIL" => "",
		"EVENT_MESSAGE_ID" => array(
		),
		"EMAIL_TO" => "info@<<Заменено для анонимности>>.org",
		"EMAIL_BCC" => "<<Заменено для анонимности>>",
		"MAIL_SUBJECT_ADMIN" => "#SITE_NAME#: Сообщение из формы Обратный звонок",
		"EMAIL_FILE" => "N",
		"EMAIL_SEND_FROM" => "N",
		"CREATE_SEND_MAIL_SENDER" => "",
		"EVENT_MESSAGE_ID_SENDER" => array(
			0 => "121",
		),
		"EMAIL_BCC_SENDER" => "<<Заменено для анонимности>>",
		"MAIL_SUBJECT_SENDER" => "#SITE_NAME#: Сообщение из формы обратной связи",
		"USE_IBLOCK_WRITE" => "Y",
		"CATEGORY_TITLE_TITLE" => "Ваше имя",
		"CATEGORY_TITLE_TYPE" => "text",
		"CATEGORY_TITLE_PLACEHOLDER" => "",
		"CATEGORY_TITLE_VALUE" => "",
		"CATEGORY_TITLE_VALIDATION_MESSAGE" => "Обязательное поле",
		"CATEGORY_TITLE_VALIDATION_ADDITIONALLY_MESSAGE" => "maxlength=\"400\"",
		"CATEGORY_EMAIL_TITLE" => "Ваш E-mail",
		"CATEGORY_EMAIL_TYPE" => "email",
		"CATEGORY_EMAIL_PLACEHOLDER" => "example@example.com",
		"CATEGORY_EMAIL_VALUE" => "",
		"CATEGORY_EMAIL_VALIDATION_MESSAGE" => "Обязательное поле",
		"CATEGORY_EMAIL_VALIDATION_ADDITIONALLY_MESSAGE" => "data-bv-emailaddress-message=\"E-mail введен некорректно\"",
		"CATEGORY_PHONE_TITLE" => "Мобильный телефон",
		"CATEGORY_PHONE_TYPE" => "tel",
		"CATEGORY_PHONE_PLACEHOLDER" => "+7(999)999-99-99",
		"CATEGORY_PHONE_VALUE" => "",
		"CATEGORY_PHONE_VALIDATION_MESSAGE" => "Обязательное поле",
		"CATEGORY_PHONE_VALIDATION_ADDITIONALLY_MESSAGE" => "",
		"CATEGORY_PHONE_INPUTMASK" => "Y",
		"CATEGORY_PHONE_INPUTMASK_TEMP" => "+7 (999) 999-9999",
		"CATEGORY_MESSAGE_TITLE" => "Сообщение",
		"CATEGORY_MESSAGE_TYPE" => "textarea",
		"CATEGORY_MESSAGE_PLACEHOLDER" => "",
		"CATEGORY_MESSAGE_VALUE" => "",
		"CATEGORY_MESSAGE_VALIDATION_ADDITIONALLY_MESSAGE" => "",
		"USE_CAPTCHA" => "N",
		"USE_MODULE_VARNING" => "N",
		"USE_FORMVALIDATION_JS" => "Y",
		"HIDE_FORMVALIDATION_TEXT" => "N",
		"INCLUDE_BOOTSRAP_JS" => "Y",
		"USE_JQUERY" => "N",
		"USE_BOOTSRAP_CSS" => "Y",
		"USE_BOOTSRAP_JS" => "N",
		"CUSTOM_FORM" => "",
		"CAPTCHA_TITLE" => "",
		"CATEGORY_DOCS_TITLE" => "Вложение",
		"CATEGORY_DOCS_TYPE" => "file",
		"CATEGORY_DOCS_FILE_EXTENSION" => "doc, docx, xls, xlsx, txt, rtf, pdf, png, jpeg, jpg, gif",
		"CATEGORY_DOCS_FILE_MAX_SIZE" => "20971520",
		"CATEGORY_DOCS_DROPZONE_INCLUDE" => "N",
		"USE_INPUTMASK_JS" => "Y",
		"CATEGORY_______________________________________________TITLE" => "ИНН (для юридических лиц)",
		"CATEGORY_______________________________________________TYPE" => "text",
		"CATEGORY_______________________________________________PLACEHOLDER" => "",
		"CATEGORY_______________________________________________VALUE" => "",
		"CATEGORY_______________________________________________VALIDATION_ADDITIONALLY_MESSAGE" => "^[a-zA-Z0-9_]+\$",
		"CREATE_IBLOCK" => "",
		"IBLOCK_TYPE" => "formresult",
		"IBLOCK_ID" => "7",
		"ACTIVE_ELEMENT" => "N",
		"CATEGORY_TITLE_IBLOCK_FIELD" => "NAME",
		"CATEGORY_EMAIL_IBLOCK_FIELD" => "FORM_EMAIL",
		"CATEGORY_PHONE_IBLOCK_FIELD" => "FORM_PHONE",
		"CATEGORY_MESSAGE_IBLOCK_FIELD" => "PREVIEW_TEXT",
		"CATEGORY_DOCS_IBLOCK_FIELD" => "FORM_DOCS",
		"CATEGORY_______________________________________________IBLOCK_FIELD" => "FORM_ИНН (для юридических лиц)",
		"FORM_SUBMIT_VARNING" => "Нажимая на кнопку \"#BUTTON#\", вы даете согласие на обработку <a target=\"_blanc\" href=\"/politika-konfidentsialnosti/\">персональных данных</a>",
		"COMPOSITE_FRAME_MODE" => "A",
		"COMPOSITE_FRAME_TYPE" => "AUTO",
		"CATEGORY_CUR_URL_TITLE" => "URL текущей страницы",
		"CATEGORY_CUR_URL_TYPE" => "hidden",
		"CATEGORY_CUR_URL_VALUE" => $GLOBALS["APPLICATION"]->GetCurDir(),
		"CATEGORY_CUR_URL_IBLOCK_FIELD" => "FORM_CUR_URL",
        "RECAPTCHA_V3_KEY" => RECAPTCHA_KEY
    ),
	false
); ?>
</div>

<?php if(($APPLICATION->GetCurPage(true) == SITE_DIR . "index.php") || CSite::InDir('/catalog/')): ?>
<div id="popup-request-price" class="white-popup mfp-hide">
    <? $APPLICATION->IncludeComponent(
        "slam:easyform",
        "<<Заменено для анонимности>>",
        array(
            "COMPONENT_TEMPLATE" => "<<Заменено для анонимности>>",
            "FORM_ID" => "FORM2",
            "FORM_NAME" => "Запросить цену",
            "WIDTH_FORM" => "450px",
            "DISPLAY_FIELDS" => array(
                0 => "TITLE",
                1 => "EMAIL",
                2 => "PHONE",
                3 => "MESSAGE",
                4 => "CUR_URL",
                5 => "",
            ),
            "REQUIRED_FIELDS" => array(
                0 => "TITLE",
                1 => "EMAIL",
                2 => "PHONE",
                3 => "MESSAGE"
            ),
            "FIELDS_ORDER" => "TITLE,EMAIL,PHONE,MESSAGE,CUR_URL",
            "FORM_AUTOCOMPLETE" => "Y",
            "HIDE_FIELD_NAME" => "N",
            "HIDE_ASTERISK" => "N",
            "FORM_SUBMIT_VALUE" => "Отправить",
            "SEND_AJAX" => "Y",
            "SHOW_MODAL" => "N",
            "_CALLBACKS" => "",
            "TITLE_SHOW_MODAL" => "Спасибо!",
            "OK_TEXT" => "Ваше сообщение отправлено. Мы свяжемся с вами в течение ближайшего рабочего часа",
            "ERROR_TEXT" => "Произошла ошибка. Сообщение не отправлено.",
            "ENABLE_SEND_MAIL" => "Y",
            "CREATE_SEND_MAIL" => "",
            "EVENT_MESSAGE_ID" => array(
            ),
            "EMAIL_TO" => "info@<<Заменено для анонимности>>.org",
            "EMAIL_BCC" => "<<Заменено для анонимности>>",
            "MAIL_SUBJECT_ADMIN" => "#SITE_NAME#: Сообщение о запросе цены на товар",
            "EMAIL_FILE" => "N",
            "EMAIL_SEND_FROM" => "N",
            "CREATE_SEND_MAIL_SENDER" => "",
            "EVENT_MESSAGE_ID_SENDER" => array(
                0 => "121",
            ),
            "EMAIL_BCC_SENDER" => "<<Заменено для анонимности>>",
            "MAIL_SUBJECT_SENDER" => "#SITE_NAME#: Сообщение о запросе цены на товар",
            "USE_IBLOCK_WRITE" => "Y",
            "CATEGORY_TITLE_TITLE" => "Ваше имя",
            "CATEGORY_TITLE_TYPE" => "text",
            "CATEGORY_TITLE_PLACEHOLDER" => "",
            "CATEGORY_TITLE_VALUE" => "",
            "CATEGORY_TITLE_VALIDATION_MESSAGE" => "Обязательное поле",
            "CATEGORY_TITLE_VALIDATION_ADDITIONALLY_MESSAGE" => "maxlength=\"400\"",
            "CATEGORY_EMAIL_TITLE" => "Ваш E-mail",
            "CATEGORY_EMAIL_TYPE" => "email",
            "CATEGORY_EMAIL_PLACEHOLDER" => "example@example.com",
            "CATEGORY_EMAIL_VALUE" => "",
            "CATEGORY_EMAIL_VALIDATION_MESSAGE" => "Обязательное поле",
            "CATEGORY_EMAIL_VALIDATION_ADDITIONALLY_MESSAGE" => "data-bv-emailaddress-message=\"E-mail введен некорректно\"",
            "CATEGORY_PHONE_TITLE" => "Мобильный телефон",
            "CATEGORY_PHONE_TYPE" => "tel",
            "CATEGORY_PHONE_PLACEHOLDER" => "+7(999)999-99-99",
            "CATEGORY_PHONE_VALUE" => "",
            "CATEGORY_PHONE_VALIDATION_MESSAGE" => "Обязательное поле",
            "CATEGORY_PHONE_VALIDATION_ADDITIONALLY_MESSAGE" => "",
            "CATEGORY_PHONE_INPUTMASK" => "Y",
            "CATEGORY_PHONE_INPUTMASK_TEMP" => "+7 (999) 999-9999",
            "CATEGORY_MESSAGE_TITLE" => "Сообщение",
            "CATEGORY_MESSAGE_TYPE" => "textarea",
            "CATEGORY_MESSAGE_PLACEHOLDER" => "",
            "CATEGORY_MESSAGE_VALUE" => "Меня интересует цена на ",
            "CATEGORY_MESSAGE_VALIDATION_ADDITIONALLY_MESSAGE" => "",
            "USE_CAPTCHA" => "N",
            "USE_MODULE_VARNING" => "N",
            "USE_FORMVALIDATION_JS" => "Y",
            "HIDE_FORMVALIDATION_TEXT" => "N",
            "INCLUDE_BOOTSRAP_JS" => "Y",
            "USE_JQUERY" => "N",
            "USE_BOOTSRAP_CSS" => "Y",
            "USE_BOOTSRAP_JS" => "N",
            "CUSTOM_FORM" => "",
            "CAPTCHA_TITLE" => "",
            "CATEGORY_DOCS_TITLE" => "Вложение",
            "CATEGORY_DOCS_TYPE" => "file",
            "CATEGORY_DOCS_FILE_EXTENSION" => "doc, docx, xls, xlsx, txt, rtf, pdf, png, jpeg, jpg, gif",
            "CATEGORY_DOCS_FILE_MAX_SIZE" => "20971520",
            "CATEGORY_DOCS_DROPZONE_INCLUDE" => "N",
            "USE_INPUTMASK_JS" => "Y",
            "CATEGORY_______________________________________________TITLE" => "ИНН (для юридических лиц)",
            "CATEGORY_______________________________________________TYPE" => "text",
            "CATEGORY_______________________________________________PLACEHOLDER" => "",
            "CATEGORY_______________________________________________VALUE" => "",
            "CATEGORY_______________________________________________VALIDATION_ADDITIONALLY_MESSAGE" => "^[a-zA-Z0-9_]+\$",
            "CREATE_IBLOCK" => "",
            "IBLOCK_TYPE" => "formresult",
            "IBLOCK_ID" => "7",
            "ACTIVE_ELEMENT" => "N",
            "CATEGORY_TITLE_IBLOCK_FIELD" => "NAME",
            "CATEGORY_EMAIL_IBLOCK_FIELD" => "FORM_EMAIL",
            "CATEGORY_PHONE_IBLOCK_FIELD" => "FORM_PHONE",
            "CATEGORY_MESSAGE_IBLOCK_FIELD" => "PREVIEW_TEXT",
            "CATEGORY_DOCS_IBLOCK_FIELD" => "FORM_DOCS",
            "CATEGORY_______________________________________________IBLOCK_FIELD" => "FORM_ИНН (для юридических лиц)",
            "FORM_SUBMIT_VARNING" => "Нажимая на кнопку \"#BUTTON#\", вы даете согласие на обработку <a target=\"_blanc\" href=\"/politika-konfidentsialnosti/\">персональных данных</a>",
            "COMPOSITE_FRAME_MODE" => "A",
            "COMPOSITE_FRAME_TYPE" => "AUTO",
            "CATEGORY_CUR_URL_TITLE" => "URL текущей страницы",
            "CATEGORY_CUR_URL_TYPE" => "hidden",
            "CATEGORY_CUR_URL_VALUE" => $GLOBALS["APPLICATION"]->GetCurDir(),
            "CATEGORY_CUR_URL_IBLOCK_FIELD" => "FORM_CUR_URL",
            "RECAPTCHA_V3_KEY" => RECAPTCHA_KEY
        ),
        false
    ); ?>
</div>
<?php endif; ?>
<div id="partner-login" class="white-popup mfp-hide">
    <? $APPLICATION->IncludeComponent("bitrix:system.auth.form", "<<Заменено для анонимности>>_login_form", array(
            "REGISTER_URL" => "register.php",
            "FORGOT_PASSWORD_URL" => "",
            "PROFILE_URL" => "profile.php",
            "SHOW_ERRORS" => "Y"
        )
    ); ?>
</div>

<div class="d-xl-block">
    <a class="d-none scrollUp">
        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M7 16V3.825L1.4 9.425L0 8L8 0L16 8L14.6 9.425L9 3.825V16H7Z" fill="#333333"></path>
        </svg>
    </a>
</div>

<? $APPLICATION->IncludeComponent(
    "bitrix:main.include",
    ".default",
    array(
        "AREA_FILE_SHOW" => "file",
        "AREA_FILE_SUFFIX" => "inc",
        "AREA_FILE_RECURSIVE" => "Y",
        "EDIT_TEMPLATE" => "standard.php",
        "COMPONENT_TEMPLATE" => ".default",
        "PATH" => "/local/include/ajax_preloader.php"
    ),
    false
); ?>


<script>
    $(function () {
        $('form.form:not(.slam-form)').submit(function (event) {
            console.log(event);
            event.preventDefault();
            grecaptcha.ready(function () {
                grecaptcha.execute('<?= RECAPTCHA_KEY ?>', {action: 'submit'}).then(function (token) {
                    BX.showWait();
                    $.ajax({
                        url: '/local/ajax/recaptcha_check.php',
                        type: 'POST',
                        data: {token: token, action: 'submit'},
                        success: function (response) {
                            if (response === 'success') {
                                $(event.target).unbind('submit').submit();
                            } else {
                                console.log('Проверка капчи не пройдена');
                                BX.closeWait();
                            }
                        },
                        error: function () {
                            console.log("Ошибка при проверке капчи");
                            BX.closeWait();
                        }
                    });
                });
            });
        });
    });
</script>

<!-- Yandex.Metrika counter -->
<script type="text/javascript" >
    (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
        m[i].l=1*new Date();
        for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
        k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
    (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

    ym(00000000, "init", {
        clickmap:true,
        trackLinks:true,
        accurateTrackBounce:true,
        webvisor:true
    });
</script>
<noscript><div><img src="https://mc.yandex.ru/watch/00000000" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
<!-- /Yandex.Metrika counter -->
<?php

use Bitrix\Main\Page\Asset;

$asset = Asset::getInstance();
$asset->addJs('https://api-maps.yandex.ru/2.1/?load=package.search&apikey=YOUR_YANDEX_MAPS_API_KEY&lang=ru-RU');
$asset->addJs('https://unpkg.com/imask');
$asset->addJs(SITE_TEMPLATE_PATH . "/js/loader.js");
$asset->addJs(SITE_TEMPLATE_PATH . "/js/plugin/swiper.js");
$asset->addJs(SITE_TEMPLATE_PATH . "/js/plugin/jquery.magnific-popup.min.js");
$asset->addJs(SITE_TEMPLATE_PATH . "/js/plugin/zoom.js");
$asset->addJs(SITE_TEMPLATE_PATH . "/js/plugin/video.js");
$asset->addJs(SITE_TEMPLATE_PATH . "/js/header.js");
$asset->addJs(SITE_TEMPLATE_PATH . "/js/index.js");
$asset->addJs(SITE_TEMPLATE_PATH . "/js/card.js");
$asset->addJs(SITE_TEMPLATE_PATH . "/js/jquery.fancybox.min.js");
$asset->addJs(SITE_TEMPLATE_PATH . "/js/plugin/jquery.mb.YTPlayer.min.js");
$asset->addJs(SITE_TEMPLATE_PATH . "/js/custom.js");
$asset->addJs('https://www.google.com/recaptcha/api.js?render=' . RECAPTCHA_KEY);
?>
</body>
</html>