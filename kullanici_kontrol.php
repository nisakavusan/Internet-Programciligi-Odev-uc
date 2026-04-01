<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = htmlspecialchars($_POST['username']);
    $pass = htmlspecialchars($_POST['password']);



    if (empty($user) || empty($pass)) {
        echo "Lütfen tüm alanları doldurun";
    } elseif ($user === "admin" && $pass === "1234") {
        echo "Giriş başarılı, hoş geldiniz admin";
    } else {
        echo "Kullanıcı adı veya şifre hatalı";
    }
}
?>