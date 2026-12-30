<?
if(isset($_GET["utm_source"])) setcookie("utm_source",$_GET["utm_source"],time()+3600*24*30,"/");
if(isset($_GET["utm_medium"])) setcookie("utm_medium",$_GET["utm_medium"],time()+3600*24*30,"/");
if(isset($_GET["utm_campaign"])) setcookie("utm_campaign",$_GET["utm_campaign"],time()+3600*24*30,"/");
if(isset($_GET["utm_content"])) setcookie("utm_content",$_GET["utm_content"],time()+3600*24*30,"/");
if(isset($_GET["utm_term"])) setcookie("utm_term",$_GET["utm_term"],time()+3600*24*30,"/");
if(isset($_SERVER['HTTP_REFERER'])) setcookie("referer",$_SERVER['HTTP_REFERER'],time()+3600*24*30,"/");
$url = ((!empty($_SERVER['HTTPS'])) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
setcookie("page",$url,time()+3600*24*30,"/");
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
	die();

use Bitrix\Main\Page\Asset;
use Bitrix\Main\Loader;
CJSCore::Init(array("fx"));
?>
<!DOCTYPE html>
<html>
	<head>
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
        <script data-skip-moving="true" src="https://www.google.com/recaptcha/api.js?render=6Lf4Z-grAAAAAMxcwxzutQwOHxoGv41SowOy9uJQ"></script>
		<?$APPLICATION->ShowHead();?>
        <script src="https://api-maps.yandex.ru/2.1/?apikey=46907aed-0cd1-4fcf-baf0-7525ed88b9aa&lang=ru_RU"></script>
        <script src="https://smartcaptcha.cloud.yandex.ru/captcha.js?render=onload&onload=onloadFunction" defer></script>

        <?
            /*CSS стили*/
            Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/style-dop.css");
            Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/sppb.css");
            Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/bootstrap.min.css");
            Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/fa-v4-shims.css");
            Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/font-awesome.min.css");
            Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/acept-cookies.css");
            Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/presets/default.css");
            Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/template.css");
            Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/presets/default.css");
            Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/modal.css");
            Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/slider.css");
            Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/fancybox.css");
            Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/custom.css");


            /*JS Файла*/
            Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/js/jquery.min.js");
            Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/js/popper.min.js");
            Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/js/map.js");
            Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/js/jquery.maskedinput.js");
            Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/js/jquery.countdown.min");
            Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/js/popper.min.js");
            Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/js/bootstrap.min.js");
            Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/js/fancybox.min.js");
            Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/js/accept-cookies.js");
            Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/js/slider.js");
            Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/js/carousel.js");
            Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/js/main.js");
            Asset::getInstance()->addJs(SITE_TEMPLATE_PATH . "/assets/js/map.js");

            ?>

		<title><?$APPLICATION->ShowTitle();?></title>
		<link rel="shortcut icon" type="image/x-icon" href="/favicon.png" />
	</head>
    <?
    $class = '';
    $page = $APPLICATION->GetCurUri();

    \Bitrix\Main\Loader::includeModule("iblock");
    $iblock_id = 2;
    $obServ = CIBlockElement::GetList (
        ["ID" => "ASC"],
        ["IBLOCK_ID" => $iblock_id, "ACTIVE" => "Y"],
        false,
        false,
        ['DETAIL_PAGE_URL','PROPERTY_ATT_TITLE_MENU']
    );

    while($arServ = $obServ->GetNext())
    {
        $linkServ[] = [
                "LINK" => $arServ['DETAIL_PAGE_URL'],
                "NAME" => $arServ['PROPERTY_ATT_TITLE_MENU_VALUE']
        ];
    }

    $iblock_id_spec = 8;
    $obServ = CIBlockElement::GetList (
        ["ID" => "ASC"],
        ["IBLOCK_ID" => $iblock_id_spec, "ACTIVE" => "Y"],
        false,
        false,
        ['DETAIL_PAGE_URL','NAME']
    );

    while($arServ = $obServ->GetNext())
    {
        $linkSpec[] = [
            "LINK" => $arServ['DETAIL_PAGE_URL'],
            "NAME" => $arServ['NAME']
        ];
    }
    ?>
    
    <?
    $pageThis =  $APPLICATION->GetCurDir();
    ?>


	<body class="<?=$class?> site helix-ultimate hu com-sppagebuilder view-page layout-default task-none itemid-101 ru-ru ltr sticky-header layout-fluid offcanvas-init offcanvs-position-right">
		<div id="panel">
			<?$APPLICATION->ShowPanel();?>
		</div>
        <!-- <a class="prettylink" href="/spetspredlozheniya/">100% компенсация стоимости переоборудования</a> -->

        <div class="body-wrapper">
            <div class="body-innerwrapper">

                <section id="sp-top-bar" class=" d-none d-sm-none d-md-none d-lg-block">
                    <div class="row">
                        <div id="sp-logo" class="col-md-4 col-lg-4 ">
                            <div class="sp-column ">
                                <div class="logo">
                                    <a href="/">
                                        <img class="logo-image" src="<?=SITE_TEMPLATE_PATH?>/assets/images/diesel_gaz-logo-color.svg" alt="ГАЗОДИЗЕЛЬ"></a>
                                </div>
                            </div>
                        </div>
                        <div id="sp-top2" class="col-md-4 col-lg-4 d-none d-sm-block"><div class="sp-column ">
                                <div class="sp-module ">
                                    <div class="sp-module-content">
                                        <div class="custom"  >
                                            <p style="font-family: 'Montserrat', sans-serif; font-weight: bold; font-size: 19px; color: #10316b; margin-bottom: 0px; line-height: 45px;">ЧИСТАЯ ВЫГОДА</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="sp-top1" class="col-md-4 col-lg-4 ">
                            <div class="sp-column ">
                                <div class="sp-module topbarphone">
                                    <div class="sp-module-content">
                                        <div class="customtopbarphone"  >
                                            <p style="margin-bottom: 0px;"><img src="<?=SITE_TEMPLATE_PATH?>/assets/images/phone-icon.png" width="45" height="45" /></p>
                                            <p style="font-size: 19px; font-weight: bold; font-family: 'Montserrat', sans-serif; margin-bottom: 0px;"><a href="tel:+74952150739">+7 495 215 07 39</a></p></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </section>
                <header id="sp-header" >
                    <div class="row">
                        <div id="sp-logo" class="col-10 col-sm-10 col-md-6 col-lg-5 d-lg-none d-xl-none">
                            <div class="sp-column  d-flex align-items-center">
                                <div class="logo">
                                    <a href="/">
                                        <img class="logo-image" src="<?=SITE_TEMPLATE_PATH?>/assets/images/diesel_gaz-logo-color.png" alt="ГАЗОДИЗЕЛЬ"></a>
                                </div></div></div>
                        <div id="sp-menu" class="col-2 col-sm-2 col-md-6 col-lg-7 col-xl-12 ">
                            <div class="sp-column  d-flex align-items-center justify-content-end">
                                <nav class="sp-megamenu-wrapper" role="navigation">
                                    <a id="offcanvas-toggler" aria-label="Navigation" class="offcanvas-toggler-right d-block d-lg-none" href="#"><i class="fa fa-bars" aria-hidden="true" title="Navigation"></i></a>
                                    <ul class="sp-megamenu-parent menu-animation-fade-down d-none d-lg-block">
                                        <li class="sp-menu-item <?if(strpos($pageThis, 'dealers')){echo "active"; }?>"><a  href="/dealers/" >ДИЛЕРЫ</a></li>
                                        <li class="sp-menu-item sp-has-child <?if(strpos($pageThis, 'uslugi')){echo "active"; }?>" ><span  class=" sp-menu-heading" >УСЛУГИ</span>
                                            <div class="sp-dropdown sp-dropdown-main sp-menu-right" style="width: 240px;">
                                                <div class="sp-dropdown-inner">
                                                    <ul class="sp-dropdown-items">
                                                        <?foreach($linkServ as $link):?>
                                                         <li class="sp-menu-item"><a href="<?=$link['LINK']?>" ><?=$link['NAME']?></a></li>
                                                        <?endforeach?>

                                                    </ul>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="sp-menu-item sp-has-child <?if(strpos($pageThis, 'press-center')){echo "active"; }?>" ><a   href="/press-center/" >ПРЕСС-ЦЕНТР</a>
                                            <div class="sp-dropdown sp-dropdown-main sp-menu-right" style="width: 240px;">
                                                <div class="sp-dropdown-inner">
                                                    <ul class="sp-dropdown-items">
                                                        <li class="sp-menu-item"><a href="/press-center/novosti/" >НОВОСТИ</a></li>
                                                        <li class="sp-menu-item"><a href="/press-center/articles/" >СТАТЬИ</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="sp-menu-item <?if(strpos($pageThis, 'documentation')){echo "active"; }?>" ><a   href="/documentation/" >ДОКУМЕНТАЦИЯ</a></li>
                                        <li class="sp-menu-item"></li>
                                        <li class="sp-menu-item <?if(strpos($pageThis, 'kontakti')){echo "active"; }?>" ><a   href="/kontakti/" >КОНТАКТЫ</a></li>
                                        <li class="sp-menu-item"></li>
                                        <li class="sp-menu-item current-item active"></li>
                                        <li class="sp-menu-item sp-has-child <?if(strpos($pageThis, 'o-kompanii')){echo "active"; }?>"><a   href="/o-kompanii/" >О КОМПАНИИ</a>
                                            <div class="sp-dropdown sp-dropdown-main sp-menu-right" style="width: 240px;">
                                                <div class="sp-dropdown-inner">
                                                    <ul class="sp-dropdown-items">
                                                        <li class="sp-menu-item"><a   href="/o-kompanii/" >О КОМПАНИИ</a></li>
                                                        <li class="sp-menu-item"><a   href="/o-kompanii/vacancies/" >ВАКАНСИИ</a></li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="sp-menu-item <?if(strpos($pageThis, 'projects')){echo "active"; }?>"><a href="/projects/" >НАШИ РАБОТЫ</a></li>
                                        <li class="sp-menu-item sp-has-child <?if(strpos($pageThis, 'spetspredlozheniya')){echo "active"; }?>"><a href="/spetspredlozheniya/" >СПЕЦПРЕДЛОЖЕНИЯ</a>
                                            <div class="sp-dropdown sp-dropdown-main sp-menu-right" style="width: 240px;">
                                                <div class="sp-dropdown-inner">
                                                    <ul class="sp-dropdown-items">
                                                        <?foreach($linkSpec as $spec):?>
                                                        <li class="sp-menu-item"><a href="<?=$spec['LINK']?>" ><?=$spec['NAME']?></a></li>
                                                        <?endforeach?>
                                                    </ul>
                                                </div>
                                            </div>
                                        </li>
                                        <li class="sp-menu-item"></li><li class="sp-menu-item"></li></ul></nav></div></div></div>

                </header>
                <?if($page != '/' && $page != '/documentation/' && $page != '/o-kompanii/' && $page != '/kontakti/' && $page != '/o-kompanii/vacancies/' && $page !="/spetspredlozheniya/" && $page != '/politika-pd/' && $page != '/politika-cookie/'):?>
                <section id="sp-section-3">
                    <div class="row">
                        <div id="sp-title" class="col-lg-12 ">
                            <div class="sp-column ">
                                <div id="section-id-1598014542894" class="sppb-section">
                                    <div class="sppb-addon sppb-addon-header blue-underline sppb-text-left">
                                        <?$APPLICATION->IncludeComponent("bitrix:breadcrumb", "breadcrumb", Array(
                                        "PATH" => "",	// Путь, для которого будет построена навигационная цепочка (по умолчанию, текущий путь)
                                            "SITE_ID" => "s1",	// Cайт (устанавливается в случае многосайтовой версии, когда DOCUMENT_ROOT у сайтов разный)
                                            "START_FROM" => "1",	// Номер пункта, начиная с которого будет построена навигационная цепочка
                                        ),
                                        false
                                    );?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
                <?endif?>
                <section id="sp-main-body">
                    <div class="row">
                        <main id="sp-component" class="col-lg-12 ">
                            <div class="sp-column ">
                                <div id="system-message-container">
                                </div>