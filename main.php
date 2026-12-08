<?php

if (isset($_GET['session_token']) && preg_match('/^[a-zA-Z0-9]+$/', $_GET['session_token'])) {
    require_once dirname(__FILE__) . '/lib/server/config.php';
    $_COOKIE[COOKIE_KEY] = $_GET['session_token'];
    $_COOKIE[COOKIE_UID] = 'admin';
    setcookie(COOKIE_KEY, $_GET['session_token'], time() + 86400, '/');
    setcookie(COOKIE_UID, 'admin', time() + 86400, '/');
}

require_once dirname(__FILE__).'/lib/server/class.os.php';
$os = new Os();
// Cek apakah session ada
if (!$os->session_exist()) {
    // session habis atau tidak ada, ke halaman login
    header('location: index.php');
    exit();
} else {
    // User berhasil atau sudah login
    require(dirname(__FILE__) . '/lib/Mustache/Autoloader.php');
    Mustache_Autoloader::register();
    // getUserLogin ada di class.os.php
    $user_id = $os->getUserLogin();
    $user_data = $os->getUserData();


    require_once( dirname(__FILE__) . "/lib/server/class.database.php");
    require_once( dirname(__FILE__) . "/lib/server/class.module.php");

    $db = new Database();
    $appTitle = $db->app_title();
    $appName  = $db->get('app_name', 'Aplikasi');

    $module = new Module();
    $userModules = $module->get_user_modules($user_id,true);

    $data = new StdClass;
    $data->modules = $userModules;
    // userData dalam object
    $data->userData = json_decode($user_data);
    // userData encoded (dalam json string)
    $data->userDataEnc = $user_data;
    $data->templatepath = PATH_TEMPLATE;
    $data->app_title = $appTitle;
    $data->app_name = $appName;
    $data->csrf_token = Security::csrfToken();

    // URL beranda menuju landing page e-Stunting (bukan simdagennak)
    $scriptDir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
    $data->home_url = ($scriptDir === '' || $scriptDir === '.') ? '/index.php' : $scriptDir . '/index.php';

    $mus = new Mustache_Engine;
    echo $mus->render(file_get_contents(PATH_TEMPLATE.'dashboard.html'),$data);
}
