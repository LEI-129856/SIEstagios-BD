<?php
class BD {
    var $conn;

    function ligarBD() {
        $this->conn = mysqli_connect("localhost", "root", "", "projeto_p2");
        if (!$this->conn) {
            die("Erro na ligação à BD");
        }
    }

    
    function executarSQL($sql) {
        return mysqli_query($this->conn, $sql);
    }

    function fecharBD() {
        mysqli_close($this->conn);
    }
}
?>