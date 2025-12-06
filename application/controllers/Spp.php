<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Spp extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library(['ion_auth','form_validation','datatables','session','pagination']); // +pagination
        $this->load->helper(['url','form','currency']);
        $this->form_validation->set_error_delimiters('', '');
        $this->load->model('Spp_model','spp');
        $this->load->model("Master_model", "master");
        $this->load->model("Dashboard_model", "dashboard");
        $this->load->model("Log_model", "logging");

        if (!$this->ion_auth->logged_in()) redirect('auth/login');
        
    }


    private function require_role()
    {
        if (!$this->ion_auth->in_group(['admin','bendahara'])) show_error('Forbidden', 403);
    }

    /* ========== DAFTAR TAGIHAN ========== */

    public function index()
    {
        $user = $this->ion_auth->user()->row();

        $this->require_role();
        $filter = [
            'status'     => $this->input->get('status'),
            'bulan'      => $this->input->get('bulan'),
            'tahun'      => $this->input->get('tahun'),
            'tingkat_id' => $this->input->get('tingkat_id'),
            'q'          => $this->input->get('q'),
        ];
        $per_page = (int)($this->input->get('limit') ?? 21);
        $raw_page = $this->input->get('page');
        $page = (is_numeric($raw_page) && $raw_page > 0) ? (int)$raw_page : 1;
        $offset = ($page - 1) * $per_page;
        $total = $this->spp->count_tagihan($filter);
        $rows  = $this->spp->list_tagihan_paginated($filter, $per_page, $offset);

        // pagination config
        $config = [
            'base_url'            => site_url('spp?'.http_build_query(array_merge($filter,['limit'=>$per_page]))),
            'total_rows'          => $total,
            'per_page'            => $per_page,
            'page_query_string'   => TRUE,
            'query_string_segment'=> 'page',
            'use_page_numbers'    => TRUE,
            'full_tag_open'       => '<nav><ul class="pagination pagination-sm mb-0">',
            'full_tag_close'      => '</ul></nav>',
            'num_tag_open'        => '<li class="page-item"><a class="page-link" href="#">',
            'num_tag_close'       => '</a></li>',
            'cur_tag_open'        => '<li class="page-item active"><a class="page-link" href="#">',
            'cur_tag_close'       => '</a></li>',
            'prev_tag_open'       => '<li class="page-item"><a class="page-link" href="#">',
            'prev_tag_close'      => '</a></li>',
            'next_tag_open'       => '<li class="page-item"><a class="page-link" href="#">',
            'next_tag_close'      => '</a></li>',
        ];
        $this->pagination->initialize($config);
        $data2 = [
            "user" => $user,
            "judul" => "Tahun Pelajaran dan Semester",
            "subjudul" => "Atur Tahun Pelajaran dan Semester",
            "profile" => $this->dashboard->getProfileAdmin($user->id),
            "setting" => $this->dashboard->getSetting()
        ];
        
        $data = [
            'filter'          => $filter,
            'rows'            => $rows,
            'pagination'      => $this->pagination->create_links(),
            'tingkat_options' => $this->spp->list_tingkat_options(),
            'per_page'        => $per_page
        ];
        $this->load->view("_templates/dashboard/_header", $data2);
        $this->load->view('spp/tagihan_list', $data);
        $this->load->view("_templates/dashboard/_footer");
    }

    public function tarif_tingkat()
    {
        $user = $this->ion_auth->user()->row();

        $this->require_role();

        if ($this->input->method()==='post') {
            $tahun_ajaran = $this->input->post('tahun_ajaran');
            $tingkat_ids  = $this->input->post('tingkat_id') ?: [];
            $nominals     = $this->input->post('nominal') ?: [];
            foreach ($tingkat_ids as $idx => $tid) {
                $nom = (int)($nominals[$idx] ?? 0);
                if ($nom > 0) {
                    $this->spp->upsert_tarif_tingkat($tahun_ajaran, (int)$tid, $nom, $this->ion_auth->user()->row()->id);
                }
            }
            $this->session->set_flashdata('msg','Tarif per tingkat disimpan.');
            return redirect('spp/tarif_tingkat?tahun_ajaran='.urlencode($tahun_ajaran));
        }

        $tahun_ajaran = $this->input->get('tahun_ajaran') ?: (date('Y').'/'.(date('Y')+1));
        $tingkat_opts = $this->spp->list_tingkat_options();

        // Ambil tarif yang sudah ada
        $tarif = [];
        $rows  = $this->db->get_where('spp_tarif', ['tahun_ajaran'=>$tahun_ajaran, 'is_active'=>1, 'tingkat_id !='=>null])->result();
        foreach ($rows as $r) $tarif[(int)$r->tingkat_id] = (int)$r->nominal;

        
        $data = [
            'tahun_ajaran'  => $tahun_ajaran,
            'tingkat_opts'  => $tingkat_opts,
            'tarif_exist'   => $tarif
        ];
        $data2 = [
            "user" => $user,
            "judul" => "Tahun Pelajaran dan Semester",
            "subjudul" => "Atur Tahun Pelajaran dan Semester",
            "profile" => $this->dashboard->getProfileAdmin($user->id),
            "setting" => $this->dashboard->getSetting()
        ];
        $this->load->view("_templates/dashboard/_header", $data2);
        $this->load->view('spp/tarif_tingkat', $data);
        $this->load->view("_templates/dashboard/_footer");
    }


    public function tagihan_tingkat()
    {
        $user = $this->ion_auth->user()->row();
        $this->require_role();

        if ($this->input->method() === 'post') {
            $kelas_id   = $this->input->post('kelas_id') ? (int)$this->input->post('kelas_id') : null;
            $bulan      = (int)$this->input->post('bulan');
            $tahun      = (int)$this->input->post('tahun');
            $nominal    = (int)$this->input->post('nominal');
            $count = 0;
            $siswa_list = $this->spp->get_siswa_kelas($kelas_id,null,null); // Sudah filter kelas aktif TP
            foreach ($siswa_list as $s) {
                $res = $this->spp->create_tagihan($s->id_siswa, $bulan, $tahun, $nominal, null);
                if ($res['ok']) $count++;
            }
            $this->session->set_flashdata('msg', "Tagihan berhasil dibuat untuk $count siswa.");
            return redirect('spp');
        }

        $data['kelas_options']   = $this->spp->list_kelas_options_tp_aktif();
        $data2 = [
            "user" => $user,
            "judul" => "Tagihan SPP",
            "subjudul" => "Tambah Tagihan Per Tingkat/Kelas",
            "profile" => $this->dashboard->getProfileAdmin($user->id),
            "setting" => $this->dashboard->getSetting()
        ];
        $this->load->view("_templates/dashboard/_header", $data2);
        $this->load->view('spp/tagihan_tingkat_form', $data);
        $this->load->view("_templates/dashboard/_footer");
    }

    public function create_tagihan($siswa_id, $bulan, $tahun, $nominal=null, $tingkat_id=null)
    {
        $exists = $this->db->get_where('spp_tagihan', [
            'siswa_id'=>$siswa_id, 'bulan'=>$bulan, 'tahun'=>$tahun
        ])->num_rows() > 0;           
        if ($exists) return ['ok'=>false, 'msg'=>'Tagihan untuk periode ini sudah ada'];

        // Ambil data siswa dari master_siswa
        $siswa = $this->db->get_where('master_siswa',['id_siswa'=>$siswa_id])->row();
        if (!$siswa) return ['ok'=>false, 'msg'=>'Siswa tidak ditemukan'];

        // Ambil tahun pelajaran aktif
        $tp = $this->db->select('id_tp')->from('master_tp')->where('active', 1)->get()->row();
        $id_tp = $tp ? $tp->id_tp : null;

        // Ambil tingkat dari kelas aktif TP
        $kelas = $this->db->select('mk.level_id')
            ->from('kelas_siswa ks')
            ->join('master_kelas mk','mk.id_kelas=ks.id_kelas','left')
            ->where('ks.id_siswa', $siswa_id)
            ->where('mk.id_tp', $id_tp)
            ->get()->row();
        $tingkat_id = $kelas ? $kelas->level_id : $tingkat_id;

        $tahun_ajaran = sprintf('%04d/%04d',$tahun,$tahun+1);

        // Jika nominal tidak diisi -> ambil tarif (siswa -> tingkat)
        if ($nominal === null || (int)$nominal === 0) {
            $nominal = $this->get_tarif_nominal($tahun_ajaran, $siswa_id, $tingkat_id);
        }

        $kode  = sprintf('SPP/%s/%02d/%s/%04d', substr($tahun_ajaran,0,4), $bulan, $siswa->nis, random_int(1,9999));
        $total = (int)$nominal ; 

        $this->db->insert('spp_tagihan', [
            'kode_tagihan' => $kode,
            'siswa_id'     => (int)$siswa_id,
            'bulan'        => (int)$bulan,
            'tahun'        => (int)$tahun,
            'nominal'      => (int)$nominal,
            'total'        => (int)$total,
            'status'       => 'PENDING',
        ]);
        return ['ok'=>true, 'id'=>$this->db->insert_id(), 'kode'=>$kode];
    }



    public function tagihan_baru()
    {
        $user = $this->ion_auth->user()->row();
        $this->require_role();

        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('siswa_id','Siswa','required|integer');
            $this->form_validation->set_rules('bulan','Bulan','required|integer|greater_than_equal_to[1]|less_than_equal_to[12]');
            $this->form_validation->set_rules('tahun','Tahun','required|integer|greater_than_equal_to[2000]');
            $kelas_id = $this->input->post('kelas_id') ?: null;

            if ($this->form_validation->run()) {
                $res = $this->spp->create_tagihan(
                    (int)$this->input->post('siswa_id'),
                    (int)$this->input->post('bulan'),
                    (int)$this->input->post('tahun'),
                    $this->input->post('nominal') !== '' ? (int)$this->input->post('nominal') : null,
                    null
                );
                if ($res['ok']) {
                    $this->session->set_flashdata('msg','Tagihan berhasil dibuat.');
                    return redirect('spp');
                } else {
                    $this->session->set_flashdata('err',$res['msg']);
                }
            }
        }

        $data['kelas_options'] = $this->spp->list_kelas_options_tp_aktif();
        $data['siswa'] = [];
        $data['tingkat_options'] = $this->spp->list_tingkat_options();
        $data2 = [
            "user" => $user,
            "judul" => "Tagihan SPP",
            "subjudul" => "Tambah Tagihan Per Siswa",
            "profile" => $this->dashboard->getProfileAdmin($user->id),
            "setting" => $this->dashboard->getSetting()
        ];
        $this->load->view("_templates/dashboard/_header", $data2);
        $this->load->view('spp/tagihan_form', $data);
        $this->load->view("_templates/dashboard/_footer");
    }

    public function ajax_siswa_kelas()
    {
        $kelas_id = $this->input->get('kelas_id');
        $siswa = $this->spp->get_siswa_kelas($kelas_id);
        $out = [];
        foreach ($siswa as $s) {
            $out[] = [
                'id_siswa' => $s->id_siswa,
                'nama'     => $s->nama,
                'nis'      => $s->nis,
                'nama_kelas'=> $s->nama_kelas
            ];
        }
        echo json_encode($out);
    }

        public function laporan_export_pdf()
        {
            $this->require_role();
            $tingkat_id = $this->input->get('tingkat_id');
            $bulan      = $this->input->get('bulan');
            $tahun      = $this->input->get('tahun');

            require_once APPPATH.'../vendor/autoload.php';
            $rows = $this->spp->report_detail_paginated(null, null, null, $tingkat_id, 100000, 0);
            ob_start();
            ?>
            <html><body>
            <h3>Laporan Tagihan SPP</h3>
            <table border="1" cellpadding="6" cellspacing="0">
                <tr>
                    <th>Tanggal</th><th>Kode Tagihan</th><th>Siswa</th><th>Metode</th><th>Jumlah</th><th>Sisa Setelah</th>
                </tr>
                <?php foreach ($rows as $r): ?>
                <tr>
                    <td><?=$r->waktu_bayar?></td>
                    <td><?=$r->kode_tagihan?></td>
                    <td><?=html_escape(trim(($r->first_name ?? '').' '.($r->last_name ?? '')))?> (<?=$r->username?>)</td>
                    <td><?=$r->metode?></td>
                    <td><?=rupiah($r->jumlah_bayar)?></td>
                    <td><?=rupiah($r->sisa_setelah)?></td>
                </tr>
                <?php endforeach; ?>
            </table>
            </body></html>
            <?php
            $html = ob_get_clean();
            $dompdf = new \Dompdf\Dompdf();
            $dompdf->loadHtml($html);
            $dompdf->render();
            $dompdf->stream("laporan_spp.pdf", ['Attachment' => true]);
        }


    public function bayar_ajax()
    {
        $this->require_role();
        $tagihan_id = $this->input->post('tagihan_id');
        $jumlah     = $this->input->post('jumlah_bayar');
        $metode     = $this->input->post('metode');
        $catatan    = $this->input->post('catatan');
        $user_id    = $this->ion_auth->user()->row()->id;

        $res = $this->spp->bayar_offline($tagihan_id, $jumlah, $user_id, $metode, $catatan);
        if ($res['ok']) {
            $this->session->set_flashdata('msg', 'Pembayaran berhasil.');
        } else {
            $this->session->set_flashdata('err', $res['msg']);
        }
        redirect('spp');
    }
    /* ========== GENERATE BULANAN ========== */

    public function generate()
    {
        $user = $this->ion_auth->user()->row();

        $this->require_role();
        if ($this->input->method() === 'post') {
            $tahun_ajaran = $this->input->post('tahun_ajaran');
            $bulan        = (int)$this->input->post('bulan');
            $tahun        = (int)$this->input->post('tahun');
            $jatuh_tempo  = $this->input->post('jatuh_tempo');
            $tingkat_id   = $this->input->post('tingkat_id') !== '' ? (int)$this->input->post('tingkat_id') : null;

            $count = $this->spp->generate_tagihan_bulanan($tahun_ajaran, $bulan, $tahun, $jatuh_tempo, $this->ion_auth->user()->row()->id, $tingkat_id);
            $this->session->set_flashdata('msg', "Tagihan dibuat: $count siswa");
            return redirect('spp');
        }
        $data['tingkat_options'] = $this->spp->list_tingkat_options();
        $data2 = [
            "user" => $user,
            "judul" => "Tahun Pelajaran dan Semester",
            "subjudul" => "Atur Tahun Pelajaran dan Semester",
            "profile" => $this->dashboard->getProfileAdmin($user->id),
            "setting" => $this->dashboard->getSetting()
        ];
        $this->load->view("_templates/dashboard/_header", $data2);
        $this->load->view('spp/generate_form', $data);
        $this->load->view("_templates/dashboard/_footer");
    
    }

    /* ========== PEMBAYARAN OFFLINE ========== */

   public function bayar($tagihan_id)
    {
        $user = $this->ion_auth->user()->row();
        $this->require_role();
        $tagihan = $this->spp->get_tagihan($tagihan_id);
        if (!$tagihan) show_404();

        $err = null;
        if ($this->input->method() === 'post') {
            $jumlah = (int)$this->input->post('jumlah_bayar');
            $metode = $this->input->post('metode') ?: 'TUNAI';
            $catatan= $this->input->post('catatan');
            $bukti  = null;

            if (!empty($_FILES['bukti']['name'])) {
                $config = [
                    'upload_path'   => FCPATH.'uploads/bukti_spp',
                    'allowed_types' => 'jpg|jpeg|png|pdf',
                    'max_size'      => 2048,
                    'encrypt_name'  => TRUE,
                ];
                if (!is_dir($config['upload_path'])) @mkdir($config['upload_path'], 0755, true);
                $this->load->library('upload', $config);
                if ($this->upload->do_upload('bukti')) {
                    $ud = $this->upload->data();
                    $bukti = 'uploads/bukti_spp/'.$ud['file_name'];
                } else {
                    $err = strip_tags($this->upload->display_errors());
                }
            }

            if (!$err) {
                $res = $this->spp->bayar_offline(
                    $tagihan_id, $jumlah,
                    $this->ion_auth->user()->row()->id,
                    $metode, $catatan, $bukti
                );
                if ($res['ok']) {
                    $this->session->set_flashdata('msg','Pembayaran tercatat.');
                    return redirect('spp');
                } else {
                    $err = $res['msg'] ?? 'Gagal mencatat pembayaran';
                }
            }
            $this->session->set_flashdata('err',$err);
        }

        $data['tagihan']    = $tagihan;
        $data['pembayaran'] = $this->spp->list_pembayaran($tagihan_id);
                        $data2 = [
            "user" => $user,
            "judul" => "Tahun Pelajaran dan Semester",
            "subjudul" => "Atur Tahun Pelajaran dan Semester",
            "profile" => $this->dashboard->getProfileAdmin($user->id),
            "setting" => $this->dashboard->getSetting()
        ];
        $this->load->view("_templates/dashboard/_header", $data2);
        $this->load->view('spp/bayar_form', $data);
        $this->load->view("_templates/dashboard/_footer");
    }

    public function cancel($tagihan_id)
    {
        $this->require_role();
        if ($this->spp->cancel_tagihan($tagihan_id)) $this->session->set_flashdata('msg','Tagihan dibatalkan.');
        else $this->session->set_flashdata('err','Gagal membatalkan tagihan.');
        redirect('spp');
    }

    public function bulk_action()
    {
        $this->require_role();
        $action = $this->input->post('action');
        $ids = $this->input->post('tagihan_id');
        if (!is_array($ids) || empty($ids)) {
            $this->session->set_flashdata('err', 'Tidak ada tagihan dipilih.');
            return redirect('spp');
        }
        $count = 0;
        if ($action === 'delete') {
            foreach ($ids as $id) {
                if ($this->spp->delete_tagihan($id)) $count++;
            }
            $this->session->set_flashdata('msg', "Berhasil menghapus $count tagihan.");
            redirect('spp');
        } elseif ($action === 'lunas') {
            foreach ($ids as $id) {
                $this->spp->bayar_lunas_tagihan($id, $this->ion_auth->user()->row()->id);
                $count++;
            }
            $this->session->set_flashdata('msg', "Berhasil melunasi $count tagihan.");
            redirect('spp');
        } elseif ($action === 'kwitansi') {
            // Cetak kwitansi massal
            $this->cetak_kwitansi_bulk($ids);
            return; // stop eksekusi agar tidak redirect
        }
        redirect('spp');
    }

    public function cetak_kwitansi_bulk($ids)
    {
        // Pastikan hanya tagihan yang statusnya PAID
        $this->load->library('pdf'); // jika pakai dompdf
        $tagihan_list = $this->spp->get_tagihan_by_ids($ids, 'PAID');
        // Generate HTML kwitansi untuk semua tagihan
        ob_start();
        foreach ($tagihan_list as $t) {
            // Bisa gunakan view khusus kwitansi, atau HTML langsung
            echo $this->load->view('spp/kwitansi_pdf', ['tagihan'=>$t], true);
            echo '<div style="page-break-after:always"></div>';
        }
        $html = ob_get_clean();
        $this->pdf->loadHtml($html);
        $this->pdf->render();
        $this->pdf->stream("kwitansi_spp.pdf", ['Attachment'=>false]);
    }
        /* ========== LAPORAN ========== */
    public function laporan()
    {
        $user = $this->ion_auth->user()->row();
        $this->require_role();

        $bulan      = $this->input->get('bulan');
        $tahun      = $this->input->get('tahun');
        $metode     = $this->input->get('metode');
        $tingkat_id = $this->input->get('tingkat_id');

        $per_page = max(1, (int)($this->input->get('limit') ?: 10));
        $raw_page = $this->input->get('page');
        $page = (is_numeric($raw_page) && $raw_page > 0) ? (int)$raw_page : 1;
        $offset = ($page - 1) * $per_page;

        // Data untuk ringkasan dashboard
        $ringkasan = $this->spp->get_ringkasan_laporan($bulan, $tahun, $tingkat_id);

        $filter = [
            'bulan'      => $bulan,
            'tahun'      => $tahun,
            'metode'     => $metode,
            'tingkat_id' => $tingkat_id,
            'offset'     => $offset
        ];

        $total = $this->spp->count_laporan($filter);
        $rows  = $this->spp->list_laporan_paginated($filter, $per_page, $offset);

        $config = [
            'base_url'            => site_url('spp/laporan?'.http_build_query(array_merge($filter,['limit'=>$per_page]))),
            'total_rows'          => $total,
            'per_page'            => $per_page,
            'page_query_string'   => TRUE,
            'query_string_segment'=> 'page',
            'use_page_numbers'    => TRUE,
            'full_tag_open'       => '<nav><ul class="pagination pagination-sm mb-0">',
            'full_tag_close'      => '</ul></nav>',
            'num_tag_open'        => '<li class="page-item"><a class="page-link" href="#">',
            'num_tag_close'       => '</a></li>',
            'cur_tag_open'        => '<li class="page-item active"><a class="page-link" href="#">',
            'cur_tag_close'       => '</a></li>',
            'prev_tag_open'       => '<li class="page-item"><a class="page-link" href="#">',
            'prev_tag_close'      => '</a></li>',
            'next_tag_open'       => '<li class="page-item"><a class="page-link" href="#">',
            'next_tag_close'      => '</a></li>',
        ];
        $this->pagination->initialize($config);

        $data = [
            'bulan'           => $bulan,
            'tahun'           => $tahun,
            'metode'          => $metode,
            'tingkat_id'      => $tingkat_id,
            'rows'            => $rows,
            'pagination'      => $this->pagination->create_links(),
            'tingkat_options' => $this->spp->list_tingkat_options(),
            'per_page'        => $per_page,
            'offset'          => $offset,
            'ringkasan'       => $ringkasan // Tambahkan data ringkasan
        ];
        $data2 = [
            "user" => $user,
            "judul" => "Laporan SPP",
            "subjudul" => "Laporan Pembayaran SPP",
            "profile" => $this->dashboard->getProfileAdmin($user->id),
            "setting" => $this->dashboard->getSetting()
        ];
        $this->load->view("_templates/dashboard/_header", $data2);
        $this->load->view('spp/laporan', $data);
        $this->load->view("_templates/dashboard/_footer");
    }

    public function laporan_export()
    {
        $this->require_role();
        $from = $this->input->get('from');
        $to   = $this->input->get('to');
        $metode     = $this->input->get('metode');
        $tingkat_id = $this->input->get('tingkat_id');

        require_once APPPATH.'../vendor/autoload.php';
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setCellValue('A1','Tanggal')
              ->setCellValue('B1','Kode Tagihan')
              ->setCellValue('C1','Siswa')
              ->setCellValue('D1','Metode')
              ->setCellValue('E1','Jumlah')
              ->setCellValue('F1','Sisa Setelah');

        $rows = $this->spp->report_detail_paginated($from,$to,$metode,$tingkat_id,100000,0);
        $i = 2;
        foreach ($rows as $r) {
            $nama = trim(($r->first_name ?? '').' '.($r->last_name ?? ''));
            $sheet->setCellValue("A{$i}", $r->waktu_bayar);
            $sheet->setCellValue("B{$i}", $r->kode_tagihan);
            $sheet->setCellValue("C{$i}", $nama.' ('.$r->username.')');
            $sheet->setCellValue("D{$i}", $r->metode);
            $sheet->setCellValue("E{$i}", (int)$r->jumlah_bayar);
            $sheet->setCellValue("F{$i}", (int)$r->sisa_setelah);
            $i++;
        }
        foreach (range('A','F') as $col) $sheet->getColumnDimension($col)->setAutoSize(true);

        $filename = 'laporan_spp_'.date('Ymd_His').'.xlsx';
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header("Content-Disposition: attachment;filename=\"{$filename}\"");
        header('Cache-Control: max-age=0');
        \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($spreadsheet, 'Xlsx')->save('php://output');
        exit;
    }

    /* ========== KWITANSI PDF ========== */

public function invoice($tagihan_id)
{
    require_once APPPATH.'../vendor/autoload.php';
    $html = $this->spp->render_kwitansi_html($tagihan_id);

    // Ambil data tagihan untuk nama file
    $tagihan = $this->spp->get_tagihan($tagihan_id);
    $nama    = isset($tagihan->nama_siswa) ? $tagihan->nama_siswa : '';
    $kelas   = isset($tagihan->nama_kelas) ? $tagihan->nama_kelas : '';
    $bulan   = isset($tagihan->bulan) ? bulan_label($tagihan->bulan) : '';
    $tahun   = isset($tagihan->tahun) ? $tagihan->tahun : '';

    // Bersihkan nama file dari karakter tidak valid
    $safe_nama  = preg_replace('/[^a-zA-Z0-9]/', '_', $nama);
    $safe_kelas = preg_replace('/[^a-zA-Z0-9]/', '_', $kelas);
    $safe_bulan = preg_replace('/[^a-zA-Z0-9]/', '_', $bulan);

    $filename = "kwitansi_{$safe_nama}_{$safe_kelas}_{$safe_bulan}_{$tahun}.pdf";

    $dompdf = new \Dompdf\Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->render();
    $dompdf->stream($filename, ['Attachment' => false]);
}
}