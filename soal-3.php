<?php
function urutkanDariKecil($array_number)
{
    $jumlah_data = count($array_number);

    for ($i = 0; $i < $jumlah_data - 1; $i++) {
        for ($j = $i + 1; $j < $jumlah_data; $j++) {
            if ($array_number[$i] > $array_number[$j]) {
                $tampung = $array_number[$i];
                $array_number[$i] = $array_number[$j];
                $array_number[$j] = $tampung;
            }
        }
    }

    return $array_number;
}

function urutBolakBalikPerLima($array_number)
{
    $data = urutkanDariKecil($array_number);
    $hasil = [];
    $index_kecil = 0;
    $index_besar = count($data) - 1;
    $arah_naik = true;

    while ($index_kecil <= $index_besar) {
        for ($i = 1; $i <= 5 && $index_kecil <= $index_besar; $i++) {
            if ($arah_naik) {
                $hasil[] = $data[$index_kecil];
                $index_kecil++;
            } else {
                $hasil[] = $data[$index_besar];
                $index_besar--;
            }
        }

        $arah_naik = !$arah_naik;
    }

    return $hasil;
}

$array_number = [2, 5, 1, 12, -5, 4, -1, 3, -3, 20, 8, 7, -2, 6, 9];
$hasil = urutBolakBalikPerLima($array_number);

echo implode(',', $hasil);
