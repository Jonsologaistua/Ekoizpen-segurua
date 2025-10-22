<?php
class Persona
          {
             public $nombre;
             public $apellido;
             public $edad;       

                  public function getNombre()
                {
                    return $this->nombre;
                }
                public function setNombre($nombre)
                {
                    $this->nombre = $nombre;
                }
                public function getApellido()
                {
                    return $this->apellido;
                }
                public function setApellido($apellido)
                {
                    $this->apellido = $apellido;
                }
                public function nombreCompleto()
                {
                    return "{$this->nombre} {$this->apellido}";
                } 

                public function calcularEdad()
                {
                    return $this->edad;
                }
                    

             public function __construct($nombre, $apellido, $edad)
                {
                    $this->nombre = $nombre;
                    $this->apellido= $apellido;
                    $this->edad = $edad;
                }



           }
?>