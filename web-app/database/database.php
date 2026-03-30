<?php
class database{
    private $Comn;
    public function __construct() {
        $nombrebd='gestor-tareas';
        $host='localhost';
        $usrdb='root';
        $pwrd='';
        $this->Comn = mysqli_connect($host, $usrdb, $pwrd, $nombrebd);
        if (!$this->Comn) {
            die("Error de conexión: " . mysqli_connect_error());
        }
    }
    public function runQuery($sql) {
    $res = mysqli_query($this->Comn, $sql);

    if (!$res) {
        throw new Exception("Error SQL: " . mysqli_error($this->Comn));
    }

    // Liberar resultados extra de procedimientos almacenados
    while (mysqli_more_results($this->Comn)) {
        mysqli_next_result($this->Comn);
    }

    return $res;
}

}