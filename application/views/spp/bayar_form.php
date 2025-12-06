<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="content-wrapper bg-white pt-4">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h3>Pembayaran Offline</h3>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('err')): ?>
            <div class="alert alert-danger"><?=html_escape($this->session->flashdata('err'))?></div>
            <?php endif; ?>

            <div class="card mb-3">
                <div class="card-body">
                    <p><b>Kode Tagihan:</b> <?=html_escape($tagihan->kode_tagihan)?></p>
                    <p><b>Siswa:</b> <?=html_escape(trim(($tagihan->first_name ?? '').' '.($tagihan->last_name ?? '')))?> (<?=html_escape($tagihan->username)?>)</p>
                    <p><b>Periode:</b> <?=bulan_label($tagihan->bulan)?> <?=$tagihan->tahun?></p>
                    <p><b>Total:</b> <?=rupiah($tagihan->total)?> &nbsp; <b>Status:</b> <?=$tagihan->status?></p>
                </div>
            </div>

            <?=form_open_multipart('spp/bayar/'.$tagihan->id)?>
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label>Metode</label>
                        <select name="metode" class="form-control">
                            <option value="TUNAI">TUNAI</option>
                            <option value="TRANSFER">TRANSFER</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Jumlah Bayar (Rp)</label>
                        <input type="number" name="jumlah_bayar" class="form-control" min="1" required>
                    </div>
                    <div class="mb-3">
                        <label>Catatan</label>
                        <input type="text" name="catatan" class="form-control" placeholder="No. referensi, dsb. (opsional)">
                    </div>
                    <div class="mb-3">
                        <label>Bukti (jpg/png/pdf, maks 2MB) - opsional</label>
                        <input type="file" name="bukti" class="form-control">
                    </div>
                    <div class="mb-3">
                        <button class="btn btn-primary">Simpan Pembayaran</button>
                        <a href="<?=site_url('spp')?>" class="btn btn-light">Kembali</a>
                    </div>
                </div>
                <div class="col-md-6">
                    <h5>Riwayat Pembayaran</h5>
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead>
                                <tr><th>Tanggal</th><th>Metode</th><th>Jumlah</th><th>Sisa</th><th>Bukti</th></tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pembayaran as $p): ?>
                                <tr>
                                    <td><?=html_escape($p->waktu_bayar)?></td>
                                    <td><?=html_escape($p->metode)?></td>
                                    <td><?=rupiah($p->jumlah_bayar)?></td>
                                    <td><?=rupiah($p->sisa_setelah)?></td>
                                    <td>
                                        <?php if (!empty($p->bukti_file)): ?>
                                            <a href="<?=base_url($p->bukti_file)?>" target="_blank">Lihat</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <?php if (empty($pembayaran)): ?>
                                    <tr><td colspan="5" class="text-muted">Belum ada pembayaran</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <?=form_close()?>
        </div>
    </section>
</div>