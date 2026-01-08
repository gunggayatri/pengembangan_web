<?php

function waLink($phone, $message)
{
    $phone = preg_replace('/[^0-9]/', '', $phone);

    // jika pakai 08 → ubah ke 62
    if (substr($phone, 0, 1) == '0') {
        $phone = '62' . substr($phone, 1);
    }

    return 'https://wa.me/' . $phone . '?text=' . urlencode($message);
}
