<form method="POST">
<h2>3. ID Information</h2>
<div class="grid">
<?php
$fields = [
    'idType'=>['label'=>'ID Type *','type'=>'select','options'=>[''=>'Select','Passport'=>'Passport','Driver\'s License'=>'Driver\'s License','National ID'=>'National ID','SSS ID'=>'SSS ID','UMID'=>'UMID','PhilHealth'=>'PhilHealth','TIN'=>'TIN','Postal'=>'Postal','Voter\'s ID'=>'Voter\'s ID']],
    'idNumber'=>['label'=>'ID Number *','type'=>'tel','placeholder'=>'e.g., 0901-5678-321'],
    'issuedDate'=>['label'=>'Issued Date *','type'=>'date'],
    'expiryDate'=>['label'=>'Expiry Date *','type'=>'date']
];

foreach($fields as $name=>$info){
    $value = $_SESSION['form'][$name] ?? '';
    echo '<div style="position: relative;">';
    echo "<label>{$info['label']}</label>";

    $type = $info['type'] ?? 'text';

    if($type=='select'){
        echo "<select id='$name' name='$name' data-field='$name' class='input'>";
        foreach($info['options'] as $val=>$text){
            $sel = ($value==$val)?'selected':'';
            echo "<option value='$val' $sel>$text</option>";
        }
        echo "</select>";
    } else {
        echo "<input id='$name' type='$type' name='$name' value='$value' data-field='$name' class='input'>";
        if($type=='text' || ($type=='tel' && $name=='idNumber')){
            echo '<svg class="hand-icon" onclick="openModal(\''.$name.'\')" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round"
                    d="M16.862 3.487a2.25 2.25 0 113.182 3.182L7.5 19.213 3 21l1.787-4.5L16.862 3.487z"/>
                  </svg>';
        }
    }
    echo '</div>';
}
?>
</div>
<div class="actions">
  <button name="prev" class="btn btn-secondary">← Previous</button>
  <button type="button" class="btn btn-primary" onclick="return validateIdentificationForm()">Submit Form</button>
</div>
</form>