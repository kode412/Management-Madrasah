<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="content-wrapper bg-white pt-4">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Landing Page Management</h1>
                </div>
                <div class="col-sm-6 text-right">
                    <a href="<?=site_url('landing')?>" class="btn btn-outline-primary btn-sm" target="_blank">
                        <i class="fas fa-external-link-alt"></i> Lihat Halaman
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('msg')): ?>
                <div class="alert alert-success"><?=html_escape($this->session->flashdata('msg'))?></div>
            <?php endif; if ($this->session->flashdata('err')): ?>
                <div class="alert alert-danger"><?=html_escape($this->session->flashdata('err'))?></div>
            <?php endif; ?>

            <div class="card">
                <div class="card-header">
                    <ul class="nav nav-tabs card-header-tabs" id="landingTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="general-tab" data-toggle="tab" href="#general" role="tab">
                                <i class="fas fa-cog"></i> Umum
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="slider-tab" data-toggle="tab" href="#slider" role="tab">
                                <i class="fas fa-images"></i> Hero Slider
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="features-tab" data-toggle="tab" href="#features" role="tab">
                                <i class="fas fa-star"></i> Fitur
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="about-tab" data-toggle="tab" href="#about" role="tab">
                                <i class="fas fa-info-circle"></i> Profil
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="articles-tab" data-toggle="tab" href="#articles" role="tab">
                                <i class="fas fa-newspaper"></i> Artikel
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="events-tab" data-toggle="tab" href="#events" role="tab">
                                <i class="fas fa-calendar-alt"></i> Kegiatan
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" id="contact-tab" data-toggle="tab" href="#contact" role="tab">
                                <i class="fas fa-address-book"></i> Kontak
                            </a>
                        </li>
                    </ul>
                </div>
                
                <div class="card-body">
                    <?=form_open_multipart('landing/save', ['id' => 'landingForm'])?>
                    
                    <div class="tab-content" id="landingTabsContent">
                        
                        <!-- TAB: GENERAL SETTINGS -->
                        <div class="tab-pane fade show active" id="general" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Pengaturan Umum</h5>
                                    <div class="mb-3">
                                        <label>Nama Sekolah/Instansi</label>
                                        <input type="text" name="brand_name" class="form-control" value="<?=html_escape($cfg->brand_name)?>" required>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label>Warna Utama</label>
                                                <input type="color" name="primary_color" class="form-control form-control-color" value="<?=html_escape($cfg->primary_color)?>">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label>Warna Aksen</label>
                                                <input type="color" name="accent_color" class="form-control form-control-color" value="<?=html_escape($cfg->accent_color)?>">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1" <?=$cfg->is_published?'checked':''?>>
                                        <label class="form-check-label" for="is_published">Publikasikan landing page</label>
                                    </div>
                                    <div class="form-check mb-3">
                                        <input class="form-check-input" type="checkbox" name="registration_enabled" id="registration_enabled" value="1" <?=$cfg->registration_enabled?'checked':''?>>
                                        <label class="form-check-label" for="registration_enabled">Aktifkan form pendaftaran</label>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <h5>Hero Section (Default)</h5>
                                    <div class="mb-3">
                                        <label>Judul Hero</label>
                                        <input type="text" name="hero_title" class="form-control" value="<?=html_escape($cfg->hero_title)?>">
                                    </div>
                                    <div class="mb-3">
                                        <label>Subjudul Hero</label>
                                        <textarea name="hero_subtitle" class="form-control" rows="3"><?=html_escape($cfg->hero_subtitle)?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label>Gambar Latar Hero (jpg/png/webp, maks 5MB)</label>
                                        <input type="file" name="hero_bg" class="form-control">
                                        <?php if (!empty($cfg->hero_bg)): ?>
                                            <div class="mt-2">
                                                <img src="<?=base_url($cfg->hero_bg)?>" style="max-height:120px;border:1px solid #ddd;border-radius:8px">
                                                <a class="btn btn-sm btn-outline-danger ms-2" href="<?=site_url('landing/delete_bg')?>" onclick="return confirm('Hapus gambar hero?')">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </a>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label>CTA Teks</label>
                                                <input type="text" name="cta_text" class="form-control" value="<?=html_escape($cfg->cta_text)?>" placeholder="Mis: Daftar Sekarang">
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label>CTA URL</label>
                                                <input type="text" name="cta_url" class="form-control" value="<?=html_escape($cfg->cta_url)?>" placeholder="Mis: auth/register">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- TAB: SLIDER MANAGEMENT -->
                        <div class="tab-pane fade" id="slider" role="tabpanel">
                            <h5>Kelola Hero Slider</h5>
                            <p class="text-muted">Upload hingga 5 gambar slider dengan judul dan deskripsi.</p>
                            
                            <div id="slider-list">
                                <?php if (!empty($slider)): foreach ($slider as $index => $slide): ?>
                                    <div class="slider-item border p-3 mb-3 rounded">
                                        <div class="row g-2 align-items-center">
                                            <div class="col-md-4">
                                                <label>Gambar Slider</label>
                                                <input type="file" name="slider_images[]" class="form-control">
                                                <?php if (!empty($slide['image'])): ?>
                                                    <div class="mt-2">
                                                        <img src="<?=base_url($slide['image'])?>" style="max-height:80px;border:1px solid #ddd;border-radius:8px">
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                            <div class="col-md-3">
                                                <label>Judul</label>
                                                <input type="text" name="slider_title[]" class="form-control" value="<?=html_escape($slide['title'])?>" placeholder="Judul slider">
                                            </div>
                                            <div class="col-md-4">
                                                <label>Deskripsi</label>
                                                <input type="text" name="slider_subtitle[]" class="form-control" value="<?=html_escape($slide['subtitle'])?>" placeholder="Deskripsi slider">
                                            </div>
                                            <div class="col-md-1">
                                                <button type="button" class="btn btn-outline-danger remove-slider" style="margin-top:25px">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; else: ?>
                                    <div class="slider-item border p-3 mb-3 rounded">
                                        <div class="row g-2 align-items-center">
                                            <div class="col-md-4">
                                                <label>Gambar Slider</label>
                                                <input type="file" name="slider_images[]" class="form-control">
                                            </div>
                                            <div class="col-md-3">
                                                <label>Judul</label>
                                                <input type="text" name="slider_title[]" class="form-control" placeholder="Judul slider">
                                            </div>
                                            <div class="col-md-4">
                                                <label>Deskripsi</label>
                                                <input type="text" name="slider_subtitle[]" class="form-control" placeholder="Deskripsi slider">
                                            </div>
                                            <div class="col-md-1">
                                                <button type="button" class="btn btn-outline-danger remove-slider" style="margin-top:25px">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <button type="button" class="btn btn-outline-primary" id="add-slider">
                                <i class="fas fa-plus"></i> Tambah Slider
                            </button>
                            <small class="text-muted d-block mt-1">Maksimal 5 slider</small>
                        </div>

                        <!-- TAB: FEATURES MANAGEMENT -->
                        <div class="tab-pane fade" id="features" role="tabpanel">
                            <h5>Fitur Unggulan</h5>
                            <p class="text-muted">Gunakan ikon FontAwesome (contoh: fa-graduation-cap, fa-money-bill, fa-users).</p>
                            
                            <div id="feature-list">
                                <?php if (!empty($features)): foreach ($features as $index => $f): ?>
                                    <div class="feature-item border p-3 mb-3 rounded">
                                        <div class="row g-2 align-items-center">
                                            <div class="col-md-2">
                                                <label>Ikon</label>
                                                <input type="text" name="feat_icon[]" class="form-control" value="<?=html_escape($f['icon'])?>" placeholder="fa-star">
                                            </div>
                                            <div class="col-md-3">
                                                <label>Judul Fitur</label>
                                                <input type="text" name="feat_title[]" class="form-control" value="<?=html_escape($f['title'])?>">
                                            </div>
                                            <div class="col-md-6">
                                                <label>Deskripsi</label>
                                                <input type="text" name="feat_text[]" class="form-control" value="<?=html_escape($f['text'])?>">
                                            </div>
                                            <div class="col-md-1">
                                                <button type="button" class="btn btn-outline-danger remove-feature" style="margin-top:25px">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; endif; ?>
                            </div>
                            
                            <button type="button" class="btn btn-outline-primary" id="add-feature">
                                <i class="fas fa-plus"></i> Tambah Fitur
                            </button>
                        </div>

                        <!-- TAB: ABOUT & PROFILE -->
                        <div class="tab-pane fade" id="about" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Tentang Kami</h5>
                                    <div class="mb-3">
                                        <label>Deskripsi Tentang</label>
                                        <textarea name="about_text" class="form-control" rows="5" placeholder="Deskripsi tentang sekolah/instansi"><?=html_escape($cfg->about_text)?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label>Sejarah</label>
                                        <textarea name="history_text" class="form-control" rows="5" placeholder="Sejarah berdirinya"><?=html_escape($cfg->history_text)?></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h5>Visi & Misi</h5>
                                    <div class="mb-3">
                                        <label>Visi</label>
                                        <textarea name="vision_text" class="form-control" rows="3" placeholder="Visi institusi"><?=html_escape($cfg->vision_text)?></textarea>
                                    </div>
                                    
                                    <label>Misi</label>
                                    <div id="mission-list">
                                        <?php if (!empty($missions)): foreach ($missions as $index => $mission): ?>
                                            <div class="mission-item input-group mb-2">
                                                <input type="text" name="mission_text[]" class="form-control" value="<?=html_escape($mission['text'])?>" placeholder="Teks misi">
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-danger remove-mission" type="button">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        <?php endforeach; endif; ?>
                                    </div>
                                    <button type="button" class="btn btn-outline-primary btn-sm" id="add-mission">
                                        <i class="fas fa-plus"></i> Tambah Misi
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- TAB: ARTICLES MANAGEMENT -->
                        <div class="tab-pane fade" id="articles" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">Manajemen Artikel</h5>
                                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#articleModal">
                                    <i class="fas fa-plus"></i> Artikel Baru
                                </button>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Gambar</th>
                                            <th>Judul</th>
                                            <th>Tanggal</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($articles)): foreach ($articles as $article): ?>
                                        <tr>
                                            <td>
                                                <?php if ($article->image): ?>
                                                    <img src="<?=base_url($article->image)?>" style="width:60px;height:40px;object-fit:cover;border-radius:4px">
                                                <?php else: ?>
                                                    <span class="text-muted">No image</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?=html_escape($article->title)?></td>
                                            <td><?=date('d/m/Y', strtotime($article->published_at))?></td>
                                            <td>
                                                <span class="badge <?=$article->is_published?'bg-success':'bg-secondary'?>">
                                                    <?=$article->is_published?'Published':'Draft'?>
                                                </span>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-outline-warning edit-article" data-id="<?=$article->id?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="<?=site_url('landing/delete_article/'.$article->id)?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus artikel?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center text-muted">Belum ada artikel</td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- TAB: EVENTS MANAGEMENT -->
                        <div class="tab-pane fade" id="events" role="tabpanel">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">Manajemen Kegiatan</h5>
                                <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#eventModal">
                                    <i class="fas fa-plus"></i> Kegiatan Baru
                                </button>
                            </div>

                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Gambar</th>
                                            <th>Judul Kegiatan</th>
                                            <th>Tanggal</th>
                                            <th>Lokasi</th>
                                            <th>Status</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($events)): foreach ($events as $event): ?>
                                        <tr>
                                            <td>
                                                <?php if ($event->image): ?>
                                                    <img src="<?=base_url($event->image)?>" style="width:60px;height:40px;object-fit:cover;border-radius:4px">
                                                <?php else: ?>
                                                    <span class="text-muted">No image</span>
                                                <?php endif; ?>
                                            </td>
                                            <td><?=html_escape($event->title)?></td>
                                            <td><?=date('d/m/Y', strtotime($event->event_date))?></td>
                                            <td><?=html_escape($event->location)?></td>
                                            <td>
                                                <span class="badge <?=$event->is_published?'bg-success':'bg-secondary'?>">
                                                    <?=$event->is_published?'Published':'Draft'?>
                                                </span>
                                            </td>
                                            <td>
                                                <button type="button" class="btn btn-sm btn-outline-warning edit-event" data-id="<?=$event->id?>">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <a href="<?=site_url('landing/delete_event/'.$event->id)?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus event?')">
                                                    <i class="fas fa-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endforeach; else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center text-muted">Belum ada event</td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- TAB: CONTACT & SOCIAL -->
                        <div class="tab-pane fade" id="contact" role="tabpanel">
                            <div class="row">
                                <div class="col-md-6">
                                    <h5>Informasi Kontak</h5>
                                    <div class="mb-3">
                                        <label>Email</label>
                                        <input type="email" name="contact_email" class="form-control" value="<?=html_escape($cfg->contact_email)?>">
                                    </div>
                                    <div class="mb-3">
                                        <label>Telepon</label>
                                        <input type="text" name="contact_phone" class="form-control" value="<?=html_escape($cfg->contact_phone)?>">
                                    </div>
                                    <div class="mb-3">
                                        <label>Alamat Lengkap</label>
                                        <textarea name="address" class="form-control" rows="3"><?=html_escape($cfg->address)?></textarea>
                                    </div>
                                    <div class="mb-3">
                                        <label>URL Google Maps (Embed)</label>
                                        <input type="text" name="contact_map_url" class="form-control" value="<?=html_escape($cfg->contact_map_url)?>" placeholder="https://maps.google.com/...">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <h5>Media Sosial</h5>
                                    <div class="mb-3">
                                        <label>Facebook</label>
                                        <input type="text" name="social_facebook" class="form-control" value="<?=html_escape($social['facebook'] ?? '')?>" placeholder="URL halaman Facebook">
                                    </div>
                                    <div class="mb-3">
                                        <label>Instagram</label>
                                        <input type="text" name="social_instagram" class="form-control" value="<?=html_escape($social['instagram'] ?? '')?>" placeholder="URL profil Instagram">
                                    </div>
                                    <div class="mb-3">
                                        <label>YouTube</label>
                                        <input type="text" name="social_youtube" class="form-control" value="<?=html_escape($social['youtube'] ?? '')?>" placeholder="URL channel YouTube">
                                    </div>
                                    <div class="mb-3">
                                        <label>Tiktok</label>
                                        <input type="text" name="social_x" class="form-control" value="<?=html_escape($social['x'] ?? '')?>" placeholder="URL profil X/Twitter">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr>
                    <div class="mt-4">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Semua Perubahan
                        </button>
                        <a href="<?=site_url('dashboard')?>" class="btn btn-light">Kembali ke Dashboard</a>
                    </div>
                    <?=form_close()?>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal for Article -->
<div class="modal fade" id="articleModal" tabindex="-1" role="dialog">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <?=form_open_multipart('landing/save_article')?>
            <div class="modal-header">
                <h5 class="modal-title">Tambah Artikel Baru</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Judul Artikel</label>
                    <input type="text" name="title" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Gambar Artikel</label>
                    <input type="file" name="image" class="form-control">
                </div>
                <div class="form-group">
                    <label>Konten Artikel</label>
                    <textarea name="content" class="form-control" rows="10" required></textarea>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="is_published" class="form-check-input" value="1" checked>
                    <label class="form-check-label">Publikasikan segera</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Simpan Artikel</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
            </div>
            <?=form_close()?>
        </div>
    </div>
</div>

<div class="modal fade" id="eventModal" tabindex="-1" role="dialog" aria-labelledby="eventModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <?=form_open_multipart('landing/save_event', ['id' => 'eventForm'])?>
            <div class="modal-header">
                <h5 class="modal-title" id="eventModalLabel">Tambah Event Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label for="eventTitle">Judul Event *</label>
                    <input type="text" name="title" class="form-control" id="eventTitle" required 
                           placeholder="Contoh: Open House 2024">
                </div>
                <div class="form-group">
                    <label for="eventDescription">Deskripsi Event *</label>
                    <textarea name="description" class="form-control" id="eventDescription" rows="3" required 
                              placeholder="Deskripsi lengkap tentang event"></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="eventDate">Tanggal Event *</label>
                            <input type="date" name="event_date" class="form-control" id="eventDate" required>
                            <small class="form-text text-muted">Pilih tanggal event (bebas)</small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="eventTime">Waktu Event</label>
                            <input type="time" name="event_time" class="form-control" id="eventTime">
                        </div>
                    </div>
                </div>
                <div class="form-group">
                    <label for="eventLocation">Lokasi Event *</label>
                    <input type="text" name="location" class="form-control" id="eventLocation" required 
                           placeholder="Contoh: Aula Sekolah, Gedung Serba Guna">
                </div>
                <div class="form-group">
                    <label for="eventImage">Gambar Event</label>
                    <input type="file" name="image" class="form-control-file" id="eventImage" 
                           accept="image/jpeg,image/png,image/webp">
                    <small class="form-text text-muted">
                        Format: JPG, PNG, WebP (Maksimal 5MB)
                    </small>
                </div>
                <div class="form-check">
                    <input type="checkbox" name="is_published" class="form-check-input" id="eventPublished" value="1" checked>
                    <label class="form-check-label" for="eventPublished">Publikasikan segera</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Event
                </button>
            </div>
            <?=form_close()?>
        </div>
    </div>
</div>


<script>
    // Event Form Validation - FIXED (tanggal bebas)
document.addEventListener('DOMContentLoaded', function() {
    const eventForm = document.getElementById('eventForm');
    if (eventForm) {
        eventForm.addEventListener('submit', function(e) {
            const title = document.getElementById('eventTitle').value.trim();
            const description = document.getElementById('eventDescription').value.trim();
            const eventDate = document.getElementById('eventDate').value;
            const location = document.getElementById('eventLocation').value.trim();
            
            if (!title) {
                e.preventDefault();
                alert('Judul event harus diisi');
                document.getElementById('eventTitle').focus();
                return;
            }
            
            if (!description) {
                e.preventDefault();
                alert('Deskripsi event harus diisi');
                document.getElementById('eventDescription').focus();
                return;
            }
            
            if (!eventDate) {
                e.preventDefault();
                alert('Tanggal event harus diisi');
                document.getElementById('eventDate').focus();
                return;
            }
            
            if (!location) {
                e.preventDefault();
                alert('Lokasi event harus diisi');
                document.getElementById('eventLocation').focus();
                return;
            }
            
            // HAPUS validasi tanggal tidak boleh kurang dari hari ini
            // const today = new Date().toISOString().split('T')[0];
            // if (eventDate < today) {
            //     e.preventDefault();
            //     alert('Tanggal event tidak boleh kurang dari hari ini');
            //     document.getElementById('eventDate').focus();
            //     return;
            // }
        });
    }
    
    // HAPUS set min date untuk input tanggal (biarkan bebas)
    // const eventDateInput = document.getElementById('eventDate');
    // if (eventDateInput) {
    //     const today = new Date().toISOString().split('T')[0];
    //     eventDateInput.min = today;
    // }
});
</script>

<script>
// Feature Management
document.getElementById('add-feature').addEventListener('click', function(){
    const wrap = document.getElementById('feature-list');
    if (wrap.children.length >= 10) {
        alert('Maksimal 10 fitur');
        return;
    }
    const item = document.createElement('div');
    item.className = 'feature-item border p-3 mb-3 rounded';
    item.innerHTML = `
        <div class="row g-2 align-items-center">
            <div class="col-md-2">
                <label>Ikon</label>
                <input type="text" name="feat_icon[]" class="form-control" placeholder="fa-star">
            </div>
            <div class="col-md-3">
                <label>Judul Fitur</label>
                <input type="text" name="feat_title[]" class="form-control">
            </div>
            <div class="col-md-6">
                <label>Deskripsi</label>
                <input type="text" name="feat_text[]" class="form-control">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-outline-danger remove-feature" style="margin-top:25px">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>`;
    wrap.appendChild(item);
});

// Slider Management
document.getElementById('add-slider').addEventListener('click', function(){
    const wrap = document.getElementById('slider-list');
    if (wrap.children.length >= 5) {
        alert('Maksimal 5 slider');
        return;
    }
    const item = document.createElement('div');
    item.className = 'slider-item border p-3 mb-3 rounded';
    item.innerHTML = `
        <div class="row g-2 align-items-center">
            <div class="col-md-4">
                <label>Gambar Slider</label>
                <input type="file" name="slider_images[]" class="form-control">
            </div>
            <div class="col-md-3">
                <label>Judul</label>
                <input type="text" name="slider_title[]" class="form-control" placeholder="Judul slider">
            </div>
            <div class="col-md-4">
                <label>Deskripsi</label>
                <input type="text" name="slider_subtitle[]" class="form-control" placeholder="Deskripsi slider">
            </div>
            <div class="col-md-1">
                <button type="button" class="btn btn-outline-danger remove-slider" style="margin-top:25px">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>`;
    wrap.appendChild(item);
});

// Mission Management
document.getElementById('add-mission').addEventListener('click', function(){
    const wrap = document.getElementById('mission-list');
    const item = document.createElement('div');
    item.className = 'mission-item input-group mb-2';
    item.innerHTML = `
        <input type="text" name="mission_text[]" class="form-control" placeholder="Teks misi">
        <div class="input-group-append">
            <button class="btn btn-outline-danger remove-mission" type="button">
                <i class="fas fa-times"></i>
            </button>
        </div>`;
    wrap.appendChild(item);
});

// Remove handlers
document.addEventListener('click', function(e){
    if (e.target.closest('.remove-feature')) {
        e.target.closest('.feature-item').remove();
    }
    if (e.target.closest('.remove-slider')) {
        e.target.closest('.slider-item').remove();
    }
    if (e.target.closest('.remove-mission')) {
        e.target.closest('.mission-item').remove();
    }
});

// Tab persistence
document.addEventListener('DOMContentLoaded', function() {
    const activeTab = localStorage.getItem('activeLandingTab');
    if (activeTab) {
        const tab = document.querySelector(`[href="${activeTab}"]`);
        if (tab) tab.click();
    }
    
    document.querySelectorAll('#landingTabs .nav-link').forEach(tab => {
        tab.addEventListener('click', function() {
            localStorage.setItem('activeLandingTab', this.getAttribute('href'));
        });
    });
});

// Form validation
document.getElementById('landingForm').addEventListener('submit', function(e) {
    const features = document.querySelectorAll('input[name="feat_title[]"]');
    let hasFeature = false;
    features.forEach(feat => {
        if (feat.value.trim() !== '') hasFeature = true;
    });
    
    if (!hasFeature) {
        alert('Harap tambahkan minimal satu fitur');
        e.preventDefault();
        document.querySelector('[href="#features"]').click();
    }
});
</script>