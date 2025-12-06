<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Spp_model extends CI_Model
{
    /* ====================== TARIF & SISWA ====================== */


public function get_siswa_kelas($kelas_id = null, $tingkat_id = null, $id_tp = null)
{
    if ($id_tp === null) {
        $tp = $this->db->select('id_tp')->from('master_tp')->where('active', 1)->get()->row();
        $id_tp = $tp ? $tp->id_tp : null;
    }
    $this->db->select('ms.id_siswa, ms.nisn, ms.nis, ms.nama, ms.jenis_kelamin, ms.username, ks.id_kelas, mk.nama_kelas, mk.level_id AS tingkat, mtp.tahun AS tahun_ajaran');
    $this->db->from('master_siswa ms');
    $this->db->join('kelas_siswa ks', 'ks.id_siswa = ms.id_siswa', 'left');
    $this->db->join('master_kelas mk', 'mk.id_kelas = ks.id_kelas', 'left');
    $this->db->join('master_tp mtp', 'mk.id_tp = mtp.id_tp', 'left');
    if ($id_tp) $this->db->where('mk.id_tp', $id_tp); // INI WAJIB
    if ($kelas_id) $this->db->where('ks.id_kelas', $kelas_id);
    if ($tingkat_id) $this->db->where('mk.level_id', $tingkat_id);
    $this->db->order_by('ms.nama');
    return $this->db->get()->result();
}
    
public function list_kelas_options_tp_aktif($tingkat_id = null)
{
    $tp = $this->db->select('id_tp')->from('master_tp')->where('active', 1)->get()->row();
    $id_tp = $tp ? $tp->id_tp : null;
    $this->db->select('id_kelas, nama_kelas, level_id');
    $this->db->from('master_kelas');
    if ($id_tp) $this->db->where('id_tp', $id_tp);
    if ($tingkat_id) $this->db->where('level_id', $tingkat_id);
    $this->db->order_by('level_id, nama_kelas');
    $rows = $this->db->get()->result();
    $out = [];
    foreach ($rows as $r) $out[$r->id_kelas] = $r->nama_kelas;
    return $out;
}
public function list_kelas_options($tingkat_id = null)
{
    $this->db->select('id_kelas, nama_kelas, level_id');
    $this->db->from('master_kelas');
    if ($tingkat_id) $this->db->where('level_id', $tingkat_id);
    $this->db->order_by('level_id, nama_kelas');
    $rows = $this->db->get()->result();
    $out = [];
    foreach ($rows as $r) $out[$r->id_kelas] = $r->nama_kelas;
    return $out;
}

    public function list_tingkat_options()
    {
        $out = [];
        foreach ([7,8,9] as $i) $out[$i] = 'Tingkat '.$i;
        return $out;
    }
    public function upsert_tarif_tingkat($tahun_ajaran, $tingkat_id, $nominal, $created_by=null)
    {
        $tingkat_id = (int)$tingkat_id;
        $nominal    = (int)$nominal;
        $exist = $this->db->get_where('spp_tarif', [
            'tahun_ajaran'=>$tahun_ajaran,
            'tingkat_id'=>$tingkat_id,
            'siswa_id'=>null,
            'is_active'=>1
        ])->row();

        if ($exist) {
            $this->db->where('id', $exist->id)->update('spp_tarif', [
                'nominal'=>$nominal
            ]);
            return $exist->id;
        } else {
            $this->db->insert('spp_tarif', [
                'tahun_ajaran'=>$tahun_ajaran,
                'tingkat_id'=>$tingkat_id,
                'siswa_id'=>null,
                'nominal'=>$nominal,
                'is_active'=>1,
                'created_by'=>$created_by
            ]);
            return $this->db->insert_id();
        }
    }

    public function get_siswa_list($keyword = null)
    {
        $this->db->select('u.id, u.username, u.first_name, u.last_name, u.email');
        $this->db->from('users u');
        $this->db->join('users_groups ug','ug.user_id=u.id','left');
        $this->db->join('groups g','g.id=ug.group_id','left');
        $this->db->group_start();
        $this->db->where('g.name','siswa');
        $this->db->or_where('g.name','student');
        $this->db->group_end();
        $this->db->where('u.active',1);
        if ($keyword) {
            $this->db->group_start();
            $this->db->like('u.username',$keyword);
            $this->db->or_like('u.first_name',$keyword);
            $this->db->or_like('u.last_name',$keyword);
            $this->db->or_like('u.email',$keyword);
            $this->db->group_end();
        }
        $this->db->order_by('u.username','ASC');
        return $this->db->get()->result();
    }

    public function resolve_tingkat($user_id)
    {
        $user_id = (int)$user_id;

        // 1) Coba kolom langsung pada users (tingkat_id)
        if ($this->db->field_exists('tingkat_id','users')) {
            $r = $this->db->select('tingkat_id')->get_where('users',['id'=>$user_id],1)->row();
            if ($r && $r->tingkat_id) return (int)$r->tingkat_id;
        }

        // 2) Coba join ke tabel kelas (kelas_siswa -> kelas -> tingkat)
        if ($this->db->table_exists('kelas_siswa') && $this->db->table_exists('kelas')) {
            $this->db->select('k.tingkat');
            $this->db->from('kelas_siswa ks');
            $this->db->join('kelas k','k.id=ks.kelas_id','left');
            $this->db->where('ks.siswa_id', $user_id);
            $this->db->order_by('ks.id','DESC'); // ambil yang terbaru
            $r = $this->db->get()->row();
            if ($r && (int)$r->tingkat) return (int)$r->tingkat;
        }

        // 3) Coba tabel siswa (siswa.tingkat_id)
        if ($this->db->table_exists('siswa') && $this->db->field_exists('tingkat_id','siswa')) {
            $r = $this->db->select('tingkat_id')->get_where('siswa',['user_id'=>$user_id],1)->row();
            if ($r && $r->tingkat_id) return (int)$r->tingkat_id;
        }

        // Fallback: null (admin bisa memilih tingkat di form)
        return null;
    }


    public function resolve_tarif_siswa($tahun_ajaran, $siswa)
    {
        // Minimal: cari tarif per siswa; jika tidak ada, 0.
        // (Bisa dikembangkan: tarif per tingkat/jurusan/kelas sesuai struktur Anda)
        $q = $this->db->get_where('spp_tarif', [
            'tahun_ajaran' => $tahun_ajaran,
            'siswa_id' => $siswa->id,
            'is_active' => 1
        ], 1);
        if ($q->num_rows()) return (int)$q->row()->nominal;
        return 0;
    }

    /* ====================== TAGIHAN ====================== */

    public function build_kode_tagihan($tahun_ajaran, $bulan, $siswa)
    {
        $nis = $siswa->username ?? $siswa->id_siswa;      
      return sprintf('SPP/%s/%02d/%s/%04d', substr($tahun_ajaran,0,4), $bulan, $nis, random_int(1,9999));
    }

    public function create_tagihan($siswa_id, $bulan, $tahun, $nominal=null, $tingkat_id=null)
    {
        $exists = $this->db->get_where('spp_tagihan', [
            'siswa_id'=>$siswa_id, 'bulan'=>$bulan, 'tahun'=>$tahun
        ])->num_rows() > 0;           
        if ($exists) return ['ok'=>false, 'msg'=>'Tagihan untuk periode ini sudah ada'];

        $siswa = $this->db->get_where('master_siswa',['id_siswa'=>$siswa_id])->row();        if (!$siswa) return ['ok'=>false, 'msg'=>'Siswa tidak ditemukan'];

        $tahun_ajaran = sprintf('%04d/%04d',$tahun,$tahun+1);

        // Jika nominal tidak diisi -> ambil tarif (siswa -> tingkat)
        if ($nominal === null || (int)$nominal === 0) {
            $nominal = $this->get_tarif_nominal($tahun_ajaran, $siswa_id, $tingkat_id);
        }

        $kode  = $this->build_kode_tagihan($tahun_ajaran, $bulan, $siswa);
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

    public function generate_tagihan_bulanan($tahun_ajaran, $bulan, $tahun, $created_by=null, $tingkat_id=null)
    {
        $siswa_list = $this->get_siswa_list();
        $count = 0;
        foreach ($siswa_list as $s) {
            if ($tingkat_id !== null) {
                $t_detect = $this->resolve_tingkat($s->id);
                if ((int)$t_detect !== (int)$tingkat_id) continue; // hanya tingkat terpilih
            }
            $nominal = $this->get_tarif_nominal($tahun_ajaran, $s->id, $tingkat_id);
            if ($nominal <= 0) continue;
            $res = $this->create_tagihan($s->id, $bulan, $tahun, $nominal, 0, $tingkat_id);
            if ($res['ok']) $count++;
        }
        return $count;
    }
    private function _apply_tagihan_filter($filter)
    {
        $this->db->select('t.*, ms.nama as nama_siswa, ms.nis, mk.nama_kelas, mk.level_id as tingkat, mk.id_tp');
        $this->db->from('spp_tagihan t');
        $this->db->join('master_siswa ms','ms.id_siswa=t.siswa_id','left');
        $this->db->join('kelas_siswa ks','ks.id_siswa=ms.id_siswa','left');
        $this->db->join('master_kelas mk','mk.id_kelas=ks.id_kelas','left');
        $this->db->join('master_tp mtp','mk.id_tp=mtp.id_tp','left');

        // Filter status
        $this->db->where('mtp.active', 1);

        // Filter bulan
        if (!empty($filter['bulan'])) {
            $this->db->where('t.bulan', (int)$filter['bulan']);
        }
        // Filter tahun
        if (!empty($filter['tahun'])) {
            $this->db->where('t.tahun', (int)$filter['tahun']);
        }
        // Filter kelas
        if (!empty($filter['kelas_id'])) {
            $this->db->where('ks.id_kelas', (int)$filter['kelas_id']);
        }
        // Filter tingkat
        if (!empty($filter['tingkat_id'])) {
            $this->db->where('mk.level_id', (int)$filter['tingkat_id']);
        }
        // Pencarian (nama, nis, kode tagihan)
        if (!empty($filter['q'])) {
            $this->db->group_start();
            $this->db->like('ms.nama', $filter['q']);
            $this->db->or_like('ms.nis', $filter['q']);
            $this->db->or_like('t.kode_tagihan', $filter['q']);
            $this->db->group_end();
        }
    }

    public function count_tagihan($filter=[])
    {
        $this->_apply_tagihan_filter($filter);
        return $this->db->count_all_results();
    }

    // NEW:
    public function list_tagihan_paginated($filter=[], $limit=20, $offset=0)
    {
        $this->_apply_tagihan_filter($filter);
        $this->db->order_by('t.created_at','DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get()->result();
    }

    public function get_tarif_nominal($tahun_ajaran, $siswa_id, $tingkat_id = null)
    {
        // 1) per-siswa
        $q = $this->db->get_where('spp_tarif', [
            'tahun_ajaran'=>$tahun_ajaran,
            'siswa_id'=>$siswa_id,
            'is_active'=>1
        ], 1);
        if ($q->num_rows()) return (int)$q->row()->nominal;

        // 2) per-tingkat (gunakan tingkat_id dari argumen atau tebak)
        if ($tingkat_id === null) $tingkat_id = $this->resolve_tingkat($siswa_id);
        if ($tingkat_id) {
            $q2 = $this->db->get_where('spp_tarif', [
                'tahun_ajaran'=>$tahun_ajaran,
                'tingkat_id'=>$tingkat_id,
                'is_active'=>1
            ], 1);
            if ($q2->num_rows()) return (int)$q2->row()->nominal;
        }

        return 0;
    }   

    public function list_tagihan($filter=[])
    {
        $this->db->select('t.*, u.username, u.first_name, u.last_name');
        $this->db->from('spp_tagihan t');
        $this->db->join('users u','u.id=t.siswa_id','left');
        if (!empty($filter['status'])) $this->db->where('t.status',$filter['status']);
        if (!empty($filter['bulan']))  $this->db->where('t.bulan',(int)$filter['bulan']);
        if (!empty($filter['tahun']))  $this->db->where('t.tahun',(int)$filter['tahun']);
        if (!empty($filter['q'])) {
            $this->db->group_start();
            $this->db->like('u.username', $filter['q']);
            $this->db->or_like('u.first_name', $filter['q']);
            $this->db->or_like('u.last_name', $filter['q']);
            $this->db->or_like('t.kode_tagihan', $filter['q']);
            $this->db->group_end();
        }
        $this->db->order_by('t.created_at','DESC');
        return $this->db->get()->result();
    }

    public function get_tagihan($tagihan_id)
    {
        $this->db->select('t.*, ms.nama as nama_siswa, ms.nis, mk.nama_kelas');
        $this->db->from('spp_tagihan t');
        $this->db->join('master_siswa ms','ms.id_siswa=t.siswa_id','left');
        $this->db->join('kelas_siswa ks','ks.id_siswa=ms.id_siswa','left');
        $this->db->join('master_kelas mk','mk.id_kelas=ks.id_kelas','left');
        $this->db->where('t.id', $tagihan_id);
        return $this->db->get()->row();
    }

    public function cancel_tagihan($id)
    {
        $t = $this->get_tagihan($id);
        if (!$t) return false;
        if ($t->status === 'PAID') return false;
        $this->db->where('id',$id)->update('spp_tagihan', ['status'=>'CANCELLED','updated_at'=>date('Y-m-d H:i:s')]);
        return true;
    }

    /* ====================== PEMBAYARAN OFFLINE ====================== */

    public function sum_dibayar($tagihan_id)
    {
        $row = $this->db->select_sum('jumlah_bayar')->get_where('spp_pembayaran',['tagihan_id'=>$tagihan_id])->row();
        return (int)($row->jumlah_bayar ?? 0);
    }


    public function bayar_offline($tagihan_id, $jumlah, $user_id, $metode='TUNAI', $catatan=null, $bukti_file=null)
    {
        $t = $this->get_tagihan($tagihan_id);
        if (!$t) return ['ok'=>false, 'msg'=>'Tagihan tidak ditemukan'];
        if ($t->status === 'CANCELLED') return ['ok'=>false,'msg'=>'Tagihan dibatalkan'];

        $dibayar = $this->sum_dibayar($tagihan_id);
        $sisa = max(0, (int)$t->total - (int)$dibayar - (int)$jumlah);

        $this->db->insert('spp_pembayaran', [
            'tagihan_id'  => $tagihan_id,
            'metode'      => $metode,
            'jumlah_bayar'=> (int)$jumlah,
            'sisa_setelah'=> (int)$sisa,
            'waktu_bayar' => date('Y-m-d H:i:s'),
            'user_id'     => $user_id,
            'catatan'     => $catatan,
            'bukti_file'  => $bukti_file
        ]);

        $new_status = $sisa > 0 ? 'PARTIAL' : 'PAID';
        $this->db->where('id',$tagihan_id)->update('spp_tagihan', [
            'status'  => $new_status,
            'paid_at' => $new_status === 'PAID' ? date('Y-m-d H:i:s') : null,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
        return ['ok'=>true,'sisa'=>$sisa];
    }

    public function list_pembayaran($tagihan_id)
    {
        return $this->db->order_by('waktu_bayar','ASC')->get_where('spp_pembayaran',['tagihan_id'=>$tagihan_id])->result();
    }

    /* ====================== LAPORAN ====================== */


    private function _apply_laporan_filter($filter)
    {
        $this->db->select('p.*, t.kode_tagihan, t.siswa_id, ms.nama as nama_siswa, ms.nis, mk.nama_kelas, t.bulan, t.tahun');
        $this->db->from('spp_pembayaran p');
        $this->db->join('spp_tagihan t','t.id=p.tagihan_id','left');
        $this->db->join('master_siswa ms','ms.id_siswa=t.siswa_id','left');
        $this->db->join('kelas_siswa ks','ks.id_siswa=ms.id_siswa','left');
        $this->db->join('master_kelas mk','mk.id_kelas=ks.id_kelas','left');
        $this->db->join('master_tp mtp','mk.id_tp=mtp.id_tp','left');
        $this->db->where('mtp.active', 1);

        if (!empty($filter['bulan'])) {
            $this->db->where('t.bulan', (int)$filter['bulan']);
        }
        if (!empty($filter['tahun'])) {
            $this->db->where('t.tahun', (int)$filter['tahun']);
        }
        if (!empty($filter['metode'])) {
            $this->db->where('p.metode', $filter['metode']);
        }
        if (!empty($filter['tingkat_id'])) {
            $this->db->where('mk.level_id', (int)$filter['tingkat_id']);
        }
    }

    public function count_laporan($filter=[])
    {
        $this->_apply_laporan_filter($filter);
        return $this->db->count_all_results();
    }

    public function list_laporan_paginated($filter=[], $limit=20, $offset=0)
    {
        $this->_apply_laporan_filter($filter);
        $this->db->order_by('p.waktu_bayar','DESC');
        $this->db->limit($limit, $offset);
        return $this->db->get()->result();
    }


    public function report_detail($from_date, $to_date)
    {
        $this->db->select('p.*, t.kode_tagihan, t.siswa_id, u.username, u.first_name, u.last_name');
        $this->db->from('spp_pembayaran p');
        $this->db->join('spp_tagihan t','t.id=p.tagihan_id','left');
        $this->db->join('users u','u.id=t.siswa_id','left');
        if ($from_date) $this->db->where('p.waktu_bayar >=', $from_date.' 00:00:00');
        if ($to_date)   $this->db->where('p.waktu_bayar <=', $to_date.' 23:59:59');
        $this->db->order_by('p.waktu_bayar','DESC');
        return $this->db->get()->result();
    }

    public function report_ringkas($from_date, $to_date, $metode=null, $tingkat_id=null)
    {
        $rows = $this->report_detail_paginated($from_date, $to_date, $metode, $tingkat_id, 100000, 0);
        $total = 0; $tunai=0; $transfer=0; $trx = 0;
        foreach ($rows as $r) {
            $trx++;
            $total += (int)$r->jumlah_bayar;
            if ($r->metode === 'TUNAI') $tunai += (int)$r->jumlah_bayar;
            if ($r->metode === 'TRANSFER') $transfer += (int)$r->jumlah_bayar;
        }
        return (object)[
            'total' => $total,
            'tunai' => $tunai,
            'transfer' => $transfer,
            'transaksi' => $trx
        ];
    }

 /* ====================== RINGKASAN LAPORAN ====================== */

/* ====================== RINGKASAN LAPORAN ====================== */

    public function get_ringkasan_laporan($bulan = null, $tahun = null, $tingkat_id = null)
    {
        $ringkasan = [
            'pemasukan' => 0,
            'tunggakan' => 0,
            'total_tagihan' => 0,
            'total_siswa' => 0
        ];

        // Hitung pemasukan (total pembayaran yang sudah dibayar)
        $this->db->select_sum('p.jumlah_bayar', 'total_pemasukan');
        $this->db->from('spp_pembayaran p');
        $this->db->join('spp_tagihan t', 't.id = p.tagihan_id');
        $this->db->join('master_siswa ms', 'ms.id_siswa = t.siswa_id');
        $this->db->join('kelas_siswa ks', 'ks.id_siswa = ms.id_siswa');
        $this->db->join('master_kelas mk', 'mk.id_kelas = ks.id_kelas');
        $this->db->join('master_tp mtp', 'mk.id_tp = mtp.id_tp');
        $this->db->where('mtp.active', 1);
        
        if (!empty($bulan)) {
            $this->db->where('t.bulan', (int)$bulan);
        }
        if (!empty($tahun)) {
            $this->db->where('t.tahun', (int)$tahun);
        }
        if (!empty($tingkat_id)) {
            $this->db->where('mk.level_id', (int)$tingkat_id);
        }
        
        $pemasukan = $this->db->get()->row();
        $ringkasan['pemasukan'] = (int)($pemasukan->total_pemasukan ?? 0);

        // Hitung total tagihan dan tunggakan - PERBAIKAN: tambahkan t.siswa_id dalam select
        $this->db->select('t.id, t.siswa_id, t.total, t.status, COALESCE(SUM(p.jumlah_bayar), 0) as total_dibayar');
        $this->db->from('spp_tagihan t');
        $this->db->join('master_siswa ms', 'ms.id_siswa = t.siswa_id');
        $this->db->join('kelas_siswa ks', 'ks.id_siswa = ms.id_siswa');
        $this->db->join('master_kelas mk', 'mk.id_kelas = ks.id_kelas');
        $this->db->join('master_tp mtp', 'mk.id_tp = mtp.id_tp');
        $this->db->join('spp_pembayaran p', 'p.tagihan_id = t.id', 'left');
        $this->db->where('mtp.active', 1);
        
        if (!empty($bulan)) {
            $this->db->where('t.bulan', (int)$bulan);
        }
        if (!empty($tahun)) {
            $this->db->where('t.tahun', (int)$tahun);
        }
        if (!empty($tingkat_id)) {
            $this->db->where('mk.level_id', (int)$tingkat_id);
        }
        
        $this->db->group_by('t.id, t.siswa_id'); // PERBAIKAN: tambahkan siswa_id dalam group_by
        $tagihan_list = $this->db->get()->result();

        $total_tagihan = 0;
        $total_tunggakan = 0;
        $siswa_tertagih = [];

        foreach ($tagihan_list as $tagihan) {
            $total_tagihan += (int)$tagihan->total;
            $tunggakan = max(0, (int)$tagihan->total - (int)$tagihan->total_dibayar);
            $total_tunggakan += $tunggakan;
            
            // PERBAIKAN: Gunakan property siswa_id yang sudah di-select
            if (!in_array($tagihan->siswa_id, $siswa_tertagih)) {
                $siswa_tertagih[] = $tagihan->siswa_id;
            }
        }

        $ringkasan['total_tagihan'] = $total_tagihan;
        $ringkasan['tunggakan'] = $total_tunggakan;
        $ringkasan['total_siswa'] = count($siswa_tertagih);

        return (object)$ringkasan;
    }
    /* ====================== KWITANSI (HTML) ====================== */

    public function render_kwitansi_html($tagihan_id)
    {
        // Ambil data tagihan dan pembayaran
        $t = $this->get_tagihan_by_ids([$tagihan_id], 'PAID');
        $t = !empty($t) ? $t[0] : null;
        $bayar = $this->list_pembayaran($tagihan_id);

        if (!$t) return '<div>Tagihan tidak ditemukan atau belum lunas.</div>';

        ob_start(); ?>
        <html>
        <body style="font-family: Arial; font-size:12px;">
        <table width="100%">
            <tr>
            <td>
                <h3 style="margin:0">
                    Kwitansi SPP <?=html_escape($t->nama_siswa ?? '')?>, 
                    Kelas <?=html_escape($t->nama_kelas ?? '')?>, 
                    <?=bulan_label($t->bulan)?> <?=html_escape($t->tahun)?>
                </h3>
                <small>Kode: <?=html_escape($t->kode_tagihan)?></small>
            </td>
            <td align="right">
                <small>Tanggal Cetak: <?=date('d-m-Y H:i')?></small>
            </td>
            </tr>
        </table>
        <hr>
        <p><b>Siswa:</b> <?=html_escape($t->nama_siswa ?? '')?> (<?=html_escape($t->nis ?? '')?>)</p>
        <p><b>Kelas:</b> <?=html_escape($t->nama_kelas ?? '')?></p>
        <p><b>Periode:</b> <?=bulan_label($t->bulan)?> <?=html_escape($t->tahun)?></p>
        <p><b>Total Tagihan:</b> <?=rupiah($t->total)?></p>
        <h4 style="margin-top:20px;">Rincian Pembayaran</h4>
        <table width="100%" cellspacing="0" cellpadding="6" border="1">
            <tr style="background:#f2f2f2">
            <th>Tanggal</th><th>Metode</th><th>Jumlah</th><th>Sisa</th>
            </tr>
            <?php foreach ($bayar as $b): ?>
            <tr>
            <td><?=$b->waktu_bayar?></td>
            <td><?=$b->metode?></td>
            <td><?=rupiah($b->jumlah_bayar)?></td>
            <td><?=rupiah($b->sisa_setelah)?></td>
            </tr>
            <?php endforeach; ?>
        </table>
        </body>
        </html>
        <?php
        return ob_get_clean();
    }

    public function delete_tagihan($id)
    {
        return $this->db->where('id', $id)->delete('spp_tagihan');
    }

    public function bayar_lunas_tagihan($id, $user_id)
    {
        // Update status jadi PAID dan catat pembayaran penuh
        $tagihan = $this->get_tagihan($id);
        if (!$tagihan) return false;
        $this->db->where('id', $id)->update('spp_tagihan', ['status'=>'PAID']);
        $this->db->insert('spp_pembayaran', [
            'tagihan_id'   => $id,
            'jumlah_bayar' => $tagihan->total,
            'metode'       => 'TUNAI',
            'user_id'      => $user_id,
            'waktu_bayar'  => date('Y-m-d H:i:s'),
            'sisa_setelah' => 0
        ]);
        return true;
    }

    public function get_tagihan_by_ids($ids, $status='PAID')
    {
        $this->db->select('t.*, ms.nama as nama_siswa, ms.nis, mk.nama_kelas');
        $this->db->from('spp_tagihan t');
        $this->db->join('master_siswa ms','ms.id_siswa=t.siswa_id','left');
        $this->db->join('kelas_siswa ks','ks.id_siswa=ms.id_siswa','left');
        $this->db->join('master_kelas mk','mk.id_kelas=ks.id_kelas','left');
        $this->db->where_in('t.id', $ids);
        $this->db->where('t.status', $status);
        return $this->db->get()->result();
    }

}
