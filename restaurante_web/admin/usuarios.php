<?php

require '../conexion/conexion.php';

include '../includes/header.php';
?>

<link rel="stylesheet" href="../css/usuarios.css">

<?php

include '../includes/sidebar.php';

/* ========================================
   REGISTRAR / EDITAR
======================================== */

if(isset($_POST['guardar'])){

    $id = $_POST['id'] ?? '';

    $nombre = trim($_POST['nombre']);
    $correo = trim($_POST['correo']);
    $password = trim($_POST['password']);
    $rol = trim($_POST['rol']);

    /* ========================================
       REGISTRAR
    ======================================== */

    if(empty($id)){

        $queryCorreo = mysqli_query($conexion,
        "SELECT id FROM usuarios WHERE correo = '$correo'");

        if(mysqli_num_rows($queryCorreo) > 0){

            echo "<script>alert('El correo ya existe');</script>";

        }else{

            $sql = "INSERT INTO usuarios
            (nombre, correo, password, rol)
            VALUES
            ('$nombre','$correo','$password','$rol')";

            mysqli_query($conexion, $sql);

            echo "<script>window.location='usuarios.php';</script>";
        }

    }else{

        /* ========================================
           ACTUALIZAR
        ======================================== */

        if(!empty($password)){

            $sql = "UPDATE usuarios SET
            nombre='$nombre',
            correo='$correo',
            password='$password',
            rol='$rol'
            WHERE id='$id'";

        }else{

            $sql = "UPDATE usuarios SET
            nombre='$nombre',
            correo='$correo',
            rol='$rol'
            WHERE id='$id'";
        }

        mysqli_query($conexion, $sql);

        echo "<script>window.location='usuarios.php';</script>";
    }
}

/* ========================================
   ELIMINAR
======================================== */

if(isset($_GET['eliminar'])){

    $idEliminar = $_GET['eliminar'];

    mysqli_query($conexion,
    "DELETE FROM usuarios WHERE id = $idEliminar");

    echo "<script>window.location='usuarios.php';</script>";
}

/* ========================================
   CONSULTAR USUARIOS
======================================== */

$query = mysqli_query($conexion,
"SELECT * FROM usuarios
ORDER BY id DESC");

?>

<!-- MAIN -->

<main class="main-content">

    <!-- TOPBAR -->

    <div class="topbar-page">

        <div>

            <h1>Gestión de Usuarios</h1>

            <p>
                Administra los usuarios del sistema.
            </p>

        </div>

        <button class="btn-agregar" onclick="abrirModal()">

            <i class="fa-solid fa-plus"></i>

            Nuevo Usuario

        </button>

    </div>

    <!-- TABLA -->

    <div class="table-container">

        <table>

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Nombre</th>

                    <th>Correo</th>

                    <th>Rol</th>

                    <th>Fecha</th>

                    <th>Acciones</th>

                </tr>

            </thead>

            <tbody>

                <?php while($usuario = mysqli_fetch_assoc($query)){ ?>

                <tr>

                    <td>
                        #<?= $usuario['id']; ?>
                    </td>

                    <td>
                        <?= $usuario['nombre']; ?>
                    </td>

                    <td>
                        <?= $usuario['correo']; ?>
                    </td>

                    <td>

                        <span class="rol">

                            <?= $usuario['rol']; ?>

                        </span>

                    </td>

                    <td>
                        <?= date('d/m/Y', strtotime($usuario['fecha_registro'])); ?>
                    </td>

                    <td>

                        <div class="acciones">

                            <button
                            class="btn-editar"

                            onclick='editarUsuario(<?= json_encode($usuario); ?>)'>

                                <i class="fa-solid fa-pen"></i>

                            </button>

                            <?php if($usuario['id'] != 1){ ?>

                            <a
                            href="usuarios.php?eliminar=<?= $usuario['id']; ?>"

                            class="btn-eliminar"

                            onclick="return confirm('¿Eliminar usuario?')">

                                <i class="fa-solid fa-trash"></i>

                            </a>

                            <?php } ?>

                        </div>

                    </td>

                </tr>

                <?php } ?>

            </tbody>

        </table>

    </div>

</main>

<!-- ========================================
     MODAL
======================================== -->

<div class="modal" id="modalUsuario">

    <div class="modal-contenido">

        <div class="modal-header">

            <h2 id="tituloModal">
                Nuevo Usuario
            </h2>

            <button onclick="cerrarModal()">

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>

        <form method="POST">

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

                    <label>Correo</label>

                    <input
                    type="email"
                    name="correo"
                    id="correo"
                    required>

                </div>

                <div class="form-group">

                    <label>Contraseña</label>

                    <input
                    type="password"
                    name="password"
                    id="password">

                </div>

                <div class="form-group">

                    <label>Rol</label>

                    <select name="rol" id="rol">

                        <option value="Administrador">
                            Administrador
                        </option>

                        <option value="Empleado">
                            Empleado
                        </option>

                    </select>

                </div>

            </div>

            <div class="modal-footer">

                <button
                type="submit"
                name="guardar"
                class="btn-guardar">

                    Guardar Usuario

                </button>

            </div>

        </form>

    </div>

</div>

<!-- ========================================
     JAVASCRIPT
======================================== -->

<script>

function abrirModal(){

    document.getElementById('modalUsuario').classList.add('active');

    limpiarFormulario();
}

function cerrarModal(){

    document.getElementById('modalUsuario').classList.remove('active');
}

function limpiarFormulario(){

    document.getElementById('id').value = '';

    document.getElementById('nombre').value = '';

    document.getElementById('correo').value = '';

    document.getElementById('password').value = '';

    document.getElementById('rol').value = 'Empleado';

    document.getElementById('tituloModal').innerText = 'Nuevo Usuario';
}

function editarUsuario(usuario){

    abrirModal();

    document.getElementById('tituloModal').innerText = 'Editar Usuario';

    document.getElementById('id').value = usuario.id;

    document.getElementById('nombre').value = usuario.nombre;

    document.getElementById('correo').value = usuario.correo;

    document.getElementById('rol').value = usuario.rol;
}

</script>

<?php include '../includes/footer.php'; ?>