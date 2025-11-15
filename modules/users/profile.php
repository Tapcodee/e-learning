<?php
if (!defined('_TAP')) {
    die('truy cập không hợp lệ');
}
$data = [
    'title' => 'Chỉnh sửa profile'
];
layout('header', $data);
layout('sidebar');
$getData = filterData('get');

$token = getSession('token_login');

if (!empty($token)) {
    $checkTokenLogin = getOne("SELECT * FROM token_login WHERE token='$token'");
    if (!empty($checkTokenLogin)) {
        $user_id = $checkTokenLogin['user_id'];
        $getUserDetail = getOne("SELECT * FROM users WHERE id=$user_id");
    }
}
if (isPost()) {

    $filter = filterData();
    $errors = [];

    if (empty(trim($filter['fullname']))) {
        $errors['fullname']['required'] = 'Họ tên không được để trống';
    } else {
        if (strlen(trim($filter['fullname'])) < 5) {
            $errors['fullname']['length'] = 'Họ tên phải lớn hơn 5 ký tự';
        }
    }
    if ($filter['email'] != $getUserDetail['email']) {
        if (empty(trim($filter['email']))) {
            $errors['email']['required'] = 'Email không được để trống';
        } else {
            if (!validateEmail(trim($filter['email']))) {
                $errors['email']['validate'] = 'Email không đúng định dạng';
            } else {
                $email = $filter['email'];
                $checkEmail = getRows("SELECT * FROM users WHERE email='$email'");
                if ($checkEmail > 0) {
                    $errors['email']['check'] = 'Email đã tồn tại';
                }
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

    if (empty($errors)) {
        $dataUpdate = [
            'fullname' => trim($filter['fullname']),
            'email' => trim($filter['email']),
            'phone' => trim($filter['phone']),
            'address' => (!empty($filter['address'])) ? trim($filter['address']) : null,
            'update_at' => date('Y-m-d H:i:s')
        ];
        if (!empty($_FILES['avatar']['name'])) {
            $uploadDir = './templates/uploads/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $fileName = basename($_FILES['avatar']['name']);
            $targetFile = $uploadDir . time() . '-' . $fileName;
            $avatar = '';
            $checkMove = move_uploaded_file($_FILES['avatar']['tmp_name'], $targetFile);

            if ($checkMove) {
                $avatar = $targetFile;
            }
            $dataUpdate['avatar'] = $avatar;
        }
        $checkUpdate = update('users', $dataUpdate, ' id=' . $user_id);
        if ($checkUpdate) {
            setSessionFlash('msg', 'Cập nhật thành công');
            setSessionFlash('msg_type', 'success');
            redirect("?module=users&action=profile");
        } else {
            setSessionFlash('msg', 'Cập nhật thất bại');
            setSessionFlash('msg_type', 'danger');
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
if (!empty($getUserDetail)) {
    $oldData = $getUserDetail;
}
$errorsArr = getSessionFlash('errors');
?>

<div class="container add-user">
    <h2>Chỉnh sửa PROFILE</h2>
    <hr>
    <?php if (!empty($msg) && !empty($msg_type)) getMsg($msg, $msg_type) ?>
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-6 pb-3">
                <label for="fullname">Họ và tên</label>
                <input id="fullname" name="fullname" type="text" class="form-control" placeholder="Họ và tên" value="<?php
                            if (!empty($oldData)) {
                                echo oldData($oldData, 'fullname');
                            }
                            ?>">
                <?php
                if (!empty($errorsArr)) {
                    echo formError($errorsArr, 'fullname');
                }
                ?>
            </div>
            <div class="col-6 pb-3">
                <label for="email">Email</label>
                <input id="email" name="email" type="text" class="form-control" placeholder="Email" value="<?php
                                                                                                            if (!empty($oldData)) {
                                                                                                                echo oldData($oldData, 'email');
                                                                                                            }
                                                                                                            ?>">
                <?php
                if (!empty($errorsArr)) {
                    echo formError($errorsArr, 'email');
                }
                ?>
            </div>
            <div class="col-6 pb-3">
                <label for="phone">Số điện thoại</label>
                <input id="phone" name="phone" type="text" class="form-control" placeholder="Số điện thoại" value="<?php
                            if (!empty($oldData)) {
                                echo oldData($oldData, 'phone');
                            }
                            ?>">
                <?php
                if (!empty($errorsArr)) {
                    echo formError($errorsArr, 'phone');
                }
                ?>
            </div>

            <div class="col-6 pb-3">
                <label for="address">Địa chỉ</label>
                <input id="address" name="address" type="text" class="form-control" placeholder="Địa chỉ" value="<?php
                            if (!empty($oldData)) {
                                echo oldData($oldData, 'address');
                            }
                            ?>">
                <?php
                if (!empty($errorsArr)) {
                    echo formError($errorsArr, 'address');
                }
                ?>
            </div>
            <div class="col-6 pb-3">
                <label for="avatar">Ảnh đại điện</label>
                <input id="avatar" name="avatar" type="file" class="form-control">
                <img width="200px" id="previewImage" class="preview-image p-3" src="<?php
                                                                                    if (!empty($oldData)) {
                                                                                        echo _HOST_URL;
                                                                                        echo oldData($oldData, 'avatar');
                                                                                    }
                                                                                    ?>" alt="">
            </div>
        </div>
        <button type="submit" class="btn btn-success">Xác nhận</button>
    </form>
</div>




<script>
const avatarInput = document.getElementById('avatar');
const previewImg = document.getElementById('previewImage');
avatarInput.addEventListener('change', function() {
    const file = this.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImg.setAttribute('src', e.target.result);
            previewImg.style.display = 'block!important';
        }
        reader.readAsDataURL(file);
    } else {
        previewImg.display = 'none';
    }
});
</script>


<?php
layout('footer');