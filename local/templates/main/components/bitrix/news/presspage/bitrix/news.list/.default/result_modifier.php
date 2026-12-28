<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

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

foreach ($arResult['ITEMS'] as &$arItem) {
    $categoryData = CIBlockSection::GetByID($arItem['IBLOCK_SECTION_ID']);

    if($arCategory = $categoryData->GetNext()){
        $arItem['CATEGORY']['NAME'] = $arCategory['NAME'];
        $arItem['CATEGORY']['URL'] = $arCategory['SECTION_PAGE_URL'];
    }


    if (!empty($arItem['DETAIL_TEXT'])) {
        $cleanText = strip_tags($arItem['DETAIL_TEXT']); // Удаляем HTML
        $arItem['PREVIEW'] = mb_strimwidth($cleanText, 0, 88, '...', 'UTF-8');
    }
    
    if (!empty($arItem['PROPERTIES']['ATT_DATA_PUBLIC']['VALUE'])) {
        $currentDate = $arItem['PROPERTIES']['ATT_DATA_PUBLIC']['VALUE'];
        $timestamp = MakeTimeStamp( $currentDate, "DD.MM.YYYY");
        $arItem['PUBLIC_DATE'] = FormatDate("j F Y", $timestamp); 
        $arItem['DATE'] = FormatDate("Y-m-j", $timestamp);;
    }
}

unset($categoryData,$arCategory);


?>