<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <h1>Modulo de Cliente</h1>
        <hr>
        <a href="guardarcliente.php"> Crear Nuevo</a>
        <?php
            require_once '../interfaces/ICliente.php';
            require_once '../entidades/Cliente.php';
            require_once '../logica/LCliente.php';
            $log=new LCliente();
            $cliente= $log->cargar();
        ?>
        <table border='1'>
            <thead>
                <tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Descripcion</th>
                    <th>Modificar</th>
                    <th>Borrar</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach($cliente as $cli){
                ?>
                <tr>
                    <td><?=$cat->getIdCliente()?></td>
                    <td><?=$cat->getNombre()?></td>
                    <td><?=$cat->getDescripcion()?></td>  

                    <td><a href="modificarcliente.php">Modificar</a></td>
                    <td><a href="borrarcliente.php?idfam=<?=$f[0]?>">Borrar</a></td>
                </tr>
                <?php
                    }
                ?>
            </tbody>
        </table>

    </div>
</body>
</html>
<?php
