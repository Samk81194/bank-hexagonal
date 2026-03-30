<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenue chez AKWABA BANK</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #ffffff;
            color: #1a1a1a;
            margin: 0;
            padding: 0;
            -webkit-font-smoothing: antialiased;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .logo {
            font-size: 24px;
            font-weight: bold;
            color: #000000;
            margin-bottom: 40px;
            text-decoration: none;
            display: inline-block;
        }
        h1 {
            font-size: 32px;
            font-weight: 700;
            letter-spacing: -0.05em;
            margin-bottom: 24px;
        }
        p {
            font-size: 16px;
            line-height: 24px;
            margin-bottom: 24px;
            color: #444444;
        }
        .info-box {
            background-color: #f9f9f9;
            border-radius: 8px;
            padding: 24px;
            margin-bottom: 32px;
            border: 1px solid #eeeeee;
        }
        .info-item {
            margin-bottom: 12px;
            font-size: 14px;
        }
        .info-item strong {
            color: #000000;
        }
        .button {
            display: inline-block;
            background-color: #000000;
            color: #ffffff !important;
            padding: 12px 24px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: 600;
            font-size: 16px;
        }
        .footer {
            margin-top: 48px;
            font-size: 12px;
            color: #888888;
            border-top: 1px solid #eeeeee;
            padding-top: 24px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="logo">AKWABA BANK.</div>
        
        <h1>Bienvenue à bord, {{ $holder_name }}!</h1>
        
        <p>Nous sommes ravis de vous compter parmi nos nouveaux clients. Votre compte bancaire a été ouvert avec succès et est prêt à être utilisé.</p>
        
        <div class="info-box">
            <div class="info-item"><strong>Numéro de compte :</strong> {{ $account_number }}</div>
            <div class="info-item"><strong>Carte Bancaire :</strong> **** **** **** {{ substr($card_number, -4) }}</div>
            <div class="info-item"><strong>Statut :</strong> <span style="color: #10b981;">Actif</span></div>
        </div>

        <a href="{{ config('app.url') }}/dashboard" class="button">Accéder au Dashboard</a>
        
        <div class="footer">
            &copy; {{ date('Y') }} Akwaba Bank Côte d'Ivoire. Tous droits réservés.<br>
            Ceci est un e-mail automatique pour votre nouveau compte.
        </div>
    </div>
</body>
</html>
