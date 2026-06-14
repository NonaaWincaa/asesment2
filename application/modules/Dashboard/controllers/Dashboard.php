<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends MX_Controller {

    public function __construct()
    {
        parent::__construct();
       
        if (!$this->session->userdata('logged_in')) {
            $this->session->set_flashdata('error', 'Silakan login terlebih dahulu!');
            redirect('Auth');
        }
        $this->load->model('Dashboard_model');
    }

    public function index()
    {
        $user_id = $this->session->userdata('user_id');
        
        $data['title'] = 'Dashboard';
        $data['stats'] = $this->Dashboard_model->get_stats($user_id);
        $data['recent_data'] = $this->Dashboard_model->get_recent($user_id);

        $this->load->view('index', $data);
    }
}
