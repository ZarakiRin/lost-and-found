<?php
// Show all PHP errors for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

@include 'config.php';

$Student_Id = "";
$Name = "";
$Email = "";
$Course = "";
$YearLevel = "";
$errorMessage = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $Student_Id = trim($_POST["student_id"]);
    $Name       = trim($_POST["name"]);
    $Email      = trim($_POST["email"]);
    $Course     = trim($_POST["course"]);
    $YearLevel  = trim($_POST["year_level"]);

    do {
        if (empty($Student_Id) || empty($Name) || empty($Email) || empty($Course) || empty($YearLevel)) {
            $errorMessage = "All fields are required";
            break;
        }

        $conn = new mysqli("localhost", "root", "", "findmystufflog");
        if ($conn->connect_error) {
            $errorMessage = "Connection failed: " . $conn->connect_error;
            break;
        }

        $sql = "INSERT INTO users (student_id, name, email, course, year_level, date_created) VALUES (?, ?, ?, ?, ?, NOW())";
        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            $errorMessage = "Prepare failed: " . $conn->error;
            break;
        }

        $stmt->bind_param("sssss", $Student_Id, $Name, $Email, $Course, $YearLevel);

        if (!$stmt->execute()) {
            $errorMessage = "Execute failed: " . $stmt->error;
            break;
        }

        $stmt->close();
        $conn->close();

        header("Location: users.php");
        exit;
    } while (false);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../Users/add.css">
    <link rel="stylesheet" href="../Dashboard/dashboard.css">
    <title>Add User</title>
    
</head>
<body>
    <?php include '../Dashboard/dashboard.php'; ?> 
     
    <div class="main">
        
        <div class="form-container">
            <h2>Add User</h2>

            <?php if (!empty($errorMessage)): ?>
                <div class="alert error"><?php echo $errorMessage; ?></div>
            <?php endif; ?>

            <form action="" method="POST">
                <label>Student ID</label>
                <input type="text" name="student_id" value="<?php echo htmlspecialchars($Student_Id); ?>">

                <label>Name</label>
                <input type="text" name="name" value="<?php echo htmlspecialchars($Name); ?>">

                <label>Email</label>
                <input type="email" name="email" value="<?php echo htmlspecialchars($Email); ?>">

                <label>Course</label>
                <input type="text" name="course" value="<?php echo htmlspecialchars($Course); ?>">

                <label>Year Level</label>
                <input type="text" name="year_level" value="<?php echo htmlspecialchars($YearLevel); ?>">

                <div class="buttons">
                    <button type="submit" class="btn primary">Submit</button>
                    <a href="users.php" class="btn secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
    </div>

    <script src="../Dashboard/dashboard.js"></script>
</body>
</html>
