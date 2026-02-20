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
	$aammdd = $_GET[fecha]; $mostrarM=""; $mostrarN=""; $mostrarE=""; 
	$enla=""; $link="";
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	
	//FALLOS DE MENDOZA
	$query = "SELECT * FROM bol_fallos WHERE fecha = '".$aammdd."' ";		
	$query.= "AND fuente LIKE 'M' ORDER BY id_fallo "; //echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$cantMza = $result->RecordCount();
	if($result->RecordCount()==0){$mendoza="";
	}else{//$result->RecordCount()=0
		while (!$result->EOF){
			$id = $result->fields['id_fallo'];	
			$numero = $result->fields['numero'];
			$caratula = $result->fields['caratula'];		
			$origen = $result->fields['origen'];
			$voces = $result->fields['voces'];
			//$fuente = $result->fields['fuente'];
			$fuente = "";
			$enlace = $result->fields['enlace'];
			$link ="<li type='circle' style='position:relative;margin-left:30px;'>";
			$link.="<a href='javascript:abrirFal(".$id.")'>Texto Completo</a>";			
			$registro = verFal($numero,$caratula,$origen,$voces,$fuente,$enla);
			$mostrarM.= ''.$registro.$link.'</ul><br>';			
			$result->MoveNext();
		}//end while (!$result->EOF)		
		$mendoza = '<b><u>FALLOS DESTACADOS DE LA PROVINCIA DE MENDOZA</b></u><br> <br><div style="text-align:right; padding:15px; display:block; ">';
		//$mendoza.= "<a href='http://www.jus.mendoza.gov.ar/documental/jurisprudencia/consulta/index.php' title='SERVICIO DE INFORMACION JURIDICA' target='_blank'>JURISPRUDENCIA</a></div>".$mostrar."<br><hr>";
		$mendoza.= "".$mostrar."<br><hr>";
	}//$result->RecordCount()=0		
	
	//FALLOS DE LA NACIÓN
	$enla=""; $link="";
	$query = "SELECT * FROM bol_fallos WHERE fecha = '".$aammdd."' ";		
	$query.= "AND fuente LIKE 'N' ORDER BY id_fallo "; //echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$cantNac = $result->RecordCount();
	if($result->RecordCount()==0){$nacion="";
	}else{//$result->RecordCount()=0
		while (!$result->EOF){
			$id = $result->fields['id_fallo'];	
			$numero = $result->fields['numero'];
			$caratula = $result->fields['caratula'];		
			$origen = $result->fields['origen'];
			$voces = $result->fields['voces'];
			//$fuente = $result->fields['fuente'];
			$fuente = "";
			$enlace = $result->fields['enlace'];
			if($enlace!=""){$enla = '<a href=\''.$enlace.'\' target="_blank" >Texto Completo</a>'; $link="";}
			else{
				$enla = "";
				$link = "<li type='circle' style='position:relative;margin-left:30px;'>";
				$link.="<a href='javascript:abrirFal(".$id.")'>Texto Completo</a>";			
			}
			$registro = verFal($numero,$caratula,$origen,$voces,$fuente,$enla);
			$mostrarN.= ''.$registro.$link.'</ul><br>';			
			$result->MoveNext();
		}//end while (!$result->EOF)		
		$nacion = '<b><u>FALLOS DESTACADOS DE LA CORTE SUPREMA DE JUSTICIA DE LA NACI&Oacute;N</b></u><br> <br><div style="text-align:right; padding:15px; display:block; ">';
		//$mendoza.= "<a href='http://www.jus.mendoza.gov.ar/documental/jurisprudencia/consulta/index.php' title='SERVICIO DE INFORMACION JURIDICA' target='_blank'>JURISPRUDENCIA</a></div>".$mostrar."<br><hr>";
	}//$result->RecordCount()=0	
	
	//FALLOS DE EDITORIALES
	$enla=""; $link="";	$mostrar = "";
	$query = "SELECT * FROM bol_fallos WHERE fecha = '".$aammdd."' ";		
	$query.= "AND fuente NOT LIKE 'M' ";
	$query.= "AND fuente NOT LIKE 'N' ORDER BY id_fallo "; //echo $query; exit;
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
			$fuente = $result->fields['fuente'];
			$enlace = $result->fields['enlace'];
			if($enlace!=""){$enla = '<a href=\''.$enlace.'\' target="_blank" >Texto Completo</a>'; $link="";} 
			else{
				$enla = "";
				$link ="<li type='circle' style='position:relative;margin-left:30px;'>";
				$link.="<a href='javascript:abrirFal(".$id.")'>Texto Completo</a>";			
			}
			$registro = verFal($numero,$caratula,$origen,$voces,$fuente,$enla);
			$mostrarE.= ''.$registro.$link.'</ul><br>';			
			$result->MoveNext();
		}//end while (!$result->EOF)		
		$editoriales = "<b><u>FALLOS PUBLICADOS POR EDITORIALES</u></b><br>".$mostrar;
	}//$result->RecordCount()=0	
	
	
	$db->Close();
	$cant = $cantMza + $cantNac + $cantEdi;
	if($cant==0){echo $cant; }
	else{
		echo bien($mendoza.$mostrarM.$nacion.$mostrarN.$editoriales.$mostrarE);
	}
	//echo bien($mostrar);
}

function verFal($numero,$caratula,$origen,$voces,$fuente,$enla){	
	$voc= '<ul style="position:relative; margin-left:1px;" >'.$voces."";
	$car= $caratula;
	if($numero!=""){
		$num= $numero;
		$car= $num." - ".$car;
	}	
	$car= '<li type="circle" style="position:relative; margin-left:30px; "><span style="color:#666666; " >'.$car.'</span>';
	$ori= $origen;
	$ori= '<li type="circle" style="position:relative; margin-left:30px; "><span style="color:#666666; " >'.$ori.'</span>';
	$fue= $fuente;
	if($fue!=""){
		$fue= '<li type="circle" style="position:relative; margin-left:30px; "><span style="color:#666666; " >'.$fue.'</span>';	
	}
	if($enla!=""){
		$enla="<li type='circle' style='position:relative;margin-left:30px;'>".$enla."</li>";
	}
	$reg= $voc.$car.$ori.$fue.$enla;
	return $reg;
}

if($_GET[funcion]=="buscaFal"){
	$id = $_GET[id]; $enla="";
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
		$enlace = $result->fields['enlace'];
		if($enlace!=""){$enla = '<br><a href="'.$enlace.'">Texto Completo</a>'; }
		$texto = $result->fields['texto'];
		$datos = verFal($numero,$caratula,$origen,$voces,$fuente,$enla);		
	}//$result->RecordCount()=0		
	$db->Close();
	echo bien($datos."@".$texto);
}
?>
