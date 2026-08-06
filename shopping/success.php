<?php
session_start();
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
<meta charset="UTF-8">
<title>نجاح الحجز</title>
</head>

<body>

<h2 style="text-align:center;color:green">
تم تأكيد الحجز بنجاح
</h2>

<p style="text-align:center">
رقم الحجز:
<?php echo $_SESSION['booking_number']; ?>
</p>


</body>
</html>