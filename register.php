<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - TechHub</title>
    <style>
        * {
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
        }

        body {
            background-color: #f7f9fc;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .card {
            background: #ffffff;
            width: 380px;
            padding: 35px 30px;
            border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.05);
            text-align: center;
        }

        .logo {
            width: 75px;
            margin-bottom: 25px;
        }

        .form-group {
            text-align: left;
            margin-bottom: 14px;
        }

        .form-group label {
            display: block;
            font-weight: 700;
            font-size: 13px;
            color: #111;
            margin-bottom: 6px;
        }

        .form-group input {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #dcdcdc;
            border-radius: 8px;
            font-size: 12px;
            outline: none;
            color: #333;
        }

        .form-group input::placeholder {
            color: #b0b0b0;
        }

        .btn-submit {
            width: 100%;
            padding: 12px;
            background-color: #00337c;
            color: #ffffff;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 10px;
            margin-bottom: 20px;
        }

        .btn-submit:hover {
            background-color: #002255;
        }

        .footer-text {
            font-size: 12px;
            color: #333;
            font-weight: 600;
        }

        .footer-text a {
            color: #5bc0be;
            text-decoration: none;
            font-weight: 600;
        }

        .footer-text a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>

    <div class="card">
        <img src="logo.png" alt="TechHub Logo" class="logo">
        
        <form action="" method="POST">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" placeholder="Fill in your username" required>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="janedoe@gmail.com" required>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="Fill your password" required>
            </div>

            <div class="form-group">
                <label for="phone">Phone Number</label>
                <input type="text" id="phone" name="phone" placeholder="08***********" required>
            </div>

            <button type="submit" class="btn-submit">Register</button>
        </form>

        <p class="footer-text">
            Already have an account? <a href="login.php">Login</a>
        </p>
    </div>

</body>
</html>