<?php 

function esTribunal($ins,$cir,$sal){//echo $ins." ".$cir." ".$sal." ";
	$t = ""; $c="";
	switch($cir){
		case "1": $c="Primera Circunscripci&oacute;n"; break;
		case "2": $c="Segunda Circunscripci&oacute;n"; break;
		case "3": $c="Tercera Circunscripci&oacute;n"; break;
		case "4": $c="Cuarta Circunscripci&oacute;n"; break;		
	}
	
	switch($ins){
		case "SC": $t = "Suprema Corte de Justicia"; 
			if($sal==1){$t.= " - Sala Uno"; }
			if($sal==2){$t.= " - Sala Dos"; }
		break;
		case "SC1": $t = "Suprema Corte de Justicia - Sala Uno"; break;
		case "SC2": $t = "Suprema Corte de Justicia - Sala Dos"; break;
		case "CC1": $t = "Primera C&aacute;mara en lo Civil - ".$c; break;
		case "CC2": $t = "Segunda C&aacute;mara en lo Civil - ".$c; break;
		case "CC3": $t = "Tercera C&aacute;mara en lo Civil - ".$c; break;
		case "CC4": $t = "Cuarta C&aacute;mara en lo Civil - ".$c; break;
		case "CC5": $t = "Quinta C&aacute;mara en lo Civil - ".$c; break;
		case "CT1": $t = "Primera C&aacute;mara Laboral - ".$c; break;
		case "CT2": $t = "Segunda C&aacute;mara Laboral - ".$c; break;
		case "CT3": $t = "Tercera C&aacute;mara Laboral - ".$c; break;
		case "CT4": $t = "Cuarta C&aacute;mara Laboral - ".$c; break;
		case "CT5": $t = "Quinta C&aacute;mara Laboral - ".$c; break;
		case "CT6": $t = "Sexta C&aacute;mara Laboral - ".$c; break;
		case "CT7": $t = "S&eacute;ptima C&aacute;mara Laboral - ".$c; break;
		case "CR1": $t = "Primera C&aacute;mara del Crimen - ".$c; break;
		case "CR2": $t = "Segunda C&aacute;mara del Crimen - ".$c; break;
		case "CR3": $t = "Tercera C&aacute;mara del Crimen - ".$c; break;
		case "CR4": $t = "Cuarta C&aacute;mara del Crimen - ".$c; break;
		case "CR5": $t = "Quinta C&aacute;mara del Crimen - ".$c; break;
		case "CR6": $t = "Sexta C&aacute;mara del Crimen - ".$c; break;
		case "CR7": $t = "S&eacute;ptima C&aacute;mara del Crimen - ".$c; break;
		case "CA1": $t = "C&aacute;mara de Apelaciones en lo Criminal - ".$c; break;
		case "CM1": $t = "Tribunal Penal de Menores - ".$c; break;
		case "CO1": $t = "Primer Juzgado Correccional - ".$c; break;
		case "CO2": $t = "Segundo Juzgado Correccional - ".$c; break;
		case "CO3": $t = "Tercer Juzgado Correccional - ".$c; break;
		case "CO4": $t = "Cuarto Juzgado Correccional - ".$c; break;
		case "CO5": $t = "Quinto Juzgado Correccional - ".$c; break;
	}
	return $t;
}

?>