<?php
session_start();

// --- ១. ការតភ្ជាប់ទៅកាន់ Database ---
$host = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "food_shop";

$conn = new mysqli($host, $db_user, $db_pass, $db_name);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$message = ""; 

// --- ២. Logic សម្រាប់ការចុះឈ្មោះ (REGISTER) ---
if (isset($_POST['register'])) {
    $fullname = $_POST['fullname'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT); 
    $role = 'user'; 
    $default_image = 'default.jfif'; // កំណត់រូបភាព Default នៅទីនេះ

    $checkEmail = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($checkEmail);

    if ($result->num_rows > 0) {
        $message = "Error: អ៊ីមែលនេះមានរួចហើយ!";
    } else {
        // បន្ថែម profile_image ចូលទៅក្នុង SQL INSERT
        $sql = "INSERT INTO users (fullname, email, password, role, profile_image) 
                VALUES ('$fullname', '$email', '$password', '$role', '$default_image')";
        
        if ($conn->query($sql) === TRUE) {
            $message = "Success: ចុះឈ្មោះជោគជ័យ! សូមចូលប្រើប្រាស់។";
        } else {
            $message = "Error: " . $conn->error;
        }
    }
}

// --- ៣. Logic សម្រាប់ការចូលប្រើ (LOGIN) ---
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['fullname'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_bio'] = $user['bio']; // បន្ថែម bio បើមាន
            
            // ចាប់យកឈ្មោះរូបភាពពី Database ដាក់ចូល Session
            // ប្រសិនបើក្នុង Database ទទេ វានឹងយក default.jfif
            $_SESSION['user_image'] = !empty($user['profile_image']) ? $user['profile_image'] : 'default.jfif';

            header("Location: ../index.php");
            exit();
        } else {
            $message = "Error: លេខសម្ងាត់មិនត្រឹមត្រូវ!";
        }
    } else {
        $message = "Error: មិនមានអ៊ីមែលនេះក្នុងប្រព័ន្ធទេ!";
    }
}
?>
<div class="user-info">
    <?php if(isset($_SESSION['user_id'])): ?>
        <img src="assets/profiles/<?php echo $_SESSION['user_image']; ?>" class="avatar">
        <h3><?php echo htmlspecialchars($_SESSION['user_name']); ?></h3>
        <span class="badge">Customer</span>
    <?php else: ?>
        <img src="assets/profiles/default.jfif" class="avatar">
        <h3>ភ្ញៀវ (Guest)</h3>
        <a href="auth.php">ចូលប្រើប្រាស់</a>
    <?php endif; ?>
</div>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login & Register</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4dff47;
            --secondary-color: #2f3542;
            --bg-image: url('../assets/Overal/bg.jpg');
            --accent: #ffa502;
        }

        * { box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

        body {
            background-image: var(--bg-image);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: -1;
        }

        .auth-card {
            background: white;
            padding: 40px 30px;
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
            width: 100%;
            max-width: 420px;
            text-align: center;
        }

        .shop-logo {
            width: 80px; height: 80px;
            background: var(--primary-color);
            border-radius: 50%;
            margin: 0 auto 20px;
            display: flex; justify-content: center; align-items: center;
            color: white; font-size: 40px;
            box-shadow: 0 5px 15px rgba(255, 71, 87, 0.4);
            overflow: hidden;
        }
        
        .shop-logo img { width: 100%; height: 100%; object-fit: cover; }

        .auth-tabs { display: flex; margin-bottom: 30px; background: #f1f2f6; border-radius: 12px; padding: 6px; }

        .tab-btn { 
            flex: 1; padding: 12px; border: none; cursor: pointer; 
            border-radius: 10px; font-weight: 600; background: none; 
            transition: 0.3s ease; color: #747d8c;
        }

        .tab-btn.active { background: white; color: var(--primary-color); box-shadow: 0 4px 10px rgba(0,0,0,0.05); }

        .auth-form { display: none; animation: fadeIn 0.5s ease; }
        .auth-form.active { display: block; }

        .divider { margin: 20px 0; position: relative; text-align: center; }
        .divider::before { content: ""; position: absolute; top: 50%; left: 0; right: 0; height: 1px; background: #ddd; z-index: 1; }
        .divider span { background: white; padding: 0 15px; color: #888; font-size: 14px; position: relative; z-index: 2; }

        .btn-google {
            width: 100%; padding: 12px; background: white; color: #444; border: 1px solid #ddd;
            border-radius: 12px; cursor: pointer; font-size: 15px; font-weight: 600;
            display: flex; justify-content: center; align-items: center; gap: 10px; transition: 0.3s;
        }

        .input-group { position: relative; margin-bottom: 20px; text-align: left; }
        .input-group i.main-icon { position: absolute; left: 15px; top: 50%; transform: translateY(-50%); color: #a4b0be; }
        
        /* CSS សម្រាប់ប៊ូតុងបង្ហាញលេខសម្ងាត់ */
        .input-group .toggle-pass { 
            position: absolute; 
            right: 15px; 
            top: 50%; 
            transform: translateY(-50%); 
            color: #a4b0be; 
            cursor: pointer;
            transition: 0.3s;
        }
        .input-group .toggle-pass:hover { color: var(--primary-color); }

        .input-group input { width: 100%; padding: 14px 45px 14px 45px; border: 2px solid #f1f2f6; border-radius: 12px; outline: none; transition: 0.3s; font-size: 14px; }
        .input-group input:focus { border-color: var(--primary-color); }

        .btn-submit { 
            width: 100%; padding: 14px; background: var(--primary-color); color: white; 
            border: none; border-radius: 12px; cursor: pointer; font-size: 1rem; font-weight: bold;
            transition: 0.3s; box-shadow: 0 5px 15px rgba(255, 71, 87, 0.3);
        }

        .alert { padding: 10px; border-radius: 8px; margin-bottom: 15px; font-size: 14px; }
        .alert-error { background: #ffeaea; color: #ff4757; }
        .alert-success { background: #eaffea; color: #2ed573; }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

<div class="auth-card">
    <div class="shop-logo">
        <img src="../assets/Overal/logo.jfif" alt="LOGO">
    </div>

    <h2 style="margin-bottom: 5px; color: var(--secondary-color);">WELCOME TO OUR SHOP</h2>
    <p style="color: #747d8c; margin-bottom: 20px; font-size: 14px;">ម្ហូបឆ្ងាញ់ សេវាកម្មរហ័ស</p>

    <?php if($message != ""): ?>
        <div class="alert <?php echo strpos($message, 'Success') !== false ? 'alert-success' : 'alert-error'; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>

    <div class="auth-tabs">
        <button class="tab-btn active" onclick="showForm('login')">ចូលប្រើ</button>
        <button class="tab-btn" onclick="showForm('register')">ចុះឈ្មោះ</button>
    </div>

    <form id="loginForm" class="auth-form active" method="POST" action="auth.php">
        <div class="input-group">
            <i class="fa-solid fa-envelope main-icon"></i>
            <input type="email" name="email" placeholder="អ៊ីមែល" required>
        </div>
        <div class="input-group">
            <i class="fa-solid fa-lock main-icon"></i>
            <input type="password" name="password" id="loginPass" placeholder="លេខសម្ងាត់" required>
            <i class="fa-solid fa-eye toggle-pass" onclick="togglePassword('loginPass', this)"></i>
        </div>
        <button type="submit" name="login" class="btn-submit">ចូលប្រើប្រាស់</button>
        <a href="#" class="forgot-pass" style="text-decoration: none; color: #747d8c; display: block; margin-top: 10px; font-size: 13px;">ភ្លេចលេខសម្ងាត់?</a>
    </form>

    <form id="registerForm" class="auth-form" method="POST" action="auth.php">
        <div class="input-group">
            <i class="fa-solid fa-user main-icon"></i>
            <input type="text" name="fullname" placeholder="ឈ្មោះពេញ" required>
        </div>
        <div class="input-group">
            <i class="fa-solid fa-envelope main-icon"></i>
            <input type="email" name="email" placeholder="អ៊ីមែល" required>
        </div>
        <div class="input-group">
            <i class="fa-solid fa-lock main-icon"></i>
            <input type="password" name="password" id="regPass" placeholder="បង្កើតលេខសម្ងាត់" required>
            <i class="fa-solid fa-eye toggle-pass" onclick="togglePassword('regPass', this)"></i>
        </div>
        <button type="submit" name="register" class="btn-submit">ចុះឈ្មោះឥឡូវនេះ</button>

        <div class="divider"><span>ឬ</span></div>

        <button type="button" class="btn-google" onclick="handleGoogleLogin()">
            <img src="https://upload.wikimedia.org/wikipedia/commons/c/c1/Google_%22G%22_logo.svg" alt="Google Logo">
            ចុះឈ្មោះជាមួយ Google
        </button>
    </form>
</div>

<script>
    // មុខងារ Show/Hide Password
    function togglePassword(inputId, icon) {
        const input = document.getElementById(inputId);
        if (input.type === "password") {
            input.type = "text";
            icon.classList.replace("fa-eye", "fa-eye-slash");
        } else {
            input.type = "password";
            icon.classList.replace("fa-eye-slash", "fa-eye");
        }
    }

    function showForm(type) {
        document.querySelectorAll('.auth-form').forEach(f => f.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        
        if(type === 'login') {
            document.getElementById('loginForm').classList.add('active');
            document.querySelectorAll('.tab-btn')[0].classList.add('active');
        } else {
            document.getElementById('registerForm').classList.add('active');
            document.querySelectorAll('.tab-btn')[1].classList.add('active');
        }
    }

    function handleGoogleLogin() {
        alert("មុខងារ Google Login ត្រូវការការដំឡើង Firebase ឬ Google API។");
    }
</script>

</body>
</html>