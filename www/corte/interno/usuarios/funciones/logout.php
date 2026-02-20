<?php
session_start();
session_destroy();
setcookie("Jur_usuario", "", time() - 3600, "/");
echo json_encode(array("status" => "success"));	
?>