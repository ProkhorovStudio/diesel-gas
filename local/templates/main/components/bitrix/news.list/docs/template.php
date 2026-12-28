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


<div class="dropfiles-page ">
    <div class="dropfiles-content dropfiles-content-table dropfiles-content-multi dropfiles-files
        " data-category="17" data-current="17" data-category-name="Категория">
        <input type="hidden" id="current_category" value="17">
        <input type="hidden" id="current_category_slug" value="kategoriya">
        <div class="dropfiles-container">
            <div class="dropfiles-container-table ">
                <div class="dropfiles-categories">
                    <div class="categories-head ">
                    </div>
                </div>
                <div class="mediaTableWrapper mediaTableWrapperWithMenu">
                    <div class="mediaTableMenu mediaTableMenuClosed"><a title="Столбцы"><i
                                    class="zmdi zmdi-settings"></i></a>
                        <ul>
                            <li><input type="checkbox" name="toggle-cols" id="toggle-col-MediaTable-0-1"
                                       value="MediaTable-0-mediaTableCol-1"> <label for="toggle-col-MediaTable-0-1">
                                    Размер </label></li>
                            <li><input type="checkbox" name="toggle-cols" id="toggle-col-MediaTable-0-2"
                                       value="MediaTable-0-mediaTableCol-2"> <label for="toggle-col-MediaTable-0-2">
                                    Скачать </label></li>
                        </ul>
                    </div>
                    <table class="table table-bordered table-striped mediaTable activeMediaTable" id="MediaTable-0">
                        <thead>
                        <tr>
                            <th class="essential persist file_title" id="MediaTable-0-mediaTableCol-0">
                                Заголовок
                            </th>


                            <th class="optional file_size" id="MediaTable-0-mediaTableCol-1">
                                Размер
                            </th>


                            <th class="essential file_download" id="MediaTable-0-mediaTableCol-2">
                                Скачать
                            </th>
                        </tr>
                        </thead>

                        <tbody>




<? foreach ($arResult["ITEMS"] as $arItem): ?>
    <?
    $this->AddEditAction($arItem['ID'], $arItem['EDIT_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_EDIT"));
    $this->AddDeleteAction($arItem['ID'], $arItem['DELETE_LINK'], CIBlock::GetArrayByID($arItem["IBLOCK_ID"], "ELEMENT_DELETE"), array("CONFIRM" => GetMessage('CT_BNL_ELEMENT_DELETE_CONFIRM')));
    ?>

    <tr class="file" id="<?= $this->GetEditAreaId($arItem['ID']); ?>">
        <td class="extcol file_title essential persist" headers="MediaTable-0-mediaTableCol-0">
            <a href="<?=$arItem['LINK']?>">
                <span class="ext pdf"></span>
            </a>
            <a class="title"
               href="<?=$arItem['LINK']?>"><?=$arItem['NAME']?></a>
        </td>


        <td class="file-size optional file_size" headers="MediaTable-0-mediaTableCol-1">
            <?=$arItem['SIZE']?>
        </td>

        <td class="file_download essential" headers="MediaTable-0-mediaTableCol-2">
            <a class="downloadlink dropfiles_downloadlink"
               href="<?=$arItem['LINK']?>">
                Скачать <i class="zmdi zmdi-cloud-download dropfiles-download"></i></a>
            <br>
            <a href="<?=$arItem['LINK']?>?preview=1"
               class="openlink" target="_blank">
                Открыть <i class="zmdi zmdi-filter-center-focus dropfiles-preview"></i>
            </a>

        </td>
    </tr>
    <? endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
