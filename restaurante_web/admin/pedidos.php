<?php<?php

require '../conexion/conexion.php';

include '../includes/header.php';
?>

<link rel="stylesheet" href="../css/pedidos.css">

<?php

include '../includes/sidebar.php';

/* ========================================
   REGISTRAR PEDIDO
======================================== */

if(isset($_POST['guardar'])){

    $mesa = $_POST['mesa'];
    $plato = $_POST['plato'];
    $cantidad = $_POST['cantidad'];

    /* ========================================
       OBTENER PRECIO DEL PLATO
    ======================================== */

    $queryPlato = mysqli_query($conexion,
    "SELECT * FROM platos WHERE id = '$plato'");

    $dataPlato = mysqli_fetch_assoc($queryPlato);

    $precio = $dataPlato['precio'];

    $subtotal = $precio * $cantidad;

    /* ========================================
       GUARDAR PEDIDO
    ======================================== */

    mysqli_query($conexion,
    "INSERT INTO pedidos
    (mesa,total,estado)
    VALUES
    ('$mesa','$subtotal','Pendiente')");

    $pedido_id = mysqli_insert_id($conexion);

    /* ========================================
       DETALLE PEDIDO
    ======================================== */

    mysqli_query($conexion,
    "INSERT INTO detalle_pedido
    (pedido_id,plato_id,cantidad,subtotal)
    VALUES
    ('$pedido_id','$plato','$cantidad','$subtotal')");

    echo "<script>window.location='pedidos.php';</script>";
}

/* ========================================
   ELIMINAR PEDIDO
======================================== */

if(isset($_GET['eliminar'])){

    $idEliminar = $_GET['eliminar'];

    mysqli_query($conexion,
    "DELETE FROM pedidos WHERE id = '$idEliminar'");

    echo "<script>window.location='pedidos.php';</script>";
}

/* ========================================
   ACTUALIZAR ESTADO
======================================== */

if(isset($_POST['actualizar_estado'])){

    $idPedido = $_POST['pedido_id'];

    $estado = $_POST['estado'];

    mysqli_query($conexion,
    "UPDATE pedidos
    SET estado='$estado'
    WHERE id='$idPedido'");

    echo "<script>window.location='pedidos.php';</script>";
}

/* ========================================
   CONSULTAR PLATOS
======================================== */

$queryPlatos = mysqli_query($conexion,
"SELECT * FROM platos
WHERE activo = 1");

/* ========================================
   CONSULTAR PEDIDOS
======================================== */

$queryPedidos = mysqli_query($conexion,

"SELECT
pedidos.*,
platos.nombre AS plato

FROM pedidos

INNER JOIN detalle_pedido
ON pedidos.id = detalle_pedido.pedido_id

INNER JOIN platos
ON detalle_pedido.plato_id = platos.id

ORDER BY pedidos.id DESC");

?>
<!-- MAIN -->

<main class="main-content">

    <!-- TOPBAR -->

    <div class="topbar-page">

        <div>

            <h1>Gestión de Pedidos</h1>

            <p>
                Administra pedidos y estados del restaurante.
            </p>

        </div>

        <button class="btn-agregar" onclick="abrirModal()">

            <i class="fa-solid fa-plus"></i>

            Nuevo Pedido

        </button>

    </div>

    <!-- TABLA -->

    <div class="table-container">

        <table>

            <thead>

                <tr>

                    <th>ID</th>

                    <th>Mesa</th>

                    <th>Plato</th>

                    <th>Total</th>

                    <th>Estado</th>

                    <th>Fecha</th>

                    <th>Acciones</th>

                </tr>

            </thead>

            <tbody>

                <?php while($pedido = mysqli_fetch_assoc($queryPedidos)){ ?>

                <tr>

                    <td>
                        #<?= $pedido['id']; ?>
                    </td>

                    <td>
                        Mesa <?= $pedido['mesa']; ?>
                    </td>

                    <td>
                        <?= $pedido['plato']; ?>
                    </td>

                    <td>
                        S/ <?= number_format($pedido['total'],2); ?>
                    </td>

                    <td>

                        <form method="POST">

                            <input
                            type="hidden"
                            name="pedido_id"
                            value="<?= $pedido['id']; ?>">

                            <select
                            name="estado"
                            class="estado-select <?= strtolower($pedido['estado']); ?>"
                            onchange="this.form.submit()">

                                <option
                                value="Pendiente"

                                <?= $pedido['estado'] == 'Pendiente' ? 'selected' : ''; ?>>

                                    Pendiente

                                </option>

                                <option
                                value="Preparando"

                                <?= $pedido['estado'] == 'Preparando' ? 'selected' : ''; ?>>

                                    Preparando

                                </option>

                                <option
                                value="Entregado"

                                <?= $pedido['estado'] == 'Entregado' ? 'selected' : ''; ?>>

                                    Entregado

                                </option>

                                <option
                                value="Cancelado"

                                <?= $pedido['estado'] == 'Cancelado' ? 'selected' : ''; ?>>

                                    Cancelado

                                </option>

                            </select>

                            <input
                            type="hidden"
                            name="actualizar_estado">

                        </form>

                    </td>

                    <td>
                        <?= date('d/m/Y', strtotime($pedido['fecha'])); ?>
                    </td>

                    <td>

                        <div class="acciones">

                            <a
                            href="pedidos.php?eliminar=<?= $pedido['id']; ?>"

                            class="btn-eliminar"

                            onclick="return confirm('¿Eliminar pedido?')">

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

<!-- ========================================
     MODAL PEDIDOS
======================================== -->

<div class="modal" id="modalPedido">

    <div class="modal-contenido">

        <div class="modal-header">

            <h2>
                Nuevo Pedido
            </h2>

            <button onclick="cerrarModal()">

                <i class="fa-solid fa-xmark"></i>

            </button>

        </div>

        <form method="POST">

            <div class="form-grid">

                <!-- MESA -->

                <div class="form-group">

                    <label>Mesa</label>

                    <input
                    type="number"
                    name="mesa"
                    required>

                </div>

                <!-- PLATO -->

                <div class="form-group">

                    <label>Plato</label>

                    <select
                    name="plato"
                    id="plato"
                    onchange="calcularTotal()"
                    required>

                        <option value="">
                            Seleccionar
                        </option>

                        <?php

                        mysqli_data_seek($queryPlatos, 0);

                        while($plato = mysqli_fetch_assoc($queryPlatos)){ ?>

                        <option
                        value="<?= $plato['id']; ?>"

                        data-precio="<?= $plato['precio']; ?>">

                            <?= $plato['nombre']; ?>
                            - S/<?= $plato['precio']; ?>

                        </option>

                        <?php } ?>

                    </select>

                </div>

                <!-- CANTIDAD -->

                <div class="form-group">

                    <label>Cantidad</label>

                    <input
                    type="number"
                    name="cantidad"
                    id="cantidad"
                    value="1"
                    min="1"
                    onchange="calcularTotal()"
                    required>

                </div>

                <!-- TOTAL -->

                <div class="form-group">

                    <label>Total</label>

                    <input
                    type="text"
                    id="total"
                    readonly>

                </div>

            </div>

            <div class="modal-footer">

                <button
                type="submit"
                name="guardar"
                class="btn-guardar">

                    Guardar Pedido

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

    document.getElementById('modalPedido').classList.add('active');
}

function cerrarModal(){

    document.getElementById('modalPedido').classList.remove('active');
}

function calcularTotal(){

    let plato = document.getElementById('plato');

    let cantidad = document.getElementById('cantidad').value;

    let precio =
    plato.options[plato.selectedIndex].getAttribute('data-precio');

    if(precio){

        let total = precio * cantidad;

        document.getElementById('total').value =
        'S/ ' + parseFloat(total).toFixed(2);
    }
}

</script>

<?php include '../includes/footer.php'; ?>