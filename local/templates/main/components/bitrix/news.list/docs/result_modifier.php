<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

function get_size( $bytes )
{
    if ( $bytes < 1000 * 1024 ) {
        return number_format( $bytes / 1024, 2 ) . " KB";
    }
    elseif ( $bytes < 1000 * 1048576 ) {
        return number_format( $bytes / 1048576, 2 ) . " MB";
    }
    elseif ( $bytes < 1000 * 1073741824 ) {
        return number_format( $bytes / 1073741824, 2 ) . " GB";
    }
    else {
        return number_format( $bytes / 1099511627776, 2 ) . " TB";
    }
}


foreach ($arResult["ITEMS"] as &$arItem){
    if($arItem['PROPERTIES']['ATT_PDF']['VALUE']){
        $arItem['LINK'] = CFile::getPath($arItem['PROPERTIES']['ATT_PDF']['VALUE']);
        $fileInfo = CFile::GetFileArray($arItem['PROPERTIES']['ATT_PDF']['VALUE']);
        if($fileInfo){
            $arItem['SIZE'] = get_size($fileInfo['FILE_SIZE']);
        }
    }
}

