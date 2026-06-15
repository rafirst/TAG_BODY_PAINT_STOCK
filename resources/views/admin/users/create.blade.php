@extends('layouts.app')

@section('content')
    <div class="page-header">
        <div class="page-title-wrap">
            <div class="page-eyebrow">ADMINISTRASI</div>
            <h1 class="page-title">Buat User Baru</h1>
            <p class="page-title-sub">Daftarkan user baru untuk sistem</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <i class="bi bi-exclamation-triangle-fill"></i>
            <span>
                @foreach ($errors->all() as $error)
                    {{ $error }}<br>
                @endforeach
            </span>
        </div>
    @endif

    <div class="panel" style="max-width: 500px;">
        <div class="panel-body">
            <form action="{{ route('admin.users.store') }}" method="POST">
                @csrf

                <!-- Nama Lengkap -->
                <div class="form-group">
                    <label class="form-label">Nama Lengkap <span class="req">*</span></label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" 
                        value="{{ old('name') }}" placeholder="Nama Admin" required autofocus>
                    @error('name')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Username -->
                <div class="form-group">
                    <label class="form-label">Username <span class="req">*</span></label>
                    <input type="text" name="username" class="form-control @error('username') is-invalid @enderror" 
                        value="{{ old('username') }}" placeholder="username" required>
                    @error('username')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label class="form-label">Password <span class="req">*</span></label>
                    <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" 
                        placeholder="••••••••" required>
                    @error('password')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Konfirmasi Password -->
                <div class="form-group">
                    <label class="form-label">Konfirmasi Password <span class="req">*</span></label>
                    <input type="password" name="password_confirmation" class="form-control" 
                        placeholder="••••••••" required>
                </div>

                <!-- Role -->
                <div class="form-group">
                    <label class="form-label">Role <span class="req">*</span></label>
                    <select name="is_admin" class="form-control @error('is_admin') is-invalid @enderror" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="0" @selected(old('is_admin') == 0)>User</option>
                        <option value="1" @selected(old('is_admin') == 1)>Admin</option>
                    </select>
                    @error('is_admin')
                        <span class="form-error">{{ $message }}</span>
                    @enderror
                </div>

                <div style="display: flex; gap: 0.5rem; margin-top: 2rem;">
                    <button type="submit" class="btn btn-primary" style="flex: 1;">
                        <i class="bi bi-check-circle"></i> Simpan User
                    </button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-secondary" style="flex: 1; text-decoration: none; text-align: center;">
                        <i class="bi bi-x-circle"></i> Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
