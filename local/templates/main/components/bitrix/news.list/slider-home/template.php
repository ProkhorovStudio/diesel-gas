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
<div id="section-id-1511613808" class="sppb-section sppb-hidden-xs">
    <div class="sppb-row-overlay"></div>
    <div class="sppb-container-inner">
        <div class="sppb-row">
            <div class="sppb-col-sm-12" id="column-wrap-id-1511613809">
                <div id="column-id-1511613809" class="sppb-column ">
                    <div class="sppb-column-addons">
                        <div id="sppb-addon-wrapper-1596538432856" class="sppb-addon-wrapper">
                            <div id="sppb-addon-1596538432856" class="clearfix ">
                                <div id="sppb-sp-slider-1596538432856" class="sppb-addon-sp-slider sp-slider home-slider dot-controller-line dot-controller-position-bottom_center   sp-basic-slider" data-height="700px" data-height-sm="600px" data-height-xs="350px" data-slider-animation="slide" data-autoplay="true" data-interval="25000" data-timer="false" data-speed="1500" data-dot-control="true" data-arrow-control="false" data-indecator="false" data-arrow-content="icon_only" data-slide-count="false" data-dot-style="line" data-pause-hover="false">


<?
$i = 0;
foreach($arResult["ITEMS"] as $arItem):?>
	<?
	$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
	$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

	$positionTitle = $arItem['PROPERTIES']['ATT_POSITION']['VALUE_XML_ID'];

	if(!$positionTitle){
        $positionTitle = 'left';
    }

	$link = $arItem['PROPERTIES']['ATT_LINK']['VALUE'];
	?>
    <div id="sp-slider-item-1596538432856-num-<?=$i?>-key"  class="sp-item  slider-content-vercally-center" >
        <div class="sppb-container">
            <div class="sppb-row">
                <div class="sppb-col-sm-12">
                    <div class="sp-slider-content-align-<?=$positionTitle?>">
                        <h4 id="sp-slider-inner-item-1596538432860-num-0-key" class="sppb-sp-slider-title" data-layer="true" data-animation="{&quot;type&quot;:&quot;slide&quot;,&quot;direction&quot;:&quot;top&quot;,&quot;from&quot;:&quot;100%&quot;, &quot;to&quot;:&quot;0%&quot;,&quot;duration&quot;:&quot;800&quot;,&quot;after&quot;:&quot;1000&quot;, &quot;timing_function&quot;:&quot;linear&quot;}" >
                            <?=$arItem['PREVIEW_TEXT']?>
                        </h4>
                        <?if($link):?>
                            <a id="sp-slider-inner-item-1596538432860-num-1-key" class="sppb-sp-slider-button" href="<?=$link?>" data-layer="true" data-animation="{&quot;type&quot;:&quot;slide&quot;,&quot;direction&quot;:&quot;top&quot;,&quot;from&quot;:&quot;100%&quot;, &quot;to&quot;:&quot;0%&quot;,&quot;duration&quot;:&quot;800&quot;,&quot;after&quot;:&quot;1300&quot;, &quot;timing_function&quot;:&quot;ease&quot;}" style=""><span class="sp-slider-btn-text">ПОДРОБНЕЕ</span></a></div>
                        <?endif?>
                </div>
            </div>
        </div>
        <?if($arItem['PROPERTIES']['ATT_VIDEO']['VALUE']):?>
        <div class="sp-video-background" data-video_src="<?=CFile::GetPath($arItem['PROPERTIES']['ATT_VIDEO']['VALUE'])?>"></div>
        <?else:?>
            <div class="sp-background" style="background-image: url(<?=$arItem['PREVIEW_PICTURE']['SRC']?>);"></div>
        <?endif;?>

    </div>
<?
$i++;
endforeach;?>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<div id="section-id-1639501529666" class="sppb-section sppb-hidden-md sppb-hidden-lg sppb-hidden-sm">
                                <div class="sppb-row-overlay"></div>
                                <div class="sppb-container-inner">
                                    <div class="sppb-row">
                                        <div class="sppb-col-sm-12" id="column-wrap-id-1639501529667">
                                            <div id="column-id-1639501529667" class="sppb-column ">
                                                <div class="sppb-column-addons">
                                                    <div id="sppb-addon-wrapper-1639501529668"
                                                         class="sppb-addon-wrapper">
                                                        <div id="sppb-addon-1639501529668" class="clearfix ">
                                                            <div id="sppb-sp-slider-1639501529668"
                                                                 class="sppb-addon-sp-slider sp-slider home-slider dot-controller-line dot-controller-position-bottom_center  "
                                                                 data-height="700px" data-height-sm="600px"
                                                                 data-height-xs="350px" data-slider-animation="slide"
                                                                 data-autoplay="true" data-interval="25000"
                                                                 data-timer="false" data-speed="1500"
                                                                 data-dot-control="true" data-arrow-control="false"
                                                                 data-indecator="false" data-arrow-content="icon_only"
                                                                 data-slide-count="false" data-dot-style="line"
                                                                 data-pause-hover="false">
                                                                
                                                                <?
                                                                $i = 0;
                                                                foreach($arResult["ITEMS"] as $arItem):?>
                                                                
                                                                <?
                                                                $link = $arItem['PROPERTIES']['ATT_LINK']['VALUE'];
                                                                ?>
                                                                
                                                                <div id="sp-slider-item-1639501529668-num-<?=$i?>-key"
                                                                     class="sp-item   slider-content-vercally-center">
                                                                    <div class="sppb-container">
                                                                        <div class="sppb-row">
                                                                            <div class="sppb-col-sm-12">
                                                                                <div class="sp-slider-content-align-left">
                                                                                    <h4 id="sp-slider-inner-item-1639501529669-num-<?=$i?>-key"
                                                                                        class="sppb-sp-slider-title"
                                                                                        data-layer="true"
                                                                                        data-animation='{"type":"slide","direction":"top","from":"100%", "to":"0%","duration":"800","after":"1000", "timing_function":"linear"}'>
                                                                                        <?=$arItem['PREVIEW_TEXT']?>
                                                                                        
                                                                                        </h4>
                                                                                         <?if($link):?>
                                                                                        <a
                                                                                            id="sp-slider-inner-item-1639501529669-num-<?=$i?>-key"
                                                                                            class="sppb-sp-slider-button"
                                                                                            href="<?=$link?>"
                                                                                            data-layer="true"
                                                                                            data-animation='{"type":"slide","direction":"top","from":"100%", "to":"0%","duration":"800","after":"1300", "timing_function":"ease"}'><span
                                                                                                class="sp-slider-btn-text">ПОДРОБНЕЕ</span>
                                                                                        <?endif?>        
                                                                                        </a>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="sp-background"
                                                                         style="background-image: url(<?=CFile::GetPath($arItem['PROPERTIES']['ATT_PHOTO_MOB']['VALUE'])?>);"></div>
                                                                </div>
                                                             
                                                                <?
                                                                $i++;
                                                                endforeach?>

                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>