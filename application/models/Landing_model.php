<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Landing_model extends CI_Model
{
    private $table = 'landing_config';
    private $articles_table = 'landing_articles';
    private $events_table = 'landing_events';
    private $registrations_table = 'landing_registrations';
    private $pk    = 1;

    public function get()
    {
        $row = $this->db->get_where($this->table, ['id'=>$this->pk])->row();
        if (!$row) return (object)[
            'id'=>1,'brand_name'=>'','hero_title'=>'','hero_subtitle'=>'','hero_bg'=>null,
            'cta_text'=>'','cta_url'=>'',
            'features_json'=>'[]','testimonials_json'=>'[]','social_json'=>'{}',
            'contact_email'=>'','contact_phone'=>'','address'=>'',
            'primary_color'=>'#0d6efd','accent_color'=>'#6610f2',
            'is_published'=>1,
            'about_text'=>'','vision_text'=>'','mission_json'=>'[]',
            'history_text'=>'','registration_enabled'=>1,'registration_form_json'=>'[]',
            'slider_json'=>'[]','articles_json'=>'[]','events_json'=>'[]',
            'contact_map_url'=>''
        ];
        return $row;
    }

    // ==================== ARTIKEL CRUD ====================
    
    public function get_articles($limit = 6, $admin = false)
    {
        $this->db->order_by('published_at', 'DESC');
        
        if (!$admin) {
            $this->db->where('is_published', 1);
        }
        
        if ($limit) {
            $this->db->limit($limit);
        }
        
        return $this->db->get($this->articles_table)->result();
    }

    public function get_article($id)
    {
        return $this->db->get_where($this->articles_table, ['id' => $id])->row();
    }

    public function create_article($data, $file = null)
    {
        // Upload gambar jika ada
        if ($file && !empty($file['name'])) {
            $upload = $this->upload_image($file, 'articles');
            if ($upload['ok']) {
                $data['image'] = $upload['path'];
            }
        }

        // Siapkan data untuk insert
        $insert_data = [
            'title' => $data['title'],
            'content' => $data['content'],
            'published_at' => $data['published_at'] ?? date('Y-m-d H:i:s'),
            'is_published' => $data['is_published'] ?? 1,
            'created_at' => date('Y-m-d H:i:s')
        ];

        if (isset($data['image'])) {
            $insert_data['image'] = $data['image'];
        }

        return $this->db->insert($this->articles_table, $insert_data);
    }

    public function update_article($id, $data, $file = null)
    {
        // Get existing article
        $existing_article = $this->get_article($id);
        
        // Upload gambar baru jika ada
        if ($file && !empty($file['name'])) {
            $upload = $this->upload_image($file, 'articles');
            if ($upload['ok']) {
                $data['image'] = $upload['path'];
                // Delete old image if exists
                if ($existing_article->image && file_exists(FCPATH . $existing_article->image)) {
                    @unlink(FCPATH . $existing_article->image);
                }
            }
        }

        // Siapkan data untuk update
        $update_data = [
            'title' => $data['title'],
            'content' => $data['content'],
            'published_at' => $data['published_at'],
            'is_published' => $data['is_published'] ?? 1
        ];

        if (isset($data['image'])) {
            $update_data['image'] = $data['image'];
        }

        // Cek apakah kolom updated_at ada
        $table_fields = $this->db->list_fields($this->articles_table);
        if (in_array('updated_at', $table_fields)) {
            $update_data['updated_at'] = date('Y-m-d H:i:s');
        }

        $this->db->where('id', $id);
        return $this->db->update($this->articles_table, $update_data);
    }

    public function delete_article($id)
    {
        $article = $this->get_article($id);
        
        if ($article && $article->image && file_exists(FCPATH . $article->image)) {
            @unlink(FCPATH . $article->image);
        }
        
        return $this->db->where('id', $id)->delete($this->articles_table);
    }

    // ==================== EVENT CRUD ====================

    public function get_events($limit = 6, $admin = false)
    {
        if (!$admin) {
            $this->db->where('is_published', 1);
        }
        
        $this->db->order_by('event_date', 'ASC');
        
        if ($limit) {
            $this->db->limit($limit);
        }
        
        return $this->db->get($this->events_table)->result();
    }

    public function get_event($id)
    {
        return $this->db->get_where($this->events_table, ['id' => $id])->row();
    }

    public function create_event($data, $file = null)
    {
        // Upload gambar jika ada
        if ($file && !empty($file['name'])) {
            $upload = $this->upload_image($file, 'events');
            if ($upload['ok']) {
                $data['image'] = $upload['path'];
            }
        }

        // Siapkan data untuk insert (HANYA field yang ada di tabel)
        $insert_data = [
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'event_date' => $data['event_date'],
            'event_time' => $data['event_time'] ?? null,
            'location' => $data['location'],
            'is_published' => $data['is_published'] ?? 1,
            'created_at' => date('Y-m-d H:i:s')
        ];

        if (isset($data['image'])) {
            $insert_data['image'] = $data['image'];
        }

        return $this->db->insert($this->events_table, $insert_data);
    }

    public function update_event($id, $data, $file = null)
    {
        // Get existing event
        $existing_event = $this->get_event($id);
        
        // Upload gambar baru jika ada
        if ($file && !empty($file['name'])) {
            $upload = $this->upload_image($file, 'events');
            if ($upload['ok']) {
                $data['image'] = $upload['path'];
                // Delete old image if exists
                if ($existing_event->image && file_exists(FCPATH . $existing_event->image)) {
                    @unlink(FCPATH . $existing_event->image);
                }
            }
        }

        // Siapkan data untuk update
        $update_data = [
            'title' => $data['title'],
            'description' => $data['description'] ?? '',
            'event_date' => $data['event_date'],
            'event_time' => $data['event_time'] ?? null,
            'location' => $data['location'],
            'is_published' => $data['is_published'] ?? 1
        ];

        if (isset($data['image'])) {
            $update_data['image'] = $data['image'];
        }

        $this->db->where('id', $id);
        return $this->db->update($this->events_table, $update_data);
    }

    public function delete_event($id)
    {
        $event = $this->get_event($id);
        
        if ($event && $event->image && file_exists(FCPATH . $event->image)) {
            @unlink(FCPATH . $event->image);
        }
        
        return $this->db->where('id', $id)->delete($this->events_table);
    }

    // ==================== REGISTRATION CRUD ====================

    public function get_registrations($limit = null)
    {
        $this->db->order_by('created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit);
        }
        
        return $this->db->get($this->registrations_table)->result();
    }

    public function create_registration($data)
    {
        $insert_data = [
            'nama' => $data['nama'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'message' => $data['message'] ?? null,
            'status' => 'pending',
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        return $this->db->insert($this->registrations_table, $insert_data);
    }

    public function update_registration_status($id, $status)
    {
        return $this->db->where('id', $id)->update($this->registrations_table, [
            'status' => $status
        ]);
    }

    // ==================== CONFIG MANAGEMENT ====================

    public function update_config($data, $files = null)
    {
        $cfg = $this->get();

        // Handle hero background upload
        if (!empty($files['hero_bg']['name'])) {
            $upload = $this->upload_image($files['hero_bg'], 'hero');
            if ($upload['ok']) {
                $data['hero_bg'] = $upload['path'];
                // Delete old background if exists
                if ($cfg->hero_bg && file_exists(FCPATH . $cfg->hero_bg)) {
                    @unlink(FCPATH . $cfg->hero_bg);
                }
            }
        }

        // Handle JSON fields
        $json_fields = ['social_json', 'features_json', 'mission_json', 'slider_json'];
        foreach ($json_fields as $field) {
            if (isset($data[$field]) && is_array($data[$field])) {
                $data[$field] = json_encode($data[$field]);
            }
        }

        $data['updated_at'] = date('Y-m-d H:i:s');

        if ($cfg) {
            return $this->db->where('id', $this->pk)->update($this->table, $data);
        } else {
            $data['id'] = $this->pk;
            $data['created_at'] = date('Y-m-d H:i:s');
            return $this->db->insert($this->table, $data);
        }
    }

    // ==================== FILE UPLOAD ====================

    private function upload_image($file, $folder)
    {
        $upload_path = FCPATH . "uploads/landing/{$folder}";
        if (!is_dir($upload_path)) {
            @mkdir($upload_path, 0755, true);
        }
        
        $config = [
            'upload_path'   => $upload_path,
            'allowed_types' => 'jpg|jpeg|png|webp|gif',
            'max_size'      => 5120,
            'encrypt_name'  => TRUE
        ];
        
        $this->load->library('upload', $config);
        
        $_FILES['userfile'] = $file;
        
        if ($this->upload->do_upload('userfile')) {
            $ud = $this->upload->data();
            unset($_FILES['userfile']);
            return [
                'ok' => true, 
                'path' => "uploads/landing/{$folder}/" . $ud['file_name']
            ];
        } else {
            unset($_FILES['userfile']);
            return [
                'ok' => false,
                'msg' => strip_tags($this->upload->display_errors())
            ];
        }
    }

    public function delete_bg()
    {
        $cfg = $this->get();
        if ($cfg->hero_bg && file_exists(FCPATH . $cfg->hero_bg)) {
            @unlink(FCPATH . $cfg->hero_bg);
        }
        
        return $this->db->where('id', $this->pk)->update($this->table, [
            'hero_bg' => null,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }
}