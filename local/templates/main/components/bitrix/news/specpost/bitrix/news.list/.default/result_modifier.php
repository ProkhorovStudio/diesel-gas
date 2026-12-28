<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

foreach ($arResult["ITEMS"] as $key => $arItem) {
    if (!empty($arItem['PREVIEW_TEXT'])) {
        $cleanText = strip_tags($arItem['PREVIEW_TEXT']); // Удаляем HTML
        $arResult["ITEMS"][$key]['PREVIEW'] = mb_strimwidth($cleanText, 0, 88, '...', 'UTF-8');
    }
}
