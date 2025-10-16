<!DOCTYPE html>
<html>
<head>
    <title>Homepage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container text-center mt-5">
        <h1 class="text-primary">Selamat Datang di Website Laravel!</h1>
        <a href="{{ route('items.index') }}" class="btn btn-success mt-3">Lihat Produk</a>
    </div>
</body>
</html>
