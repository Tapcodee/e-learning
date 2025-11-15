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
    if (isset($filter['category'])) {
        $category = $filter['category'];
    }
    if (!empty($keyword)) {
        if (strpos($chuoiwhere, 'WHERE') == false) {
            $chuoiwhere .= ' WHERE';
        }
        $chuoiwhere .= " a.name LIKE '%$keyword%' OR a.description LIKE '%$keyword%'";
    }
    if (!empty($category)) {
        if (strpos($chuoiwhere, 'WHERE') == false) {
            $chuoiwhere .= ' WHERE';
        } else {
            $chuoiwhere .= ' AND ';
        }
        $chuoiwhere .= " a.category_id='$category' ";
    }
}
$maxData = getRows("SELECT  a.id
FROM course a INNER JOIN course_category b 
ON a.category_id = b.id $chuoiwhere  ");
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

$getDetailCourse = getAll("SELECT  a.id,a.name,a.price,a.thumbnail, a.created_at, b.name as name_category
FROM course a INNER JOIN course_category b 
ON a.category_id = b.id $chuoiwhere 
ORDER BY a.created_at DESC 
LIMIT $offset, $perPage");


$getCate = getAll("SELECT * FROM course_category");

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
        <a href="?module=course&action=add" class="btn btn-success mb-4"><i class="fa-solid fa-user-plus"></i> Thêm mới
            khóa học </a>
        <?php if (!empty($msg) && !empty($msg_type)) getMsg($msg, $msg_type) ?>
        <form class="mb-3" action="" method="get">
            <input type="hidden" name="module" value="course">
            <input type="hidden" name="action" value="list">
            <div class="row">
                <div class="col-3 form-category">
                    <select id="" class=" form-select form-control" name="category">
                        <option value="">Lĩnh vực</option>
                        <?php foreach ($getCate as $iteam) : ?>
                            <option value="<?php echo $iteam['id']; ?>"
                                <?php echo ($iteam['id'] == $category) ? 'selected' : false; ?>>
                                <?php echo $iteam['name']; ?>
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
        <table class="table table-bordered text-center">
            <thead>
                <tr>
                    <th scope="col">stt</th>
                    <th scope="col">Tên khóa học</th>
                    <th scope="col">thumbnail</th>
                    <th scope="col">Giá</th>
                    <th scope="col">Lĩnh vực</th>
                    <th scope="col">Sửa</th>
                    <th scope="col">Xóa</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($getDetailCourse as $key => $iteam) : ?>
                    <tr>
                        <th scope="row"><?php echo (($page - 1) * $perPage) + ($key + 1); ?></th>
                        <td><?php echo $iteam['name']; ?></td>
                        <td><img width="200px" src=<?php echo $iteam['thumbnail']; ?>></td>
                        <td><?php echo $iteam['price']; ?></td>
                        <td><?php echo $iteam['name_category']; ?></td>
                        <td><a href="?module=course&action=edit&id=<?php echo $iteam['id']; ?>" class="btn btn-warning">Sửa
                                <i class="fa-solid fa-user-pen"></i></a></td>
                        <td><a href="?module=course&action=delete&id=<?php echo $iteam['id']; ?>"
                                onclick="return confirm('bạn có chắc chắn muốn xóa không?')" class="btn btn-danger">Xóa
                                <i class="fa-solid fa-user-xmark"></i></a></td>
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
<?php
layout('footer');
