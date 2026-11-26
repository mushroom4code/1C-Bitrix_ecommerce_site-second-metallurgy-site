<?
require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");
$APPLICATION->SetTitle("Оплата");
?>

<div class="row h-100 mt-5"> 
	<div class="col-12 col-xl-6 col-lg-6 col-md-6">
    	<div class="del-item">
        	<div class='del-item-title del-item-mt'>
        		<i class="fa fa-credit-card"></i><span>Безналичный расчет</span><br><div class="del-item-font">(Только для юр. лиц)</div>
        	</div>
        	<div class='del-item-content'>
				<p>Вы отправляете свой заказ, реквизиты и адрес доставки (если не самовывоз) на почту&nbsp;<a onclick='goPage("mailto:info@<<Заменено для анонимности>>.org"); return false;' style="cursor: pointer" rel="nofollow">info@<<Заменено для анонимности>>.org</a> </p>
		<p>Мы выставляем Вам счет на оплату</p>
		<p>Вы оплачиваете счет</p>
		<p>Мы собираем Ваш заказ</p>
		<p>Мы отгружаем Ваш заказ (доставка или самовывоз)</p>
        	</div>
    	</div>       
    </div>   
    
    <div class="col-12 col-xl-6 col-lg-6 col-md-6">
    	<div class="del-item">
        	<div class='del-item-title del-item-mt'>
        		<i class="fa fa-credit-card"></i><span>Наличный расчет</span><br><div class="del-item-font">(Только для физ. лиц)</div>
        	</div>
        	<div class='del-item-content'>
				<p>Вы приезжаете к нам в офис <<Заменено для анонимности>>, делаете заказ и производите оплату</p>
		<p>если товар в наличии – сразу забираете со склада нашего парнера, либо заказываете у нас доставку</p>
		<p>если необходимого товара на складе нет, забираете товар после прихода на склад нашего партнера <<Заменено для анонимности>>, либо мы доставим его Вам сами</p>
        	</div>
    	</div>       
    </div> 
    
    	<div class="col-12 mt-5">
    	<div class="del-item">
        	<div class='del-item-title del-item-mt'>
        		<i class="fa fa-credit-card"></i><span>Наличный расчет перечислением денег через банк</span>
        	</div>
        	<div class='del-item-content'>
						<p>Вы отправляете свой заказ, паспортные данные и адрес доставки (если не самовывоз) на почту&nbsp;<a onclick='goPage("mailto:info@<<Заменено для анонимности>>.org"); return false;' style="cursor: pointer" rel="nofollow">info@<<Заменено для анонимности>>.org</a> </p>
		<p>Мы отправляем Вам счет на оплату и реквизиты для перечисления денег</p>
		<p>Вы оплачиваете счет по приложенным реквизитам. Для оплаты можете прийти в кассу Сбербанк, воспользоваться терминалом Сбербанка или онлайн-банком Сбербанка или аналогичными услугами других сторонних банков.</p>
		<p>Мы собираем Ваш заказ</p>
		<p>Мы отгружаем Ваш заказ (организуем доставку или самовывоз)</p>
        	</div>
    	</div>       
    </div>
    
    </div>

<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>