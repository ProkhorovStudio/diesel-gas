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
<div class="article-details news" itemscope="" itemtype="https://schema.org/Article">
    <meta itemprop="inLanguage" content="ru-RU">
    <div class="article-header">
        <div itemprop="headline"><?=$arResult['NAME']?></div>


    </div>
    <div class="article-can-edit d-flex flex-wrap justify-content-between">
    </div>
    <div class="article-info">
        <span class="published" title="Опубликовано: <?=$arResult['PUBLIC_DATE']?>">
        <time datetime="<?=$arResult['DATE']?>T15:02:35+03:00" itemprop="datePublished"><?=$arResult['PUBLIC_DATE']?></time></span>
    </div>
    <div itemprop="articleBody"><?=$arResult['DETAIL_TEXT']?></div>
    
<?if($arResult['GALLERY']):?>
<div class="gallery-project">
    <?foreach($arResult['GALLERY'] as $image):?>
        <a href="<?=$image['LINK']?>" data-fancybox="images" data-caption="<?=$image['TEXT']?>">
            <img src="<?=$image['LINK']?>" alt="" />
        </a>
    <?endforeach?>
</div>
<?endif;?>
    <?if(is_array($arResult["TOLEFT"]) || is_array($arResult["TORIGHT"])):?>
        <ul class="pager pagenav">
            <?if(is_array($arResult["TOLEFT"])):?>
            <li class="previous">
                <a class="hasTooltip" title="" aria-label="Предыдущий: <?=$arResult["TOLEFT"]["NAME"]?>" href="<?=$arResult["TOLEFT"]["URL"]?>" rel="prev" data-original-title="<?=$arResult["TOLEFT"]["NAME"]?>" aria-describedby="tooltip733511">
                    <span class="icon-chevron-left" aria-hidden="true"></span> <span aria-hidden="true">Назад</span>		</a>
            </li>
            <?endif?>
            <?if(is_array($arResult["TORIGHT"])):?>
                <li class="next">
                    <a class="hasTooltip" title="" aria-label="Следующий: <?=$arResult["TORIGHT"]["NAME"]?>" href="<?=$arResult["TORIGHT"]["URL"]?>" rel="next" data-original-title="<?=$arResult["TORIGHT"]["NAME"]?>">
                        <span aria-hidden="true">Вперед</span> <span class="icon-chevron-right" aria-hidden="true"></span></a>
                </li>
            <?endif?>
        </ul>
    <?endif;?>

</div>