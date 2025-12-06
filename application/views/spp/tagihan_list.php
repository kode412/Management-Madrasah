<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="content-wrapper bg-white pt-4">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Daftar Tagihan SPP</h1>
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
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Daftar Tagihan SPP</h3>
                    <div class="btn-group">
                        
                        <!-- <a href="<?=site_url('spp/tagihan_baru')?>" class="btn btn-primary btn-sm">+ Tambah</a>
                        <a href="<?=site_url('spp/generate')?>" class="btn btn-outline-primary btn-sm">Generate Bulanan</a>
                        <a href="<?=site_url('spp/tarif_tingkat')?>" class="btn btn-outline-secondary btn-sm">Tarif Tingkat</a>
                        <a href="<?=site_url('spp/laporan')?>" class="btn btn-outline-secondary btn-sm">Laporan</a> -->
                    </div>

                </div>
                <div class="card-body">

                    <form class="row g-2 mb-3" method="get" action="<?=site_url('spp')?>">
                        <div class="col-md-2">
                            <select name="status" class="form-control">
                                <option value="">Status</option>
                                <?php $st = $filter['status'] ?? ''; ?>
                                <?php foreach (['PENDING','PARTIAL','PAID','CANCELLED'] as $s): ?>
                                    <option value="<?=$s?>" <?=$st===$s?'selected':''?>><?=$s?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <select name="bulan" class="form-control">
                                <option value="">Bulan</option>
                                <?php $bl = (int)($filter['bulan'] ?? 0); for ($i=1;$i<=12;$i++): ?>
                                <option value="<?=$i?>" <?=$bl===$i?'selected':''?>><?=bulan_label($i)?></option>
                                <?php endfor; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="number" name="tahun" class="form-control" placeholder="Tahun" value="<?=html_escape($filter['tahun'] ?? '')?>">
                        </div>
                        <div class="col-md-2">
                            <select name="tingkat_id" class="form-control">
                                <option value="">Tingkat</option>
                                <?php $tg = $filter['tingkat_id'] ?? ''; foreach ($tingkat_options as $tid=>$label): ?>
                                    <option value="<?=$tid?>" <?=$tg==$tid?'selected':''?>><?=html_escape($label)?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <input type="text" name="q" class="form-control" placeholder="Cari (kode/siswa)" value="<?=html_escape($filter['q'] ?? '')?>">
                        </div>
                        <div class="col-md-2 d-flex gap-2">
                            <select name="limit" class="form-control">
                                <?php foreach ([10,20,30,50,100] as $pp): ?>
                                    <option value="<?=$pp?>" <?=$per_page==$pp?'selected':''?>><?=$pp?>/hal</option>
                                <?php endforeach; ?>
                            </select>
                            <button class="btn btn-secondary">Filter</button>
                        </div>
                    </form>
                    <form id="formBulkAction" method="post" action="<?=site_url('spp/bulk_action')?>">
                        <input type="hidden" name="<?=$this->security->get_csrf_token_name()?>" value="<?=$this->security->get_csrf_hash()?>">
                        <button type="submit" name="action" value="delete" class="btn btn-danger btn-sm" onclick="return confirm('Hapus tagihan terpilih?')">Hapus Terpilih</button>
                        <button type="submit" name="action" value="lunas" class="btn btn-success btn-sm" onclick="return confirm('Bayar lunas tagihan terpilih?')">Bayar Lunas Terpilih</button>
                        <button type="submit" name="action" value="kwitansi" class="btn btn-info btn-sm">Cetak Kwitansi Terpilih</button>

                    </form>
                    <div class="table-responsive">
                        <table class="table table-striped table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                   <th><input type="checkbox" id="checkAll"></th>
                                    <th>Kode</th>
                                    <th>Siswa</th>
                                    <th>Periode</th>
                                    <th>Total</th>
                                    <th>Status</th>
                                    <th style="width:210px">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rows as $r): ?>
                                <tr>
                                    <td><input type="checkbox" class="checkTagihan" value="<?=$r->id?>"></td>
                                    <td><?=html_escape($r->kode_tagihan)?></td>
                                    <td><?=html_escape($r->nama_siswa)?> (<?=html_escape($r->nis)?>) - <?=html_escape($r->nama_kelas)?></td>   
                                    <td><?=bulan_label($r->bulan)?> <?=$r->tahun?></td>
                                    <td><?=rupiah($r->total)?></td>
                                    <td>
                                        <span class="badge <?= $r->status=='PAID'?'bg-success':($r->status=='PARTIAL'?'bg-warning':($r->status=='CANCELLED'?'bg-danger':'bg-secondary')) ?>">
                                            <?=$r->status?>
                                        </span>
                                    </td>
                                    <td class="d-flex gap-1">
                                        <a class="btn btn-sm btn-outline-info" href="<?=site_url('spp/invoice/'.$r->id)?>" target="_blank">Kwitansi</a>
                                        <?php if ($r->status!=='PAID' && $r->status!=='CANCELLED'): ?>
                                            <!-- <a class="btn btn-sm btn-primary" href="<?=site_url('spp/bayar/'.$r->id)?>">Bayar</a> -->
                                                   <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#modalBayar" 
                                                      data-id="<?=$r->id?>" data-nama="<?=html_escape(trim(($r->first_name ?? '').' '.($r->last_name ?? '')))?>"
                                                      data-kode="<?=html_escape($r->kode_tagihan)?>" data-total="<?=rupiah($r->total)?>">
                                                      Bayar
                                                  </button>
                                            <a class="btn btn-sm btn-outline-danger" href="<?=site_url('spp/cancel/'.$r->id)?>" onclick="return confirm('Batalkan tagihan ini?')">Batal</a>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; if (empty($rows)): ?>
                                    <tr><td colspan="7" class="text-center text-muted">Belum ada data</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <div class="small text-muted">Total: <?=number_format($this->pagination->total_rows ?? 0)?> data</div>
                        <?=$pagination ?? ''?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Modal Bayar -->
<div class="modal fade" id="modalBayar" tabindex="-1" role="dialog" aria-labelledby="modalBayarLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="formBayar" method="post" action="<?=site_url('spp/bayar_ajax')?>">
      <input type="hidden" name="<?=$this->security->get_csrf_token_name()?>" value="<?=$this->security->get_csrf_hash()?>">  
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="modalBayarLabel">Pembayaran Tagihan</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <input type="hidden" name="tagihan_id" id="bayar_tagihan_id">
          <div class="mb-2"><b>Kode Tagihan:</b> <span id="bayar_kode"></span></div>
          <div class="mb-2"><b>Nama Siswa:</b> <span id="bayar_nama"></span></div>
          <div class="mb-2"><b>Total:</b> <span id="bayar_total"></span></div>
          <div class="form-group">
            <label>Metode</label>
            <select name="metode" class="form-control">
              <option value="TUNAI">TUNAI</option>
              <option value="TRANSFER">TRANSFER</option>
            </select>
          </div>
          <div class="form-group">
            <label>Jumlah Bayar (Rp)</label>
            <input type="number" name="jumlah_bayar" class="form-control" min="1" required>
          </div>
          <div class="form-group">
            <label>Catatan</label>
            <input type="text" name="catatan" class="form-control" placeholder="No. referensi, dsb. (opsional)">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Simpan Pembayaran</button>
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
  $('#checkAll').on('change', function() {
    $('.checkTagihan').prop('checked', $(this).prop('checked'));
});
</script>

<script>
$('#modalBayar').on('show.bs.modal', function (event) {
    var button = $(event.relatedTarget);
    $('#bayar_tagihan_id').val(button.data('id'));
    $('#bayar_kode').text(button.data('kode'));
    $('#bayar_nama').text(button.data('nama'));
    $('#bayar_total').text(button.data('total'));
});
</script>

<script>
$('#formBulkAction').on('submit', function(e){
    // Ambil semua checkbox yang dicentang
    var checked = $('.checkTagihan:checked');
    if (checked.length === 0) {
        alert('Pilih tagihan terlebih dahulu!');
        e.preventDefault();
        return false;
    }
    // Tambahkan input hidden ke form
    checked.each(function(){
        $('<input>').attr({
            type: 'hidden',
            name: 'tagihan_id[]',
            value: $(this).val()
        }).appendTo('#formBulkAction');
    });
});
</script>