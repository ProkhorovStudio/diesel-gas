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

	<div class="sppb-panel sppb-panel-modern" id="<?=$this->GetEditAreaId($arItem['ID']);?>" id-vacansies="<?=$arItem['ID']?>">
  <div class="sppb-panel-heading" id="sppb-ac-heading-1632747083968-key-0" aria-expanded="true" aria-controls="sppb-ac-content-1632747083968-key-0">
    <span class="sppb-panel-title" aria-label="<?=$arItem['NAME']?>"><?=$arItem['NAME']?></span>
    <span class="sppb-toggle-direction" aria-label="Toggle Direction Icon 1"><i class="fa fa-chevron-right" aria-hidden="true"></i></span></div>
  <div id="sppb-ac-content-1632747083968-key-0" class="sppb-panel-collapse" aria-labelledby="sppb-ac-heading-1632747083968-key-0" >
    <div class="sppb-panel-body">
      <div id="sppb-addon-wrapper-1688990572298" class="sppb-addon-wrapper">
        <div id="sppb-addon-1688990572298" class="clearfix ">
          <div class="sppb-addon sppb-addon-text-block  ">
            <div class="sppb-addon-content">
              <div class="_3zucV _22jp2 _3IIPO _31LVh _1Urhm _1m4Mo">
                <div class="_22jp2 _3IIPO _28Q8I _1Urhm iJCa5 _2p0TS _2nteL">
                  <div class="_3MVeX">
                    <?=$arItem['PREVIEW_TEXT']?>
            
                    <p>
                      <strong>Обязанности:</strong>
                    </p>
                    <?=$arItem['PROPERTIES']['ATT_OBYAZ']['~VALUE']['TEXT']?>
                    <p>
                      <strong>Требования:</strong>
                    </p>
                    <?=$arItem['PROPERTIES']['ATT_TREB']['~VALUE']['TEXT']?>
                    <p>
                      <strong>Условия:</strong>
                    </p>
                    <?=$arItem['PROPERTIES']['ATT_USL']['~VALUE']['TEXT']?>
                    <p><strong>Контактная информация</strong>
                    </p>
                    <p><strong><?=$arIem['PROPERTIES']['ATT_CONTACT']['VALUE']?></strong>
                    </p>
                    <p><?=$arItem['PROPERTIES']['ATT_PHONE']['VALUE']?></p>
                    <p>
                      <a href="mailto:<?=$arItem['PROPERTIES']['ATT_EMAIL']['VALUE']?>"><?=$arItem['PROPERTIES']['ATT_EMAIL']['VALUE']?></a>
                    </p>
                    <p>
                      <strong>Адрес</strong>
                    </p>
                    <p><?=$arItem['PROPERTIES']['ATT_ADRESS']['VALUE']?>
                    </p>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div id="sppb-addon-wrapper-1688990572299" class="sppb-addon-wrapper">
        <div id="sppb-addon-1688990572299" class="clearfix ">
          <div class="sppb-addon sppb-addon-module ">
            <div class="sppb-addon-content">
              <div id="WJC134" data-id="134" data-itemid="226" class="wjcallback ">
                <a class="wjcallback-link" href="#" data-id="<?=$arItem['ID']?>">ОСТАВИТЬ ЗАЯВКУ</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>	
<?endforeach;?>

