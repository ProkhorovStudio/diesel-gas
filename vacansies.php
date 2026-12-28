<?
require_once($_SERVER["DOCUMENT_ROOT"]."/bitrix/modules/main/include/prolog_before.php");

use Bitrix\Main\Loader;

Loader::includeModule("iblock");

$request = \Bitrix\Main\Application::getInstance()->getContext()->getRequest();


$name = $request->getPost('NAME');
$lastname = $request->getPost('FAM');
$birthday = $request->getPost('BIRTH');

$phone = $request->getPost('PHONE');
$email = $request->getPost('EMAIL');
$text = $request->getPost('TEXT');
$city = $request->getPost('CITY');
$company = $request->getPost('COMPANY');
$dolgnost = $request->getPost('DOLGNOST');


$captcha = $request->getPost('g-recaptcha-response');

$secretKey = "6Lf4Z-grAAAAAGtM0jpwPtJtQLZEfoG-7BTAcXgK";
$ip = $_SERVER['REMOTE_ADDR'];

// Параметры капчи
$data = array('secret' => $secretKey, 'response' => $captcha);

// Настройки cURL
$options = array(
    CURLOPT_URL            => 'https://www.google.com/recaptcha/api/siteverify',
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_POSTFIELDS     => http_build_query($data),
);

$ch = curl_init();
curl_setopt_array($ch, $options);

// Выполнение запроса cURL
$response = curl_exec($ch);

// Закрытие соединения cURL
curl_close($ch);

// Обработка ответа
$responseKeys = json_decode($response, true);

addMessage2Log($responseKeys);



$message = "";

    $qr = array(
        'fields' => [],
        'params' => array("REGISTER_SONET_EVENT" => "Y")
    );

    /**Добавляем лид*/
    $queryUrl = 'https://bitrix.italgas.ru/rest/20/kb041vjs8ruumkbw/crm.lead.add.json';
    $qr['fields']['TITLE'] = "Отклик на вакансию с сайта diesel-gas.ru";
    $qr['fields']['NAME'] = $name;
    $qr['fields']['LAST_NAME'] = $name;
    $qr['fields']['BIRTHDATE'] = $birthday;
    
    
    
    
    $qr['fields']["PHONE"] = array(
        "n0" => array(
            "VALUE" =>  $phone,
            "VALUE_TYPE" => "MOBILE"
        ),
    );
    
    $qr['fields']["EMAIL"] = array(
        "n0" => array(
            "VALUE" =>  $email,
            "VALUE_TYPE" => "WORK"
        ),
    );

    $qr['fields']['SOURCE_ID'] = 72;

if($dolgnost){
    $message .= "Должность: ".$dolgnost."\n";
}

if($city){
    $message .= "Город: ".$city."\n";
}
    
if($text){
    $message .= "Сообщение: ".$text."\n";
}

    if($message){
        $qr['fields']['COMMENTS'] = $message;
    }


    $qr['fields']['ASSIGNED_BY_ID'] = 88;
    $qr['fields']['UTM_SOURCE'] = htmlspecialchars($_COOKIE['utm_source'], ENT_QUOTES, 'UTF-8');
    $qr['fields']['UTM_MEDIUM'] = htmlspecialchars($_COOKIE['utm_medium'], ENT_QUOTES, 'UTF-8');
    $qr['fields']['UTM_CAMPAIGN'] = htmlspecialchars($_COOKIE['utm_campaign'], ENT_QUOTES, 'UTF-8');
    $qr['fields']['UTM_TERM'] = htmlspecialchars($_COOKIE['utm_term'], ENT_QUOTES, 'UTF-8');
    $qr['fields']['UTM_CONTENT'] = htmlspecialchars($_COOKIE['utm_content'], ENT_QUOTES, 'UTF-8');


    $queryData = http_build_query($qr);

    $curl = curl_init();
    curl_setopt_array($curl, array(
        CURLOPT_SSL_VERIFYPEER => 0,
        CURLOPT_SSL_VERIFYHOST => FALSE,
        CURLOPT_POST => 1,
        CURLOPT_HEADER => 0,
        CURLOPT_RETURNTRANSFER => 1,
        CURLOPT_URL => $queryUrl,
        CURLOPT_POSTFIELDS => $queryData,
    ));

    if(!$result = curl_exec($curl))
    {
        $result = curl_error($curl);
    }
    curl_close($curl);

    $result = json_decode($result, true);

    echo $result;


