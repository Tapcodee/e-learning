<?php
if (!defined('_TAP')) {
    die('truy cập không hợp lệ');
}
$data = [
    'title' => 'Đặt lại mật khẩu'
];
layout('header-auth', $data);

$filterGet = filterData('get');

if (!empty($filterGet['token'])) {
    $tokenReset = $filterGet['token'];
}

if (!empty($tokenReset)) {
    $checkToken = getOne("SELECT * fROM users WHERE foget_token = '$tokenReset'");
    if (!empty($checkToken)) {
        if (isPost()) {
            $filter = filterData();
            $errors = [];

            if (empty($filter['password'])) {
                $errors['password']['required'] = 'Mật khẩu không được để trống';
            } else {
                if (strlen(trim($filter['password'])) <= 6) {
                    $errors['password']['length'] = 'Mật khẩu phải lớn hơn 6 ký tự';
                }
            }

            if (empty($filter['confirm_pass'])) {
                $errors['confirm_pass']['required'] = 'Vui lòng nhập lại';
            } else {
                if (trim($filter['password']) !== trim($filter['confirm_pass'])) {
                    $errors['confirm_pass']['length'] = 'mật khẩu nhập lại không khớp';
                }
            }

            if (empty($errors)) {
                $password = password_hash($filter['password'], PASSWORD_DEFAULT);
                $data = [
                    'password' => $password,
                    'foget_token' => null,
                    'update_at' => date('Y-m-d H:i:s')
                ];
                $updateStatus = update('users', $data, "id=" . $checkToken['id']);
                if ($updateStatus) {
                    $emailTo = $checkToken['email'];
                    $subject = 'Đổi mật khẩu thành công.';
                    $content = 'Đổi mật khẩu thành công.<br>';
                    sendMail($emailTo, $subject, $content);
                    setSessionFlash('msg', 'Đổi mật khẩu thành công. Vui lòng đăng nhập lại');
                    setSessionFlash('msg_type', 'success');
                } else {
                    setSessionFlash('msg', 'Đã có lỗi xảy ra, vui lòng thử lại');
                    setSessionFlash('msg_type', 'danger');
                }
            } else {
                setSessionFlash('msg', 'vui lòng kiểm tra lại dữ liệu nhập vào');
                setSessionFlash('msg_type', 'danger');
                setSessionFlash('errors', $errors);
                setSessionFlash('oldData', $filter);
            }
        }
    } else {
        getMsg('Liên kết không hợp lệ hoặc đã hết hạn', 'danger');
    }
} else {
    getMsg('Liên kết không hợp lệ hoặc đã hết hạn', 'danger');
}



$msg = getSessionFlash('msg');
$msg_type = getSessionFlash('msg_type');
$oldData = getSessionFlash('oldData');
$errorsArr = getSessionFlash('errors');
?>


<section class="vh-100">
    <div class="container-fluid h-custom">
        <div class="row d-flex justify-content-center align-items-center h-100">
            <div class="col-md-9 col-lg-6 col-xl-5">
                <img src="<?php echo _HOST_URL_TEMPLATES; ?>/assets/image/draw2.webp" class="img-fluid"
                    alt="Sample image">
            </div>
            <div class="col-md-8 col-lg-6 col-xl-4 offset-xl-1">
                <?php if (!empty($msg) && !empty($msg_type)) getMsg($msg, $msg_type) ?>
                <form method="post" action="" enctype="multipart/form-data">
                    <div class="d-flex flex-row align-items-center justify-content-center justify-content-lg-start">
                        <h2 class=" fw-normal mb-5 me-3">Đặt lại mật khẩu</h2>

                    </div>


                    <div data-mdb-input-init class="form-outline mb-4">
                        <input type="password" name="password" class="form-control form-control-lg"
                            placeholder="nhập mật khẩu mới" />
                        <?php if (!empty($errorsArr)) {
                            echo formError($errorsArr, 'password');
                        } ?>
                    </div>

                    <div data-mdb-input-init class="form-outline mb-4">
                        <input type="password" name="confirm_pass" class="form-control form-control-lg"
                            placeholder="nhập lại mật khẩu mới" />
                        <?php
                        if (!empty($errorsArr)) {
                            echo formError($errorsArr, 'confirm_pass');
                        } ?>
                    </div>

                    <div class="text-center text-lg-start mt-4 pt-2">
                        <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg"
                            style="padding-left: 2.5rem; padding-right: 2.5rem;">Gửi</button>

                    </div>
                    <p class="small fw-bold mt-2 pt-1 mb-0"> <a style="margin-top: 15px;"
                            href="<?php echo _HOST_URL; ?>?module=auth&action=register" class="link-danger">Đăng
                            nhập</a></p>
                </form>
            </div>
        </div>
    </div>
</section>
<?php
layout('footer');
