<? if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();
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
<div class="blognews pageblog">


    <div class="article-list">
        <div class="row">

<? foreach ($arResult["ITEMS"] as $arItem): ?>
<?
$this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
$this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
?>

    <div id="<?= $this->GetEditAreaId($arItem['ID']); ?>" class="col-md-4">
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
                    <?if($arItem['CATEGORY']):?>
                    <span class="category-name" title="Категория: <?=$arItem['CATEGORY']['NAME']?>">
                        <a href=" <?=$arItem['CATEGORY']['URL']?>/"> <?=$arItem['CATEGORY']['NAME']?></a>
                    </span>
                    <?endif;?>
                    <?if($arItem['DATE']):?>
                    <span class="published" title="Опубликовано: <?=$arItem['PUBLIC_DATE']?>">
                        <time datetime="<?=$arItem['DATE']?>T15:02:35+03:00"><?=$arItem['PUBLIC_DATE']?></time>
                    </span>
                    <?endif;?>
                </div>
                <div class="article-introtext">
                    <?=$arItem['PREVIEW']?>
                </div>
            </div>

        </div>
    </div>
    <? endforeach; ?>

    </div>

</div>
    <? if ($arParams["DISPLAY_BOTTOM_PAGER"]): ?>
        <?= $arResult["NAV_STRING"] ?>
    <? endif; ?>
</div>