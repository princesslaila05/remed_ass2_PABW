<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Lokasi Sensor - SmartFlood</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .container {
            padding: 40px 15px;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
            animation: fadeIn 0.5s;
        }
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 20px;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 10px 25px;
            border-radius: 25px;
            transition: transform 0.2s;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }
        .table thead {
            background: #f8f9fa;
        }
        .badge {
            padding: 8px 15px;
            border-radius: 20px;
        }
        .modal-content {
            border-radius: 15px;
        }
    </style>
</head>
<body>

<div class="container">
    <!-- Header -->
    <div class="text-center text-white mb-4">
        <h1><i class="fas fa-map-marker-alt"></i> Kelola Lokasi Sensor</h1>
        <p>Manajemen Lokasi Sensor Banjir - SmartFlood Kabupaten Bandung</p>
        <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <!-- Card Utama -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-list"></i> Daftar Lokasi Sensor</h5>
            <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fas fa-plus"></i> Tambah Lokasi
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover" id="tabelLokasi">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="25%">Nama Lokasi</th>
                            <th width="20%">Kecamatan</th>
                            <th width="35%">Deskripsi</th>
                            <th width="15%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="dataLokasi">
                        @forelse($lokasis as $index => $lokasi)
                        <tr id="row-{{ $lokasi->id }}">
                            <td>{{ $index + 1 }}</td>
                            <td><strong>{{ $lokasi->nama_lokasi }}</strong></td>
                            <td><span class="badge bg-info">{{ $lokasi->kecamatan }}</span></td>
                            <td>{{ $lokasi->deskripsi ?? '-' }}</td>
                            <td class="text-center">
                                <button class="btn btn-warning btn-sm" onclick="editLokasi({{ $lokasi->id }})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="hapusLokasi({{ $lokasi->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted">Belum ada data lokasi sensor</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-plus-circle"></i> Tambah Lokasi Sensor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formTambah">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Lokasi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="nama_lokasi" required placeholder="Contoh: Sungai Citarum">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kecamatan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="kecamatan" required placeholder="Contoh: Dayeuhkolot">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="deskripsi" rows="3" placeholder="Deskripsi lokasi (opsional)"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Lokasi Sensor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEdit">
                <input type="hidden" id="edit_id" name="id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Nama Lokasi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_nama_lokasi" name="nama_lokasi" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kecamatan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="edit_kecamatan" name="kecamatan" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="edit_deskripsi" name="deskripsi" rows="3"></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// Setup CSRF Token untuk AJAX
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
    }
});

// 1️⃣ TAMBAH LOKASI
$('#formTambah').submit(function(e) {
    e.preventDefault();
    
    $.ajax({
        url: "{{ route('lokasi-sensor.store') }}",
        type: "POST",
        data: $(this).serialize(),
        success: function(response) {
            $('#modalTambah').modal('hide');
            $('#formTambah')[0].reset();
            
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: response.success,
                timer: 2000,
                showConfirmButton: false
            });
            
            setTimeout(() => location.reload(), 2000);
        },
        error: function(xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Terjadi kesalahan saat menyimpan data'
            });
        }
    });
});

// 2️⃣ EDIT LOKASI (Ambil Data)
function editLokasi(id) {
    $.ajax({
        url: `/lokasi-sensor/${id}/edit`,
        type: "GET",
        success: function(data) {
            $('#edit_id').val(data.id);
            $('#edit_nama_lokasi').val(data.nama_lokasi);
            $('#edit_kecamatan').val(data.kecamatan);
            $('#edit_deskripsi').val(data.deskripsi);
            $('#modalEdit').modal('show');
        }
    });
}

// 3️⃣ UPDATE LOKASI
$('#formEdit').submit(function(e) {
    e.preventDefault();
    const id = $('#edit_id').val();
    
    $.ajax({
        url: `/lokasi-sensor/${id}`,
        type: "PUT",
        data: $(this).serialize(),
        success: function(response) {
            $('#modalEdit').modal('hide');
            
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: response.success,
                timer: 2000,
                showConfirmButton: false
            });
            
            setTimeout(() => location.reload(), 2000);
        },
        error: function(xhr) {
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: 'Terjadi kesalahan saat update data'
            });
        }
    });
});

// 4️⃣ HAPUS LOKASI
function hapusLokasi(id) {
    Swal.fire({
        title: 'Yakin ingin menghapus?',
        text: "Data yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/lokasi-sensor/${id}`,
                type: "DELETE",
                success: function(response) {
                    $(`#row-${id}`).fadeOut(500, function() {
                        $(this).remove();
                    });
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Terhapus!',
                        text: response.success,
                        timer: 2000,
                        showConfirmButton: false
                    });
                },
                error: function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan saat menghapus data'
                    });
                }
            });
        }
    });
}
</script>

</body>
</html>