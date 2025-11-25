<?php
//                                dbusername       dpassword    dbname
$conn=new mysqli("localhost", "root", "", "techies_db");
if(mysqli_connect_errno()){
    printf("connect failed: %s\n", mysqli_connect_error());
    exit();
}

?>