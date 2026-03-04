<?php
include "../dbconfig.php";

$message = "";
$toastClass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    if ($password === $confirmPassword) {
        // ឆែកមើលអ៊ីមែលម្តងទៀតមុននឹង Update
        $check = $conn->prepare("SELECT email FROM userdata WHERE email = ?");
        $check->bind_param("s", $email);
        $check->execute();
        $check->store_result();

        if ($check->num_rows > 0) {
            $stmt = $conn->prepare("UPDATE userdata SET password = ? WHERE email = ?");
            $stmt->bind_param("ss", $hashedPassword, $email);

            if ($stmt->execute()) {
                $message = "ផ្លាស់ប្តូរលេខសម្ងាត់ជោគជ័យ!";
                $toastClass = "bg-success";
            } else {
                $message = "មានបញ្ហាបច្ចេកទេសក្នុងការផ្លាស់ប្តូរ!";
                $toastClass = "bg-danger";
            }
            $stmt->close();
        } else {
            $message = "រកមិនឃើញអ៊ីមែលនេះក្នុងប្រព័ន្ធទេ!";
            $toastClass = "bg-danger";
        }
        $check->close();
    } else {
        $message = "លេខសម្ងាត់ទាំងពីរមិនដូចគ្នាទេ!";
        $toastClass = "bg-warning";
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>កំណត់លេខសម្ងាត់ឡើងវិញ | Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            font-family: 'Kantumruy Pro', sans-serif;
        }
        .reset-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 35px;
            width: 100%;
            max-width: 400px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .status-icon {
            position: absolute;
            right: 15px;
            top: 40px;
        }
    </style>
</head>
<body>

    <div class="container d-flex justify-content-center shadow-lg">
        <div class="toast-container position-fixed top-0 end-0 p-3">
            <?php if ($message): ?>
                <div id="liveToast" class="toast align-items-center text-white border-0 <?php echo $toastClass; ?>" role="alert">
                    <div class="d-flex">
                        <div class="toast-body">
                            <i class="fas fa-info-circle me-2"></i> <?php echo $message; ?>
                        </div>
                        <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                    </div>
                </div>
            <?php endif; ?>
        </div>

        <div class="reset-card">
            <div class="text-center mb-4">
                <i class="fas fa-shield-alt fa-3x mb-2" style="color: #764ba2;"></i>
                <h4 class="fw-bold">កំណត់លេខសម្ងាត់ថ្មី</h4>
            </div>

            <form action="" method="post">
                <div class="mb-3 position-relative">
                    <label class="form-label fw-bold small"><i class="fas fa-envelope me-1"></i> អ៊ីមែល</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="បញ្ចូលអ៊ីមែល" required>
                    <span id="email-check" class="status-icon"></span>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-bold small"><i class="fas fa-lock me-1"></i> លេខសម្ងាត់ថ្មី</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-bold small"><i class="fas fa-check-double me-1"></i> បញ្ជាក់លេខសម្ងាត់</label>
                    <input type="password" name="confirm_password" class="form-control" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn w-100 fw-bold py-2 text-white" style="background: #764ba2;">
                    រក្សាទុកលេខសម្ងាត់ថ្មី
                </button>

                <div class="mt-4 text-center">
                    <p class="small">
                        <a href="register.php" class="text-decoration-none fw-bold text-primary">បង្កើតគណនី</a> 
                        <span class="mx-2 text-muted">|</span>
                        <a href="login.php" class="text-decoration-none fw-bold text-secondary">ចូលប្រើប្រាស់</a>
                    </p>
                </div>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function () {
            // ឆែកមើលអ៊ីមែលជាមួយ AJAX
            $('#email').on('blur', function () {
                var email = $(this).val();
                if (email) {
                    $.ajax({
                        url: 'check_email.php',
                        type: 'POST',
                        data: { email: email },
                        success: function (response) {
                            if (response.trim() == 'exists') {
                                $('#email-check').html('<i class="fas fa-check-circle text-success"></i>');
                            } else {
                                $('#email-check').html('<i class="fas fa-times-circle text-danger"></i>');
                            }
                        }
                    });
                }
            });

            // បង្ហាញ Toast
            var toastEl = document.getElementById('liveToast');
            if (toastEl) {
                var toast = new bootstrap.Toast(toastEl);
                toast.show();
            }
        });
    </script>
</body>
</html>