<?php
include("../../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
include("basicas.php"); 
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
if($_GET[funcion]=="verDoc"){
	$aaddmm = $_GET[fecha];
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$query = "SELECT * FROM bol_doctrinas WHERE doc_fecha = '".$aaddmm."'";		
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	if($result->RecordCount()==0){$mostrar = "0";		
	}else{//$result->RecordCount()=0
	$mostrar = "";
		while (!$result->EOF){
			$id = $result->fields['id_doctrina'];
			$titulo = $result->fields['doc_titulo'];						
			$tit = "<span class='titulo'>".$titulo."</span>";
			$autor = $result->fields['doc_autor']; $autor=strtolower($autor);
			$aut = "<li>Por: ".ucwords($autor)."</li>";
			$fuente = $result->fields['doc_fuente'];			
			$fue ="<li>Fuente: ".$fuente."</li>";	
			$link = "<li><a href='javascript:abrirDoc(".$id.")'>Texto Completo</a></li>";
			//$registro = verDoc($titulo,$autor,$fuente);
			$mostrar .= $tit."<ul>".$aut.$fue.$link."</ul>";			
			$result->MoveNext();
		}//end while (!$result->EOF)		
	}//$result->RecordCount()=0	
	$db->Close();
	echo bien($mostrar);
}

function verDoc($titulo,$autor,$fuente){
	//$tit= $titulo."<br>";		
	$tit = '<span class="titulo">'.$titulo.'</span>';
	//$tit="<li style='position:relative; margin-left:14px;'><strong>".strtoupper($titulo)."</strong><br></li>";
	$aut=strtolower($autor);
	$aut="<li>Por: ".ucwords($autor)."</li>";
	//$aut="<dd><span style='color:#666666; font-weight:bold;' >-Por: ".ucwords($autor)."</span><br>";
	$fue="<li>Fuente: ".$fuente."</li>";	
	//$fue="<dd><span style='color:#999999;' >-Fuente: ".$fuente."</span><br>";	
	$reg=$tit.$aut.$fue."";
	//$reg="<dl>".$tit.$aut.$fue;
	return $reg;
}

if($_GET[funcion]=="buscaDoc"){
	//echo "entro"; exit;
	$id = $_GET[id];
	$query = "SELECT * FROM bol_doctrinas WHERE id_doctrina = $id";		
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	
	if($result->RecordCount()==0){
		$datos = "";		
		$texto = "";
	}else{//$result->RecordCount()=0
		$id = $result->fields['id_doctrina'];
		$titulo = $result->fields['doc_titulo'];			
		$autor = $result->fields['doc_autor'];
		$fuente = $result->fields['doc_fuente'];	
		$texto = $result->fields['doc_texto'];	
		$datos = verDoc($titulo,$autor,$fuente);		
	}//$result->RecordCount()=0		
	$db->Close();
	echo bien($datos."@".$texto);
}
?>