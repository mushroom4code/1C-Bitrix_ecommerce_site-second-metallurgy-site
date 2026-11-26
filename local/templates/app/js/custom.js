$(document).ready(function () {

    /* tabsContentItem */

    if ($('.tabsContentItemArea').length > 0) {
        $('.tabsItemsTitle').on('click', function (e) {
            e.preventDefault();
            $('.tabsItemsTitle').removeClass('active');
            $(this).addClass('active');
            var tabsId = parseInt($(this).attr("data-tabs-id"));
            if (tabsId) {
                $('.tabsItemsContent').addClass('d-none');
                $('[data-tabs-content-id="' + tabsId + '"]').removeClass('d-none');
            }
        });
    }

    /* end tabsContentItem */

    $('.open-popup-callback').magnificPopup({
        type: 'inline',
        midClick: true
    });

    $('.user-login-callback').magnificPopup({
        type: 'inline',
        midClick: true
    });

    if ($('#mp-item-video').length > 0) {
        $('.item-player').YTPlayer();
    }

    if ($('#map-main-page').length > 0) {

        var offices_spb = [
            {
                style: "islands#redIcon",
                items: [
                    {
                        center: [0.000000, 0.000000],
                        name: "<<Заменено для анонимности>>",
                        address: "<<Заменено для анонимности>>",
                        phone: "<<Заменено для анонимности>>",
                        phone1: "",
                        worktime: "ПН-ПТ: 08:00 - 17:30 (МСК)",
                    }
                ]
            }
        ];

        ymaps.ready(init_spb);

        function init_spb() {

            var myMap = new ymaps.Map('map-main-page', {
                center: [0.000000, 0.000000],
                zoom: 15
            }, {
                searchControlProvider: 'yandex#search'
            });
            myMap.behaviors.disable('scrollZoom')

            for (var i = 0, l = offices_spb.length; i < l; i++) {
                createMenuGroup(offices_spb[i]);
            }

            function createMenuGroup(office) {
                var collection = new ymaps.GeoObjectCollection(null, {preset: office.style});

                myMap.geoObjects.add(collection);
                for (var j = 0, m = office.items.length; j < m; j++) {
                    createSubMenu(office.items[j], collection);
                }
            }

            function createSubMenu(item, collection) {
                var placemark = new ymaps.Placemark(item.center, {balloonContent: '<div class="bTitle">' + item.name + '</div><div><ul class="bList"><li><i class="fa fa-map-marker"></i>' + item.address + '</li><li><i class="fa fa-phone"></i>' + item.phone + item.phone1 + '</li><li><i class="fas fa-clock"></i>' + item.worktime + '</li></ul></div>'});
                var new_center = item.center;
                collection.add(placemark);
                placemark.balloon.open();

            }
        }

    }

    $('div.header-middle-box button.search-btn').click(function (event) {
        $('div.main-header').toggleClass('mobile-search-active');
        $('div.search-mobile-block').toggleClass('d-none');
    });

    const scrollBtn = $('.scrollUp');
    $(window).on('scroll', function () {
        window.scrollY > window.innerHeight
            ? scrollBtn.removeClass("d-none")
            : scrollBtn.addClass("d-none");
    });
    scrollBtn.click(function() {
        $("html, body").scrollTop(0);
        return false;
    });

    // requestPrice for products
    window.requestPrice = function (element) {
        $('#FORM2_FIELD_MESSAGE').val('Меня интересует цена на ' + $(element).data('productName'));
    }
});