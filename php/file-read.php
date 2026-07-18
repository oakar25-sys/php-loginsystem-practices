<?php
print "<table border='1'>";
print "<tr>";
	print "<td>番号</td>";
	print "<td>名前</td>";
	print "<td>パソコン</td>";
	print "<td>日本語</td>";
	print "<td>合計</td>";
print "</tr>";

$fp=fopen("it2c.csv","r",);
	while(!(feof($fp))){
	$buf=fgets($fp,1024);
	if($buf!=null){
		$buf=chop($buf);
		list($num,$nam,$pct,$nt)=explode(",",$buf);
print "<tr>";
		print "<td>$num</td>";
		print "<td>$nam</td>";
		print "<td>$pct</td>";
		print "<td>$nt</td>";
		$gou=$pct+$nt;
		print "<td>$gou</td>";
print "</tr>";	

print "</td>";
		print "<br>";
		}
}
fclose($fp);

?>