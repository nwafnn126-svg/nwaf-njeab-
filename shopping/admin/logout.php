<?php
//بداية جلسة php
session_start();

//حذف لكم السشن التي تم حفظها داخل المتضفح
session_unset();

//تدمير او تخطيم الجلسة 
session_destroy();
//اعادة توجيه  اللمستخدم
header('location:admin.php');
?>