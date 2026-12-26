@extends('layouts.admin')

@section('title', __('ui.settings'))

@section('content')
    <form action="{{ route('admin.settings.update') }}" method="post" enctype="multipart/form-data" class="box" style="max-width:640px">
        @csrf

        <h3 style="margin-bottom:1rem">{{ __('ui.store_name') }}</h3>
        <div class="row">
            <div class="form-group">
                <label>{{ __('ui.name') }} AR *</label>
                <input type="text" name="store_name_ar" value="{{ $settings['store_name_ar'] }}" required>
            </div>
            <div class="form-group">
                <label>{{ __('ui.name') }} FR *</label>
                <input type="text" name="store_name_fr" value="{{ $settings['store_name_fr'] }}" required>
            </div>
            <div class="form-group">
                <label>{{ __('ui.name') }} EN *</label>
                <input type="text" name="store_name_en" value="{{ $settings['store_name_en'] }}" required>
            </div>
        </div>

        <div class="form-group">
            <label>{{ __('ui.logo') }}</label>
            <input type="file" name="logo" accept="image/*">
            @if($settings['logo'])
                <div style="margin-top:0.5rem">
                    <img src="{{ asset('storage/' . $settings['logo']) }}" style="height:48px;background:#0f172a;padding:4px;border-radius:4px">
                </div>
            @endif
        </div>

        <h3 style="margin:1.5rem 0 1rem">{{ __('ui.colors') }}</h3>
        <div class="row">
            <div class="form-group">
                <label>{{ __('ui.color_primary') }}</label>
                <input type="color" name="primary_color" value="{{ $settings['primary_color'] }}">
            </div>
            <div class="form-group">
                <label>{{ __('ui.color_accent') }}</label>
                <input type="color" name="accent_color" value="{{ $settings['accent_color'] }}">
            </div>
            <div class="form-group">
                <label>{{ __('ui.color_navbar') }}</label>
                <input type="color" name="navbar_color" value="{{ $settings['navbar_color'] }}">
            </div>
        </div>

        <h3 style="margin:1.5rem 0 1rem">{{ __('ui.contact') }}</h3>
        <div class="row">
            <div class="form-group">
                <label>{{ __('ui.phone') }}</label>
                <input type="text" name="phone" value="{{ $settings['phone'] }}">
            </div>
            <div class="form-group">
                <label>WhatsApp</label>
                <input type="text" name="whatsapp" value="{{ $settings['whatsapp'] }}">
            </div>
        </div>
        <div class="form-group">
            <label>{{ __('auth.email') }}</label>
            <input type="email" name="email" value="{{ $settings['email'] }}">
        </div>
        <div class="form-group">
            <label>{{ __('ui.location') }} FR</label>
            <input type="text" name="address_fr" value="{{ $settings['address_fr'] }}">
        </div>
        <div class="form-group">
            <label>{{ __('ui.location') }} AR</label>
            <input type="text" name="address_ar" value="{{ $settings['address_ar'] }}">
        </div>
        <div class="form-group">
            <label>{{ __('ui.location') }} EN</label>
            <input type="text" name="address_en" value="{{ $settings['address_en'] }}">
        </div>

        <button type="submit" class="btn">{{ __('ui.save') }}</button>
    </form>
@endsection
