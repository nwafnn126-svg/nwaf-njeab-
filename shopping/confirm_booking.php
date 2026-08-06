<?php

session_start();

error_reporting(E_ALL);
ini_set('display_errors',1);


// الاتصال بقاعدة البيانات
include("include/connected.php");


// التأكد من تسجيل الدخول
if(!isset($_SESSION['user_id'])){

    header("Location: user/login.php");
    exit();

}


$user_id = $_SESSION['user_id'];



// جلب بيانات المستخدم

$user_query = mysqli_query($conn,

"SELECT * FROM users WHERE id='$user_id'"

);


$user = mysqli_fetch_assoc($user_query);



// جلب منتجات السلة

$cart_query = mysqli_query($conn,

"SELECT * FROM cart WHERE user_id='$user_id'"

);


if(!$cart_query){

    die("خطأ في السلة : ".mysqli_error($conn));

}



$products = [];

$total = 0;



while($row = mysqli_fetch_assoc($cart_query)){


    $products[] = $row;


    $total += $row['price'] * $row['quantity'];


}



// تأكيد الطلب

if(isset($_POST['confirm'])){


    $name = $_POST['name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];



    if(count($products) > 0){



        foreach($products as $row){


            $product_name = $row['name'];
            $price        = $row['price'];
            $quantity     = $row['quantity'];
            $img          = $row['img'];



            $insert = mysqli_query($conn,


            "INSERT INTO orders

            (
            user_id,
            name,
            phone,
            address,
            product_name,
            price,
            quantity,
            img
            )


            VALUES


            (

            '$user_id',
            '$name',
            '$phone',
            '$address',
            '$product_name',
            '$price',
            '$quantity',
            '$img'

            )"


            );



            if(!$insert){

                die("خطأ في حفظ الطلب : ".mysqli_error($conn));

            }



        }



        // حذف السلة بعد نجاح الطلب

        mysqli_query($conn,

        "DELETE FROM cart WHERE user_id='$user_id'"

        );



        echo "

        <script>

        alert('تم تأكيد الطلب بنجاح');

        window.location='index.php';

        </script>";

        exit();



    }else{


        $error="السلة فارغة";

    }


}



?>



<!DOCTYPE html>

<html lang="ar" dir="rtl">


<head>

<meta charset="UTF-8">

<title>تأكيد الطلب</title>


<style>

*{

box-sizing:border-box;
font-family:tahoma;

}


body{

margin:0;
background:#fff;

}



.header{

background:#263b52;
color:white;
padding:15px;
text-align:center;
font-size:22px;

}



.container{

width:90%;
margin:auto;
padding:20px;

}



.box{

background:#eee;
padding:15px;
margin:10px;
border-radius:10px;

}



img{

width:90px;
height:90px;

}



input{

width:100%;
height:45px;
margin:10px 0;
padding:10px;
border-radius:8px;
border:1px solid #ccc;

}



button{

width:100%;
height:45px;
background:#263b52;
color:white;
border:0;
border-radius:8px;
font-size:18px;

}



.error{

color:red;
text-align:center;

}


</style>


</head>



<body>



<div class="header">

تأكيد طلب المواد الغذائية

</div>




<div class="container">


<?php

if(isset($error)){

echo "<h3 class='error'>$error</h3>";

}

?>



<h2>
المنتجات المطلوبة
</h2>




<?php foreach($products as $row){ ?>


<div class="box">


<img src="uploads/img/<?php echo $row['img']; ?>">


<h3>

<?php echo $row['name']; ?>

</h3>


<p>

الكمية :
<?php echo $row['quantity']; ?>

</p>


<p>

السعر :
<?php echo $row['price']; ?>

ريال

</p>


</div>



<?php } ?>




<h2>

المجموع الكلي :

<?php echo $total; ?>

ريال

</h2>




<form method="POST">



<input type="text"
name="name"
value="<?php echo $user['username']; ?>"
placeholder="اسم العميل"
required>



<input type="text"
name="phone"
placeholder="رقم الهاتف"
required>



<input type="text"
name="address"
placeholder="العنوان"
required>




<button name="confirm">

تأكيد الطلب

</button>



</form>



</div>



</body>

</html>