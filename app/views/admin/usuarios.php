<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($datos['titulo'] ?? 'Gestión de Usuarios') ?></title>
    <style>
        * {
            box-sizing: border-box;
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f6f9;
            color: #212529;
            font-size: 16px;
            line-height: 1.5;
        }
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }
        /* Barra lateral unificada */
        .sidebar {
            width: 260px;
            background: #343a40;
            color: #ffffff;
            padding: 25px 20px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
        }
        .sidebar h2 {
            font-size: 22px;
            font-weight: 800;
            letter-spacing: 2px;
            text-align: center;
            margin-top: 5px;
            margin-bottom: 30px;
            color: #ffffff;
            text-transform: uppercase;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .sidebar ul li {
            padding: 12px 0;
            border-bottom: 1px solid #4f5962;
        }
        .sidebar ul li a {
            color: #ffffff;
            text-decoration: none;
            display: block;
            font-size: 16px;
            font-weight: 500;
            transition: color 0.2s;
        }
        .sidebar ul li a:hover,
        .sidebar ul li a.active {
            color: #17a2b8;
        }

        /* Área de contenido */
        .main-content {
            flex: 1;
            padding: 35px 40px;
            overflow-y: auto;
            background-color: #f4f6f9;
        }
        .card {
            background: #ffffff;
            padding: 28px 32px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.06);
            margin-bottom: 25px;
            border: 1px solid #e9ecef;
        }
        .card h1 {
            margin-top: 0;
            margin-bottom: 8px;
            font-size: 28px;
            font-weight: 800;
            color: #212529;
        }
        .card p.card-subtitle {
            color: #6c757d;
            font-size: 16px;
            margin: 0 0 15px 0;
        }
        .card hr {
            border: 0;
            border-top: 1px solid #dee2e6;
            margin: 15px 0 20px 0;
        }

        /* Tablas */
        .table-responsive {
            overflow-x: auto;
            margin-top: 15px;
        }
        .admin-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 15px;
        }
        .admin-table th {
            background-color: #f9f8f6;
            color: #555555;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 13.5px;
            letter-spacing: 0.5px;
            padding: 14px 16px;
            border-bottom: 2px solid #eae5de;
            text-align: left;
        }
        .admin-table td {
            padding: 15px 16px;
            border-bottom: 1px solid #f0eee9;
            vertical-align: middle;
            text-align: left;
            color: #333333;
            font-size: 15px;
        }
        .admin-table tbody tr:hover td {
            background-color: #faf9f7;
        }

        /* Badges / Insignias */
        .badge-id {
            background: #f1ede8;
            color: #333333;
            font-weight: 700;
            padding: 5px 11px;
            border-radius: 4px;
            font-size: 13.5px;
            display: inline-block;
        }
        .badge-rol {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .badge-rol.admin {
            background-color: #212529;
            color: #ffffff;
        }
        .badge-rol.cliente {
            background-color: #e9ecef;
            color: #495057;
        }

        /* Botones */
        .btn {
            display: inline-block;
            padding: 8px 16px;
            border-radius: 4px;
            font-size: 14.5px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
        }
        .btn-primary {
            background-color: #007bff;
            color: #ffffff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            color: #ffffff;
        }
        .btn-danger {
            background-color: #dc3545;
            color: #ffffff;
        }
        .btn-danger:hover {
            background-color: #bb2d3b;
            color: #ffffff;
        }
        .btn-success {
            background-color: #198754;
            color: #ffffff;
        }
        .btn-success:hover {
            background-color: #157347;
            color: #ffffff;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Menú lateral -->
        <nav class="sidebar">
            <h2>NOVA VOID</h2>
            <ul>
                <li><a href="<?= $ruta ?>admin/panel">Inicio</a></li>
                <li><a href="<?= $ruta ?>admin/productos">Gestionar Productos</a></li>
                <li><a href="<?= $ruta ?>admin/usuarios" class="active">Gestionar Usuarios</a></li>
                <li><a href="<?= $ruta ?>admin/pedidos">Detalle Pedidos</a></li>
                <li><a href="<?= $ruta ?>admin/tienda">Ver Tienda</a></li>
                <li><a href="<?= $ruta ?>admin/logout">Cerrar Sesión</a></li>
            </ul>
        </nav>

        <!-- Contenido principal -->
        <main class="main-content">
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 10px;">
                    <div>
                        <h1><?= htmlspecialchars($datos['titulo'] ?? 'Gestión de Usuarios') ?></h1>
                        <p class="card-subtitle">Administrá las cuentas de usuarios, correos y permisos de acceso.</p>
                    </div>
                    <div>
                        <a href="<?= $ruta ?>admin/crearUsuario" class="btn btn-success" style="padding: 10px 20px; font-size: 15px; font-weight: 700;">
                            + Nuevo Usuario
                        </a>
                    </div>
                </div>

                <hr>

                <?php if (isset($_SESSION['admin_mensaje'])): ?>
                    <?php
                        $tipoMsg = $_SESSION['admin_mensaje']['tipo'] ?? 'success';
                        $textoMsg = $_SESSION['admin_mensaje']['texto'] ?? '';
                        if ($tipoMsg === 'success') {
                            $bgColor = '#d1e7dd'; $textColor = '#0f5132'; $borderColor = '#badbcc';
                        } elseif ($tipoMsg === 'danger') {
                            $bgColor = '#f8d7da'; $textColor = '#842029'; $borderColor = '#f5c2c7';
                        } else {
                            $bgColor = '#fff3cd'; $textColor = '#664d03'; $borderColor = '#ffecb5';
                        }
                        unset($_SESSION['admin_mensaje']);
                    ?>
                    <div style="background-color: <?= $bgColor ?>; color: <?= $textColor ?>; border: 1px solid <?= $borderColor ?>; padding: 14px 18px; border-radius: 6px; margin-bottom: 20px; font-size: 15px; font-weight: 500;">
                        <?= htmlspecialchars($textoMsg) ?>
                    </div>
                <?php endif; ?>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>NOMBRE</th>
                                <th>EMAIL</th>
                                <th>DIRECCIÓN</th>
                                <th>TELÉFONO</th>
                                <th>ROL</th>
                                <th style="text-align: center;">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($datos['usuarios'])): ?>
                                <?php foreach ($datos['usuarios'] as $usu): ?>
                                    <tr>
                                        <td>
                                            <span class="badge-id">#<?= $usu->id ?></span>
                                        </td>
                                        <td>
                                            <strong style="font-size: 15.5px;"><?= htmlspecialchars($usu->nombre) ?></strong>
                                        </td>
                                        <td>
                                            <span style="font-size: 15px;"><?= htmlspecialchars($usu->email) ?></span>
                                        </td>
                                        <td>
                                            <span style="font-size: 14.5px;"><?= htmlspecialchars($usu->direccion ?? '-') ?></span>
                                        </td>
                                        <td>
                                            <span style="font-size: 14.5px;"><?= htmlspecialchars($usu->telefono ?? '-') ?></span>
                                        </td>
                                        <td>
                                            <?php
                                                $rolStr = (string)$usu->rol;
                                                $esAdmin = ($rolStr === 'admin' || $rolStr === '1');
                                            ?>
                                            <span class="badge-rol <?= $esAdmin ? 'admin' : 'cliente' ?>">
                                                <?= $esAdmin ? 'Admin' : 'Cliente' ?>
                                            </span>
                                        </td>
                                        <td style="text-align: center; white-space: nowrap;">
                                            <a href="<?= $ruta ?>admin/editarUsuario?id=<?= $usu->id ?>" class="btn btn-primary" style="margin-right: 6px;">
                                                Editar
                                            </a>
                                            <a href="<?= $ruta ?>admin/eliminarUsuario?id=<?= $usu->id ?>" class="btn btn-danger" onclick="return confirm('¿Estás seguro de eliminar este usuario?');">
                                                Eliminar
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; color: #6c757d; padding: 30px; font-size: 15.5px;">
                                        No hay usuarios registrados en el sistema.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
