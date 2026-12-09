
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard FINTRACK</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <span class="navbar-brand fw-bold">FINTRACK</span>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn btn-light btn-sm">Logout</button>
            </form>
        </div>
    </nav>

    <!-- Konten Dashboard -->
    <div class="container mt-5">

        <div class="card shadow-sm">
            <div class="card-body">
                <h3>
                    Selamat Datang,
                    {{ auth()->user()->name }}!
                </h3>

                <p class="text-muted">
                    Selamat datang di aplikasi FINTRACK.
                </p>

                <hr>

                <h5>Pengelolaan Keuangan Pribadi</h5>

                <p>
                    FINTRACK membantu kamu mencatat pemasukan,
                    pengeluaran, dan mengatur anggaran keuangan.
                </p>
            </div>
        </div>

        <!-- Ringkasan Keuangan -->
        <div class="row mt-4">

            <div class="col-md-4 mb-3">
                <div class="card shadow-sm border-success">
                    <div class="card-body">
                        <h6>Total Pemasukan</h6>
                        <h4 class="text-success">Rp0</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card shadow-sm border-danger">
                    <div class="card-body">
                        <h6>Total Pengeluaran</h6>
                        <h4 class="text-danger">Rp0</h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-3">
                <div class="card shadow-sm border-primary">
                    <div class="card-body">
                        <h6>Sisa Saldo</h6>
                        <h4 class="text-primary">Rp0</h4>
                    </div>
                </div>
            </div>

        </div>

        <div class="alert alert-info mt-3">
            Selamat menggunakan FINTRACK!
            Fitur transaksi dan laporan keuangan akan kita buat
            pada tahap berikutnya.
        </div>

    </div>

</body>
</html>
