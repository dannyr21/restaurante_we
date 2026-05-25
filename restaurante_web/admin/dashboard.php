<?php

require '../conexion/conexion.php';

/* =========================
   FUNCION TOTALES
========================= */

function obtenerTotal($conexion, $tabla, $campo = 'id', $tipo = 'COUNT')
{
    $query = $tipo === 'SUM'
        ? "SELECT SUM($campo) AS total FROM $tabla"
        : "SELECT COUNT($campo) AS total FROM $tabla";

    $resultado = mysqli_query($conexion, $query);

    return mysqli_fetch_assoc($resultado)['total'] ?? 0;
}

$totalPlatos = obtenerTotal($conexion, 'platos');

$totalPedidos = obtenerTotal($conexion, 'pedidos');

$totalUsuarios = obtenerTotal($conexion, 'usuarios');

$totalVentas = obtenerTotal($conexion, 'pedidos', 'total', 'SUM');

/* =========================
   INCLUDES
========================= */

include '../includes/header.php';

include '../includes/sidebar.php';

?>

<!-- MAIN CONTENT -->

<main class="main-content">

    <!-- TOPBAR -->

    <div class="topbar">

        <div>

            <h1>
                Panel Administrativo
            </h1>

            <p>
                Gestiona platos, pedidos, usuarios y ventas
                de forma rápida y profesional.
            </p>

        </div>

    </div>

    <!-- GRID -->

    <div class="dashboard-grid">

        <!-- PLATOS -->

        <div class="dashboard-card">

            <img src="../img/platos.png" alt="Platos">

            <div class="overlay"></div>

            <div class="contenido-card">

                <h2>Platos</h2>

                <p>
                    <?= $totalPlatos; ?>
                    registrados
                </p>

                <a href="platos.php">
                    Ver Platos
                </a>

            </div>

        </div>

        <!-- PEDIDOS -->

        <div class="dashboard-card">

            <img src="../img/pedidos.jpg" alt="Pedidos">

            <div class="overlay"></div>

            <div class="contenido-card">

                <h2>Pedidos</h2>

                <p>
                    <?= $totalPedidos; ?>
                    pedidos
                </p>

                <a href="pedidos.php">
                    Ver Pedidos
                </a>

            </div>

        </div>

        <!-- USUARIOS -->

        <div class="dashboard-card">

            <img src="../img/usuarios.png" alt="Usuarios">

            <div class="overlay"></div>

            <div class="contenido-card">

                <h2>Usuarios</h2>

                <p>
                    <?= $totalUsuarios; ?>
                    usuarios
                </p>

                <a href="usuarios.php">
                    Ver Usuarios
                </a>

            </div>

        </div>

        <!-- VENTAS -->

        <div class="dashboard-card card-ventas">

            <img src="../img/ventas.jpg" alt="Ventas">

            <div class="overlay"></div>

            <div class="contenido-card">

                <h2>Ventas Totales</h2>

                <p>
                    S/ <?= number_format($totalVentas, 2); ?>
                </p>

                <a href="#">
                    Ver Ventas
                </a>

            </div>

        </div>

    </div>

</main>

<?php include '../includes/footer.php'; ?>