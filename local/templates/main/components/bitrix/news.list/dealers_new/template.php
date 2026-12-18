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
<div class="sppb-col-md-6" id="column-wrap-id-1601742915669">
    <div id="column-id-1601742915669" class="sppb-column dillers_collection_one">
        <div class="sppb-column-addons">
<?php foreach ($arResult['LEFT'] as $itemL):

   // print_r();
    ?>
            <div id="sppb-addon-wrapper-1670396134265" class="sppb-addon-wrapper">
                <div id="sppb-addon-wrapper-1670396134260" class="sppb-addon-wrapper">
                    <div id="sppb-addon-1670396134260" class="clearfix ">
                        <div class="sppb-addon sppb-addon-header dealer-underline sppb-text-left">
                            <h2 class="sppb-addon-title"><?=$itemL['OBLAST']?></h2></div>
                    </div>
                </div>
                <div id="sppb-addon-1670396134265" class="clearfix ">
                    <div class="sppb-addon sppb-addon-text-block sppb-text-left dealer-bold">
                        <div class="sppb-addon-content"><strong>Дилер:&nbsp;</strong><?=$itemL['NAME']?><br>
                            <div><strong>Виды работ:</strong><em><strong>&nbsp;</strong><?=$itemL['PROPERTIES']['WORKS']['VALUE']?></em></div>
                            <strong><strong>Адрес:&nbsp;</strong></strong><?=$itemL['PROPERTIES']['ADDRESS']['VALUE']?><strong><strong><br></strong></strong>
                            <?if($itemL['PROPERTIES']['PHONE']['VALUE']):?>

                            <?foreach($itemL['PROPERTIES']['PHONE']['VALUE'] as $phone):?>
                                    <strong>Телефон: </strong><?=$phone?><br>
                            <?endforeach?>

                            <?endif?>

                            <strong>E-mail: <a href="mailto:<?=$itemL['PROPERTIES']['EMAIL']['VALUE']?>"><?=$itemL['PROPERTIES']['EMAIL']['VALUE']?></a></strong>
                        </div>
                    </div>
                </div>
            </div>
<?endforeach?>
        </div>
    </div>
</div>
<div class="sppb-col-md-6" id="column-wrap-id-1601742915671">
    <div id="column-id-1601742915671" class="sppb-column dillers_collection_two">
        <div class="sppb-column-addons">
            <?php foreach ($arResult['RIGHT'] as $itemR): ?>
                <div id="sppb-addon-wrapper-1694777897665" class="sppb-addon-wrapper">
                    <div id="sppb-addon-wrapper-1661330998615" class="sppb-addon-wrapper">
                        <div id="sppb-addon-1661330998615" class="clearfix ">
                            <div class="sppb-addon sppb-addon-header dealer-underline sppb-text-left">
                                <h2 class="sppb-addon-title"><?=$itemR['OBLAST']?></h2></div>
                        </div>
                    </div>

                    <div id="sppb-addon-1694777897665" class="clearfix ">
                        <div class="sppb-addon sppb-addon-text-block sppb-text-left dealer-bold">
                            <div class="sppb-addon-content"><strong>Дилер:&nbsp;</strong><?=$itemR['NAME']?><br>
                                <div><strong>Виды работ:</strong><em><strong>&nbsp;</strong><?=$itemR['PROPERTIES']['WORKS']['VALUE']?></em></div>
                                <strong><strong>Адрес:&nbsp;</strong></strong><?=$itemR['PROPERTIES']['ADDRESS']['VALUE']?><strong><strong><br></strong></strong>
                                <?if($itemR['PROPERTIES']['PHONE']['VALUE']):?>
                                    <?foreach($itemR['PROPERTIES']['PHONE']['VALUE'] as $phone):?>
                                        <strong>Телефон: </strong><?=$phone?><br>
                                    <?endforeach?>

                                <?endif?>

                                <strong>E-mail: <a href="mailto:<?=$itemR['PROPERTIES']['EMAIL']['VALUE']?>"><?=$itemR['PROPERTIES']['EMAIL']['VALUE']?></a></strong>
                            </div>
                        </div>
                    </div>
                </div>
            <?endforeach;?>
        </div>
    </div>
</div>





