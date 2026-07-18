
<?php
$nam=array("伊藤","太田","後藤","田中","渡辺");
$ten=array(70,60,40,80,30);
$g=0;
$gn=0;
for($i=0;$i<5;$i++){
print "<tr>";
	print "<td>$nam[$i]</td>";
	print $ten[$i];
if($ten[$i]>=60){
		print"合格";
	$gn=$gn+1;
	}
	print"<br>";
	$g=$g+$ten[$i];
}
print "</tr>";
	print"合計=";
	print $g;
	print"<br>";
$hei=$g/5;
	print"平均=";
	print $hei;
	print"<br>";
	print"合格者=";
	print$gn;

?>