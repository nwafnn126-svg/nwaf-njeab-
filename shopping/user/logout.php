<?php

session_start();


// حذف جميع بيانات الجلسة
$_SESSION = array();


// تدمير الجلسة
session_destroy();



echo "
<script>

alert('تم تسجيل الخروج بنجاح');

window.location='index.php';

</script>
";


exit();

?>