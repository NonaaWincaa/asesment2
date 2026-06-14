<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelaporan extends CI_Controller {

    private $user_id;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('pelaporan/Pelaporan_model');
        $this->load->library('jwt');

        // Verify JWT
        $token = $this->jwt->get_token_from_request();
        $payload = $this->jwt->verify($token);

        if (!$payload) {
            $this->output
                 ->set_content_type('application/json')
                 ->set_status_header(401)
                 ->set_output(json_encode(['message' => 'Unauthorized']))
                 ->_display();
            exit;
        }

        $this->user_id = $payload->user_id;
    }

    private function response($data, $status = 200)
    {
        $this->output
             ->set_content_type('application/json')
             ->set_status_header($status)
             ->set_output(json_encode($data));
    }

    private function get_input()
    {
        $input = $this->input->post();
        if (empty($input)) {
            $input = json_decode($this->input->raw_input_stream, true);
        }
        return $input;
    }

    public function index()
    {
        $method = $this->input->method();

        if ($method === 'get') {
            $data = $this->Pelaporan_model->get_all($this->user_id);
            return $this->response($data);
        } 
        
        if ($method === 'post') {
            // When using FormData in React, CI3 populates $_POST
            $lokasi = $this->input->post('lokasi');
            $jumlah_kendaraan = $this->input->post('jumlah_kendaraan');
            $tingkat_pelanggaran = $this->input->post('tingkat_pelanggaran');
            $waktu = $this->input->post('waktu');
            $deskripsi = $this->input->post('deskripsi');

            // Fallback to JSON if POST is empty
            if (!$lokasi) {
                $input = json_decode($this->input->raw_input_stream, true);
                $lokasi = isset($input['lokasi']) ? $input['lokasi'] : null;
                $jumlah_kendaraan = isset($input['jumlah_kendaraan']) ? $input['jumlah_kendaraan'] : null;
                $tingkat_pelanggaran = isset($input['tingkat_pelanggaran']) ? $input['tingkat_pelanggaran'] : null;
                $waktu = isset($input['waktu']) ? $input['waktu'] : null;
                $deskripsi = isset($input['deskripsi']) ? $input['deskripsi'] : null;
            }
            
            // Format waktu for MySQL (from 2026-06-11T09:42 to 2026-06-11 09:42:00)
            if ($waktu) {
                $waktu = str_replace('T', ' ', $waktu);
                if (strlen($waktu) == 16) {
                    $waktu .= ':00';
                }
            }

            $data = [
                'user_id' => (int)$this->user_id,
                'lokasi' => $lokasi,
                'jumlah_kendaraan' => (int)$jumlah_kendaraan,
                'tingkat_pelanggaran' => $tingkat_pelanggaran,
                'waktu' => $waktu,
                'deskripsi' => $deskripsi
            ];

            if (!$data['lokasi'] || !$data['tingkat_pelanggaran'] || !$data['waktu']) {
                return $this->response(['message' => 'Required fields (lokasi, tingkat, waktu) are missing'], 400);
            }

            // Handle file upload
            if (!empty($_FILES['foto']['name'])) {
                $config['upload_path']   = './uploads/pelaporan/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg';
                $config['max_size']      = 2048;
                $config['file_name']     = 'pelaporan_' . time();

                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0777, true);
                }

                $this->load->library('upload', $config);
                $this->upload->initialize($config);

                if ($this->upload->do_upload('foto')) {
                    $upload_data_res = $this->upload->data();
                    $data['foto'] = $upload_data_res['file_name'];
                }
            }

            try {
                if ($this->Pelaporan_model->insert($data)) {
                    return $this->response(['message' => 'Report created successfully', 'id' => $this->db->insert_id()], 201);
                }
                
                $db_error = $this->db->error();
                return $this->response([
                    'message' => 'Failed to save to database', 
                    'error' => $db_error['message']
                ], 500);
            } catch (Exception $e) {
                return $this->response(['message' => $e->getMessage()], 500);
            }
        }
    }

    public function detail($id)
    {
        $method = $this->input->method();
        $item = $this->Pelaporan_model->get_by_id($id, $this->user_id);

        if (!$item) {
            return $this->response(['message' => 'Report not found'], 404);
        }

        if ($method === 'get') {
            return $this->response($item);
        }

        if ($method === 'post' || $method === 'put' || $method === 'patch') {
            $input = $this->get_input();
            $update_data = [];
            
            $fields = ['lokasi', 'jumlah_kendaraan', 'tingkat_pelanggaran', 'waktu', 'deskripsi'];
            foreach ($fields as $field) {
                if (isset($input[$field])) {
                    $update_data[$field] = $input[$field];
                }
            }
            
            // Handle file upload
            if (!empty($_FILES['foto']['name'])) {
                $config['upload_path']   = './uploads/pelaporan/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg';
                $config['max_size']      = 2048;
                $config['file_name']     = 'pelaporan_' . time();

                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0777, true);
                }

                $this->load->library('upload', $config);
                $this->upload->initialize($config);

                if ($this->upload->do_upload('foto')) {
                    $upload_data_res = $this->upload->data();
                    $update_data['foto'] = $upload_data_res['file_name'];
                    
                    if ($item['foto'] && file_exists('./uploads/pelaporan/' . $item['foto'])) {
                        @unlink('./uploads/pelaporan/' . $item['foto']);
                    }
                }
            }
            
            if (empty($update_data)) {
                 return $this->response(['message' => 'No data to update'], 400);
            }

            if ($this->Pelaporan_model->update($id, $this->user_id, $update_data)) {
                return $this->response(['message' => 'Report updated successfully']);
            }
            return $this->response(['message' => 'Failed to update report'], 500);
        }

        if ($method === 'delete') {
            if ($item['foto'] && file_exists('./uploads/pelaporan/' . $item['foto'])) {
                @unlink('./uploads/pelaporan/' . $item['foto']);
            }
            if ($this->Pelaporan_model->delete($id, $this->user_id)) {
                return $this->response(['message' => 'Report deleted successfully']);
            }
            return $this->response(['message' => 'Failed to delete report'], 500);
        }
    }
}
