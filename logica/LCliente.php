<?php
    require_once '../datos/DB.php';
    require_once '../entidades/Cliente.php';
    require_once '../interfaces/ICliente.php';
    class LCliente implements ICliente {
        public function cargar(){
            $db= new DB();
            $cn= $db->conectar();
            $sql = "Select * from cliente";
            $ps = $cn->prepare($sql);
            $ps->execute();
            $filas=$ps->fetchAll();
            $cliente = array();
            foreach($filas as $f){
                $cli = new  Cliente();
                $cli->setIdCliente($f[0]);
                $cli->setNombre($f[1]);
                $cli->setIdFamilia($f[2]);
                array_push($cliente, $cli);
            }
            return $cliente;
        }

        public function guardar(Cliente $cliente){
            $db= new DB();
            $cn= $db->conectar();
            $sql = "insert into cliente (nombre, idfamilia) values (:nom, :idfam)";
            $ps = $cn->prepare($sql);
            $ps->bindParam(':nom', $cliente->getNombre());
            $ps->bindParam(':idfam', $cliente->getIdFamilia());
        }
    }
?>