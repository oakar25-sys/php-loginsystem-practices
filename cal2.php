<?php
$symbol = array("×","AC","%","÷",9,8,7,"×",6,5,4,"－",3,2,1,"+","±",0,".","=");
	print "<table border='1'>";
$i = 0;
	for ($state=0; $state<5; $state++) {
	print "<tr align='center'>";
	for ($yoko=0; $yoko<4; $yoko++) {
	print "<td>$symbol[$i]</td>";
	$i++;
}
	print "</tr>";
}
	print "</table>";
?>

