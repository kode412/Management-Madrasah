<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="content-wrapper bg-white pt-4">
    <section class="content-header">
        <div class="container-fluid">
            <h3>Laporan Pembayaran SPP</h3>
        </div>
    </section>
    <section class="content">
        <div class="container-fluid">
            <!-- RINGKASAN DASHBOARD -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="small-box bg-info">
                        <div class="inner">
                            <h3><?= rupiah($ringkasan->pemasukan) ?></h3>
                            <p>Total Pemasukan</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3><?= rupiah($ringkasan->tunggakan) ?></h3>
                            <p>Tunggakan Belum Dibayar</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3><?= rupiah($ringkasan->total_tagihan) ?></h3>
                            <p>Total Tagihan</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="small-box bg-secondary">
                        <div class="inner">
                            <h3><?= $ringkasan->total_siswa ?></h3>
                            <p>Siswa Tertagih</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-users"></i>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FORM FILTER -->
            <form class="row g-2 mb-3" method="get" action="<?=site_url('spp/laporan')?>">
                <div class="col-md-2"><label>Bulan</label>
                    <select name="bulan" class="form-control">
                        <option value="">Semua</option>
                        <?php for ($i=1;$i<=12;$i++): ?>
                            <option value="<?=$i?>" <?=$bulan==$i?'selected':''?>><?=bulan_label($i)?></option>
                        <?php endfor; ?>
                    </select>
                </div>
                <div class="col-md-2"><label>Tahun</label>
                    <input type="number" name="tahun" class="form-control" value="<?=html_escape($tahun ?? date('Y'))?>">
                </div>
                <div class="col-md-2"><label>Metode</label>
                    <select name="metode" class="form-control">
                        <option value="">Semua</option>
                        <option value="TUNAI" <?=$metode==='TUNAI'?'selected':''?>>TUNAI</option>
                        <option value="TRANSFER" <?=$metode==='TRANSFER'?'selected':''?>>TRANSFER</option>
                    </select>
                </div>
                <div class="col-md-2"><label>Tingkat</label>
                    <select name="tingkat_id" class="form-control">
                        <option value="">Semua</option>
                        <?php foreach ($tingkat_options as $tid=>$label): ?>
                            <option value="<?=$tid?>" <?=$tingkat_id==$tid?'selected':''?>><?=html_escape($label)?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-2"><label>&nbsp;</label>
                    <div class="d-flex gap-2">
                        <select name="limit" class="form-control">
                            <?php foreach ([10,20,30,50,100] as $pp): ?>
                                <option value="<?=$pp?>" <?=$per_page==$pp?'selected':''?>><?=$pp?>/hal</option>
                            <?php endforeach; ?>
                        </select>
                        <button class="btn btn-secondary">Terapkan</button>
                    </div>
                </div>
            </form>

            <!-- TABEL LAPORAN -->
            <div class="card card-default my-shadow mb-4">
                <div class="card-header">
                    <div class="card-title">Tabel Laporan Pembayaran SPP</div>
                </div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Tanggal Bayar</th>
                                <th>Kode Tagihan</th>
                                <th>Nama Siswa (NIS)</th>
                                <th>Kelas</th>
                                <th>Bulan</th>
                                <th>Tahun</th>
                                <th>Metode</th>
                                <th>Jumlah Bayar</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($rows)): ?>
                                <tr><td colspan="9" class="text-center">Data tidak ditemukan.</td></tr>
                            <?php else: $no = $offset+1; foreach ($rows as $r): ?>
                                <tr>
                                    <td><?=$no++?></td>
                                    <td><?=date('d-m-Y H:i', strtotime($r->waktu_bayar))?></td>
                                    <td><?=html_escape($r->kode_tagihan)?></td>
                                    <td><?=html_escape($r->nama_siswa)?> (<?=html_escape($r->nis)?>)</td>
                                    <td><?=html_escape($r->nama_kelas)?></td>
                                    <td><?=bulan_label($r->bulan)?></td>
                                    <td><?=html_escape($r->tahun)?></td>
                                    <td><?=html_escape($r->metode)?></td>
                                    <td><?=rupiah($r->jumlah_bayar)?></td>
                                </tr>
                            <?php endforeach; endif; ?>
                        </tbody>
                    </table>
                    <div class="mt-2">
                        <?=$pagination?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>