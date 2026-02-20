<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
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
	$hoy =  date('Ymd');   //$hoy='20200214';
	$menu = "";
	$bole = "";
	$f_mayor="";
	if($accion=="menuD"){
		$sql = "SELECT DISTINCT fecha FROM bol_Mza ";
		$sql.= "WHERE fecha <= ".$hoy." ";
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
		$sql.= "ORDER BY instancia DESC, circ ASC, trib ASC, sede ASC "; //echo $sql; exit;		
	} // $accion=="esBol"
	
	
	
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can;	exit; //
	
	if($can>0){
		if($accion=="menuD"){			
			$menu = registros($db,$res,$accion,$can); 
			
			$sql2 = "SELECT MAX(fecha) AS fe FROM bol_Mza WHERE fecha <= ".$hoy." "; //echo $sql2;
			$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
			$can2 = $res2->RecordCount(); //echo $can;	exit; //
			if($can2>0){
				$f_mayor = date("Ymd",strtotime($res2->fields['fe'])); 
				$sql3 = "(SELECT * FROM bol_Mza ";
				$sql3.= "WHERE fecha = ".$f_mayor." ";
				$sql3.= "AND trib LIKE 'SC') ";			
				$sql3.= "UNION ";
				$sql3.= "(SELECT * FROM bol_Mza ";
				$sql3.= "WHERE fecha = ".$f_mayor." ";
				$sql3.= "AND trib NOT LIKE 'SC') ";
				$sql3.= "ORDER BY tipo ASC, instancia DESC, circ ASC, trib ASC, sede ASC "; //echo $sql3; exit;
				$res3 = $db->Execute($sql3) or die("ERROR en: $sql3." . $db->ErrorMsg());
				$can3 = $res3->RecordCount(); //echo $can;	exit; //
				if($can3 > 0){ 
					$bole = registros($db, $res3, "esBol",$can3);
				}				
			}
			
		} // $accion=="menuD"
		
		
		if($accion=="esBol"){			
			$bole = registros($db, $res, $accion, $can);			
		} // $accion=="esBol"
		
	} // $can>0
	if($f_mayor!=""){$f_mayor = date("d/m/Y",strtotime($f_mayor)); }
	$salida = $menu."@@".$bole."@@".$f_mayor;
	
	echo utf8_encode($salida);
	
}


function registros($db,$re,$accion,$ca){
	$SedeF = array("1|Primera","2|Segunda","3|Tercera","4|Cuarta","5|Quinta","6|Sexta","7|Séptima","8|Octava");
	$SedeM = array("1|Primero","2|Segundo","3|Tercero","4|Cuarto","5|Quinto","6|Sexto","7|Séptimo","8|Octavo");
	$m = "";
	if($accion=="menuD"){$m = '<a class="active">Boletines </a>'; }
	
	$i=0;
	
	$b = $bF = $bD = $b_aux = "";
	$cb = $cF = $cD = 0;

	while(!$re->EOF){
		$i++;
		
		$idM = $fec = $tip = $num = $car = $voc = $enl = $tor = $cir = $tri = $sed = "";
		$tit = $aut = $leg = $tex = "";
		
		
		if(isset($re->fields['id_mza'])){$idM = $re->fields['id_mza']; }	
		if(isset($re->fields['fecha'])){
			$fecha = $re->fields['fecha']; 
			$fec = date("d/m/Y",strtotime($fecha)); 
		}
		if(isset($re->fields['tipo'])){$tip = $re->fields['tipo']; }	
		if(isset($re->fields['numero'])){$num = $re->fields['numero']; }	
		if(isset($re->fields['legajo'])){$leg = $re->fields['legajo']; }	
		if(isset($re->fields['caratula'])){$car = $re->fields['caratula']; }	
		if(isset($re->fields['voces'])){$voc = $re->fields['voces']; }	
		if(isset($re->fields['enlace'])){$enl = $re->fields['enlace']; }	
		if(isset($re->fields['torigen'])){$tor = $re->fields['torigen']; }	
		if(isset($re->fields['circ'])){$cir = $re->fields['circ']; }
		if(isset($re->fields['trib'])){$tri = $re->fields['trib']; }		
		if(isset($re->fields['sede'])){$sed = $re->fields['sede']; }		
		if(isset($re->fields['titulo'])){$tit = $re->fields['titulo']; }					
		if(isset($re->fields['autor'])){$aut = $re->fields['autor']; }			
		if(isset($re->fields['texto'])){$tex = $re->fields['texto']; }	

// menuD		
		if($accion=="menuD"){			
			$m.= '<a id="'.date("Ymd",strtotime($fecha)).'" ';
			$m.= 'onclick="buscaBoletin(\''.$idM.'\',\''.date("Ymd",strtotime($fecha)).'\',\'esBol\')">';
			$m.= $fec;
			$m.= '</a>';		
		} // $accion == menuD
/////////
		
		if($accion=="esBol"){
//abre item
			$b_aux = '<div id="'.$idM.'" class="item">'; // item
	
			if($car!=""){$b_aux.= '<div class="caratula" >'.$car.'</div>'; }
			//if($num!=""){$b_aux.= '<div class="linea" >'.$num.'</div>'; }
			
			if($num!="" OR $leg!=""){
				$b_aux.= '<div class="linea" >'.$num;
				if($leg!=""){$b_aux.= ', '.$leg; }
				$b_aux.= '</div>'; 
			}
		
			$t_aux = $s_aux = $tr = $sed_a = "";
	
			if($tr!="SC"){
				if($sed!="FE" AND $sed!="FJ"){$sed_a = $sed."&deg "; }
				else{
					if($sed=="FE"){$sed_a = "Feria Enero: "; }
					if($sed=="FJ"){$sed_a = "Feria Julio: "; }
				}
			}
			
	
			
			//////////////////////////////////////////////////
			if($cir!="" OR $tri!="" OR $sed!=""){
				switch ($tri) {
					case "SC": $t_aux = "Suprema Corte"; 							
						$tr = $t_aux;
						if($sed=="1"){$tr.= ", Sala Primera"; }
						if($sed=="2"){$tr.= ", Sala Segunda"; }
						break;
					case "CC": $t_aux = "C&aacute;mara en lo Civil";							
						$tr = $sed_a." ". $t_aux;
						break;
					case "CT": $t_aux = "C&aacute;mara del Trabajo";
						$tr = $sed_a." ". $t_aux;
						break;						
					case "CF": $t_aux = "C&aacute;mara de Apelaciones de Familia";
						$tr = $t_aux;
						break;					
					case "GC": $t_aux = "Tribunal de Gesti&oacute;n Asociado en lo Civil";
						$tr = $sed_a . " " . $t_aux;
						break;						
					case "GT": $t_aux = "Tribunal de Gesti&oacute;n Asociado en lo Tributario";
						$tr = $t_aux;
						break;						
					case "JT": $t_aux = "Juzgado Tributario";
						$tr = $sed_a . " " . $t_aux;
						break;	
					case "JF": $t_aux = "Juzgado de Familia";	
						$tr = $sed_a." ".$t_aux;	
						break;						 
				} // switch
			
				$b_aux.= '<div class="linea">'.$tr;					
				if($cir!="1"){$b_aux.= 'Circ :'.$cir; }					
				$b_aux.= ', Mendoza</div>'; 				
				
			} // $cir!="" OR $tri!="" OR $sed!=""				
			
			
			//$t_aux = $s_aux = $tr = $sed_a = "";
			
			if($voc!=""){$b_aux.= '<div class="voces" >'.$voc.'</div>'; }
		
			if($tit!=""){$b_aux.= '<div class="caratula" >'.$tit.'</div>'; }
			if($aut!=""){$b_aux.= '<div class="linea"><span class="eti">Autor: </span>'.$aut.'</div>'; }
			if($tex!=""){$b_aux.= '<div class="te">'.$tex.'</div>'; }			
				
			if($enl!=""){
				$b_aux.= '<div class="linea eslink" >';
				$b_aux.= '<a href="'.$enl.'" target="_blank" title="Texto">Texto</a>';
				$b_aux.= '</div>'; 
			}//$enl!=""							
			
			$b_aux.= '</div>';	// cierra item
// cierra item		


			if($tip=="F"){
				$cF++;
				$bF.= $b_aux;
			}
			if($tip=="D"){
				$cD++;
				$bD.= $b_aux;
			}				

		} // $accion=="esBol"
	
		$re->MoveNext();
	} // while
	
	if($accion=="menuD"){return $m; }
	if($accion=="esBol"){
		if($cD>0){
			$b.= '<div class="encabeza">Doctrina - Registros: '.$cD.' </div>'; 
			$b.= $bD;
		}
		if($cF>0){
			$b.= '<div class="encabeza">Fallos proporcionados por los Tribunales de origen: '.$cF.' </div>'; 
			$b.= $bF;
		} 	
		return $b; 
	}
	

}



?>
