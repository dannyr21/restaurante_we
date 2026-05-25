<!-- SIDEBAR -->

<aside class="sidebar">

    <div>

        <!-- LOGO -->

        <div class="sidebar-top">

            <img src="../img/logo.jpg" alt="Logo">

            <h2>RESTAURANTE C&D</h2>

            <p>Sistema Administrativo</p>

        </div>

        <!-- MENU -->

        <ul class="menu">

            <li>
                <a href="dashboard.php" class="<?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-chart-line"></i>
                    Dashboard
                </a>
            </li>

            <li>
                <a href="platos.php" class="<?= basename($_SERVER['PHP_SELF']) == 'platos.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-bowl-food"></i>
                    Platos
                </a>
            </li>

            <li>
                <a href="pedidos.php" class="<?= basename($_SERVER['PHP_SELF']) == 'pedidos.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-cart-shopping"></i>
                    Pedidos
                </a>
            </li>

            <li>
                <a href="usuarios.php" class="<?= basename($_SERVER['PHP_SELF']) == 'usuarios.php' ? 'active' : ''; ?>">
                    <i class="fa-solid fa-users"></i>
                    Usuarios
                </a>
            </li>

        </ul>

    </div>

    <!-- FOOTER SIDEBAR -->

    <div class="sidebar-footer">

        <div class="admin-box">

            <i class="fa-solid fa-user"></i>

            <div>

                <h4>Administrador</h4>

                <p>
                    <?= $_SESSION['usuario']; ?>
                </p>

            </div>

        </div>

        <a href="../logout.php" class="btn-logout">

            <i class="fa-solid fa-right-from-bracket"></i>

            Cerrar Sesión

        </a>

    </div>

</aside>