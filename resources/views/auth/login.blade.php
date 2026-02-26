<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - POS System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=Noto+Sans+Khmer:wght@400;700&family=Poppins:wght@300;400;600&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
        :root {
            --primary-blue: #7d97ff;
        }

        body {
            font-family: 'Poppins', 'Noto Sans Khmer', sans-serif;
            /* បញ្ចូល Background Image នៅទីនេះ */
            background-image: url('{{ asset('imaga/login_backgroung.jpg') }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            position: relative;
        }

        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.2);
            z-index: 0;
        }

        .main-card {
            position: relative;
            z-index: 1;
            display: flex;
            width: 720px;
            height: 427px;
            background: #4f577b(255, 255, 255, 0.95);
            border-radius: 40px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.2);
        }

        .left-side {
            flex: 1;
            background-color: var(--primary-blue);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 40px;
            border-bottom-right-radius: 200px;
        }

        .left-side h1 {
            font-size: 2.8rem;
            font-weight: 700;
        }

        .btn-register {
            background: transparent;
            border: 2px solid white;
            color: white;
            padding: 10px 35px;
            border-radius: 12px;
            text-decoration: none;
            margin-top: 20px;
        }

        .right-side {
            flex: 1.2;
            padding: 50px 70px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo-container {
            text-align: center;
            margin-bottom: 20px;
        }

        .logo-container img {
            max-width: 120px;
            height: auto;
        }

        .right-side h2 {
            text-align: center;
            font-weight: 700;
            margin-bottom: 25px;
            color: #333;
        }

        .input-group {
            background-color: #f1f3f8;
            border-radius: 12px;
            margin-bottom: 15px;
            border: 1px solid #eee;
        }

        .input-group-text {
            background: transparent;
            border: none;
            color: #aaa;
        }

        .form-control {
            background: transparent;
            border: none;
            padding: 12px;
        }

        .form-control:focus {
            box-shadow: none;
        }

        .btn-login {
            background-color: #15646f;
            border: none;
            color: white;
            padding: 12px;
            border-radius: 12px;
            font-weight: 600;
            margin-top: 10px;
        }

        .social-icons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 20px;
        }

        .social-icons a {
            width: 38px;
            height: 38px;
            border: 1px solid #ddd;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #555;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="main-card">
        <div class="left-side" style="background-color: #15646f">
            <h1>System Stocks</h1>
            <p>Don't have an account?</p>
            <a href="#" class="btn-register">Register</a>
        </div>

        <div class="right-side">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="input-group">
                    <input type="text" name="email" class="form-control" placeholder="username/email">
                    <span class="input-group-text"><i class="fa-solid fa-user"></i></span>
                </div>
                <div class="input-group">
                    <input type="password" name="password" class="form-control" placeholder="••••••••">
                    <span class="input-group-text"><i class="fa-solid fa-lock"></i></span>
                </div>
                <div style="text-align: right; margin-bottom: 20px;">
                    <a href="#" style="color: #999; text-decoration: none; font-size: 0.85rem;">Forgot
                        Password?</a>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-login">Login</button>
                </div>
            </form>
            <div style="text-align: center; margin-top: 25px; font-size: 0.8rem; color: #aaa;">or login with social
                platforms</div>
            <div class="social-icons">
                <a href="#"><i class="fa-brands fa-google"></i></a>
                <a href="#"><i class="fa-brands fa-facebook-f"></i></a>
                <a href="#"><i class="fa-brands fa-github"></i></a>
                <a href="#"><i class="fa-brands fa-linkedin-in"></i></a>
            </div>
        </div>
    </div>
</body>

</html>
