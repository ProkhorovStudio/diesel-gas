<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

foreach ($arResult["ITEMS"] as $key => $arItem) {
    if (!empty($arItem['DETAIL_TEXT'])) {
        $cleanText = strip_tags($arItem['DETAIL_TEXT']); // Удаляем HTML
        $arResult["ITEMS"][$key]['PREVIEW'] = mb_strimwidth($cleanText, 0, 88, '...', 'UTF-8');
    }
    
    if (!empty($arItem['PROPERTIES']['ATT_DATA_PUBLIC']['VALUE'])) {
        $currentDate = $arItem['PROPERTIES']['ATT_DATA_PUBLIC']['VALUE'];
        $timestamp = MakeTimeStamp( $currentDate, "DD.MM.YYYY");
        $arResult["ITEMS"][$key]['PUBLIC_DATE'] = FormatDate("j F Y", $timestamp); 
        $arResult["ITEMS"][$key]['DATE'] = FormatDate("Y-m-j ", $timestamp);;
    }
}