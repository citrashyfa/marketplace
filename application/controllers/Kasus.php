<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kasus extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'form', 'text', 'html']); 
        $this->load->library(['session', 'upload', 'form_validation']); 
        date_default_timezone_set('Asia/Jakarta');

        // ==========================================================
        // TAMBAHAN: HITUNG PESANAN BARU UNTUK NOTIFIKASI ADMIN
        // ==========================================================
        $pesanan_baru = $this->db->where_in('status', ['Belum Bayar', 'Menunggu Verifikasi'])->get('pesanan')->num_rows();
        
        // Kirim variabel ke seluruh view
        $this->load->vars(['notif_pesanan' => $pesanan_baru]);
    }

    // ==========================================
    // --- KHUSUS KEAMANAN (PROTEKSI) ---
    // ==========================================

    private function wajib_login() {
        if (!$this->session->userdata('user_id')) {
            $this->session->set_flashdata('error', 'Login dulu yuk! ✨');
            redirect('kasus/login_customer');
        }
    }

    private function wajib_admin() {
        if ($this->session->userdata('role') !== 'admin') {
            $this->session->set_flashdata('error', 'Area Terlarang! Khusus Admin. 🤫');
            redirect('kasus');
        }
    }

    // ==========================================
    // --- AUTHENTICATION (DAFTAR & LOGIN) ---
    // ==========================================

    public function login_customer() { 
        if($this->session->userdata('user_id')) redirect('kasus');
        $this->load->view('v_login_customer'); 
    }

    public function daftar() {
        if($this->session->userdata('user_id')) redirect('kasus');
        $this->load->view('v_daftar'); 
    }

    public function proses_daftar() {
        $pass = $this->input->post('password');
        $conf = $this->input->post('confirm_password');

        if($pass !== $conf) {
            $this->session->set_flashdata('error', 'Password dan Konfirmasi Password tidak cocok!');
            redirect('kasus/daftar');
            return;
        }

        $fields = $this->db->list_fields('pelanggan');
        
        // --- FIX OTOMATIS: Cek jika kolom status belum ada ---
        if (!in_array('status', $fields)) {
            $this->db->query("ALTER TABLE pelanggan ADD COLUMN status ENUM('Aktif', 'Diblokir') DEFAULT 'Aktif'");
        }

        $kolom_nama = in_array('nama_pembeli', $fields) ? 'nama_pembeli' : (in_array('nama_pelanggan', $fields) ? 'nama_pelanggan' : 'nama');
        $kolom_wa   = in_array('whatsapp', $fields) ? 'whatsapp' : 'telp_penerima';
        $kolom_almt = in_array('alamat_lengkap', $fields) ? 'alamat_lengkap' : 'alamat';

        $data = [
            $kolom_nama => $this->input->post('nama'), 
            'username'  => $this->input->post('username'),
            'password'  => $pass,
            $kolom_wa   => $this->input->post('whatsapp'),
            $kolom_almt => $this->input->post('alamat'),
            'status'    => 'Aktif' // Default status aktif
        ];

        if($this->db->insert('pelanggan', $data)) {
            $this->session->set_flashdata('success', 'Akun berhasil dibuat! Silakan login. ✨');
            redirect('kasus/login_customer');
        } else {
            $this->session->set_flashdata('error', 'Gagal daftar, coba lagi ya.');
            redirect('kasus/daftar');
        }
    }

    public function proses_login_customer() {
        $user = $this->input->post('username');
        $pass = $this->input->post('password');
        
        $cek_admin = $this->db->get_where('admin', ['username' => $user, 'password' => $pass])->row();
        if ($cek_admin) {
            $this->session->set_userdata([
                'user_id' => $cek_admin->id_admin,
                'nama'    => $cek_admin->nama_lengkap,
                'role'    => 'admin'
            ]);
            redirect('kasus/admin_dashboard');
            return;
        } 
        
        $cek_user = $this->db->get_where('pelanggan', ['username' => $user, 'password' => $pass])->row();
        if ($cek_user) {
            // CEK APAKAH USER DIBLOKIR
            if(isset($cek_user->status) && $cek_user->status == 'Diblokir') {
                $this->session->set_flashdata('error', 'Maaf, akun Anda sedang diblokir. Silakan hubungi admin. 🔒');
                redirect('kasus/login_customer');
                return;
            }

            $id_key   = isset($cek_user->id_pelanggan) ? 'id_pelanggan' : (isset($cek_user->id) ? 'id' : 'id_pelanggan');
            $nama_val = $cek_user->nama_pembeli ?? $cek_user->nama_pelanggan ?? $cek_user->nama ?? $cek_user->username;
            $wa_val   = $cek_user->whatsapp ?? $cek_user->telp_penerima ?? '';
            $almt_val = $cek_user->alamat_lengkap ?? $cek_user->alamat ?? '';

            $this->session->set_userdata([
                'user_id'  => $cek_user->$id_key,
                'nama'     => $nama_val,
                'role'     => 'pembeli',
                'whatsapp' => $wa_val,
                'alamat'   => $almt_val
            ]);
            redirect('kasus');
        } else {
            $this->session->set_flashdata('error', 'Username/Password salah!');
            redirect('kasus/login_customer');
        }
    }

    public function logout() { 
        $this->session->sess_destroy(); 
        redirect('kasus'); 
    }

    // ==========================================
    // --- PROFIL & KATALOG ---
    // ==========================================

    public function index() {
        $data['judul'] = "Citra Boutique | Premium Gallery";
        $data['produk'] = $this->db->get('produk_kasus')->result();
        $this->load->view('v_index', $data);
    }

    public function detail($id) {
        $data['produk'] = $this->db->get_where('produk_kasus', ['id' => $id])->row();
        
        $data['ulasan'] = $this->db->order_by('id_ulasan', 'DESC')
                                    ->get_where('ulasan', ['id_produk' => $id])
                                    ->result();
                                    
        if (!$data['produk']) { redirect('kasus'); }
        $this->load->view('v_detail', $data);
    }

    public function profil() {
        $this->wajib_login();
        $user_id = $this->session->userdata('user_id');
        $role = $this->session->userdata('role');
        
        if ($role == 'admin') {
            $data['user'] = $this->db->get_where('admin', ['id_admin' => $user_id])->row();
        } else {
            $fields = $this->db->list_fields('pelanggan');
            $id_col = in_array('id_pelanggan', $fields) ? 'id_pelanggan' : 'id';
            $data['user'] = $this->db->get_where('pelanggan', [$id_col => $user_id])->row();
        }
        $this->load->view('v_profil', $data);
    }

    // ==========================================
    // --- KERANJANG & TRANSAKSI ---
    // ==========================================

    public function keranjang() {
        $this->wajib_login();
        $data['isi'] = $this->session->userdata('keranjang') ?? [];
        $this->load->view('v_keranjang', $data);
    }

    public function tambah_ke_keranjang($id) {
        $this->wajib_login();
        $produk = $this->db->get_where('produk_kasus', ['id' => $id])->row();
        if(!$produk) { redirect('kasus'); }
        
        $keranjang = $this->session->userdata('keranjang') ?? [];
        $harga_final = $produk->harga;
        if($produk->diskon > 0) { 
            $harga_final = $produk->harga - ($produk->harga * $produk->diskon/100); 
        }
        
        $ukuran = $this->input->post('ukuran') ?? 'All Size';
        $cart_id = $id . '_' . str_replace(' ', '', $ukuran);

        $keranjang[$cart_id] = [
            'id'     => $produk->id,
            'nama'   => $produk->judul_kasus,
            'harga'  => $harga_final,
            'foto'   => $produk->foto,
            'jumlah' => isset($keranjang[$cart_id]) ? $keranjang[$cart_id]['jumlah'] + 1 : 1,
            'ukuran' => $ukuran
        ];
        
        $this->session->set_userdata('keranjang', $keranjang);
        $this->session->set_flashdata('success', 'Berhasil ditambah ke keranjang! 🛍️');
        redirect('kasus/keranjang');
    }

    public function hapus_keranjang($id) {
        $keranjang = $this->session->userdata('keranjang');
        unset($keranjang[$id]);
        $this->session->set_userdata('keranjang', $keranjang);
        redirect('kasus/keranjang');
    }

    public function cek_voucher() {
        $kode = $this->input->post('kode_voucher');
        $voucher = $this->db->get_where('voucher', ['kode_voucher' => $kode, 'status' => 'Aktif'])->row();

        if($voucher) {
            $data_v = ['kode' => $kode, 'potongan' => $voucher->potongan];
            $this->session->set_userdata('diskon_voucher', $data_v);
            $this->session->set_flashdata('success', 'Voucher Berhasil Dipasang! ✨');
        } else {
            $this->session->set_flashdata('error', 'Maaf, Voucher tidak valid atau sudah expired.');
        }
        redirect('kasus/keranjang');
    }

    public function checkout() {
        $this->wajib_login();
        $data['isi'] = $this->session->userdata('keranjang') ?? [];
        if (empty($data['isi'])) { redirect('kasus/keranjang'); }
        
        $data['judul'] = "Checkout | Citra Boutique";
        $this->load->view('v_checkout', $data);
    }

    public function simpan_pesanan() {
        $this->wajib_login();
        
        $data_simpan = [
            'id_pelanggan'      => $this->session->userdata('user_id'),
            'nama_pembeli'      => $this->input->post('nama_pembeli'),
            'telp_penerima'     => $this->input->post('telp_penerima'),
            'alamat_lengkap'    => $this->input->post('alamat_lengkap'),
            'barang_teks'       => $this->input->post('barang_teks'),
            'total_akhir'       => $this->input->post('total_akhir'),
            'metode_pembayaran' => $this->input->post('metode_pembayaran') ?? 'Transfer',
            'tanggal'           => date('Y-m-d H:i:s'),
            'status'            => 'Belum Bayar'
        ];
        
        if($this->db->insert('pesanan', $data_simpan)) {
            $this->session->unset_userdata('keranjang');
            $this->session->unset_userdata('diskon_voucher'); 
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal menyimpan ke database.']);
        }
    }

    public function pesanan_saya($status = 'semua') {
        $this->wajib_login();
        $id_pembeli = $this->session->userdata('user_id');
        $this->db->where('id_pelanggan', $id_pembeli); 
        
        if ($status !== 'semua') {
            $status_db = str_replace('_', ' ', $status);
            $this->db->where('status', $status_db);
        } else {
            $this->db->where_in('status', ['Belum Bayar', 'Menunggu Verifikasi', 'Sedang Dikemas', 'Dikirim', 'Dibatalkan']);
        }
        
        $data['pesanan'] = $this->db->order_by('id', 'DESC')->get('pesanan')->result();
        $data['status_aktif'] = $status;
        $this->load->view('v_pesanan_saya', $data);
    }

    public function detail_pesanan($id) {
        $this->wajib_login();
        $data['p'] = $this->db->get_where('pesanan', ['id' => $id])->row();
        
        if(!$data['p']) { show_404(); }
        $this->load->view('v_detail_pesanan', $data);
    }

    public function riwayat_pesanan() {
        $this->wajib_login();
        $id_pembeli = $this->session->userdata('user_id');
        
        $data['riwayat'] = $this->db->order_by('id', 'DESC')
                                    ->get_where('pesanan', [
                                        'id_pelanggan' => $id_pembeli,
                                        'status' => 'Selesai'
                                    ])->result();
                                    
        $this->load->view('v_riwayat_pesanan', $data);
    }

    public function upload_pembayaran() {
        $this->wajib_login();
        $id_pesanan = $this->input->post('id_pesanan');
        
        if (!is_dir('./uploads/')) { mkdir('./uploads/', 0777, TRUE); }
        
        $config['upload_path']   = './uploads/';
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size']      = 2048;
        $config['file_name']     = 'bukti_' . $id_pesanan . '_' . time();
        
        $this->upload->initialize($config);
        
        if ($this->upload->do_upload('bukti')) {
            $file = $this->upload->data();
            $this->db->update('pesanan', [
                'bukti_transfer' => $file['file_name'], 
                'status' => 'Menunggu Verifikasi'
            ], ['id' => $id_pesanan]);
            $this->session->set_flashdata('success', 'Bukti berhasil dikirim! ✨');
        } else {
            $this->session->set_flashdata('error', 'Gagal upload: ' . $this->upload->display_errors());
        }
        redirect('kasus/pesanan_saya');
    }

    public function kirim_ulasan() {
        $this->wajib_login();
        
        $data = [
            'id_pesanan'   => $this->input->post('id_pesanan'),
            'id_produk'    => $this->input->post('id_produk'), 
            'nama_pembeli' => $this->session->userdata('nama'),
            'rating'       => $this->input->post('rating'),
            'komentar'     => $this->input->post('komentar'),
            'tanggal'      => date('Y-m-d H:i:s')
        ];
        
        if($this->db->insert('ulasan', $data)) {
            $this->session->set_flashdata('success', 'Ulasan kamu sangat berharga bagi kami! ❤️');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengirim ulasan.');
        }
        redirect('kasus/riwayat_pesanan');
    }

    public function batal_pesanan($id) {
        $this->wajib_login();
        $cek = $this->db->get_where('pesanan', ['id' => $id, 'id_pelanggan' => $this->session->userdata('user_id')])->row();
        
        if($cek && ($cek->status == 'Belum Bayar' || $cek->status == 'Menunggu Verifikasi')) {
            $this->db->update('pesanan', ['status' => 'Dibatalkan'], ['id' => $id]);
            $this->session->set_flashdata('success', 'Pesanan berhasil dibatalkan. 🥺');
        } else {
            $this->session->set_flashdata('error', 'Pesanan tidak bisa dibatalkan karena sudah diproses.');
        }
        redirect('kasus/pesanan_saya');
    }

    // ==========================================
    // --- ADMIN PANEL ---
    // ==========================================

    public function admin_dashboard() {
        $this->wajib_admin();
        $data['total_duit'] = $this->db->select_sum('total_akhir')->get_where('pesanan', ['status' => 'Selesai'])->row()->total_akhir ?? 0;
        $data['jml_produk'] = $this->db->count_all('produk_kasus');
        $data['jml_order']  = $this->db->count_all('pesanan');
        
        $data['grafik_penjualan'] = $this->db->query("SELECT DATE(tanggal) as tgl, SUM(total_akhir) as total FROM pesanan WHERE status='Selesai' GROUP BY DATE(tanggal) ORDER BY tgl DESC LIMIT 7")->result();
        
        $data['pesanan_terbaru'] = $this->db->order_by('id', 'DESC')->limit(10)->get('pesanan')->result();
        
        // --- TAMBAHAN UNTUK LIST PELANGGAN ROYAL DI DASHBOARD ---
        $fields = $this->db->list_fields('pelanggan');
        $id_col = in_array('id_pelanggan', $fields) ? 'id_pelanggan' : 'id';
        $this->db->select("pelanggan.*, (SELECT SUM(total_akhir) FROM pesanan WHERE pesanan.id_pelanggan = pelanggan.$id_col AND status = 'Selesai') as total_belanja");
        $this->db->order_by('total_belanja', 'DESC');
        $data['pelanggan_royal'] = $this->db->limit(5)->get('pelanggan')->result();
        
        $this->load->view('v_admin_dashboard', $data);
    }

    public function admin_produk() {
        $this->wajib_admin();
        $data['produk'] = $this->db->order_by('id', 'DESC')->get('produk_kasus')->result();
        $this->load->view('v_admin_produk', $data);
    }

    public function tambah_produk() {
        $this->wajib_admin();
        $foto_name = 'default.jpg';
        
        if (!empty($_FILES['foto_upload']['name'])) {
            $config['upload_path']   = './assets/images/';
            $config['allowed_types'] = 'jpg|jpeg|png';
            $this->upload->initialize($config);
            if ($this->upload->do_upload('foto_upload')) {
                $file = $this->upload->data();
                $foto_name = $file['file_name'];
            }
        } else {
            $foto_name = $this->input->post('foto');
        }

        $data = [
            'judul_kasus' => $this->input->post('judul_kasus'),
            'harga'        => $this->input->post('harga'),
            'diskon'       => $this->input->post('diskon') ?? 0,
            'ukuran'       => $this->input->post('ukuran'), 
            'deskripsi'   => $this->input->post('deskripsi'),
            'foto'         => $foto_name
        ];

        $this->db->insert('produk_kasus', $data);
        $this->session->set_flashdata('success', 'Produk berhasil ditambahkan! 👗');
        redirect('kasus/admin_produk');
    }

    public function edit_produk($id) {
        $this->wajib_admin();
        $data['p'] = $this->db->get_where('produk_kasus', ['id' => $id])->row();
        if (!$data['p']) redirect('kasus/admin_produk');
        $this->load->view('v_edit_produk', $data);
    }

    public function proses_edit_produk() {
        $this->wajib_admin();
        $id = $this->input->post('id');
        
        $data = [
            'judul_kasus' => $this->input->post('judul_kasus'),
            'harga'        => $this->input->post('harga'),
            'diskon'       => $this->input->post('diskon') ?? 0,
            'ukuran'       => $this->input->post('ukuran'), 
            'deskripsi'   => $this->input->post('deskripsi'),
            'foto'         => $this->input->post('foto')
        ];

        $this->db->where('id', $id);
        if($this->db->update('produk_kasus', $data)) {
            $this->session->set_flashdata('success', 'Perubahan produk berhasil disimpan! ✨');
        } else {
            $this->session->set_flashdata('error', 'Gagal update produk.');
        }
        redirect('kasus/admin_produk');
    }

    public function hapus_produk($id) {
        $this->wajib_admin();
        $this->db->delete('ulasan', ['id_produk' => $id]);
        $this->db->delete('produk_kasus', ['id' => $id]);
        $this->session->set_flashdata('success', 'Produk dihapus.');
        redirect('kasus/admin_produk');
    }

    public function admin_laporan() {
        $this->wajib_admin();
        $this->db->select('*, alamat_lengkap AS alamat_penerima'); 
        $data['laporan'] = $this->db->order_by('id', 'DESC')->get('pesanan')->result();
        
        $this->load->view('v_admin_laporan', $data);
    }

    public function export_laporan() {
        $this->wajib_admin();
        $data = $this->db->get('pesanan')->result();
        
        header("Content-type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=Laporan_Penjualan_CitraBoutique.xls");
        
        echo "ID\tTanggal\tPembeli\tTotal\tStatus\n";
        foreach($data as $l) {
            echo "$l->id\t$l->tanggal\t$l->nama_pembeli\t$l->total_akhir\t$l->status\n";
        }
    }

    // --- FIX: EXPORT EXCEL PELANGGAN (Disederhanakan Path-nya) ---
    public function export_excel() {
        $this->wajib_admin();
        $data['pelanggan'] = $this->db->get('pelanggan')->result();
        // Langsung panggil ke folder views tanpa folder 'kasus/' agar aman
        $this->load->view('v_excel_pelanggan', $data);
    }

    public function update_status_pesanan($id, $status_baru) {
        $this->wajib_login();
        $status_final = urldecode($status_baru);
        
        $this->db->update('pesanan', ['status' => $status_final], ['id' => $id]);
        
        if ($this->session->userdata('role') == 'admin') {
            $this->session->set_flashdata('success', 'Status pesanan berhasil diupdate menjadi ' . $status_final);
            redirect('kasus/admin_laporan'); 
        } else {
            $this->session->set_flashdata('success', 'Terima kasih! Pesanan sudah kamu terima. ✨');
            redirect('kasus/riwayat_pesanan');
        }
    }

    // ==========================================
    // --- BARU: MANAJEMEN USER (ADMIN) ---
    // ==========================================
    public function admin_users() {
        $this->wajib_admin();
        
        // Identifikasi kolom ID secara dinamis
        $fields = $this->db->list_fields('pelanggan');
        $id_col = in_array('id_pelanggan', $fields) ? 'id_pelanggan' : 'id';

        // Query Utama: Ambil pelanggan + Hitung Pesanan
        $this->db->select("pelanggan.*");
        // Subquery untuk menghitung total order (semua status)
        $this->db->select("(SELECT COUNT(*) FROM pesanan WHERE pesanan.id_pelanggan = pelanggan.$id_col) as total_order");
        // Subquery untuk menghitung total nominal belanja (hanya yang sudah Selesai)
        $this->db->select("(SELECT SUM(total_akhir) FROM pesanan WHERE pesanan.id_pelanggan = pelanggan.$id_col AND status = 'Selesai') as total_belanja");
        
        $this->db->from('pelanggan');
        $data['users'] = $this->db->get()->result();
        
        $this->load->view('v_admin_users', $data);
    }

    // --- FITUR BARU: EDIT USER ---
    public function edit_user($id) {
        $this->wajib_admin();
        $fields = $this->db->list_fields('pelanggan');
        $id_col = in_array('id_pelanggan', $fields) ? 'id_pelanggan' : 'id';
        
        $data['u'] = $this->db->get_where('pelanggan', [$id_col => $id])->row();
        if (!$data['u']) redirect('kasus/admin_users');
        
        $this->load->view('v_edit_user', $data);
    }

    // --- FITUR BARU: PROSES EDIT USER ---
    public function proses_edit_user() {
        $this->wajib_admin();
        $id = $this->input->post('id');
        
        $fields = $this->db->list_fields('pelanggan');
        $id_col   = in_array('id_pelanggan', $fields) ? 'id_pelanggan' : 'id';
        $nama_col = in_array('nama_pembeli', $fields) ? 'nama_pembeli' : (in_array('nama_pelanggan', $fields) ? 'nama_pelanggan' : 'nama');
        $wa_col   = in_array('whatsapp', $fields) ? 'whatsapp' : 'telp_penerima';
        $almt_col = in_array('alamat_lengkap', $fields) ? 'alamat_lengkap' : 'alamat';

        $data = [
            $nama_col => $this->input->post('nama'),
            $wa_col   => $this->input->post('whatsapp'),
            $almt_col => $this->input->post('alamat')
        ];

        $this->db->where($id_col, $id);
        if($this->db->update('pelanggan', $data)) {
            $this->session->set_flashdata('success', 'Data pelanggan berhasil diperbarui! ✨');
        }
        redirect('kasus/admin_users');
    }

    // --- FITUR BARU: BLOKIR/AKTIFKAN USER ---
    public function status_user($id, $status) {
        $this->wajib_admin();
        $fields = $this->db->list_fields('pelanggan');
        $id_col = in_array('id_pelanggan', $fields) ? 'id_pelanggan' : 'id';

        $this->db->update('pelanggan', ['status' => $status], [$id_col => $id]);
        
        $msg = ($status == 'Diblokir') ? 'User berhasil diblokir! 🔒' : 'User aktif kembali! ✨';
        $this->session->set_flashdata('success', $msg);
        redirect('kasus/admin_users');
    }

    public function hapus_user($id) {
        $this->wajib_admin();
        $fields = $this->db->list_fields('pelanggan');
        $id_col = in_array('id_pelanggan', $fields) ? 'id_pelanggan' : 'id';

        $this->db->delete('pelanggan', [$id_col => $id]);
        $this->session->set_flashdata('success', 'Pelanggan berhasil dihapus.');
        redirect('kasus/admin_users');
    }

    // ==========================================
    // --- BARU: MANAJEMEN VOUCHER (ADMIN) ---
    // ==========================================
    public function admin_voucher() {
        $this->wajib_admin();
        $fields = $this->db->list_fields('voucher');
        $id_v = in_array('id_voucher', $fields) ? 'id_voucher' : 'id';
        $data['vouchers'] = $this->db->order_by($id_v, 'DESC')->get('voucher')->result();
        $this->load->view('v_admin_voucher', $data);
    }

    public function tambah_voucher() {
        $this->wajib_admin();
        $data = [
            'kode_voucher' => strtoupper($this->input->post('kode_voucher')),
            'potongan'     => $this->input->post('potongan'),
            'status'       => 'Aktif'
        ];
        $this->db->insert('voucher', $data);
        $this->session->set_flashdata('success', 'Voucher baru berhasil dibuat!');
        redirect('kasus/admin_voucher');
    }

    // --- FITUR BARU: SIMPAN/EDIT VOUCHER ---
    public function simpan_voucher() {
        $this->wajib_admin();
        $id = $this->input->post('id'); 
        
        $data = [
            'kode_voucher' => strtoupper($this->input->post('kode_voucher')),
            'potongan'     => $this->input->post('potongan')
        ];

        $fields = $this->db->list_fields('voucher');
        $id_v = in_array('id_voucher', $fields) ? 'id_voucher' : 'id';

        if (!empty($id)) {
            // Update Voucher
            $this->db->where($id_v, $id);
            $this->db->update('voucher', $data);
            $this->session->set_flashdata('success', 'Voucher berhasil diperbarui! ✨');
        } else {
            // Tambah Voucher Baru
            $data['status'] = 'Aktif';
            $this->db->insert('voucher', $data);
            $this->session->set_flashdata('success', 'Voucher baru berhasil ditambahkan! 👗');
        }
        redirect('kasus/admin_voucher');
    }

    public function ubah_status_voucher($id, $status) {
        $this->wajib_admin();
        $fields = $this->db->list_fields('voucher');
        $id_v = in_array('id_voucher', $fields) ? 'id_voucher' : 'id';
        
        // Decode status dari URL (karena ada kemungkinan spasi/karakter khusus)
        $status_baru = urldecode($status);

        $this->db->update('voucher', ['status' => $status_baru], [$id_v => $id]);
        $this->session->set_flashdata('success', 'Status voucher berhasil diubah menjadi ' . $status_baru);
        redirect('kasus/admin_voucher');
    }

    public function hapus_voucher($id) {
        $this->wajib_admin();
        $fields = $this->db->list_fields('voucher');
        $id_v = in_array('id_voucher', $fields) ? 'id_voucher' : 'id';
        $this->db->delete('voucher', [$id_v => $id]);
        $this->session->set_flashdata('success', 'Voucher berhasil dihapus.');
        redirect('kasus/admin_voucher');
    }
}