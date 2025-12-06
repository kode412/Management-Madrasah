<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="content-wrapper bg-white pt-4">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Tambah Tagihan SPP (Per Siswa)</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('err')): ?>
            <div class="alert alert-danger"><?=html_escape($this->session->flashdata('err'))?></div>
            <?php endif; ?>

            <div class="card card-default my-shadow mb-4">
                <div class="card-header">
                    <div class="card-title">Form Tagihan SPP</div>
                </div>
                <div class="card-body">
                    <?=form_open('spp/tagihan_baru')?>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">  
                                <label>Kelas</label>
                                <select name="kelas_id" class="form-control" id="kelas_id">
                                    <option value="">-- Pilih Kelas --</option>
                                    <?php foreach ($kelas_options as $id=>$nama): ?>
                                        <option value="<?=$id?>"><?=$nama?></option>
                                    <?php endforeach; ?>
                                </select>
                                <label>Siswa</label>
                                <select name="siswa_id" class="form-control" id="siswa_id">
                                    <option value="">-- Pilih Siswa --</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Bulan</label>
                                <select name="bulan" class="form-control" required>
                                    <option value="">-- Bulan --</option>
                                    <?php for ($i=1;$i<=12;$i++): ?>
                                    <option value="<?=$i?>" <?=set_select('bulan',$i)?>><?=bulan_label($i)?></option>
                                    <?php endfor; ?>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label>Tahun</label>
                                <input type="number" name="tahun" class="form-control" value="<?=set_value('tahun', date('Y'))?>" required>
                            </div>
                            <div class="mb-3">
                                <label>Nominal (Rp)</label>
                                <input type="number" value="50000" name="nominal" class="form-control" value="<?=set_value('nominal')?>" required>
                            </div>
                            <div class="mb-3">
                                <button class="btn btn-primary">Simpan</button>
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

<script>
$('#kelas_id').on('change', function() {
    var kelas_id = $(this).val();
    $('#siswa_id').html('<option value="">-- Pilih Siswa --</option>');
    if (kelas_id) {
        $.getJSON('<?=site_url('spp/ajax_siswa_kelas')?>?kelas_id='+kelas_id, function(data) {
            $.each(data, function(i, s) {
                $('#siswa_id').append('<option value="'+s.id_siswa+'">'+s.nama+' ('+s.nis+') - '+s.nama_kelas+'</option>');
            });
        });
    }
});
</script>