<?php

include('../include/connected.php');


// جلب رقم المنتج
if(isset($_GET['id'])){

    $id = $_GET['id'];

}else{

    die("لا يوجد رقم المنتج");

}


// جلب بيانات المنتج

$select = "SELECT * FROM product WHERE id='$id'";

$result = mysqli_query($conn,$select);


if(mysqli_num_rows($result)==0){

    die("المنتج غير موجود");

}


$row = mysqli_fetch_assoc($result);



// عند الضغط على تحديث

if(isset($_POST['update_pro'])){


    $proname = $_POST['proname'];

    $proprice = $_POST['proprice'];

    $prosection = $_POST['prosection'];

    $prodescrip = $_POST['prodescrip'];

    $prosize = $_POST['prosize'];

    $prounv = $_POST['prounv'];



    // الصورة القديمة

    $proimg = $row['proimg'];



    // إذا تم اختيار صورة جديدة

    if($_FILES['proimg']['name'] != ""){


        $imageName = $_FILES['proimg']['name'];

        $imageTmp = $_FILES['proimg']['tmp_name'];


        $proimg = rand(0,5000)."_" . $imageName;


        move_uploaded_file(
            $imageTmp,
            "../uploads/img/".$proimg
        );


    }



    // تحديث البيانات

    $query = "UPDATE product SET

    proname='$proname',

    proimg='$proimg',

    proprice='$proprice',

    prosection='$prosection',

    prodescrip='$prodescrip',

    prosize='$prosize',

    prounv='$prounv'


    WHERE id='$id'";




    $update = mysqli_query($conn,$query);



    if($update){


        echo '

        <script>

        alert("تم تعديل المنتج بنجاح");

        window.location="../index.php";

        </script>

        ';


    }else{


        echo mysqli_error($conn);


    }


}


?>


<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<title>تعديل المنتج</title>


<style>

body{

font-family:Tahoma;

background:#eee;

}


.form_product{

width:500px;

background:white;

margin:40px auto;

padding:20px;

border-radius:10px;

}



input,select,textarea{

width:100%;

padding:10px;

margin:10px 0;

}


.button{

background:orange;

color:white;

border:0;

padding:12px;

cursor:pointer;

font-size:18px;

}


</style>


</head>


<body>


<div class="form_product">


<h2 align="center">تعديل المنتج</h2>


<form action="" method="POST" enctype="multipart/form-data">


<label>عنوان المنتج</label>

<input type="text" name="proname"
value="<?php echo $row['proname']; ?>">



<label>صورة المنتج</label>

<br>

<img src="../uploads/img/<?php echo $row['proimg']; ?>" width="120">


<input type="file" name="proimg">



<label>سعر المنتج</label>

<input type="number" name="proprice"
value="<?php echo $row['proprice']; ?>">



<label>تفاصيل المنتج</label>

<textarea name="prodescrip">

<?php echo $row['prodescrip']; ?>

</textarea>




<label>الأحجام</label>

<input type="text" name="prosize"
value="<?php echo $row['prosize']; ?>">



<label>الكمية</label>

<input type="number" name="prounv"
value="<?php echo $row['prounv']; ?>">



<label>القسم</label>

<select name="prosection">


<?php

$sec = mysqli_query($conn,"SELECT * FROM section");


while($cat=mysqli_fetch_assoc($sec)){


?>


<option value="<?php echo $cat['sectionname'];?>"

<?php

if($cat['sectionname']==$row['prosection']){

echo "selected";

}

?>

>

<?php echo $cat['sectionname']; ?>


</option>


<?php } ?>


</select>




<input class="button" 
type="submit" 
name="update_pro"
value="تحديث المنتج">


</form>


</div>


</body>

</html>