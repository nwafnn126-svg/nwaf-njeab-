<?php

include('../include/connected.php');


// استقبال البيانات

$proname    = $_POST['proname'] ?? '';
$proprice   = $_POST['proprice'] ?? '';
$prosection = $_POST['prosection'] ?? '';
$prodescrip = $_POST['prodescrip'] ?? '';
$prosize    = $_POST['prosize'] ?? '';
$prounv     = $_POST['prounv'] ?? '';



// عند الضغط على إضافة

if(isset($_POST['proadd'])){


    if(
        empty($proname) ||
        empty($proprice) ||
        empty($prosection) ||
        empty($prodescrip) ||
        empty($prosize) ||
        empty($_FILES['proimg']['name'])
    ){


        echo "
        <script>
        alert('الرجاء تعبئة جميع الحقول');
        </script>
        ";


    }else{


        // معلومات الصورة

        $image_name = $_FILES['proimg']['name'];

        $image_tmp  = $_FILES['proimg']['tmp_name'];


        // اسم جديد للصورة

        $proimg = time() . "_" . $image_name;



        // مكان حفظ الصورة

        $path = "../uploads/img/".$proimg;



        if(move_uploaded_file($image_tmp,$path)){



            $query = "INSERT INTO product

            (
            proname,
            proimg,
            proprice,
            prosection,
            prodescrip,
            prosize,
            prounv
            )

            VALUES

            (
            '$proname',
            '$proimg',
            '$proprice',
            '$prosection',
            '$prodescrip',
            '$prosize',
            '$prounv'
            )";



            $result = mysqli_query($conn,$query);



            if($result){


                echo "
                <script>
                alert('تمت إضافة المنتج بنجاح');
                window.location='product.php';
                </script>
                ";


            }else{


                echo mysqli_error($conn);


            }



        }else{


            echo "
            <script>
            alert('فشل رفع الصورة');
            </script>
            ";


        }


    }


}


?>



<!DOCTYPE html>

<html lang="ar" dir="rtl">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>إضافة منتج</title>

<link rel="stylesheet" href="style.css">

</head>



<body>


<center>


<div class="form_product">


<h1>إضافة منتج</h1>



<form action="" method="post" enctype="multipart/form-data">



<label>اسم المنتج</label>

<input type="text" name="proname" required>




<label>صورة المنتج</label>

<input type="file" name="proimg" required>




<label>سعر المنتج</label>

<input type="text" name="proprice" required>




<label>تفاصيل المنتج</label>

<input type="text" name="prodescrip" required>




<label>الأحجام المتوفرة</label>

<input type="text" name="prosize" required>




<label>توفر المنتج</label>

<select name="prounv">

<option value="متوفر">
متوفر
</option>

<option value="غير متوفر">
غير متوفر
</option>

</select>




<label>القسم</label>


<select name="prosection">


<?php


$query = "SELECT * FROM section";

$result = mysqli_query($conn,$query);



while($row=mysqli_fetch_assoc($result)){


?>


<option value="<?php echo $row['sectionname']; ?>">

<?php echo $row['sectionname']; ?>

</option>


<?php

}

?>


</select>



<br><br>



<button type="submit" name="proadd">

إضافة المنتج

</button>



</form>


</div>


</center>


</body>


</html>