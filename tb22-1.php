<?php
print"<table border='1'>";

print"<tr>";
	print "<td>No</td>";
	print"<td>名前</td>";
	print"<td>得点</td>";
print"</tr>";
$ban=1;
for($i=0;$i<5;$i++){
print"<tr>";
	print"<td>$ban</td>";
	print"<td>井上</td>";
	print"<td>60</td>";
print"</tr>";
$ban=$ban+2;

}



print"</table>";
?>