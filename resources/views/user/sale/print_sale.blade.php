<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <title>فاتورة رقم {{ $invoice->invoice_number ?? '' }}</title>
    <style>
        body {
            font-family: 'Tahoma', sans-serif;
            font-size: 13px;
            width: 80mm;
            margin: 0 auto;
            text-align: center;
        }
        .invoice-box {
            border: 1px dashed #888;
            padding: 10px;
        }
        .header {
            font-weight: bold;
            font-size: 15px;
            margin-bottom: 5px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 5px 0;
        }
        td {
            padding: 3px 0;
            font-size: 13px;
        }
        .footer {
            border-top: 1px dashed #aaa;
            margin-top: 10px;
            padding-top: 5px;
            font-size: 12px;
        }
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div class="header">
            {{ auth()->user()->name ?? 'اسم المستخدم' }}
        </div>
        <small>فاتورة رقم: {{ $invoice->invoice_number ?? '' }}</small><br>
        <small>التاريخ: {{ $invoice->created_at->format('Y-m-d H:i') }}</small>

        @if(!empty($invoice->account->name))
            <div style="margin-top:8px;">
                <strong>الزبون:</strong> {{ $invoice->account->name ?? '-' }}
            </div>
        @endif

        <table dir="rtl">
            <tr>
                <td>  الإجمالي:</td>
                <td>{{ number_format($invoice->total_amount, 2) }}</td>
            </tr>
            <tr>
                <td>  المدفوع:</td>
                <td>{{ number_format($invoice->paid_amount, 2) }}</td>
            </tr>
            <tr>
                @php
                    $pay_type = match ($invoice->type) {
                        'bank'      => '  بنكي ',
                        'cash'      => '  نقداً ',
                        default     => '',
                    };
                @endphp
                <td>  طريقة الدفع:</td>
                <td>{{ $invoice->pay_type ?? 'نقداً' }}</td>
            </tr>
            @if(!empty($invoice->notes))
            <tr>
                <td> ملاحظات:</td>
                <td>{{ $invoice->notes }}</td>
            </tr>
            @endif
        </table>

        <div class="footer">
            <p>شكراً لتعاملكم معنا  </p>
        </div>
    </div>
</body>
<script>
window.onload = function() {
    window.print();
    setTimeout(() => window.close(), 1500);
}
</script>
</html>
