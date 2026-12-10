<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($datos['titulo'] ?? 'Detalle del Pedido') ?></title>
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

        /* Cuadrícula de Información */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            background: #faf9f7;
            padding: 22px 26px;
            border-radius: 6px;
            border: 1px solid #eae5de;
            margin-bottom: 25px;
        }
        .info-grid p {
            margin: 8px 0;
            font-size: 15.5px;
            color: #333333;
        }
        .info-grid strong {
            color: #212529;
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

        /* Botones */
        .btn {
            display: inline-block;
            padding: 9px 18px;
            border-radius: 4px;
            font-size: 14.5px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.2s;
            text-align: center;
        }
        .btn-success {
            background-color: #198754;
            color: #ffffff;
        }
        .btn-success:hover {
            background-color: #157347;
            color: #ffffff;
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
        .btn-secondary {
            background-color: #6c757d;
            color: #ffffff;
        }
        .btn-secondary:hover {
            background-color: #5c636a;
            color: #ffffff;
        }
        .btn-primary {
            background-color: #007bff;
            color: #ffffff;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            color: #ffffff;
        }

        .estado-form-card {
            background: #ffffff;
            padding: 22px 26px;
            border-radius: 6px;
            border: 1px solid #dee2e6;
            margin-bottom: 25px;
        }
        .estado-select {
            padding: 10px 14px;
            width: 100%;
            max-width: 300px;
            border-radius: 5px;
            border: 1px solid #ced4da;
            font-size: 15.5px;
            font-family: inherit;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Menú lateral unificado -->
        <nav class="sidebar">
            <h2>NOVA VOID</h2>
            <ul>
                <li><a href="<?= $ruta ?>admin/panel">Inicio</a></li>
                <li><a href="<?= $ruta ?>admin/productos">Gestionar Productos</a></li>
                <li><a href="<?= $ruta ?>admin/usuarios">Gestionar Usuarios</a></li>
                <li><a href="<?= $ruta ?>admin/pedidos" class="active">Detalle Pedidos</a></li>
                <li><a href="<?= $ruta ?>admin/tienda">Ver Tienda</a></li>
                <li><a href="<?= $ruta ?>admin/logout">Cerrar Sesión</a></li>
            </ul>
        </nav>

        <!-- Contenido principal -->
        <main class="main-content">
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-bottom: 10px;">
                    <div>
                        <h1><?= htmlspecialchars($datos['titulo'] ?? 'Detalle del Pedido') ?></h1>
                        <p class="card-subtitle">Información general y comprobante de la orden de compra.</p>
                    </div>
                    <?php
                        $estadoActual = $datos['pedido']->estado ?? '';
                        $esCerrado = !empty($datos['pedido']) && in_array(strtolower($estadoActual), ['entregado', 'cancelado'], true);
                        $esCancelado = (strcasecmp($estadoActual, 'Cancelado') === 0);
                        $esEntregado = (strcasecmp($estadoActual, 'Entregado') === 0);
                    ?>
                    <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                        <?php if (!empty($datos['pedido'])): ?>
                            <?php if (!$esCerrado): ?>
                                <a href="<?= $ruta ?>admin/editarPedido?id=<?= $datos['pedido']->id ?>" class="btn btn-primary" style="padding: 8px 16px; font-size: 14px; font-weight: 700;">
                                    ✏️ Editar Pedido
                                </a>
                            <?php endif; ?>
                            <?php if ($esEntregado): ?>
                                <a href="<?= $ruta ?>admin/descargarFactura?id=<?= $datos['pedido']->id ?>" target="_blank" class="btn-outline" style="background: #212529; color: #ffffff; border-color: #212529;">
                                    📄 Descargar Factura (PDF)
                                </a>
                            <?php endif; ?>
                        <?php endif; ?>
                        <a href="<?= $ruta ?>admin/pedidos" class="btn-outline">
                            ← Volver a Pedidos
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
                        <?= $textoMsg ?>
                    </div>
                <?php endif; ?>
                
                <?php if (!empty($datos['pedido'])): ?>
                    <div class="info-grid">
                        <div>
                            <p><strong>Cliente:</strong> <?= htmlspecialchars($datos['pedido']->cliente_nombre ?? 'N/D') ?></p>
                            <p><strong>Email:</strong> <?= htmlspecialchars($datos['pedido']->cliente_email ?? 'N/D') ?></p>
                            <p><strong>Dirección de entrega:</strong> <?= htmlspecialchars($datos['pedido']->cliente_direccion ?? $datos['pedido']->direccion ?? 'N/D') ?></p>
                        </div>
                        <div>
                            <p><strong>Fecha del Pedido:</strong> <?= htmlspecialchars($datos['pedido']->fecha ?? 'N/D') ?></p>
                            <p><strong>Medio de Pago:</strong> <span class="badge-pago"><?= htmlspecialchars($datos['pedido']->medio_pago_nombre ?? 'N/D') ?></span></p>
                            <p><strong>Total General:</strong> <span style="color: #198754; font-size: 19px; font-weight: 800;">$<?= number_format($datos['pedido']->total ?? 0, 2, ',', '.') ?></span></p>
                        </div>
                    </div>

                    <!-- Formulario de cambio de estado -->
                    <div class="estado-form-card">
                        <?php if ($esCerrado): ?>
                            <div style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 12px;">
                                <div>
                                    <span style="font-weight: 700; font-size: 15.5px; display: block; margin-bottom: 6px;">Estado del Pedido:</span>
                                    <?php if ($esCancelado): ?>
                                        <span style="display: inline-block; background-color: #dc3545; color: #ffffff; padding: 6px 14px; border-radius: 4px; font-weight: 700; font-size: 14px;">
                                            ✕ Cancelado (Bloqueado)
                                        </span>
                                    <?php else: ?>
                                        <span style="display: inline-block; background-color: #198754; color: #ffffff; padding: 6px 14px; border-radius: 4px; font-weight: 700; font-size: 14px;">
                                            ✓ Entregado (Bloqueado)
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <span style="background: #e9ecef; color: #495057; padding: 10px 16px; border-radius: 6px; font-size: 14px; font-weight: 600;">
                                    🔒 Edición deshabilitada
                                </span>
                            </div>
                            <p style="margin: 12px 0 0 0; font-size: 13.5px; color: #495057;">
                                <?php if ($esCancelado): ?>
                                    🔒 <em>Este pedido fue marcado como <strong>Cancelado</strong> (con su stock ya restaurado), por lo que es un ciclo cerrado y no puede editarse ni cambiar de estado.</em>
                                <?php else: ?>
                                    🔒 <em>Este pedido ya fue marcado como <strong>Entregado</strong> y facturado, por lo que su estado, prendas e importes quedaron bloqueados y no pueden modificarse.</em>
                                <?php endif; ?>
                            </p>
                        <?php else: ?>
                            <form action="<?= $ruta ?>admin/actualizarEstadoPedido" method="POST" style="display: flex; align-items: flex-end; gap: 15px; flex-wrap: wrap;">
                                <input type="hidden" name="pedido_id" value="<?= $datos['pedido']->id ?>">
                    
                                <div>
                                    <label for="estado" style="font-weight: 700; font-size: 15.5px; display: block; margin-bottom: 8px;">Estado del Pedido:</label>
                                    <select name="estado" id="estado" class="estado-select">
                                        <option value="Pendiente" <?= ($datos['pedido']->estado ?? '') == 'Pendiente' ? 'selected' : '' ?>>Pendiente</option>
                                        <option value="En preparación" <?= ($datos['pedido']->estado ?? '') == 'En preparación' ? 'selected' : '' ?>>En preparación</option>
                                        <option value="Enviado" <?= ($datos['pedido']->estado ?? '') == 'Enviado' ? 'selected' : '' ?>>Enviado</option>
                                        <option value="Entregado" <?= ($datos['pedido']->estado ?? '') == 'Entregado' ? 'selected' : '' ?>>Entregado</option>
                                        <option value="Cancelado" <?= ($datos['pedido']->estado ?? '') == 'Cancelado' ? 'selected' : '' ?>>Cancelado</option>
                                    </select>
                                </div>

                                <button type="submit" id="btnActualizarEstado" class="btn btn-success" style="padding: 10px 22px; font-size: 15px; font-weight: 700;">
                                    ✉️ Actualizar Estado y Enviar Correo
                                </button>
                            </form>
                            <p style="margin: 12px 0 0 0; font-size: 13.5px; color: #6c757d;">
                                ℹ️ <em>Al seleccionar el estado <strong>Entregado</strong>, el sistema generará automáticamente la factura en PDF con los datos y total de la compra y se la enviará al cliente por correo electrónico (<?= htmlspecialchars($datos['pedido']->cliente_email ?? 'sin correo') ?>).</em>
                            </p>
                        <?php endif; ?>
                    </div>

                    <script>
                        document.querySelector('form[action*="actualizarEstadoPedido"]')?.addEventListener('submit', function() {
                            const btn = document.getElementById('btnActualizarEstado');
                            if (btn) {
                                btn.innerText = '⏳ Procesando y enviando factura...';
                                btn.style.pointerEvents = 'none';
                                btn.style.opacity = '0.75';
                            }
                        });
                    </script>

                <?php else: ?>
                    <p style="color: #6c757d; font-size: 15.5px;">El pedido solicitado no fue encontrado.</p>
                <?php endif; ?>
            </div>

            <!-- Tabla de productos del pedido -->
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 10px;">
                    <h3 style="margin: 0; font-size: 19px; font-weight: 800; text-transform: uppercase; letter-spacing: 0.5px; color: #212529;">
                        PRODUCTOS COMPRADOS EN ESTE PEDIDO
                    </h3>
                    <?php if (!empty($datos['pedido']) && !$esCerrado): ?>
                        <a href="<?= $ruta ?>admin/editarPedido?id=<?= $datos['pedido']->id ?>" class="btn btn-primary" style="padding: 7px 14px; font-size: 13.5px;">
                            ✏️ Editar Prendas / Datos
                        </a>
                    <?php endif; ?>
                </div>
                <hr>

                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>PRODUCTO</th>
                                <th>TALLE</th>
                                <th>COLOR</th>
                                <th>PRECIO UNITARIO</th>
                                <th>CANTIDAD</th>
                                <th>SUBTOTAL</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($datos['detalles'])): ?>
                                <?php foreach ($datos['detalles'] as $item): ?>
                                    <tr>
                                        <td>
                                            <strong style="font-size: 15.5px;"><?= htmlspecialchars($item->producto_nombre ?? $item->nombre_prenda ?? 'Producto') ?></strong>
                                        </td>
                                        <td><?= htmlspecialchars($item->talle ?? 'N/D') ?></td>
                                        <td><?= htmlspecialchars($item->color ?? 'N/D') ?></td>
                                        <td>$<?= number_format($item->producto_precio ?? $item->precio ?? 0, 2, ',', '.') ?></td>
                                        <td><span class="badge-id"><?= $item->cantidad ?> unid.</span></td>
                                        <td><strong style="font-size: 15.5px; color: #198754;">$<?= number_format($item->subtotal, 2, ',', '.') ?></strong></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" style="text-align: center; color: #6c757d; padding: 25px; font-size: 15.5px;">
                                        No hay detalles registrados para este pedido.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <div style="margin-top: 25px;">
                    <a href="<?= $ruta ?>admin/pedidos" class="btn btn-secondary" style="font-size: 15px; padding: 10px 20px;">
                        ← Volver al Listado de Pedidos
                    </a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
