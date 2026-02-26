<?php
require 'connection.php';

$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

$sql = "SELECT * FROM tasks WHERE title LIKE ?";
$params = ["%$search%"];

if ($status != '') {
    $sql .= " AND status = ?";
    $params[] = $status;
}

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tasks = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Task Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>📝 Task Management</h2>

    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
        
        <a class="btn" href="tambah.php">+ Tambah Task</a>

        <form method="GET" style="display: flex; gap: 10px; align-items: center; margin: 0;">
            <input type="text" name="search" placeholder="Cari task..." value="<?= htmlspecialchars($search) ?>" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 5px; outline: none;">
            
            <select name="status" style="padding: 8px 12px; border: 1px solid #ccc; border-radius: 5px; outline: none;">
                <option value="">Semua Status</option>
                <option value="Pending" <?= $status == 'Pending' ? 'selected' : '' ?>>Pending</option>
                <option value="Selesai" <?= $status == 'Selesai' ? 'selected' : '' ?>>Selesai</option>
            </select>

            <button type="submit" class="btn" style="cursor: pointer;">Cari</button>
        </form>

    </div>

    <table style="width: 100%; text-align: left; border-collapse: collapse;">
        <tr>
            <th style="width: 5%; text-align: center;">No</th>
            <th style="width: 50%;">Judul</th>
            <th style="width: 20%; text-align: center;">Status</th>
            <th style="width: 25%; text-align: center;">Aksi</th>
        </tr>

        <?php if (count($tasks) > 0): ?>
            <?php $no = 1; foreach ($tasks as $task): ?>
                <tr>
                    <td style="text-align: center;"><?= $no++ ?></td>
                    <td><?= htmlspecialchars($task['title']) ?></td>
                    <td style="text-align: center;" class="<?= $task['status'] == 'Selesai' ? 'status-selesai' : 'status-pending' ?>">
                        <?= htmlspecialchars($task['status']) ?>
                    </td>
                    <td style="text-align: center;">
                        <a class="btn" href="edit.php?id=<?= $task['id'] ?>">Edit</a>
                        <a class="btn" style="background-color: #FF4500;" href="hapus.php?id=<?= $task['id'] ?>" onclick="return confirm('Yakin ingin menghapus task ini?')">Hapus</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="4" style="text-align: center; padding: 20px;">Belum ada task yang ditemukan.</td>
            </tr>
        <?php endif; ?>
    </table>
</div>

</body>
</html>