<?php
include("../../../adodb/adodb.inc.php"); 
include('../../../../../Connections/bibli.php');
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
if($funcion=="mostrar"){
	$tema="";
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	
	//BUSCAR EN UNIDAD POR INVENTARIO LA PRIMERA CARGADA (mfn menor)
	$query = "SELECT * FROM unidades ";
	$query.= "WHERE inventario LIKE '".$inventario."' ";
	$query.= "ORDER BY mfn DESC ";
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
	$cant = $result->RecordCount(); // echo $cant; exit;
	$mfn = $result->fields['mfn']; //echo $mfn; exit;
	$inventario = $result->fields['inventario'];
	$titulo = $result->fields['titulo'];
	$autor = $result->fields['autor'];
	$editorial = $result->fields['editorial'];
	$edicion = $result->fields['edicion'];
	$aaaa = $result->fields['aaaa'];
	$tomo = $result->fields['tomo'];
	$revista = $result->fields['revista']; //echo $revista; exit;
	$ubicacion = $result->fields['ubicacion'];
//	$repetido= $result->fields['repetido']; 
	$repetido = "";
	$paginas = $result->fields['paginas']; //echo $paginas; exit;
	$isbn = $result->fields['isbn'];
	$obs = $result->fields['observacion']; //echo $obs; exit;
//	$origen = $result->fields['origen'];
//	$valor = $result-> fields['valor'];
			
	$unidad = armaUnidad($mfn,$inventario,$titulo,$autor,$editorial,$edicion,$aaaa,$tomo,$revista,$ubicacion,$repetido,$paginas,$isbn,$obs);	
	
	//BUSCAR TEMARIOS ASOCIADOS	
	$que = "SELECT * FROM temarios ";
	$que.= "WHERE inventario LIKE '".$inventario."' ";
	$que.= "AND pagina > 0 ";
	$que.= "ORDER BY pagina ";
	$res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());
	$can = $res->RecordCount();
	if($can>0){
		while(!$res->EOF){
			$mfn= $res->fields['mfn'];
			$inventario= $res->fields['inventario'];
			$autor= $res->fields['autor'];
			$titulo= $res->fields['titulo'];
			$temaRef= $res->fields['tema_referencia'];
			$pagina= $res->fields['pagina']; 
			$observaciones= $res->fields['observaciones'];
			$temario = armaTemario($mfn,$autor,$titulo,$temaRef,$pagina,$observaciones);
			$tema.= $temario;				
			$res->MoveNext();
		}
	}	
	//Devuelve div =mfn para saber quién hizo la llamada
	echo utf8_encode($div."@@".$unidad."<hr>".$tema."@@".$ij);		
}

if($funcion=="buscar"){
	$unidad="";
	$temario="";
	$tema="";
	$i = 0; $he=""; $co="";	  
	//echo $aaaa; exit;
	if(!isset($dato)){exit; }
	else{ if($dato==""){exit; }}
	if(!isset($campo)){exit; }	
	$campo = strtolower($campo);
	if(!isset($aaaa)){$aaaa = 1936; }
	
	/*$query = "SELECT temarios.mfn, temarios.inventario, temarios.autor, ";
	$query.= "temarios.titulo, temarios.tema_referencia, temarios.pagina, ";
	$query.= "unidades.aaaa, unidades.ubicacion ";
	$query.= "FROM temarios, unidades ";
	$query.= "WHERE temarios.mfn = unidades.mfn ";*/
	
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	
	switch($campo){
		case "inventario": 
			$query = "SELECT * FROM temarios ";
			$query.= "WHERE inventario LIKE '".$dato."' ";
			//$query.= "ORDER BY mfn ASC ";	
		break;
		case "autor": 
			$query = "SELECT * FROM temarios ";
			$query.= "WHERE mfn > 0 ";
			$query.= $q;
			$query.= "ORDER BY mfn DESC";
		break;
		case "tema":
			$query = "SELECT * FROM temarios ";
			$query.= "WHERE mfn > 0 ";
			$query.= $q;
			$query.= "ORDER BY tema ASC";
		break;		
		case "titulo":
			$query = "SELECT * FROM temarios ";
			$query.= "WHERE mfn > 0 ";
			$query.= $q;
			$query.= "ORDER BY titulo ASC";
		break;
		case "todo": 
			$query = "SELECT * FROM temarios ";
			$query.= "WHERE mfn > 0 ";
			$query.= $q;
			$query.= "ORDER BY mfn DESC";
		break;		
		case "ubicacion":
			$query.= "AND unidades.ubicacion LIKE '".$dato."' ";
			$query.= "ORDER BY mfn ASC ";	
		break;
		default: //busqueda para: autor, titulo, tema_referencia			
			$query.= "AND unidades.aaaa >='".$aaaa."' ";
			$q = separa($dato,$campo);
			$query.=$q;			
			$query.= " ORDER BY unidades.aaaa DESC ";			
		break;
	}//switch

	//echo $query; exit;
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$cant = $result->RecordCount();
	
	if($cant>0){		
	  while(!$result->EOF){
		  $i= $i + 1;
		  $mfn= $result->fields['mfn'];
		  $inventario= $result->fields['inventario'];
		  $autor= $result->fields['autor'];
		  $titulo= $result->fields['titulo'];
		  $temaRef= $result->fields['tema_referencia'];
		  $pagina= $result->fields['pagina']; //echo $pagina; exit;
		  $aaaa= $result->fields['unidades.aaaa'];
		  $ubicacion= $result->fields['unidades.ubicacion']; //echo $ubicacion; exit;
		  
		  $header = armaLink($i,$mfn,$campo,$inventario,$autor,$titulo,$temaRef,$pagina,$ubicacion,$aaaa);
		  $conten = $unidad."<hr>".$tema;
		 // $content = armaContent($i,$conten);
		  $he.= $header;
		 // $co.= $content;
		  $result->MoveNext();
	  }
	  $j = $i+1;//echo $j; exit;
	  $he.='<div class="lista" style="text-align:right" >';
	  $he.='<a href="#navigation" id="'.$j.'"><br>SUBIR&nbsp;<br></a>';
	  $he.='</div>';
	  $db->Close();
	  //$he = '<div style="margin:5px; ">'.$he.'</div>';
	 // $co = '<div style="float:right; width:60%;">'.$co.'</div>';
	  echo utf8_encode($cant."@@".$he."<br>");
    }	
}

function separa($s,$c){//$s= string, cadena; $c=campo para armar sql	
	$v = explode(" ",$s);
	$ln = count($v);
	$sql = "";
	
	switch($c){
		case "inventario": $sql.= "AND ".$c." LIKE '".$s."' "; break;
		case "autor":
			for($i=0;$i<$ln;$i++){
			  $sql.= " AND temarios.autor LIKE '%".$v[$i]."%'"; 			
		  }//for
		break;
		case "titulo": 
			for($i=0;$i<$ln;$i++){
			  $sql.= " AND temarios.titulo LIKE '%".$v[$i]."%'"; 			
		  }//for
		break;
		case "tema": 
		  for($i=0;$i<$ln;$i++){
			  $sql.= " AND CONCAT(temarios.titulo,temarios.tema_referencia) LIKE '%".$v[$i]."%'"; 			
		  }//for
		break;
		case "todo":
		  for($i=0;$i<$ln;$i++){
			 // $sql.= " AND CONCAT(autor,titulo,tema_referencia) LIKE '%".$v[$i]."%'"; 			
			 $sql.= " AND (temarios.autor LIKE '%".$v[$i]."%' OR ";
			 $sql.= " temarios.titulo LIKE '%".$v[$i]."%' OR ";
			 $sql.= " temarios.tema_referencia LIKE '%".$v[$i]."%') ";
		  }//for		
		break;
	}
	return $sql;
}

function armaLink($i,$mfn,$campo,$inventario,$autor,$titulo,$temaRef,$pag,$ubica,$aa){	
	$cont = ""; //$cont = contenido
	$otros = "";	
	switch($campo){
		case "autor"; 
			$cont = '<b>'.strtoupper($autor).'</b><br>';
			$cont.= ucwords($titulo." ".$temaRef).'<br>';
			/*if($aa!=0 AND $aa!=""){$otros = "A&Ntilde;o: ".$aa; }
			$ubica=trim($ubica);
			if($ubica!=""){
				if($otros=""){$otros = "Ubica.: "; }
				else{$otros = " - Ubica.: "; }
				if($ubica=="R" OR $ubica=="R."){$otros.= "Sala de Lectura"; }
				else{$otros.= $ubica;}				
			}
			if($otros==""){$cont.= "Mfn: ".$mfn." - Invent.: ".$inventario; }
			else{$cont.= " - Mfn: ".$mfn." - Invent.: ".$inventario; }*/
		break;
		case "titulo"; 
			$cont = '<b>'.strtoupper($titulo).'</b><br>';
			$temaRef = trim($temaRef);
			if($temaRef!=""){$cont.= strtoupper($temaRef).'<br>'; }
			$cont.= ucwords($autor).'<br>';			
		break;
		case "tema";
			$cont = '<b>'.strtoupper($temaRef).'</b><br>';
			$titulo = trim($titulo);
			if($titulo!=""){$cont.= strtoupper($titulo).'<br>'; }
			$cont.= ucwords($autor).'<br>';					
		break;
		case "todo";		
			$cont = '<b>'.strtoupper($autor).'</b><br>';
			$cont.= ucwords($titulo." ".$temaRef).'<br>';			
		break;
		case "inventario"; 
			$cont ='<b>'.$inventario.'</b><br>';
			$cont.= $autor.'<br>';
			$cont.= $titulo." ".$temaRef.'<br>';
			
			if($aa!=0 AND $aa!=""){$otros = "A&Ntilde;o: ".$aa; }
			$ubica=trim($ubica);
			if($ubica!=""){
				if($otros=""){$otros = "Ubica.: "; }
				else{$otros = " - Ubica.: "; }
				if($ubica=="R" OR $ubica=="R."){$otros.= "Sala de Lectura"; }
				else{$otros.= $ubica;}				
			}
			if($otros==""){$cont.= "Mfn: ".$mfn; }
			else{$cont.= " - Mfn: ".$mfn; }
		break;
		case "ubicacion"; 
			if($ubica=="R" OR $ubica=="R."){$cont = "Ubica: <b>Sala de Lectura</b><br>"; }
			else{$cont = "Ubica: <b>".$ubica."</b><br>"; }				
			$cont.= $autor.'<br>';
			$cont.= $titulo." ".$temaRef.'<br>';			
			if($aa!=0 AND $aa!=""){$otros = "A&Ntilde;o: ".$aa; }
			$ubica=trim($ubica);			
			if($otros==""){$cont.= "Mfn: ".$mfn." - Invent.: ".$inventario; }
			else{$cont.= " - Mfn: ".$mfn." - Invent.: ".$inventario; }
		break;
	}
	
	if($campo!="inventario" AND $campo!="ubicacion"){
		if($aa!=0 AND $aa!=""){$otros = "A&Ntilde;o: ".$aa; }
		$ubica=trim($ubica);
		if($ubica!=""){
			if($otros==""){$otros = "Ubica.: "; }
			else{$otros = " - Ubica.: "; }
			if($ubica=="R" OR $ubica=="R."){$otros.= "Sala de Lectura"; }
			else{$otros.= $ubica;}				
		}
		if($otros==""){$cont.= "Mfn: ".$mfn." - Invent.: ".$inventario; }
		else{$cont.= " - Mfn: ".$mfn." - Invent.: ".$inventario; }
	}
	
	$link = '<div id="'.$mfn.'" class="lista" >'; 
	
	//mandar el mfn para saber después quien lo llamó
	$link.=  '<a id="'.$i.'" href="#" onclick="mostrar(\''.$inventario.'\',\''.$mfn.'\',\''.$i.'\'); return false; " >'.$cont.'</a>';	
	$link.= '</div>';	
	return $link;	
}

function armaContent($i, $c){
	//$test_content = $i
	$test_content.= '<div>';
	$test_content.= $c;
	$test_content.= '</div>';
	//$test_content.= '</div>';
	return $test_content;
}

function armaUnidad($mfn,$inv,$tit,$aut,$edi,$edicion,$aaa,$tom,$rev,$ubi,$rep,$pags,$isb,$obs){	
	$unidad = ""; $fila="";
	if($tit!=""){
		//$unidad.= '<div class="dato"><label class="mayor">'.strtoupper($tit).'</label></div>';
		$unidad.= '<label class="mayor">'.strtoupper($tit).'</label>';
	}
	if($mfn!=""){
		//$unidad.= '<div class="dato"><label class="eti">Mfn:</label>&nbsp;&nbsp;<label>'.$mfn.'</label></div>';
	}
	if($aut!=""){
		//$unidad.= '<div class="dato"><label class="eti">Autor:</label>&nbsp;&nbsp;<label>'.$aut.'</label></div>';
		$unidad.= '><label class="eti">Autor:</label>&nbsp;&nbsp;<label>'.$aut.'</label>';
	}
	if($rev!=""){
		//$unidad.= '<div class="dato"><label class="eti">Revista:</label>&nbsp;&nbsp;<label>'.$rev.'</label></div>';
		$unidad.= '<label class="eti">Revista:</label>&nbsp;&nbsp;<label>'.$rev.'</label>';
	}
	if($edicion!=""){
		//$unidad.= '<div class="dato"><label class="eti">Edici&oacute;n:</label>&nbsp;&nbsp;<label>'.$edicion.'</label></div>';
		$unidad.= '<label class="eti">Edici&oacute;n:</label>&nbsp;&nbsp;<label>'.$edicion.'</label>';
	}
	if($edi!=""){
		//$unidad.= '<div class="dato"><label class="eti">Editorial:</label>&nbsp;&nbsp;<label>'.$edi.'</label></div>';
		$unidad.= '<label class="eti">Editorial:</label>&nbsp;&nbsp;<label>'.$edi.'</label>';
	}
	if($isb!=""){
		//$unidad.= '<div class="dato"><label class="eti">Isbn:</label>&nbsp;&nbsp;<label>'.$isb.'</label></div>';
		$unidad.= '/<label class="eti">Isbn:</label>&nbsp;&nbsp;<label>'.$isb.'</label>';
	}
	if($ori!="" OR $val!=""){
		//$unidad.= '<div class="dato"><label class="eti">Origen:</label>&nbsp;&nbsp;<label>'.$ori;
		
		$unidad.= '<label class="eti">Origen:</label>&nbsp;&nbsp;<label>'.$ori;
		if($val!=""){
			if($val>0){
				$val= " $".$val;
			}else{$val=" ".$val; }
		}
		//$unidad.= $val.'</label></div>';
		$unidad.= $val.'</label>';
	}
	if($obs!=""){
		//$unidad.= '<div class="dato"><label class="eti">Observaci&oacute;n:</label>&nbsp;&nbsp;<label>'.$obs.'</label></div>';
		$unidad.= '<label class="eti">Observaci&oacute;n:</label>&nbsp;&nbsp;<label>'.$obs.'</label>';
	}
	
	$fila.= '<label class="eti">A&ntilde;o:</label>&nbsp;&nbsp;<label>'.$aaa.'&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</label>';
	$fila.='<label class="eti">Tomo:</label>&nbsp;&nbsp;<label>'.$tom.'&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</label>';
		
	if($ubi!=""){
		//$ini = '<div class="centro">';
		$ini = '';
		//$fin = '</div>';
		$fin = '';
		if($ubi=="R." || $ubi=="R"){
			$unidad=$ini."DATOS DE LA REVISTA".$fin.$unidad;
		}else{
			$unidad=$ini."DATOS DEL LIBRO".$fin.$unidad;
		}
	}
	
	$fila.='<label class="eti">Ubicaci&oacute;n:</label>&nbsp;&nbsp;<label>'.$ubi.'&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</label>';
		
	
	if($rep!=""){
		//$unidad.= '<div class="dato"><label class="eti">Repetido:</label>&nbsp;&nbsp;<label>'.$rep.'</label></div>';
		$unidad.= '<label class="eti">Repetido:</label>&nbsp;&nbsp;<label>'.$rep.'</label>';
	}
	
	if($pags=="0"){$pags="-";}
	$fila.='<label class="eti">P&aacute;ginas:</label>&nbsp;&nbsp;<label>'.$pags.'&nbsp;&nbsp;&nbsp;|&nbsp;&nbsp;&nbsp;</label>';
		
	$fila.='<label class="eti">Inventario:</label>&nbsp;&nbsp;<label>'.$inv.'</label>';
	//$unidad.= '<div class="datos">'.$fila.'</div>';
	$unidad.= ''.$fila.'';
	return $unidad;
}

function armaTemario($mfn,$aut,$tit,$temRef,$pag,$obs){
	$tema="";
	$fila="";
	$link="";
		
	if($tit!=""){
		//$tema.= '<div class="dato"><label class="mayor">'.$tit.'</label></div>';
		$tema.= '<label class="mayor">'.$tit.'</label>';
	}
	if($temRef!=""){
		$fila.= '<li><label class="eti">Tema de Referencia:</label>&nbsp;&nbsp;<label>'.$temRef.'</label></li>';
	}
	if($aut!=""){
		$fila.= '<li><label class="eti">Autor:</label>&nbsp;&nbsp;<label class="">'.$aut.'</label></li>';
	}
	if($pag!=""){
		$fila.= '<li><label class="eti">P&aacute;gina:</label>&nbsp;&nbsp;<label>'.$pag.'</label></li>';
	}
	if($obs!=""){
		$fila.= '<li><label class="eti">Observaciones:</label>&nbsp;&nbsp;<label>'.$obs.'</label></li>';
	}
	if($mfn!=""){
		$fila.= '<li><label class="eti">Mfn:</label>&nbsp;&nbsp;<label>'.$mfn.'</label></li>';
	}
	
	//$tema.= '<div class="dato"><ul>'.$fila.'</ul></div>';
	$tema.= '<ul>'.$fila.'</ul>';
	
	//$tema.= '<div class="dato"><hr></div>';
	$tema.= '<hr>';
	
	return $tema;	
}

?>