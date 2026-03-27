<?php
include_once dirname(__DIR__,2) . "/views/layouts/header.php";
require_once dirname(__DIR__,2) . "/controllers/CourseController.php";
require_once dirname(__DIR__,2) . "/controllers/DepartmentController.php";
$courseController = new CourseController($db);
$course = $courseController->show($_GET['id']);
$departmentController = new DepartmentController($db);
$departments = $departmentController->index();
?>
<main class="content">
    <div class="container-fluid p-0">
        <div class="row">
            <div class="col-12 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Edit Course</h5>
                    </div>
                    <div class="card-body">
                        <form action="route.php?action=update_course&id=<?php echo $course['id']; ?>" method="POST">
                            <div class="mb-3">
                                <label for="code" class="form-label">Course Code</label>
                                <input type="text" class="form-control" id="code" name="code" value="<?php echo htmlspecialchars($course['course_code']); ?>" readonly required>
                            </div>
                            <div class="mb-3">
                                <label for="name" class="form-label">Course Name</label>
                                <input type="text" class="form-control" id="name" name="name" value="<?php echo htmlspecialchars($course['name']); ?>" required>
                            </div>
                            <div class="mb-3">
                                <label for="credits" class="form-label">Credits</label>
                                <input type="number" class="form-control" id="credits" name="credits" value="<?php echo htmlspecialchars($course['credits']); ?>" required min="0">
                            </div>
                            <div class="mb-3">
                                <label for="department_id" class="form-label">Department</label>
                                <select class="form-select" id="department_id" name="department_id" required>
                                    <option value="" disabled>Select a department</option>
                                    <?php
                                        if (!empty($departments)) {
                                            foreach ($departments as $department) {
                                                $currentDeptId = (int)$department['id'];
                                                var_dump($currentDeptId);
                                                
  
                                                $savedDeptId = isset($course['departement_id']) ? (int)$course['departement_id'] : 0;

                                                $selected = ($currentDeptId === $savedDeptId) ? 'selected' : '';

                                                echo '<option value="' . $department['id'] . '" ' . $selected . '>' 
                                                        . htmlspecialchars($department['name']) . 
                                                    '</option>';
                                            }
                                        }
                                        ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Update Course</button>
                            <a href="route.php?action=courses" class="btn btn-danger">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<?php
include_once dirname(__DIR__,2) . "/views/layouts/footer.php";
?>