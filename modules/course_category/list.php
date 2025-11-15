<?php
if (!defined('_TAP')) {
    die('truy cập không hợp lệ');
}

$data = [
    'title' => 'Danh sách khóa học'
];
layout('header', $data);
layout('sidebar');

$filter = filterData();
$chuoiwhere = '';
$category = '0';
$keyword = '';



if (isGet()) {
    if (isset($filter['keyword'])) {
        $keyword = $filter['keyword'];
    }
    if (!empty($keyword)) {
        if (strpos($chuoiwhere, 'WHERE') == false) {
            $chuoiwhere .= ' WHERE';
        }
        $chuoiwhere .= " name LIKE '%$keyword%' OR slug LIKE '%$keyword%'";
    }
}
$maxData = getRows("SELECT  id
FROM course_category $chuoiwhere  ");
$perPage = 2;
$maxPage = ceil($maxData / $perPage); //làm tròn lên
$offset = 0;
$page = 1;
if (isset($filter['page'])) {
    $page = $filter['page'];
}
if (isset($page)) {
    $offset = ($page - 1) * $perPage;
}
if ($page > $maxPage || $page <= 0) {
    $page = 1;
}

$getDetailCate = getAll("SELECT  *
FROM course_category 
 $chuoiwhere 
 ORDER BY update_at DESC
LIMIT $offset, $perPage");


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
        <div class=row>
            <div class="col-6">
                <?php if (!empty($filter['id']) && $filter['type'] == 'edit') {
                    require_once 'edit.php';
                } else require_once 'add.php'; ?>
            </div>
            <div class="col-6">
                <h2>Danh sách lĩnh vực</h2>
                <?php if (!empty($msg) && !empty($msg_type)) getMsg($msg, $msg_type) ?>
                <form class="mb-3" action="" method="get">
                    <input type="hidden" name="module" value="course_category">
                    <input type="hidden" name="action" value="list">
                    <div class="row">
                        <div class=" col-9">
                            <input type="text" value="<?php echo (!empty($keyword)) ? $keyword : false ?>"
                                class="form-control" name="keyword" placeholder="Nhập thông tin tìm kiếm">
                        </div>
                        <div class="col-3">
                            <button type="submit" class="btn btn-primary">Tìm kiếm</button>
                        </div>
                    </div>

                </form>
                <table class="table table-bordered text-center">
                    <thead>
                        <tr>
                            <th scope="col">stt</th>
                            <th scope="col">Tên</th>
                            <th scope="col">Thời gian</th>
                            <th scope="col">Sửa</th>
                            <th scope="col">Xóa</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        foreach ($getDetailCate as $key => $iteam) : ?>
                            <tr>
                                <th scope="row"><?php echo $key + 1; ?></th>
                                <td><?php echo $iteam['name']; ?></td>
                                <td><?php echo $iteam['create_at']; ?></td>
                                <td><a href="?module=course_category&action=list&type=edit&id=<?php echo $iteam['id']; ?>"
                                        class="btn btn-warning">Sửa
                                        <i class="fa-solid fa-pen"></i></a></td>
                                <td><a href="?module=course_category&action=delete&id=<?php echo $iteam['id']; ?>"
                                        onclick="return confirm('bạn có chắc chắn muốn xóa không?')"
                                        class="btn btn-danger">Xóa
                                        <i class="fa-solid fa-trash"></i></a></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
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
                        if ($maxPage > 1) {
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
                        } ?>

                    </ul>
                </nav>
            </div>
        </div>
    </div>
</div>
<?php
layout('footer');
