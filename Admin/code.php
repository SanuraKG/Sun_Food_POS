<?php
include('../config/function.php');


// Save Admin Code eka done

if (isset($_POST['saveAdmin'])) {

    $name = validate($_POST['name']);
    $email = validate($_POST['email']);
    $password = validate($_POST['password']);
    $phone = validate($_POST['phone']);
    $is_ban = validate($_POST['is_ban']) == true ? 1 : 0;

    if ($name != '' && $email != '' && $password != '') {

        $emailCheck = mysqli_query($conn, "SELECT * FROM admin WHERE email='$email'");
        if ($emailCheck) {
            if (mysqli_num_rows($emailCheck) > 0) {
                redirect('admin-create.php', 'Email Already Used By Another ');
            }
        }
        $bcrypt_password = password_hash($password, PASSWORD_BCRYPT);


        $data = [

            'name' => $name,
            'email' => $email,
            'password' => $bcrypt_password,
            'phone' => $phone,

            'is_ban' => $is_ban,
        ];
        $result = insert('admin', $data);
        if ($result) {
            redirect('admin.php', 'Admin Created ');
        } else {
            redirect('admin-create.php', 'Something Went Wrong');
        }
    } else {

        redirect('admin-create.php', 'Please Fill required Fields');
    }
}
// UpdateAdmin Function
if (isset($_POST['updateAdmin'])) {

    $adminId = validate($_POST['adminId']);

    $adminId = getById('admin', $adminId);
    if ($adminData['status'] != 200) {
        redirect('admins-edit.php?id=' . $adminId, 'Please Fill the Reqired Fields');
    }
    $name = validate($_POST['name']);
    $email = validate($_POST['email']);
    $password = validate($_POST['password']);
    $phone = validate($_POST['phone']);
    $is_ban = isset($_POST['is_ban']) == true ? 1 : 0;

    $EmailCheckQuery = "SELECT * FROM  admin WHERE email='$email' AND id!='$adminId'";
    $checkResult = mysqli_query($conn, $EmailCheckQuery);
    if ($checkResult) {
        if (mysqli_num_rows($checkResult) > 0) {
            redirect('admins-edit?id=' . $adminId, 'Email Already used By Another User');
        }
    }


    if ($password != '') {
        $hashPassword = password_hash($password, PASSWORD_BCRYPT);
    } else {
        $hashPassword = $adminData['data']['password'];
    }




    if ($name != '' && $email != '') {

        $data = [

            'name' => $name,
            'email' => $email,
            'password' => $hashPassword,
            'phone' => $phone,

            'is_ban' => $is_ban,
        ];
        $result = update('admin', $adminId, $data);
        if ($result) {
            redirect('admins-edit.php?id=' . $adminId, 'Admin Update Succesfully');
        } else {
            redirect('admins-edit.php?id=' . $adminId, 'Something Went Wrong');
        }
    } else {

        redirect('admin-create.php', 'Please Fill required Fields');
    }
}

if (isset($_POST['saveCategory'])) {

    $name = validate($_POST['name']);
    $description = validate($_POST['description']);
    $status = isset($_POST['status']) == true ? 1 : 0;

    $data = [

        'name' => $name,
        'description' => $description,
        'status' => $status

    ];
    $result = insert('categories', $data);
    if ($result) {
        redirect('categories.php', 'Categories Set Sucessfully !');
    } else {
        redirect('categories-create.php', 'Something Went Wrong!');
    }
}

if (isset($_POST['updateCategory'])) {

    $categoryId = validate($_POST['categoryId']);
    $name = validate($_POST['name']);
    $description = validate($_POST['description']);
    $status = isset($_POST['status']) == true ? 1 : 0;

    $data = [

        'name' => $name,
        'description' => $description,
        'status' => $status

    ];
    $result = update('categories', $categoryId, $data);
    if ($result) {
        redirect('categories-edit.php?id=' . $categoryId, 'Category Updated Sucessfully !');
    } else {
        redirect('categories-edit.php?id=' . $categoryId, 'Something Went Wrong!');
    }
}

if (isset($_POST['saveProduct'])) {

    $category_id = validate($_POST['category_id']);
    $name = validate($_POST['name']);
    $description = validate($_POST['description']);
    $price = validate($_POST['price']);
    $quantity = validate($_POST['quantity']);
    $status = isset($_POST['status']) == true ? 1 : 0;

    if ($_FILES['image']['size'] > 0) {

        $path = "../assets/uploads/products";
        $image_ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);

        $filename = time() . '.' . $image_ext;

        move_uploaded_file($_FILES['image']['tmp_name'], $path . "/" . $filename);
        $finalImage = "../assets/uploads/products/" . $filename;
    } else {
        $finalImage = '';
    }

    $data = [
        'category_id' => $category_id,
        'name' => $name,
        'description' => $description,
        'price' => $price,
        'quantity' => $quantity,
        'image' => $finalImage,
        'status' => $status

    ];
    $result = insert('products', $data);
    if ($result) {
        redirect('products.php', 'Products Set Sucessfully !');
    } else {
        redirect('products-create.php', 'Something Went Wrong!');
    }
}



if (isset($_POST['updateProduct'])) {

    $product_id = validate($_POST['product_id']);
    $productData = getById('products', $product_id);
    if (!$productData) {
        redirect('products.php', 'No Such Product Found');
    }
    $category_id = validate($_POST['category_id']);
    $name = validate($_POST['name']);
    $description = validate($_POST['description']);
    $price = validate($_POST['price']);
    $quantity = validate($_POST['quantity']);
    $status = isset($_POST['status']) == true ? 1 : 0;

    if ($_FILES['image']['size'] > 0) {

        $path = "../assets/uploads/products";
        $image_ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);

        $filename = time() . '.' . $image_ext;

        move_uploaded_file($_FILES['image']['tmp_name'], $path . "/" . $filename);
        $finalImage = "../assets/uploads/products/" . $filename;

        $deleteImage = "../" . $prodcutData['data']['image'];
        if (file_exists($deleteImage)) {
            unlink($deleteImage);
        }
    } else {
        $finalImage = $prodcutData['data']['image'];
    }

    $data = [
        'category_id' => $category_id,
        'name' => $name,
        'description' => $description,
        'price' => $price,
        'quantity' => $quantity,
        'image' => $finalImage,
        'status' => $status

    ];
    $result = update('products', $product_id, $data);
    if ($result) {
        redirect('products-edit.php?id=' . $product_id, 'Products Updated Sucessfully !');
    } else {
        redirect('products-edit.php', $product_id, 'Something Went Wrong!');
    }
}


if (isset($_POST['saveCustomer'])) {


    $name = validate($_POST['name']);
    $email = validate($_POST['email']);
    $phone = validate($_POST['phone']);
    $status = validate($_POST['status']) ? 1 : 0;

    if($name != ''){
        $emailCheck = mysqli_query($conn, "SELECT * FROM customers WHERE email='$email'");
        if($emailCheck){
            if(mysqli_num_rows($emailCheck) > 0){
                redirect('customer.php','Email Already used by another user');
            }
        }

        $data = [
    
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'status' => $status,
      

        ];
        $result = insert('customers',$data);
        if($result){
            redirect('customer.php','Customer Created Successfully');
        }else{
            redirect('customer.php','Somthing went wrong');
        }
    }else{
        redirect('customer.php','Please fill require fields');
    }
}




if(isset($_POST['updateCustomer'])){
    $customerId = validate($_POST['customerId']);
      $name = validate($_POST['name']);
    $email = validate($_POST['email']);
    $phone = validate($_POST['phone']);
    $status = validate($_POST['status']) ? 1 : 0;

    if($name != ''){
        $emailCheck = mysqli_query($conn, "SELECT * FROM customers WHERE email='$email' AND id!='$customerId'");
        if($emailCheck){
            if(mysqli_num_rows($emailCheck) > 0){
                redirect('customer.php?id='.$customerId,'Email Already used by another user');
            }
        }

        $data = [
    
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'status' => $status,
      

        ];
        $result = update('customers',$customerId,$data);
        if($result){
            redirect('customer.php','Customer Updated Successfully');
        }else{
            redirect('customer.php','Somthing went wrong');
        }
    }else{
        redirect('customer.php','Please fill require fields');
    }
} 
