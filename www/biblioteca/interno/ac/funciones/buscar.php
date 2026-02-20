<?php error_reporting(E_ALL);
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/conex.php');
header('Content-Type: text/html; charset=ISO-8859-1');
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
if($funcion=="principal"){	
	//$accion=n, $idA, $tipo, $numero, $subnum, $fecha, $tema
	//$accion = $n;
	$resolucion="";
	$can=0;
	
	//*** ALTA	
	if($accion=="a"){}
	
	//BUSCAR 
	if($accion=="b" OR $accion=="c" OR $accion=="m"){
		$sql = "SELECT * FROM bib_acordadas_real ";
		$sql.= "WHERE numero LIKE '".$numero."' ";
		if($tipo!="0"){$sql.= "AND tipo LIKE '".$tipo."' "; }		
		if($subnum!="0"){$sql.= "AND subnum LIKE '".$subnum."' "; }		
		$res = $db->Execute($sql) or die("Error en sql: $sql. " . $db->ErrorMsg());
		$can = $res->RecordCount();
		if($can>0){
			$resolucion = armarA($db,$res,$can,$accion);
		}
		//echo $sql." ".$can;
	}//($accion=="b" OR $accion=="c" OR $accion=="m")
}

function armarA($db,$re,$ca,$n){ 
	$sale = ""; $origen="";
	while(!$re->EOF){	
		$idA=0; $tip=""; $num=0; $sub=""; $fec=""; $tem="";
				
		if(isset($re->fields['id_acordada'])){$idA = $re->fields['id_acordada']; }		
		if(isset($re->fields['tipo'])){$tip = $re->fields['tipo']; }
		if(isset($re->fields['numero'])){$num = $re->fields['numero']; }
		if(isset($re->fields['subnum'])){$sub = $re->fields['subnum']; }
		if(isset($re->fields['fecha'])){$fec = date('d/m/Y',strtotime($re->fields['fecha'])); }
		if(isset($re->fields['tema'])){$tem = $re->fields['tema']; }
		
		$sale.= '<div class="reso">';
		switch($tip){
			case "aco": $origen = "ACORDADA Nº "; break;
			case "rp": $origen = "RESOLUCION DE PRESIDENCIA Nº "; break;
			case "rf": $origen = "MINISTERIO PUBLICO FISCAL - RES. Nº "; break;
			case "rd": $origen = "MINISTERIO PUBLICO DE LA DEFENSA - RES. Nº "; break;
			case "ug": $origen = "UNIDAD DE GESTION Y CONTROL - RES. Nº "; break;
			
			case "gp": $origen = "GESTION PENAL "; break;
			default: $origen = "-"; break;
		}
		$sale.= '<div class="ori">'.$num;
		if($sub!=""){$sale.= " ".$sub; }
		$sale.= '</div>';
		$sale.= '<label>Fecha: </label>'.$fec.'<br>';
		$sale.= '<br>'.$tem.'<br>';
		$sale.= '<div class="enlace">'."<a href='javascript:verTexto(".$idA.")'>Ver Texto</a></div>";	
		
		if($n=="b"){
			$sale.= '<div class="enlaces">'."<a href='javascript:bajaA(".$idA.")'>Eliminar</a></div>";	
		}
		
		if($n=="m"){
			$sale.= '<div class="enlaces">'."<a href='javascript:modificaA(".$idA.")'>Eliminar</a></div>";	
		}
		
		$sale.= '</div>';
		
		$re->MoveNext();			
	
	}//while(!$re->EOF)		

	echo $sale;
}


?>
<?php
/*
if($funcion=="buscarAco"){
	//numero; orden; tema; promulgacion; publicacion;
	$numero = trim($numero);
	if($numero!=""){
		$sqlNumero = " AND numero LIKE '".$numero."'";		
		if($orden!="0"){
			$sqlNumero = " AND numero LIKE '".$numero." ".$orden."'";
		}
	}else{$sqlNumero="";}
	
	$tema = bien($tema);
	$tema = noBlancos($tema);
	if($tema!=""){
		$te = explode(" ",$tema);
		$long = count($te);
		$sqlTema = "";
		for($i=0;$i<$long;$i++){
			$sqlTema.= " AND tema LIKE '%".$te[$i]."%'"; 			
		}//for	
	}else{$sqlTema="";}
	
    if($promulgacion!=""){
		$pre = $promulgacion - 1;
		$aa1 = $pre."1231";
		$post = $promulgacion + 1;
		$aa2 = $post."0101";
		$sqlPromulgacion = " AND fe_promulga > '".$aa1."' AND fe_promulga < '".$aa2."'";
	}else{$sqlPromulgacion="";}
	
	if($publicacion!=""){
		$pre = $publicacion - 1;
		$aa1 = $pre."1231";
		$post = $publicacion + 1;
		$aa2 = $post."0101";
		$sqlPublicacion = " AND fe_publica > '".$aa1."' AND fe_publica < '".$aa2."'";
	}else{$sqlPublicacion="";}

	$sql = $sqlNumero.$sqlTema.$sqlPromulgacion.$sqlPublicacion;
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$query = "SELECT * FROM bib_acordadas WHERE id_acordada > 0".$sql; //echo $query; exit;
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount();
	$acordada = "";
	if($cant > 0){
		while (!$result->EOF){
			$id= $result->fields['id_acordada'];
			$numero = trim($result->fields['numero']);
			
			$tema = $result->fields['tema'];
			$promulgacion = $result->fields['fe_promulga'];
			$publicacion = $result->fields['fe_publica'];
			$carga = $result->fields['fe_carga'];				
			$acor = armaAcordada($id,$numero,$tema,$promulgacion,$publicacion,$carga);
			$acordada.= $acor."<br><hr>";
			$result->MoveNext();
		}
	}
	$db->Close;
	echo $cant."@@".bien($acordada);
}

if($funcion=="buscarTodo"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$query = "SELECT * FROM bib_acordadas ";// echo $query; exit;
	$query.= "ORDER BY fe_publica DESC";
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant; exit;
	$acordada = "";
	if($cant > 0){
		while (!$result->EOF){
			$id= $result->fields['id_acordada'];
			$numero = trim($result->fields['numero']);
			$tema = $result->fields['tema'];
			$promulgacion = $result->fields['fe_promulga'];
			$publicacion = $result->fields['fe_publica'];
			$carga = $result->fields['fe_carga'];	
			$acor = armaAcordada($id,$numero,$tema,$promulgacion,$publicacion,$carga);
			$acordada.= $acor."<br><hr>";
			$result->MoveNext();
		}
	}
	$db->Close;
	echo $cant."@@".bien($acordada);
}

if($funcion=="grabar"){
	//numero; orden; promulga; publica; tema
	
	if($orden!="0"){$numero.= " ".$orden; }//echo $numero;
	$pub = explode("/",$publica);
	$pu = $pub[2].$pub[1].$pub[0]; //echo $pu;	
	if($promulga!=""){
		$pro = explode("/",$promulga);
		$pr = $pro[2].$pro[1].$pro[0];
	}
	$alta = date('YmdHis');
	//$texto =removeEvilTags($texto);
	
	$query = "INSERT INTO bib_acordadas (numero, fe_promulga, fe_publica, tema, fe_carga) ";
	$query.= "VALUES ('$numero', '$pr', '$pu', '$tema', '$alta')";	//echo "\n".$query."\n"; exit;
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	$registros = $db->Affected_Rows(); 
	echo $registros;	
}

if($funcion=="ultimoId"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$query = "SELECT * FROM bib_acordadas ";
	$query.= "WHERE id_acordada = (SELECT MAX(id_acordada) FROM bib_acordadas)";
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant; exit;
	if($cant == 1){		
			$numero = trim($result->fields['numero']);
			$tema = $result->fields['tema'];
			$promulgacion = $result->fields['fe_promulga'];
			$publicacion = $result->fields['fe_publica'];
			$carga = $result->fields['fe_carga'];	
			$acor = armaAcordada($id,$numero,$tema,$promulgacion,$publicacion,$carga);
			$acordada.= $acor;
	}else{}	
	$db->Close;
	echo $cant."@@".bien($acordada);
}

if($funcion=="buscaNumero"){
	//numero; orden; accion
	if($orden!="0"){$numero.=" ".$orden;}//echo $numero; exit;	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$query = "SELECT * FROM bib_acordadas ";
	$query.= "WHERE numero LIKE '".$numero."'";
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant; exit;
	if($cant > 0){	
		while (!$result->EOF){		
			$id= $result->fields['id_acordada'];
			$numero = trim($result->fields['numero']);
			$tema = $result->fields['tema'];
			$promulgacion = $result->fields['fe_promulga'];
			$publicacion = $result->fields['fe_publica'];
			$carga = $result->fields['fe_carga'];	
			$acor = armaAcordada($id,$numero,$tema,$promulgacion,$publicacion,$carga);
			switch($accion){
				case "borrar": $link = linkBorrar($id); break;
				case "modificar": $link = linkEditar($id); break;
				default: $link=""; break;
			}
			
			$acordada.= $acor.$link."<hr><br>";	
			$result->MoveNext();
		}
	}else{$acordada = "";}
	$db->Close;
	echo $cant."@@".bien($acordada);
}

if($funcion=="editaAcordada"){
	//id
	$query = "SELECT * FROM bib_acordadas ";
	$query.= "WHERE id_acordada LIKE '".$id."'";
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant; exit;
	if($cant == 1){	
		$id = $result->fields['id_acordada'];
		$nume = $result->fields['numero'];
		$num = explode(" ",$nume);
		$numero = $num[0];
		$orden = $num[1]; 
		if($orden==""){$orden="0";}
		$tema = $result->fields['tema'];
		$promulgacion = $result->fields['fe_promulga'];
		if($promulgacion=="0000-00-00"){$promulgacion="";}
		else{$promulgacion=date('d/m/Y',strtotime($promulgacion));}
		$publicacion = $result->fields['fe_publica'];
		if($publicacion=="0000-00-00"){$publicacion="";}
		else{$publicacion=date('d/m/Y',strtotime($publicacion));}
		$carga = $result->fields['fe_carga'];	
	}else{
		$id = "";
		$numero = "";
		$orden="";
		$tema = "";
		$promulgacion = "";
		$publicacion = "";
		$carga = "";	
	}
	echo bien($cant."@@".$id."@@".$numero."@@".$orden."@@".$tema."@@".$promulgacion."@@".$publicacion);
}

if($funcion=="borraAcordada"){
	//id
	$query = "DELETE FROM bib_acordadas WHERE id_acordada = '".$id."'";
	$result = $db->Execute($query) or die("ERROR en consulta: $query." . $db->ErrorMsg());
	$registros = $db->Affected_Rows(); 
	echo $registros;
}

if($funcion=="buscaId"){
	//id
	$query = "SELECT * FROM bib_acordadas WHERE id_acordada LIKE '".$id."'"; //echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en consulta: $query." . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant; exit;
	if($cant == 1){		
			$numero = trim($result->fields['numero']);
			$tema = $result->fields['tema'];
			$promulgacion = $result->fields['fe_promulga'];
			$publicacion = $result->fields['fe_publica'];
			$carga = $result->fields['fe_carga'];	
			$acor = armaAcordada($id,$numero,$tema,$promulgacion,$publicacion,$carga);
			$acordada = '<div align="center" style="padding-right:1%; margin:2%; ">';
			$acordada.= $acor."<br></div><hr>";
	}else{}	
	$db->Close;
	echo $cant."@@".bien($acordada);
}
	
	
if($funcion=="modificaAco"){
	//numero; orden; publicacion; tema; promulgacion;
	
	if($orden!="0"){$numero.= " ".$orden; }//echo $numero;
	$pub = explode("/",$publicacion);
	$pu = $pub[2].$pub[1].$pub[0]; //echo $pu;	
	if($promulgacion!=""){
		$pro = explode("/",$promulgacion);
		$pr = $pro[2].$pro[1].$pro[0];
	}
	$alta = date('YmdHis');
	//$texto =removeEvilTags($texto);
	$query = "UPDATE bib_acordadas SET numero = '$numero',";
	$query.= "fe_promulga = '$pr',";
	$query.= "fe_publica = '$pu',";
	$query.= "tema = '$tema' ";
	$query.= "WHERE id_acordada = '$id'"; //echo "\n".$query."\n"; exit;
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	$registros = $db->Affected_Rows(); 
	echo $registros;	
}

function armaAcordada($id,$numero,$tema,$promulgacion,$publicacion,$carga){
	$normal = 5;
	$archivo = "";
	$numc = ""; //numero completado con ceros
	$largo = 0;
	$link="";
	$clase = "Acordada: "; $Num = array();
	
	$pos = strpos($numero,' ');
	if($pos === false){
		$clase = "Acordada: ";
		$archivo = "ac";
		$largo = strlen($numero); 
	}else{//($pos === false)
		$Num = explode(" ", $numero);
		$largo = strlen($Num[0]);
		if($Num[1] == "rp"){$clase = "RESOLUCION DE PRESIDENCIA "; $numero = $Num[0]; $archivo = "rp";}
		if($Num[1] == "rf"){$clase = "M.P.FISCAL "; $numero = $Num[0]; $archivo = "rf"; }	
		if($Num[1] == "rd"){$clase = "M.P.DEFENSA "; $numero = $Num[0]; $archivo = "rd"; }		
		if($Num[1] == "bis" OR $Num[1] == "ter" OR $Num[1] == "cuar"){$archivo = "ac"; }
		//print_r($Num);
	}//($pos === false)

	for($i=0; $i<$normal-$largo; $i++){$numc.= "0"; }
	$numc.= $numero;
	$archivo.= $numc;

	$nu = "<span class='resp_num'>".$clase."</span>";	
	$nu.= "<span class='resp_num'> ".$numero."</span>";		
	
	if($promulgacion!="0000-00-00" AND $promulgacion!=""){
		$pro = "<span class='gris'>Fecha Promulgaci&oacute;n:</span>";
		$pro.= "<span class='resp'> ".date('d/m/Y',strtotime($promulgacion))."</span>";							
	}else{$pro="";}
	
	if($publicacion!="0000-00-00" AND $publicacion!=""){
			$pub = "<span class='gris'>Fecha Publicaci&oacute;n:</span>";
			$pub.= "<span class='resp'> ".date('d/m/Y',strtotime($publicacion))."</span>";			
	}else{$pub="";}
	
	if($pro!=""){
		$pro = "<br>".$pro;
		if($pub!=""){$pro.= "   -   ".$pub;}		
	}else{
		if($pub!=""){$pro = "<br>".$pub;}			
	}
				
	$te = "<span class='gris'>Tema:</span><br>";	
	$te.= "<span class='resp_tema'>".$tema."</span>";
	$fila = "<div style='padding:10px 5px; text-align:justify'>";
	$fila.= $nu.$pro."<br>".$te;
	$dir = "../../../../biblioteca/interno/ac/textos/";
	//print_r($dir.$archivo.".*"); exit;
	$es = glob($dir.$archivo.".*"); //print_r($es); exit;
	if(count($es)==1){
		$link = "<div style='text-align:right; padding:5px;'><a href='".$es[0]."' target='_blank'>Ver</a></div>"; 
	}
	$fila.= $link."</div>"; 	
	return $fila;
}

function linkBorrar($id){
	$link = "<div id='esLk'><a href='javascript:borraAcordada(".$id.")'>Eliminar</a></div><br>";	
	return $link;
}

function linkEditar($id){
	$link = "<div id='esLk'><a href='javascript:editaAcordada(".$id.")'>Modificar</a></div><br>";	
	return $link;
}




?>
<?php
/*
//Modificar Doctrina
if($funcion=="modificaDoct"){
	//fecha,titulo,autor,fuente,texto
	//echo "ENTRO";
	$doc_titulo = strtoupper($doc_titulo);
	$fe = explode("/",$fecha);
	$alta = date('YmdHis');
	$texto =removeEvilTags($texto);
	$texto =normalUtf8($texto);
	//$texto =  preg_replace('<P class=MsoNormal>&nbsp;</P>',' ',$texto);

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
				//$titulo = bien($titulo);	
				$titulo = "<li><strong>".strtoupper($titulo)."</strong><br>";
				$autor = $rDoctrina->fields['doc_autor'];
				//$autor = bien($autor);
				$autor = strtolower($autor);
				$autor = "<span style='color:#666666; font-weight:bold;' >".ucwords($autor)."</span><br>";
				$fuente = $rDoctrina->fields['doc_fuente'];
				$fuente = bien($fuente);
				$fuente = "<span style='color:#999999;' >Fuente: ".$fuente."</span><br>";
				$link = "<a href='javascript:abrirDoct(".$id.")'>Texto Completo</a></li><br>";
				
				$mostrar .= $titulo.$autor.$fuente.$link;
				$rDoctrina->MoveNext();
			}//end while (!$rDoctrina->EOF)
			$inicio="<ul>";
			$fin="</ul>";
			echo "<span style='font-size:medium; font-weight:bold; text-decoration:underline;' >DOCTRINA<br></span>".$inicio.$mostrar.$fin;
			//echo bien($m);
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
			//$titulo = bien($titulo);
			$titulo = "<li><strong>".strtoupper($titulo)."</strong><br>";
			$autor = $result->fields['doc_autor'];
			$autor = bien($autor);
			$autor = strtolower($autor);
			$autor = "<span style='color:#666666; font-weight:bold;' >-Por: ".ucwords($autor)."</span><br>";
			$fuente = $result->fields['doc_fuente'];
			//$fuente = bien($fuente);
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
	echo bien($datos."@".$texto);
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
				//$titulo = bien($titulo);					
				$titulo = "<strong>".strtoupper($titulo)."</strong>";
				
				$autor = $result->fields['doc_autor'];
				//$autor=bien($autor);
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
	echo bien($tabla);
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
				//$titulo = bien($titulo);
				$titulo = "<strong>".strtoupper($titulo)."</strong>";
				$autor = $result->fields['doc_autor'];
				//$autor = bien($autor);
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
	echo bien($tabla);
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
*/
?>