<?php
if (!defined('_TAP')) {
    die('truy cập không hợp lệ');
}
$data = [
    'title' => 'Đăng ký'
];
layout('header-auth', $data);


if (isPost()) {

    $filter = filterData();
    $errors = [];

    if (empty(trim($filter['fullname']))) {
        $errors['fullname']['required'] = 'Họ tên không được để trống';
    } else {
        if (strlen(trim($filter['fullname'])) < 5) {
            $errors['fullname']['length'] = 'Họ tên phải lớn hơn 5 ký tự';
        } else {
            $email = trim($filter['email']);
            $checkEmail = getRows("SELECT id FROM users WHERE email='$email'");
            if ($checkEmail > 0) {
                $errors['email']['exits'] = 'Email ko tồn tại';
            }
        }
    }
    if (empty(trim($filter['email']))) {
        $errors['email']['required'] = 'Email không được để trống';
    } else {
        if (!validateEmail(trim($filter['email']))) {
            $errors['email']['validate'] = 'Email không đúng định dạng';
        } else {
            $email = trim($filter['email']);
            $checkEmail = getRows("SELECT id FROM users WHERE email='$email'");
            if ($checkEmail > 0) {
                $errors['email']['exits'] = 'Email đã tồn tại';
            }
        }
    }


    if (empty(trim($filter['phone']))) {
        $errors['phone']['required'] = 'Số điện thoại không được để trống';
    } else {
        if (!validatePhone(trim($filter['phone']))) {
            $errors['phone']['validate'] = 'Số điện thoại không đúng định dạng';
        }
    }

    if (empty(trim($filter['password']))) {
        $errors['password']['required'] = 'Mật khẩu không được để trống';
    } else {
        if (strlen(trim($filter['password'])) <= 6) {
            $errors['password']['length'] = 'Mật khẩu phải lớn hơn 6 ký tự';
        }
    }

    if (empty(trim($filter['confirm_pass']))) {
        $errors['confirm_pass']['required'] = 'Vui lòng nhập lại';
    } else {
        if (trim($filter['password']) !== trim($filter['confirm_pass'])) {
            $errors['confirm_pass']['length'] = 'mật khẩu nhập lại không khớp';
        }
    }

    if (empty($errors)) {
        $activeToken = sha1(uniqid() . time());
        $data = [
            'fullname' => trim($filter['fullname']),
            'email' => trim($filter['email']),
            'phone' => trim($filter['phone']),
            'password' => password_hash(trim($filter['password']), PASSWORD_DEFAULT),
            'avatar' => '/templates/uploads/avatardefault.jpg',
            'active_token' => $activeToken,
            'group_id' => 1,
            'created_at' => date('Y-m-d H:i:s'),
        ];
        $insertStatus = insert('users', $data);
        if ($insertStatus) {
            $emailTo = trim($filter['email']);
            $subject = 'Kích hoạt tài khoản';
            $content = 'Chúc mừng bạn đã đăng ký tài khoản thành công.<br> Vui lòng kích hoạt tài khoản bằng cách nhấn vào liên kết bên dưới:<br>';
            $content .= _HOST_URL . '?module=auth&action=active&token=' . $activeToken . '<br>' . 'Trân trọng cảm ơn!';
            sendMail($emailTo, $subject, $content);
            setSessionFlash('msg', 'Đăng ký tài khoản thành công. Vui lòng kiểm tra email để kích hoạt tài khoản');
            setSessionFlash('msg_type', 'success');
        } else {
            setSessionFlash('msg', 'Đăng ký tài khoản thất bại. Vui lòng thử lại');
            setSessionFlash('msg_type', 'danger');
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
                        <h2 class=" fw-normal mb-5 me-3">Đăng ký tài khoản</h2>

                    </div>

                    <!-- Email input -->
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input name="fullname" type="text" value="<?php
                                                                    if (!empty($oldData)) {
                                                                        echo oldData($oldData, 'fullname');
                                                                    }
                                                                    ?>" class="form-control form-control-lg"
                            placeholder="Họ tên" />
                        <?php
                        if (!empty($errorsArr)) {
                            echo formError($errorsArr, 'fullname');
                        }
                        ?>
                    </div>
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input name="email" type="text" value="<?php echo oldData($oldData, 'email') ?>"
                            class="form-control form-control-lg" placeholder="nhập email" />
                        <?php if (!empty($errorsArr)) {
                            echo formError($errorsArr, 'email');
                        } ?>
                    </div>



                    <div data-mdb-input-init class="form-outline mb-4">
                        <input name="phone" type="text" value="<?php echo oldData($oldData, 'phone') ?>"
                            class="form-control form-control-lg" placeholder="nhập số điện thoại" />
                        <?php
                        if (!empty($errorsArr)) {
                            echo formError($errorsArr, 'phone');
                        } ?>
                    </div>

                    <!-- Password input -->
                    <div data-mdb-input-init class="form-outline mb-3">
                        <input name="password" type="password" class="form-control form-control-lg"
                            placeholder="Nhập mật khẩu" />
                        <?php
                        if (!empty($errorsArr)) {
                            echo formError($errorsArr, 'password');
                        } ?>
                    </div>
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input name="confirm_pass" type="password" class="form-control form-control-lg"
                            placeholder="nhập lại mật khẩu" />
                        <?php
                        if (!empty($errorsArr)) {
                            echo formError($errorsArr, 'confirm_pass');
                        } ?>
                    </div>


                    <div class="text-center text-lg-start mt-4 pt-2">
                        <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg"
                            style="padding-left: 2.5rem; padding-right: 2.5rem;">Đăng ký</button>
                        <p class="small fw-bold mt-2 pt-1 mb-0">Bạn đã có tài khoản? <a
                                href="<?php echo _HOST_URL; ?>?module=auth&action=login" class="link-danger">Đăng nhập
                                ngay</a></p>
                    </div>

                </form>
            </div>
        </div>
    </div>
</section>
<?php
layout('footer');
