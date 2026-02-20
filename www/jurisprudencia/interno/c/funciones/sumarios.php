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

if($funcion=="eliminaS"){
	$error = "";	$reg = "";
	if(!isset($fallo)){$error.= "Variable fallo: desconocida.<br>"; }
	else{if($fallo==""){$error.= "Variable fallo: vacía.<br>"; } }
	
	if(!isset($sumario)){$error.= "Variable sumario: desconocida.<br>"; }
	else{if($sumario==""){$error.= "Variable sumario: vacía.<br>"; } }
	
	if(!isset($bd)){$error.= "Variable bd: desconocida.<br>"; }
	else{
		if($bd==""){$error.= "Variable bd: vacía.<br>"; } 
		else{
			$fallos = $bd."_fallos";
			$sumarios = $bd."_sumarios";
			$referencias = $bd."_referencias";	
			$relaciones = $bd."_relaciones";
		}
	}
	
	if($error!=""){echo $error; exit; }
	else{		
		$query = "DELETE FROM ".$sumarios." WHERE sumario = '".$sumario."'";
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$reg = $db->Affected_Rows();
		if($reg==1){
			//eliminar referencias normativas
			$query = "DELETE FROM ".$referencias." WHERE sumario = '".$sumario."'";
			$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
			$reg = $db->Affected_Rows();
			
			//eliminar relaciones
			$query = "DELETE FROM ".$relaciones." WHERE sumario = '".$sumario."' AND fallo = '".$fallo."'";
			$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
			$reg = $db->Affected_Rows();
		}
	}
	echo $reg;
}

if($funcion=="buscaS"){
	$query = ""; $cant = ""; $canR = 0;
	$fallos = $bd."_fallos";
	$sumarios = $bd."_sumarios";
	$referencias = $bd."_referencias";	
	
	$query = "SELECT * FROM ".$sumarios." ";
	$query.= "WHERE fallo LIKE '".$fallo."' ";
	$rst = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $rst->RecordCount(); //echo $cant;
		
	$s = armaBotoneraS($fallo,$cant);
		
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	
	if($cant>0){	
		while(!$rst->EOF){
			$sum = $rst->fields['sumario'];
			$s.= '<div class="esSumario" id="'.$sum.'">';
			$mat = $rst->fields['materia'];
			$s.= '<div class="materiaS" id="mat'.$sum.'">'.$mat.'</div>';
			$tes = $rst->fields['thesauro']; $tes = trim($tes);
			$voc = $rst->fields['voces']; $voc = trim($voc); 
			$tes.= " - ".$voc;
			$s.= '<div class="vocesS" id="tes'.$sum.'">'.$tes.'</div>';
			$tex = $rst->fields['texto']; $tex = trim($tex);
			$s.= '<div class="textoS" id="tex'.$sum.'">'.$tex.'</div>';			
			$s.= '<div class="sumarioS">Sumario: '.$sum.'</div>';
			
			//CONSULTAR REFERENCIAS NORMATIVAS			
     		$q = "SELECT * FROM ".$referencias." ";
			$q.= "WHERE sumario LIKE '".$sum."' "; //echo $query; //exit;			
			$rstR = $db->Execute($q) or die("Error:  $query. " . $db->ErrorMsg());
			$canR = $rstR->RecordCount(); //echo $cant;
			if($canR>0){
				$ref = '<div class="normas"><b>Referencias Normativas:</b><br>';
				while(!$rstR->EOF){
					$id = $rstR->fields['id'];
					$r = '<div id="'.$id.'">';
					$nor = $rstR->fields['norma'];
					$des = $rstR->fields['descripcion'];
					$num = $rstR->fields['numero'];
					$art = $rstR->fields['articulo'];
					$inc = $rstR->fields['inciso'];					
					if($des!=""){$r.= $des; }
					if($num!=""){$r.= "&nbsp;".$num; }
					if($art!=""){$r.= "&nbsp;art.:&nbsp;".$art; }
					if($inc!=""){$r.= "&nbsp;inc.:&nbsp;".$inc; }
					$r.= '</div>';
					$ref.= $r;
					$rstR->MoveNext();	
				}//(!$rstR->EOF)				
				$ref.= '</div>';
			}
			$s.= $ref;	
			$s.= armaLinkS($bd,$sum,$mat,$tes,$tex,$canR);
			$s.= '</div>';		
			$rst->MoveNext();	
		}//(!$rst->EOF)
	}//($can>0)
	echo utf8_encode($s);
}

if($funcion=="actualizaS"){
	$error = "";
	if(!isset($bd)){$error.= "Variable bd: desconocida.<br>"; }
	else{		
		$fallos = $bd."_fallos";
		$sumarios = $bd."_sumarios";
		$referencias = $bd."_referencias";
		$relaciones = $bd."_relaciones";
	}
	if(!isset($fallo)){$error.= "Variable fallo: desconocida.<br>"; }
	else{if($fallo==""){$error.= "Variable fallo: vacía.<br>"; } }
	
	if(!isset($sumario)){$error.= "Variable sumario: desconocida.<br>"; }
	
	if(!isset($materia)){$error.= "Variable materia: desconocida.<br>"; }
	
	if(!isset($tesauro)){$error.= "Variable tesauro: desconocida.<br>"; }
	
	if(!isset($texto)){$error.= "Variable texto: desconocida.<br>"; }
	
	if(isset($fallo) AND isset($bd) AND isset($sumario) AND isset($materia) AND ($tesauro) AND isset($texto)){
		if($sumario==""){//alta
			$query = "INSERT INTO ".$sumarios." (materia, thesauro, voces, texto, fallo) ";
			$query.= "VALUES ('$materia', '$tesauro', '$voces', '$texto', '$fallo')"; 
		
		}else{//modificacion		
			$query = "UPDATE ".$sumarios." SET materia = '$materia', ";
			$query.= "thesauro = '$tesauro', ";
			$query.= "voces = '$voces', ";
			$query.= "texto = '$texto' ";
			$query.= "WHERE sumario = '$sumario' AND fallo = '$fallo'";		
		}		
		//echo $query; exit;
		$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
		$afectados = $db->Affected_Rows(); //(devuelve el total de filas 	
		
		if(sumario==""){
			//grabar en tabla relaciones
			$query = "INSERT INTO ".$relaciones." (fallo, sumario) ";
			$query.= "VALUES ('$fallo', '$sumario')";
			$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
			$afectados = $db->Affected_Rows(); //(devuelve el total de filas 	
		}
		echo $afectados; exit;
	}//(isset($fallo) AND isset($sumario) AND isset($materia) AND isset($texto)
	
	echo $error;
}


?>