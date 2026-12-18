<?php require 'db.php';auth(true);headpage('لوحة التحكم');?>
<nav><a href="add_product.php">انقر لإضافة منتج</a><a href="users.php">انقر لإدارة المستخدمين</a><a href="products.php">انقر لعرض المنتجات</a><a href="shop.php">عرض منتجات المحل</a></nav><form method="post" action="logout.php"><?php csrf();?><button class="logout">تسجيل خروج</button></form><?php foot();?>
