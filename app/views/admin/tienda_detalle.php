<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($producto->nombre_prenda ?? 'Producto') ?> - Vista Previa Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; color: #212529; }
        .admin-preview-bar {
            background-color: #212529;
            color: #ffffff;
            font-size: 13px;
            padding: 8px 16px;
        }
        .store-header-preview {
            background-color: #514e3d;
            color: #ffffff;
            padding: 14px 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.12);
        }
        .img-detalle {
            max-height: 450px;
            object-fit: cover;
            border-radius: 8px;
        }
    </style>
</head>
<body>

    <div class="admin-preview-bar">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <span class="badge bg-warning text-dark me-2">MODO ADMIN (SOLO LECTURA)</span>
                <span>Las compras están deshabilitadas para no interferir con sesiones de clientes.</span>
            </div>
            <a href="<?= $ruta ?>admin/panel" class="btn btn-light btn-sm fw-bold">← Volver al Panel Admin</a>
        </div>
    </div>

    <header class="store-header-preview">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="<?= $ruta ?>admin/tienda" class="text-white text-decoration-none">
                <div class="fw-bold fs-4" style="letter-spacing: 3px;">NOVA VOID</div>
                <div style="font-size: 9px; letter-spacing: 2px; opacity: 0.8;">VISTA PREVIA DE TIENDA</div>
            </a>
        </div>
    </header>

    <div class="container py-4">
        <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <a href="<?= $ruta ?>admin/tienda" class="text-decoration-none text-dark fw-semibold">
                ← Volver al Catálogo (Vista Previa)
            </a>
        </div>

        <?php if (!empty($producto)): ?>
            <div class="row align-items-center bg-white p-4 p-md-5 rounded shadow-sm">
                <div class="col-md-6 mb-4 mb-md-0 text-center">
                    <img src="<?= $ruta ?>img/<?= htmlspecialchars($producto->imagen ?? 'default.jpg') ?>"
                         class="img-fluid img-detalle w-100 shadow-sm"
                         alt="<?= htmlspecialchars($producto->nombre_prenda) ?>">
                </div>

                <div class="col-md-6 ps-md-5">
                    <span class="badge bg-secondary mb-2">Prenda Exclusiva</span>
                    <h1 class="fw-bold mb-3"><?= htmlspecialchars($producto->nombre_prenda) ?></h1>
                    <h3 class="text-dark fw-bold mb-2">$<?= number_format($producto->precio ?? 0, 2, ',', '.') ?></h3>
                    <?php $stockProd = (int)($producto->stock ?? 0); ?>
                    <p class="small mb-4">
                        <?php if ($stockProd > 0): ?>
                            <span class="badge bg-success-subtle text-success border border-success-subtle">Stock disponible: <?= $stockProd ?> unid.</span>
                        <?php else: ?>
                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle">Sin stock disponible</span>
                        <?php endif; ?>
                    </p>

                    <div class="mb-3">
                        <label class="form-label fw-bold small">Talles disponibles:</label>
                        <div class="d-flex gap-2">
                            <span class="badge bg-light text-dark border px-3 py-2">S</span>
                            <span class="badge bg-light text-dark border px-3 py-2">M</span>
                            <span class="badge bg-light text-dark border px-3 py-2">L</span>
                            <span class="badge bg-light text-dark border px-3 py-2">XL</span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small">Colores disponibles:</label>
                        <div class="d-flex gap-2 flex-wrap">
                            <span class="badge bg-light text-dark border px-3 py-2">Negro</span>
                            <span class="badge bg-light text-dark border px-3 py-2">Blanco</span>
                            <span class="badge bg-light text-dark border px-3 py-2">Marrón</span>
                            <span class="badge bg-light text-dark border px-3 py-2">Gris</span>
                        </div>
                    </div>

                    <div class="alert alert-warning small mb-3">
                        <strong>Vista previa de administrador:</strong> desde esta vista solo podés revisar cómo se ve el producto y su stock. Para realizar una compra, iniciá sesión como cliente en la tienda.
                    </div>

                    <button type="button" disabled class="btn btn-secondary btn-lg w-100 py-3 mb-2">
                        Compras deshabilitadas en Modo Admin
                    </button>

                    <a href="<?= $ruta ?>admin/editarProducto?id=<?= (int)$producto->id_producto ?>" class="btn btn-outline-dark w-100">
                        Editar este producto en el Panel
                    </a>
                </div>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <h3>El producto solicitado no existe o no está disponible.</h3>
                <a href="<?= $ruta ?>admin/tienda" class="btn btn-dark mt-3">Volver al Catálogo</a>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
