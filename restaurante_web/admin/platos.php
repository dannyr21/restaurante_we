<?php

require '../conexion/conexion.php';

include '../includes/header.php';

?>

<link rel="stylesheet" href="../css/platos.css">

<?php

include '../includes/sidebar.php';

/* =========================
   REGISTRAR / EDITAR
========================= */

if(isset($_POST['guardar'])){

    $id = $_POST['id'] ?? '';

    $nombre = trim($_POST['nombre']);
    $descripcion = trim($_POST['descripcion']);
    $precio = trim($_POST['precio']);
    $categoria = trim($_POST['categoria']);
    $estado = trim($_POST['estado']);

    $imagen = '';

    /* =========================
       SUBIR IMAGEN
    ========================= */

    if(!empty($_FILES['imagen']['name'])){

        $nombreImagen = time() . "_" . $_FILES['imagen']['name'];

        $ruta = "../img/platos/" . $nombreImagen;

        move_uploaded_file($_FILES['imagen']['tmp_name'], $ruta);

        $imagen = $nombreImagen;
    }

    /* =========================
       REGISTRAR
    ========================= */

    if(empty($id)){

        $sql = "INSERT INTO platos
        (nombre, descripcion, precio, categoria, estado, imagen)
        VALUES
        ('$nombre','$descripcion','$precio','$categoria','$estado','$imagen')";

        mysqli_query($conexion, $sql);

    }else{

        /* =========================
           OBTENER IMAGEN ACTUAL
        ========================= */

        if(empty($imagen)){

            $queryImagen = mysqli_query($conexion,
            "SELECT imagen FROM platos WHERE id = $id");

            $dataImagen = mysqli_fetch_assoc($queryImagen);

            $imagen = $dataImagen['imagen'];
        }

        /* =========================
           ACTUALIZAR
        ========================= */

        $sql = "UPDATE platos SET
        nombre='$nombre',
        descripcion='$descripcion',
        precio='$precio',
        categoria='$categoria',
        estado='$estado',
        imagen='$imagen'
        WHERE id='$id'";

        mysqli_query($conexion, $sql);
    }

    echo "<script>window.location='platos.php';</script>";
}

/* =========================
   ELIMINAR LOGICO
========================= */

if(isset($_GET['eliminar'])){

    $idEliminar = $_GET['eliminar'];

    mysqli_query($conexion,
    "UPDATE platos SET activo = 0 WHERE id = $idEliminar");

    echo "<script>window.location='platos.php';</script>";
}

/* =========================
   CONSULTAR PLATOS
========================= */

$query = mysqli_query($conexion,
"SELECT * FROM platos
WHERE activo = 1
ORDER BY id DESC");

?>

<!-- MAIN -->

<main class="main-content">

    <!-- TOPBAR -->

    <div class="topbar-page">

        <div>

            <h1>Gestión de Platos</h1>

            <p>
                Administra los platos registrados del restaurante.
            </p>

        </div>

        <button class="btn-agregar" onclick="abrirModal()">

            <i class="fa-solid fa-plus"></i>

            Nuevo Plato

        </button>

    </div>

    <!-- TABLA -->

    <div class="table-container">

        <table>

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Imagen</th>

                    <th>Nombre</th>

                    <th>Categoría</th>

                    <th>Precio</th>

                    <th>Estado</th>

                    <th>Acciones</th>

                </tr>

            </thead>

            <tbody>

                <?php while($plato = mysqli_fetch_assoc($query)){ ?>

                <tr>

                    <td>
                        #<?= $plato['id']; ?>
                    </td>

                    <td>

                        <?php if($plato['imagen']){ ?>

                            <img
                            src="../img/platos/<?= $plato['imagen']; ?>"
                            class="img-tabla">

                        <?php } else { ?>

                            <div class="sin-imagen">
                                Sin imagen
                            </div>

                        <?php } ?>

                    </td>

                    <td>
                        <?= $plato['nombre']; ?>
                    </td>

                    <td>
                        <?= $plato['categoria']; ?>
                    </td>

                    <td>
                        S/ <?= number_format($plato['precio'],2); ?>
                    </td>

                    <td>

                        <span class="estado <?= strtolower($plato['estado']); ?>">

                            <?= $plato['estado']; ?>

                        </span>

                    </td>

                    <td>

                        <div class="acciones">

                            <button
                            class="btn-editar"

                            onclick='editarPlato(<?= json_encode($plato); ?>)'>

                                <i class="fa-solid fa-pen"></i>

                            </button>

                            <a
                            href="platos.php?eliminar=<?= $plato['id']; ?>"

                            class="btn-eliminar"

                            onclick="return confirm('¿Eliminar plato?')">

                                <i class="fa-solid fa-trash"></i>

                            </a>

                        </div>

                    </td>

                </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</main>

<!-- =========================
     MODAL
========================= -->

<div class="modal" id="modalPlato">

    <div class="modal-contenido">

        <div class="modal-header">

            <h2 id="tituloModal">
                Nuevo Plato
            </h2>

            <button onclick="cerrarModal()">
                <i class="fa-solid fa-xmark"></i>
            </button>

        </div>

        <form method="POST" enctype="multipart/form-data">

            <input type="hidden" name="id" id="id">

            <div class="form-grid">

                <div class="form-group">

                    <label>Nombre</label>

                    <input
                    type="text"
                    name="nombre"
                    id="nombre"
                    required>

                </div>

                <div class="form-group">

                    <label>Precio</label>

                    <input
                    type="number"
                    step="0.01"
                    name="precio"
                    id="precio"
                    required>

                </div>

                <div class="form-group">

                    <label>Categoría</label>

                    <input
                    type="text"
                    name="categoria"
                    id="categoria">

                </div>

                <div class="form-group">

                    <label>Estado</label>

                    <select name="estado" id="estado">

                        <option value="Disponible">
                            Disponible
                        </option>

                        <option value="No-Disponible">
                            No Disponible
                        </option>

                    </select>

                </div>

                <div class="form-group full-width">

                    <label>Descripción</label>

                    <textarea
                    name="descripcion"
                    id="descripcion"></textarea>

                </div>

                <div class="form-group full-width">

                    <label>Imagen</label>

                    <input
                    type="file"
                    name="imagen">

                </div>

            </div>

            <div class="modal-footer">

                <button type="submit" name="guardar" class="btn-guardar">

                    Guardar Plato

                </button>

            </div>

        </form>

    </div>

</div>

<!-- =========================
     JAVASCRIPT
========================= -->

<script>

function abrirModal(){

    document.getElementById('modalPlato').classList.add('active');

    limpiarFormulario();
}

function cerrarModal(){

    document.getElementById('modalPlato').classList.remove('active');
}

function limpiarFormulario(){

    document.getElementById('id').value = '';

    document.getElementById('nombre').value = '';

    document.getElementById('descripcion').value = '';

    document.getElementById('precio').value = '';

    document.getElementById('categoria').value = '';

    document.getElementById('estado').value = 'Disponible';

    document.getElementById('tituloModal').innerText = 'Nuevo Plato';
}

function editarPlato(plato){

    abrirModal();

    document.getElementById('tituloModal').innerText = 'Editar Plato';

    document.getElementById('id').value = plato.id;

    document.getElementById('nombre').value = plato.nombre;

    document.getElementById('descripcion').value = plato.descripcion;

    document.getElementById('precio').value = plato.precio;

    document.getElementById('categoria').value = plato.categoria;

    document.getElementById('estado').value = plato.estado;
}

</script>

<?php include '../includes/footer.php'; ?>