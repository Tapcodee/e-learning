<?php
if (!defined('_TAP')) {
    die('truy cập không hợp lệ');
}

$data = [
    'title' => 'Danh sách học viên'
];
layout('header', $data);
layout('sidebar');
$permissionArr = [];
$getDetailUsers = getAll("SELECT fullname,email,permission FROM users");
if (!empty($getDetailUsers)) {
    foreach ($getDetailUsers as $key => $iteam) {
        if (!empty($iteam['permission'])) {
            $permissionJson = json_decode($iteam['permission'], true);
        } else {
            $permissionJson = [];
        }
        $permissionArr[$key] = $permissionJson;
    }
}

$filter = filterData();
$keyword = '';
if (isGet()) {
    if (isset($filter['keyword'])) {
        $keyword = $filter['keyword'];
    }
}
?>


<div class="container">
    <form action="" method="get">
        <input type="hidden" name="module" value="students">
        <div class="row text-center-custom">
            <div class="col-7">
                <select name="keyword" class="form-select form-control">
                    <option value="">chọn khóa học</option>
                    <?php $getCourseDetail = getAll("SELECT id,name from course");
                    foreach ($getCourseDetail as $iteam): ?>
                    <option value="<?php echo $iteam['id']; ?>"
                        <?php echo ($keyword == $iteam['id']) ? 'selected' : false ?>><?php echo $iteam['name']; ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-2">
                <button type="submit" class="btn btn-success">Duyệt</button>
            </div>
        </div>
    </form>
    <div class="row text-center-custom">
        <div class="col-9">
            <table class="table table-borderd">
                <thead>
                    <tr>
                        <th>STT</th>
                        <th>Tên học viên</th>
                        <Th>email</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $dem = 1;
                    foreach ($permissionArr as $key => $iteam):
                        if (!empty($iteam)):
                            if (in_array($keyword, $iteam)):
                    ?>
                    <tr>
                        <td><?php echo $dem;
                                        $dem++; ?></td>
                        <td><?php echo $getDetailUsers[$key]['fullname']; ?></td>
                        <td><?php echo $getDetailUsers[$key]['email']; ?></td>
                    </tr>
                    <?php
                            endif;
                        endif;
                    endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php layout('footer');