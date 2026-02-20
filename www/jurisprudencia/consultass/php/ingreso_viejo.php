<? php;
require("/dat/php/biblioteca.php");
require("/dat/php/bases.php");


// ****************** FUNCIONES PHP ***********************
function cabecera() {
print("<html><head>
<script>
function llamar(x) {
if (x==1) {location.href='../carga/principal.php';}
if (x==2) {history.back();}
}
</script>
</head><body>");
}

// ****************** CUERPO DEL PROGRAMA *****************

		// .........................................
		$link=abrir("juris_carga");
		// .........................................

if ($link) {
if ($usuario=='juris_corte')  {
		$men = 'Suprema Corte de Justicia - Base: Jurisprudencia de Corte';
		$bases='corte';}
		
		setcookie ("user", $usuario,time()+55600, "/", "", 0);
		setcookie ("basec", $bases,time()+55600, "/", "", 0);
		//setcookie ("clave", $claves,time()+55600, "/", "", 0);
		setcookie ("men", $men,time()+55600, "/", "", 0);

cabecera();
print("<center><h1>ACCESO PERMITIDO</h1><br>
<b><h3>$men</b></h3><br><br><br>
Un momento por favor.... Activando sistema de CARGA Y ADMINISTRACION ....<br><br>
<script>setTimeout('llamar(1)',2500)</script>");}

else {
cabecera();
print("<br><br><center><h1>ERROR... ACCESO NO PERMITIDO</h1><br><br><br>
Por favor intente nuevamente....<br><br><br>
<script>setTimeout('llamar(2)',2500)</script>");
}
?>