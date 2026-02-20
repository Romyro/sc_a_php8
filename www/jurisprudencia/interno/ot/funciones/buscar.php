<?php
include("../../adodb/adodb.inc.php"); 
include("../../adodb/adodb-pager.inc.php");
include('../../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

?>
<?php

foreach($_POST AS $clave => $valor) {
	//${$clave} = $valor;
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}
//exit;
?>
<?php

if($funcion=="buscarF"){
	
	$query = "SELECT * FROM ot_fallos ";
	$query.= "WHERE id_fallo > 0 ";
	
	if(isset($expediente)){
		$query.= "AND expediente LIKE '".$expediente."' ";
	}
	
	if(isset($id_fallo)){
		$query.= "AND id_fallo LIKE '".$id_fallo."' ";
	}
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$result = $db->Execute($query) or die("Error: $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $total; exit;
	
	$fallos=""; $links="";
		
		
	if($cant>0){	
		$link="";
		while(!$result->EOF){							
			$idF = $result->fields['id_fallo']; 
			$tip = $result->fields['tipo']; 
			//$link = '<a href="#" onclick="editarF(\''.$idF.'\')">';
			//$link.= 'MODIFICAR</a>';
			$fec = $result->fields['fecha']; 
			$exp = $expediente;
			$car = $result->fields['caratula']; 
			$mag = $result->fields['magistrados']; 
			$ori = $result->fields['origen']; 
			$obs = $result->fields['observaciones']; 
			$fallo = armarF($idF,$tip,$fec,$exp,$car,$mag,$ori,$obs);
			
			if(isset($expediente)){
				$link = '<a href="#" onclick="buscarF(\'id_fallo\',\''.$idF.'\')">';
				$link.= 'Seleccionar</a>';			
			}
			
			if(isset($id_fallo)){
				$link = '<a href="#" onclick="modificarF(\''.$idF.'\')">';
				$link.= 'MODIFICAR</a>&nbsp;&nbsp;&nbsp;';
				$link.= '<a href="#" onclick="borrarF(\''.$idF.'\')">';
				$link.= 'ELIMINAR</a>&nbsp;&nbsp;&nbsp;';
				$link.= '<a href="#" onclick="altaS(\''.$idF.'\')">';
				$link.= 'AGREGAR SUMARIO</a>';				
			}
			
			$fallo.= $link."<hr><br>";
			$fallos.=$fallo;			
			$result->MoveNext();		
		}//while(!$result->EOF)
		
		
		if(isset($expediente)){
			$links.= $cant. " Fallos Encontrados&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
			$links.= '<a href="#" onclick="cancelarF()">';
			$links.= 'CANCELAR</a>';
			$links.= '<hr>';
		}
		
		
	}else{//($cant > 0)
		
		
	}//($cant>0)
	$db->Close(); 
	
	
	echo $links.$fallos;
}


function armarF($idF,$tip,$fec,$exp,$car,$mag,$ori,$obs){
	$f = "Tipo: ";
	if($tip=="S"){$f.= "Sentencia<br> "; }
	if($tip=="A"){$f.= "Auto<br>"; }
	$f.= "Fecha: ".$fec."<br>";
	$f.= "Expte.: ".$exp."<br>";
	$f.= "Caratula: ".$car."<br>";
	$f.= "Magistrado/s: ".$mag."<br>";
	$f.= "Origen: ".$ori."<br>";
	$f.= "Observaciones: ".$obs."<br>";
	return $f;	
}

?>