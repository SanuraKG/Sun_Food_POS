<?php

require 'config/function.php';

if (isset($_POST['LoginBtn'])) {
    $email = validate($_POST['email']);
    $password = validate($_POST['password']);

    if ($email != '' && $password != '') {
        $query = "SELECT * FROM admin  WHERE email='$email' LIMIT 1";
        $result = mysqli_query($conn, $query);
        if ($result) {

            if (mysqli_num_rows($result) == 1) {


                $row = mysqli_fetch_assoc($result);
                $hashPassword = $row['password'];

                if (!password_verify($password, $hashPassword)) {
                    redirect('login.php', 'Invalid Password');
                }
                if ($row['is_ban'] == 1) {
                    redirect('login.php', 'Your Account has been banned .contact your Admin');
                }

                $_SESSION['loggedIn'] = true;
                $_SESSION['loggedInUser'] = [
                    'user_id' => $row['id'],
                    'name' => $row['name'],
                    'email' => $row['email'],
                    'phone' => $row['phone'],
                ];
                redirect('admin/login.php', 'Logged in Successfully');
            } else {
                redirect('login.php', 'Invalid Email Address');
            }
        } else {
            redirect('login.php', 'Something Went Wrong !');
        }
    } else {
        redirect('login.php', 'All fields are mandatary');
    }
}
