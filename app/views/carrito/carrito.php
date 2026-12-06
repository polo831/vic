<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito - Noda Void</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
            color: #212529;
        }
        .btn-negro {
            background-color: #212529;
            color: #fff;
        }
        .btn-negro:hover {
            background-color: #000;
            color: #fff;
        }
        .img-detalle {
            max-height: 450px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
    <?=$head?>
    <?=$js?>
</head>
<body>

    <!-- Navbar -->
    <?=$topbar?>

    <div class="container my-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="mb-0 fw-bold">Tu Carrito de Compras - Nova Void</h2>
            <a href="<?=$ruta?>productos/catalogo" class="btn btn-outline-dark btn-sm">
                ← Volver al catálogo
            </a>
        </div>

        <!-- Alerta de aviso en caso de exceder stock -->
        <div id="avisoCarrito" class="alert alert-warning alert-dismissible fade show d-none" role="alert">
            <span id="avisoCarritoTexto"></span>
            <button type="button" class="btn-close" onclick="$('#avisoCarrito').addClass('d-none')" aria-label="Close"></button>
        </div>
    
    <?php if (empty($_SESSION['carrito'])): ?>
        <div class="alert alert-info mt-4" role="alert">
            Tu carrito está vacío. ¡Explora el catálogo y añade algunas prendas!
        </div>
        <a href="<?=$ruta?>productos/catalogo" class="btn btn-dark mt-3">Ver Catálogo</a>
    <?php else: ?>
        <div class="table-responsive mt-4">
            <table class="table table-bordered align-middle text-center">
                <thead class="table-dark">
                    <tr>
                        <th class="text-start">Producto</th>
                        <th>Talle</th>
                        <th>Color</th>
                        <th>Precio</th>
                        <th>Cantidad</th>
                        <th>Subtotal</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($_SESSION['carrito'] as $id => $item): ?>
                        <tr>
                            <td class="text-start fw-semibold"><?= htmlspecialchars($item['nombre'] ?? 'Producto #' . $id); ?></td>
                            <td>
                                <?php if (!empty($item['talle'])): ?>
                                    <span class="badge bg-dark px-2 py-1"><?= htmlspecialchars($item['talle']); ?></span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if (!empty($item['color'])): ?>
                                    <span class="badge bg-secondary px-2 py-1"><?= htmlspecialchars($item['color']); ?></span>
                                <?php else: ?>
                                    <span class="text-muted">-</span>
                                <?php endif; ?>
                            </td>
                            <td>$<?= number_format($item['precio'], 2, ',', '.'); ?></td>
                            <td style="min-width: 140px;">
                                <div class="d-inline-flex align-items-center justify-content-center border rounded-pill bg-white px-2 py-1 shadow-sm">
                                    <button type="button" 
                                            class="btn btn-sm btn-link text-dark text-decoration-none p-0 px-2 fw-bold" 
                                            onclick="cambiar_cantidad('<?= htmlspecialchars($id) ?>', 'restar')"
                                            title="Sacar una prenda (si llega a 0 se elimina)"
                                            style="font-size: 18px; line-height: 1;">
                                        −
                                    </button>
                                    <span class="px-2 fw-bold fs-6 cantidad-val" style="min-width: 25px; text-align: center;">
                                        <?= (int)$item['cantidad']; ?>
                                    </span>
                                    <button type="button" 
                                            class="btn btn-sm btn-link text-dark text-decoration-none p-0 px-2 fw-bold" 
                                            onclick="cambiar_cantidad('<?= htmlspecialchars($id) ?>', 'sumar')"
                                            title="Agregar una prenda"
                                            style="font-size: 18px; line-height: 1;">
                                        +
                                    </button>
                                </div>
                            </td>
                            <td class="fw-bold">$<?= number_format($item['precio'] * $item['cantidad'], 2, ',', '.'); ?></td>
                            <td class="text-nowrap">
                                <button type="button"
                                        class="btn btn-primary btn-sm me-1 btn-editar-carrito"
                                        data-clave="<?= htmlspecialchars($id) ?>"
                                        data-nombre="<?= htmlspecialchars($item['nombre'] ?? 'Producto #' . $id) ?>"
                                        data-talle="<?= htmlspecialchars($item['talle'] ?? '') ?>"
                                        data-color="<?= htmlspecialchars($item['color'] ?? '') ?>"
                                        data-cantidad="<?= (int)$item['cantidad'] ?>">
                                    Editar
                                </button>
                                <button type="button" onclick="eliminar_de_lista('<?= htmlspecialchars($id) ?>')" class="btn btn-danger btn-sm">Eliminar</button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center mt-4">
            <h3>Total: $<?= number_format($total, 2, ',', '.'); ?></h3>
            <div>
                <a href="<?=$ruta?>productos/catalogo" class="btn btn-outline-dark me-2">Seguir comprando</a>
                <a href="<?=$ruta?>carrito/checkout" class="btn btn-success">Finalizar Compra</a>
            </div>
        </div>
    <?php endif; ?>
</div>

    <!-- Modal para editar talle, color y cantidad de un ítem del carrito -->
    <div class="modal fade" id="modalEditarItemCarrito" tabindex="-1" aria-labelledby="modalEditarItemCarritoLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title fw-bold" id="modalEditarItemCarritoLabel">Editar Prenda del Pedido</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body p-4">
                    <div id="avisoEditarCarrito" class="alert alert-warning py-2 small d-none"></div>

                    <input type="hidden" id="editClaveOriginal" value="">

                    <div class="mb-3">
                        <label class="form-label fw-bold small text-muted mb-1">Producto</label>
                        <p class="fw-bold fs-5 mb-0" id="editProductoNombre"></p>
                    </div>

                    <div class="mb-3">
                        <label for="editTalle" class="form-label fw-bold small">Talle *</label>
                        <select id="editTalle" class="form-select">
                            <option value="">Seleccionar talle...</option>
                            <option value="S">S</option>
                            <option value="M">M</option>
                            <option value="L">L</option>
                            <option value="XL">XL</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="editColor" class="form-label fw-bold small">Color *</label>
                        <select id="editColor" class="form-select">
                            <option value="">Seleccionar color...</option>
                            <option value="Negro">Negro</option>
                            <option value="Blanco">Blanco</option>
                            <option value="Marrón">Marrón</option>
                            <option value="Gris">Gris</option>
                        </select>
                    </div>

                    <div class="mb-2">
                        <label for="editCantidad" class="form-label fw-bold small">Cantidad *</label>
                        <input type="number" id="editCantidad" class="form-control" min="1" value="1">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-dark fw-semibold" id="btnGuardarEdicionCarrito" onclick="guardar_edicion_carrito()">Guardar Cambios</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>