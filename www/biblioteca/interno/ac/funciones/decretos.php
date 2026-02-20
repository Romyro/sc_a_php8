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
	${$clave} =utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
} //exit;
?>
<?php

if($funcion=="busca"){
	
	if($id_decreto!=""){
		$sqlId = " AND id_decreto LIKE '".$id_decreto."'";		
	}else{$sqlId="";}
	
	if($dec_numero!=""){
		$sqlNumero= " AND dec_numero LIKE '".$dec_numero."'";
	}else{$sqlNumero="";}
	
	if($tema!=""){
		$tema=noBlancos($tema);
		$te = explode(" ",$tema);
		$long = count($te);
		$sqlTema = "";
		for($i=0;$i<$long;$i++){
			$sqlTema.= " AND tema LIKE '%".$te[$i]."%'"; 			
		}//for			
	}else{$sqlTema="";}
	
	if($ministerio!="0"){
		$sqlMinisterio = " AND ministerio LIKE '".$ministerio."'";
	}else{$sqlMinisterio="";}
	
	$sql = "";	//en caso de consultar todos, sin limitadores de campos
	$sql = $sqlId.$sqlNumero.$sqlTema.$sqlMinisterio; //
		
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$query = "SELECT * FROM bib_decretos WHERE id_decreto > 0".$sql; //echo $query; exit;
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	$total = $result->RecordCount(); //echo $cant."@@ "; //exit;
	$decreto = "";
	
	if($total > 0){
		// execute query	// get 5 rows, starting from row 0 SelectLimit($query, 5, 0) 	
		//$mostrar: cantidad de registros a mostrar
		$result = $db->SelectLimit($query, $mostrar, $desde) or die("Error in query: $query. " . $db->ErrorMsg());
		$encontrados = $result->RecordCount();	
		//iterate through resultset	
		if($encontrados > 0){
			while(!$result->EOF){
				$id= $result->fields['id_decreto'];
				$numero = $result->fields['dec_numero'];
				$tema = $result->fields['tema'];
				//$tema = bien($tema);
				$ministerio = $result->fields['ministerio'];
				$fecha = $result->fields['fecha']; //echo $fecha; exit;
				if($fecha == "0000-00-00"){$fecha = "";}
				else{$fecha = date('d/m/Y',strtotime($fecha)); }
				$pagina = $result->fields['pagina'];
				$carga = $result->fields['fe_carga'];	
				if($accion!="editar"){
					$decr = armaDecreto($id,$numero,$tema,$ministerio,$fecha,$pagina,$carga);					
					$link = lnk($id,$accion);	
					$decreto.= $decr.$link."<br><hr>";
					//echo $decreto; exit;
				}
				$result->MoveNext();
			}//while
		}//($encontrados > 0)
	}else{//$total > 0)
	}//$total > 0)
	$db->Close;
	//echo $cant."@@".$decreto;
	if($accion!="editar"){
		echo $total."@@".$encontrados."@@".$decreto;//."@@".$query;
	}else{
		echo $id."@@".$numero."@@".bien($tema)."@@".$ministerio."@@".$fecha."@@".$pagina."@@".$carga;		
	}
}

if($funcion=="actualiza"){	
	//dec_numero, tema, ministerio, fecha, pagina
	$fec = explode("/",$fecha);
	$fe = $fec[2].$fec[1].$fec[0]; 	
	$alta = date('YmdHis');
	$vale = false;
	
	if($accion=="cargar"){
		$query = "INSERT INTO bib_decretos (dec_numero, ministerio, fecha, tema, pagina, fe_carga) ";
		$query.= "VALUES ('$dec_numero', '$ministerio', '$fe', '$tema', '$pagina', '$alta')"; //echo "\n".$query."\n"; exit;
		$vale = true;
	}else{
		if($accion=="editar"){
			$query = "UPDATE bib_decretos SET ";
			$query.= "dec_numero = '$dec_numero',";
			$query.= "ministerio = '$ministerio',";
			$query.= "fecha = '$fe',";
			$query.= "tema = '$tema',";
			$query.= "pagina = '$pagina',";
			$query.= "fe_carga = '$alta' ";
			$query.= "WHERE id_decreto = '$id_decreto'"; //echo "\n".$query."\n"; exit;
			$vale = true;
		}
	}
	
	if($vale==true){
		$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
		$registros = $db->Affected_Rows(); 		
	}else{$registros="";}
	echo $registros;		
}

if($funcion=="ultimoId"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$query = "SELECT * FROM bib_decretos ";
	$query.= "WHERE id_decreto = (SELECT MAX(id_decreto) FROM bib_decretos)";
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant; exit;
	if($cant == 1){			
			$id= $result->fields['id_decreto'];
			$numero = $result->fields['dec_numero'];
			$tema = $result->fields['tema'];
			$ministerio = $result->fields['ministerio'];
			$fecha = $result->fields['fecha'];
			$fecha = date('d/m/Y',strtotime($fecha));
			$pagina = $result->fields['pagina'];
			$carga = $result->fields['fe_carga'];	
			$decr = armaDecreto($id,$numero,$tema,$ministerio,$fecha,$pagina,$carga);
			$decreto.= $decr."<br><hr>";
	}else{}	
	$db->Close;
	echo $cant."@@".$decreto;
}

if($funcion=="borraDecreto"){
	//id
	$query = "DELETE FROM bib_decretos WHERE id_decreto = '".$id."'";
	$result = $db->Execute($query) or die("ERROR en consulta: $query." . $db->ErrorMsg());
	$registros = $db->Affected_Rows(); 
	echo $registros;
}

function armaDecreto($id,$numero,$tema,$ministerio,$fecha,$pagina,$carga){
	$nu = "<span class='gris' ><br>Decreto Nº: </span>";
	$nu.= "<span class='resp_num'> ".$numero."</span><br>";		
	
	$te = "<span class='gris'>Tema:</span><br>";	
	$te.= "<span class='resp'>".bien($tema)."</span><br>";
	
	if($ministerio=="" OR $ministerio=="0"){$ministerio=" - ";}
	$min = "<span class='gris'>Ministerio: </span>";
	$min.= "<span class='resp'> ".bien($ministerio)."</span><br>";		
	
	$fec = "<span class='gris'>Fecha: </span>";
	if($fecha=="0000-00-00"){$fec.=" - ";}
	else{$fec.= "<span class='resp'>".bien($fecha)."</span><br>";}
	
	if($pagina==""){$pagina=" - ";}
	$pag = "<span class='gris'>P&aacute;g.: </span>";
	$pag.= "<span class='resp'> ".bien($pagina)."</span>";			
	
	
	$fila = "<div id='esDecreto'>";
	$fila.= bien($nu).$te.$min.$fec.$pag."</div>";	
	return $fila; 
}

function lnk($id,$accion){
	$l="";
	switch($accion){
		case "modificar": 
			$l= "<a href='javascript:editaDecreto(".$id.")'>Modificar</a>";
		break;
		case "borrar": 
			$l= "<a href='javascript:borraDecreto(".$id.")'>Eliminar</a>";
		break;
		//default: $l=""; break;
	}
	$link =  "<div id='esLk'>".$l."</div><br>"; //echo $link; exit;
	return $link;
}
//$link = "<div id='esLk'><a href='javascript:borraAcordada(".$id.")'>Eliminar</a></div><br>";	
//return $link;
?>
