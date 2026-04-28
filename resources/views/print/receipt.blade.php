<!DOCTYPE html>
<html>
<head>
    <title>Struk - {{ $transaction->invoice_number }}</title>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Courier+Prime:ital,wght@0,400;0,700;1,400&display=swap');
        
        body { 
            font-family: 'Courier Prime', Courier, monospace; 
            font-size: 13px; 
            width: 80mm; 
            margin: 0 auto; 
            padding: 15px; 
            background: #fff;
            color: #000;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-left { text-align: left; }
        .font-bold { font-weight: 700; }
        .text-lg { font-size: 16px; }
        .text-xl { font-size: 20px; font-weight: 900; letter-spacing: 1px; }
        .text-sm { font-size: 11px; }
        
        .divider { border-bottom: 1px dashed #000; margin: 12px 0; }
        .divider-solid { border-bottom: 2px solid #000; margin: 12px 0; }
        
        .header { margin-bottom: 15px; }
        .items table { width: 100%; border-collapse: collapse; }
        .items td { padding: 4px 0; vertical-align: top; }
        
        .totals table { width: 100%; border-collapse: collapse; margin-top: 5px; }
        .totals td { padding: 3px 0; }
        
        .btn-print {
            display: block;
            width: 100%;
            padding: 12px;
            background: #000;
            color: #fff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-family: inherit;
            font-weight: bold;
            font-size: 14px;
            margin-top: 30px;
            text-transform: uppercase;
        }
        .btn-print:hover { background: #333; }

        @media print {
            .no-print { display: none !important; }
            body { padding: 0; width: 100%; }
        }
    </style>
</head>
<body onload="window.print(); window.onafterprint = function(){ window.close(); }">
    
    <!-- Branding Header -->
    <div class="text-center header">
        <h1 class="text-xl" style="margin: 0 0 5px 0;">TOKO KOPI</h1>
        <p class="text-sm" style="margin: 0 0 2px 0;">Jl. Kopi Nusantara No. 1</p>
        <p class="text-sm" style="margin: 0;">Telp: 0812-3456-7890</p>
    </div>

    <div class="divider-solid"></div>

    <!-- Order Info -->
    <table style="width: 100%; font-size: 12px;">
        <tr>
            <td class="text-left">No.</td>
            <td class="text-right font-bold">{{ $transaction->invoice_number }}</td>
        </tr>
        <tr>
            <td class="text-left">Tgl.</td>
            <td class="text-right">{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
        </tr>
        <tr>
            <td class="text-left">Kasir</td>
            <td class="text-right">{{ auth()->user()->name ?? 'System' }}</td>
        </tr>
        @if($transaction->customer_name)
        <tr>
            <td class="text-left">Plgn</td>
            <td class="text-right font-bold">{{ $transaction->customer_name }}</td>
        </tr>
        @endif
        <tr>
            <td class="text-left">Tipe</td>
            <td class="text-right font-bold uppercase">{{ $transaction->order_type ?? 'DINE-IN' }} @if($transaction->order_type === 'dine-in' && $transaction->table_number) (Meja: {{ $transaction->table_number }}) @endif</td>
        </tr>
    </table>

    <div class="divider"></div>

    <!-- Items -->
    <div class="items">
        <table>
            @php $subtotal = 0; @endphp
            @foreach($transaction->details as $detail)
            @php $subtotal += $detail->subtotal; @endphp
            <tr>
                <td colspan="2" class="font-bold">{{ $detail->product->name }}</td>
            </tr>
            @if($detail->notes)
            <tr>
                <td colspan="2" class="text-sm" style="color: #444; padding-left: 10px;">> Catatan: {{ $detail->notes }}</td>
            </tr>
            @endif
            <tr>
                <td style="padding-left: 10px;">{{ $detail->quantity }} x {{ number_format($detail->price_at_transaction, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($detail->subtotal, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </table>
    </div>

    <div class="divider"></div>

    <!-- Totals -->
    <div class="totals">
        <table>
            <tr>
                <td>Subtotal</td>
                <td class="text-right">{{ number_format($subtotal, 0, ',', '.') }}</td>
            </tr>
            @if($transaction->discount_amount > 0)
            <tr>
                <td>Diskon</td>
                <td class="text-right">-{{ number_format($transaction->discount_amount, 0, ',', '.') }}</td>
            </tr>
            @endif
            @if($transaction->tax_amount > 0)
            <tr>
                <td>PPN (11%)</td>
                <td class="text-right">+{{ number_format($transaction->tax_amount, 0, ',', '.') }}</td>
            </tr>
            @endif
            
            <tr><td colspan="2"><div class="divider"></div></td></tr>
            
            <tr class="font-bold text-lg">
                <td style="padding-bottom: 10px;">TOTAL</td>
                <td class="text-right" style="padding-bottom: 10px;">Rp {{ number_format($transaction->total_amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Metode Bayar</td>
                <td class="text-right uppercase font-bold">{{ $transaction->payment_method }}</td>
            </tr>
            @if($transaction->payment_method === 'cash')
            <tr>
                <td>Tunai</td>
                <td class="text-right">{{ number_format($transaction->paid_amount, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td>Kembali</td>
                <td class="text-right font-bold">{{ number_format($transaction->change_amount, 0, ',', '.') }}</td>
            </tr>
            @endif
        </table>
    </div>

    <div class="divider-solid"></div>

    <!-- Footer -->
    <div class="text-center" style="margin-top: 15px;">
        <p class="text-lg font-bold" style="margin: 0 0 5px 0;">Terima Kasih!</p>
        <p class="text-sm" style="margin: 0;">Silakan berkunjung kembali</p>
        <p class="text-sm" style="margin: 5px 0 0 0;">Follow IG: @tokokopi</p>
    </div>

    <!-- Action Button -->
    <button class="no-print btn-print" onclick="window.print()">Cetak Ulang Struk</button>
</body>
</html>
