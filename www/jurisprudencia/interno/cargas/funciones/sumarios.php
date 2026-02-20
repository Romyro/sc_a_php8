<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');

$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = $valor;
	//echo $clave." = ".$valor."\n";
}
?>
<?php
//Grabar Sumario
if($funcion=="grabaSum"){
	$querySum = "INSERT INTO ".$tabla."_sumarios (materia, thesauro, voces, texto, fallo) ";
	$querySum.= "VALUES ('$materia', '$tesauro', '$voces', '$texto', '$fallo')";
	//echo $querySum."\n";
	$resultSum = $db->Execute($querySum) or die("Error in query: $querySum. " . $db->ErrorMsg());
	//*************
	if($resultSum){
		//consultar id del sumario grabado
		$queryMaximo = "SELECT * FROM ".$tabla."_sumarios WHERE sumario =(SELECT MAX(sumario) FROM ".$tabla."_sumarios)";
		$resultMaximo = $db->Execute($queryMaximo) or die("Error in query: $queryMaximo. " . $db->ErrorMsg()); 	
		$sumario = $resultMaximo->fields['sumario'];	
		//*********
		if($sumario > 0){
			//grabar en tabla relaciones
			$queryRel = "INSERT INTO ".$tabla."_relaciones(fallo, sumario) ";
			$queryRel.= "VALUES('$fallo', '$sumario')";
			$resultRel = $db->Execute($queryRel) or die("Error in query: $queryRel. " . $db->ErrorMsg());
			//echo $queryRel."\n";
			if($resultRel){
				//consultar en tabla fallos campo relacionados para acentar el nuevo sumario 
				$queryFa = "SELECT * FROM ".$tabla."_fallos WHERE id = $id";				
				$resultFa = $db->Execute($queryFa) or die("Error in query: $queryFa. " . $db->ErrorMsg());
				if($resultFa){
					$relacionados = $resultFa->fields['relacionados'];	
					$relacionados = trim($relacionados);
					//echo $relacionados."\n";
					if($relacionados!=""){$relacionados.= "-".$sumario;}
					else{$relacionados = $sumario;}
					//echo $relacionados."\n";					
					//actualizar tabla fallos, campo relacionados
					$queryFal = "UPDATE ".$tabla."_fallos SET relacionados = '".$relacionados."' ";
					$queryFal.= "WHERE fallo = $fallo";
					$resultFal = $db->Execute($queryFal) or die("Error in query: $queryFal. " . $db->ErrorMsg());
					//echo $queryFal."\n";
					if($resultFal){
						$mensaje = "Grabación Exitosa";
						echo "1@".$mensaje;		
					}else{//resultFal
						//NO SE GRABO TABLA FALLOS CON NUEVO SUMARIO campo relacionados
					}//resultFal					
				}else{//resultFa
					//NO SE CONSULTO FALLOS campo RELACIONADOS
					$mensaje = "ERROR al leer tabla Fallos para consultar campo relacionados.\n";
					$mensaje.= "ERROR no se actualizó tabla Fallos campo relacionados con el sumario grabado.\n";
					echo "0@".$mensaje;
				}//resultFa
			}else{//$resultRel
				//NO SE ACTUALIZO RELACIONALES
				$mensaje = "ERROR no se actualizó tabla Relaciones.\n";
				echo "0@".$mensaje;
			}//$resultRel
		}else{//$sumario >0
			//NO SE CONSULTO DATOS NUEVO SUMARIO
			$mensaje = "ERROR al leer nº se sumario nuevo.\n";
			$mensaje.= "ERROR solo se grabó tabla Sumarios.\n";			
			$mensaje.= "ERROR No se grabó la tabla relaciones.\n";
			$mensaje.= "ERROR No se actualizó la tabla fallos -campo relacionados-.\n";
			echo "0@".$mensaje;
		}//$sumario>0		
	}else{//$resultSum
		//NO SE GRABO EL SUMARIO
	}//$resultSum
	//**********
}//function
?>
<?php
if($_GET[funcion]=="buscaSumario"){
	$fallo = $_GET[fallo];
	$tabla = $_GET[tabla];
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$queryRel = "SELECT * FROM ".$tabla."_relaciones WHERE fallo LIKE '".$fallo."'";
	$resultRel = $db->Execute($queryRel) or die("Error in query: $queryRel. " . $db->ErrorMsg());
	$cant = $resultRel->RecordCount();
	
	if($cant > 0){
		//Características del Diseño Web
		$iLa='<label class="gris">'; //inicio de label
		$fLa='</label>';				 //fin de label
		
		while (!$resultRel->EOF){
			$sumario = $resultRel->fields['sumario'];
			$fallo = $resultRel->fields['fallo'];
			//Consultar tabla Sumarios
			$querySum = "SELECT * FROM ".$tabla."_sumarios WHERE sumario = $sumario";
			$resultSum = $db->Execute($querySum) or die("Error in query: $querySum. " . $db->ErrorMsg());
			
			if($resultSum){
				$materia = $resultSum->fields['materia'];
				$tesauro = $resultSum->fields['thesauro'];
				$voces = $resultSum->fields['voces'];
				$texto = $resultSum->fields['texto'];
				$fallo = $resultSum->fields['fallo'];
				
				/*
				$sum= $iLa."Sumario:&nbsp;".$fLa.$sumario."<br>";
				$mat= $iLa."Materia:&nbsp;".$fLa.$materia."<br>";
				$tes= $iLa."Voces:&nbsp;".$fLa.$tesauro;
				if($voces!=""){$tes.= "&nbsp;-&nbsp;".$fLa.$materia;}
				$tes.="<br>";
				$tex= $iLa."Texto:&nbsp;".$fLa.$texto."<br>";
				$fal= $iLa."Fallo:&nbsp;".$fLa.$fallo."<br>";			
				$registro .= "<hr>".$sum.$mat.$tes.$tex.$fal."<br>";		
				*/
				$registro.= armaSumario($sumario,$materia,$tesauro,$voces,$texto);
				
				//Buscar si el Sumario tiene Referencias Normativas						
				$queRef = "SELECT * FROM ".$tabla."_referencias WHERE sumario LIKE '".$sumario."'";
				$resRef = $db->Execute($queRef) or die("Error in query: $queRef. " . $db->ErrorMsg());
				$cantR = $resRef->RecordCount();					
				//$resRef = $db->Execute($queRef) or die("Error in query: $queRef. " . $db->ErrorMsg());
				//$cantR = $resRef->RecordCount();
				if($cantR > 0){	//Diseño Web
					$registroR="";
	
					while (!$resRef->EOF){
						$id = $resRef->fields['id'];
						$norma = $resRef->fields['norma'];
						$descripcion = $resRef->fields['descripcion'];
						$numero = $resRef->fields['numero'];
						$articulo = $resRef->fields['articulo'];
						$tipo = $resRef->fields['tipo'];
						$ano = $resRef->fields['ano'];
						$inciso = $resRef->fields['inciso'];
						$provincia = $resRef->fields['provincia'];
						$sumario = $resRef->fields['sumario'];
						
						if($norma!=""){$nor= $iLa."Norma:&nbsp;".$fLa.$norma."&nbsp;-&nbsp;";}
						if($descripcion!=""){$des= $iLa."Descripción:&nbsp;".$fLa.$descripcion."&nbsp;-&nbsp;";}
						if($numero!=""){$num= $iLa."Nº:&nbsp;".$fLa.$numero."&nbsp;-&nbsp;";}
						if($articulo!=""){$art= $iLa."Art.:&nbsp;".$fLa.$articulo."&nbsp;-&nbsp;";}
						if($tipo!=""){$tip= $iLa."Tipo:&nbsp;".$fLa.$tipo."&nbsp;-&nbsp;";}
						if($ano!=""){$ano= $iLa."Año:&nbsp;".$fLa.$ano."&nbsp;-&nbsp;";}
						if($inc!=""){$inc= $iLa."Inciso:&nbsp;".$fLa.$inciso."&nbsp;-&nbsp;";}
						if($provincia!=""){$pro= $iLa."Provincia:&nbsp;".$fLa.$provincia."&nbsp;-&nbsp;";}
						if($sumario!=""){$sum= $iLa."Sumario:&nbsp;".$fLa.$sumario;}
											
						$registroR .= $nor.$des.$num.$art.$tip.$ano.$inc.$pro.$sum."<br>";		
						$resRef->MoveNext();
					}//end while(!$resRef->EOF)
					
					$cantR="<br>Referencias: ".$cantR."<br>";
					$registroR=$cantR.$registroR;
					$registro.=$registroR;
					
				}else{//($cantR > 0)
					//no existen referencias normativas
					$registroR="";
				}//($cantR > 0)
								
				
			}else{//$resultSum
				$mensaje = "ERROR AL LEER REGISTRO DEL SUMARIO Nº ".$sumario."\n";
				$valor = 2;
			}//$resultSum
			
			$resultRel->MoveNext();
			
		}//while(!$resultRel->EOF)
		
		$cant="<br>Encontrados: ".$cant;
		echo $cant.$registro;
		
	}else{//$cant > 0
		$mensaje = "NO EXISTEN SUMARIOS ASOCIADOS AL FALLO";
		$valor = 0; // 0 No existen sumarios para el fallo; 1 si existen; 2 error al leer tabla sumarios		
	}//$cant > 0
	
	/*
	if($cant > 0){		
		//Características del Diseño Web
		$iLa='<label class="gris">'; //inicio de label
		$fLa='</label>';				 //fin de label
		
		while (!$result->EOF){
			$sumario = $result->fields['sumario'];
			$materia = $result->fields['materia'];
			$tesauro = $result->fields['thesauro'];
			$voces = $result->fields['voces'];
			$texto = $result->fields['texto'];
			$fallo = $result->fields['fallo'];
					
			$sum= $iLa."Sumario:&nbsp;".$fLa.$sumario."<br>";
			$mat= $iLa."Materia:&nbsp;".$fLa.$materia."<br>";
			$tes= $iLa."Voces:&nbsp;".$fLa.$tesauro;
			if($voces!=""){$tes.= "&nbsp;-&nbsp;".$fLa.$materia;}
			$tes.="<br>";
			$tex= $iLa."Texto:&nbsp;".$fLa.$texto."<br>";
			$fal= $iLa."Fallo:&nbsp;".$fLa.$fallo."<br>";			
			$registro .= "<hr>".$sum.$mat.$tes.$tex.$fal."<br>";		
			
			//Buscar si el Sumario tiene Referencias Normativas						
			$queRef = "SELECT * FROM ".$tabla."_referencias WHERE sumario LIKE '".$sumario."'";
			$resRef = $db->Execute($queRef) or die("Error in query: $queRef. " . $db->ErrorMsg());
			$cantR = $resRef->RecordCount();					
			$resRef = $db->Execute($queRef) or die("Error in query: $queRef. " . $db->ErrorMsg());
			$cantR = $resRef->RecordCount();
			if($cantR > 0){	//Diseño Web
				$registroR="";
				while (!$resRef->EOF){
					$id = $resRef->fields['id'];
					$norma = $resRef->fields['norma'];
					$descripcion = $resRef->fields['descripcion'];
					$numero = $resRef->fields['numero'];
					$articulo = $resRef->fields['articulo'];
					$tipo = $resRef->fields['tipo'];
					$ano = $resRef->fields['ano'];
					$inciso = $resRef->fields['inciso'];
					$provincia = $resRef->fields['provincia'];
					$sumario = $resRef->fields['sumario'];
					
					if($norma!=""){$nor= $iLa."Norma:&nbsp;".$fLa.$norma."&nbsp;-&nbsp;";}
					if($descripcion!=""){$des= $iLa."Descripción:&nbsp;".$fLa.$descripcion."&nbsp;-&nbsp;";}
					if($numero!=""){$num= $iLa."Nº:&nbsp;".$fLa.$numero."&nbsp;-&nbsp;";}
					if($articulo!=""){$art= $iLa."Art.:&nbsp;".$fLa.$articulo."&nbsp;-&nbsp;";}
					if($tipo!=""){$tip= $iLa."Tipo:&nbsp;".$fLa.$tipo."&nbsp;-&nbsp;";}
					if($ano!=""){$ano= $iLa."Año:&nbsp;".$fLa.$ano."&nbsp;-&nbsp;";}
					if($inc!=""){$inc= $iLa."Inciso:&nbsp;".$fLa.$inciso."&nbsp;-&nbsp;";}
					if($provincia!=""){$pro= $iLa."Provincia:&nbsp;".$fLa.$provincia."&nbsp;-&nbsp;";}
					if($sumario!=""){$sum= $iLa."Sumario:&nbsp;".$fLa.$sumario;}
										
					$registroR .= $nor.$des.$num.$art.$tip.$ano.$inc.$pro.$sum."<br>";		
					$resRef->MoveNext();
				}
				$cantR="<br>Referencias: ".$cantR."<br>";
				$registroR=$cantR.$registroR;
				$registro.=$registroR;
			}else{$registroR="";}
						
			$result->MoveNext();
		}
		//Fin de las referencias normativas
		
		$cant="<br>Encontrados: ".$cant;
		echo $cant.$registro;
	}else{echo "0";}	
	*/
}
?>
<?php
if($_GET[funcion]=="buscaIdem"){
	$idem = $_GET[idem];
	$tabla = $_GET[tabla];
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM ".$tabla."_sumario WHERE sumario LIKE '".$idem."'";
	$result = $db->Execute($query) or die("ERROR EN CONSULTA: $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount();
	
	if($cant == 1){
		$sumario = $result->fields['sumario'];
		$materia = $result->fields['materia'];
		$tesauro = $result->fields['thesauro'];
		$voces = $result->fields['voces'];
		$texto = $result->fields['texto'];
		$resultado = armaSumario($sumario,$materia,$tesauro,$voces,$texto);
		echo $resultado;
	}//if($cant > 0)
}//buscaIdem
?>
<?php
function armaSumario($sumario,$materia,$tesauro,$voces,$texto){
	$iLa='<label class="gris">'; //inicio de label
	$fLa='</label>';				 //fin de label

	$sum= $iLa."Sumario:&nbsp;".$fLa.$sumario."<br>";
	$mat= $iLa."Materia:&nbsp;".$fLa.$materia."<br>";
	$tes= $iLa."Voces:&nbsp;".$fLa.$tesauro;
	if($voces!=""){$tes.= "&nbsp;-&nbsp;".$fLa.$materia;}
	$tes.="<br>";
	$tex= $iLa."Texto:&nbsp;".$fLa.$texto."<br>";
	//$fal= $iLa."Fallo:&nbsp;".$fLa.$fallo."<br>";		
	$fal="";	
	$registro = "<hr>".$sum.$mat.$tes.$tex.$fal."<br>";						
	return $registro;	
}
?>