<?php 
class Conect_MySql {   
    private $obj = array(
        "dbname" => "siad",
        "dbuser" => "root",
        "dbpwd"  => "", // Sin contraseña
        "dbhost" => "localhost"
    );

    private $db_connect_id;
    private $q_id;
    public $query_count = 0;

    // Constructor que inicializa la conexión
    public function __construct() {
        $this->connect();
    }

    // Método para conectar a la base de datos
    private function connect() {
        $this->db_connect_id = mysqli_connect(
            $this->obj['dbhost'],
            $this->obj['dbuser'],
            $this->obj['dbpwd'],
            $this->obj['dbname']
        );

        if (!$this->db_connect_id) {
            die("❌ Error: No se puede conectar a MySQL: " . mysqli_connect_error());
        }
    }

    // Ejecutar consultas
    public function execute($query) {       
        $this->q_id = mysqli_query($this->db_connect_id, $query);        
        if (!$this->q_id) {
            die("❌ ERROR: No se puede ejecutar la consulta.<br> $query <br>Error: " . mysqli_error($this->db_connect_id));
        }         
        $this->query_count++; 
        return $this->q_id;    
    }

    // Obtener una fila como array asociativo
    public function fetch_row($q_id = "") {
        if ($q_id == "") {
            $q_id = $this->q_id;
        }
        return mysqli_fetch_array($q_id, MYSQLI_ASSOC);
    }   

    // Obtener cantidad de filas en el resultado
    public function get_num_rows() {
        return mysqli_num_rows($this->q_id);
    }

    // Obtener número de filas afectadas en una consulta
    public function get_row_affected() {
        return mysqli_affected_rows($this->db_connect_id);
    }

    // Obtener el último ID insertado
    public function get_insert_id() {
        return mysqli_insert_id($this->db_connect_id);
    }

    // Liberar memoria del resultado
    public function free_result($q_id = "") {
        if ($q_id == "") {
            $q_id = $this->q_id;
        }
        mysqli_free_result($q_id);
    }   

    // Cerrar conexión a la base de datos
    public function close_db() {
        return mysqli_close($this->db_connect_id);
    }
}
?>
