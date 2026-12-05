<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <title>Laporan Data Produk — {{ config('company.name') }}</title>
    <style>
        @page { margin: 28px 36px 40px 36px; }
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #111; }

        /* Kop surat */
        .kop { width: 100%; border-collapse: collapse; border-bottom: 3px double #111; margin-bottom: 14px; }
        .kop td { padding: 0 0 10px 0; vertical-align: middle; }
        .kop .brand { font-size: 22px; font-weight: bold; letter-spacing: 1px; text-transform: uppercase; }
        .kop .tagline { font-size: 10px; color: #444; margin-top: 2px; }
        .kop .contact { text-align: right; font-size: 9px; color: #333; line-height: 1.5; }

        h1 { font-size: 14px; text-align: center; margin: 6px 0 2px 0; text-transform: uppercase; letter-spacing: .5px; }
        .sub { text-align: center; font-size: 9px; color: #444; margin-bottom: 12px; }

        table.data { width: 100%; border-collapse: collapse; }
        table.data th { background: #222; color: #fff; padding: 6px 5px; font-size: 9px; text-align: left; border: 1px solid #222; }
        table.data td { padding: 5px; border: 1px solid #999; vertical-align: top; }
        table.data tr:nth-child(even) td { background: #f3f3f3; }
        .c { text-align: center; }
        .r { text-align: right; }
        .muted { color: #555; font-size: 9px; }

        .summary { margin-top: 12px; width: 100%; border-collapse: collapse; }
        .summary td { padding: 3px 0; font-size: 10px; }

        .sign { margin-top: 28px; width: 100%; border-collapse: collapse; }
        .sign td { width: 50%; font-size: 10px; vertical-align: top; }
        .sign .box { text-align: center; width: 200px; float: right; }
    </style>
</head>
<body>

    {{-- KOP USAHA --}}
    <table class="kop">
        <tr>
            <td style="width:58%;">
                <div class="brand">{{ config('company.name') }}</div>
                <div class="tagline">{{ config('company.tagline') }}</div>
            </td>
            <td class="contact">
                {{ config('company.address') }}<br>
                WhatsApp: {{ config('company.whatsapp_display') }}<br>
                Email: {{ config('company.email') }}
            </td>
        </tr>
    </table>

    <h1>Laporan Data Produk Thrift</h1>
    <div class="sub">
        @if ($categoryLabel) Kategori: {{ $categoryLabel }} &nbsp;|&nbsp; @endif
        Dicetak pada {{ $printedAt->translatedFormat('d F Y, H:i') }} WIB
        @if ($printedBy) &nbsp;|&nbsp; Oleh: {{ $printedBy }} @endif
    </div>

    <table class="data">
        <thead>
            <tr>
                <th class="c" style="width:4%;">No</th>
                <th style="width:25%;">Nama Produk</th>
                <th style="width:16%;">Kategori</th>
                <th style="width:14%;">Ukuran</th>
                <th class="c" style="width:8%;">Grade</th>
                <th class="r" style="width:15%;">Harga</th>
                <th class="c" style="width:10%;">Pilihan</th>
            </tr>
        </thead>
        <tbody>
        @forelse ($products as $i => $product)
            <tr>
                <td class="c">{{ $i + 1 }}</td>
                <td>
                    <strong>{{ $product->name }}</strong><br>
                    <span class="muted">{{ $product->summary }}</span>
                </td>
                <td>{{ $product->category_label }}</td>
                <td>{{ $product->size }}</td>
                <td class="c">{{ $product->grade }}</td>
                <td class="r">{{ $product->price_label }}</td>
                <td class="c">{{ $product->is_featured ? 'Ya' : '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="7" class="c" style="padding:16px;">Tidak ada data produk.</td></tr>
        @endforelse
        </tbody>
    </table>

    <table class="summary">
        <tr><td style="width:25%;">Total produk</td><td>: <strong>{{ $products->count() }}</strong> item</td></tr>
        <tr><td>Total nilai stok</td><td>: <strong>Rp {{ number_format($products->sum('price'), 0, ',', '.') }}</strong></td></tr>
    </table>

    <table class="sign">
        <tr>
            <td></td>
            <td>
                <div class="box">
                    {{ $printedAt->translatedFormat('d F Y') }}<br>
                    Admin {{ config('company.name') }}
                    <br><br><br><br>
                    <strong>{{ $printedBy ?? '..............................' }}</strong>
                </div>
            </td>
        </tr>
    </table>

</body>
</html>
