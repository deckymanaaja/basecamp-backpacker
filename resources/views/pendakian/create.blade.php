<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Formulir Pendaftaran Pendakian</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>

    <style>
        body {
            background: linear-gradient(135deg, #e9ecef 0%, #f8f9fa 100%);
            padding: 40px 0;
        }
        .form-container {
            max-width: 800px;
            width: 100%;
            margin: 0 auto;
            padding: 45px;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            background-color: white;
        }
        .form-header {
            font-weight: 800;
            margin-bottom: 5px;
            color: #212529;
        }
        .section-title {
            font-weight: 700;
            color: #007bff;
            border-left: 4px solid #007bff;
            padding-left: 15px;
            margin-top: 30px;
            margin-bottom: 20px;
        }
        .member-card {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            border: 1px solid #e9ecef;
        }
    </style>
</head>
<body>

<div class="form-container">

    <div class="text-center mb-4">
        <h2 class="form-header">⛰️ Pendaftaran Online Pendakian</h2>
    </div>

    {{-- ALERT --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pendakian.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- SECTION 1 --}}
        <h5 class="section-title">1. Jenis Pendaftaran</h5>
        <div class="mb-4">
            <label class="form-label fw-bold">Saya Mendaftar Sebagai:</label>
            <select class="form-select form-select-lg" name="regType" required>
                <option value="group" selected>Kelompok (Minimal 3 Orang)</option>
            </select>
            <div class="text-danger small mt-1">* Minimal 3 orang wajib mendaftar</div>
        </div>

        {{-- SECTION 2 --}}
        <h5 class="section-title">2. Data Ketua Tim (Wajib)</h5>

        <div class="mb-3">
            <label class="form-label">Nama Lengkap Ketua Tim</label>
            <input type="text" class="form-control" name="namaLengkap" value="{{ old('namaLengkap') }}" required>
        </div>

        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Umur</label>
                <input type="number" class="form-control" name="umur" min="17" value="{{ old('umur') }}" required>
                <div class="text-danger small">* Minimal umur 17 tahun</div>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Jenis Kelamin</label>
                <select class="form-select" name="jenisKelamin" required>
                    <option value="">Pilih...</option>
                    <option value="Laki-laki" @selected(old('jenisKelamin')=='Laki-laki')>Laki-laki</option>
                    <option value="Perempuan" @selected(old('jenisKelamin')=='Perempuan')>Perempuan</option>
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Kontak (WA/Telp)</label>
                <input type="tel" class="form-control" name="kontak" value="{{ old('kontak') }}" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Kontak Darurat</label>
            <input type="tel" class="form-control" name="kontakDarurat" value="{{ old('kontakDarurat') }}" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Jenis Identitas</label>
            <select class="form-select" name="jenisIdentitas" required>
                <option value="">Pilih...</option>
                <option value="KTP">KTP</option>
                <option value="SIM">SIM</option>
                <option value="Kartu Pelajar">Kartu Pelajar</option>
                <option value="Paspor">Paspor</option>
            </select>
        </div>

        {{-- SECTION 3 --}}
        <h5 class="section-title">3. Data Anggota Kelompok</h5>

        <div class="mb-3">
            <label class="form-label">Jumlah Anggota Lain</label>
            <input type="number" class="form-control" id="memberCount" name="memberCount"
                   min="2" max="14" value="{{ old('memberCount', 2) }}"
                   onchange="generateMemberForms()" required>
        </div>

        <div id="memberFormsContainer"></div>

        {{-- SECTION 4 --}}
        <h5 class="section-title">4. Dokumen & Jadwal</h5>

        <div class="row">
            <div class="col-md-6 mb-4">
                <label class="form-label">Tanggal Mulai Pendakian</label>
                <input type="date" class="form-control" id="startDate"
                       name="tanggalPendakianMulai"
                       value="{{ old('tanggalPendakianMulai') }}"
                       onchange="validateDuration()" required>
            </div>
            <div class="col-md-6 mb-4">
                <label class="form-label">Tanggal Selesai Pendakian</label>
                <input type="date" class="form-control" id="endDate"
                       name="tanggalPendakianSelesai"
                       value="{{ old('tanggalPendakianSelesai') }}"
                       onchange="validateDuration()" required>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Unggah Identitas (ZIP/RAR)</label>
            <input class="form-control" type="file" name="fotoKtp" required>
        </div>

        <div class="mb-4">
            <label class="form-label">Unggah Surat Keterangan Sehat</label>
            <input class="form-control" type="file" name="suratSehat" required>
        </div>

        <button type="submit" class="btn btn-success w-100 btn-lg">
            SUBMIT PENDAFTARAN
        </button>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    generateMemberForms();
});

function generateMemberForms() {
    const count = document.getElementById('memberCount').value || 0;
    const container = document.getElementById('memberFormsContainer');
    let html = '';

    for (let i = 1; i <= count; i++) {
        html += `
        <div class="member-card">
            <h6>Anggota #${i}</h6>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="member_name_${i}" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Umur</label>
                    <input type="number" min="17" class="form-control" name="member_age_${i}" required>
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label">Jenis Kelamin</label>
                    <select class="form-select" name="member_gender_${i}" required>
                        <option value="">Pilih...</option>
                        <option value="Laki-laki">Laki-laki</option>
                        <option value="Perempuan">Perempuan</option>
                    </select>
                </div>
            </div>
        </div>`;
    }

    container.innerHTML = html;
}

function validateDuration() {
    const start = new Date(document.getElementById('startDate').value);
    const end = new Date(document.getElementById('endDate').value);

    if (!start || !end) return;

    const diff = (end - start) / (1000 * 60 * 60 * 24);
    if (diff > 2) {
        alert('Durasi pendakian maksimal 2 hari 1 malam.');
        document.getElementById('endDate').value = '';
    }
}
</script>

</body>
</html>
