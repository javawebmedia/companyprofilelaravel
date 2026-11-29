<?php

function angka($perintah, $angka)
{
    // Tangani NULL dan string kosong
    if ($angka === null || $angka === '') {
        return '';
    }

    if ($perintah == 'angka') {
        $hasil = number_format($angka, 0, ',', '.');

    } elseif ($perintah == 'uang') {
        $hasil = 'Rp '.number_format($angka, 0, ',', '.');

    } elseif ($perintah == 'desimal') {
        $desimal = round($angka - floor($angka), 3);

        if ($desimal == 0) {
            $hasil = number_format($angka, 0, ',', '.');
        } else {
            $hasil = number_format($angka, 3, ',', '.');
        }

    } elseif ($perintah == 'desimaleng') {
        $hasil = number_format($angka, 3, '.', ',');

    } elseif ($perintah == 'koma') {
        $hasil = str_replace(',', '.', $angka);

    } else {
        $hasil = false;
    }

    return $hasil;
}
