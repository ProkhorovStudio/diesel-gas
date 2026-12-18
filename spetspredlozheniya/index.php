<?
require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/header.php");
$APPLICATION->SetPageProperty("description", "Специальные предложения по монтажу газодизеля на тягач. Акции и скидки для новых и постоянных клиентов. Условия и сроки действия маркетинговых программ");
$APPLICATION->SetPageProperty("title", "Скидки, спецпредложения и акции по установке газодизеля на тягач");
$APPLICATION->SetTitle("Спецпредложения");
?>

                <?$APPLICATION->IncludeComponent(
	"bitrix:news", 
	"specpost", 
	array(
		"ADD_ELEMENT_CHAIN" => "N",
		"ADD_SECTIONS_CHAIN" => "N",
		"AJAX_MODE" => "N",
		"AJAX_OPTION_ADDITIONAL" => "",
		"AJAX_OPTION_HISTORY" => "N",
		"AJAX_OPTION_JUMP" => "N",
		"AJAX_OPTION_STYLE" => "Y",
		"BROWSER_TITLE" => "-",
		"CACHE_FILTER" => "N",
		"CACHE_GROUPS" => "Y",
		"CACHE_TIME" => "36000000",
		"CACHE_TYPE" => "A",
		"CHECK_DATES" => "Y",
		"DETAIL_ACTIVE_DATE_FORMAT" => "d.m.Y",
		"DETAIL_DISPLAY_BOTTOM_PAGER" => "Y",
		"DETAIL_DISPLAY_TOP_PAGER" => "N",
		"DETAIL_FIELD_CODE" => array(
			0 => "",
			1 => "",
		),
		"DETAIL_PAGER_SHOW_ALL" => "Y",
		"DETAIL_PAGER_TEMPLATE" => "",
		"DETAIL_PAGER_TITLE" => "Страница",
		"DETAIL_PROPERTY_CODE" => array(
			0 => "",
			1 => "",
		),
		"DETAIL_SET_CANONICAL_URL" => "N",
		"DISPLAY_BOTTOM_PAGER" => "Y",
		"DISPLAY_DATE" => "Y",
		"DISPLAY_NAME" => "Y",
		"DISPLAY_PICTURE" => "Y",
		"DISPLAY_PREVIEW_TEXT" => "Y",
		"DISPLAY_TOP_PAGER" => "N",
		"HIDE_LINK_WHEN_NO_DETAIL" => "N",
		"IBLOCK_ID" => "8",
		"IBLOCK_TYPE" => "pages",
		"INCLUDE_IBLOCK_INTO_CHAIN" => "N",
		"LIST_ACTIVE_DATE_FORMAT" => "d.m.Y",
		"LIST_FIELD_CODE" => array(
			0 => "PREVIEW_TEXT",
			1 => "DETAIL_TEXT",
			2 => "",
		),
		"LIST_PROPERTY_CODE" => array(
			0 => "",
			1 => "",
		),
		"MESSAGE_404" => "",
		"META_DESCRIPTION" => "-",
		"META_KEYWORDS" => "-",
		"NEWS_COUNT" => "20",
		"PAGER_BASE_LINK_ENABLE" => "N",
		"PAGER_DESC_NUMBERING" => "N",
		"PAGER_DESC_NUMBERING_CACHE_TIME" => "36000",
		"PAGER_SHOW_ALL" => "N",
		"PAGER_SHOW_ALWAYS" => "N",
		"PAGER_TEMPLATE" => ".default",
		"PAGER_TITLE" => "Новости",
		"PREVIEW_TRUNCATE_LEN" => "",
		"SEF_MODE" => "Y",
		"SET_LAST_MODIFIED" => "N",
		"SET_STATUS_404" => "N",
		"SET_TITLE" => "Y",
		"SHOW_404" => "N",
		"SORT_BY1" => "ACTIVE_FROM",
		"SORT_BY2" => "SORT",
		"SORT_ORDER1" => "DESC",
		"SORT_ORDER2" => "ASC",
		"STRICT_SECTION_CHECK" => "N",
		"USE_CATEGORIES" => "N",
		"USE_FILTER" => "N",
		"USE_PERMISSIONS" => "N",
		"USE_RATING" => "N",
		"USE_RSS" => "N",
		"USE_SEARCH" => "N",
		"USE_SHARE" => "N",
		"COMPONENT_TEMPLATE" => "specpost",
		"SEF_FOLDER" => "/spetspredlozheniya/",
		"SEF_URL_TEMPLATES" => array(
			"news" => "",
			"section" => "",
			"detail" => "#ELEMENT_CODE#/",
		)
	),
	false
);?>

    <style>
        .dn {
            display: none !important
        }

        .tac {
            text-align: center !important
        }

        .mlra {
            margin-left: auto !important;
            margin-right: auto !important
        }

        .sp-menu-item.sp-has-child {
            color: #10316B;
            cursor: pointer
        }

        .show-more-wrap_content {
            -webkit-transition: all .5s ease;
            transition: all .5s ease;
            padding-top: 8px;
            max-height: 200px;
            overflow: hidden;
        }

        .show-more-wrap_bg {
            position: relative;
            margin-top: -60px;
            background: -webkit-gradient(linear, left bottom, left top, from(#fff), color-stop(80%, rgba(255, 255, 255, 0)));
            background: linear-gradient(0deg, #fff 0%, rgba(255, 255, 255, 0) 80%);
            padding-top: 40px;
        }

        @media (min-width: 992px) {
            .mt5px_l, .mt5px_ml, .mt5px {
                margin-top: 5px !important;
            }
        }

        .show-more-wrap_btn {
            position: relative;
            padding: 5px 30px 5px 10px;
            padding-right: 35px;
            font-size: 12px;
        }

        .seebtn {
            -webkit-transition: all .3s ease;
            -webkit-box-shadow: 0 0px 1px 0 rgb(0 0 0 / 10%);
            display: inline-block;
            transition: all .3s ease;
            cursor: pointer;
            box-shadow: 0 0px 1px 0 rgb(0 0 0 / 10%);
            border-radius: 2px;
            padding: 11px 25px;
            font-weight: 500;
            font-size: 1rem;
            text-align: center;
        }

        .seebtn.seebtn--bordered {
            -webkit-box-shadow: 0px 0px 2px #222;
            box-shadow: 0px 0px 2px #222;
            background: none;
            color: #666;
            font-weight: 700;
            text-transform: uppercase;
        }

        .show-more-wrap_btn:after {
            display: block;
            position: absolute;
            top: calc(50% - 7px);
            right: 10px;
            background-image: url(/src/icons/chevron-down.svg);
            background-position: center center;
            background-size: 16px;
            background-repeat: no-repeat;
            width: 14px;
            height: 14px;
            content: '';
        }

        .seebtn:hover {
            -webkit-transform: translateY(-2px);
            -webkit-transition: all 0.3s ease;
            -webkit-box-shadow: 0 1px 9px 0 rgb(0 0 0 / 40%);
            transform: translateY(-2px);
            z-index: 1;
            transition: all 0.3s ease;
            box-shadow: 0 1px 9px 0 rgb(0 0 0 / 40%);
            color: var(--primary-text-color);
        }

        label.seebtn.show-more-wrap_btn:hover {
            background: #fff;
            color: var(--primary);
        }

        .seebtn.seebtn--bordered:hover {
            -webkit-box-shadow: 0px 2px 10px #666;
            -webkit-transition: all 0.3s ease;
            opacity: 0.8;
            transition: all 0.3s ease;
            box-shadow: 0px 2px 10px #666;
            background: var(--primary);
            color: #fff;
        }

        .show-more-wrap_input:checked ~ .show-more-wrap_label {
            display: none;
        }

        .show-more-wrap_input:checked ~ .show-more-wrap_content {
            max-height: 1000px;
        }
    </style>
<? require($_SERVER["DOCUMENT_ROOT"] . "/bitrix/footer.php"); ?>