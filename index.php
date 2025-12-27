<?php
require 'db.php';

// CREATE - Add new student
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    
    $sql = "INSERT INTO students (name, email, course) VALUES (?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $email, $course]);
    header("Location: index.php");
    exit;
}

// UPDATE - Edit existing student
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    
    $sql = "UPDATE students SET name=?, email=?, course=? WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$name, $email, $course, $id]);
    header("Location: index.php");
    exit;
}

// DELETE - Remove student
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    
    $sql = "DELETE FROM students WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    header("Location: index.php");
    exit;
}

// FETCH FOR EDIT
$edit_student = null;
if (isset($_GET['edit'])) {
    $id = $_GET['edit'];
    
    $sql = "SELECT * FROM students WHERE id=?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);
    $edit_student = $stmt->fetch(PDO::FETCH_ASSOC);
}

// FETCH ALL STUDENTS
$sql = "SELECT * FROM students";
$students = $pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management</title>
    <style>
        table { border-collapse: collapse; width: 80%; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        form { margin-top: 20px; }
        input[type="text"], input[type="email"] { width: 200px; padding: 5px; margin-bottom: 10px; }
        input[type="submit"] { padding: 5px 15px; }
    </style>
</head>
<body>
    <h2>Student Management System</h2>

    <!-- Form for Add / Edit -->
    <form method="post" action="">
        <input type="hidden" name="id" value="<?php echo htmlspecialchars($edit_student['id'] ?? ''); ?>">
        Name: <input type="text" name="name" value="<?php echo htmlspecialchars($edit_student['name'] ?? ''); ?>" required><br>
        Email: <input type="email" name="email" value="<?php echo htmlspecialchars($edit_student['email'] ?? ''); ?>" required><br>
        Course: <input type="text" name="course" value="<?php echo htmlspecialchars($edit_student['course'] ?? ''); ?>" required><br>
        <?php if ($edit_student): ?>
            <input type="submit" name="update" value="Update Student">
            <a href="index.php">Cancel</a>
        <?php else: ?>
            <input type="submit" name="add" value="Add Student">
        <?php endif; ?>
    </form>

    <!-- Display Students -->
    <table>
        <tr>
            <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Actions</th>
        </tr>
        <?php foreach ($students as $student): ?>
            <tr>
                <td><?php echo htmlspecialchars($student['id']); ?></td>
                <td><?php echo htmlspecialchars($student['name']); ?></td>
                <td><?php echo htmlspecialchars($student['email']); ?></td>
                <td><?php echo htmlspecialchars($student['course']); ?></td>
                <td>
                    <a href="?edit=<?php echo $student['id']; ?>">Edit</a> | 
                    <a href="?delete=<?php echo $student['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>
