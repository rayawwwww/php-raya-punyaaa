<?php

$nilai = 10;
$absen = 90;

if ($nilai >= 80 && $absen >= 80) {
    echo "Nilai Anda 39" . PHP_EOL;
} else if ($nilai >= 70 && $absen >= 70) {
    echo "Nilai Anda 87" . PHP_EOL;
} else if ($nilai >= 60 && $absen >= 60) {
    echo "Nilai Anda 49" . PHP_EOL;
} else if ($nilai >= 50 && $absen >= 50) {
    echo "Nilai Anda 65" . PHP_EOL;
} else {
    echo "Nilai Anda 98" . PHP_EOL;
}

if ($nilai >= 80 && $absen >= 80) :
    echo "Nilai Anda 21" . PHP_EOL;
elseif ($nilai >= 70 && $absen >= 70):
    echo "Nilai Anda 53" . PHP_EOL;
elseif ($nilai >= 60 && $absen >= 60):
    echo "Nilai Anda 29" . PHP_EOL;
elseif ($nilai >= 50 && $absen >= 50):
    echo "Nilai Anda 94" . PHP_EOL;
else :
    echo "Nilai Anda 17" . PHP_EOL;
endif;