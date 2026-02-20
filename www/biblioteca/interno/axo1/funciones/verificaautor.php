<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php'); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}//exit;
?>
<?php

if($funcion=="buscaAut"){
	//print_r($Aut); exit;
	$A = explode(",",$Aut);
	//echo count($A);
	$sale = '<table>'; 
	//print_r($A); exit;
	$autores = "";
	
	for($i=0; $i<count($A); $i++){
		//echo $A[$i]."<br>";
		//$a = $A[$i];
		$pos = strpos($A[$i], "_");	
		if($pos !== false){
			//$aa =  substr($A[$i],0,$pos);
			$Aa = explode("_",$A[$i]); //echo $Aa; exit;
			if(count($Aa)>1){				
				$aa = trim($Aa[0]);			
				//echo $aa; exit;
				if($aa!=""){
					$sql = "SELECT * FROM axo_autores WHERE apellido LIKE '".$aa."%' ";									
					$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
					$can = $res->RecordCount(); //echo $can; exit;
					if($can>0){
						$apenom = "";
						while(!$res->EOF){		
							$ape = $res->fields['apellido'];
							$nom = $res->fields['nombre'];
							$apenom = $ape.", ".$nom;
							$sale.='<tr><td>'.$A[$i].'</td><td>'.$apenom.'</td><tr>';							
							$res->MoveNext();			
						}//WHILE
						
					}else{//($can>0)						
						$sale.='<tr><td>'.$A[$i].'</td><td> X </td><tr>';
					}//($can>0)
				}//($aa!="")
			}//	($Aa)>1)
		}else{//($pos !== false){
			$sale.='<tr><td>'.$A[$i].'</td><td> X </td><tr>';		
		}//($pos !== false){	 
	}//for
	
	
	$sale.= '</table>';
	echo $sale;
}



////////////////////////////////////////////////////////////////////////////
/*
if($funcion=="buscarA"){//$auto,$accion,$destino
	$salida = "";
	$au="";
	if($accion=="listarA"){
		$sql = "SELECT * FROM axo_autores WHERE apellido LIKE '".$apellido."%' ";
		
		$sql.= "ORDER BY apellido ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit;
		if($can>0){ 
			$salida='<div id="uautores">';
			while(!$res->EOF){		
				$id = $res->fields['id_autor'];
				$a = $res->fields['apellido'];
				$n = $res->fields['nombre'];
				if($n!=""){$au=$a.", ".$n; }
				else{$au = $a; }
				//if($destino=="indice"){
				$salida.= '<li id="l_'.$id.'">';
				$salida.= '<a onclick="eligeA(\''.$id.'\',\''.$au.'\',\''.$destino.'\')">'.$au.'</a></li>';				
				$res->MoveNext();			
			}//while(!$res->EOF)	//print_r($Inv);	
			$salida.='</div>';
		}	
	}//($accion=="listar")
	echo $can."@@".utf8_encode($salida); exit;
}


/*
if($funcion=="buscaDC"){//esta funcion viene de la carga de director o coordinador cuando se da de alta ejemplar.php
	$can = 0; $a=""; //$apenom=""; $ap="";
	$sql = "SELECT * FROM ax_autores ";
	if($accion=="buscaDC" OR $accion=="listarD" OR $accion=="listarC" OR $accion=="listarI"){
		$sql.= "WHERE id_autor > 0 ";
		if(isset($apellido) AND $apellido!=""){$sql.= "AND apellido LIKE '".$apellido."%' "; }
		if(isset($nombre) AND $nombre!=""){$sql.= "AND nombre LIKE '".$nombre."%' "; }
	} //echo $sql; exit;
	if($accion=="todos"){}
	$sql.= "ORDER BY apellido"; 
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){$a = armarAutorDC($db,$res,$can,$accion); }	
	$db->Close();	
	echo utf8_encode($can."@@".$a);	
}

*/
/*
if($funcion=="abmAutor"){//esta funcion viene de la carga de autor cuando se da de alta ejemplar.php
	$can=0; $afe=0; $neo="";
	//PRIMERO BUSCAR QUE NO EXISTA EL AUTOR
	$sql = "SELECT * FROM axo_autores ";
	$sql.= "WHERE apellido LIKE '".$apellido."' ";
	$sql.= "AND nombre LIKE '".$nombre."' ";
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	if($can==0){
		//DAR DE ALTA
		$alta=date('YmdHis'); $a=""; 
		$sql = "INSERT INTO axo_autores (apellido, nombre, falta) ";
		$sql.= "VALUES ('$apellido', '$nombre', '$alta') ";	//echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe= $db->Affected_Rows();	
		
		if($afe==1){
			if($destino=="indice"){
				$sql = "SELECT MAX(id_autor) AS id_autor FROM axo_autores ";
				$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
				$neo = $res->fields['id_autor'];
			}//destino==indice			
		}//$afe==1		
	}//$can==0
	$db->Close();	
	echo $can."@@".$afe."@@".trim($neo);
}

/*
if($funcion=="busca"){
	$can = 0; $a=""; //$apenom=""; $ap="";
	$sql = "SELECT * FROM ax_autores ";
	if($accion=="busca" OR $accion=="listar"){
		$sql.= "WHERE id_autor > 0 ";
		if(isset($apellido) AND $apellido!=""){$sql.= "AND apellido LIKE '".$apellido."%' "; }
		if(isset($nombre) AND $nombre!=""){$sql.= "AND nombre LIKE '".$nombre."%' "; }
	} //echo $sql; exit;
	if($accion=="todos"){}
	$sql.= "ORDER BY apellido"; 
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){$a = armarAutor($db,$res,$can,$accion); }	
	$db->Close();	
	echo utf8_encode($can."@@".$a);	
}




if($funcion=="alta"){
	$afectados=0; $alta=date('YmdHis'); $a=""; 
	$query = "INSERT INTO ax_autores (apellido, nombre, falta) ";
	$query.= "VALUES('$apellido', '$nombre', '$alta')";	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afectados = $db->Affected_Rows();
	if($afectados==1){$a = '<ul><li class="exitosa">GRABACIÓN EXITOSA</li><li>'.$apellido.', '.$nombre.'</li></ul>'; }
	echo utf8_encode($afectados."@@".$a);	
}


if($funcion=="modifica"){
	$alta = date('YmdHis'); $a=""; //$afectados=0; $cliente="";
	$sql = "UPDATE ax_autores SET apellido = '$apellido', nombre = '$nombre', falta = '$alta' ";
	$sql.= "WHERE id_autor = '$id_autor'";	//echo $sql; exit;
	$result = $db->Execute($sql) or die("Error en consulta: $sqñ. " . $db->ErrorMsg());	
	$afectados = $db->Affected_Rows(); 
	if($afectados==1){
		$sql = "SELECT * FROM ax_autores WHERE id_autor LIKE '".$id_autor."' ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can;
		if($can>0){$a = armarAutor($db,$res,$can,$accion); }	
	}
	echo utf8_encode($afectados."@@".$a);	
}


if($funcion=="elimina"){
	$afecta=0; 
	$sql = "DELETE FROM ax_autores WHERE id_autor = ".$id_autor." "; //echo $sql; exit;	
	$result = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$afecta = $db->Affected_Rows(); 	
	echo utf8_encode($afecta);	
}
*/

?>

