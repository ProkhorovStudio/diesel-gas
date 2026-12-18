<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

if($arResult['PROPERTIES']['ATT_GALLERY']['VALUE']){

    $iblock_id = 11;


    $obServ = CIBlockElement::GetList (
        ["ID" => "ASC"],
        ["IBLOCK_ID" => $iblock_id, "ACTIVE" => "Y", "ID" => $arResult['PROPERTIES']['ATT_GALLERY']['VALUE']],
        false,
        false,
        ['PROPERTY_ATT_PHOTO']
    );


    while($arServ = $obServ->GetNext())
    {
        $dataFiles = CFile::GetFileArray($arServ['PROPERTY_ATT_PHOTO_VALUE']);
        $dataImages['TEXT'] = $dataFiles['DESCRIPTION'];
        $dataImages['LINK'] = $dataFiles['SRC'];
        $arResult['GALLERY'][] = $dataImages;
    }

}

unset($dataImages,$dataFiles);




function convertRussianDateWithCurrentTime($russianDate) {
    $months = [
        'января' => 'January', 'февраля' => 'February', 'марта' => 'March',
        'апреля' => 'April', 'мая' => 'May', 'июня' => 'June',
        'июля' => 'July', 'августа' => 'August', 'сентября' => 'September',
        'октября' => 'October', 'ноября' => 'November', 'декабря' => 'December'
    ];

    $englishDate = str_replace(array_keys($months), array_values($months), $russianDate);

    // Получаем текущее время
    $currentTime = date('H:i:s');

    $dateTime = DateTime::createFromFormat('d F Y H:i:s', $englishDate . ' ' . $currentTime);
    $dateTime->setTimezone(new DateTimeZone('Europe/Moscow'));

    return $dateTime->format('Y-m-d');
}

/*if($arResult['PROPERTIES']['ATT_DATA']['VALUE']){
    $arResult['DATE'] = $arResult['PROPERTIES']['ATT_DATA']['VALUE'];
    $arResult['DATE_FORMAT'] = convertRussianDateWithCurrentTime($arResult['PROPERTIES']['ATT_DATA']['VALUE']);
}*/



if (!empty($arResult['PROPERTIES']['ATT_DATA_PUBLIC']['VALUE'])) {
        $currentDate = $arResult['PROPERTIES']['ATT_DATA_PUBLIC']['VALUE'];
        $timestamp = MakeTimeStamp( $currentDate, "DD.MM.YYYY");
        $arResult['PUBLIC_DATE'] = FormatDate("j F Y", $timestamp); 
        $arResult['DATE'] = FormatDate("Y-m-j", $timestamp);;
    }



// сортировку берем из параметров компонента
$arSort = array(
    $arParams["SORT_BY1"]=>$arParams["SORT_ORDER1"],
    $arParams["SORT_BY2"]=>$arParams["SORT_ORDER2"],
);
// выбрать нужно id элемента, его имя и ссылку. Можно добавить любые другие поля, например PREVIEW_PICTURE или PREVIEW_TEXT
$arSelect = array(
    "ID",
    "NAME",
    "DETAIL_PAGE_URL"
);
// выбираем активные элементы из нужного инфоблока. Раскомментировав строку можно ограничить секцией
$arFilter = array (
    "IBLOCK_ID" => $arResult["IBLOCK_ID"],
    "SECTION_CODE" => $arParams["SECTION_CODE"],
    "ACTIVE" => "Y",
    "CHECK_PERMISSIONS" => "Y",
);
// выбирать будем по 1 соседу с каждой стороны от текущего
$arNavParams = array(
    "nPageSize" => 1,
    "nElementID" => $arResult["ID"],
);
$arItems = Array();
$rsElement = CIBlockElement::GetList($arSort, $arFilter, false, $arNavParams, $arSelect);
$rsElement->SetUrlTemplates($arParams["DETAIL_URL"]);
while($obElement = $rsElement->GetNextElement())
    $arItems[] = $obElement->GetFields();
// возвращается от 1го до 3х элементов в зависимости от наличия соседей, обрабатываем эту ситуацию
if(count($arItems) ==3):
    $arResult["TORIGHT"] = Array("NAME"=>$arItems[0]["NAME"], "URL"=>$arItems[0]["DETAIL_PAGE_URL"]);
    $arResult["TOLEFT"] = Array("NAME"=>$arItems[2]["NAME"], "URL"=>$arItems[2]["DETAIL_PAGE_URL"]);
elseif(count($arItems)==2):
    if($arItems[0]["ID"]!=$arResult["ID"])
        $arResult["TORIGHT"] = Array("NAME"=>$arItems[0]["NAME"], "URL"=>$arItems[0]["DETAIL_PAGE_URL"]);
    else
        $arResult["TOLEFT"] = Array("NAME"=>$arItems[1]["NAME"], "URL"=>$arItems[1]["DETAIL_PAGE_URL"]);
endif;
// в $arResult["TORIGHT"] и $arResult["TOLEFT"] лежат массивы с информацией о соседних элементах

?>