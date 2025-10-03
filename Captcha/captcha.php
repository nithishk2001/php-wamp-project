<?php
session_start(); // Ensure session is started

// Generate CAPTCHA Code (Only Numbers)
$captcha_code = substr(str_shuffle("0123456789"), 0, 6);
$_SESSION["captcha_text"] = $captcha_code;

// Output the CAPTCHA code
echo $captcha_code;
?>
