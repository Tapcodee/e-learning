<?php
if (!defined('_TAP')) {
    die('truy cập không hợp lệ');
}

$data = [
    'title' => 'Danh sách tài khoản'
];
layout('header', $data);
layout('sidebar');

$filter = filterData();
$chuoiwhere = '';
$group = '0';
$keyword = '';



if (isGet()) {
    if (isset($filter['keyword'])) {
        $keyword = $filter['keyword'];
    }
    if (isset($filter['group'])) {
        $group = $filter['group'];
    }
    if (!empty($keyword)) {
        if (strpos($chuoiwhere, 'WHERE') == false) {
            $chuoiwhere .= ' WHERE';
        }
        $chuoiwhere .= " (a.fullname LIKE '%$keyword%' OR a.email LIKE '%$keyword%')";
    }
    if (!empty($group)) {
        if (strpos($chuoiwhere, 'WHERE') == false) {
            $chuoiwhere .= ' WHERE';
        } else {
            $chuoiwhere .= ' AND ';
        }
        $chuoiwhere .= " a.group_id='$group' ";
    }
}

$maxData = getRows("SELECT  a.id
FROM users a INNER JOIN `groups` b 
ON a.group_id = b.id $chuoiwhere ");
$perPage = 9;
$maxPage = ceil($maxData / $perPage); //làm tròn lên
$offset = 0;
$page = 1;
if (isset($filter['page'])) {
    $page = $filter['page'];
}
if ($page > $maxPage || $page <= 0) {
    $page = 1;
}
if (isset($page)) {
    $offset = ($page - 1) * $perPage;
}


$getDetailUser = getAll("SELECT  a.id,a.fullname, a.email, a.created_at, b.name 
FROM users a INNER JOIN `groups` b 
ON a.group_id = b.id $chuoiwhere 
ORDER BY a.created_at DESC 
LIMIT $offset, $perPage");

$getGroups = getAll("SELECT * FROM `groups`");

$msg = getSessionFlash('msg');
$msg_type = getSessionFlash('msg_type');

//xu li query
if (!empty($_SERVER['QUERY_STRING'])) {
    $queryString = $_SERVER['QUERY_STRING'];
    $queryString = str_replace('&page=' . $page, '', $queryString);
}
?>
<div class="container grip-user">

    <div class="container-fluid">
        <a href="?module=users&action=add" class="btn btn-success mb-4"><i class="fa-solid fa-user-plus"></i> Thêm mới
            người dùng </a>
        <?php if (!empty($msg) && !empty($msg_type)) getMsg($msg, $msg_type) ?>
        <form class="mb-3" action="" method="get">
            <input type="hidden" name="module" value="users">
            <input type="hidden" name="action" value="list">
            <div class="row">
                <div class="col-3 form-group">
                    <select id="" class=" form-select form-control" name="group">
                        <option value="">Nhóm người dùng</option>
                        <?php foreach ($getGroups as $iteam) : ?>
                        <option value="<?php echo $iteam['id']; ?>"
                            <?php echo ($iteam['id'] == $group) ? 'selected' : false; ?>><?php echo $iteam['name']; ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class=" col-7">
                    <input type="text" value="<?php echo (!empty($keyword)) ? $keyword : false ?>" class="form-control"
                        name="keyword" placeholder="Nhập thông tin tìm kiếm">
                </div>
                <div class="col-2">
                    <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                </div>
            </div>

        </form>
        <?php if ($maxData > 0): ?>
        <table class="table table-bordered text-center">
            <thead>
                <tr>
                    <th scope="col">stt</th>
                    <th scope="col">Họ Tên</th>
                    <th scope="col">Email</th>
                    <th scope="col">Ngày Đăng ký</th>
                    <th scope="col">Nhóm</th>
                    <th scope="col">Phân quyền</th>
                    <th scope="col">Sửa</th>
                    <th scope="col">Xóa</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach ($getDetailUser as $key => $iteam) : ?>
                <tr>
                    <th scope="row"><?php echo (($page - 1) * $perPage) + ($key + 1); ?></th>
                    <td><?php echo $iteam['fullname']; ?></td>
                    <td><?php echo $iteam['email']; ?></td>
                    <td><?php echo $iteam['created_at']; ?></td>
                    <td><?php echo $iteam['name']; ?></td>
                    <td><a href="?module=users&action=permission&id=<?php echo $iteam['id']; ?>"
                            class="btn btn-primary">phân
                            quyền</a></td>
                    <td><a href="?module=users&action=edit&id=<?php echo $iteam['id']; ?>" class="btn btn-warning">Sửa
                            <i class="fa-solid fa-user-pen"></i></a></td>
                    <td><a href="?module=users&action=delete&id=<?php echo $iteam['id']; ?>"
                            onclick="return confirm('bạn có chắc chắn muốn xóa không?')" class="btn btn-danger">Xóa
                            <i class="fa-solid fa-user-xmark"></i></a></td>
                </tr>
                <?php

                    endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
        <h3>Không có kết quả</h3>
        <?php endif; ?>
        <nav aria-label="Page navigation example">
            <ul class="pagination">
                <?php if ($page > 2): ?>
                <li class="page-item"><a class="page-link"
                        href="?<?php echo $queryString; ?>&page=<?php echo $page - 1; ?>">Trước</a>
                </li>
                <?php endif; ?>
                <?php if ($page > 3): ?>
                <li class="page-item"><a class="page-link"
                        href="?<?php echo $queryString; ?>&page=<?php echo $page - 1; ?>">...</a></li>
                <?php endif;
                if ($maxPage > 1) :
                    if ($page > 1) $star = $page - 1;
                    else $star = 1;
                    if ($page < $maxPage) $end = $page + 1;
                    else $end = $maxPage;
                    for ($i = $star; $i <= $end; $i++) : ?>
                <li class="page-item <?php echo ($i == $page) ? "active" : false; ?>"><a class="page-link"
                        href="?<?php echo $queryString; ?>&page=<?php echo $i ?>"><?php echo $i ?></a></li>
                <?php endfor; ?>
                <?php if ($page < $maxPage - 2): ?>
                <li class="page-item"><a class="page-link"
                        href="?<?php echo $queryString; ?>&page=<?php echo $page + 1; ?>">...</a></li>
                <?php endif; ?>
                <?php if ($page < $maxPage - 1): ?>
                <li class="page-item"><a class="page-link"
                        href="?<?php echo $queryString; ?>&page=<?php echo $page + 1; ?>">Sau</a></li>
                <?php endif;
                endif; ?>

            </ul>
        </nav>
    </div>
</div>
<?php
layout('footer');