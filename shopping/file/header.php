<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "shopping";

$conn = mysqli_connect($host, $username, $password, $database);
if(!$conn){ // صلحت الشرط هنا
    die("لم يتم الاتصال بقاعدة البيانات: " . mysqli_connect_error());
}
// شلت echo "اتصال ناجح" عشان ما يخرب التصميم
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الصفحة الرئيسية</title>
     <link rel="stylesheet" href="./style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body> 
     <header>
        <div class="logo">
            <h1>shopping</h1>
            <img src="guujpg.jpg">
        </div>
        <div class="search">
           <form action="search.php" method="get">
                <input type="text" class="search_input" name="search" placeholder="ادخل كلمة البحث">
                <button class="button_search" name="btn_search">بحث</button>
            </form>
       </div>
     </header>
     
    <nav>
        <div class="social">
            <ul>
              <li> <a href="https://www.facebook.com/" target="_blank"><i class="fa-brands fa-facebook"></i></a></li>

         <li><a href="https://www.messenger.com/" target="_blank"><i class="fa-brands fa-facebook-messenger"></i> </a></li>

       <li><a href="https://www.instagram.com/" target="_blank"><i class="fa-brands fa-square-instagram"></i></a></li>
      <li><a href="https://www.youtube.com/" target="_blank"> <i class="fa-brands fa-youtube"></i> </a></li>

        <li><a href="https://wa.me/967714230305" target="_blank"><i class="fa-brands fa-whatsapp"></i></a></li>

        <li><a href="https://www.snapchat.com/" target="_blank"><i class="fa-brands fa-snapchat"></i></a></li>
                
            </ul>
        </div>
         
        <div class="section">
         <ul>
            <li><a href="index.php">الرئيسية</a></li>
            <?php
            $query="SELECT * FROM section";
            $result = mysqli_query($conn, $query); // صلحت الاسم لـ $result
            while ($row = mysqli_fetch_assoc($result)){ // نفس الاسم
            ?>
               
               <li>
       <a href="secation.php?section=<?php echo urlencode($row['sectionname']); ?>">
        <?php echo $row['sectionname']; ?>
      </a>
        </li>
            <?php } ?>
         </ul>
        </div>
    </nav>

    <div class="last-post">
        <h4>مضاف حديثاً</h4>
        <ul>
            <?php
            $query="SELECT * FROM product ORDER BY ID DESC LIMIT 5 ";
            $result=mysqli_query($conn,$query); // صلحت الاسم لـ $result
            while($row=mysqli_fetch_assoc($result)){ // نفس الاسم
            ?>
            <li>    
                  <!--نواف  -->
                 <a href="detalis.php?id=<?php echo $row['id']; ?>">
                    <span class="span-img">
                        <img src="uploads/img/<?php echo $row['proimg']; ?>" alt="<?php echo $row['proname']; ?>">
                    </span>
                </a>
            </li>
            <?php } ?>
        </ul>

      <div class="cart">
<ul>

<?php

// التأكد من وجود المستخدم

if(isset($_SESSION['user_id'])){

    $user_id = $_SESSION['user_id'];

}else{

    $user_id = 0;

}


// حساب عدد المنتجات في السلة

if($user_id > 0){

    $select_icon = "SELECT * FROM cart 
                    WHERE user_id='$user_id'";


    $result = mysqli_query($conn,$select_icon);


    if($result){

        $row_count = mysqli_num_rows($result);

    }else{

        $row_count = 0;

    }


}else{

    $row_count = 0;

}

?>


<li>

<a href="logout.php">

<i class="fa-solid fa-circle-user"></i>

</a>

</li>



<li class="cart-icon">

<a href="cart.php">

<i class="fas fa-shopping-cart"></i>

</a>


<span class="cart-count">

<?php echo $row_count; ?>

</span>


</li>


</ul>

</div>

</div>

</body>

</html>