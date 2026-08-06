<?php

class Rol {
   
    // ATRIBUTOS
    private $rolCode;
    private $rolName;

    // METODOS
    
    // Sobrecarga Constructor
    public function _construct(){
    try{
        $a= func_get_args();
        $i= func_num_args();
        if (method_exists($this,$f='__construct'.$i)) {
            call_user_func_array(array($this,$f),$a);
        }
    } catch (Exception $e) {
        die($e->getMessage());
    }
    
    }
    
    # Constructor: Objeto 00 parámetros
    public function _construct0(){}

     # Constructor: Objeto 02 parámetros
    public function _construct2($rolCode, $rolName){
        $this->rolCode = $rolCode;
        $this->rolName = $rolName;
    }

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