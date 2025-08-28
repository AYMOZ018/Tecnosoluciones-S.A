<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>clientes_nuevo.php</title>
    <link rel="stylesheet" href="agregar.css?v=3">
</head>
<body>
    <div class="container">
		<h2 class="form-title"><?php echo $data["titulo"]; ?></h2>
            <!--El atributo autocomplete="off" en HTML se usa en formularios o campos de entrada (<input>) 
            para desactivar la función de autocompletado del navegador. Cuando se establece este atributo 
            en un campo de formulario, el navegador no sugiere valores almacenados previamente para ese 
            campo específico.   -->
        <form id="nuevo" name="nuevo" method="POST" action="crud.php?c=cliente&a=guarda" autocomplete="off">
            
            <div class="form-group">
                <label for="placa">Nombre:</label>
                <input type="text" class="form-control" id="nombre" name="nombre" />
            </div>
                        
            <div class="form-group">
                <label for="marca">Sector:</label>
                <input type="text" class="form-control" id="sector" name="sector" />
            </div>
                        
            <div class="form-group">
                <label for="modelo">Telefono:</label>
                <input type="text" class="form-control" id="telefono" name="telefono" />
            </div>
                    
            <div class="form-group">
                <label for="anio">Correo:</label>
                <input type="text" class="form-control" id="correo" name="correo_c" />
            </div>
                        
            <div class="form-group">
                <label for="color">Direccion:</label>
                <input type="text" class="form-control" id="direccion" name="direccion" />
            </div>
            <div class="form-container">
            <button id="guardar" name="guardar" type="submit" class="btn-container">Guardar</button>
				
        </form>
    </div>
</body>
</html>