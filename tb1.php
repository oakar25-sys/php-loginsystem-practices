<?php
$ten=array(70,60,40,80,30);
$nam=array("佐藤","太田","後藤","田中","渡辺");
for($b=0;$b<5;$b++){
	print $nam[$b];
	print $ten[$b];
	if($ten[$b]>=60){
		print "合格";
	}
	print "<br>";
}
?>