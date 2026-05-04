<?php
function hapusDataKembar($array_number)
{
    $hasil = [];

    foreach ($array_number as $angka) {
        $ketemu = false;

        foreach ($hasil as $nilai) {
            if ($nilai == $angka) {
                $ketemu = true;
                break;
            }
        }

        if (!$ketemu) {
            $hasil[] = $angka;
        }
    }

    return $hasil;
}

$array_number = [1, 1, 4, 4, 4, 5, 5, 6, 8, 9, 10, 10, 12, 13, 13, 17];
$hasil = hapusDataKembar($array_number);

echo implode(',', $hasil);
