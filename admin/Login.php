<?php
session_start();
$error = ''; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    include '../config/db.php'; 
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT password FROM admin WHERE username = ?"; 
    $stmt = $conn->prepare($sql);

    if ($stmt) {
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $row = $result->fetch_assoc();
            if ($password === $row['password']) {
                $_SESSION['admin'] = $username;
                header("Location: index.php");
                exit(); 
            } else {
                $error = "Invalid identity or access key.";
            }
        } else {
            $error = "Invalid identity or access key.";
        }
        $stmt->close();
    } else {
        $error = "System error. Please try again later.";
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal | Sharma Interior</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --brand-dark: #192D46; /* Deep Navy */
            --brand-gold: #AF8F5E; /* Interior Gold */
            --brand-gold-light: #D7BD7C;
            --bg-dark: #0D1A2A;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Montserrat', sans-serif;
            background-color: var(--brand-dark);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            background-image: linear-gradient(135deg, var(--bg-dark) 0%, var(--brand-dark) 100%);
        }

        .main-container { width: 100%; max-width: 440px; }

        .header { text-align: center; margin-bottom: 30px; }
        .header img {
            width: 80px;
            margin-bottom: 15px;
            filter: drop-shadow(0 10px 15px rgba(0,0,0,0.3));
        }

        .header h1 {
            font-size: 26px;
            font-weight: 700;
            color: #ffffff;
            letter-spacing: 3px;
            text-transform: uppercase;
        }
        
        .header h1 span { color: var(--brand-gold); }

        .header p {
            font-size: 10px;
            color: var(--brand-gold-light);
            text-transform: uppercase;
            letter-spacing: 4px;
            font-weight: 600;
            margin-top: 10px;
            opacity: 0.8;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(25px);
            -webkit-backdrop-filter: blur(25px);
            padding: 45px;
            border-radius: 4px;
            border: 1px solid rgba(215, 189, 124, 0.2);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.4);
        }

        .login-card h2 {
            font-size: 14px;
            font-weight: 600;
            color: #ffffff;
            margin-bottom: 35px;
            text-align: center;
            letter-spacing: 3px;
            text-transform: uppercase;
            border-bottom: 1px solid rgba(215, 189, 124, 0.1);
            padding-bottom: 15px;
        }

        .input-group { margin-bottom: 25px; }

        .input-group label {
            display: block;
            font-size: 10px;
            font-weight: 700;
            color: var(--brand-gold-light);
            margin-bottom: 12px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
        }

        .input-wrapper { position: relative; }
        .input-wrapper i {
            position: absolute;
            left: 18px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--brand-gold);
            font-size: 16px;
        }

        .input-wrapper input {
            width: 100%;
            padding: 16px 20px 16px 52px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 2px;
            font-size: 14px;
            background: rgba(0, 0, 0, 0.2);
            color: #fff;
            transition: all 0.3s ease;
        }

        .input-wrapper input:focus {
            outline: none;
            border-color: var(--brand-gold);
            background: rgba(0, 0, 0, 0.4);
            box-shadow: 0 0 15px rgba(175, 143, 94, 0.2);
        }

        .login-btn {
            width: 100%;
            padding: 16px;
            border: none;
            background: var(--brand-gold);
            color: white;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.4s;
            text-transform: uppercase;
            letter-spacing: 2px;
            margin-top: 10px;
        }

        .login-btn:hover {
            background: #967a50;
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
        }

        .error-toast {
            background: rgba(220, 53, 69, 0.15);
            color: #ff8c94;
            padding: 15px;
            border-radius: 2px;
            font-size: 12px;
            text-align: center;
            margin-top: 25px;
            font-weight: 600;
            border: 1px solid rgba(220, 53, 69, 0.3);
        }

        .footer-link { text-align: center; margin-top: 35px; }
        .footer-link a { color: rgba(255,255,255,0.4); text-decoration: none; font-size: 11px; font-weight: 600; transition: 0.3s; text-transform: uppercase; letter-spacing: 2px; }
        .footer-link a:hover { color: var(--brand-gold); }
    </style>
</head>
<body>
    <div class="main-container">
        <header class="header">
            <img src="../Assets/logo.png" alt="Logo">
            <h1>SHARMA <span>ADMIN</span></h1>
            <p>Interior Design Management</p>
        </header>

        <div class="login-card">
            <h2>Authorized Access</h2>
            <form method="post" action="">
                <div class="input-group">
                    <label>Admin Identity</label>
                    <div class="input-wrapper">
                        <input type="text" name="username" placeholder="Username" required autocomplete="off">
                        <i class="fas fa-user-shield"></i>
                    </div>
                </div>

                <div class="input-group">
                    <label>Access Key</label>
                    <div class="input-wrapper">
                        <input type="password" name="password" placeholder="••••••••" required>
                        <i class="fas fa-lock"></i>
                    </div>
                </div>

                <button type="submit" class="login-btn">Verify Credentials</button>

                <?php if (!empty($error)): ?>
                    <div class="error-toast">
                        <i class="fas fa-circle-exclamation mr-2"></i> <?php echo $error; ?>
                    </div>
                <?php endif; ?>
            </form>
        </div>

        <div class="footer-link">
            <a href="../index.php"><i class="fas fa-arrow-left"></i> Return to Site</a>
        </div>
    </div>
</body>
</html>