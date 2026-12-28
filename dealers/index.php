<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetPageProperty("description", "Где искать сервисы по установке ГБО на грузовики. Европейские газодизельные системы в России от официального дилера. Какие грузовые авто можно перевести на метан. Виды услуг центров установки ГБО на грузовой транспорт");
$APPLICATION->SetPageProperty("title", "Все дилерские центры установки газодизеля на грузовой транспорт в России");
$APPLICATION->SetTitle("НАШИ ДИЛЕРЫ");
?>
    <div class="sp-module-content-top clearfix">
        <div class="sp-module ">
            <div class="sp-module-content">
                <div class="custom">
                    <div class="text-before-map">
                        <?$APPLICATION->IncludeComponent(
                            "bitrix:main.include",
                            "",
                            Array(
                            "AREA_FILE_SHOW" => "file",
                            "AREA_FILE_SUFFIX" => "inc",
                            "EDIT_TEMPLATE" => "",
                            "PATH" => "/include/dealers/desc1.php"
                            )
                       );?>
                    </div>
                </div>
            </div>
        </div>
        <div id="sp-page-builder" class="sp-page-builder dealers page-7">


            <div class="page-content">
                <!--<div id="section-id-1605769390132" class="sppb-section">
                    <div class="sppb-container-inner">
                        <div class="sppb-row">
                            <div class="sppb-col-md-12" id="column-wrap-id-1605769390131">
                                <div id="column-id-1605769390131" class="sppb-column">
                                    <div class="sppb-column-addons">
                                        <div id="sppb-addon-wrapper-1605769390135" class="sppb-addon-wrapper">
                                            <div id="sppb-addon-1605769390135" class="clearfix ">
                                                <div class="sppb-addon sppb-addon-raw-html ">
                                                    <div class="sppb-addon-content">
                                                        <p>&nbsp;</p>
                                                        <p></p>
                                                        <script type="text/javascript" charset="utf-8" async src="https://api-maps.yandex.ru/services/constructor/1.0/js/?um=constructor%3Ab821e3d6eb90759b7369b96c434db9e10827cb0e2d05a9677dff0e4c0e0087c6&amp;width=100%25&amp;height=591&amp;lang=ru_RU&amp;scroll=true"></script>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div id="sppb-addon-wrapper-1655391243012" class="sppb-addon-wrapper">
                                            <div id="sppb-addon-1655391243012" class="clearfix ">
                                                <div class="sppb-addon sppb-addon-raw-html ">
                                                    <div class="sppb-addon-content">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="sppb-col-md-12" id="column-wrap-id-1655389986032">
                                <div id="column-id-1655389986032" class="sppb-column">
                                    <div class="sppb-column-addons"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
                <section id="section-id-1655390106103" class="sppb-section">
                    <div class="before-dealers-map">
                        <div class="sppb-row">
                            <div class="sppb-col-md-12" id="column-wrap-id-1655390106102">
                                <div id="column-id-1655390106102" class="sppb-column">
                                    <div class="sppb-column-addons">
                                        <div id="sppb-addon-wrapper-1655390001035" class="sppb-addon-wrapper">
                                            <div id="sppb-addon-1655390001035" class="clearfix ">
                                                <div class="sppb-addon sppb-addon-text-block  ">
                                                    <div class="sppb-addon-content"><br>
                                                    <?$APPLICATION->IncludeComponent(
                                                        "bitrix:main.include",
                                                        "",
                                                        Array(
                                                        "AREA_FILE_SHOW" => "file",
                                                        "AREA_FILE_SUFFIX" => "inc",
                                                        "EDIT_TEMPLATE" => "",
                                                        "PATH" => "/include/dealers/desc2.php"
                                                        )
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
                </section>
                <?$APPLICATION->IncludeComponent(
                    "prokhorov:map.services",
                    "",
                    Array(
                        "CACHE_TIME" => "3600000",
                        "CACHE_TYPE" => "A",
                        "IBLOCK_ID" => "13",
                        "IBLOCK_TYPE" => "dealers",
                        "OFFICE_TYPE" => array()
                    )
                );?>
     <div id="dillers_collection" class="sppb-section">
         <div class="sppb-container-inner">
             <div class="sppb-row">


                 <? $APPLICATION->IncludeComponent(
	"bitrix:news.list", 
	"dealers_new", 
	array(
		"ACTIVE_DATE_FORMAT" => "d.m.Y",
		"ADD_SECTIONS_CHAIN" => "Y",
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
		"IBLOCK_ID" => "13",
		"IBLOCK_TYPE" => "dealers",
		"INCLUDE_IBLOCK_INTO_CHAIN" => "Y",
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
			0 => "EMAIL",
			1 => "ADDRESS",
			2 => "ATT_POSITION",
			3 => "PHONE",
			4 => "EMAIL",
			5 => "",
			6 => "PHONE",
			7 => "",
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
		"COMPONENT_TEMPLATE" => "dealers_new"
	),
	false
);?>
             </div>
         </div>
     </div>


                <div id="section-id-1601234624055" class="sppb-section">
                    <div class="sppb-container-inner">
                        <div class="sppb-row">
                            <div class="sppb-col-md-6" id="column-wrap-id-1601234624056">
                                <div id="column-id-1601234624056" class="sppb-column">
                                    <div class="sppb-column-addons">
                                        <div id="sppb-addon-wrapper-1601234624057" class="sppb-addon-wrapper">
                                            <div id="sppb-addon-1601234624057" class="clearfix ">
                                                <div class="sppb-addon sppb-addon-header blue-underline sppb-text-left">
                                                    <h2 class="sppb-addon-title">Хотите стать дилером?</h2></div>
                                            </div>
                                        </div>
                                        <div id="sppb-addon-wrapper-1601234624058" class="sppb-addon-wrapper">
                                            <div id="sppb-addon-1601234624058" class="clearfix ">
                                                <div class="sppb-addon sppb-addon-text-block  ">
                                                    <div class="sppb-addon-content">Заполните форму, и мы направим на
                                                        Ваш адрес пакет документов, необходимых для заполнения.
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="sppb-col-md-6" id="column-wrap-id-1601234624059">
                                <div id="column-id-1601234624059" class="sppb-column">
                                    <div class="sppb-column-addons">
                                        <div id="sppb-addon-wrapper-1625178187566" class="sppb-addon-wrapper">
                                            <div id="sppb-addon-1625178187566" class="clearfix ">
                                                <div class="sppb-addon sppb-addon-module ">
                                                    <div class="sppb-addon-content">
                                                        <div id="WJCForm129" class="wjcallbackform embeddedform dealers"
                                                             data-id="129" data-itemid="182">
                                                            <div class="wjcallbackform-wrapper message-container">
                                                                <form method="post" action="" class="form-validate">


                                                                    <div class="modal-body message-container">


                                                                        <div class="inputcont name">
                                                                            <input type="text" placeholder="Имя *"
                                                                                   value=""
                                                                                   class="inputbox required form-control"
                                                                                   data-error="Укажите ваше имя"
                                                                                   id="WJCForm129_name"
                                                                                   name="NAME" required>
                                                                        </div>
                                                                        <div class="inputcont company">
                                                                            <input type="text" placeholder="Компания"
                                                                                   value=""
                                                                                   class="inputbox form-control"
                                                                                   data-error="" id="WJCForm129_company"
                                                                                   name="COMPANY">
                                                                        </div>

                                                                        <div class="inputcont town">
                                                                            <input type="text" placeholder="Город"
                                                                                   value=""
                                                                                   class="inputbox form-control"
                                                                                   data-error="" id="WJCForm129_town"
                                                                                   name="CITY">
                                                                        </div>


                                                                        <div class="inputcont email">
                                                                            <input type="text" placeholder="Email *"
                                                                                   value=""
                                                                                   class="inputbox required form-control"
                                                                                   data-error="Email не указан или указан в неправильном формате"
                                                                                   id="WJCForm129_email"
                                                                                   name="EMAIL" required>
                                                                        </div>

                                                                        <div class="inputcont comment">
                                                                            <textarea id="WJCForm129_comment" rows="4"
                                                                                      cols="10"
                                                                                      placeholder="Комментарий "
                                                                                      data-error="Добавьте комментарий"
                                                                                      name="TEXT"
                                                                                      class="customer-comment "></textarea>
                                                                        </div>

                                                                        <div class="inputcont">
                                                                            <label id="WJCForm129_tos" class="tos">
                                                                                <span style="margin-top: 12px;display: block;">Отправляя данную форму, я подтверждаю, что ознакомился с <a href="https://diesel-gas.ru/politika-pd/" target="_blank">Политикой в отношении обработки персональных данных (ПДн)</a>  и даю свое <a href="https://diesel-gas.ru/soglasie-pd/" target="_blank">согласие на обработку ПДн</a>,  включая сбор, хранение и использование в целях, указанных в Политике.</span>

                                                                            </label>
                                                                        </div>

                                                                    </div>

                                                                    <div class="modal-footer">
                                                                        <input type="hidden"
                                                                               name="395d5571bff81007eba62bccddf58269"
                                                                               value="1">
                                                                        <button class="btn" type="submit">Отправить
                                                                        </button>
                                                                    </div>

                                                                </form>
                                                            </div>
                                                        </div>


                                                        <script type="text/javascript">
                                                            jQuery(document).ready(function ($) {
                                                                $("#WJCForm129_phone").mask("+7 (999) 999-99-99");
                                                            });
                                                        </script>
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

<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>