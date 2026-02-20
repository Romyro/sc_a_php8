<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
include('formatos.php');
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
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

if($funcion=="abmI"){//idE,idI,inv,in_autor,in_titulo,in_tema,pagina,in_mas,accion
	$afe=0; $salida=""; $msg = "";
	$alta = date('YmdHis');	
	//echo $accion; //exit;
	if($in_mas=='0'){$in_mas="";}
	if($accion=="altaI"){
		//Comprobar que el indice no exista con anterioridad
		$sql = "SELECT * FROM axo_indices WHERE axo_indices.id_ejemplar LIKE '".$id_ejemplar."' ";
		$sql.= "AND axo_indices.pagina LIKE '".trim($pagina)."' ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());	
		$can = $res->RecordCount(); //echo $can; exit;
		if($can>0){//el indice ya existe
			$msg = "<br>El índice ya existía<br>"; //$salida = armarI($db,$res,$can,"alta","inventario");			
		}else{
			$sql = "INSERT INTO axo_indices (id_ejemplar, inventario, in_autor, in_titulo, in_tema, pagina, mas, in_fealta) ";			
			$sql.= "VALUES ('$id_ejemplar','$inventario', '$in_autor', '$in_titulo', '$in_tema', '$pagina', '$in_mas', '$alta') ";	//echo $sql; exit;			
			$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
			$afe = $db->Affected_Rows();
			//if($afe!=1){$msg = "ERROR: Tema no dado de alta<br>"; }//($afe==1)
		}//($can>0)		
	}//($accion=="altaI")			
	
	if($accion=="editaI"){
		$sql = "SELECT * FROM axo_indices WHERE id_indice LIKE '".$id_indice."' ";
		$res =  $db->Execute($sql) or die("ERROR en sql: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount();
		if($can==1){ 
			$in_autor = $res->fields['in_autor']; 
			//procesar in_autor
			if($in_autor!=""){
				$a = "";
				$pos = strpos($in_autor, "-");
				if($pos !== false){
					$A = explode("-",$in_autor);					
					for($ia=0;$ia<count($A);$ia++){
						$sq = "SELECT id_autor FROM axo_autores WHERE CONCAT(apellido,', ',nombre) ";
						$sq.= "LIKE '".trim($A[$ia])."' ";
						$re = $db->Execute($sq) or die("ERROR en sq: $sq." . $db->ErrorMsg());
						$ca = $re->RecordCount(); //echo $ca; exit;
						if($ca>0){
							$idA = $re->fields['id_autor']; 
							$a.= '<li id="in_'.$idA.'">'.trim($A[$ia]).' ';
							$a.= '<a class="cerrar" ';
							$a.= 'onclick="noEligeA(\''.$idA.'\',\''.trim($A[$ia]).'\',\'indice\')">';
							$a.= 'X</a></li>';						
						}
					}//for
					$in_autor = $a;
				}//($pos !== false)
			}//($in_autor!="")						
			$in_titulo = $res->fields['in_titulo']; 
			$in_tema = $res->fields['in_tema']; 
			$pagina = $res->fields['pagina']; 
			$inventario = $res->fields['inventario']; 
			$idE = $res->fields['id_ejemplar']; 
			$in_mas = $res->fields['mas'];
			if($in_mas!="" AND $in_mas!="RESE\u00D1A TEMATICA DE JURISPRUDENCIA"){//parche
				$in_mas = strtoupper($in_mas);
			}
						
		}//($can==1)
		echo utf8_encode($can."@@".$in_autor."@@".$in_titulo."@@".$in_tema."@@".$pagina."@@".$inventario."@@".$idE."@@".$in_mas);
		exit;
	}//($accion=="editaI")	
		
	if($accion=="eliminaI"){
		$id_ejemplar = "";
		//BUSCA id_ejemplar para doble control
		$sql = "SELECT id_ejemplar FROM axo_indices WHERE id_indice LIKE '".$id_indice."' ";
		$res =  $db->Execute($sql) or die("ERROR en sql: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount();
		if($can==1){ 
			$id_ejemplar = $res->fields['id_ejemplar']; //echo $idE; exit; 
			$sql = "DELETE FROM axo_indices WHERE id_indice = '".$id_indice."' ";
			$sql.= "AND id_ejemplar = '".$id_ejemplar."' "; //echo $sql; exit;
			$res = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());
			$afe = $db->Affected_Rows(); 			
		}//($can==1)
	}//($accion=="eliminaI")
	
	if($accion=="modificaI"){
		$sql = "UPDATE axo_indices SET in_autor = '$in_autor', 
		   							   in_titulo = '$in_titulo',
									   in_tema = '$in_tema',
									   pagina = '$pagina',
									   mas = '$in_mas',
									   in_fealta = '$alta' ";	
		$sql.="WHERE id_indice = '$id_indice'";	 //echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());
		$afe = $db->Affected_Rows(); 			
	}
	
	$sql = "SELECT * FROM v_axo WHERE id_ejemplar LIKE '".$id_ejemplar."' ";
	$sql.= "ORDER BY pagina ";
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	//echo "sql: ".$sql."<br>";
	//echo "can: ".$can."<br>accion: "."gestión"."<br> campo: "."inventario"."<br>dato: <br>"; exit;
	$salida = armar($db,$res,$can,"gestion","inventario","");
	//echo $salida;
	echo utf8_encode($afe."@@".$msg.$salida);	
}
		
		
?>