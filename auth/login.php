<?php
// ១. ភ្ជាប់ទៅកាន់ Database
include '../dbconfig.php';
$message = "";
$toastClass = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = $_POST['password'];

    // ២. ទាញយកទិន្នន័យពី Database តាមអ៊ីមែល
    $stmt = $conn->prepare("SELECT password FROM userdata WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($db_password);
        $stmt->fetch();

        // ៣. ផ្ទៀងផ្ទាត់ Password ដែលបាន Hash
        if (password_verify($password, $db_password)) {
            session_start();
            $_SESSION['email'] = $email;
            header("Location: ../dashboard.php");
            exit();
        } else {
            $message = "ពាក្យសម្ងាត់មិនត្រឹមត្រូវ!";
            $toastClass = "bg-danger";
        }
    } else {
        $message = "រកមិនឃើញអ៊ីមែលនេះឡើយ!";
        $toastClass = "bg-warning";
    }
    $stmt->close();
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ចូលប្រើប្រាស់ប្រព័ន្ធ</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Kantumruy Pro', sans-serif; }
        .login-card { width: 380px; border: none; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .btn-success { background-color: #28a745; border: none; padding: 10px; font-weight: 600; }
    </style>
</head>
<body class="d-flex align-items-center justify-content-center" style="min-height: 100vh;">

    <div class="container d-flex flex-column align-items-center">
        <?php if ($message): ?>
            <div class="toast show align-items-center text-white <?php echo $toastClass; ?> border-0 mb-3" role="alert">
                <div class="d-flex">
                    <div class="toast-body"><?php echo $message; ?></div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        <?php endif; ?>

        <div class="card login-card p-4">
            <div class="text-center">
                <i class="fa fa-user-circle-o fa-4x text-success mb-3"></i>
                <h4 class="mb-4">ចូលប្រើប្រាស់គណនី</h4>
            </div>
            
            <form action="" method="post">
                <div class="mb-3">
                    <label class="form-label"><i class="fa fa-envelope"></i> អ៊ីមែល</label>
                    <input type="email" name="email" class="form-control" placeholder="example@mail.com" required>
                </div>
                <div class="mb-3">
                    <label class="form-label"><i class="fa fa-lock"></i> ពាក្យសម្ងាត់</label>
                    <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-success">យល់ព្រមចូល</button>
                </div>
                <div class="text-center mt-4">
                    <p class="small">មិនទាន់មានគណនី? <a href="register.php" class="text-decoration-none">ចុះឈ្មោះនៅទីនេះ</a></p>
                    <a href="resetpassword.php" class="small text-muted text-decoration-none">ភ្លេចពាក្យសម្ងាត់?</a>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>