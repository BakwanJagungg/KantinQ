@extends('seller.seller-layout.layout-seller')

@section('content')
<div class="row">
    <div class="col-md-12">
        <h3 class="title-5 m-b-35">Profil Toko</h3>
        
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li><i class="fa-solid fa-triangle-exclamation me-2"></i>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
    </div>
</div>

<div class="row row-tight">
    <div class="col-lg-4 m-b-30">
        <section class="card text-center py-4 shadow-sm" style="border: none; border-radius: 8px;">
            <div class="profile-avatar m-b-20 d-flex justify-content-center">
                @if($seller->foto_profil)
                    <img src="{{ asset('storage/' . $seller->foto_profil) }}" alt="Avatar Toko" style="width: 140px; height: 140px; object-fit: cover; border-radius: 50%; border: 4px solid #DC3545; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                @else
                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center mx-auto" style="width: 140px; height: 140px; border-radius: 50%; font-size: 50px; border: 4px solid #DC3545; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                        <i class="fa-solid fa-shop"></i>
                    </div>
                @endif
            </div>
            <h4 class="m-b-5"><strong>{{ $seller->nama_toko ?? 'Nama Toko Belum Diatur' }}</strong></h4>
            <p class="text-muted small m-b-10">{{ $seller->email }}</p>
            
            <p class="text-muted small m-b-15">{{ $seller->nomor_hp ?? '-' }}</p>
            
            @php
                $dbStatus = $seller->is_open ?? 0;
                $isBuka = in_array(strtolower((string)$dbStatus), ['buka', '1', 'aktif', 'open']);
            @endphp
            <span class="badge {{ $isBuka ? 'bg-success' : 'bg-danger' }} text-white px-3 py-2" style="border-radius: 20px; font-size: 14px;">
                <i class="fa-solid {{ $isBuka ? 'fa-door-open' : 'fa-door-closed' }} me-1"></i> Toko {{ $isBuka ? 'Buka' : 'Tutup' }}
            </span>
        </section>
    </div>

    <div class="col-lg-8">
        <section class="card shadow-sm" style="border: none; border-radius: 8px;">
            <div class="card-header d-flex justify-content-between align-items-center" style="background-color: #fff; border-bottom: 1px solid #f2f2f2; padding: 20px 25px;">
                <h4 class="card-title mb-0" style="font-weight: 600; color: #333;">Pengaturan Informasi Toko</h4>
                
                <div class="d-flex gap-2">
                    <button type="button" id="btnEditProfil" onclick="aktifkanModeEdit()" class="btn btn-warning text-white" style="border-radius: 6px; padding: 8px 20px; font-weight: 600; cursor: pointer;">
                        <i class="fa-solid fa-pen-to-square me-2"></i> Edit Profil
                    </button>

                    <button type="button" id="btnBatal" onclick="matikanModeEdit()" class="btn btn-secondary d-none" style="border-radius: 6px; padding: 8px 20px; font-weight: 600; cursor: pointer;">
                        Batal
                    </button>

                    <button type="button" id="btnSimpan" onclick="document.getElementById('formProfilToko').submit();" class="btn btn-primary d-none" style="background-color: #DC3545; border-color: #DC3545; border-radius: 6px; padding: 8px 20px; font-weight: 600; cursor: pointer;">
                        <i class="fa-solid fa-floppy-disk me-2"></i> Simpan Perubahan
                    </button>
                </div>
            </div>
            
            <div class="card-body p-4">
                <form id="formProfilToko" action="{{ route('profil-seller.update') }}" method="POST" enctype="multipart/form-data" novalidate>
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="nama_toko" class="form-label" style="font-weight: 500;">Nama Toko</label>
                        <input type="text" id="nama_toko" name="nama_toko" value="{{ old('nama_toko', $seller->nama_toko) }}" class="form-control" style="border-radius: 6px; padding: 10px 15px; background-color: #f8f9fa;" readonly required>
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label" style="font-weight: 500;">Email Toko</label>
                        <input type="email" id="email" name="email" value="{{ $seller->email }}" class="form-control" readonly style="background-color: #f8f9fa; border-radius: 6px; padding: 10px 15px; cursor: not-allowed;">
                        <small class="form-text text-muted mt-1"><i class="fa-solid fa-circle-info me-1"></i> Email utama akun seller tidak dapat diubah.</small>
                    </div>

                    <div class="mb-4">
                        <label for="nomor_hp" class="form-label" style="font-weight: 500;">Nomor WhatsApp / HP Toko</label>
                        <input type="text" id="nomor_hp" name="nomor_hp" value="{{ old('nomor_hp', $seller->nomor_hp) }}" class="form-control" style="border-radius: 6px; padding: 10px 15px; background-color: #f8f9fa;" readonly required>
                    </div>

                    <div class="mb-4">
                        <label for="deskripsi_toko" class="form-label" style="font-weight: 500;">Deskripsi Toko</label>
                        <textarea id="deskripsi_toko" name="deskripsi_toko" class="form-control" rows="3" style="border-radius: 6px; padding: 10px 15px; background-color: #f8f9fa;" readonly>{{ old('deskripsi_toko', $seller->deskripsi_toko) }}</textarea>
                    </div>

                    <div id="containerFoto" class="mb-4 d-none">
                        <label for="foto_toko" class="form-label" style="font-weight: 500;">Ganti Foto Toko</label>
                        <input type="file" id="foto_toko" name="foto_toko" class="form-control" style="border-radius: 6px;">
                        <small class="form-text text-muted mt-1">Format: JPG, JPEG, PNG. Maksimal 2MB.</small>
                    </div>
                </form>
            </div>
        </section>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function aktifkanModeEdit() {
        document.getElementById('nama_toko').removeAttribute('readonly');
        document.getElementById('nomor_hp').removeAttribute('readonly');
        document.getElementById('deskripsi_toko').removeAttribute('readonly');
        
        document.getElementById('nama_toko').style.backgroundColor = '#ffffff';
        document.getElementById('nomor_hp').style.backgroundColor = '#ffffff';
        document.getElementById('deskripsi_toko').style.backgroundColor = '#ffffff';
        
        document.getElementById('containerFoto').classList.remove('d-none');
        
        document.getElementById('btnEditProfil').classList.add('d-none');
        document.getElementById('btnBatal').classList.remove('d-none');
        document.getElementById('btnSimpan').classList.remove('d-none');
    }

    function matikanModeEdit() {
        document.getElementById('nama_toko').setAttribute('readonly', true);
        document.getElementById('nomor_hp').setAttribute('readonly', true);
        document.getElementById('deskripsi_toko').setAttribute('readonly', true);
        
        document.getElementById('nama_toko').style.backgroundColor = '#f8f9fa';
        document.getElementById('nomor_hp').style.backgroundColor = '#f8f9fa';
        document.getElementById('deskripsi_toko').style.backgroundColor = '#f8f9fa';
        
        document.getElementById('containerFoto').classList.add('d-none');
        
        document.getElementById('btnEditProfil').classList.remove('d-none');
        document.getElementById('btnBatal').classList.add('d-none');
        document.getElementById('btnSimpan').classList.add('d-none');
        
        document.getElementById('nama_toko').value = "{{ $seller->nama_toko }}";
        document.getElementById('nomor_hp').value = "{{ $seller->nomor_hp }}";
        document.getElementById('deskripsi_toko').value = "{{ $seller->deskripsi_toko }}";
    }

    @if(session('success'))
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: 'success',
                title: 'Profil Berhasil Diperbarui!',
                text: "{{ session('success') }}",
                confirmButtonColor: '#DC3545',
                timer: 3500,
                timerProgressBar: true
            });
        });
    @endif
</script>
@endsection