<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>
        <h1>Modulo de categoria</h1>
        <hr>
        <a href="guardarcategoria.php"> Crear Nuevo</a>
        <?php
            require_once '../interfaces/ICategoria.php';
            require_once '../entidades/Categoria.php';
            require_once '../logica/LCategoria.php';
            $log=new LCategoria();
            $categoria= $log->cargar();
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
                    foreach($categoria as $cat){
                ?>
                <tr>
                    <td><?=$cat->getIdCategoria()?></td>
                    <td><?=$cat->getNombre()?></td>
                    <td><?=$cat->getDescripcion()?></td>  

                    <td><a href="modificarcategoria.php">Modificar</a></td>
                    <td><a href="borrarcategoria.php?idcat=<?=$f[0]?>">Borrar</a></td>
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
