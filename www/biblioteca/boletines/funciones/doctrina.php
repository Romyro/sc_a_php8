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

	$aaddmm = $_GET[fecha]; //echo $aaddmm;
	//$enla=""; $mostrar=""; $mostrarE="";
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$query = "SELECT * FROM bol_doctrinas WHERE doc_fecha = '".$aaddmm."' ";			
	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	if($result->RecordCount()==0){$mostrar = "0";		
	}else{//$result->RecordCount()=0
		while (!$result->EOF){
			$id = $result->fields['id_doctrina']; //echo $id; //exit;
			$titulo = $result->fields['doc_titulo'];			
			$autor = $result->fields['doc_autor'];
			$fuente = $result->fields['doc_fuente'];		//echo $fuente; //exit;	
			$enlace = $result->fields['doc_enlace'];	//echo "enlace: ". $enlace; exit;
			if($enlace!=""){
				$link = "&nbsp;&nbsp;-<a href='$enlace' ";
				$link.= 'target="_blank" >Texto Completo</a><br><br>'; 
			}else{
				$link = "&nbsp;&nbsp;-<a href='javascript:abrirDoc(".$id.")'>Texto Completo</a><br><br>";				
			}
			$registro = verDoct($titulo,$autor,$fuente);
			$mostrar .= $registro.$link;			//echo $mostrar; exit;
			
			$result->MoveNext();
		}//end while (!$result->EOF)		
	}//$result->RecordCount()=0		
	$db->Close();
	echo bien($mostrar);
}

function verDoct($titulo,$autor,$fuente){
	$tit= $titulo."<br>";
	//$tit="<li style='position:relative; margin-left:14px;'><strong>".strtoupper($titulo)."</strong><br></li>";
	$aut=strtolower($autor);
	$aut="<span style='color:#666666; ' >&nbsp;&nbsp;-Por: ".ucwords($autor)."</span><br>";
	//$aut="<dd><span style='color:#666666; font-weight:bold;' >-Por: ".ucwords($autor)."</span><br>";
	$fue="<span style='color:#666666;'>&nbsp;&nbsp;-Fuente: ".$fuente."</span><br>";	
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