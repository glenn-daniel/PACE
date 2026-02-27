<?php
require '../dbcon.php';

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $deleteId = (int)$_POST['delete_id'];
    $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$deleteId]);
    header("Location: records.php");
    exit;
}

// Fetch all records
$stmt = $pdo->query("SELECT id, first_name, last_name, contact_number, email, id_type, created_at FROM users ORDER BY created_at DESC");
$records = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Get statistics
$countStmt = $pdo->query("SELECT COUNT(*) as total FROM users");
$stats = $countStmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Records Management</title>
<style>
body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f1f5f9;
    margin: 0;
    padding: 40px;
}

.container {
    max-width: 1200px;
    margin: auto;
}

.card {
    background: white;
    border-radius: 18px;
    padding: 30px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    margin-bottom: 25px;
}

h1 {
    font-size: 28px;
    color: #1e3a8a;
    margin-bottom: 20px;
    text-align: center;
}

.stats {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
    color: white;
    padding: 20px;
    border-radius: 12px;
    text-align: center;
}

.stat-card h3 {
    margin: 0;
    font-size: 14px;
    opacity: 0.9;
}

.stat-card .number {
    font-size: 32px;
    font-weight: bold;
    margin: 10px 0 0 0;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

th {
    background: #f3f4f6;
    color: #1e3a8a;
    padding: 12px;
    text-align: left;
    font-weight: 600;
    font-size: 13px;
    border-bottom: 2px solid #dbeafe;
}

td {
    padding: 12px;
    border-bottom: 1px solid #e5e7eb;
}

tr:hover {
    background: #f9fafb;
}

.actions {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
}

.btn {
    padding: 8px 14px;
    border-radius: 6px;
    border: none;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
    font-size: 12px;
    text-decoration: none;
    display: inline-block;
}

.btn-view {
    background: #2563eb;
    color: white;
}

.btn-view:hover {
    background: #1d4ed8;
}

.btn-edit {
    background: #f59e0b;
    color: white;
}

.btn-edit:hover {
    background: #d97706;
}

.btn-delete {
    background: #ef4444;
    color: white;
}

.btn-delete:hover {
    background: #dc2626;
}

.btn-new {
    background: #10b981;
    color: white;
    padding: 12px 22px;
    font-size: 14px;
    margin-bottom: 20px;
}

.btn-new:hover {
    background: #059669;
}

.header-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.empty-state {
    text-align: center;
    padding: 40px 20px;
    color: #6b7280;
}

.empty-state p {
    margin: 10px 0;
}
</style>
</head>
<body>
<div class="container">
    <div class="card">
        <div class="header-actions">
            <h1>Records Management</h1>
            <a href="../index.php" class="btn btn-new">+ New Form</a>
        </div>

        <div class="stats">
            <div class="stat-card">
                <h3>Total Records</h3>
                <div class="number"><?= $stats['total'] ?></div>
            </div>
        </div>

        <?php if (count($records) > 0): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Contact Number</th>
                        <th>Email</th>
                        <th>ID Type</th>
                        <th>Submitted</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($records as $record): ?>
                    <tr>
                        <td><?= $record['id'] ?></td>
                        <td><?= htmlspecialchars($record['first_name'] . ' ' . $record['last_name']) ?></td>
                        <td><?= htmlspecialchars($record['contact_number']) ?></td>
                        <td><?= htmlspecialchars($record['email']) ?></td>
                        <td><?= htmlspecialchars($record['id_type']) ?></td>
                        <td><?= date('M d, Y', strtotime($record['created_at'])) ?></td>
                        <td>
                            <div class="actions">
                                <a href="view_result.php?id=<?= $record['id'] ?>" class="btn btn-view">View</a>
                                <a href="view_result.php?id=<?= $record['id'] ?>&edit=1" class="btn btn-edit">Edit</a>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this record?');">
                                    <input type="hidden" name="delete_id" value="<?= $record['id'] ?>">
                                    <button type="submit" class="btn btn-delete">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="empty-state">
                <p>No records found</p>
                <p style="font-size: 13px; color: #9ca3af;">Click "New Form" to create your first record</p>
            </div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
