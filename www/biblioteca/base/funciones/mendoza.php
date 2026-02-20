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
	$hoy =  date('Ymd');   //$hoy='20200306';
	$menu = "";
	$bole = "";
	$b_mayor="";
	if($accion=="menuD"){
		$sql = "SELECT DISTINCT boletin FROM bb_mza ";
		$sql.= "WHERE boletin <= ".$hoy." ";
		$sql.= "ORDER BY boletin DESC ";		
	}//$accion=="menuD"
	
	//echo $sql; exit;
	if($accion=="esBol"){	
		$sql = "SELECT * FROM bb_mza ";
		$sql.= "WHERE boletin = ".$boletin." ";
		$sql.= "AND trib LIKE 'SC' ";
		$sql.= "UNION ";
		$sql.= "SELECT * FROM bb_mza ";
		$sql.= "WHERE boletin = ".$boletin." ";
		$sql.= "AND trib NOT LIKE 'SC' ";
		$sql.= "ORDER BY instancia DESC, circ ASC, trib ASC, sede ASC "; 
				//echo $sql; //exit;
	} // $accion=="esBol"
	
	
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can;	exit; //
	
	if($can>0){
		if($accion=="menuD"){			
		
			$menu = registros($db,$res,$accion,$can); //echo $menu; exit;	

	
			$sql2 = "SELECT MAX(boletin) AS bo FROM bb_mza WHERE boletin <= ".$hoy." "; //echo $sql2."<br>"; //exit;
			$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
			$can2 = $res2->RecordCount(); //echo $can."<br>";	exit; //
			if($can2>0){
				$b_mayor = date("Ymd",strtotime($res2->fields['bo'])); //echo "b_mayor: ".$b_mayor."<br>";  // exit;
				$sql3 = "SELECT * FROM bb_mza ";
				$sql3.= "WHERE boletin = ".$b_mayor." ";
				$sql3.= "AND trib LIKE 'SC' ";			
				$sql3.= "UNION ";
				$sql3.= "SELECT * FROM bb_mza ";
				$sql3.= "WHERE boletin = ".$b_mayor." ";
				$sql3.= "AND trib NOT LIKE 'SC' ";
				$sql3.= "ORDER BY tipo ASC, instancia DESC, circ ASC, trib ASC, sede ASC "; //echo $sql3."<br>"; exit;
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
	
	if($b_mayor!=""){$b_mayor = date("d/m/Y",strtotime($b_mayor)); }
	
	$salida = $menu."@@".$bole."@@".$b_mayor;
	
	echo utf8_encode($salida);
	
}


function registros($db,$re,$accion,$ca){ 
	
	$Ip = "";
	$Ip = getRealIpAddr(); 
	//return $Ip;

//	$SedeF = array("1|Primera","2|Segunda","3|Tercera","4|Cuarta","5|Quinta","6|Sexta","7|Séptima","8|Octava");
//	$SedeM = array("1|Primero","2|Segundo","3|Tercero","4|Cuarto","5|Quinto","6|Sexto","7|Séptimo","8|Octavo");
	$m = "";
	
	if($accion=="menuD"){$m = '<a class="active">Boletines </a>'; }
	
	$visible = "no";
	$i=0;
	
	$b = $bF = $bFE = $bD = $bDE = $b_aux = ""; // F: fallo, D: doctrina y E indica publicado por editorial
	$c = $cF = $cFE = $cD = $cDE = 0;
	
	while(!$re->EOF){
		// TODOS LOS CAMPOS de bb_mza
		// id_mza, boletin, tipo, fecha, expediente, caratula, voces, circ, trib, sede, torigen, instancia, enlace, titulo, autor, editorial, edi_fe, edi_cita, observa, texto, alta, modifica, ip, log 
	
		$idM = $bol = $tip = $fec = $exp = $car = $voc = $cir = $tri = $sed = ""; 
		$tor = $ins = $enl = ""; 
		$tit = $aut = $edi = $efe = $cit = $obs = $tex = "";
			
		if(isset($re->fields['id_mza'])){$idM = $re->fields['id_mza']; } //echo $idM." - ";	
		if(isset($re->fields['boletin'])){$bol = $re->fields['boletin'];  }
		if(isset($re->fields['tipo'])){$tip = $re->fields['tipo']; }	
		if(isset($re->fields['fecha'])){
			$fec = $re->fields['fecha']; 
			if($fec > '20000101'){$fec = date("d/m/Y",strtotime($fec));} 
			else{$fec = ""; }
		}	
		if(isset($re->fields['expediente'])){$exp = $re->fields['expediente']; }
		if(isset($re->fields['caratula'])){$car = $re->fields['caratula']; }	
		if(isset($re->fields['voces'])){$voc = $re->fields['voces']; }		
		if(isset($re->fields['circ'])){$cir = $re->fields['circ']; }
		if(isset($re->fields['trib'])){$tri = $re->fields['trib']; }		
		if(isset($re->fields['sede'])){$sed = $re->fields['sede']; }			
		if(isset($re->fields['torigen'])){$tor = $re->fields['torigen']; }	
		if(isset($re->fields['instancia'])){$ins = $re->fields['instancia']; }				
		if(isset($re->fields['enlace'])){$enl = $re->fields['enlace']; }
		if(isset($re->fields['titulo'])){$tit = $re->fields['titulo']; }					
		if(isset($re->fields['autor'])){$aut = $re->fields['autor']; }			
		if(isset($re->fields['editorial'])){$edi = $re->fields['editorial']; }	//echo $edi."<br>";
		if(isset($re->fields['edi_fe'])){
			if($re->fields['edi_fe']!='0000-00-00'){
				$efe = date("d/m/Y",strtotime($re->fields['edi_fe'])); //echo $efe;
			}
		}		
		if(isset($re->fields['edi_cita'])){$cit = $re->fields['edi_cita']; }
		if(isset($re->fields['observa'])){$obs = $re->fields['observa']; }				
		if(isset($re->fields['texto'])){$tex = $re->fields['texto']; }	

// menuD		
		if($accion=="menuD"){			
			$m.= '<a id="'.date("Ymd",strtotime($bol)).'" ';
			$m.= 'onclick="buscaBoletin(\''.$idM.'\',\''.date("Ymd",strtotime($bol)).'\',\'esBol\')">';
			$m.= date("d/m/Y",strtotime($bol));
			$m.= '</a>';		
		} // $accion == menuD		
// Fin MenuD

 			
		if($Ip!=""){$visible = "si"; }
		else{$visible = "no"; }
		
		if($accion=="esBol"){
			
			switch ($tip){
				case "D": $cD++; $visible = "si"; break;
				case "F": $cF++; $visible = "si"; break;
				case "DE": $cDE++; break;
				case "FE": $cFE++; break;				
			} // switch ($tip)
		
			if($visible=="si"){
				
				$b_aux = '<div id="'.$idM.'" class="item">'; //abre item
		
				if($car!=""){$b_aux.= '<div class="caratula" >'.$car.'</div>'; }
				if($fec!=""  OR $exp!=""){
					$b_aux.= '<div class="linea" >';
					if($fec!=""){
						$b_aux.= $fec;
						if($exp!=""){$b_aux.= " - ".$exp; }
					}else{
						$b_aux.= $exp; 
					}
					$b_aux.= '</div>';
				}
				
				if($tip!="D" AND $tip!="DE"){
					if($tor!=""){$b_aux.= '<div class="linea">'.$tor.'</div>'; }
					else{$b_aux.= '<div class="linea">'.nombreT($cir,$tri,$sed).'</div>'; }
					
				}
				
				// Publicados por Editoriales 
				
				if($edi!=""){
					$b_aux.= '<div class="linea">Publicado por '.$edi.' ';
					if($efe!=""){$b_aux.= ' el '.$efe; }
					$b_aux.= ' - Cita: '.$cit;				
					$b_aux.= '</div>';
				}//if
				// Fin Publicados por Editoriales
				
				else{
					if($tip!="D" AND $tip!="DE"){$b_aux.= '<div class="linea">Informaci&oacute;n proporcionada por el Tribunal de Origen</div>'; }
				}
				
			//	$b_aux.= '<div class="linea" >'; // Abre Línea
				
				if($voc!=""){$b_aux.= '<div class="voces" >'.$voc.'</div>'; }
				
				if($tit!=""){$b_aux.= '<div class="caratula" >'.$tit.'</div>'; }
				if($aut!=""){$b_aux.= '<div class="linea"><span class="eti">Autor: </span>'.$aut.'<br>'.$fec.'</div>'; }
				
				if($tex!=""){
					if($accion!="texto"){$b_aux.= '<div class="enlace"><a href="#" onclick="vertxt(\''.$idM.'\')">Texto</a></div> '; }
					else{$b_aux.= '<div class="linea">'.$tex.'</div>';}				
					
				}			
					
				if($enl!=""){
					$b_aux.= '<div class="linea enlace" >';
					$b_aux.= '<a href="'.$enl.'" target="_blank" title="Texto">Texto</a>';
					$b_aux.= '</div>'; 
				}//$enl!=""				
				
			//	$b_aux.= '</div>';	// Cierra Línea
				$b_aux.= '</div>'; // Cierra Item
				
			} // ($visible=="si")
		
						
			switch ($tip){
				case "D": $bD.= $b_aux; break;
				case "F": $bF.= $b_aux; break;
				case "DE": $bDE.= $b_aux; break;
				case "FE": $bFE.= $b_aux; break;			
			} // switch ($tip)
		
		
		} // $accion=="esBol"
			
			
			
			
		$re->MoveNext();
	} // while

	
	
	if($accion=="menuD"){return $m; }
	
	if($accion=="esBol"){
		
		if($visible=="si"){
			$dd = $cD + $cDE; 
			$ff = $cF + $cFE;
		}else{
			$dd = $cD; 
			$ff = $cF;
		}
		
		
		if($dd >  0){
			$b.= '<div class="encabeza">Doctrina - Registros: '.$dd.' </div>'; 
			$b.= $bD.$bDE;
		} // ($cD > 0 OR  $cDE > 0)
		
		if($ff > 0){	
			$b.= '<div class="encabeza">Fallos - Registros: '.$ff.' </div>'; 
			$b.= $bF.$bFE;		
		} // ($cF > 0 OR $cFE > 0)
		
		
		return $b;
		
	} // $accion=="esBol"
	
}



function nombreT($ci,$tr,$se){//$ci: circunscripcion, $tr: nombre del Tribunal ej: Suprema Corte, $se: sede o sala ej: "Primera"
	//echo $tr." ".$se; exit; return;
	$t_aux = $s_aux = $t = "";	$se_a = "";
	
	if($tr!="SC"){
		if($se!="FE" AND $se!="FJ"){$se_a = $se."&deg "; }
		else{
			if($se=="FE"){$se_a = "Feria Enero: "; }
			if($se=="FJ"){$se_a = "Feria Julio: "; }
		}
	}
	
	if($ci!="" OR $tr!="" OR $se!=""){
		switch ($tr) {
			case "SC": $t_aux = "Suprema Corte"; 							
				$t = $t_aux;
				if($se=="1"){$t.= ", Sala Primera"; }
				if($se=="2"){$t.= ", Sala Segunda"; }
				break;
			case "CC": $t_aux = "C&aacute;mara en lo Civil";							
				//$t = $se."&deg ". $t_aux;						
				$t = $se_a." ". $t_aux;
				break;
			case "CT": $t_aux = "C&aacute;mara del Trabajo";
				$t = $se_a." ". $t_aux;
				break;						
			case "CF": $t_aux = "C&aacute;mara de Apelaciones de Familia";
				$t = $t_aux;
				break;					
			case "GC": $t_aux = "Tribunal de Gesti&oacute;n Asociado en lo Civil";
				$t = $se_a." ". $t_aux;
				break;						
			case "TR": $t_aux = "Tribunal de Gesti&oacute;n Asociado en lo Tributario";
				$t = $se_a." ". $t_aux;
				break;						
			case "JT": $t_aux = "Juzgado Tributario";
				$t = $se_a . " " . $t_aux;
				break;	
			case "JF": $t_aux = "Juzgado de Familia";	
				$t = $se_a." ".$t_aux;		
				break;	 
		} // switch
	} // $ci!="" OR $tr!="" OR $se!=""		
	
		$salida= ''.$t;					
		if($ci!="1"){$t.= 'Circ :'.$ci; }					
		$salida.= ', Mendoza'; 				
	
			
	return $salida;


}

function getRealIpAddr(){
	$ip = ""; 
  	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
    	$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
  	} elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    	$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
  	} else {$ip=$_SERVER['REMOTE_ADDR']; }
  	
	//return $ip; 
	
  	if($ip!=""){
  		$Ip = explode('.', $ip);
  		if($Ip[0]==10){return $ip; }
		else{return ""; }
	}else{return ""; }
}

?>
