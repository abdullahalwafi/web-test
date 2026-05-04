<?php
function urutkanTigaAngka($data)
{
    for ($i = 0; $i < count($data) - 1; $i++) {
        for ($j = $i + 1; $j < count($data); $j++) {
            if ($data[$i] > $data[$j]) {
                $sementara = $data[$i];
                $data[$i] = $data[$j];
                $data[$j] = $sementara;
            }
        }
    }

    return $data;
}

function cariTigaAngkaNol($array_number)
{
    $jumlah = count($array_number);

    for ($i = 0; $i < $jumlah - 2; $i++) {
        for ($j = $i + 1; $j < $jumlah - 1; $j++) {
            for ($k = $j + 1; $k < $jumlah; $k++) {
                $total = $array_number[$i] + $array_number[$j] + $array_number[$k];

                if ($total == 0) {
                    return urutkanTigaAngka([
                        $array_number[$i],
                        $array_number[$j],
                        $array_number[$k]
                    ]);
                }
            }
        }
    }

    return "Not Found";
}

$array_number = [2, 1, 5, 7, 4, -8, -3, -1];
$hasil = cariTigaAngkaNol($array_number);

if (is_array($hasil)) {
    echo implode(',', $hasil);
} else {
    echo $hasil;
}
