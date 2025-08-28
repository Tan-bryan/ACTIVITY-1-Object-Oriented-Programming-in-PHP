<?php
require_once 'Student.php';
$student = new Student();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add'])) {
        $student->addStudent($_POST['name'], $_POST['email']);
    }
    if (isset($_POST['update'])) {
        $student->updateStudent($_POST['id'], $_POST['name'], $_POST['email']);
    }
    if (isset($_POST['delete'])) {
        $student->deleteStudent($_POST['id']);
    }
}

$students = $student->getStudents();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student CRUD</title>
    <style>
        table { border-collapse: collapse; width: 50%; }
        th, td { border: 1px solid #ccc; padding: 8px; }
    </style>
</head>
<body>
    <h2>Add Student</h2>
    <form method="post">
        Name: <input type="text" name="name" required>
        Email: <input type="email" name="email" required>
        <button type="submit" name="add">Add</button>
    </form>

    <h2>Student List</h2>
    <table>
        <tr><th>ID</th><th>Name</th><th>Email</th><th>Actions</th></tr>
        <?php foreach ($students as $s): ?>
        <tr>
            <form method="post">
                <td><?= $s['id'] ?></td>
                <td><input type="text" name="name" value="<?= htmlspecialchars($s['name']) ?>"></td>
                <td><input type="email" name="email" value="<?= htmlspecialchars($s['email']) ?>"></td>
                <td>
                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
                    <button type="submit" name="update">Update</button>
                    <button type="submit" name="delete" onclick="return confirm('Delete student?')">Delete</button>
                </td>
            </form>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>