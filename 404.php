<?
include_once($_SERVER['DOCUMENT_ROOT'].'/bitrix/modules/main/include/urlrewrite.php');

CHTTP::SetStatus("404 Not Found");
@define("ERROR_404","Y");

require($_SERVER["DOCUMENT_ROOT"]."/bitrix/header.php");

$APPLICATION->SetTitle("404 Not Found");?>

<div id="sp-page-builder" class="sp-page-builder  page-3">
    <div class="page-content">
        <div id="section-id-1598014542894" class="sppb-section">
            <div class="sppb-container-inner">
                <div class="sppb-row">
                    <div class="sppb-col-md-12 sppb-col-sm-3">
                        Ошибка 404. Страница не найдена.
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>




<?require($_SERVER["DOCUMENT_ROOT"]."/bitrix/footer.php");?>