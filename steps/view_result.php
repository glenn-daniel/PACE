<?php
session_start();
require '../dbcon.php';

// Get record ID from URL
$recordId = isset($_GET['id']) ? (int)$_GET['id'] : null;

if (!$recordId) {
    header("Location: records.php");
    exit;
}

// Fetch record from database
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$recordId]);
$record = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$record) {
    header("Location: records.php");
    exit;
}

// Handle update
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['save'])) {
    $updateFields = [];
    $updateValues = [];
    
    $fieldnames = [
        'first_name', 'last_name', 'middle_name', 'suffix', 'date_of_birth', 'gender',
        'age', 'civil_status', 'religion', 'nationality', 'blood_type', 'contact_number',
        'email', 'address', 'id_type', 'id_number', 'issued_date', 'expiry_date'
    ];
    
    foreach ($fieldnames as $field) {
        $postKey = str_replace('_', '', ucwords($field, '_'));
        $postKey[0] = strtolower($postKey[0]);
        
        if (isset($_POST[$field])) {
            $updateFields[] = "$field = ?";
            $updateValues[] = $_POST[$field];
        }
    }
    
    $updateValues[] = $recordId;
    
    if (!empty($updateFields)) {
        $sql = "UPDATE users SET " . implode(", ", $updateFields) . " WHERE id = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($updateValues);
        
        // Redirect to view mode after saving
        header("Location: view_result.php?id=$recordId");
        exit;
    }
}

$isEditing = isset($_GET['edit']) && $_GET['edit'] == 1;
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>View Record</title>

<style>
/* Global Styles */
body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #f1f5f9;
    margin: 0;
    padding: 40px;
}

.container {
    max-width: 1100px;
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
    margin-bottom: 5px;
}

h2 {
    font-size: 20px;
    color: #1e3a8a;
    border-bottom: 2px solid #dbeafe;
    padding-bottom: 8px;
    margin-bottom: 20px;
}

.header-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.portal-badge {
    background: #ede9fe;
    border: 2px solid #c4b5fd;
    padding: 8px 15px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: bold;
    color: #5b21b6;
}

/* Grid Layout */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
}

/* Form Controls */
label {
    font-size: 13px;
    color: #1e40af;
    display: block;
    margin-bottom: 6px;
    font-weight: 500;
}

input, select, textarea {
    width: 100%;
    padding: 10px 12px;
    border-radius: 8px;
    border: 2px solid #bfdbfe;
    background: #eff6ff;
    font-size: 14px;
    transition: 0.3s;
    box-sizing: border-box;
}

input:focus, select:focus, textarea:focus {
    border-color: #2563eb;
    outline: none;
    background: white;
}

.display-field {
    padding: 10px 12px;
    background: #f8fafc;
    border-radius: 8px;
    color: #1e3a8a;
    font-weight: 500;
    min-height: 40px;
    display: flex;
    align-items: center;
}

/* Buttons */
.btn {
    padding: 12px 22px;
    border-radius: 10px;
    border: none;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
    font-size: 14px;
}

.btn-primary { background: #2563eb; color: white; }
.btn-primary:hover { background: #1d4ed8; }

.btn-secondary { background: #9ca3af; color: white; }
.btn-secondary:hover { background: #6b7280; }

.btn-success { background: #10b981; color: white; }
.btn-success:hover { background: #059669; }

/* Action Bar */
.actions {
    display: flex;
    justify-content: space-between;
    margin-top: 25px;
    gap: 10px;
}

.actions > div {
    display: flex;
    gap: 10px;
}

.notice {
    margin-top: 15px;
    padding: 12px;
    background: #fef9c3;
    border: 2px solid #fde047;
    border-radius: 10px;
    text-align: center;
    font-size: 13px;
}

table {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

table > div {
    padding: 10px 0;
    border-bottom: 1px solid #e5e7eb;
}

table strong {
    color: #1e3a8a;
}
</style>
</head>

<body>

<div class="container">

<div class="card">
    <div class="header-row">
        <div>
            <h1>Record Details</h1>
            <p style="color:#1e40af; margin: 5px 0;">View and manage applicant information</p>
        </div>
        <div class="portal-badge">Record ID: #<?= $record['id'] ?></div>
    </div>

    <br>

    <?php if(!$isEditing): ?>
        <a href="?id=<?= $recordId ?>&edit=1"><button class="btn btn-primary">Edit Record</button></a>
        <a href="records.php"><button class="btn btn-secondary">Back to Records</button></a>
    <?php endif; ?>
</div>

<form method="POST">

<div class="card">
<h2>1. Personal Information</h2>
<div class="grid">
<?php

function displayField($name, $label, $data, $isEditing, $type="text", $options=null) {
    echo "<div>";
    echo "<label>$label</label>";
    if($isEditing){
        if($type === 'select' && $options){
            echo "<select name='$name'>";
            foreach($options as $val=>$text){
                $sel = ($data[$name] == $val) ? 'selected' : '';
                echo "<option value='$val' $sel>$text</option>";
            }
            echo "</select>";
        } else if($type === 'textarea'){
            echo "<textarea name='$name' rows='3'>".htmlspecialchars($data[$name] ?? '')."</textarea>";
        } else {
            echo "<input type='$type' name='$name' value='".htmlspecialchars($data[$name] ?? '')."'>";
        }
    } else {
        echo "<div class='display-field'>".htmlspecialchars($data[$name] ?? '—')."</div>";
    }
    echo "</div>";
}

$genderOptions = ['male' => 'Male', 'female' => 'Female'];
$statusOptions = ['Single' => 'Single', 'Married' => 'Married', 'Widowed' => 'Widowed', 'Separated' => 'Separated', 'Divorced' => 'Divorced'];
$bloodTypeOptions = ['A+' => 'A+', 'A-' => 'A-', 'B+' => 'B+', 'B-' => 'B-', 'AB+' => 'AB+', 'AB-' => 'AB-', 'O+' => 'O+', 'O-' => 'O-'];

$nameMap = [
    'first_name' => 'First Name',
    'last_name' => 'Last Name',
    'middle_name' => 'Middle Name',
    'suffix' => 'Suffix',
    'date_of_birth' => 'Date of Birth',
    'gender' => 'Gender',
    'age' => 'Age',
    'civil_status' => 'Civil Status',
    'religion' => 'Religion',
    'nationality' => 'Nationality',
    'blood_type' => 'Blood Type'
];

foreach ($nameMap as $dbCol => $label) {
    if ($dbCol === 'gender') {
        displayField($dbCol, $label, $record, $isEditing, 'select', $genderOptions);
    } else if ($dbCol === 'civil_status') {
        displayField($dbCol, $label, $record, $isEditing, 'select', $statusOptions);
    } else if ($dbCol === 'date_of_birth') {
        displayField($dbCol, $label, $record, $isEditing, 'date');
    } else if ($dbCol === 'age') {
        displayField($dbCol, $label, $record, $isEditing, 'number');
    } else {
        displayField($dbCol, $label, $record, $isEditing, 'text');
    }
}
?>
</div>
</div>

<div class="card">
<h2>2. Contact Information</h2>
<div class="grid">
<?php
displayField('contact_number', 'Contact Number', $record, $isEditing, 'tel');
displayField('email', 'Email', $record, $isEditing, 'email');
?>
</div>
<div style="margin-top: 20px;">
    <label>Address</label>
    <?php if($isEditing): ?>
        <textarea name="address" rows="3"><?= htmlspecialchars($record['address'] ?? '') ?></textarea>
    <?php else: ?>
        <div class="display-field"><?= htmlspecialchars($record['address'] ?? '—') ?></div>
    <?php endif; ?>
</div>
</div>

<div class="card">
<h2>3. ID Information</h2>
<div class="grid">
<?php
$idTypeOptions = [
    'Passport' => 'Passport',
    'Driver\'s License' => 'Driver\'s License',
    'National ID' => 'National ID',
    'SSS ID' => 'SSS ID',
    'UMID' => 'UMID',
    'PhilHealth' => 'PhilHealth',
    'TIN' => 'TIN',
    'Postal' => 'Postal',
    'Voter\'s ID' => 'Voter\'s ID'
];

displayField('id_type', 'ID Type', $record, $isEditing, 'select', $idTypeOptions);
displayField('id_number', 'ID Number', $record, $isEditing, 'tel');
displayField('issued_date', 'Issued Date', $record, $isEditing, 'date');
displayField('expiry_date', 'Expiry Date', $record, $isEditing, 'date');
?>
</div>
</div>

<?php if($isEditing): ?>
<div class="card">
    <div class="actions">
        <button type="submit" name="save" class="btn btn-success">Save Changes</button>
        <a href="?id=<?= $recordId ?>"><button type="button" class="btn btn-secondary">Cancel</button></a>
    </div>
    <div class="notice">
        Any changes will be saved to the database when you click "Save Changes"
    </div>
</div>
<?php else: ?>
<div class="card">
    <div style="color: #6b7280; font-size: 13px; margin-bottom: 20px;">
        <strong>Submitted:</strong> <?= date('F d, Y H:i A', strtotime($record['created_at'])) ?>
        <?php if(isset($record['updated_at'])): ?>
            <br><strong>Last Updated:</strong> <?= date('F d, Y H:i A', strtotime($record['updated_at'])) ?>
        <?php endif; ?>
    </div>
    <div class="actions">
        <a href="records.php"><button class="btn btn-secondary">← Back to Records</button></a>
        <a href="?id=<?= $recordId ?>&edit=1"><button class="btn btn-primary">Edit Record</button></a>
    </div>
</div>
<?php endif; ?>

</form>

</div>

</body>
</html>
