<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WorkSync - Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body { 
            background-color: #f8fafc; 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
        }
        .sidebar { 
            background-color: #111827; 
            min-height: 100vh; 
            color: white; 
            padding-top: 20px; 
            display: flex;
            flex-column: column;
            justify-content: space-between;
            padding-bottom: 20px;
        }
        .sidebar .nav-link { 
            color: #9ca3af; 
            padding: 12px 20px; 
            border-radius: 8px; 
            margin: 5px 10px; 
            text-decoration: none; 
            display: block; 
            font-weight: 500;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { 
            background-color: #1f2937; 
            color: white; 
        }
        .sidebar .logout-link {
            color: #ef4444;
            font-weight: bold;
            transition: all 0.2s;
        }
        .sidebar .logout-link:hover {
            background-color: rgba(239, 68, 68, 0.1);
            color: #f87171;
        }
        .main-content { 
            padding: 40px; 
        }
        .card-stat { 
            background: white; 
            border-radius: 16px; 
            box-shadow: 0 4px 12px rgba(0,0,0,0.03); 
            padding: 30px; 
            border-left: 6px solid; 
            transition: transform 0.2s;
        }
        .card-stat:hover {
            transform: translateY(-5px);
        }
        .icon-box {
            width: 55px;
            height: 55px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar shadow d-flex flex-column justify-content-between">
            <div>
                <h3 class="text-center fw-bold mb-4 text-white pt-2">WorkSync</h3>
                <div class="nav flex-column">
                    <a class="nav-link active" href="/dashboard"><i class="fa-solid fa-chart-pie me-2"></i> Dashboard</a>
                    <a class="nav-link" href="/employees"><i class="fa-solid fa-users me-2"></i> Employés</a>
                    <a class="nav-link" href="/pointage"><i class="fa-solid fa-calendar-check me-2"></i> Pointage</a>
                    <a class="nav-link" href="/rapport-paie"><i class="fa-solid fa-file-invoice-dollar me-2"></i> Rapport & Paie</a>
                </div>
            </div>

            <div class="px-2">
                <hr class="text-secondary mx-2">
                <a class="nav-link logout-link" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class="fa-solid fa-right-from-bracket me-2"></i> Déconnexion
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </div>

        <div class="col-md-10 main-content">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h2 class="fw-bold text-dark m-0">📊 Tableau de Bord</h2>
                    <p class="text-muted">Bienvenue sur votre espace de suivi WorkSync</p>
                </div>
                <span class="badge bg-dark px-3 py-2 fs-6" id="liveDate">Mai 2026</span>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card-stat d-flex align-items-center justify-content-between" style="border-left-color: #3b82f6;">
                        <div>
                            <h6 class="text-muted text-uppercase fw-bold small">Chefs d'Équipe</h6>
                            <h2 class="fw-bold text-dark m-0" id="totalChefs">...</h2>
                        </div>
                        <div class="icon-box bg-primary bg-opacity-10 text-primary">
                            <i class="fa-solid fa-user-tie"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card-stat d-flex align-items-center justify-content-between" style="border-left-color: #10b981;">
                        <div>
                            <h6 class="text-muted text-uppercase fw-bold small">Total Employés</h6>
                            <h2 class="fw-bold text-dark m-0" id="totalEmployes">...</h2>
                        </div>
                        <div class="icon-box bg-success bg-opacity-10 text-success">
                            <i class="fa-solid fa-users"></i>
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card-stat d-flex align-items-center justify-content-between" style="border-left-color: #f59e0b;">
                        <div>
                            <h6 class="text-muted text-uppercase fw-bold small">Heures Globales</h6>
                            <h2 class="fw-bold text-dark m-0" id="totalHeures">48 h</h2>
                        </div>
                        <div class="icon-box bg-warning bg-opacity-10 text-warning">
                            <i class="fa-solid fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Horloge / Date actuelle
        const options = { month: 'long', year: 'numeric' };
        document.getElementById('liveDate').innerText = new Date().toLocaleDateString('fr-FR', options);

        // Récupérer le nombre de Chefs
        fetch('/api/chefs')
            .then(res => res.json())
            .then(data => {
                document.getElementById('totalChefs').innerText = data.length;
            }).catch(err => document.getElementById('totalChefs').innerText = '0');  
            
        // Récupérer le nombre d'employés
        fetch('/api/employes')
            .then(res => res.json())
            .then(data => {
                document.getElementById('totalEmployes').innerText = data.length;
            }).catch(err => document.getElementById('totalEmployes').innerText = '0');
    });
</script>
</body>
</html>