<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIG Laundry</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            margin: 0; padding: 0; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: url('https://images.unsplash.com/photo-1521656693074-0ef32e80a5d5?q=80&w=2070&auto=format&fit=crop') no-repeat center center fixed;
            background-size: cover;
            height: 100vh; display: flex; align-items: center; justify-content: center;
        }
        .overlay {
            position: absolute; top: 0; left: 0; width: 100%; height: 100%;
            background: linear-gradient(135deg, rgba(37, 150, 190, 0.85) 0%, rgba(10, 25, 47, 0.9) 100%);
            z-index: 1;
        }
        .login-container {
            position: relative; z-index: 2;
            background: rgba(255, 255, 255, 0.95);
            padding: 40px 50px; 
            border-radius: 20px; 
            box-shadow: 0 15px 35px rgba(0,0,0,0.3);
            width: 100%; max-width: 380px; text-align: center;
            backdrop-filter: blur(10px);
        }
        .logo-icon { font-size: 45px; color: #2596be; margin-bottom: 10px; }
        h2 { margin: 0 0 5px 0; color: #222; font-size: 26px; font-weight: 800; }
        p.subtitle { color: #666; margin-bottom: 30px; font-size: 14px; }
        .input-group { position: relative; margin-bottom: 20px; text-align: left; }
        .input-group i { position: absolute; top: 15px; left: 15px; color: #aaa; font-size: 16px;}
        .form-control {
            width: 100%; padding: 14px 15px 14px 45px; border: 1px solid #ddd;
            border-radius: 10px; font-size: 14px; box-sizing: border-box; transition: 0.3s;
            background: #fcfcfc;
        }
        .form-control:focus { border-color: #2596be; outline: none; box-shadow: 0 0 8px rgba(37,150,190,0.2); background: white;}
        .options { display: flex; justify-content: flex-start; align-items: center; font-size: 13px; margin-bottom: 25px; color: #555;}
        .options input { margin-right: 8px; cursor: pointer;}
        .options label { cursor: pointer; }
        .btn-login { 
            width: 100%; padding: 14px; background: #2596be; color: white; border: none; 
            border-radius: 10px; font-size: 16px; font-weight: bold; cursor: pointer; transition: 0.3s; 
            box-shadow: 0 4px 10px rgba(37,150,190,0.3);
        }
        .btn-login:hover { background: #1e7a9a; transform: translateY(-2px); box-shadow: 0 6px 15px rgba(37,150,190,0.4);}
        .alert-error { background: #fee2e2; color: #b91c1c; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; border-left: 4px solid #ef4444;}
        .alert-success { background: #dcfce7; color: #166534; padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; border-left: 4px solid #22c55e;}
    </style>
</head>
<body>

    <div class="overlay"></div>

    <div class="login-container">
        <i class="fas fa-map-marked-alt logo-icon"></i>
        <h2>SIG Laundry</h2>
        <p class="subtitle">Portal Login Admin</p>

        <?php if(session()->getFlashdata('error')): ?>
            <div class="alert-error">
                <i class="fas fa-exclamation-circle"></i> <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <?php if(session()->getFlashdata('success')): ?>
            <div class="alert-success">
                <i class="fas fa-check-circle"></i> <?= session()->getFlashdata('success') ?>
            </div>
        <?php endif; ?>

        <form action="/auth/processLogin" method="post">
            
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="username" class="form-control" placeholder="Username Admin" required autofocus>
            </div>

            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="inputPassword" class="form-control" placeholder="Password" required>
            </div>

            <div class="options">
                <input type="checkbox" id="showPass" onclick="togglePassword()">
                <label for="showPass">Tampilkan Password</label>
            </div>

            <button type="submit" class="btn-login">Login Sekarang</button>
        </form>
    </div>

    <script>
        function togglePassword() {
            var x = document.getElementById("inputPassword");
            if (x.type === "password") {
                x.type = "text";
            } else {
                x.type = "password";
            }
        }
    </script>
</body>
</html>