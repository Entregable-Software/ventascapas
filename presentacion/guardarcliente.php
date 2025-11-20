<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <div>
        <?php
            require_once '../entidades/Cliente.php';;
            require_once '../interfaces/ICliente.php';
            require_once '../logica/LCliente.php';
            $log =new LFamilia();
            $familias = $log->cargar();
            header('Location: cargarfamilias.php');
        ?>
        <h1>Insercion de Cliente</h1>
        <hr>
        <form action="" method="post">
            <input type="text" name="txtNom" placeholder="Ingrese Nombre">
            <select name="cbxFam" id="">
                <option value="0">Seleccione</option>
                <?php  
                    foreach($familias as $f){
                ?>
                <option value="<?=$f->getIdFamilia()?>"><?=$f->getNombre()?></option>
                <?php  
                    }
                ?>
            </select>
            <br>
            <input type="submit" value="Guardar">
        </form>
    </div>
</body>
</html>