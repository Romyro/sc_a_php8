<?php
include("../../../adodb/adodb.inc.php"); 
include('../../../../../Connections/bibli.php');
include('formato.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor){//${$clave} = $valor;	
	${$clave} = utf8_decode($valor);//echo $clave." = ".$valor."\n";
}//exit;
?>
<?php
/*
if($funcion=="editarT"){
	$valores = "";
	$query = "SELECT * FROM unidades ";
	$query.= "WHERE inventario LIKE '".$inventario."' ";
	$query.= "AND mfn LIKE '".$mfn."' "; 
	$result = $db->Execute($query) or die("Error:  $query. " . $db->ErrorMsg());
  	$cant = $result->RecordCount();
	$valores.= $cant;
	if($cant==1){
	  $mfn= $result->fields['mfn']; $valores.="@@".$mfn;	  
	  $inv= $result->fields['inventario']; $valores.="@@".$inv;	 
	  $aut= $result->fields['autor']; $valores.="@@".$aut;	 
	  $tit= $result->fields['titulo']; $valores.="@@".$tit;	 
	  $temaRef= $result->fields['tema_referencia']; $valores.="@@".$temaRef;	 
	  $pag= $result->fields['pagina']; $valores.="@@".$pag;	 
	  $obs= $result->fields['observaciones']; $valores.="@@".$obs;	 		
	}//($cant==1)
	echo utf8_encode($valores);
}
*/
if($funcion=="editablesT"){
  //$conLink = m:modificar $conLink= e:eliminar
  $temas="";
  $ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
  $que = "SELECT * FROM bib_temas ";
  $que.= "WHERE inventario LIKE '".$inventario."' ";
  $que.= "AND pagina > 0 ";
  $que.= "ORDER BY pagina ";
  $res = $db->Execute($que) or die("Error:  $que. " . $db->ErrorMsg());
  $can = $res->RecordCount();  
  if($can>0){$temas = armaTemario($db,$res,$can,$conLink); }
  echo utf8_encode($temas);
}



if($funcion=="actualizaTem"){
	$afectados=0; 
	switch($accion){
		  case "alta":				  
		  	//Buscar mayor mfn cargado
			$query = "SELECT mfn FROM bib_temas ";
			$query.= "WHERE mfn = (SELECT MAX(mfn) FROM bib_temas)";
			$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
			$mfn = $result->fields['mfn'];
			if($mfn>0){$mfn = $mfn + 1;} else{echo "0"; exit; }  
		  	$alta = date("Y-m-d");
			$sql = "INSERT INTO bib_temas (";
			$sql.= "mfn, inventario, titulo, autor, tema, pagina, alta) ";
			$sql.= "VALUES ('$mfn', '$inventario', '$titulo', '$autor', '$temaRef', ";
			$sql.= "'$pagina', '$alta')";
		  break;
		  case "modifica":
		  	  /*$query = "UPDATE unidades SET autor = '$autor', ";
			  $query.= "titulo = '$titulo', ";
			  $query.= "tema_referencia = '$temaRef', ";
			  $query.= "pagina = '$pagina', ";
			  $query.= "observaciones = '$observaciones' ";
			  $query.= "WHERE mfn LIKE '$mfn' ";
			  $query.= "AND inventario LIKE '$inventario' ";
			  */
		  break;
		  case "elimina":
		  	  /*$query = "SELECT inventario FROM unidades WHERE mfn LIKE '".$mfn."' ";
			  $result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
			  $inventario = $result->fields['inventario'];
			  $query = "DELETE FROM unidades WHERE mfn = '".$mfn."'";
			  */
		  break;
	 }
	  
	  //echo $sql; exit;
	  $result = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	  $afectados = $db->Affected_Rows();
	  
	  if($afectados==1){
		  switch($accion){
			  case "alta": echo $afectados."@@".$mfn."@@".$inventario; break;
			  case "modifica": echo $afectados."@@"."m"."@@".$inventario; break;
			  case "elimina": echo $afectados."@@"."e"."@@".$inventario;; break;
		  }		  
	  }else{echo "0"; }
}
/*

function armaTemario($mfn,$aut,$tit,$temRef,$pag,$obs,$conLink){
	$tema="";
	$fila="";
	$link="";
		
	if($tit!=""){
		$tema.= '<div class="dato"><span class="tituloT">'.$tit.'</span></div>';
	}
	if($temRef!=""){
		$fila.= '<li><label class="eti">Tema de Referencia:</label>&nbsp;&nbsp;<span class="datoT">'.$temRef.'</span></li>';
	}
	if($aut!=""){
		$fila.= '<li><label class="eti">Autor:</label>&nbsp;&nbsp;<span class="datoT">'.$aut.'</span></li>';
	}
	if($pag!=""){
		$fila.= '<li><label class="eti">P&aacute;gina:</label>&nbsp;&nbsp;<span class="datoT">'.$pag.'</span></li>';
	}
	if($obs!=""){
		$fila.= '<li><label class="eti">Observaciones:</label>&nbsp;&nbsp;<span class="datoT">'.$obs.'</span></li>';
	}
	
	//if($mfn!=""){
	//	$fila.= '<li><label class="eti">Mfn:</label>&nbsp;&nbsp;<label>'.$mfn.'</label></li>';
	//}
	
	$tema.= '<div class="dato"><ul>'.$fila.'</ul></div>';
	switch($conLink){
		case "m":
			$link.= '<a href="#" onclick="editaT(\''.$mfn.'\'); return false; ">Modificar</a>&nbsp;&nbsp;&nbsp;&nbsp;';
		break;
		case "e":
			$link.= '<a href="#" onclick="eliminaT(\''.$mfn.'\'); return false; ">Eliminar</a>&nbsp;&nbsp;&nbsp;&nbsp;';
		break;
	}
	$link = '<div class="dato"><div class="elLink">'.$link.'</div></div>';
	$tema.= $link;
	$tema.= '<div class="datodoble">&nbsp;</div>';
	
	return $tema;	
}



//$db->Close();
*/



?>