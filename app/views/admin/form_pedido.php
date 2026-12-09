<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($datos['titulo'] ?? 'Editar Pedido') ?></title>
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

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 15px;
            background: #faf9f7;
            padding: 18px 22px;
            border-radius: 6px;
            border: 1px solid #eae5de;
            margin-bottom: 22px;
        }
        .info-grid p {
            margin: 4px 0;
            font-size: 15px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 18px;
            margin-bottom: 22px;
        }
        .form-group label {
            display: block;
            font-weight: 700;
            font-size: 14.5px;
            margin-bottom: 7px;
            color: #212529;
        }
        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-size: 14.5px;
            font-family: inherit;
            background-color: #ffffff;
        }
        .form-control:focus {
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 0.18rem rgba(0,123,255,0.15);
        }

        .table-responsive {
            overflow-x: auto;
            margin-top: 12px;
        }
        .admin-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            font-size: 14.5px;
        }
        .admin-table th {
            background-color: #f9f8f6;
            color: #555555;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 13px;
            letter-spacing: 0.5px;
            padding: 12px 12px;
            border-bottom: 2px solid #eae5de;
            text-align: left;
        }
        .admin-table td {
            padding: 12px;
            border-bottom: 1px solid #f0eee9;
            vertical-align: middle;
        }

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
        .btn-success { background-color: #198754; color: #ffffff; }
        .btn-success:hover { background-color: #157347; color: #ffffff; }
        .btn-primary { background-color: #007bff; color: #ffffff; }
        .btn-primary:hover { background-color: #0056b3; color: #ffffff; }
        .btn-danger { background-color: #dc3545; color: #ffffff; }
        .btn-danger:hover { background-color: #bb2d3b; color: #ffffff; }
        .btn-secondary { background-color: #6c757d; color: #ffffff; }
        .btn-secondary:hover { background-color: #5c636a; color: #ffffff; }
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
        }
        .btn-outline:hover { background: #212529; color: #ffffff; }
        .alert-box {
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 18px;
            font-size: 14.5px;
            font-weight: 500;
        }
        .alert-danger { background-color: #f8d7da; color: #842029; border: 1px solid #f5c2c7; }
        .alert-warning { background-color: #fff3cd; color: #664d03; border: 1px solid #ffecb5; }
        .alert-success { background-color: #d1e7dd; color: #0f5132; border: 1px solid #badbcc; }
        .d-none { display: none; }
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
                        <h1><?= htmlspecialchars($datos['titulo'] ?? 'Editar Pedido') ?></h1>
                        <p class="card-subtitle">Modificá los datos del pedido, sus prendas, talles, colores, cantidades o cancelalo.</p>
                    </div>
                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <?php if (!empty($datos['pedido'])): ?>
                            <a href="<?= $ruta ?>admin/detallePedido?id=<?= (int)$datos['pedido']->id ?>" class="btn-outline">
                                Ver Detalle
                            </a>
                        <?php endif; ?>
                        <a href="<?= $ruta ?>admin/pedidos" class="btn-outline">
                            ← Volver a Pedidos
                        </a>
                    </div>
                </div>
                <hr>

                <?php if (isset($_SESSION['admin_mensaje'])): ?>
                    <?php
                        $tipoMsg  = $_SESSION['admin_mensaje']['tipo'] ?? 'danger';
                        $textoMsg = $_SESSION['admin_mensaje']['texto'] ?? '';
                        $claseMsg = $tipoMsg === 'success' ? 'alert-success' : ($tipoMsg === 'warning' ? 'alert-warning' : 'alert-danger');
                        unset($_SESSION['admin_mensaje']);
                    ?>
                    <div class="alert-box <?= $claseMsg ?>">
                        <?= $textoMsg ?>
                    </div>
                <?php endif; ?>

                <div id="avisoJsAdminPedido" class="alert-box alert-warning d-none"></div>

                <?php if (!empty($datos['pedido'])): ?>
                    <?php
                        $pedido     = $datos['pedido'];
                        $detalles   = $datos['detalles'] ?? [];
                        $productos  = $datos['productos'] ?? [];
                        $mediosPago = $datos['medios_pago'] ?? [];
                        $tallesBase = ['S', 'M', 'L', 'XL'];
                        $coloresBase = ['Negro', 'Blanco', 'Marrón', 'Gris'];
                    ?>

                    <div class="info-grid">
                        <div>
                            <p><strong>Cliente:</strong> <?= htmlspecialchars($pedido->cliente_nombre ?? 'N/D') ?></p>
                            <p><strong>Email:</strong> <?= htmlspecialchars($pedido->cliente_email ?? 'N/D') ?></p>
                        </div>
                        <div>
                            <p><strong>N° Pedido:</strong> #<?= (int)$pedido->id ?></p>
                            <p><strong>Fecha:</strong> <?= htmlspecialchars($pedido->fecha ?? 'N/D') ?></p>
                        </div>
                    </div>

                    <form action="<?= $ruta ?>admin/guardarPedido" method="POST" id="formEditarPedidoAdmin">
                        <input type="hidden" name="pedido_id" value="<?= (int)$pedido->id ?>">

                        <div class="form-grid">
                            <div class="form-group">
                                <label for="direccion">Dirección de Entrega *</label>
                                <input type="text" id="direccion" name="direccion" class="form-control" required value="<?= htmlspecialchars($pedido->cliente_direccion ?? $pedido->direccion ?? '') ?>">
                            </div>

                            <div class="form-group">
                                <label for="id_pago">Medio de Pago *</label>
                                <select id="id_pago" name="id_pago" class="form-control" required>
                                    <?php foreach ($mediosPago as $mp): ?>
                                        <option value="<?= (int)$mp->id ?>" <?= ((int)($pedido->id_pago ?? 0) === (int)$mp->id) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($mp->nombre) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="estado">Estado del Pedido *</label>
                                <select id="estado" name="estado" class="form-control" required>
                                    <?php foreach (['Pendiente', 'En preparación', 'Enviado', 'Entregado', 'Cancelado'] as $estOp): ?>
                                        <option value="<?= $estOp ?>" <?= (($pedido->estado ?? 'Pendiente') === $estOp) ? 'selected' : '' ?>>
                                            <?= $estOp ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-top: 10px;">
                            <h3 style="margin: 0; font-size: 18px; font-weight: 800; text-transform: uppercase;">Prendas del Pedido</h3>
                            <button type="button" id="btnAgregarFilaPedido" class="btn btn-primary" style="padding: 7px 14px; font-size: 13.5px;">
                                + Agregar Prenda
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="admin-table" id="tablaEditarPrendas">
                                <thead>
                                    <tr>
                                        <th>Producto *</th>
                                        <th style="width: 120px;">Talle *</th>
                                        <th style="width: 140px;">Color *</th>
                                        <th style="width: 105px;">Cantidad *</th>
                                        <th style="width: 130px;">Subtotal</th>
                                        <th style="width: 90px; text-align: center;">Quitar</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyPrendasAdmin">
                                    <?php foreach ($detalles as $item): ?>
                                        <?php
                                            $talleActual = trim((string)($item->talle ?? ''));
                                            $colorActual = trim((string)($item->color ?? ''));
                                        ?>
                                        <tr class="fila-prenda">
                                            <td>
                                                <select name="producto_id[]" class="form-control select-producto" required>
                                                    <option value="">Seleccionar producto...</option>
                                                    <?php foreach ($productos as $prod): ?>
                                                        <option value="<?= (int)$prod->id_producto ?>"
                                                                data-precio="<?= (float)$prod->precio ?>"
                                                                <?= ((int)$item->producto_id === (int)$prod->id_producto) ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($prod->nombre_prenda) ?> ($<?= number_format((float)$prod->precio, 2, ',', '.') ?> | Stock: <?= (int)($prod->stock ?? 0) ?>)
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="talle[]" class="form-control select-talle" required>
                                                    <option value="">Talle...</option>
                                                    <?php
                                                        $tallesFila = $tallesBase;
                                                        if ($talleActual !== '' && !in_array($talleActual, $tallesFila, true)) {
                                                            $tallesFila[] = $talleActual;
                                                        }
                                                    ?>
                                                    <?php foreach ($tallesFila as $t): ?>
                                                        <option value="<?= htmlspecialchars($t) ?>" <?= ($talleActual === $t) ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($t) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="color[]" class="form-control select-color" required>
                                                    <option value="">Color...</option>
                                                    <?php
                                                        $coloresFila = $coloresBase;
                                                        if ($colorActual !== '' && !in_array($colorActual, $coloresFila, true)) {
                                                            $coloresFila[] = $colorActual;
                                                        }
                                                    ?>
                                                    <?php foreach ($coloresFila as $c): ?>
                                                        <option value="<?= htmlspecialchars($c) ?>" <?= ($colorActual === $c) ? 'selected' : '' ?>>
                                                            <?= htmlspecialchars($c) ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </td>
                                            <td>
                                                <input type="number" name="cantidad[]" class="form-control input-cantidad" min="1" value="<?= (int)($item->cantidad ?? 1) ?>" required>
                                            </td>
                                            <td class="celda-subtotal" style="font-weight: 700; color: #198754;">
                                                $<?= number_format((float)($item->subtotal ?? 0), 2, ',', '.') ?>
                                            </td>
                                            <td style="text-align: center;">
                                                <button type="button" class="btn btn-danger btn-quitar-fila" style="padding: 6px 11px; font-size: 13px;">✕</button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>

                        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 15px; margin-top: 22px; padding-top: 18px; border-top: 1px solid #dee2e6;">
                            <div style="font-size: 19px; font-weight: 800;">
                                Total estimado: <span id="totalPedidoAdmin" style="color: #198754;">$<?= number_format((float)($pedido->total ?? 0), 2, ',', '.') ?></span>
                            </div>
                            <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                                <a href="<?= $ruta ?>admin/detallePedido?id=<?= (int)$pedido->id ?>" class="btn btn-secondary">Volver sin guardar</a>
                                <?php if (strcasecmp($pedido->estado ?? '', 'Cancelado') !== 0): ?>
                                    <button type="button" id="btnCancelarPedidoRapido" class="btn btn-danger">
                                        Cancelar Pedido
                                    </button>
                                <?php endif; ?>
                                <button type="submit" class="btn btn-success" style="font-weight: 700;">
                                    Guardar Cambios del Pedido
                                </button>
                            </div>
                        </div>
                        <p style="margin: 10px 0 0 0; font-size: 13.5px; color: #6c757d;">
                            ℹ️ <em>Al guardar cambios o cancelar el pedido, el sistema actualiza automáticamente el stock disponible de las prendas y recalcula el total.</em>
                        </p>
                    </form>

                    <!-- Plantilla oculta para nuevas prendas -->
                    <template id="templateFilaPrenda">
                        <tr class="fila-prenda">
                            <td>
                                <select name="producto_id[]" class="form-control select-producto" required>
                                    <option value="">Seleccionar producto...</option>
                                    <?php foreach ($productos as $prod): ?>
                                        <option value="<?= (int)$prod->id_producto ?>" data-precio="<?= (float)$prod->precio ?>">
                                            <?= htmlspecialchars($prod->nombre_prenda) ?> ($<?= number_format((float)$prod->precio, 2, ',', '.') ?> | Stock: <?= (int)($prod->stock ?? 0) ?>)
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <select name="talle[]" class="form-control select-talle" required>
                                    <option value="">Talle...</option>
                                    <?php foreach ($tallesBase as $t): ?>
                                        <option value="<?= htmlspecialchars($t) ?>"><?= htmlspecialchars($t) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <select name="color[]" class="form-control select-color" required>
                                    <option value="">Color...</option>
                                    <?php foreach ($coloresBase as $c): ?>
                                        <option value="<?= htmlspecialchars($c) ?>"><?= htmlspecialchars($c) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </td>
                            <td>
                                <input type="number" name="cantidad[]" class="form-control input-cantidad" min="1" value="1" required>
                            </td>
                            <td class="celda-subtotal" style="font-weight: 700; color: #198754;">$0,00</td>
                            <td style="text-align: center;">
                                <button type="button" class="btn btn-danger btn-quitar-fila" style="padding: 6px 11px; font-size: 13px;">✕</button>
                            </td>
                        </tr>
                    </template>

                    <script>
                        (function() {
                            const tbody = document.getElementById('tbodyPrendasAdmin');
                            const template = document.getElementById('templateFilaPrenda');
                            const aviso = document.getElementById('avisoJsAdminPedido');
                            const totalEl = document.getElementById('totalPedidoAdmin');
                            const estadoSelect = document.getElementById('estado');
                            const form = document.getElementById('formEditarPedidoAdmin');

                            function formatearMoneda(valor) {
                                return '$' + Number(valor || 0).toLocaleString('es-AR', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                });
                            }

                            function recalcularTotales() {
                                let total = 0;
                                tbody.querySelectorAll('.fila-prenda').forEach(fila => {
                                    const sel = fila.querySelector('.select-producto');
                                    const cantInput = fila.querySelector('.input-cantidad');
                                    const subtCell = fila.querySelector('.celda-subtotal');
                                    const opt = sel && sel.selectedOptions ? sel.selectedOptions[0] : null;
                                    const precio = opt ? parseFloat(opt.getAttribute('data-precio') || '0') : 0;
                                    const cant = Math.max(0, parseInt(cantInput ? cantInput.value : '0', 10) || 0);
                                    const subt = precio * cant;
                                    total += subt;
                                    if (subtCell) subtCell.textContent = formatearMoneda(subt);
                                });
                                if (totalEl) totalEl.textContent = formatearMoneda(total);
                            }

                            function enlazarFila(fila) {
                                fila.querySelector('.select-producto')?.addEventListener('change', recalcularTotales);
                                fila.querySelector('.input-cantidad')?.addEventListener('input', recalcularTotales);
                                fila.querySelector('.btn-quitar-fila')?.addEventListener('click', function() {
                                    if (tbody.querySelectorAll('.fila-prenda').length <= 1) {
                                        aviso.textContent = 'El pedido debe conservar al menos una prenda. Si deseás anularlo, cambiale el estado a "Cancelado" o usá "Cancelar Pedido".';
                                        aviso.classList.remove('d-none');
                                        return;
                                    }
                                    aviso.classList.add('d-none');
                                    fila.remove();
                                    recalcularTotales();
                                });
                            }

                            tbody.querySelectorAll('.fila-prenda').forEach(enlazarFila);
                            recalcularTotales();

                            document.getElementById('btnAgregarFilaPedido')?.addEventListener('click', function() {
                                if (!template) return;
                                const clone = template.content.cloneNode(true);
                                const fila = clone.querySelector('.fila-prenda');
                                tbody.appendChild(clone);
                                if (fila) enlazarFila(tbody.lastElementChild);
                                recalcularTotales();
                            });

                            document.getElementById('btnCancelarPedidoRapido')?.addEventListener('click', function() {
                                if (!confirm('¿Estás seguro de cancelar este pedido? Se restaurará el stock de las prendas.')) {
                                    return;
                                }
                                if (estadoSelect) estadoSelect.value = 'Cancelado';
                                form.submit();
                            });

                            form?.addEventListener('submit', function(e) {
                                const filas = tbody.querySelectorAll('.fila-prenda');
                                const esCancelado = estadoSelect && estadoSelect.value === 'Cancelado';
                                if (filas.length === 0) {
                                    e.preventDefault();
                                    aviso.textContent = 'El pedido debe tener al menos una prenda.';
                                    aviso.classList.remove('d-none');
                                    return;
                                }
                                for (const fila of filas) {
                                    const prod = fila.querySelector('.select-producto')?.value || '';
                                    const talle = fila.querySelector('.select-talle')?.value || '';
                                    const color = fila.querySelector('.select-color')?.value || '';
                                    const cant = parseInt(fila.querySelector('.input-cantidad')?.value || '0', 10);
                                    if (!prod || cant <= 0 || (!esCancelado && (!talle || !color))) {
                                        e.preventDefault();
                                        aviso.textContent = 'Por favor, seleccioná producto, talle, color y cantidad válida en todas las prendas.';
                                        aviso.classList.remove('d-none');
                                        return;
                                    }
                                }
                                aviso.classList.add('d-none');
                            });
                        })();
                    </script>
                <?php else: ?>
                    <p style="color: #6c757d;">El pedido solicitado no fue encontrado.</p>
                <?php endif; ?>
            </div>
        </main>
    </div>
</body>
</html>
