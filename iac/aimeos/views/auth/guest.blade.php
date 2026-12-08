<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Acesso — TerraDrop</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('aimeos/terradrop/icon.svg') }}">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Inter, Helvetica, Arial, sans-serif;
            background:
                radial-gradient(circle at 85% 15%, rgba(31, 111, 91, 0.28), transparent 42%),
                radial-gradient(circle at 12% 88%, rgba(200, 141, 44, 0.16), transparent 36%),
                linear-gradient(145deg, #0b1b29 0%, #0f2537 55%, #153c48 100%);
            color: #0f2537;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .td-login-wrap {
            width: 100%;
            max-width: 430px;
        }
        .td-brand-header {
            text-align: center;
            color: #ffffff;
            margin-bottom: 1.35rem;
        }
        .td-brand-link {
            display: inline-flex;
            align-items: center;
            gap: 0.7rem;
            text-decoration: none;
            color: #ffffff;
            font-size: 1.55rem;
            font-weight: 800;
            letter-spacing: -0.02em;
        }
        .td-brand-sub {
            margin: 0.45rem 0 0;
            font-size: 0.88rem;
            color: #b9cedb;
        }
        .td-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 2rem 1.85rem;
            box-shadow: 0 22px 50px rgba(0, 0, 0, 0.34);
            border: 1px solid rgba(255, 255, 255, 0.12);
        }
        .td-card-title {
            margin: 0 0 0.25rem;
            font-size: 1.25rem;
            font-weight: 800;
            color: #0f2537;
        }
        .td-card-desc {
            margin: 0 0 1.4rem;
            font-size: 0.9rem;
            color: #4b6172;
        }
        .td-field {
            margin-bottom: 1rem;
        }
        .td-label {
            display: block;
            font-size: 0.84rem;
            font-weight: 700;
            color: #0f2537;
            margin-bottom: 0.35rem;
        }
        .td-input {
            width: 100%;
            padding: 0.72rem 0.85rem;
            font-size: 0.96rem;
            border: 1.5px solid #cfd9df;
            border-radius: 10px;
            outline: none;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .td-input:focus {
            border-color: #1f6f5b;
            box-shadow: 0 0 0 3px rgba(31, 111, 91, 0.16);
        }
        .td-remember {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.88rem;
            color: #4b6172;
            margin: 0.9rem 0 1.35rem;
        }
        .td-remember input {
            accent-color: #1f6f5b;
            width: 16px;
            height: 16px;
        }
        .td-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }
        .td-back-link {
            font-size: 0.86rem;
            color: #3a5164;
            text-decoration: none;
            font-weight: 600;
        }
        .td-back-link:hover {
            color: #1f6f5b;
            text-decoration: underline;
        }
        .td-submit {
            background: #1f6f5b;
            color: #ffffff;
            border: 0;
            border-radius: 10px;
            padding: 0.75rem 1.45rem;
            font-size: 0.95rem;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.15s ease;
        }
        .td-submit:hover {
            background: #155343;
        }
        .td-alert {
            background: #fdf2f2;
            border: 1px solid #f5c2c7;
            color: #842029;
            border-radius: 10px;
            padding: 0.75rem 0.95rem;
            font-size: 0.86rem;
            margin-bottom: 1rem;
        }
        .td-status {
            background: #eef6f3;
            border: 1px solid #b8e0d2;
            color: #155343;
            border-radius: 10px;
            padding: 0.75rem 0.95rem;
            font-size: 0.86rem;
            margin-bottom: 1rem;
        }
        .td-foot {
            text-align: center;
            margin-top: 1.15rem;
            font-size: 0.8rem;
            color: #9bb3c4;
        }
    </style>
</head>
<body>
    <div class="td-login-wrap">
        <div class="td-brand-header">
            <a class="td-brand-link" href="/">
                <x-application-logo style="width:42px;height:42px;" />
                <span>TerraDrop</span>
            </a>
            <p class="td-brand-sub">Laboratório de Cartografia e Ensino de Geografia · Campus Prof. Alberto Carvalho</p>
        </div>

        <div class="td-card">
            {{ $slot }}
        </div>

        <p class="td-foot">Portal de Acervo Digital e Solicitações Cartográficas · Arthur Soares Santana</p>
    </div>
</body>
</html>
