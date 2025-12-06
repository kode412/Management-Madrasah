<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<html>
<head>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12pt; }
        .kwitansi-box { border:1px solid #333; padding:20px; margin-bottom:20px; }
        .judul { font-size: 16pt; font-weight: bold; margin-bottom: 10px; }
        .row { margin-bottom: 8px; }
    </style>
</head>
<body>
<div class="kwitansi-box">
    <div class="judul">KWITANSI PEMBAYARAN SPP</div>
    <div class="row"><b>Kode Tagihan:</b> <?=html_escape($tagihan->kode_tagihan)?></div>
    <div class="row"><b>Nama Siswa:</b> <?=html_escape($tagihan->nama_siswa ?? '')?> (<?=html_escape($tagihan->nis ?? '')?>)</div>
    <div class="row"><b>Kelas:</b> <?=html_escape($tagihan->nama_kelas ?? '')?></div>
    <div class="row"><b>Periode:</b> <?=bulan_label($tagihan->bulan)?> <?=html_escape($tagihan->tahun)?></div>
    <div class="row"><b>Nominal:</b> <?=rupiah($tagihan->nominal)?></div>
    <div class="row"><b>Status:</b> <?=html_escape($tagihan->status)?></div>
    <div class="row"><b>Tanggal Cetak:</b> <?=date('d-m-Y H:i')?></div>
</div>
</body>
</html>