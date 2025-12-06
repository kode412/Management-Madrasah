<?php
/*
  ________________________________________
  |                 GarudaCBT              |
  |    https://github.com/garudacbt/cbt    |
  |________________________________________|
*/

class Bukuinduk extends CI_Controller {
    public function __construct() {
        parent::__construct();

        if (!$this->ion_auth->logged_in()) {
            redirect("auth");
        }

        if (!$this->ion_auth->is_admin() && !$this->ion_auth->in_group("guru")) {
            show_error(
                "Hanya Administrator atau Guru yang dapat mengakses halaman ini. " .
                "<a href='" . base_url("dashboard") . "'>Kembali ke menu awal</a>",
                403,
                "Akses Terlarang"
            );
        }

        $this->load->library(['datatables', 'form_validation']);
        $this->form_validation->set_error_delimiters('', '');
    }

    public function output_json($data, $encode = true) {
        if ($encode) {
            $data = json_encode($data);
        }

        $this->output->set_content_type('application/json')->set_output($data);
    }

    function generateTahunMasuk($tp, $level) {
        $tahun = explode("/", $tp ?? '')[0];
        $thn = $tahun;

        switch ($level) {
            case 9:
                $thn = $tahun - 2;
                break;
            case 8:
                $thn = $tahun - 1;
                break;
            case 7:
                $thn = $tahun;
                break;
        }

        return $thn;
    }

    public function index() {
        $this->load->model('Dashboard_model', 'dashboard');
        
        $tp = $this->dashboard->getTahunActive();
        $smt = $this->dashboard->getSemesterActive();
        $arrTp = $this->dashboard->getTahun();
        $arrSmt = $this->dashboard->getSemester();

        $user = $this->ion_auth->user()->row();
        $data['profile'] = $this->dashboard->getProfileAdmin($user->id);
        $data['tp_active'] = $tp;
        $data['smt_active'] = $smt;
        $data['arr_tp'] = $arrTp;
        $data['arr_smt'] = $arrSmt;

        // Load views
        $this->load->view('_templates/dashboard/_header', $data);
        $this->load->view('_templates/dashboard/_sidebar', $data);
        $this->load->view('_templates/dashboard/_footer');
    }
}
?>
