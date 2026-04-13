<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

include 'config.php';

$message = '';
$edit_student = null;

// Handle ADD operation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $course = $conn->real_escape_string($_POST['course']);
    
    $sql = "INSERT INTO students (name, email, course) VALUES ('$name', '$email', '$course')";
    
    if ($conn->query($sql) === TRUE) {
        $message = '<div class="alert alert-success">Student added successfully!</div>';
    } else {
        $message = '<div class="alert alert-danger">Error: ' . $conn->error . '</div>';
    }
}

// Handle UPDATE operation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'update') {
    $id = intval($_POST['id']);
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $course = $conn->real_escape_string($_POST['course']);
    
    $sql = "UPDATE students SET name='$name', email='$email', course='$course' WHERE id=$id";
    
    if ($conn->query($sql) === TRUE) {
        $message = '<div class="alert alert-success">Student updated successfully!</div>';
    } else {
        $message = '<div class="alert alert-danger">Error: ' . $conn->error . '</div>';
    }
}

// Handle DELETE operation
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'delete') {
    $id = intval($_POST['id']);
    $sql = "DELETE FROM students WHERE id=$id";
    
    if ($conn->query($sql) === TRUE) {
        $message = '<div class="alert alert-success">Student deleted successfully!</div>';
    } else {
        $message = '<div class="alert alert-danger">Error: ' . $conn->error . '</div>';
    }
}

// Check if we're editing a student
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $sql = "SELECT * FROM students WHERE id=$id";
    $result = $conn->query($sql);
    if ($result->num_rows > 0) {
        $edit_student = $result->fetch_assoc();
    }
}

// Retrieve all students
$sql = "SELECT * FROM students ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Record System - Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <h1 class="logo">📚 Student Record System</h1>
            <div class="nav-right">
                <span class="welcome-text">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?></span>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <?php echo $message; ?>

        <div class="content-wrapper">
            <!-- Add/Edit Student Form -->
            <div class="form-section">
                <h2><?php echo $edit_student ? 'Edit Student' : 'Add New Student'; ?></h2>
                <form method="POST" action="">
                    <input type="hidden" name="action" value="<?php echo $edit_student ? 'update' : 'add'; ?>">
                    <?php if ($edit_student): ?>
                        <input type="hidden" name="id" value="<?php echo $edit_student['id']; ?>">
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="name">Student Name</label>
                        <input type="text" id="name" name="name" required 
                               value="<?php echo $edit_student ? htmlspecialchars($edit_student['name']) : ''; ?>"
                               placeholder="Enter student name">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required 
                               value="<?php echo $edit_student ? htmlspecialchars($edit_student['email']) : ''; ?>"
                               placeholder="Enter student email">
                    </div>
                    
                    <div class="form-group">
                        <label for="course">Course</label>
                        <input type="text" id="course" name="course" required 
                               value="<?php echo $edit_student ? htmlspecialchars($edit_student['course']) : ''; ?>"
                               placeholder="Enter course name">
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <?php echo $edit_student ? 'Update Student' : 'Add Student'; ?>
                        </button>
                        <?php if ($edit_student): ?>
                            <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Students Table -->
            <div class="table-section">
                <h2>Student Records</h2>
                <table class="students-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Course</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if ($result->num_rows > 0) {
                            $counter = 1;
                            while ($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>" . $counter . "</td>";
                                echo "<td>" . htmlspecialchars($row['name']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['email']) . "</td>";
                                echo "<td>" . htmlspecialchars($row['course']) . "</td>";
                                echo "<td>";
                                echo '<a href="dashboard.php?edit=' . $row['id'] . '" class="btn btn-edit">✏️ Edit</a>';
                                echo '<form method="POST" style="display:inline;" onsubmit="return confirm(\'Are you sure you want to delete this student?\');">';
                                echo '<input type="hidden" name="action" value="delete">';
                                echo '<input type="hidden" name="id" value="' . $row['id'] . '">';
                                echo '<button type="submit" class="btn btn-delete">🗑️ Delete</button>';
                                echo '</form>';
                                echo "</td>";
                                echo "</tr>";
                                $counter++;
                            }
                        } else {
                            echo "<tr><td colspan='5' style='text-align:center; padding:20px;'>No students found</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <footer class="footer">
        <p>&copy; 2026 Student Record System. All rights reserved.</p>
    </footer>

    <?php $conn->close(); ?>
</body>
</html>
