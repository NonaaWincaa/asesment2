<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Auth/Auth_model');
        $this->load->library('jwt');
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

    public function login()
    {
        $input = $this->get_input();
        $username = isset($input['username']) ? $input['username'] : null;
        $password = isset($input['password']) ? $input['password'] : null;

        if (!$username || !$password) {
            return $this->response(['message' => 'Username and password are required'], 400);
        }

        $user = $this->Auth_model->check_login($username, $password);

        if ($user) {
            $token = $this->jwt->create([
                'user_id' => $user['id'],
                'username' => $user['username'],
                'nama' => $user['nama']
            ]);

            return $this->response([
                'message' => 'Login successful',
                'token' => $token,
                'user' => [
                    'id' => $user['id'],
                    'username' => $user['username'],
                    'nama' => $user['nama']
                ]
            ]);
        }

        return $this->response(['message' => 'Invalid credentials'], 401);
    }

    public function register()
    {
        $input = $this->get_input();
        
        $nama = isset($input['nama']) ? trim($input['nama']) : null;
        $username = isset($input['username']) ? trim($input['username']) : null;
        $password = isset($input['password']) ? $input['password'] : null;

        if (!$nama || !$username || !$password) {
            return $this->response(['message' => 'Nama, username, and password are required'], 400);
        }

        if (strlen($password) < 6) {
            return $this->response(['message' => 'Password must be at least 6 characters'], 400);
        }

        // Check if username already exists
        $existing_user = $this->db->get_where('users', ['username' => $username])->row();
        if ($existing_user) {
            return $this->response(['message' => 'Username already exists'], 409);
        }

        $data = [
            'nama' => $nama,
            'username' => $username,
            'password' => password_hash($password, PASSWORD_BCRYPT)
        ];

        if ($this->Auth_model->register($data)) {
            return $this->response(['message' => 'Registration successful'], 201);
        }

        return $this->response(['message' => 'Registration failed'], 500);
    }

    public function me()
    {
        $token = $this->jwt->get_token_from_request();
        $payload = $this->jwt->verify($token);

        if ($payload) {
            return $this->response(['user' => $payload]);
        }

        return $this->response(['message' => 'Unauthorized'], 401);
    }
}
