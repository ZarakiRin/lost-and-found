<?php
// show errors while debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

@include 'config.php';

// DB connection (single connection used for both count and table)
$servername = "localhost";
$username   = "root";
$password   = "";
$dbname     = "findmystufflog";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get total user count for the card (run BEFORE rendering the card)
$userCount = 0;
$sqlCount = "SELECT COUNT(*) AS total FROM users";
$resCount = $conn->query($sqlCount);
if ($resCount) {
    $rowc = $resCount->fetch_assoc();
    $userCount = (int)$rowc['total'];
    $resCount->free();
} else {
    // optional: log or show error for debugging
    // echo "Count query failed: " . htmlspecialchars($conn->error);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link rel="stylesheet" href="../Users/users.css">
    <link rel="stylesheet" href="../Dashboard/dashboard.css">
    <title>Users</title>
</head>
<body>
    <?php include '../Dashboard/dashboard.php'; ?> <!-- sidebar -->

    <div class="main">
        <div class="topbar">
            <div class="toggle"><ion-icon name="grid"></ion-icon></div>
            <div class="search">
                <label>
                    <input type="text" placeholder="Search here">
                    <ion-icon name="search-circle"></ion-icon>
                </label>
            </div>
            <div class="admin"><img src="../Images/LOGO.png"></div>
        </div>

        <div class="cardBox">
            <div class="card">
                <div>
                    <!-- use the dynamic count -->
                    <div class="numbers"><?php echo $userCount; ?></div>
                    <div class="cardname">User's List</div>
                </div>
                <div class="iconBx"><ion-icon name="list"></ion-icon></div>
            </div>

            <!-- other cards (you can make them dynamic similarly) -->
            <div class="card">
                <div>
                    <div class="numbers">23</div>
                    <div class="cardname">Admin List</div>
                </div>
                <div class="iconBx"><ion-icon name="person"></ion-icon></div>
            </div>

            <div class="card">
                <div>
                    <div class="numbers">30</div>
                    <div class="cardname">Added Users This Month</div>
                </div>
                <div class="iconBx"><ion-icon name="person-add"></ion-icon></div>
            </div>
        </div>

        <div class="user-list-container">
            <div class="user-list-header">
                <h2>User List</h2>
                <a class="btn btn-primary" href="../Users/create.php" role="button">Add User</a>
            </div>

            <table class="table">
                <thead>
                    <tr>
                        <td>ID</td>
                        <td>Student Id</td>
                        <td>Name</td>
                        <td>Email</td>
                        <td>Course</td>
                        <td>Year Level</td>
                        <td>Date Created</td>
                        <td>Actions</td>
                    </tr>
                </thead>
                <tbody>
            
<?php
// Fetch all users (using same connection)
$sql = "SELECT * FROM users";
$result = $conn->query($sql);

if (!$result) {
    echo "<tr><td colspan='8'>Database error: " . htmlspecialchars($conn->error) . "</td></tr>";
} elseif ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // use bracket notation and proper quoting
        $id = htmlspecialchars($row['id']);
        $student_id = htmlspecialchars($row['student_id']);
        $name = htmlspecialchars($row['name']);
        $email = htmlspecialchars($row['email']);
        $course = htmlspecialchars($row['course']);
        $year = htmlspecialchars($row['year_level']);
        $date = htmlspecialchars($row['date_created']);

        echo "
            <tr>
                <td>{$id}</td>
                <td>{$student_id}</td>
                <td>{$name}</td>
                <td>{$email}</td>
                <td>{$course}</td>
                <td>{$year}</td>
                <td>{$date}</td>
                <td>
                    <a class='btn btn-primary btn-sm' href='../Users/users.php?id={$id}'>Edit</a>
                    <a class='btn btn-danger btn-sm' href='../Users/deleteuser.php?id={$id}'>Delete</a>
                </td>
            </tr>
        ";
    }
    $result->free();
} else {
    echo "<tr><td colspan='8' class='text-center'>No users found</td></tr>";
}

// close connection at the end
$conn->close();
?>
                </tbody>
            </table>
        </div>
    </div>

    <script src="../Dashboard/dashboard.js"></script>
    <script src="users.js"></script>
</body>
</html>
