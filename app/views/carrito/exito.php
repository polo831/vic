<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $datos['titulo'] ?? 'Pedido Exitoso' ?> - Nova Void Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <?= $head ?? '' ?>
</head>
<body class="bg-light">

    <?= $topbar ?? '' ?>

    <div class="container my-5 text-center">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0 p-5 bg-white">
                    <div class="card-body">
                        <div class="mb-4 text-success display-4 fw-bold">✓</div>
                        <h2 class="fw-bold mb-2">¡Compra realizada con éxito!</h2>
                        <?php if (!empty($datos['idPedido'])): ?>
                            <p class="fw-semibold text-dark mb-3">Pedido #<?= (int)$datos['idPedido'] ?></p>
                        <?php endif; ?>
                        <p class="text-muted mb-3">
                            Tu pedido quedó registrado en estado <strong>Pendiente</strong>. Pronto nos pondremos en contacto contigo para coordinar la entrega o el retiro en el local (Necochea 2024) y los detalles de pago.
                        </p>
                        <div class="alert alert-light border small text-start mb-4">
                            Si necesitás modificar o cancelar tu compra, podés hacerlo directamente desde <a href="<?= $ruta ?? '' ?>perfil" class="fw-semibold text-dark">Mi Perfil</a> mientras el pedido siga <strong>Pendiente</strong>. Una vez en preparación, escribinos a <strong>voidnova04@gmail.com</strong> o por Instagram <strong>@novavoid</strong>.
                        </div>
                        <div class="d-grid gap-2">
                            <a href="<?= $ruta ?? '' ?>perfil" class="btn btn-dark py-2 fw-bold text-uppercase" style="letter-spacing: 0.5px;">Ver Mis Pedidos</a>
                            <a href="<?= $ruta ?? '' ?>productos/catalogo" class="btn btn-outline-secondary py-2 fw-semibold">Volver al Catálogo</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>