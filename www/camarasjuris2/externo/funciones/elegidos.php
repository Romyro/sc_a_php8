<?php error_reporting(E_ALL);
include("../../../biblioteca/adodb/adodb.inc.php"); 
include('../../../Connections/bibli.php');
include('adodb-paginar.inc.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

//$db->debug = true;

?>
<?php
foreach($_POST AS $clave => $valor){//${$clave} = $valor;
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
}//exit;
if($funcion=="seleccion"){
	$ss = "";
	if(isset($fichas) AND $fichas!=""){
		$fi = explode("@@",$fichas);
		if(isset($fi) AND $fi!=""){
			$f="";
			$fi_size=count($fi); //echo $fi_size; exit;
			for($i=0;$i<$fi_size;$i++){
				$sum_e = $fi[$i];
				//$r = substr("abcdef", 0, -1);  // returns "abcde"
				$sum = substr($sum_e,0,-2);
				//Consultar				
				$sql = "SELECT ";
				$sql.= "cam_fallos.id_fallo, cam_fallos.tribunal, cam_fallos.fecha, cam_fallos.numero, ";
				$sql.= "cam_fallos.caratula, cam_fallos.juez, cam_fallos.ubicacion, ";
				$sql.= "cam_sumarios.id_sumario, cam_sumarios.voces, cam_sumarios.sumario ";
				$sql.= "FROM cam_fallos, cam_sumarios ";	
				$sql.= "WHERE cam_fallos.id_fallo = cam_sumarios.id_fallo ";
				$sql.= "AND cam_sumarios.id_sumario LIKE '".$sum."' "; //echo $sql."<br>";
				$res = $db->Execute($sql) or die("Error in query: $sql. " . $db->ErrorMsg());
				$can = $res->RecordCount(); 
				if($can==1){							
					$su = "";		
					$idF = $res->fields['id_fallo'];			
					$tr = $res->fields['tribunal'];	
					$fe = $res->fields['fecha']; 
					$fe = date("d/m/Y",strtotime($fe)); 
					$nu = $res->fields['numero'];
					$ca = $res->fields['caratula']; 
					$ju = $res->fields['juez'];
					$ub = $res->fields['ubicacion'];
					$idS = $res->fields['id_sumario'];	
					$voces = $res->fields['voces'];	
					$sumario = $res->fields['sumario'];	
					//voces - tesauro
					if($voces!=""){//tomar las voces y agregar espacio antes y después de guión			
						$voz = guiones($voces); 
						$su.= '<div class="verV">'.strtoupper($voz).'</div>';
					} 
					//texto sumario
					if($sumario!=""){$su.= '<div class="ver">'.$sumario.'</div>'; }					
					//expediente = numero + caratula
					$e = '<div class="mas">';
					//numero
					if($nu!=""){$e.=$nu."&nbsp;&nbsp;&nbsp;"; }
					//caratula
					if($ca!=""){$e.=strtoupper($ca);}		
					$e.= '</div>';
					$su.= $e;		
					//fecha
					if($fe!=""){$su.='<div class="mas"><label>Fecha: </label>'.$fe.'</div>'; }
					//ubicacion
					if($ub!=""){$su.='<div class="mas"><label>Ubicacion: </label>'.$ub.'</div>'; }
					//juez
					if($ju!=""){$su.='<div class="mas"><label>Juez: </label>'.strtoupper($ju).'</div>'; }		
					//tribunal	
					$t= '<div class="mas"><label>Tribunal: </label>';
					switch($tr){
						case "1CC1": $t.= "1&deg; C&aacute;mara en lo Civil - 1&deg; Circunsc. Judicial"; break;
						case "1CC2": $t.= "2&deg; C&aacute;mara en lo Civil - 1&deg; Circunsc. Judicial"; break;
						case "1CC3": $t.= "3&deg; C&aacute;mara en lo Civil - 1&deg; Circunsc. Judicial"; break;
						case "1CC4": $t.= "4&deg; C&aacute;mara en lo Civil - 1&deg; Circunsc. Judicial"; break;
						case "1CC5": $t.= "5&deg; C&aacute;mara en lo Civil - 1&deg; Circunsc. Judicial"; break;
						default: $t.= " - "; break;
					}
					$t.='</div>';
					$su.= $t;
					$ss.= '<div class="fiver">'.$su.'</div>';
					$ss = normalHtml($ss);
				}//($can==1)				
			}//for
		}//(isset($fi) AND $fi!="")		
	}//(isset($fichas) AND $fichas!="")
	echo utf8_encode($ss);
}


function guiones($s){
	$s = eregi_replace("^-+|-+$","", $s);
	$s = eregi_replace("-{1,}"," - ",$s);	
	$s = eregi_replace("  ", " ", $s);
	return $s;
}

function sinBlancos(&$frase){
  //sacar espacios blancos de inicio y final
  $frase = trim($frase);
  do{
     $frase = eregi_replace("  ", " ", $frase); //sacar posibles espacios blancos demás intermedios
  }while (eregi("  ", $frase));
  return $frase;
}//end function Procesar($frase)


function normalHtml($cadena){
	$cadena = eregi_replace('á', '&aacute;', $cadena); 
	$cadena = eregi_replace('é', '&eacute;', $cadena);
	$cadena = eregi_replace('í', '&iacute;', $cadena);
	$cadena = eregi_replace('ó', '&oacute;', $cadena);
	$cadena = eregi_replace('ö', '&ouml;', $cadena);
	$cadena = eregi_replace('ú', '&uacute;', $cadena);
	$cadena = eregi_replace('ü', '&uuml;', $cadena);
	$cadena = eregi_replace('Á', '&Aacute;', $cadena);	
	$cadena = eregi_replace('É', '&Eacute;', $cadena);
	$cadena = eregi_replace('Í', '&Iacute;', $cadena);
	$cadena = eregi_replace('Ó', '&Oacute;', $cadena);
	$cadena = eregi_replace('Ö', '&Ouml;', $cadena);
	$cadena = eregi_replace('Ú', '&Uacute;', $cadena);
	$cadena = eregi_replace('Ü', '&Uuml;', $cadena);
	$cadena = eregi_replace('ñ', '&ntilde;', $cadena);
	$cadena = eregi_replace('Ñ', '&Ntilde;', $cadena);
	//$cadena = str_replace('"', '&quot;', $cadena);
	//$cadena = str_replace('‘', '&lsquo;', $cadena);
	//$cadena = str_replace('’', '&rsquo;', $cadena);
	$cadena = eregi_replace('¿', '&iquest;', $cadena);
	$cadena = eregi_replace('º', '&deg;', $cadena);
	$cadena = eregi_replace('°', '&deg;', $cadena);
	$cadena = eregi_replace("”","",$cadena);
	$cadena = eregi_replace('“','',$cadena);
	$cadena = eregi_replace('–',' - ',$cadena);  
	$cadena = eregi_replace('—','&ndash;',$cadena);
	return $cadena;
}


?>
