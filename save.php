<?php
$conn = new mysqli("localhost", "root", "", "ojt_db");

if ($conn->connect_error) {
    die("Connection failed");
}

$name = $_POST['name'];
$date = $_POST['date'];
$time_in = $_POST['time_in'];
$time_out = $_POST['time_out'];
$remarks = $_POST['remarks'];

// Schedule
$work_end = strtotime("17:00");
$actual_out = strtotime($time_out);

// Overtime calculation
$overtime = 0;
if ($actual_out > $work_end) {
    $overtime = ($actual_out - $work_end) / 3600;
}

$total_hours = (strtotime($time_out) - strtotime($time_in)) / 3600;

$sql = "INSERT INTO time_logs 
(name, log_date, time_in, time_out, overtime, total_hours, remarks)
VALUES
('$name','$date','$time_in','$time_out','$overtime','$total_hours','$remarks')";

$conn->query($sql);
$conn->close();

echo "Saved successfully! <a href='index.php'>Back</a>";
?>
