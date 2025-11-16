@extends('layouts.app')

@section('title', 'Profil - E-Shop')

@section('content')
<style>
    .profile-page {
        padding: 24px 0;
    }

    .profile-container {
        display: grid;
        grid-template-columns: 280px 1fr;
        gap: 24px;
        margin-bottom: 40px;
    }

    /* Sidebar */
    .profile-sidebar {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 24px;
        height: fit-content;
        position: sticky;
        top: 80px;
    }

    .profile-avatar {
        text-align: center;
        margin-bottom: 20px;
    }

    .avatar-image {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 40px;
        margin: 0 auto 16px;
        object-fit: cover;
    }

    .profile-name {
        font-size: 18px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 4px;
    }

    .profile-email {
        font-size: 13px;
        color: #6b7280;
    }

    .profile-menu {
        display: flex;
        flex-direction: column;
        gap: 8px;
        margin-top: 20px;
    }

    .profile-menu a,
    .profile-menu button {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 16px;
        background: #f9fafb;
        border: none;
        border-radius: 8px;
        color: #374151;
        text-decoration: none;
        cursor: pointer;
        transition: all 0.3s;
        font-size: 14px;
        font-weight: 500;
    }

    .profile-menu a:hover,
    .profile-menu button:hover {
        background: #2563eb;
        color: white;
    }

    .profile-menu button.danger:hover {
        background: #ef4444;
    }

    .profile-menu.active {
        background: #2563eb;
        color: white;
    }

    /* Main Content */
    .profile-main {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 24px;
    }

    .profile-section {
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 24px;
    }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        color: #111827;
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 2px solid #f3f4f6;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .form-group {
        margin-bottom: 16px;
    }

    .form-group label {
        display: block;
        margin-bottom: 6px;
        color: #374151;
        font-weight: 500;
        font-size: 14px;
    }

    .form-group input,
    .form-group textarea {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        font-size: 14px;
        transition: all 0.3s;
        font-family: inherit;
    }

    .form-group input:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .form-group input:disabled {
        background: #f9fafb;
        color: #6b7280;
    }

    .form-group textarea {
        resize: vertical;
        min-height: 100px;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
    }

    .form-actions {
        display: flex;
        gap: 12px;
        margin-top: 24px;
        padding-top: 16px;
        border-top: 1px solid #e5e7eb;
    }

    .btn {
        padding: 10px 20px;
        border: none;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
        transition: all 0.3s;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .btn-primary {
        background: #2563eb;
        color: white;
    }

    .btn-primary:hover {
        background: #1e40af;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
    }

    .btn-secondary {
        background: #e5e7eb;
        color: #374151;
    }

    .btn-secondary:hover {
        background: #d1d5db;
    }

    .btn-danger {
        background: #ef4444;
        color: white;
    }

    .btn-danger:hover {
        background: #dc2626;
    }

    /* Success Message */
    .success-message {
        background: #dcfce7;
        border: 1px solid #86efac;
        color: #15803d;
        padding: 12px 16px;
        border-radius: 8px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .success-message i {
        font-size: 18px;
    }

    /* Address List */
    .address-item {
        background: #f9fafb;
        padding: 16px;
        border-radius: 8px;
        margin-bottom: 12px;
        border-left: 4px solid #2563eb;
    }

    .address-name {
        font-weight: 600;
        color: #111827;
        margin-bottom: 8px;
    }

    .address-details {
        font-size: 13px;
        color: #6b7280;
        line-height: 1.6;
        margin-bottom: 8px;
    }

    .address-actions {
        display: flex;
        gap: 8px;
    }

    .address-actions button {
        padding: 6px 12px;
        font-size: 12px;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 6px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .address-actions button:hover {
        border-color: #2563eb;
        color: #2563eb;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .profile-container {
            grid-template-columns: 1fr;
        }

        .profile-sidebar {
            position: static;
        }

        .profile-main {
            grid-template-columns: 1fr;
        }

        .form-row {
            grid-template-columns: 1fr;
        }

        .profile-menu {
            flex-direction: row;
            overflow-x: auto;
        }
    }
</style>

<div class="container profile-page">
    <div class="profile-container">
        <!-- Sidebar -->
        <aside class="profile-sidebar">
            <div class="profile-avatar">
                <div class="avatar-image">
                    <i class="fas fa-user"></i>
                </div>
                <div class="profile-name">{{ Auth::user()->name }}</div>
                <div class="profile-email">{{ Auth::user()->email }}</div>
            </div>

            <nav class="profile-menu">
                <a href="#profile" class="active" onclick="showSection('profile', event)">
                    <i class="fas fa-user-circle"></i> Profil
                </a>
                <a href="#address" onclick="showSection('address', event)">
                    <i class="fas fa-map-marker-alt"></i> Alamat
                </a>
                <a href="#password" onclick="showSection('password', event)">
                    <i class="fas fa-lock"></i> Password
                </a>
                <a href="#settings" onclick="showSection('settings', event)">
                    <i class="fas fa-cog"></i> Pengaturan
                </a>
                <button class="danger" onclick="confirmDeleteAccount()">
                    <i class="fas fa-trash-alt"></i> Hapus Akun
                </button>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="profile-main">
            <!-- Profile Section -->
            <div id="profile" class="profile-section">
                <h2 class="section-title">
                    <i class="fas fa-user-circle"></i>
                    Informasi Profil
                </h2>

                @if (session('status') === 'profile-updated')
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i>
                        Profil berhasil diperbarui!
                    </div>
                @endif

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Nama Lengkap</label>
                            <input type="text" id="name" name="name" value="{{ Auth::user()->name }}" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" value="{{ Auth::user()->email }}" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Nomor Telepon</label>
                            <input type="tel" id="phone" name="phone" value="{{ Auth::user()->phone ?? '' }}" placeholder="08xxxxxxxxxx">
                        </div>
                        <div class="form-group">
                            <label for="city">Kota</label>
                            <input type="text" id="city" name="city" value="{{ Auth::user()->city ?? '' }}">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="bio">Bio / Deskripsi</label>
                        <textarea id="bio" name="bio" placeholder="Ceritakan tentang diri Anda">{{ Auth::user()->bio ?? '' }}</textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

            <!-- Address Section -->
            <div id="address" class="profile-section" style="display: none;">
                <h2 class="section-title">
                    <i class="fas fa-map-marker-alt"></i>
                    Alamat Pengiriman
                </h2>

                <div style="margin-bottom: 20px;">
                    @if (Auth::user()->addresses->count() > 0)
                        @foreach (Auth::user()->addresses as $address)
                            <div class="address-item">
                                <div class="address-name">{{ $address->name }}</div>
                                <div class="address-details">
                                    {{ $address->street }}<br>
                                    {{ $address->city ?? '' }} {{ $address->postal_code ?? '' }}<br>
                                    {{ $address->phone ?? '' }}
                                </div>
                                <div class="address-actions">
                                    <button type="button">Edit</button>
                                    <button type="button">Hapus</button>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <p style="color: #6b7280; text-align: center;">Belum ada alamat pengiriman</p>
                    @endif
                </div>

                <button class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Alamat
                </button>
            </div>

            <!-- Password Section -->
            <div id="password" class="profile-section" style="display: none;">
                <h2 class="section-title">
                    <i class="fas fa-lock"></i>
                    Ganti Password
                </h2>

                @if (session('status') === 'password-updated')
                    <div class="success-message">
                        <i class="fas fa-check-circle"></i>
                        Password berhasil diubah!
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label for="current_password">Password Saat Ini</label>
                        <input type="password" id="current_password" name="current_password" required placeholder="••••••••">
                        @error('current_password')
                            <div style="color: #ef4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password">Password Baru</label>
                        <input type="password" id="password" name="password" required placeholder="••••••••">
                        @error('password')
                            <div style="color: #ef4444; font-size: 12px; margin-top: 4px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Konfirmasi Password</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" required placeholder="••••••••">
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-key"></i> Ubah Password
                        </button>
                    </div>
                </form>
            </div>

            <!-- Settings Section -->
            <div id="settings" class="profile-section" style="display: none;">
                <h2 class="section-title">
                    <i class="fas fa-cog"></i>
                    Pengaturan
                </h2>

                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <label style="display: flex; align-items: center; gap: 12px; cursor: pointer;">
                        <input type="checkbox" checked style="accent-color: #2563eb;">
                        <span style="color: #374151; font-size: 14px;">Terima notifikasi pesanan</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 12px; cursor: pointer;">
                        <input type="checkbox" checked style="accent-color: #2563eb;">
                        <span style="color: #374151; font-size: 14px;">Terima promosi dan penawaran khusus</span>
                    </label>
                    <label style="display: flex; align-items: center; gap: 12px; cursor: pointer;">
                        <input type="checkbox" checked style="accent-color: #2563eb;">
                        <span style="color: #374151; font-size: 14px;">Terima newsletter mingguan</span>
                    </label>
                </div>

                <div class="form-actions" style="margin-top: 24px;">
                    <button class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Pengaturan
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Hidden delete form -->
<form id="delete-account-form" action="{{ route('profile.destroy') }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function showSection(sectionId, e) {
        if (e) e.preventDefault();

        // Hide all sections
        document.querySelectorAll('.profile-section').forEach(section => {
            section.style.display = 'none';
        });

        // Remove active class
        document.querySelectorAll('.profile-menu a').forEach(link => {
            link.classList.remove('active');
        });

        // Show selected section
        document.getElementById(sectionId).style.display = 'block';

        // Add active class
        event.target.closest('a').classList.add('active');
    }

    function confirmDeleteAccount() {
        Swal.fire({
            title: 'Hapus Akun?',
            text: 'Tindakan ini tidak dapat dibatalkan. Semua data Anda akan dihapus.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#6b7280',
            confirmButtonText: 'Ya, Hapus Akun',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                Swal.fire({
                    title: 'Akun Dihapus',
                    text: 'Akun Anda telah dihapus. Anda akan dialihkan ke beranda.',
                    icon: 'success',
                    timer: 1500,
                    didOpen: () => {
                        document.getElementById('delete-account-form').submit();
                    }
                });
            }
        });
    }
</script>

@endsection
