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
	//$clave = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}

//grabaDoct
//modificaDoct
//armaDoctrina
//buscaDoct
//listaDocts
//editaDoct
//listBorraDocts
//borraDoct
//doctTodos
//consultar
//consultarTexto

?>
<?php
if($funcion=="grabaDoct"){
	//fecha,titulo,autor,fuente,texto
	
	$doc_titulo = strtoupper($doc_titulo);
	$fe = explode("/",$fecha);
	$alta = date('YmdHis');
	$fecha = $fe[2].$fe[1].$fe[0];
	
	$query = "INSERT INTO bol_doctrinas (doc_titulo, doc_autor, doc_fuente, doc_texto, doc_alta, doc_fecha) ";
	$query.= "VALUES ('$titulo', '$autor', '$fuente', '$texto', '$alta', '$fecha')";
	//echo "\n".$query."\n";
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	
	if($result){echo "1";}
	else{echo "0";}
}
?>
<?php
//Modificar Doctrina
if($funcion=="modificaDoct"){
	//fecha,titulo,autor,fuente,texto
	//echo "ENTRO";
	$doc_titulo = strtoupper($doc_titulo);
	$fe = explode("/",$fecha);
	$alta = date('YmdHis');
	$fecha = $fe[2].$fe[1].$fe[0];
	$query = "UPDATE bol_doctrinas SET doc_titulo = '$titulo',
	                                   doc_autor = '$autor',
									   doc_fuente = '$fuente',
									   doc_texto = '$texto',
									   modifica = '$alta',
									   doc_fecha= '$fecha' ";
	$query.="WHERE id_doctrina = '$id'";	
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());	
	if($result){echo "1";}
	else{echo "0";//echo "\n".$query."\n";
	}	
}

if($funcion=="armaDoctrina"){
	//fecha
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	//DOCTRINA
	$qDoctrina = "SELECT * FROM bol_doctrinas WHERE doc_fecha = '".$fecha."'";
	//echo $qDoctrina;
	//exit;
	$rDoctrina = $db->Execute($qDoctrina) or die("ERROR en consulta: $qDoctrina." . $db->ErrorMsg());
	//exit;
	if($rDoctrina->RecordCount()==0){echo "0";		
	}else{//$rDoctrina->RecordCount()=0
		if($rDoctrina->RecordCount()>0){
			while (!$rDoctrina->EOF){
				$id = $rDoctrina->fields['id_doctrina'];
				$titulo = $rDoctrina->fields['doc_titulo'];				
				$titulo = "<li><strong>".strtoupper($titulo)."</strong><br>";
				$autor = $rDoctrina->fields['doc_autor'];
				$autor = strtolower($autor);
				$autor = "<span style='color:#666666; font-weight:bold;' >-Por: ".ucwords($autor)."</span><br>";
				$fuente = $rDoctrina->fields['doc_fuente'];
				$fuente = "<span style='color:#999999;' >-Fuente: ".$fuente."</span><br>";
				$link = "<a href='javascript:abrirDoct(".$id.")'>Texto Completo</a></li><br>";
				
				$mostrar .= $titulo.$autor.$fuente.$link;
				$rDoctrina->MoveNext();
			}//end while (!$rDoctrina->EOF)
			$inicio="<ul>";
			$fin="</ul>";
			echo "<span style='font-size:medium; font-weight:bold; text-decoration:underline;' >DOCTRINA<br></span>".$inicio.$mostrar.$fin;
		}else{//$rDoctrina->RecordCount()>0
		}//$rDoctrina->RecordCount()>0
	}//$rDoctrina->RecordCount()=0
}

if($funcion=="buscaDoct"){
	$query = "SELECT * FROM bol_doctrinas WHERE id_doctrina = $id";
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	if($result){
		$cant=$result->RecordCount();
		if($cant==1){
			$id = $result->fields['id_doctrina'];
			$titulo = $result->fields['doc_titulo'];
			//$titulo = utf8_encode($titulo);
			$titulo = "<li><strong>".strtoupper($titulo)."</strong><br>";
			$autor = $result->fields['doc_autor'];
			//$autor = utf8_encode($autor);
			$autor = strtolower($autor);
			$autor = "<span style='color:#666666; font-weight:bold;' >-Por: ".ucwords($autor)."</span><br>";
			$fuente = $result->fields['doc_fuente'];
			//$fuente = utf8_encode($fuente);
			$fuente = "<span style='color:#999999;' >-Fuente: ".$fuente."</span>";
			$datos= "<ul>".$titulo.$autor.$fuente."</ul>";
			
			$texto = $result->fields['doc_texto'];			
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

if($funcion=="listaDocts"){
	//fecha
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	//DOCTRINA
	$qDoctrina = "SELECT * FROM bol_doctrinas WHERE doc_fecha = '".$fecha."'";
	//echo $qDoctrina;
	//exit;
	$rDoctrina = $db->Execute($qDoctrina) or die("ERROR en consulta: $qDoctrina." . $db->ErrorMsg());
	//exit;
	if($rDoctrina->RecordCount()==0){echo "0";		
	}else{//$rDoctrina->RecordCount()=0
		if($rDoctrina->RecordCount()>0){
			while (!$rDoctrina->EOF){
				$id = $rDoctrina->fields['id_doctrina'];
				$titulo = $rDoctrina->fields['doc_titulo'];
				//$titulo = utf8_encode($titulo);
				$titulo = "<li><strong>".strtoupper($titulo)."</strong><br>";
				$autor = $rDoctrina->fields['doc_autor'];
				//$autor = utf8_encode($autor);
				//$autor = strtolower($autor);
				//$autor = "<span style='color:#666666; font-weight:bold;' >-Por: ".ucwords($autor)."</span><br>";
				//$fuente = $rDoctrina->fields['doc_fuente'];
				//$fuente = "<span style='color:#999999;' >-Fuente: ".$fuente."</span><br>";
				//$link = "<a href='javascript:modificaDoct(".$id.")'>Modificar</a></li><br>";
				$link = '<a href="doctEdita.php?id='.$id.'" target="_self">Modificar</a></li><br>';
				
				$mostrar .= $titulo.$link;
				$rDoctrina->MoveNext();
			}//end while (!$rDoctrina->EOF)
			$inicio="<ul>";
			$fin="</ul>";
			echo $inicio.$mostrar.$fin;
		}else{//$rDoctrina->RecordCount()>0
		}//$rDoctrina->RecordCount()>0
	}//$rDoctrina->RecordCount()=0
}

if($funcion=="editaDoct"){
	$query = "SELECT * FROM bol_doctrinas WHERE id_doctrina = $id";
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	if($result){
		$id = $result->fields['id_doctrina'];
		$titulo = $result->fields['doc_titulo'];
		$titulo = strtoupper($titulo);
		$autor = $result->fields['doc_autor'];
		$autor = strtolower($autor);
		$autor = ucwords($autor);
		$fuente = $result->fields['doc_fuente'];
		$texto = $result->fields['doc_texto'];
		$fecha = $result->fields['doc_fecha'];
		$fecha = date('d/m/Y', strtotime($fecha));	
	}else{//$result
		$id = "";
		$titulo = "";		
		$autor = "";
		$fuente = "";
		$texto = "";
		$fecha = "";
	}//$result
	
	echo $id."@".$titulo."@".$autor."@".$fuente."@".$texto."@".$fecha;
}

if($funcion=="listBorraDocts"){
	$fe = explode("/",$fecha);
	$fecha = $fe[2].$fe[1].$fe[0];
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM bol_doctrinas WHERE doc_fecha = '".$fecha."'";
	$result = $db->Execute($query) or die("ERROR en consulta: $query." . $db->ErrorMsg());
	if($result->RecordCount()==0){echo "0";		
	}else{//$result->RecordCount()=0
		if($result->RecordCount()>0){
			while (!$result->EOF){
				$id = $result->fields['id_doctrina'];
				$titulo = $result->fields['doc_titulo'];
				$titulo = "<li><strong>".strtoupper($titulo)."</strong><br>";
				$autor = $result->fields['doc_autor'];
				$link = "<a href='javascript:eliminaDoct(".$id.")'>Eliminar</a></li><br>";	
				$mostrar .= $titulo.$link;
				$result->MoveNext();
			}//end while (!$result->EOF)
			$inicio="<ul>";
			$fin="</ul>";
			echo $inicio.$mostrar.$fin;
		}else{//$result->RecordCount()>0
		}//$result->RecordCount()>0
	}//$result->RecordCount()=0
}

if($funcion=="borraDoct"){	
	$query = "DELETE FROM bol_doctrinas WHERE id_doctrina = '".$id."'";
	$result = $db->Execute($query) or die("ERROR en consulta: $query." . $db->ErrorMsg());
	$registros = $db->Affected_Rows(); //(devuelve el total de filas afectadas por un insert o un delete ) 
	echo $registros;
}

if($funcion=="doctTodos"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	$query = "SELECT * FROM bol_doctrinas ORDER BY ".$campo." ".$metodo;
	
	$result = $db->Execute($query) or die("ERROR en consulta: $query." . $db->ErrorMsg());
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
				$id = $result->fields['id_doctrina'];
				$fecha = $result->fields['doc_fecha'];
				$fecha = date('d/m/Y', strtotime($fecha));	
				$titulo = $result->fields['doc_titulo'];
				$titulo = "<strong>".strtoupper($titulo)."</strong>";
				$autor = $result->fields['doc_autor'];
				$autor = strtolower($autor);
				$autor = ucwords($autor);
				$link = "<a href='javascript:abrirDoct(".$id.")'>Ver</a>";	
				$fila .= "<tr id='".$i."'>
							<td>".$fecha."</td>
							<td>".$titulo."</td>
							<td>".$autor."</td>
							<td>".$link."</td>
						 </tr>";
				$result->MoveNext();				
			}//end while (!$result->EOF)
			
			$cantidad = "<hr><br><strong>&nbsp;Registros: ".$result->RecordCount()."</strong><br><br>";
			$inicio = '<table id="miTabla" cellpadding="0" cellpadding="0">
						<thead>
								<th width="13%">
									<a href="javascript:doctTodos(\'doc_fecha\',\'ASC\')" class="linkImg">
										<img src="images/icon-table-sort-asc.png" />
									</a>									
									Fecha
									<a href="javascript:doctTodos(\'doc_fecha\',\'DESC\')" class="linkImg">
										<img src="images/icon-table-sort-desc.png" />
									</a>									
								</th>		
								<th width="50%">
									<a href="javascript:doctTodos(\'doc_titulo\',\'ASC\')" class="linkImg">
										<img src="images/icon-table-sort-asc.png" />
									</a>
									Título
									<a href="javascript:doctTodos(\'doc_titulo\',\'DESC\')" class="linkImg">
										<img src="images/icon-table-sort-desc.png" />
									</a>
								</th>
								<th width="35%">
									<a href="javascript:doctTodos(\'doc_autor\',\'ASC\')" class="linkImg">
										&nbsp;<img src="images/icon-table-sort-asc.png" />&nbsp;
									</a>
									Autor
									<a href="javascript:doctTodos(\'doc_autor\',\'DESC\')" class="linkImg">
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

if($funcion=="filtrar"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	if($campo=="doc_fecha"){
		$fe = explode("/",$filtro);
		$fecha = $fe[2].$fe[1].$fe[0];
		$query = "SELECT * FROM bol_doctrinas WHERE ".$campo." = '".$fecha."'";
	}else{
		$query = "SELECT * FROM bol_doctrinas WHERE ".$campo." LIKE '%".$filtro."%'";
	}
	//echo $query;
	//exit;	
	$result = $db->Execute($query) or die("ERROR en consulta: $query." . $db->ErrorMsg());
	if($result->RecordCount()==0){
		$fila = "";			
	}else{//$result->RecordCount()=0
		while (!$result->EOF){
				$id = $result->fields['id_doctrina'];
				$fecha = $result->fields['doc_fecha'];
				$fecha = date('d/m/Y', strtotime($fecha));	
				$titulo = $result->fields['doc_titulo'];
				$titulo = "<strong>".strtoupper($titulo)."</strong>";
				$autor = $result->fields['doc_autor'];
				$autor = strtolower($autor);
				$autor = ucwords($autor);
				$link = "<a href='javascript:abrirDoct(".$id.")'>Ver</a>";	
				$fila .= "<tr id='".$i."'>
							<td>".$fecha."</td>
							<td>".$titulo."</td>
							<td>".$autor."</td>
							<td>".$link."</td>
						 </tr>";
				$result->MoveNext();
		}				
	}//$result->RecordCount()=0
	
	$cantidad = "<hr><br><strong>&nbsp;Encontrados: ".$result->RecordCount()."</strong><br><br>";
	$inicio = '<table id="miTabla" cellpadding="0" cellpadding="0">
						<thead>
								<th width="13%">Fecha</th>		
								<th width="50%">Título</th>
								<th width="35%">Autor</th>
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
//echo $autor;
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	if($fecha!=""){
		$fe = explode("/",$fecha);
		$fecha = $fe[2].$fe[1].$fe[0];		
		$sqlFe = " AND doc_fecha = '".$fecha."'";
	}else{$sqlFe = "";}
	
	if($titulo!=""){
		$ti = explode(" ",$titulo);
		$longTi = count($ti);
		for($i=0; $i<$longTi; $i++){
			$sqlTi .= " AND doc_titulo LIKE '%".$ti[$i]."%'";					
		}				
	}else{$sqlTi="";}	
	
	if($autor!=""){
		$au = explode(" ",$autor);
		$longAu = count($au);
		for($i=0; $i<$longAu; $i++){
			$sqlAu .= " AND doc_autor LIKE '%".$au[$i]."%'"; 
		}
	}else{$sqlAu="";}
	
	if($texto!=""){		
		$te = explode(" ",$texto);
		$longTe = count($te);
		for($i=0; $i<$longTe; $i++){
			$sqlTe .= " AND doc_texto LIKE '%".$te[$i]."%'";
		}
	}else{$sqlTe="";}
		
	if($fuente!=""){
		$fu = explode(" ",$fuente);
		$longFu = count($fu);
		for($i=0; $i<$longFu; $i++){
			$sqlFu .= " AND doc_fuente LIKE '%".$fu[$i]."%'";
		}
	}else{$sqlFu="";}
	//echo $sqlFu; exit;
	
	$query = "SELECT * FROM bol_doctrinas WHERE id_doctrina > 0".$sqlFe.$sqlTi.$sqlAu.$sqlTe.$sqlFu;	
	//echo $query; exit;	
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	if($result->RecordCount()==0){echo "0";		
	}else{//$result->RecordCount()==0
		if($result->RecordCount()>0){
			while (!$result->EOF){
				$id = $result->fields['id_doctrina'];
				$fecha = $result->fields['doc_fecha'];
				$fecha = date('d/m/Y', strtotime($fecha));	
				if($sqlFe!=""){
					$fecha = '<span style="background-color:#F2C8A6; font-size:90%; font-weight:bold; ">'.$fecha."</span>: ";
				}else{
					$fecha = $fecha.": ";
				}
				$titulo = $result->fields['doc_titulo'];
				$titulo = resaltar($titulo, $ti, '#6EB1EA');//manda: texto, vector con la/s paralabras a resaltar y color.
				$titulo = "<li><strong>".strtoupper($titulo)."</strong><br>";
				$autor = $result->fields['doc_autor'];
				$autor = resaltar($autor, $au, '#6EEAE5');
				//$autor = strtoupper($autor);
				$autor = ucwords($autor)."<br>";
				$fuente = $result->fields['doc_fuente'];
				$fuente = resaltar($fuente, $fu, '#F0EC93');
				$fuente = strtoupper($fuente)."<br>";	
				//echo  $autor; exit;				
				$link = "<a href='javascript:verTexto(".$id.")'>Ver</a></li><br>";	
				$mostrar .= $titulo.$autor.$fecha.$fuente.$link;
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
	$query = "SELECT doc_texto FROM bol_doctrinas WHERE id_doctrina = $id";
	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	if($result->RecordCount()==0){
		$texto="0";		
	}else{
		if($result->RecordCount()==1){
			$texto = $result->fields['doc_texto'];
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