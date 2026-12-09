<?php
include "db.php";

// Check form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Personal Information
    $student_name = $_POST['student_name'];
    $roll_number = $_POST['roll_number'];
    $email = $_POST['email'];
    $mobile = $_POST['mobile'];
    $dob = !empty($_POST['dob']) ? $_POST['dob'] : null;
    $nationality = $_POST['nationality'];
    $gender = $_POST['gender'];
    $category = $_POST['category'];

    // Academic Information
    $course = $_POST['course'];
    $admission_type = $_POST['admission_type'];
    $board = $_POST['board'];
    $percentage = ($_POST['percentage'] !== '')
        ? (float)$_POST['percentage'] : null;

    // Guardian Information
    $father_name = $_POST['father_name'];
    $mother_name = $_POST['mother_name'];
    $guardian_mobile = $_POST['guardian_mobile'];

    // Address Information
    $address = $_POST['address'];
    $district = $_POST['district'];
    $state = $_POST['state'];
    $pincode = $_POST['pincode'];

    $declaration = isset($_POST['declaration'])
        ? 'accepted' : 'not accepted';

    // Insert data into database
    $sql = "INSERT INTO admissions (
        student_name, roll_number, email, mobile, dob,
        nationality, gender, category, course,
        admission_type, board, percentage, father_name,
        mother_name, guardian_mobile, address, district,
        state, pincode, declaration
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Query error: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "sssssssssssdssssssss",
        $student_name,
        $roll_number,
        $email,
        $mobile,
        $dob,
        $nationality,
        $gender,
        $category,
        $course,
        $admission_type,
        $board,
        $percentage,
        $father_name,
        $mother_name,
        $guardian_mobile,
        $address,
        $district,
        $state,
        $pincode,
        $declaration
    );

    if (mysqli_stmt_execute($stmt)) {
        echo "<h2>Admission Application Submitted Successfully!</h2>";
        echo "<p>Welcome, " .
             htmlspecialchars($student_name) . "</p>";
        echo "<p>Your application has been saved in the database.</p>";
        echo '<a href="admissionform.html">Back to Admission Form</a>';
    } else {
        echo "Error: " . htmlspecialchars(mysqli_stmt_error($stmt));
    }

    mysqli_stmt_close($stmt);
    mysqli_close($conn);

} else {
    echo "Invalid Request!";
}
?>