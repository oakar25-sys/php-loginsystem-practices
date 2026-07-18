<?php
$nam=array("伊藤","太田","後藤","田中","渡辺");
$ptn=array(60,50,70,40,80);
$btn=array(70,80,30,40,90);
$gp=0;
$gb=0;
$kg=0;
for($i=0;$i<5;$i++){
	print $nam[$i];
	print " ";
	print $ptn[$i];
	print"-";
	print $btn[$i];
	$kg=$ptn[$i]+$btn[$i];
	print $kg;
	$gp=$gp+$ptn[$i];
	$gb=$gb+$btn[$i];
	print"<br>";
}
print $gp;
print "-";
print $gb;
?>