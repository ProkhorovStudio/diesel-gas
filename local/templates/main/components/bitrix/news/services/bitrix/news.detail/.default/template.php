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
    <div class="article-can-edit d-flex flex-wrap justify-content-between"></div>

    <div itemprop="articleBody"><?=$arResult["DETAIL_TEXT"];?></div>

</div>