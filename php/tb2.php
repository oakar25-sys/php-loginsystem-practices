<?php
$nam=array("伊藤","太田","後藤","田中");
$ten=array(70,60,40,80);
$g=0;
$gn=0;
$max=0;
$maxn="";
for($k=0;$k<4;$k++){
	print $nam[$k];
	print $ten[$k];
	
	if($ten[$k]>=60){
		print "合格";
		$gn=$gn+1;
	}
	else{
		print "<font color='red'>不合格</font>";
	}
	$g=$g+$ten[$k];
	if($max>$ten[$k]){
		$max=$ten[$k];
		$maxn=$nam[$k];
	}
	print "<br>";
}
print "合計";
print $g;
print "<br>";
print "合格";
print $gn;
print "<br>";
print "最大";
print $max;
print $maxn;
?>