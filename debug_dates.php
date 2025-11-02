<?php
require_once 'config.php';

// Debug script to check date issues
$conn = getConnection();

echo "<h2>Date Debug Information</h2>";

// Check applications table
echo "<h3>Applications Table Sample:</h3>";
$query = "SELECT id, title, created_at, updated_at FROM applications LIMIT 5";
$result = $conn->query($query);

if ($result && $result->num_rows > 0) {
    echo "<table border='1'>";
    echo "<tr><th>ID</th><th>Title</th><th>Created At (Raw)</th><th>Updated At (Raw)</th><th>Formatted Created</th><th>Formatted Updated</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['id'] . "</td>";
        echo "<td>" . htmlspecialchars($row['title']) . "</td>";
        echo "<td>" . $row['created_at'] . "</td>";
        echo "<td>" . $row['updated_at'] . "</td>";
        echo "<td>" . formatDate($row['created_at']) . "</td>";
        echo "<td>" . formatDate($row['updated_at']) . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<p>No applications found or error occurred.</p>";
}

// Check for problematic dates
echo "<h3>Problematic Dates Check:</h3>";
$problem_query = "SELECT COUNT(*) as count FROM applications WHERE created_at IS NULL OR created_at = '0000-00-00 00:00:00' OR created_at = ''";
$problem_result = $conn->query($problem_query);
if ($problem_result) {
    $problem_count = $problem_result->fetch_assoc()['count'];
    echo "<p>Applications with problematic created_at dates: <strong>$problem_count</strong></p>";
}

// Check timezone
echo "<h3>Server Information:</h3>";
echo "<p>PHP Timezone: " . date_default_timezone_get() . "</p>";
echo "<p>Current PHP Date: " . date('Y-m-d H:i:s') . "</p>";
echo "<p>MySQL Timezone: ";
$tz_result = $conn->query("SELECT @@session.time_zone as tz");
if ($tz_result) {
    $tz = $tz_result->fetch_assoc()['tz'];
    echo $tz;
}
echo "</p>";

$conn->close();
?>
