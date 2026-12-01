
<?php

class Emprestimo {

    private $id;

    private $data_emprestimo;
    private $data_devolucao;
    private $usuario;

    public function getId() {
        return $this->id;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getCodigo() {
        return $this->codigo;
    }

    public function setCodigo($codigo) {
        $this->codigo = $codigo;
    }

    public function getData_emprestimo() {
        return $this->data_emprestimo;
    }

    public function setData_emprestimo($data) {
        $this->data_emprestimo = $data;
    }

    public function getData_devolucao() {
        return $this->data_devolucao;
    }

    public function setData_devolucao($data) {
        $this->data_devolucao = $data;
    }


    public function getUsuario() {
        return $this->usuario;
    }

    public function setUsuario($usuario) {
        $this->usuario = $usuario;
    }
}
