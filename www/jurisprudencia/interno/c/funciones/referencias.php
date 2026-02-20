<?php 
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include('tribunales.php');
include('basicas.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}
//exit;
?>
<?php 
if($funcion=="buscaR"){
	$query = ""; $cant = "";	
	$fallos = $bd."_fallos";
	$sumarios = $bd."_sumarios";
	$referencias = $bd."_referencias";	
	
	if(isset($sum)){
		$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
		$query = "SELECT * FROM ".$referencias." ";				
		$query.= "WHERE sumario LIKE ".$sum." "; 		
		$rstR = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
		$cant = $rstR->RecordCount(); //echo $cant;
		if($cant>0){
			$ref = '<div id="eliminaRef" class="normas"><b>Referencias Normativas:</b><br>';
			$vectoR = '';	
			while(!$rstR->EOF){
				$id = $rstR->fields['id'];
				$ref.= '<div id="r'.$id.'">';
				$vectoR.= $id.' ';
				$nor = $rstR->fields['norma'];
				$des = $rstR->fields['descripcion'];
				$num = $rstR->fields['numero'];
				$art = $rstR->fields['articulo'];
				$inc = $rstR->fields['inciso'];					
				if($des!=""){$ref.= $des; }
				if($num!=""){$ref.= "&nbsp;".$num; }
				if($art!=""){$ref.= "&nbsp;art.:&nbsp;".$art; }
				if($inc!=""){$ref.= "&nbsp;inc.:&nbsp;".$inc; }
				$ref.= '&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;';
				$ref.= '<a href="#" onclick="eliminaR(\''.$bd.'\',\''.$id.'\')" >';
				$ref.= 'ELIMINAR NORMATIVA</a>';
				$ref.= '<br>';				
				$ref.= '</div>';
			
				$rstR->MoveNext();	
			}
			$ref.= '</div>';
		}//($cant>0)
	}//(isset($sum))
	echo utf8_encode($ref);
}

if($funcion=="borraR"){
	$reg ="";
	
	if(isset($bd)){
		$fallos = $bd."_fallos";
		$sumarios = $bd."_sumarios";
		$referencias = $bd."_referencias";	
		$relaciones = $bd."_relaciones";
	}else{$reg="0"; }
	
	if(isset($id)){
		$query = "DELETE FROM ".$referencias." WHERE id = '".$id."'";
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$reg = $db->Affected_Rows();
	}
	echo $reg;
}


if($funcion=="grabaN"){
	$error = ""; $reg;
	if(!isset($bd)){$error.= "Variable bd: desconocida.<br>"; }
	else{		
		$fallos = $bd."_fallos";
		$sumarios = $bd."_sumarios";
		$referencias = $bd."_referencias";
		$relaciones = $bd."_relaciones";
	}
	if(!isset($sumario)){$error.= "Variable sumario: desconocida.<br>"; }
	else{if($sumario==""){$error.= "Variable sumario: vacía.<br>"; } }
	
	
	if(isset($bd) AND isset($sumario) AND isset($norma)){
		$query = "INSERT INTO ".$referencias." (norma, descripcion, numero, articulo, sumario) ";
		$query.= "VALUES ('$norma', '$descripcion', '$numero', '$articulo', '$sumario')"; 
		//echo $query;*/		
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$reg = $db->Affected_Rows();
	}
	
	echo $reg;
}

	
	
?>