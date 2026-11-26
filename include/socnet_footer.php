<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<?$APPLICATION->IncludeComponent(
	"bitrix:eshop.socnet.links",
	"big_squares",
	array(
		"FACEBOOK" => "#",
		"VKONTAKTE" => "#",
		"TWITTER" => "#",
		"GOOGLE" => "#",
		"INSTAGRAM" => "#"
	),
	false,
	array(
		"HIDE_ICONS" => "N"
	)
);?>