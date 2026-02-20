<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Load library dan helper yang diperlukan
        $this->load->helper('url');
        $this->load->database();
        $this->load->library('session');

        // SATPAM: Cek status login untuk semua halaman kecuali halaman login & proses login
        $target = $this->uri->segment(2);
        if($this->session->userdata('status') != "login" && $target != "" && $target != "proses_login"){
            redirect('admin');
        }
    }

    // 1. Halaman Login
    public function index() { 
        $this->load->view('v_login'); 
    }

    // 2. Proses Login dengan Session
    public function proses_login() {
        $user = $this->input->post('username');
        $pass = $this->input->post('password');

        if ($user == 'admin' && $pass == 'citra123') { 
            $data_session = array(
                'nama' => $user,
                'status' => "login"
            );
            $this->session->set_userdata($data_session);
            redirect('admin/dashboard'); 
        } else { 
            redirect('admin'); 
        }
    }

    // 3. Halaman Dashboard
    public function dashboard() {
        $data['produk'] = $this->db->get('produk_kasus')->result();
        $this->load->view('v_dashboard', $data);
    }

    // 4. Halaman Form Tambah Produk
    public function tambah() {
        $this->load->view('v_tambah_produk');
    }

    // 5. Proses Simpan Produk Baru
    public function simpan_produk() {
        $data = array(
            'judul_kasus' => $this->input->post('judul_kasus'),
            'harga'       => $this->input->post('harga'),
            'kategori'    => $this->input->post('kategori'),
            'foto'        => $this->input->post('foto')
        );
        $this->db->insert('produk_kasus', $data);
        $this->session->set_flashdata('pesan', 'Produk berhasil ditambahkan!');
        redirect('admin/dashboard');
    }

    // 6. Halaman Form Edit Produk
    public function edit($id) {
        $this->db->where('id', $id);
        $data['produk'] = $this->db->get('produk_kasus')->row();
        $this->load->view('v_edit_produk', $data);
    }

    // 7. Proses Update Produk
    public function proses_edit() {
        $id = $this->input->post('id');
        $data = array(
            'judul_kasus' => $this->input->post('judul_kasus'),
            'harga'       => $this->input->post('harga'),
            'kategori'    => $this->input->post('kategori'),
            'foto'        => $this->input->post('foto')
        );
        $this->db->where('id', $id);
        $this->db->update('produk_kasus', $data);
        $this->session->set_flashdata('pesan', 'Data produk berhasil diperbarui!');
        redirect('admin/dashboard');
    }

    // 8. Proses Hapus Produk
    public function hapus($id) {
        $this->db->where('id', $id);
        $this->db->delete('produk_kasus');
        $this->session->set_flashdata('pesan', 'Produk telah dihapus.');
        redirect('admin/dashboard');
    }

    // 9. Logout
    public function logout() {
        $this->session->sess_destroy();
        redirect('admin');
    }
}