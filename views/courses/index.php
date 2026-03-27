<?php
include_once dirname(__DIR__) . "/layouts/header.php";
$database = new Database();
$db = $database->getConnection();
require_once dirname(__DIR__,2) . "/controllers/CourseController.php";
$courseController = new CourseController($db);
$courses = $courseController->index();



?>
<main class="content">
    <div class="container-fluid p-0">

        <div class="row mb-4 align-items-center justify-content-between">
            <div class="col-auto">
                <h1 class="h3 mb-0"><strong>Course</strong> Management</h1>
            </div>
            <div class="col-auto">
                <a href="route.php?action=add_course" class="btn btn-primary shadow-sm">
                    <i class="align-middle" data-feather="plus"></i> <span class="align-middle"> Add New Course</span>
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
                                    <th class="py-3">Course Code</th>
                                    <th class="py-3">Course Name</th>
                                    <th class="d-none d-xl-table-cell py-3">Department</th>
                                    <th class="d-none d-xl-table-cell py-3">Credits</th>
                                    <th class="text-center py-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if(!empty($courses)): ?>
                                    <?php $i = 0; ?>
                                    <?php foreach($courses as $course): ?>
                                        <tr>
                                            <td class="align-middle"><?php echo ++$i; ?></td>
                                            <td class="align-middle">
                                                <span class="fw-bold text-dark"><?php echo $course['course_code']; ?></span>
                                            </td>
                                            <td class="d-none d-xl-table-cell align-middle text-muted">
                                                <?php 
                                                    echo (strlen($course['name']) > 60) ? substr($course['name'], 0, 60) . '...' : $course['name']; 
                                                ?>
                                            </td>
                                            <td class="d-none d-xl-table-cell align-middle text-muted">
                                                <?php echo $course['departement_name']; ?>
                                            <td class="d-none d-xl-table-cell align-middle text-muted">
                                                <?php echo $course['credits']; ?>
                                            </td>
                                            <td class="text-center align-middle">
                                                <div class="btn-group">
                                                <div class="btn-group">
                                                    <a href="route.php?action=edit_course&id=<?php echo $course['id']; ?>" class="btn btn-sm btn-warning m-1"><i class="fa-solid fa-pen"></i> Edit</a>
                                                    <a href="route.php?action=delete_course&id=<?php echo $course['id']; ?>" class="btn btn-sm btn-danger m-1"><i class="fa-solid fa-trash"></i> Delete</a>
                                                </div>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="mb-2" data-feather="inbox" style="width: 48px; height: 48px; opacity: 0.2;"></i>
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