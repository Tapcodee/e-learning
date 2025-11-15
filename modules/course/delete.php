<?php
if (!defined('_TAP')) {
    die('truy cập không hợp lệ');
}
$getData = filterData('get');
if (!empty($getData['id'])) {
    $course_id = $getData['id'];
    $checkCourse = getRows("SELECT * FROM course WHERE id=$course_id");
    if ($checkCourse > 0) {
        $checkDelete = delete('course', "id=" . $course_id);
        if ($checkDelete) {
            setSessionFlash('msg', 'Xóa khóa học thành công');
            setSessionFlash('msg_type', 'success');
            redirect('?module=course&action=list');
        } else {
            setSessionFlash('msg', 'Xóa khóa học thất bại');
            setSessionFlash('msg_type', 'danger');
            redirect('?module=course&action=list');
        }
    } else {
        setSessionFlash('msg', 'khóa học không tồn tại');
        setSessionFlash('msg_type', 'danger');
        redirect('?module=course&action=list');
    }
}