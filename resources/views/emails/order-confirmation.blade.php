<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobante de Pedido - Floressen</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            line-height: 1.6;
            color: #191919;
            background: #F5F5F5;
            margin: 0;
            padding: 20px 0;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        .email-wrapper {
            max-width: 640px;
            margin: 0 auto;
            background-color: transparent;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #ffffff;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        .header {
            background: #58355E;
            color: white;
            padding: 40px;
            border-bottom: 4px solid #191919;
        }
        .header .brand {
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }
        .header .brand span {
            font-weight: 300;
        }
        .header .subtitle {
            font-size: 14px;
            font-weight: 400;
            opacity: 0.95;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .content {
            padding: 40px;
        }
        .order-header {
            background: #F9F9F9;
            padding: 20px;
            margin-bottom: 30px;
            border-left: 4px solid #58355E;
        }
        .order-number {
            font-size: 24px;
            font-weight: 700;
            color: #191919;
            margin-bottom: 5px;
        }
        .order-date {
            font-size: 13px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .section {
            margin-bottom: 30px;
            border-bottom: 1px solid #E5E5E5;
            padding-bottom: 25px;
        }
        .section:last-of-type {
            border-bottom: none;
        }
        .section h2 {
            font-size: 14px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 15px;
            color: #191919;
        }
        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #F5F5F5;
        }
        .info-row:last-child {
            border-bottom: none;
        }
        .info-label {
            color: #666;
            font-size: 13px;
            font-weight: 500;
        }
        .info-value {
            color: #191919;
            font-size: 13px;
            font-weight: 600;
            text-align: right;
        }
        .product-table {
            width: 100%;
            border-collapse: collapse;
            margin: 15px 0;
        }
        .product-table thead {
            background: #F9F9F9;
        }
        .product-table th {
            padding: 12px;
            text-align: left;
            font-size: 12px;
            font-weight: 700;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #E5E5E5;
        }
        .product-table td {
            padding: 15px 12px;
            border-bottom: 1px solid #F5F5F5;
            font-size: 14px;
            color: #191919;
        }
        .product-table td:last-child {
            text-align: right;
            font-weight: 700;
        }
        .product-name {
            font-weight: 600;
            color: #191919;
        }
        .product-quantity {
            font-size: 12px;
            color: #666;
            margin-top: 4px;
        }
        .total-section {
            background: #191919;
            padding: 25px;
            margin-top: 20px;
        }
        .total-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 0;
        }
        .total-row.main {
            border-top: 2px solid rgba(255, 255, 255, 0.2);
            padding-top: 15px;
            margin-top: 10px;
        }
        .total-label {
            font-size: 14px;
            color: rgba(255, 255, 255, 0.7);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .total-amount {
            font-size: 32px;
            font-weight: 800;
            color: #58355E;
        }
        .info-box {
            background: #E8F0DC;
            border-left: 4px solid #58355E;
            padding: 20px;
            margin: 20px 0;
        }
        .info-box h3 {
            font-size: 14px;
            font-weight: 700;
            color: #191919;
            margin-bottom: 10px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .info-box p {
            margin: 8px 0;
            color: #191919;
            font-size: 13px;
            line-height: 1.6;
        }
        .info-box ul {
            margin: 10px 0;
            padding-left: 20px;
        }
        .info-box li {
            margin-bottom: 8px;
            color: #191919;
            font-size: 13px;
            line-height: 1.6;
        }
        .footer {
            background: #191919;
            color: rgba(255, 255, 255, 0.8);
            padding: 30px 40px;
            text-align: center;
            border-top: 4px solid #58355E;
        }
        .footer p {
            margin: 6px 0;
            font-size: 12px;
            line-height: 1.6;
        }
        .footer a {
            color: #58355E;
            text-decoration: none;
        }
        .contact-info {
            margin: 20px 0;
            padding: 15px;
            background: rgba(255, 255, 255, 0.05);
        }
        .contact-info p {
            margin: 5px 0;
            font-size: 13px;
        }
        @media only screen and (max-width: 600px) {
            .content {
                padding: 30px 20px;
            }
            .header {
                padding: 30px 20px;
            }
            .product-table {
                font-size: 12px;
            }
            .product-table th,
            .product-table td {
                padding: 10px 8px;
            }
            .total-amount {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="email-wrapper">
        <div class="container">
            <!-- Header -->
            <div class="header">
                <div class="brand"><span>Glam</span> Aura</div>
                <div class="subtitle">Comprobante de Pedido</div>
            </div>

            <!-- Content -->
            <div class="content">
                <!-- Información del Pedido -->
                <div class="order-header">
                    <div class="order-number">Pedido: {{ $order->codigo_pedido }}</div>
                    <div class="order-date">{{ \Carbon\Carbon::parse($order->created_at)->format('d/m/Y H:i') }}</div>
                </div>

                <!-- Datos del Cliente -->
                <div class="section">
                    <h2>Datos del Cliente</h2>
                    <div class="info-row">
                        <span class="info-label">Nombre</span>
                        <span class="info-value">{{ $order->customer->nombre }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Email</span>
                        <span class="info-value">{{ $order->customer->email }}</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Teléfono</span>
                        <span class="info-value">{{ $order->customer->telefono }}</span>
                    </div>
                </div>

                <!-- Método de Envío -->
                <div class="section">
                    <h2>Método de Envío</h2>
                    <div class="info-row">
                        <span class="info-label">Método</span>
                        <span class="info-value">
                            @if($order->metodo_envio == 'uber_flash') 
                                Uber Flash
                            @elseif($order->metodo_envio == 'correos') 
                                Correos de Costa Rica
                            @else 
                                Retiro Directo
                            @endif
                        </span>
                    </div>
                    @if($order->metodo_envio == 'uber_flash')
                        <div class="info-row">
                            <span class="info-label">Dirección</span>
                            <span class="info-value">{{ $order->customer->direccion }}</span>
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
                                <span class="info-value">{{ $order->customer->provincia }}, {{ $order->customer->canton }}</span>
                            </div>
                            <div class="info-row">
                                <span class="info-label">Dirección</span>
                                <span class="info-value">{{ $order->customer->direccion }}</span>
                            </div>
                        @endif
                    @endif
                </div>

                <!-- Productos -->
                <div class="section">
                    <h2>Detalle de Productos</h2>
                    <table class="product-table">
                        <thead>
                            <tr>
                                <th>Producto</th>
                                <th style="text-align: center;">Cantidad</th>
                                <th style="text-align: right;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <div class="product-name">{{ $item->product->nombre }}</div>
                                    <div class="product-quantity">₡{{ number_format($item->precio_unitario, 0) }} c/u</div>
                                </td>
                                <td style="text-align: center;">{{ $item->cantidad }}</td>
                                <td style="text-align: right;">₡{{ number_format($item->subtotal, 0) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Total y Método de Pago -->
                <div class="total-section">
                    <div class="total-row">
                        <span class="total-label">Método de Pago</span>
                        <span style="color: white; font-size: 13px; font-weight: 600;">
                            @if($order->metodo_pago == 'simpe_movil') 
                                SINPE Móvil
                            @else 
                                Efectivo
                            @endif
                        </span>
                    </div>
                    <div class="total-row main">
                        <span class="total-label">Total</span>
                        <span class="total-amount">₡{{ number_format($order->total, 0) }}</span>
                    </div>
                </div>

                <!-- Instrucciones -->
                <div class="info-box">
                    <h3>Próximos Pasos</h3>
                    @php
                        $hayEncargos = false;
                        foreach($order->items as $item) {
                            if ($item->product->stock <= 0) {
                                $hayEncargos = true;
                                break;
                            }
                        }
                    @endphp
                    
                    @if($hayEncargos)
                        <p style="margin: 0 0 15px 0; padding: 12px; background: #FFF8E1; border-left: 4px solid #FFC107;">
                            <strong style="color: #856404;">Importante:</strong> 
                            <span style="color: #856404;">Su pedido incluye productos por encargo. Tiempo estimado de llegada: 15 días aproximadamente. Le notificaremos cuando esté listo.</span>
                        </p>
                    @endif
                    
                    <ul>
                        @if($order->metodo_pago == 'simpe_movil')
                            <li>1. Verificaremos su comprobante de pago SINPE Móvil</li>
                        @else
                            <li>1. Prepararemos su pedido</li>
                        @endif
                        
                        @if($hayEncargos)
                            <li>2. Esperaremos la llegada de los productos (aprox. 15 días)</li>
                            @if($order->metodo_envio == 'uber_flash')
                                <li>3. Le contactaremos por WhatsApp para coordinar la entrega</li>
                                <li>4. El costo de Uber Flash se paga directamente en la aplicación</li>
                            @elseif($order->metodo_envio == 'correos')
                                <li>3. Enviaremos su pedido por Correos de Costa Rica</li>
                                @if($order->numero_sucursal)
                                    <li>4. Le notificaremos cuando llegue a la sucursal (2-5 días hábiles)</li>
                                @else
                                    <li>4. Recibirá su pedido en la dirección indicada (2-5 días hábiles)</li>
                                @endif
                            @else
                                <li>3. Le contactaremos por WhatsApp para coordinar el retiro</li>
                            @endif
                        @else
                            @if($order->metodo_envio == 'uber_flash')
                                <li>2. Le contactaremos por WhatsApp para coordinar la entrega</li>
                                <li>3. El costo de Uber Flash se paga directamente en la aplicación</li>
                            @elseif($order->metodo_envio == 'correos')
                                <li>2. Enviaremos su pedido por Correos de Costa Rica</li>
                                @if($order->numero_sucursal)
                                    <li>3. Le notificaremos cuando llegue a la sucursal (2-5 días hábiles)</li>
                                @else
                                    <li>3. Recibirá su pedido en la dirección indicada (2-5 días hábiles)</li>
                                @endif
                            @else
                                <li>2. Le contactaremos por WhatsApp para coordinar la entrega</li>
                            @endif
                        @endif
                    </ul>
                    <p style="margin-top: 15px; padding-top: 15px; border-top: 1px solid rgba(0,0,0,0.1);">
                        <strong>Nota:</strong> Conserve este correo como comprobante de su compra. 
                        Cualquier consulta puede realizarla a través de WhatsApp o correo electrónico.
                    </p>
                </div>
            </div>

            <!-- Footer -->
            <div class="footer">
                <p style="font-size: 16px; font-weight: 700; margin-bottom: 15px; color: #58355E;">
                    <span style="font-weight: 300;">Glam</span> Aura
                </p>
                
                <div class="contact-info">
                    <p><strong>Atención al Cliente</strong></p>
                    <p>WhatsApp: <a href="https://wa.me/50671745910">+506 7174-5910</a></p>
                    <p>Email: <a href="mailto:info@floressen.com">info@floressen.com</a></p>
                </div>
                
                <p style="margin-top: 20px; font-size: 11px; color: rgba(255, 255, 255, 0.5);">
                    © {{ date('Y') }} Floressen. Todos los derechos reservados.
                </p>
                <p style="font-size: 11px; color: rgba(255, 255, 255, 0.5);">
                    Este es un mensaje automático, por favor no responder a este correo.
                </p>
            </div>
        </div>
    </div>
</body>
</html>