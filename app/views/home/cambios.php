<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($titulo ?? 'Cambios & Devoluciones - Nova Void') ?></title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <?= $head ?? '' ?>
    <style>
        body {
            background-color: #fcfcfb;
            color: #212529;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
            margin: 0;
        }

        .policy-header {
            background: linear-gradient(135deg, #514e3d 0%, #353328 100%);
            color: #ffffff;
            padding: 60px 20px;
            text-align: center;
            border-bottom: 3px solid #d8c3ad;
        }

        .policy-header h1 {
            font-size: 2.3rem;
            font-weight: 800;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .policy-header p {
            max-width: 650px;
            margin: 0 auto;
            color: rgba(255, 255, 255, 0.85);
            font-size: 1rem;
            line-height: 1.6;
        }

        .feature-card {
            background: #ffffff;
            border: 1px solid #ede8e3;
            border-radius: 12px;
            padding: 28px 22px;
            text-align: center;
            transition: all 0.25s ease;
            box-shadow: 0 3px 10px rgba(0,0,0,0.03);
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 22px rgba(81, 78, 61, 0.12);
            border-color: #514e3d;
        }

        .feature-icon-wrapper {
            width: 58px;
            height: 58px;
            background-color: #f4efe9;
            color: #514e3d;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 16px;
        }

        .step-number {
            width: 38px;
            height: 38px;
            background-color: #514e3d;
            color: #ffffff;
            font-weight: 700;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            margin-right: 15px;
            flex-shrink: 0;
        }

        .step-item {
            display: flex;
            align-items: flex-start;
            background: #ffffff;
            border: 1px solid #e9e5df;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 15px;
            transition: border-color 0.2s ease;
        }

        .step-item:hover {
            border-color: #514e3d;
        }

        .section-title {
            font-size: 1.45rem;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #514e3d;
            margin-bottom: 25px;
            position: relative;
            padding-bottom: 10px;
        }

        .section-title::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 45px;
            height: 3px;
            background-color: #514e3d;
            border-radius: 2px;
        }

        .section-title.text-center::after {
            left: 50%;
            transform: translateX(-50%);
        }

        .accordion-button:not(.collapsed) {
            background-color: #f7f5f2;
            color: #514e3d;
            font-weight: 700;
            box-shadow: none;
        }

        .accordion-button:focus {
            box-shadow: none;
            border-color: rgba(81, 78, 61, 0.25);
        }

        .btn-whatsapp-support {
            background-color: #25D366;
            color: #ffffff;
            font-weight: 700;
            border: none;
            border-radius: 30px;
            padding: 12px 28px;
            text-transform: uppercase;
            letter-spacing: 1px;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            transition: all 0.25s ease;
        }

        .btn-whatsapp-support:hover {
            background-color: #1ebc59;
            color: #ffffff;
            transform: scale(1.03);
            box-shadow: 0 6px 18px rgba(37, 211, 102, 0.35);
        }

        .condition-badge {
            background-color: #e9ecef;
            color: #495057;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
            margin: 4px;
        }
    </style>
</head>
<body>

    <!-- Header y Menú de la Tienda -->
    <?= $topbar ?? '' ?>

    <!-- Banner de Encabezado -->
    <section class="policy-header">
        <div class="container">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb justify-content-center mb-0 small" style="opacity: 0.85;">
                    <li class="breadcrumb-item"><a href="<?= $ruta ?? '' ?>home" class="text-white text-decoration-none">Inicio</a></li>
                    <li class="breadcrumb-item active text-white" aria-current="page">Cambios & Devoluciones</li>
                </ol>
            </nav>
            <h1>Cambios & Devoluciones</h1>
            <p>Queremos que disfrutes al máximo de tus prendas <strong>NOVA VOID</strong>. Si necesitas cambiar el talle, el color o el modelo, te ofrecemos un proceso ágil, simple y transparente.</p>
        </div>
    </section>

    <!-- Contenido Principal -->
    <main class="container py-5">

        <!-- Enlace rápido para volver al catálogo -->
        <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
            <a href="<?= $ruta ?? '' ?>productos/catalogo" class="btn btn-outline-dark btn-sm d-inline-flex align-items-center gap-2">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16">
                    <path fill-rule="evenodd" d="M15 8a.5.5 0 0 0-.5-.5H2.707l3.147-3.146a.5.5 0 1 0-.708-.708l-4 4a.5.5 0 0 0 0 .708l4 4a.5.5 0 0 0 .708-.708L2.707 8.5H14.5A.5.5 0 0 0 15 8z"/>
                </svg>
                Volver al Catálogo
            </a>
            <span class="text-muted small">Atención al cliente: Lunes a Sábados de 9:00 a 19:00 hs</span>
        </div>

        <!-- Paso a Paso para Cambiar tu Prenda -->
        <div class="row g-5 align-items-center mb-5">
            <div class="col-lg-6">
                <h3 class="section-title">¿Cómo realizo un cambio?</h3>
                <p class="text-muted mb-4">Seguí estos 4 simples pasos para tramitar tu cambio de forma rápida y sin complicaciones:</p>

                <div class="step-item">
                    <div class="step-number">1</div>
                    <div>
                        <h6 class="fw-bold mb-1">Tené a mano tus datos de compra</h6>
                        <p class="text-muted small mb-0">Necesitarás tu <strong>Número de Pedido (#ID)</strong> y el correo electrónico con el que realizaste el pedido en nuestra tienda.</p>
                    </div>
                </div>

                <div class="step-item">
                    <div class="step-number">2</div>
                    <div>
                        <h6 class="fw-bold mb-1">Escribinos por WhatsApp o Email</h6>
                        <p class="text-muted small mb-0">Envíanos un mensaje indicando qué prenda querés cambiar, el motivo y una foto donde se aprecie la etiqueta original.</p>
                    </div>
                </div>

                <div class="step-item">
                    <div class="step-number">3</div>
                    <div>
                        <h6 class="fw-bold mb-1">Confirmamos el nuevo producto y stock</h6>
                        <p class="text-muted small mb-0">Verificamos la disponibilidad del nuevo talle o modelo solicitado y lo reservamos inmediatamente a tu nombre.</p>
                    </div>
                </div>

                <div class="step-item">
                    <div class="step-number">4</div>
                    <div>
                        <h6 class="fw-bold mb-1">Despacho y Entrega</h6>
                        <p class="text-muted small mb-0">En Rosario coordinamos la entrega en mano o mensajería. Para el resto del país, te enviamos la etiqueta de despacho para la sucursal de correo.</p>
                    </div>
                </div>
            </div>

            <!-- Columna de Requisitos Indispensables -->
            <div class="col-lg-6">
                <div class="p-4 p-md-5 rounded-4 shadow-sm border bg-white">
                    <h4 class="fw-bold text-uppercase mb-3" style="letter-spacing: 1.5px; color: #514e3d;">Condiciones indispensables</h4>
                    <p class="text-muted small mb-4">Para garantizar la calidad de nuestras prendas y el respeto hacia todos nuestros clientes, toda prenda solicitada a cambio debe cumplir con los siguientes requisitos:</p>

                    <ul class="list-unstyled mb-4">
                        <li class="d-flex align-items-center gap-3 mb-3">
                            <span class="text-success fs-5">✓</span>
                            <span>Prenda <strong>totalmente limpia</strong>, sin perfumes, olores ni manchas.</span>
                        </li>
                        <li class="d-flex align-items-center gap-3 mb-3">
                            <span class="text-success fs-5">✓</span>
                            <span><strong>Etiquetas originales</strong> de la marca colocadas en su lugar.</span>
                        </li>
                        <li class="d-flex align-items-center gap-3 mb-3">
                            <span class="text-success fs-5">✓</span>
                            <span><strong>Sin signos de uso</strong> ni lavados previos.</span>
                        </li>
                        <li class="d-flex align-items-center gap-3 mb-3">
                            <span class="text-success fs-5">✓</span>
                            <span>En su <strong>bolsa o packaging</strong> protector original.</span>
                        </li>
                    </ul>

                    <div class="alert alert-light border small text-muted mb-0">
                        <strong>Nota:</strong> No se aceptarán prendas que presenten desgaste por uso, roturas accidentales, olores a tabaco o que hayan sido modificadas en costura.
                    </div>
                </div>
            </div>
        </div>

        <!-- Tipos de Cambios y Devoluciones (Cards Informativas) -->
        <div class="mb-5">
            <h3 class="section-title text-center">Políticas Detalladas</h3>
            <div class="row g-4 mt-2">
                <!-- Cambio por talle o modelo -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4 bg-white">
                        <h5 class="fw-bold mb-3" style="color: #514e3d;">Cambio de Talle o Color</h5>
                        <p class="text-muted small mb-3">Si compraste un talle o color y precisas modificarlo, el cambio se realiza por el mismo artículo sin ningún costo extra sobre el producto (sujeto a disponibilidad de stock).</p>
                        <p class="text-muted small mb-0">En caso de no haber stock del mismo producto, podés elegir cualquier otra prenda de la tienda abonando la diferencia o recibiendo un cupón de crédito.</p>
                    </div>
                </div>

                <!-- Cambio por otra prenda -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4 bg-white">
                        <h5 class="fw-bold mb-3" style="color: #514e3d;">Cambio por Otro Modelo</h5>
                        <p class="text-muted small mb-3">Podés optar por cambiar tu prenda por cualquier otro modelo del catálogo. Si la prenda nueva tiene mayor valor, abonas la diferencia mediante cualquiera de nuestros medios de pago.</p>
                        <p class="text-muted small mb-0">Si el producto tiene menor valor, te generamos un cupón de crédito a favor sin vencimiento para tu próxima compra.</p>
                    </div>
                </div>

                <!-- Falla de fábrica o devolución -->
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-4 bg-white">
                        <h5 class="fw-bold mb-3" style="color: #514e3d;">Fallas o Devoluciones</h5>
                        <p class="text-muted small mb-3">Revisamos minuciosamente cada prenda antes de despachar. Si aun así recibiste un producto con falla o equivocado, <strong>Nova Void asume el 100% de los costos de envío</strong>.</p>
                        <p class="text-muted small mb-0">Conforme a la Ley de Defensa del Consumidor, tenés hasta 10 días corridos para solicitar el reintegro total del dinero si no estás satisfecho con la compra.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Preguntas Frecuentes Acordeón -->
        <div class="mb-5" id="preguntas">
            <h3 class="section-title text-center">Preguntas Frecuentes sobre Cambios</h3>
            <div class="accordion shadow-sm rounded-3 overflow-hidden mt-4" id="accordionFaqCambios">
                
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                            ¿Quién abona el costo de envío en los cambios?
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show" aria-labelledby="headingOne" data-bs-parent="#accordionFaqCambios">
                        <div class="accordion-body text-muted small">
                            <ul>
                                <li><strong>En Rosario y alrededores:</strong> La coordinación es gratuita en punto de entrega, o abonando la tarifa mínima de cadetería propia.</li>
                                <li><strong>Envíos al resto del país:</strong> En cambios por gusto o talle, el costo del envío de retorno y reenvío corre a cargo del cliente.</li>
                                <li><strong>Por falla de confección o error de despacho:</strong> Todos los envíos son 100% bonificados por Nova Void.</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                            ¿Puedo cambiar una prenda comprada con descuento o promoción?
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo" data-bs-parent="#accordionFaqCambios">
                        <div class="accordion-body text-muted small">
                            Sí, se tomará como valor a favor el importe exacto abonado por la prenda al momento de la compra (reflejado en el detalle de tu pedido).
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                            ¿Cuánto tiempo demora en completarse el cambio?
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse" aria-labelledby="headingThree" data-bs-parent="#accordionFaqCambios">
                        <div class="accordion-body text-muted small">
                            En Rosario se coordina en 24 a 48 hs hábiles. Para envíos nacionales, una vez que recibimos el paquete en nuestro taller y validamos el estado de la prenda, el nuevo despacho se realiza en un plazo de 24 a 72 hs hábiles.
                        </div>
                    </div>
                </div>

                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingFour">
                        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseFour" aria-expanded="false" aria-controls="collapseFour">
                            ¿Cómo debo preparar el paquete para enviarlo?
                        </button>
                    </h2>
                    <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour" data-bs-parent="#accordionFaqCambios">
                        <div class="accordion-body text-muted small">
                            Colocá la prenda doblada dentro de su bolsa original y luego dentro de un sobre o caja bien sellada con cinta adhesiva. Pegá en el exterior la etiqueta de envío que te facilitaremos para que el correo la reciba sin inconvenientes.
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </main>

    <!-- Footer de Contacto -->
    <footer class="py-4 text-center border-top bg-light">
        <div class="container text-muted small">
            <p class="mb-1 fw-bold text-uppercase" style="letter-spacing: 2px;">NOVA VOID — IT'S ALL IN DETAILS</p>
            <p class="mb-0">Rosario, Santa Fe, Argentina. Todos los derechos reservados &copy; <?= date('Y') ?></p>
        </div>
    </footer>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
