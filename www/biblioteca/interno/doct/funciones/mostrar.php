<?php
include("../../adodb/adodb.inc.php"); 
include("../../adodb/adodb-pager.inc.php");
include('../../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 

?>
<?php

foreach($_POST AS $clave => $valor) {
	//${$clave} = $valor;
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}
//exit;
?>
<?php

if($funcion=="nada"){echo ""; }

// *************************************************************
// BUSCAR
// *************************************************************
if($funcion=="mostrar"){
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;
	
	$query = "SELECT * ";
	$query.= "FROM b_unidades ";
	if($campo=="inventario"){
		$query.= "WHERE inventario LIKE '".$valor."' ";
	}else{
		if($campo=="ubicacion"){
			$query.= "WHERE ubicacion LIKE '".$valor."' ";
		}
	}
	
	$result = $db->Execute($query) or die("Error: $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant; exit;
	
	$titulos = ""; $titulo = "";
	
	if($cant>0){
		$inventario = $result->fields['inventario'];	
		if($campo=="inventario"){
			$queT = "SELECT * FROM b_temas ";
			$queT.= "WHERE inventario LIKE '$inventario' ";
			$queT.= "AND pagina > 0 ";
			$queT.= "ORDER BY pagina ";
			$resT = $db->Execute($queT) or die("Error: $queT. " . $db->ErrorMsg());
			$canT = $resT->RecordCount(); //echo $canT; exit;
			if($canT > 0){
				
				
				
				
				
				
				
				
			}//($canT > 0)
			
		}//($campo=="inventario")
	
		
	
	
	
	
	
	
	
	
	
	
		$elTitulo=""; $encabezado="";
		if($cant > 1 AND $campo=="inventario"){
			$encabezado ='<div class="subcolumns coolsubcol">';
			$encabezado.='<div class="c09l"><div class="subcl"><h6>P&aacute;g.</h6></div></div>';
			$encabezado.='<div class="c35l"><div class="subcl"><h6>&nbsp;T&iacute;tulo</h6></div></div>';
			$encabezado.='<div class="c45l"><div class="subcl"><h6>&nbsp;&nbsp;Autor</h6></div></div>';
			$encabezado.='<div class="c10r"><div class="subc"><h6 style:"text-align:center;">Acci&oacute;n</h6></div></div>';
			$encabezado.='</div>'; //echo $losTemas;
		}else{//($cant > 1)
			$losTemas = "";
		}
		while(!$result->EOF){		
			$inventario = $result->fields['inventario'];			
			$ubicacion = $result->fields['ubicacion']; $ubicacion = trim($ubicacion);			
			$titulo = $result->fields['titulo']; $titulo = trim($titulo);
			if($titulo!=""){$titulo=strtoupper(sinacentos($titulo)); }			
			$autor = $result->fields['autor']; $autor = trim($autor);
			if($autor!=""){$autor = normalizar($autor); }
			else{$autor=" - ";}
			$editorial = $result->fields['editorial']; $editorial = trim($editorial);
			if($editorial!=""){$editorial= normalizar($editorial); }			
			else{$editorial=" - ";}
			$aaaa = $result->fields['aaaa']; 
			if($aaaa== 0 OR $aaaa==""){$aaaa = " - "; }			
			$tomo = $result->fields['tomo']; 
			if($tomo!=""){$tomo = trim($tomo); }
			else{$tomo=" - ";}
			if($tomo!=""){$tomo = normalizar($tomo);  }			
			$revista = $result->fields['revista']; $revista = trim($revista);
			if($revista!=""){$revista= normalizar($revista); }			
			else{$revista=" - ";}
			$pagina = $result->fields['pagina'];
			if($pagina==""){$pagina=" - "; }
			
						
			if($ubicacion!=""){
				$elTitulo.= '<div class="subcolumns coolsubcol">&nbsp;<br>'.$titulo.'<br>';
				$elTitulo.= '<span class="eti">Autor: </span>'.$autor." <br> ";
				$elTitulo.= '<span class="eti">Editorial: </span>'.$editorial." | ";
				$elTitulo.= '<span class="eti">A&ntilde;o: </span>'.$aaaa." | ";
				$elTitulo.= '<span class="eti">Tomo: </span>'.$tomo." | ";
				if($revista!=" - "){
					$elTitulo.= '<span class="eti">Revista: </span>'.$revista." | ";
				}
				$elTitulo.= '<span class="eti">Inv.: </span>'.$inventario.' | ';
				$elTitulo.= '<span class="eti">Ubicaci&oacute;n: </span>'.$ubicacion.'<br><br>';
				$elTitulo.= '<span class="editlink"><a href="error.php" ';
				$elTitulo.= 'onclick="editarInf(\''.$inventario.'\'); return false; ">';
			    $elTitulo.= 'Modificar</a></span><br></div>';					
				//echo $elTitulo; exit;	
			}else{//($ubicacion!="")
				$losTemas.='<div class="subcolumns coolsubcol">';
				$losTemas.='<div class="c09l"><div class="subcl"><label style:"text-align:center;" >'.$pagina.'</label></div></div>';
				$losTemas.='<div class="c35l"><div class="subcl">'.$titulo.'</div></div>';
				$losTemas.='<div class="c45l"><div class="subcl">'.$autor.'</div></div>';				
				$losTemas.='<div class="c10r"><div class="subc"><label style:"text-align:center;">Editar</label></div></div>';
				$losTemas.='</div>';
			}//($ubicacion!="")									 
            $result->MoveNext();	 
		}//while
		$losTemas.= '<div class="subcolumns coolsubcol">&nbsp;&nbsp;&nbsp;</div>';
	}//($cant>0)		
	echo '<div id="esTituloI">'.$elTitulo.'</div>'.$encabezado.$losTemas;
	
}//FIN FUNCION MOSTRAR


function normalizar($str){
    # Quotes cleanup
   /*
    $str = ereg_replace( chr(ord("`")), "'", $str );        # `
    $str = ereg_replace( chr(ord("´")), "'", $str );        # ´
    $str = ereg_replace( chr(ord("„")), ",", $str );        # „
    $str = ereg_replace( chr(ord("`")), "'", $str );        # `
    $str = ereg_replace( chr(ord("´")), "'", $str );        # ´
    $str = ereg_replace( chr(ord("“")), "\"", $str );        # “
    $str = ereg_replace( chr(ord("”")), "\"", $str );        # ”
    $str = ereg_replace( chr(ord("´")), "'", $str );        # ´
   */

    # Bullets, dashes, and trademarks
    $str = ereg_replace( chr(149), "&#8226;", $str );    # bullet •
    $str = ereg_replace( chr(150), "&ndash;", $str );    # en dash
    $str = ereg_replace( chr(151), "&mdash;", $str );    # em dash
    $str = ereg_replace( chr(153), "&#8482;", $str );    # trademark
    $str = ereg_replace( chr(169), "&copy;", $str );    # copyright mark
    $str = ereg_replace( chr(174), "&reg;", $str );        # registration mark
	
	$ent = array(
    'á' => '&aacute;',
    'Á' => '&Aacute;',
    'é' => '&eacute;',
    'É' => '&Eacute;',
    'í' => '&iacute;',
    'Í' => '&Iacute;',
    'ó' => '&oacute;',
    'Ó' => '&Oacute;',
	'ö' => '&ouml;',
	'Ö' => '&Ouml;',
    'ú' => '&uacute;',
    'Ú' => '&Uacute;',
	'ü' => '&uuml;',
	'Ü' => '&Uuml;',
    'ñ' => '&ntilde;',
    'Ñ' => '&Ntilde;',
    '°' => '&deg;',
	'¿' => '&iquest;',	
	'-' => '&ndash;',
	'-' => '&mdash;',
	'-' => '&minus;',  
	'º' => '&ordm;',
	'ª' => '&ordf;',  
);
	$str = strtr($str, $ent);		
    return $str;
}


function sinacentos($str){
  	$ent = array(
    	'á' => 'a',
    	'Á' => 'A',
    	'é' => 'e',
    	'É' => 'E',
    	'í' => 'i',
    	'Í' => 'I',
    	'ó' => 'o',
    	'Ó' => 'O',
		'ö' => 'o',
		'Ö' => 'O;',
   		'ú' => 'u',
    	'Ú' => 'U',
		'ü' => 'u',
		'Ü' => 'U;',
		/*
    	'ñ' => '&ntilde;',
    	'Ñ' => '&Ntilde;',
		*/
    
);
	$str = strtr($str, $ent);		
    return $str;
}
?>