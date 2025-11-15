<?php
if (!defined('_TAP')) {
    die('truy cập không hợp lệ');
}


$filter = filterData('get');

if (!empty($filter['id'])) {
    $cateId = $filter['id'];
    $checkCate = getOne("SELECT * FROM course_category WHERE id = $cateId");

    if (empty($checkCate)) {
        redirect('?module=course_category&action=list');
    }
} else {
    setSessionFlash('msg', 'Đã có lỗi xảy ra');
    setSessionFlash('msg_type', 'danger');
}


if (isPost()) {

    $filter = filterData();
    $errors = [];

    if (empty(trim($filter['name']))) {
        $errors['name']['required'] = 'Tên lĩnh vực không được để trống';
    } else {
        if (strlen(trim($filter['name'])) < 5) {
            $errors['name']['length'] = 'Tên lĩnh vực phải lớn hơn 5 ký tự';
        }
    }

    if (empty(trim($filter['slug']))) {
        $errors['slug']['required'] = 'Đường dẫn tên không được để trống';
    }
    if (empty($errors)) {
        $dataCate = [
            'name' => $filter['name'],
            'slug' => $filter['slug'],
            'update_at' => date('Y-m-d H:i:s')
        ];
        $condition = "id=" . $cateId;
        $checkUpdate = update('course_category', $dataCate, $condition);
        if ($checkUpdate) {
            setSessionFlash('msg', 'Sửa lĩnh vực thành công');
            setSessionFlash('msg_type', 'success');
            redirect("?module=course_category&action=list");
        } else {
            setSessionFlash('msg', 'Sửa lĩnh vực thất bại');
            setSessionFlash('msg_type', 'danger');
        }
    } else {
        setSessionFlash('msg', 'vui lòng kiểm tra lại dữ liệu nhập vào');
        setSessionFlash('msg_type', 'danger');
        setSessionFlash('errors', $errors);
        setSessionFlash('oldData', $filter);
    }
    $oldData = getSessionFlash('oldData');
    $errorsArr = getSessionFlash('errors');
    $msg = getSessionFlash('msg');
    $msg_type = getSessionFlash('msg_type');
}

$oldData = getSessionFlash('oldData');
if (!empty($checkCate)) {
    $oldData = $checkCate;
}
?>
<h2>Sửa mới lĩnh vực</h2>
<hr>
<form action="" method="post">
    <div class="form-group">
        <input type="hidden" name="id" value="<?php echo $cateId; ?>">
        <input type="hidden" name="type" value="edit">
        <label for="name">Tên lĩnh vực</label>
        <input id="name" name="name" type="text" class="form-control" placeholder="tên lĩnh vực" value="<?php
                                                                                                        if (!empty($oldData)) {
                                                                                                            echo oldData($oldData, 'name');
                                                                                                        }
                                                                                                        ?>" />
    </div>
    <div class="form-group">
        <label for="slug">Slug</label>
        <input id="slug" name="slug" type="text" class="form-control" value="<?php
                                                                                if (!empty($oldData)) {
                                                                                    echo oldData($oldData, 'slug');
                                                                                }
                                                                                ?>" />
    </div>
    <button type="submit" class="btn btn-success m-3">Sửa</button>

</form>

<script>
    function createSlug(strig) {
        return strig.toLowerCase()
            .normalize('NFD') // Chuyển ký tự có dấu thành tổ hợp: é -> e + ' | lap trinh -> l+a+p+
            .replace(/[\u0300-\u036f]/g, '') // Xóa dấu
            .replace(/đ/g, 'd') // Thay đ -> d
            .replace(/[^a-z0-9\s-]/g, '') // Xóa ký tự đặc biệt
            .trim() // Xóa khoảng trắng
            .replace(/\s+/g, '-') // Thay khoảng trắng -> -
            .replace(/-+/g, '-') // Bỏ trùng dấu -
    }

    document.getElementById('name').addEventListener('input', function() {
        const getValue = this.value;

        document.getElementById('slug').value = createSlug(getValue);
    });
</script>