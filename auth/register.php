<?php
include "../dbconfig.php";

$message = "";
$toastClass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    
    // បង្ហាប់លេខសម្ងាត់ដើម្បីសុវត្ថិភាព
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // ពិនិត្យមើលថាតើអ៊ីមែលមានរួចហើយឬនៅ
    $checkEmailStmt = $conn->prepare("SELECT email FROM userdata WHERE email = ?");
    $checkEmailStmt->bind_param("s", $email);
    $checkEmailStmt->execute();
    $checkEmailStmt->store_result();

    if ($checkEmailStmt->num_rows > 0) {
        $message = "អ៊ីមែលនេះមានអ្នកប្រើរួចហើយ!";
        $toastClass = "bg-warning text-dark";
    } else {
        $stmt = $conn->prepare("INSERT INTO userdata (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $hashedPassword);

        if ($stmt->execute()) {
            $message = "បង្កើតគណនីបានជោគជ័យ!";
            $toastClass = "bg-success";
        } else {
            $message = "មានបញ្ហា: " . $stmt->error;
            $toastClass = "bg-danger";
        }
        $stmt->close();
    }
    $checkEmailStmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ចុះឈ្មោះប្រើប្រាស់ | Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@300;400;700&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --main-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        body {
            background: var(--main-gradient);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Kantumruy Pro', sans-serif;
        }

        .register-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            padding: 40px;
            width: 100%;
            max-width: 450px;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .icon-circle {
            width: 80px;
            height: 80px;
            background: var(--main-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            color: white;
            font-size: 35px;
            box-shadow: 0 5px 15px rgba(118, 75, 162, 0.4);
        }

        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: #444;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px;
            border: 1px solid #ddd;
            transition: 0.3s;
        }

        .form-control:focus {
            box-shadow: 0 0 15px rgba(102, 126, 234, 0.2);
            border-color: #667eea;
        }

        .btn-register {
            background: var(--main-gradient);
            border: none;
            border-radius: 12px;
            padding: 12px;
            font-weight: 700;
            color: white;
            width: 100%;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(118, 75, 162, 0.4);
            color: white;
        }

        .login-link a {
            color: #764ba2;
            text-decoration: none;
            font-weight: 700;
        }

        /* ប៊ូតុងបង្ហាញ/លាក់ លេខសម្ងាត់ */
        .password-group {
            position: relative;
        }
        .toggle-password {
            position: absolute;
            right: 15px;
            top: 42px;
            cursor: pointer;
            color: #777;
        }

        /* Toast Container */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
        }
    </style>
</head>
<body>

    <div class="toast-container">
        <?php if ($message): ?>
            <div id="regToast" class="toast align-items-center text-white border-0 <?php echo $toastClass; ?>" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-bell me-2"></i> <?php echo $message; ?>
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <div class="container d-flex justify-content-center">
        <div class="register-card">
            <div class="text-center">
                <div class="icon-circle">
                    <i class="fas fa-user-plus"></i>
                </div>
                <h3 class="fw-bold">បង្កើតគណនីថ្មី</h3>
                <p class="text-muted">សូមបំពេញព័ត៌មានខាងក្រោម</p>
            </div>

            <form method="POST" id="registerForm">
                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-user me-2"></i>ឈ្មោះអ្នកប្រើប្រាស់</label>
                    <input type="text" name="username" class="form-control" placeholder="ឧទាហរណ៍: Nita" required>
                </div>

                <div class="mb-3">
                    <label class="form-label"><i class="fas fa-envelope me-2"></i>អ៊ីមែល</label>
                    <input type="email" name="email" class="form-control" placeholder="example@gmail.com" required>
                </div>

                <div class="mb-4 password-group">
                    <label class="form-label"><i class="fas fa-lock me-2"></i>លេខសម្ងាត់</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                    <i class="fas fa-eye toggle-password" id="eyeIcon"></i>
                </div>

                <button type="submit" class="btn btn-register">
                    <i class="fas fa-check-circle me-2"></i>ចុះឈ្មោះឥឡូវនេះ
                </button>

                <div class="mt-4 text-center login-link">
                    <p class="small text-muted">មានគណនីរួចហើយមែនទេ? 
                        <a href="login.php">ចូលប្រើប្រាស់</a>
                    </p>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // បង្ហាញ Toast
        var toastEl = document.getElementById('regToast');
        if (toastEl) {
            var toast = new bootstrap.Toast(toastEl, { delay: 4000 });
            toast.show();
        }

        // បង្ហាញ/លាក់ លេខសម្ងាត់
        const eyeIcon = document.getElementById('eyeIcon');
        const passwordInput = document.getElementById('password');

        eyeIcon.addEventListener('click', () => {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            eyeIcon.classList.toggle('fa-eye-slash');
        });

        // បន្ថែម Effect ពេលចុច Submit
        document.getElementById('registerForm').onsubmit = function() {
            const btn = document.querySelector('.btn-register');
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> កំពុងបញ្ជូន...';
            btn.style.pointerEvents = 'none';
        };
    </script>
</body>
</html>