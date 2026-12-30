/**
 * @package Helix Ultimate Framework
 * @author JoomShaper https://www.joomshaper.com
 * @copyright Copyright (c) 2010 - 2018 JoomShaper
 * @license http://www.gnu.org/licenses/gpl-2.0.html GNU/GPLv2 or Later
 */
(function () {
    function init() {
        var form   = document.getElementById('WJCForm131');
        var select = document.getElementById('WJCForm131_vacancy');
        var hidden = document.getElementById('WJCForm131_vacanc');

        if (!form || !select) {
            console.warn('форма или select не найдены');
            return;
        }

        window.addEventListener('click', function (e) {
            var link = e.target.closest && e.target.closest('.wjcallback-link');
            if (!link) return;

            e.preventDefault();
            e.stopPropagation();
            e.stopImmediatePropagation();

            var id = link.getAttribute('data-id');
            var option = id ? select.querySelector('option[id-param="' + id + '"]') : null;

            if (option) {
                select.value = option.value;
                if (hidden) hidden.value = option.textContent.trim();
                select.dispatchEvent(new Event('change', { bubbles: true }));
            }

            var offsetTop = form.getBoundingClientRect().top + window.pageYOffset - 80;
            window.scrollTo({ top: offsetTop, behavior: 'smooth' });

            form.classList.add('wjc-highlight');
            setTimeout(function () { form.classList.remove('wjc-highlight'); }, 1500);
        }, true);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();

// === Глобальные функции для Yandex SmartCaptcha ===
// Должны быть в глобальной области, т.к. captcha.js?onload=onloadFunction
// вызывает функцию по имени из window.
let widgetId;

function onloadFunction() {
    if (!window.smartCaptcha) {
        return;
    }

    widgetId = window.smartCaptcha.render('smartcaptcha-container', {
        sitekey: 'ysc1_iz0mEEeReLOlB6icSa4QBF6LHyljvlQzqWFX6tsMad474296',
        invisible: true,
        callback: function (token) {
            if (typeof token !== 'string' || !token.length) {
                return;
            }
            sendVacancyForm(token);
        }
    });
}

function sendVacancyForm(token) {
    var form = document.querySelector('#WJCForm131 form');
    if (!form) {
        return;
    }

    var data = new FormData(form);
    data.append('smart-token', token);

    fetch('/vacansies.php', {
        method: 'POST',
        body: data
    })
        .then(function (r) { return r.json(); })
        .then(function (datainfo) {
            if (datainfo) {
                var msg = document.querySelector('#WJCForm131 .message-container');
                if (msg) {
                    msg.innerHTML = '<p style="padding:50px;">Спасибо! Мы скоро свяжемся с вами</p>';
                }
                var footer = document.querySelector('#WJCForm131 .modal-footer');
                if (footer) {
                    footer.style.display = 'none';
                }
            } else {
                alert('Произошла ошибка, обратитесь к администратору.');
            }
        })
        .catch(function () {
            alert('Произошла ошибка, обратитесь к администратору.');
        });
}

jQuery(function ($) {

    $('#WJCForm128_tos input').click(function(e){

        if($(this).is(':checked')){
            e.preventDefault();

            var id_attr = this.id;

            $('.cookie-modal,.wrp-modal').addClass('show');
            $('.cookie-modal .accept').attr('data-id-attr',id_attr);
            $('.cookie-modal .close-modal').attr('data-id-attr',id_attr);
        }

    })

    $('#WJCForm126_tos input').click(function(e){

        if($(this).is(':checked')){
            e.preventDefault();
            var id_attr = this.id;

            $('.cookie-modal').addClass('show');
            $('.cookie-modal .accept').attr('data-id-attr',id_attr);
            $('.cookie-modal .close-modal').attr('data-id-attr',id_attr);
        }

    })

    $('.cookie-modal .close-modal').click(function(){

        var id_attr = $(this).attr('data-id-attr');

        $('.cookie-modal,.wrp-modal').removeClass('show');

        $('#'+id_attr).prop('checked', false);
    })

    $('.cookie-modal .accept').click(function(){

        var id_attr = $(this).attr('data-id-attr');

        $('.cookie-modal,.wrp-modal').removeClass('show')

        $('#'+id_attr).prop('checked', true);
    })


    $('#WJCForm131 form').submit(function(e) {
        e.preventDefault();
        if (!window.smartCaptcha || widgetId === undefined) {
            console.warn('SmartCaptcha ещё не готов');
            return;
        }
        window.smartCaptcha.execute(widgetId);
    });

    $('#WJCForm128 form').submit(function(e){
        e.preventDefault();
        var form = $(this);

        grecaptcha.ready(function() {
            grecaptcha.execute('6Lf4Z-grAAAAAMxcwxzutQwOHxoGv41SowOy9uJQ', {action: 'homepage'}).then(function(token) {
                document.getElementById('g-recaptcha-response').value=token;
                $.ajax({
                    type: "POST",
                    url: "/form.php",
                    data: form.serialize()

                }).done(function (datainfo) {
                    if (datainfo) {
                        $('#WJCForm128 .message-container').html('Спасибо! Мы скоро свяжемся с вами');
                        $('#WJCForm128 .modal-footer').hide();
                    } else {
                        alert('Произошла ошибка, обратитесь к администратору.');
                    }
                });
            });
        });


    })

    $('#WJCForm129 form').submit(function(e){
        e.preventDefault();
        var form = $(this);

        grecaptcha.ready(function() {
            grecaptcha.execute('6Lf4Z-grAAAAAMxcwxzutQwOHxoGv41SowOy9uJQ', {action: 'homepage'}).then(function(token) {
                document.getElementById('g-recaptcha-response').value=token;
                $.ajax({
                    type: "POST",
                    url: "/form.php",
                    data: form.serialize()

                }).done(function (datainfo) {
                    if (datainfo) {
                        $('#WJCForm129 .message-container').html('<p style="padding:50px;">Спасибо! Мы скоро свяжемся с вами</p>');
                        $('#WJCForm129 .modal-footer').hide();
                    } else {
                        alert('Произошла ошибка, обратитесь к администратору.');
                    }
                });
            });
        });




    })


    $('#WJCForm127 form').submit(function(e){
        e.preventDefault();
        var form = $(this);

        grecaptcha.ready(function() {
            grecaptcha.execute('6Lf4Z-grAAAAAMxcwxzutQwOHxoGv41SowOy9uJQ', {action: 'homepage'}).then(function(token) {
                document.getElementById('g-recaptcha-response').value=token;
                $.ajax({
                    type: "POST",
                    url: "/form.php",
                    data: form.serialize()

                }).done(function (datainfo) {
                    if (datainfo) {
                        $('#WJCForm127 .message-container').html('Спасибо! Мы скоро свяжемся с вами');
                        $('#WJCForm127 .modal-footer').hide();
                    } else {
                        alert('Произошла ошибка, обратитесь к администратору.');
                    }
                });
            });
        });


    })



    $('#WJCForm126 form').submit(function(e){
        e.preventDefault();
        var form = $(this);

        grecaptcha.ready(function() {
            grecaptcha.execute('6Lf4Z-grAAAAAMxcwxzutQwOHxoGv41SowOy9uJQ', {action: 'homepage'}).then(function(token) {
                document.getElementById('g-recaptcha-response').value=token;
                $.ajax({
                    type: "POST",
                    url: "/form.php",
                    data: form.serialize()

                }).done(function (datainfo) {
                    if (datainfo) {
                        $('#WJCForm126 .modal-body').html('Спасибо! Мы скоро свяжемся с вами');
                        $('#WJCForm126 .modal-footer').hide();
                    } else {
                        alert('Произошла ошибка, обратитесь к администратору.');
                    }
                });
            });
        });


    })




    $('.sppb-panel-modern').each(function(){
        $(this).click(function(){
            if($('.sppb-panel-heading',this).hasClass('active')){
                $('.sppb-panel-heading',this).removeClass('active');
                $('.sppb-panel-collapse',this).slideUp();
            }
            else{
                $('.sppb-panel-heading',this).addClass('active');
                $('.sppb-panel-collapse',this).slideDown();

            }



        })
    })


    /*$('.wjcallback-link').click(function(e){
        e.preventDefault();
        $('#wjcallback-modal').addClass('show');
    })*/

    $('#wjcallback-modal .close').click(function(e){
        e.preventDefault();
        $('#wjcallback-modal').removeClass('show');
    })

    // Stikcy Header
    if ($('body').hasClass('sticky-header')) {
        var header = $('#sp-header');

        if($('#sp-header').length) {
            var headerHeight = header.outerHeight();
            var stickyHeaderTop = header.offset().top;
            var stickyHeader = function () {
                var scrollTop = $(window).scrollTop();
                if (scrollTop > stickyHeaderTop) {
                    header.addClass('header-sticky');
                } else {
                    if (header.hasClass('header-sticky')) {
                        header.removeClass('header-sticky');
                    }
                }
            };
            stickyHeader();
            $(window).scroll(function () {
                stickyHeader();
            });
        }

        if ($('body').hasClass('layout-boxed')) {
            var windowWidth = header.parent().outerWidth();
            header.css({"max-width": windowWidth, "left": "auto"});
        }
    }

    // go to top
    $(window).scroll(function () {
        if ($(this).scrollTop() > 100) {
            $('.sp-scroll-up').fadeIn();
        } else {
            $('.sp-scroll-up').fadeOut(400);
        }
    });

    $('.sp-scroll-up').click(function () {
        $("html, body").animate({
            scrollTop: 0
        }, 600);
        return false;
    });

    // Preloader
    $(window).on('load', function () {
        $('.sp-preloader').fadeOut(500, function() {
            $(this).remove();
        });
    });

    //mega menu
    $('.sp-megamenu-wrapper').parent().parent().css('position', 'static').parent().css('position', 'relative');
    $('.sp-menu-full').each(function () {
        $(this).parent().addClass('menu-justify');
    });

    // Offcanvs
    $('#offcanvas-toggler').on('click', function (event) {
        event.preventDefault();
        $('.offcanvas-init').addClass('offcanvas-active');
    });

    $('.close-offcanvas, .offcanvas-overlay').on('click', function (event) {
        event.preventDefault();
        $('.offcanvas-init').removeClass('offcanvas-active');
    });

    $(document).on('click', '.offcanvas-inner .menu-toggler', function(event){
        event.preventDefault();
        $(this).closest('.menu-parent').toggleClass('menu-parent-open').find('>.menu-child').slideToggle(400);
    });

    //Tooltip
    $('[data-toggle="tooltip"]').tooltip();

    // Article Ajax voting
    $('.article-ratings .rating-star').on('click', function (event) {
        event.preventDefault();
        var $parent = $(this).closest('.article-ratings');

        var request = {
            'option': 'com_ajax',
            'template': template,
            'action': 'rating',
            'rating': $(this).data('number'),
            'article_id': $parent.data('id'),
            'format': 'json'
        };

        $.ajax({
            type: 'POST',
            data: request,
            beforeSend: function () {
                $parent.find('.fa-spinner').show();
            },
            success: function (response) {
                var data = $.parseJSON(response);
                $parent.find('.ratings-count').text(data.message);
                $parent.find('.fa-spinner').hide();

                if(data.status)
                {
                    $parent.find('.rating-symbol').html(data.ratings)
                }

                setTimeout(function(){
                    $parent.find('.ratings-count').text('(' + data.rating_count + ')')
                }, 3000);
            }
        });
    });

    //  Cookie consent
    $('.sp-cookie-allow').on('click', function(event) {
        event.preventDefault();

        var date = new Date();
        date.setTime(date.getTime() + (30 * 24 * 60 * 60 * 1000));
        var expires = "; expires=" + date.toGMTString();
        document.cookie = "spcookie_status=ok" + expires + "; path=/";

        $(this).closest('.sp-cookie-consent').fadeOut();
    });

    $(".btn-group label:not(.active)").click(function()
    {
        var label = $(this);
        var input = $('#' + label.attr('for'));

        if (!input.prop('checked')) {
            label.closest('.btn-group').find("label").removeClass('active btn-success btn-danger btn-primary');
            if (input.val() === '') {
                label.addClass('active btn-primary');
            } else if (input.val() == 0) {
                label.addClass('active btn-danger');
            } else {
                label.addClass('active btn-success');
            }
            input.prop('checked', true);
            input.trigger('change');
        }
        var parent = $(this).parents('#attrib-helix_ultimate_blog_options');
        if( parent ){
            showCategoryItems( parent, input.val() )
        }
    });
    $(".btn-group input[checked=checked]").each(function()
    {
        if ($(this).val() == '') {
            $("label[for=" + $(this).attr('id') + "]").addClass('active btn btn-primary');
        } else if ($(this).val() == 0) {
            $("label[for=" + $(this).attr('id') + "]").addClass('active btn btn-danger');
        } else {
            $("label[for=" + $(this).attr('id') + "]").addClass('active btn btn-success');
        }
        var parent = $(this).parents('#attrib-helix_ultimate_blog_options');
        if( parent ){
            parent.find('*[data-showon]').each( function() {
                $(this).hide();
            })
        }
    });


    function showCategoryItems(parent, value){
        var controlGroup = parent.find('*[data-showon]');
        controlGroup.each( function() {
            var data = $(this).attr('data-showon')
            data = typeof data !== 'undefined' ? JSON.parse( data ) : []
            if( data.length > 0 ){
                if(typeof data[0].values !== 'undefined' && data[0].values.includes( value )){
                    $(this).slideDown();
                }else{
                    $(this).hide();
                }
            }
        })
    }

    $(window).on('scroll', function(){
        var scrollBar = $(".sp-reading-progress-bar");
        if( scrollBar.length > 0 ){
            var s = $(window).scrollTop(),
                d = $(document).height(),
                c = $(window).height();
            var scrollPercent = (s / (d - c)) * 100;
            const postition = scrollBar.data('position')
            if( postition === 'top' ){
                // var sticky = $('.header-sticky');
                // if( sticky.length > 0 ){
                //     sticky.css({ top: scrollBar.height() })
                // }else{
                //     sticky.css({ top: 0 })
                // }
            }
            scrollBar.css({width: `${scrollPercent}%` })
        }

    })

});
const ellipsisText = (e, etc) => {
    const wordArray = e.innerHTML.split(" ");
    while (e.scrollHeight > e.offsetHeight) {
        wordArray.pop();
        e.innerHTML = wordArray.join(" ") + (etc || "...");
    }
};
[].forEach.call(document.querySelectorAll(".article-header h2, .trim-title .sppb-article-info-wrap > h3 > a, .trim-title-scroller .sppb-articles-carousel-content > a"), function(elem) {
    ellipsisText(elem);
});