<?php
    $mysqli = new mysqli("localhost","root","Baobao12/10","perfumeshop");

    // Check connection
    if ($mysqli->connect_errno) {
      echo "Kết nối MYSQLi lỗi" . $mysqli->connect_error;
      exit();
    }
?>