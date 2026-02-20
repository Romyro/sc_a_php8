<?php 
echo phpinfo(); exit;

$host = gethostbyaddr($REMOTE_ADDR);
echo "host: ".$host;
exit;
?>

<?php

//Script hecho por Raul Gerardo Marmolejo Velázquez
//Para el manejo de fechas, horas e información del
//navegador en español.
//Distribución gratuita
//Dudas, comentarios y/o sugerencias
//raul@marmolejo.net
//rm3 KrEaTiOnZ 2002
// http://www.lawebdelprogramador.com
//http://www.lawebdelprogramador.com/codigo/PHP/119-Informacion-del-equipo-y-usuario.html
 

$dia=date("w");

switch($dia)

{

	case 0:$dia="Domingo";break;

	case 1:$dia="Lunes";break;

	case 2:$dia="Martes";break;

	case 3:$dia="Miércoles";break;

	case 4:$dia="Jueves";break;

	case 5:$dia="Viernes";break;

	case 6:$dia="Sábado";break;

}

 

//date("w") nos devuelve el número del día con el switch case lo

//aplicamos a el día correspondiente en Español.

 

$mes=date("n");

switch($mes)

{

	case 1:$mes="Enero";break;

	case 2:$mes="Febrero";break;

	case 3:$mes="Marzo";break;

	case 4:$mes="Abril";break;

	case 5:$mes="Mayo";break;

	case 6:$mes="Junio";break;

	case 7:$mes="Julio";break;

	case 8:$mes="Agosto";break;

	case 9:$mes="Septiembre";break;

	case 10:$mes="Octubre";break;

	case 11:$mes="Noviembre";break;

	case 12:$mes="Diciembre";break;

}

 

//date("n") nos devuelve el número del mes con el switch case lo

//aplicamos a el mes correspondiente en Español.

 

$numero=date("j");

$anio=date("Y");

//Tomamos directos el día del mes y el año.

 

$difhor = "+1"; //Diferencia horaria entre el server y la Laguna.

$ajuste = ($difhor * 60 * 60); //Ajustamos por horas 60 seg* 60 min.

$hora = date("g:i  a",time() + $ajuste); //la hora es igual a la hora del server + el ajuste.

$browser_type = getenv("HTTP_USER_AGENT");

If (preg_match("/MSIE/i", "$browser_type")) {

	$navegador="Microsoft Internet Explorer";

} else if (preg_match("/Mozilla/i", "browser_type")) {

	$navegador="Netscape Comunicator";

} else {

	$navegador="$browser_type"; }

 

$ip=getenv("REMOTE_ADDR");

$puerto=getenv("REMOTE_PORT");

 

//EJEMPLOS de como usar el script.

print("Hoy es $dia $numero de $mes del $anio");

print ("<br>Son las: $hora");

print ("<br>IP: $ip");

print ("<br>Puerto: $puerto");

print ("<br>Navegador: $navegador");


echo "<br>php_uname: ".php_uname();
exit;
?> 
 
    <?php
        function get_real_ip()
        {
     
            if (isset($_SERVER["HTTP_CLIENT_IP"]))
            {
                return $_SERVER["HTTP_CLIENT_IP"];
            }
            elseif (isset($_SERVER["HTTP_X_FORWARDED_FOR"]))
            {
                return $_SERVER["HTTP_X_FORWARDED_FOR"];
            }
            elseif (isset($_SERVER["HTTP_X_FORWARDED"]))
            {
                return $_SERVER["HTTP_X_FORWARDED"];
            }
            elseif (isset($_SERVER["HTTP_FORWARDED_FOR"]))
            {
                return $_SERVER["HTTP_FORWARDED_FOR"];
            }
            elseif (isset($_SERVER["HTTP_FORWARDED"]))
            {
                return $_SERVER["HTTP_FORWARDED"];
            }
            else
            {
                return $_SERVER["REMOTE_ADDR"];
            }
     
        }
        echo get_real_ip();
		exit;

?>

<?php
$indicesServer = array('PHP_SELF',
'argv',
'argc',
'GATEWAY_INTERFACE',
'SERVER_ADDR',
'SERVER_NAME',
'SERVER_SOFTWARE',
'SERVER_PROTOCOL',
'REQUEST_METHOD',
'REQUEST_TIME',
'REQUEST_TIME_FLOAT',
'QUERY_STRING',
'DOCUMENT_ROOT',
'HTTP_ACCEPT',
'HTTP_ACCEPT_CHARSET',
'HTTP_ACCEPT_ENCODING',
'HTTP_ACCEPT_LANGUAGE',
'HTTP_CONNECTION',
'HTTP_HOST',
'HTTP_REFERER',
'HTTP_USER_AGENT',
'HTTPS',
'REMOTE_ADDR',
'REMOTE_HOST',
'REMOTE_PORT',
'REMOTE_USER',
'REDIRECT_REMOTE_USER',
'SCRIPT_FILENAME',
'SERVER_ADMIN',
'SERVER_PORT',
'SERVER_SIGNATURE',
'PATH_TRANSLATED',
'SCRIPT_NAME',
'REQUEST_URI',
'PHP_AUTH_DIGEST',
'PHP_AUTH_USER',
'PHP_AUTH_PW',
'AUTH_TYPE',
'PATH_INFO',
'ORIG_PATH_INFO') ;

echo '<table cellpadding="10">' ;
foreach ($indicesServer as $arg) {
    if (isset($_SERVER[$arg])) {
        echo '<tr><td>'.$arg.'</td><td>' . $_SERVER[$arg] . '</td></tr>' ;
    }
    else {
        echo '<tr><td>'.$arg.'</td><td>-</td></tr>' ;
    }
}
echo '</table>' ; 
$hostname = gethostbyaddr($_SERVER['REMOTE_ADDR']);
echo '<hr>';

$ip = gethostbyname('www2');

echo $ip.'<hr>';
/*
$link = fbsql_connect("localhost", "_SYSTEM", "secret")
    or die("No se puede conectar");
echo "Conectado correctamente";
fbsql_close($link);
*/
$hosts = gethostbynamel('www2');
print_r($hosts);


//echo $hostname;
//echo "Username: " . $_SERVER["PHP_AUTH_USER"] . ", Password: " . $_SERVER["PHP_AUTH_PW"];
/*

  if (!isset($_SERVER['PHP_AUTH_USER'])) {
       Header("WWW-Authenticate: Basic realm=\"My Realm\"");
       Header("HTTP/1.0 401 Unauthorized");
       echo "Text to send if user hits Cancel button\n";
       exit;
       } else {
   echo "Hello {$_SERVER['PHP_AUTH_USER']}";
   echo "<p>You entered {$_SERVER['PHP_AUTH_PW']} as your password.</p>";
  }*/
  
//echo '¡Mi nombre de usuario es ' . $_ENV["USER"] . '!';
/*
function get_contents() {
  file_get_contents("http://www2.jus.mendoza.gov.ar");
  var_dump($http_response_header);
}
get_contents();
var_dump($http_response_header);
*/
/*
function parseHeaders( $headers )
{
    $head = array();
    foreach( $headers as $k=>$v )
    {
        $t = explode( ':', $v, 2 );
        if( isset( $t[1] ) )
            $head[ trim($t[0]) ] = trim( $t[1] );
        else
        {
            $head[] = $v;
            if( preg_match( "#HTTP/[0-9\.]+\s+([0-9]+)#",$v, $out ) )
                $head['reponse_code'] = intval($out[1]);
        }
    }
    return $head;
}

print_r(parseHeaders($http_response_header));
*/
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
<title>Documento sin t&iacute;tulo</title>
</head>

<body>

</body>
</html>
