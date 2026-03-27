<?php
include_once dirname(__DIR__,2) . "/views/layouts/header.php";
require_once dirname(__DIR__,2) . "/controllers/DepartmentController.php";
$departmentController = new DepartmentController($db);
 $departments = $departmentController->index();


?>
<main class="content">
    <div class="container-fluid p-0">
        <div class="row">
            <div class="col-12 col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Create New Course</h5>
                    </div>
                    <div class="card-body">
                        <form action="route.php?action=store_course" method="POST">
                            <div class="mb-3">
                                <label for="code" class="form-label">Course Code</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" id="code" name="code" readonly required placeholder="Auto-generated">
                                    <button class="btn btn-outline-secondary" type="button" id="re-generate">
                                        <i class="align-middle" data-feather="refresh-cw"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label for="name" class="form-label">Course Name</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                            </div>
                            <div class="mb-3">
                                <label for="credits" class="form-label">Credits</label>
                                <input type="number" class="form-control" id="credits" name="credits" required min="0">
                            </div>
                            <div class="mb-3">
                                <label for="department_id" class="form-label">Department</label>
                                <select class="form-select" id="department_id" name="department_id" required
                                        data-placeholder="Select a department">
                                    <option value="" disabled selected>Select a department</option>
                                    <?php
                                    if (!empty($departments)) {
                                        foreach ($departments as $department) {
                                            echo '<option value="' . $department['id'] . '">' . htmlspecialchars($department['name']) . '</option>';
                                        }
                                    } else {
                                        echo '<option value="" disabled>No departments available</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                            <button type="submit" class="btn btn-primary">Create Course</button>
                            <a href="route.php?action=courses" class="btn btn-danger">Cancel</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<script>
document.addEventListener("DOMContentLoaded", function() {
    const deptSelect = document.getElementById('department_id');
    const codeInput = document.getElementById('code');
    const refreshBtn = document.getElementById('re-generate');

    function generateCode() {
        const deptText = deptSelect.options[deptSelect.selectedIndex].text;
        if (deptSelect.value === "") return;

        const prefix = deptText.split(' ')
                               .map(word => word[0])
                               .join('')
                               .toUpperCase()
                               .substring(0, 3);

        const randomNum = Math.floor(1000 + Math.random() * 9000);

        codeInput.value = prefix + "-" + randomNum;
    }


    deptSelect.addEventListener('change', generateCode);

    refreshBtn.addEventListener('click', generateCode);
});
</script>
<?php
include_once dirname(__DIR__,2) . "/views/layouts/footer.php";
?>