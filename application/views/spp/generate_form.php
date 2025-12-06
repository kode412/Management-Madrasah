
<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="content-wrapper bg-white pt-4">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Generate Tagihan Bulanan</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <div class="card card-default my-shadow mb-4">
                <div class="card-header">
                    <div class="card-title">Form Generate Tagihan</div>
                </div>
                <div class="card-body">
                    <p class="text-muted">
                        Membuat tagihan untuk semua siswa yang memiliki <b>tarif aktif</b>. Bisa dibatasi per <b>tingkat</b>.
                    </p>
                    <?=form_open('spp/generate')?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label>Tahun Ajaran</label>
                                <input type="text" name="tahun_ajaran" class="form-control" value="<?=date('Y').'/'.(date('Y')+1)?>" required>
                            </div>
                            <div class="mb-3">
                                <label>Bulan</label>
                                <select name="bulan" class="form-control" required>
                                    <option value="">-- Bulan --</option>
                                    <?php for ($i=1;$i<=12;$i++): ?>
                                        <option value="<?=$i?>"><?=bulan_label($i)?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Tahun</label>
                                <input type="number" name="tahun" class="form-control" value="<?=date('Y')?>" required>
                            </div>
                            <div class="mb-3">
                                <label>Jatuh Tempo</label>
                                <input type="date" name="jatuh_tempo" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Batasi ke Tingkat (opsional)</label>
                                <select name="tingkat_id" class="form-control">
                                    <option value="">-- Semua Tingkat --</option>
                                    <?php foreach (($tingkat_options ?? []) as $tid=>$label): ?>
                                        <option value="<?=$tid?>"><?=html_escape($label)?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <button class="btn btn-primary">Generate</button>
                                <a href="<?=site_url('spp')?>" class="btn btn-light">Batal</a>
                            </div>
                        </div>
                    </div>
                    <?=form_close()?>
                </div>
            </div>
        </div>
    </section>
</div>