<?php
include_once dirname(__DIR__, 2) . "/views/layouts/header.php";
require_once dirname(__DIR__, 2) . "/controllers/DepartmentController.php";

$departmentController = new DepartmentController($db);

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $departmentId = $_GET['id'];
    
    $department = $departmentController->show($departmentId); 

    if (!$department) {
        header("Location: route.php?action=departments");
        exit();
    }
} else {
    header("Location: route.php?action=departments");
    exit();
}


?>

<main class="content">
    <div class="container-fluid p-0">
        <div class="row">
            <div class="col-12 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Edit Department</h5>
                    </div>
                    <div class="card-body">
                        <form action="route.php?action=update_department&id=<?php echo $department['id']; ?>" method="POST">
                            <div class="mb-3">
                                <label for="name" class="form-label">Department Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($department['name']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="description" class="form-label">Description</label>
                                <textarea class="form-control" id="description" name="description" rows="4"><?php echo htmlspecialchars($department['description']); ?></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Update Department</button>
                            <a href="route.php?action=departments" class="btn btn-danger">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php
include_once dirname(__DIR__, 2) . "/views/layouts/footer.php";
?>