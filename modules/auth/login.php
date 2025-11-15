<?php
if (!defined('_TAP')) {
    die('truy cập không hợp lệ');
}
$data = [
    'title' => 'Đăng nhập'
];
layout('header-auth', $data);
if (checkLogin()) {
    redirect('?module=dashboard&action=index');
}
if (isPost()) {
    $filter = filterData();
    $errors = [];
    if (empty(trim($filter['email']))) {
        $errors['email']['required'] = 'Email không được để trống';
    } else {
        if (!validateEmail(trim($filter['email']))) {
            $errors['email']['validate'] = 'Email không đúng định dạng';
        } else {
            $email = trim($filter['email']);
            $checkEmail = getRows("SELECT id FROM users WHERE email='$email'");
            if ($checkEmail == 0) {
                $errors['email']['notfound'] = '';
            }
        }
    }
    if (empty(trim($filter['password']))) {
        $errors['password']['required'] = 'Mật khẩu không được để trống';
    } else {
        if (strlen(trim($filter['password'])) <= 6) {
            $errors['password']['length'] = 'Mật khẩu phải lớn hơn 6 ký tự';
        }
    }

    if (empty($errors)) {
        $email = trim($filter['email']);
        $password = trim($filter['password']);

        // kiểm tra email và mật khẩu
        $checkEmail = getOne("SELECT * FROM users WHERE email='$email' ");
        if (!empty($checkEmail)) {
            if (!empty($password)) {
                $checkStatus = password_verify($password, $checkEmail['password']);
                if ($checkStatus) {
                    $checkAllready = getRows("SELECT id FROM token_login WHERE user_id=" . $checkEmail['id']);
                    if ($checkAllready > 0) {
                        setSessionFlash('msg', 'Tài khoản đang được đăng nhập ở thiết bị khác');
                        setSessionFlash('msg_type', 'danger');
                        redirect('?module=auth&action=login');
                    } else {
                        $token = sha1(uniqid() . time());
                        setSession('token_login', $token);
                        $data = [
                            'token' => $token,
                            'user_id' => $checkEmail['id'],
                            'create_at' => date('Y-m-d H:i:s')
                        ];
                        $insertToken = insert('token_login', $data);
                        if ($insertToken) {
                            redirect('?module=dashboard&action=index');
                        } else {
                            setSessionFlash('msg', 'Đăng nhập thất bại, vui lòng thử lại');
                            setSessionFlash('msg_type', 'danger');
                        }
                    }
                } else {
                    setSessionFlash('msg', 'vui lòng kiểm tra lại dữ liệu nhập vào');
                    setSessionFlash('msg_type', 'danger');
                }
            }
        }
    } else {
        setSessionFlash('msg', 'vui lòng kiểm tra lại dữ liệu nhập vào');
        setSessionFlash('msg_type', 'danger');
        setSessionFlash('errors', $errors);
        setSessionFlash('oldData', $filter);
    }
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
                        <h2 class=" fw-normal mb-5 me-3">Đăng nhập</h2>

                    </div>

                    <!-- Email input -->
                    <div data-mdb-input-init class="form-outline mb-4">
                        <input type="text" name="email" class="form-control form-control-lg" placeholder="nhập email"
                            value="<?php if (!empty($oldData)) {
                                        echo oldData($oldData, 'email');
                                    }
                                    ?>" />
                        <?php if (!empty($errorsArr)) {
                            echo formError($errorsArr, 'email');
                        } ?>
                    </div>

                    <!-- Password input -->
                    <div data-mdb-input-init class="form-outline mb-3">
                        <input type="password" name="password" class="form-control form-control-lg"
                            placeholder="Nhập mật khẩu" />
                        <?php if (!empty($errorsArr)) {
                            echo formError($errorsArr, 'password');
                        } ?>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">

                        <a href="<?php echo _HOST_URL; ?>?module=auth&action=forgot" class="text-body">quên mật
                            khẩu?</a>
                    </div>

                    <div class="text-center text-lg-start mt-4 pt-2">
                        <button type="submit" data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-lg"
                            style="padding-left: 2.5rem; padding-right: 2.5rem;">Đăng nhập</button>
                        <p class="small fw-bold mt-2 pt-1 mb-0">Bạn chưa có tài khoản? <a
                                href="<?php echo _HOST_URL; ?>?module=auth&action=register" class="link-danger">Đăng
                                kí</a></p>
                    </div>

                </form>
            </div>
        </div>
    </div>
</section>
<?php
layout('footer');