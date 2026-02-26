<?php
// Datos fake de instructores del gimnasio
$instructores = [
    ['nombre' => 'Carlos Rodríguez', 'clases' => 45, 'pago_por_clase' => 150],
    ['nombre' => 'María González', 'clases' => 38, 'pago_por_clase' => 150],
    ['nombre' => 'Juan Pérez', 'clases' => 52, 'pago_por_clase' => 150],
    ['nombre' => 'Ana Martínez', 'clases' => 41, 'pago_por_clase' => 150],
    ['nombre' => 'Luis Hernández', 'clases' => 35, 'pago_por_clase' => 150],
    ['nombre' => 'Sofía López', 'clases' => 48, 'pago_por_clase' => 150],
    ['nombre' => 'Diego Silva', 'clases' => 44, 'pago_por_clase' => 150],
    ['nombre' => 'Laura Torres', 'clases' => 39, 'pago_por_clase' => 150],
];

// Calcular totales
$total_clases = 0;
$total_pagar = 0;
foreach ($instructores as $inst) {
    $total_clases += $inst['clases'];
    $total_pagar += $inst['clases'] * $inst['pago_por_clase'];
}

// Fecha actual
$fecha_actual = date('d/m/Y');
$mes_actual = strtoupper(date('F Y'));

// Verificar si se solicita PDF
if (isset($_GET['pdf'])) {
    require_once 'vendor/autoload.php';
    use Dompdf\Dompdf;
    use Dompdf\Options;
    
    $options = new Options();
    $options->set('isRemoteEnabled', true);
    $options->set('isHtml5ParserEnabled', true);
    
    ob_start();
    ?>
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <style>
            @page { 
                margin: 0px; 
                size: A4 portrait;
            }
            * { margin: 0; padding: 0; box-sizing: border-box; }
            
            body { 
                font-family: 'Helvetica', 'Arial', sans-serif; 
                font-size: 11px;
                color: #2c3e50;
                position: relative;
            }
            
            /* MARCA DE AGUA */
            .watermark {
                position: fixed;
                top: 50%;
                left: 50%;
                transform: translate(-50%, -50%) rotate(-45deg);
                font-size: 80px;
                color: rgba(192, 192, 192, 0.15);
                font-weight: bold;
                letter-spacing: 10px;
                z-index: -1;
                pointer-events: none;
            }
            
            /* HEADER PREMIUM */
            .header {
                background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
                color: white;
                padding: 40px 30px;
                text-align: center;
                position: relative;
                overflow: hidden;
            }
            
            .header::before {
                content: '';
                position: absolute;
                top: -50%;
                right: -10%;
                width: 300px;
                height: 300px;
                background: rgba(255,255,255,0.1);
                border-radius: 50%;
            }
            
            .header::after {
                content: '';
                position: absolute;
                bottom: -30%;
                left: -5%;
                width: 200px;
                height: 200px;
                background: rgba(255,255,255,0.05);
                border-radius: 50%;
            }
            
            .logo-text {
                font-size: 32px;
                font-weight: bold;
                letter-spacing: 3px;
                margin-bottom: 5px;
                text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            }
            
            .company-sub {
                font-size: 12px;
                opacity: 0.9;
                letter-spacing: 1px;
                text-transform: uppercase;
            }
            
            .doc-title {
                background: #f8f9fa;
                padding: 15px;
                text-align: center;
                border-bottom: 3px solid #2a5298;
            }
            
            .doc-title h2 {
                color: #1e3c72;
                font-size: 18px;
                text-transform: uppercase;
                letter-spacing: 2px;
            }
            
            .doc-info {
                display: flex;
                justify-content: space-between;
                padding: 20px 30px;
                background: #fff;
                border-bottom: 1px solid #e0e0e0;
            }
            
            .info-box {
                text-align: center;
            }
            
            .info-label {
                font-size: 9px;
                color: #7f8c8d;
                text-transform: uppercase;
                letter-spacing: 1px;
                margin-bottom: 5px;
            }
            
            .info-value {
                font-size: 14px;
                font-weight: bold;
                color: #2c3e50;
            }
            
            /* TABLA PREMIUM */
            .content {
                padding: 30px;
            }
            
            table { 
                width: 100%; 
                border-collapse: separate;
                border-spacing: 0;
                margin: 20px 0;
                border-radius: 8px;
                overflow: hidden;
                box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            }
            
            thead {
                background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            }
            
            th { 
                color: white; 
                font-weight: 600;
                text-transform: uppercase;
                font-size: 10px;
                letter-spacing: 0.5px;
                padding: 14px 10px;
                text-align: center;
                border: none;
            }
            
            td {
                padding: 12px 10px;
                border-bottom: 1px solid #ecf0f1;
                text-align: center;
            }
            
            tbody tr:nth-child(even) { 
                background-color: #f8f9fa; 
            }
            
            tbody tr:nth-child(odd) { 
                background-color: #ffffff; 
            }
            
            tbody tr:hover {
                background-color: #e3f2fd;
            }
            
            .numero { 
                font-weight: bold;
                color: #7f8c8d;
                width: 8%;
            }
            
            .nombre { 
                text-align: left;
                font-weight: 600;
                color: #2c3e50;
                width: 35%;
            }
            
            .clases { 
                font-weight: bold;
                color: #3498db;
                width: 15%;
            }
            
            .pago { 
                color: #27ae60;
                font-weight: 600;
                width: 20%;
            }
            
            .total {
                background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%) !important;
                color: white;
                font-weight: bold;
                font-size: 12px;
            }
            
            .total td {
                border: none;
                padding: 15px 10px;
            }
            
            /* RESUMEN */
            .summary {
                background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
                padding: 20px;
                border-radius: 8px;
                margin: 20px 30px;
                display: flex;
                justify-content: space-around;
                border-left: 4px solid #2a5298;
            }
            
            .summary-item {
                text-align: center;
            }
            
            .summary-label {
                font-size: 10px;
                color: #7f8c8d;
                text-transform: uppercase;
                letter-spacing: 1px;
            }
            
            .summary-value {
                font-size: 20px;
                font-weight: bold;
                color: #1e3c72;
                margin-top: 5px;
            }
            
            /* FIRMA PROFESIONAL */
            .signature-section {
                margin: 40px 30px;
                page-break-inside: avoid;
            }
            
            .signature-title {
                text-align: center;
                color: #2c3e50;
                font-size: 14px;
                text-transform: uppercase;
                letter-spacing: 2px;
                margin-bottom: 30px;
                position: relative;
            }
            
            .signature-title::after {
                content: '';
                display: block;
                width: 100px;
                height: 3px;
                background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
                margin: 10px auto;
            }
            
            .signatures-grid {
                display: flex;
                justify-content: space-between;
                margin-top: 40px;
            }
            
            .signature-box {
                text-align: center;
                width: 45%;
            }
            
            .signature-line {
                border-bottom: 2px solid #2c3e50;
                width: 100%;
                margin: 0 auto;
                padding-top: 50px;
                position: relative;
            }
            
            .signature-line::before {
                content: '✕';
                position: absolute;
                top: 20px;
                left: 50%;
                transform: translateX(-50%);
                color: #bdc3c7;
                font-size: 24px;
            }
            
            .signature-name {
                margin-top: 15px;
                font-weight: bold;
                color: #2c3e50;
                font-size: 12px;
            }
            
            .signature-role {
                font-size: 10px;
                color: #7f8c8d;
                margin-top: 5px;
                text-transform: uppercase;
                letter-spacing: 1px;
            }
            
            .signature-date {
                margin-top: 10px;
                font-size: 10px;
                color: #95a5a6;
            }
            
            /* FOOTER */
            .footer {
                background: #2c3e50;
                color: white;
                text-align: center;
                padding: 15px;
                font-size: 9px;
                margin-top: 30px;
            }
            
            .footer strong {
                color: #3498db;
            }
        </style>
    </head>
    <body>
        <!-- MARCA DE AGUA -->
        <div class="watermark">POWER GYM</div>
        
        <!-- HEADER -->
        <div class="header">
            <div class="logo-text">⚡ POWER GYM</div>
            <div class="company-sub">Centro de Entrenamiento Profesional</div>
        </div>
        
        <!-- INFO DOCUMENTO -->
        <div class="doc-title">
            <h2>📋 Reporte de Pagos a Instructores</h2>
        </div>
        
        <div class="doc-info">
            <div class="info-box">
                <div class="info-label">Período</div>
                <div class="info-value"><?php echo $mes_actual; ?></div>
            </div>
            <div class="info-box">
                <div class="info-label">Fecha de Emisión</div>
                <div class="info-value"><?php echo $fecha_actual; ?></div>
            </div>
            <div class="info-box">
                <div class="info-label">Total Instructores</div>
                <div class="info-value"><?php echo count($instructores); ?></div>
            </div>
        </div>
        
        <!-- RESUMEN -->
        <div class="summary">
            <div class="summary-item">
                <div class="summary-label">Total de Clases</div>
                <div class="summary-value"><?php echo $total_clases; ?></div>
            </div>
            <div class="summary-item">
                <div class="summary-label">Monto Total</div>
                <div class="summary-value">$<?php echo number_format($total_pagar, 2); ?></div>
            </div>
        </div>
        
        <!-- TABLA -->
        <div class="content">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th style="text-align: left;">Instructor</th>
                        <th>Clases</th>
                        <th>Pago por Clase</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $contador = 1;
                    foreach ($instructores as $instructor) {
                        $subtotal = $instructor['clases'] * $instructor['pago_por_clase'];
                        echo "<tr>";
                        echo "<td class='numero'>" . sprintf('%02d', $contador++) . "</td>";
                        echo "<td class='nombre'>👤 " . $instructor['nombre'] . "</td>";
                        echo "<td class='clases'>" . $instructor['clases'] . " hrs</td>";
                        echo "<td class='pago'>$" . number_format($instructor['pago_por_clase'], 2) . "</td>";
                        echo "<td class='pago'>$" . number_format($subtotal, 2) . "</td>";
                        echo "</tr>";
                    }
                    ?>
                    <tr class="total">
                        <td colspan="2" style="text-align: right;">TOTAL GENERAL:</td>
                        <td><?php echo $total_clases; ?> hrs</td>
                        <td></td>
                        <td>$<?php echo number_format($total_pagar, 2); ?></td>
                    </tr>
                </tbody>
            </table>
        </div>
        
        <!-- FIRMAS -->
        <div class="signature-section">
            <div class="signature-title">Autorización de Pago</div>
            
            <div class="signatures-grid">
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <div class="signature-name">_________________________</div>
                    <div class="signature-role">Gerente General</div>
                    <div class="signature-date">Firma y Sello</div>
                </div>
                
                <div class="signature-box">
                    <div class="signature-line"></div>
                    <div class="signature-name">_________________________</div>
                    <div class="signature-role">Contador</div>
                    <div class="signature-date">Firma y Sello</div>
                </div>
            </div>
        </div>
        
        <!-- FOOTER -->
        <div class="footer">
            <strong>POWER GYM</strong> | Av. Principal #123, Ciudad | Tel: (555) 123-4567 | www.powergym.com<br>
            Documento generado el <?php echo $fecha_actual; ?> | Válido sin enmendaduras
        </div>
    </body>
    </html>
    <?php
    $html = ob_get_clean();
    
    $dompdf = new Dompdf($options);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();
    $dompdf->stream("PowerGym_Pagos_$mes_actual.pdf", ["Attachment" => false]);
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Power Gym - Sistema de Pagos</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            min-height: 100vh;
            padding: 20px;
        }
        .container { 
            max-width: 1000px; 
            margin: 0 auto; 
            background: white; 
            border-radius: 20px; 
            box-shadow: 0 25px 80px rgba(0,0,0,0.4);
            overflow: hidden;
        }
        .header { 
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);
            color: white; 
            padding: 40px; 
            text-align: center; 
            position: relative;
        }
        .header::before {
            content: '⚡';
            position: absolute;
            top: 20px;
            right: 40px;
            font-size: 60px;
            opacity: 0.2;
        }
        .header h1 { 
            font-size: 3em; 
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
            letter-spacing: 2px;
        }
        .header p { 
            font-size: 1.2em; 
            opacity: 0.9;
            text-transform: uppercase;
            letter-spacing: 3px;
        }
        .dashboard {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            padding: 30px;
            background: #f8f9fa;
        }
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border-top: 4px solid #2a5298;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .stat-label {
            color: #7f8c8d;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 10px;
        }
        .stat-value {
            font-size: 2em;
            font-weight: bold;
            color: #1e3c72;
        }
        .content { padding: 40px; }
        table { 
            width: 100%; 
            border-collapse: separate;
            border-spacing: 0;
            margin: 30px 0;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        th { 
            background: linear-gradient(135deg, #2c3e50 0%, #34495e 100%);
            color: white; 
            padding: 18px;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
        }
        td {
            padding: 16px;
            border-bottom: 1px solid #ecf0f1;
            text-align: center;
        }
        tr:nth-child(even) { background: #f8f9fa; }
        tr:hover { background: #e3f2fd; transition: 0.3s; }
        .numero { 
            font-weight: bold;
            color: #7f8c8d;
            background: #ecf0f1;
            border-radius: 50%;
            width: 30px;
            height: 30px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .nombre { 
            text-align: left;
            font-weight: 600;
            color: #2c3e50;
        }
        .monto { 
            color: #27ae60;
            font-weight: bold;
            font-size: 1.1em;
        }
        .total-row {
            background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%) !important;
            color: white;
            font-weight: bold;
            font-size: 1.1em;
        }
        .actions { 
            text-align: center; 
            margin: 40px 0;
            padding: 30px;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            border-radius: 15px;
        }
        .btn-pdf { 
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: linear-gradient(135deg, #e74c3c 0%, #c0392b 100%);
            color: white; 
            padding: 20px 40px; 
            text-decoration: none; 
            border-radius: 50px; 
            font-weight: bold;
            font-size: 1.2em;
            transition: all 0.3s;
            box-shadow: 0 10px 30px rgba(231, 76, 60, 0.4);
            border: none;
            cursor: pointer;
        }
        .btn-pdf:hover { 
            transform: translateY(-3px) scale(1.05);
            box-shadow: 0 15px 40px rgba(231, 76, 60, 0.6);
        }
        .preview-badge {
            display: inline-block;
            background: #27ae60;
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 12px;
            margin-bottom: 20px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .signature-preview {
            margin-top: 40px;
            padding: 30px;
            border: 2px dashed #bdc3c7;
            border-radius: 15px;
            text-align: center;
            background: #fafafa;
        }
        .signature-line-preview {
            border-top: 2px solid #2c3e50;
            width: 250px;
            margin: 30px auto 10px;
            padding-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>⚡ POWER GYM</h1>
            <p>Sistema de Gestión de Pagos</p>
        </div>
        
        <div class="dashboard">
            <div class="stat-card">
                <div class="stat-label">Período</div>
                <div class="stat-value" style="font-size: 1.5em;"><?php echo $mes_actual; ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Total Instructores</div>
                <div class="stat-value"><?php echo count($instructores); ?></div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Monto Total</div>
                <div class="stat-value" style="color: #27ae60;">$<?php echo number_format($total_pagar, 0); ?></div>
            </div>
        </div>
        
        <div class="content">
            <div style="text-align: center; margin-bottom: 20px;">
                <span class="preview-badge">📋 Vista Preliminar</span>
            </div>
            
            <table>
                <thead>
                    <tr>
                        <th style="width: 10%;">No.</th>
                        <th style="width: 40%; text-align: left;">Instructor</th>
                        <th style="width: 15%;">Clases</th>
                        <th style="width: 20%;">Pago/Clase</th>
                        <th style="width: 15%;">Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $contador = 1;
                    foreach ($instructores as $instructor) {
                        $subtotal = $instructor['clases'] * $instructor['pago_por_clase'];
                        echo "<tr>";
                        echo "<td><span class='numero'>" . $contador++ . "</span></td>";
                        echo "<td class='nombre'>👤 " . $instructor['nombre'] . "</td>";
                        echo "<td><strong>" . $instructor['clases'] . "</strong> hrs</td>";
                        echo "<td>$" . number_format($instructor['pago_por_clase'], 2) . "</td>";
                        echo "<td class='monto'>$" . number_format($subtotal, 2) . "</td>";
                        echo "</tr>";
                    }
                    ?>
                    <tr class="total-row">
                        <td colspan="2" style="text-align: right;">TOTALES:</td>
                        <td><?php echo $total_clases; ?> hrs</td>
                        <td></td>
                        <td>$<?php echo number_format($total_pagar, 2); ?></td>
                    </tr>
                </tbody>
            </table>
            
            <div class="signature-preview">
                <h3 style="color: #2c3e50; margin-bottom: 20px;">✍️ Vista previa de Firmas</h3>
                <div style="display: flex; justify-content: space-around;">
                    <div>
                        <div class="signature-line-preview"></div>
                        <p style="font-weight: bold; color: #2c3e50;">Gerente General</p>
                    </div>
                    <div>
                        <div class="signature-line-preview"></div>
                        <p style="font-weight: bold; color: #2c3e50;">Contador</p>
                    </div>
                </div>
            </div>
            
            <div class="actions">
                <p style="margin-bottom: 20px; color: #7f8c8d; font-size: 14px;">
                    El PDF incluye: Marca de agua profesional, estilos premium, doble firma autorizada y formato vertical A4
                </p>
                <a href="?pdf=1" class="btn-pdf">
                    <span>📄</span> Generar PDF Profesional
                </a>
            </div>
        </div>
    </div>
</body>
</html>
