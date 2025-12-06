<?php
defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="content-wrapper bg-white pt-4">
    <section class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1>Tarif SPP per Tingkat</h1>
                </div>
            </div>
        </div>
    </section>

    <section class="content">
        <div class="container-fluid">
            <?php if ($this->session->flashdata('msg')): ?>
            <div class="alert alert-success"><?=html_escape($this->session->flashdata('msg'))?></div>
            <?php endif; ?>

            <div class="card card-default my-shadow mb-4">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="card-title">Pengaturan Tarif SPP</div>
                    <div class="card-tools">
                        <button type="button" data-toggle="modal" data-target="#infoTarifModal"
                                class="btn btn-sm bg-gradient-info">
                            <i class="fas fa-info-circle"></i>
                            <span class="d-none d-sm-inline-block ml-1">Info</span>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <?=form_open('spp/tarif_tingkat')?>
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label>Tahun Ajaran</label>
                            <input type="text" name="tahun_ajaran" class="form-control" value="<?=html_escape($tahun_ajaran)?>" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-8 table-responsive">
                            <label>Tarif per Tingkat</label>
                            <table class="table table-bordered table-striped align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width:220px">Tingkat</th>
                                        <th>Nominal (Rp)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php $i=0; foreach ($tingkat_opts as $tid => $label): ?>
                                    <tr>
                                        <td>
                                            <input type="hidden" name="tingkat_id[<?=$i?>]" value="<?=$tid?>">
                                            <?=html_escape($label)?>
                                        </td>
                                        <td>
                                            <input type="number" name="nominal[<?=$i?>]" class="form-control" min="0"
                                                value="<?=isset($tarif_exist[$tid]) ? (int)$tarif_exist[$tid] : ''?>" placeholder="Nominal SPP">
                                        </td>
                                    </tr>
                                <?php $i++; endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="mt-3">
                        <button class="btn btn-primary">Simpan Tarif</button>
                        <a href="<?=site_url('spp')?>" class="btn btn-light">Kembali</a>
                    </div>
                    <?=form_close()?>
                </div>
            </div>
        </div>
    </section>
</div>

<div class="modal fade" id="infoTarifModal" tabindex="-1" role="dialog" aria-labelledby="infoTarifLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="infoTarifLabel">Info Tarif SPP</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <p>Silakan isi nominal SPP untuk setiap tingkat sesuai tahun ajaran yang berlaku.</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>