<?php error_reporting(E_ALL);/*
header('Content-Type: text/html; charset=UTF-8'); 
include("../../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
include('formatos.php');
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);//echo $clave." = ".$valor."\n";	
} //exit;
?>
<?php


//exit;


$Meses = array('Enero','Febrero','Marzo','Abril','Mayo','Junio','Julio','Agosto','Septiembre','Octubre', 'Noviembre','Diciembre');



if($funcion=="bEditorial"){
	$sale = "";
	$sql = "SELECT DISTINCT(editorial) FROM axo_editoriales ";
	$sql.= "ORDER BY editorial ASC ";
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());	
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){
		$sale = armarEditorial($db,$res,$can,$accion);
	}
	echo $sale;
}

if($funcion=="abmE"){	
	// $accion, $idE, $idR, $inventario, $tipo, $tomo, $revista, $mes=0, $titulo, $tema, $autor, 
	// $ubica, $editorial, $aaaa, $paginas, $isbn, $observaciones, $pini, $pfin
	// **
	$salida=""; $afe=0; $can=0;
	$fealta = date('YmdHis');	
	
	if($paginas=="" OR $paginas=="0"){
		if($pini>0 AND $pfin>0){
			$paginas = $pfin - $pini + 1;
		}
	}//($paginas=="" OR $paginas=="0")
	
	if($accion=="editaE"){
		$sql = "SELECT * FROM axo_ejemplares WHERE id_ejemplar LIKE '".$idE."' "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());	
		$can = $res->RecordCount(); //echo $can; exit;
		if($can==1){
			$salida = armar($db,$res,$can,$accion,"","");
		}
	}//($accion=="editaE")
	
	if($accion=="modificaE"){
		$sql = "UPDATE axo_ejemplares SET tipo = '$tipo', 
									      tomo = '$tomo',
										  revista = '$revista',
										  mes = '$mes',
										  titulo = '$titulo',
										  tema = '$tema',
										  autor = '$autor',
										  ubica = '$ubica',
										  editorial = '$editorial',
										  aaaa = '$aaaa',
										  paginas = '$paginas',
										  isbn = '$isbn',
										  ej_observaciones = '$observaciones',
										  idR = '$idR' ";
		$sql.= "WHERE id_ejemplar LIKE '".$idE."' ";
		$sql.= "AND inventario LIKE '".$inventario."' "; //echo $sql; exit;
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$afe = $db->Affected_Rows();		
		$sql = "SELECT * FROM axo_ejemplares WHERE inventario LIKE '".$inventario."' ";					
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $ca."<br>";
		$salida.= armar($db,$res,$can,"gestion","inventario",""); 					
	}//($accion=="modificaE")
	
	
	if($accion=="altaE"){
		//Comprobar que el ejemplar no exista con anterioridad
		$sql = "SELECT * FROM axo_ejemplares WHERE axo_ejemplares.titulo LIKE '".$titulo."' ";
		$sql.= "AND axo_ejemplares.editorial LIKE '".$editorial."' ";
		$sql.= "AND axo_ejemplares.aaaa = '".$aaaa."' ";
		if($autor!=""){$sql.= "AND axo_ejemplares.autor LIKE '".$autor."' "; }
		if($idR!=""){$sql.= "AND axo_ejemplares.idR LIKE '".$idR."' "; }
		if($tomo!=""){$sql.= "AND axo_ejemplares.tomo LIKE '".$tomo."' "; } 		
		if($mes!="0"){$sql.= "AND axo_ejemplares.mes = '".$mes."' "; } //echo $sql."<br>"; 
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());	
		$can = $res->RecordCount(); //echo $can; exit;
		if($can>0){//el ejemplar ya existe
			$salida = '<div class="aviso">El ejemplar ya exist&iacute;a en la Base de Datos.</div>';
			$salida.= armar($db,$res,$can,$accion,"",""); //$campo vacio es para que no resalte
			//echo $salida; exit;
		}else{//($can>0)
			//exit;
			//Máximo inventario
			$sql = "SELECT Max(axo_ejemplares.inventario) AS inve FROM axo_ejemplares ";
			$sql.= "UNION ";
			$sql.= "SELECT Max(axo_unidades.inventario) AS inve FROM axo_unidades "; 
			$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
			if($res->RecordCount() > 0){ 
				$Inv = array();
				while(!$res->EOF){		
					$inve = $res->fields['inve'];
					array_push($Inv,$inve);
					$res->MoveNext();			
				}//while(!$res->EOF)	//print_r($Inv);
				$inventario = max($Inv) + 1;
			
			
				$sql = "INSERT INTO axo_ejemplares (inventario, tipo, tomo, revista, mes, titulo, tema, autor, ubica, editorial, aaaa, paginas, isbn, ej_observaciones, idR, ej_fealta) ";			
				$sql.= "VALUES ('$inventario','$tipo', '$tomo', '$revista', '$mes', '$titulo', '$tema', '$autor', '$ubica', '$editorial', '$aaaa', '$paginas', '$isbn', '$observaciones', '$idR', '$fealta') "; //echo $sql; exit;			
				$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
				$afe = $db->Affected_Rows();				
								//echo $afe; exit;
				if($afe==1){
					$pags="";
					$sq = "SELECT * FROM axo_ejemplares WHERE inventario LIKE '".$inventario."' ";					
					$re = $db->Execute($sq) or die("ERROR en: $sq." . $db->ErrorMsg());
					$ca = $re->RecordCount(); //echo $ca."<br>";
					$idE = $re->fields['id_ejemplar'];
					
					if($idR==1){
						if($tipo=="Revista" AND $pini>0 AND $pfin!=""){
							$sql2 = "INSERT INTO axo_mensual (id_ejemplar, inventario, idR, aaaa, tomo, revista, mes, pags, m_alta) ";
							$sql2.= "VALUES ('$idE', '$inventario', '$idR', '$aaaa', ";
							if($tomo>0 AND $tomo<14){
								$sql2.= "'', '$tomo', "; 
								$pags = $pini." - ".$pfin;
							}
							if($tomo=="A" OR $tomo=="B"){$sql2.= "'$tomo', '', "; }
							$sql2.= "'$mes', '$pags', '$fealta') ";
							$res2 = $db->Execute($sql2) or die("ERROR en: $sql2." . $db->ErrorMsg());
							$afe2 = $db->Affected_Rows();					
						}//($tipo=="Revista" AND $pini>0 AND $pfin!="")
					}//idR=1
						
					$salida = '<div class="container">Ejemplar Grabado Exitosamente.</div>';
					$salida.= armar($db,$re,$ca,$accion,"",""); 
				}//($afe==1)
			}//($res->RecordCount() > 0)			
		}//($can>0)	
	}//($accion=="altaE")	
	
	echo utf8_encode($can."@@".$afe."@@".$salida);
}*/
?>