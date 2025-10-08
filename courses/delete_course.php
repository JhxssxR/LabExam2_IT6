<?php
require_once '../database.php';

$course_id = $_GET['id'];

// Check if any students are enrolled in this course
$checkStmt = $conn->prepare("SELECT COUNT(*) FROM students WHERE course_id = ?");
$checkStmt->execute([$course_id]);
$count = $checkStmt->fetchColumn();

if ($count > 0) {
    echo "<script>
        alert('Cannot delete course: Students are still enrolled.');
        window.location.href = 'delete_course.php';
    </script>";
    exit;
}

// Proceed with deletion
$deleteStmt = $conn->prepare("DELETE FROM courses WHERE course_id = ?");
$deleteStmt->execute([$course_id]);

echo "<script>
    
    window.location.href = '../index.php';
</script>";
?>
