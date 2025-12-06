<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2025-10-11 10:58:31 --> Severity: Warning --> Undefined variable $tp_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 139
ERROR - 2025-10-11 10:58:31 --> Severity: Warning --> Attempt to read property "tahun" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 139
ERROR - 2025-10-11 10:58:31 --> Severity: Warning --> Undefined variable $smt_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 140
ERROR - 2025-10-11 10:58:31 --> Severity: Warning --> Attempt to read property "smt" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 140
ERROR - 2025-10-11 10:58:31 --> Severity: Warning --> Undefined variable $tp_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 141
ERROR - 2025-10-11 10:58:31 --> Severity: Warning --> Attempt to read property "id_tp" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 141
ERROR - 2025-10-11 10:58:31 --> Severity: Warning --> Undefined variable $smt_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 142
ERROR - 2025-10-11 10:58:31 --> Severity: Warning --> Attempt to read property "id_smt" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 142
ERROR - 2025-10-11 10:58:31 --> Severity: Warning --> Undefined variable $tp /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 26
ERROR - 2025-10-11 10:58:31 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 26
ERROR - 2025-10-11 10:58:31 --> Severity: Warning --> Undefined variable $smt /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 63
ERROR - 2025-10-11 10:58:31 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 63
ERROR - 2025-10-11 12:10:58 --> Severity: Warning --> Undefined variable $tp_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 139
ERROR - 2025-10-11 12:10:58 --> Severity: Warning --> Attempt to read property "tahun" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 139
ERROR - 2025-10-11 12:10:58 --> Severity: Warning --> Undefined variable $smt_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 140
ERROR - 2025-10-11 12:10:58 --> Severity: Warning --> Attempt to read property "smt" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 140
ERROR - 2025-10-11 12:10:58 --> Severity: Warning --> Undefined variable $tp_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 141
ERROR - 2025-10-11 12:10:58 --> Severity: Warning --> Attempt to read property "id_tp" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 141
ERROR - 2025-10-11 12:10:58 --> Severity: Warning --> Undefined variable $smt_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 142
ERROR - 2025-10-11 12:10:58 --> Severity: Warning --> Attempt to read property "id_smt" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 142
ERROR - 2025-10-11 12:10:58 --> Severity: Warning --> Undefined variable $tp /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 26
ERROR - 2025-10-11 12:10:58 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 26
ERROR - 2025-10-11 12:10:58 --> Severity: Warning --> Undefined variable $smt /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 63
ERROR - 2025-10-11 12:10:58 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 63
ERROR - 2025-10-11 12:11:00 --> Query error: Table 'dart8345_matsanuda_ujian.spp_tagihan' doesn't exist - Invalid query: SELECT COUNT(*) AS `numrows`
FROM `spp_tagihan` `t`
LEFT JOIN `master_siswa` `ms` ON `ms`.`id_siswa`=`t`.`siswa_id`
LEFT JOIN `kelas_siswa` `ks` ON `ks`.`id_siswa`=`ms`.`id_siswa`
LEFT JOIN `master_kelas` `mk` ON `mk`.`id_kelas`=`ks`.`id_kelas`
LEFT JOIN `master_tp` `mtp` ON `mk`.`id_tp`=`mtp`.`id_tp`
WHERE `mtp`.`active` = 1
ERROR - 2025-10-11 12:11:03 --> Severity: Warning --> Undefined variable $tp_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 139
ERROR - 2025-10-11 12:11:03 --> Severity: Warning --> Attempt to read property "tahun" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 139
ERROR - 2025-10-11 12:11:03 --> Severity: Warning --> Undefined variable $smt_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 140
ERROR - 2025-10-11 12:11:03 --> Severity: Warning --> Attempt to read property "smt" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 140
ERROR - 2025-10-11 12:11:03 --> Severity: Warning --> Undefined variable $tp_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 141
ERROR - 2025-10-11 12:11:03 --> Severity: Warning --> Attempt to read property "id_tp" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 141
ERROR - 2025-10-11 12:11:03 --> Severity: Warning --> Undefined variable $smt_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 142
ERROR - 2025-10-11 12:11:03 --> Severity: Warning --> Attempt to read property "id_smt" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 142
ERROR - 2025-10-11 12:11:03 --> Severity: Warning --> Undefined variable $tp /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 26
ERROR - 2025-10-11 12:11:03 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 26
ERROR - 2025-10-11 12:11:03 --> Severity: Warning --> Undefined variable $smt /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 63
ERROR - 2025-10-11 12:11:03 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 63
ERROR - 2025-10-11 12:11:05 --> Query error: Table 'dart8345_matsanuda_ujian.spp_pembayaran' doesn't exist - Invalid query: SELECT SUM(`p`.`jumlah_bayar`) AS `total_pemasukan`
FROM `spp_pembayaran` `p`
JOIN `spp_tagihan` `t` ON `t`.`id` = `p`.`tagihan_id`
JOIN `master_siswa` `ms` ON `ms`.`id_siswa` = `t`.`siswa_id`
JOIN `kelas_siswa` `ks` ON `ks`.`id_siswa` = `ms`.`id_siswa`
JOIN `master_kelas` `mk` ON `mk`.`id_kelas` = `ks`.`id_kelas`
JOIN `master_tp` `mtp` ON `mk`.`id_tp` = `mtp`.`id_tp`
WHERE `mtp`.`active` = 1
ERROR - 2025-10-11 12:11:07 --> Severity: Warning --> Undefined variable $tp_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 139
ERROR - 2025-10-11 12:11:07 --> Severity: Warning --> Attempt to read property "tahun" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 139
ERROR - 2025-10-11 12:11:07 --> Severity: Warning --> Undefined variable $smt_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 140
ERROR - 2025-10-11 12:11:07 --> Severity: Warning --> Attempt to read property "smt" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 140
ERROR - 2025-10-11 12:11:07 --> Severity: Warning --> Undefined variable $tp_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 141
ERROR - 2025-10-11 12:11:07 --> Severity: Warning --> Attempt to read property "id_tp" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 141
ERROR - 2025-10-11 12:11:07 --> Severity: Warning --> Undefined variable $smt_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 142
ERROR - 2025-10-11 12:11:07 --> Severity: Warning --> Attempt to read property "id_smt" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 142
ERROR - 2025-10-11 12:11:07 --> Severity: Warning --> Undefined variable $tp /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 26
ERROR - 2025-10-11 12:11:07 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 26
ERROR - 2025-10-11 12:11:07 --> Severity: Warning --> Undefined variable $smt /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 63
ERROR - 2025-10-11 12:11:07 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 63
ERROR - 2025-10-11 12:11:09 --> Severity: Warning --> Undefined variable $tp_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 139
ERROR - 2025-10-11 12:11:09 --> Severity: Warning --> Attempt to read property "tahun" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 139
ERROR - 2025-10-11 12:11:09 --> Severity: Warning --> Undefined variable $smt_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 140
ERROR - 2025-10-11 12:11:09 --> Severity: Warning --> Attempt to read property "smt" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 140
ERROR - 2025-10-11 12:11:09 --> Severity: Warning --> Undefined variable $tp_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 141
ERROR - 2025-10-11 12:11:09 --> Severity: Warning --> Attempt to read property "id_tp" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 141
ERROR - 2025-10-11 12:11:09 --> Severity: Warning --> Undefined variable $smt_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 142
ERROR - 2025-10-11 12:11:09 --> Severity: Warning --> Attempt to read property "id_smt" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 142
ERROR - 2025-10-11 12:11:09 --> Severity: Warning --> Undefined variable $tp /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 26
ERROR - 2025-10-11 12:11:09 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 26
ERROR - 2025-10-11 12:11:09 --> Severity: Warning --> Undefined variable $smt /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 63
ERROR - 2025-10-11 12:11:09 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 63
ERROR - 2025-10-11 12:11:11 --> Severity: Warning --> Undefined variable $tp_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 139
ERROR - 2025-10-11 12:11:11 --> Severity: Warning --> Attempt to read property "tahun" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 139
ERROR - 2025-10-11 12:11:11 --> Severity: Warning --> Undefined variable $smt_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 140
ERROR - 2025-10-11 12:11:11 --> Severity: Warning --> Attempt to read property "smt" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 140
ERROR - 2025-10-11 12:11:11 --> Severity: Warning --> Undefined variable $tp_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 141
ERROR - 2025-10-11 12:11:11 --> Severity: Warning --> Attempt to read property "id_tp" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 141
ERROR - 2025-10-11 12:11:11 --> Severity: Warning --> Undefined variable $smt_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 142
ERROR - 2025-10-11 12:11:11 --> Severity: Warning --> Attempt to read property "id_smt" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 142
ERROR - 2025-10-11 12:11:11 --> Severity: Warning --> Undefined variable $tp /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 26
ERROR - 2025-10-11 12:11:11 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 26
ERROR - 2025-10-11 12:11:11 --> Severity: Warning --> Undefined variable $smt /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 63
ERROR - 2025-10-11 12:11:11 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 63
ERROR - 2025-10-11 12:11:29 --> Severity: Warning --> Undefined variable $tp_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 139
ERROR - 2025-10-11 12:11:29 --> Severity: Warning --> Attempt to read property "tahun" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 139
ERROR - 2025-10-11 12:11:29 --> Severity: Warning --> Undefined variable $smt_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 140
ERROR - 2025-10-11 12:11:29 --> Severity: Warning --> Attempt to read property "smt" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 140
ERROR - 2025-10-11 12:11:29 --> Severity: Warning --> Undefined variable $tp_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 141
ERROR - 2025-10-11 12:11:29 --> Severity: Warning --> Attempt to read property "id_tp" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 141
ERROR - 2025-10-11 12:11:29 --> Severity: Warning --> Undefined variable $smt_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 142
ERROR - 2025-10-11 12:11:29 --> Severity: Warning --> Attempt to read property "id_smt" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 142
ERROR - 2025-10-11 12:11:29 --> Severity: Warning --> Undefined variable $tp /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 26
ERROR - 2025-10-11 12:11:29 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 26
ERROR - 2025-10-11 12:11:29 --> Severity: Warning --> Undefined variable $smt /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 63
ERROR - 2025-10-11 12:11:29 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 63
ERROR - 2025-10-11 12:11:31 --> Query error: Table 'dart8345_matsanuda_ujian.spp_tagihan' doesn't exist - Invalid query: SELECT COUNT(*) AS `numrows`
FROM `spp_tagihan` `t`
LEFT JOIN `master_siswa` `ms` ON `ms`.`id_siswa`=`t`.`siswa_id`
LEFT JOIN `kelas_siswa` `ks` ON `ks`.`id_siswa`=`ms`.`id_siswa`
LEFT JOIN `master_kelas` `mk` ON `mk`.`id_kelas`=`ks`.`id_kelas`
LEFT JOIN `master_tp` `mtp` ON `mk`.`id_tp`=`mtp`.`id_tp`
WHERE `mtp`.`active` = 1
ERROR - 2025-10-11 12:11:33 --> Severity: Warning --> Undefined variable $tp_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 139
ERROR - 2025-10-11 12:11:33 --> Severity: Warning --> Attempt to read property "tahun" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 139
ERROR - 2025-10-11 12:11:33 --> Severity: Warning --> Undefined variable $smt_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 140
ERROR - 2025-10-11 12:11:33 --> Severity: Warning --> Attempt to read property "smt" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 140
ERROR - 2025-10-11 12:11:33 --> Severity: Warning --> Undefined variable $tp_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 141
ERROR - 2025-10-11 12:11:33 --> Severity: Warning --> Attempt to read property "id_tp" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 141
ERROR - 2025-10-11 12:11:33 --> Severity: Warning --> Undefined variable $smt_active /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 142
ERROR - 2025-10-11 12:11:33 --> Severity: Warning --> Attempt to read property "id_smt" on null /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/_header.php 142
ERROR - 2025-10-11 12:11:33 --> Severity: Warning --> Undefined variable $tp /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 26
ERROR - 2025-10-11 12:11:33 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 26
ERROR - 2025-10-11 12:11:33 --> Severity: Warning --> Undefined variable $smt /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 63
ERROR - 2025-10-11 12:11:33 --> Severity: Warning --> foreach() argument must be of type array|object, null given /home/dart8345/public_html/matsanuda/application/views/_templates/dashboard/navbar.php 63
