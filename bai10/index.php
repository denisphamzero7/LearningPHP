<?php
// Hàm không có tham số
function getStart(){
    echo' học lập trình <br>';
}
getStart();
// Hàm có tham số
function getStarts($a,$b)
{
    $ketqua = $a +$b;
    echo "hàm có tham số: $ketqua";
}
getStarts(5,5)
?>