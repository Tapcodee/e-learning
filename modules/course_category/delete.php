<?php
if (!defined('_TAP')) {
    die('truy cập không hợp lệ');
}
$getData = filterData('get');
if (!empty($getData['id'])) {
    $cate_id = $getData['id'];
    $checkCate = getRows("SELECT * FROM course_category WHERE id=$cate_id");

    if ($checkCate > 0) {
        $checkCourse = getRows("SELECT * FROM course WHERE category_id=$cate_id");

        if ($checkCourse > 0) {
            setSessionFlash('msg', 'Lĩnh vực còn khóa học');
            setSessionFlash('msg_type', 'danger');
            redirect('?module=course_category&action=list');
        } else {
            $checkDelete = delete('course_category', "id=" . $cate_id);
            if ($checkDelete) {
                setSessionFlash('msg', 'Xóa thành công');
                setSessionFlash('msg_type', 'success');
                redirect('?module=course_category&action=list');
            } else {
                setSessionFlash('msg', 'Xóa thất bại');
                setSessionFlash('msg_type', 'danger');
                redirect('?module=course_category&action=list');
            }
        }
    } else {
        setSessionFlash('msg', 'lĩnh vực không tồn tại');
        setSessionFlash('msg_type', 'danger');
        redirect('?module=course_category&action=list');
    }
} else {
    setSessionFlash('msg', 'lĩnh vực không tồn tại');
    setSessionFlash('msg_type', 'danger');
    redirect('?module=course_category&action=list');
}