<?php
$host = "localhost";
$username = "root";
$password = "";
$dbname = "shopping";

$conn = mysqli_connect($host, $username, $password, $dbname);

if ($conn) {
    echo "اتصال ناجح بقاعدة البيانات";
} else {
    echo "لم يتم الاتصال بقاعدة البيانات";
}
?>