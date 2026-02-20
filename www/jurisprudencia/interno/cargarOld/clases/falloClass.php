<?php session_start() ?>
<?php
class Fallo{
	//Propiedades públicas
	public $id;
	public $fallo;
	public $relacionados;
	public $fecha;
	public $expediente;
	public $actor;
	public $demandado;
	public $objeto;
	public $magistrados;
	public $instancia;
	public $circunscripcion;
	public $tipo;
	public $libro;
	public $fojas;
	public $alta;
	public $f_completo;
	public $existefallo;
	
	//Métodos Públicos
	public function consultar(){
		$this->armarConsultaFallo();
		$ff = $this->consultaFallo;
		echo $ff;
	}
	
	//Propiedades Privadas
	private $consultaFallo = "";
	//Métodos Privados
	private function armarConsultaFallo(){
		$this->consultaFallo = "SELECT * FROM sc_fallos WHERE sc_fallos.id = $this->id";
	}	
}
?>