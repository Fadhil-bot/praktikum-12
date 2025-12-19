<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .detail-container {
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            max-width: 600px;
            width: 100%;
        }
        .detail-container h2 {
            margin-bottom: 30px;
            color: #333;
            font-weight: 700;
        }
        .detail-item {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 15px;
            border-left: 4px solid #667eea;
        }
        .detail-item label {
            font-weight: 600;
            color: #666;
            font-size: 13px;
            margin-bottom: 5px;
            display: block;
        }
        .detail-item .value {
            color: #333;
            font-size: 18px;
            font-weight: 500;
        }
        .btn-back {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
            margin-top: 20px;
        }
        .btn-back:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
            color: white;
        }
    </style>
</head>
<body>
    <div class="detail-container">
        <h2>📋 Detail Produk</h2>

        <div class="detail-item">
            <label>ID Produk</label>
            <div class="value">{{ $product->id }}</div>
        </div>

        <div class="detail-item">
            <label>Nama Produk</label>
            <div class="value">{{ $product->name }}</div>
        </div>

        <div class="detail-item">
            <label>Deskripsi</label>
            <div class="value">{{ $product->description ?? '-' }}</div>
        </div>

        <div class="detail-item">
            <label>Harga</label>
            <div class="value">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
        </div>

        <div class="detail-item">
            <label>Kategori</label>
            <div class="value">{{ $product->category->name }}</div>
        </div>

        <div class="detail-item">
            <label>Dibuat Pada</label>
            <div class="value">{{ $product->created_at->format('d/m/Y H:i:s') }}</div>
        </div>

        <div class="detail-item">
            <label>Diperbarui Pada</label>
            <div class="value">{{ $product->updated_at->format('d/m/Y H:i:s') }}</div>
        </div>

        <a href="{{ route('products.index') }}" class="btn-back">← Kembali ke Daftar</a>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
