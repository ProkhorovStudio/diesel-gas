<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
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
$this->setFrameMode(true);
?>
<div id="sppb-addon-wrapper-1596538432912" class="sppb-addon-wrapper">
    <div id="sppb-addon-1596538432912" class="clearfix ">
        <div class="sppb-addon sppb-carousel-extended sppb-image-carousel-layout2" data-left-arrow="fa-angle-left" data-right-arrow="fa-angle-right" data-arrow="0" data-dots="0" data-image-layout="layout2" data-autoplay="1" data-speed="2500" data-interval="4500" data-margin="10" data-height="120" data-height-sm="120" data-height-xs="120" data-item-number="6" data-item-number-sm="4" data-item-number-xs="2">

<?foreach($arResult["ITEMS"] as $arItem):?>
    <div class="sppb-carousel-extended-item" >
        <img src="<?=$arItem['PREVIEW_PICTURE']['SRC']?>" alt="<?=$arItem['NAME']?>" >
    </div>
<?endforeach;?>
        </div>
    </div>
</div>