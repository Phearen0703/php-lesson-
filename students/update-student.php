<?php
include "dbconfig.php";

// ១. ផ្នែកសម្រាប់រក្សាទុកទិន្នន័យដែលបានកែប្រែ (Update Process)
if (isset($_POST['update'])) {
    $stu_id = $conn->real_escape_string($_POST['stu_id']);
    $name = $conn->real_escape_string($_POST['name']);
    $age = $conn->real_escape_string($_POST['age']);
    $email = $conn->real_escape_string($_POST['email']);

    $sql = "UPDATE `students` SET `name`='$name', `age`='$age', `email`='$email' WHERE `id`='$stu_id'";
    $result = $conn->query($sql);

    if ($result == TRUE) {
        header('Location: view-student.php?msg=updated');
    } else {
        $error_msg = "Error: " . $conn->error;
    }
}

// ២. ផ្នែកសម្រាប់ទាញទិន្នន័យចាស់មកបង្ហាញក្នុង Form (Fetch Data)
if (isset($_GET['id'])) {
    $stu_id = $conn->real_escape_string($_GET['id']);
    $sql = "SELECT * FROM students WHERE id='$stu_id'";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $id = $row['id'];
        $name = $row['name'];
        $age = $row['age'];
        $email = $row['email'];
    } else {
        header('Location: view-student.php');
        exit();
    }
} else {
    header('Location: view-student.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>កែប្រែព័ត៌មានសិស្ស</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
    <style>
        body { background-color: #f4f7f6; font-family: 'Segoe UI', Tahoma, sans-serif; }
        .container { margin-top: 50px; }
        .panel { border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
        .panel-heading { font-weight: bold; background-color: #f39c12 !important; color: white !important; }
        label { margin-top: 10px; }
    </style>
</head>
<body>

<div class="container">
    <div class="row">
        <div class="col-md-6 col-md-offset-3">
            <div class="panel panel-warning">
                <div class="panel-heading text-center">
                    <span class="glyphicon glyphicon-edit"></span> កែប្រែព័ត៌មានសិស្ស (ID: <?php echo $id; ?>)
                </div>
                <div class="panel-body">
                    
                    <?php if(isset($error_msg)): ?>
                        <div class="alert alert-danger"><?php echo $error_msg; ?></div>
                    <?php endif; ?>

                    <form action="" method="post">
                        <input type="hidden" name="stu_id" value="<?php echo $id; ?>">

                        <div class="form-group">
                            <label>ឈ្មោះសិស្ស:</label>
                            <input type="text" name="name" class="form-control" value="<?php echo htmlspecialchars($name); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>អាយុ:</label>
                            <input type="number" name="age" class="form-control" value="<?php echo htmlspecialchars($age); ?>" required>
                        </div>

                        <div class="form-group">
                            <label>អ៊ីមែល:</label>
                            <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($email); ?>" required>
                        </div>

                        <hr>
                        <div class="text-right">
                            <a href="view-student.php" class="btn btn-default">បោះបង់</a>
                            <button type="submit" name="update" class="btn btn-warning">
                                <span class="glyphicon glyphicon-refresh"></span> ធ្វើបច្ចុប្បន្នភាព
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

</body>
</html>