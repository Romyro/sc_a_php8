<?php
include("../../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
include("basicas.php"); 
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
if($_GET[funcion]=="verFal"){
	//$hoy = date("Ymd");
	$aammdd = $_GET[fecha]; $mostrar="";
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	
	//FALLOS DE MENDOZA
	$query = "SELECT * FROM bol_fallos WHERE fecha = '".$aammdd."' ";		
	$query.= "AND fuente LIKE 'M' ORDER BY id_fallo "; //echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$cantMza = $result->RecordCount();
	if($result->RecordCount()==0){
	}else{//$result->RecordCount()=0
		$mostrar = "";
		while (!$result->EOF){
			$id = $result->fields['id_fallo'];	
			$numero = $result->fields['numero'];
			$caratula = $result->fields['caratula'];		
			$origen = $result->fields['origen'];
			$voces = $result->fields['voces'];
			$voz = "<span class='voces'>".$voces."</span>";
			//$fuente = $result->fields['fuente'];
			$fuente = "";
			$link = "<li><a href='javascript:abrirFal(".$id.")'>Texto Completo</a></li>";			
			$registro = verFal($numero,$caratula,$origen,$fuente);
			$mostrar.= $voz."<ul>".$registro.$link."</ul>";			
			$result->MoveNext();
		}//end while (!$result->EOF)		
		$mendoza = "<h5>FALLOS DESTACADOS DE LA PROVINCIA DE MENDOZA<br><span class='mendoza'>";
		$mendoza.= "<a href='http://www.jus.mendoza.gov.ar/documental/jurisprudencia/consulta/index.php' title='SERVICIO DE INFORMACION JURIDICA' target='_blank'>Ir a la p&aacute;gina de Jurisprudencia</a></h5>".$mostrar."";
	}//$result->RecordCount()=0	
	
	//FALLOS DE EDITORIALES
	$mostrar = "";
	$query = "SELECT * FROM bol_fallos WHERE fecha = '".$aammdd."' ";		
	$query.= "AND fuente NOT LIKE 'M' ORDER BY id_fallo "; //echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$cantEdi = $result->RecordCount();
	if($result->RecordCount()==0){
	}else{//$result->RecordCount()=0
		while (!$result->EOF){
			$id = $result->fields['id_fallo'];	
			$numero = $result->fields['numero'];
			$caratula = $result->fields['caratula'];		
			$origen = $result->fields['origen'];
			$voces = $result->fields['voces'];
			$voz = "<span class='voces'>".$voces."</span>";
			$fuente = $result->fields['fuente'];
			$link ="<li><a href='javascript:abrirFal(".$id.")'>Texto Completo</a></li>";			
			$registro = verFal($numero,$caratula,$origen,$fuente);
			$mostrar.= $voz."<ul>".$registro.$link."</ul>";			
			//$mostrar .= ''.$registro.$link.'</ul><br>';			
			$result->MoveNext();
		}//end while (!$result->EOF)		
		$editoriales = "<h5>FALLOS PUBLICADOS POR EDITORIALES</h5>".$mostrar;
	}//$result->RecordCount()=0	
	
	
	$db->Close();
	$cant = $cantMza + $cantEdi;
	if($cant==0){echo $cant; }
	else{
		echo bien($mendoza.$editoriales);
	}
	//echo bien($mostrar);
}

function verFal($numero,$caratula,$origen,$fuente){	
	//$voc= '<ul style="position:relative; margin-left:1px;" >'.$voces."";
	$car= $caratula;
	if($numero!=""){
		$num= $numero;
		$car= $num." - ".$car;
	}	
	$car= '<li>'.$car.'</li>';
	$ori= $origen;
	$ori= '<li>'.$ori.'</li>';
	$fue= $fuente;
	if($fue!=""){
		$fue= '<li>'.$fue.'</li>';	
	}
	$reg= $car.$ori.$fue;
	return $reg;
}

if($_GET[funcion]=="buscaFal"){
	$id = $_GET[id];
	$query = "SELECT * FROM bol_fallos WHERE id_fallo = $id";		
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	
	if($result->RecordCount()==0){
		$datos = "";		
		$texto = "";
	}else{//$result->RecordCount()=0
		$id = $result->fields['id_fallo'];	
		$numero = $result->fields['numero'];
		$caratula = $result->fields['caratula'];		
		$origen = $result->fields['origen'];
		$voces = $result->fields['voces'];
		$fuente = $result->fields['fuente'];
		$texto = $result->fields['texto'];
		$datos = verFal($numero,$caratula,$origen,$voces,$fuente);		
	}//$result->RecordCount()=0		
	$db->Close();
	echo bien($datos."@".$texto);
}
?>
