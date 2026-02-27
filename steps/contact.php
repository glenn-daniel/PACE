<form method="POST">
<h2>2. Contact Information</h2>
<div class="grid">
<?php
$fields = [
    'contactNumber'=>['label'=>'Contact Number *','type'=>'tel','placeholder'=>'+63 912 345 6789'],
    'email'=>['label'=>'Email','type'=>'email','placeholder'=>'email@example.com'],
];

foreach($fields as $name=>$info){
    $value = $_SESSION['form'][$name] ?? '';
    echo '<div style="position: relative;">';
    echo "<label>{$info['label']}</label>";

    $inputType = $info['type'] ?? 'text';
    $maxlength = $name === 'contactNumber' ? " maxlength='12'" : '';
    echo "<input id='$name' type='$inputType' name='$name' value='$value' placeholder='{$info['placeholder']}' data-field='$name' class='input'{$maxlength}>";
    echo '</div>';
}
?>
</div>

<div style="margin-top: 20px; position: relative;">
    <label>Address *</label>
    <textarea id="address" name="address" rows="3" class="input"><?= $_SESSION['form']['address'] ?? '' ?></textarea>
    <svg class="hand-icon" onclick="openModal('address')" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" style="top: 45px;">
        <path stroke-linecap="round" stroke-linejoin="round"
        d="M16.862 3.487a2.25 2.25 0 113.182 3.182L7.5 19.213 3 21l1.787-4.5L16.862 3.487z"/>
    </svg>
</div>

<div class="actions">
  <button name="prev" class="btn btn-secondary">← Previous</button>
  <button type="button" class="btn btn-primary" onclick="return validateContactForm()">Next Step →</button>
</div>
</form>