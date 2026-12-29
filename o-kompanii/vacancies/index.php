<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetPageProperty("title", "ВАКАНСИИ");
$APPLICATION->SetTitle("Вакансии");

\Bitrix\Main\Loader::includeModule('iblock');

/**
 * Список вакансий (название => ID элемента) из инфоблока ID = 7
 * для выпадающего списка "Должность" в форме отклика
 */
$vacancies = array();

$cache = \Bitrix\Main\Data\Cache::createInstance();
$cacheId = 'VACANCIES_SELECT_IBLOCK_7';
$cacheDir = '/vacancies-select';

if ($cache->initCache(3600, $cacheId, $cacheDir))
{
	$vacancies = $cache->getVars();
}
elseif ($cache->startDataCache())
{
	$res = CIBlockElement::GetList(
		array('SORT' => 'ASC', 'NAME' => 'ASC'),
		array('IBLOCK_ID' => 7, 'ACTIVE' => 'Y', 'CHECK_PERMISSIONS' => 'N'),
		false,
		false,
		array('ID', 'NAME')
	);
	while ($ob = $res->GetNext())
	{
		$vacancies[$ob['ID']] = $ob['NAME'];
	}
	$cache->endDataCache($vacancies);
}
?>

    <div id="sp-page-builder" class="sp-page-builder  page-13">


        <div class="page-content">
            <div id="section-id-1632747083965" class="sppb-section">
                <div class="sppb-container-inner">
                    <div class="sppb-row">
                        <div class="sppb-col-md-6" id="column-wrap-id-1632747083964">
                            <div id="column-id-1632747083964" class="sppb-column">
                                <div class="sppb-column-addons">
                                    <div id="sppb-addon-wrapper-1632747083971" class="sppb-addon-wrapper">
                                        <div id="sppb-addon-1632747083971" class="clearfix ">
                                            <div class="sppb-addon sppb-addon-header blue-underline sppb-text-left"><h2
                                                        class="sppb-addon-title">СТАНЬ ЧАСТЬЮ КОМАНДЫ ИТАЛГАЗ
                                                    ИНЖИНИРИНГ</h2></div>
                                        </div>
                                    </div>
                                    <div id="sppb-addon-wrapper-1632747083976" class="sppb-addon-wrapper">
                                        <div id="sppb-addon-1632747083976" class="clearfix ">
                                            <div class="sppb-addon sppb-addon-text-block  ">
                                                <div class="sppb-addon-content">
                                                     <?$APPLICATION->IncludeComponent(
                                                        "bitrix:main.include",
                                                        "",
                                                        Array(
                                                        "AREA_FILE_SHOW" => "file",
                                                        "AREA_FILE_SUFFIX" => "inc",
                                                        "EDIT_TEMPLATE" => "",
                                                        "PATH" => "/include/company/desc2.php"
                                                        )
                                                   );?>
                                                    </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="sppb-col-md-6 sppp-column-vertical-align" id="column-wrap-id-1633359892309">
                            <div id="column-id-1633359892309" class="sppb-column sppb-align-items-center">
                                <div class="sppb-column-addons">
                                    <div id="sppb-addon-wrapper-1633527464576" class="sppb-addon-wrapper">
                                        <div id="sppb-addon-1633527464576" class="clearfix ">
                                            <div class="sppb-addon sppb-addon-module ">
                                                <div class="sppb-addon-content">
                                                    <div id="WJCForm131" class="wjcallbackform embeddedform "
                                                         data-id="131" data-itemid="226">
                                                        <div class="wjcallbackform-wrapper message-container">
                                                            <form method="post" action="" class="form-validate">


                                                                <div class="modal-body message-container">


                                                                    <div class="inputcont name">
                                                                        <input type="text" placeholder="Имя *" value=""
                                                                               class="inputbox required form-control"
                                                                               data-error="Укажите ваше имя"
                                                                               id="WJCForm131_name"
                                                                               name="NAME">
                                                                    </div>


                                                                    <div class="inputcont surname">
                                                                        <input type="text" placeholder="Фамилия"
                                                                               value="" class="inputbox form-control"
                                                                               data-error="" id="WJCForm131_surname"
                                                                               name="FAM">
                                                                    </div>
                                                                    <div class="inputcont dateofbirth">
                                                                        <label for="date">Дата рождения: </label>
                                                                        <input type="date" id="WJCForm131_dateofbirth"
                                                                               name="BIRTH"
                                                                               placeholder="dd-mm-yyyy" value=""
                                                                               min="1937-01-01" max="2020-12-31">
                                                                    </div>

                                                                    <div class="inputcont town">
                                                                        <input type="text" placeholder="Город" value=""
                                                                               class="inputbox form-control"
                                                                               data-error="" id="WJCForm131_town"
                                                                               name="CITY">
                                                                    </div>

                                                                    <div class="select">
                                                                        <select name="VACANCY_ID" id="WJCForm131_vacancy"
                                                                                onchange="document.getElementById('WJCForm131_vacanc').value = this.options[this.selectedIndex].text;">
                                                                            <option value="">Должность</option>
                                                                            <?foreach ($vacancies as $vacancyId => $vacancyName):?>
                                                                                <option id-param="<?=$vacancyId?>" value="<?=htmlspecialcharsbx($vacancyName)?>"><?=htmlspecialcharsbx($vacancyName)?></option>
                                                                            <?endforeach;?>
                                                                        </select>
                                                                        <input type="text" placeholder="Должность"
                                                                               value="" class="inputbox form-control"
                                                                               data-error="" id="WJCForm131_vacanc"
                                                                               name="DOLGNOST"
                                                                               style="display: none;">
                                                                    </div>


                                                                    <div class="inputcont phone">
                                                                        <input type="text" placeholder="Телефон *"
                                                                               value=""
                                                                               class="inputbox required form-control"
                                                                               data-error="Укажите ваш телефон"
                                                                               id="WJCForm131_phone"
                                                                               name="PHONE">
                                                                    </div>

                                                                    <div class="inputcont email">
                                                                        <input type="text" placeholder="Email *"
                                                                               value=""
                                                                               class="inputbox required form-control"
                                                                               data-error="Email не указан или указан в неправильном формате"
                                                                               id="WJCForm131_email"
                                                                               name="EMAILl">
                                                                    </div>

                                                                    <div class="inputcont comment">
                                                                        <textarea id="WJCForm131_comment" rows="4"
                                                                                  cols="10" placeholder="Комментарий "
                                                                                  data-error="Добавьте комментарий"
                                                                                  name="WJCForm131_comment"
                                                                                  class="TEXT"></textarea>
                                                                    </div>
                                                                    <input type="hidden" name="g-recaptcha-response"  id="g-recaptcha-response" value="">
                                                                    <div class="inputcont">
                                                                        <label id="WJCForm131_tos" class="tos">
                                                                            <span>Отправляя данную форму, я принимаю <a
                                                                                        href="/politika-pd/"
                                                                                        target="_blank">условия обработки персональных данных</a></span>
                                                                        </label>
                                                                    </div>

                                                                </div>

                                                                <div class="modal-footer">
                                                                    <input type="hidden"
                                                                           name="ad4e32eee34044d9b4ad49e61f176dc5"
                                                                           value="1">
                                                                    <button class="btn" type="submit">Отправить</button>
                                                                </div>

                                                            </form>
                                                        </div>
                                                    </div>


                                                    <script type="text/javascript">
                                                        jQuery(document).ready(function ($) {
                                                            $("#WJCForm131_phone").mask("+7 (999) 999-99-99");
                                                        });
                                                    </script>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="sppb-col-md-12" id="column-wrap-id-1633359892310">
                            <div id="column-id-1633359892310" class="sppb-column">
                                <div class="sppb-column-addons">
                                    <div id="sppb-addon-wrapper-1633359892313" class="sppb-addon-wrapper">
                                        <div id="sppb-addon-1633359892313" class="clearfix ">
                                            <div class="sppb-addon sppb-addon-header blue-underline sppb-text-center">
                                                <h2 class="sppb-addon-title">ОТКРЫТЫЕ ВАКАНСИИ</h2></div>
                                        </div>
                                    </div>
                                    <div id="sppb-addon-wrapper-1632747083968" class="sppb-addon-wrapper">
                                        <div id="sppb-addon-1632747083968" class="clearfix ">
                                            <div class="sppb-addon sppb-addon-accordion vacancies">
                                                <div class="sppb-addon-content">
                                                    <div class="sppb-panel-group">
                                                        
                                                        <?$APPLICATION->IncludeComponent(
	"bitrix:news.list", 
	"vacansies", 
	array(
		"ACTIVE_DATE_FORMAT" => "d.m.Y",
		"ADD_SECTIONS_CHAIN" => "N",
		"AJAX_MODE" => "N",
		"AJAX_OPTION_ADDITIONAL" => "",
		"AJAX_OPTION_HISTORY" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "Y",
		"CACHE_FILTER" => "N",
		"CACHE_GROUPS" => "Y",
		"CACHE_TIME" => "36000000",
		"CACHE_TYPE" => "A",
		"CHECK_DATES" => "Y",
		"DETAIL_URL" => "",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"DISPLAY_DATE" => "Y",
		"DISPLAY_NAME" => "Y",
		"DISPLAY_PICTURE" => "Y",
		"DISPLAY_PREVIEW_TEXT" => "Y",
		"DISPLAY_TOP_PAGER" => "N",
		"FIELD_CODE" => array(
			0 => "",
			1 => "",
		),
		"FILTER_NAME" => "",
		"HIDE_LINK_WHEN_NO_DETAIL" => "N",
		"IBLOCK_ID" => "7",
		"IBLOCK_TYPE" => "pages",
		"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
		"INCLUDE_SUBSECTIONS" => "Y",
		"MESSAGE_404" => "",
		"NEWS_COUNT" => "20",
		"PAGER_BASE_LINK_ENABLE" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_SHOW_ALL" => "N",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_TEMPLATE" => ".default",
		"PAGER_TITLE" => "Новости",
		"PARENT_SECTION" => "",
		"PARENT_SECTION_CODE" => "",
		"PREVIEW_TRUNCATE_LEN" => "",
		"PROPERTY_CODE" => array(
			0 => "ATT_ADRESS",
			1 => "ATT_CONTACT",
			2 => "ATT_OBYAZ",
			3 => "ATT_PHONE",
			4 => "ATT_TREB",
			5 => "ATT_USL",
			6 => "",
		),
		"SET_BROWSER_TITLE" => "N",
		"SET_LAST_MODIFIED" => "N",
		"SET_META_DESCRIPTION" => "N",
		"SET_META_KEYWORDS" => "N",
		"SET_STATUS_404" => "N",
		"SET_TITLE" => "N",
		"SHOW_404" => "N",
		"SORT_BY1" => "ACTIVE_FROM",
		"SORT_BY2" => "SORT",
		"SORT_ORDER1" => "DESC",
		"SORT_ORDER2" => "ASC",
		"STRICT_SECTION_CHECK" => "N",
		"COMPONENT_TEMPLATE" => "vacansies"
	),
	false
);?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <style type="text/css">
        .sp-page-builder .page-content #section-id-1632747083965 {
            padding-top: 50px;
            padding-right: 50px;
            padding-bottom: 50px;
            padding-left: 50px;
            margin-top: 0px;
            margin-right: 0px;
            margin-bottom: 0px;
            margin-left: 0px;
            box-shadow: 0 0 0 0 #ffffff;
        }

        @media (max-width: 767px) {
            .sp-page-builder .page-content #section-id-1632747083965 {
                padding-top:50px;
                padding-right: 0px;
                padding-bottom: 0px;
                padding-left: 0px;
            }
        }

        #column-id-1632747083964 {
            box-shadow: 0 0 0 0 #fff;
        }

        #sppb-addon-wrapper-1632747083971 {
            margin: 0px 0px 0px 0px;
        }

        #sppb-addon-1632747083971 {
            box-shadow: 0 0 0 0 #ffffff;
        }

        #sppb-addon-1632747083971 h2.sppb-addon-title {
            margin: 0px 0px 50px 0px;
            text-transform: none;
            padding: 0px 0px 0px 0px;
        }

        #sppb-addon-wrapper-1632747083976 {
            margin: 0px 0px 30px 0px;
        }

        #sppb-addon-1632747083976 {
            box-shadow: 0 0 0 0 #ffffff;
        }

        #column-id-1633359892309 {
            padding-top: 20px;
            padding-bottom: 25px;
            background-color: rgba(16, 49, 107, 0.05);
        }

        #sppb-addon-wrapper-1633527464576 {
            margin: 0px 0px 0px 0px;
        }

        #sppb-addon-1633527464576 {
            box-shadow: 0 0 0 0 #ffffff;
        }

        #sppb-addon-wrapper-1633359892313 {
            margin: 50px 0px 50px 0px;
        }

        #sppb-addon-1633359892313 {
            box-shadow: 0 0 0 0 #ffffff;
        }

        #sppb-addon-1633359892313 .blue-underline:before {
            display: none;
        }

        #sppb-addon-1633359892313 h2.sppb-addon-title {
            margin: 0px 0px 50px 0px;
            text-transform: none;
            padding: 0px 0px 0px 0px;
        }

        #sppb-addon-wrapper-1688990572299 {
            margin: 0px 0px 30px 0px;
        }

        #sppb-addon-1688990572299 {
            box-shadow: 0 0 0 0 #ffffff;
        }

        #sppb-addon-wrapper-1688992392968 {
            margin: 0px 0px 30px 0px;
        }

        #sppb-addon-1688992392968 {
            box-shadow: 0 0 0 0 #ffffff;
        }

        #sppb-addon-wrapper-1688992663971 {
            margin: 0px 0px 30px 0px;
        }

        #sppb-addon-1688992663971 {
            box-shadow: 0 0 0 0 #ffffff;
        }

        #sppb-addon-wrapper-1632747083968 {
            width: 50%;
        }

        #sppb-addon-1632747083968 {
            box-shadow: 0 0 0 0 #ffffff;
        }

        @media (min-width: 768px) and (max-width:991px) {
            #sppb-addon-wrapper-1632747083968 {
                width:100%;
            }
        }

        @media (max-width: 767px) {
            #sppb-addon-wrapper-1632747083968 {
                width:100%;
            }
        }

        #sppb-addon-1632747083968 .vacancies .sppb-panel-title {
            font-size: 18px;
            font-family: 'Montserrat', sans-serif;
        }

        #sppb-addon-1632747083968 .sppb-panel-modern>.sppb-panel-heading {
            background: transparent;
            color: #242424;
        }

        #sppb-addon-1632747083968 .sppb-panel-modern {
            border-left: 0;
            border-right: 0;
            border-bottom: 0;
        }

        #sppb-addon-1632747083968 #sppb-addon-wrapper-1632747083968 {
            margin: auto;
        }

        #sppb-addon-1632747083968 .sppb-panel-custom .sppb-panel-heading {
            letter-spacing: 0px;
        }

        #sppb-addon-wrapper-1632747083979 {
            margin: 50px 0px 50px 0px;
        }

        #sppb-addon-1632747083979 {
            box-shadow: 0 0 0 0 #ffffff;
        }

        #sppb-addon-1632747083979 .blue-underline:before {
            display: none;
        }

        #sppb-addon-1632747083979 h2.sppb-addon-title {
            margin: 0px 0px 50px 0px;
            text-transform: none;
            padding: 0px 0px 0px 0px;
        }

        #sppb-addon-wrapper-1633359892306 {
            margin: 0px 0px 0px 0px;
        }

        #sppb-addon-1633359892306 {
            box-shadow: 0 0 0 0 #ffffff;
            padding: 0px 0px 0px 0px;
        }

        #sppb-addon-1633359892306 .sppb-carousel-extended-nav-control .nav-control {
            height: 60px;
            line-height: 60px;
            width: 60px;
        }

        #sppb-addon-1633359892306 .sppb-carousel-extended-dots ul li {
            height: 4px;
            line-height: 4px;
            width: 25px;
        }

        #sppb-addon-1633359892306 .sppb-carousel-extended-item-overlay {
            background: -webkit-linear-gradient(125deg, rgba(59, 25, 208, 0.5) 2%, rgba(255, 79, 226, 0.5) 99%) transparent;
            background: linear-gradient(125deg, rgba(59, 25, 208, 0.5) 2%, rgba(255, 79, 226, 0.5) 99%) transparent;
        }

        #sppb-addon-1633359892306 .sppb-carousel-extended-heading {
            letter-spacing: 0px;
        }

        #sppb-addon-1633359892306 .sppb-carousel-extended-subheading {
            letter-spacing: 0px;
        }

        #sppb-addon-1633359892306 .sppb-carousel-extended-description {
            letter-spacing: 0px;
        }

        #sppb-addon-1633359892306 .sppb-carousel-extended-nav-control {
            top: -60px;
        }

        @media (min-width: 768px) and (max-width:991px) {
            #sppb-addon-1633359892306 .sppb-carousel-extended-nav-control .nav-control {
                height:60px;
                line-height: 60px;
                width: 60px;
            }
        }

        @media (max-width: 767px) {
            #sppb-addon-1633359892306 .sppb-carousel-extended-nav-control .nav-control {
                height:60px;
                line-height: 60px;
                width: 60px;
            }
        }

        body {
            font-family: 'Roboto', sans-serif;
            font-size: 18px;
            font-weight: 400;
            text-decoration: none;
        }

        h1 {
            font-family: 'Montserrat', sans-serif;
            font-size: 30px;
            font-weight: 600;
            text-decoration: none;
        }

        h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 26px;
            font-weight: 600;
            text-decoration: none;
        }

        h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 24px;
            font-weight: 500;
            text-decoration: none;
        }

        .sp-megamenu-parent > li > a, .sp-megamenu-parent > li > span, .sp-megamenu-parent .sp-dropdown li.sp-menu-item > a {
            font-family: 'Montserrat', sans-serif;
            font-weight: 500;
            text-decoration: none;
        }

        .logo-image {
            height: 45px;
        }

        .logo-image-phone {
            height: 45px;
        }

        #sp-top-bar {
            padding: 10px 50px;
        }

        #sp-bottom {
            background-color: #001933;
        }

        #sp-footer {
            background-color: #001933;
        }
    </style>

<script>

    // 1. Что за элемент реально получает клик
    document.addEventListener('click', function(e){
        console.log('TARGET:', e.target);
        console.log('CLOSEST .wjcallback-link:', e.target.closest('.wjcallback-link'));
    }, true);

    // 2. Есть ли уже ваш обработчик? Проверим, срабатывает ли capture
    document.addEventListener('click', function(e){
        if (e.target.closest('.wjcallback-link')) {
            console.log('CAPTURE HIT — мой обработчик жив');
        }
    }, true);

</script>

<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>