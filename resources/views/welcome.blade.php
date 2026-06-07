<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WorkSync - Bienvenue</title>
    <!-- Bootstrap 5 & FontAwesome Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            color: #ffffff;
            font-family: 'Segoe UI', system-ui, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .welcome-card {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 40px;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
        .brand-logo {
            font-size: 3.5rem;
            font-weight: 800;
            color: #f59e0b; /* اللون الأصفر المميز للبروجي */
            letter-spacing: -1px;
        }
        .btn-custom-login {
            background-color: #f59e0b;
            color: #1e293b;
            font-weight: 700;
            border: none;
            transition: all 0.3s ease;
        }
        .btn-custom-login:hover {
            background-color: #d97706;
            color: #ffffff;
            transform: translateY(-2px);
        }
        .btn-custom-outline {
            color: #9ca3af;
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }
        .btn-custom-outline:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #ffffff;
            border-color: #ffffff;
        }
        .feature-badge {
            background: rgba(245, 158, 11, 0.1);
            color: #f59e0b;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 0.8rem;
            font-weight: 600;
        }
    </style>
</head>
<body>

<div class="container d-flex justify-content-center">
    <div class="welcome-card text-center shadow-lg">
        
        <!-- Logo / Name -->
        <div class="mb-3">
            <span class="brand-logo"><i class="fa-solid fa-industry me-2"></i>WorkSync</span>
            <div class="mt-2">
                <span class="feature-badge text-uppercase">Gestion RH & Pointage</span>
            </div>
        </div>

        <!-- Description -->
        <p class="text-muted fs-5 mb-5 px-3">
            Bienvenue sur votre plateforme de gestion des équipes, suivi du pointage horaire et des feuilles de présence.
        </p>

        <!-- Actions Buttons -->
        <div class="d-grid gap-3 max-width-button">
            <!-- زر تسجيل الدخول (Connexion) -->
            <a href="/login" class="btn btn-lg btn-custom-login py-3 shadow-sm">
                <i class="fa-solid fa-right-to-bracket me-2"></i> Se connecter (Connexion)
            </a>
            
            <div class="text-muted my-2 small">OU ACCÉDER DIRECTEMENT</div>

            <!-- أزرار الانتقال السريع للمشروع بدون قيود -->
            <div class="row g-2">
                <div class="col-6">
                    <a href="/dashboard" class="btn btn-custom-outline w-100 py-2.5">
                        <i class="fa-solid fa-chart-pie me-2"></i> Dashboard
                    </a>
                </div>
                <div class="col-6">
                    <a href="/presence" class="btn btn-custom-outline w-100 py-2.5">
                        <i class="fa-solid fa-table-list me-2"></i> Présence
                    </a>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="mt-5 text-muted small border-top pt-3 border-secondary border-opacity-25">
            &copy; 2026 WorkSync - Système de Gestion Interne.
        </div>
        
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>