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
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}
?>
<?php
if($funcion=="grabaEsp"){
	//fecha,tema,duracion,texto,titulo,fuente
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$tema =	strtoupper($tema);
	$titulo = strtoupper($titulo);
	$fuente = strtoupper($fuente);
	$alta = date('YmdHis');
	
	$query = "INSERT INTO bol_especiales (esp_tema, esp_fecha, esp_texto, esp_duracion, esp_alta, esp_titulo, esp_fuente) ";
	$query.= "VALUES ('$tema', '$fecha', '$texto', '$duracion', '$alta', '$titulo', '$fuente')";
	//echo "\n".$query."\n";
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	$registros = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete ) 
	echo $registros;	
}

if($funcion=="listaEsp"){
	//fecha
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	//DOCTRINA
	$query = "SELECT * FROM bol_especiales WHERE esp_fecha = '".$fecha."' ORDER BY esp_tema";	
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	if($result->RecordCount()==0){echo "0";		
	}else{//$result->RecordCount()=0
		if($result->RecordCount()>0){
			while (!$result->EOF){
				$id = $result->fields['id_especial'];
				$tema = $result->fields['esp_tema'];
				$fuente = $result->fields['esp_fuente'];
				$titulo = $result->fields['esp_titulo'];
				$registro = armaLista($tema,$fuente,$titulo,$aux);				
				$link = '<a href="espEdita.php?id='.$id.'" target="_self">Modificar</a><br></p>';				
				$mostrar.= $registro.$link;
				$result->MoveNext();
				$aux = $tema;
			}//end while (!$result->EOF)
			echo $mostrar;
		}else{//$result->RecordCount()>0
		}//$result->RecordCount()>0
	}//$result->RecordCount()=0
}

function armaLista($tema,$fuente,$titulo,$aux){
	if($tema!=$aux){
		$tema = "<hr><span style='color:#EF0196; font-weight:bold; font-size:150%; ' >".strtoupper($tema)."</span><br><br><br>";
	}else{$tema="";}
	$titulo = "<span style='color:#EF0196; font-weight:bold;' >".strtoupper($titulo)."</span><br>";
	$fuente = "<span style='color:#666666; font-weight:bold;' >".strtoupper($fuente)."</span><br>";
	
	$inicio = "<p>";
	//$fin = "</p>";
	$registro = $tema.$inicio.$titulo.$fuente;
	return $registro;				
}

if($funcion=="editaEsp"){
	$query = "SELECT * FROM bol_especiales WHERE id_especial = $id";
	$result = $db->Execute($query) or die("Error en: $query. " . $db->ErrorMsg());
	if($result){
		$id = $result->fields['id_especial'];
		$tema = $result->fields['esp_tema'];
		$fecha = $result->fields['esp_fecha'];
		$fecha = date('d/m/Y', strtotime($fecha));	
		$texto = $result->fields['esp_texto'];		
		$fuente = $result->fields['esp_fuente'];
		$titulo = $result->fields['esp_titulo'];		
	}else{//$result
		$id = "";
		$tema = "";
		$fecha = "";
		$texto = "";		
		$fuente = "";
		$titulo = "";
	}//$result
	
	echo $id."@".$tema."@".$fecha."@".$texto."@".$fuente."@".$titulo;
}

if($funcion=="modificaEsp"){
	//id,tema,duracion,texto,titulo,fuente
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$tema =	strtoupper($tema);
	$titulo = strtoupper($titulo);
	$fuente = strtoupper($fuente);
	$alta = date('YmdHis');
	$query = "UPDATE bol_especiales SET esp_tema = '$tema',
									   esp_fecha = '$fecha',
									   esp_texto = '$texto',
	                                   esp_duracion = '$duracion',
									   esp_modificado = '$alta',
									   esp_fuente = '$fuente',
									   esp_titulo = '$titulo' ";									 
	$query.="WHERE id_especial = '$id'";	
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
	if($result){echo "1";}
	else{echo "0";//echo "\n".$query."\n";
	}	
}

if($funcion=="listBorraEsp"){
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM bol_especiales WHERE esp_fecha = '".$fecha."' ORDER BY esp_tema";	
	$result = $db->Execute($query) or die("ERROR en consulta: $query." . $db->ErrorMsg());
	if($result->RecordCount()==0){echo "0";		
	}else{//$result->RecordCount()=0
		if($result->RecordCount()>0){
			while (!$result->EOF){
				$id = $result->fields['id_especial'];
				$tema = $result->fields['esp_tema'];
				$fuente = $result->fields['esp_fuente'];
				$titulo = $result->fields['esp_titulo'];
				$registro = armaLista($tema,$fuente,$titulo,$aux);			
				$link = "<a href='javascript:eliminaEsp(".$id.")'>Eliminar</a></li><br>";	
				$mostrar.= $registro.$link;
				$result->MoveNext();			
				$aux = $tema;
			}//end while (!$result->EOF)
			echo $mostrar;
		}else{//$result->RecordCount()>0
		}//$result->RecordCount()>0
	}//$result->RecordCount()=0
}

if($funcion=="borraEsp"){	
	$query = "DELETE FROM bol_especiales WHERE id_especial = '".$id."'";
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$registros = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete ) 
	echo $registros;
}

if($funcion=="espTodos"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM bol_especiales ORDER BY ".$campo." ".$metodo;
	
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	if($result->RecordCount()==0){
		$cantidad="";
		$inicio = "";
		$fila = "";
		$fin = "";	
	}else{//$result->RecordCount()=0
		$i=0;
		if($result->RecordCount()>0){
			while (!$result->EOF){
				$i= $i+1;
				$id = $result->fields['id_especial'];
				$fecha = $result->fields['esp_fecha'];
				$fecha = date('d/m/Y', strtotime($fecha));	
				$tema = $result->fields['esp_tema'];
				$tema = "<strong>".strtoupper($tema)."</strong>";
				$titulo = $result->fields['esp_titulo'];
				$titulo = strtolower($titulo);
				$titulo = ucwords($titulo);
				$link = "<a href='javascript:abrirEsp(".$id.")'>Ver</a>";	
				$fila .= "<tr id='".$i."'>
							<td>".$fecha."</td>
							<td>".$tema."</td>
							<td>".$titulo."</td>
							<td>".$link."</td>
						 </tr>";
				$result->MoveNext();				
			}//end while (!$result->EOF)
			
			$cantidad = "<hr><br><strong>&nbsp;Registros: ".$result->RecordCount()."</strong><br><br>";
			$inicio = '<table id="miTabla" cellpadding="0" cellpadding="0">
						<thead>
								<th width="13%">
									<a href="javascript:espTodos(\'esp_fecha\',\'ASC\')" class="linkImg">
										<img src="images/icon-table-sort-asc.png" />
									</a>									
									Fecha
									<a href="javascript:espTodos(\'esp_fecha\',\'DESC\')" class="linkImg">
										<img src="images/icon-table-sort-desc.png" />
									</a>									
								</th>		
								<th width="50%">
									<a href="javascript:espTodos(\'esp_tema\',\'ASC\')" class="linkImg">
										<img src="images/icon-table-sort-asc.png" />
									</a>
									Tema
									<a href="javascript:espTodos(\'esp_tema\',\'DESC\')" class="linkImg">
										<img src="images/icon-table-sort-desc.png" />
									</a>
								</th>
								<th width="35%">
									<a href="javascript:espTodos(\'esp_titulo\',\'ASC\')" class="linkImg">
										&nbsp;<img src="images/icon-table-sort-asc.png" />&nbsp;
									</a>
									Título
									<a href="javascript:espTodos(\'esp_titulo\',\'DESC\')" class="linkImg">
										&nbsp;<img src="images/icon-table-sort-desc.png" />&nbsp;
									</a>
								</th>
								<th width="2%">Ver</th>										
						</thead>
					<tbody>';
			$fin = '</tbody>
						<tfoot>
							<tr>
								<td></td>
								<td></td>
								<td></td>	
								<td></td>					
							</tr>
						</tfoot>
					</table><br>';

		}//$result->RecordCount()>0
	}//$result->RecordCount()=0	
	$tabla = $cantidad.$inicio.$fila.$fin;
	echo $tabla;
}

if($funcion=="buscaEsp"){
	$query = "SELECT * FROM bol_especiales WHERE id_especial = $id";
	$result = $db->Execute($query) or die("Error en: $query. " . $db->ErrorMsg());
	if($result){
		$cant=$result->RecordCount();
		if($cant==1){
			$id = $result->fields['id_especial'];
			$tema = $result->fields['esp_tema'];
			$fuente = $result->fields['esp_fuente'];
			$titulo = $result->fields['esp_titulo'];
			$datos = armaLista($tema,$fuente,$titulo,$aux);			
			$texto = $result->fields['esp_texto'];			
		}else{//$cant==1
			$datos= "";			
			$texto = "";
		}//$cant==1
	}else{//$result
		$datos= "";			
		$texto = "";
	}//$result
	echo $datos."@".$texto;
}

if($funcion=="filtrar"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	if($campo=="esp_fecha"){
		$fe = explode("/",$filtro);
		$fecha = $fe[2].$fe[1].$fe[0];
		$query = "SELECT * FROM bol_especiales WHERE ".$campo." = '".$fecha."'";
	}else{
		$query = "SELECT * FROM bol_especiales WHERE ".$campo." LIKE '%".$filtro."%'";
	}
	//echo $query;
	//exit;	
	$result = $db->Execute($query) or die("ERROR en:  $query." . $db->ErrorMsg());
	if($result->RecordCount()==0){
		$fila = "";			
	}else{//$result->RecordCount()=0
		while (!$result->EOF){
				$id = $result->fields['id_especial'];
				$fecha = $result->fields['esp_fecha'];
				$fecha = date('d/m/Y', strtotime($fecha));	
				$tema = $result->fields['esp_tema'];
				$tema = "<strong>".strtoupper($tema)."</strong>";
				$titulo = $result->fields['esp_titulo'];
				$titulo = strtolower($titulo);
				$titulo = ucwords($titulo);
				$link = "<a href='javascript:abrirEsp(".$id.")'>Ver</a>";	
				$fila .= "<tr id='".$i."'>
							<td>".$fecha."</td>
							<td>".$tema."</td>
							<td>".$titulo."</td>
							<td>".$link."</td>
						 </tr>";
				$result->MoveNext();
		}				
	}//$result->RecordCount()=0
	
	$cantidad = "<hr><br><strong>&nbsp;Encontrados: ".$result->RecordCount()."</strong><br><br>";
	$inicio = '<table id="miTabla" cellpadding="0" cellpadding="0">
						<thead>
								<th width="13%">Fecha</th>		
								<th width="50%">Tema</th>
								<th width="35%">Título</th>
								<th width="2%">Ver</th>										
						</thead>
					<tbody>';
		$fin = '</tbody>
						<tfoot>
							<tr>
								<!--<td></td>-->
								<td></td>
								<td></td>
								<td></td>	
								<td></td>					
							</tr>
						</tfoot>
				</table><br>';	
	$tabla = $cantidad.$inicio.$fila.$fin;
	echo $tabla;
}

if($funcion=="consultar"){

	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	if($fecha!=""){
		$fe = explode("/",$fecha);
		$fecha = $fe[2].$fe[1].$fe[0];		
		$sqlFe = " AND esp_fecha = '".$fecha."'";
	}else{$sqlFe = "";}
	
	if($tema!=""){
		$tem = explode(" ",$tema);
		$longTem = count($tem);
		for($i=0; $i<$longTem; $i++){
			$sqlTem .= " AND esp_tema LIKE '%".$tem[$i]."%'";					
		}				
	}else{$sqlTem="";}	
	
	if($titulo!=""){
		$ti = explode(" ",$titulo);
		$longTi = count($ti);
		for($i=0; $i<$longTi; $i++){
			$sqlTi .= " AND esp_titulo LIKE '%".$ti[$i]."%'"; 
		}
	}else{$sqlTi="";}
	
	if($texto!=""){		
		$te = explode(" ",$texto);
		$longTe = count($te);
		for($i=0; $i<$longTe; $i++){
			$sqlTe .= " AND esp_texto LIKE '%".$te[$i]."%'";
		}
	}else{$sqlTe="";}
		
	if($fuente!=""){
		$fu = explode(" ",$fuente);
		$longFu = count($fu);
		for($i=0; $i<$longFu; $i++){
			$sqlFu .= " AND esp_fuente LIKE '%".$fu[$i]."%'";
		}
	}else{$sqlFu="";}
	//echo $sqlFu; exit;
	
	$query = "SELECT * FROM bol_especiales WHERE id_especial > 0".$sqlFe.$sqlTem.$sqlTi.$sqlTe.$sqlFu;	
	//echo $query; exit;	
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	if($result->RecordCount()==0){echo "0";		
	}else{//$result->RecordCount()==0
		if($result->RecordCount()>0){
			while (!$result->EOF){
				$id = $result->fields['id_especial'];
				$fecha = $result->fields['esp_fecha'];
				$fecha = date('d/m/Y', strtotime($fecha));	
				if($sqlFe!=""){
					$fecha = '<span style="background-color:#F2C8A6; font-size:90%; font-weight:bold; ">'.$fecha."</span>: ";
				}else{
					$fecha = $fecha.": ";
				}
				$tema = $result->fields['esp_tema'];
				$tema = resaltar($tema, $tem, '#6EB1EA');//manda: texto, vector con la/s paralabras a resaltar y color.
				$tema = "<li><strong>".strtoupper($tema)."</strong><br>";
				$titulo = $result->fields['esp_titulo'];
				$titulo = resaltar($titulo, $ti, '#6EEAE5');
				//$autor = strtoupper($autor);
				$titulo = ucwords($titulo)."<br>";
				$fuente = $result->fields['esp_fuente'];
				$fuente = resaltar($fuente, $fu, '#F0EC93');
				$fuente = strtoupper($fuente)."<br>";	
				//echo  $autor; exit;				
				$link = "<a href='javascript:verTexto(".$id.")'>Ver</a></li><br>";	
				$mostrar .= $tema.$titulo.$fecha.$fuente.$link;
				$result->MoveNext();
			}//end while (!$result->EOF)
			$inicio="<ul>";
			$fin="</ul>";			
			$encontrados = $result->RecordCount()." Encontrados.";
			echo $encontrados.$inicio.$mostrar.$fin;
		}else{//$result->RecordCount()>0
		}//$result->RecordCount()>0
	}//$result->RecordCount()==0
}

if($funcion=="consultarTexto"){
	$te = explode(" ",$texto);//vector a buscar
	$query = "SELECT esp_texto FROM bol_especiales WHERE id_especial = $id";
	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	if($result->RecordCount()==0){
		$texto="0";		
	}else{
		if($result->RecordCount()==1){
			$texto = $result->fields['esp_texto'];
			$texto = resaltar($texto,$te,'#CBF8F4');			
		}else{
			if($result->RecordCount()>1){
				$texto = "2";
			}
		}
	}
	echo $texto;	
}
?>
<?php

?>

