<?php

session_start();


// الاتصال بقاعدة البيانات
include('../include/connected.php');


// إذا كان المستخدم مسجل دخول بالفعل
if(isset($_SESSION['user_id'])){

    echo "
    <script>
        alert('أنت مسجل دخول بالفعل');
        window.location='../index.php';
    </script>
    ";

    exit();

}


// عند إرسال النموذج
if($_SERVER['REQUEST_METHOD'] == "POST"){


    // استقبال البيانات
    $username = $_POST['username'];
    $password = $_POST['password'];



    // البحث عن المستخدم
    $user_query = "SELECT * FROM users 
                   WHERE username='$username'
                   AND password='$password'";


    $result = mysqli_query($conn,$user_query);



    // التأكد من وجود المستخدم
    if(mysqli_num_rows($result) > 0){


        // جلب بيانات المستخدم
        $user_data = mysqli_fetch_assoc($result);



        // تخزين رقم المستخدم في الجلسة
        $_SESSION['user_id'] = $user_data['id'];



        echo "
        <script>
            alert('تم تسجيل الدخول بنجاح');
            window.location='../index.php';
        </script>
        ";

        exit();



    }else{


        echo "
        <script>
            alert('اسم المستخدم أو كلمة المرور غير صحيحة');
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

<title>تسجيل الدخول</title>

</head>


<body>


<div class="user-continer">


<h1>تسجيل الدخول</h1>



<form action="login.php" method="POST">



<div class="input-signup">

<input type="text"
name="username"
placeholder="ادخل اسم المستخدم"
required>

</div>



<div class="input-signup">

<input type="password"
name="password"
placeholder="ادخل كلمة المرور"
required>

</div>



<button type="submit"
name="login"
class="btn">

دخول

</button>



</form>



<div class="footer">

<p>
ليس لديك حساب؟

<a href="signup.php">
تسجيل جديد
</a>

</p>

</div>



</div>


</body>

</html>