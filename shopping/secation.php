<?php

include('file/header.php');

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>الأقسام</title>

</head>


<body>


<main>


<?php


if(isset($_GET['section'])){


    $section = $_GET['section'];


    $query = "SELECT * FROM product 
              WHERE prosection='$section'
              ORDER BY id DESC";


    $result = mysqli_query($conn,$query);



    if($result && mysqli_num_rows($result) > 0){



        while($row=mysqli_fetch_assoc($result)){


?>



<div class="product">


<!-- الصورة -->

<div class="product_img">

<a href="detalis.php?id=<?php echo $row['id']; ?>">

<img src="uploads/img/<?php echo $row['proimg']; ?>">

</a>


<?php

if($row['prounv'] != ''){

echo '<span class="unvilable">'.$row['prounv'].'</span>';

}

?>


</div>



<!-- القسم -->

<div class="product_section">

<a href="secation.php?section=<?php echo $row['prosection']; ?>">

<?php echo $row['prosection']; ?>

</a>

</div>




<!-- الاسم -->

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




<!-- التفاصيل -->

<div class="product_description">


<a href="detalis.php?id=<?php echo $row['id']; ?>">

<i class="fa-solid fa-eye"></i>

تفاصيل المنتج اضغط هنا

</a>


</div>





<!-- الكمية -->


<form action="cart.php" method="post">


<div class="qty_input">


<button type="button" class="qty_count_mins">
-
</button>



<input type="number" 
name="quantity"
value="1"
min="1"
max="50">



<button type="button" class="qty_count_add">
+
</button>


</div>





<input type="hidden" name="product_id"
value="<?php echo $row['id']; ?>">


<input type="hidden" name="h_name"
value="<?php echo $row['proname']; ?>">



<input type="hidden" name="h_price"
value="<?php echo $row['proprice']; ?>">



<input type="hidden" name="h_img"
value="<?php echo $row['proimg']; ?>">






<div class="submit">


<button class="addto_cart"
type="submit"
name="add">


<i class="fa-solid fa-cart-plus"></i>

اضافة الى السلة


</button>


</div>


</form>



</div>




<?php


        }


    }else{


        echo '

        <div class="notification">

        لا توجد منتجات في هذا القسم

        </div>

        ';


    }



}else{


echo '

<div class="notification">

لم يتم اختيار قسم

</div>

';


}


?>



</main>



<br><br>


<?php

include("file/footer.php");

?>


</body>

</html>