<?php
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetTitle("Оформление заказа");

global $USER;

use Bitrix\Main,
    Bitrix\Main\Loader,
    Bitrix\Main\Config\Option,
    Bitrix\Sale,
    Bitrix\Sale\Order,
    Bitrix\Main\Application,
    Bitrix\Sale\DiscountCouponsManager;

if (!Loader::IncludeModule('sale'))
    die();

$request = Application::getInstance()->getContext()->getRequest();


global $USER, $APPLICATION;

if ($USER->IsAuthorized() || (!empty($_POST['USER_NAME']) && !empty($_POST['USER_EMAIL']) && !empty($_POST['USER_PHONE']))) {
    $siteId = \Bitrix\Main\Context::getCurrent()->getSite();

    $currencyCode = Option::get('sale', 'default_currency', 'RUB');

    DiscountCouponsManager::init();

    $basket = Sale\Basket::loadItemsForFUser(Sale\Fuser::getId(), Bitrix\Main\Context::getCurrent()->getSite());
    if ($basket->count() > 0) {

        //if ($item = $basket->getExistsItem('catalog', 73)) {
//    $item->setField('QUANTITY', $item->getQuantity() + $quantity);
//} else {
//    $item = $basket->createItem('catalog', 73);
//    $item->setFields(array(
//        'QUANTITY' => 1,
//        'CURRENCY' => \Bitrix\Currency\CurrencyManager::getBaseCurrency(),
//        'LID' => \Bitrix\Main\Context::getCurrent()->getSite(),
//        'PRODUCT_PROVIDER_CLASS' => 'CCatalogProductProvider',
//    ));
//}
        $basket->save();

//        if ($USER->IsAuthorized()) {
//            $order = Order::create($siteId, $USER->GetID());
//        } else {
//            $order = Order::create($siteId, $USER->GetID());
//        }
        $order = \Bitrix\Sale\Order::create($siteId, ($USER->IsAuthorized()) ? $USER->GetID() : \CSaleUser::GetAnonymousUserID());

        $order->setPersonTypeId(1);
        $basket = Sale\Basket::loadItemsForFUser(\CSaleBasket::GetBasketUserID(), Bitrix\Main\Context::getCurrent()->getSite())->getOrderableItems();

        $order->setBasket($basket);

        /*Shipment*/
        $shipmentCollection = $order->getShipmentCollection();
        $shipment = $shipmentCollection->createItem();
        $shipment->setFields(array(
            'DELIVERY_ID' => 3,
            'DELIVERY_NAME' => 'Самовывоз',
            'CURRENCY' => $order->getCurrency()
        ));

        $shipmentItemCollection = $shipment->getShipmentItemCollection();

        foreach ($order->getBasket() as $item) {
            $shipmentItem = $shipmentItemCollection->createItem($item);
            $shipmentItem->setQuantity($item->getQuantity());
        }

        /*Payment*/
        $paymentCollection = $order->getPaymentCollection();
        $extPayment = $paymentCollection->createItem();
        $extPayment->setFields(array(
            'PAY_SYSTEM_ID' => 2,
            'PAY_SYSTEM_NAME' => 'Наличные самовывоз',
            'SUM' => $order->getPrice()
        ));

        if ($USER->IsAuthorized()) {
            /*user*/
            $userData = $USER->GetByID($USER->GetID())->Fetch();
            $propertyCollection = $order->getPropertyCollection();

            $nameProp = $propertyCollection->getPayerName();
            $nameProp->setValue(htmlspecialcharsbx($USER->GetFullName()));
            $emailProp = $propertyCollection->getUserEmail();
            $emailProp->setValue(htmlspecialcharsbx($USER->GetEmail()));
            if (!empty($userData['PERSONAL_PHONE'])) {
                $telProp = $propertyCollection->getPhone();
                $telProp->setValue($userData['PERSONAL_PHONE']);
            }
            //    $locProp = $propertyCollection->getDeliveryLocation();
            //    $locProp->setValue(DEFAULT_LOCATION_ID);

            //$order->setField('CURRENCY', $currencyCode);
            //$order->setField('COMMENTS', 'Заказ оформлен через АПИ. ' . $comment);
        } elseif (!empty($_POST['USER_NAME']) && !empty($_POST['USER_EMAIL']) && !empty($_POST['USER_PHONE'])) {
            if (!preg_match('/^\+7\(\d{3}\)\d{3}-\d{2}-\d{2}$/', $_POST["USER_PHONE"])) {
                echo "Неверный номер телефона";
                require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php");
                exit();
            }
            if (!preg_match('/^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|.(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/', $_POST['USER_EMAIL'])) {
                echo "Неверный адрес электронной почты";
                require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php");
                exit();
            }
            $userData = $USER->GetByID($USER->GetID())->Fetch();
            $propertyCollection = $order->getPropertyCollection();

            $nameProp = $propertyCollection->getPayerName();
            $nameProp->setValue(htmlspecialcharsbx($_POST['USER_NAME']));
            $emailProp = $propertyCollection->getUserEmail();
            $emailProp->setValue(htmlspecialcharsbx($_POST['USER_EMAIL']));
            if (!empty($_POST['USER_PHONE'])) {
                $telProp = $propertyCollection->getPhone();
                $telProp->setValue(htmlspecialcharsbx($_POST['USER_PHONE']));
            }
        }

        $order->doFinalAction(true);
        $order->save();
        $orderId = $order->GetId();

        if ($orderId > 0) {
            echo 'Новый заказ оформлен #' . $orderId;
        } else {
            echo "Ошибка оформления заказа";
        }
    }
}
?>
<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>
