<?php

class Rol {
   
    // ATRIBUTOS
    private $rolCode;
    private $rolName;

    // METODOS

    # metodos Setter y Getter
    
    # Codigo de rol
    public function setRolCode($rolCode){
        $this->rolCode = $rolCode;
    }
    public function getRolCode(){
        return $this->rolCode;
    }

    # Nombre de rol
    public function setRolName($rolName){
        $this->rolName = $rolName;
    }
    public function getRolName(){
        return $this->rolName;
    }
}
?>