<!DOCTYPE html>
<html data-bs-theme="light" lang="en-US" dir="ltr">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>403 — Access Forbidden | {{ config('app.name') }}</title>
    @php $faviconUrl = optional(\App\Models\Setting::where('key','favicon')->first())->getFirstMediaUrl('logos'); @endphp
    <link rel="icon" type="image/png" href="{{ $faviconUrl ?: asset('admin/assets/img/favicons/favicon-32x32.png') }}">
    <link rel="shortcut icon" href="{{ $faviconUrl ?: asset('admin/assets/img/favicons/favicon.ico') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="{{ asset('admin/assets/css/theme.css') }}" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            margin: 0;
        }
        .error-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #eef2ff 0%, #f8f9fa 100%);
        }
        .error-card {
            background: #fff;
            border-radius: 1rem;
            box-shadow: 0 1rem 3rem rgba(0, 0, 0, .08);
            padding: 3rem 2.5rem;
            max-width: 520px;
            width: 100%;
            text-align: center;
        }
        .error-icon-wrapper {
            width: 96px;
            height: 96px;
            border-radius: 50%;
            background: linear-gradient(135deg, #e63946 0%, #c1121f 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            box-shadow: 0 .5rem 1.5rem rgba(230, 57, 70, .35);
        }
        .error-icon-wrapper i {
            font-size: 2.5rem;
            color: #fff;
        }
        .error-code {
            font-size: 5rem;
            font-weight: 800;
            line-height: 1;
            color: #2c7be5;
            letter-spacing: -2px;
            margin-bottom: .25rem;
        }
        .error-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #344050;
            margin-bottom: .75rem;
        }
        .error-message {
            color: #748194;
            font-size: .95rem;
            line-height: 1.6;
            margin-bottom: 2rem;
        }
        .btn-back {
            background: #2c7be5;
            color: #fff;
            border: none;
            border-radius: .5rem;
            padding: .65rem 1.5rem;
            font-weight: 600;
            font-size: .9rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            transition: background .2s, transform .15s, box-shadow .2s;
            box-shadow: 0 .25rem .75rem rgba(44, 123, 229, .35);
        }
        .btn-back:hover {
            background: #1a68d1;
            color: #fff;
            transform: translateY(-1px);
            box-shadow: 0 .4rem 1rem rgba(44, 123, 229, .4);
        }
        .btn-ghost {
            background: transparent;
            color: #748194;
            border: 1px solid #d8e2ef;
            border-radius: .5rem;
            padding: .65rem 1.5rem;
            font-weight: 600;
            font-size: .9rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            transition: border-color .2s, color .2s, background .2s;
        }
        .btn-ghost:hover {
            border-color: #2c7be5;
            color: #2c7be5;
            background: #eef4fb;
        }
        .divider {
            border: none;
            border-top: 1px solid #e9ecef;
            margin: 1.75rem 0 1.25rem;
        }
        .hint-text {
            font-size: .8rem;
            color: #adb5bd;
        }
    </style>
</head>
<body>
    <div class="error-page">
        <div class="error-card">
            <div class="error-icon-wrapper">
                <i class="fas fa-shield-halved"></i>
            </div>

            <div class="error-code">403</div>
            <div class="error-title">Access Forbidden</div>
            <p class="error-message">
                You don't have permission to access this page.<br>
                Contact your administrator if you believe this is a mistake.
            </p>

            <div class="d-flex justify-content-center gap-3">
                <a href="javascript:history.back()" class="btn-ghost">
                    <i class="fas fa-arrow-left"></i> Go Back
                </a>
                <a href="{{ route('admin.dashboard') }}" class="btn-back">
                    <i class="fas fa-house"></i> Dashboard
                </a>
            </div>

            <hr class="divider">
            <p class="hint-text">
                Logged in as
                <strong>{{ Auth::user()?->name ?? 'Guest' }}</strong>
                &nbsp;&middot;&nbsp;
                Role: <strong>{{ Auth::user()?->roles->pluck('name')->join(', ') ?: 'None' }}</strong>
            </p>
        </div>
    </div>
</body>
</html>
