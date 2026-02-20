<?php error_reporting(E_ALL);
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
header("Cache-Control: no-store, no-cache, must-revalidate"); 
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
/*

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
		$datos.= $obs;	
	}//(cant==1)
	$db->Close();
	echo utf8_encode($datos);
}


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
		$linksABM.= '&nbsp;&nbsp; - &nbsp;&nbsp;';	
		$linksABM.= '<a href="#" onClick="edita(\''.$idu.'\')">Modificar</a>';
		$linksABM.= '&nbsp;&nbsp; - &nbsp;&nbsp;';
		$linksABM.= '<a href="#" onClick="elimina(\''.$idu.'\')">Eliminar</a>';
		$linksABM.= '</div>';
		$datos.= $linksABM;
		//Armar Datos del Cliente
		$datos.= '<div class="esCliente">';	
		if($cat=="F"){$datos.='<div class="funcionario">FUNCIONARIO</div>'; }
		if($cat=="M"){$datos.='<div class="magistrado">MAGISTRADO</div>'; }
		//$datos.= '<label class="color">DATOS PERSONALES</label><br>';
		$datos.= '<b class="mayor">'.$ape.", ".$nom.'. ';
		$datos.= $tip.' '.$dni.'</b><br><br>';
		$datos.= '<label class="color">DATOS LABORALES</label><br>';
		$datos.= '<b>'.$car." - ".$domL.'</b><br>';
		$datos.= '<label>Tel&eacute;fono: </label><b>'.$telL.'</b>';
		if($maiL!=""){
			$datos.= ' - <label>E-mail: </label><a href="mailto:'.$maiL.'" class="correo">'.$maiL.'</a><br><br>';
		}
		$datos.= '<label class="color">DATOS PARTICULARES</label><br>';
		$datos.= '<label>Domicilio: </label><b>'.$domP.'</b><br>';
		$datos.= '<label>Tel&eacute;fono/s: </label><b>'.$telP.' ';
		$datos.= ''.$celu.'</b><br>';
		if($maiP!=""){
			$datos.= '<label>E-mail: </label><a href="mailto:'.$maiP.'" class="correo">'.$maiP.'</a>';
		}
		if($obs!=""){$datos.='<br><span class="observaciones">'.$obs.'</span>'; }
		$datos.= '<br></div>';
	}//(cant==1)
	$db->Close();
	echo utf8_encode($datos);
}

if($funcion=="ve"){
	$listado = ""; $cant=0;
	if($categoria=="t"){$categoria="%"; }
	$query = "SELECT id_usuario, apellido, nombre, tipodoc, dni, cargo FROM uni_clientes WHERE categoria LIKE '".$categoria."' ORDER BY apellido, nombre "; //echo $query; exit; *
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
		$listado='<div id="lista">'.$listado.'</div>';
	}//(cant>0)
	$db->Close();	
	echo $cant.'@@'.utf8_encode($listado);
}

if($funcion=="buscaDni"){
	$listado = "";
	$query = "SELECT id_usuario, apellido, nombre, tipodoc, dni, cargo FROM uni_clientes WHERE dni LIKE '".$dni."%' ORDER BY apellido, nombre "; //echo $query; exit; *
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
			$linea = '<div class="linkC"><a href="#" onClick="buscaTodo(\''.$idu.'\')">';
			$linea.= $ape.', '.$nom.'. '.$car.'. '.$tip.' '.$dni;
			$linea.= '</a></div>';
			$listado.= $linea;	
		  	$result->MoveNext();
		}//while(!$result->EOF){
	}//(cant>0)
	$db->Close();
	echo utf8_encode($listado);
}
*/
?>

