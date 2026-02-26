<?php
require 'connection.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}
$id = $_GET['id'];

$sql = "SELECT * FROM tasks WHERE id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id]);
$task = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$task) {
    header("Location: index.php");
    exit();
}

if (isset($_POST['submit'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];
    $status = $_POST['status'];

    $update_sql = "UPDATE tasks SET title=?, description=?, status=? WHERE id=?";
    $update_stmt = $pdo->prepare($update_sql);
    $update_stmt->execute([$title, $description, $status, $id]);

    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Task</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>✏️ Edit Task</h2>

    <form method="POST" action="">
        <div style="margin-bottom: 15px;">
            <label for="title">Judul Task:</label><br>
            <input type="text" name="title" id="title" value="<?= htmlspecialchars($task['title']) ?>" required style="width: 100%; padding: 8px; margin-top: 5px;">
        </div>

        <div style="margin-bottom: 15px;">
            <label for="description">Deskripsi:</label><br>
            <textarea name="description" id="description" rows="4" style="width: 100%; padding: 8px; margin-top: 5px;"><?= isset($task['description']) ? htmlspecialchars($task['description']) : '' ?></textarea>
        </div>

        <div style="margin-bottom: 15px;">
            <label for="status">Status:</label><br>
            <select name="status" id="status" style="width: 100%; padding: 8px; margin-top: 5px;">
                <option value="Pending" <?= $task['status'] == 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option value="Selesai" <?= $task['status'] == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
            </select>
        </div>

        <button type="submit" name="submit" class="btn">Simpan Perubahan</button>
        <a href="index.php" style="margin-left: 10px; color: #970747; text-decoration: none;">Batal</a>
    </form>
</div>

</body>
</html>