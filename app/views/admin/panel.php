<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($datos['titulo'] ?? 'Panel de Administración') ?></title>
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

        /* Tabla de pedidos unificada */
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
        .badge-pago {
            background: #ffffff;
            color: #495057;
            border: 1px solid #dee2e6;
            padding: 5px 12px;
            border-radius: 16px;
            font-size: 13.5px;
            font-weight: 500;
            display: inline-block;
        }
        .badge-estado {
            display: inline-block;
            padding: 5px 12px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 700;
            color: #ffffff;
        }
        .badge-estado.pendiente { background-color: #f39c12; }
        .badge-estado.en-preparacion { background-color: #00b4d8; }
        .badge-estado.enviado { background-color: #0d6efd; }
        .badge-estado.entregado { background-color: #198754; }
        .badge-estado.cancelado { background-color: #dc3545; }

        /* Botones */
        .btn-detalle {
            background-color: #212529;
            color: #ffffff;
            padding: 7px 15px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.2s;
            border: none;
        }
        .btn-detalle:hover {
            background-color: #000000;
            color: #ffffff;
        }
        .btn-primary {
            background-color: #007bff;
            color: #ffffff;
            padding: 7px 12px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
            width: 96px;
            text-align: center;
            transition: background-color 0.2s;
            border: none;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            color: #ffffff;
        }
        .btn-bloqueado {
            background-color: #adb5bd;
            color: #ffffff;
            padding: 7px 12px;
            border-radius: 4px;
            font-weight: 600;
            font-size: 14px;
            display: inline-block;
            width: 96px;
            text-align: center;
            cursor: not-allowed;
            user-select: none;
            border: none;
        }
        .btn-outline {
            border: 1px solid #212529;
            background: #ffffff;
            color: #212529;
            padding: 8px 16px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            display: inline-block;
            transition: all 0.2s;
        }
        .btn-outline:hover {
            background: #212529;
            color: #ffffff;
        }
        .grid-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }
        .module-card {
            background: #ffffff;
            padding: 24px;
            border-radius: 8px;
            border: 1px solid #e9ecef;
            box-shadow: 0 2px 4px rgba(0,0,0,0.04);
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .module-card h4 {
            margin: 0 0 8px 0;
            font-size: 18px;
            font-weight: 700;
            color: #212529;
        }
        .module-card p {
            margin: 0 0 16px 0;
            font-size: 14.5px;
            color: #6c757d;
        }
    </style>
</head>
<body>

    <div class="dashboard-container">
        <!-- Menú Lateral -->
        <nav class="sidebar">
            <h2>NOVA VOID</h2>
            <ul>
                <li><a href="<?=$ruta?>admin/panel" class="active">Inicio</a></li>
                <li><a href="<?=$ruta?>admin/productos">Gestionar Productos</a></li>
                <li><a href="<?=$ruta?>admin/usuarios">Gestionar Usuarios</a></li>
                <li><a href="<?=$ruta?>admin/pedidos">Detalle Pedidos</a></li>
                <li><a href="<?=$ruta?>admin/tienda">Ver Tienda</a></li>
                <li><a href="<?=$ruta?>admin/logout">Cerrar Sesión</a></li>
            </ul>
        </nav>
       
        <!-- Contenido Principal -->
        <main class="main-content">
            <!-- Encabezado de Bienvenida -->
            <div class="card">
                <h1><?= htmlspecialchars($datos['titulo'] ?? 'Panel de Administración') ?></h1>
                <p class="card-subtitle"><?= htmlspecialchars($datos['mensaje'] ?? 'Bienvenido al panel de control de tu tienda.') ?></p>
                <hr>
            </div>

            <!-- Card: Últimos Pedidos Registrados -->
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 12px;">
                    <div>
                        <h3 style="margin: 0; font-size: 20px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; color: #212529; display: flex; align-items: center; gap: 8px;">
                           ÚLTIMOS PEDIDOS REGISTRADOS
                        </h3>
                        <p style="color: #6c757d; font-size: 15px; margin: 4px 0 0 0;">Compras más recientes ingresadas en la tienda.</p>
                    </div>
                    <div>
                        <a href="<?=$ruta?>admin/pedidos" class="btn-outline">
                            Ver Todos los Pedidos (<?= (int)($datos['totalPedidos'] ?? 0) ?>) →
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>N° PEDIDO</th>
                                <th>FECHA</th>
                                <th>CLIENTE</th>
                                <th>FORMA DE PAGO</th>
                                <th>TOTAL</th>
                                <th>ESTADO</th>
                                <th style="text-align: center;">ACCIONES</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($datos['ultimosPedidos'])): ?>
                                <?php foreach ($datos['ultimosPedidos'] as $ped): ?>
                                    <tr>
                                        <td>
                                            <span class="badge-id">#<?= $ped->id ?></span>
                                        </td>
                                        <td>
                                            <span style="color: #555; font-size: 14.5px;"><?= htmlspecialchars($ped->fecha ?? 'Reciente') ?></span>
                                        </td>
                                        <td>
                                            <strong style="font-size: 15.5px;"><?= htmlspecialchars($ped->cliente_nombre ?? 'Desconocido') ?></strong>
                                        </td>
                                        <td>
                                            <span class="badge-pago">
                                                <?= htmlspecialchars($ped->medio_pago_nombre ?? 'No especificado') ?>
                                            </span>
                                        </td>
                                        <td>
                                            <strong style="font-size: 15.5px;">$<?= number_format($ped->total, 2, ',', '.') ?></strong>
                                        </td>
                                        <td>
                                            <?php
                                                $est = $ped->estado ?? 'Pendiente';
                                                $claseEstado = 'pendiente';
                                                if ($est === 'En preparación') $claseEstado = 'en-preparacion';
                                                elseif ($est === 'Enviado') $claseEstado = 'enviado';
                                                elseif ($est === 'Entregado') $claseEstado = 'entregado';
                                                elseif ($est === 'Cancelado') $claseEstado = 'cancelado';
                                            ?>
                                            <span class="badge-estado <?= $claseEstado ?>">
                                                <?= htmlspecialchars($est) ?>
                                            </span>
                                        </td>
                                        <td style="text-align: center; white-space: nowrap;">
                                            <a href="<?=$ruta?>admin/detallePedido?id=<?= $ped->id ?>" class="btn-detalle" style="margin-right: 6px;">
                                                Ver Detalle
                                            </a>
                                            <?php if (in_array(strtolower($est), ['entregado', 'cancelado'], true)): ?>
                                                <span class="btn-bloqueado" title="Un pedido <?= htmlspecialchars(strtolower($est)) ?> no se puede editar">
                                                    Bloqueado
                                                </span>
                                            <?php else: ?>
                                                <a href="<?=$ruta?>admin/editarPedido?id=<?= $ped->id ?>" class="btn-primary">
                                                    Editar
                                                </a>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" style="text-align: center; color: #6c757d; padding: 30px; font-size: 15.5px;">
                                        No hay pedidos registrados todavía.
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
