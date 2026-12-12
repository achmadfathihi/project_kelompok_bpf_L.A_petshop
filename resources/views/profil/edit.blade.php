@extends('layouts.app')
@section('title', 'Profil Saya')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-6">
            <div class="card shadow-sm mb-4">
                <div class="card-body">
                    <h4 class="mb-3">Profil Saya</h4>
                    <h5 class="h6 mb-3">Foto profil</h5>
                    <div class="d-flex align-items-center gap-3 flex-wrap">
                        <div class="ps-avatar-lg" id="avatarPreview">
                            @if ($user->avatar_url)
                                <img src="{{ $user->avatar_url }}" alt="Foto profil {{ $user->name }}">
                            @else
                                <span aria-hidden="true">{{ $user->initial }}</span>
                            @endif
                        </div>
                        <div class="flex-grow-1">
                            <form method="POST" action="{{ route('profil.foto') }}" enctype="multipart/form-data">
                                @csrf
                                <label for="avatar" class="form-label">Pilih foto baru</label>
                                <input type="file" id="avatar" name="avatar" required
                                       accept="image/jpeg,image/png,image/webp"
                                       class="form-control @error('avatar') is-invalid @enderror"
                                       aria-describedby="avatarHelp">
                                <div id="avatarHelp" class="form-text">JPG, PNG, atau WebP, maksimal 5 MB. Foto otomatis dipotong persegi.</div>
                                <button class="btn btn-primary mt-2">Unggah foto</button>
                            </form>
                            @if ($user->avatar)
                                <form method="POST" action="{{ route('profil.foto.hapus') }}" class="mt-2"
                                      onsubmit="return confirm('Hapus foto profil?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-link text-danger p-0">Hapus foto</button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="mb-3">Data diri</h5>
                    <form method="POST" action="{{ route('profil.update') }}">
                        @csrf @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="text" class="form-control" value="{{ $user->email }}" disabled>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nomor HP</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat utama</label>
                            <textarea name="address" rows="3" class="form-control"
                                      placeholder="Terisi otomatis saat checkout">{{ old('address', $user->address) }}</textarea>
                        </div>
                        <button class="btn btn-primary">Simpan</button>
                    </form>
                </div>
            </div>
            <div class="card shadow-sm mt-4">
                <div class="card-body">
                    <h5 class="mb-3">Ganti Password</h5>
                    <form method="POST" action="{{ route('profil.password') }}">
                        @csrf @method('PUT')
                        <div class="mb-3">
                            <label class="form-label">Password saat ini</label>
                            <input type="password" name="current_password" class="form-control" required autocomplete="current-password">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Password baru (min. 8 karakter)</label>
                            <input type="password" name="password" class="form-control" required autocomplete="new-password">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Ulangi password baru</label>
                            <input type="password" name="password_confirmation" class="form-control" required autocomplete="new-password">
                        </div>
                        <button class="btn btn-outline-primary">Ganti Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
<script>
    // pratinjau foto sebelum diunggah (belum tersimpan sampai tombol Unggah ditekan)
    document.getElementById('avatar').addEventListener('change', function () {
        const file = this.files[0];
        if (!file || !file.type.startsWith('image/')) return;
        const img = document.createElement('img');
        img.src = URL.createObjectURL(file);
        img.alt = 'Pratinjau foto profil';
        document.getElementById('avatarPreview').replaceChildren(img);
    });
</script>
@endpush