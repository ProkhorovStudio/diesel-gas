<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
/** @var array $arParams */
/** @var array $arResult */
/** @global CMain $APPLICATION */
/** @global CUser $USER */
/** @global CDatabase $DB */
/** @var CBitrixComponentTemplate $this */
/** @var string $templateName */
/** @var string $templateFile */
/** @var string $templateFolder */
/** @var string $componentPath */

/** @var CBitrixComponent $component */

use Bitrix\Main\Localization\Loc;

?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet"/>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script>
<div class="">
<? ob_start(); ?>

<div id="dealers_map" class="placemark__wrapper">
        <button class="placemark__balloon-close js-map-balloon-close">
            <svg width="16" height="16" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg"><path d="M3.293 3.293a1 1 0 0 0 0 1.414L6.586 8l-3.293 3.293a1 1 0 0 0 1.414 1.414L8 9.414l3.293 3.293a1 1 0 0 0 1.414-1.414L9.414 8l3.293-3.293a1 1 0 1 0-1.414-1.414L8 6.586 4.707 3.293a1 1 0 0 0-1.414 0z" fill="currentColor"></path></svg>
        </button>
    <div class="placemark__content">
       <!-- <div class="img_wrap [if properties.image]fullimage[endif]">
            <img src="$[properties.image]" class="placemarker_image">
        </div>-->
        <div class="cnt_wrap">
            <div class="placemark__title_new">$[properties.name]</div>
            <!--[if properties.type_text]
                <div class="types">
                    $[properties.type_text]
                </div>
            [endif]-->
            [if properties.address]
            <div class="placemark__row adress_row">
                 <div class="placemark__item">
                    <span class="placemark__text">Адрес:&nbsp $[properties.address]</span></div>
            </div>
            [endif]

            [if properties.type_work]
            <div class="placemark__row phone_row">
                <div class="placemark__item">Виды работ:&nbsp <span>$[properties.type_work]</span></div>
            </div>
            [endif]

            [if properties.phone]
            <div class="placemark__row phone_row">
                <div class="placemark__item">Телефон:&nbsp <a class="placemark__text phone_link" href="tel:$[properties.phone_link]">$[properties.phone]</a></div>
            </div>
            [endif]

            [if properties.email]
            <div class="placemark__row phone_row">
                <div class="placemark__item">Email:&nbsp <a class="placemark__text phone_link" href="mailTo:$[properties.email]">$[properties.email]</a></div>
            </div>
            [endif]

            <?/*[if properties.site]
            <div class="placemark__row">
                <a class="button button--medium" href="$[properties.site_link]">
                    <?= Loc::GetMessage("SITE_LINK_PAGE") ?>
                </a>
            </div>
            [endif]
            */?>
            <!--[if properties.site_page]
            <div class="placemark__row">
                <a class="link_site_page" href="$[properties.site_page]">
                    <?= Loc::GetMessage("SITE_LINK_PAGE") ?>
                </a>
            </div>
            [endif]-->
        </div>
    </div>


</div>
<? $balloonContentLayout = trim(ob_get_clean());?>

<div id="dealers_map" class="form map-sorting mb-m ">
    <div class="g-row g-row_middle g-row_l-wrap">
       <!-- <div class="g-col g-col_l-33 g-col_t-100">
            <div class="text-nowrap h1 map-sorting__title">Дилерская сеть</div>
        </div> -->
        <div class="g-col g-col_full map-sorting__select g-col_l-66 g-col_t-100">
            <div class="form__wrapper js-input-wrapper">
                <label class="form__label js-input-label"> <!--Выберите город--> </label>
                <div class="form-select">
                    <select name="searchtext" class=" js-regions" data-placeholder="Выберите город">


                        <option value="0">Все области</option>
                        <? foreach ($arResult["REGIONS_SELECT"] as $keyType => $region): ?>
                            <option value="<?= $keyType ?>"
                                    data-office-type="<?=join(',', $region['OFFICE_TYPE']);?>">
                                    <?=$region['NAME']?>
                             </option>
                        <? endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
        <?/* foreach ($arResult['TYPE_POINT_LIST'] as $keyType => $type): ?>
            <div class="g-col g-col_l-33 g-col_s-100">
                <div class="form__wrapper">
                    <label class="form-checkbox filter-block__button-pre-filtr-block__element">
                        <input class = "js-office-type" name="type-point-<?= $keyType ?>" id="type-point-<?= $keyType ?>" type="checkbox"
                               data-value="<?= $keyType ?>" <?= in_array($keyType, $arParams["OFFICE_TYPE"]) ? 'checked' : ''; ?>>

                        <span class="form-checkbox__wrapper">
                        <span class="form-checkbox__icon">
                            <svg>
                                <use xlink:href="#icon-check"></use>
                            </svg>
                        </span>
                        <span class="form-checkbox__text"><?= $type ?></span>
                    </span>
                    </label>
                </div>
            </div>
        <? endforeach; */?>

    </div>
</div>

<script type="text/javascript">
    gMapInit.init(<?=CUtil::PhpToJSObject([
        'arParams' => $arParams,
        'pins' => $arResult['PINS'],
        'center' => $arResult['MAP_COORDINATES_CENTER'],
        'zoom' => 5,
        'needUpdateCenter' => $GLOBALS[$arParams['FILTER_NAME'] . '_SET_MAP_CENTER'] == 'Y' ? true : false,
        'mapSelector' => '#location-map',
        'clusterIcons' => $templateFolder . '/img/cluster.svg',
        'iconImageHref' => $templateFolder . '/img/italgas_map.svg',
        'balloonContentLayout' => $balloonContentLayout,
    ])?>);
</script>
<div id="location-map" class="map"></div>

</div>