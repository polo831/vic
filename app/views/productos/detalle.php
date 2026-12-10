<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($producto->nombre_prenda ?? 'Producto') ?> - Nova Void Store</title>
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
        .btn-talle.active,
        .btn-color.active {
            background-color: #212529;
            color: #fff;
            border-color: #212529;
        }
    </style>
    <?= $head ?>
    <?= $js ?>
</head>
<body>

    <!-- Navbar -->
    <?= $topbar ?>

    <!-- Contenido del Detalle del Producto -->
    <div class="container py-4">
        <!-- Botón Volver al Catálogo -->
        <div class="mb-3">
            <a href="<?= $ruta ?>productos/catalogo" class="text-decoration-none text-dark fw-semibold d-inline-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-arrow-left" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                </svg>
                Volver al Catálogo
            </a>
        </div>

        <?php if (!empty($producto)): ?>
            <div class="row align-items-center bg-white p-4 p-md-5 rounded shadow-sm">
                
                <!-- Columna de la Imagen -->
                <div class="col-md-6 mb-4 mb-md-0 text-center">
                    <img src="<?= $ruta ?>img/<?= htmlspecialchars($producto->imagen ?? 'default.jpg') ?>" 
                         class="img-fluid img-detalle w-100 shadow-sm" 
                         alt="<?= htmlspecialchars($producto->nombre_prenda) ?>">
                </div>

                <!-- Columna de la Información -->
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

                    <!-- Avisos de Validación y Éxito -->
                    <div id="avisoGeneral" class="alert alert-warning py-2 small d-none mb-3">
                        Por favor, selecciona un talle y un color para poder comprar.
                    </div>
                    <div id="mensajeExito" class="alert alert-success py-2 small d-none mb-3">
                        ✓ ¡Prenda agregada al carrito con éxito!
                    </div>

                    <!-- Selección de Talle -->
                    <div class="mb-4">
                        <label class="form-label fw-bold small">Seleccionar Talle:</label>
                        <div class="d-flex gap-2" id="grupoTalles">
                            <button type="button" class="btn btn-outline-dark btn-sm btn-talle" data-talle="S">S</button>
                            <button type="button" class="btn btn-outline-dark btn-sm btn-talle" data-talle="M">M</button>
                            <button type="button" class="btn btn-outline-dark btn-sm btn-talle" data-talle="L">L</button>
                            <button type="button" class="btn btn-outline-dark btn-sm btn-talle" data-talle="XL">XL</button>
                        </div>
                        <small id="avisoTalle" class="text-danger d-none mt-1">Por favor, seleccioná un talle antes de agregar al carrito.</small>
                    </div>

                    <!-- Selección de Color -->
                    <div class="mb-4">
                        <label class="form-label fw-bold small">Seleccionar Color:</label>
                        <div class="d-flex gap-2 flex-wrap" id="grupoColores">
                            <button type="button" class="btn btn-outline-dark btn-sm btn-color" data-color="Negro">Negro</button>
                            <button type="button" class="btn btn-outline-dark btn-sm btn-color" data-color="Blanco">Blanco</button>
                            <button type="button" class="btn btn-outline-dark btn-sm btn-color" data-color="Marrón">Marrón</button>
                            <button type="button" class="btn btn-outline-dark btn-sm btn-color" data-color="Gris">Gris</button>
                        </div>
                        <small id="avisoColor" class="text-danger d-none mt-1">Por favor, seleccioná un color antes de agregar al carrito.</small>
                    </div>

                    <!-- Selección de Cantidad -->
                    <div class="mb-4">
                        <label for="cantidadSeleccionada" class="form-label fw-bold small">Cantidad:</label>
                        <div class="d-inline-flex align-items-center border rounded bg-white">
                            <button type="button" class="btn btn-sm btn-link text-dark text-decoration-none px-3 fw-bold" id="btnRestarDetalle">−</button>
                            <input type="number" id="cantidadSeleccionada" class="form-control form-control-sm border-0 text-center fw-bold" value="1" min="1" style="width: 55px; box-shadow: none;">
                            <button type="button" class="btn btn-sm btn-link text-dark text-decoration-none px-3 fw-bold" id="btnSumarDetalle">+</button>
                        </div>
                    </div>

                    <input type="hidden" name="id_producto" id="id_producto" value="<?= $producto->id_producto ?>">
                    <input type="hidden" name="talle" id="talleSeleccionado" value="">
                    <input type="hidden" name="color" id="colorSeleccionado" value="">
                    <?php if (empty($estaLogueado)): ?>
                        <div class="alert alert-light border small mb-3">
                            Para iniciar tu compra debés
                            <a href="<?= $ruta ?>auth/login?compra=1&volver=productos/detalle/<?= (int)$producto->id_producto ?>" class="fw-bold text-dark">iniciar sesión</a>
                            o
                            <a href="<?= $ruta ?>auth/register" class="fw-bold text-dark">registrarte</a>.
                        </div>
                    <?php endif; ?>
                    <button type="button"
                            id="agregar"
                            data-producto="<?= $producto->id_producto ?>"
                            data-talle=""
                            data-color=""
                            <?= $stockProd <= 0 ? 'disabled' : '' ?>
                            class="btn btn-negro btn-lg w-100 py-3 shadow-sm mb-2">
                        <?= $stockProd <= 0 ? 'Sin Stock Disponible' : 'Agregar al Carrito' ?>
                    </button>

                </div>

            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <h3>El producto solicitado no existe o no está disponible.</h3>
                <a href="<?= $ruta ?>productos/catalogo" class="btn btn-dark mt-3">Volver al Catálogo</a>
            </div>
        <?php endif; ?>
    </div>

    <!-- Modal Bootstrap: Cartel elegante de Producto Agregado -->
    <div class="modal fade" id="modalProductoAgregado" tabindex="-1" aria-labelledby="modalProductoAgregadoLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close shadow-none" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body text-center px-4 pb-4 pt-1">
                    <div class="mb-3 text-success">
                        <svg xmlns="http://www.w3.org/2000/svg" width="60" height="60" fill="currentColor" class="bi bi-check-circle-fill" viewBox="0 0 16 16">
                            <path d="M16 8A8 8 0 1 1 0 8a8 8 0 0 1 16 0zm-3.97-3.03a.75.75 0 0 0-1.08.022L7.477 9.417 5.384 7.323a.75.75 0 0 0-1.06 1.06L6.97 11.03a.75.75 0 0 0 1.079-.02l3.992-4.99a.75.75 0 0 0-.01-1.05z"/>
                        </svg>
                    </div>
                    
                    <h4 class="modal-title fw-bold text-uppercase mb-2" id="modalProductoAgregadoLabel" style="letter-spacing: 1px;">
                        ¡Prenda agregada al carrito!
                    </h4>
                    
                    <p class="text-muted mb-3">
                        Agregaste <strong><?= htmlspecialchars($producto->nombre_prenda ?? 'el producto') ?></strong> exitosamente.
                    </p>

                    <!-- Resumen de elección -->
                    <div class="bg-light p-3 rounded-3 mb-4 d-flex justify-content-around text-center border">
                        <div>
                            <span class="text-muted small d-block">Talle</span>
                            <span class="fw-bold fs-6 text-dark" id="modalTalleElegido">-</span>
                        </div>
                        <div class="border-start ps-3">
                            <span class="text-muted small d-block">Color</span>
                            <span class="fw-bold fs-6 text-dark" id="modalColorElegido">-</span>
                        </div>
                        <div class="border-start ps-3">
                            <span class="text-muted small d-block">Cantidad</span>
                            <span class="fw-bold fs-6 text-dark" id="modalCantidadElegida">1</span>
                        </div>
                        <div class="border-start ps-3">
                            <span class="text-muted small d-block">Precio</span>
                            <span class="fw-bold fs-6 text-dark">$<?= number_format($producto->precio ?? 0, 2, ',', '.') ?></span>
                        </div>
                    </div>

                    <!-- Botones de Acción -->
                    <div class="d-grid gap-2">
                        <a href="<?= $ruta ?>carrito" class="btn btn-dark py-2 fw-semibold">
                            Ver Carrito (Editar o Finalizar Compra)
                        </a>
                        <button type="button" class="btn btn-outline-dark py-2" data-bs-dismiss="modal">
                            Seguir eligiendo prendas
                        </button>
                        <div class="text-center mt-1">
                            <a href="<?= $ruta ?>productos/catalogo" class="text-decoration-underline text-muted small">
                                Volver al catálogo completo
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const botonesTalle = document.querySelectorAll('.btn-talle');
            const botonesColor = document.querySelectorAll('.btn-color');
            const inputTalle = document.getElementById('talleSeleccionado');
            const inputColor = document.getElementById('colorSeleccionado');
            const btnAgregar = document.getElementById('agregar');
            const avisoTalle = document.getElementById('avisoTalle');
            const avisoColor = document.getElementById('avisoColor');

            botonesTalle.forEach(function (boton) {
                boton.addEventListener('click', function () {
                    botonesTalle.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    const talleElegido = this.getAttribute('data-talle');
                    if (inputTalle) inputTalle.value = talleElegido;
                    if (btnAgregar) btnAgregar.setAttribute('data-talle', talleElegido);
                    if (avisoTalle) avisoTalle.classList.add('d-none');
                    const avisoGeneral = document.getElementById('avisoGeneral');
                    if (avisoGeneral && inputColor && inputColor.value) {
                        avisoGeneral.classList.add('d-none');
                    }
                });
            });

            botonesColor.forEach(function (boton) {
                boton.addEventListener('click', function () {
                    botonesColor.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    const colorElegido = this.getAttribute('data-color');
                    if (inputColor) inputColor.value = colorElegido;
                    if (btnAgregar) btnAgregar.setAttribute('data-color', colorElegido);
                    if (avisoColor) avisoColor.classList.add('d-none');
                    const avisoGeneral = document.getElementById('avisoGeneral');
                    if (avisoGeneral && inputTalle && inputTalle.value) {
                        avisoGeneral.classList.add('d-none');
                    }
                });
            });

            if (btnAgregar) {
                const estaLogueado = <?= !empty($estaLogueado) ? 'true' : 'false' ?>;
                btnAgregar.addEventListener('click', function (e) {
                    if (!estaLogueado) {
                        e.preventDefault();
                        e.stopImmediatePropagation();
                        window.location.href = '<?= $ruta ?>auth/login?compra=1&volver=productos/detalle/<?= (int)$producto->id_producto ?>';
                        return false;
                    }
                    const talleActual = inputTalle ? inputTalle.value : '';
                    const colorActual = inputColor ? inputColor.value : '';
                    const avisoGeneral = document.getElementById('avisoGeneral');

                    if (!talleActual || !colorActual) {
                        e.preventDefault();
                        e.stopImmediatePropagation();
                        if (!talleActual && avisoTalle) avisoTalle.classList.remove('d-none');
                        if (!colorActual && avisoColor) avisoColor.classList.remove('d-none');
                        if (avisoGeneral) avisoGeneral.classList.remove('d-none');
                        return false;
                    }
                }, true);
            }

            const inputCantidad = document.getElementById('cantidadSeleccionada');
            const btnRestarDetalle = document.getElementById('btnRestarDetalle');
            const btnSumarDetalle = document.getElementById('btnSumarDetalle');
            if (btnRestarDetalle && inputCantidad) {
                btnRestarDetalle.addEventListener('click', function () {
                    const val = parseInt(inputCantidad.value, 10) || 1;
                    if (val > 1) inputCantidad.value = val - 1;
                });
            }
            if (btnSumarDetalle && inputCantidad) {
                btnSumarDetalle.addEventListener('click', function () {
                    const val = parseInt(inputCantidad.value, 10) || 1;
                    inputCantidad.value = val + 1;
                });
            }
        });
    </script>
</body>
</html>