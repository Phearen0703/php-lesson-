<?php
// បើមាន Session រួចហើយ មិនបាច់ឱ្យគាត់ Login ម្ដងទៀតទេ ឱ្យទៅ Dashboard តែម្ដង
session_start();
if (isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in'] === true) {
    header("Location: public/index.php?action=dashboard");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Sign In</title>
    <link href="http://localhost/php%20mvc/public/css/app.css" rel="stylesheet">
</head>

<body>
    <main class="d-flex w-100">
        <div class="container d-flex flex-column">
            <div class="row vh-100">
                <div class="col-sm-10 col-md-8 col-lg-6 col-xl-5 mx-auto d-table h-100">
                    <div class="d-table-cell align-middle">

                        <div class="text-center mt-4">
                            <h1 class="h2">Welcome back!</h1>
                            <p class="lead">Sign in to your account to continue</p>
                        </div>

                        <?php if (isset($_GET['error'])): ?>
                            <div class="alert alert-danger text-center">
                                Username ឬ Password មិនត្រឹមត្រូវ!
                            </div>
                        <?php endif; ?>

                        <div class="card">
                            <div class="card-body">
                                <div class="m-sm-3">
                                    <form action="../../public/route.php?action=login_process" method="POST">
                                        <div class="mb-3">
                                            <label class="form-label">Username</label>
                                            <input class="form-control form-control-lg" type="text" name="username"
                                                placeholder="Enter your username" required />
                                        </div>
                                        <div class="mb-3">
                                            <label class="form-label">Password</label>
                                            <input class="form-control form-control-lg" type="password" name="password"
                                                placeholder="Enter your password" required />
                                        </div>
                                        
                                        <div class="d-grid gap-2 mt-3">
                                            <button type="submit" class="btn btn-lg btn-primary">Sign in</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script src="http://localhost/php%20mvc/public/js/app.js"></script>
</body>
</html>