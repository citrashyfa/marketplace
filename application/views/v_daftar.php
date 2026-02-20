<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Member | Citra Boutique</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Playfair+Display:ital,wght@1,600&display=swap" rel="stylesheet">
    
    <style>
        body {
            font-family: 'Montserrat', sans-serif;
            background-color: #f8f9fa;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            padding: 20px 0;
        }
        .container-box {
            width: 100%;
            max-width: 500px;
            padding: 20px;
        }
        .card-custom {
            border: none;
            border-radius: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.05);
            background: #ffffff;
            padding: 45px;
            text-align: center;
        }
        .brand-logo {
            font-family: 'Playfair Display', serif;
            font-size: 3.5rem;
            color: #c98a8a;
            font-style: italic;
            margin-bottom: 0;
            line-height: 1;
        }
        .brand-sub {
            font-size: 0.75rem;
            letter-spacing: 3px;
            color: #a0a0a0;
            text-transform: uppercase;
            margin-bottom: 35px;
            font-weight: 600;
        }
        label {
            display: block;
            text-align: left;
            font-size: 0.7rem;
            font-weight: 700;
            color: #b0b0b0;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            margin-bottom: 8px;
            margin-left: 15px;
        }
        .form-control {
            border-radius: 20px;
            background-color: #eff4ff;
            border: 2px solid transparent;
            padding: 14px 25px;
            font-size: 0.9rem;
            color: #4a4a4a;
            transition: 0.3s;
        }
        /* Penyesuaian jarak input */
        .form-group {
            margin-bottom: 18px;
            position: relative;
        }
        .form-control:focus {
            box-shadow: none;
            background-color: #ffffff;
            border-color: #eff4ff;
        }
        /* Style untuk ikon mata */
        .password-toggle {
            position: absolute;
            right: 20px;
            top: 42px;
            cursor: pointer;
            color: #b0b0b0;
            z-index: 10;
        }
        .btn-sign {
            background-color: #121520;
            color: white;
            border-radius: 25px;
            padding: 16px;
            font-weight: 700;
            font-size: 0.85rem;
            letter-spacing: 2px;
            width: 100%;
            border: none;
            margin-top: 15px;
            text-transform: uppercase;
            transition: 0.3s;
        }
        .btn-sign:hover {
            background-color: #2c3144;
            transform: translateY(-2px);
            color: white;
        }
        .footer-link {
            margin-top: 25px;
            font-size: 0.75rem;
            font-weight: 600;
            color: #b0b0b0;
            letter-spacing: 1px;
            text-transform: uppercase;
        }
        .footer-link a {
            color: #c98a8a;
            text-decoration: none;
            margin-left: 5px;
            border-bottom: 1px solid transparent;
            transition: 0.3s;
        }
        .footer-link a:hover {
            border-bottom: 1px solid #c98a8a;
        }
        .alert {
            border-radius: 15px;
            font-size: 0.85rem;
            border: none;
        }
        #msg {
            font-size: 0.7rem;
            margin-top: 5px;
            font-weight: 600;
            text-align: left;
            margin-left: 15px;
        }
    </style>
</head>
<body>

<div class="container-box">
    <div class="card-custom">
        <h1 class="brand-logo">Citra.</h1>
        <p class="brand-sub">Premium Fashion Experience</p>
        
        <?php if($this->session->flashdata('error')): ?>
            <div class="alert alert-danger mb-4">
                <?= $this->session->flashdata('error'); ?>
            </div>
        <?php endif; ?>

        <form action="<?= site_url('kasus/proses_daftar'); ?>" method="post" id="registerForm">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="nama" class="form-control" placeholder="Your Name" required autocomplete="off">
            </div>

            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" placeholder="Choose Username" required autocomplete="off">
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                <i class="bi bi-eye-slash password-toggle" id="togglePassword"></i>
            </div>

            <div class="form-group">
                <label>Confirm Password</label>
                <input type="password" name="confirm_password" id="confirm_password" class="form-control" placeholder="••••••••" required>
                <i class="bi bi-eye-slash password-toggle" id="toggleConfirmPassword"></i>
                <div id="msg"></div>
            </div>

            <div class="form-group">
                <label>WhatsApp Number</label>
                <input type="number" name="whatsapp" class="form-control" placeholder="08XXXXXXXXXX" required>
            </div>

            <div class="form-group">
                <label>Delivery Address</label>
                <textarea name="alamat" class="form-control" rows="2" placeholder="Street name, City, Zip Code" required></textarea>
            </div>

            <button type="submit" id="submitBtn" class="btn-sign">Join The Club →</button>
            
            <div class="footer-link">
                Already a member? <a href="<?= site_url('kasus/login_customer'); ?>">Sign In</a>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // Logika Show/Hide Password
    const setupToggle = (inputId, toggleId) => {
        const input = document.getElementById(inputId);
        const toggle = document.getElementById(toggleId);
        
        toggle.addEventListener('click', function() {
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            this.classList.toggle('bi-eye');
            this.classList.toggle('bi-eye-slash');
        });
    };

    setupToggle('password', 'togglePassword');
    setupToggle('confirm_password', 'toggleConfirmPassword');

    // Logika Validasi Password Ganda
    const password = document.getElementById('password');
    const confirm_password = document.getElementById('confirm_password');
    const msg = document.getElementById('msg');
    const submitBtn = document.getElementById('submitBtn');

    function validatePassword() {
        if (confirm_password.value === "") {
            msg.innerHTML = "";
            submitBtn.disabled = false;
        } else if (password.value === confirm_password.value) {
            msg.style.color = 'green';
            msg.innerHTML = '✔ Password cocok';
            submitBtn.disabled = false;
        } else {
            msg.style.color = 'red';
            msg.innerHTML = '✘ Password tidak cocok';
            submitBtn.disabled = true;
        }
    }

    password.addEventListener('keyup', validatePassword);
    confirm_password.addEventListener('keyup', validatePassword);
</script>

</body>
</html>