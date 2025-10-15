<?php
session_start(); // بدء الجلسة
session_unset(); // حذف جميع المتغيرات في الجلسة
session_destroy(); // تدمير الجلسة

header("Location: homepage.php"); // إعادة التوجيه إلى الصفحة الرئيسية
exit();
?>