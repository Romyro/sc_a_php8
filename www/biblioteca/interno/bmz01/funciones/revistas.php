<?php  error_reporting(E_ALL);
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
$db = NewADOConnection("mysql"); 
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
header('Content-Type: text/html; charset=ISO-8859-1'); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar al Sevidor MySQL!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor); //echo $clave." = ".$valor."\n";
}//exit;
?>
<?php
$A = array('á','é','í','ó','ö','ú','ü','Á','É','Í','Ó','Ö','Ú','Ü');
$S = array('a','e','i','o','o','u','u','A','E','I','O','O','U','U');
//$cadena = str_replace($A,$S,$cadena);	

if($funcion=="abmT"){
	
	if($accion=="actualizar"){
		$sql = "UPDATE unidades SET revista = '".trim($revista)."' ";
		$sql.= "WHERE mfn LIKE '".trim($mfn)."' "; //echo $sql; //exit;		
		$res = $db->Execute($sql) or die("Error:  $sql. " . $db->ErrorMsg());
		$afe = $db->Affected_Rows(); 	
		echo $afe; exit;
	}//($accion=="actualizar")
}


if($funcion=="busca"){
	$unidad = "";
	$temario = "";
	$visibilidad = "none";
	$can=0;
	if($accion=="listar"){
		$inv = $inventario;
		$sql = "SELECT * FROM unidades WHERE inventario LIKE '".$inv."' ";
		$sql.= "AND titulo NOT LIKE '' ";
		$sql.= "ORDER BY pagina ";
		$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
		$can = $res->RecordCount(); //echo $can; exit;
		if($can==0){echo ""; exit; }		
		
		while(!$res->EOF){			
			$mfn=""; $inventario=""; $autor=""; $titulo=""; $editorial=""; $aaaa=""; $tomo="";
			$revista=""; $ubicacion=""; $tema=""; $pagina=""; $observaciones="";
			$repetido=""; $relaciona=""; $paginas=""; $observacion=""; $edicion="";
			$tipo="";
			if(isset($res->fields['mfn'])){$mfn = $res->fields['mfn']; }					
			if(isset($res->fields['inventario'])){$inventario = $res->fields['inventario']; }								
			if(isset($res->fields['autor'])){$autor = $res->fields['autor']; }								
			if(isset($res->fields['titulo'])){$titulo = $res->fields['titulo']; }								
			if(isset($res->fields['editorial'])){$editorial = $res->fields['editorial']; }					
			if(isset($res->fields['aaaa'])){$aaaa = $res->fields['aaaa']; }					
			if(isset($res->fields['tomo'])){$tomo = $res->fields['tomo']; }					
			if(isset($res->fields['revista'])){$revista = $res->fields['revista']; }
			if(isset($res->fields['ubicacion'])){$ubicacion = $res->fields['ubicacion']; }					
			if(isset($res->fields['tema_referencia'])){$tema = $res->fields['tema_referencia']; }				
			if(isset($res->fields['pagina'])){$pagina = $res->fields['pagina']; }			
			if(isset($res->fields['observaciones'])){$observaciones = $res->fields['observaciones']; }	
			if(isset($res->fields['repetido'])){$repetido = $res->fields['repetido']; }	
			if(isset($res->fields['relaciona'])){$relaciona = $res->fields['relaciona']; }
			if(isset($res->fields['paginas'])){$paginas = $res->fields['paginas']; }
			if(isset($res->fields['observacion'])){$observacion = $res->fields['observacion']; }
			if(isset($res->fields['observaciones'])){$observaciones = $res->fields['observaciones']; }
			if(isset($res->fields['edicion'])){$edicion = $res->fields['edicion']; }
			
			//** UNIDAD
			if($pagina==0 OR $pagina==""){
				if($ubicacion=="R"){$tipo="REVISTA"; }
				else{$tipo="LIBRO"; }				
				$unidad.= '<div id="unidad" class="subcolumns bordes"><div class="c100l"><div class="subl">';
				$unidad.= '<div class="dato tipo">'.$tipo.'</div>';
				$unidad.= '<div class="dato titu">'.$titulo.'</div>';
				if($autor!=""){$unidad.= '<div class="dato"><label>Autor: </label>'.$autor.'</div>'; }
				if($tema!=""){$unidad.= '<div class="dato"><label>tema: </label>'.$tema.'</div>'; }
				if($observacion!=""){$unidad.= '<div class="dato"><label>Observación: </label>'.$observacion.'</div>'; }
				$unidad.= '<div class="dato renglon">';
				$unidad.= '<label>Inv.: </label>'.$inventario.' | ';
				if($aaaa!=""){$unidad.= '<label>A&ntilde;o: </label>'.$aaaa.' | '; }
				$unidad.= '<label>Editorial: </label>'.$editorial.' | '; 
				if($tomo!=""){$unidad.= '<label>Tomo: </label>'.$tomo.' | '; }
				if($revista!=""){$unidad.= '<label>Revista: </label>'.$revista.' | '; }
				if($edicion!="" AND $edicion!=0){$unidad.= '<label>Edici&oacute;n: </label>'.$edicion.' | '; }
				if($paginas!="" AND $paginas!=0){$unidad.= '<label>P&aacute;gs.: </label>'.$paginas.' | '; }
				if($ubicacion=="R"){$unidad.= '<label>Ubica.: </label> Sala de Lectura'; }
				else{$unidad.= '<label>Ubica.: </label>'.$ubicacion; }
				$unidad.= '</div>'; //class="renglon
				$unidad.= '<div class="dato dere">';
				$unidad.= '<a onclick="agregaTema(\''.$inventario.'\')">Agregar Tema</a>';
				$unidad.= '</div>'; //class="dato enlace"
				$unidad.= '</div></div></div>';
			}//($pagina==0 OR $pagina=="")
						
			//** Temario
			if($pagina>0){			
				$temario.= '<div class="subcolumns bordes">';
				$temario.= '<div class="c80l">';
				$temario.= '<div class="dato"><b>'.$titulo.'</b></div>';
				if($tema!=""){$temario.= '<div class="dato"><label>Tema: </label>'.$tema.'</div>'; }
				$temario.= '<div class="dato"><label>Autor: </label>'.$autor.'</div>';
				$temario.= '<br><b>'.$revista.'</b>';
				$temario.= '</div>';				
				$temario.= '<div class="c05l"><div class="subc"><b>'.$pagina.'</b></div></div>';
				$temario.= '<div class="c15r"><div class="subc">';
				//$temario.= '<label id="lab_'.$mfn.'"></label>';
				$temario.= '<input id="mfn_'.$mfn.'" value="'.$revista.'" type="text" ';
				if($revista==""){
					//$temario.= 'onkeypress="saltaT(event)" ';
					$temario.= 'onkeyup="actualT(event,\''.$inventario.'\')" ';
					
				}else{$temario.= 'disabled'; }
				$temario.= '  >';
				$temario.= '<label id="lab_'.$mfn.'"></label>';
				$temario.= '</div></div>';				
				$temario.= '</div>';			
			}						
			$res->MoveNext();	
		}//while
		
	}//($accion=="listar")
	if($temario!=""){
		$temario = '<div id="temas">'.$temario.'</div>'; 
		$visibilidad = "block";
	}else{$visibilidad = "none";}
	
	$encabezaT = '<div id="encabezaT" class="subcolumns bordes" style="display:'.$visibilidad.';">'; 
	$encabezaT.= '<div class="c80l"><div class="subc">.</div></div>';
	$encabezaT.= '<div class="c05l"><div class="subc"><label><b>P&aacute;gina</b></label></div></div>';
	$encabezaT.= '<div class="c15r"><div class="subc"><label><b>Revista</b></label></div></div>';
	$encabezaT.= '</div>';
	
	$neoTema = '<div id="neoTema" class="subcolumns bordes" style="display:none;">
		<div class="c100l">
			<div class="cuadroNeoT">							
				<div class="subcolumns">
					<div class="c45l"><label>P&aacute;gina</label><br>
						<input type="text" id="pagina" ></div>
					<div class="c45l"><label>Revista</label><br>
						<input type="text" id="revista" ></div>
					<div class="c10r"><div class="subl"><input onClick=\'borraPR()\' type="button" value=" x " class="boton" ></div></div>
				</div>				
				<div class="subcolumns">
					<div class="c90l"><label>Tema: </label><br>
						<textarea id="tituloT" name="tituloT"></textarea></div>
					<div class="c10r"><div class="subl"><input onClick=\'borra("tituloT")\' value=" x " class="boton" type="button"></div></div>					
				</div>
				<div class="subcolumns">
					<div class="c45l"><label>Apellido</label><br>
						<input type="text" id="apellidoT" name="apellidoT"> 
					</div>					
					<div class="c45l"><label>Nombre</label><br>
						<input type="text" id="nombreT" name="nombreT"> 
					</div>
					<div class="c10r"><div class="subl">
						<input type="button" onClick="agregaAut(\'tem\')" value=" + " class="boton" >						
					</div></div>
				</div>				
				<div id="autorT"></div>
				<div class="subcolumns">
					<div class="c90l"><label>Tema de Referencia</label><br>
						<textarea id="temaRef" rows="1" cols=""></textarea></div>
					<div class="c10r"><div class="subl"><input onClick=\'borra("temaRef")\' type="button" value=" x " class="boton" ></div></div>
				</div>							
				<div class="subcolumns">
					<div class="c90l"><label>Observaciones</label><br>
						<textarea id="observacionesT" rows="1" cols=""></textarea></div>	
					<div class="c10r"><div class="subl"><input onClick=\'borra("observacionesT")\' type="button" value=" x " class="boton" ></div></div>
				</div>				
				<div class="subcolumns">
					<div class="c90l"><div class="subc"><br>
						<input id="b_grabaT" type="button" value="Grabar" onClick="validaT()">
						<input id="b_limpiaT" type="button" value="Limpiar" onClick="limpiaT()">
						<input id="b_cancelaT" type="button" value="Cancelar" onClick="canceT(\''.$inventario.'\')">
					</div></div>
					<div class="c10r">&nbsp;</div>
				</div>
			</div>
		</div>
	</div>';
	
	echo $unidad.$encabezaT.$neoTema.$temario; exit;
}









//*****************************************************************************************
//** FUNCION FILTROS
//*****************************************************************************************
/*
if($funcion=="filtros"){
// *** Filtro "tipo" ***
	$opT = '<label>Tipo</label><br>';
	$opT.= '<select id="tipo" onChange="listar()"><option value="T">Todos</option>';
	$opT.= '<option value="L">Libro</option><option value="R">Revista</option><option value="C">Ley</option></select>'; //C=códigos y todas las leyes

//*** Filtro "editorial" ***
	$opE = '<label>Editorial</label><br>';
	$opE.= '<select id="editorial" onChange="listar()"><option value="T">Todas</option>';
	$opE.= '</select>'; //echo $opE; exit;

//*** Filtro "Año" ***
	$opA = '<label>A&ntilde;o</label><br><select id="aaaa" onChange="listar()">';
	$opA.= '<option value="T">Todos</option></select>'; 

//*** Filtro "Mes" ***
	$opM = '<label>Mes</label><br><select id="mes" onChange="listar()"><option value="T">Todos</option>';
	$opM.= '</select>'; //echo $opM; exit;

//*** Filtro "Inventario" ***
	$opI = '<label>Inv</label><br><select id="inventario" onChange="listar()">';
	$opI.= '<option value="T">Todos</option></select>'; 
	
//*** Filtro "Titulo" ***
	$opTi = '<label>T&iacute;tulo</label><br>';
	$opTi.= '<select id="titulo" onChange="listar()"><option value="T">Todos</option>';
	$opTi.= '</select>'; 
	
//*** Filtro "Autor" ***
	$opAu = '<label>Autor/s</label><br>';
	$opTi.= '<select id="autor" onChange="listar()"><option value="T">Todos</option>';
	$opTi.= '</select>'; 
	
//*** Salida ***
	$f = '<div class="subcolumns">';
	$f.= '<div class="c10l"><div class="hi">'.$opT.'</div></div>';
	$f.= '<div class="c10l"><div class="hi">'.$opA.'</div></div>';
	$f.= '<div class="c10l"><div class="hi">'.$opM.'</div></div>';
	$f.= '<div class="c10l"><div class="hi">'.$opE.'</div></div>';
	$f.= '<div class="c10l"><div class="hi">'.$opI.'</div></div>';
	$f.= '<div class="c25l"><div class="hi">'.$opTi.'</div></div>';
	$f.= '<div class="c25r"><div class="hi">'.$opAu.'</div></div></div>';
	$f.= '<!--subcolumns-->';
	echo $f; exit;
}

//*****************************************************************************************
//** FUNCION LISTAR
//*****************************************************************************************

if($funcion=="listar"){	
	$datos = ""; $li = ""; $duplicado=false;
	$Tipo = array(); $Editorial = array(); $Aaaa = array(); $Mes = array(); 
	$Titulo = array(); $Autor = array();
	
	$sql = "SELECT axo_ejemplares.*, axo_unidades.id_unidad, axo_unidades.inventario AS invD, axo_unidades.ubicacion FROM axo_ejemplares ";
	$sql.= "LEFT Join axo_unidades ON axo_ejemplares.id_ejemplar = axo_unidades.id_ejemplar "; 

	if(trim(strtoupper($tipo))=="T"){$sql.= "WHERE tipo NOT LIKE '' "; }
	if(trim(strtoupper($tipo))=="L"){$sql.= "WHERE tipo LIKE 'Lib%' "; }
	if(trim(strtoupper($tipo))=="R"){$sql.= "WHERE tipo LIKE 'Rev%' "; }
	if(trim(strtoupper($tipo))=="C"){$sql.= "WHERE tipo LIKE 'Ley%' "; } //C=Códigos y leyes
	if(trim(strtoupper($editorial))!="T"){$sql.= "AND editorial LIKE '".$editorial."' "; }
	if(trim(strtoupper($aaaa))!="T"){$sql.= "AND aaaa LIKE '".$aaaa."' "; }	
	if(trim(strtoupper($inventario))!="T"){
		$sql.= "AND (axo_ejemplares.inventario LIKE '".$inventario."' OR axo_unidades.inventario LIKE '".$inventario." ') "; 
	}	
	if(trim(strtoupper($titulo))!="T"){$sql.= "AND titulo LIKE '".$titulo."' "; }		
	
	if($autor==""){$sql.= "AND (autor LIKE '' OR autor IS NULL) "; }
	else{if(trim(strtoupper($autor))!="T"){$sql.= "AND autor LIKE '%".$autor."%' "; } }
	
	if($mes==""){$sql.= "AND (mes LIKE '' OR mes IS NULL) "; }
	else{if(trim(strtoupper($mes))!="T"){$sql.= "AND mes LIKE '".$mes."' "; } }
	
	$sql.= "ORDER BY axo_ejemplares.inventario DESC "; //echo $sql; exit;
	
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	if($can==0){exit; }
		
	$li = '<div class="subcolumns encabezado">';
	$li.= '<div class="c10l"><div class="hi">Tipo</div></div>';
	$li.= '<div class="c05l"><div class="hc">A&ntilde;o</div></div>';
	$li.= '<div class="c05l"><div class="hc">Mes</div></div>';
	$li.= '<div class="c20l"><div class="hi">Editorial</div></div>';
	$li.= '<div class="c10l"><div class="hi">Inv.</div></div>';
	$li.= '<div class="c50r"><div class="hd">Coincidencias: '.$can.'&nbsp;&nbsp;&nbsp;</div></div>';
	$li.= '</div>'; //echo $li; exit;		
	
	$opI = '<select id="inventario" onChange="listar()"><option value="T">Todos</option>';
	
	while(!$res->EOF){			
		// axo_ejemplares: id_ejemplar, inventario, tipo, tomo, revista, titulo, tema, autor, 
		// editorial, aaaa, paginas, unidades, isbn, invenMZ, ej_observaciones, ej_fealta, $invD, id_unidad
		$idE=""; $tipo=""; $tomo=""; $revista=""; $titulo=""; $tema=""; $autor=""; $ubicaE=""; 
		$editorial=""; $aaaa=""; $paginas=" "; $unidades=""; $isbn=" "; $invenMz=" ";
		$obs=""; $idR=" "; $mes=""; $inventario=""; $invD=""; $idU="";
		if(isset($res->fields['inventario'])){$inventario = $res->fields['inventario']; } 
		if(isset($res->fields['invD'])){$invD = $res->fields['invD']; } //duplicado
		if(isset($res->fields['id_unidad'])){$idU = $res->fields['id_unidad']; } //duplicado
		if(isset($res->fields['id_ejemplar'])){$idE = $res->fields['id_ejemplar']; }		
		if(isset($res->fields['tipo'])){$tipo = $res->fields['tipo']; }
		if(isset($res->fields['tomo'])){$tomo = trim($res->fields['tomo']); }
		if(isset($res->fields['revista'])){$revista = trim($res->fields['revista']); }
		if(isset($res->fields['titulo'])){$titulo = trim($res->fields['titulo']); }
		if(isset($res->fields['tema'])){$tema = trim($res->fields['tema']); }
		$autor = $res->fields['autor']; 
		if(isset($res->fields['ubica'])){$ubicaE = trim($res->fields['ubica']); }
		if(isset($res->fields['editorial'])){$editorial = trim($res->fields['editorial']); }
		if(isset($res->fields['aaaa'])){$aaaa = trim($res->fields['aaaa']); } //echo $aaaa; exit;
		if(isset($res->fields['paginas'])){$paginas = trim($res->fields['paginas']); }
		if(isset($res->fields['unidades'])){$unidades = trim($res->fields['unidades']); }
		if(isset($res->fields['isbn'])){$isbn = trim($res->fields['isbn']); }		
		if(isset($res->fields['invenMZ'])){$invenMZ = trim($res->fields['invenMZ']); }
		if(isset($res->fields['ej_observaciones'])){$obs = trim($res->fields['ej_observaciones']); }
		if(isset($res->fields['idR'])){$idR = $res->fields['idR']; }		
		$mes = $res->fields['mes'];
		
//*** Tipo
		$li.= '<div class="subcolumns">';
		$li.= '<div class="c10l"><div class="hc">'.$tipo;
		if($tomo!="" AND $tipo=="Revista"){$li.='<br>'.$tomo; }
		if($tomo!="" AND $tipo=="Libro"){$li.='<br>Tomo: '.$tomo; }		
		$li.= '</div></div>';
		
		if($tipo=="Ley"){$tipo="Codigo"; }
		if(in_array(substr($tipo,0,1),$Tipo,true)) {}
		else{array_push($Tipo,substr($tipo,0,1));}
//*** Año		
		if(in_array($aaaa,$Aaaa,true)){//echo "si esta"; 
		}
		else{array_push($Aaaa,$aaaa); }
		$li.= '<div class="c05l"><div class="hc">'.$aaaa.'</div></div>';
//*** Mes
		if(is_null($mes) == true){$mes="";}
		if($mes!="13"){
			if(in_array($mes,$Mes,true)){//echo "si esta"; 
			}
			else{array_push($Mes, $mes);}
		}else{$mes=" "; }
		$li.= '<div class="c05l"><div class="hc">'.$mes.'</div></div>';
//*** Editorial		
		if(trim($editorial)!=""){
			if(in_array($editorial,$Editorial,true)){//echo "si esta"; 
			}
			else{array_push($Editorial, $editorial);}
		}else{$editorial=" "; }
		$li.= '<div class="c20l"><div class="hi">'.$editorial.'</div></div>';
//*** Inventario
		$li.= '<div class="c10l"><div class="hi"><b>';
		if($invD!=""){
			if($invD!=$inventario){
				$li.= $invD; 
				$duplicado = true; 
				$opI.='<option value="'.$invD.'">'.$invD.'</option>';
			}
			if($invD==$inventario){
				$li.= $inventario; 
				$duplicado=false; 				
				$opI.='<option value="'.$inventario.'">'.$inventario.'</option>';
			}
		}else{
			$li.= $inventario; 
			$duplicado=false;		
			$opI.='<option value="'.$inventario.'">'.$inventario.'</option>';
		}
		$li.= '</b></div></div>';
		
		$li.= '<div class="c50r"><div class="hi">';
//*** Duplicado		
		if($duplicado==true){$datos = '<label>Duplicado de Inv. '.$inventario.'</label><br>'; }
		else{$datos = ""; }
//*** Titulo
		if(trim($titulo)!=""){
			$datos.= strtoupper(str_replace($A,$S,trim($titulo))); 
			if(in_array($titulo,$Titulo,true)){//echo "si esta"; 
			}
			else{array_push($Titulo,$titulo); }
		}else{$datos.= ""; }
//*** Tema		
		if(trim($tema)!=""){
			if($datos==""){$datos = strtoupper(str_replace($A,$S,trim($tema)));}
			else{$datos.= '<br><label>Tema: </label>'.$tema; }
		}
//*** Autor		
		if(is_null($autor) == true){$autor=""; }
		if(trim($autor)!=""){
			$datos.= '<br><label>Autor/s: </label>'.$autor; 
			$autor = strtoupper(str_replace($A,$S,trim($autor))); 
			$pos = strpos($autor,";");
			if($pos !== false){
				$A = array();
				$A = explode(";",$autor);	
				for($ia=0;$ia<count($A);$ia++){
					$a = trim($A[$ia]);
					if(in_array($a,$Autor,true)){//echo "si esta"; 
					}
					else{array_push($Autor,$a); }					
				}//for
			}else{//($pos !== false)
				if(in_array($autor,$Autor,true)){//echo "si esta";
				}
				else{array_push($Autor,$autor); }					
			}//($pos !== false)			
		}//(trim($autor)!="")		
		if($autor==""){
			if(in_array($autor,$Autor,true)){//echo "si esta"; 
			}
			else{array_push($Autor,$autor); }					
		}//($autor=="")		
//*** Observaciones			
		if(trim($obs)!=""){$datos.= '<br><label>Observaciones: </label>'.$obs;}
//**		
		$li.= $datos;
		$li.= '</div></div>';		
		$li.= '</div><!--sucolumns-->';
			
		$res->MoveNext();			
	}//while(!$res->EOF)	
	$opI.='</select>';
	
//  FILTROS /
	sort($Tipo,SORT_STRING);
	sort($Editorial,SORT_STRING);
	sort($Aaaa,SORT_NUMERIC);	
	$Aaaa = array_reverse($Aaaa); //print_r($Aaaa); exit;
	sort($Mes,SORT_STRING);	
	sort($Titulo,SORT_STRING);
	sort($Autor,SORT_STRING);
	
	$opT = '<select id="tipo" onChange="listar()"><option value="T">Todos</option>';
	for($i=0;$i<count($Tipo);$i++){
		$opT.='<option value="'.$Tipo[$i].'">';
		if($Tipo[$i]=="L"){$opT.='Libro</option>'; }
		if($Tipo[$i]=="R"){$opT.='Revista</option>'; }
		if($Tipo[$i]=="C"){$opT.='Ley</option>'; }
	}
	$opT.= '</select>';
		
	$opE = '<select id="editorial" onChange="listar()"><option value="T">Todas</option>';
	for($i=0;$i<count($Editorial);$i++){
		$opE.='<option value="'.$Editorial[$i].'">'.$Editorial[$i].'</option>'; 
	}
	$opE.= '</select>';
		
	$opA = '<select id="aaaa" onChange="listar()"><option value="T">Todos</option>';
	for($i=0;$i<count($Aaaa);$i++){
		$opA.='<option value="'.$Aaaa[$i].'">'.$Aaaa[$i].'</option>'; 
	}
	$opA.= '</select>';
		
	$opM = '<select id="mes" onChange="listar()"><option value="T">Todos</option>';
	for($i=0;$i<count($Mes);$i++){$opM.='<option value="'.$Mes[$i].'">'.$Mes[$i].'</option>'; }
	$opM.= '</select>';
	
	$opTi = '<select id="titulo" onChange="listar()"><option value="T">Todos</option>';
	for($i=0;$i<count($Titulo);$i++){
		$opTi.='<option value="'.$Titulo[$i].'">'.$Titulo[$i].'</option>';
	}
	$opTi.= '</select>';
	
	$opAu = '<select id="autor" onChange="listar()"><option value="T">Todos</option>';
	for($i=0;$i<count($Autor);$i++){
		$opAu.='<option value="'.$Autor[$i].'">'.$Autor[$i].'</option>';
	}
	$opAu.= '</select>'; //echo $opAu;  exit;

		
//*** Salida ***
	$f = '<div id="sonFiltros" class="subcolumns">';
	$f.= '<div class="c10l"><div class="hi"><label>Tipo</label><br>'.$opT.'</div></div>';
	$f.= '<div class="c05l"><div class="hi"><label>A&ntilde;o</label><br>'.$opA.'</div></div>';
	$f.= '<div class="c05l"><div class="hi"><label>Mes</label></label><br>'.$opM.'</div></div>';
	$f.= '<div class="c20l"><div class="hi"><label>Editorial</label><br>'.$opE.'</div></div>';
	$f.= '<div class="c10l"><div class="hi"><label>Inventario</label><br>'.$opI.'</div></div>';
	$f.= '<div class="c25l"><div class="hi"><label>Titulo</label><br>'.$opTi.'</div></div>';
	$f.= '<div class="c25r"><div class="hi"><label>Autor/s</label><br>'.$opAu.'</div></div>';
	//$f.= '<div class="c50r"><div class="hd"><br>Coincidencias: '.$can.'</div></div>';
	$f.= '</div><!--subcolumns-->';
	//echo $f; exit;
	echo $f.$li;
}

//*****************************************************************************************
//** FUNCION FALTANTES: usar solamente para saber qué números de inventarios faltan. 
//** Declarar $funcion = faltantes
//*****************************************************************************************
//$funcion = faltantes
if($funcion=="faltantes"){
	$idEa=0; 
	$inva=0;
	$sql = "(SELECT id_ejemplar, inventario, titulo FROM axo_ejemplares) ";
	$sql.= "UNION ";
	$sql.= "(SELECT id_ejemplar, inventario, '' AS titulo FROM axo_unidades) ";
	$sql.= "ORDER BY 2 ";	//echo $sql; exit;
	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount();
		while(!$res->EOF){		
			$idE = $res->fields['id_ejemplar']; 
			$inv = $res->fields['inventario']; //echo "inva: ".$inva." inv: ".$inv."<br>";
			$tit = $res->fields['titulo'];
			$resta = $inv - $inva;
			if($resta!=1){//$f = "inva: ".$inva." inv: ".$inv."<br>";
				$f = 'id_ejemplar: '.$idE.' inventario: '.$inv.' titulo: '.$tit.'<hr>'; 
				echo $f; //exit;
			}
			$inva = $inv;
		$res->MoveNext();			
	}//while
	exit;
}
*/

?>
