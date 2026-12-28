<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetPageProperty("title", "О КОМПАНИИ");
$APPLICATION->SetTitle("О компании");
?>
    <div id="sp-page-builder" class="sp-page-builder  page-2">
        <div class="page-content">
            <div id="section-id-1596831027944" class="sppb-section">
                <div class="sppb-container-inner">
                    <div class="sppb-row">
                        <div class="sppb-col-md-6" id="column-wrap-id-1596831027942">
                            <div id="column-id-1596831027942" class="sppb-column">
                                <div class="sppb-column-addons">
                                    <div id="sppb-addon-wrapper-1596831027921" class="sppb-addon-wrapper">
                                        <div id="sppb-addon-1596831027921" class="clearfix ">
                                            <div class="sppb-addon sppb-addon-header blue-underline sppb-text-left"><h2
                                                        class="sppb-addon-title">О КОМПАНИИ</h2></div>
                                        </div>
                                    </div>
                                    <div id="sppb-addon-wrapper-1597678595266" class="sppb-addon-wrapper">
                                        <div id="sppb-addon-1597678595266" class="clearfix ">
                                            <div class="sppb-addon sppb-addon-text-block  ">
                                                <div class="sppb-addon-content">
                                                    <?$APPLICATION->IncludeComponent(
                                                        "bitrix:main.include",
                                                        "",
                                                        Array(
                                                        "AREA_FILE_SHOW" => "file",
                                                        "AREA_FILE_SUFFIX" => "inc",
                                                        "EDIT_TEMPLATE" => "",
                                                        "PATH" => "/include/company/desc1.php"
                                                        )
                                                   );?>
                                                    
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="sppb-col-md-6" id="column-wrap-id-1596831027943">
                            <div id="column-id-1596831027943" class="sppb-column">
                                <div class="sppb-column-addons">
                                    <div id="row-year" class="sppb-section">
                                        <div class="sppb-container-inner">
                                            <div class="sppb-row">
                                                <div class="sppb-col-md-12" id="column-wrap-id-1597678595225">
                                                    <div id="column-id-1597678595225" class="sppb-column">
                                                        <div class="sppb-column-addons">
                                                            <?$APPLICATION->IncludeComponent(
	"bitrix:news.list", 
	"history-year", 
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
		"IBLOCK_ID" => "6",
		"IBLOCK_TYPE" => "pages",
		"INCLUDE_IBLOCK_INTO_CHAIN" => "Y",
		"INCLUDE_SUBSECTIONS" => "Y",
		"MESSAGE_404" => "",
		"NEWS_COUNT" => "30",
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
			0 => "ATT_NAME",
			1 => "",
		),
		"SET_BROWSER_TITLE" => "Y",
		"SET_LAST_MODIFIED" => "N",
		"SET_META_DESCRIPTION" => "Y",
		"SET_META_KEYWORDS" => "Y",
		"SET_STATUS_404" => "N",
		"SET_TITLE" => "Y",
		"SHOW_404" => "N",
		"SORT_BY1" => "ACTIVE_FROM",
		"SORT_BY2" => "SORT",
		"SORT_ORDER1" => "DESC",
		"SORT_ORDER2" => "ASC",
		"STRICT_SECTION_CHECK" => "N",
		"COMPONENT_TEMPLATE" => "history-year"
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
    </div>
    <style>
        .sp-page-builder .page-content #section-id-1596831027944 {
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

        @media (min-width: 768px) and (max-width:991px) {
            .sp-page-builder .page-content #section-id-1596831027944 {
                padding-top:50px;
                padding-right: 50px;
                padding-bottom: 50px;
                padding-left: 50px;
            }
        }

        @media (max-width: 767px) {
            .sp-page-builder .page-content #section-id-1596831027944 {
                padding-top:50px;
                padding-right: 0px;
                padding-bottom: 0px;
                padding-left: 0px;
            }
        }

        #column-id-1596831027942 {
            box-shadow: 0 0 0 0 #fff;
        }

        @media (max-width: 767px) {
            #column-id-1596831027942 {
                padding-top:0px;
                padding-right: 0px;
                padding-bottom: 0px;
                padding-left: 0px;
            }
        }

        #sppb-addon-wrapper-1596831027921 {
            margin: 0px 0px 0px 0px;
        }

        #sppb-addon-1596831027921 {
            box-shadow: 0 0 0 0 #ffffff;
        }

        #sppb-addon-1596831027921 h2.sppb-addon-title {
            margin: 0px 0px 50px 0px;
            text-transform: none;
            padding: 0px 0px 0px 0px;
        }

        #sppb-addon-wrapper-1597678595266 {
            margin: 0px 30px 30px 0px;
        }

        #sppb-addon-1597678595266 {
            box-shadow: 0 0 0 0 #ffffff;
        }

        #column-id-1596831027943 {
            box-shadow: 0 0 0 0 #fff;
        }

        @media (max-width: 767px) {
            #column-id-1596831027943 {
                padding-top:0px;
                padding-right: 0px;
                padding-bottom: 0px;
                padding-left: 0px;
            }
        }

        .sp-page-builder .page-content #row-year {
            overflow-x: hidden;
            overflow-y: auto;
            padding-top: 50px;
            padding-right: 0px;
            padding-bottom: 50px;
            padding-left: 0px;
            margin-top: 0px;
            margin-right: 0px;
            margin-bottom: 0px;
            margin-left: 0px;
            box-shadow: 0 0 0 0 #ffffff;
        }

        #column-id-1597678595225 {
            box-shadow: 0 0 0 0 #fff;
        }

        #sppb-addon-wrapper-1597678595205 {
            margin: 0px 0px 75px 0px;
        }

        #sppb-addon-1597678595205 {
            box-shadow: 0 0 0 0 #ffffff;
        }

        #sppb-addon-wrapper-1597678595232 {
            margin: 0px 0px 75px 0px;
        }

        #sppb-addon-1597678595232 {
            box-shadow: 0 0 0 0 #ffffff;
        }

        #sppb-addon-wrapper-1597678595241 {
            margin: 0px 0px 75px 0px;
        }

        #sppb-addon-1597678595241 {
            box-shadow: 0 0 0 0 #ffffff;
        }

        #sppb-addon-wrapper-1597773644855 {
            margin: 0px 0px 75px 0px;
        }

        #sppb-addon-1597773644855 {
            box-shadow: 0 0 0 0 #ffffff;
        }

        #sppb-addon-wrapper-1598388740030 {
            margin: 0px 0px 75px 0px;
        }

        #sppb-addon-1598388740030 {
            box-shadow: 0 0 0 0 #ffffff;
        }

        #sppb-addon-wrapper-1597690042506 {
            margin: 0px 0px 75px 0px;
        }

        #sppb-addon-1597690042506 {
            box-shadow: 0 0 0 0 #ffffff;
        }

        #sppb-addon-wrapper-1598388740039 {
            margin: 0px 0px 75px 0px;
        }

        #sppb-addon-1598388740039 {
            box-shadow: 0 0 0 0 #ffffff;
        }

        #sppb-addon-wrapper-1598388740048 {
            margin: 0px 0px 75px 0px;
        }

        #sppb-addon-1598388740048 {
            box-shadow: 0 0 0 0 #ffffff;
        }

        #sppb-addon-wrapper-1598388740057 {
            margin: 0px 0px 75px 0px;
        }

        #sppb-addon-1598388740057 {
            box-shadow: 0 0 0 0 #ffffff;
        }

        #sppb-addon-wrapper-1598388740066 {
            margin: 0px 0px 75px 0px;
        }

        #sppb-addon-1598388740066 {
            box-shadow: 0 0 0 0 #ffffff;
        }

        #sppb-addon-wrapper-1598388740075 {
            margin: 0px 0px 75px 0px;
        }

        #sppb-addon-1598388740075 {
            box-shadow: 0 0 0 0 #ffffff;
        }

        #sppb-addon-wrapper-1641809577496 {
            margin: 0px 0px 0px 0px;
        }

        #sppb-addon-1641809577496 {
            box-shadow: 0 0 0 0 #ffffff;
        }

        #sppb-addon-wrapper-1745405274667 {
            margin: 0px 0px 0px 0px;
        }

        #sppb-addon-1745405274667 {
            box-shadow: 0 0 0 0 #ffffff;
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
    </style>
<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>