<?php
require __DIR__ . '/inc/sesi.php';

if (adaKiriman()) {
    $_SESSION = [];
    session_destroy();
}

alihkan('index.php');
