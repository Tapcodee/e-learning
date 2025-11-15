<?php
if (!defined('_TAP')) {
    die('truy cập không hợp lệ');
}
$data = [
    'title' => 'Chỉnh sửa người dùng'
];
layout('header', $data);
layout('sidebar');
$getGroups = getAll("SELECT id, name FROM `groups`");

$getData = filterData('get');
if (!empty($getData['id'])) {
    $user_id = $getData['id'];
    $detailUser = getOne("SELECT * FROM users WHERE id='$user_id'");
    if (empty($detailUser)) {
        setSessionFlash('msg', 'Người dùng không tồn tại');
        setSessionFlash('msg_type', 'danger');
        redirect('?module=users&action=list');
    } else $oldData = $detailUser;
} else {
    setSessionFlash('msg', 'Có lỗi xảy ra, vui lòng thử lại');
    setSessionFlash('msg_type', 'danger');
    redirect('?module=users&action=list');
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
    if ($filter['email'] != $detailUser['email']) {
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

    if (!empty(trim($filter['password']))) {
        if (strlen(trim($filter['password'])) <= 6) {
            $errors['password']['length'] = 'Mật khẩu phải lớn hơn 6 ký tự hoặc để trống để không thay đổi mật khẩu';
        }
    }

    if (empty($errors)) {
        $dataUpdate = [
            'fullname' => trim($filter['fullname']),
            'email' => trim($filter['email']),
            'phone' => trim($filter['phone']),
            'address' => (!empty($filter['address'])) ? trim($filter['address']) : null,
            'group_id' => trim($filter['group']),
            'status' => trim($filter['status']),
            'update_at' => date('Y-m-d H:i:s')
        ];
        if (!empty($filter['password'])) {
            $dataUpdate['password'] = password_hash(trim($filter['password']), PASSWORD_DEFAULT);
        }

        $checkUpdate = update('users', $dataUpdate, ' id=' . $user_id);
        if ($checkUpdate) {
            setSessionFlash('msg', 'Cập nhật người dùng thành công');
            setSessionFlash('msg_type', 'success');
            redirect('?module=users&action=list');
        } else {
            setSessionFlash('msg', 'Cập nhật người dùng thất bại');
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

<div class="container add-user">
    <h2>Chỉnh sửa người dùng</h2>
    <hr>
    <?php if (!empty($msg) && !empty($msg_type)) getMsg($msg, $msg_type) ?>
    <form action="" method="POST">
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
                <label for="password">Mật khẩu</label>
                <input id="password" name="password" type="text" class="form-control" placeholder="Mật khẩu">
                <?php
                if (!empty($errorsArr)) {
                    echo formError($errorsArr, 'password');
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
            <div class="col-3 pb-3">
                <label for="groups">phân cấp người dùng</label>
                <select id="" class=" form-select form-control" name="group">
                    <?php
                    $getGroups = getAll("SELECT id,`name` FROM `groups`");
                    foreach ($getGroups as $iteam) : ?>
                    <option value="<?php echo $iteam['id']; ?>"
                        <?php echo ($oldData['group_id'] == $iteam['id']) ? 'selected' : false; ?>>
                        <?php echo $iteam['name']; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-3 pb-3">
                <label for="status">Trạng thái TK</label>
                <select id="" class=" form-select form-control" name="status">

                    <option value="0" <?php echo ($oldData['status'] == 0) ? 'selected' : false; ?>>Chưa kích hoạt
                    </option>
                    <option value="1" <?php echo ($oldData['status'] == 1) ? 'selected' : false; ?>>Kích hoạt</option>
                </select>
            </div>

        </div>
        <button type="submit" class="btn btn-success">Xác nhận</button>
        <a href="?module=users&action=list" class="btn btn-primary">Quay lại</a>
    </form>
</div>







<?php
layout('footer');