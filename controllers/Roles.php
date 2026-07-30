<?php

require_once "models/Rol.php";

class Roles {
   
   public function main(){

   $rol = new Rol;
   
   $rol->setRolCode(0.5);
   echo  "id: " . $rol->getRolCode();
    
   $rol->setRolName("brayan");
   echo " nombre: " . $rol->getRolName();

   

}
}   
   
   


