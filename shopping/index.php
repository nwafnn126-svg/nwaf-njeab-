<?php
//echo session_id();
//بدي الجلسة
session_start();
if(!isset($_SESSION['user_id'])){
    
            echo "
            <script>
            alert('يرج تسحيل الدخول  اولا  الاضافة  المنتج الي السلة');
            window.location='user/login.php';
            </script>
            ";
}
$user_id  =$_SESSION['user_id'];
if($user_id <= 0){
     echo "
            <script>
            alert('مستخدم غير صحيح');
            window.location='user/login.php';
            </script>
            ";
    
}

?>
<?php
session_start();
include("file/header.php");
?>

<main>

<?php

$query = "SELECT * FROM product";

$result = mysqli_query($conn,$query);


while($row = mysqli_fetch_assoc($result)){

?>

<div class="product">


<!-- صورة المنتج -->

<div class="product_img">

<a href="detalis.php?id=<?php echo $row['id']; ?>">

<img src="uploads/img/<?php echo $row['proimg']; ?>">

</a>


<span class="unvilable">

<?php echo $row['prounv']; ?>

</span>


</div>



<!-- القسم -->

<div class="product_section">

<a href="secation.php?section=<?php echo urlencode($row['prosection']); ?>">

<?php echo $row['prosection']; ?>

</a>

</div>





<!-- اسم المنتج -->

<div class="product_name">

<a href="detalis.php?id=<?php echo $row['id']; ?>">

<?php echo $row['proname']; ?>

</a>

</div>





<!-- السعر -->

<div class="product_price">

<a href="detalis.php?id=<?php echo $row['id']; ?>">

<?php echo $row['proprice']; ?> ريال

</a>

</div>





<!-- تفاصيل المنتج -->

<div class="product_description">

<a href="detalis.php?id=<?php echo $row['id']; ?>">

<i class="fa-solid fa-eye"></i>

تفاصيل المنتج اضغط هنا

</a>

</div>





<!-- السلة -->

<div class="qty_input">


<form action="cart.php" method="post">



<button 
type="button"
class="qty_count_mins">

-

</button>





<input 

type="number"

name="quantity"

value="1"

min="1"

max="50"

>




<button

type="button"

class="qty_count_add">

+

</button>






<!-- رقم المنتج -->

<input 

type="hidden"

name="product_id"

value="<?php echo $row['id']; ?>"

>





<!-- اسم المنتج -->

<input 

type="hidden"

name="h_name"

value="<?php echo $row['proname']; ?>"

>





<!-- السعر -->

<input 

type="hidden"

name="h_price"

value="<?php echo $row['proprice']; ?>"

>





<!-- الصورة -->

<input 

type="hidden"

name="h_img"

value="<?php echo $row['proimg']; ?>"

>





<button

class="addto_cart"

type="submit"

name="add">


<i class="fa-solid fa-cart-plus"></i>


إضافة إلى السلة


</button>




</form>


</div>



</div>


<?php

}

?>

</main>


<?php

include("file/footer.php");

?>