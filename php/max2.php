<?php
$nam=array("井上","上田","太田","田中","中川","山田","渡辺");
$ten=array(50,60,80,70,30,60,90);
$gok=0;
$gon=0;
$mxs=0;
$mxn="0";
for($k=0;$k<7;$k++){
	print $nam[$k];
	print $ten[$k];
	if($ten[$k]>=60){
	print "合格";
	$gon=$gon+1;
	}
	else{
	print "<font color='red'>不合格</font>";
	}
	$gok=$gok+$ten[$k];
	if($mxs<$ten[$k]){
		$mxs=$ten[$k];
		$mxn=$nam[$k];
	}
	print "<br>";
}
	print "合計= ";
	print $gok;
	print "<br>";
$hei=$gok/7;
	print "平均= ";
	print $hei;
	print "<br>";
	print "合格数= ";
	print $gon;
	print "<br>";
	print "最大= ";
	print $mxs;
	print $mxn;
?>