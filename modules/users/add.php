<?php
if (!defined('_TAP')) {
    die('truy cập không hợp lệ');
}
$data = [
    'title' => 'Thêm người dùng'
];
layout('header', $data);
layout('sidebar');
$getGroups = getAll("SELECT id, name FROM `groups`");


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

    if (empty($errors)) {
        $dataInsert = [
            'fullname' => trim($filter['fullname']),
            'email' => trim($filter['email']),
            'phone' => trim($filter['phone']),
            'address' => (!empty($filter['address'])) ? trim($filter['address']) : null,
            'password' => password_hash(trim($filter['password']), PASSWORD_DEFAULT),
            'avatar' => '/templates/uploads/avatardefault.png',
            'group_id' => trim($filter['group']),
            'status' => trim($filter['status']),
            'created_at' => date('Y-m-d H:i:s')
        ];
        $checkInsert = insert('users', $dataInsert);
        if ($checkInsert) {
            setSessionFlash('msg', 'Thêm người dùng thành công');
            setSessionFlash('msg_type', 'success');
            redirect('?module=users&action=list');
        } else {
            setSessionFlash('msg', 'Thêm người dùng thất bại');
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
    <h2>Thêm mới người dùng</h2>
    <hr>
    <?php if (!empty($msg) && !empty($msg_type)) getMsg($msg, $msg_type) ?>
    <form action="" method="POST">
        <div class="row">
            <div class="col-6 pb-3">
                <label for="fullname">Họ và tên</label>
                <input id="fullname" name="fullname" type="text" class="form-control" placeholder="Họ và tên"
                    value="<?php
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
                <input id="phone" name="phone" type="text" class="form-control" placeholder="Số điện thoại"
                    value="<?php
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
                <input id="address" name="address" type="text" class="form-control" placeholder="Địa chỉ"
                    value="<?php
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
                            <?php echo ($iteam['id'] == $group) ? 'selected' : false; ?>><?php echo $iteam['name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-3 pb-3">
                <label for="status">Trạng thái</label>
                <select id="" class=" form-select form-control" name="status">

                    <option value="0">Chưa kích hoạt</option>
                    <option value="1">Kích hoạt</option>
                </select>
            </div>
            <div class="col-6 pb-3">
                <button type="submit" class="btn btn-success">Xác nhận</button>
            </div>
        </div>

    </form>
</div>







<?php
layout('footer');
