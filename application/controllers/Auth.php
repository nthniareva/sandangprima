<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model(['User_model', 'Pelanggan_model']);
    }

    public function login($ctx = null)
    {
        $allowedCtx = ['admin', 'produksi', 'pelanggan'];
        if ($ctx !== null) {
            $ctx = strtolower((string) $ctx);
            if (!in_array($ctx, $allowedCtx, TRUE)) {
                show_404();
            }
        }

        $redirect = $this->input->get('redirect', TRUE);
        if (!$redirect) {
            $redirect = $this->input->post('redirect', TRUE);
        }

        $isGenericLoginPage = ($ctx === null);
        $isPost = ($this->input->method() === 'post');

        if (is_logged_in() && !($isGenericLoginPage && !$isPost)) {
            if ($redirect && is_pelanggan() && strpos($redirect, 'http') !== 0) {
                redirect($redirect);
            }
            redirect_by_role(get_role());
        }
        $data = ['title' => 'Login — Vaelnath', 'error' => ''];
        $data['redirect'] = $redirect;
        $data['ctx'] = $ctx;

        if ($this->input->method() === 'post') {
            $identity = $this->input->post('identity', TRUE);
            if (!$identity) {
                $identity = $this->input->post('email', TRUE);
            }
            $password = $this->input->post('password', TRUE);
            $postedCtx = strtolower((string) $this->input->post('ctx', TRUE));
            if ($ctx === null && in_array($postedCtx, $allowedCtx, TRUE)) {
                $ctx = $postedCtx;
                $data['ctx'] = $ctx;
            }

            $user = $this->User_model->get_by_identity($identity);
            if ($user && $this->User_model->verify_password($password, $user->password)) {
                if ($ctx !== null && $ctx !== $user->role) {
                    $data['error'] = 'Role login tidak sesuai dengan akun. Gunakan halaman login sesuai role akun.';
                    $this->load->view('auth/login', $data);
                    return;
                }
                $this->User_model->touch_last_login($user->id_user);
                $this->session->set_userdata([
                    'logged_in' => TRUE,
                    'id_user' => $user->id_user,
                    'nama' => $user->nama,
                    'email' => $user->email,
                    'role' => $user->role,
                    'no_hp' => $user->no_hp,
                ]);
                // Simpan id_pelanggan jika role pelanggan
                if ($user->role === 'pelanggan') {
                    $pelanggan = $this->Pelanggan_model->get_by_user($user->id_user);
                    if ($pelanggan) {
                        $this->session->set_userdata('id_pelanggan', $pelanggan->id_pelanggan);
                    }
                }
                if ($redirect && $user->role === 'pelanggan' && strpos($redirect, 'http') !== 0) {
                    redirect($redirect);
                }
                redirect_by_role($user->role);
            } else {
                $data['error'] = 'Username/email atau password salah. Silakan coba lagi.';
            }
        }
        $this->load->view('auth/login', $data);
    }

    public function register()
    {
        if (is_logged_in())
            redirect_by_role(get_role());

        $data = ['title' => 'Daftar Akun — Vaelnath', 'error' => ''];

        if ($this->input->method() === 'post') {
            $this->form_validation->set_rules('nama', 'Nama', 'required|trim');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email|trim|is_unique[users.email]');
            $this->form_validation->set_rules('no_hp', 'No HP', 'required|trim');
            $this->form_validation->set_rules('alamat', 'Alamat', 'required|trim');
            $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
            $this->form_validation->set_rules('confirm_password', 'Konfirmasi Password', 'required|matches[password]');

            if ($this->form_validation->run()) {
                $id_user = $this->User_model->create([
                    'nama' => $this->input->post('nama', TRUE),
                    'email' => $this->input->post('email', TRUE),
                    'no_hp' => $this->input->post('no_hp', TRUE),
                    'password' => $this->input->post('password'),
                    'role' => 'pelanggan',
                ]);
                $this->Pelanggan_model->create([
                    'id_user' => $id_user,
                    'nama' => $this->input->post('nama', TRUE),
                    'email' => $this->input->post('email', TRUE),
                    'no_hp' => $this->input->post('no_hp', TRUE),
                    'alamat' => $this->input->post('alamat', TRUE),
                ]);
                $this->session->set_flashdata('success', 'Registrasi berhasil! Silakan login.');
                redirect('login');
            } else {
                $data['error'] = validation_errors('<div class="alert alert-danger">', '</div>');
            }
        }
        $this->load->view('auth/register', $data);
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('login');
    }
}

