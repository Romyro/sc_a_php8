<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
}//exit;
?>
<?php
if($funcion=="sonDestacados"){
	$hoy =  date('Ymd'); //$hoy='20191213';
	
	$hoy = getdate();
	//$hoy = strtotime('2019-12-20 10:34:09.939');
	//print_r($hoy); exit;
	$menu = "";
	$bole = "";
	if($accion=="menuD"){
		$sql = "SELECT DISTINCT fecha FROM bol_Mza ";
		$sql.= "WHERE fecha <= ".$hoy['year'].$hoy['mon'].$hoy['mday']." ";
		$sql.= "ORDER BY fecha DESC ";		
	}//$accion=="menuD"
	
	
	if($accion=="esBol"){
	
		$sql = "(SELECT * FROM bol_Mza ";
		$sql.= "WHERE fecha = ".$fecha." ";
		$sql.= "AND trib LIKE 'SC') ";
		$sql.= "UNION ";
		$sql.= "(SELECT * FROM bol_Mza ";
		$sql.= "WHERE fecha = ".$fecha." ";
		$sql.= "AND trib NOT LIKE 'SC') ";
		$sql.= "ORDER BY instancia DESC, circ ASC, trib ASC, sede ASC "; 
	
		//echo $sql; exit;
	} // $accion=="esBol"
	//echo $sql; exit;
	
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can;	exit; //
	
	if($can>0){
		if($accion=="menuD"){
			
			$menu = registros($db,$res,$accion,$can); 
			
			$sql2 = "(SELECT * FROM bol_Mza ";
			if($hoy['wday']=="5"){
				$sql2.= "WHERE fecha = ".$hoy['year'].$hoy['mon'].$hoy['mday']." ";
			}else{
				$sql2.= "WHERE fecha = (SELECT MAX(fecha) FROM bol_Mza WHERE fecha < ".$hoy['year'].$hoy['mon'].$hoy['mday'].") ";
			}
			//$sql2.= "WHERE fecha = (SELECT MAX(fecha) FROM bol_Mza ) ";
			$sql2.= "AND trib LIKE 'SC') ";			
			$sql2.= "UNION ";
			$sql2.= "(SELECT * FROM bol_Mza ";
			if($hoy['wday']=="5"){
				$sql2.= "WHERE fecha = ".$hoy['year'].$hoy['mon'].$hoy['mday']." ";
			}else{
				$sql2.= "WHERE fecha = (SELECT MAX(fecha) FROM bol_Mza WHERE fecha < ".$hoy['year'].$hoy['mon'].$hoy['mday'].") ";
			}
			
			//$sql2.= "WHERE fecha = (SELECT MAX(fecha) FROM bol_Mza ) ";
			$sql2.= "AND trib NOT LIKE 'SC') ";
			$sql2.= "ORDER BY instancia DESC, circ ASC, trib ASC, sede ASC "; 
			$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
			$can2 = $res2->RecordCount(); //echo $can;	exit; //
			if($can2 > 0){ 
				$bole = registros($db, $res2, "esBol",$can2);
			}
			
			//$salida = $menu."@@".$bole;
		} // $accion=="menuD"
		
		
		if($accion=="esBol"){
			
			$bole = registros($db, $res, $accion, $can);
			
		} // $accion=="esBol"
		
	} // $can>0
	$salida = $menu."@@".$bole;
	
	echo utf8_encode($salida);
	
}

function registros($db,$re,$accion,$ca){

/*	*/

$SedeF = array("1|Primera","2|Segunda","3|Tercera","4|Cuarta","5|Quinta","6|Sexta","7|Séptima","8|Octava");
$SedeM = array("1|Primero","2|Segundo","3|Tercero","4|Cuarto","5|Quinto","6|Sexto","7|Séptimo","8|Octavo");
	$m = "";
	if($accion=="menuD"){$m = '<a class="active">Boletines </a>'; }
	$b = '';
	$i=0;
	while(!$re->EOF){
		$i++;
		$idM = $fec = $num =$car = $voc = $tex = $enl = $cir = $tri = $sed = "";
		
		if(isset($re->fields['id_mza'])){$idM = $re->fields['id_mza']; }	
		if(isset($re->fields['fecha'])){
			$fecha = $re->fields['fecha']; 
			$fec = date("d/m/Y",strtotime($fecha)); 
		}	
		if(isset($re->fields['numero'])){$num = $re->fields['numero']; }	
		if(isset($re->fields['caratula'])){$car = $re->fields['caratula']; }	
		if(isset($re->fields['voces'])){$voc = $re->fields['voces']; }	
		if(isset($re->fields['texto'])){$tex = $re->fields['texto']; }	
		if(isset($re->fields['enlace'])){$enl = $re->fields['enlace']; }	
		if(isset($re->fields['circ'])){$cir = $re->fields['circ']; }
		if(isset($re->fields['trib'])){$tri = $re->fields['trib']; }		
		if(isset($re->fields['sede'])){$sed = $re->fields['sede']; }	
		
// menuD		
		if($accion=="menuD"){
			
			$m.= '<a id="'.date("Ymd",strtotime($fecha)).'" ';
			$m.= 'onclick="buscaBoletin(\''.$idM.'\',\''.date("Ymd",strtotime($fecha)).'\',\'esBol\')">';
			$m.= $fec;
			$m.= '</a>';
		
		
		
		
		} // $accion == menuD
		
		if($accion=="esBol"){
			$b.= '<div id="'.$idM.'" class="item">';
			$b.= '<div class="contador">'.$i.' / '.$ca.'</div>';
			if($car!=""){$b.= '<div class="caratula" >'.$car.'</div>'; }
			$b.= '<div class="linea" ><b>';
			if($num!=""){$b.= $num.' - '; }
			if($cir!="" OR $tri!="" OR $sed!=""){
				//$b.= '<div class="linea" >';
				
				$t_aux = $s_aux = $tr = "";
				
				switch ($tri) {
					case "SC":
						$t_aux = "Suprema Corte de Justicia"; 
						$tr = $t_aux;
						if($sed=="1"){$tr.= ", Sala Primera"; }
						if($sed=="2"){$tr.= ", Sala Segunda"; }
						break;
					case "CC":
						$t_aux = "C&aacute;mara en lo Civil"; //echo "i es igual a 1";
						//$s_aux = array_search($sed, $SedeF); // echo $s_aux; exit;
						//if($s_aux==false){$s_aux="NO"; }
						$tr = $sed."&deg ". $t_aux;
						break;
					case "CT":
						$t_aux = "C&aacute;mara del Trabajo";
						$tr = $sed."&deg ". $t_aux;
						break;
					
					case "CF":
						$t_aux = "C&aacute;mara de Apelaciones de Familia";
						//$tr = $sed."&deg ". $t_aux;
						$tr = $t_aux;
						break;
					
					case "GC":
						$t_aux = "Tribunal de Gesti&oacute;n Asociado en lo Civil";
						//$s_aux = array_search($sed, $SedeM);
						
						$tr = $sed . "&deg; " . $t_aux;
						break;
						
					case "JT":
						$t_aux = "Juzgado Tributario";						
						$tr = $sed . "&deg; " . $t_aux;
						break;
					
					case "GT":
						$t_aux = "Tribunal de Gesti&oacute;n Asociado en lo Tributario";
						//$tr = $sed . "&deg; " . $t_aux;
						$tr = $t_aux;
						break;
				}
				
				$b.= $tr;
				
				
				if($cir!="1"){$b.= 'Circ :'.$cir; }
				
				$b.= ', Mendoza'; 
				//$b = strtoupper($b);
				
			}
			$b.='</b></div>';
			if($voc!=""){$b.= '<div class="voces" >'.$voc.'</div>'; }
			if($enl!=""){
				$b.= '<div class="enlace" >';
				$b.= '<a href="'.$enl.'" target="_blank" title="Texto">Fallo</a>';
				$b.= '</div>'; 
			}
			$b.= '</div>';
		} // $accion=="esBol"
		
		$re->MoveNext();
	} // while
	
	if($accion=="menuD"){return $m; }
	if($accion=="esBol"){return $b; }
	

}



?>
