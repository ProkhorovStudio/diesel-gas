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
<style>
    .article-info > span, .created time {
        display: inline-block;
        margin: 5px;
        color: #888;
        font-size: 13px;
    }
    .projects .article-list .article-info span.category-name, .projects .article-list .article-info > span + span::before {
        display: none;
    }
    .article-info > span + span::before{
        content:none;
    }
</style>
<div class="article-list">
<div class="row">
<?foreach($arResult["ITEMS"] as $arItem):?>
	<?
	$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
	$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));

	?>

    <div class="col-md-4" id="<?=$this->GetEditAreaId($arItem['ID']);?>">
        <div class="article " itemprop="blogPost" itemscope="" itemtype="https://schema.org/BlogPosting">

            <div class="article-intro-image float-left">
                <a href="<?=$arItem['DETAIL_PAGE_URL']?>"><img src="<?=$arItem['PREVIEW_PICTURE']['SRC']?>" alt="<?=$arItem['NAME']?>"></a>
            </div>

            <div class="article-body">
                <div class="article-header">
                    <h3>
                        <a href="<?=$arItem['DETAIL_PAGE_URL']?>"><?=$arItem['NAME']?></a>
                    </h3>
                </div>
                <div class="article-info">
					<span style="display: none !important;" class="category-name" title="Категория: Газодизель">
			            <a href="/projects/gasodiesel">Газодизель</a>
	                </span>
                    <span class="published" title="Опубликовано: <?=$arItem['PUBLIC_DATE']?>">
	                    <time datetime="<?=$arItem['DATE']?>T14:55:20+03:00"><?=$arItem['PUBLIC_DATE']?></time>
                    </span>
                </div>
                <div class="article-introtext">
                   <?=$arItem['PREVIEW']?>	</div>
            </div>

        </div>
    </div>
<?

endforeach;?>
</div>
</div>
<?if($arParams["DISPLAY_BOTTOM_PAGER"]):?>
	<?=$arResult["NAV_STRING"]?>
<?endif;?>

