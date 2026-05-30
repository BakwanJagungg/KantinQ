@extends('customer.customer-layout.layout-customer')
@section('title', 'Profil Customer')

@section('styles')
<style>
    .profile-section { padding: 60px 0; }
    .profile-card { background: white; border-radius: 25px; overflow: hidden; box-shadow: 0 5px 25px rgba(0,0,0,0.08); }
    .profile-header { height: 120px; background: linear-gradient(135deg, #ffc107, #ff9800); }
    .profile-body { padding: 40px; margin-top: -70px; position: relative; z-index: 1; }
    .profile-image { width: 140px; height: 140px; border-radius: 50%; object-fit: cover; border: 6px solid white; background: #fff; box-shadow: 0 5px 15px rgba(0,0,0,0.1); }
    .upload-btn { background: #ffc107; color: #590202; border: none; padding: 10px 18px; border-radius: 10px; font-weight: 700; transition: 0.3s; cursor: pointer; display: inline-block; margin-bottom: 0; }
    .upload-btn:hover { background: #e9b200; }
    .form-control { border-radius: 12px; padding: 14px; border: 1px solid #ddd; background: #f8f9fa; }
    .form-control:focus { box-shadow: none; border-color: #ffc107; background: white; }
    .form-label { font-weight: 600; color: #444; margin-bottom: 10px; }
    .save-btn { background: #ffc107; border: none; color: #590202; padding: 14px 30px; border-radius: 12px; font-weight: 700; transition: 0.3s; }
    .save-btn:hover { background: #e9b200; transform: translateY(-2px); }
    .cancel-btn { background: #dc3545; border: none; color: white; padding: 14px 30px; border-radius: 12px; font-weight: 700; text-decoration: none; }
    .small-text { font-size: 13px; color: #777; }
</style>
@endsection

@section('content')
<section class="profile-section">
    <div class="container">

      @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button" data-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li><i class="fa fa-exclamation-triangle me-2"></i>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" aria-label="Close"><span aria-hidden="true">&times;</span></button" data-dismiss="alert" aria-label="Close"></button>
        </div>
      @endif

      <div class="row justify-content-center">
        <div class="col-lg-10">
          <div class="profile-card">
            <div class="profile-header"></div>
            <div class="profile-body">

              <form action="{{ route('profil-customer.update') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="d-flex flex-wrap gap-4 mb-5">
                    <div style="position: relative; z-index: 2;">
                    @if($profile && $profile->foto)
                        <img src="{{ asset($profile->foto) }}" class="profile-image" id="previewImage" alt="Foto Profil">
                    @else
                        <img src="{{ asset('images/foto_profil/default.png') }}" class="profile-image" id="previewImage" alt="Foto Default">
                    @endif
                    </div>

                    <div style="margin-top: 75px;">
                    <h2 class="fw-bold mb-3" style="color: #590202; font-size: 28px; letter-spacing: -0.5px;">
                        Edit Profil Customer
                    </h2>
                    <div class="d-flex gap-2 mb-2">
                        <label class="upload-btn">
                        <i class="fa fa-upload me-1"></i> Upload Foto
                        <input type="file" name="foto" hidden id="uploadImage" accept="image/*">
                        </label>
                    </div>
                    <div class="small-text">Format JPG, PNG, maksimal 2MB</div>
                    </div>
                </div>

                <div class="row">
                  <div class="col-md-6 mb-4">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" name="name" placeholder="Masukkan nama lengkap"
                        value="{{ old('name', $user->name) }}" required>
                  </div>

                  <div class="col-md-6 mb-4">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" placeholder="Masukkan email"
                        value="{{ old('email', $user->email) }}" readonly>
                  </div>

                  <div class="col-md-6 mb-4">
                    <label class="form-label">Nomor Handphone</label>
                    <input type="text" class="form-control" name="nomor_handphone" placeholder="08xxxxxxxxxx"
                        value="{{ old('nomor_handphone', $profile->phone ?? '') }}">
                  </div>

                  <div class="col-md-6 mb-4">
                    <label class="form-label">Password Baru (Opsional)</label>
                    <input type="password" class="form-control" name="password" placeholder="Biarkan kosong jika tidak diubah">
                  </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                  <a href="{{ route('customer.customer-menu.menu') }}" class="cancel-btn d-inline-flex align-items-center">
                    <i class="fa fa-arrow-left me-2"></i> Batal
                  </a>
                  <button type="submit" class="save-btn">
                    <i class="fa fa-save me-2"></i> Simpan Perubahan
                  </button>
                </div>
              </form>

            </div>
          </div>
        </div>
      </div>

    </div>
</section>
@endsection

@section('scripts')
<script>
    document.getElementById('uploadImage').addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            let reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('previewImage').src = event.target.result;
            }
            reader.readAsDataURL(e.target.files[0]);
        }
    });
</script>
@endsection
