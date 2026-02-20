<?php error_reporting(E_ALL);
header('Content-Type: text/html; charset=UTF-8'); 
include("../../adodb/adodb.inc.php"); 
include('../../../../Connections/bibli.php');
//include('formatos.php');
$db = NewADOConnection("mysql"); 
$db-> Connect("$hostname", "$username", "$password", "$database") or die ("No es posible conectar!"); 
?>
<?php
foreach($_POST AS $clave => $valor) {
	${$clave} = utf8_decode($valor);
	//echo $clave." = ".$valor."\n";
}//exit;
?>

<?php
if($funcion=="buscarUs"){
	//parametros = id_usuario, apellido, nombre, dni, accion
	$u = ""; //usuario
	$can = 0;	
	if($accion=="paraPrestar" OR $accion=="listarDevolver" OR $accion=="neoA"){
		$sql = "SELECT * FROM uni_clientes WHERE apellido LIKE '".$apellido."%' "; //OPTIMIZADA		
		if(isset($nombre) AND $nombre!=""){
			$sql.= "AND nombre LIKE '".$nombre."%' "; //OPTIMIZADA		
		}
	}
	
	if($accion=="neoD"){
		$sql = "SELECT * FROM uni_clientes WHERE dni LIKE '".$dni."%' "; //OPTIMIZADA		
	}
	if($accion=="deudores"){
		$sql = "SELECT *, COUNT(*) AS total "; //OPTIMIZADA
		$sql.= "FROM uni_prestamos uni_prestamos ";
		$sql.= "JOIN uni_clientes uni_clientes ON uni_prestamos.id_usuario = uni_clientes.id_usuario ";		
		if(isset($apellido) AND $apellido !=""){
			$sql.= "AND apellido LIKE '".$apellido."%' "; }
		$sql.= "GROUP BY uni_prestamos.id_usuario ";
		$sql.= "ORDER BY apellido";
		//echo $sql; exit;
	}//($accion=="deudores")
	
	if($accion=="historial"){
		$sql = "SELECT * FROM uni_clientes WHERE id_usuario IN ("; //OPTIMIZADA
		$sql.= "SELECT DISTINCT uni_clientes.id_usuario FROM uni_clientes) ";
		if(isset($apellido)){$sql.= "AND uni_clientes.apellido LIKE '".$apellido."%' "; }
		$sql.= "ORDER BY uni_clientes.apellido "; //echo $sql; exit;
	}//($accion=="historial")

	$res = $db->Execute($sql) or die("ERROR en: $sql." . $db->ErrorMsg());
	$can = $res->RecordCount(); //echo $can; exit;
	if($can>0){$u = armarUsuarios($db,$res,$accion); }
	if($can==0){
		if($accion=="paraPrestar"){
			$u = '<div class="lista"><a onclick="cargarUs()">';
			$u.= '<img src="images/persona22.gif"> Cargar Nuevo Usuario';			
			$u.= '</a></div>';	
		}
	}//$can==0
	$db->Close();
	echo $u;
}

function armarUsuarios($db,$re,$accion){//echo $accion; exit;
	$usuarios = "";
	$cUs = $re->RecordCount(); 
	while(!$re->EOF){	
		$idUs = $re->fields['id_usuario']; //echo $idUs;
		$ape = $re->fields['apellido'];
		$nom = $re->fields['nombre'];
		$tip = $re->fields['tipodoc'];
		$dni = $re->fields['dni'];
		$doL = $re->fields['dom_lab']; 
		$teL = $re->fields['tel_lab']; 
		$maL = $re->fields['mail_lab'];
		$doP = $re->fields['dom_part'];
		$tefP = $re->fields['telf_part']; //telefono fijo
		$temP = $re->fields['telm_part']; //telefono móvil
		$maP = $re->fields['mail_part'];
		
		if($accion=="deudores"){
			$usuarios.= '<div class="lista"><a href="#" onclick="buscarPr(\'\',\''.$idUs.'\',\'\',\'\',\'porUs\')">';
			$usuarios.= $ape.', '.$nom;
			if($doL!=""){$usuarios.= ' - <span class="menor">'.$doL.'</span>'; }
			if($accion=="deudores"){
				$usuarios.= ' - Prestados: <span class="rojo">'.$re->fields['total'].'</span>';
			}
			$usuarios.= '</a></div>';
		}
		
		if($accion=="porUs"){
			$usuarios.='<div class="linea"><span class="apenom">'.$ape.', '.$nom.'</span> ';
			if($doL!=""){$usuarios.= ' - '.$doL; }
			if($teL!=""){$usuarios.= ' - <label>T&eacute;l. </label>'.$teL; }
			if($maL!=""){$usuarios.= ' - <label>Email: </label><a href="mailto:'.$maL.'" class="correo">'.$maL.'</a>'; }		
			$usuarios.='</div>';		
		}	
		
		if($accion=="historial"){
			$usuarios.= '<div class="lista"><a onclick="eligeUsH(\''.$idUs.'\',\''.$ape.'\',\''.$nom.'\')">';
			$usuarios.= $ape.', '.$nom;
			if($doL!=""){$usuarios.= ' - <span class="menor">'.$doL.'</span>'; }			
			$usuarios.= '</a></div>';
		}
				
		if($accion=="paraPrestar"){			
			$usuarios.= '<div class="lista"><a onclick="eligeUs(\''.$idUs.'\',\''.$ape.'\',\''.$nom.'\',\''.$doL.'\',\''.$teL.'\',\''.$maL.'\')">';
			$usuarios.= $ape.', '.$nom;
			if($doL!=""){$usuarios.= ' - <span class="menor">'.$doL.'</span>'; }			
			$usuarios.= '</a></div>';	
		}
		
		if($accion=="neoA" OR $accion=="neoD"){			
			$usuarios.= '<div class="lista"><a onclick="eligeUs(\''.$idUs.'\',\''.$ape.'\',\''.$nom.'\',\''.$doL.'\',\''.$teL.'\',\''.$maL.'\')">';
			if($dni!="" AND $dni!=0){$usuarios.= $dni.' - '; }
			$usuarios.= $ape.', '.$nom;
			if($doL!=""){$usuarios.= ' - <span class="menor">'.$doL.'</span>'; }			
			$usuarios.= '</a></div>';	
		}
		
		if($accion=="listarDevolver"){			
			$usuarios.= '<div class="lista"><a ';
			$usuarios.= 'onclick="buscarPr(\'\',\''.$idUs.'\',\'\',\'\',\'paraDevolver\')">';
			$usuarios.= $ape.', '.$nom;
			if($doL!=""){$usuarios.= ' - <span class="menor">'.$doL.'</span>'; }			
			$usuarios.= '</a></div>';	
		}
		
		if($accion=="paraDevolver"){			
			$usuarios.= '<div class="linea"><span class="apenom">';
			$usuarios.= $ape.', '.$nom.'</span>';
			$usuarios.= '<br>'.$doL;
			$usuarios.= '<br><label>Tel.: </label>'.$teL;
			$usuarios.= ' - <label>Email: </label><a href="mailto:'.$maL.'">'.$maL.'</a>';
			$usuarios.= '</div>';	
		}
		
		if($accion=="boleta"){		
			$usuarios.= '<div class="subcolumns">';
			$usuarios.= '<div class="c100l">';
			$usuarios.= $ape.', '.$nom;
			$usuarios.= '<br>'.$doL;
			$usuarios.= '<br><label>Tel.: </label>'.$teL;
			$usuarios.= ' - <label>Email: </label><a href="mailto:'.$maL.'">'.$maL.'</a>';
			$usuarios.= '</div></div>';					
		}//boleta
		
		
		$re->MoveNext();	
	}//while
	if($cUs>1){
		$usuarios = '<span class="registros"><label>REGISTROS: '.$cUs.'</label></span><div class="listado">'.$usuarios.'</div>';
	}	
	return utf8_encode($usuarios);
}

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

