<?php
print"<table border='1'>";
$symbol=array("*","0","#");

$varn=1;
for($tate=0;$tate<4;$tate++){
	print"<tr align='center'>";
	for($yoko=0;$yoko<3;$yoko++){
	if($tate<3){
		print "<td>$varn</td>";
		$varn++;
	}
	else{
		print"<td>$symbol[$yoko]</td>";
		}
	}
	print"</tr>";
}
print"</table>";

?>
