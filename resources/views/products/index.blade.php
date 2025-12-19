<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f5f5f5;
            padding: 20px 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container-wrapper {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 15px;
        }
        .page-header {
            margin-bottom: 30px;
        }
        .page-header h1 {
            color: #222;
            font-weight: 800;
            margin-bottom: 22px;
            font-size: 48px;
            letter-spacing: -1px;
        }
        .btn-add {
            background: linear-gradient(135deg, #0d6efd 0%, #0056b3 100%);
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            margin-bottom: 20px;
        }
        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(13, 110, 253, 0.4);
            color: white;
        }
        .alert {
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .table-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }
        .table {
            margin-bottom: 0;
        }
        .table thead {
            background: #343a40;
            color: white;
        }
        .table thead th {
            padding: 15px;
            font-weight: 600;
            border: none;
            font-size: 14px;
        }
        .table tbody td {
            padding: 15px;
            vertical-align: middle;
            border-color: #e0e0e0;
            font-size: 15px;
        }
        .table tbody tr {
            transition: background-color 0.2s ease;
        }
        .table tbody tr:hover {
            background-color: #f9f9f9;
        }
        .btn-edit {
            background: #ffc107;
            color: #333;
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            font-size: 14px;
            transition: all 0.15s ease;
            display: inline-block;
            margin-right: 8px;
        }
        .btn-edit:hover {
            background: #ffb300;
            color: #333;
            transform: translateY(-1px);
        }
        .btn-delete {
            background: #dc3545;
            color: white;
            padding: 8px 12px;
            border: none;
            border-radius: 6px;
            font-weight: 600;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.15s ease;
        }
        .btn-delete:hover {
            background: #c82333;
            transform: translateY(-1px);
        }
        .price-format {
            font-weight: 600;
            color: #dc3545;
        }
        .category-badge {
            display: inline-block;
            background: #e9ecef;
            color: #495057;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 500;
        }
        .empty-state {
            padding: 40px;
            text-align: center;
            color: #999;
        }
        .empty-state p {
            font-size: 16px;
            margin: 0;
        }
    </style>
</head>
<body>
    <div class="container-wrapper">
        <div class="page-header">
            <h1>🛒 Daftar Produk</h1>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                ✅ {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <a href="{{ route('products.create') }}" class="btn-add">➕ Tambah Produk</a>

        <div class="table-container">
            @if($products->isEmpty())
                <div class="empty-state">
                    <p>📭 Tidak ada produk. <a href="{{ route('products.create') }}">Tambah produk sekarang</a></p>
                </div>
            @else
                <table class="table">
                    <thead>
                        <tr>
                            <th width="5%">#</th>
                            <th width="18%">Nama Produk</th>
                            <th width="25%">Deskripsi</th>
                            <th width="15%">Harga</th>
                            <th width="15%">Kategori</th>
                            <th width="22%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($products as $key => $product)
                            <tr>
                                <td><strong>{{ $key + 1 }}</strong></td>
                                <td><strong>{{ $product->name }}</strong></td>
                                <td>{{ $product->description ?? '-' }}</td>
                                <td class="price-format">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                <td><span class="category-badge">{{ $product->category->name }}</span></td>
                                <td>
                                    <a href="{{ route('products.edit', $product->id) }}" class="btn-edit">✏️ Edit</a>
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-delete" onclick="return confirm('Yakin ingin menghapus produk ini?')">🗑️ Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>