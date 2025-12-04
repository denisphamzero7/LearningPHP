<?php
/* "
- include: Nhúng file được nhiều lần. Gặp lỗi tiếp tục chạy
- include_once:  Nhúng file 1 lần. Gặp lỗi tiếp tục chạy
- require: Nhúng file nhiều lần. Gặp lỗi dừng chương trình
- require_one: Nhúng file 1 lần. Gặp lỗi dừng chương trình"




*/
 include './hotro.php';
 include_once './hotro.php';
 require './hotro.php';
 require_once './hotro.php';
?>