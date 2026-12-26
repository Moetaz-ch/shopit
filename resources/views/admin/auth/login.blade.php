<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ __('auth.login') }} | {{ \App\Models\Setting::storeName() }}</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: system-ui, sans-serif; background: #14325c; min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .box { background: #fff; padding: 2rem; border-radius: 0.6rem; width: 100%; max-width: 360px; }
        h1 { font-size: 1.25rem; margin-bottom: 1.25rem; text-align: center; }
        .form-group { margin-bottom: 1rem; }
        label { display: block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.25rem; }
        input { width: 100%; padding: 0.5rem 0.75rem; border: 1px solid #cbd5e1; border-radius: 0.35rem; }
        .btn { width: 100%; background: #f59e0b; color: #111; font-weight: 600; padding: 0.6rem; border: none; border-radius: 0.35rem; cursor: pointer; margin-top: 0.5rem; }
        .error { color: #dc2626; font-size: 0.85rem; margin-bottom: 0.75rem; }
    </style>
</head>
<body>
    <div class="box">
        <h1>{{ \App\Models\Setting::storeName() }}</h1>
        @if($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif
        <form method="post" action="{{ route('admin.login.post') }}">
            @csrf
            <div class="form-group">
                <label>{{ __('auth.email') }}</label>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus>
            </div>
            <div class="form-group">
                <label>{{ __('auth.password') }}</label>
                <input type="password" name="password" required>
            </div>
            <label style="font-size:0.85rem;display:flex;align-items:center;gap:0.35rem;margin-bottom:0.75rem">
                <input type="checkbox" name="remember"> {{ __('auth.remember') }}
            </label>
            <button type="submit" class="btn">{{ __('auth.login') }}</button>
        </form>
    </div>
</body>
</html>
