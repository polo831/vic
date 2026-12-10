<?php

namespace app\services;

use \FPDF;
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception as MailerException;
use app\models\PedidoModel;

/**
 * FacturaPDF: Clase interna que extiende FPDF para construir el diseño visual de la factura
 */
class FacturaPDFBuilder extends FPDF
{
    private function encode($text)
    {
        return mb_convert_encoding((string)$text, 'ISO-8859-1', 'UTF-8');
    }

    public function Header()
    {
        // Barra decorativa superior con el color distintivo de Nova Void
        $this->SetFillColor(33, 37, 41); // #212529
        $this->Rect(0, 0, 210, 6, 'F');
    }

    public function Footer()
    {
        $this->SetY(-24);
        $this->SetDrawColor(220, 224, 230);
        $this->Line(15, $this->GetY(), 195, $this->GetY());
        $this->Ln(3);

        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(120, 125, 135);
        $this->Cell(0, 4, $this->encode('Nova Void Store - Comprobante oficial de compra y constancia de entrega.'), 0, 1, 'C');
        $this->Cell(0, 4, $this->encode('Para consultas, cambios o soporte escribinos a voidnova04@gmail.com indicando tu número de pedido.'), 0, 1, 'C');
        $this->Cell(0, 4, $this->encode('Página ' . $this->PageNo() . ' de {nb}'), 0, 1, 'C');
    }

    public function buildFactura($pedido, array $detalles)
    {
        $this->AliasNbPages();
        $this->AddPage();
        $this->SetMargins(15, 15, 15);

        // --- ENCABEZADO PRINCIPAL ---
        $this->SetY(12);

        // Columna Izquierda: Identidad de Marca
        $this->SetFont('Arial', 'B', 22);
        $this->SetTextColor(33, 37, 41);
        $this->Cell(105, 9, $this->encode('NOVA VOID'), 0, 1, 'L');

        $this->SetFont('Arial', '', 9);
        $this->SetTextColor(108, 117, 125);
        $this->Cell(105, 5, $this->encode('Ropa Urbana & Tendencias Exclusivas'), 0, 1, 'L');
        $this->Cell(105, 5, $this->encode('Tienda Online Oficial | Email: voidnova04@gmail.com'), 0, 0, 'L');

        // Columna Derecha: Recuadro Oficial de Facturación
        $this->SetY(12);
        $this->SetX(125);
        $this->SetFillColor(248, 249, 250);
        $this->SetDrawColor(222, 226, 230);
        $this->Rect(125, 12, 70, 30, 'DF');

        $this->SetX(125);
        $this->SetFont('Arial', 'B', 12);
        $this->SetTextColor(33, 37, 41);
        $this->Cell(70, 6, $this->encode('FACTURA DE COMPRA'), 0, 1, 'C');

        $numPedido = str_pad((string)($pedido->id ?? 1), 6, '0', STR_PAD_LEFT);
        $this->SetX(125);
        $this->SetFont('Arial', 'B', 10);
        $this->SetTextColor(13, 110, 253);
        $this->Cell(70, 5, $this->encode('N°: FAC-' . $numPedido), 0, 1, 'C');

        $fecha = !empty($pedido->fecha) ? date('d/m/Y H:i', strtotime($pedido->fecha)) : date('d/m/Y H:i');
        $this->SetX(125);
        $this->SetFont('Arial', '', 8.5);
        $this->SetTextColor(108, 117, 125);
        $this->Cell(70, 5, $this->encode('Fecha: ' . $fecha), 0, 1, 'C');

        $estadoRaw = trim((string)($pedido->estado ?? 'Entregado'));
        $esEntregado = (strcasecmp($estadoRaw, 'Entregado') === 0);
        $esCancelado = (strcasecmp($estadoRaw, 'Cancelado') === 0);

        $this->SetX(125);
        $this->SetFont('Arial', 'B', 8.5);
        if ($esEntregado) {
            $this->SetTextColor(25, 135, 84); // Verde de entregado
        } elseif ($esCancelado) {
            $this->SetTextColor(220, 53, 69); // Rojo de cancelado
        } else {
            $this->SetTextColor(13, 110, 253); // Azul para otros estados
        }
        $this->Cell(70, 6, $this->encode('ESTADO: ' . mb_strtoupper($estadoRaw, 'UTF-8')), 0, 1, 'C');

        $this->Ln(8);

        // --- RECUADRO DE DATOS DEL CLIENTE Y ENVÍO ---
        $yCliente = $this->GetY();
        $this->SetFillColor(248, 249, 250);
        $this->SetDrawColor(222, 226, 230);
        $this->RoundedRect(15, $yCliente, 180, 30, 2, 'DF');

        $this->SetY($yCliente + 2.5);
        $this->SetX(18);
        $this->SetFont('Arial', 'B', 9);
        $this->SetTextColor(33, 37, 41);
        $this->Cell(85, 5, $this->encode('DATOS DEL CLIENTE'), 0, 0, 'L');
        $this->Cell(85, 5, $this->encode('DATOS DE ENTREGA Y PAGO'), 0, 1, 'L');

        $this->SetFont('Arial', '', 8.5);
        $this->SetTextColor(55, 65, 81);

        $clienteNombre = $pedido->cliente_nombre ?? 'Cliente';
        $clienteEmail  = $pedido->cliente_email ?? 'N/D';
        $clienteTel    = !empty($pedido->cliente_telefono) ? $pedido->cliente_telefono : (!empty($pedido->telefono) ? $pedido->telefono : 'N/D');
        $clienteDir    = $pedido->cliente_direccion ?? ($pedido->direccion ?? 'Retiro en sucursal / Sin dirección');
        $medioPago     = $pedido->medio_pago_nombre ?? 'No especificado';

        // Fila 1
        $this->SetX(18);
        $this->Cell(85, 4.5, $this->encode('Nombre: ' . $clienteNombre), 0, 0, 'L');
        $this->Cell(85, 4.5, $this->encode('Medio de Pago: ' . $medioPago), 0, 1, 'L');

        // Fila 2
        $this->SetX(18);
        $this->Cell(85, 4.5, $this->encode('Email: ' . $clienteEmail), 0, 0, 'L');
        $this->Cell(85, 4.5, $this->encode('Dirección de Envío: ' . $clienteDir), 0, 1, 'L');

        // Fila 3
        $estadoEnvioTexto = $esEntregado
            ? 'Entregado en Domicilio'
            : ($esCancelado ? 'Cancelado (Stock restaurado)' : $estadoRaw);
        $this->SetX(18);
        $this->Cell(85, 4.5, $this->encode('Teléfono: ' . $clienteTel), 0, 0, 'L');
        $this->Cell(85, 4.5, $this->encode('Estado del Envío: ' . $estadoEnvioTexto), 0, 1, 'L');

        $this->SetY($yCliente + 34);

        // --- TABLA DE PRODUCTOS COMPRADOS ---
        $this->SetFillColor(33, 37, 41); // Encabezado oscuro profesional
        $this->SetTextColor(255, 255, 255);
        $this->SetDrawColor(33, 37, 41);
        $this->SetFont('Arial', 'B', 8.5);

        // Dimensiones exactas sumando 180mm (ancho útil)
        $this->Cell(15, 7, $this->encode('CANT.'), 1, 0, 'C', true);
        $this->Cell(85, 7, $this->encode('DESCRIPCIÓN DEL PRODUCTO'), 1, 0, 'L', true);
        $this->Cell(20, 7, $this->encode('TALLE'), 1, 0, 'C', true);
        $this->Cell(20, 7, $this->encode('COLOR'), 1, 0, 'C', true);
        $this->Cell(20, 7, $this->encode('PRECIO UNIT.'), 1, 0, 'R', true);
        $this->Cell(20, 7, $this->encode('SUBTOTAL'), 1, 1, 'R', true);

        $this->SetFont('Arial', '', 8.5);
        $this->SetTextColor(33, 37, 41);
        $this->SetDrawColor(222, 226, 230);

        $fill = false;
        $totalSuma = 0;

        foreach ($detalles as $item) {
            $cant     = (int)($item->cantidad ?? 1);
            $nombre   = $item->producto_nombre ?? ($item->nombre_prenda ?? 'Prenda');
            $talle    = !empty($item->talle) ? $item->talle : '-';
            $color    = !empty($item->color) ? $item->color : '-';
            $precio   = (float)($item->producto_precio ?? ($item->precio ?? 0));
            $subtotal = (float)($item->subtotal ?? ($precio * $cant));
            $totalSuma += $subtotal;

            $this->SetFillColor($fill ? 250 : 255, $fill ? 250 : 255, $fill ? 252 : 255);

            $this->Cell(15, 7, $cant, 'LRB', 0, 'C', true);
            $this->Cell(85, 7, $this->encode(' ' . $nombre), 'LRB', 0, 'L', true);
            $this->Cell(20, 7, $this->encode($talle), 'LRB', 0, 'C', true);
            $this->Cell(20, 7, $this->encode($color), 'LRB', 0, 'C', true);
            $this->Cell(20, 7, '$' . number_format($precio, 2, ',', '.'), 'LRB', 0, 'R', true);
            $this->Cell(20, 7, '$' . number_format($subtotal, 2, ',', '.'), 'LRB', 1, 'R', true);

            $fill = !$fill;
        }

        if (empty($detalles)) {
            $this->Cell(180, 8, $this->encode('No se registraron prendas en el detalle.'), 1, 1, 'C');
        }

        $this->Ln(4);

        // --- RESUMEN DE TOTALES ---
        $totalFinal = !empty($pedido->total) ? (float)$pedido->total : $totalSuma;

        $this->SetX(115);
        $this->SetFont('Arial', '', 9);
        $this->SetTextColor(70, 75, 85);
        $this->Cell(45, 6, $this->encode('Subtotal Artículos:'), 0, 0, 'R');
        $this->Cell(35, 6, '$' . number_format($totalFinal, 2, ',', '.'), 0, 1, 'R');

        $this->SetX(115);
        $this->Cell(45, 6, $this->encode('Costo de Envío:'), 0, 0, 'R');
        $this->SetTextColor(25, 135, 84);
        $this->Cell(35, 6, $this->encode('BONIFICADO / GRATIS'), 0, 1, 'R');

        // Recuadro Destacado con el TOTAL COMPRADO
        $this->SetX(115);
        $this->SetFillColor(33, 37, 41);
        $this->SetTextColor(255, 255, 255);
        $this->SetFont('Arial', 'B', 11);
        $this->Cell(45, 9, $this->encode('TOTAL COMPRADO: '), 0, 0, 'R', true);
        $this->Cell(35, 9, '$' . number_format($totalFinal, 2, ',', '.') . ' ', 0, 1, 'R', true);

        // --- SELLO Y CERTIFICACIÓN DE ESTADO ---
        $this->Ln(6);
        $this->SetFont('Arial', 'B', 9);
        if ($esEntregado) {
            $this->SetFillColor(230, 246, 237);
            $this->SetDrawColor(186, 230, 203);
            $this->SetTextColor(15, 81, 50);
            $textoSello = ' ✓ PEDIDO ENTREGADO CON ÉXITO Y ABONADO EN SU TOTALIDAD';
        } elseif ($esCancelado) {
            $this->SetFillColor(248, 215, 218);
            $this->SetDrawColor(245, 194, 199);
            $this->SetTextColor(132, 32, 41);
            $textoSello = ' ✕ PEDIDO CANCELADO — COMPROBANTE SIN VALIDEZ DE ENTREGA';
        } else {
            $this->SetFillColor(248, 249, 250);
            $this->SetDrawColor(222, 226, 230);
            $this->SetTextColor(55, 65, 81);
            $textoSello = ' ESTADO ACTUAL DEL PEDIDO: ' . mb_strtoupper($estadoRaw, 'UTF-8');
        }
        $this->Cell(180, 8, $this->encode($textoSello), 1, 1, 'C', true);
    }

    public function RoundedRect($x, $y, $w, $h, $r, $style = '')
    {
        $k = $this->k;
        $hp = $this->h;
        if ($style == 'F')
            $op = 'f';
        elseif ($style == 'FD' || $style == 'DF')
            $op = 'B';
        else
            $op = 'S';
        $myArc = 4 / 3 * (sqrt(2) - 1);
        $this->_out(sprintf('%.2F %.2F m', ($x + $r) * $k, ($hp - $y) * $k));
        $xc = $x + $w - $r;
        $yc = $y + $r;
        $this->_out(sprintf('%.2F %.2F l', $xc * $k, ($hp - $y) * $k));

        $this->_Arc($xc + $r * $myArc, $yc - $r, $xc + $r, $yc - $r * $myArc, $xc + $r, $yc);
        $xc = $x + $w - $r;
        $yc = $y + $h - $r;
        $this->_out(sprintf('%.2F %.2F l', ($x + $w) * $k, ($hp - $yc) * $k));
        $this->_Arc($xc + $r, $yc + $r * $myArc, $xc + $r * $myArc, $yc + $r, $xc, $yc + $r);
        $xc = $x + $r;
        $yc = $y + $h - $r;
        $this->_out(sprintf('%.2F %.2F l', $xc * $k, ($hp - ($y + $h)) * $k));
        $this->_Arc($xc - $r * $myArc, $yc + $r, $xc - $r, $yc + $r * $myArc, $xc - $r, $yc);
        $xc = $x + $r;
        $yc = $y + $r;
        $this->_out(sprintf('%.2F %.2F l', ($x) * $k, ($hp - $yc) * $k));
        $this->_Arc($xc - $r, $yc - $r * $myArc, $xc - $r * $myArc, $yc - $r, $xc, $yc - $r);
        $this->_out($op);
    }

    private function _Arc($x1, $y1, $x2, $y2, $x3, $y3)
    {
        $h = $this->h;
        $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c ', 
            $x1 * $this->k, ($h - $y1) * $this->k, 
            $x2 * $this->k, ($h - $y2) * $this->k, 
            $x3 * $this->k, ($h - $y3) * $this->k));
    }
}

/**
 * FacturaService: Servicio principal para generación de facturas PDF y envío de correos
 */
class FacturaService
{
    /**
     * Genera el contenido binario del archivo PDF de la factura
     */
    public static function generarPDF($pedido, array $detalles = []): string
    {
        $pdf = new FacturaPDFBuilder();
        $pdf->buildFactura($pedido, $detalles);
        return $pdf->Output('S');
    }

    /**
     * Crea y configura una instancia de PHPMailer con los parámetros SMTP del entorno.
     */
    private static function crearMailer(): PHPMailer
    {
        $mail = new PHPMailer(true);

        $mail->isSMTP();
        $mail->Host       = $_ENV['MAIL_HOST'] ?? 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = $_ENV['MAIL_USER'] ?? 'voidnova04@gmail.com';
        $mail->Password   = $_ENV['MAIL_PASS'] ?? 'kjrybizdawrdfjdc';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = (int)($_ENV['MAIL_PORT'] ?? 587);
        $mail->CharSet    = 'UTF-8';
        $mail->Timeout    = 10;
        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer'       => false,
                'verify_peer_name'  => false,
                'allow_self_signed' => true
            ]
        ];

        $fromEmail = $_ENV['MAIL_FROM_EMAIL'] ?? ($_ENV['MAIL_USER'] ?? 'voidnova04@gmail.com');
        $fromName  = $_ENV['MAIL_FROM_NAME'] ?? 'Nova Void Store';
        $mail->setFrom($fromEmail, $fromName);

        return $mail;
    }

    /**
     * Construye las filas HTML del detalle de prendas para los correos transaccionales.
     */
    private static function renderFilasProductosHtml(array $detalles): string
    {
        $filasProductos = '';
        foreach ($detalles as $det) {
            $nombreProd = htmlspecialchars($det->producto_nombre ?? ($det->nombre_prenda ?? 'Prenda'));
            $talleProd  = htmlspecialchars(!empty($det->talle) ? $det->talle : '-');
            $colorProd  = htmlspecialchars(!empty($det->color) ? $det->color : '-');
            $cantProd   = (int)($det->cantidad ?? 1);
            $subtProd   = number_format($det->subtotal ?? 0, 2, ',', '.');

            $filasProductos .= "
                <tr>
                    <td style='padding: 9px 12px; border-bottom: 1px solid #e5e7eb; font-size: 13.5px; color: #1f2937;'><strong>{$nombreProd}</strong></td>
                    <td style='padding: 9px 12px; border-bottom: 1px solid #e5e7eb; font-size: 13px; text-align: center; color: #4b5563;'>{$talleProd}</td>
                    <td style='padding: 9px 12px; border-bottom: 1px solid #e5e7eb; font-size: 13px; text-align: center; color: #4b5563;'>{$colorProd}</td>
                    <td style='padding: 9px 12px; border-bottom: 1px solid #e5e7eb; font-size: 13px; text-align: center; color: #4b5563;'>{$cantProd}</td>
                    <td style='padding: 9px 12px; border-bottom: 1px solid #e5e7eb; font-size: 13.5px; text-align: right; color: #111827; font-weight: bold;'>\${$subtProd}</td>
                </tr>
            ";
        }
        return $filasProductos;
    }

    /**
     * Envía por correo la factura en PDF cuando el pedido se marca en estado 'Entregado'
     *
     * @param int $idPedido
     * @return array ['status' => bool, 'mensaje' => string, 'email' => string, 'error' => string]
     */
    public static function enviarFacturaEntregado(int $idPedido): array
    {
        if ($idPedido <= 0) {
            return ['status' => false, 'error' => 'ID de pedido inválido.'];
        }

        $pedido = PedidoModel::obtenerPedidoConCliente($idPedido);
        if (!$pedido) {
            return ['status' => false, 'error' => "El pedido #{$idPedido} no existe."];
        }

        $email = trim($pedido->cliente_email ?? '');
        if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return [
                'status' => false, 
                'error'  => "El cliente no tiene un correo electrónico válido registrado ({$email})."
            ];
        }

        $detalles = PedidoModel::obtenerDetallesPorPedidoId($idPedido);
        if (!is_array($detalles)) {
            $detalles = [];
        }

        try {
            // 1. Generar la factura en PDF en memoria
            $pdfBinario = self::generarPDF($pedido, $detalles);

            // 2. Configurar el cliente de correo PHPMailer
            $mail = self::crearMailer();
            $mail->addAddress($email, $pedido->cliente_nombre ?? 'Cliente');

            // 3. Adjuntar la factura en PDF
            $nombreAdjunto = 'Factura_Pedido_' . $pedido->id . '.pdf';
            $mail->addStringAttachment($pdfBinario, $nombreAdjunto, 'base64', 'application/pdf');

            // 4. Asunto y cuerpo del correo en HTML
            $totalFormateado = number_format($pedido->total ?? 0, 2, ',', '.');
            $fechaFormateada = !empty($pedido->fecha) ? date('d/m/Y H:i', strtotime($pedido->fecha)) : date('d/m/Y');
            $clienteNombre   = htmlspecialchars($pedido->cliente_nombre ?? 'Cliente');
            $direccion       = htmlspecialchars($pedido->cliente_direccion ?? ($pedido->direccion ?? 'Retiro en sucursal'));
            $medioPago       = htmlspecialchars($pedido->medio_pago_nombre ?? 'Medio de pago registrado');
            $filasProductos  = self::renderFilasProductosHtml($detalles);

            $mail->isHTML(true);
            $mail->Subject = "¡Tu pedido #{$pedido->id} ha sido entregado! - Factura de compra adjunta - Nova Void Store";
            
            $mail->Body = "
                <div style='font-family: Arial, Helvetica, sans-serif; max-width: 620px; margin: 0 auto; background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 10px; overflow: hidden;'>
                    <!-- Header -->
                    <div style='background-color: #212529; padding: 25px 30px; text-align: center;'>
                        <h1 style='color: #ffffff; margin: 0; font-size: 26px; letter-spacing: 2px; font-weight: 800;'>NOVA VOID</h1>
                        <p style='color: #adb5bd; margin: 5px 0 0 0; font-size: 13px;'>TIENDA ONLINE OFICIAL</p>
                    </div>

                    <!-- Banner de Entrega -->
                    <div style='background-color: #d1e7dd; border-bottom: 1px solid #badbcc; padding: 14px 20px; text-align: center;'>
                        <span style='color: #0f5132; font-weight: bold; font-size: 15px;'>
                            ✓ ¡Tu pedido #{$pedido->id} ha sido entregado exitosamente!
                        </span>
                    </div>

                    <div style='padding: 30px;'>
                        <p style='font-size: 16px; color: #212529; margin-top: 0;'>Hola <strong>{$clienteNombre}</strong>,</p>
                        <p style='font-size: 14.5px; color: #4b5563; line-height: 1.6;'>
                            Te informamos que tu pedido ha sido marcado en estado <strong>Entregado</strong>. Esperamos que disfrutes cada una de tus prendas.
                        </p>

                        <!-- Tarjeta Informativa -->
                        <div style='background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 18px; margin: 20px 0;'>
                            <table style='width: 100%; border-collapse: collapse; font-size: 13.5px; color: #374151;'>
                                <tr>
                                    <td style='padding: 4px 0;'><strong>N° de Pedido:</strong> #{$pedido->id}</td>
                                    <td style='padding: 4px 0;'><strong>Fecha:</strong> {$fechaFormateada}</td>
                                </tr>
                                <tr>
                                    <td style='padding: 4px 0;'><strong>Dirección de entrega:</strong> {$direccion}</td>
                                    <td style='padding: 4px 0;'><strong>Medio de pago:</strong> {$medioPago}</td>
                                </tr>
                            </table>
                        </div>

                        <!-- Resumen de Productos -->
                        <h3 style='font-size: 15px; color: #212529; margin: 25px 0 10px 0; text-transform: uppercase; letter-spacing: 0.5px;'>
                            Resumen de tu compra:
                        </h3>
                        <table style='width: 100%; border-collapse: collapse; margin-bottom: 15px;'>
                            <thead>
                                <tr style='background-color: #f3f4f6;'>
                                    <th style='padding: 8px 12px; font-size: 12px; text-align: left; color: #4b5563; border-bottom: 2px solid #e5e7eb;'>PRODUCTO</th>
                                    <th style='padding: 8px 12px; font-size: 12px; text-align: center; color: #4b5563; border-bottom: 2px solid #e5e7eb;'>TALLE</th>
                                    <th style='padding: 8px 12px; font-size: 12px; text-align: center; color: #4b5563; border-bottom: 2px solid #e5e7eb;'>COLOR</th>
                                    <th style='padding: 8px 12px; font-size: 12px; text-align: center; color: #4b5563; border-bottom: 2px solid #e5e7eb;'>CANT.</th>
                                    <th style='padding: 8px 12px; font-size: 12px; text-align: right; color: #4b5563; border-bottom: 2px solid #e5e7eb;'>SUBTOTAL</th>
                                </tr>
                            </thead>
                            <tbody>
                                {$filasProductos}
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan='4' style='padding: 12px; text-align: right; font-size: 14px; font-weight: bold; color: #111827; border-top: 2px solid #e5e7eb;'>TOTAL COMPRADO:</td>
                                    <td style='padding: 12px; text-align: right; font-size: 17px; font-weight: bold; color: #198754; border-top: 2px solid #e5e7eb;'>\${$totalFormateado}</td>
                                </tr>
                            </tfoot>
                        </table>

                        <!-- Aviso de Factura PDF Adjunta -->
                        <div style='background-color: #f0f7ff; border: 1px solid #cce3ff; border-radius: 8px; padding: 16px; margin: 25px 0; text-align: left;'>
                            <div style='display: flex; align-items: center;'>
                                <span style='font-size: 22px; margin-right: 12px;'>📎</span>
                                <div>
                                    <strong style='color: #0b5ed7; font-size: 14px; display: block;'>Factura Oficial en Formato PDF Adjunta</strong>
                                    <p style='color: #3b5998; font-size: 13px; margin: 4px 0 0 0;'>
                                        Encontrarás adjunta a este correo la factura en PDF (<strong>{$nombreAdjunto}</strong>) con todos tus datos y el detalle completo de los importes facturados.
                                    </p>
                                </div>
                            </div>
                        </div>

                        <p style='font-size: 13.5px; color: #6b7280; line-height: 1.5; margin-bottom: 0;'>
                            Si tenés alguna consulta, reclamo o necesitás realizar un cambio, respondé directamente a este correo dentro de los 30 días con tu número de pedido.
                        </p>
                    </div>

                    <!-- Footer -->
                    <div style='background-color: #f8f9fa; border-top: 1px solid #e5e7eb; padding: 18px 25px; text-align: center;'>
                        <p style='color: #9ca3af; font-size: 12px; margin: 0;'>
                            Nova Void Store © " . date('Y') . " - Todos los derechos reservados.
                        </p>
                    </div>
                </div>
            ";

            $mail->AltBody = "Hola {$clienteNombre},\n\nTu pedido #{$pedido->id} ha sido entregado exitosamente.\nTotal comprado: \${$totalFormateado}.\n\nAdjunta a este correo encontrarás la factura oficial en formato PDF con todos tus datos y el desglose de lo adquirido.\n\nGracias por tu compra en Nova Void Store.";

            // 5. Enviar correo
            $mail->send();

            return [
                'status'  => true,
                'mensaje' => "Factura enviada con éxito a {$email}.",
                'email'   => $email
            ];

        } catch (MailerException $e) {
            error_log("Error de PHPMailer al enviar factura: " . $mail->ErrorInfo);
            return [
                'status' => false,
                'error'  => "Error de envío SMTP: " . $mail->ErrorInfo,
                'email'  => $email
            ];
        } catch (\Throwable $e) {
            error_log("Excepción general al generar o enviar factura: " . $e->getMessage());
            return [
                'status' => false,
                'error'  => $e->getMessage(),
                'email'  => $email
            ];
        }
    }

    /**
     * Envía aviso de cancelación por correo electrónico (al cliente y a la tienda).
     *
     * @param int    $idPedido
     * @param string $motivo
     * @param string $canceladoPor 'cliente' | 'admin'
     * @return array ['status' => bool, 'email_cliente' => bool, 'email_tienda' => bool, 'error' => string]
     */
    public static function enviarAvisoCancelacion(int $idPedido, string $motivo = '', string $canceladoPor = 'cliente'): array
    {
        if ($idPedido <= 0) {
            return ['status' => false, 'error' => 'ID de pedido inválido.'];
        }

        $pedido = PedidoModel::obtenerPedidoConCliente($idPedido);
        if (!$pedido) {
            return ['status' => false, 'error' => "El pedido #{$idPedido} no existe."];
        }

        $detalles = PedidoModel::obtenerDetallesPorPedidoId($idPedido);
        if (!is_array($detalles)) {
            $detalles = [];
        }

        $emailCliente    = trim($pedido->cliente_email ?? '');
        $emailTienda     = trim($_ENV['MAIL_FROM_EMAIL'] ?? ($_ENV['MAIL_USER'] ?? 'voidnova04@gmail.com'));
        $clienteNombre   = htmlspecialchars($pedido->cliente_nombre ?? 'Cliente');
        $clienteTel      = htmlspecialchars($pedido->cliente_telefono ?? 'No informado');
        $direccion       = htmlspecialchars($pedido->cliente_direccion ?? ($pedido->direccion ?? 'Retiro en sucursal'));
        $medioPago       = htmlspecialchars($pedido->medio_pago_nombre ?? 'No especificado');
        $totalFormateado = number_format($pedido->total ?? 0, 2, ',', '.');
        $fechaFormateada = !empty($pedido->fecha) ? date('d/m/Y H:i', strtotime($pedido->fecha)) : date('d/m/Y');
        $motivoLimpio    = trim($motivo);
        $motivoHtml      = $motivoLimpio !== ''
            ? "<p style='margin: 10px 0 0 0; font-size: 13.5px; color: #374151;'><strong>Motivo indicado:</strong> " . htmlspecialchars($motivoLimpio) . "</p>"
            : '';
        $filasProductos  = self::renderFilasProductosHtml($detalles);

        $esTransferencia = (stripos($pedido->medio_pago_nombre ?? '', 'transferencia') !== false)
            || ((int)($pedido->id_pago ?? 0) === 2);

        $notaPagoHtml = $esTransferencia
            ? "<div style='background-color: #fff3cd; border: 1px solid #ffecb5; border-radius: 8px; padding: 14px; margin: 18px 0; font-size: 13.5px; color: #664d03;'>
                   <strong>Sobre el pago por Transferencia Bancaria:</strong> Si ya realizaste la transferencia, respondé a este correo con el comprobante o tu alias/CBU para coordinar el reintegro.
               </div>"
            : "<div style='background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 14px; margin: 18px 0; font-size: 13.5px; color: #4b5563;'>
                   El pedido figuraba con pago en efectivo/contra entrega, por lo que no tenés cargos pendientes y el stock fue liberado automáticamente.
               </div>";

        $enviadoCliente = false;
        $enviadoTienda  = false;
        $ultimoError    = '';

        // 1. Aviso de confirmación al cliente
        if (!empty($emailCliente) && filter_var($emailCliente, FILTER_VALIDATE_EMAIL)) {
            try {
                $mailCliente = self::crearMailer();
                $mailCliente->addAddress($emailCliente, $pedido->cliente_nombre ?? 'Cliente');
                $mailCliente->isHTML(true);
                $mailCliente->Subject = "Pedido #{$pedido->id} cancelado - Nova Void Store";

                $textoIntro = ($canceladoPor === 'admin')
                    ? "Te informamos que tu pedido <strong>#{$pedido->id}</strong> ha sido cancelado por el local y el stock de las prendas fue restaurado."
                    : "Confirmamos que cancelaste tu pedido <strong>#{$pedido->id}</strong> desde tu perfil y el stock de las prendas fue liberado automáticamente.";

                $mailCliente->Body = "
                    <div style='font-family: Arial, Helvetica, sans-serif; max-width: 620px; margin: 0 auto; background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 10px; overflow: hidden;'>
                        <div style='background-color: #212529; padding: 22px 28px; text-align: center;'>
                            <h1 style='color: #ffffff; margin: 0; font-size: 24px; letter-spacing: 2px; font-weight: 800;'>NOVA VOID</h1>
                            <p style='color: #adb5bd; margin: 4px 0 0 0; font-size: 12px;'>AVISO DE CANCELACIÓN</p>
                        </div>
                        <div style='background-color: #f8d7da; border-bottom: 1px solid #f5c2c7; padding: 12px 20px; text-align: center;'>
                            <span style='color: #842029; font-weight: bold; font-size: 14.5px;'>Pedido #{$pedido->id} — Estado: Cancelado</span>
                        </div>
                        <div style='padding: 26px;'>
                            <p style='font-size: 15.5px; color: #212529; margin-top: 0;'>Hola <strong>{$clienteNombre}</strong>,</p>
                            <p style='font-size: 14px; color: #4b5563; line-height: 1.6;'>{$textoIntro}</p>
                            {$motivoHtml}
                            <div style='background-color: #f8f9fa; border: 1px solid #e9ecef; border-radius: 8px; padding: 15px; margin: 18px 0; font-size: 13.5px; color: #374151;'>
                                <p style='margin: 0 0 6px 0;'><strong>N° de Pedido:</strong> #{$pedido->id} &nbsp;|&nbsp; <strong>Fecha:</strong> {$fechaFormateada}</p>
                                <p style='margin: 0 0 6px 0;'><strong>Entrega / Retiro:</strong> {$direccion}</p>
                                <p style='margin: 0;'><strong>Medio de pago:</strong> {$medioPago} &nbsp;|&nbsp; <strong>Total:</strong> \${$totalFormateado}</p>
                            </div>
                            {$notaPagoHtml}
                            <table style='width: 100%; border-collapse: collapse; margin-top: 10px;'>
                                <thead>
                                    <tr style='background-color: #f3f4f6;'>
                                        <th style='padding: 8px 12px; font-size: 12px; text-align: left; color: #4b5563; border-bottom: 2px solid #e5e7eb;'>PRODUCTO</th>
                                        <th style='padding: 8px 12px; font-size: 12px; text-align: center; color: #4b5563; border-bottom: 2px solid #e5e7eb;'>TALLE</th>
                                        <th style='padding: 8px 12px; font-size: 12px; text-align: center; color: #4b5563; border-bottom: 2px solid #e5e7eb;'>COLOR</th>
                                        <th style='padding: 8px 12px; font-size: 12px; text-align: center; color: #4b5563; border-bottom: 2px solid #e5e7eb;'>CANT.</th>
                                        <th style='padding: 8px 12px; font-size: 12px; text-align: right; color: #4b5563; border-bottom: 2px solid #e5e7eb;'>SUBTOTAL</th>
                                    </tr>
                                </thead>
                                <tbody>{$filasProductos}</tbody>
                            </table>
                            <p style='font-size: 13px; color: #6b7280; margin-top: 20px; margin-bottom: 0;'>
                                Ante cualquier consulta podés responder a este correo o escribirnos a voidnova04@gmail.com.
                            </p>
                        </div>
                    </div>
                ";
                $mailCliente->AltBody = "Hola {$clienteNombre}, el pedido #{$pedido->id} fue cancelado y su stock fue restaurado.";
                $mailCliente->send();
                $enviadoCliente = true;
            } catch (\Throwable $e) {
                $ultimoError = $e->getMessage();
                error_log("Error al enviar confirmación de cancelación al cliente: " . $ultimoError);
            }
        }

        // 2. Notificación interna a la tienda si canceló el cliente
        if ($canceladoPor === 'cliente' && !empty($emailTienda) && filter_var($emailTienda, FILTER_VALIDATE_EMAIL)) {
            try {
                $mailTienda = self::crearMailer();
                $mailTienda->addAddress($emailTienda, 'Administración Nova Void');
                if (!empty($emailCliente) && filter_var($emailCliente, FILTER_VALIDATE_EMAIL)) {
                    $mailTienda->addReplyTo($emailCliente, $pedido->cliente_nombre ?? 'Cliente');
                }
                $mailTienda->isHTML(true);
                $mailTienda->Subject = "[Cancelación Cliente] Pedido #{$pedido->id} cancelado por {$clienteNombre}";
                $mailTienda->Body = "
                    <div style='font-family: Arial, Helvetica, sans-serif; max-width: 600px; margin: 0 auto; border: 1px solid #e5e7eb; border-radius: 8px; padding: 22px;'>
                        <h2 style='margin-top: 0; color: #842029;'>Pedido #{$pedido->id} cancelado por el cliente</h2>
                        <p style='font-size: 14px; color: #374151;'>El cliente canceló este pedido desde su perfil. El stock ya fue restaurado automáticamente en el sistema.</p>
                        <ul style='font-size: 14px; color: #374151; line-height: 1.7;'>
                            <li><strong>Cliente:</strong> {$clienteNombre} ({$emailCliente})</li>
                            <li><strong>Teléfono:</strong> {$clienteTel}</li>
                            <li><strong>Entrega / Retiro:</strong> {$direccion}</li>
                            <li><strong>Medio de pago:</strong> {$medioPago}</li>
                            <li><strong>Total:</strong> \${$totalFormateado}</li>
                        </ul>
                        {$motivoHtml}
                    </div>
                ";
                $mailTienda->AltBody = "El cliente {$clienteNombre} ({$emailCliente}) canceló el pedido #{$pedido->id}. Motivo: " . ($motivoLimpio ?: 'No especificado');
                $mailTienda->send();
                $enviadoTienda = true;
            } catch (\Throwable $e) {
                $ultimoError = $e->getMessage();
                error_log("Error al notificar cancelación a la tienda: " . $ultimoError);
            }
        }

        return [
            'status'        => ($enviadoCliente || $enviadoTienda),
            'email_cliente' => $enviadoCliente,
            'email_tienda'  => $enviadoTienda,
            'error'         => $ultimoError
        ];
    }
}
