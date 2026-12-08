<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($datos['titulo'] ?? 'Mi Perfil') ?> - Nova Void Store</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <?= $head ?? '' ?>
</head>
<body class="bg-light">

    <!-- Topbar dinámico del SiteController -->
    <?= $topbar ?? '' ?>

    <div class="container my-5">
        <!-- Título principal -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <div>
                <h2 class="fw-bold text-uppercase mb-1" style="letter-spacing: 1px;">Mi Perfil</h2>
                <p class="text-muted mb-0 small">Administrá tu información personal y consultá el estado de tus compras.</p>
            </div>
            <a href="<?= $ruta ?? '' ?>productos/catalogo" class="btn btn-outline-dark btn-sm">
                ← Volver al catálogo
            </a>
        </div>

        <!-- Alertas de éxito o error -->
        <?php if (!empty($datos['exito'])): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($datos['exito']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($datos['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= htmlspecialchars($datos['error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <div class="row g-4">
            
            <!-- Columna Izquierda: Mis Datos Personales -->
            <div class="col-lg-5">
                <div class="card shadow-sm border-0 p-4 h-100">
                    <div class="card-body p-0">
                        <div class="d-flex align-items-center gap-2 mb-3 pb-2 border-bottom">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-person-lines-fill" viewBox="0 0 16 16">
                                <path d="M6 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm-5 6s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1H1zM11 3.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5zm.5 2.5a.5.5 0 0 0 0 1h4a.5.5 0 0 0 0-1h-4zm2 3a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1h-2zm0 3a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1h-2z"/>
                            </svg>
                            <h4 class="fw-bold mb-0 text-uppercase" style="font-size: 1.15rem;">Mis Datos</h4>
                        </div>

                        <!-- Formulario de actualización -->
                        <?php
                            $nombreCompleto = is_object($datos['usuario'] ?? null) ? ($datos['usuario']->nombre ?? '') : ($datos['usuario']['nombre'] ?? '');
                            $partes = explode(' ', trim($nombreCompleto), 2);
                            $valNombre = $partes[0] ?? '';
                            $valApellido = $partes[1] ?? '';
                            $abrirPassword = !empty($datos['error']) && (stripos($datos['error'], 'contraseña') !== false || stripos($datos['error'], 'clave') !== false);
                        ?>
                        <form action="<?= $ruta ?? '' ?>perfil/actualizar" method="POST">
                            <!-- Nombre y Apellido por separado -->
                            <div class="row">
                                <div class="col-sm-6 mb-3">
                                    <label for="nombre" class="form-label fw-bold">Nombre</label>
                                    <input type="text" class="form-control" id="nombre" name="nombre" value="<?= htmlspecialchars($valNombre) ?>" required placeholder="Tu nombre">
                                </div>
                                <div class="col-sm-6 mb-3">
                                    <label for="apellido" class="form-label fw-bold">Apellido</label>
                                    <input type="text" class="form-control" id="apellido" name="apellido" value="<?= htmlspecialchars($valApellido) ?>" required placeholder="Tu apellido">
                                </div>
                            </div>

                            <!-- Correo (Solo lectura por seguridad) -->
                            <div class="mb-3">
                                <label for="email" class="form-label fw-bold">Correo Electrónico</label>
                                <input type="email" class="form-control bg-light" id="email" value="<?= htmlspecialchars(is_object($datos['usuario'] ?? null) ? ($datos['usuario']->email ?? '') : ($datos['usuario']['email'] ?? '')) ?>" disabled>
                                <div class="form-text small">El correo electrónico no se puede modificar.</div>
                            </div>

                            <!-- Dirección -->
                            <div class="mb-3">
                                <label for="direccion" class="form-label fw-bold">Dirección de Entrega</label>
                                <input type="text" class="form-control" id="direccion" name="direccion" value="<?= htmlspecialchars(is_object($datos['usuario'] ?? null) ? ($datos['usuario']->direccion ?? '') : ($datos['usuario']['direccion'] ?? '')) ?>" required placeholder="Calle, número, piso/depto">
                            </div>

                            <!-- Teléfono -->
                            <div class="mb-3">
                                <label for="telefono" class="form-label fw-bold">Teléfono / Celular</label>
                                <input type="text" class="form-control" id="telefono" name="telefono" value="<?= htmlspecialchars(is_object($datos['usuario'] ?? null) ? ($datos['usuario']->telefono ?? '') : ($datos['usuario']['telefono'] ?? '')) ?>" required placeholder="Ej: 3413059261">
                            </div>

                            <!-- Módulo Estético: Cambiar Contraseña -->
                            <div class="border rounded-3 p-3 bg-light mt-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center gap-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="currentColor" class="bi bi-shield-lock text-dark" viewBox="0 0 16 16">
                                            <path d="M5.072.56C6.157.265 7.31 0 8 0s1.843.265 2.928.56c1.11.3 2.229.655 2.887.87a1.54 1.54 0 0 1 1.044 1.262c.596 4.477-.787 7.795-2.465 9.99a11.775 11.775 0 0 1-2.517 2.453 7.159 7.159 0 0 1-1.048.625c-.28.132-.581.24-.829.24s-.548-.108-.829-.24a7.158 7.158 0 0 1-1.048-.625 11.777 11.777 0 0 1-2.517-2.453C1.928 10.487.545 7.169 1.141 2.692A1.54 1.54 0 0 1 2.185 1.43 62.456 62.456 0 0 1 5.072.56zM8 1.056c-.664 0-1.748.24-2.824.53-1.05.283-2.126.634-2.73.844-.227.078-.344.205-.38.358-.5 3.768.647 6.643 2.138 8.598a10.875 10.875 0 0 0 2.308 2.253c.277.201.558.375.823.518.265-.143.546-.317.823-.518a10.875 10.875 0 0 0 2.308-2.253c1.491-1.955 2.638-4.83 2.138-8.598-.036-.153-.153-.28-.38-.358-.604-.21-1.68-.561-2.73-.844-1.076-.29-2.16-.53-2.824-.53z"/>
                                            <path d="M8 8a1.5 1.5 0 1 0 0-3 1.5 1.5 0 0 0 0 3zm2.5 3a.5.5 0 0 0-.5-.5h-4a.5.5 0 0 0-.5.5v1a.5.5 0 0 0 .5.5h4a.5.5 0 0 0 .5-.5v-1z"/>
                                        </svg>
                                        <div>
                                            <span class="fw-bold small d-block">Seguridad de la Cuenta</span>
                                            <span class="text-muted" style="font-size: 11.5px;">Modificar tu contraseña</span>
                                        </div>
                                    </div>
                                    <button class="btn btn-sm btn-outline-dark" type="button" data-bs-toggle="collapse" data-bs-target="#collapsePassword" aria-expanded="<?= $abrirPassword ? 'true' : 'false' ?>" aria-controls="collapsePassword">
                                        Cambiar Clave
                                    </button>
                                </div>

                                <div class="collapse <?= $abrirPassword ? 'show' : '' ?> mt-3 pt-3 border-top" id="collapsePassword">
                                    <!-- Contraseña Actual -->
                                    <div class="mb-3">
                                        <label for="password_actual" class="form-label fw-bold small">Contraseña Actual</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control password-input" id="password_actual" name="password_actual" placeholder="Tu clave actual">
                                            <button class="btn btn-outline-secondary toggle-password" type="button">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/></svg>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Nueva Contraseña -->
                                    <div class="mb-3">
                                        <label for="password_nueva" class="form-label fw-bold small">Nueva Contraseña</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control password-input" id="password_nueva" name="password_nueva" placeholder="Mínimo 8 caracteres">
                                            <button class="btn btn-outline-secondary toggle-password" type="button">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/></svg>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Confirmar Nueva Contraseña -->
                                    <div class="mb-2">
                                        <label for="password_confirmar" class="form-label fw-bold small">Confirmar Nueva Contraseña</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control password-input" id="password_confirmar" name="password_confirmar" placeholder="Repetí tu nueva clave">
                                            <button class="btn btn-outline-secondary toggle-password" type="button">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15" fill="currentColor" class="bi bi-eye" viewBox="0 0 16 16"><path d="M16 8s-3-5.5-8-5.5S0 8 0 8s3 5.5 8 5.5S16 8 16 8zM1.173 8a13.133 13.133 0 0 1 1.66-2.043C4.12 4.668 5.88 3.5 8 3.5c2.12 0 3.879 1.168 5.168 2.457A13.133 13.133 0 0 1 14.828 8c-.058.087-.122.183-.195.288-.335.48-.83 1.12-1.465 1.755C11.879 11.332 10.119 12.5 8 12.5c-2.12 0-3.879-1.168-5.168-2.457A13.134 13.134 0 0 1 1.172 8z"/><path d="M8 5.5a2.5 2.5 0 1 0 0 5 2.5 2.5 0 0 0 0-5zM4.5 8a3.5 3.5 0 1 1 7 0 3.5 3.5 0 0 1-7 0z"/></svg>
                                            </button>
                                        </div>
                                        <div class="form-text small" style="font-size: 11px;">Mínimo 8 caracteres (1 mayúscula, 1 número y 1 símbolo).</div>
                                    </div>
                                </div>
                            </div>

                            <!-- Botones de acción -->
                            <div class="d-grid mt-4">
                                <button type="submit" class="btn btn-dark py-2 fw-semibold">Guardar Cambios</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Columna Derecha: Historial de Compras -->
            <div class="col-lg-7">
                <div class="card shadow-sm border-0 p-4 h-100">
                    <div class="card-body p-0">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom">
                            <div class="d-flex align-items-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="currentColor" class="bi bi-bag-check" viewBox="0 0 16 16">
                                    <path fill-rule="evenodd" d="M10.854 8.146a.5.5 0 0 1 0 .708l-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 0 1 .708-.708L7.5 10.793l2.646-2.647a.5.5 0 0 1 .708 0z"/>
                                    <path d="M8 1a2.5 2.5 0 0 0-2.5 2.5V4h5v-.5A2.5 2.5 0 0 0 8 1zm3.5 3v-.5a3.5 3.5 0 1 0-7 0V4H1v10a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V4h-3.5zM2 5h12v9a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V5z"/>
                                </svg>
                                <h4 class="fw-bold mb-0 text-uppercase" style="font-size: 1.15rem;">Historial de Compras</h4>
                            </div>
                            <span class="badge bg-secondary rounded-pill"><?= !empty($datos['pedidos']) ? count($datos['pedidos']) : 0 ?> pedido(s)</span>
                        </div>

                        <?php if (empty($datos['pedidos'])): ?>
                            <div class="text-center py-5">
                                <div class="text-muted mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="50" height="50" fill="currentColor" class="bi bi-cart-x text-secondary" viewBox="0 0 16 16">
                                        <path d="M7.354 5.646a.5.5 0 1 0-.708.708L7.793 7.5 6.646 8.646a.5.5 0 1 0 .708.708L8.5 8.207l1.146 1.147a.5.5 0 0 0 .708-.708L9.207 7.5l1.147-1.146a.5.5 0 0 0-.708-.708L8.5 6.793 7.354 5.646z"/>
                                        <path d="M.5 1a.5.5 0 0 0 0 1h1.11l.401 1.607 1.498 7.985A.5.5 0 0 0 4 12h1a2 2 0 1 0 0 4 2 2 0 0 0 0-4h7a2 2 0 1 0 0 4 2 2 0 0 0 0-4h1a.5.5 0 0 0 .491-.408l1.5-8A.5.5 0 0 0 14.5 3H2.89l-.405-1.621A.5.5 0 0 0 2 1H.5zm3.915 10L3.102 4h10.796l-1.313 7h-8.17zM6 14a1 1 0 1 1-2 0 1 1 0 0 1 2 0zm7 0a1 1 0 1 1-2 0 1 1 0 0 1 2 0z"/>
                                    </svg>
                                </div>
                                <h5 class="fw-semibold text-dark">Aún no has realizado ninguna compra</h5>
                                <p class="text-muted small mb-4">Cuando realices un pedido, vas a poder seguir aquí su detalle y estado de entrega.</p>
                                <a href="<?= $ruta ?? '' ?>productos/catalogo" class="btn btn-dark btn-sm px-4">Explorar Catálogo</a>
                            </div>
                        <?php else: ?>
                            <div class="accordion" id="accordionPedidos">
                                <?php foreach ($datos['pedidos'] as $index => $ped): ?>
                                    <?php 
                                        $estado = strtolower($ped->estado ?? '');
                                        $badgeClass = 'bg-warning text-dark';
                                        if ($estado === 'entregado') $badgeClass = 'bg-success text-white';
                                        elseif ($estado === 'enviado') $badgeClass = 'bg-primary text-white';
                                        elseif ($estado === 'en preparación' || $estado === 'en preparacion') $badgeClass = 'bg-info text-dark';
                                        elseif ($estado === 'cancelado') $badgeClass = 'bg-danger text-white';
                                        
                                        $fechaFormateada = !empty($ped->fecha) ? date('d/m/Y H:i', strtotime($ped->fecha)) : 'Fecha no disp.';
                                    ?>
                                    <div class="accordion-item border mb-3 rounded overflow-hidden shadow-sm">
                                        <h2 class="accordion-header" id="heading<?= $ped->id ?>">
                                            <button class="accordion-button <?= $index === 0 ? '' : 'collapsed' ?> py-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?= $ped->id ?>" aria-expanded="<?= $index === 0 ? 'true' : 'false' ?>" aria-controls="collapse<?= $ped->id ?>">
                                                <div class="d-flex justify-content-between align-items-center w-100 me-3 flex-wrap gap-2">
                                                    <div>
                                                        <span class="fw-bold text-dark">Pedido #<?= $ped->id ?></span>
                                                        <span class="text-muted small ms-2 d-none d-sm-inline"><?= $fechaFormateada ?></span>
                                                    </div>
                                                    <div class="d-flex align-items-center gap-2">
                                                        <span class="badge <?= $badgeClass ?> px-2 py-1"><?= htmlspecialchars($ped->estado ?? 'Pendiente') ?></span>
                                                        <span class="fw-bold text-dark">$<?= number_format($ped->total ?? 0, 2, ',', '.') ?></span>
                                                    </div>
                                                </div>
                                            </button>
                                        </h2>
                                        <div id="collapse<?= $ped->id ?>" class="accordion-collapse collapse <?= $index === 0 ? 'show' : '' ?>" aria-labelledby="heading<?= $ped->id ?>" data-bs-parent="#accordionPedidos">
                                            <div class="accordion-body bg-light pt-3">
                                                
                                                <!-- Datos del Envío y Pago -->
                                                <div class="row g-2 mb-3 p-2 bg-white rounded border small">
                                                    <div class="col-sm-6">
                                                        <span class="text-muted d-block">Medio de pago:</span>
                                                        <span class="fw-semibold text-dark"><?= htmlspecialchars($ped->medio_pago_nombre ?? 'No especificado') ?></span>
                                                    </div>
                                                    <div class="col-sm-6">
                                                        <span class="text-muted d-block">Dirección de entrega:</span>
                                                        <span class="fw-semibold text-dark"><?= htmlspecialchars($ped->direccion ?? 'Retiro en local / Sin dirección') ?></span>
                                                    </div>
                                                </div>

                                                <?php if ($estado === 'pendiente'): ?>
                                                    <?php
                                                        $detallesJson = [];
                                                        if (!empty($ped->detalles)) {
                                                            foreach ($ped->detalles as $d) {
                                                                $detallesJson[] = [
                                                                    'producto_id' => (int)$d->producto_id,
                                                                    'nombre'      => $d->producto_nombre ?? 'Prenda',
                                                                    'talle'       => $d->talle ?? '',
                                                                    'color'       => $d->color ?? '',
                                                                    'cantidad'    => (int)$d->cantidad,
                                                                    'precio'      => (float)($d->producto_precio ?? 0)
                                                                ];
                                                            }
                                                        }
                                                        $esTransferencia = (stripos($ped->medio_pago_nombre ?? '', 'transferencia') !== false) || ((int)($ped->id_pago ?? 0) === 2);
                                                    ?>
                                                    <div class="d-flex justify-content-between align-items-center mb-3 p-2 bg-white rounded border small flex-wrap gap-2">
                                                        <span class="text-muted">Pedido pendiente: podés editarlo o cancelarlo antes de su preparación.</span>
                                                        <div class="d-flex gap-2">
                                                            <button type="button"
                                                                    class="btn btn-sm btn-primary fw-semibold btn-editar-pedido-cliente"
                                                                    data-pedido-id="<?= (int)$ped->id ?>"
                                                                    data-direccion="<?= htmlspecialchars($ped->direccion ?? '') ?>"
                                                                    data-pago="<?= (int)($ped->id_pago ?? 1) ?>"
                                                                    data-detalles="<?= htmlspecialchars(json_encode($detallesJson), ENT_QUOTES, 'UTF-8') ?>">
                                                                Editar Pedido
                                                            </button>
                                                            <button type="button"
                                                                    class="btn btn-sm btn-outline-danger fw-semibold btn-cancelar-pedido-cliente"
                                                                    data-pedido-id="<?= (int)$ped->id ?>"
                                                                    data-pago-nombre="<?= htmlspecialchars($ped->medio_pago_nombre ?? 'No especificado') ?>"
                                                                    data-es-transferencia="<?= $esTransferencia ? '1' : '0' ?>">
                                                                Cancelar Pedido
                                                            </button>
                                                        </div>
                                                    </div>
                                                <?php elseif ($estado === 'en preparación' || $estado === 'en preparacion' || $estado === 'enviado'): ?>
                                                    <div class="d-flex justify-content-between align-items-center mb-3 p-2 bg-white rounded border small flex-wrap gap-2">
                                                        <div>
                                                            <span class="fw-semibold text-dark d-block">Pedido <?= htmlspecialchars($ped->estado) ?></span>
                                                            <span class="text-muted">Como tu compra ya está en curso, si necesitás cancelarla o modificarla comunicate con el local indicando el <strong>#<?= (int)$ped->id ?></strong> (Necochea 2024 o @novavoid).</span>
                                                        </div>
                                                        <a href="mailto:voidnova04@gmail.com?subject=<?= rawurlencode('Consulta / Cancelación Pedido #' . $ped->id) ?>"
                                                           class="btn btn-sm btn-outline-dark fw-semibold">
                                                            Contactar por Email
                                                        </a>
                                                    </div>
                                                <?php elseif ($estado === 'entregado'): ?>
                                                    <div class="d-flex justify-content-between align-items-center mb-3 p-2 bg-white rounded border border-success border-opacity-25 small flex-wrap gap-2">
                                                        <span class="text-success fw-semibold">✓ Tu compra fue entregada</span>
                                                        <a href="<?= $ruta ?>perfil/descargarFactura?id=<?= (int)$ped->id ?>" target="_blank" class="btn btn-sm btn-outline-success fw-semibold">
                                                            📄 Descargar Factura (PDF)
                                                        </a>
                                                    </div>
                                                <?php elseif ($estado === 'cancelado'): ?>
                                                    <div class="d-flex justify-content-between align-items-center mb-3 p-2 bg-white rounded border border-danger border-opacity-25 small flex-wrap gap-2">
                                                        <span class="text-danger fw-semibold">✕ Pedido cancelado — El stock fue liberado.</span>
                                                        <a href="mailto:voidnova04@gmail.com?subject=<?= rawurlencode('Consulta Pedido Cancelado #' . $ped->id) ?>"
                                                           class="btn btn-sm btn-outline-secondary fw-semibold">
                                                            Consultar a la tienda
                                                        </a>
                                                    </div>
                                                <?php endif; ?>

                                                <!-- Tabla de prendas del pedido -->
                                                <h6 class="fw-bold small text-uppercase text-secondary mb-2">Prendas en este pedido:</h6>
                                                <div class="table-responsive">
                                                    <table class="table table-sm table-bordered bg-white align-middle text-center mb-0">
                                                        <thead class="table-dark small">
                                                            <tr>
                                                                <th class="text-start">Prenda</th>
                                                                <th>Talle</th>
                                                                <th>Color</th>
                                                                <th>Cant.</th>
                                                                <th>Subtotal</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <?php if (!empty($ped->detalles)): ?>
                                                                <?php foreach ($ped->detalles as $det): ?>
                                                                    <tr>
                                                                        <td class="text-start fw-semibold small"><?= htmlspecialchars($det->producto_nombre ?? 'Prenda') ?></td>
                                                                        <td>
                                                                            <?php if (!empty($det->talle)): ?>
                                                                                <span class="badge bg-dark px-2 py-1"><?= htmlspecialchars($det->talle) ?></span>
                                                                            <?php else: ?>
                                                                                <span class="text-muted small">-</span>
                                                                            <?php endif; ?>
                                                                        </td>
                                                                        <td>
                                                                            <?php if (!empty($det->color)): ?>
                                                                                <span class="badge bg-secondary px-2 py-1"><?= htmlspecialchars($det->color) ?></span>
                                                                            <?php else: ?>
                                                                                <span class="text-muted small">-</span>
                                                                            <?php endif; ?>
                                                                        </td>
                                                                        <td class="small"><?= (int)$det->cantidad ?></td>
                                                                        <td class="fw-bold small">$<?= number_format($det->subtotal, 2, ',', '.') ?></td>
                                                                    </tr>
                                                                <?php endforeach; ?>
                                                            <?php else: ?>
                                                                <tr><td colspan="5" class="text-muted small py-2">Sin detalles registrados para este pedido.</td></tr>
                                                            <?php endif; ?>
                                                        </tbody>
                                                    </table>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal Editar Pedido del Cliente -->
    <div class="modal fade" id="modalEditarPedidoCliente" tabindex="-1" aria-labelledby="modalEditarPedidoClienteLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form action="<?= $ruta ?? '' ?>perfil/editarPedido" method="POST" id="formEditarPedidoCliente">
                    <div class="modal-header bg-dark text-white">
                        <h5 class="modal-title fw-bold" id="modalEditarPedidoClienteLabel">Editar Pedido #<span id="clienteEditPedidoNum"></span></h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div id="avisoEditarPedidoCliente" class="alert alert-warning py-2 small d-none"></div>
                        <input type="hidden" name="pedido_id" id="clienteEditPedidoId" value="">

                        <div class="row g-3 mb-4">
                            <div class="col-md-7">
                                <label for="clienteEditDireccion" class="form-label fw-bold small">Dirección de Entrega *</label>
                                <input type="text" class="form-control" id="clienteEditDireccion" name="direccion" required>
                            </div>
                            <div class="col-md-5">
                                <label for="clienteEditPago" class="form-label fw-bold small">Medio de Pago *</label>
                                <select class="form-select" id="clienteEditPago" name="id_pago" required>
                                    <?php foreach (($datos['medios_pago'] ?? []) as $mp): ?>
                                        <option value="<?= (int)$mp->id ?>"><?= htmlspecialchars($mp->nombre) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>

                        <h6 class="fw-bold text-uppercase small text-secondary mb-2">Prendas del Pedido</h6>
                        <div class="table-responsive">
                            <table class="table table-bordered align-middle text-center mb-0">
                                <thead class="table-dark small">
                                    <tr>
                                        <th class="text-start">Prenda</th>
                                        <th>Talle *</th>
                                        <th>Color *</th>
                                        <th style="width: 100px;">Cantidad *</th>
                                        <th style="width: 80px;">Quitar</th>
                                    </tr>
                                </thead>
                                <tbody id="clienteEditItemsBody"></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
                        <button type="submit" class="btn btn-dark fw-semibold">Guardar Cambios del Pedido</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Cancelar Pedido del Cliente -->
    <div class="modal fade" id="modalCancelarPedidoCliente" tabindex="-1" aria-labelledby="modalCancelarPedidoClienteLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow">
                <form action="<?= $ruta ?? '' ?>perfil/cancelarPedido" method="POST" id="formCancelarPedidoCliente">
                    <div class="modal-header bg-danger text-white">
                        <h5 class="modal-title fw-bold" id="modalCancelarPedidoClienteLabel">Cancelar Pedido #<span id="clienteCancelPedidoNum"></span></h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                    </div>
                    <div class="modal-body p-4">
                        <input type="hidden" name="pedido_id" id="clienteCancelPedidoId" value="">
                        <p class="mb-2">¿Estás seguro de que querés cancelar este pedido? Las prendas volverán al stock automáticamente.</p>
                        <div id="clienteCancelAvisoPago" class="alert alert-light border small mb-3"></div>
                        <div class="mb-0">
                            <label for="clienteCancelMotivo" class="form-label fw-bold small">Motivo de cancelación (opcional)</label>
                            <textarea class="form-control" id="clienteCancelMotivo" name="motivo" rows="2" maxlength="300" placeholder="Ej: Me equivoqué de talle, prefiero cambiar el pedido, etc."></textarea>
                            <div class="form-text small">Si lo completás, se incluirá en el aviso por correo enviado a la tienda.</div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Volver</button>
                        <button type="submit" class="btn btn-danger fw-semibold">Confirmar Cancelación</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('.toggle-password').forEach(button => {
            button.addEventListener('click', function () {
                const inputGroup = this.closest('.input-group');
                const passwordInput = inputGroup.querySelector('.password-input');
                if (passwordInput) {
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                }
            });
        });

        function crearSelectOpciones(opciones, valorActual, nombreCampo, placeholder) {
            const select = document.createElement('select');
            select.name = nombreCampo;
            select.className = 'form-select form-select-sm';
            select.required = true;

            const optVacio = document.createElement('option');
            optVacio.value = '';
            optVacio.textContent = placeholder;
            select.appendChild(optVacio);

            const lista = [...opciones];
            if (valorActual && !lista.includes(valorActual)) {
                lista.push(valorActual);
            }
            lista.forEach(val => {
                const opt = document.createElement('option');
                opt.value = val;
                opt.textContent = val;
                if (val === valorActual) opt.selected = true;
                select.appendChild(opt);
            });
            return select;
        }

        document.querySelectorAll('.btn-editar-pedido-cliente').forEach(btn => {
            btn.addEventListener('click', function () {
                const pedidoId = this.getAttribute('data-pedido-id');
                const direccion = this.getAttribute('data-direccion') || '';
                const pagoId = this.getAttribute('data-pago') || '1';
                const detalles = JSON.parse(this.getAttribute('data-detalles') || '[]');

                document.getElementById('clienteEditPedidoNum').textContent = pedidoId;
                document.getElementById('clienteEditPedidoId').value = pedidoId;
                document.getElementById('clienteEditDireccion').value = direccion;
                document.getElementById('clienteEditPago').value = pagoId;
                document.getElementById('avisoEditarPedidoCliente').classList.add('d-none');

                const tbody = document.getElementById('clienteEditItemsBody');
                tbody.innerHTML = '';

                detalles.forEach(item => {
                    const tr = document.createElement('tr');

                    const tdNombre = document.createElement('td');
                    tdNombre.className = 'text-start fw-semibold small';
                    tdNombre.textContent = item.nombre || 'Prenda';
                    const hiddenProd = document.createElement('input');
                    hiddenProd.type = 'hidden';
                    hiddenProd.name = 'producto_id[]';
                    hiddenProd.value = item.producto_id;
                    tdNombre.appendChild(hiddenProd);

                    const tdTalle = document.createElement('td');
                    tdTalle.appendChild(crearSelectOpciones(['S', 'M', 'L', 'XL'], item.talle || '', 'talle[]', 'Talle...'));

                    const tdColor = document.createElement('td');
                    tdColor.appendChild(crearSelectOpciones(['Negro', 'Blanco', 'Marrón', 'Gris'], item.color || '', 'color[]', 'Color...'));

                    const tdCant = document.createElement('td');
                    const inputCant = document.createElement('input');
                    inputCant.type = 'number';
                    inputCant.name = 'cantidad[]';
                    inputCant.className = 'form-control form-control-sm text-center';
                    inputCant.min = '1';
                    inputCant.required = true;
                    inputCant.value = item.cantidad || 1;
                    tdCant.appendChild(inputCant);

                    const tdQuitar = document.createElement('td');
                    const btnQuitar = document.createElement('button');
                    btnQuitar.type = 'button';
                    btnQuitar.className = 'btn btn-sm btn-outline-danger';
                    btnQuitar.textContent = '✕';
                    btnQuitar.addEventListener('click', function () {
                        const aviso = document.getElementById('avisoEditarPedidoCliente');
                        if (tbody.querySelectorAll('tr').length <= 1) {
                            aviso.textContent = 'El pedido debe tener al menos una prenda. Si querés anularlo, usá el botón "Cancelar Pedido".';
                            aviso.classList.remove('d-none');
                            return;
                        }
                        aviso.classList.add('d-none');
                        tr.remove();
                    });
                    tdQuitar.appendChild(btnQuitar);

                    tr.appendChild(tdNombre);
                    tr.appendChild(tdTalle);
                    tr.appendChild(tdColor);
                    tr.appendChild(tdCant);
                    tr.appendChild(tdQuitar);
                    tbody.appendChild(tr);
                });

                const modalEl = document.getElementById('modalEditarPedidoCliente');
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            });
        });

        document.getElementById('formEditarPedidoCliente')?.addEventListener('submit', function (e) {
            const aviso = document.getElementById('avisoEditarPedidoCliente');
            const filas = document.querySelectorAll('#clienteEditItemsBody tr');
            if (filas.length === 0) {
                e.preventDefault();
                aviso.textContent = 'El pedido debe contener al menos una prenda.';
                aviso.classList.remove('d-none');
                return;
            }
            for (const fila of filas) {
                const talle = fila.querySelector('select[name="talle[]"]')?.value || '';
                const color = fila.querySelector('select[name="color[]"]')?.value || '';
                const cant = parseInt(fila.querySelector('input[name="cantidad[]"]')?.value || '0', 10);
                if (!talle || !color || cant <= 0) {
                    e.preventDefault();
                    aviso.textContent = 'Por favor, completá talle, color y una cantidad válida en todas las prendas.';
                    aviso.classList.remove('d-none');
                    return;
                }
            }
        });

        document.querySelectorAll('.btn-cancelar-pedido-cliente').forEach(btn => {
            btn.addEventListener('click', function () {
                const pedidoId = this.getAttribute('data-pedido-id');
                const pagoNombre = this.getAttribute('data-pago-nombre') || 'No especificado';
                const esTransferencia = this.getAttribute('data-es-transferencia') === '1';

                document.getElementById('clienteCancelPedidoNum').textContent = pedidoId;
                document.getElementById('clienteCancelPedidoId').value = pedidoId;
                document.getElementById('clienteCancelMotivo').value = '';

                const avisoPago = document.getElementById('clienteCancelAvisoPago');
                avisoPago.innerHTML = '';
                const strong = document.createElement('strong');
                strong.textContent = 'Medio de pago (' + pagoNombre + '): ';
                avisoPago.appendChild(strong);

                if (esTransferencia) {
                    avisoPago.className = 'alert alert-warning small mb-3';
                    avisoPago.appendChild(document.createTextNode('Si ya realizaste la transferencia, enviaremos un aviso a la tienda y podés responder el correo de cancelación (o escribir a voidnova04@gmail.com) para coordinar el reintegro.'));
                } else {
                    avisoPago.className = 'alert alert-light border small mb-3';
                    avisoPago.appendChild(document.createTextNode('No se registran cargos pendientes; se notificará por correo la anulación de la reserva.'));
                }

                const modalEl = document.getElementById('modalCancelarPedidoCliente');
                bootstrap.Modal.getOrCreateInstance(modalEl).show();
            });
        });
    </script>
</body>
</html>