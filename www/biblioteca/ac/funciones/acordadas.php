<?php
include("../../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
include("basicas.php"); 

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
if($funcion=="buscarAco"){

	//tipo - numero - orden - tema - aaaa
	$t=""; $mas=0;
	$sql = "SELECT * FROM bib_acordadas ";
	$sql.= "WHERE id_acordada > 0 ";
	
	if($orden=="0"){$orden=""; }
	else{$orden= " " .$orden; }
	//echo " orden: ". $orden;
	switch($tipo){		
		case "0": $t=""; break;		
		case "acordada": $t=""; break;
		case "gcivil": $t=" ug"; break;
		case "gpenal": $t=" gp"; break;
		case "mpd": $t=" rd"; break;
		case "mpf": $t=" rf"; break;
		case "rpresidencia": $t=" rp"; break;
		//default: $numero = "%"; $t=""; 				
	}//switch			
	
	$numero = trim($numero);
	if($numero==""){
		if($tipo=="acordada"){
			if($orden==""){$sql.= "AND numero > 0 AND numero < 30000 ";  }
			else{$sql.= "AND numero LIKE '%".$orden."' ";  }
			$mas=0;
		}else{$mas=1; }
	}else{$mas=1; }//($numero=="")
	//echo " numero: ".$numero." t: ".$t;
	if($mas==1){
		if($numero==""){$numero="%"; }
		$sql.= "AND numero LIKE '".$numero.$t.$orden."' ";	
	}//$mas==1
	
	if($tema!=""){
		$Te = explode(" ",$tema);
		$long = count($Te);
		$sqlTema="";
		$i=0;
		for($i=0;$i<$long;$i++){
			$sqlTema.= "AND tema LIKE '%".$Te[$i]."%' "; 			
		}//for	
		$sql.= $sqlTema;
	}//($tema!="")
	
	
	if($aaaa!=""){
		$sql.= "AND YEAR(bib_acordadas.fe_publica) = '".$aaaa."' ";
	}
	
	$sql.= "ORDER BY bib_acordadas.fe_publica DESC ";
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount();
	//echo "sql: ".$sql;
	$acordada = "";
	if($can > 0){
		while (!$res->EOF){
			$id= $res->fields['id_acordada'];
			$numero = $res->fields['numero']; 
			$tema = $res->fields['tema']; //echo $tema; exit;
			//$promulgacion = $result->fields['fe_promulga'];
			//$publicacion = $result->fields['fe_publica'];
			$fecha = $res->fields['fe_publica'];
			$carga = $res->fields['fe_carga'];	
			//$acor = armaAcordada($id,$numero,$tema,$promulgacion,$publicacion,$carga);
			//$acor = armaAcordada($id,$numero,$tema,$fecha);
			//$acordada.= $acor."<br><hr>";
			
			/////
			$normal = 5;
			$numc = ""; //numero completado con ceros
			$largo = 0;
			$ord=""; //$orden
			$cla=""; //$clase
			$num=""; //$numero
			$tem=""; //$tema
			$pos = strpos($numero,' ');//echo $pos; exit;
			
			if($pos === false){
				$cla = "ACORDADA";
				$archivo = "ac";
				$largo = strlen($numero); 
				$num = $numero;
			}else{//($pos === false)
				$cla="";
				$Num = explode(" ", $numero);
				$largo = strlen($Num[0]);
				
				if($Num[1] == "ug"){
					$cla = "UNIDAD DE GESTION Y CONTROL"; $num= $Num[0]; 
					$archivo = "ug";
				}
		
				if($Num[1] == "rp"){
					$cla = "RESOLUCION DE PRESIDENCIA"; $numm = $Num[0]; 
					$archivo = "rp";
				}
				if($Num[1] == "rf"){
					$cla = "M.P.FISCAL"; $num = $Num[0]; 
					$archivo = "rf";			
				}
				
				if($Num[1] == "rd"){
					$cla = "M.P.DEFENSA"; $num = $Num[0]; 
					$archivo = "rD";			
				}
				if($Num[1] == "bis" OR $Num[1] == "ter" OR $Num[1] == "cuar"){
					$archivo = "ac";
					if($Num[1] == "bis"){$ord="b"; }
				}
				//print_r($Num);
			}//($pos === false)
			for($i=0; $i<$normal-$largo; $i++){$numc.= "0"; }
		
			//$numc.= $numero; 
			//$archivo.= $numc;
			
			//$acordada.=" numc ".$numc."<br>";
			
			$fec = date('d/m/Y',strtotime($fecha));
			$tem = $tema;
	
	
			$dir = "../../../biblioteca/interno/ac/textos/";
			//echo get_absolute_path($dir); exit;	
			//echo realpath($dir); exit;
			//print_r(pathinfo($dir)); exit;
			//echo $dir."<br>";
			//var_dump(is_file($dir)) . "<br>"; 
			//$es = is_file($dir); echo $es; exit;
			//echo $dir.$archivo.$numero; exit;
			$ruta=$dir.$archivo.$numc.$num.$ord.".*";
			//$es = glob($dir.$archivo.$numero.$ord.".*"); //print_r($es); exit;
			
			$es = glob($ruta); //print_r($es); exit;
			
			
			
			
			//echo $_SERVER['HTTP_HOST'].dirname($es[0]); exit;
			//print_r($es); 
			//echo get_absolute_path($dir.$arhivo);
			//echo count($es);
			//exit;
			$link="";
			//var_dump(get_absolute_path($es[0])); exit;
	
			if(count($es)==1){
				//echo $es[0]; exit;
				//echo realpath($es[0]); exit;
				$link = "<div style='text-align:right; padding:5px;'><a href='".$es[0]."' target='_blank'>Texto</a></div>"; 
			}
			//echo $numero; exit;
			/*foreach (glob($dir) as $pdf) {
				//echo $pdf." - Tamaño: " . filesize($pdf) . "<br>";
				
			}
			echo $link; exit;*/
			
			$acordada.="<hr><b>".$cla."</b> ";
			if($archivo != "ac" AND $archivo != "rp"){$acordada.="<b> - Res. </b>"; }
			if($num!=""){$acordada.="<b>Nº </b>"; }
			$acordada.="<b>".$num."</b><br><label>Fecha:</label> ".$fec.'<br>'.$tem.'<br>'.$link.'<hr>';
			
			////
			$res->MoveNext();
		}
	}
	//$db->Close;
	echo $can."@@".$acordada;
}
/*
if($funcion=="buscarTodo"){
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	$query = "SELECT * FROM bib_acordadas "; 
	$query.= "ORDER BY fe_publica DESC"; //echo $query; exit;
	$result = $db->Execute($query) or die("Error en consulta: $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount();
	$acordada = "";
	if($cant > 0){
		while (!$result->EOF){
			$id= $result->fields['id_acordada'];
			$numero = $result->fields['numero'];
			$tema = $result->fields['tema'];
			$promulgacion = $result->fields['fe_promulga'];
			$publicacion = $result->fields['fe_publica'];
			$carga = $result->fields['fe_carga'];	
			$acordada.='id: '.$id.'<br>numero: '.$numero;
			//$acor = armaAcordada($id,$numero,$tema,$promulgacion,$publicacion,$carga);
			//$acor = armaAcordada($id,$numero,$tema,$promulgacion,$publicacion,$carga);
			//$acordada.= $acor."<br><hr>";
			$result->MoveNext();
		}
	}
	$db->Close;
	//echo $cant."@@".bien($acordada);
	echo $cant."@@".$acordada;
}

*/
function armaAcordada($id,$numero,$tema,$fecha){ //armaAcordada($id,$numero,$tema,$promulgacion,$publicacion,$carga)
	$normal = 5;
	$archivo = "";
	$numero = trim($numero);
	$numc = ""; //numero completado con ceros
	$largo = 0;
	$clase = "Acordada: "; $Num = array();	
	$pos = strpos($numero,' ');
	//echo $pos; exit;
	if($pos === false){
		$clase = "Acordada: ";
		$archivo = "ac";
		$largo = strlen($numero); 
	}else{//($pos === false)
		$Num = explode(" ", $numero);
		$largo = strlen($Num[0]);
		
		if($Num[1] == "ug"){
			$clase = "UNIDAD DE GESTION Y CONTROL&nbsp;&nbsp;"; $numero = $Num[0]; 
			$archivo = "ug";
		}

		if($Num[1] == "rp"){
			$clase = "RESOLUCION DE PRESIDENCIA&nbsp;&nbsp;"; $numero = $Num[0]; 
			$archivo = "rp";
		}
		if($Num[1] == "rf"){
			$clase = "M.P.FISCAL&nbsp;&nbsp;"; $numero = $Num[0]; 
			$archivo = "rf";			
		}
		
		if($Num[1] == "rd"){
			$clase = "M.P.DEFENSA&nbsp;&nbsp;"; $numero = $Num[0]; 
			$archivo = "rD";			
		}
		if($Num[1] == "bis" OR $Num[1] == "ter" OR $Num[1] == "cuar"){
			$archivo = "ac";
		}
		//print_r($Num);
	}//($pos === false)
	//echo $largo; 
	
	for($i=0; $i<$normal-$largo; $i++){$numc.= "0"; }
		
	$numc.= $numero;
	$archivo.= $numc;
	//echo $archivo; exit;
		
	$nu = "<span class='resp_num'>".$clase."</span>";
	$nu.= "<span class='resp_num'> ".$numero."</span>";		
	
	if($promulgacion!="0000-00-00"){
		$pro = "<span class='gris'>Fecha Promulgaci&oacute;n:</span>";
		$pro.= "<span class='resp'> ".date('d/m/Y',strtotime($promulgacion))."</span>";							
	}else{$pro="";}
	
	if($publicacion!="0000-00-00"){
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
	
	///PRUEBA
	//echo $numero; 
	//buscar si existe el texto completo
	//echo dirname($_SERVER['PHP_SELF']); exit;
	//echo $_SERVER['HTTP_HOST'].dirname($_SERVER['PHP_SELF']); exit;
	//echo $_SERVER['HTTP_HOST'].'<BR>'.dirname($_SERVER['PHP_SELF']); //exit;
	
	$dir = "../../../biblioteca/interno/ac/textos/";
	//echo get_absolute_path($dir); exit;	
	//echo realpath($dir); exit;
	//print_r(pathinfo($dir)); exit;
	//echo $dir."<br>";
	//var_dump(is_file($dir)) . "<br>"; 
	//$es = is_file($dir); echo $es; exit;
	$es = glob($dir.$archivo.".*");
	//echo $_SERVER['HTTP_HOST'].dirname($es[0]); exit;
	//print_r($es); 
	//echo get_absolute_path($dir.$arhivo);
	//echo count($es);
	//exit;
	$link="";
	//var_dump(get_absolute_path($es[0])); exit;
	
	if(count($es)==1){
		//echo $es[0]; exit;
		//echo realpath($es[0]); exit;
		$link = "<div style='text-align:right; padding:5px;'><a href='".$es[0]."' target='_blank'>Ver</a></div>"; 
	}
	//echo $numero; exit;
	/*foreach (glob($dir) as $pdf) {
    	//echo $pdf." - Tamaño: " . filesize($pdf) . "<br>";
		
	}
	echo $link; exit;*/
	//
	$fila.= $link."</div>"; 
	
	//FIN PRUEBA
	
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

 function get_absolute_path($path) {
        $path = str_replace(array('/', '\\'), DIRECTORY_SEPARATOR, $path);
        $parts = array_filter(explode(DIRECTORY_SEPARATOR, $path), 'strlen');
        $absolutes = array();
        foreach ($parts as $part) {
            if ('.' == $part) continue;
            if ('..' == $part) {
                array_pop($absolutes);
            } else {
                $absolutes[] = $part;
            }
        }
        return implode(DIRECTORY_SEPARATOR, $absolutes);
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