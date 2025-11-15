<?php
if (!defined('_TAP')) {
    die('truy cập không hợp lệ');
}
$data = [
    'title' => 'logout'
];

if (checkLogin()) {
    $token = getSession('token_login');
    $removeToken = delete('token_login', "token='$token'");
    if ($removeToken) {
        removeSession('token_login');
        redirect('?module=auth&action=login');
    } else {
        setSessionFlash('msg', 'Lỗi hệ thống,vui lòng thử lại sau');
        setSessionFlash('msg_type', 'danger');
    }
} else {
    setSessionFlash('msg', 'Lỗi hệ thống,vui lòng thử lại sau');
    setSessionFlash('msg_type', 'danger');
}
