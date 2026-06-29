<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #090015;
            overflow: hidden;
            font-family: 'Orbitron', sans-serif;
            position: relative;
        }

        /* Grid Background */

        body::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background-image:
                linear-gradient(rgba(255, 255, 255, 0.04) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255, 255, 255, 0.04) 1px, transparent 1px);
            background-size: 40px 40px;
            z-index: 0;
        }

        /* Floating Dots */

        .dot {
            position: absolute;
            width: 6px;
            height: 6px;
            background: #b84dff;
            border-radius: 50%;
            opacity: 0.7;
            animation: float 6s infinite ease-in-out;
        }

        .dot:nth-child(1) {
            top: 10%;
            left: 15%;
        }

        .dot:nth-child(2) {
            top: 70%;
            left: 80%;
        }

        .dot:nth-child(3) {
            top: 30%;
            left: 70%;
        }

        @keyframes float {
            0% {
                transform: translateY(0px);
            }

            50% {
                transform: translateY(-20px);
            }

            100% {
                transform: translateY(0px);
            }
        }

        /* Login Box */

        .login-box {
            position: relative;
            width: 420px;
            padding: 50px 35px;
            background: rgba(14, 4, 30, 0.95);
            border-radius: 20px;
            border: 1px solid rgba(168, 85, 247, 0.3);
            box-shadow:
                0 0 20px rgba(168, 85, 247, 0.4),
                0 0 60px rgba(168, 85, 247, 0.1);
            z-index: 1;
        }

        /* Corner Borders */

        .login-box::before,
        .login-box::after {
            content: '';
            position: absolute;
            width: 30px;
            height: 30px;
            border: 3px solid #a855f7;
        }

        .login-box::before {
            top: 10px;
            left: 10px;
            border-right: none;
            border-bottom: none;
        }

        .login-box::after {
            bottom: 10px;
            right: 10px;
            border-left: none;
            border-top: none;
        }

        .logo {
            width: 90px;
            height: 90px;
            background: #9333ea;
            border-radius: 25px;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: auto;
            margin-bottom: 20px;
            box-shadow: 0 0 25px rgba(168, 85, 247, 0.7);
        }

        .logo i {
            font-size: 40px;
            color: white;
        }

        h1 {
            color: white;
            text-align: center;
            font-size: 34px;
            letter-spacing: 3px;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #c084fc;
            font-size: 14px;
            margin-bottom: 40px;
        }

        .form-label {
            color: #c084fc;
            font-size: 13px;
            margin-bottom: 8px;
            letter-spacing: 1px;
        }

        .input-group {
            background: #140726;
            border: 2px solid #9333ea;
            border-radius: 15px;
            overflow: hidden;
            margin-bottom: 25px;
        }

        .input-group-text {
            background: transparent;
            border: none;
            color: #c084fc;
        }

        .form-control {
            background: transparent;
            border: none;
            color: white;
            height: 55px;
        }

        .form-control:focus {
            background: transparent;
            box-shadow: none;
            color: white;
        }

        .form-control::placeholder {
            color: #888;
        }

        .btn-login {
            width: 100%;
            height: 55px;
            border: none;
            border-radius: 15px;
            background: #12051f;
            color: white;
            font-weight: 700;
            letter-spacing: 2px;
            transition: 0.3s;
            box-shadow: 0 0 20px rgba(168, 85, 247, 0.4);
        }

        .btn-login:hover {
            background: #9333ea;
            transform: translateY(-2px);
        }

        .bottom-text {
            text-align: center;
            color: #777;
            margin-top: 25px;
            font-size: 12px;
        }
    </style>
</head>

<body>

    <!-- Floating Dots -->
    <div class="dot"></div>
    <div class="dot"></div>
    <div class="dot"></div>

    <!-- Login Box -->
    <div class="login-box">

        <div class="logo">
            <i class="fa-solid fa-shield-halved"></i>
        </div>

        <h1>ADMIN PANEL</h1>

        <p class="subtitle">SECURE ACCESS PORTAL</p>

        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf

            <!-- Email -->
            <label class="form-label">ADMIN EMAIL</label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fa-solid fa-user"></i>
                </span>

                <input type="email" name="email" class="form-control" placeholder="Enter Email">
            </div>

            <!-- Password -->
            <label class="form-label">PASSWORD</label>

            <div class="input-group">
                <span class="input-group-text">
                    <i class="fa-solid fa-lock"></i>
                </span>

                <input type="password" name="password" class="form-control" placeholder="Enter Password">
            </div>

            <!-- Button -->
            <button type="submit" class="btn-login">
                SIGN IN
            </button>

        </form>

        <div class="bottom-text">
            © Secure Authentication System
        </div>

    </div>

</body>

</html>
