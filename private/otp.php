<?php 
session_start();
include '../db/connectdb.php'; 

$error_message = '';
$redirect_page = '';

if (!isset($_SESSION['reset_email'])) {
    header('Location: enter_email.php');
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_SESSION['reset_email'];
    $code = $_POST['code'];

    $stmt = $conn->prepare("SELECT reset_code, reset_code_expires FROM admin WHERE email = ?");
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    if (!$row || $row['reset_code'] != $code) {
        $error_message = 'Wrong code.';
        $redirect_page = 'enter_code.php';
    } elseif (strtotime($row['reset_code_expires']) < time()) {
        $error_message = 'Code expired.';
        $redirect_page = 'enter_email.php';
    } else {
        header('Location: new_pass.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Enter Code</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar {
            width: 100%;
            background: #059669;
            padding: 15px 20px;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;

            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .navbar a {
            color: #fff;
            text-decoration: none;
            font-size: 1rem;
            background-color: #3498db;
            padding: 8px 15px;
            border-radius: 8px;
            transition: background-color 0.3s ease;
        }
        .navbar a:hover {
            background-color: #2980b9;
        }
        .navbar-title {
            flex: 1;
            text-align: center;
            font-size: 1.5rem;
            font-weight: bold;
            color: #fff;
            margin-right: 30px;
        }
        .content {
            margin-top: 90px;
            display: flex;
            justify-content: center;
            align-items: center;
            flex-grow: 1;
            padding: 20px;
        }
        form {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        form h2 {
            text-align: center;
            margin-bottom: 10px;
            color: #333;
            font-size: 1.5rem;
        }
        form p {
            text-align: center;
            margin-bottom: 20px;
            color: #666;
            font-size: 1rem;
        }
        input[type=text], 
        input[type=submit] {
            width: 100%;
            padding: 12px 15px;
            margin: 10px 0 20px 0;
            border: 1px solid #ccc;
            border-radius: 8px;
            font-size: 1rem;
        }
        input[type=text] {
            background-color: #fafafa;
        }
        input[type=submit] {
            background: #3498db;
            color: #fff;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        input[type=submit]:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>

<header class="navbar">
    <a href="enter_email.php">Back</a>
    <div class="navbar-title">Star Roofing & Construction</div>
</header>

<div class="content">
    <form method="POST" action="enter_code.php">
        <h2>Reset Password</h2>
        <p>Enter the code sent to your email address</p>
        <input type="text" id="codeInput" name="code" placeholder="Enter the code" maxlength="6" required>
        <input type="submit" value="Submit">
    </form>
</div>

<?php if (!empty($error_message)): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'error',
            title: 'Error',
            text: '<?php echo $error_message; ?>',
        }).then(() => {
            window.location.href = '<?php echo $redirect_page; ?>';
        });
    });
</script>
<?php endif; ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const codeInput = document.getElementById('codeInput');
    
    codeInput.addEventListener('input', function () {
        this.value = this.value.replace(/\D/g, ''); // Remove non-digit characters
    });
});
</script>

</body>
</html>
