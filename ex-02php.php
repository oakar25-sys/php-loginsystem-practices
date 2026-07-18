<?php
$na=array("井上","大田","田中","中川","山田","渡辺");
$tn=array(50,80,70,30,60,90);
$go=0;
//合格者数
$gn=0;
$mx=0;
$mn="";
for($j=0;$j<6;$j++){
	print $na[$j];
	print $tn[$j];
	if($tn[$j]>=70){
	print "合格";
	$gn++;
	}
	else{
		print "不合格";
	｝
	$go=$go+$tn[$j];
	if($mx<$tn[$j];){
		$mx=$tn[$j];
		$mn=$na[$j];
	}
	print"<br>";
}
print "合計";
print $go;
print "<br>";
print "合格者数";
print $gn;
print "<br>";
print "最大";
print $mx;
print $mn;
?>