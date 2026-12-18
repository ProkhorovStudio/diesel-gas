function isAcceptCookies(){
    return localStorage.getItem('acceptCookies') === 'Y';
}
function setAcceptCookies() {
    localStorage.setItem('acceptCookies', 'Y');
}

function removeCookiesBlock(){
    document.querySelector('.diesel-cookies').remove();
}

function showAcceptCookies(){
    var dieselCookies = document.createElement('div');
    dieselCookies.classList.add('diesel-cookies');
    dieselCookies.innerHTML = '<div class="item"><div class="text">Сайт использует файлы cookie и сервисы веб-аналитики (в т.ч. Яндекс.Метрику). Продолжая использование сайта, вы соглашаетесь на обработку пользовательских данных в соответствии с <a target="_blank" href="/politika-cookie/">Политикой обработки файлов cookie.</a>Отключить cookie можно в настройках вашего браузера.</div><div class="button"><a href="#" onclick="setAcceptCookies(); removeCookiesBlock(); return false;">Принять</a><a href="#" onclick="removeCookiesBlock(); return false;">Закрыть</a></div></div>';
    document.querySelector('body').appendChild(dieselCookies);
}

document.addEventListener('DOMContentLoaded', function (){

    if(!isAcceptCookies()){
        showAcceptCookies();
    }
});