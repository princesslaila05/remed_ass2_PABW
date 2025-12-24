<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Kelola Laporan - SmartFlood</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 15px 15px 0 0 !important;
            padding: 20px;
        }
    </style>
</head>
<body>

<div class="container py-4">
    <div class="text-center text-white mb-4">
        <h1><i class="fas fa-file-alt"></i> Kelola Laporan Banjir</h1>
        <p>Manajemen Laporan Banjir - SmartFlood Kabupaten Bandung</p>
        <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm">
            <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h5><i class="fas fa-list"></i> Daftar Laporan</h5>
            <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="fas fa-plus"></i> Tambah Laporan
            </button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Lokasi</th>
                            <th>Ketinggian (cm)</th>
                            <th>Status</th>
                            <th>Deskripsi</th>
                            <th>Foto Bukti</th>
                            <th>Pelapor</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($laporans as $i => $lap)
                        <tr id="row-{{ $lap->id }}">
                            <td>{{ $i+1 }}</td>
                            <td>{{ $lap->lokasiSensor->nama_lokasi }}</td>
                            <td><strong>{{ $lap->ketinggian_air }} cm</strong></td>
                            <td>
                                <span class="badge bg-{{ $lap->status_risiko == 'Bahaya' ? 'danger' : ($lap->status_risiko == 'Waspada' ? 'warning' : 'success') }}">
                                    {{ $lap->status_risiko }}
                                </span>
                            </td>
                            <td>{{ Str::limit($lap->deskripsi, 40) }}</td>
                            <td>
                                @if($lap->foto_bukti)
                                <a href="{{ asset('storage/'.$lap->foto_bukti) }}" target="_blank" class="btn btn-sm btn-info">
                                    <i class="fas fa-image"></i> Lihat
                                </a>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>{{ $lap->user->name }}</td>
                            <td>
                                @if(auth()->user()->role == 'admin' || $lap->user_id == auth()->id())
                                <button class="btn btn-warning btn-sm" onclick="editLaporan({{ $lap->id }})">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-danger btn-sm" onclick="hapusLaporan({{ $lap->id }})">
                                    <i class="fas fa-trash"></i>
                                </button>
                                @else
                                <span class="text-muted">-</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">Belum ada laporan</td>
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
                <h5 class="modal-title"><i class="fas fa-plus-circle"></i> Tambah Laporan Banjir</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formTambah" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Lokasi Sensor <span class="text-danger">*</span></label>
                        <select name="lokasi_sensor_id" class="form-select" required>
                            <option value="">-- Pilih Lokasi --</option>
                            @foreach($lokasis as $lok)
                            <option value="{{ $lok->id }}">{{ $lok->nama_lokasi }} ({{ $lok->kecamatan }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ketinggian Air (cm) <span class="text-danger">*</span></label>
                        <input type="number" name="ketinggian_air" class="form-control" required placeholder="Contoh: 75" min="0">
                        <small class="text-muted">
                            &lt; 50cm: Aman | 50-99cm: Waspada | ≥100cm: Bahaya
                        </small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi <span class="text-danger">*</span></label>
                        <textarea name="deskripsi" class="form-control" rows="3" required placeholder="Jelaskan kondisi banjir secara detail..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto Bukti (jpg/png/pdf, max 2MB)</label>
                        <input type="file" name="foto_bukti" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                        <small class="text-muted">Format: JPG, PNG, PDF. Maksimal 2MB</small>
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
                <h5 class="modal-title"><i class="fas fa-edit"></i> Edit Laporan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEdit" enctype="multipart/form-data">
                <input type="hidden" id="edit_id">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Lokasi Sensor</label>
                        <select name="lokasi_sensor_id" id="edit_lokasi" class="form-select" required>
                            @foreach($lokasis as $lok)
                            <option value="{{ $lok->id }}">{{ $lok->nama_lokasi }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Ketinggian Air (cm)</label>
                        <input type="number" name="ketinggian_air" id="edit_ketinggian" class="form-control" required min="0">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="3" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Foto Baru (kosongkan jika tidak diganti)</label>
                        <input type="file" name="foto_bukti" class="form-control" accept=".jpg,.jpeg,.png,.pdf">
                        <small class="text-muted" id="edit_foto_lama"></small>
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
$.ajaxSetup({
    headers: {'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')}
});

// TAMBAH
$('#formTambah').submit(function(e) {
    e.preventDefault();
    let formData = new FormData(this);
    
    $.ajax({
        url: "{{ route('laporan.store') }}",
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function(res) {
            $('#modalTambah').modal('hide');
            $('#formTambah')[0].reset();
            Swal.fire('Berhasil!', res.success, 'success');
            setTimeout(() => location.reload(), 1500);
        },
        error: function(xhr) {
            let errors = xhr.responseJSON?.errors;
            let msg = errors ? Object.values(errors).flat().join('\n') : 'Terjadi kesalahan';
            Swal.fire('Gagal!', msg, 'error');
        }
    });
});

// EDIT
function editLaporan(id) {
    $.get(`/laporan/${id}/edit`, function(data) {
        $('#edit_id').val(data.id);
        $('#edit_lokasi').val(data.lokasi_sensor_id);
        $('#edit_ketinggian').val(data.ketinggian_air);
        $('#edit_deskripsi').val(data.deskripsi);
        if(data.foto_bukti) {
            $('#edit_foto_lama').text('Foto saat ini: ' + data.foto_bukti.split('/').pop());
        } else {
            $('#edit_foto_lama').text('');
        }
        $('#modalEdit').modal('show');
    });
}

// UPDATE
$('#formEdit').submit(function(e) {
    e.preventDefault();
    let id = $('#edit_id').val();
    let formData = new FormData(this);
    
    $.ajax({
        url: `/laporan/${id}`,
        type: "POST",
        data: formData,
        processData: false,
        contentType: false,
        success: function(res) {
            $('#modalEdit').modal('hide');
            Swal.fire('Berhasil!', res.success, 'success');
            setTimeout(() => location.reload(), 1500);
        },
        error: function(xhr) {
            Swal.fire('Gagal!', 'Terjadi kesalahan saat update', 'error');
        }
    });
});

// HAPUS
function hapusLaporan(id) {
    Swal.fire({
        title: 'Yakin hapus?',
        text: "Data tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            $.ajax({
                url: `/laporan/${id}`,
                type: "DELETE",
                success: function(res) {
                    $(`#row-${id}`).fadeOut();
                    Swal.fire('Terhapus!', res.success, 'success');
                }
            });
        }
    });
}
</script>

</body>
</html>