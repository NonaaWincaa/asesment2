<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelaporan extends MX_Controller {

    public function __construct()
    {
        parent::__construct();
    
        if (!$this->session->userdata('logged_in')) {
            $this->session->set_flashdata('error', 'Silakan login terlebih dahulu!');
            redirect('Auth');
        }
        $this->load->model('Pelaporan_model');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $user_id = $this->session->userdata('user_id');
        $data['title'] = 'Data Pelaporan';
        $data['pelaporan_list'] = $this->Pelaporan_model->get_all($user_id);
        
        $this->load->view('index', $data);
    }

    public function tambah()
    {
        $data['title'] = 'Tambah Pelaporan';
        $this->load->view('tambah', $data);
    }

    public function simpan()
    {
        $this->form_validation->set_rules('lokasi', 'Lokasi', 'required');
        $this->form_validation->set_rules('jumlah_kendaraan', 'Jumlah Kendaraan', 'required|numeric');
        $this->form_validation->set_rules('tingkat_pelanggaran', 'Tingkat Pelanggaran', 'required');
        $this->form_validation->set_rules('waktu', 'Waktu Kejadian', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->tambah();
        } else {
            $user_id = $this->session->userdata('user_id');
            
            $data = [
                'user_id' => $user_id,
                'lokasi' => $this->input->post('lokasi'),
                'jumlah_kendaraan' => $this->input->post('jumlah_kendaraan'),
                'tingkat_pelanggaran' => $this->input->post('tingkat_pelanggaran'),
                'waktu' => $this->input->post('waktu'),
                'deskripsi' => $this->input->post('deskripsi')
            ];

            if (!empty($_FILES['foto']['name'])) {
                $config['upload_path']   = './uploads/pelaporan/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg';
                $config['max_size']      = 2048;
                $config['file_name']     = 'pelaporan_' . time();

                if (!is_dir($config['upload_path'])) {
                    mkdir($config['upload_path'], 0777, true);
                }

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('foto')) {
                    $upload_data = $this->upload->data();
                    $data['foto'] = $upload_data['file_name'];
                }
            }

            if ($this->Pelaporan_model->insert($data)) {
                $this->session->set_flashdata('success', 'Laporan berhasil disimpan!');
            } else {
                $this->session->set_flashdata('error', 'Gagal menyimpan laporan.');
            }
            redirect('Pelaporan');
        }
    }

    public function edit($id)
    {
        $user_id = $this->session->userdata('user_id');
        $data['title'] = 'Edit Pelaporan';
        $data['item'] = $this->Pelaporan_model->get_by_id($id, $user_id);

        if (!$data['item']) {
            $this->session->set_flashdata('error', 'Data tidak ditemukan!');
            redirect('Pelaporan');
        }

        $this->load->view('edit', $data);
    }

    public function update()
    {
        $id = $this->input->post('id');
        $user_id = $this->session->userdata('user_id');

        $this->form_validation->set_rules('lokasi', 'Lokasi', 'required');
        $this->form_validation->set_rules('jumlah_kendaraan', 'Jumlah Kendaraan', 'required|numeric');
        $this->form_validation->set_rules('tingkat_pelanggaran', 'Tingkat Pelanggaran', 'required');
        $this->form_validation->set_rules('waktu', 'Waktu Kejadian', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->edit($id);
        } else {
            $data = [
                'lokasi' => $this->input->post('lokasi'),
                'jumlah_kendaraan' => $this->input->post('jumlah_kendaraan'),
                'tingkat_pelanggaran' => $this->input->post('tingkat_pelanggaran'),
                'waktu' => $this->input->post('waktu'),
                'deskripsi' => $this->input->post('deskripsi')
            ];

            if (!empty($_FILES['foto']['name'])) {
                $config['upload_path']   = './uploads/pelaporan/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg';
                $config['max_size']      = 2048;
                $config['file_name']     = 'pelaporan_' . time();

                $this->load->library('upload', $config);

                if ($this->upload->do_upload('foto')) {
                    $upload_data = $this->upload->data();
                    $data['foto'] = $upload_data['file_name'];
                    
                    $old_item = $this->Pelaporan_model->get_by_id($id, $user_id);
                    if ($old_item['foto'] && file_exists('./uploads/pelaporan/' . $old_item['foto'])) {
                        @unlink('./uploads/pelaporan/' . $old_item['foto']);
                    }
                }
            }

            if ($this->Pelaporan_model->update($id, $user_id, $data)) {
                $this->session->set_flashdata('success', 'Laporan berhasil diperbarui!');
            } else {
                $this->session->set_flashdata('error', 'Gagal memperbarui laporan.');
            }
            redirect('Pelaporan');
        }
    }

    public function hapus($id)
    {
        $user_id = $this->session->userdata('user_id');
        $item = $this->Pelaporan_model->get_by_id($id, $user_id);
        
        if ($item) {
            if ($item['foto'] && file_exists('./uploads/pelaporan/' . $item['foto'])) {
                @unlink('./uploads/pelaporan/' . $item['foto']);
            }
            if ($this->Pelaporan_model->delete($id, $user_id)) {
                $this->session->set_flashdata('success', 'Laporan berhasil dihapus!');
            } else {
                $this->session->set_flashdata('error', 'Gagal menghapus laporan.');
            }
        }
        redirect('Pelaporan');
    }
}
