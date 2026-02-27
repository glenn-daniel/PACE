<form method="POST">
<h2>1. Personal Information</h2>
<div class="grid">
<?php
$fields = [
    'firstName' => ['label'=>'First Name *','placeholder'=>'e.g., Maria'],
    'lastName' => ['label'=>'Last Name *','placeholder'=>'e.g., Santos'],
    'middleName' => ['label'=>'Middle Name','placeholder'=>'e.g., Cruz'],
    'suffix' => ['label'=>'Suffix','placeholder'=>'e.g., Jr., Sr., III'],
    'dateOfBirth' => ['label'=>'Date of Birth *','type'=>'date'],
    'gender' => ['label'=>'Gender *','type'=>'select','options'=>[''=>'Select your gender','male'=>'Male','female'=>'Female']],
    'age' => ['label'=>'Age *','type'=>'number','placeholder'=>'e.g., 28'],
    'civilStatus' => ['label'=>'Civil Status *','type'=>'select','options'=>[''=>'Select','Single'=>'Single','Married'=>'Married','Widowed'=>'Widowed','Separated'=>'Separated','Divorced'=>'Divorced']],
    'religion' => ['label'=>'Religion','type'=>'select','options'=>[''=>'Select Religion','Roman Catholic'=>'Roman Catholic','Protestant'=>'Protestant','Islam'=>'Islam','Buddhism'=>'Buddhism','Hinduism'=>'Hinduism','Judaism'=>'Judaism','Sikhism'=>'Sikhism','Taoism'=>'Taoism','Shinto'=>'Shinto','Bahái'=>'Bahái','Agnostic'=>'Agnostic','Atheist'=>'Atheist','Other'=>'Other']],
    'nationality' => ['label'=>'Nationality *','type'=>'select','options'=>[''=>'Select Nationality','Filipino'=>'Filipino','American'=>'American','British'=>'British','Canadian'=>'Canadian','Australian'=>'Australian','Indian'=>'Indian','Chinese'=>'Chinese','Japanese'=>'Japanese','South Korean'=>'South Korean','Vietnamese'=>'Vietnamese','Thai'=>'Thai','Malaysian'=>'Malaysian','Indonesian'=>'Indonesian','Singaporean'=>'Singaporean','Pakistani'=>'Pakistani','Bangladeshi'=>'Bangladeshi','German'=>'German','French'=>'French','Spanish'=>'Spanish','Italian'=>'Italian','Russian'=>'Russian','Dutch'=>'Dutch','Belgian'=>'Belgian','Portuguese'=>'Portuguese','Greek'=>'Greek','Polish'=>'Polish','Turkish'=>'Turkish','Saudi'=>'Saudi','Israeli'=>'Israeli','Egyptian'=>'Egyptian','Nigerian'=>'Nigerian','South African'=>'South African','Mexican'=>'Mexican','Brazilian'=>'Brazilian','Argentine'=>'Argentine','Other'=>'Other']],
    'bloodType' => ['label'=>'Blood Type *','type'=>'select','options'=>[''=>'Select','A+'=>'A+','A-'=>'A-','B+'=>'B+','B-'=>'B-','AB+'=>'AB+','AB-'=>'AB-','O+'=>'O+','O-'=>'O-']],
];

foreach($fields as $name => $info){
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
        $ph = $info['placeholder'] ?? '';
        echo "<input id='$name' type='$type' name='$name' value='$value' placeholder='$ph' data-field='$name' class='input'>";
        if($type=='text'){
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
  <button type="button" class="btn btn-primary" onclick="return validatePersonalForm()">Next Step →</button>
</div>
</form>