<html>
<head>
<title>成績</title>
<style>
	.highlight-border{
	
	}
</style>
</head>
<body>
<br>
<?php
$tf=fopen("tb241d.csv","r");
print"<table border='1' align='center'>";
print"<tr>";
	print"<td colspan='7' align='center' height='50'>
						<font size='6'><i>成績一覧票</i></font></td>";
print"</tr>";

print"<tr align='center' bgcolor='blue'>";
	print"<td><font color='white'>番号</font></td>";
	print"<td><font color='white'>名前</font></td>";
	print"<td><font color='white'>点数１</font></td>";
	print"<td><font color='white'>点数２</font></td>";
	print"<td><font color='white'>合計</font></td>";
	print"<td><font color='white'>平均</font></td>";
	print"<td><font color='white'>判定</font></td>";
print"</tr>";
$max1=0;
$max2=0;
$maxg=0;
$sum1=0;
$sum2=0;
$sumg=0;
$pn=0;
while(!(feof($tf))){
	$buf=fgets($tf,1024);
	if($buf!=null){
		$buf=chop($buf);
		list($ban,$nam,$ten1,$ten2)=explode(",",$buf);
print"<tr align='center'>";
		print"<td>$ban</td>";
		print"<td>$nam</td>";
		print"<td>$ten1</td>";
		print"<td>$ten2</td>";
		$pgou=$ten1+$ten2;
		print"<td>$pgou</td>";
		$phei=$pgou/2;
		print"<td>$phei</td>";
		$sum1+=$ten1;
		$sum2+=$ten2;
		$sumg+=$pgou;
		if($ten1>=60 && $ten2>=60){
			print"<td><font color='green'>合格</td>";
			$pn++;
		}
		else{
			print"<td><font color='red'>不合格</font></td>";

		}
		if($max1<$ten1){
			$max1=$ten1;
		}
		if($max2<$ten2){
			$max2=$ten2;
		}
		if($maxg<$pgou){
			$maxg=$pgou;
		}

print"</tr>";
	}	
}

print"<tr align='center'>";
		print"<td align='center'colspan='2'>最大</td>";
		print"<td>$max1</td>";
		print"<td>$max2</td>";
		print"<td>$maxg</td>";
		print"<td>合格者数</td>";
		print"<td rowspan='2' class='highlight-border'></td>";

print"</tr>";

print"<tr align='center'>";
		print"<td colspan='2'>合計</td>";
		print"<td>$sum1</td>";
		print"<td>$sum2</td>";
		print"<td>$sumg</td>";
		print"<td>$pn 人</td>";

print"</tr>";
print"</table>";\
fclose($tf);
?>