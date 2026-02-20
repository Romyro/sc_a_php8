<?php
include("../../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
header('Content-Type: text/html; charset=UTF-8'); 
//("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
mysql_query("SET NAMES 'utf8'");
?>
<?php
foreach($_POST AS $clave => $vale) {
	//${$clave} = $vale;
	${$clave} = utf8_decode($vale);
	//echo $clave." = ".$vale."\n";
}
//exit;	
?>
<?php



if($funcion=="listar"){
	$can=0; $msg=""; $salida =""; $fun=0; $mag=0; $discriminados="";
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	
	//Leer inscriptos
	$sql = "SELECT * FROM inscripciones ORDER BY hora, apellido "; //echo $sql; 	
	$res = $db->Execute($sql) or die("ERROR en $sql." . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can; exit;	
	
	$h9=0; $h10=0; $h11=0; $h12=0; $hantes=9;
	
	if($can>0){//listar
		while(!$res->EOF){
			$hora = $res->fields['hora'];	
			$dni = $res->fields['dni'];	
			$apellido = $res->fields['apellido'];	
			$nombre = $res->fields['nombre'];				
			$fuero = $res->fields['fuero'];	
			$oficina = $res->fields['oficina'];	
			$cargo = $res->fields['cargo'];	
			//if($cargo=="Magistrado"){$cargo = '<span title="Magistrado">M</span>'; }
			//else{$cargo = '<span title="Funcionario">F</span>';}
			$email = $res->fields['email'];	
			
			switch($hora){
				case "9": $h9++; break;
				case "10": $h10++; break;
				case "11": $h11++; break;
				case "12": $h12++; break;
			}//switch($hora)
			
			$dif = $hora - $hantes;
			if($dif==1){
				$salida.= '<div class="subcolumns">';
				$salida.= '<div class="c100l"><div class="subr">';
				$salida.= '<div class="subtotal">'.$hantes.':00 - Inscriptos: ';
				switch($hantes){
					case "9": $salida.= $h9; break;
					case "10": $salida.= $h10; break;
					case "11": $salida.= $h11; break;
					//case "12": $salida.= $h12; break;
				}//switch($hora)
				$salida.= '</div></div></div></div>';				
			}//($dif==1)
			
			if($cargo=="Funcionario"){$fun++;}
			if($cargo=="Magistrado"){$mag++; }
			
			
			$salida.= '<div class="subcolumns">';
			$salida.= '<div class="c07l"><div class="subc">'.$hora.':00</div></div>';
			$salida.= '<div class="c10l"><div class="subc">'.$dni.'</div></div>';
			$salida.= '<div class="c33l"><div class="subc">'.$apellido.', '.$nombre.'<br><a href="mailto:'.$email.'">'.$email.'</a></div></div>';
			//$salida.= '<div class="c30l"><div class="subc"><span class="menos">'.$email.'</span></div></div>';
			$salida.=' <div class="c10l"><div class="subc"><span class="menos">'.$cargo.'</span></div></div>';
			$salida.= '<div class="c10l"><div class="subc"><span class="menos">'.$fuero.'</span></div></div>';
			$salida.= '<div class="c30r"><div class="subc"><span class="menos">'.ucwords(strtolower($oficina)).'</span></div></div>';
			//$salida.= '<div class="c35r"><div class="subc"><span class="menos">'.$email.'</span></div></div>';
			$salida.= '</div>';
			$hantes = $hora;
			$res->MoveNext();
		}//end while (!$result->EOF)
		
	}
	
	$discriminados = '<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Funcionarios: '.$fun.'<br>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;Magistrados:&nbsp;&nbsp;'.$mag.'<br>';
	$salida.= '<div class="subcolumns">';
	$salida.= '<div class="c100l"><div class="subr">';
	$salida.= '<div class="subtotal">12:00 - Inscriptos: '.$h12;
	$salida.= '</div></div></div></div>';				
	
	
	echo $can.$discriminados."@@".$salida;
}



?>
