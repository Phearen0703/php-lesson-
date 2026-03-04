<?php
include "dbconfig.php";

if (isset($_POST['submit'])) {
    // ប្រើ real_escape_string ដើម្បីការពារការវាយប្រហារ SQL Injection
    $name = $conn->real_escape_string($_POST['name']);
    $age = $conn->real_escape_string($_POST['age']);
    $email = $conn->real_escape_string($_POST['email']);

    $sql = "INSERT INTO `students`(`name`, `age`, `email`) VALUES ('$name','$age','$email')";
    $result = $conn->query($sql);

    if ($result == TRUE) {
        header('Location: view-student.php?msg=success');
    } else {
        $error_msg = "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>បន្ថែមព័ត៌មានសិស្ស</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Kantumruy Pro', sans-serif; }
        .container { margin-top: 50px; }
        .panel { border-radius: 10px; box-shadow: 0 4px 8px rgba(0,0,0,0.1); }
        .panel-heading { font-weight: bold; font-size: 1.2em; }
    </style>
</head>
<body>

<div class="container">
    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <div class="panel panel-primary">
                <div class="panel-heading text-center">
                    <span class="glyphicon glyphicon-user"></span> បញ្ចូលព័ត៌មានសិស្សថ្មី
                </div>
                <div class="panel-body">
                    
                    <?php if(isset($error_msg)): ?>
                        <div class="alert alert-danger"><?php echo $error_msg; ?></div>
                    <?php endif; ?>

                    <form action="" method="POST">
                        <div class="form-group">
                            <label for="name">ឈ្មោះសិស្ស (Name):</label>
                            <input type="text" name="name" class="form-control" placeholder="បញ្ចូលឈ្មោះ..." required>
                        </div>

                        <div class="form-group">
                            <label for="age">អាយុ (Age):</label>
                            <input type="number" name="age" class="form-control" placeholder="បញ្ចូលអាយុ..." required>
                        </div>

                        <div class="form-group">
                            <label for="email">អ៊ីមែល (Email):</label>
                            <input type="email" name="email" class="form-control" placeholder="example@mail.com" required>
                        </div>

                        <hr>
                        <div class="text-right">
                            <a href="view-student.php" class="btn btn-default">បោះបង់</a>
                            <button type="submit" name="submit" class="btn btn-success">
                                <span class="glyphicon glyphicon-floppy-disk"></span> រក្សាទុកទិន្នន័យ
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <p class="text-center text-muted"><small>&copy; 2026 Student Management System</small></p>
        </div>
    </div>
</div>

</body>
</html>