<?php 
require_once("logica/Producto.php");
require_once("logica/Proveedor.php");
require_once("logica/Tipo.php");
if(isset($_POST["registrar"])){
    $nombre      = $_POST["nombre"]      ?? "";
    $tamano      = $_POST["tamaño"]      ?? ""; 
    $precioVenta = $_POST["precioVenta"] ?? "";
    $proveedor   = $_POST["Proveedor"]   ?? "";
    $tipo        = $_POST["Tipo"]        ?? "";

    if(!empty($nombre) && !empty($tamano) && !empty($precioVenta) && !empty($proveedor) && !empty($tipo)){
        $producto = new Producto("", $nombre, $tamano, $proveedor, $tipo, $precioVenta);
        $producto->registrar();
        $mensaje = "✅ Producto almacenado correctamente.";
    } else {
        $mensaje = "⚠️ Todos los campos son obligatorios.";
    }
}

$proveedor = new Proveedor();
$proveedores = $proveedor->consultar();


$tipo = new Tipo();
$tipos = $tipo->consultar();
?>
<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Cocina Etílica</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
	<div class="container">
		<div class="row mt-5">
			<div class="col-12 col-md-6 ">
				<div class="card shadow-lg">
					<div class="card-header ">
						<h3 class="mb-0"> Registrar Producto</h3>
					</div>
					<div class="card-body">
						<?php if(isset($mensaje)){ ?>
						    <div class="alert alert-info" role="alert">
                                <?= $mensaje ?>
                            </div>
						<?php } ?>
						
						<form method="post" action="registrarProducto.php">
							<div class="mb-3">
								<label class="form-label">Nombre</label>
								<input type="text" class="form-control" name="nombre" placeholder="Ej: Ron Añejo" required>
							</div>
							<div class="mb-3">
								<label class="form-label">Tamaño</label>
								<input type="text" class="form-control" name="tamaño" placeholder="Ej: 750ml" required>
							</div>
							<div class="mb-3">
								<label class="form-label">Precio de venta</label>
								<input type="number" step="0.01" class="form-control" name="precioVenta" placeholder="Ej: 55000" required>
							</div>
							<div class="mb-3">
								<label class="form-label">Proveedor</label>
								<select class="form-select" name="Proveedor" required>
									<option value="">Seleccione un proveedor</option>
									<?php
									foreach ($proveedores as $p) {
										echo '<option value="' . $p->getId() . '">' . $p->getValor() . '</option>';
									}
									?>
								</select>
							</div>

							<div class="mb-3">
								<label class="form-label">Tipo</label>
								<select class="form-select" name="Tipo" required>
									<option value="">Seleccione un Tipo</option>
									<?php
									foreach ($tipos as $t) {
										echo '<option value="' . $t->getId() . '">' . $t->getValor() . '</option>';
									}
									?>
								</select>
							</div>
							<div class="d-grid">
								<button type="submit" class="btn btn-success" name="registrar">
									Guardar Producto
								</button>
							</div>
						</form>

					</div>
				</div>
			</div>
		</div>
	</div>
</body>
</html>
