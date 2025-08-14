<?php
$servername = "localhost";
$username = "root"; // Change if necessary
$password = "";
$database = "student_db";

// Create a connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $course = $_POST['course'];

    // Insert data into database
    $sql = "INSERT INTO students (name, email, mobile, course) VALUES ('$name', '$email', '$mobile', '$course')";
    
    if ($conn->query($sql) === TRUE) {
        echo "Student registered successfully!";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Registration</title>
</head>
<body>
    <h2>Student Registration Form</h2>
    <form method="POST">
        <label>Name:</label>
        <input type="text" name="name" required><br><br>

        <label>Email:</label>
        <input type="email" name="email" required><br><br>

        <label>Mobile:</label>
        <input type="text" name="mobile" required><br><br>

        <label>Course:</label>
        <select name="course" required>
            <option value="B.Tech">B.Tech</option>
            <option value="B.Sc">B.Sc</option>
            <option value="MBA">MBA</option>
            <option value="M.Tech">M.Tech</option>
        </select><br><br>

        <button type="submit">Register</button>
    </form>
</body>
</html>
