<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vista Previa Tienda (Admin) - Nova Void Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fbfbfb; color: #212529; }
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
        .category-filter-btn {
            border-radius: 30px;
            font-size: 13px;
            font-weight: 500;
            padding: 6px 20px;
            text-transform: uppercase;
            transition: all 0.2s ease;
        }
        .product-card {
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            border-radius: 8px;
            overflow: hidden;
            background: #ffffff;
            cursor: pointer;
        }
        .product-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08) !important;
        }
        .product-card-img {
            height: 320px;
            object-fit: cover;
            transition: transform 0.35s ease;
        }
        .product-card:hover .product-card-img {
            transform: scale(1.02);
        }
        .btn-ver-detalle {
            background-color: #514e3d;
            color: #ffffff;
            border: none;
            font-weight: 600;
            border-radius: 6px;
            padding: 9px 0;
            transition: background-color 0.2s ease;
            text-decoration: none;
            display: block;
            text-align: center;
        }
        .btn-ver-detalle:hover {
            background-color: #3d382c;
            color: #ffffff;
        }
    </style>
</head>
<body>

    <div class="admin-preview-bar">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <span class="badge bg-warning text-dark me-2">MODO ADMIN (SOLO LECTURA)</span>
                <span>Vista previa del catálogo sin sesión de cliente ni compras habilitadas.</span>
            </div>
            <a href="<?= $ruta ?>admin/panel" class="btn btn-light btn-sm fw-bold">← Volver al Panel Admin</a>
        </div>
    </div>

    <header class="store-header-preview">
        <div class="container d-flex justify-content-between align-items-center flex-wrap gap-3">
            <a href="<?= $ruta ?>admin/tienda" class="text-white text-decoration-none">
                <div class="fw-bold fs-4" style="letter-spacing: 3px;">NOVA VOID</div>
                <div style="font-size: 9px; letter-spacing: 2px; opacity: 0.8;">VISTA PREVIA DE TIENDA</div>
            </a>

            <form action="<?= $ruta ?>admin/tienda" method="GET" class="d-flex gap-2" style="max-width: 300px; width: 100%;">
                <input type="text" name="buscar" value="<?= htmlspecialchars($buscar ?? '') ?>" class="form-control form-control-sm rounded-pill px-3" placeholder="Buscar prenda...">
                <button type="submit" class="btn btn-outline-light btn-sm rounded-pill px-3">Buscar</button>
            </form>
        </div>
    </header>

    <div class="container my-5">
        <div class="text-center mb-4">
            <h1 class="fw-bold text-uppercase" style="letter-spacing: 2px; font-size: 2rem;">Catálogo (Vista Previa Admin)</h1>
            <p class="text-muted small text-uppercase" style="letter-spacing: 1.5px;">Explorá las prendas cargadas — las compras están deshabilitadas en modo administrador</p>
        </div>

        <!-- Botones de Filtrado por Categorías -->
        <div class="d-flex justify-content-center gap-2 flex-wrap mb-5">
            <?php $todasActiva = empty($_GET['categoria']) ? 'btn-dark text-white' : 'btn-outline-dark'; ?>
            <a href="<?= $ruta ?>admin/tienda" class="btn <?= $todasActiva ?> category-filter-btn">Todas</a>
            <?php if (!empty($categorias)): ?>
                <?php foreach ($categorias as $categoria): ?>
                    <?php
                        $idCat = $categoria->id_categoria ?? $categoria->id;
                        $esActiva = (isset($_GET['categoria']) && $_GET['categoria'] == $idCat) ? 'btn-dark text-white' : 'btn-outline-dark';
                    ?>
                    <a href="<?= $ruta ?>admin/tienda?categoria=<?= $idCat ?>" class="btn <?= $esActiva ?> category-filter-btn">
                        <?= htmlspecialchars($categoria->nombre_categoria ?? $categoria->nombre) ?>
                    </a>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <!-- Grilla de Productos -->
        <div class="row">
            <?php if (!empty($productos)): ?>
                <?php foreach ($productos as $producto): ?>
                    <div class="col-md-4 col-sm-6 mb-4">
                        <div class="card h-100 shadow-sm border-0 product-card" onclick="if (!event.target.closest('a')) window.location.href='<?= $ruta ?>admin/tiendadetalle/<?= $producto->id_producto ?>';">
                            <a href="<?= $ruta ?>admin/tiendadetalle/<?= $producto->id_producto ?>" class="d-block overflow-hidden text-decoration-none">
                                <img src="<?= $ruta ?>img/<?= htmlspecialchars($producto->imagen ?? '') ?>" class="card-img-top product-card-img" alt="<?= htmlspecialchars($producto->nombre_prenda ?? 'Producto') ?>">
                            </a>
                            <div class="card-body d-flex flex-column p-4">
                                <h5 class="card-title fw-bold mb-2">
                                    <a href="<?= $ruta ?>admin/tiendadetalle/<?= $producto->id_producto ?>" class="text-dark text-decoration-none">
                                        <?= htmlspecialchars($producto->nombre_prenda ?? 'Sin nombre') ?>
                                    </a>
                                </h5>
                                <p class="card-text text-muted small flex-grow-1"><?= htmlspecialchars($producto->descripcion ?? '') ?></p>
                                <div class="mt-3 pt-3 border-top">
                                    <p class="fs-5 fw-bold text-dark mb-3">$<?= number_format($producto->precio ?? 0, 2, ',', '.') ?></p>
                                    <a href="<?= $ruta ?>admin/tiendadetalle/<?= $producto->id_producto ?>" class="btn btn-ver-detalle w-100 text-center text-decoration-none">Ver Detalle (Solo Lectura)</a>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center py-5">
                    <p class="text-muted fs-5">No se encontraron productos disponibles.</p>
                    <a href="<?= $ruta ?>admin/tienda" class="btn btn-dark category-filter-btn mt-3">Ver catálogo completo</a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
