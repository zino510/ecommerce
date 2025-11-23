<x-guest-layout>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .register-container {
            width: 100%;
            max-width: 900px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            padding: 40px;
        }

        .register-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .register-header .emoji {
            font-size: 48px;
            margin-bottom: 15px;
        }

        .register-header h1 {
            font-size: 32px;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .register-header p {
            color: #6b7280;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 8px;
        }

        .form-input, .form-select, .form-textarea {
            width: 100%;
            padding: 10px 16px;
            border: 1px solid #d1d5db;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            transition: all 0.3s;
        }

        .form-input:focus, .form-select:focus, .form-textarea:focus {
            outline: none;
            border-color: #3b82f6;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
        }

        .form-textarea {
            resize: vertical;
            min-height: 100px;
        }

        .form-error {
            color: #ef4444;
            font-size: 12px;
            margin-top: 5px;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-row.full {
            grid-template-columns: 1fr;
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .register-container {
                padding: 20px;
            }

            .register-header h1 {
                font-size: 24px;
            }
        }

        .role-selection {
            margin-bottom: 25px;
        }

        .role-options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-top: 12px;
        }

        .role-option {
            padding: 16px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            display: flex;
            align-items: flex-start;
        }

        .role-option:hover {
            background: #f3f4f6;
            border-color: #3b82f6;
        }

        .role-option input[type="radio"] {
            margin-top: 2px;
            cursor: pointer;
            width: 18px;
            height: 18px;
        }

        .role-option-content {
            margin-left: 12px;
            flex: 1;
        }

        .role-option-title {
            font-weight: 600;
            color: #1f2937;
            font-size: 14px;
            margin-bottom: 4px;
        }

        .role-option-desc {
            color: #6b7280;
            font-size: 12px;
        }

        .seller-fields {
            display: none;
            padding: 20px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .seller-fields.show {
            display: block;
        }

        .seller-fields-title {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .form-group.form-row-3 {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 15px;
            margin-bottom: 15px;
        }

        @media (max-width: 768px) {
            .form-group.form-row-3 {
                grid-template-columns: 1fr;
            }

            .role-options {
                grid-template-columns: 1fr;
            }
        }

        .btn-submit {
            width: 100%;
            padding: 12px 16px;
            background: #3b82f6;
            color: white;
            font-size: 15px;
            font-weight: 600;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s;
            margin-bottom: 15px;
        }

        .btn-submit:hover {
            background: #2563eb;
        }

        .form-footer {
            text-align: center;
        }

        .form-footer p {
            color: #6b7280;
            font-size: 14px;
        }

        .form-footer a {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 600;
        }

        .form-footer a:hover {
            color: #1e40af;
        }
    </style>

    <div class="register-container">
                <!-- Header -->
                <div class="register-header">
                    <div class="emoji">🛍️</div>
                    <h1>E-Shop</h1>
                    <p>Daftar Akun Baru</p>
                </div>

                <form method="POST" action="{{ route('register') }}" id="registerForm">
                    @csrf

                    <!-- Name & Email -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name" class="form-label">Nama Lengkap *</label>
                            <input id="name" type="text" name="name" class="form-input" value="{{ old('name') }}" required autofocus placeholder="Masukkan nama Anda" />
                            @error('name')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Email *</label>
                            <input id="email" type="email" name="email" class="form-input" value="{{ old('email') }}" required placeholder="nama@contoh.com" />
                            @error('email')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Role Selection -->
                    <div class="role-selection">
                        <label class="form-label">Tipe Akun *</label>
                        <div class="role-options">
                            <!-- Buyer -->
                            <div class="role-option" onclick="document.getElementById('role_buyer').checked = true; toggleSellerFields()">
                                <input id="role_buyer" type="radio" name="role" value="user" {{ old('role') === 'user' ? 'checked' : '' }} required onchange="toggleSellerFields()" />
                                <div class="role-option-content">
                                    <div class="role-option-title">👤 Pembeli</div>
                                    <div class="role-option-desc">Belanja produk dan kelola pesanan</div>
                                </div>
                            </div>

                            <!-- Seller -->
                            <div class="role-option" onclick="document.getElementById('role_seller').checked = true; toggleSellerFields()">
                                <input id="role_seller" type="radio" name="role" value="seller" {{ old('role') === 'seller' ? 'checked' : '' }} onchange="toggleSellerFields()" />
                                <div class="role-option-content">
                                    <div class="role-option-title">🏪 Penjual</div>
                                    <div class="role-option-desc">Jual produk (perlu verifikasi)</div>
                                </div>
                            </div>
                        </div>
                        @error('role')
                            <p class="form-error">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Seller Fields -->
                    <div id="sellerFields" class="seller-fields">
                        <div class="seller-fields-title">📋 Data Penjual (Untuk Verifikasi)</div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="store_name" class="form-label">Nama Toko *</label>
                                <input id="store_name" type="text" name="store_name" class="form-input" value="{{ old('store_name') }}" placeholder="Nama toko Anda" />
                                @error('store_name')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="phone_number" class="form-label">No. Telepon *</label>
                                <input id="phone_number" type="text" name="phone_number" class="form-input" value="{{ old('phone_number') }}" placeholder="08xx-xxxx-xxxx" />
                                @error('phone_number')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group form-row full">
                            <label for="store_description" class="form-label">Deskripsi Toko</label>
                            <textarea id="store_description" name="store_description" class="form-textarea" placeholder="Jelaskan tentang toko Anda">{{ old('store_description') }}</textarea>
                            @error('store_description')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="city" class="form-label">Kota *</label>
                                <input id="city" type="text" name="city" class="form-input" value="{{ old('city') }}" placeholder="Jakarta" />
                                @error('city')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="province" class="form-label">Provinsi *</label>
                                <input id="province" type="text" name="province" class="form-input" value="{{ old('province') }}" placeholder="DKI Jakarta" />
                                @error('province')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="address" class="form-label">Alamat *</label>
                                <input id="address" type="text" name="address" class="form-input" value="{{ old('address') }}" placeholder="Jl. Contoh No. 123" />
                                @error('address')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="postal_code" class="form-label">Kode Pos *</label>
                                <input id="postal_code" type="text" name="postal_code" class="form-input" value="{{ old('postal_code') }}" placeholder="12345" />
                                @error('postal_code')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="id_type" class="form-label">Jenis ID *</label>
                                <select id="id_type" name="id_type" class="form-select">
                                    <option value="">Pilih jenis ID</option>
                                    <option value="ktp" {{ old('id_type') === 'ktp' ? 'selected' : '' }}>KTP</option>
                                    <option value="npwp" {{ old('id_type') === 'npwp' ? 'selected' : '' }}>NPWP</option>
                                    <option value="other" {{ old('id_type') === 'other' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                                @error('id_type')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="id_number" class="form-label">Nomor ID *</label>
                                <input id="id_number" type="text" name="id_number" class="form-input" value="{{ old('id_number') }}" placeholder="Nomor KTP/NPWP" />
                                @error('id_number')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="bank_name" class="form-label">Nama Bank</label>
                                <input id="bank_name" type="text" name="bank_name" class="form-input" value="{{ old('bank_name') }}" placeholder="BCA, Mandiri, etc" />
                                @error('bank_name')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="bank_account" class="form-label">No. Rekening</label>
                                <input id="bank_account" type="text" name="bank_account" class="form-input" value="{{ old('bank_account') }}" placeholder="Nomor rekening" />
                                @error('bank_account')
                                    <p class="form-error">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group form-row full">
                            <label for="bank_account_name" class="form-label">Atas Nama Rekening</label>
                            <input id="bank_account_name" type="text" name="bank_account_name" class="form-input" value="{{ old('bank_account_name') }}" placeholder="Nama pemilik rekening" />
                            @error('bank_account_name')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Password -->
                    <div class="form-row">
                        <div class="form-group">
                            <label for="password" class="form-label">Password *</label>
                            <input id="password" type="password" name="password" class="form-input" required placeholder="Minimal 8 karakter" />
                            @error('password')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password *</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" class="form-input" required placeholder="Ulang password Anda" />
                            @error('password_confirmation')
                                <p class="form-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <button type="submit" class="btn-submit">Daftar Sekarang</button>

                    <!-- Footer -->
                    <div class="form-footer">
                        <p>Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function toggleSellerFields() {
            const sellerFields = document.getElementById('sellerFields');
            const roleSelection = document.querySelector('input[name="role"]:checked');
            
            if (roleSelection && roleSelection.value === 'seller') {
                sellerFields.classList.add('show');
            } else {
                sellerFields.classList.remove('show');
            }
        }

        window.addEventListener('load', toggleSellerFields);
    </script>
</x-guest-layout>
