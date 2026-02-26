<?php
// Set the timezone to ensure the date is accurate
date_default_timezone_set('Asia/Kolkata'); 

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Capture Data
    $name     = $_POST['name'];
    $dept     = $_POST['dept'];
    $semester = $_POST['semester'];
    $event    = $_POST['event'];
    $status   = $_POST['status'];
    $date     = date("d-M-Y"); // Format: 09-Feb-2026

    // 2. Security Check: Don't save if name or event is empty
    if (!empty($name) && !empty($event)) {
        $file = fopen("data.csv", "a");

        fputcsv($file, [
            $name,
            $dept,
            $semester,
            $event,
            $status,
            $date
        ]);

        fclose($file);
        
        // Redirect to a success view
        header("Location: view.php?status=success");
        exit();
    } else {
        // Redirect back to dashboard if fields were empty
        header("Location: dashboard.html?error=emptyfields");
        exit();
    }
} else {
    // Redirect if someone tries to access save.php directly
    header("Location: dashboard.html");
    exit();
}
?>