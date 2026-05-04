<?php
function cekKataSimetris($str)
{
    $kiri = 0;
    $kanan = strlen($str) - 1;

    while ($kiri < $kanan) {
        if ($str[$kiri] != $str[$kanan]) {
            return false;
        }

        $kiri++;
        $kanan--;
    }

    return true;
}

$str = "madam";
$hasil = cekKataSimetris($str);

if ($hasil) {
    echo "TRUE";
} else {
    echo "FALSE";
}
