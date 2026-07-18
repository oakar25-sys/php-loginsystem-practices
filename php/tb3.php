<?php
$nam=array("伊藤","太田","後藤","田中","渡辺");
$ten=array(70,60,40,80,30);
$gou=0;
$gn=0;
for($k=0;$k<5;$k++){
	print $nam[$k];
	print $ten[$k];
	if($ten[$k]>=60){
		print "合格";
		$gn=$gn+1;
	}
	$gou=$gou+$ten[$k];
	print "<br>";
}
print "合計=";
print $gou;
?>