<?php
include 'db.php';

$stmt = $pdo->query("SELECT * FROM students");
$students = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student List</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">

        <div class="top-bar">
            <h1>Student List</h1>
            <a href="create.php" class="btn btn-primary">+ Add New Student</a>
        </div>

        <table>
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
                <?php foreach ($students as $student): ?>
                <tr>
                    <td><?= htmlspecialchars($student['id']) ?></td>
                    <td><?= htmlspecialchars($student['name']) ?></td>
                    <td><?= htmlspecialchars($student['email']) ?></td>
                    <td><?= htmlspecialchars($student['course']) ?></td>
                    <td>
                        <a href="edit.php?id=<?= $student['id'] ?>" class="btn btn-edit">Edit</a>

                        <a href="javascript:void(0)" class="btn btn-danger" onclick="confirmDelete(<?= $student['id'] ?>)">Delete</a>
                    </td>
                </tr>
                <?php endforeach; ?>
                
                <?php if (empty($students)): ?>
                <tr>
                    <td colspan="5" style="text-align: center; color: var(--text-muted);">No students found.</td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div id="deleteModal" class="modal-overlay">
        <div class="modal">
            <h2>Delete Student</h2>
            <p>Are you sure you want to delete this record?</p>
            <div class="modal-actions">
                <button class="btn btn-cancel" onclick="closeModal()">Cancel</button>
                <a id="confirmDeleteBtn" href="#" class="btn btn-primary" style="background-color: #1a1a1a; color: white;">Confirm</a>
            </div>
        </div>
    </div>

    <script>
        function confirmDelete(id) {
            const modal = document.getElementById('deleteModal');
            const confirmBtn = document.getElementById('confirmDeleteBtn');
            confirmBtn.href = 'delete.php?id=' + id;
            modal.classList.add('active');
        }

        function closeModal() {
            const modal = document.getElementById('deleteModal');
            modal.classList.remove('active');
        }
    </script>
</body>
</html>
