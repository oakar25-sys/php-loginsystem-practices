<?php
print"<table border='1'>";
print"<tr>";
	print"<td>No</td>";
	print"<td>名前</td>";
	print"<td>点数</td>";
print"</tr>";

$gou=0;
$tf=fopen("tb24d.csv","r");
	while(!(feof($tf))){
	$buf=fgets($tf,1024);
	if($buf!=null){
		$buf=chop($buf);
		list($ban,$nam,$ten)=explode(",",$buf);
print"<tr>";
		print"<td>$ban</td>";
		print"<td>$nam</td>";
		print"<td>$ten</td>";
print"</tr>";
		$gou=$gou+$ten;
//		print "<br>";
	}
}
fclose($tf);
print"<tr>";
	print"<td>合計</td>";
	print"<td colspan='2'>$gou</td>";
print"</tr>";
print"</table>";

?>