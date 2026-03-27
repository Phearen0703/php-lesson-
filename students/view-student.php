<?php
include "dbconfig.php";

// ១. បង្កើតលក្ខខណ្ឌស្វែងរក
$search_query = "";
if (isset($_GET['search'])) {
    $search_query = $conn->real_escape_string($_GET['search']); // ការពារ SQL Injection
    $sql = "SELECT * FROM students WHERE name LIKE '%$search_query%' ORDER BY id DESC";
} else {
    $sql = "SELECT * FROM students ORDER BY id DESC"; // បង្ហាញអ្នកមកថ្មីនៅខាងលើ
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="km">
<head>
    <meta charset="UTF-8">
    <title>បញ្ជីឈ្មោះសិស្ស | Student List</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.0/css/bootstrap.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .container { background: #fff; padding: 30px; border-radius: 12px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); margin-top: 40px; }
        h2 { color: #2c3e50; font-weight: bold; margin-bottom: 25px; border-left: 5px solid #337ab7; padding-left: 15px; }
        .search-box { background: #f1f3f5; padding: 15px; border-radius: 8px; margin-bottom: 25px; }
        .table thead { background-color: #337ab7; color: white; }
        .table-hover tbody tr:hover { background-color: #f2f2f2; transition: 0.3s; }
        .btn-action { margin-right: 5px; }
    </style>
</head>
<body>

<div class="container">
    <h2><span class="glyphicon glyphicon-list-alt"></span> បញ្ជីព័ត៌មានសិស្ស</h2>

    <div class="row search-box">
        <div class="col-md-8">
            <form action="" method="GET" class="form-inline">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="ស្វែងរកតាមឈ្មោះ..." value="<?php echo htmlspecialchars($search_query); ?>" style="width: 250px;">
                    <div class="input-group-btn">
                        <button type="submit" class="btn btn-primary">
                            <span class="glyphicon glyphicon-search"></span> ស្វែងរក
                        </button>
                    </div>
                </div>
                <?php if($search_query != ""): ?>
                    <a href="view-student.php" class="btn btn-default">បង្ហាញទាំងអស់</a>
                <?php endif; ?>
            </form>
        </div>
        <div class="col-md-4 text-right">
            <a href="create-student.php" class="btn btn-success">
                <span class="glyphicon glyphicon-plus"></span> បន្ថែមសិស្សថ្មី
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered table-hover">
            <thead>
                <tr>
                    <th width="80">ID</th>
                    <th>ឈ្មោះសិស្ស (Name)</th>
                    <th width="100">អាយុ</th>
                    <th>អ៊ីមែល (Email)</th>
                    <th width="180" class="text-center">សកម្មភាព</th>
                </tr>
            </thead>
            <tbody>
                <?php
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><strong><?php echo $row['name']; ?></strong></td>
                        <td><?php echo $row['age']; ?></td>
                        <td><?php echo $row['email']; ?></td>
                        <td class="text-center">
                            <a class="btn btn-info btn-sm btn-action" href="update-student.php?id=<?php echo $row['id']; ?>">
                                <span class="glyphicon glyphicon-edit"></span> កែប្រែ
                            </a>
                            <a class="btn btn-danger btn-sm btn-action" href="delete-student.php?id=<?php echo $row['id']; ?>" onclick="return confirm('តើអ្នកប្រាកដថាចង់លុបទិន្នន័យនេះឬ?')">
                                <span class="glyphicon glyphicon-trash"></span> លុប
                            </a>
                        </td>
                    </tr>
                <?php       
                    }
                } else {
                    echo "<tr><td colspan='5' class='text-center text-danger'>
                            <br><span class='glyphicon glyphicon-exclamation-sign'></span> រកមិនឃើញទិន្នន័យសម្រាប់ឈ្មោះ <b>$search_query</b> ឡើយ!<br><br>
                          </td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>