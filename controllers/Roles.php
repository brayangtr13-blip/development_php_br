<?php

require_once "models/Rol.php";

class Roles {
   
   public function main(){

   // Obj01: Instanciar la Clase Rol (Crear Objeto)
   $rol01 = new Rol;
   // Código de rol: Capturar y Mostrar
   $rol01->setRolCode(1);
   $rol01->setRolName("admin");
   echo  "id: " . $rol01->getRolCode() ."<br>";
   echo " nombre: " . $rol01->getRolName() . "<br><br>";
   

   
   //iniciar clase rol 
   $rol02 = new Rol;
   // Código de rol: Capturar y Mostrar
   $rol02->setRolCode(2);
   echo  "id: " . $rol02->getRolCode() . "<br>";
   $rol02->setRolName("vendedor");
   echo " nombre: " . $rol02->getRolName() . "<br><br>";
   

   //iniciar clase rol 
   $rol03 = new Rol;
   
   //
   $rol03->setRolCode(3);
   echo  "id: " . $rol03->getRolCode() . "<br>";
   $rol03->setRolName("cliente");
   echo " nombre: " . $rol03->getRolName() . "<br><br>";


// Obj04:iniciar clase rol 
   echo "METODO CONSTRUCTOR <br><br>";
   $rol04 = new Rol(4, "Cajero");
   echo  "id: " . $rol04->getRolCode() . "<br>";
   echo " nombre: " . $rol04->getRolName() . "<br><br>";
}
}   
   
   


