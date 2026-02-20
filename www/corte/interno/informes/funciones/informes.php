<?php
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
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
if($funcion=="listaFal"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM cor_fallos ORDER BY ".$campo." ".$metodo; //echo $query; //exit;
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount();
	if($result->RecordCount()>0){
		while(!$result->EOF){
			$id = $result->fields['id'];
			$fecha = $result->fields['fecha'];
			$numero = $result->fields['expediente'];
			$caratula = $result->fields['actor'];			
			$sala = $result->fields['sala'];			
			$fila = armaFila($id,$fecha,$numero,$caratula,$sala);
			$filas.= $fila;
			$result->MoveNext();
		}//end while		
	}else{//($result->RecordCount()>0)
		$id = "";
		$fecha = "";
		$numero = "";
		$caratula = "";
		$sala = "";
	}//($result->RecordCount()>0)
	
	$tabla = armaTabla($filas,$cantidad);
	echo $tabla;
	
	//listaFal($campo,$metodo);
}

if($funcion=="filtraFal"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	
	if($campo=="fecha"){
		$fe = explode("/",$filtro);
		$fecha = $fe[2].$fe[1].$fe[0];
		$query = "SELECT * FROM cor_fallos WHERE ".$campo." = '".$fecha."'";
	}else{
		$query = "SELECT * FROM cor_fallos WHERE ".$campo." LIKE '%".$filtro."%'";
	}//echo $query;//exit;	
	
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount();
	if($result->RecordCount()>0){
		while(!$result->EOF){
			$id = $result->fields['id'];
			$fecha = $result->fields['fecha'];
			$numero = $result->fields['expediente'];
			$caratula = $result->fields['actor'];			
			$sala = $result->fields['sala'];			
			$fila = armaFila($id,$fecha,$numero,$caratula,$sala);
			$filas.= $fila;
			$result->MoveNext();
		}//end while		
	}else{//($result->RecordCount()>0)
		$id = "";
		$fecha = "";
		$numero = "";
		$caratula = "";
		$sala = "";
	}//($result->RecordCount()>0)
	
	$tabla = armaTabla($filas,$cantidad);
	echo $tabla;	
}

function armaFila($id,$fecha,$numero,$caratula,$sala){
	//$link = "<a href='javascript:verFal('".$id."')'>Ver</a>";	
	$link = '<a href="javascript:verFal('.$id.')">Ver</a>';
	if($sala=="0"){$sala="-";}	
	$fecha = date('d/m/Y', strtotime($fecha));	
	
	$fi = '<tr id="'.$i.'">';
	$fi.= '<td width="50px" align="center" >'.$sala.'</td>';
	$fi.= '<td width="" align="center" >'.$fecha.'</td>';
	$fi.= '<td width="60px" align="center" >'.$numero.'</td>';
	$fi.= '<td width="" style="padding:0.5%; ">'.$caratula.'</td>';
	$fi.= '<td width="" align="center" >'.$link.'</td>';
	$fi.= '</tr>';
	
	return $fi;
}

function armaTabla($filas,$cantidad){
	$cantidad = "<strong>&nbsp;Fallos: ".$cantidad."</strong><br>";
	$inicio = '<table id="miTabla" border="1" cellspacing="0" cellpadding="0">';
	$inicio.= '<thead>';
	
	$inicio.= '<th width="">';
	$inicio.= '<a href="javascript:listaFal(\'sala\',\'ASC\')" class="linkImg">';
	$inicio.= '<img src="images/icon-table-sort-asc.png" /></a>Sala';
	$inicio.= '<a href="javascript:listaFal(\'sala\',\'DESC\')" class="linkImg">';
	$inicio.= '<img src="images/icon-table-sort-desc.png" /></a>';
	$inicio.= '</th>';
	
	$inicio.= '<th width="">';
	$inicio.= '<a href="javascript:listaFal(\'fecha\',\'ASC\')" class="linkImg">';
	$inicio.= '<img src="images/icon-table-sort-asc.png" /></a>Fecha';
	$inicio.= '<a href="javascript:listaFal(\'fecha\',\'DESC\')" class="linkImg">';
	$inicio.= '<img src="images/icon-table-sort-desc.png" /></a>';
	$inicio.= '</th>';
	
	$inicio.= '<th width="">';
	$inicio.= '<a href="javascript:listaFal(\'expediente\',\'ASC\')" class="linkImg">';
	$inicio.= '<img src="images/icon-table-sort-asc.png" /></a>Núm.';
	$inicio.= '<a href="javascript:listaFal(\'expediente\',\'DESC\')" class="linkImg">';
	$inicio.= '<img src="images/icon-table-sort-desc.png" /></a>';
	$inicio.= '</th>';
	
	$inicio.= '<th width="">';
	$inicio.= '<a href="javascript:listaFal(\'actor\',\'ASC\')" class="linkImg">';
	$inicio.= '<img src="images/icon-table-sort-asc.png" /></a>Caratula';
	$inicio.= '<a href="javascript:listaFal(\'actor\',\'DESC\')" class="linkImg">';
	$inicio.= '<img src="images/icon-table-sort-desc.png" /></a>';
	$inicio.= '</th>';
	
	$inicio.= '<th width="">&nbsp;</th>';
	$inicio.= '</thead>';
	$inicio.= '<tbody>';
			
	$fin = '</tbody>';	
	$fin.= '</table><br>';
	$tabla = $cantidad.$inicio.$filas.$fin;
	
	return $tabla;
}
/*SUMARIOS*/
if($funcion=="listaSum"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM cor_fallos, cor_sumarios WHERE cor_fallos.id = cor_sumarios.fallo ";
	$query.= "ORDER BY ".$campo." ".$metodo;
	//echo $query;exit;	
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount();
	if($result->RecordCount()>0){
		while(!$result->EOF){
			$id = $result->fields['id'];
			$fecha = $result->fields['fecha'];
			$numero = $result->fields['expediente'];
			$caratula = $result->fields['actor'];	
			$sumario = $result->fields['sumario'];			
			$materia = $result->fields['materia'];		
			$voces = $result->fields['voces'];			
			$fila = armaFilaS($id,$fecha,$numero,$caratula,$sumario,$materia,$voces);
			$filas.= $fila;
			$result->MoveNext();
		}//end while		
	}else{//($result->RecordCount()>0)
		$link="";
		$fecha="";
		$expte="";
		$materia="";
		$voces="";
	}//($result->RecordCount()>0)
	$tabla = armaTablaS($filas,$cantidad);
	echo $tabla;
}

if($funcion=="filtraSum"){
	if($campo=="fecha"){
		$fe = explode("/",$filtro);
		$fecha = $fe[2].$fe[1].$fe[0];
		$query = "SELECT * FROM cor_fallos, cor_sumarios WHERE cor_fallos.id = cor_sumarios.fallo ";
		$query.= "AND ".$campo." = '".$fecha."'";
	}else{
		$query = "SELECT * FROM cor_fallos, cor_sumarios WHERE cor_fallos.id = cor_sumarios.fallo ";
		$query.= "AND ".$campo." LIKE '%".$filtro."%'";
	}//echo $query;exit;	
	$result = $db->Execute($query) or die("Error in query: $query. " . $db->ErrorMsg());
	$cantidad = $result->RecordCount();
	if($result->RecordCount()>0){
		while(!$result->EOF){
			$id = $result->fields['id'];
			$fecha = $result->fields['fecha'];
			$numero = $result->fields['expediente'];
			$caratula = $result->fields['actor'];	
			$sumario = $result->fields['sumario'];			
			$materia = $result->fields['materia'];		
			$voces = $result->fields['voces'];			
			$fila = armaFilaS($id,$fecha,$numero,$caratula,$sumario,$materia,$voces);
			$filas.= $fila;
			$result->MoveNext();
		}//end while		
	}else{//($result->RecordCount()>0)
		$link="";
		$fecha="";
		$expte="";
		$materia="";
		$voces="";
	}//($result->RecordCount()>0)
	$tabla = armaTablaS($filas,$cantidad);
	echo $tabla;
}

function armaFilaS($id,$fecha,$numero,$caratula,$sumario,$materia,$voz){
	$link = '<a href="javascript:verSum('.$sumario.')">Ver</a>';	
	$fecha = date('d/m/Y', strtotime($fecha));	
	$pos = strpos($caratula," ");
	$caratula = substr($caratula, 0, $pos);	
	$expte = $numero."&nbsp;".$caratula;
	//$expte = $expte."... "; 
	//echo $pos; exit;
	
	$voz = trim($voz);
	$voces = str_replace("-", " - ", $voz);
	$voces = str_replace("  "," ",$voces);	
	
	$fi = '<tr id="'.$i.'">';	
	$fi.= '<td width="" align="center" >'.$fecha.'</td>';
	$fi.= '<td width=""  >'.$expte.'</td>';
	$fi.= '<td width="" >'.$materia.'</td>';
	$fi.= '<td width="">'.$voces.'</td>';
	$fi.= '<td width="" align="center" >'.$link.'</td>';
	$fi.= '</tr>';	
	return $fi;
}

function armaTablaS($filas,$cantidad){
	$cantidad = "<strong>&nbsp;Sumarios: ".$cantidad."</strong><br>";
	$inicio = '<table id="miTabla" border="1" cellspacing="0" cellpadding="0" >';
	$inicio.= '<thead>';
	
	$inicio.= '<th width="">';
	$inicio.= '<a href="javascript:listaSum(\'fecha\',\'ASC\')" class="linkImg">';
	$inicio.= '<img src="images/icon-table-sort-asc.png" /></a>Fecha';
	$inicio.= '<a href="javascript:listaSum(\'fecha\',\'DESC\')" class="linkImg">';
	$inicio.= '<img src="images/icon-table-sort-desc.png" /></a>';
	$inicio.= '</th>';
	
	$inicio.= '<th width="">';
	$inicio.= '<a href="javascript:listaSum(\'actor\',\'ASC\')" class="linkImg">';
	$inicio.= '<img src="images/icon-table-sort-asc.png" /></a>Carátula';
	$inicio.= '<a href="javascript:listaSum(\'actor\',\'DESC\')" class="linkImg">';
	$inicio.= '<img src="images/icon-table-sort-desc.png" /></a>';
	$inicio.= '</th>';
	
	$inicio.= '<th width="">';
	$inicio.= '<a href="javascript:listaSum(\'materia\',\'ASC\')" class="linkImg">';
	$inicio.= '<img src="images/icon-table-sort-asc.png" /></a>Materia';
	$inicio.= '<a href="javascript:listaSum(\'materia\',\'DESC\')" class="linkImg">';
	$inicio.= '<img src="images/icon-table-sort-desc.png" /></a>';
	$inicio.= '</th>';
	
	$inicio.= '<th width="">';
	$inicio.= '<a href="javascript:listaSum(\'voces\',\'ASC\')" class="linkImg">';
	$inicio.= '<img src="images/icon-table-sort-asc.png" /></a>Voces';
	$inicio.= '<a href="javascript:listaSum(\'voces\',\'DESC\')" class="linkImg">';
	$inicio.= '<img src="images/icon-table-sort-desc.png" /></a>';
	$inicio.= '</th>';
		
	$inicio.= '<th width="">&nbsp;</th>';
	$inicio.= '</thead>';
	$inicio.= '<tbody>';
			
	$fin = '</tbody>';
	$fin.= '</table><br>';
	$tabla = $cantidad.$inicio.$filas.$fin;
	
	return $tabla;
}


$db->Close();
?>

