<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();

foreach($arResult["ITEMS"] as &$arItem){

    if($arItem['PROPERTIES']['REGIONS']){
        $resultRegion = CIBlockElement::GetByID($arItem['PROPERTIES']['REGIONS']['VALUE']);
        if($ar_res = $resultRegion->GetNext())
            $arItem['OBLAST'] = $ar_res['NAME'];
    }



    $position = $arItem['PROPERTIES']['ATT_POSITION']['VALUE'];
    if(isset($position) && $position == 'Справа'){
        $arResult['RIGHT'][] = $arItem;
    }
    if(isset($position) && $position == 'Слева'){
        $arResult['LEFT'][] = $arItem;
    }

    unset($position);

}