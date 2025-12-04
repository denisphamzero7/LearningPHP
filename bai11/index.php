<?php
// Hàm trả về giá trị
function GetNumber($a,$b){
    $resulse = $a+$b;
    return $resulse;
}
$ketqua= GetNumber(5,7);
echo " Kết quả của hàm trả về giá trị muốn in ra phải lưu 1 biến ngoài ròi echo ra: $ketqua";


// Tham trị trả về giá trị mặt định, không thay đổi giá trị
// function calculator($a,$b){
// $a +=10;
// $b+=5;
// echo $a;
// };
// $a =3;
// $b =4;
// calculator($a,$b);
// echo $a
// Tham số thay đổi giá trị
function calculator1(&$a,&$b){
$a +=10;
$b+=5;

};
$a =3;
$b =4;
calculator1($a,$b);
echo " Tham số thay đổi giá trị mặc định $a";

?>