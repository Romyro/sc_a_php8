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
if($funcion=="grabaNov"){
	//fecha,duracion,texto
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$alta = date('YmdHis');
	
	$query = "INSERT INTO bol_novedades (nov_fecha, nov_texto, nov_duracion, nov_alta) ";
	$query.= "VALUES ('$fecha', '$texto', '$duracion', '$alta')";
	//echo "\n".$query."\n";
	$result = $db->Execute($query) or die("Error en:  $query. " . $db->ErrorMsg());
	$registros = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete ) 
	echo $registros;	
}

if($funcion=="listaNov"){
	//fecha
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM bol_novedades WHERE nov_fecha = '".$fecha."'";	
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	if($result->RecordCount()==0){echo "0";		
	}else{//$result->RecordCount()=0
		if($result->RecordCount()>0){
			while (!$result->EOF){
				$id = $result->fields['id_novedad'];
				$texto = $result->fields['nov_texto'];
				$fecha = $result->fields['nov_fecha'];
				$registro = armaReg($fecha,$texto);
				$link = '<a href="novEdita.php?id='.$id.'" target="_self">Modificar</a><br></p>';				
				$mostrar.= $registro.$link;
				$result->MoveNext();				
			}//end while (!$result->EOF)
			echo $mostrar;
		}else{//$result->RecordCount()>0
		}//$result->RecordCount()>0
	}//$result->RecordCount()=0
}

function armaReg($fecha,$texto){
	//corta Texto
	$te = substr($texto, 0, 25);
	$te.= "...";
	$fe = date('d/m/Y', strtotime($fecha));	
	$reg = "<hr><p>";
	$reg.= $te."<br>";
	$reg.= "Publicado el:  ".$fe."<br>";
	return $reg;
}

if($funcion=="editaNov"){
	$query = "SELECT * FROM bol_novedades WHERE id_novedad = $id";
	$result = $db->Execute($query) or die("Error en: $query. " . $db->ErrorMsg());
	if($result){
		$id = $result->fields['id_novedad'];
		$fecha = $result->fields['nov_fecha'];
		$fecha = date('d/m/Y', strtotime($fecha));	
		$texto = $result->fields['nov_texto'];		
		$duracion = $result->fields['nov_duracion'];		
	}else{//$result
		$id = "";
		$fecha = "";
		$texto = "";				
	}//$result
	
	echo $id."@".$fecha."@".$texto."@".$duracion;
}

if($funcion=="modificaNov"){
	//id,texto,duracion
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$alta = date('YmdHis');
	$query = "UPDATE bol_novedades SET nov_texto = '$texto',
	                                   nov_duracion = '$duracion',
									   nov_alta = '$alta' ";									   								 
	$query.="WHERE id_novedad = '$id'";	
	$result = $db->Execute($query) or die("Error en:  $query. " . $db->ErrorMsg());	
	if($result){echo "1";}
	else{echo "0";//echo "\n".$query."\n";
	}	
}

if($funcion=="listBorraNov"){
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM bol_novedades WHERE nov_fecha = '".$fecha."'";	
	$result = $db->Execute($query) or die("ERROR en:  $query." . $db->ErrorMsg());
	if($result->RecordCount()==0){echo "0";		
	}else{//$result->RecordCount()=0
		if($result->RecordCount()>0){
			while (!$result->EOF){
				$id = $result->fields['id_novedad'];
				$texto = $result->fields['nov_texto'];
				$fecha = $result->fields['nov_fecha'];
				$registro = armaReg($fecha,$texto);
				$link = "<a href='javascript:eliminaNov(".$id.")'>Eliminar</a></li><br>";	
				$mostrar.= $registro.$link;
				$result->MoveNext();			
			}//end while (!$result->EOF)
			echo $mostrar;
		}else{//$result->RecordCount()>0
		}//$result->RecordCount()>0
	}//$result->RecordCount()=0
}

if($funcion=="borraNov"){	
	$query = "DELETE FROM bol_novedades WHERE id_novedad = '".$id."'";
	$result = $db->Execute($query) or die("ERROR en:  $query." . $db->ErrorMsg());
	$registros = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete ) 
	echo $registros;
}

if($funcion=="novTodos"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM bol_novedades ORDER BY ".$campo." ".$metodo;
	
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
				$id = $result->fields['id_novedad'];
				$fecha = $result->fields['nov_fecha'];
				$fecha = date('d/m/Y', strtotime($fecha));	
				$texto = $result->fields['nov_texto'];
				//$tema = "<strong>".strtoupper($tema)."</strong>";
				$duracion = $result->fields['nov_duracion'];
				$link = "<a href='javascript:abrirNov(".$id.")'>Ver</a>";	
				$fila .= "<tr id='".$i."'>
							<td>".$fecha."</td>
							<td>".$texto."</td>
							<td>".$duracion."</td>
							<td>".$link."</td>
						 </tr>";
				$result->MoveNext();				
			}//end while (!$result->EOF)
			
			$cantidad = "<hr><br><strong>&nbsp;Registros: ".$result->RecordCount()."</strong><br><br>";
			$inicio = '<table id="miTabla" cellpadding="0" cellpadding="0">
						<thead>
								<th width="13%">
									<a href="javascript:novTodos(\'nov_fecha\',\'ASC\')" class="linkImg">
										<img src="images/icon-table-sort-asc.png" />
									</a>									
									Fecha
									<a href="javascript:novTodos(\'nov_fecha\',\'DESC\')" class="linkImg">
										<img src="images/icon-table-sort-desc.png" />
									</a>									
								</th>		
								<th width="69%">
									<a href="javascript:novTodos(\'nov_texto\',\'ASC\')" class="linkImg">
										<img src="images/icon-table-sort-asc.png" />
									</a>
									Texto
									<a href="javascript:novTodos(\'nov_texto\',\'DESC\')" class="linkImg">
										<img src="images/icon-table-sort-desc.png" />
									</a>
								</th>
								<th width="16%">
									<a href="javascript:novTodos(\'nov_duracion\',\'ASC\')" class="linkImg">
										&nbsp;<img src="images/icon-table-sort-asc.png" />&nbsp;
									</a>
									Duración
									<a href="javascript:novTodos(\'nov_duracion\',\'DESC\')" class="linkImg">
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
	if($campo=="nov_fecha"){
		$fe = explode("/",$filtro);
		$fecha = $fe[2].$fe[1].$fe[0];
		$query = "SELECT * FROM bol_novedades WHERE ".$campo." = '".$fecha."'";
	}else{
		$query = "SELECT * FROM bol_novedades WHERE ".$campo." LIKE '%".$filtro."%'";
	}
	//echo $query;
	//exit;	
	$result = $db->Execute($query) or die("ERROR en:  $query." . $db->ErrorMsg());
	if($result->RecordCount()==0){
		$fila = "";			
	}else{//$result->RecordCount()=0
		while (!$result->EOF){
				$id = $result->fields['id_novedad'];
				$fecha = $result->fields['nov_fecha'];
				$fecha = date('d/m/Y', strtotime($fecha));	
				$texto = $result->fields['nov_texto'];
				//$tema = "<strong>".strtoupper($tema)."</strong>";
				$duracion = $result->fields['nov_duracion'];
				$link = "<a href='javascript:abrirNov(".$id.")'>Ver</a>";	
				$fila .= "<tr id='".$i."'>
							<td>".$fecha."</td>
							<td>".$texto."</td>
							<td>".$duracion."</td>
							<td>".$link."</td>
						 </tr>";
				$result->MoveNext();
		}				
	}//$result->RecordCount()=0
	
	$cantidad = "<hr><br><strong>&nbsp;Encontrados: ".$result->RecordCount()."</strong><br><br>";
	$inicio = '<table id="miTabla" cellpadding="0" cellpadding="0">
						<thead>
								<th width="13%">Fecha</th>		
								<th width="69%">Texto</th>
								<th width="16%">Duración</th>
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
		$sqlFe = " AND nov_fecha = '".$fecha."'";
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

