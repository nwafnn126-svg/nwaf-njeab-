<?php

//بدي الجلسة
session_start();

//الاتصال في قاعدة البيانات
include('../include/connected.php');

// إذا كان المستخدم مسجل دخول بالفعل
if(isset($_SESSION['user_id'])){
    echo "
    <script>
    alert('أنت مسجل في المتجر بالفعل');
    window.location='../index.php';
    </script>
    ";
}

// عند إرسال النموذج

if($_SERVER['REQUEST_METHOD'] == "POST"){


    // تخزين القيم عن طريق POST

    $username = $_POST['username'];

    $email = $_POST['email'];

    $password = $_POST['password'];
//انشاء استعلام للتحق من وجود مستخدم قام في التسجيل في  المتجر ام الا

    $user_query = "SELECT * FROM users 
                   WHERE username='$username'
                   AND   password ='$password '";


    $result = mysqli_query($conn,$user_query);



    if(mysqli_num_rows($result) > 0){


        echo "
        <script>
        alert('أنت مسجل في المتجر بالفعل قم بتسجيل الدخول مباشره');
        </script>
        ";
            }else{

        // إضافة المستخدم
        $query = "INSERT INTO users(username,email,password)
                   VALUES('$username','$email','$password')";
                    $result = mysqli_query($conn, $user_query);
                                echo "
            <script>
            alert('تم إنشاء الحساب بنجاح');
                </script>
            ";

        }

    }
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="style.css">

<title>تسجيل مستخدم</title>

</head>


<body>


<div class="user-continer">


<h1>تسجيل مستخدم جديد</h1>



<form action="signup.php" method="post">


<div class="input-signup">

<input type="text" 
name="username"
placeholder="ادخل اسم المستخدم"
required>

</div>



<div class="input-signup">

<input type="email"
name="email"
placeholder="ادخل البريد الإلكتروني"
required>

</div>



<div class="input-signup">

<input type="password"
name="password"
placeholder="ادخل الرمز السري"
required>

</div>



<button type="submit"
name="signup"
class="btn">

تسجيل الآن

</button>



</form>



<div class="footer">

<p>لديك حساب بالفعل؟

<a href="login.php">
دخول
</a>
</p>

</div>


</div>


</body>

</html>