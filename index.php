<?php
/* 
// nối chuỗi : sử dụng dấu chấm và '' để nối chuỗi.
// xử lý chuỗi: 
strlen(): trả về đọ dài của chuỗi
str_word_count(): trả về bao nhiêu từ (không hỗ trợ tiếng việt)
strrev: đảo ngược chuỗi
strpos(): tìm chuỗi con trong chuỗi cha
*/
$a = "học lập trình";
$b = "học đi mà";
$c = $a.', '.$b;  

echo $c;
echo strlen($c);
echo str_word_count($c);
echo strpos($c,'mà');
?>