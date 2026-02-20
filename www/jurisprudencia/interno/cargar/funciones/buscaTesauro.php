<?php session_start(); ?>
<?php 
include("../../adodb/adodb.inc.php"); 
include("../../../../Connections/conex.php");
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
if($_GET[funcion]=="buscaTesauro"){
	$cadena = $_GET[letra];
	//echo $cadena;
	$query = "SELECT DISTINCT SecTermino FROM thesauro WHERE SecTermino LIKE '".$cadena."%' ORDER BY SecTermino ASC";
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg()); 
	if($result->RecordCount()!=0){		
		// Iterar a través de resultset
		$ii=1;
		while (!$result->EOF){  
			$term = $result->fields['SecTermino'];			
			$te = '"'.$term.'"'.",".'"'.$ii.'"';
			
			$term = "<a href='#' onclick='selTesauro(".$te.")'>".$term."</a><br>";
			$termino .= $term;
			$ii = $ii+1;
			//echo $termino."<br>";		
			$result->MoveNext();
		}//end while(!$result->EOF)			
	}//else{echo "no<br>";}
	$cantidad = "cantidad: ".$result->RecordCount();
	$db->Close();	
	echo $cantidad."<br><br>".$termino."<br>";	
}

?>
