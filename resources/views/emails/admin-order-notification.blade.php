<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Pedido</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.7;
            color: #191919;
            background: #FAFAFA;
            margin: 0;
            padding: 20px 0;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .email-wrapper {
            max-width: 640px;
            margin: 0 auto;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.08), 0 8px 25px rgba(0, 0, 0, 0.06);
        }
        .header {
            background: #58355E;
            color: #191919;
            padding: 50px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        .header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.2) 0%, transparent 70%);
            pointer-events: none;
        }
        .header h1 {
            margin: 0;
            font-size: 32px;
            font-weight: 800;
            position: relative;
            z-index: 1;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .header .subtitle {
            margin-top: 10px;
            font-size: 15px;
            font-weight: 500;
            opacity: 0.9;
            position: relative;
            z-index: 1;
        }
        .content {
            padding: 50px 40px;
        }
        .alert-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #FF6B6B;
            color: white;
            padding: 12px 24px;
            border-radius: 50px;
            font-weight: 700;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(255, 107, 107, 0.3);
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .order-code {
            font-size: 32px;
            font-weight: 800;
            text-align: center;
            margin: 25px 0;
            padding: 25px;
            background: #E8F0DC;
            border-radius: 16px;
            border: 2px solid rgba(254, 183, 201, 0.3);
            letter-spacing: 2px;
            box-shadow: 0 4px 15px rgba(254, 183, 201, 0.2);
        }
        .order-code span {
            color: #58355E;
        }
        .info-section {
            margin-bottom: 25px;
            padding: 25px;
            background-color: #FAFAFA;
            border-radius: 16px;
            border: 1px solid #F0F0F0;
        }
        .info-section h3 {
            margin: 0 0 20px 0;
            color: #191919;
            font-size: 16px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #E5E5E5;
        }
        .info-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }
        .info-label {
            font-weight: 600;
            color: #666;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
        }
        .info-value {
            color: #191919;
            text-align: right;
            font-weight: 600;
            font-size: 15px;
        }
        .product-list {
            background: #E8F0DC;
            padding: 20px;
            border-radius: 12px;
            margin-top: 15px;
            border: 1px solid rgba(254, 183, 201, 0.3);
        }
        .product-item {
            padding: 15px 0;
            border-bottom: 1px solid rgba(254, 183, 201, 0.3);
        }
        .product-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }
        .product-name {
            font-weight: 700;
            color: #191919;
            font-size: 15px;
            margin-bottom: 6px;
        }
        .product-details {
            font-size: 14px;
            color: #666;
            margin-top: 5px;
        }
        .total-box {
            background: #191919;
            color: white;
            padding: 30px;
            border-radius: 16px;
            text-align: center;
            margin: 25px 0;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
        }
        .total-label {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .total-amount {
            font-size: 42px;
            font-weight: 800;
            color: #58355E;
        }
        .btn-primary {
            display: inline-block;
            background: #58355E;
            color: white;
            padding: 18px 40px;
            text-decoration: none;
            border-radius: 12px;
            font-weight: 700;
            text-align: center;
            margin: 20px 0;
            font-size: 15px;
            box-shadow: 0 4px 15px rgba(254, 183, 201, 0.3);
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(254, 183, 201, 0.4);
        }
        .urgent-note {
            background: #FFF8E1;
            border-left: 5px solid #FFC107;
            padding: 20px 25px;
            border-radius: 12px;
            margin: 20px 0;
            box-shadow: 0 4px 15px rgba(255, 193, 7, 0.15);
        }
        .urgent-note strong {
            color: #856404;
            display: block;
            margin-bottom: 10px;
            font-size: 15px;
        }
        .urgent-note p {
            color: #856404;
            margin: 0;
            line-height: 1.7;
        }
        .footer {
            background: #191919;
            padding: 40px;
            text-align: center;
        }
        .footer p {
            margin: 8px 0;
            font-size: 14px;
            color: rgba(255, 255, 255, 0.7);
        }
        .footer .brand {
            font-size: 22px;
            font-weight: 700;
            color: white;
            margin-bottom: 10px;
        }
        .status-badge {
            display: inline-block;
            padding: 8px 18px;
            border-radius: 50px;
            font-size: 13px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .badge-pending {
            background: #FFC107;
            color: #191919;
            box-shadow: 0 2px 10px rgba(255, 193, 7, 0.3);
        }
        .whatsapp-link {
            color: #25D366;
            text-decoration: none;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }
        .divider {
            height: 1px;
            background: #E5E5E5;
            margin: 30px 0;
        }
        @media only screen and (max-width: 600px) {
            .content {
                padding: 35px 25px;
            }
            .header {
                padding: 40px 25px;
            }
            .info-row {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
            .info-value {
                text-align: left;
            }
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="container">
            <!-- Header -->
            <div class="header">
                <h1>NUEVO PEDIDO</h1>
                <div class="subtitle">Acción Requerida - Sistema de Pedidos</div>
            </div>

            <!-- Content -->
            <div class="content">
                <div style="text-align: center;">
                    <span class="alert-badge">REVISAR AHORA</span>
                </div>

                <div class="order-code">
                    <span>{{ $order->codigo_pedido }}</span>
                </div>

                <p style="text-align: center; font-size: 16px; color: #666; margin-bottom: 40px; line-height: 1.8;">
                    Un nuevo pedido ha sido registrado en el sistema.<br>
                    <strong style="color: #191919;">Revisa los detalles y toma acción inmediatamente.</strong>
                </p>

                <div class="divider"></div>

                <!-- Información del Cliente -->
                <div class="info-section">
                    <h3>Cliente</h3>
                    <div class="info-row">
                        <span class="info-label">Nombre</span>
                        <span class="info-value">{{ $order->customer->nombre }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">WhatsApp</span>
                        <span class="info-value">
                            <a href="https://wa.me/506{{ $order->customer->telefono }}" class="whatsapp-link">
                                {{ $order->customer->telefono }}
                            </a>
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email</span>
                        <span class="info-value" style="font-size: 13px;">{{ $order->customer->email }}</span>
                    </div>
                </div>

                <!-- Información del Pedido -->
                <div class="info-section">
                    <h3>Detalles del Pedido</h3>
                    <div class="info-row">
                        <span class="info-label">Envío</span>
                        <span class="info-value">
                            @if($order->metodo_envio == 'uber_flash')
                                Uber Flash
                            @elseif($order->metodo_envio == 'correos')
                                Correos CR
                            @else
                                Retiro Directo
                            @endif
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Pago</span>
                        <span class="info-value">
                            @if($order->metodo_pago == 'simpe_movil')
                                SINPE Móvil
                            @else
                                Efectivo
                            @endif
                        </span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Estado</span>
                        <span class="info-value">
                            <span class="status-badge badge-pending">PENDIENTE</span>
                        </span>
                    </div>
                    
                    @if($order->metodo_envio == 'uber_flash')
                        <div class="info-row">
                            <span class="info-label">Dirección</span>
                            <span class="info-value" style="font-size: 13px; max-width: 60%;">{{ $order->customer->direccion }}</span>
                        </div>
                    @elseif($order->metodo_envio == 'correos')
                        @if($order->numero_sucursal)
                            <div class="info-row">
                                <span class="info-label">Sucursal</span>
                                <span class="info-value">#{{ $order->numero_sucursal }}</span>
                            </div>
                        @else
                            <div class="info-row">
                                <span class="info-label">Ubicación</span>
                                <span class="info-value" style="font-size: 13px; max-width: 60%;">
                                    {{ $order->customer->provincia }}, {{ $order->customer->canton }}, {{ $order->customer->distrito }}
                                </span>
                            </div>
                        @endif
                    @endif
                </div>

                <!-- Productos -->
                <div class="info-section">
                    <h3>Productos Ordenados</h3>
                    <div class="product-list">
                        @foreach($order->items as $item)
                            <div class="product-item">
                                <div class="product-name">{{ $item->product->nombre }}</div>
                                <div class="product-details">
                                    <strong>Cantidad:</strong> {{ $item->cantidad }} × ₡{{ number_format($item->precio_unitario, 0) }} = 
                                    <strong style="color: #58355E;">₡{{ number_format($item->subtotal, 0) }}</strong>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Total -->
                <div class="total-box">
                    <div class="total-label">Total del Pedido</div>
                    <div class="total-amount">₡{{ number_format($order->total, 0) }}</div>
                </div>

                @if($order->metodo_pago == 'simpe_movil')
                    <div class="urgent-note">
                        <strong>ACCIÓN REQUERIDA</strong>
                        <p>El cliente pagó por SINPE Móvil. Revisa el comprobante de pago en el sistema y verifica que el monto coincida con el total del pedido.</p>
                    </div>
                @endif

                @if($order->metodo_envio == 'uber_flash')
                    <div class="urgent-note">
                        <strong>RECORDATORIO IMPORTANTE</strong>
                        <p>Contacta al cliente por WhatsApp para coordinar el horario de entrega con Uber Flash. <strong>El cliente paga el costo del Uber directamente.</strong></p>
                    </div>
                @endif

                @if($order->metodo_envio == 'retiro_tienda')
                    <div class="urgent-note">
                        <strong>RECORDATORIO IMPORTANTE</strong>
                        <p>Contacta al cliente por WhatsApp para coordinar el lugar y horario de entrega del pedido.</p>
                    </div>
                @endif

                <div class="divider"></div>

                <!-- Botón de Acción -->
                <div style="text-align: center;">
                    <a href="{{ route('admin.orders.show', $order->id) }}" class="btn-primary">
                        Ver Pedido Completo en el Sistema
                    </a>
                </div>

                <p style="text-align: center; color: #999; font-size: 13px; margin-top: 25px;">
                    Fecha del pedido: {{ $order->created_at->format('d/m/Y') }} a las {{ $order->created_at->format('H:i') }}
                </p>
            </div>

            <!-- Footer -->
            <div class="footer">
                <div class="brand">
                    <span style="font-weight: 300;">Glam</span> Aura
                </div>
                <p style="font-size: 15px; margin-bottom: 20px;">Panel de Administración</p>
                <div class="divider" style="background: rgba(255, 255, 255, 0.2);"></div>
                <p style="margin-top: 20px; font-size: 12px; color: rgba(255, 255, 255, 0.5);">
                    Este correo fue enviado automáticamente por el sistema de pedidos.<br>
                    Por favor no respondas a este mensaje.
                </p>
            </div>
        </div>
    </div>
</body>
</html>
