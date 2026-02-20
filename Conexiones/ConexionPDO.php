<?php
class ConexionPDO {
    private $host = "10.20.251.37";
    private $dbname = "juriscorte";
    private $user = "juris_carga_corte";
    private $pass = "jcc_sc1";
    private $pdo;

    public function __construct() {
        try {
            $this->pdo = new PDO(
                "mysql:host={$this->host};dbname={$this->dbname};charset=utf8",
                $this->user,
                $this->pass
            );
            $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            // Opcional: establecer modo de fetch por defecto
            // $this->pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            die("❌ Error de conexión: " . $e->getMessage());
        }
    }

    // Método para obtener la conexión
    public function getConexion() {
        return $this->pdo;
    }
}
?>
