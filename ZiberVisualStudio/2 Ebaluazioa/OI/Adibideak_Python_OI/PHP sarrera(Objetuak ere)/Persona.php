
<?php 
    class Persona
    {
        protected $nombre;
        protected $apellido;
        protected $edad;

        public function __construct($nombre, $apellido, $edad)
        {
            $this->nombre = $nombre;
            $this->apellido= $apellido;
            $this->edad = $edad;
        }




        public function getNombre()
        {
            return $this->nombre;
        }
        public function setNombre($izenBerria)
        {
            $this->nombre = $izenBerria;
        }

        
        public function getApellido()
        {
            return $this->apellido;
        }
        public function setApellido($apellido)
        {
            $this->apellido = $apellido;
        }

        public function getEdad()
        {
            return $this->edad;
        }

        public function setEdad($edad){
            $this->edad = $edad;
        }

        
        public function nombreCompleto()
        {
            return "{$this->nombre} {$this->apellido} {$this->edad}";
        }

    }
?>