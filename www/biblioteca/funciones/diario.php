<?php
error_reporting(E_ALL); 
include("../adodb/adodb.inc.php"); 
include('../../Connections/conex.php');
header('Content-Type: text/html; charset=ISO-8859-1');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>

<?php
foreach($_POST AS $clave => $valor) { //${$clave} = $valor;	
	${$clave} = utf8_decode($valor); // echo $clave." = ".$valor."\n";	
}
//exit;
?>

<?php
//Obtenemos el UserAgent
$useragent=$_SERVER['HTTP_USER_AGENT'];
//Creamos una variable para detectar los móviles
$ismobile=preg_match('/(android|bb\d+|meego).+mobile|avantgo|bada\/|blackberry|zh-cn|blazer|compal|elaine|fennec|hiptop|iemobile|ip(hone|od)|iris|kindle|lge |maemo|midp|mmp|mobile.+firefox|netfront|opera m(ob|in)i|palm( os)?|phone|p(ixi|re)\/|plucker|pocket|psp|series(4|6)0|symbian|treo|up\.(browser|link)|vodafone|wap|windows ce|xda|xiino/i',$useragent)||preg_match('/1207|6310|6590|3gso|4thp|50[1-6]i|770s|802s|a wa|abac|ac(er|oo|s\-)|ai(ko|rn)|al(av|ca|co)|amoi|an(ex|ny|yw)|aptu|ar(ch|go)|as(te|us)|attw|au(di|\-m|r |s )|avan|be(ck|ll|nq)|bi(lb|rd)|bl(ac|az)|br(e|v)w|bumb|bw\-(n|u)|c55\/|capi|ccwa|cdm\-|cell|chtm|cldc|cmd\-|co(mp|nd)|craw|da(it|ll|ng)|dbte|dc\-s|devi|dica|dmob|do(c|p)o|ds(12|\-d)|el(49|ai)|em(l2|ul)|er(ic|k0)|esl8|ez([4-7]0|os|wa|ze)|fetc|fly(\-|_)|g1 u|g560|gene|gf\-5|g\-mo|go(\.w|od)|gr(ad|un)|haie|hcit|hd\-(m|p|t)|hei\-|hi(pt|ta)|hp( i|ip)|hs\-c|ht(c(\-| |_|a|g|p|s|t)|tp)|hu(aw|tc)|i\-(20|go|ma)|i230|iac( |\-|\/)|ibro|idea|ig01|ikom|im1k|inno|ipaq|iris|ja(t|v)a|jbro|jemu|jigs|kddi|keji|kgt( |\/)|klon|kpt |kwc\-|kyo(c|k)|le(no|xi)|lg( g|\/(k|l|u)|50|54|\-[a-w])|libw|lynx|m1\-w|m3ga|m50\/|ma(te|ui|xo)|mc(01|21|ca)|m\-cr|me(rc|ri)|mi(o8|oa|ts)|mmef|mo(01|02|bi|de|do|t(\-| |o|v)|zz)|mt(50|p1|v )|mwbp|mywa|n10[0-2]|n20[2-3]|n30(0|2)|n50(0|2|5)|n7(0(0|1)|10)|ne((c|m)\-|on|tf|wf|wg|wt)|nok(6|i)|nzph|o2im|op(ti|wv)|oran|owg1|p800|pan(a|d|t)|pdxg|pg(13|\-([1-8]|c))|phil|pire|pl(ay|uc)|pn\-2|po(ck|rt|se)|prox|psio|pt\-g|qa\-a|qc(07|12|21|32|60|\-[2-7]|i\-)|qtek|r380|r600|raks|rim9|ro(ve|zo)|s55\/|sa(ge|ma|mm|ms|ny|va)|sc(01|h\-|oo|p\-)|sdk\/|se(c(\-|0|1)|47|mc|nd|ri)|sgh\-|shar|sie(\-|m)|sk\-0|sl(45|id)|sm(al|ar|b3|it|t5)|so(ft|ny)|sp(01|h\-|v\-|v )|sy(01|mb)|t2(18|50)|t6(00|10|18)|ta(gt|lk)|tcl\-|tdg\-|tel(i|m)|tim\-|t\-mo|to(pl|sh)|ts(70|m\-|m3|m5)|tx\-9|up(\.b|g1|si)|utst|v400|v750|veri|vi(rg|te)|vk(40|5[0-3]|\-v)|vm40|voda|vulc|vx(52|53|60|61|70|80|81|83|85|98)|w3c(\-| )|webc|whit|wi(g |nc|nw)|wmlb|wonu|x700|yas\-|your|zeto|zte\-/i',substr($useragent,0,4));

//Los buscamos
if($ismobile) { echo "Dispositivo Móvil Detectado"; }

//También podemos detectar si es móvil u ordenador usando else
if($ismobile) {/* echo "!Estás usando un dispositivo móvil!";*/ $intervalo=10;}
else { /*echo "No estás usando un dispositivo móvil.";*/ $intervalo = 40;}

/*echo "El User-Agent de tu navegador es: \n";
echo $_SERVER['HTTP_USER_AGENT'] . "\n";*/



?>
<?php
//******************************************************************************
// METODO POST
//******************************************************************************

if($funcion=="verBoletines"){
	$termino = "";
	$i=0;
	$fmayor=""; //fecha mayor	
	$ver = "";
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$hoy = date("Y-m-d"); 
	$sql= "(SELECT DISTINCT fecha FROM bol_doctrina ";	
	$sql.= "WHERE fecha > DATE_SUB('$hoy', INTERVAL ".$intervalo." DAY))"; 
	$sql.= "UNION ";
	$sql.= "(SELECT DISTINCT fecha FROM bol_fallo ";	
	$sql.= "WHERE fecha > DATE_SUB('$hoy', INTERVAL ".$intervalo." DAY))"; 
	$sql.= "ORDER BY fecha DESC "; 	//echo $sql; exit;	
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg()); 
	if($res->RecordCount()!=0){ 
	
		while(!$res->EOF){
			if($i==0){$fmayor = date('Ymd', strtotime($res->fields['fecha'])); }
			$busca = "onClick='muestraDia(".date('Ymd', strtotime($res->fields['fecha'])).")'";
			$termino.= "<a href='#datos' ".$busca.">".date('d/m/Y', strtotime($res->fields['fecha']))."</a>";
			$i++;
			$res->MoveNext();	
		}
	}
	if($fmayor!=""){$ver = muestraDia($db, $fmayor); }
	$db->Close();
	echo $termino."@@".$ver;
}

function muestraDia($db, $fecha){
	$mostrarD=""; $mostrarF="";	$mostrar="";
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$sql = "SELECT * FROM bol_doctrina WHERE fecha = '".$fecha."' "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg()); 
	$canD = $res->RecordCount();	
	if($canD>0){
		$mostrarD = "<h2>DOCTRINA - Registros: ".$canD."</h2>";
		$mostrarD.= armaDia($db,$res,'D'); 
	}
	
	$sql = "SELECT * FROM bol_fallo WHERE fecha = '".$fecha."' "; //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error in sql: $sql. " . $db->ErrorMsg()); 
	$canF = $res->RecordCount();
	
	if($canF>0){
		$mostrarF = "<div class='ti'><h2>JURISPRUDENCIA - Registros: ".$canF."</h2></div>";
		$mostrarF.= armaDia($db,$res,'F'); 
	}
	
	$mostrar = "<h1>BOLET&Iacute;N DEL: ".date('d/m/Y', strtotime($fecha))."</h1>";
	$mostrar.= $mostrarD.$mostrarF;

	$db->Close();
	return $mostrar;

}


if($funcion=="muestraDia"){	//$dia='20180426';
	$ver="";
	$ver = muestraDia($db, $dia);
	echo $ver;
}

function armaDia($db, $re, $tipo){
	$salida="";
	
	$mo=0; $me=0; $mj=0; $n=0; $ot=0;
	$moF=""; $meF=""; $mjF=""; $nF="";
	$otF="";
	$mza=0;
	$fallo="";
	
	while(!$re->EOF){
		if($tipo=="D"){
			$idD = $re->fields['id_doctrina'];
			$tituloD = $re->fields['titulo'];
			$autorD = $re->fields['autor'];
			$editorialD = $re->fields['editorial'];
			$webD = $re->fields['enlace'];
			//$textoD = $res->fields['editorial'];
			
			$salida.= "<div class='registro'>";
			$salida.= "<p class='destaca'>".$tituloD."</p>";
			$salida.= "<p><span class='eti'>Autor:</span> ".$autorD."</p>";
			$salida.= "<p><span class='eti'>Editorial:</span> ".$editorialD."</p>";
			if($webD!=""){$salida.= "<p><a href='".$webD."' target='_blank' title='Ver Texto'>Texto Completo</a></p>"; }
			else{
				$w ='http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/doctrina.php?id='.$idD;
				$salida.= "<p><a href='".$w."' target='_blank' title='Ver Texto'>Texto Completo</a></p>"; 
			}
			$salida.= "</div>";
		}
		if($tipo=="F"){
			$idF = $re->fields['id_fallo'];
			$numero = $re->fields['numero'];
			$caratula = $re->fields['caratula'];
			$origen = $re->fields['origen'];
			$voces = trim($re->fields['voces']);
			$voces = str_replace('<br>', '', $voces);
			$editorial = trim($re->fields['editorial']);
			$web = $re->fields['enlace'];
			
			$fallo = "<div class='registro'>";
			$fallo.= "<p class='destaca'>".$voces."</p>";
			$fallo.= "<p><span class='eti'>Expte.:</span> ".$numero." ".$caratula."</p>";
			$fallo.= "<p><span class='eti'>Origen:</span> ".$origen;
			if(strtoupper($editorial)== "MO"){$fallo.= " <span class='ori'>Fallo Proporcionado por el Tribunal de Origen</span>"; }
			if(strtoupper($editorial)== "ME"){$fallo.= " <span class='ori'>Fallos de Mendoza Publicados por Editoriales</span>"; }
			if(strtoupper($editorial)== "MJ"){$fallo.= " <span class='ori'>Fallos de Mendoza Proporcionados por la Oficina de Jurisprudencia</span>"; }
			$fallo.= "</p>";
			if(strtoupper($editorial)!= "MO" AND strtoupper($editorial)!="ME" AND strtoupper($editorial)!= "MJ" AND strtoupper($editorial)!="N"){
				$fallo.= "<p><span class='eti'>Editorial:</span> ".$editorial." </p>"; 
			}
			if($web!=""){
				$fallo.= "<p><a href='".$web."' target='_blank' title='Ver Texto'>Texto Completo</a></p>"; 
			}else{
				$w ='http://www2.jus.mendoza.gov.ar/biblioteca/interno/boletines2/fallo.php?id='.$idF;
				$fallo.= "<p><a href='".$w."' target='_blank' title='Ver Texto'>Texto Completo</a></p>"; 
			}
			$fallo.= '</div>';						 
						 
			switch(strtoupper($editorial)) {
				case "MO": $mo++; $mza++; $moF.= $fallo; break;
				case "ME": $me++; $mza++; $meF.= $fallo; break;
				case "MJ": $mj++; $mza++; $mjF.= $fallo; break;
				case "N": $n++; $nF.= $fallo; break;
   				default: $ot++; $otF.= $fallo; break;
			}//switch
						
		}//($tipo=="F")
		
		$re->MoveNext();	
	}
	if($mza>0){$salida.= "<h3>FALLOS DESTACADOS DE LA PROVINCIA DE MENDOZA</h3>"; }
	if($mo>0){$moF = "<h4>Fallos de Mendoza proporcionados por los Tribunales de Origen: ".$mo."</h4>".$moF; }
	if($me>0){$meF = "<h4>Fallos de Mendoza Publicados por Editoriales: ".$me."</h4>".$meF; }
	if($mj>0){$mjF = "<h4>Fallos de Mendoza Suministrados por la Oficina de Jurisprudencia: ".$mj."</h4>".$mjF; }
	if($n>0){$nF = "<h3>FALLOS DESTACADOS DE LA NACI&Oacute;N".$n."</h3>".$nF; }
	if($ot>0){$otF = "<h3>FALLOS PUBLICADOS POR EDITORIALES "."</h3>".$otF; }
	$salida.= $moF.$meF.$mjF.$nF.$otF;
	return $salida;
}


/*
<?php

$intervalo = 40;
if($_GET[funcion]=="disponibles"){


	$primero="";	
	$hoy = date("Y-m-d"); 
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$query = "(SELECT DISTINCT fecha FROM bol_doctrina ";	
	//$query.= "WHERE fecha > DATE_SUB(CURDATE(), INTERVAL ".$intervalo." DAY))"; 
	$query.= "WHERE fecha > DATE_SUB('$hoy', INTERVAL ".$intervalo." DAY))"; 
	$query.= "UNION ";
	$query.= "(SELECT DISTINCT fecha FROM bol_fallo ";	
	//$query.= "WHERE fecha > DATE_SUB(CURDATE(), INTERVAL ".$intervalo." DAY)) "; 
	$query.= "WHERE fecha > DATE_SUB('$hoy', INTERVAL ".$intervalo." DAY))"; 
	$query.= "ORDER BY fecha DESC "; //	echo $query; exit;	
	$result = $db->Execute($query) or die("ERROR en consulta: $query." . $db->ErrorMsg());	
	$antes = "";
	if($result->RecordCount()>0){
		while(!$result->EOF){
			$dia = $result->fields['fecha'];	
			$ddd = date('Ymd', strtotime($dia));	
			$fecha = date('d/m/Y', strtotime($dia));				
			$antes.= "<li class='submenu'><a href='#' onclick='javascript:verDiario(".$ddd.")'>".$fecha."</a></li>";			
			$result->MoveNext();
		}//end while (!$result->EOF)
		$result->MoveFirst();
		$primero = $result->fields['fecha'];	
		$primero = date('Ymd', strtotime($primero));					
	}
	
	echo $antes."@@".$primero;
}

//$funcion = "rango";
//$fecha = "20090421";
//$inicio = "20090408";
//$fin = "20090421";

if($_GET[funcion]=="rango"){
	$fecha = $_GET[fecha];
	$fecha = date('d/m/Y', strtotime($fecha));
	$inicio = $_GET[primero];
	$inicio = date('d/m/Y', strtotime($inicio));
	$fin = $_GET[ultimo];
	$fin = date('d/m/Y', strtotime($fin));
	//$fecha debe estar comprendida entre $inicio y $fin
	$limiteInf = compararFechas($fecha,$inicio);
//	echo "Limite Inferior: ".$limiteInf."<br>";
	if($limiteInf >= 0){
		$limiteSup = compararFechas($fin,$fecha);		
		//echo "Limite Superior: ".$limiteSup."<br>";
		if($limiteSup >= 0){
			$r = "1";
			$msg = "";
		}else{
			$r = "0";
			$msg = "<br><br><b>La fecha excede el l&iacute;mite superior.<br>";
			$msg.= "Consulte nuevamente.</b><br>";
		}
	}else{
		$r= "0";
		$msg = "<br><br><b>Fecha antigua. El bolet&iacute;n no est&aacute;disponible.<br>";
		$msg.= "Consulte nuevamente.</b><br>";
	}
	echo $r."@@".$msg;
}

function compararFechas($primera, $segunda){
//	echo "primera: ".$primera."<br>";
//	echo "segunda: ".$segunda."<br>";
	$valoresPrimera = explode ("/", $primera);     
	$valoresSegunda = explode ("/", $segunda);   
	$diaPrimera    = $valoresPrimera[0];    
	$mesPrimera  = $valoresPrimera[1];    
	$anyoPrimera   = $valoresPrimera[2];   
	$diaSegunda   = $valoresSegunda[0];  
	$mesSegunda = $valoresSegunda[1];   
	$anyoSegunda  = $valoresSegunda[2]; 
	$diasPrimeraJuliano = gregoriantojd($mesPrimera, $diaPrimera, $anyoPrimera);
	//echo "diasPrimeraJuliano: ".$diasPrimeraJuliano."<br>";
	$diasSegundaJuliano = gregoriantojd($mesSegunda, $diaSegunda, $anyoSegunda); 
	//echo "diasSegundaJuliano: ".$diasSegundaJuliano."<br>";
	if(!checkdate($mesPrimera, $diaPrimera, $anyoPrimera)){  
		return 0;  
	}elseif(!checkdate($mesSegunda, $diaSegunda, $anyoSegunda)){ 
		return 0;  
	}else{  
		return  $diasPrimeraJuliano - $diasSegundaJuliano;  
		//$rr = $diasPrimeraJuliano - $diasSegundaJuliano;  
		//echo "resta: ".$rr."<br>";
		//return $rr;
	}   
} */
?>