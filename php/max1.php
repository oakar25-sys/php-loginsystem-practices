<?php
$nam=array("後藤","太田","後藤","田中","渡辺");
$ten=array(70,60,40,80,30);
$g=0;
$gn=0;
$max=0;
for($i=0;$i<5;$i++){
print"<tr>";
	print$nam[$i];
	print$ten[$i];
	$g=$g+$ten[$i];
	if($ten[$i]>=60){
		print"合格";
		$gn=$gn+1;
	}
	print"<br>";
	if($max<$ten[$i]){
		$max=$ten[$i];
	}
}
print"</tr>";
	print"合計=";
	print $g;
	print"<br>";
$hei=$g/5;
	print"平均=";
	print $hei;
	print"<br>";
	print"合格数=";
	print $gn;
	print"<br>";
	print"最大=";
	print$max;

?>