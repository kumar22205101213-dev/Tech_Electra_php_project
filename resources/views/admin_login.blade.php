<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - TechElectra</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --primary: #0d2b52;
        }

        body {
            margin: 0;
            height: 100vh;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-card {
            background: #ffffff;
            padding: 50px 40px;
            border-radius: 20px;
            box-shadow: 
                0 20px 40px rgba(13, 43, 82, 0.12),
                0 8px 20px rgba(13, 43, 82, 0.08);
            width: 100%;
            max-width: 400px;
            border: 1px solid #e2e8f0;
        }

        h2 {
            color: var(--primary);
            text-align: center;
            font-weight: 700;
            font-size: 30px;
            margin-bottom: 40px;
            letter-spacing: 1.8px;
        }

        .form-control {
            border: 2px solid #e2e8f0;
            border-radius: 14px;
            padding: 14px 16px;
            font-size: 15px;
            transition: all 0.3s;
        }

        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(13, 43, 82, 0.1);
        }

        .btn-login {
            background: var(--primary);
            border: none;
            border-radius: 14px;
            padding: 15px;
            font-size: 17px;
            font-weight: 600;
            letter-spacing: 1px;
            margin-top: 10px;
            transition: all 0.3s;
        }

        .btn-login:hover {
            background: #091f3d;
            transform: translateY(-3px);
            box-shadow: 0 12px 25px rgba(13, 43, 82, 0.3);
        }

        .footer {
            text-align: center;
            margin-top: 30px;
            color: #64748b;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <h2>TECH ELECTRA</h2>

        <form id="loginForm">
            <div class="mb-4">
                <input type="email" class="form-control" id="email" placeholder="Email address" required>
            </div>

            <div class="mb-4">
                <input type="password" class="form-control" id="password" placeholder="Password" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 btn-login">
                LOGIN
            </button>
        </form>

        <div class="footer">
            Admin Panel © 2025
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();

            const email = document.getElementById('email').value.trim();
            const password = document.getElementById('password').value;

            const correctEmail = "admin@gmail.com";
            const correctPassword = "admin123";

            if (email === correctEmail && password === correctPassword) {
                window.location.href = "admin_dashboard";
            } else {
                alert("Wrong Email or Password! Please try again.");
                document.getElementById('password').value = "";
            }
        });
    </script>

</body>
</html>