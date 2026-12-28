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


<div id="sppb-addon-wrapper-1616441600620"
     class="sppb-addon-wrapper">
    <div id="sppb-addon-1616441600620" class="clearfix ">
        <div class="sppb-addon sppb-addon-articles home-projects trim-title">
            <div class="sppb-addon-content">
                <div class="sppb-row">

<?foreach($arResult["ITEMS"] as $arItem):?>
	<?
	$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
	$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
	?>
                    <div id="<?=$this->GetEditAreaId($arItem['ID']);?>" class="sppb-col-sm-4">
                        <div class="sppb-addon-article">
                            <div class="article-intro-image">
                                <a class="sppb-article-img-wrap test2" href="<?=$arItem['DETAIL_PAGE_URL']?>" itemprop="url">
                                    <img class="sppb-img-responsive"
                                         src="<?=$arItem['PREVIEW_PICTURE']['SRC']?>"
                                         alt="Установка газодизеля на грузовой автомобиль среднего класса на базе шасси МАЗ 4371 КОРНЕТ"
                                         itemprop="thumbnailUrl"
                                         loading="lazy">
                                </a>
                            </div>
                            <div class="sppb-article-info-wrap">
                                <h3>
                                    <a href="<?=$arItem['DETAIL_PAGE_URL']?>"
                                       itemprop="url"><?=$arItem['NAME']?></a>
                                </h3>
                                <div class="sppb-article-meta">
                                    <span class="sppb-meta-date" itemprop="datePublished"><?=$arItem['PROPERTIES']['ATT_DATA']['VALUE']?></span>
                                </div>
                                <div class="sppb-article-introtext"><?=$arItem['PREVIEW']?></div>
                            </div>
                        </div>
                    </div>

<?endforeach;?>

                </div>
            </div>
        </div>
    </div>
</div>
