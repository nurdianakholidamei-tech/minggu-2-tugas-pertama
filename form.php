<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pemesanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h3 class="card-title mb-0">Form Pemesanan</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            
                            <div class="mb-3">
                                <label class="form-label">Nama Pemesan</label>
                                <input type="text" name="nama" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Menu Pesanan</label>
                                <input type="text" name="menu" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Jumlah Pesanan</label>
                                <input type="number" name="jumlah" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Alamat Pengiriman</label>
                                <textarea name="alamat" class="form-control" rows="3" required></textarea>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">No. HP</label>
                                <input type="text" name="hp" class="form-control" required>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Buat Pesanan
                            </button>
                            <a href="belajar.php" class="btn btn-primary mt-3">Kembali ke Awal</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
