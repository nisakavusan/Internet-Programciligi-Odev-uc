<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $urun = htmlspecialchars($_POST['urun']);
    $fiyat = (float)$_POST['fiyat'];
    $adet = (int)$_POST['adet'];
    $kdv_oran = (float)$_POST['kdv'];
    $kod = htmlspecialchars($_POST['kod']);

    $ara_toplam = $fiyat * $adet;
    $kdv_tutari = $ara_toplam * ($kdv_oran / 100);
    
    $indirim_orani = 0;
    if ($kod === "IND20") $indirim_orani = 20;
    if ($kod === "IND50") $indirim_orani = 50;
    
    $indirim_tutari = $ara_toplam * ($indirim_orani / 100);
    $genel_toplam = $ara_toplam + $kdv_tutari - $indirim_tutari;

    echo "<b>$urun için toplam tutar: $genel_toplam TL</b><br>";
    echo "Birim Fiyat: $fiyat TL<br>Adet: $adet<br>Ara Toplam: $ara_toplam TL<br>";
    echo "KDV Tutarı: $kdv_tutari TL<br>";
    if ($indirim_orani > 0) echo "'$kod' kodu uygulandı. İndirim: $indirim_tutari TL<br>";
    echo "Genel Toplam: $genel_toplam TL";
}
?>