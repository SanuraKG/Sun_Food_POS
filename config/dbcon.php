<?php

define('server',"localhost");
define('username',"root");
define('password',"skg123");
define('dbname',"pos_sunfood");

$conn = mysqli_connect(server,username,password,dbname);

if(!$conn){

    die("connection Failed". mysqli_connect_error());
}


?>