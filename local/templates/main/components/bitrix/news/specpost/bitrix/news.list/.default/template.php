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

$description = CIBlock::GetArrayByID($arParams['IBLOCK_ID'], "DESCRIPTION");
?>

<div class="blogprojects">
    <h2 class="category-title-projects">
        <span class="subheading-category">Спецпредложения</span>
    </h2>
    <?if($description):?>
    <div class="category-desc clearfix">
        <?=$description?>
    </div>
    <?endif?>
    <div class="article-list">
        <div class="row">

<?if($arResult["ITEMS"]):?>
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

					<span class="category-name" title="Категория: Спецпредложения">
			<a href="/spetspredlozheniya/">Спецпредложения</a>
	</span>


                </div>


                <div class="article-introtext">
                    <?=$arItem['PREVIEW']?>
                </div>


            </div>

        </div>
    </div>
<?endforeach;?>
<?else:?>
<div class="col-lg-12">
    На данный момент нет доступных спецпредложений.
</div>

<?endif;?>

        </div>
    </div>


</div>