<?php


    
// Si existe txtID lo asignamos, de lo contrario queda vacio (Operador ternario)
$txtID=(isset($_POST['txtID']))?$_POST['txtID']:""; 
$txtNombre=(isset($_POST['txtNombre']))?$_POST['txtNombre']:"";
$txtApellidoP=(isset($_POST['txtApellidoP']))?$_POST['txtApellidoP']:"";
$txtApellidoM=(isset($_POST['txtApellidoM']))?$_POST['txtApellidoM']:"";
$txtCorreo=(isset($_POST['txtCorreo']))?$_POST['txtCorreo']:"";
// Para archivos se usa la superglobal $_FILES en lugar de $_POST
$txtFoto=(isset($_FILES['txtFoto']["name"]))?$_FILES['txtFoto']["name"]:"";

// Verifica si se ha enviado una acción (botón presionado) a través del método POST. Si existe, la asigna a $accion; de lo contrario, $accion queda vacía.
$accion=(isset($_POST['action']))?$_POST['action']:"";

include("../conexion/conexion.php");


switch($accion){
    case "btnAgregar":
            //$pdo es la variable que contiene la conexión a la base de datos
            // Prepara la consulta SQL para insertar los datos (Nombre, Apellidos, Correo, Foto) en la tabla 'empleados'
            $sentenciaSQL=$pdo->prepare("INSERT INTO empleados(Nombre,ApellidoP,ApellidoM,Correo,Foto) 
            VALUES (:Nombre, :ApellidoP, :ApellidoM, :Correo, :Foto)");

            // bindParam: Vincula un parámetro de la consulta SQL con una variable PHP.
            // Vincula los parámetros de la consulta SQL con las variables PHP correspondientes
            $sentenciaSQL->bindParam(':Nombre',$txtNombre);
            $sentenciaSQL->bindParam(':ApellidoP',$txtApellidoP);
            $sentenciaSQL->bindParam(':ApellidoM',$txtApellidoM);
            $sentenciaSQL->bindParam(':Correo',$txtCorreo);
            $sentenciaSQL->bindParam(':Foto',$txtFoto);

            // Ejecuta la consulta SQL preparada
            $sentenciaSQL->execute();




        echo $txtID;

        echo "Presionaste btnAgregar";
    break;

    case "btnModificar":
            //$pdo es la variable que contiene la conexión a la base de datos
            // Prepara la consulta SQL para actualizar los datos (Nombre, Apellidos, Correo, Foto) en la tabla 'empleados' donde el ID coincida
            $sentenciaSQL=$pdo->prepare("UPDATE  empleados SET 
            Nombre=:Nombre,
            ApellidoP=:ApellidoP,
            ApellidoM=:ApellidoM,
            Correo=:Correo,
            Foto=:Foto WHERE ID=:ID");


           

            // bindParam: Vincula un parámetro de la consulta SQL con una variable PHP.
            // Vincula los parámetros de la consulta SQL con las variables PHP correspondientes
            $sentenciaSQL->bindParam(':Nombre',$txtNombre);
            $sentenciaSQL->bindParam(':ApellidoP',$txtApellidoP);
            $sentenciaSQL->bindParam(':ApellidoM',$txtApellidoM);
            $sentenciaSQL->bindParam(':Correo',$txtCorreo);
            $sentenciaSQL->bindParam(':Foto',$txtFoto);
            $sentenciaSQL->bindParam(':ID',$txtID);

            // Ejecuta la consulta SQL preparada
            $sentenciaSQL->execute();

            // Redirige al usuario de vuelta a la página principal (index.php) después de modificar el registro
            // Esto es útil para evitar que el formulario se vuelva a enviar si el usuario actualiza la página         
            header('Location: index.php');

        echo $txtModificar;
        echo "Presionaste btnModificar";
    break;

    case "btnEliminar":
        //$pdo es la variable que contiene la conexión a la base de datos
            // Prepara la consulta SQL para actualizar los datos (Nombre, Apellidos, Correo, Foto) en la tabla 'empleados' donde el ID coincida
            $sentenciaSQL=$pdo->prepare("DELETE FROM empleados  WHERE ID=:ID");


            $sentenciaSQL->bindParam(':ID',$txtID);

            // Ejecuta la consulta SQL preparada
            $sentenciaSQL->execute();

            // Redirige al usuario de vuelta a la página principal (index.php) después de modificar el registro
            // Esto es útil para evitar que el formulario se vuelva a enviar si el usuario actualiza la página         
            header('Location: index.php');


        echo $txtEliminar;
        echo "Presionaste btnEliminar";

    break;

    case "btnCancelar":
        echo $txtCancelar;
        echo "Precionaste btnCancelar";
    break;

    

}

// Prepara la consulta SQL para seleccionar todos los registros de la tabla empleados
$sentenciaSQL = $pdo->prepare("SELECT * FROM empleados WHERE 1");
// Ejecuta la consulta
$sentenciaSQL->execute();


// Almacena el resultado de la consulta (todos los empleados) en una variable tipo array
// fetchAll(PDO::FETCH_ASSOC) obtiene todas las filas del conjunto de resultados como un array asociativo
//fetchAll trae todas las filas de la consulta
//PDO::FETCH_ASSOC hace sea un array asociativo (nombre de columna => valor)
$listaEmpleados= $sentenciaSQL->fetchAll(PDO::FETCH_ASSOC);

//print_r($listaEmpleados); #Muestra el contenido del array de empleados en formato legible para depuración

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title> CRUD PHP Y MYSQL </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js" integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" ></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" ></script>

</head>
<body>
    <div class="container">
        <form action="" method="post" enctype="multipart/form-data"> 
            <!-- Creamos 6 plantillas de label,input y salto de línea -->
            <!-- (label{lbl$:}+input[name="txt$" placeholder="" id"txt$ require]+br)*6 -->
            <label for="">ID:</label>
            <input type="text" name="txtID" value="<?php echo $txtID; ?>" placeholder="" id="txt1" require="">
            <br>

            <label for="">Nombre(s):</label>
            <input type="text" name="txtNombre" value="<?php echo $txtNombre; ?>" placeholder="" id="txt2" require="">
            <br>

            <label for="">Apellido Paterno:</label>
            <input type="text" name="txtApellidoP" value="<?php echo $txtApellidoP; ?>" placeholder="" id="txt3" require="">
            <br>

            <label for="">Apellido Materno:</label>
            <input type="text" name="txtApellidoM" value="<?php echo $txtApellidoM; ?>" placeholder="" id="txt4" require="">
            <br>

            <label for="">Correo:</label>
            <input type="email" accept="image/*" name="txtCorreo" value="<?php echo $txtCorreo; ?>" placeholder="" id="txt5" require="">
            <br>

            <label for="">Foto:</label>
            <input type="file" name="txtFoto" value="<?php echo $txtFoto; ?>" placeholder="" id="txt6" require="">
            <br>
            
            <button value="btnAgregar" type="submit" name="action">Agregar</button>
            <button value="btnModificar" type="submit" name="action">Modificar</button>
            <button value="btnEliminar" type="submit" name="action">Eliminar</button>
            <button value="btnCancelar" type="submit" name="action">Cancelar</button>
        </form>
    </div>

    <div class="row">
        <!-- table>thead>tr>(th)*4 -->
        <table class="table">
            <thead>
                <tr>
                    <th>Foto</th>
                    <th>Nombre completo</th>
                    <th>Correo</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <?php foreach($listaEmpleados as $empleado){?>
                <tr>
                    <td> <img class="img-thumbnail" width="100px" src="../Imagenes/<?php echo $empleado['Foto']; ?>"></td>
                    <td><?php echo $empleado['Nombre']; ?> <?php echo $empleado['ApellidoP']; ?> <?php echo $empleado['ApellidoM']; ?></td>
                    <td><?php echo $empleado['Correo']; ?></td>

                    <td>
                        <form action="" method="post">
                            <!-- (input:hidden)*6 -->
                             <input type="hidden" name="txtID" value="<?php echo $empleado['ID']; ?>">
                             <input type="hidden" name="txtNombre" value="<?php echo $empleado['Nombre']; ?>">
                             <input type="hidden" name="txtApellidoP" value="<?php echo $empleado['ApellidoP']; ?>">
                             <input type="hidden" name="txtApellidoM" value="<?php echo $empleado['ApellidoM']; ?>">
                             <input type="hidden" name="txtCorreo" value="<?php echo $empleado['Correo']; ?>">
                             <input type="hidden" name="txtFoto" value="<?php echo $empleado['Foto']; ?>">


                            <input type="submit" value="Seleccionar" name="accion">
                            <button value="btnEliminar" type="submit" name="action">Eliminar</button>
                        </form>

                    </td>

                </tr>
            <?php } ?>
        </table>
    </div>
    
</body>
</html>