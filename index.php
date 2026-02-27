<?php
session_start();
require 'dbcon.php'; // DB connection

// Initialize session storage for the form
if (!isset($_SESSION['form'])) $_SESSION['form'] = [];

// Get current step
$step = isset($_GET['step']) ? (int)$_GET['step'] : 1;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($_POST as $key => $value) $_SESSION['form'][$key] = $value;

    if (isset($_POST['next'])) $step++;
    if (isset($_POST['prev'])) $step--;

    // Final submission
    if ($step > 3) {
        $stmt = $pdo->prepare("INSERT INTO users 
        (first_name,last_name,middle_name,suffix,date_of_birth,gender,age,civil_status,religion,nationality,blood_type,contact_number,email,address,id_type,id_number,issued_date,expiry_date)
        VALUES (:first_name,:last_name,:middle_name,:suffix,:date_of_birth,:gender,:age,:civil_status,:religion,:nationality,:blood_type,:contact_number,:email,:address,:id_type,:id_number,:issued_date,:expiry_date)");

        $stmt->execute([
            ':first_name' => $_SESSION['form']['firstName'] ?? '',
            ':last_name' => $_SESSION['form']['lastName'] ?? '',
            ':middle_name' => $_SESSION['form']['middleName'] ?? '',
            ':suffix' => $_SESSION['form']['suffix'] ?? '',
            ':date_of_birth' => $_SESSION['form']['dateOfBirth'] ?? '',
            ':gender' => $_SESSION['form']['gender'] ?? '',
            ':age' => $_SESSION['form']['age'] ?? 0,
            ':civil_status' => $_SESSION['form']['civilStatus'] ?? '',
            ':religion' => $_SESSION['form']['religion'] ?? '',
            ':nationality' => $_SESSION['form']['nationality'] ?? '',
            ':blood_type' => $_SESSION['form']['bloodType'] ?? '',
            ':contact_number' => $_SESSION['form']['contactNumber'] ?? '',
            ':email' => $_SESSION['form']['email'] ?? '',
            ':address' => $_SESSION['form']['address'] ?? '',
            ':id_type' => $_SESSION['form']['idType'] ?? '',
            ':id_number' => $_SESSION['form']['idNumber'] ?? '',
            ':issued_date' => $_SESSION['form']['issuedDate'] ?? '',
            ':expiry_date' => $_SESSION['form']['expiryDate'] ?? ''
        ]);

        $recordId = $pdo->lastInsertId();
        session_destroy();
        header("Location: steps/success.php?id=$recordId");
        exit;
    }

    header("Location: index.php?step=$step");
    exit;
}

// Step indicator
$stepsArr = ["Personal Info","Contact Info","ID Documents"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Information Form</title>
<style>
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
    text-align: center;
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

/* Step Indicator */
.step-indicator {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
    position: relative;
}

.step-line {
    position: absolute;
    top: 20px;
    left: 0;
    right: 0;
    height: 3px;
    background: #e0e7ff;
    z-index: 0;
}

.step-line-active {
    position: absolute;
    top: 20px;
    left: 0;
    height: 3px;
    background: #2563eb;
    z-index: 0;
    transition: width 0.3s ease;
}

.step-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    position: relative;
    z-index: 1;
    flex: 1;
}

.step-number {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 16px;
    background: #e0e7ff;
    color: #6366f1;
    margin-bottom: 8px;
    transition: all 0.3s;
}

.step-number.active {
    background: #2563eb;
    color: white;
}

.step-label {
    font-size: 13px;
    color: #6b7280;
    text-align: center;
}

.step-label.active {
    color: #1e3a8a;
    font-weight: 600;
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

input.error, select.error, textarea.error {
    border-color: #ef4444;
    background: #fee2e2;
}

input-wrapper {
    position: relative;
}

.hand-icon {
    position: absolute;
    right: 10px;
    top: 35px;
    width: 24px;
    height: 24px;
    cursor: pointer;
    stroke: #2563eb;
    stroke-width: 1.8;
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

.actions {
    display: flex;
    justify-content: space-between;
    margin-top: 25px;
}

/* Modal */
#handwritingModal {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.6);
    justify-content: center;
    align-items: center;
    z-index: 50;
}

#handwritingModal.active {
    display: flex;
}

#handwritingModal .modal-content {
    background: white;
    padding: 20px;
    border-radius: 1rem;
    width: 90%;
    max-width: 500px;
    height: 400px;
    display: flex;
    flex-direction: column;
}

#editor {
    flex: 1;
    border: 1px solid #d1d5db;
    margin-bottom: 10px;
}

.modal-buttons {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
}

/* Mobile Responsive */
@media (max-width: 768px) {
    body {
        padding: 15px;
    }

    .card {
        padding: 20px;
        border-radius: 12px;
    }

    h1 {
        font-size: 22px;
    }

    h2 {
        font-size: 18px;
    }

    .header-row {
        flex-direction: column;
        gap: 15px;
        text-align: center;
    }

    .portal-badge {
        align-self: center;
    }

    /* Step Indicator Mobile */
    .step-indicator {
        margin-bottom: 20px;
    }

    .step-item {
        flex: 1;
    }

    .step-number {
        width: 35px;
        height: 35px;
        font-size: 14px;
        margin-bottom: 6px;
    }

    .step-label {
        font-size: 11px;
    }

    .grid {
        grid-template-columns: 1fr;
        gap: 15px;
    }

    label {
        font-size: 12px;
        margin-bottom: 5px;
    }

    input, select, textarea {
        padding: 10px;
        font-size: 16px;
    }

    textarea {
        min-height: 100px;
    }

    .btn {
        padding: 10px 16px;
        font-size: 13px;
        width: 100%;
    }

    .btn-secondary {
        width: auto;
        flex: 1;
    }

    .actions {
        flex-direction: column;
        gap: 10px;
    }

    .actions button {
        width: 100%;
    }

    /* Modal Mobile */
    #handwritingModal .modal-content {
        width: 95%;
        height: 350px;
        border-radius: 12px;
    }

    .modal-buttons {
        flex-direction: row;
    }

    .modal-buttons button {
        flex: 1;
        padding: 10px;
        font-size: 13px;
    }

    .hand-icon {
        width: 20px;
        height: 20px;
    }
}

@media (max-width: 480px) {
    body {
        padding: 10px;
    }

    .container {
        padding: 0;
    }

    .card {
        padding: 15px;
        margin-bottom: 15px;
        border-radius: 10px;
    }

    h1 {
        font-size: 20px;
        margin-bottom: 3px;
    }

    p {
        font-size: 13px;
    }

    h2 {
        font-size: 16px;
        padding-bottom: 6px;
        margin-bottom: 15px;
    }

    .step-number {
        width: 32px;
        height: 32px;
        font-size: 13px;
        margin-bottom: 4px;
    }

    .step-label {
        font-size: 10px;
    }

    label {
        font-size: 11px;
        margin-bottom: 4px;
    }

    input, select, textarea {
        padding: 8px 10px;
        font-size: 16px;
        border-radius: 6px;
    }

    .btn {
        padding: 10px 12px;
        font-size: 12px;
        border-radius: 8px;
    }

    .portal-badge {
        font-size: 11px;
        padding: 6px 12px;
    }

    #handwritingModal .modal-content {
        width: 98%;
        height: 320px;
    }

    .modal-buttons button {
        padding: 8px;
        font-size: 12px;
    }
}
</style>
<script src="node_modules/iink-ts/dist/iink.min.js"></script>
</head>
<body>
<div class="container">

<div class="card">
    <div class="header-row">
        <div>
            <h1>Information Form</h1>
            <p style="color:#1e40af; text-align: center; margin-bottom: 0;">Please fill out all sections</p>
        </div>
        <div class="portal-badge">Online Portal</div>
    </div>
</div>

<!-- Step Indicator -->
<div class="card">
    <div class="step-indicator">
        <div class="step-line"></div>
        <div class="step-line-active" style="width: <?= (($step-1)/2)*100 ?>%;"></div>
        <?php foreach($stepsArr as $i=>$name): $num=$i+1; ?>
        <div class="step-item">
            <div class="step-number <?= $num <= $step ? 'active' : '' ?>"><?= $num ?></div>
            <div class="step-label <?= $num <= $step ? 'active' : '' ?>"><?= $name ?></div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<!-- Step Forms -->
<div class="card">
<?php
switch($step){
    case 1: include "steps/personal.php"; break;
    case 2: include "steps/contact.php"; break;
    case 3: include "steps/identification.php"; break;
}
?>
</div>
</div>

<!-- Handwriting Modal -->
<div id="handwritingModal" class="flex">
  <div class="modal-content">
    <div id="editor"></div>
    <div class="modal-buttons">
      <button type="button" class="btn bg-gray-400 hover:bg-gray-500" onclick="closeModal()">Cancel</button>
      <button type="button" class="btn" onclick="confirmHandwriting()">Confirm</button>
    </div>
  </div>
</div>

<script>
let currentInput = null;
let editor = null;

// Open modal and initialize canvas
function openModal(fieldId){
    currentInput = fieldId;
    document.getElementById('handwritingModal').style.display = 'flex';
    initCanvas();
}

// Close modal
function closeModal(){
    document.getElementById('handwritingModal').style.display = 'none';
}

// Initialize MyScript canvas
async function initCanvas(){
    if(editor) {
        console.log("Editor already initialized");
        return; // already initialized
    }

    const editorElement = document.getElementById("editor");
    if(!editorElement) {
        console.error("Editor element not found!");
        return;
    }

    const options = {
        configuration: {
            server: {
                scheme: "https",
                host: "cloud.myscript.com",
                applicationKey: "b28a96da-19c1-4860-804d-f6d2bfeadf1c",
                hmacKey: "a356d384-6980-4ef5-9c2c-2a837ba65379"
            },
            recognition: { type: "TEXT" }
        }
    };

    try {
        console.log("Initializing MyScript editor...");
        editor = await iink.Editor.load(editorElement, "INTERACTIVEINKSSR", options);
        console.log("MyScript editor initialized successfully");
    } catch(e) {
        console.error("Failed to initialize MyScript editor:", e);
        alert("Error initializing handwriting editor. Please check console.");
    }
}

// Extract text from recognized content
function extractRecognizedText(content) {
    if(!content) return '';
    
    let text = '';
    
    // Try different structures where text might be stored
    if(content.exports && content.exports['application/vnd.myscript.jiix']) {
        const jiix = content.exports['application/vnd.myscript.jiix'];
        console.log("Found JIIX exports:", jiix);
        if(jiix.words && Array.isArray(jiix.words)) {
            text = jiix.words.map(w => w.label || w.text || '').join(' ');
        } else if(jiix.label) {
            text = jiix.label;
        }
    } else if(content.words && Array.isArray(content.words)) {
        text = content.words.map(w => w.label || w.text || '').join(' ');
    } else if(content.label) {
        text = content.label;
    }
    
    return text.trim();
}

// Confirm handwriting
async function confirmHandwriting(){
    if(!editor || !currentInput) {
        console.warn("Editor or currentInput not set");
        return;
    }

    try {
        console.log("Attempting to extract text from editor...");
        console.log("Editor object keys:", Object.keys(editor));
        
        // Wait a moment for recognition to complete
        await new Promise(resolve => setTimeout(resolve, 800));
        
        let text = '';
        
        // Method 1: Try to access exports directly from editor without calling export()
        try {
            console.log("Method 1: Checking editor.exports directly...");
            if(editor.exports) {
                console.log("editor.exports keys:", Object.keys(editor.exports));
                
                // Check for JIIX format
                if(editor.exports['application/vnd.myscript.jiix']) {
                    const jiix = editor.exports['application/vnd.myscript.jiix'];
                    console.log("Found JIIX data:", jiix);
                    if(jiix.words && Array.isArray(jiix.words)) {
                        text = jiix.words.map(w => w.label || '').filter(w => w).join(' ');
                    } else if(jiix.label) {
                        text = jiix.label;
                    }
                }
            }
        } catch(e) {
            console.warn("Method 1 failed:", e);
        }
        
        // Method 2: Try to export() - wrap in try-catch to avoid breaking
        if(!text) {
            try {
                console.log("Method 2: Trying to get model from the rendered content...");
                
                // Try to access model directly
                if(editor.model) {
                    console.log("Found editor.model:", editor.model);
                    text = extractRecognizedText(editor.model);
                }
            } catch(e) {
                console.warn("Method 2 failed:", e);
            }
        }

        console.log("Final extracted text:", text);
        
        if(!text) {
            alert("No text recognized. Please make sure you write clearly in the canvas area and wait for recognition.");
            return;
        }
        
        const field = document.getElementById(currentInput);
        if(field){
            console.log("Pasting text into field:", field.id);
            
            if(field.tagName === "TEXTAREA"){
                // For textarea: append text with a space or newline if there's existing content
                const existingText = field.value.trim();
                field.value = existingText ? existingText + '\n' + text : text;
            } else {
                // For input: append text with a space if there's existing content
                const existingText = field.value.trim();
                field.value = existingText ? existingText + ' ' + text : text;
            }
            
            // Trigger change event so form knows it was updated
            field.dispatchEvent(new Event('change', { bubbles: true }));
            field.dispatchEvent(new Event('input', { bubbles: true }));
            console.log("✓ Text successfully added to field:", currentInput);
        } else {
            console.error("Field not found:", currentInput);
            alert("Error: Could not find input field.");
        }
    } catch(e){
        console.error("Handwriting confirmation failed:", e);
        alert("Error: Could not process handwriting. Check console for details.");
    }

    if(editor) {
        console.log("Clearing editor for next use...");
        editor.clear();
    }
    closeModal();
}

// Validate Personal Form - Check all required fields are filled
function validatePersonalForm() {
    const requiredFields = {
        'firstName': 'First Name',
        'lastName': 'Last Name',
        'dateOfBirth': 'Date of Birth',
        'gender': 'Gender',
        'age': 'Age',
        'civilStatus': 'Civil Status',
        'nationality': 'Nationality',
        'bloodType': 'Blood Type'
    };
    
    let isValid = true;
    
    // Clear previous errors first
    for (const fieldName of Object.keys(requiredFields)) {
        const field = document.getElementById(fieldName);
        if (field) {
            field.classList.remove('error');
        }
    }
    
    // Check and highlight empty fields
    for (const fieldName of Object.keys(requiredFields)) {
        const field = document.getElementById(fieldName);
        if (!field || !field.value || field.value.trim() === '') {
            field.classList.add('error');
            isValid = false;
        }
    }
    
    if (!isValid) return false;
    
    // If validation passes, submit the form
    const form = document.querySelector('form');
    if (form) {
        const nextBtn = document.createElement('input');
        nextBtn.type = 'hidden';
        nextBtn.name = 'next';
        nextBtn.value = '1';
        form.appendChild(nextBtn);
        form.submit();
    }
    return false;
}

// Validate Contact Form
function validateContactForm() {
    const requiredFields = {
        'contactNumber': 'Contact Number',
        'address': 'Address'
    };
    
    let isValid = true;
    
    // Clear previous errors first
    for (const fieldName of Object.keys(requiredFields)) {
        const field = document.getElementById(fieldName);
        if (field) {
            field.classList.remove('error');
        }
    }
    
    // Check and highlight empty fields
    for (const fieldName of Object.keys(requiredFields)) {
        const field = document.getElementById(fieldName);
        if (!field || !field.value || field.value.trim() === '') {
            field.classList.add('error');
            isValid = false;
        }
    }
    
    if (!isValid) return false;

    // Validate phone format: must be '63' followed by 10 digits starting with 9 (e.g. 639XXXXXXXXX)
    const phoneField = document.getElementById('contactNumber');
    if (phoneField) {
        const raw = phoneField.value.replace(/\D/g, '');
        const normalized = raw.startsWith('0') && raw[1] === '9' ? '63' + raw.slice(1) : (raw.startsWith('63') ? raw : (raw.startsWith('9') ? '63' + raw : raw));
        // Update the field visually with normalized value
        phoneField.value = normalized;

        const phoneRegex = /^63(9\d{9})$/;
        if (!phoneRegex.test(normalized)) {
            phoneField.classList.add('error');
            alert('Contact Number must be in the format: 63 followed by 10 digits starting with 9 (e.g. 639123456789)');
            return false;
        }
    }

    // If validation passes, submit the form
    const form = document.querySelector('form');
    if (form) {
        const nextBtn = document.createElement('input');
        nextBtn.type = 'hidden';
        nextBtn.name = 'next';
        nextBtn.value = '1';
        form.appendChild(nextBtn);
        form.submit();
    }
    return false;
}

// Validate Identification Form
function validateIdentificationForm() {
    const requiredFields = {
        'idType': 'ID Type',
        'idNumber': 'ID Number',
        'issuedDate': 'Issued Date',
        'expiryDate': 'Expiry Date'
    };
    
    let isValid = true;
    
    // Clear previous errors first
    for (const fieldName of Object.keys(requiredFields)) {
        const field = document.getElementById(fieldName);
        if (field) {
            field.classList.remove('error');
        }
    }
    
    // Check and highlight empty fields
    for (const fieldName of Object.keys(requiredFields)) {
        const field = document.getElementById(fieldName);
        if (!field || !field.value || field.value.trim() === '') {
            field.classList.add('error');
            isValid = false;
        }
    }
    
    if (!isValid) return false;
    
    // If validation passes, submit the form
    const form = document.querySelector('form');
    if (form) {
        const nextBtn = document.createElement('input');
        nextBtn.type = 'hidden';
        nextBtn.name = 'next';
        nextBtn.value = '1';
        form.appendChild(nextBtn);
        form.submit();
    }
    return false;
}

// Initialize form validation on page load
window.addEventListener('load', function() {
    // Restrict contact number to digits and normalize common inputs to the required format
    const phoneField = document.getElementById('contactNumber');
    if (phoneField) {
        phoneField.setAttribute('maxlength', '12'); // '63' + 10 digits

        phoneField.addEventListener('input', function(e) {
            // Keep only digits
            let v = this.value.replace(/\D/g, '');

            // Normalize common formats: +63XXXXXXXXXX or 09XXXXXXXXX or 9XXXXXXXXX -> 63XXXXXXXXXX
            if (v.startsWith('+' )) v = v.replace(/[^0-9]/g, '');
            if (v.startsWith('63')) {
                // already country code
            } else if (v.startsWith('0') && v.length > 1 && v[1] === '9') {
                v = '63' + v.slice(1);
            } else if (v.startsWith('9')) {
                v = '63' + v;
            }

            // Trim to max 12 digits
            if (v.length > 12) v = v.slice(0, 12);
            this.value = v;
        });

        phoneField.addEventListener('keypress', function(e) {
            const char = String.fromCharCode(e.which);
            if (!/[0-9+\-\s]/.test(char)) {
                e.preventDefault();
            }
        });
    }
});

</script>
</body>
</html>