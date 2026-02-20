<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
include("basicas.php"); 
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php

foreach($_POST AS $clave => $valor) {
	//${$clave} = $valor;
	${$clave} = utf8_decode(trim($valor));
	//echo $clave." = ".$valor."\n";
} //exit;
?>
<?php

function armaSumario($sumario,$materia,$thesauro,$voces,$texto){
	if($materia==""){$materia="-";}
	$vo = trim($thesauro);
	if($voces!=""){$vo.= "-".trim($voces);}
	$texto = trim($texto);
	
	$resulta = '<div id="linkS">'.strtoupper($materia).'</div><br>';
	$resulta.= '<span class="voces">'.strtoupper($vo).'</span><br>';
	$resulta.= '<span class="eti"  style="font-size:60%;" >Sumario: '.$sumario.'<br></span><br>';
	$resulta.= '<span class="textoS">'.$texto.'</span><br>';
	
	return $resulta;
}

function linkS($sumario,$fallo,$ta){
	$s="'".$sumario."'";
	$f="'".$fallo."'";
	$t="'".$ta."'";
	
	$linkM = '<a href="javascript:modificaSum('.$s.')">Modificar Sumario</a>';
	$linkB = '<a href="javascript:eliminaSum('.$s.','.$f.','.$t.')">Eliminar Sumario</a>';
	$linkS = "<div align='left' style='padding-right:2%; font-size:70%; '>".$linkM."     -     ".$linkB."</div>";
	return $linkS;
}

function armaNormas($descripcion,$numero,$articulo){
	$n = $descripcion;
	if($numero!= "" AND $numero!="0"){$n.= " ".$numero." - ";}
	if($articulo!="" AND $articulo!="0"){$n.= " Art.: ".$articulo;}
	$resulta = '<span class="normas">'.$n.'</span><br>';
	return $resulta;
}

if($funcion=="buscaS"){
	//fallo sTribunal, sumario, accionS, link
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	
	if(!isset($accionS)){$accionS="";}
	if(isset($sTribunal)){
		$tri = explode("@@", $sTribunal);
		$instancia = $tri[0];
		$alta = date('YmdHis'); 
		if($instancia=="SC1"){$sala = "1";
		}else{
			if($instancia=="SC2"){$sala = "2";
			}else{$sala = "0";}
		}	
		$circunscripcion = $tri[1];	
		$ta= $tri[2];
	}else{exit;}
	
	if(isset($fallo)){
		$sqlFallo = "AND ".$ta."_relaciones.fallo LIKE '".$fallo."' ";
	}else{$sqlFallo="";}
	
	if(isset($sumario)){
		$sqlSumario = "AND ".$ta."_sumarios.sumario LIKE '".$sumario."' ";
	}else{$sqlSumario="";}
	
	if($accionS!="enlazarS"){
		$query = "SELECT * FROM ".$ta."_sumarios, ".$ta."_relaciones ";
		$query.= "WHERE ".$ta."_sumarios.sumario = ".$ta."_relaciones.sumario ";
		$query.= $sqlFallo;
	}else{
		$query = "SELECT * FROM ".$ta."_sumarios ";
		$query.= "WHERE ".$ta."_sumarios.sumario > 0 ";
	}
	//if($accionS!="enlazarS"){$query.= $sqlFallo;}
	$query.= $sqlSumario; //echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$cantS = $result->RecordCount(); //echo $cantS; exit;
	$sonSumarios = "";
	$li = "";
	$todas= "";
	
	if($cantS > 0){
		while (!$result->EOF){
			$sumario = $result->fields['sumario'];
			$mat = $result->fields['materia'];
			$tes = $result->fields['thesauro'];
			$voz = $result->fields['voces'];
			$tex = $result->fields['texto'];
			$fallo = $result->fields['fallo']; 			
			
			if($accionS=="modificarS"){				
				$sonSumarios.=$mat."@@".$tes."-".$voz."@@".$tex;
			}else{
				$elSum = armaSumario($sumario,$mat,$tes,$voz,$tex); //echo $elSum; exit;
				if($accionS=="cargarS"){
					//BUSCAR Referencias Normativas
					$qRef = "SELECT * FROM ".$ta."_referencias ";
					$qRef.= "WHERE sumario LIKE '".$sumario."' ";
					$qRef.= "ORDER BY descripcion, articulo";
					$rRef = $db->Execute($qRef) or die("ERROR en: $qRef." . $db->ErrorMsg());
					$cantRef = $rRef->RecordCount();
					$todas = "";
					if($cantRef > 0){			
						while (!$rRef->EOF){
							$id_norma = $rRef->fields['id'];
							$norma = $rRef->fields['norma'];
							$descripcion = $rRef->fields['descripcion'];
							$numero = $rRef->fields['numero'];
							$articulo = $rRef->fields['articulo'];
							$lasNormas = armaNormas($descripcion,$numero,$articulo);			
							$todas.= $lasNormas;			
							$rRef->MoveNext();
						}//while (!$rRef->EOF)				
						$todas = "<br><b>Referencias Normativas</b><br>".$todas."<br>";
						//FIN BUSCAR Referencias Normativas					
					}
				}//($accionS=="cargarS")
				
				if($link=="s"){$li = linkS($sumario,$fallo,$ta);}
				else{$li=="";}
				$sonSumarios.=$elSum.$todas.$li;
			}			
			$result->MoveNext();
		}//while		
	}else{//($cantS > 0)
		$cantS = "";
		$elSum = "";
	}//($cantS > 0)	
	
	echo utf8_encode($cantS."@@".$sonSumarios);
}

if($funcion=="actualizaS"){
	//sTribunal, fallo, materia, tesauro, voces, texto, accion
	$tri = explode("@@", $sTribunal);
	$instancia = $tri[0];	
	$circunscripcion = $tri[1];	
	$ta= $tri[2];
	$alta = date('YmdHis'); 
	$te = $tesauro;
	$tes = explode("-", $te);
	$long = count($tes);
	$vo= "";
	if($long>0){
		$tesauro = $tes[0];
		$tesauro = trim($tesauro);
		for($i=1;$i<$long;$i++){
			//echo $i;
			$v = $tes[$i];
			$v = trim($v);
			if($vo==""){$vo=$v;}
			else{$vo.="-".$v;}			
		}
	}
	if($voces!=""){
		$vo2 = $voces;
		$vo2=normaliza($voces);
		$voz2=explode("-",$vo2);
		$long2=count($voz2);
		$voces2="";
		if($long2>0){
			for($j=0;$j<$long2;$j++){
				$v2= $voz2[0];
				$v2= trim($v2);
				if($vo==""){$vo=$v2;}
				else{$vo.="-".$v2;}	
			}
		}
	}
	$texto = normalTexto($texto);
	$voces = $vo;
	//echo $voces; exit;
	if($accion=="grabar"){
		$query = "INSERT INTO ".$ta."_sumarios (materia, thesauro, voces, texto, fallo) ";
		$query.= "VALUES ('$materia', '$tesauro', '$voces', '$texto', '$fallo')"; 
	}else{//($accion=="grabar")
		if($accion=="modificar"){
			$query = "UPDATE ".$ta."_sumarios SET materia = '$materia', ";
			$query.= "thesauro = '$tesauro', ";
			$query.= "voces = '$voces', ";
			$query.= "texto = '$texto' ";
			$query.= "WHERE sumario = '$sumario'";
		}//($accion=="modificar")
	}//($accion=="grabar")
	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afecS = $db->Affected_Rows(); //(total de filas afectadas)
	
	if($afecS==1){
		if($accion=="grabar"){		
			//CONSULTAR ULTIMO SUMARIO GRABADO
			$query = "SELECT sumario FROM ".$ta."_sumarios ";
			$query.= "WHERE sumario = (SELECT MAX(sumario) FROM ".$ta."_sumarios)"; //echo  $query; exit;
			$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
			$sumario = $result->fields['sumario'];	//echo $fallo; exit;
			//FIN CONSULTAR ULTIMO SUMARIO GRABADO
			
			if($sumario!=""){
				//RELACIONAR EN TABLA RELACIONES
				$query = "INSERT INTO ".$ta."_relaciones (fallo, sumario) ";
				$query.= "VALUES ('$fallo', '$sumario')";
				$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
				$relaciona = $db->Affected_Rows(); 
				//FIN RELACIONAR EN TABLA RELACIONES
				
				//AGREGAR SUMARIO AL CAMPO RELACIONADOS TABLA FALLO
				$sql = "SELECT relacionados FROM ".$ta."_fallos ";
				$sql.= "WHERE fallo LIKE '".$fallo."'";
				$res = $db->Execute($sql) or die("Error: $query. ". $db->ErrorMsg());
				if($res->RecordCount()==1){
					$relacionados = $res->fields['relacionados'];
					if($relacionados==""){$relacionados = $sumario;}
					else{$relacionados.="-".$sumario;}
					//AGREGAR NUEVO SUMARIO EN CAMPO RELACIONADOS DE TABLA FALLOS
					$sql = "UPDATE ".$ta."_fallos SET relacionados = '$relacionados' ";
					$sql.= "WHERE ".$ta."_fallos.fallo LIKE '".$fallo."'"; 
					$res = $db->Execute($sql) or die("Error: $query. ". $db->ErrorMsg());
					$modFallos = $db->Affected_Rows(); 
					//FIN AGREGAR NUEVO SUMARIO EN CAMPO RELACIONADOS DE TABLA FALLOS
				}else{$modFallos=="";}
			}
			
		}else{//($accion=="grabar")			
			if($accion=="modificar"){
				$relaciona = "";
				$modFallos = "";
			}//($accion=="modificar")
		}//($accion=="grabar")
	}else{//($afecS==1)
	}//($afecS==1)	
	
	echo utf8_encode($accion."@@".$afecS."@@".$sumario."@@".$relaciona."@@".$modFallos);
}

if($funcion=="relacionFS"){
	
	if(isset($sTribunal)){
		$tri = explode("@@", $sTribunal);
		$instancia = $tri[0];		
		$circunscripcion = $tri[1];	
		$ta= $tri[2]; 
	}else{echo "ERROR??"; exit;}
	
	if(isset($fallo)){
		$sqlFallo = "AND ".$ta."_fallos.fallo LIKE '".$fallo."' ";
	}else{$sqlFallo = "";}
	
	if(isset($sumario)){
		$sqlSumario = "AND ".$ta."_sumarios.sumario LIKE '".$sumario."' ";
	}else{$sqlSumario = "";} //echo $sqlSumario ; exit;
	
	//VERIFICAR QUE EL SUMARIO NO ESTE YA ENLAZADO
	$query = "SELECT * FROM ".$ta."_fallos, ".$ta."_relaciones, ".$ta."_sumarios ";
	$query.= "WHERE ".$ta."_fallos.fallo = ".$ta."_relaciones.fallo ";
	$query.= "AND ".$ta."_relaciones.sumario = ".$ta."_sumarios.sumario ";
	$query.= $sqlFallo;
	$query.= $sqlSumario; //echo $query; exit;
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cantFS = $result->RecordCount();
	if($cantFS == 0){//no relacionado
		//RELACIONAR EN TABLA RELACIONES
		$query = "INSERT INTO ".$ta."_relaciones (fallo, sumario) ";
		$query.= "VALUES ('$fallo', '$sumario')";
		$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
		$relaciona = $db->Affected_Rows(); 
		//FIN RELACIONAR EN TABLA RELACIONES
		if($relaciona==1){
			//Consultar campo relaccionado de tabla fallos
			$sql = "SELECT relacionados FROM ".$ta."_fallos ";
			$sql.= "WHERE fallo LIKE '".$fallo."'";
			$res = $db->Execute($sql) or die("Error: $query. ". $db->ErrorMsg());
			if($res->RecordCount()==1){
				$relacionados = $res->fields['relacionados'];
				if($relacionados==""){$relacionados = $sumario;}
				else{$relacionados.="-".$sumario;}
				//AGREGAR NUEVO SUMARIO EN CAMPO RELACIONADOS DE TABLA FALLOS
				$sql = "UPDATE ".$ta."_fallos SET relacionados = '$relacionados' ";
				$sql.= "WHERE ".$ta."_fallos.fallo LIKE '".$fallo."'"; 
				$res = $db->Execute($sql) or die("Error: $query. ". $db->ErrorMsg());
				$modFallos = $db->Affected_Rows(); 
				//FIN AGREGAR NUEVO SUMARIO EN CAMPO RELACIONADOS DE TABLA FALLOS
			}else{//($res->RecordCount()==1)
				$modFallos==0; //echo "ERROR GRAVE"; exit;
			}
		}//($relaciona== 1)
	}else{//($cantFS == 0)
		if($cantFS==1){//($cantFS==1)
			$relaciona=0;
			$modFallos=0;
		}//($cantFS==1)
	}//($cantFS == 0)
	//FIN VERIFICAR QUE EL SUMARIO NO ESTE YA ENLAZADO		
	echo utf8_encode($cantFS."@@".$relaciona."@@".$modFallos);
}

if($funcion=="eliminaSum"){
	//sumario, fallo, ta
	$query = "DELETE FROM ".$ta."_relaciones WHERE sumario = '".$sumario."' AND ";
	$query.= "fallo = '".$fallo."'"; //echo $query; exit;	
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$afecRel = $db->Affected_Rows(); //(filas afectadas) 	
	$cantRel = 0;
	$afecSum = 0;
	$afecRef = 0;
	$cantFal = 0;
	$afecFal = 0;
	if($afecRel==1){
		//Consulta en relaciones si hay más de un fallo con el mismo sumario
		$query = "SELECT id_relaciones FROM ".$ta."_relaciones WHERE ";
		$query.= "sumario LIKE '".$sumario."'";
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$cantRel = $result->RecordCount();
		
		if($cantRel == 0){//Si no está relacionado a ningún otro fallo: borrar de tabla sumarios
			$que = "DELETE FROM ".$ta."_sumarios WHERE sumario = '".$sumario."'";	
			$res = $db->Execute($que) or die("ERROR en: $que." . $db->ErrorMsg());
			$afecSum = $db->Affected_Rows(); //(filas afectadas) 
			
			if($afecSum==1){
				//BORRAR referencias normativas correspondientes
				$que = "DELETE FROM ".$ta."_referencias WHERE sumario = '".$sumario."'";
				$res = $db->Execute($que) or die("ERROR en: $que." . $db->ErrorMsg());
				$afecRef = $db->Affected_Rows(); 				
			}//($afecSum==1)			
		}//($cantRel == 0)
		
		//BORRAR el sumario del campo relacionados, tabla fallos		
		//Buscar campo relacionados de fallos
		$query = "SELECT relacionados FROM ".$ta."_fallos WHERE fallo LIKE '".$fallo."'";
		$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
		$cantFal = $result->RecordCount();
		if($cantFal > 0){
			$relacionados=$result->fields['relacionados'];			
			if($relacionados!=""){//echo $relacionados."\n"; //exit;//$rel = explode("-",$rel);
				//echo $relacionados; exit;
				$rel=ereg_replace($sumario, "", $relacionados);	
				$rel=ereg_replace("^\-|\-$", "", $rel);
				$rel=ereg_replace( "\-+", "-", $rel );	
				//$rel=ereg_replace( "^(-)|(-)$", "", $rel );
				//$rel = ereg_replace( $sumario, "", $relacionados );			
				//$rel = ereg_replace( "--", "-", $relacionados );			
				//GRABAR el nuevo relacionados en _fallos
				$query = "UPDATE ".$ta."_fallos SET relacionados = '$rel' WHERE fallo LIKE '".$fallo."'";
				$resultBF = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
				$afecFal = $db->Affected_Rows(); 
			}//($relacionados!="")
		}//($cantFal > 0)
	}//($$afecRel==1)
	
	echo utf8_encode($afecRel."@@".$cantRel."@@".$afecSum."@@".$afecRef."@@".$cantFal."@@".$afecFal);
}
	
if($funcion=="borraS"){
	//fallo sTribunal, relacionados
	if(isset($sTribunal)){
		$tri = explode("@@", $sTribunal);
		$instancia = $tri[0];
		$circunscripcion = $tri[1];	
		$ta= $tri[2];
	}else{exit;}
	$cantS=0;
	
	if($relacionados!=""){
		$rela = explode("-",$relacionados);
		$cRela = count($rela);
		for($i=0; $i<$cRela; ++$i){
			//CONSULTAR SI LOS SUMARIOS ESTAN RELACIONADOS A OTROS FALLOS
			$query = "SELECT * FROM ".$ta."_relaciones, ".$ta."_sumarios ";
			$query.= "WHERE ".$ta."_relaciones.sumario = ".$ta."_sumarios.sumario ";
			$query.= "AND ".$ta."_sumarios.sumario LIKE '".$rela[$i]."' "; //echo $query; exit;
			$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
			$cantRel = $result->RecordCount();
			
			if($cantRel==0){
				//BORRAR SUMARIO DE TABLA SUMARIOS
				$que = "DELETE FROM ".$ta."_sumarios ";
				$que.= "WHERE sumario = '".$rela[$i]."'";	
				$res = $db->Execute($que) or die("ERROR en: $que." . $db->ErrorMsg());
				$afecSum = $db->Affected_Rows(); //(filas afectadas) 
				
				if($afecSum==1){
					//BORRAR referencias normativas correspondientes
					$que = "DELETE FROM ".$ta."_referencias WHERE sumario = '".$rela[$i]."'";
					$res = $db->Execute($que) or die("ERROR en: $que." . $db->ErrorMsg());
					$afecRef = $db->Affected_Rows();
					$cantS=$cantS+1;			
				}//($afecSum==1)			
				//FIN BORRAR SUMARIO DE TABLA SUMARIOS
			}
			//FIN CONSULTAR SI LOS SUMARIOS ESTAN RELACIONADOS A OTROS FALLOS
		}//for
		
	}else{exit;}
	echo $cantS;
	
}
?>
