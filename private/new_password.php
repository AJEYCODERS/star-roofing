<?php
session_start();
include '../db/connectdb.php';

if (!isset($_SESSION['reset_email'])) {
    header('Location: enter_email.php');
    exit();
}

$swal = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_SESSION['reset_email'];
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if ($password !== $confirm_password) {
        $swal = "Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Passwords do not match.'
        }).then(() => {
            window.location.href = 'new_pass.php';
        });";
    }
    elseif (!preg_match('/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{8,}$/', $password)) {
        $swal = "Swal.fire({
            icon: 'error',
            title: 'Error',
            text: 'Password must be at least 8 characters long and contain both letters and numbers.'
        }).then(() => {
            window.location.href = 'new_pass.php';
        });";
    }
    else {
        $hashed_password = password_hash($password, PASSWORD_BCRYPT);

        $stmt = $conn->prepare("UPDATE admin SET pass = ?, reset_code = NULL, reset_code_expires = NULL WHERE email = ?");
        $stmt->bind_param('ss', $hashed_password, $email);
        $stmt->execute();

        session_unset();
        session_destroy();

        $swal = "Swal.fire({
            icon: 'success',
            title: 'Success',
            text: 'Password reset successfully.'
        }).then(() => {
            window.location.href = '../login.php';
        });";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>New Password</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .container {
            background: white;
            padding: 30px 40px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        .container h2 {
            margin-bottom: 10px;
            color: #333;
            font-size: 1.8rem;
        }
        .container p {
            margin-bottom: 20px;
            color: #777;
            font-size: 1rem;
        }
        input[type="password"], input[type="submit"] {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
        }
        input[type="password"] {
            background: #fafafa;
        }
        input[type="submit"] {
            background: #3498db;
            color: #fff;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        input[type="submit"]:hover {
            background: #2980b9;
        }
        .input-group {
            position: relative;
            margin-bottom: 2rem;
        }
        .password-input {
            width: 100%;
            padding: 12px 40px 12px 15px;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
            background: #fafafa;
        }
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 45%;
            transform: translateY(-50%);
            color: #888;
            cursor: pointer;
            font-size: 1rem;
            transition: color 0.3s ease;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .toggle-password:hover {
            color: #333;
        }
    </style>
</head>
<body>

<main class="container">
    <form method="POST" action="new_pass.php">
        <h2>Reset your Password</h2>
        <p>Choose a strong new password</p>
        <div class="input-group">
            <input type="password" name="password" id="password" placeholder="New Password" required class="password-input">
            <span class="toggle-password" onclick="togglePassword('password', this)">
                <i class="fa-solid fa-eye"></i>
            </span>
        </div>

        <div class="input-group">
            <input type="password" name="confirm_password" id="confirm_password" placeholder="Confirm New Password" required class="password-input">
            <span class="toggle-password" onclick="togglePassword('confirm_password', this)">
                <i class="fa-solid fa-eye"></i>
            </span>
        </div>
        <input type="submit" value="Reset Password">
    </form>
</main>

<?php if (!empty($swal)) : ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    <?php echo $swal; ?>
});
</script>
<?php endif; ?>
<script>
function togglePassword(inputId, toggleIcon) {
    const input = document.getElementById(inputId);
    const icon = toggleIcon.querySelector('i');

    if (input.type === "password") {
        input.type = "text";
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = "password";
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}
</script>
</body>
</html>
