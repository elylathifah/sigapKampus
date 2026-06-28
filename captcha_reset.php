<?php
// captcha_reset.php — Menghapus sesi captcha agar soal baru digenerate
session_start();
unset($_SESSION['captcha_answer'], $_SESSION['captcha_a'], $_SESSION['captcha_b'], $_SESSION['captcha_op']);
echo 'ok';
