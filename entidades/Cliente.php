<?php
    class Cliente{
        private $idcliente;
        private $nombre;
        private $idfamilia;

        public function getIdCliente(){
            return $this->idcliente;
        }
        public function setIdCliente($idcliente){
            $this->idcliente = $idcliente;
        }

        public function getNombre(){
            return $this->nombre;
        }
        public function setNombre($nombre){
            $this->nombre = $nombre;
        }

        public function getIdFamilia(){
            return $this->idfamilia;
        }
        public function setIdFamilia($idfamilia){
            $this->idfamilia = $idfamilia;
        }
        
    }
?>