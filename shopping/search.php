<?php
include("file/header.php");
include("include/connected.php");

$search = "";

if(isset($_GET['btn_search'])){

    $search = mysqli_real_escape_string($conn,$_GET['search']);

    $query = "SELECT * FROM product
    WHERE id LIKE '%$search%'
    OR proname LIKE '%$search%'
    OR proprice LIKE '%$search%'
    OR prosection LIKE '%$search%'
    OR prodescrip LIKE '%$search%'
    ORDER BY id DESC";

}else{

    $query = "SELECT * FROM product ORDER BY id DESC";

}

$result = mysqli_query($conn,$query);

?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<title>البحث عن المنتجات</title>

<link rel="stylesheet" href="style.css">

<style>

.search-box{
width:90%;
margin:20px auto;
text-align:center;
}

.search-box input{
width:70%;
padding:12px;
border:1px solid #ddd;
border-radius:8px;
font-size:18px;
}

.search-box button{
padding:12px 25px;
background:#28a745;
color:#fff;
border:none;
border-radius:8px;
cursor:pointer;
font-size:18px;
}

.products{
display:flex;
flex-wrap:wrap;
justify-content:center;
gap:20px;
margin:20px;
}

.product{
width:270px;
background:#fff;
border-radius:10px;
box-shadow:0 0 10px rgba(0,0,0,.2);
padding:15px;
text-align:center;
}

.product img{
width:180px;
height:180px;
object-fit:cover;
}

.product h3{
margin:10px 0;
}

.price{
color:red;
font-size:20px;
font-weight:bold;
}

.btn{
display:inline-block;
padding:8px 15px;
margin:5px;
border-radius:5px;
text-decoration:none;
color:#fff;
}

.details{
background:#007bff;
}

.edit{
background:#28a745;
}

.delete{
background:#dc3545;
}

</style>

</head>

<body>

<div class="search-box">

<form method="GET" action="search.php">

<input type="text"
name="search"
placeholder="ابحث باسم المنتج أو رقم المنتج أو السعر أو القسم"
value="<?php echo $search; ?>">

<button type="submit" name="btn_search">
بحث
</button>

</form>

</div>

<div class="products">

<?php

if(mysqli_num_rows($result)>0){

while($row=mysqli_fetch_assoc($result)){

?>

<div class="product">

<img src="uploads/img/<?php echo $row['proimg']; ?>">

<h3><?php echo $row['proname']; ?></h3>

<p><?php echo $row['prosection']; ?></p>

<p class="price">
<?php echo $row['proprice']; ?> ريال
</p>

<p>
<?php echo mb_substr($row['prodescrip'],0,60); ?>...
</p>

<a class="btn details"
href="details.php?id=<?php echo $row['id']; ?>">
التفاصيل
</a>

<a class="btn edit"
href="shopping/update.php?id=<?php echo $row['id']; ?>">
تعديل
</a>

<a class="btn delete"
href="shopping/delete.php?id=<?php echo $row['id']; ?>"
onclick="return confirm('هل تريد حذف المنتج؟');">
حذف
</a>

</div>

<?php

}

}else{

echo "<h2 style='text-align:center;color:red'>
لا توجد منتجات مطابقة لعملية البحث
</h2>";

}

?>

</div>

</body>

</html>

<?php
include("file/footer.php");
?>