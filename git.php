<?php
// Database connection settings
$host = "localhost";      // Change if needed
$username = "root";       // Your DB username
$password = "";           // Your DB password
$database = "school";     // Your DB name

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// SQL query to fetch all student records
$sql = "SELECT * FROM students";
$result = $conn->query($sql);

// Start HTML output
echo "<!DOCTYPE html>
<html>
<head>
    <title>Student Records</title>
    <style>
        table {
            border-collapse: collapse;
            width: 70%;
            margin: 20px auto;
        }
        th, td {
            border: 1px solid #333;
            padding: 8px 12px;
            text-align: center;
        }
        th {
            background-color: #f2f2f2;
        }
        caption {
            font-size: 1.5em;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>";

echo "<table>";
echo "<caption>Student Records</caption>";

// Check if records exist
if ($result->num_rows > 0) {
    // Fetch column headers dynamically
    $fields = $result->fetch_fields();
    echo "<tr>";
    foreach ($fields as $field) {
        echo "<th>" . htmlspecialchars($field->name) . "</th>";
    }
    echo "</tr>";

    // Output data rows
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        foreach ($row as $data) {
            echo "<td>" . htmlspecialchars($data) . "</td>";
        }
        echo "</tr>";
    }
} else {
    echo "<tr><td colspan='100%'>No student records found.</td></tr>";
}

echo "</table>";
echo "</body></html>";

// Close connection
$conn->close();
?>
