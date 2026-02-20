<?php
include("../../../adodb/adodb.inc.php"); 
include('../../../../../Connections/bibli.php');
include('formato.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $vale){//${$clave} = $vale;	
	${$clave} = utf8_decode($vale); //echo $clave." = ".$vale."\n";	
} //exit;	
?>

<?php

if($funcion=="buscaU"){//BUSCAR OBRA

	$obra=""; $obras=""; $duplicado=""; $duplicados=""; $elTemario=""; 
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$sql = "SELECT * FROM bib_obras WHERE id_obra > 0 ";
	if(isset($mfn)){$sql.= "AND mfn LIKE '".$mfn."' "; }
	if(isset($inventario)){$sql.= "AND inventario LIKE '".$inventario."' "; }
	if(isset($titulo)){$sql.= "AND titulo LIKE '".$titulo."' "; } 
	if(isset($autor)){$sql.= "AND autor LIKE '".$autor."' "; }
	if(isset($revista)){$sql.= "AND revista LIKE '".$revista."' "; }
	if(isset($ubicacion)){$sql.= "AND revista LIKE '".$ubicacion."' "; }
	if(isset($tema)){$sql.= "AND tema LIKE '".$tema."' "; }	
	if(isset($relacion)){$sql.= "AND relacion LIKE '".$relacion."' "; }
	//echo $sql; exit;
	$result = $db->Execute($sql) or die("Error:  $sql. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant; exit;
	if($cant>0){
		while(!$result->EOF){				
			$mfn = $result->fields['mfn']; //echo $mfn; exit;
			$inventario = $result->fields['inventario'];
			$titulo = $result->fields['titulo'];
			$autor = $result->fields['autor']; 
			$editorial = $result->fields['editorial'];
			$aaaa = $result->fields['aaaa'];
			$tomo = $result->fields['tomo'];
			$revista = $result->fields['revista']; 		
			$ubicacion = $result->fields['ubicacion'];
			$tema = $result->fields['tema'];
			$observaciones = $result->fields['observaciones'];
			$paginas = $result->fields['paginas'];
			$edicion = $result->fields['edicion'];
			$isbn = $result->fields['isbn'];
			$origen = $result->fields['origen'];
			$valor = $result-> fields['valor'];
			$estado = $result-> fields['estado'];		
			$relacion = $result-> fields['relacion']; //echo $relacion; exit;
//**********************************************************************************		
//* BUCAR DUPLICADOS
//**********************************************************************************		
			if($relacion > 0){
				$sql2 = "SELECT inventario, ubicacion, aaaa, estado FROM bib_obras ";
				$sql2.= "WHERE relacion LIKE '".$relacion."' ";
				$sql2.= "AND inventario NOT LIKE '".$inventario."' ";
				$sql2.= "ORDER BY inventario ";
				$result2 = $db->Execute($sql2) or die("Error:  $sql2. " . $db->ErrorMsg());
				$cant2 = $result2->RecordCount(); //echo $cant2; exit;
				if($cant2>0){
					while(!$result2->EOF){	
						$inventario2 = $result2->fields['inventario'];
						$ubicacion2 = $result2->fields['ubicacion'];
						$aaaa2 = $result2->fields['aaaa'];
						$estado2 = $result2->fields['estado'];
						$duplicado = armaDuplicado($inventario2,$ubicacion2,$aaaa2,$estado2); 
						$duplicados.= $duplicado; 
						$result2->MoveNext();
					}//(!$result2->EOF)					
				} //($cant2>0)
			}//($relacion > 0)
//FIN DUPLICADOS			
			$obra = armaObra($mfn,$inventario,$titulo,$autor,$editorial,$aaaa,$tomo,$revista,$ubicacion,$tema,$observaciones,$paginas,$edicion,$isbn,$origen,$valor,$estado,$duplicados); //echo $obra; exit;

//**********************************************************************************		
//* BUCAR TEMAS
//**********************************************************************************		
			if(isset($temario) AND $temario=="true"){
				$sql3 = "SELECT * FROM bib_temas WHERE inventario LIKE '".$inventario."' ";
				$sql3.= "AND pagina > 0 ";
				$sql3.= "ORDER BY pagina ";
				$result3 = $db->Execute($sql3) or die("Error:  $sql3. " . $db->ErrorMsg());
				$cant3 = $result3->RecordCount(); //echo $cant3; exit;
				if($cant3>0){
					$elTemario = armaTemario($db,$result3,$cant3,""); //exit;
				}else{$elTemario=""; } //($cant3>0)
				
			}
			$obras.= $obra.$elTemario;						
			$result->MoveNext();
		}//while(!$result->EOF)
	}//($cant>0)
	
	$db->Close();
	echo $obras."@@".$inventario."@@".$mfn;
}

?>