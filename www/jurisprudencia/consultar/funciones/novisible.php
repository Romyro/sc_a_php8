<?php 
if($_SERVER['REQUEST_TIME'] > strtotime('2012-10-23 10:50') AND $_SERVER['REQUEST_TIME'] < strtotime('2012-10-23 12:50') ){header("Location: http://www.jus.mendoza.gov.ar/jurisprudencia/consultar/sinservicio.php");
exit;
}
?>