<?php
if (!defined('_TAP')) {
    die('truy cập không hợp lệ');
}

$data = [
    'title' => 'Phân quyền'
];
layout('header', $data);
layout('sidebar');

$filterGet = filterData('get');
if (!empty($filterGet['id'])) {
    $user_id = $filterGet['id'];

    $detailUser = getOne("SELECT * FROM users WHERE id='$user_id'");


    if (empty($detailUser)) {
        setSessionFlash('msg', 'Người dùng không tồn tại');
        setSessionFlash('msg_type', 'danger');
        redirect('?module=users&action=list');
    }
} else {
    setSessionFlash('msg', 'Có lỗi xảy ra, vui lòng thử lại');
    setSessionFlash('msg_type', 'danger');
}
if (isPost()) {
    $filter = filterData();
    if (!empty($filter['permission'])) {
        $permission = json_encode($filter['permission']);
    } else {
        $permission = '';
    }

    $dataUpdate = [
        'permission' => $permission,
        'update_at' => date('Y-m-d H:i:s')
    ];
    $checkUpdate = update('users', $dataUpdate, 'id=' . $user_id);
    if ($checkUpdate) {
        setSessionFlash('msg', 'phân quyền thành công');
        setSessionFlash('msg_type', 'success');
        redirect('?module=users&action=permission&id=' . $user_id);
    } else {
        setSessionFlash('msg', 'phân quyền thất bại');
        setSessionFlash('msg_type', 'danger');
    }
}
$msg = getSessionFlash('msg');
$msg_type = getSessionFlash('msg_type');
if (!empty($detailUser['permission'])) {
    $permissionOld = json_decode($detailUser['permission']);
}
?>

<div class="container">
    <?php if (!empty($msg) && !empty($msg_type)) getMsg($msg, $msg_type) ?>
    <form action="" method="POST">
        <table class="table table-borderd">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>khóa học</th>
                    <Th>phân quyền</th>
                </tr>
            </thead>
            <tbody>
                <?php
                $getDetailCourse = getAll("SELECT id,name FROM course");
                $dem = 1;
                foreach ($getDetailCourse as $iteam):
                ?>
                <tr>
                    <td><?php echo $dem;
                            $dem++; ?></td>
                    <td><?php echo $iteam['name']; ?></td>
                    <td><input type="checkbox" name="permission[]"
                            <?php echo (!empty($permissionOld)) && in_array($iteam['id'], $permissionOld) ? 'checked' : false ?>
                            value="<?php echo $iteam['id']; ?>"></td>
                </tr>
                <?php
                endforeach; ?>
            </tbody>
        </table>
        <button type=" submit" class="btn btn-primary">xác nhận</button>
        <a class="btn btn-success" href="?module=users&action=list">quay lại</a>
    </form>
</div>

<?php
layout('footer');