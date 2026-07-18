<?php
print"hello";

?>
<br><br>
<?php
for($i=0;$i<10;$i++){
//	print"hello";
//	print"<br>";
	print"hello"."<br>";

	}

?>
<br><br>

<?php
for($i=0;$i<10;$i++){
	print$i;
	print"hello";
	print"<br>";
	}
?>
<br><br>
<?php
$ban=1;

for($i=0;$i<10;$i++){
	print$ban;
	print"hello";
	print"<br>";
//	$ban++;
	$ban=$ban+2;
	}
?>
<br><br>
<?php
for($t=0;$t<5;$t++){
for($y=0;$y<7;$y++){
	print"hello";
}
	print"<br>";
}
?>
<br><br>

<?php
print"<table border='2'>";

$i=1;
$j=1;
for($v=0;$v<9;$v++){
print"<tr>";
for($h=0;$h<9;$h++){
	print"<td>$i*$j=".($i*$j)."   </td>";
	$j++;

}
	$i++;
	$j=1;
}
print"</tr>";
print"</table>";	

?>
