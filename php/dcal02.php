<html>
<head>
<title>ディズニーランド</title>
</head>
<body>
<br><br>

<table border="2" align='center'>
<?php
print"<tr>";
	print"<th colspan='7'>シンデレラ城</th>";
	print"";
print"</tr>";

print"<tr>";
	print"<td colspan='7'><img src='disney.jpg' width='300'></td>";
print"</tr>";
print"<tr align='center'>";
	print"<td><font color='red'>sun</font></td>";
	print"<td>mon</td>";
	print"<td>tue</td>";
	print"<td>wed</td>";
	print"<td>thu</td>";
	print"<td>fri</td>";
	print"<td><font color='blue'>sat</font></td>";
print"<tr>";

print"<tr align='center'>";
for($i=1;$i<=7;$i++){
	print"<td>$i</td>";
	}
print"</tr>";

print"<tr align='center'>";
for($i=8;$i<=14;$i++){
	print"<td>$i</td>";
	}
print"</tr>";

print"<tr align='center'>";
for($i=15;$i<=21;$i++){
	print"<td>$i</td>";
	}
print"</tr>";

print"<tr align='center'>";
for($i=22;$i<=28;$i++){
	print"<td>$i</td>";
	}
print"</tr>";

?>
</table>
<br>
	<div align='center'>
		<a href='https://www.tokyodisneyresort.jp/tds.html'>ディズニーランドホームページ</a>
	</div>	

</body>
</html>
