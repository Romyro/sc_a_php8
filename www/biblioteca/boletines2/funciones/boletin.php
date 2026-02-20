<?php error_reporting(E_ALL);
include("../../../adodb/adodb.inc.php"); 
include('../../../Connections/conex.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {	
	${$clave} =utf8_decode($valor);
	///echo $clave." = ".$valor."\n";
}// exit;
?>
<?php
//echo $_SERVER['SERVER_NAME'];
$Ip = "";
function getRealIpAddr(){
	$ip = ""; 
  	if(!empty($_SERVER['HTTP_CLIENT_IP'])) {
    	$ip=$_SERVER['HTTP_CLIENT_IP']; // share internet
  	} elseif(!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
    	$ip=$_SERVER['HTTP_X_FORWARDED_FOR']; // pass from proxy
  	} else {$ip=$_SERVER['REMOTE_ADDR']; }
  	
	//return $ip; 
	
  	if($ip!=""){
  		$Ip = explode('.', $ip);
  		if($Ip[0]==10){return $ip; }
		else{return ""; }
	}else{return ""; }
}


?>
<?php

$intervalo = 40;

//if($funcion=="verDisponibles"){
//	$menu = "";
//	$hoy = date("Ymd"); 
//	$sql = "SELECT DISTINCT fecha FROM bol_fallo ";
//	$sql.= "WHERE fecha BETWEEN NOW() - INTERVAL ".$intervalo." DAY AND NOW() ";
//	$sql.= "ORDER BY fecha DESC "; 	//echo $sql; exit;	
//	$res = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
//	$can = $res->RecordCount(); //echo $can; exit;
//	if($can == 0 OR $can==""){ echo $menu; exit; }
//	else{
//		$fmax = $res->fields[0];			
//		$menu = armaMenu($db,$res,$accion);
//	}
//	echo $menu;
//
//}


if($funcion=="buscaBol"){//echo $Ip; exit;
	//$alta = date('YmdHis');
	$hoy = date("Ymd"); 
	//$hoy = date("20291205");
	$fmax="";
	$menu="";
	if($accion=="visibles"){
//		$sql = "(SELECT DISTINCT fecha FROM bol_doctrina ";	
//		$sql.= "WHERE fecha > DATE_SUB('$hoy', INTERVAL ".$intervalo." DAY))"; 
//		$sql.= "UNION ";
//		$sql.= "(SELECT DISTINCT fecha FROM bol_fallo ";	
//		$sql.= "WHERE fecha > DATE_SUB('$hoy', INTERVAL ".$intervalo." DAY))"; 
		$sql = "SELECT DISTINCT fecha FROM bol_fallo WHERE fecha BETWEEN NOW() - INTERVAL 40 DAY AND NOW() ";
		$sql.= "ORDER BY fecha DESC "; 	//echo $sql; exit;	
		$res = $db->Execute($sql) or die("ERROR en consulta: $sql." . $db->ErrorMsg());	
		$can = $res->RecordCount(); //echo $can; exit;
		if($can == 0 OR $can==""){ echo $menu; exit; }
		else{
			$fmax = $res->fields[0];			
			$menu = armaMenu($db,$res,$accion);
		}
		//echo $menu; exit;
	}//$accion=="visibles"
	
	$canF = 0; $canD = 0;
	$fallos = ""; $doctrina = "";
	
	if($fmax!=""){$f=$fmax; }
	else{
		$F = explode("/",$fecha);
		$f = $F[2].$F[1].$F[0];
	}
	//if($accion == "muestra")
	$ADODB_FETCH_MODE = ADODB_FETCH_ASSOC;	
	//DOCTRINA
	$sql = "SELECT * FROM bol_doctrina ";
	$sql.= "WHERE fecha = '".$f."' ";  //echo $sql; exit;
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){
		$canD = $can;
		$doctrina = armaDo($db,$res,$can);	// echo $doctrina; exit;	
	}
	//FALLOS
	$sql = "SELECT * FROM bol_fallo ";
	$sql.= "WHERE fecha = '".$f."' ORDER BY alta ASC"; //echo $sql; //exit;
	$res = $db->Execute($sql) or die("Error en consulta: $sql. " . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can;
	if($can>0){
		$canF = $can;
		$fallos = armaFa($db,$res);		
	}
	
	echo trim($menu."@@".$doctrina."<hr>".$fallos."@@".date('d/m/Y',strtotime($f)));
}	



function armaMenu($db,$re,$accion){
	$me = ""; $id=""; $ac="muestra";
	while(!$re->EOF){
		$fec = date('d/m/Y',strtotime($re->fields['fecha']));
		//$fec = $re->fields['fecha'];
		$me.= '<a href="#" class="fe" ';
		$me.= 'onClick="buscaBol(\''.$id.'\',\''.$fec.'\',\''.$ac.'\')">';
		$me.= $fec;
		//$me.= date('d/m/Y',strtotime($re->fields['fecha']));
		$me.= '</a>';
		$re->MoveNext();
		
	}//while
	
	return $me;
	
}

function armaDo($db,$re,$ca){
	$saleD = "<h3>DOCTRINA - Artículos: ".$ca."</h3>";
	$enlace = "";
	
	while(!$re->EOF){
		$idD = trim($re->fields['id_doctrina']);// echo $idD; exit;
		$fec = date('d/m/Y',strtotime($re->fields['fecha']));
		$tit = trim($re->fields['titulo']);
		$aut = trim($re->fields['autor']);
		$tex = trim($re->fields['texto']);
		$edi = trim($re->fields['editorial']);		
		$www = trim($re->fields['enlace']);		
		
				
		$saleD.= '<div id="D'.$idD.'" class="item">';
		$saleD.= '<div class="tit">'.$tit.'</div>';
		$saleD.= '<div class="renglon"><span class="eti">Autor: </span>'.$aut.'</div>';		
		if($edi!="O"){
			$saleD.= '<div class="renglon"><span class="eti">Editorial: </span>'.$edi.'</div>';
		}
		$Ip = getRealIpAddr(); 
		if($Ip!=""){
		  if($www!=""){
			  $enlace = '<a href="'.$www.'" target="_blank" title="Texto Doctrina">Doctrina</a>';
		  }else{
			  $enlace = "<a href='http://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/doctrina.php?id=".$idD."' target='_blank' title='Texto Doctrina'>Doctrina</a>"; // echo $enlace; exit;
		  }
		}else{$enlace="";}
		  
		$saleD.= '<div class="renglon der">'.$enlace.'</div>';
		
		$saleD.= '</div><!--item-->';
		$re->MoveNext();
	}//while
	return $saleD;
}

function armaFa($db,$re){
	$saleF = "";
	$mo = $me = $mj = $ot = 0;
	$Fmo = $Fme = $Fmj = $Fot = "";
	while(!$re->EOF){
		$idF = $re->fields['id_fallo'];
		$fec = date('d/m/Y',strtotime($re->fields['fecha']));
		$num = trim($re->fields['numero']);
		$car = trim($re->fields['caratula']);
		$ori = trim($re->fields['origen']);
		//$voz = strip_tags(trim($re->fields['voces']),'<br><div>');
		$voz = trim($re->fields['voces']);
		$edi = trim($re->fields['editorial']);		
		$www = trim($re->fields['enlace']);		
		$tex = trim($re->fields['texto']);
		
		$sale = '<div class="item">';
		 
		  $sale.= '<div class="voz">'.$voz.'</div>';
		  $sale.= '<div class="renglon">';
		  	$sale.= '<div class="eti">Expte.:</div>';
			if($num!=""){$sale.= " ".$num." -"; }
			if($car!=""){$sale.= " ".$car; }
		  $sale.= '</div>';
				
		  switch(strtoupper($edi)){
			  case "MO": $mo++;
				  $sale.= '<div class="renglon"><span class="eti">Origen: </span>'.$ori.'</div>';
				  break;
			  case "ME": $me++;
				  $sale.=  '<div class="renglon"><span class="eti">Origen: </span>'.$ori.' - Publicado por Editorial citada </div>';
				  break;
			  case "MJ": $mj++;
				  $sale.=  '<div class="renglon"><span class="eti">Origen: </span>'.$ori.' - Publicado por Departamento de Jurisprudencia </div>';
				  break;
			  default: $ot++;
				  $sale.=  '<div class="renglon"><span class="eti">Origen: </span>'.$ori.'</div>';
				  $sale.=  '<div class="renglon"><span class="eti">Editorial: </span>'.$edi.'</div>';
				  break;			
		  }//switch
		  
			  
		  $Ip = getRealIpAddr(); 
		 		  
		  if(strtoupper($edi)=="MO"){
			  if($www!=""){$sale.= '<div class="renglon der"><a href="'.$www.'" target="_blank" title="Fallo Completo">Fallo</a></div>'; }
			  else{
				  $sale.= '<div class="renglon der">';
				  $sale.= "<a title='Fallo Completo' href='http://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/fallo.php?id=$idF' target='_blank' >Fallo</a>";			
				  $sale.= '</div>';
			  }  
		  }else{
			  if($Ip!=""){
			  
				if($www!=""){$sale.= '<div class="renglon der"><a href="'.$www.'" target="_blank" title="Fallo Completo">Fallo</a></div>'; }
				else{
				  $sale.= '<div class="renglon der">';
				  $sale.= "<a title='Fallo Completo' href='http://wwwjuri.jus.mendoza.gov.ar/biblioteca/interno/boletines2/fallo.php?id=$idF' target='_blank' >Fallo</a>";			
				  $sale.= '</div>';
				}  		  
			  
			  
			  }
		  
		  }
		  
		  

		
		$sale.= '</div>'; // <div class="item">	
		switch(strtoupper($edi)){
			case "MO": $Fmo.= $sale; break;
			case "ME": $Fme.= $sale; break;
			case "MJ": $Fmj.= $sale; break;
			default: $Fot.= $sale; break;
		}//switch		
		
			
		
		$re->MoveNext();
	}//while
	
	if($mo>0){$Fmo = '<h5>Fallos de Mendoza Proporcionados por los Tribunales de Origen: '.$mo.'</h5>'.$Fmo;}
	if($me>0){$Fme = '<h5>Fallos de Mendoza Publicados por Editoriales: '.$me.'</h5>'.$Fme;}
	if($mj>0){$Fmj = '<h5>Fallos de Mendoza Publicados por Jurisprudencia: '.$mj.'</h5>'.$Fmj;}
	if($ot>0){$Fot = '<h4>FALLOS PUBLICADOS POR EDITORIALES: '.$ot.'</h4>'.$Fot;}
	
	if($mo>0 OR $me>0 OR $mj>0 OR $ot>0){
		$saleF = "<h3>JURISPRUDENCIA - Fallos: ".($mo + $me + $mj+ $ot)."</h3>";
		if($mo>0 OR $me>0 OR $mj>0){$saleF.= '<h4>FALLOS DESTACADOS DE MENDOZA: '.($mo + $me + $mj).'</h4>'; }
	}
	$saleF.= $Fmo.$Fme.$Fmj.$Fot;
	return $saleF;
	
}

?>