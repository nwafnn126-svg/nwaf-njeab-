<?php
session_start();
include('../include/connected.php');

if (isset($_SESSION['EMAIL'])) {
    header('Location: ../index.php');
    exit();
}

// إضافة قسم
if (isset($_POST['secadd'])) {

    $sectionname = trim($_POST['sectionname']);

    if (empty($sectionname)) {
        echo "<script>alert('الحقل فارغ الرجاء إدخال اسم القسم');</script>";
    } elseif (strlen($sectionname) > 50) {
        echo "<script>alert('اسم القسم طويل جداً');</script>";
    } else {

        $query = "INSERT INTO section(sectionname) VALUES('$sectionname')";

        if (mysqli_query($conn, $query)) {
            echo "<script>alert('تمت إضافة القسم بنجاح');</script>";
        } else {
            echo "<script>alert('".mysqli_error($conn)."');</script>";
        }
    }
}

// حذف قسم
$id = $_GET['id'] ?? '';

if (!empty($id)) {

    $query = "DELETE FROM section WHERE id='$id'";

    if (mysqli_query($conn, $query)) {
        echo "<script>alert('تم حذف القسم بنجاح');</script>";
    } else {
        echo "<script>alert('لم يتم حذف القسم');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<link rel="stylesheet" href="./style.css">

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">

<title>لوحة التحكم</title>

</head>

<body>

<div class="sidebar_container">

    <div class="sidebar">

        <h1>لوحة تحكم الإدارة</h1>

        <ul>
            <li><a href="../index.php" target="_blank">الصفحة الرئيسية <i class="fa-solid fa-house"></i></a></li>

            <li><a href="product.php">صفحة المنتجات <i class="fa-solid fa-shirt"></i></a></li>

        <li><a href="addproduct.php">إضافة منتج <i class="fa-solid fa-folder-plus"></i></a></li>

            <li><a href="../index.php">معلومات الأعضاء <i class="fa-solid fa-users"></i></a></li>

            <li><a href="../index.php">طلبات الزبائن <i class="fa-solid fa-folder-open"></i></a></li>

            <li><a href="logout.php">تسجيل الخروج <i class="fa-solid fa-right-from-bracket"></i></a></li>

        </ul>

    </div>

    <div class="content_sec">

        <form method="POST">

            <label for="section">إضافة قسم جديد</label>

            <input type="text" name="sectionname" id="section">

            <br><br>

            <button class="add" type="submit" name="secadd">
                إضافة قسم
            </button>

        </form>

        <br><br>

        <table dir="rtl" border="1">

            <tr>
                <th>الرقم التسلسلي</th>
                <th>اسم القسم</th>
                <th>حذف القسم</th>
            </tr>

            <?php

            $query = "SELECT * FROM section";
            $result = mysqli_query($conn, $query);

            while ($row = mysqli_fetch_assoc($result)) {

            ?>

            <tr>

                <td><?php echo $row['id']; ?></td>

                <td><?php echo $row['sectionname']; ?></td>

                <td>
                    <a href="adminpanel.php?id=<?php echo $row['id']; ?>"
                    onclick="return confirm('هل تريد حذف القسم؟');">

                        <button type="button" class="submit">
                            حذف القسم
                        </button>

                    </a>
                </td>

            </tr>

            <?php
            }
            ?>

        </table>

    </div>

</div>

</body>
</html>