<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Voucher Manager | Citra Admin</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-color: #bc5e5e; /* Warna Maroon/Rose Dashboard */
            --secondary-color: #f8eeee;
            --accent-color: #d63384;
            --text-dark: #2d3436;
            --bg-light: #f9f9fb;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--bg-light);
            margin: 0;
            color: var(--text-dark);
        }

        /* Header Styles */
        .admin-header {
            background: linear-gradient(135deg, var(--primary-color) 0%, #a64d4d 100%);
            padding: 20px 40px;
            color: white;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .header-title {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .header-title i { font-size: 24px; }
        .header-title h2 { margin: 0; font-weight: 600; letter-spacing: 0.5px; }

        .btn-back {
            background: rgba(255,255,255,0.2);
            color: white;
            text-decoration: none;
            padding: 8px 18px;
            border-radius: 30px;
            font-size: 14px;
            transition: 0.3s;
            border: 1px solid rgba(255,255,255,0.3);
        }

        .btn-back:hover { background: white; color: var(--primary-color); }

        /* Content Layout */
        .container {
            padding: 40px;
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        .card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        .card-title {
            font-weight: 700;
            font-size: 18px;
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--primary-color);
        }

        /* Form Styles */
        .form-group { margin-bottom: 20px; }
        label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 8px; color: #636e72; }
        
        input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #eee;
            border-radius: 12px;
            box-sizing: border-box;
            font-family: inherit;
            transition: 0.3s;
        }

        input:focus { border-color: var(--primary-color); outline: none; background: #fffcfc; }

        .btn-save {
            width: 100%;
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-save:hover { background: #a64d4d; transform: translateY(-2px); box-shadow: 0 5px 15px rgba(188, 94, 94, 0.3); }
        
        .btn-cancel {
            display: none; /* Muncul hanya saat mode edit */
            width: 100%;
            background: #eee;
            color: #666;
            border: none;
            padding: 10px;
            border-radius: 12px;
            margin-top: 10px;
            cursor: pointer;
            font-weight: 600;
        }

        /* Table Styles */
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; padding: 15px; color: #b2bec3; font-size: 13px; text-transform: uppercase; border-bottom: 1px solid #eee; }
        td { padding: 20px 15px; border-bottom: 1px solid #f8f9fa; }

        .voucher-code {
            font-family: 'Courier New', monospace;
            font-weight: 700;
            color: var(--primary-color);
            background: var(--secondary-color);
            padding: 5px 12px;
            border-radius: 8px;
            border: 1px dashed var(--primary-color);
        }

        .amount { font-weight: 700; color: #2d3436; font-size: 16px; }

        .status-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-aktif { background: #e3f9e5; color: #1f9d55; }
        .status-non { background: #ffeaa7; color: #d39e00; }

        /* Action Buttons */
        .action-btns { display: flex; gap: 8px; }
        .btn-icon {
            width: 35px;
            height: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            text-decoration: none;
            transition: 0.3s;
            font-size: 14px;
        }

        .btn-edit { background: #eef2ff; color: #4361ee; }
        .btn-status { background: #fff9db; color: #f59f00; }
        .btn-delete { background: #fff5f5; color: #fa5252; }

        .btn-icon:hover { transform: scale(1.1); }

        /* Alert Styles */
        .alert {
            padding: 15px 25px;
            border-radius: 15px;
            margin-bottom: 30px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-success { background: #e3f9e5; color: #1f9d55; border-left: 5px solid #1f9d55; }
    </style>
</head>
<body>

    <header class="admin-header">
        <div class="header-title">
            <i class="fas fa-ticket-alt"></i>
            <h2>Voucher Manager</h2>
        </div>
        <a href="<?= site_url('kasus/admin_dashboard') ?>" class="btn-back">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </header>

    <div class="container">
        <div class="card">
            <div class="card-title">
                <i class="fas fa-plus-circle"></i>
                <span id="form-title">Buat Voucher</span>
            </div>

            <form action="<?= site_url('kasus/simpan_voucher') ?>" method="post" id="form-voucher">
                <input type="hidden" name="id" id="v-id">

                <div class="form-group">
                    <label>KODE VOUCHER</label>
                    <input type="text" name="kode_voucher" id="v-kode" placeholder="Contoh: PROMOOKTOBER" required>
                </div>

                <div class="form-group">
                    <label>POTONGAN HARGA (Rp)</label>
                    <input type="number" name="potongan" id="v-potongan" placeholder="10000" required>
                </div>

                <button type="submit" class="btn-save">
                    <i class="fas fa-save"></i> <span id="btn-text">SIMPAN VOUCHER</span>
                </button>
                
                <button type="button" class="btn-cancel" id="btn-reset" onclick="resetForm()">
                    Batal Edit
                </button>
            </form>
        </div>

        <div class="card">
            <?php if($this->session->flashdata('success')): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
                </div>
            <?php endif; ?>

            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Potongan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(!empty($vouchers)): ?>
                    <?php foreach($vouchers as $v): 
                        $id_key = isset($v->id_voucher) ? 'id_voucher' : 'id';
                    ?>
                    <tr>
                        <td><span class="voucher-code"><?= $v->kode_voucher ?></span></td>
                        <td><span class="amount">Rp <?= number_format($v->potongan, 0, ',', '.') ?></span></td>
                        <td>
                            <?php if($v->status == 'Aktif'): ?>
                                <span class="status-badge status-aktif">Aktif</span>
                            <?php else: ?>
                                <span class="status-badge status-non">Non-Aktif</span>
                            <?php endif; ?>
                        </td>
                        <td class="action-btns">
                            <a href="javascript:void(0)" 
                               onclick="editVoucher('<?= $v->$id_key ?>', '<?= $v->kode_voucher ?>', '<?= $v->potongan ?>')" 
                               class="btn-icon btn-edit" title="Edit Data">
                                <i class="fas fa-edit"></i>
                            </a>

                            <?php $status_tuju = ($v->status == 'Aktif') ? 'Non-Aktif' : 'Aktif'; ?>
                            <a href="<?= site_url('kasus/ubah_status_voucher/'.$v->$id_key.'/'.$status_tuju) ?>" 
                               class="btn-icon btn-status" title="Ubah Status">
                                <i class="fas fa-power-off"></i>
                            </a>

                            <a href="<?= site_url('kasus/hapus_voucher/'.$v->$id_key) ?>" 
                               onclick="return confirm('Hapus voucher ini?')" 
                               class="btn-icon btn-delete" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align:center; color:#ccc;">Belum ada voucher.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        function editVoucher(id, kode, potongan) {
            // Ubah tampilan form jadi mode edit
            document.getElementById('form-title').innerText = 'Edit Voucher';
            document.getElementById('btn-text').innerText = 'UPDATE VOUCHER';
            document.getElementById('btn-reset').style.display = 'block';
            
            // Isi value input
            document.getElementById('v-id').value = id;
            document.getElementById('v-kode').value = kode;
            document.getElementById('v-potongan').value = potongan;
            
            // Fokus ke input
            document.getElementById('v-kode').focus();
            
            // Scroll ke form (untuk mobile)
            window.scrollTo({top: 0, behavior: 'smooth'});
        }

        function resetForm() {
            document.getElementById('form-title').innerText = 'Buat Voucher';
            document.getElementById('btn-text').innerText = 'SIMPAN VOUCHER';
            document.getElementById('btn-reset').style.display = 'none';
            document.getElementById('form-voucher').reset();
            document.getElementById('v-id').value = '';
        }
    </script>

</body>
</html>