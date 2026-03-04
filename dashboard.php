<?php
session_start();

// ត្រួតពិនិត្យ Session បើគ្មានទេ ត្រូវត្រឡប់ទៅទំព័រ Login វិញ
if (!isset($_SESSION['email'])) {
    header("Location: auth/login.php");
    exit();
}

$user_email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ផ្ទាំងគ្រប់គ្រង | Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;700&display=swap" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Kantumruy Pro', sans-serif;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .dashboard-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            padding: 30px;
            margin-top: 50px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-dark shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#"><i class="fas fa-chart-line me-2"></i>My Dashboard</a>
            <div class="d-flex">
                <span class="navbar-text text-white me-3 d-none d-md-block">
                    ស្វាគមន៍: <strong><?php echo $user_email; ?></strong>
                </span>
                <a href="auth/logout.php" class="btn btn-light btn-sm fw-bold text-danger">
                    <i class="fas fa-sign-out-alt me-1"></i>ចាកចេញ
                </a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="dashboard-card text-center">
                    <i class="fas fa-user-circle fa-5x text-muted mb-3"></i>
                    <h2 class="fw-bold">សួស្តី! អ្នកបានចូលប្រើប្រាស់ជោគជ័យ</h2>
                    <p class="text-muted">នេះគឺជាទំព័រគ្រប់គ្រងចម្បងរបស់អ្នក។</p>
                    <hr>
                    <div class="row mt-4">
                        <div class="col-md-4">
                            <div class="p-3 border rounded">
                                <h4 class="fw-bold">Email</h4>
                                <p class="small"><?php echo $user_email; ?></p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border rounded bg-light">
                                <h4 class="fw-bold">Status</h4>
                                <span class="badge bg-success">Active</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-3 border rounded">
                                <h4 class="fw-bold">Role</h4>
                                <p class="small">User</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>