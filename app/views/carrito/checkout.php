 <!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $datos['titulo'] ?? 'Finalizar Compra' ?> - Nova Void Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <?= $head ?? '' ?>
</head>
<body class="bg-light">

    <?= $topbar ?? '' ?>

    <div class="container my-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 p-4 bg-white">
                    <h2 class="mb-4 fw-bold text-uppercase" style="letter-spacing: 1px;">Finalizar Pedido</h2>

                        <?php if (!empty($error)): ?>
                        <div class="alert alert-danger" role="alert">
                            <?= htmlspecialchars($error) ?>
                        </div>
                        <?php endif; ?>
                        
                   <form action="" method="POST" id="formCheckout">
                        <div class="mb-3">
                            <label class="form-label fw-semibold d-block">Modalidad de Entrega</label>
                            <div class="btn-group w-100" role="group" aria-label="Modalidad de entrega">
                                <input type="radio" class="btn-check" name="modalidad_entrega" id="modalidadRetiro" value="retiro" checked>
                                <label class="btn btn-outline-dark" for="modalidadRetiro">Retiro en el local (Necochea 2024)</label>

                                <input type="radio" class="btn-check" name="modalidad_entrega" id="modalidadEnvio" value="envio">
                                <label class="btn btn-outline-dark" for="modalidadEnvio">Envío a domicilio</label>
                            </div>
                        </div>

                        <div class="mb-3 d-none" id="grupoDireccionEnvio">
                            <label for="direccion" class="form-label fw-semibold">Dirección de Envío</label>
                            <input type="text" class="form-control" id="direccion" name="direccion" value="<?= htmlspecialchars($datos['direccion_usuario'] ?? '') ?>" placeholder="Calle, Número, Ciudad">
                        </div>

                        <div class="alert alert-light border small mb-3" id="avisoRetiroLocal">
                            Retirás tu compra sin costo en nuestro local de <strong>Necochea 2024</strong>. Podrás editar o cancelar el pedido desde <strong>Mi Perfil</strong> mientras figure como <strong>Pendiente</strong>.
                        </div>

                        <div class="mb-3">
                            <label for="medio_pago_id" class="form-label fw-semibold">Forma de Pago</label>
                            <select name="medio_pago_id" id="medio_pago_id" class="form-select" required>
                                <option value="">Selecciona un medio de pago</option>
                                <?php if (!empty($datos['medios_pago'])): ?>
                                    <?php foreach ($datos['medios_pago'] as $mp): ?>
                                        <option value="<?= (int)$mp->id ?>"><?= htmlspecialchars($mp->nombre) ?></option>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <option value="1">Efectivo (Contra entrega / En local)</option>
                                    <option value="2">Transferencia Bancaria</option>
                                <?php endif; ?>
                            </select>
                        </div>

                        <div class="d-grid gap-2 mt-4">
                            <button type="submit" class="btn btn-dark py-2 fw-bold">Confirmar y Guardar Pedido</button>
                            <a href="<?= $ruta ?? '' ?>carrito/index" class="btn btn-outline-secondary py-2">Volver al Carrito</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const radioRetiro = document.getElementById('modalidadRetiro');
            const radioEnvio = document.getElementById('modalidadEnvio');
            const grupoDir = document.getElementById('grupoDireccionEnvio');
            const inputDir = document.getElementById('direccion');
            const avisoRetiro = document.getElementById('avisoRetiroLocal');

            function actualizarModalidad() {
                if (radioEnvio.checked) {
                    grupoDir.classList.remove('d-none');
                    avisoRetiro.classList.add('d-none');
                    inputDir.required = true;
                } else {
                    grupoDir.classList.add('d-none');
                    avisoRetiro.classList.remove('d-none');
                    inputDir.required = false;
                }
            }

            radioRetiro?.addEventListener('change', actualizarModalidad);
            radioEnvio?.addEventListener('change', actualizarModalidad);
            actualizarModalidad();
        })();
    </script>
</body>
</html>