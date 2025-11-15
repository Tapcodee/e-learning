<?php
if (!defined('_TAP')) {
    die('truy cập không hợp lệ');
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
            'create_at' => date('Y-m-d H:i:s')
        ];
        $checkInsert = insert('course_category', $dataCate);
        if ($checkInsert) {
            setSessionFlash('msg', 'Thêm lĩnh vực thành công');
            setSessionFlash('msg_type', 'success');
            redirect("?module=course_category&action=list");
        } else {
            setSessionFlash('msg', 'Thêm lĩnh vực thất bại');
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
<h2>Thêm mới lĩnh vực</h2>
<hr>
<form action="" method="post">
    <div class="form-group">
        <label for="name">Tên lĩnh vực</label>
        <input id="name" name="name" type="text" class="form-control" placeholder="tên lĩnh vực" />
    </div>
    <div class="form-group">
        <label for="slug">Slug</label>
        <input id="slug" name="slug" type="text" class="form-control" />
    </div>
    <button type="submit" class="btn btn-success m-3">Thêm</button>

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