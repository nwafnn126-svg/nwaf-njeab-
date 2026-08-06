<?php

session_start();

error_reporting(E_ALL);
ini_set('display_errors',1);


// الاتصال بقاعدة البيانات
include('include/connected.php');


// التأكد من تسجيل الدخول
if(!isset($_SESSION['user_id'])){

    echo "
    <script>
    alert('يرجى تسجيل الدخول أولاً');
    window.location='user/login.php';
    </script>
    ";

    exit();

}


$user_id = $_SESSION['user_id'];



// جلب السلة
$query = "SELECT * FROM cart WHERE user_id='$user_id'";

$result = mysqli_query($conn,$query);


if(!$result){

    die("خطأ في جلب السلة : ".mysqli_error($conn));

}



// حساب المجموع

$total = 0;

$products = array();


while($row = mysqli_fetch_assoc($result)){


    $subtotal = $row['price'] * $row['quantity'];

    $total += $subtotal;


    $products[] = $row;

}



// تأكيد الطلب

if(isset($_POST['confirm_order'])){


    $fullname = $_POST['fullname'];
    $email    = $_POST['email'];
    $phone    = $_POST['phone'];
    $address  = $_POST['address'];



    if(count($products)>0){



        // إضافة الطلب

        $insert_order = "

        INSERT INTO orders

        (
        user_id,
        name,
        phono,
        email,
        adress,
        fullname,
        total
        )

        VALUES

        (
        '$user_id',
        '$fullname',
        '$phone',
        '$email',
        '$address',
        '$fullname',
        '$total'
        )

        ";



        $order_result = mysqli_query($conn,$insert_order);



        if($order_result){


            // حذف السلة

            mysqli_query($conn,

            "DELETE FROM cart WHERE user_id='$user_id'"

            );



            echo "

            <script>
            alert('تم إرسال الطلب بنجاح');
            window.location='index.php';
            </script>

            ";

            exit();



        }else{


            echo "

            <script>
            alert('خطأ: ".mysqli_error($conn)."');
            </script>

            ";


        }



    }else{


        echo "

        <script>
        alert('السلة فارغة');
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

<title>إتمام الطلب</title>


<link rel="stylesheet" href="checkout.css">


<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


</head>


<body>


<div class="container">


<section class="checkout_form">


<h1>
شكراً لتسوقك من متجرنا
</h1>


<h2>
المنتجات المطلوبة
</h2>



<form method="post">



<div class="display-order">


<?php


if(count($products)>0){


foreach($products as $row){


$subtotal = $row['price'] * $row['quantity'];

?>


<div class="product-box">


<img src="uploads/img/<?php echo $row['img']; ?>">


<h3>

<?php echo $row['name']; ?>

</h3>



<p>
<i class="fa-solid fa-cubes"></i>

الكمية :

<?php echo $row['quantity']; ?>

</p>



<p>

<i class="fa-solid fa-money-bill"></i>

السعر :

<?php echo $row['price']; ?>

ريال

</p>



<p>

الإجمالي :

<?php echo $subtotal; ?>

ريال

</p>



</div>


<hr>


<?php

}

}else{

echo "<h3>السلة فارغة</h3>";

}


?>


</div>




<div class="total-container">


<h2>

المجموع الكلي :

<?php echo $total; ?>

ريال

</h2>



<h5>
قم بتعبئة البيانات بشكل صحيح ليصل طلبك
</h5>




<div class="input-group">

<label>
الاسم الكامل
</label>

<input type="text" name="fullname" required>

</div>



<div class="input-group">

<label>
البريد الإلكتروني
</label>

<input type="email" name="email" required>

</div>




<div class="input-group">

<label>
رقم الهاتف
</label>

<input type="text" name="phone" required>

</div>




<div class="input-group">

<label>
العنوان
</label>

<input type="text" name="address" required>

</div>





<button type="submit" name="confirm_order">

<i class="fa-solid fa-check"></i>

تأكيد الطلب

</button>



</div>


</form>


</section>


</div>


</body>

</html>
