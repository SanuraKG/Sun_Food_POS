<?php


require '../config/function.php';

$paraResultId = checkParamId('id');
if (is_numeric($paraResultId)) {

    $adminId = validate($paraResultId);

    $admin = getById('admin', $adminId);
    if ($admin['status'] == 200) {

        $adminDeleteRes = delete('admin', $adminId);
        if ($adminDeleteRes) {
            redirect('admin.php', 'Deleted Successfully !');
        } else {
            redirect('admin.php', 'Something Went Wrong');
        }
    } else {
        redirect('admin.php', $admin['message']);
    }
    // echo $adminId;
} else {
    redirect('admin.php', 'Something Went Wrong');
}
