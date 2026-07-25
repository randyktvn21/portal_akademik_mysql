<?php
require_once dirname(__DIR__) . '/includes/functions.php';
$cases=[100=>'A',85=>'A',84=>'A-',75=>'B+',70=>'B',65=>'B-',60=>'C+',55=>'C',45=>'D',0=>'E'];
$failed=0;foreach($cases as $score=>$expected){[$actual]=grade_from_score((float)$score);if($actual!==$expected){echo "FAIL: $score expected $expected got $actual\n";$failed++;}}
$gpa=calculate_gpa([['sks'=>3,'bobot'=>4,'nilai_huruf'=>'A'],['sks'=>2,'bobot'=>3,'nilai_huruf'=>'B']]);
if($gpa!==3.6){echo "FAIL GPA expected 3.6 got $gpa\n";$failed++;}
exit($failed===0?0:1);
