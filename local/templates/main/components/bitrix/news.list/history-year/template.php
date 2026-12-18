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

<?foreach($arResult["ITEMS"] as $arItem):?>
	<?
	$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
	$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
	?>
    <div id="sppb-addon-wrapper-1598388740075"
         class="sppb-addon-wrapper">
        <div id="sppb-addon-1598388740075" class="clearfix " id="<?=$this->GetEditAreaId($arItem['ID']);?>">
            <div class="sppb-addon sppb-addon-text-block  ">
                <div class="sppb-addon-content">
                    <p class="year"><?=$arItem['NAME']?></p>
                    <strong><?=$arItem['PROPERTIES']['ATT_NAME']['VALUE']?><br></strong>
                    <p><?=$arItem['PREVIEW_TEXT']?></p>
                    <br></div>
            </div>
        </div>
    </div>
<?endforeach;?>
