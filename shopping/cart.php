<?php

session_start();

error_reporting(E_ALL);
ini_set('display_errors',1);

include('file/header.php');


// =========================
// التأكد من تسجيل الدخول
// =========================

if(!isset($_SESSION['user_id'])){

    echo "
    <script>
    alert('يرجى تسجيل الدخول أولاً لإضافة المنتج إلى السلة');
    window.location='user/login.php';
    </script>
    ";

    exit();

}


$user_id = $_SESSION['user_id'];



// =========================
// إضافة المنتج إلى السلة
// =========================

if(isset($_POST['add'])){


    $product_id       = $_POST['product_id'];
    $productname      = $_POST['h_name'];
    $productprice     = $_POST['h_price'];
    $productimg       = $_POST['h_img'];
    $productquantity  = $_POST['quantity'];



    // فحص وجود المنتج

    $check = "SELECT * FROM cart
              WHERE name='$productname'
              AND user_id='$user_id'";


    $result = mysqli_query($conn,$check);



    if(mysqli_num_rows($result)>0){


        echo "
        <script>
        alert('المنتج موجود مسبقاً في السلة');
        window.location='cart.php';
        </script>
        ";


    }else{


        $insert = "INSERT INTO cart
        (product_id,name,price,img,quantity,user_id)

        VALUES

        ('$product_id',
        '$productname',
        '$productprice',
        '$productimg',
        '$productquantity',
        '$user_id')";



        if(mysqli_query($conn,$insert)){


            echo "
            <script>
            alert('تمت إضافة المنتج إلى السلة');
            window.location='cart.php';
            </script>
            ";


        }else{

            echo mysqli_error($conn);

        }

    }

}




// =========================
// حذف المنتج
// =========================

if(isset($_POST['delete_c'])){


    $id=$_POST['id'];



    $delete="DELETE FROM cart
             WHERE id='$id'
             AND user_id='$user_id'";



    if(mysqli_query($conn,$delete)){


        echo "
        <script>
        alert('تم حذف المنتج');
        window.location='cart.php';
        </script>
        ";


    }

}




// =========================
// تعديل الكمية
// =========================


if(isset($_POST['update_quantity'])){


    $id=$_POST['product_id'];

    $quantity=$_POST['quantity'];



    $update="UPDATE cart SET quantity='$quantity'

             WHERE id='$id'
             AND user_id='$user_id'";



    if(mysqli_query($conn,$update)){


        echo "
        <script>
        window.location='cart.php';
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

<title>سلة المشتريات</title>


<style>

body{

font-family:tahoma;

background:#f5f5f5;

}


.cartainer{

width:90%;

margin:30px auto;

background:white;

padding:20px;

border-radius:10px;

}



.cont_head{

display:flex;

justify-content:center;

align-items:center;

gap:20px;

}


.cont_head img{

width:80px;

}



h2{

text-align:center;

}



.cart_table{

width:100%;

border-collapse:collapse;

}



.cart_table th{

background:#222;

color:white;

padding:12px;

}



.cart_table td{

padding:12px;

text-align:center;

border-bottom:1px solid #ddd;

}



.cart_img{

width:80px;

height:80px;

object-fit:cover;

border-radius:10px;

}



.delete{

background:red;

color:white;

border:0;

padding:8px 15px;

cursor:pointer;

border-radius:5px;

}



.update{

background:green;

color:white;

border:0;

padding:8px 15px;

cursor:pointer;

border-radius:5px;

}



.cart_total{

text-align:center;

margin-top:20px;

}


.order{

background:#222;

color:white;

padding:10px 20px;

border-radius:8px;

text-decoration:none;

}


</style>


</head>


<body>



<div class="cartainer">



<div class="cont_head">

<img src="qwee.php.png">
<?php

$query_user="SELECT username FROM users WHERE id='$user_id'";

$result_user=mysqli_query($conn,$query_user);


if($result_user){

    if(mysqli_num_rows($result_user)>0){

        $row=mysqli_fetch_assoc($result_user);

        echo "<h1>أهلاً بك ".$row['username']."</h1>";

    }else{

        echo "<h1>لا يوجد مستخدم</h1>";

    }

}else{

    echo mysqli_error($conn);

}

?>



</div>



<h2>سلة المشتريات</h2>



<table class="cart_table">


<tr>

<th>الصورة</th>

<th>رقم المنتج</th>

<th>اسم المنتج</th>

<th>الكمية</th>

<th>السعر</th>

<th>الإجمالي</th>

<th>حذف</th>

<th>تعديل</th>


</tr>



<?php


$query="SELECT * FROM cart
        WHERE user_id='$user_id'";


$result=mysqli_query($conn,$query);



$total=0;



if(mysqli_num_rows($result)>0){



while($row=mysqli_fetch_assoc($result)){


$sum=$row['price']*$row['quantity'];

$total +=$sum;


?>



<tr>


<td>

<img class="cart_img"
src="uploads/img/<?php echo $row['img']; ?>">

</td>



<td>

<?php echo $row['product_id']; ?>

</td>



<td>

<?php echo $row['name']; ?>

</td>



<td>

<?php echo $row['quantity']; ?>

</td>



<td>

<?php echo $row['price']; ?> ريال

</td>



<td>

<?php echo $sum; ?> ريال

</td>



<td>


<form action="cart.php" method="post">


<input type="hidden"
name="id"
value="<?php echo $row['id']; ?>">



<button class="delete"
type="submit"
name="delete_c">

حذف

</button>


</form>


</td>



<td>


<form action="cart.php" method="post">


<input type="hidden"
name="product_id"
value="<?php echo $row['id']; ?>">



<input type="number"
name="quantity"
value="<?php echo $row['quantity']; ?>"
min="1">



<button class="update"
type="submit"
name="update_quantity">

تعديل

</button>


</form>


</td>


</tr>



<?php

}


}else{


echo "

<tr>

<td colspan='8'>

السلة فارغة

</td>

</tr>

";


}


?>


</table>




<div class="cart_total">


<h3>

المجموع :

<?php echo $total; ?>

ريال

</h3>



<a class="order" href="checkout.php">

إتمام الطلب

</a>



</div>



</div>



</body>

</html>