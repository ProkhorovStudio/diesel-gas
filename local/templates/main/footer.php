<?
if(!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true)
	die();
?>

</div>
</main>
</div>

</section>
<section id="sp-bottom">
    <div class="row">
        <div id="sp-bottom1" class="col-sm-col-sm-6 col-lg-4 ">
            <div class="sp-column ">
                <div class="sp-module "><h3 class="sp-module-title">ГАЗОДИЗЕЛЬ</h3>
                    <div class="sp-module-content">

                        <div class="custom">
 <?$APPLICATION->IncludeComponent(
    "bitrix:main.include",
    "",
    Array(
     "AREA_FILE_SHOW" => "file",
     "AREA_FILE_SUFFIX" => "inc",
     "EDIT_TEMPLATE" => "",
    "PATH" => "/include/footer/desc.php"
    )
    );?>                            
                            </div>
                    </div>
                </div>
            </div>
        </div>
        <div id="sp-bottom2" class="col-md-6 col-lg-4 ">
            <div class="sp-column ">
                <div class="sp-module foot-center">
                    <div class="sp-module-content">
                        <ul class="menu">
                            <li class="item-182"><a href="/dealers/">ДИЛЕРЫ</a></li>
                            <li class="item-233 menu-parent"><span class="nav-header ">УСЛУГИ<span
                                            class="menu-toggler"></span></span>
                            </li>
                            <li class="item-197 menu-parent"><a href="/press-center/">ПРЕСС-ЦЕНТР<span
                                            class="menu-toggler"></span></a></li>
                            <li class="item-222"><a href="/documentation/">ДОКУМЕНТАЦИЯ</a></li>
                            <li class="item-213"><a href="/kontakti/">КОНТАКТЫ</a></li>
                            <li class="item-164 menu-parent"><a href="/o-kompanii/">О КОМПАНИИ<span
                                            class="menu-toggler"></span></a></li>
                            <li class="item-166"><a href="/projects/">НАШИ РАБОТЫ</a></li>
                            <li class="item-242 menu-parent"><a href="/spetspredlozheniya/">СПЕЦПРЕДЛОЖЕНИЯ<span
                                            class="menu-toggler"></span></a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <div id="sp-bottom3" class="col-md-6 col-lg-4 ">
            <div class="sp-column ">
                <div class="sp-module foot-center">
                    <div class="sp-module-content">

                        <div class="customfoot-center">
                            <div><img style="float: left; margin-right: 5px;" src="<?=SITE_TEMPLATE_PATH?>/assets/images/phone-icon.png"
                                      width="30" height="30"/>
                                <p style="font-family: 'Montserrat', sans-serif; font-weight: 500;"><a
                                            href="tel:+74952150739">+7 495 215 07 39</a></p>
                            </div>
                            <div><img style="float: left; margin-right: 5px;" src="<?=SITE_TEMPLATE_PATH?>/assets//images/email-icon.png"
                                      width="30" height="30"/>
                                <p style="font-family: 'Montserrat', sans-serif; font-weight: 500;"><a
                                            href="mailto:info@italgas.ru">info@italgas.ru</a></p>
                            </div>
                            <div style="max-width: 240px;"><img style="float: left; margin-right: 5px;"
                                                                src="<?=SITE_TEMPLATE_PATH?>/assets//images/address-icon.png" width="30"
                                                                height="30"/>
                                <p style="font-family: 'Montserrat', sans-serif; font-weight: 500;">МО, г.
                                    Долгопрудный, Лихачевский проезд, 33</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</section>
<footer id="sp-footer">


    <div class="row">
        <div id="sp-footer1" class="col-lg-12 ">
            <div class="sp-column ">
                <div class="sp-module ">
                    <div class="sp-module-content">

                        <div class="custom">
                            <p style="text-align: left;">Copyright ©️ 2000-<?=Date('Y')?> ООО «Автогаз Инжиниринг» ИНН 5047160400 ОГРН 1145047010866
                                <a class="footer-copyright-links bottom" href="/politika-cookie/" target="_blank" rel="license noopener noreferrer">Политика обработки файлов cookie</a>
                                <a class="footer-copyright-links bottom" href="/politika-pd/" target="_blank" rel="license noopener noreferrer">Политика в отношении обработки персональных данных</a>
                                <a class="footer-copyright-links bottom" href="/soglasie-pd/" target="_blank" rel="license noopener noreferrer">Согласие посетителя сайта на обработку персональных данных</a>
                            </p>
                            <?$APPLICATION->IncludeComponent(
                                "bitrix:main.include",
                                "",
                                Array(
                                 "AREA_FILE_SHOW" => "file",
                                 "AREA_FILE_SUFFIX" => "inc",
                                 "EDIT_TEMPLATE" => "",
                                "PATH" => "/include/footer/bottom.php"
                                )
                                );?>            
                           </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</footer>

</div>
</div>

<!-- Off Canvas Menu -->
<div class="offcanvas-overlay"></div>
<div class="offcanvas-menu">
    <a href="#" class="close-offcanvas"><span class="fa fa-remove"></span></a>
    <div class="offcanvas-inner">
        <div class="sp-module ">
            <div class="sp-module-content">
                <ul class="menu">
                    <li class="item-182"><a href="/dealers">ДИЛЕРЫ</a></li>
                    <li class="item-233 menu-deeper menu-parent"><span class="nav-header ">УСЛУГИ<span
                                    class="menu-toggler"></span></span>
                        <ul class="menu-child">
                            <?foreach($linkServ as $link):?>
                            <li class="item-234">
                                <a href="<?=$link['LINK']?>" ><?=$link['NAME']?></a>
                            </li>
                            <?endforeach?>
                        </ul>
                    </li>
                    <li class="item-197 menu-deeper menu-parent"><a href="/press-center">ПРЕСС-ЦЕНТР<span
                                    class="menu-toggler"></span></a>
                        <ul class="menu-child">
                            <li class="item-165"><a href="/press-center/novosti">НОВОСТИ</a></li>
                            <li class="item-167"><a href="/press-center/articles">СТАТЬИ</a></li>
                        </ul>
                    </li>
                    <li class="item-222"><a href="/documentation/">ДОКУМЕНТАЦИЯ</a></li>
                    <li class="item-213"><a href="/kontakti/">КОНТАКТЫ</a></li>
                    <li class="item-164 menu-deeper menu-parent"><a href="/o-kompanii">О КОМПАНИИ<span
                                    class="menu-toggler"></span></a>
                        <ul class="menu-child">
                            <li class="item-227"><a href="/o-kompanii/">О КОМПАНИИ</a></li>
                            <li class="item-226"><a href="/o-kompanii/vacancies/">ВАКАНСИИ</a></li>
                        </ul>
                    </li>
                    <li class="item-166"><a href="/projects/">НАШИ РАБОТЫ</a></li>
                    <li class="item-242 menu-deeper menu-parent">
                        <a href="/spetspredlozheniya/">СПЕЦПРЕДЛОЖЕНИЯ<span
                                    class="menu-toggler"></span></a>
                        <ul class="menu-child">
                            <?foreach($linkSpec as $linkS):?>
                            <li class="item-243"><a href="<?=$linkS['LINK']?>" ><?=$linkS['NAME']?></a></li>
                            <?endforeach;?>

                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<style>
    .dn {
        display: none !important
    }

    .tac {
        text-align: center !important
    }

    .mlra {
        margin-left: auto !important;
        margin-right: auto !important
    }

    .sp-menu-item.sp-has-child {
        color: #10316B;
        cursor: pointer
    }

    .show-more-wrap_content {
        -webkit-transition: all .5s ease;
        transition: all .5s ease;
        padding-top: 8px;
        max-height: 200px;
        overflow: hidden;
    }

    .show-more-wrap_bg {
        position: relative;
        margin-top: -60px;
        background: -webkit-gradient(linear, left bottom, left top, from(#fff), color-stop(80%, rgba(255, 255, 255, 0)));
        background: linear-gradient(0deg, #fff 0%, rgba(255, 255, 255, 0) 80%);
        padding-top: 40px;
    }

    @media (min-width: 992px) {
        .mt5px_l, .mt5px_ml, .mt5px {
            margin-top: 5px !important;
        }
    }

    .show-more-wrap_btn {
        position: relative;
        padding: 5px 30px 5px 10px;
        padding-right: 35px;
        font-size: 12px;
    }

    .seebtn {
        -webkit-transition: all .3s ease;
        -webkit-box-shadow: 0 0px 1px 0 rgb(0 0 0 / 10%);
        display: inline-block;
        transition: all .3s ease;
        cursor: pointer;
        box-shadow: 0 0px 1px 0 rgb(0 0 0 / 10%);
        border-radius: 2px;
        padding: 11px 25px;
        font-weight: 500;
        font-size: 1rem;
        text-align: center;
    }

    .seebtn.seebtn--bordered {
        -webkit-box-shadow: 0px 0px 2px #222;
        box-shadow: 0px 0px 2px #222;
        background: none;
        color: #666;
        font-weight: 700;
        text-transform: uppercase;
    }

    .show-more-wrap_btn:after {
        display: block;
        position: absolute;
        top: calc(50% - 7px);
        right: 10px;
        background-image: url(/src/icons/chevron-down.svg);
        background-position: center center;
        background-size: 16px;
        background-repeat: no-repeat;
        width: 14px;
        height: 14px;
        content: '';
    }

    .seebtn:hover {
        -webkit-transform: translateY(-2px);
        -webkit-transition: all 0.3s ease;
        -webkit-box-shadow: 0 1px 9px 0 rgb(0 0 0 / 40%);
        transform: translateY(-2px);
        z-index: 1;
        transition: all 0.3s ease;
        box-shadow: 0 1px 9px 0 rgb(0 0 0 / 40%);
        color: var(--primary-text-color);
    }

    label.seebtn.show-more-wrap_btn:hover {
        background: #fff;
        color: var(--primary);
    }

    .seebtn.seebtn--bordered:hover {
        -webkit-box-shadow: 0px 2px 10px #666;
        -webkit-transition: all 0.3s ease;
        opacity: 0.8;
        transition: all 0.3s ease;
        box-shadow: 0px 2px 10px #666;
        background: var(--primary);
        color: #fff;
    }

    .show-more-wrap_input:checked ~ .show-more-wrap_label {
        display: none;
    }

    .show-more-wrap_input:checked ~ .show-more-wrap_content {
        max-height: 1000px;
    }
</style>



<div class="cookie-modal">
    <div class="text">
        <p>
            Я, субъект персональных данных (далее – «Субъект»), в соответствии со ст. 9 Федерального закона от 27.07.2006 № 152-ФЗ «О персональных данных» даю конкретное, предметное, информированное, сознательное и однозначное согласие на обработку своих персональных данных Оператору персональных данных ООО «ООО «Автогаз Инжиниринг», ОГРН 1145047010866 (далее – «Оператор»), в соответствии с Политикой обработки персональных данных, в следующих целях:
        </p>
        <p>
            <b>1) Продвижение товаров, работ, услуг на рынке:</b>
        </p>
        <ul>
            <li>
                <p>
                    имя, фамилия, отчество;
                </p>
            </li>
            <li>
                <p>
                    номер мобильного телефона;
                </p>
            </li>
            <li>
                <p>
                    адрес электронной почты;
                </p>
            </li>
            <li>
                <p>
                    никнейм социальной сети.
                </p>
            </li>
        </ul>
        <p>
            Для достижения цели обработки, указанной в настоящем пункте, Оператор обрабатывает указанные персональные данные в отношении следующих категорий лиц: потенциальные клиенты, посетители и незарегистрированные пользователи сайта, зарегистрированные пользователи сайта, получатели рассылок.
        </p>
        <p>
            <b>2) Подготовка, заключение и исполнение гражданско-правового договора</b>
        </p>
        <ul>
            <li>
                <p>
                    имя, фамилия, отчество;
                </p>
            </li>
            <li>
                <p>
                    паспортные данные;
                </p>
            </li>
            <li>
                <p>
                    адрес регистрации по месту жительства;
                </p>
            </li>
            <li>
                <p>
                    адрес фактического проживания;
                </p>
            </li>
            <li>
                <p>
                    номер мобильного телефона;
                </p>
            </li>
            <li>
                <p>
                    адрес электронной почты.
                </p>
            </li>
        </ul>
        <p>
            Для достижения цели обработки, указанной в настоящем пункте, Оператор обрабатывает указанные персональные данные в отношении следующих категорий лиц: клиенты и контрагенты.
        </p>
        <p>
            <b>3) Ведение кадрового и бухгалтерского учета</b>
        </p>
        <ul>
            <li>
                <p>
                    имя, фамилия, отчество;
                </p>
            </li>
            <li>
                <p>
                    пол;
                </p>
            </li>
            <li>
                <p>
                    дата и место рождения;
                </p>
            </li>
            <li>
                <p>
                    паспортные данные;
                </p>
            </li>
            <li>
                <p>
                    адрес регистрации по месту жительства;
                </p>
            </li>
            <li>
                <p>
                    номер мобильного телефона;
                </p>
            </li>
            <li>
                <p>
                    адрес электронной почты;
                </p>
            </li>
            <li>
                <p>
                    снилс;
                </p>
            </li>
            <li>
                <p>
                    инн;
                </p>
            </li>
            <li>
                <p>
                    сведения об образовании, квалификации;
                </p>
            </li>
            <li>
                <p>
                    номер лицевого счета;
                </p>
            </li>
            <li>
                <p>
                    семейное положение, наличие детей, родственные связи;
                </p>
            </li>
            <li>
                <p>
                    сведения о трудовой деятельности, в том числе наличие поощрений, награждений и (или) дисциплинарных взысканий;
                </p>
            </li>
            <li>
                <p>
                    данные о регистрации брака;
                </p>
            </li>
            <li>
                <p>
                    сведения о воинском учете;
                </p>
            </li>
            <li>
                <p>
                    сведения о доходе с предыдущего места работы;
                </p>
            </li>
            <li>
                <p>
                    сведения о состоянии здоровья.
                </p>
            </li>
        </ul>
        <p>
            Для достижения цели обработки, указанной в настоящем пункте, Оператор обрабатывает указанные персональные данные в отношении следующих категорий лиц: работники, лица, работающие по трудовым договорам.
        </p>
        <p>
            <b>4) Обеспечение соблюдения трудового законодательства РФ</b>
        </p>
        <ul>
            <li>
                <p>
                    имя, фамилия, отчество;
                </p>
            </li>
            <li>
                <p>
                    пол;
                </p>
            </li>
            <li>
                <p>
                    дата и место рождения;
                </p>
            </li>
            <li>
                <p>
                    паспортные данные;
                </p>
            </li>
            <li>
                <p>
                    адрес регистрации по месту жительства;
                </p>
            </li>
            <li>
                <p>
                    адрес фактического проживания;
                </p>
            </li>
            <li>
                <p>
                    номер мобильного телефона;
                </p>
            </li>
            <li>
                <p>
                    адрес электронной почты;
                </p>
            </li>
            <li>
                <p>
                    снилс;
                </p>
            </li>
            <li>
                <p>
                    инн;
                </p>
            </li>
            <li>
                <p>
                    сведения об образовании, квалификации;
                </p>
            </li>
            <li>
                <p>
                    номер лицевого счета;
                </p>
            </li>
            <li>
                <p>
                    семейное положение, наличие детей, родственные связи;
                </p>
            </li>
            <li>
                <p>
                    сведения о трудовой деятельности, в том числе наличие поощрений, награждений и (или) дисциплинарных взысканий;
                </p>
            </li>
            <li>
                <p>
                    данные о регистрации брака;
                </p>
            </li>
            <li>
                <p>
                    сведения о воинском учете;
                </p>
            </li>
            <li>
                <p>
                    сведения о доходе с предыдущего места работы;
                </p>
            </li>
            <li>
                <p>
                    сведения о состоянии здоровья.
                </p>
            </li>
        </ul>
        <p>
            Для достижения цели обработки, указанной в настоящем пункте, Оператор обрабатывает указанные персональные данные в отношении следующих категорий лиц: работники, лица, работающие по трудовым договорам.
        </p>
        <p>
            <b>5) Обеспечение соблюдения налогового законодательства РФ</b>
        </p>
        <ul>
            <li>
                <p>
                    имя, фамилия, отчество;
                </p>
            </li>
            <li>
                <p>
                    пол;
                </p>
            </li>
            <li>
                <p>
                    дата и место рождения;
                </p>
            </li>
            <li>
                <p>
                    паспортные данные;
                </p>
            </li>
            <li>
                <p>
                    адрес регистрации по месту жительства;
                </p>
            </li>
            <li>
                <p>
                    адрес фактического проживания;
                </p>
            </li>
            <li>
                <p>
                    номер мобильного телефона;
                </p>
            </li>
            <li>
                <p>
                    адрес электронной почты;
                </p>
            </li>
            <li>
                <p>
                    снилс;
                </p>
            </li>
            <li>
                <p>
                    инн;
                </p>
            </li>
            <li>
                <p>
                    сведения об образовании, квалификации;
                </p>
            </li>
            <li>
                <p>
                    номер лицевого счета;
                </p>
            </li>
            <li>
                <p>
                    семейное положение, наличие детей, родственные связи;
                </p>
            </li>
            <li>
                <p>
                    сведения о трудовой деятельности, в том числе наличие поощрений, награждений и (или) дисциплинарных взысканий;
                </p>
            </li>
            <li>
                <p>
                    данные о регистрации брака;
                </p>
            </li>
            <li>
                <p>
                    сведения о воинском учете;
                </p>
            </li>
            <li>
                <p>
                    сведения о доходе с предыдущего места работы;
                </p>
            </li>
            <li>
                <p>
                    сведения о состоянии здоровья.
                </p>
            </li>
        </ul>
        <p>
            Для достижения цели обработки, указанной в настоящем пункте, Оператор обрабатывает указанные персональные данные в отношении следующих категорий лиц: работники, лица, работающие по трудовым договорам.
        </p>
        <p>
            <b>6) Обеспечение соблюдения пенсионного законодательства РФ</b>
        </p>
        <ul>
            <li>
                <p>
                    имя, фамилия, отчество;
                </p>
            </li>
            <li>
                <p>
                    пол;
                </p>
            </li>
            <li>
                <p>
                    дата и место рождения;
                </p>
            </li>
            <li>
                <p>
                    паспортные данные;
                </p>
            </li>
            <li>
                <p>
                    адрес регистрации по месту жительства;
                </p>
            </li>
            <li>
                <p>
                    адрес фактического проживания;
                </p>
            </li>
            <li>
                <p>
                    номер мобильного телефона;
                </p>
            </li>
            <li>
                <p>
                    адрес электронной почты;
                </p>
            </li>
            <li>
                <p>
                    снилс;
                </p>
            </li>
            <li>
                <p>
                    инн;
                </p>
            </li>
            <li>
                <p>
                    сведения об образовании, квалификации;
                </p>
            </li>
            <li>
                <p>
                    номер лицевого счета;
                </p>
            </li>
            <li>
                <p>
                    семейное положение, наличие детей, родственные связи;
                </p>
            </li>
            <li>
                <p>
                    сведения о трудовой деятельности, в том числе наличие поощрений, награждений и (или) дисциплинарных взысканий;
                </p>
            </li>
            <li>
                <p>
                    данные о регистрации брака;
                </p>
            </li>
            <li>
                <p>
                    сведения о воинском учете;
                </p>
            </li>
            <li>
                <p>
                    сведения о доходе с предыдущего места работы;
                </p>
            </li>
            <li>
                <p>
                    сведения о состоянии здоровья.
                </p>
            </li>
        </ul>
        <p>
            Для достижения цели обработки, указанной в настоящем пункте, Оператор обрабатывает указанные персональные данные в отношении следующих категорий лиц: работники, лица, работающие по трудовым договорам.
        </p>
        <p>
            Разрешаю Оператору производить автоматизированную, а также осуществляемую без использования средств автоматизации обработку моих персональных данных, а именно: сбор, запись, систематизацию, накопление, хранение, уточнение (обновление, изменение), извлечение, использование, передачу (предоставление, доступ), обезличивание, блокирование, удаление, уничтожение.
        </p>
        <p>
            Согласие на обработку персональных данных действует до момента отзыва Субъектом согласия на обработку персональных данных. Субъект вправе отозвать настоящее согласие на обработку своих персональных данных, письменно уведомив об этом Оператора по адресу электронной почты, указанной на Сайте в разделе «Контакты» или по следующим адресам:
        </p>
        <p>
            <br>
            <a href="mailto:info@italgas.ru" title="mailto:info@italgas.ru">info@italgas.ru</a>
        </p>
        <p>
            <b>Оператор обрабатывает персональные данные в соответствии с Политикой в отношении обработки персональных данных, размещенной по адресу:&nbsp;</b><a href="https://diesel-gas.ru/politika-pd/">https://diesel-gas.ru/politika-pd/</a>
        </p>
        <p>
            Юридическая информация
        </p>
        <p>
            ООО «Автогаз Инжиниринг»<br>
            ИНН 5047160400 ОГРН 1145047010866<br>
            юр.адрес: 141707, Московская область, г. Долгопрудный, Лихачевский проезд, д.33, стр.1
        </p>
    </div>
    <div class="button-line">
        <div class="accept" data-id-attr>Принимаю</div>
        <div class="close-modal" data-id-attr>Не принимаю</div>
    </div>
</div>
<div class="wrp-modal"></div>


<div id="wjcallback-modal">
    <div id="WJCForm126" class="wjcallbackform our-projects" role="dialog" data-id="126" data-itemid="165">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form method="post" action="" class="form-validate">

                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">×</span></button>
                    </div>

                    <div class="modal-body">

                        <div class="informtext one-click-desc">
                            Оставьте свои данные, чтобы мы начали просчёт            			</div>

                        <div class="inputcont">
                            <input type="text" placeholder="Имя *" value="" class="inputbox required form-control" data-error="Укажите ваше имя" id="WJCForm126_name" name="NAME" required>
                        </div>

                        <div class="inputcont">
                            <input type="text" placeholder="Телефон *" value="" class="inputbox required form-control" data-error="Укажите ваш телефон" id="WJCForm126_phone" name="PHONE" required>
                        </div>

                        <div class="inputcont">
                            <input type="text" placeholder="Email " value="" class="inputbox  form-control" data-error="Email не указан или указан в неправильном формате" id="WJCForm126_email" name="EMAIL">
                        </div>

                        <div class="inputcont">
                            <textarea id="WJCForm126_comment" rows="4" cols="10" placeholder="Комментарий " data-error="Добавьте комментарий" name="TEXT" class="customer-comment "></textarea>
                        </div>
                        <input type="hidden" name="g-recaptcha-response"  id="g-recaptcha-response" value="">

                        <div class="inputcont">
                            <label for="politikaInThree" id="WJCForm126_tos"
                                   class="tos">
                                <input type="checkbox" id="politikaInThree" required>
                                <span>Отправляя данную форму, я подтверждаю, что ознакомился с <a href="https://diesel-gas.ru/politika-pd/" target="_blank">Политикой в отношении обработки персональных данных (ПДн)</a>  и даю свое <a href="https://diesel-gas.ru/soglasie-pd/" target="_blank">согласие на обработку ПДн</a>,  включая сбор, хранение и использование в целях, указанных в Политике.</span>
                            </label>
                        </div>

                    </div>

                    <div class="modal-footer">
                        <input type="hidden" name="244afe954f5c40112381f7287919e0df" value="1">        			<button class="btn" type="submit">Отправить</button>
                    </div>
                </form>
            </div>
        </div>
    </div>


    <script src="/modules/mod_wedal_joomla_callback/assets/js/jquery.maskedinput.min.js" charset="utf-8"></script>
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            $("#WJCForm126_phone").mask("+7 (999) 999-99-99");
        });
    </script>
</div>
<?
if(SITE_SERVER_NAME == 'diesel-gas.ru'):?>
?>
<script type="text/javascript" >
                (function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)};
                    m[i].l=1*new Date();
                    for (var j = 0; j < document.scripts.length; j++) {if (document.scripts[j].src === r) { return; }}
                    k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)})
                (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym");

                ym(24290608, "init", {
                    clickmap:true,
                    trackLinks:true,
                    accurateTrackBounce:true,
                    params:'',
                    webvisor:true,
                    ecommerce:"dataLayer"
                });
            </script>
            <noscript><div><img src="https://mc.yandex.ru/watch/24290608" style="position:absolute; left:-9999px;" alt="" /></div></noscript>
            <!-- /Yandex.Metrika counter -->
<?endif?>
</body>
</html>