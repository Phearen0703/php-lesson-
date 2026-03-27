<?php
include_once dirname(__DIR__, 2) . "/views/layouts/header.php";
include_once dirname(__DIR__, 2) . "/controllers/DepartmentController.php";
$departmentController = new DepartmentController($db);
$departments = $departmentController->index();

?>
<main class="content">
    <div class="container-fluid p-0">

        <div class="row mb-4 align-items-center justify-content-between">
            <div class="col-auto">
                <h1 class="h3 mb-0"><strong>Department</strong> Management</h1>
            </div>
            <div class="col-auto">
                <a href="route.php?action=add_department" class="btn btn-primary shadow-sm">
                    <i class="align-middle" data-feather="plus"></i> <span class="align-middle"> Add New Department</span>
                </a>
            </div>
        </div>

        <div class="row">
            <div class="col-12 col-lg-12 col-xxl-12 d-flex">
                <div class="card flex-fill shadow-sm border-0">
                    <div class="table-responsive">
                        <table class="table table-hover my-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="py-3">N.o</th>
                                    <th class="py-3">Department Name</th>
                                    <th class="d-none d-xl-table-cell py-3">Description</th>
                                    <th class="text-center py-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($departments)): ?>
                                    <?php $i = 0; ?>
                                    <?php foreach ($departments as $department): ?>
                                        <tr>
                                            <td class="align-middle"><?php echo ++$i ?></td>
                                            <td class="align-middle">
                                                <span class="fw-bold text-dark"><?php echo $department['name']; ?></span>
                                            </td>
                                            <td class="d-none d-xl-table-cell align-middle text-muted">
                                                <?php
                                                // បង្ហាញត្រឹម ៥០ តួ ដើម្បីកុំឱ្យវែងពេក
                                                echo (strlen($department['description']) > 60) ? substr($department['description'], 0, 60) . '...' : $department['description'];
                                                ?>
                                            </td>
                                            <td class="text-center align-middle ">
                                                <div class="btn-group">
                                                    <a href="route.php?action=edit_department&id=<?php echo $department['id']; ?>" class="btn btn-sm btn-warning m-1"><i class="fa-solid fa-pen"></i> Edit</a>
                                                    <a href="route.php?action=delete_department&id=<?php echo $department['id']; ?>" class="btn btn-sm btn-danger m-1"><i class="fa-solid fa-trash"></i> Delete</a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">
                                            <i class="mb-2" data-feather="inbox"
                                                style="width: 48px; height: 48px; opacity: 0.2;"></i>
                                            <p>No courses found in the database.</p>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

    </div>
</main>
<?php
include_once dirname(__DIR__) . "/layouts/footer.php";
?>