<?php
include('file/header.php');
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تفاصيل المنتج</title>
</head>
 <style>
 main{
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    padding:20px;
}

.container{
    width:90%;
    margin:20px auto;
    display:flex;
    justify-content:space-between;
    align-items:flex-start;
    flex-wrap:wrap;
}

.product_img{
    width:45%;
    text-align:center;
}

.product_img img{
    width:100%;
    max-width:420px;
    height:420px;
    object-fit:cover;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.2);
}

.product_info{
    width:45%;
    background:#fff;
    padding:20px;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.2);
    text-align:right;
}

.product_title{
    font-size:32px;
    font-weight:bold;
    margin-bottom:20px;
    color:#222;
}

.product_price{
    font-size:28px;
    color:#e67e22;
    margin-bottom:20px;
    font-weight:bold;
}

.product_info h3{
    font-size:20px;
    margin:15px 0;
}

.product_description{
    font-size:18px;
    line-height:1.8;
    color:#555;
    margin-top:15px;
}

.qty_input{
    display:flex;
    justify-content:center;
    align-items:center;
    gap:10px;
    margin:20px 0;
}

.qty_count_mins,
.qty_count_add{
    width:40px;
    height:40px;
    border:none;
    background:#ddd;
    cursor:pointer;
    font-size:20px;
    border-radius:5px;
}

.qty_input input{
    width:60px;
    height:40px;
    text-align:center;
    border:1px solid #ccc;
    border-radius:5px;
}

.add_cart{
    width:180px;
    height:45px;
    background:#28a745;
    color:#fff;
    border:none;
    border-radius:5px;
    cursor:pointer;
    font-size:18px;
    transition:.3s;
}

.add_cart:hover{
    background:#218838;
}

.recently_added{
    width:30%;
    margin-top:30px;
    padding:15px;
    background:#fff;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.15);
}

.added_img img{
    width:70px;
    height:70px;
    margin:5px;
    border-radius:8px;
}

.comment_info{
    width:65%;
    margin-top:30px;
    padding:20px;
    background:#fff;
    border-radius:10px;
    box-shadow:0 2px 10px rgba(0,0,0,.15);
}

.comment_info h5{
    font-size:22px;
    margin-bottom:15px;
}

.comment_info textarea{
    width:100%;
    height:120px;
    padding:10px;
    border:1px solid #ccc;
    border-radius:5px;
    resize:none;
    font-size:16px;
}

.add_comments{
    margin-top:10px;
    width:120px;
    height:40px;
    background:#0f74f5;
    color:#fff;
    border:none;
    border-radius:5px;
    cursor:pointer;
}

.add_comments:hover{
    background:#0056d6;
}

.comments{
    margin-top:20px;
    padding:15px;
    background:#f5f5f5;
    border-radius:8px;
    font-size:16px;
    line-height:1.8;
}
.usename{
    padding: 4px 5px;
    text-align: right;
    color:blue;
    font-size:20px
}
 </style>
<body> 
    <main>
        <?php
        $id =$_GET['id'];
        if(isset($_GET['id'])){
            $query = "SELECT * FROM product WHERE id='$id'";
            $result = mysqli_query($conn,$query);
            $row  =mysqli_fetch_assoc($result);
        }
        ?>
        <!-- start container  -->
         <div class="container">
            <div class="product_img">
                  <img src="uploads/img//<?php echo $row['proimg'];?>">
                 </div>
                <!-- and img -->
                 <!-- start information -->
                  <div class="product_info">
                    <h1 class="product_title"><?php echo $row['proname'];?></h1>
                    <h2 class="product_price"><?php echo $row['proprice'];?> السعر</h2>
                    <h3> <?php echo $row['prosize']?> &nbsp; المقاسات المتوفرة </h3>
                    <h4 class="product_description">تفاصيل المنتج</h4>
                    <p><?php echo $row['prodescrip']; ?></p>
            <div class="qty_input">
                <button class="qty_count_mins">-</button>
                <input type="number" id="quantity" name=""  value="1" min="0" max="7">
               <button class="qty_count_add">+</button>
            </div><br>
            <!-- quantity -->
                <!-- submit -->
          <div class="submit"><a href="">
          <button class="add_cart" type="submit" name="">الرسال</button></a>
          </div>
    
          <!-- and  container  -->
</main>
<hr>
<!-- start recentrly added -->
 <div class="container">
    <div class="recently_added">
        <h4>منتجات حديثة</h4>
        <?php
        @$query="SELECT * FROM product WHERE  id!='$id' ORDER BY  rand() LIMIT 3";
        @$result= mysqli_query($conn,$query);
        while($row=mysqli_fetch_assoc($result)){
        ?>
       <div class="added_img">
    <a href="detalis.php?id=<?php echo $row['id']; ?>">
        <img src="uploads/img/<?php echo $row['proimg']; ?>">
    </a>
 </div>
        <?php
        
        }
        ?>
    </div>
    
<!-- and recentrly added -->
 <!--  start comment -->

   <div class="comment_info">
     <?php
   //comment
   @$comment =$_POST['comment'];
   @$add_comment = $_POST['add_comment'];
   if(isset($add_comment)){
    if(empty($comment)){
        echo "<script>alert('الرجاء إدخال تعليق');</script>";
        
       } else{
        @$query="INSERT INTO comments (comment) VALUES('$comment')";
        @$result=mysqli_query($conn,$query);
        
    }
    }
    //استرجاع بيانات العمل من قاعدة البيانات الي المتجر 
    $query = "SELECT * FROM comments";
    $result = mysqli_query($conn, $query);
   ?>
    <h5>هل تقييم هذا المنتج </h5>
    <div class="comments">
    <form action="" method="post">
        <textarea name="comment" placeholder="قيم هذا المنتج من فضلك" ></textarea>
        <button class="add_comment" type="submit"  name="add_comment"> الرسال</button>
    </form>
    <h5>تقييمات العملاء</h5>
    
    <?php
    if(mysqli_num_rows($result) > 0){
        while($row=mysqli_fetch_assoc($result)){
             echo"<div class='usename'> تقييم بواسطة :&nbsp;" .$row['usename']. "</div>";
            echo"<div class='comment'>" .$row['comment']. "</div>";
        }
        }
        else{
            echo'الايوجد اي تقييم الي الان';
        }
    ?>
    </div>

   </div>
    <!-- and comment -->
 </div>

</body>
</html>