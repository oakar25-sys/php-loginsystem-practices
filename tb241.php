<html>
<head>
<title>成績</title>
</head>
<body>
<table border='1'>
<?php
$tf=fopen("tb241d.csv","r");
print"<tr>";
	print"<td>番号</td>";
	print"<td>名前</td>";
	print"<td>点数１</td>";
	print"<td>点数２</td>";
	print"<td>合計</td>";
	print"<td>判定</td>";
print"</tr>";

$gou1=0;
$gou2=0;
$pn=0;
$sgou=0;
while(!(feof($tf))){
	$buf=fgets($tf,1024);
	if($buf!=null){
		$buf=chop($buf);
		list($ban,$nam,$ten1,$ten2)=explode(",",$buf);
print"<tr>";
		print"<td>$ban</td>";
		print"<td>$nam</td>";
		print"<td>$ten1</td>";
		print"<td>$ten2</td>";
		$pgou=$ten1+$ten2;
		print"<td>$pgou</td>";
//		$phei=$pgou/2;
		$sgou+=$pgou;
//		$sgou=$sgou+$pgou;
		print$sgou;
		if($pgou>=150){
			print"合格";
			$pn++;
//			$pn=$pn+1;

		}
		else{
			print"<font color='red'>不合格</font>";

		}
//		print $pn;

		$gou1+=$ten1;
		$gou2+=$ten2;
print"</tr>";
	}
}
print $gou1;
print $gou2;
print $pn;
print $sgou;
print $pn."人";
fclose($tf);
?>
</body>
</html>