<?php
//FALLOS
include("../../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
include("basicas.php"); 
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor){//${$clave} = $valor;
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
} //exit;

if($funcion=="inicio"){ 
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	
	if(isset($nor)){
		if($nor=="0"){
			//ARMAR SELECT PARA NORMATIVAS
			$query = "SELECT * FROM referencias ORDER BY descripcion";
			$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
			$cantidad = $result->RecordCount();
			$opc="";
			if($cantidad > 0){
				while (!$result->EOF){
					$id_normativa = $result->fields['id_referencia'];	
					$norma = $result->fields['norma'];
					$descripcion = $result->fields['descripcion'];
					$numero = $result->fields['numero'];
					$opcion = opNorma($norma,$descripcion,$numero);
					$opc.= $opcion;
					$result->MoveNext();			
				}//while
			}
			$inicio = '<select name="sNorma" id="sNorma" onchange="cbiaNorma()">';
			$cuerpo = "<option value='0'>Seleccionar...</option>".$opc;	
			$fin = '</select>';	
			
			$n= "2"; // Armado Correcto
			$nor = $inicio.$cuerpo.$fin;
			//FIN ARMAR SELECT PARA NORMATIVAS
		}else{//($nor=="0")
			$n = "1";
			$nor = "";
		}//($nor=="0")
	}else{//(isset($nor))
		$n = "3"; // 3 indica que no se recibió la variable. Error Grave
		$nor = "";
	}//(isset($nor))
	
	
	if(isset($trs)){
		if($trs=="0"){
			//ARMAR SELECT PARA TRIBUNALES
			$query = "SELECT * FROM tribunales WHERE ";
			$query.= "tipo_trib LIKE 'SC' OR ";
			//$query.= "tipo_trib LIKE 'JCI' OR ";
			$query.= "tipo_trib LIKE 'CCI' OR ";
			$query.= "tipo_trib LIKE 'LAB' OR ";
			//$query.= "tipo_trib LIKE 'JQU' OR ";
			$query.= "tipo_trib LIKE 'CCR' OR ";
			$query.= "tipo_trib LIKE 'JCO' OR ";	
			$query.= "tipo_trib LIKE 'TPM'";	
			$opc="";//echo $query; exit;
			$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
			$cantidad = $result->RecordCount();
			if($cantidad > 0){
				while (!$result->EOF){
					$id_tribunal = $result->fields['id_tribunal'];	
					$juzgado = $result->fields['juzgado'];
					$circunscripcion = $result->fields['circunscripcion'];
					$circ = $result->fields['circ'];
					$breve = $result->fields['breve'];
					$bd = $result->fields['bd'];
					$opcion = opTribunales($id_tribunal,$juzgado,$circunscripcion,$circ,$breve,$bd);
					$opc.= $opcion;
					$result->MoveNext();			
				}//while
			}//($result->RecordCount()==0)
			$inicio = '<select name="sTribunales" id="sTribunales" >';
			$cuerpo = "<option value='0'>Seleccionar...</option>".$opc;	
			$fin = '</select>';	
			$t="2"; //Armado Correto
			$trs = $inicio.$cuerpo.$fin;
			//FIN ARMAR SELECT PARA TRIBUNALES
			
		}else{//($trs=="0")
			$t = "1";
			$trs = "";
		}//($trs=="0")
	}else{//(isset($trs))
		$t = "3"; // 3 indica que no se recibió la variable. Error Grave
		$trs = "";
	}//(isset($trs))
	
	if(isset($mat)){
		if($mat=="0"){
			//ARMAR SELECT MATERIAS
			$query = "SELECT * FROM materias ORDER BY materia";
			$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
			$cantidad = $result->RecordCount();
			$cuerpo="";
			if($cantidad > 0){
				while (!$result->EOF){
					$id_materia = $result->fields['id_materia'];	
					$materia = $result->fields['materia'];
					$mat = strtoupper($materia);
					$cuerpo.= "<option value='".$mat."'>".$mat."</option>";
					$result->MoveNext();			
				}//while
			}//($result->RecordCount()==0)
			$inicio = '<select name="sMateria" id="sMateria" >';
			$cuerpo = "<option value='0'>Seleccionar...</option>".$cuerpo;
			$fin = '</select>';
			$m = "2";
			$mat = $inicio.$cuerpo.$fin;
			//FIN ARMAR SELECT MATERIAS
			
		}else{//($mat=="0")
			$m = "1";
			$mat=="";
		}//($mat=="0")
	}else{//(isset($mat))
		$mat = ""; // 3 indica que no se recibió la variable. Error Grave
		$m = "3";
	}//(isset($mat))
	
	echo utf8_encode($n."##".$t."##".$m."##".$nor."##".$trs."##".$mat);
	
}

function opTribunales($id_tribunal,$juzgado,$circunscripcion,$circ,$breve,$bd){
	// <option value="JCI">Juzgados Civiles</option>
	$dato = $breve."@".$circunscripcion;//."@".$id_tribunal;
	$inicio = '<option value="'.$dato.'">';
	$tribunal = $juzgado." - ".$circ;
	$cierre = '</option>';
	$opcion = $inicio.$tribunal.$cierre;
	return $opcion;
}


function opNorma($norma,$descripcion,$numero){
	$dato = $norma."@@".$descripcion."@@".$numero;//."@".$id_tribunal;
	$inicio = '<option value="'.$dato.'">';
	if($numero!=0){
		$n = $descripcion;
	}else{$n=$descripcion;}
	$cierre = '</option>';
	$opcion = $inicio.$n.$cierre;
	return $opcion;
}
?>
