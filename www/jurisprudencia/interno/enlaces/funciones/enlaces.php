<?php
session_start();
error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8');

include("../../../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {	
	${$clave} =utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}//exit;
?>
<?php

if($funcion=="buscaFal"){
	$salida = "";
	$long = strlen($tri);
	$cir = substr($tri,0,1);
	$ins = substr ($tri,1,($long-1));//echo $cir; exit;
	$can = 0;
	
	$tabla = "";
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	
	
	$sql = "SELECT f.id, f.fallo, f.fecha, f.expediente, f.actor, f.instancia, ";
	$sql.= "f.circunscripcion, f.web ";
	
	if($tri==="1SC1" OR $tri==="1SC2"){
		$tabla = "sc";
		
		$sql.= "FROM sc_fallos AS f ";	
		
		$sql.= "WHERE f.web <> '' ";
		$sql.= "AND sala LIKE '1' ";
		/*
		$sql.= "AND f.fecha > '20150101' ";
		$sql.= "AND f.fecha < '20200101' ";*/
		$sql.= "ORDER BY fecha ASC ";
		
	}else{	
		$tabla = "cc";		
		$sql.= "FROM cc_fallos AS f ";
		$sql.= "WHERE f.instancia LIKE '".$ins."' ";
		$sql.= "AND f.circunscripcion LIKE '".$cir."' ";	
		$sql.= "AND f.web <> '' ";
		if($expte!=""){
			$sql.= "AND expediente LIKE '".$expte."' ";
		}
//		$sql.= "AND f.fecha > '20100509' ";
//		$sql.= "AND f.fecha < '20150930' ";
		$sql.= "ORDER BY fecha ASC ";
//		$sql.= "LIMIT 399, 100 ";
	}
	
//	echo $sql; exit;
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; // exit;
	//$salida.= $can."<hr>";
	$i=0;
	
	
	if($can>0){
		while(!$res->EOF){
			$idF = $fallo = $fecha = $expediente = $actor = $web = $tribunal = "";
			
			$urlexists = 0;
			$web = trim($res->fields['web']);	
			
			$urlexists = url_exists($web); //echo $urlexists; exit;
			if($urlexists===0){
								
				$idF = $res->fields['id'];
				$fallo = $res->fields['fallo'];
				$fecha = date('d/m/Y',strtotime($res->fields['fecha']));
				$expediente = $res->fields['expediente'];
				$actor = $res->fields['actor'];
				$tribunal = $res->fields['circunscripcion'].$res->fields['instancia'];
				
				$i++;
				$li = "";
				$li = armarTr($db,$idF,$fallo,$fecha,$expediente,$actor,$web,$tribunal);
				$salida.= $li;
					
			}
			$res->MoveNext();
		}//while
		
		
		
		
		
	}//$can>0
	$bot = "";
	
	if($i>0){$bot = '<input type="button" value="Grabar" onClick="leerCbios(\''.$tabla.'\')">'; }
	
	echo "fin@@".$salida."<br>Total: ".$i."<br><br>".$bot;
	//echo "fin@@Total: ".$i."<br>".$salida;
	//echo $can."@@".$i."<br>";
	exit;
}


//
//$url = "http://ejemplo.com/una-url-a-comprobar";
//$urlexists = url_exists( $url );

function url_exists( $url = NULL ) {

    if( empty( $url ) ){
        return false;
    }

    $ch = curl_init( $url );
 //	echo $ch; exit;
    // Establecer un tiempo de espera
    curl_setopt( $ch, CURLOPT_TIMEOUT, 5 );
    curl_setopt( $ch, CURLOPT_CONNECTTIMEOUT, 5 );

    // Establecer NOBODY en true para hacer una solicitud tipo HEAD
    curl_setopt( $ch, CURLOPT_NOBODY, true );
    // Permitir seguir redireccionamientos
    curl_setopt( $ch, CURLOPT_FOLLOWLOCATION, true );
    // Recibir la respuesta como string, no output
    curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );

    // Descomentar si tu servidor requiere un user-agent, referrer u otra configuración específica
    // $agent = 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/70.0.3538.102 Safari/537.36';
    // curl_setopt($ch, CURLOPT_USERAGENT, $agent)

    $data = curl_exec( $ch );
	
    // Obtener el código de respuesta
    $httpcode = curl_getinfo( $ch, CURLINFO_HTTP_CODE );
    //cerrar conexión
    curl_close( $ch );

    // Aceptar solo respuesta 200 (Ok), 301 (redirección permanente) o 302 (redirección temporal)
    $accepted_response = array( 200, 301, 302 );
    if( in_array( $httpcode, $accepted_response ) ) {
        return 1;
    } else {
        return 0;
    }

}




if($funcion=="modificaFal"){// $F,tabla
 	$F = explode(",",$F);
	$lo = count($F);
	//echo $lo;
	//print_r($F);//for($i=0;$i
	//exit;
	$salida = "";
	for($i=0; $i<$lo; $i++){
		$Aux = explode("_",$F[$i]);
		$fal = $Aux[0];
		$web = $Aux[1];
		
		
		$sql = "UPDATE ".$tabla."_fallos SET web = '$web' ";
		$sql.= "WHERE fallo = '$fal' "; //echo $sql; //exit;
		$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());
		$afe = $db->Affected_Rows();

		
		if($salida==""){$salida = $fal."_1"; }
		else{$salida.= "@@".$fal."_".$afe; }
		
	} // for
	
	//$sql = "UPDATE ".$tabla."_fallos SET web = '$web' ";
	//$sql.= "WHERE fallo = '$fal' "; //echo $sql; exit;
	//$res = $db->Execute($sql) or die("Error en: $sql. " . $db->ErrorMsg());
	//$afe = $db->Affected_Rows();
	//echo $afe; exit;	
	echo $salida; exit;
	
}

function armarTr($db,$idF,$fal,$fec,$exp,$act,$www,$tri){

	
	
	$sale = '<div class="row">';
    	$sale.= '<div class="c05">'.$tri.'</div>';
        $sale.= '<div class="c10">'.$fec.'</div>';
        $sale.= '<div class="c10">'.$exp.'</div>';          
        $sale.= '<div class="c25">'.$act.'</div>';
        $sale.= '<div class="c25">'.$www.'</div>';
        $sale.= '<div id="'.$fal.'" contenteditable="true" class="c25 neo"></div>';
    $sale.= '</div>';
	
	return $sale;
	

}


?>