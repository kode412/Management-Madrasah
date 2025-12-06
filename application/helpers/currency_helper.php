<?php defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('rupiah')) {
    function rupiah($number) {
        return 'Rp'.number_format((int)$number, 0, ',', '.');
    }
}

if (!function_exists('bulan_label')) {
    function bulan_label($b) {
        $bln = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
        $b=(int)$b; return isset($bln[$b])?$bln[$b]:$b;
    }
}

