<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Landing extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Landing_model','landing');
        $this->load->helper(['url','form']);
        $this->load->library(['session','ion_auth']);
        $this->load->model("Master_model", "master");
        $this->load->model("Dashboard_model", "dashboard");
        $this->load->model("Log_model", "logging");
        $this->load->helper('text');
    }

    public function index()
    {
        $cfg = $this->landing->get();
        if (!$cfg->is_published) show_404();
        
        $data = [
            'cfg' => $cfg,
            'features' => json_decode($cfg->features_json ?: '[]'),
            'social' => json_decode($cfg->social_json ?: '{}'),
            'missions' => json_decode($cfg->mission_json ?: '[]'),
            'slider' => json_decode($cfg->slider_json ?: '[]'),
            'articles' => $this->landing->get_articles(),
            'events' => $this->landing->get_events()
        ];
    
        $this->load->view('landing/public', $data);
    }
    
    public function admin()
    {
        if (!$this->ion_auth->logged_in()) return redirect('auth/login');
        if (!$this->ion_auth->in_group(['admin','bendahara'])) show_error('Forbidden',403);

        $user = $this->ion_auth->user()->row();
        $cfg = $this->landing->get();
        
        $data2 = [
            "user" => $user,
            "judul" => "Landing Page Management",
            "subjudul" => "Kelola Konten Landing Page",
            "profile" => $this->dashboard->getProfileAdmin($user->id),
            "setting" => $this->dashboard->getSetting()
        ];
        
        $data = [
            'cfg' => $cfg,
            'features' => json_decode($cfg->features_json ?: '[]', true),
            'social' => json_decode($cfg->social_json ?: '{}', true),
            'missions' => json_decode($cfg->mission_json ?: '[]', true),
            'slider' => json_decode($cfg->slider_json ?: '[]', true),
            'articles' => $this->landing->get_articles(50, true), // true untuk admin mode
            'events' => $this->landing->get_events(50, true), // true untuk admin mode
            'registrations' => $this->landing->get_registrations()
        ];

        $this->load->view("_templates/dashboard/_header", $data2);
        $this->load->view('landing/admin_form', $data);
        $this->load->view("_templates/dashboard/_footer");
    }

    // ==================== SAVE CONFIG ====================
    
    public function save()
    {
        if (!$this->ion_auth->logged_in()) return redirect('auth/login');
        if (!$this->ion_auth->in_group(['admin','bendahara'])) show_error('Forbidden',403);

        $cfg = $this->landing->get();

        $payload = [
            'brand_name'   => $this->input->post('brand_name'),
            'hero_title'   => $this->input->post('hero_title'),
            'hero_subtitle'=> $this->input->post('hero_subtitle'),
            'cta_text'     => $this->input->post('cta_text'),
            'cta_url'      => $this->input->post('cta_url'),
            'contact_email'=> $this->input->post('contact_email'),
            'contact_phone'=> $this->input->post('contact_phone'),
            'address'      => $this->input->post('address'),
            'primary_color'=> $this->input->post('primary_color') ?: '#0d6efd',
            'accent_color' => $this->input->post('accent_color')  ?: '#6610f2',
            'is_published' => (int)($this->input->post('is_published') ? 1 : 0),
            'about_text'   => $this->input->post('about_text'),
            'vision_text'  => $this->input->post('vision_text'),
            'history_text' => $this->input->post('history_text'),
            'contact_map_url' => $this->input->post('contact_map_url'),
            'registration_enabled' => (int)($this->input->post('registration_enabled') ? 1 : 0)
        ];

        // Social Media
        $payload['social_json'] = [
            'facebook'  => $this->input->post('social_facebook'),
            'instagram' => $this->input->post('social_instagram'),
            'youtube'   => $this->input->post('social_youtube'),
            'x'         => $this->input->post('social_x'),
        ];

        // Features
        $feat_icon  = $this->input->post('feat_icon') ?: [];
        $feat_title = $this->input->post('feat_title') ?: [];
        $feat_text  = $this->input->post('feat_text') ?: [];
        $features = [];
        
        for ($i=0; $i<count($feat_title); $i++) {
            $ti = trim($feat_title[$i] ?? '');
            if ($ti==='') continue;
            $features[] = [
                'icon'  => trim($feat_icon[$i] ?? 'fa-star'),
                'title' => $ti,
                'text'  => trim($feat_text[$i] ?? '')
            ];
        }
        $payload['features_json'] = $features;

        // Missions
        $mission_text = $this->input->post('mission_text') ?: [];
        $missions = [];
        foreach ($mission_text as $text) {
            $text = trim($text);
            if ($text !== '') $missions[] = ['text' => $text];
        }
        $payload['mission_json'] = $missions;

        // Slider
        $slider_titles = $this->input->post('slider_title') ?: [];
        $slider_subtitles = $this->input->post('slider_subtitle') ?: [];
        $existing_slider = json_decode($cfg->slider_json ?: '[]', true);
        
        $new_slider = [];
        foreach ($slider_titles as $index => $title) {
            $title = trim($title);
            if ($title === '') continue;
            
            $new_slider[] = [
                'title' => $title,
                'subtitle' => trim($slider_subtitles[$index] ?? ''),
                'image' => $existing_slider[$index]['image'] ?? ''
            ];
        }
        $payload['slider_json'] = $new_slider;

        // Save with files
        $res = $this->landing->update_config($payload, $_FILES);
        
        if ($res) {
            $this->session->set_flashdata('msg','Landing page berhasil disimpan.');
        } else {
            $this->session->set_flashdata('err','Gagal menyimpan landing page.');
        }
        
        redirect('landing/admin');
    }

    // ==================== ARTIKEL CRUD ====================

    public function save_article()
    {
        if (!$this->ion_auth->logged_in()) return redirect('auth/login');
        if (!$this->ion_auth->in_group(['admin','bendahara'])) show_error('Forbidden',403);

        $payload = [
            'title' => $this->input->post('title'),
            'content' => $this->input->post('content'),
            'published_at' => $this->input->post('published_at') ?: date('Y-m-d H:i:s'),
            'is_published' => (int)($this->input->post('is_published') ? 1 : 0)
        ];

        $res = $this->landing->create_article($payload, $_FILES['image'] ?? null);
        
        if ($res) {
            $this->session->set_flashdata('msg','Artikel berhasil dibuat.');
        } else {
            $this->session->set_flashdata('err','Gagal membuat artikel.');
        }
        redirect('landing/admin#articles');
    }

    public function update_article($id)
    {
        if (!$this->ion_auth->logged_in()) return redirect('auth/login');
        if (!$this->ion_auth->in_group(['admin','bendahara'])) show_error('Forbidden',403);

        $payload = [
            'title' => $this->input->post('title'),
            'content' => $this->input->post('content'),
            'published_at' => $this->input->post('published_at'),
            'is_published' => (int)($this->input->post('is_published') ? 1 : 0)
        ];

        $res = $this->landing->update_article($id, $payload, $_FILES['image'] ?? null);
        
        if ($res) {
            $this->session->set_flashdata('msg','Artikel berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('err','Gagal memperbarui artikel.');
        }
        redirect('landing/admin#articles');
    }

    public function delete_article($id)
    {
        if (!$this->ion_auth->logged_in()) return redirect('auth/login');
        if (!$this->ion_auth->in_group(['admin','bendahara'])) show_error('Forbidden',403);

        $res = $this->landing->delete_article($id);
        
        if ($res) {
            $this->session->set_flashdata('msg','Artikel berhasil dihapus.');
        } else {
            $this->session->set_flashdata('err','Gagal menghapus artikel.');
        }
        redirect('landing/admin#articles');
    }

    // ==================== EVENT CRUD ====================

    public function save_event()
    {
        if (!$this->ion_auth->logged_in()) return redirect('auth/login');
        if (!$this->ion_auth->in_group(['admin','bendahara'])) show_error('Forbidden',403);

        $payload = [
            'title' => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'event_date' => $this->input->post('event_date'),
            'event_time' => $this->input->post('event_time'),
            'location' => $this->input->post('location'),
            'is_published' => (int)($this->input->post('is_published') ? 1 : 0)
        ];

        $res = $this->landing->create_event($payload, $_FILES['image'] ?? null);
        
        if ($res) {
            $this->session->set_flashdata('msg','Event berhasil dibuat.');
        } else {
            $this->session->set_flashdata('err','Gagal membuat event.');
        }
        redirect('landing/admin#events');
    }

    public function update_event($id)
    {
        if (!$this->ion_auth->logged_in()) return redirect('auth/login');
        if (!$this->ion_auth->in_group(['admin','bendahara'])) show_error('Forbidden',403);

        $payload = [
            'title' => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'event_date' => $this->input->post('event_date'),
            'event_time' => $this->input->post('event_time'),
            'location' => $this->input->post('location'),
            'is_published' => (int)($this->input->post('is_published') ? 1 : 0)
        ];

        $res = $this->landing->update_event($id, $payload, $_FILES['image'] ?? null);
        
        if ($res) {
            $this->session->set_flashdata('msg','Event berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('err','Gagal memperbarui event.');
        }
        redirect('landing/admin#events');
    }

    public function delete_event($id)
    {
        if (!$this->ion_auth->logged_in()) return redirect('auth/login');
        if (!$this->ion_auth->in_group(['admin','bendahara'])) show_error('Forbidden',403);

        $res = $this->landing->delete_event($id);
        
        if ($res) {
            $this->session->set_flashdata('msg','Event berhasil dihapus.');
        } else {
            $this->session->set_flashdata('err','Gagal menghapus event.');
        }
        redirect('landing/admin#events');
    }

    // ==================== AJAX METHODS ====================

    public function edit_article($id)
    {
        if (!$this->ion_auth->logged_in()) return redirect('auth/login');
        if (!$this->ion_auth->in_group(['admin','bendahara'])) show_error('Forbidden',403);

        $article = $this->landing->get_article($id);
        echo json_encode($article);
    }

    public function edit_event($id)
    {
        if (!$this->ion_auth->logged_in()) return redirect('auth/login');
        if (!$this->ion_auth->in_group(['admin','bendahara'])) show_error('Forbidden',403);

        $event = $this->landing->get_event($id);
        echo json_encode($event);
    }

    // ==================== REGISTRATION ====================

    public function register()
    {
        if (!$this->input->post()) {
            show_404();
        }

        $data = [
            'nama' => $this->input->post('nama'),
            'email' => $this->input->post('email'),
            'phone' => $this->input->post('phone'),
            'message' => $this->input->post('message')
        ];

        $res = $this->landing->create_registration($data);
        
        if ($res) {
            $this->session->set_flashdata('msg','Pendaftaran berhasil dikirim. Kami akan menghubungi Anda segera.');
        } else {
            $this->session->set_flashdata('err','Gagal mengirim pendaftaran. Silakan coba lagi.');
        }
        
        redirect('/#contact');
    }

    public function update_reg_status($id, $status)
    {
        if (!$this->ion_auth->logged_in()) return redirect('auth/login');
        if (!$this->ion_auth->in_group(['admin','bendahara'])) show_error('Forbidden',403);

        $res = $this->landing->update_registration_status($id, $status);
        
        if ($res) {
            $this->session->set_flashdata('msg','Status pendaftaran berhasil diupdate.');
        } else {
            $this->session->set_flashdata('err','Gagal mengupdate status.');
        }
        redirect('landing/admin#registrations');
    }

    // ==================== UTILITY ====================

    public function delete_bg()
    {
        if (!$this->ion_auth->logged_in()) return redirect('auth/login');
        if (!$this->ion_auth->in_group(['admin','bendahara'])) show_error('Forbidden',403);
        
        $this->landing->delete_bg();
        $this->session->set_flashdata('msg','Gambar hero dihapus.');
        redirect('landing/admin');
    }

    public function not_found()
    {
        $cfg = $this->landing->get();
        if (!$cfg->is_published) {
            show_404();
        }
        
        $data = [
            'cfg' => $cfg,
            'features' => json_decode($cfg->features_json ?: '[]'),
            'social' => json_decode($cfg->social_json ?: '{}'),
            'missions' => json_decode($cfg->mission_json ?: '[]'),
            'slider' => json_decode($cfg->slider_json ?: '[]'),
            'articles' => $this->landing->get_articles(),
            'events' => $this->landing->get_events()
        ];

        $this->output->set_status_header(404);
        $this->load->view('landing/public', $data);
    }

    // Debug method
    public function debug_tables()
    {
        if (!$this->ion_auth->logged_in()) return redirect('auth/login');
        
        echo "<h3>landing_events structure:</h3>";
        echo "<pre>";
        print_r($this->db->list_fields('landing_events'));
        echo "</pre>";
        
        echo "<h3>landing_articles structure:</h3>";
        echo "<pre>";
        print_r($this->db->list_fields('landing_articles'));
        echo "</pre>";
        
        echo "<h3>Sample Event Data:</h3>";
        echo "<pre>";
        print_r($this->db->get('landing_events')->result());
        echo "</pre>";
        
        echo "<h3>Sample Article Data:</h3>";
        echo "<pre>";
        print_r($this->db->get('landing_articles')->result());
        echo "</pre>";
    }
}