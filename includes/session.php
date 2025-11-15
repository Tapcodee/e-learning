<?php
if (!defined('_TAP')) {
    die('truy cập không hợp lệ');
}


function setSession($key, $value)
{
    if (!empty(session_id())) {
        $_SESSION[$key] = $value;
        return true;
    }
    return false;
}


function getSession($key)
{
    if (empty($key)) {
        return $_SESSION;
    } else {
        if (isset($_SESSION[$key])) {
            return $_SESSION[$key];
        }
    }
    return false;
}


function removeSession($key)
{
    if (empty($key)) {
        session_destroy();
        return true;
    } else {
        if (isset($_SESSION[$key])) {
            unset($_SESSION[$key]);
            return true;
        }
    }
    return false;
}

//tạo session dùng 1 lần
function setSessionFlash($key, $value)
{
    $key = $key . 'flash';

    setSession($key, $value);
}
function getSessionFlash($key)
{
    $key = $key . 'flash';
    $value = getSession($key);
    removeSession($key);
    return $value;
}
