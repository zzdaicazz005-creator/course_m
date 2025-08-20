<?php
const _TI = true;
const _MODULES = 'dashboard';
const _ACTION = 'index';

// khai bao database
const _HOST = 'localhost';
const _DB = 'manager_tien';
const _USER = 'root';
const _PASS = '';
const _DRIVER = 'mysql';

//debug error
const _DEBUG = true;

// thiep lap host
define('_HOST_URL', 'http://'. $_SERVER['HTTP_HOST'] . '/manager_course');
define('_WEB_HOST_ROOT', _HOST_URL); // ✅ thêm dòng này
define('_HOST_URL_TEMPLATES', _HOST_URL . '/templates');

//thiet lapp path;
define('_PATH_URL', __DIR__);
define('_PATH_URL_TEMPLATES', _PATH_URL. '/templates');


