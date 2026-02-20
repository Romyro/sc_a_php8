<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');

$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
$sumario = "17446";
$tabla = "sc";
BuscaReferencia("17446", "sc");

function BuscaReferencia($sumario, $tabla){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$queRef = "SELECT * FROM ".$tabla."_referencias WHERE sumario LIKE '".$sumario."'";
	$resRef = $db->Execute($queRef) or die("Error in query: $queRef. " . $db->ErrorMsg());
	$cantR = $resRef->RecordCount();
	if($cantR > 0){		
		//Características del Diseño Web
		$iLa='<label class="etiqueta">'; //inicio de label
		$fLa='</label>';				 //fin de label
		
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
			if($sumario!=""){$sum= $iLa."Sumario:&nbsp;".$fLa.$sumario."<br>";}
			
			//Buscar si el Sumario tiene Referencias Normativas			
			
			$registroR .= "<br>".$nor.$des.$num.$art.$tip.$ano.$inc.$pro.$sum."<br>";		
			$resRef->MoveNext();
		}
		$cantR="<br>Referencias: ".$cantR;
		$registroR=$cantR.$registroR;
		echo $registroR;
	}else{echo 0;}	
}
?>