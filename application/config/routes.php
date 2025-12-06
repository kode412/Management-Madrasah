<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/* ================== DEFAULT ================== */
$route['default_controller']   = 'landing';
$route['404_override']         = 'landing';
$route['translate_uri_dashes'] = FALSE;

/* ===================== AUTH ===================== */
$route['login']  = 'auth/index';
$route['logout'] = 'auth/logout';
$route['auth']   = 'auth/index';


/* ====================== SPP ===================== */
$route['spp']                = 'spp/index';
$route['spp/tagihan_baru']   = 'spp/tagihan_baru';
$route['spp/generate']       = 'spp/generate';
$route['spp/bayar/(:num)']   = 'spp/bayar/$1';
$route['spp/cancel/(:num)']  = 'spp/cancel/$1';
$route['spp/invoice/(:num)'] = 'spp/invoice/$1';
$route['spp/tarif_tingkat']  = 'spp/tarif_tingkat';
$route['spp/laporan']        = 'spp/laporan';
$route['spp/laporan_export'] = 'spp/laporan_export';

/* ==================== LANDING (lama) ==================== */
/* Tetap dipertahankan agar artikel, event, slider, dsb. jalan seperti biasa */
$route['landing/admin']                  = 'landing/admin';
$route['landing/save']                   = 'landing/save';
$route['landing/save_article']           = 'landing/save_article';          // create
$route['landing/save_event']             = 'landing/save_event';            // create
$route['landing/delete_bg']              = 'landing/delete_bg';
$route['landing/delete_article/(:num)']  = 'landing/delete_article/$1';
$route['landing/delete_event/(:num)']    = 'landing/delete_event/$1';
$route['landing/register']               = 'landing/register';

/* ================== LANDING (baru) ================== */
/* Halaman publik baru */
$route['landing/sejarah']      = 'landing/sejarah';
$route['landing/visi_misi']    = 'landing/visi_misi';
$route['landing/pendaftaran']  = 'landing/pendaftaran';

/* Admin per-tab (alias). Lihat catatan alias controller di bawah */
$route['landing/admin_branding']       = 'landing/admin_branding';
$route['landing/admin_content']        = 'landing/admin_content';
$route['landing/admin_programs']       = 'landing/admin_programs';
$route['landing/admin_registration']   = 'landing/admin_registration';

/* Admin terpadu (tab modern satu halaman) */
$route['landing/admin_all']            = 'landing/admin_all';

/* Endpoint simpan per-tab (memproses tab terkait saja) */
$route['landing/save_branding']        = 'landing/save_branding';
$route['landing/save_content']         = 'landing/save_content';
$route['landing/save_programs']        = 'landing/save_programs';
$route['landing/save_registration']    = 'landing/save_registration';

/* ========== Admin CRUD Artikel & Event (baru) ========== */
$route['landing/admin_articles']          = 'landing/admin_articles';
$route['landing/save_article/(:num)']     = 'landing/save_article/$1';     // update
$route['landing/publish_article/(:num)/(:num)'] = 'landing/publish_article/$1/$2';

$route['landing/admin_events']            = 'landing/admin_events';
$route['landing/save_event/(:num)']       = 'landing/save_event/$1';       // update
$route['landing/publish_event/(:num)/(:num)']   = 'landing/publish_event/$1/$2';

/* =================== DASHBOARD =================== */
$route['dashboard'] = 'dashboard/index';
$route['admin']     = 'dashboard/index';

/* ====== alias URL yang lebih clean untuk beranda ====== */
$route['home']    = 'landing/index';
$route['beranda'] = 'landing/index';
