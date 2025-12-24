<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - SmartFlood</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <div class="text-center text-white mb-4">
            <h1><i class="fas fa-tachometer-alt"></i> Dashboard Admin</h1>
            <p>SmartFlood Kabupaten Bandung</p>
        </div>

        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <div class="card text-white bg-primary">
                    <div class="card-body text-center">
                        <i class="fas fa-map-marker-alt fa-3x mb-3"></i>
                        <h3>{{ \App\Models\LokasiSensor::count() }}</h3>
                        <p>Total Lokasi Sensor</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-success">
                    <div class="card-body text-center">
                        <i class="fas fa-file-alt fa-3x mb-3"></i>
                        <h3>{{ \App\Models\Laporan::count() }}</h3>
                        <p>Total Laporan</p>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-white bg-warning">
                    <div class="card-body text-center">
                        <i class="fas fa-users fa-3x mb-3"></i>
                        <h3>{{ \App\Models\User::where('role', 'user')->count() }}</h3>
                        <p>Total User</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-header bg-dark text-white">
                <h5><i class="fas fa-user-shield"></i> Selamat Datang, {{ auth()->user()->name }}</h5>
            </div>
            <div class="card-body">
                <p>Anda login sebagai <strong>Administrator</strong></p>
                <a href="{{ route('lokasi-sensor.index') }}" class="btn btn-primary">
                    <i class="fas fa-map-marker-alt"></i> Kelola Lokasi Sensor
                </a>
                <a href="{{ route('laporan.index') }}" class="btn btn-success">
                    <i class="fas fa-file-alt"></i> Lihat Semua Laporan
                </a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>