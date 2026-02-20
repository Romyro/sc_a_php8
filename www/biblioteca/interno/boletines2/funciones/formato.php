<?php
$subir = '<div class="subir"><a href="#arriba" title="Subir">Subir</a></div>';

function armaFallos($db,$re,$accion){
/*	while(!$res>EOF){
		$idF = $re->fields['id_fallo'];  settype($idF, "integer");
		$numero = $re->fields['numero'];  $numero = trim($numero);	
		$caratula = $re->fields['caratula']; $caratula = trim($caratula);
		$origen = $re->fields['origen']; $origen = trim($origen);		
		$voces = $re->fields['voces']; $voces = trim($voces);
		$editorial = $re->fields['editorial']; $editorial = trim($editorial);
		$enlace = $re->fields['enlace']; 
		/////////////////////////////////
		$eaux=""; //echo $editorial; exit;
		$longE = strlen($editorial);		

		if($longE>0 AND $longE<3){
			$editorial = strtoupper($editorial);
			switch($editorial){ 
				case "MO": $eaux='Fallo Proporcionado por el Tribunal de Origen.'; break;
				case "MJ": $eaux='Sumarizado por la Oficina de Jurisprudencia.'; break;			
				case "ME": $eaux='Publicado por la Editorial Citada.'; break;
			}
			$eaux= ' - <span class="ori">'.$eaux.'</span>';
		}//($longE>0 AND $longE<3)
	
		//$linea = ""; 
		//Link Modificar
		$linkM = '<li class="link01"><a href="#" onclick="editar(\''.$idF.'\')">Modificar</a><li>';
		//Link Eliminar (baja)
		$linkB = '<li class="link01"><a href="#" onclick="borrar(\''.$idF.'\')">Eliminar</a></li>'; 
		//Link Ver Texto
		$linkV = '<li class="link01"><a href="fallo.php?id='.$idF.'" target="_blank">Ver</a></li>';
	
		$linea = '<ul><li class="titvoces"><label></label>'.bien($voces).'</li>';
	$expte = "";
	if($numero!=""){$expte = $numero." "; }			
	if($caratula!=""){$expte.= $caratula; }
	if($expte!=""){$linea.= '<li><label>Expte.: </label>'.bien($expte).'</li>'; } 
	if($origen!=""){$linea.= '<li><label>Origen: </label>'.bien($origen).' '.$eaux.'</li>'; }	
	if($editorial!="" AND $editorial!="M" AND $editorial!="N" AND $editorial!="m" AND $editorial!="n" AND $editorial!="MO" AND $editorial!="MJ" AND $editorial!="ME"){$linea.= '<li><label>Editorial: </label>'.bien($editorial).'</li>'; }
	if($enlace!=""){
		$rest = substr($enlace, 0, 50); 
		$linea.= '<li><label>Enlace: </label><a href="'.$enlace.'" target="_blank">'.$rest.'...</a></li>'; 	}else{
		if($accion!="tc"){//$linea.='<li class="link01"><a target="_blank" href="fallo.php?id='.$id.'">Texto Completo</a></li>'; 
		$linea.= "<li class='link01'>";
		$linea.= "<a target='_blank' ";
		$linea.= "href='/biblioteca/interno/boletines2/fallo.php?id=$id'>";
		$linea.= "Texto Completo</a></li>";
		}
	}
	
	if($accion=="m"){$linea.= $linkM; }
	if($accion=="b"){$linea.= $linkB; }
	if($accion=="v"){
		if($enlace==""){$linea.= $linkV; }
	}
	if($accion=="mb"){
		$linea.= '<li class="link01"><a href="#" onclick="editar(\''.$id.'\')">Modificar</a>';
		$linea.= '&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;';
		$linea.= '<a href="#" onclick="borrar(\''.$id.'\')">Eliminar</a></li>';		
	}				
	$linea.="</ul>";
	if($texto!=""){$linea.= '<div class="vetexto">'.$texto.'</div>'; }	
	return $linea;


		
		
		$re->MoveNext();
	}//while(!$re->EOF) 
*/
}

function armaFallo($id,$fecha,$numero,$caratula,$origen,$voces,$texto,$editorial,$enlace,$accion){ 
	$eaux=""; //echo $editorial; exit;
	//echo $fecha; exit;
	$longE = strlen($editorial);
	if($longE>0 AND $longE<3){
		$editorial = strtoupper($editorial);
		switch($editorial){ 
			case "MO": $eaux=' - <span class="ori">Fallo y Sumario/s Proporcionados por el Tribunal de Origen.</span>'; break;
			case "MJ": $eaux=' - <span class="ori">Sumarizado por la Oficina de Jurisprudencia.</span>'; break;			
			case "ME": 
				if($numero=='51372'){$eaux=' - <span class="ori">Publicado por R.A.</span>'; }
				else{$eaux=' - <span class="ori">Publicado por editorial citada</span>';}
				break;
				
		}
	}

	
	$linea = ""; 
	//Link Modificar
	$linkM = '<li class="link01"><a href="#" onclick="editar(\''.$id.'\')">Modificar</a><li>';
	//Link Eliminar (baja)
	$linkB = '<li class="link01"><a href="#" onclick="borrar(\''.$id.'\')">Eliminar</a></li>'; 
	//Link Ver Texto
	$linkV = '<li class="link01"><a href="fallo.php?id='.$id.'" target="_blank">Ver</a></li>';
	
	$linea = '<ul><li class="titvoces"><label></label>'.bien($voces).'</li>';
	$expte = "";
	if($numero!=""){$expte = $numero." "; }			
	if($caratula!=""){$expte.= $caratula; }
	if($expte!=""){$linea.= '<li><label>Expte.: </label>'.bien($expte).'</li>'; } 
	if($origen!=""){$linea.= '<li><label>Origen: </label>'.bien($origen).' '.$eaux.'</li>'; }	
	if($editorial!="" AND $editorial!="M" AND $editorial!="N" AND $editorial!="m" AND $editorial!="n" AND $editorial!="MO" AND $editorial!="MJ" AND $editorial!="ME"){$linea.= '<li><label>Editorial: </label>'.bien($editorial).'</li>'; }
	if($enlace!=""){
		$rest = substr($enlace, 0, 50); 
		$linea.= '<li><label>Enlace: </label><a href="'.$enlace.'" target="_blank">'.$rest.'...</a></li>'; 	}else{
		if($accion!="tc"){//$linea.='<li class="link01"><a target="_blank" href="fallo.php?id='.$id.'">Texto Completo</a></li>'; 
		$linea.= "<li class='link01'>";
		$linea.= "<a target='_blank' ";
		$linea.= "href='/biblioteca/interno/boletines2/fallo.php?id=$id'>";
		$linea.= "Texto Completo</a></li>";
		}
	}
	
	if($accion=="m"){$linea.= $linkM; }
	if($accion=="b"){$linea.= $linkB; }
	if($accion=="v"){
		if($enlace==""){$linea.= $linkV; }
	}
	if($accion=="mb"){
		$linea.= '<li class="link01"><a href="#" onclick="editar(\''.$id.'\')">Modificar</a>';
		$linea.= '&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;';
		$linea.= '<a href="#" onclick="borrar(\''.$id.'\')">Eliminar</a></li>';		
	}				
	$linea.="</ul>";
	if($texto!=""){$linea.= '<div class="vetexto">'.$texto.'</div>'; }	
	//return utf8_encode($linea);
	return($linea);
	
}

function armaDoctrina($id,$fecha,$titulo,$autor,$texto,$editorial,$enlace,$accion){
	$linea = "";
	//Link Modificar
	$linkM = '<li class="link01"><a href="#" onclick="editar(\''.$id.'\')">Modificar</a><li>';
	//Link Eliminar (baja)
	$linkB = '<li class="link01"><a href="#" onclick="borrar(\''.$id.'\')">Eliminar</a></li>'; 
	//Link Ver Texto
	$linkV = '<li class="link01"><a href="doctrina.php?id='.$id.'" target="_blank">Texto Completo</a></li>';
	$linea = '<ul><li class="titvoces">'.bien($titulo).'</li>';
	if($autor!=""){$linea.= '<li><label>Autor: </label>'.bien($autor).'</li>'; }
	if($editorial!=""){$linea.= '<li><label>Editorial: </label>'.bien($editorial).'</li>'; }
	if($enlace!=""){		
		$rest = substr($enlace, 0, 50); 
		$linea.= '<li><label>Enlace: </label><a href="'.$enlace.'" target="_blank">'.$rest.'...</a></li>';
	}else{
		if($accion!="tc"){//$linea.='<li class="link01"><a target="_blank" href="fallo.php?id='.$id.'">Texto Completo</a></li>'; 
			$linea.= "<li class='link01'>";
			$linea.= "<a target='_blank' ";
			$linea.= "href='/biblioteca/interno/boletines2/doctrina.php?id=$id'>";
			$linea.= "Texto Completo</a></li>";
		}
	}			
		
	if($accion=="m"){$linea.= $linkM; }
	if($accion=="b"){$linea.= $linkB; }
	if($accion=="v"){
		if($enlace==""){$linea.= $linkV; }
	}
	if($accion=="mb"){
		$linea.= '<li class="link01"><a href="#" onclick="editar(\''.$id.'\')">Modificar</a>';
		$linea.= '&nbsp;&nbsp;&nbsp;&nbsp;-&nbsp;&nbsp;&nbsp;&nbsp;';
		$linea.= '<a href="#" onclick="borrar(\''.$id.'\')">Eliminar</a></li>';		
	}					
	$linea.="</ul>";
	if($texto!=""){$linea.= '<div class="vetexto">'.$texto.'</div>'; }
	return $linea;
}
 
/*
function bien($cadena){
	$search = explode(",","á,é,í,ó,ú,ñ,Á,É,Í,Ó,Ú,Ñ,Ã¡,Ã©,Ã­,Ã³,Ãº,Ã±,ÃÃ¡,ÃÃ©,ÃÃ­,ÃÃ³,ÃÃº,ÃÃ±");
 	$replace = explode(",","á,é,í,ó,ú,ñ,Á,É,Í,Ó,Ú,Ñ,á,é,í,ó,ú,ñ,Á,É,Í,Ó,Ú,Ñ");
 	$cadena= str_replace($search, $replace, $cadena);  
 	return $cadena;
}*/
function bien($cadena){
/*
$que = array( 'Ã¡','Ã©','Ã­','Ã³','Ãº','Ã¡','Ã','Ã‰','Ã','Ã“','Ãš' );
$por = array( 'á','é','í','ó','ú','Á','É','Í','Ó','Ú' );

$cadena =  str_replace( $que,$por,$cadena );
*/

$que = array('ñ','Ñ','á','é','í','ó','ú','Á','É','Í','Ó','Ú','â','Â','ä','Ä','ê','Ê','ë','Ë','î','Î','ï','Ï','ô','Ô','ö','Ö','û','Û','ü','Ü','"','¿','¡','º','°','ª');
$por = array('&ntilde;','&Ntilde;','&aacute;','&eacute;','&iacute;','&oacute;','&uacute;','&Aacute;','&Eacute;','&Iacute;','&Oacute;','&Uacute;','&acirc;','&Acirc;','&auml;','&Auml;','&ecirc;','&Ecirc;','&euml;','&Euml;','&icirc;','&Icirc;','&iuml;','&Iuml;','&ocirc;','&Ocirc;','&ouml;','&Ouml;','&ucirc;','&Ucirc;','&uuml;','&Uuml;','&quot;','&iquest;','&iexcl;','&ordm;','&deg;','&ordf;');	
 return  str_replace($que,$por,$cadena);
}


function sinacentos($s){//http://avanzaweb.net/2006/10/eliminar-tildes-con-php.html
	$s = utf8_decode($s);
	
	$s = str_replace(array('á','à','â','ã','ª'),"a",$s);
	$s = str_replace(array('Á','À','Â','Ã'),"A",$s);
	$s = str_replace(array('Í','Ì','Î'),"I",$s);
	$s = str_replace(array('í','ì','î'),"i",$s);
	$s = str_replace(array('é','è','ê'),"e",$s);
	$s = str_replace(array('É','È','Ê'),"E",$s);
	$s = str_replace(array('ó','ò','ô','õ','º'),"o",$s);
	$s = str_replace(array('Ó','Ò','Ô','Õ'),"O",$s);
	$s = str_replace(array('ú','ù','û'),"u",$s);
	$s = str_replace(array('Ú','Ù','Û'),"U",$s);
	$s = str_replace("ç","c",$s);
	$s = str_replace("Ç","C",$s);
	$s = str_replace("[ñ]","n",$s);
	$s = str_replace("[Ñ]","N",$s);
	
	return $s;
} 
?>