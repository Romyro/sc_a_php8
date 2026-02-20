<?php
header('Content-Type: text/html; charset=UTF-8');
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}
?>
<?php


function armaLinkRef($id_norma,$ta){
	$r= "'".$id_norma."'";
	//$s= "'".$sumario."'";
	$t= "'".$ta."'";
	$linkB = '<a href="javascript:eliminaRef('.$r.','.$t.')">Eliminar Normativa</a>';
	return $linkB;
}

function armaNormas($descripcion,$numero,$articulo,$inciso){
	$n = $descripcion;
	if($numero!= "" AND $numero!="0"){$n.= " ".$numero." - ";}
	if($articulo!="" AND $articulo!="0"){$n.= " Art.: ".$articulo;}
	if($inciso!="" AND $inciso!="0"){$n.= " Inc.: ".$inciso;}
	$resulta = '<span class="normas">'.$n.'</span>';
	return $resulta;
}

if($funcion=="buscaRef"){
	//sumario, sTribunal, link	
	$tri = explode("@@", $sTribunal);
	$instancia = $tri[0];
	$circunscripcion = $tri[1];	
	$ta= $tri[2];	
	$query = "SELECT * FROM ".$ta."_referencias ";
	$query.= "WHERE sumario LIKE '".$sumario."' ";
	$query.= "ORDER BY descripcion,articulo";
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$cantR = $result->RecordCount();
	$todas = "";
	if($cantR > 0){			
		while (!$result->EOF){
			$id_norma = $result->fields['id'];
			$norma = $result->fields['norma'];
			$descripcion = $result->fields['descripcion'];
			$numero = $result->fields['numero'];
			$articulo = $result->fields['articulo'];
			$inciso = $result->fields['inciso'];
			$lasNormas = armaNormas($descripcion,$numero,$articulo,$inciso);
			if($link=="s"){
				$linkRef = armaLinkRef($id_norma,$ta);
				$finNorma = $lasNormas."&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;".$linkRef."<br>";
				$todas.= $finNorma;
			}else{
				$todas.= $lasNormas."<br>";
			}
			
			$result->MoveNext();
		}//while
			$todas = "<b>Referencias Normativas</b><br>".$todas;
	}
	echo utf8_encode($cantR."@@".$todas);
}


if($funcion=="eliminaRef"){	
	$query = "DELETE FROM ".$ta."_referencias WHERE id = '".$id."'";
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afecR = $db->Affected_Rows(); 
	echo $afecR;
}

if($funcion=="grabaNor"){
	//sumario, sTribunal, sNorma, numero, articulo
	$afecS="";
	if(isset($sumario)){
		if(isset($sTribunal)){
			$tri = explode("@@", $sTribunal);
			$instancia = $tri[0];
			if($instancia=="SC1"){$sala = "1";
			}else{
				if($instancia=="SC2"){$sala = "2";
				}else{$sala = "0";}
			}	
			$circunscripcion = $tri[1];	
			$ta= $tri[2];
				
			if(isset($sNorma)){//CCO@@CÃ³digo de Comercio@@2637
				$sNor = explode("@@", $sNorma);
				$norma = $sNor[0];
				$descripcion = $sNor[1];
				$num = $sNor[2];
				if(isset($numero)){
					$num = $numero;
					if(isset($articulo)){
						if($sumario!="" AND $sTribunal!="" AND $sNorma!="" AND $articulo!=""){
							$query = "INSERT INTO ".$ta."_referencias ";
							$query.= "(norma, descripcion, numero, articulo, sumario, inciso) ";
							$query.= "VALUES ('$norma', '$descripcion', '$num', '$articulo', '$sumario', '$inciso')"; 						
							$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
							$afecR = $db->Affected_Rows(); 
						}//($sumario!="" AND $sTribunal!="" AND $sNorma!="" AND $articulo!="")
					}//(isset($articulo)
				}//(isset($numero){
			}//if(isset($sNorma)){
		}//(isset($sTribunal))
	}//(isset($sumario))
	echo $afecR;
}

if($funcion=="normativa"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM referencias ORDER BY descripcion";
	//echo $query; exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount();
	if($cantidad > 0){
		$opc="";
		while (!$result->EOF){
			$id = $result->fields['id_referencia'];	
			$norma = $result->fields['norma'];
			$descripcion = $result->fields['descripcion'];
			$numero = $result->fields['numero'];
			$articulo = $result->fields['numero'];
			$opcion = opciones($id,$norma,$descripcion,$numero);
			$opc.= $opcion;
			$result->MoveNext();			
		}//while
	}//($result->RecordCount()==0)
	$inicio = '<select name="sNorma" id="sNorma" onchange="cbiaNorma()" >';
	$cuerpo = "<option value='0'>Seleccionar...</option>".$opc;	
	$fin = '</select>';	
	echo utf8_encode($inicio.$cuerpo.$fin);
}

function opciones($id,$norma,$descripcion,$numero){
	$op = $norma."@@".$descripcion."@@".$numero;
	$inicio = '<option value="'.$op.'">';
	if($numero!="0"){
		$val = $descripcion." - Ley Nº ".$numero;
	}else{$val = $descripcion;}
	$cierre = '</option>';
	$opcion = $inicio.$val.$cierre;
	return $opcion;
}

?>