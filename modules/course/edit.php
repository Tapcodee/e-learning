<?php
if (!defined('_TAP')) {
    die('truy cập không hợp lệ');
}
$data = [
    'title' => 'Chỉnh sửa khóa học'
];
layout('header', $data);
layout('sidebar');
$getId = filterData('get');
$course_id = $getId['id'];
if (!empty($getId['id'])) {
    $user_id = $getId['id'];
    $detailCourse = getOne("SELECT * FROM course WHERE id='$course_id'");
    if (empty($detailCourse)) {
        setSessionFlash('msg', 'Khóa học không tồn tại');
        setSessionFlash('msg_type', 'danger');
        redirect('?module=course&action=list');
    } else $oldData = $detailCourse;
} else {
    setSessionFlash('msg', 'Có lỗi xảy ra, vui lòng thử lại');
    setSessionFlash('msg_type', 'danger');
    redirect('?module=course&action=list');
}

$getCategory = getAll("SELECT id,'name' FROM course_category");


if (isPost()) {

    $filter = filterData();
    $errors = [];

    if (empty(trim($filter['name']))) {
        $errors['name']['required'] = 'Tên khóa học không được để trống';
    } else {
        if (strlen(trim($filter['name'])) < 5) {
            $errors['name']['length'] = 'Tên khóa học phải lớn hơn 5 ký tự';
        }
    }

    if (empty(trim($filter['slug']))) {
        $errors['slug']['required'] = 'Đường dẫn tên không được để trống';
    }

    if (empty(trim($filter['price']))) {
        $errors['price']['required'] = 'Giá không được để trống';
    }

    if (empty(trim($filter['description']))) {
        $errors['description']['required'] = 'Mô tả tên không được để trống';
    }

    if (empty($errors)) {


        $dataUpdate = [
            'name' => trim($filter['name']),
            'slug' => trim($filter['slug']),
            'price' => trim($filter['price']),
            'description' => trim($filter['description']),
            'category_id' => trim($filter['category']),
            'update_at' => date('Y-m-d H:i:s')
        ];
        if (!empty($_FILES['thumbnail']['name'])) {
            $uploadDir = './templates/uploads/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $fileName = basename($_FILES['thumbnail']['name']);
            $targetFile = $uploadDir . time() . '-' . $fileName;
            $thumb = '';
            $checkMove = move_uploaded_file($_FILES['thumbnail']['tmp_name'], $targetFile);

            if ($checkMove) {
                $thumb = $targetFile;
            }
            $dataUpdate['thumbnail'] = $thumb;
        }
        $checkUpdate = update('course', $dataUpdate, 'id=' . $course_id);
        if ($checkUpdate) {
            setSessionFlash('msg', 'chỉnh sửa khóa học thành công');
            setSessionFlash('msg_type', 'success');
            redirect('?module=course&action=list');
        } else {
            setSessionFlash('msg', 'chỉnh sửa khóa học thất bại');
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
    <h2>Chỉnh sửa khóa học</h2>
    <hr>
    <?php if (!empty($msg) && !empty($msg_type)) getMsg($msg, $msg_type) ?>
    <form action="" method="POST" enctype="multipart/form-data">
        <div class="row">
            <div class="col-6 pb-3">
                <label for="name">Tên khóa học</label>
                <input id="name" name="name" type="text" class="form-control" placeholder="Tên khóa học" value="<?php
                                                                                                                if (!empty($oldData)) {
                                                                                                                    echo oldData($oldData, 'name');
                                                                                                                }
                                                                                                                ?>">
                <?php
                if (!empty($errorsArr)) {
                    echo formError($errorsArr, 'name');
                }
                ?>
            </div>
            <div class="col-6 pb-3">
                <label for="slug">Đường dẫn</label>
                <input id="slug" name="slug" type="text" class="form-control" placeholder="slug" value="<?php
                                                                                                        if (!empty($oldData)) {
                                                                                                            echo oldData($oldData, 'slug');
                                                                                                        }
                                                                                                        ?>">
                <?php
                if (!empty($errorsArr)) {
                    echo formError($errorsArr, 'slug');
                }
                ?>
            </div>
            <div class="col-6 pb-3">
                <label for="description">Mô tả</label>
                <input id="phone" name="description" type="text" class="form-control" placeholder="Mô tả" value="<?php
                                                                                                                    if (!empty($oldData)) {
                                                                                                                        echo oldData($oldData, 'description');
                                                                                                                    }
                                                                                                                    ?>">
                <?php
                if (!empty($errorsArr)) {
                    echo formError($errorsArr, 'description');
                }
                ?>
            </div>
            <div class="col-6 pb-3">
                <label for="giá">Giá</label>
                <input id="phone" name="price" type="text" class="form-control" placeholder="giá" value="<?php
                                                                                                            if (!empty($oldData)) {
                                                                                                                echo oldData($oldData, 'price');
                                                                                                            }
                                                                                                            ?>">
                <?php
                if (!empty($errorsArr)) {
                    echo formError($errorsArr, 'price');
                }
                ?>
            </div>
            <div class="col-6 pb-3">
                <label for="thumbnail">thumbnail</label>
                <input id="thumbnail" name="thumbnail" type="file" class="form-control">
                <img width="200px" id="previewImage" class="preview-image p-3" src="<?php
                                                                                    if (!empty($oldData)) {
                                                                                        echo _HOST_URL;
                                                                                        echo oldData($oldData, 'thumbnail');
                                                                                    }
                                                                                    ?>" alt="">
            </div>
            <div class="col-6 pb-3">
                <label for="category">Lĩnh vực</label>
                <select id="" class=" form-select form-control" name="category">
                    <?php
                    $getCategory = getAll("SELECT id,`name` FROM course_category");
                    foreach ($getCategory as $iteam) : ?>
                        <option value="<?php echo $iteam['id']; ?>"
                            <?php echo ($oldData['category_id'] == $iteam['id']) ? 'selected' : false; ?>>
                            <?php echo $iteam['name']; ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-6 pb-3">
                <button type="submit" class="btn btn-success">Xác nhận</button>
            </div>
        </div>

    </form>
</div>



<script>
    const thumbInput = document.getElementById('thumbnail');
    const previewImg = document.getElementById('previewImage');
    thumbInput.addEventListener('change', function() {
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




<?php
layout('footer');
