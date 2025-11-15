<?php
const _TAP = TRUE;

const _MODULES = 'dashboard';
const _ACTION = 'index';

const _HOST = 'localhost';
const _DB = 'tapp';
const _USER = 'root';
const _PASS = '';
const _DRIVER = 'mysql';




const _DEBUG = TRUE;


//thiết lập host
define('_HOST_URL', 'http://' . $_SERVER['HTTP_HOST'] . '/dacou');
define('_HOST_URL_TEMPLATES', _HOST_URL . '/templates');


//thiết lập PATH
define('_PATH_URL', __DIR__);
define('_PATH_URL_TEMPLATES', _PATH_URL . '/templates');