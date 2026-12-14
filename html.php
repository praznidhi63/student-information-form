<?php

$server_name = "localhost";
$username = "root";
$password = "";
$database_name = "database123";

$conn = mysqli_connect(
    $server_name,
    $username,
    $password,
    $database_name
);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

if (isset($_POST['save'])) {
   
    // Duplicate email checking
    $email = trim($_POST['email']);

    $check = "SELECT email FROM entry_details WHERE email = ?";

    $stmt = mysqli_prepare($conn, $check);

    mysqli_stmt_bind_param($stmt, "s", $email);

    mysqli_stmt_execute($stmt);

    mysqli_stmt_store_result($stmt);

    if (mysqli_stmt_num_rows($stmt) > 0) {

        die("Email already exists! Please use another email.");

    }

    mysqli_stmt_close($stmt);

    // Student information
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $gender = $_POST['gender'];
    $message = $_POST['message'];
    $phone = $_POST['phone'];
    $date_of_birth = $_POST['bod'];
    $course = $_POST['course'] ?? '';

    $condition = isset($_POST['condition'])
        ? 'Accepted' : 'Not Accepted';

    // Photo upload
    $myfile = $_FILES['myfile']['name'];
    $tempname = $_FILES['myfile']['tmp_name'];

    $folder = __DIR__ . "/uploads/" . basename($myfile);

    move_uploaded_file($tempname, $folder);

    // Multiple file upload
    $multi = $_FILES['multi']['name'];

    $uploaded_files = [];

    foreach ($multi as $key => $filename) {

        if ($filename == "") {
            continue;
        }

        $tempname = $_FILES['multi']['tmp_name'][$key];

        $folder = __DIR__ . "/uploads/" . basename($filename);

        if (move_uploaded_file($tempname, $folder)) {
            $uploaded_files[] = $filename;
        }
    }

    $multi = implode(",", $uploaded_files);

    date_default_timezone_set("Asia/Kolkata");

    $submission_time = date("Y-m-d H:i:s");

    // Insert data
    $sql_query = "INSERT INTO entry_details
    (first_name, last_name, gender, email, phone, bod, course,
    `condition`, myfile, multi, message, submission_time)

    VALUES
    ('$first_name', '$last_name', '$gender', '$email', '$phone',
    '$date_of_birth', '$course', '$condition', '$myfile',
    '$multi', '$message', '$submission_time')";

    if (mysqli_query($conn, $sql_query)) {

        echo "New details inserted successfully!";

    } else {

        echo "Error: " . mysqli_error($conn);

    }

    mysqli_close($conn);
}

?>
