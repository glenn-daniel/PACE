<?php
require "../dbcon.php";

$recordId = isset($_GET['id']) ? (int)$_GET['id'] : null;

if (!$recordId) {
    header("Location: records.php");
    exit;
}

// Fetch the record that was just created
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$recordId]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) {
    header("Location: records.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Form Submitted Successfully</title>
<style>
body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f1f5f9;
    margin: 0;
    padding: 40px;
}

.container {
    max-width: 800px;
    margin: auto;
}

.success-card {
    background: white;
    border-radius: 18px;
    padding: 40px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.08);
    text-align: center;
}

.success-icon {
    width: 80px;
    height: 80px;
    background: #10b981;
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 48px;
    margin: 0 auto 20px;
}

h1 {
    font-size: 32px;
    color: #1e3a8a;
    margin: 20px 0 10px;
}

p {
    color: #6b7280;
    font-size: 16px;
    margin: 10px 0;
}

.record-info {
    background: #eff6ff;
    border: 2px solid #bfdbfe;
    border-radius: 10px;
    padding: 20px;
    margin: 30px 0;
    text-align: left;
}

.info-row {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    margin-bottom: 15px;
    padding-bottom: 15px;
    border-bottom: 1px solid #dbeafe;
}

.info-row:last-child {
    border-bottom: none;
    margin-bottom: 0;
    padding-bottom: 0;
}

.info-label {
    font-weight: 600;
    color: #1e40af;
    font-size: 13px;
}

.info-value {
    color: #1e3a8a;
    font-size: 14px;
}

.actions {
    display: flex;
    gap: 15px;
    justify-content: center;
    margin-top: 40px;
    flex-wrap: wrap;
}

.btn {
    padding: 12px 30px;
    border-radius: 10px;
    border: none;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
    font-size: 14px;
    text-decoration: none;
    display: inline-block;
}

.btn-primary { background: #2563eb; color: white; }
.btn-primary:hover { background: #1d4ed8; }

.btn-secondary { background: #9ca3af; color: white; }
.btn-secondary:hover { background: #6b7280; }

.receipt-number {
    font-size: 28px;
    font-weight: bold;
    color: #1e40af;
    margin: 20px 0;
}
</style>
</head>
<body>
<div class="container">

<div class="success-card">
    <div class="success-icon">✓</div>
    <h1>Form Submitted Successfully!</h1>
    <p>Your information has been received and saved to our system.</p>
    
    <div class="receipt-number">Receipt #<?= str_pad($record['id'], 6, '0', STR_PAD_LEFT) ?></div>
    
    <div class="record-info">
        <div class="info-row">
            <div>
                <div class="info-label">Name</div>
                <div class="info-value"><?= htmlspecialchars($record['first_name'] . ' ' . $record['last_name']) ?></div>
            </div>
            <div>
                <div class="info-label">Contact Number</div>
                <div class="info-value"><?= htmlspecialchars($record['contact_number']) ?></div>
            </div>
        </div>

        <div class="info-row">
            <div>
                <div class="info-label">Email</div>
                <div class="info-value"><?= htmlspecialchars($record['email'] ?? 'Not provided') ?></div>
            </div>
            <div>
                <div class="info-label">Date of Birth</div>
                <div class="info-value"><?= date('F d, Y', strtotime($record['date_of_birth'])) ?></div>
            </div>
        </div>

        <div class="info-row">
            <div>
                <div class="info-label">ID Type</div>
                <div class="info-value"><?= htmlspecialchars($record['id_type']) ?></div>
            </div>
            <div>
                <div class="info-label">ID Number</div>
                <div class="info-value"><?= htmlspecialchars($record['id_number']) ?></div>
            </div>
        </div>

        <div class="info-row">
            <div>
                <div class="info-label">Submission Date & Time</div>
                <div class="info-value"><?= date('F d, Y \a\t h:i A', strtotime($record['created_at'])) ?></div>
            </div>
            <div>
                <div class="info-label">Status</div>
                <div class="info-value" style="color: #10b981; font-weight: 600;">✓ Completed</div>
            </div>
        </div>
    </div>

    <p style="font-size: 13px; color: #9ca3af; margin-top: 20px;">
        Please save your receipt number for your records. You can view and manage your submission anytime.
    </p>

    <div class="actions">
        <a href="view_result.php?id=<?= $record['id'] ?>" class="btn btn-primary">View Full Record</a>
        <a href="records.php" class="btn btn-secondary">Return to Records</a>
    </div>
</div>

</div>
</body>
</html>
