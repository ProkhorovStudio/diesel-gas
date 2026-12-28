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
<div class="article-details " itemscope="" itemtype="https://schema.org/Article">
    <meta itemprop="inLanguage" content="ru-RU">
    <div class="page-header">
        <h1><?=$arResult['NAME']?></h1>
    </div>
    <div itemprop="articleBody">
        <?=$arResult['PREVIEW_TEXT']?>
        <div class="panel"><?=$arResult['DETAIL_TEXT']?></div>
    </div>

</div>
<div class="sp-module-content-bottom clearfix">
    <div class="sp-module our-projects"><div class="sp-module-content">
            <div id="WJC126" data-id="126" data-itemid="243" class="wjcallback our-projects">
                <a class="wjcallback-link" href="#">Рассчитать проект</a>
            </div>
        </div></div>
</div>