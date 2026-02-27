<?php
$steps = ["Personal Info","Contact Info","ID Documents"];
?>

<div class="relative flex justify-between mb-10">
  <div class="absolute top-1/2 left-0 w-full h-1 bg-blue-100 -translate-y-1/2 z-0 rounded-full"></div>
  <div class="absolute top-1/2 left-0 h-1 bg-blue-600 -translate-y-1/2 z-0 transition-all duration-500 rounded-full"
       style="width: <?= (($step-1)/2)*100 ?>%;"></div>

  <?php foreach($steps as $i=>$name): $num=$i+1; ?>
    <div class="relative z-10 flex flex-col items-center">
      <div class="w-10 h-10 md:w-12 md:h-12 flex items-center justify-center rounded-full border-4 transition-all duration-300 font-bold
          <?= $num <= $step ? 'bg-blue-600 border-white text-white shadow-md' : 'bg-blue-100 border-blue-50 text-blue-400' ?>">
        <?= $num ?>
      </div>
      <div class="absolute top-14 whitespace-nowrap text-xs md:text-sm font-medium <?= $num <= $step ? 'text-blue-900' : 'text-blue-400' ?>">
        <?= $name ?>
      </div>
    </div>
  <?php endforeach; ?>
</div>
