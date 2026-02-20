<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
//header("Cache-Control: no-store, no-cache, must-revalidate"); 
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}
//exit;
?>
<?php


if($funcion=="edita"){
	$query = "SELECT * FROM uni_clientes WHERE id_usuario LIKE '".$id."' "; //echo $query; exit; *
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant;
	$datos = "";
	if($cant==1){ 	
		$idu = $result->fields['id_usuario'];
		$datos.= $idu."@@";
		$ape = $result->fields['apellido'];
		$datos.= $ape."@@";
		$nom = $result->fields['nombre'];
		$datos.= $nom."@@";
		$tip = $result->fields['tipodoc'];
		$datos.= $tip."@@";
		$dni = $result->fields['dni'];
		$datos.= $dni."@@";
		$car = $result->fields['cargo'];
		$datos.= $car."@@";
		$domL = $result->fields['dom_lab'];
		$datos.= $domL."@@";
		$telL = $result->fields['tel_lab'];
		$datos.= $telL."@@";
		$maiL = $result->fields['mail_lab'];
		$datos.= $maiL."@@";
		$domP = $result->fields['dom_part'];
		$datos.= $domP."@@";
		$telP = $result->fields['telf_part'];
		$datos.= $telP."@@";
		$celu = $result->fields['telm_part'];
		$datos.= $celu."@@";
		$maiP = $result->fields['mail_part'];	
		$datos.= $maiP."@@";	
		$obs = $result->fields['observaciones'];	
		$datos.= $obs."@@";	
		$categoria = $result->fields['categoria'];	
		$datos.= trim($categoria);
	}//(cant==1)
	$db->Close();
	echo utf8_encode($datos);
}
/*
if($funcion=="buscaTodo"){
	$query = "SELECT * FROM uni_clientes WHERE id_usuario LIKE '".$id."' "; 
	$query.= "ORDER BY apellido, nombre "; //echo $query; exit; *
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant;
	$datos = "";
	if($cant==1){ 	
		$idu = $result->fields['id_usuario'];
		$ape = $result->fields['apellido'];
		$nom = $result->fields['nombre'];
		$tip = $result->fields['tipodoc'];
		$dni = $result->fields['dni'];
		$car = $result->fields['cargo'];
		$cat = $result->fields['categoria'];
		$domL = $result->fields['dom_lab'];
		$telL = $result->fields['tel_lab'];
		$maiL = $result->fields['mail_lab'];
		$domP = $result->fields['dom_part'];
		$telP = $result->fields['telf_part'];
		$celu = $result->fields['telm_part'];
		$maiP = $result->fields['mail_part'];		
		$obs = 	$result->fields['observaciones'];		
		//Armar Links para cargar nuevo, modificar o eliminar			
		$linksABM = '<div class="linksB"><a href="#" onClick="elige(\'carga\')">Cargar Nuevo</a>';
		//$linksABM.= '&nbsp;&nbsp; - &nbsp;&nbsp;';	
		$linksABM.= '<a href="#" onClick="edita(\''.$idu.'\')">Modificar</a>';
		//$linksABM.= '&nbsp;&nbsp; - &nbsp;&nbsp;';
		$linksABM.= '<a href="#" onClick="elimina(\''.$idu.'\')">Eliminar</a>';
		$linksABM.= '</div>';
		$datos.= $linksABM;
		//Armar Datos del Cliente
		$datos.= '<div id="esCliente">';	
		if($cat=="F"){$datos.='<div class="funcionario">FUNCIONARIO</div>'; }
		if($cat=="M"){$datos.='<div class="magistrado">MAGISTRADO</div>'; }
		if($cat=="J"){$datos.='<div class="magistrado">JUBILADO</div>'; }
		if($cat=="R"){$datos.='<div class="otro">OTROS</div>'; }
		//$datos.= '<label class="color">DATOS PERSONALES</label><br>';
		$datos.= '<b class="mayor">'.$ape.", ".$nom.'. ';
		$datos.= $tip.' '.$dni.'</b>';
		if(trim(strtoupper($obs))==="FF"){$datos.= '<br><span style="color:#C48888; font-weight:bold; ">FALTA FICHA</span>'; }
		if(trim(strtoupper($obs))==="AF"){$datos.= '<br><span style="color:#C48888; font-weight:bold; ">ACTUALIZAR FICHA</span>'; }
		$datos.='<br><br>';
		$datos.= '<label class="color">DATOS LABORALES</label><br>';
		$datos.= '<b>'.$car." - ".$domL.'</b><br>';
		$datos.= '<label>Tel&eacute;fono: </label><b>'.$telL.'</b>';
		if($maiL!=""){
			$datos.= ' - <label>E-mail: </label><a href="mailto:'.$maiL.'" class="correo">'.$maiL.'</a><br>';
		}
		$datos.= '<br><br><label class="color">DATOS PARTICULARES</label><br>';
		$datos.= '<label>Domicilio: </label><b>'.$domP.'</b><br>';
		$datos.= '<label>Tel&eacute;fono/s: </label><b>'.$telP.' ';
		$datos.= ''.$celu.'</b><br>';
		if($maiP!=""){
			$datos.= '<label>E-mail: </label><a href="mailto:'.$maiP.'" class="correo">'.$maiP.'</a>';
		}
		if($obs!="" AND trim(strtoupper($obs))!="FF" AND trim(strtoupper($obs))!="AF"){$datos.='<br><span class="observaciones">'.$obs.'</span>'; }
		$datos.= '<br></div>';
	}//(cant==1)
	$db->Close();
	echo utf8_encode($datos);
}

if($funcion=="ve"){
	$listado = ""; $cant=0;
	if($categoria=="t"){$categoria="%"; }
	$query = "SELECT id_usuario, apellido, nombre, tipodoc, dni, cargo FROM uni_clientes WHERE categoria LIKE '".$categoria."' ORDER BY apellido, nombre "; //echo $query; exit; 
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant;
	
	if($cant>0){ 
		while(!$result->EOF){		
			$idu = $result->fields['id_usuario'];
			$ape = $result->fields['apellido'];
			$nom = $result->fields['nombre'];
			$tip = $result->fields['tipodoc'];
			$dni = $result->fields['dni'];
			$car = $result->fields['cargo']; 
			//ARMAR LISTADO
			$linea = '<div class="linkC" id="d'.$idu.'"><a id="a'.$idu.'"onClick="buscaTodo(\''.$idu.'\')">';
			$linea.= $ape.', '.$nom.'. '.$car.'. '.$tip.' '.$dni;
			$linea.= '</a></div>';
			$listado.= $linea;	
		  	$result->MoveNext();
		}//while(!$result->EOF){
		//$listado='<div id="lista" style="margin-top:5px;">'.$listado.'</div>';
	}//(cant>0)
	$db->Close();	
	echo $cant.'@@'.utf8_encode($listado);
}

if($funcion=="buscaEvt"){
	$listado = ""; 
	$cant = 0;
	$query = "SELECT id_usuario, apellido, nombre, tipodoc, dni, cargo FROM uni_clientes ";
	$query.= "WHERE ";
	if($busca=="D"){$query.= "dni LIKE '".$dni."%' "; }
	if($busca=="A"){$query.= "apellido LIKE '".$ape."%' "; }
	$query.= "ORDER BY apellido, nombre "; //echo $query; exit; 
	$result = $db->Execute($query) or die("ERROR en: $query." . $db->ErrorMsg());
	$cant = $result->RecordCount(); //echo $cant;
	if($cant>0){
		while(!$result->EOF){	
			
			$idu = $result->fields['id_usuario'];
			$ape = $result->fields['apellido'];
			$nom = $result->fields['nombre'];
			$tip = $result->fields['tipodoc'];
			$dni = $result->fields['dni'];
			$car = $result->fields['cargo'];
			//ARMAR LISTADO
			$linea = '<div class="linkC"><a onClick="buscaTodo(\''.$idu.'\')">';
			$linea.= $ape.', '.$nom.'. '.$car.'. '.$tip.' '.$dni;
			$linea.= '</a></div>';
			$listado.= $linea;	
		  	$result->MoveNext();
		}//while(!$result->EOF){
	}//($cant>0)
	
	$db->Close();
	echo $cant."@@".utf8_encode($listado);
}
*/
if($funcion=="buscaCli"){
	$listado= ""; $datos="";
	$can = 0;
	$sql = "SELECT * FROM uni_clientes ";
	$sql.= "WHERE ";
	if($busca=="D"){$sql.= "dni LIKE '".$dni."%' "; }
	if($busca=="A"){$sql.= "apellido LIKE '".$ape."%' "; }
	if($busca=="Todo"){$sql.= "id_usuario LIKE '".$id."' "; }
	if($busca=="Lista"){
		if($categoria=="t"){$categoria="%"; }
		$sql.= "categoria LIKE '".$categoria."' ";
	}
	$sql.="AND categoria NOT LIKE 'I' ";
	$sql.= "ORDER BY apellido, nombre "; 

	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $cant;
	if($can>0){
		while(!$res->EOF){				
			$idu = $res->fields['id_usuario'];
			$ape = $res->fields['apellido'];
			$nom = $res->fields['nombre'];
			$tip = $res->fields['tipodoc'];
			$dni = $res->fields['dni'];
			$car = $res->fields['cargo'];			
			$cat = $res->fields['categoria'];
			$domL = $res->fields['dom_lab'];
			$telL = $res->fields['tel_lab'];
			$maiL = $res->fields['mail_lab'];
			$domP = $res->fields['dom_part'];
			$telP = $res->fields['telf_part'];
			$celu = $res->fields['telm_part'];
			$maiP = $res->fields['mail_part'];		
			$obs = 	$res->fields['observaciones'];		
						
			if($busca!="Todo"){			
				//ARMAR LISTADOS
				$linea = '<div class="linkC"><a onClick="buscaTodo(\''.$idu.'\')">';
				$linea.= $ape.', '.$nom.'. '.$car.'. '.$tip.' '.$dni;
				$linea.= '</a></div>';
				$listado.= $linea;	
			}//($busca!="Todo")
			
			if($busca=="Todo" && $can==1){						
				//Armar Links para cargar nuevo, modificar o eliminar			
				$linksABM = '<div class="linksB">';
				$linksABM.= '<a href="#" onClick="edita(\''.$idu.'\')">Modificar</a>';				
				$linksABM.= '<a href="#" onClick="elimina(\''.$idu.'\')">Eliminar</a>';
				$linksABM.= '<a href="#" onClick="busca()">Cancelar</a>';
				$linksABM.= '</div>';
				$listado.= $linksABM;
				//Armar Datos del Cliente
				$listado.= '<div id="esCliente">';	
				if($cat=="F"){$listado.='<div class="funcionario">FUNCIONARIO</div>'; }
				if($cat=="M"){$listado.='<div class="magistrado">MAGISTRADO</div>'; }
				if($cat=="J"){$listado.='<div class="magistrado">JUBILADO</div>'; }
				if($cat=="R"){$listado.='<div class="otro">OTROS</div>'; }				
				$listado.= '<b class="mayor">'.$ape.", ".$nom.'. ';
				$listado.= $tip.' '.$dni.'</b>';
				if(trim(strtoupper($obs))==="FF"){$listado.= '<br><span style="color:#C48888; font-weight:bold; ">FALTA FICHA</span>'; }
				if(trim(strtoupper($obs))==="AF"){$listado.= '<br><span style="color:#C48888; font-weight:bold; ">ACTUALIZAR FICHA</span>'; }
				$listado.='<br><br>';
				$listado.= '<label class="color">DATOS LABORALES</label><br>';
				$listado.= '<b>'.$car." - ".$domL.'</b><br>';
				$listado.= '<label>Tel&eacute;fono: </label><b>'.$telL.'</b>';
				if($maiL!=""){
					$listado.= ' - <label>E-mail: </label><a href="mailto:'.$maiL.'" class="correo">'.$maiL.'</a><br>';
				}
				$listado.= '<br><br><label class="color">DATOS PARTICULARES</label><br>';
				$listado.= '<label>Domicilio: </label><b>'.$domP.'</b><br>';
				$listado.= '<label>Tel&eacute;fono/s: </label><b>'.$telP.' ';
				$listado.= ''.$celu.'</b><br>';
				if($maiP!=""){
					$listado.= '<label>E-mail: </label><a href="mailto:'.$maiP.'" class="correo">'.$maiP.'</a>';
				}
				if($obs!="" AND trim(strtoupper($obs))!="FF" AND trim(strtoupper($obs))!="AF"){$listado.='<br><span class="observaciones">'.$obs.'</span>'; }
				$listado.= '<br></div>';
				
			}//($busca=="Todo" && $can==1)
			
		  	$res->MoveNext();
		}//while(!$res->EOF){
	}//($cant>0)
	
	$db->Close();
	echo $can."@@".utf8_encode($listado);
}
?>

