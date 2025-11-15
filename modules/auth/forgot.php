<?php
if (!defined('_TAP')) {
    die('truy cập không hợp lệ');
}
$data = [
    'title' => 'Quên mật khẩu'
];
layout('header-auth', $data);



if (isPost()) {

    $filter = filterData();
    $errors = [];

    if (empty($filter['email'])) {
        $errors['email']['required'] = 'Email không được để trống';
    } else {
        if (!validateEmail(trim($filter['email']))) {
            $errors['email']['validate'] = 'Email không đúng định dạng';
        }
    }
    if (empty($errors)) {
        if (!empty($filter['email'])) {
            $email = trim($filter['email']);
            $checkEmail = getOne("SELECT * FROM users WHERE email='$email' ");

            if (!empty($checkEmail)) {
                $fogot_token = sha1(uniqid() . time());
                $data = [
                    'foget_token' => $fogot_token
                ];
                $updateStatus = update('users', $data, "id=" . $checkEmail['id']);
                if ($updateStatus) {
                    $emailTo = $email;
                    $subject = 'Đặt lại mật khẩu';
                    $content = 'Bạn đang yêu cầu đặt lại mật khẩu.<br> Để đặt lại mật khẩu, vui lòng nhấn vào liên kết bên dưới:<br>';
                    $content .= _HOST_URL . '?module=auth&action=reset&token=' . $fogot_token . '<br>' . 'Trân trọng cảm ơn!';
                    sendMail($emailTo, $subject, $content);
                    setSessionFlash('msg', 'Gửi mail khôi phục tài khoản thành công. Vui lòng kiểm tra email để kích hoạt tài khoản');
                    setSessionFlash('msg_type', 'success');
                } else {
                    setSessionFlash('msg', 'Đã có lỗi xảy ra, vui lòng thử lại');
                    setSessionFlash('msg_type', 'danger');
                }
            } else {
                setSessionFlash('msg', 'vui lòng nhập đúng email');
                setSessionFlash('msg_type', 'danger');
            }
        }
    } else {
        setSessionFlash('msg', 'vui lòng kiểm tra lại dữ liệu nhập vào');
        setSessionFlash('msg_type', 'danger');
        setSessionFlash('errors', $errors);
        setSessionFlash('oldData', $filter);
    }
    $msg = getSessionFlash('msg');
    $msg_type = getSessionFlash('msg_type');
    $oldData = getSessionFlash('oldData');
    $errorsArr = getSessionFlash('errors');
}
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
                        <h2 class=" fw-normal mb-5 me-3">Quên mật khẩu</h2>

                    </div>

                    <div data-mdb-input-init class="form-outline mb-4">
                        <input type="text" name="email" class="form-control form-control-lg" placeholder="nhập email"
                            value="<?php
                                    if (!empty($oldData)) {
                                        echo oldData($oldData, 'email');
                                    }
                                    ?>" />
                        <?php if (!empty($errorsArr)) {
                            echo formError($errorsArr, 'email');
                        } ?>

                    </div>

                    <div class="text-center text-lg-start mt-4 pt-2">
                        <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg"
                            style="padding-left: 2.5rem; padding-right: 2.5rem;">Gửi</button>
                        <p class="small fw-bold mt-2 pt-1 mb-0"> <a
                                href="<?php echo _HOST_URL; ?>?module=auth&action=login" class="link-danger">Đăng nhập
                            </a></p>
                    </div>

                </form>
            </div>
        </div>
    </div>
</section>
<?php
layout('footer');