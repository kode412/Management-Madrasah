<?php
/**
 * Modal for adding/editing bank soal
 */
$kelasSelected = json_encode(unserialize($bank->bank_kelas ?? ''));
?>

<div class="modal fade" id="modalTambahBankSoal" tabindex="-1" role="dialog" aria-labelledby="modalTambahBankSoalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTambahBankSoalLabel"><?= $judul ?></h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <?= form_open('create', array('id' => 'create')) ?>
            <div class="modal-body">
                <div class="container-fluid">
                    <div class="row">
                        <?php echo form_hidden('id_bank', $bank->id_bank) ?>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="">Kode Bank Soal</label>
                                <input type="text" class="form-control form-control-sm" name="kode" maxlength="20"
                                       placeholder="Masukan Kode Bank Soal" value="<?= $bank->bank_kode ?>" required>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Mata Pelajaran</label>
                                <?php echo form_dropdown('mapel', $mapel, $bank->bank_mapel_id, 'id="select-mapel" class="select2 form-control form-control-sm" required'); ?>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label>Guru Pengampu</label>
                                <?php echo form_dropdown('guru', $gurus, $bank->bank_guru_id, 'id="select-guru" class="select2 form-control form-control-sm" required'); ?>
                            </div>
                        </div>
                        <div class="col-md-1 col-3">
                            <div class="form-group">
                                <label>Level</label><br>
                                <?php
                                if ($setting->jenjang == "1") {
                                    for ($i = 1; $i < 7; $i++) {
                                        $arrLevel[$i] = $i;
                                    }
                                } else if ($setting->jenjang == "2") {
                                    for ($j = 7; $j < 10; $j++) {
                                        $arrLevel[$j] = $j;
                                    }
                                } else {
                                    for ($k = 10; $k < 13; $k++) {
                                        $arrLevel[$k] = $k;
                                    }
                                }

                                echo form_dropdown('level', $arrLevel, $bank->bank_level, 'id="select-level" class="form-control form-control-sm" data-placeholder="Pilih Level Kelas" required'); ?>
                            </div>
                        </div>
                        <div class="col-md-3 col-9">
                            <div class="form-group">
                                <label>Pilih Kelas</label><br>
                                <select name="kelas[]" id="select-kelas"
                                        class="select2 form-control form-control-sm" multiple="multiple"
                                        required=""></select>
                            </div>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-12 col-md-7">
                            <div class="card alert-default-primary">
                                <div class="card-body p-2">
                                    <span><b>Soal Pilihan Ganda</b></span>
                                    <div class="row">
                                        <div class="col-4">
                                            <div class="form-group">
                                                <label>Jml. Soal</label>
                                                <input id="jml-pg" type='number' name='tampil_pg'
                                                       class='form-control form-control-sm'
                                                       value="<?= $bank->tampil_pg ?>" required/>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="form-group">
                                                <label>Bobot %</label>
                                                <input id="bobot-pg" type='number' name='bobot_pg'
                                                       class='form-control form-control-sm'
                                                       value="<?= $bank->bobot_pg ?>"
                                                       required/>
                                            </div>
                                        </div>
                                        <div class="col-5">
                                            <div class="form-group">
                                                <label>Opsi Jawaban</label>
                                                <?php
                                                $opsis [''] = 'Pilih Jml Opsi :';
                                                $opsis ['3'] = '3 (A, B, C)';
                                                $opsis ['4'] = '4 (A, B, C, D)';
                                                $opsis ['5'] = '5 (A, B, C, D, E)';

                                                echo form_dropdown('opsi', $opsis, $bank->opsi, 'class="form-control form-control-sm" required'); ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-4">
                            <div class="card alert-default-secondary">
                                <div class="card-body p-2">
                                    <span><b>Soal Uraian/Essai</b></span>
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label>Jml. Soal</label>
                                                <input id="jml-essai" type='number' name='tampil_esai'
                                                       class='form-control form-control-sm'
                                                       value="<?= $bank->tampil_esai ?>" required/>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label>Bobot %</label>
                                                <input id="bobot-essai" type='number' name='bobot_esai'
                                                       class='form-control form-control-sm'
                                                       value="<?= $bank->bobot_esai ?>" required/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Commented out as in original file -->
                        <!-- <div class="col-12 col-md-5">
                            <div class="card alert-default-warning">
                                <div class="card-body p-2">
                                    <span><b>Soal Ganda Kompleks</b></span>
                                    <div class="row">
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label>Jml. Soal</label>
                                                <input id="jml-pg2" type='number' name='tampil_kompleks'
                                                       class='form-control form-control-sm'
                                                       value="<?= $bank->tampil_kompleks ?>" required/>
                                            </div>
                                        </div>
                                        <div class="col-6">
                                            <div class="form-group">
                                                <label>Bobot %</label>
                                                <input id="bobot-pg2" type='number' name='bobot_kompleks'
                                                       class='form-control form-control-sm'
                                                       value="<?= $bank->bobot_kompleks ?>"
                                                       required/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div> -->
                    </div>
                    <div class="row mt-3">
                        <div class="col-md-4 col-6">
                            <div class="card">
                                <div class="card-body">
                                    <table class="w-100">
                                        <tr class="text-center">
                                            <th>Total Soal</th>
                                            <th>Total Bobot</th>
                                        </tr>
                                        <tr class="text-center text-bold text-lg">
                                            <td id="total-soal">0</td>
                                            <td id="total-bobot">0</td>
                                        </tr>
                                    </table>
                                    <small></small>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 col-6">
                            <div class="form-group">
                                <label>Mapel Agama</label>
                                <?php
                                echo form_dropdown('soal_agama', $mapel_agama, $bank->soal_agama, 'class="form-control form-control-sm" required'); ?>
                            </div>
                        </div>
                        <div class="col-md-4 col-6">
                            <div class="form-group">
                                <label>Status Bank Soal</label>
                                <?php
                                $aktifs [''] = 'Pilih Status :';
                                $aktifs ['1'] = 'Aktif';
                                $aktifs ['0'] = 'Non Aktif';

                                echo form_dropdown('status', $aktifs, $bank->status, 'class="form-control form-control-sm" required'); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<script>
    var isAdmin = '<?= $this->ion_auth->is_admin() ?>';
    let kelasSelect = JSON.parse('<?= $kelasSelected ?>');
    var idGuru = '<?=$id_guru?>';
    var idMapel = '<?=$bank->bank_mapel_id?>';

$(document).ready(function () {
        ajaxcsrf();
        var selLevel = $('#select-level');
        var selKelas = $('#select-kelas');
        var selMapel = $('#select-mapel');
        var selGuru = $('#select-guru');

        // Initialize Select2 with search functionality
        selMapel.select2({
            dropdownParent: $('#modalTambahBankSoal'),
            width: '100%',
            placeholder: "Pilih Mata Pelajaran",
            allowClear: true
        });

        selGuru.select2({
            dropdownParent: $('#modalTambahBankSoal'),
            width: '100%',
            placeholder: "Pilih Guru Pengampu",
            allowClear: true
        });

        selKelas.select2({
            dropdownParent: $('#modalTambahBankSoal'),
            width: '100%',
            placeholder: "Pilih Kelas",
            allowClear: true
        });

        // Initialize kelas selection array
        var as = [];
        if (Array.isArray(kelasSelect)) {
            for (let i = 0; i < kelasSelect.length; i++) {
                if (typeof kelasSelect[i] === 'object' && kelasSelect[i] !== null && kelasSelect[i].kelas_id !== undefined) {
                    as.push(kelasSelect[i].kelas_id);
                } else {
                    as.push(kelasSelect[i]);
                }
            }
        }

        // Load initial guru based on selected mapel
        getGuruMapel(selMapel.val());
        
        // Load initial kelas based on selected level and mapel
        getKelasLevel(selLevel.val(), selMapel.val());

        // When mapel changes, update guru
        selMapel.on('change', function () {
            getGuruMapel($(this).val());
        });

        // When level changes, update kelas
        selLevel.on('change', function () {
            getKelasLevel($(this).val(), selMapel.val());
        });

        // When guru changes, update kelas
        selGuru.on('change', function () {
            idGuru = $(this).val();
            getKelasLevel(selLevel.val(), selMapel.val());
        });

        // Function to get guru based on mapel
        function getGuruMapel(mapel) {
            if (isAdmin && mapel) {
                $.ajax({
                    url: base_url + "cbtbanksoal/getgurumapel?id_mapel=" + mapel,
                    type: "GET",
                    success: function (data) {
                        console.log('guru', data);
                        var opts = '<option value=""></option>'; // Empty option for clear
                        $.each(data, function (k, v) {
                            var selected = (idGuru == k) ? 'selected' : '';
                            opts += '<option value="' + k + '" ' + selected + '>' + v + '</option>';
                        });
                        selGuru.html(opts).trigger('change');
                        
                        // If there's only one guru, select it automatically
                        if (Object.keys(data).length === 1) {
                            selGuru.val(Object.keys(data)[0]).trigger('change');
                            idGuru = Object.keys(data)[0];
                        }
                    },
                    error: function (xhr) {
                        console.log("error", xhr.responseText);
                    }
                });
            }
        }

        // Function to get kelas based on level and mapel
        function getKelasLevel(level, mapel) {
            if (level && mapel && idGuru) {
                $.ajax({
                    url: base_url + "cbtbanksoal/getkelaslevel?level=" + level + "&id_guru=" + idGuru + '&mapel=' + mapel,
                    type: "GET",
                    success: function (data) {
                        console.log('kelas', data);
                        selKelas.empty().trigger('change');
                        
                        $.each(data.kelas, function (i, item) {
                            var selected = $.inArray(item.id_kelas, as) !== -1;
                            var option = new Option(item.kode_kelas, item.id_kelas, false, selected);
                            selKelas.append(option);
                        });
                        
                        selKelas.trigger('change');
                    },
                    error: function (xhr) {
                        console.log("error", xhr.responseText);
                    }
                });
            }
        }

        selGuru.on('change', function () {
            idGuru = $(this).val();
            console.log('id_guru_change', idGuru);
            getKelasLevel(selLevel.val(), selMapel.val());
        });

        selLevel.on('change', function () {
            getKelasLevel($(this).val(), selMapel.val());
        });

        selMapel.on('change', function () {
            getGuruMapel($(this).val());
        });

        var valBobotPg = $('#bobot-pg');
        var valBobotPg2 = $('#bobot-pg2');
        var valBobotJodohkan = $('#bobot-jodohkan');
        var valBobotIsian = $('#bobot-isian');
        var valBobotEssai = $('#bobot-essai');
        var totalBobot = $('#total-bobot');
        onChangeValueBobot();

        var valSoalPg = $('#jml-pg');
        var valSoalPg2 = $('#jml-pg2');
        var valSoalJodohkan = $('#jml-jodohkan');
        var valSoalIsian = $('#jml-isian');
        var valSoalEssai = $('#jml-essai');
        var totalSoal = $('#total-soal');
        onChangeValueJumlah();

        function onChangeValueBobot() {
            const bobotpg = valBobotPg.val() === "" ? 0 : parseInt(valBobotPg.val());
            const bobotpp2 = valBobotPg2.val() === "" ? 0 : parseInt(valBobotPg2.val());
            const bobotjodohkan = valBobotJodohkan.val() === "" ? 0 : parseInt(valBobotJodohkan.val());
            const bobotisian = valBobotIsian.val() === "" ? 0 : parseInt(valBobotIsian.val());
            const bobotessai = valBobotEssai.val() === "" ? 0 : parseInt(valBobotEssai.val());

            totalBobot.text((bobotpg + 0 + 0 + 0 + bobotessai) + '');
        }

        function onChangeValueJumlah() {
            const jmlpg = valSoalPg.val() === "" ? 0 : parseInt(valSoalPg.val());
            const jmlpp2 = valSoalPg2.val() === "" ? 0 : parseInt(valSoalPg2.val());
            const jmljodohkan = valSoalJodohkan.val() === "" ? 0 : parseInt(valSoalJodohkan.val());
            const jmlisian = valSoalIsian.val() === "" ? 0 : parseInt(valSoalIsian.val());
            const jmlessai = valSoalEssai.val() === "" ? 0 : parseInt(valSoalEssai.val());

            totalSoal.text((jmlpg + 0 + 0 + 0 + jmlessai) + '');
        }

        valBobotPg.on('change keyup', function () {
            onChangeValueBobot();
        });
        valBobotPg2.on('change keyup', function () {
            onChangeValueBobot();
        });
        valBobotJodohkan.on('change keyup', function () {
            onChangeValueBobot();
        });
        valBobotIsian.on('change keyup', function () {
            onChangeValueBobot();
        });
        valBobotEssai.on('change keyup', function () {
            onChangeValueBobot();
        });

        valSoalPg.on('change keyup', function () {
            onChangeValueJumlah();
        });
        valSoalPg2.on('change keyup', function () {
            onChangeValueJumlah();
        });
        valSoalJodohkan.on('change keyup', function () {
            onChangeValueJumlah();
        });
        valSoalIsian.on('change keyup', function () {
            onChangeValueJumlah();
        });
        valSoalEssai.on('change keyup', function () {
            onChangeValueJumlah();
        });
    });
</script>