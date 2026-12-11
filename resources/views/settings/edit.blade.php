@extends('layouts.app')

@php
    $title = 'Settings | ' . config('app.name', 'Laravel');
@endphp

@section('content')
    <style>
        .uc-grid-2 {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px 20px;
        }
        .uc-grid-3 {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 14px;
        }
        .uc-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }
        .uc-media-box {
            padding: 12px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            background: #f8fafc;
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .uc-preview-img {
            width: 100%;
            height: 105px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
        }
        .uc-preview-logo {
            width: 64px;
            height: 64px;
            object-fit: contain;
            border-radius: 8px;
            border: 1px solid #cbd5e1;
            background: #ffffff;
            padding: 4px;
        }
        @media (max-width: 960px) {
            .uc-grid-3 { grid-template-columns: repeat(2, minmax(0, 1fr)); }
        }
        @media (max-width: 680px) {
            .uc-grid-2, .uc-grid-3 { grid-template-columns: 1fr; }
        }
    </style>

    <div class="section-header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="section-title">System Settings</h1>
                <p class="section-subtitle">Institution, contacts, logo, and front page images (12).</p>
            </div>
            <a href="{{ url('/') }}" target="_blank" class="btn-secondary" style="text-decoration:none;">
                <i class="fas fa-external-link-alt"></i>
                <span>Front Page</span>
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-5 p-3 bg-emerald-50 rounded-xl text-sm text-emerald-800 flex items-center gap-2" style="border:1px solid #a7f3d0;">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-5 p-3 bg-red-50 rounded-xl text-sm text-red-700" style="border:1px solid #fecaca;">
            <div class="flex items-center gap-2 font-semibold mb-1">
                <i class="fas fa-exclamation-circle"></i>
                <span>Validation Errors</span>
            </div>
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="stat-card mb-6">
        <form method="POST" action="{{ route('settings.update') }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <h2 class="font-bold text-ink text-base mb-4 flex items-center gap-2">
                <i class="fas fa-university text-brand-600"></i>
                <span>Institution</span>
            </h2>

            <div class="uc-grid-2">
                <div class="uc-field">
                    <label for="institution_name" class="form-label">Institution Name *</label>
                    <input type="text" id="institution_name" name="institution_name" required
                           value="{{ old('institution_name', $setting->institution_name) }}"
                           class="form-input">
                </div>

                <div class="uc-field">
                    <label for="short_name" class="form-label">Short Name *</label>
                    <input type="text" id="short_name" name="short_name" required
                           value="{{ old('short_name', $setting->short_name) }}"
                           class="form-input">
                </div>

                <div class="uc-field" style="grid-column: 1 / -1;">
                    <label for="tagline" class="form-label">Tagline</label>
                    <input type="text" id="tagline" name="tagline"
                           value="{{ old('tagline', $setting->tagline) }}"
                           class="form-input">
                </div>
            </div>

            <h2 class="font-bold text-ink text-base mt-6 mb-4 pt-4 flex items-center gap-2" style="border-top:1px solid #e2e8f0;">
                <i class="fas fa-address-book text-brand-600"></i>
                <span>Contacts</span>
            </h2>

            <div class="uc-grid-2">
                <div class="uc-field">
                    <label for="phone" class="form-label">Phone</label>
                    <input type="text" id="phone" name="phone"
                           value="{{ old('phone', $setting->phone) }}"
                           class="form-input">
                </div>

                <div class="uc-field">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" id="email" name="email"
                           value="{{ old('email', $setting->email) }}"
                           class="form-input">
                </div>

                <div class="uc-field">
                    <label for="address" class="form-label">Address</label>
                    <input type="text" id="address" name="address"
                           value="{{ old('address', $setting->address) }}"
                           class="form-input">
                </div>

                <div class="uc-field">
                    <label for="website" class="form-label">Website</label>
                    <input type="text" id="website" name="website"
                           value="{{ old('website', $setting->website) }}"
                           class="form-input">
                </div>
            </div>

            <h2 class="font-bold text-ink text-base mt-6 mb-4 pt-4 flex items-center gap-2" style="border-top:1px solid #e2e8f0;">
                <i class="fas fa-award text-brand-600"></i>
                <span>Logo &amp; Hero Image</span>
            </h2>

            <div class="uc-grid-2">
                <div class="uc-media-box">
                    <label for="logo" class="form-label">Logo</label>
                    @if (!empty($setting->logo_path))
                        <img src="{{ asset('storage/' . $setting->logo_path) }}" alt="Logo" class="uc-preview-logo">
                    @endif
                    <input type="file" id="logo" name="logo" accept="image/*" class="form-input">
                </div>

                <div class="uc-media-box">
                    <label for="hero_image" class="form-label">Hero Image</label>
                    @if (!empty($setting->hero_image_path))
                        <img src="{{ asset('storage/' . $setting->hero_image_path) }}" alt="Hero" class="uc-preview-img">
                    @endif
                    <input type="file" id="hero_image" name="hero_image" accept="image/*" class="form-input">
                </div>
            </div>

            <h2 class="font-bold text-ink text-base mt-6 mb-4 pt-4 flex items-center gap-2" style="border-top:1px solid #e2e8f0;">
                <i class="fas fa-images text-amber-600"></i>
                <span>Front Page Images (1 - 12)</span>
            </h2>

            <div class="uc-grid-3">
                @for ($i = 1; $i <= 12; $i++)
                    @php $imgPath = $setting->frontImageAt($i); @endphp
                    <div class="uc-media-box">
                        <label for="front_image_{{ $i }}" class="form-label">Front Image {{ $i }}</label>
                        @if (!empty($imgPath))
                            <img src="{{ asset('storage/' . $imgPath) }}" alt="Front Image {{ $i }}" class="uc-preview-img">
                        @endif
                        <input type="file" id="front_image_{{ $i }}" name="front_image_{{ $i }}" accept="image/*" class="form-input">
                    </div>
                @endfor
            </div>

            <div class="mt-6 pt-4 flex items-center justify-end gap-3" style="border-top:1px solid #e2e8f0;">
                <a href="{{ route('dashboard') }}" class="btn-secondary" style="text-decoration:none;">
                    <i class="fas fa-times"></i>
                    <span>Cancel</span>
                </a>
                <button type="submit" class="btn-primary">
                    <i class="fas fa-save"></i>
                    <span>Save</span>
                </button>
            </div>
        </form>
    </div>
@endsection