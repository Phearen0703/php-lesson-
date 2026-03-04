<?php
include "dbconfig.php";

if (isset($_GET['id'])) {
    // ប្រើ real_escape_string ដើម្បីការពារ SQL Injection
    $stu_id = $conn->real_escape_string($_GET['id']);

    // បង្កើត SQL សម្រាប់លុបទិន្នន័យ
    $sql = "DELETE FROM students WHERE id = '$stu_id'";
    
    $result = $conn->query($sql);

    if ($result == TRUE) {
        // បញ្ជូនត្រឡប់ទៅទំព័រ view-student.php ជាមួយសារបញ្ជាក់
        header('Location: view-student.php?msg=deleted');
        exit();
    } else {
        // បង្ហាញកំហុសប្រសិនបើមានបញ្ហា
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
} else {
    // ប្រសិនបើគ្មាន ID ផ្ញើមកទេ ឱ្យត្រឡប់ទៅទំព័រដើមវិញ
    header('Location: view-student.php');
    exit();
}

$conn->close();
?>