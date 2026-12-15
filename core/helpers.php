<?php
// URL foto barang: file di folder uploads, atau dari database kalau tidak ada di disk
function item_image($name) {
    if (!$name || $name === 'default.png') {
        return BASEURL . '/public/assets/img/no-image.svg';
    }
    if (is_file(ROOT . '/public/assets/uploads/' . $name)) {
        return BASEURL . '/public/assets/uploads/' . $name;
    }
    return BASEURL . '/image/' . $name;
}

// Argumen fungsi JS yang aman ditaruh di atribut onclick="...".
// Teks di database sudah di-htmlspecialchars, jadi dikembalikan dulu ke bentuk aslinya.
function js_args(...$args) {
    array_walk_recursive($args, function (&$arg) {
        if (is_string($arg)) $arg = htmlspecialchars_decode($arg, ENT_QUOTES);
    });
    return htmlspecialchars(substr(json_encode($args), 1, -1), ENT_QUOTES);
}
