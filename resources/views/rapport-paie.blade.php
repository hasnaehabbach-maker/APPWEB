<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WorkSync - Rapport & Paie</title>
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
        .main-content { 
            padding: 40px; 
        }
        .card-custom {
            background: white;
            border-radius: 16px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.03);
            border: none;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar shadow">
            <h3 class="text-center fw-bold mb-4 text-white pt-2">WorkSync</h3>
            <div class="nav flex-column">
                <a class="nav-link" href="/dashboard"><i class="fa-solid fa-chart-pie me-2"></i> Dashboard</a>
                <a class="nav-link" href="/employees"><i class="fa-solid fa-users me-2"></i> Employés</a>
                <a class="nav-link" href="/pointage"><i class="fa-solid fa-calendar-check me-2"></i> Pointage</a>
                <a class="nav-link active" href="/rapport-paie"><i class="fa-solid fa-file-invoice-dollar me-2"></i> Rapport & Paie</a>
            </div>
        </div>

        <div class="col-md-10 main-content">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h2 class="fw-bold text-dark m-0">💵 Rapport & Gestion des Paies</h2>
                    <p class="text-muted">Générez les rapports mensuels et gérez la clôture des salaires</p>
                </div>
            </div>

            <div class="card card-custom p-4 mb-4 bg-dark text-white shadow-sm">
                <div class="row align-items-end g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-bold text-warning">Sélectionner l'employé</label>
                        <select id="selectEmploye" class="form-select bg-secondary text-white border-0 py-2">
                            <option value="">-- Choisir un employé --</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold text-warning">Sélectionner le Mois</label>
                        <input type="month" id="inputMois" value="2026-05" class="form-control bg-secondary text-white border-0 py-2">
                    </div>
                    <div class="col-md-4">
                        <button id="btnGenerer" class="btn btn-warning w-100 fw-bold py-2 shadow-sm text-dark">
                            <i class="fas fa-sync-alt mr-2"></i> Générer le récapitulatif
                        </button>
                    </div>
                </div>
            </div>

            <div id="zoneResultat" class="row g-4 d-none">
                
                <div class="col-md-7">
                    <div class="card card-custom p-4 shadow-sm h-100">
                        <h4 class="fw-bold text-dark mb-3 border-bottom pb-2">Détails des présences du mois</h4>
                        <div class="table-responsive">
                            <table class="table table-striped table-hover text-center align-middle">
                                <thead class="table-dark">
                                    <tr>
                                        <th>Date</th>
                                        <th>HN</th>
                                        <th>HD</th>
                                        <th>Panier</th>
                                        <th>Prime</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyDetails">
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="col-md-5">
                    <div class="card card-custom p-4 shadow-sm border-top border-warning" style="border-top-width: 5px !important;">
                        <h4 class="fw-bold text-dark text-center mb-4">Calcul du Salaire</h4>
                        
                        <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                            <span class="text-muted">Heures Normales (HN) :</span>
                            <span id="lblHN" class="fw-bold text-dark">0 h</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                            <span class="text-muted">Heures Sup / Dimanche (HD) :</span>
                            <span id="lblHD" class="fw-bold text-dark">0 h</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                            <span class="text-muted">Nombre de Paniers :</span>
                            <span id="lblPanier" class="fw-bold text-dark">0</span>
                        </div>
                        <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                            <span class="text-muted">Jours avec Prime Chantier :</span>
                            <span id="lblPrime" class="fw-bold text-dark">0 jours</span>
                        </div>
                        
                        <div class="text-center my-4 bg-light p-3 rounded shadow-inner">
                            <h6 class="text-uppercase tracking-wider text-muted mb-1 small fw-bold">Net à Payer Total</h6>
                            <h2 id="lblSalaireTotal" class="text-success fw-bold m-0">0.00 DHS</h2>
                        </div>

                        <button id="btnCloturer" class="btn btn-success btn-lg w-100 fw-bold shadow">
                            <i class="fas fa-lock me-2"></i> Valider & Clôturer le Mois
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script>
// Déclaration des variables globales alignées avec les clés du contrôleur Laravel
let globalTotalHeuresSansDimanche = 0;
let globalHeuresDimanche = 0;
let globalHeuresDejeuner = 0;
let globalSalaireFinal = 0;

document.addEventListener('DOMContentLoaded', function() {
    // Récupérer la liste des employés au chargement de la page
    fetch('/api/employes')
        .then(res => res.json())
        .then(data => {
            let select = document.getElementById('selectEmploye');
            data.forEach(emp => {
                let opt = document.createElement('option');
                opt.value = emp.id;
                opt.innerText = `${emp.prenom} ${emp.nom}`;
                select.appendChild(opt);
            });
        });
});

document.getElementById('btnGenerer').addEventListener('click', function() {
    let empId = document.getElementById('selectEmploye').value;
    let moisId = document.getElementById('inputMois').value;

    if(!empId) { alert('Veuillez choisir un employé'); return; }

    fetch('/pointage/recapitulatif', {
        method: 'POST',
        headers: { 
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ employe_id: empId, mois: moisId })
    })
    .then(res => res.json())
    .then(res => {
        if(res.success) {
            document.getElementById('zoneResultat').classList.remove('d-none');
            
            let tbody = document.getElementById('tbodyDetails');
            tbody.innerHTML = '';
            res.details.forEach(jour => {
                tbody.innerHTML += `<tr>
                    <td>${jour.date_pointage}</td>
                    <td><span class="badge bg-secondary">${jour.heures_normales}h</span></td>
                    <td><span class="badge bg-warning text-dark">${jour.heures_supplementaires}h</span></td>
                    <td>${jour.panier}</td>
                    <td>${jour.prime_chantier ? '<span class="text-success">✅</span>' : '<span class="text-danger">❌</span>'}</td>
                </tr>`;
            });

            if(res.details.length === 0) {
                tbody.innerHTML = '<tr><td colspan="5" class="text-muted py-4">Aucun pointage trouvé pour ce mois.</td></tr>';
            }

            // Mise à jour de l'interface graphique avec les clés exactes renvoyées par Laravel
            document.getElementById('lblHN').innerText = res.cumuls.total_heures_sans_dimanche + " h";
            document.getElementById('lblHD').innerText = res.cumuls.heures_dimanche + " h";
            document.getElementById('lblPanier').innerText = res.cumuls.heures_dejeuner;
            document.getElementById('lblPrime').innerText = res.cumuls.jours_prime + " jours";
            document.getElementById('lblSalaireTotal').innerText = res.cumuls.total_payer.toFixed(2) + " DHS";

            // Sauvegarde des données dans les variables globales pour l'action de clôture
            globalTotalHeuresSansDimanche = res.cumuls.total_heures_sans_dimanche;
            globalHeuresDimanche = res.cumuls.heures_dimanche;
            globalHeuresDejeuner = res.cumuls.heures_dejeuner;
            globalSalaireFinal = res.cumuls.total_payer;
        }
    });
});

document.getElementById('btnCloturer').addEventListener('click', function() {
    if(!confirm("Voulez-vous vraiment clôturer ce mois ?")) return;

    // Préparation de l'objet data pour correspondre exactement aux règles de validation du contrôleur
    let data = {
        employe_id: document.getElementById('selectEmploye').value,
        mois: document.getElementById('inputMois').value,
        total_heures_sans_dimanche: globalTotalHeuresSansDimanche,
        heures_dimanche: globalHeuresDimanche,
        heures_dejeuner: globalHeuresDejeuner,
        total_payer: globalSalaireFinal
    };

    fetch('/pointage/cloturer', {
        method: 'POST',
        headers: { 
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(data)
    })
    .then(res => res.json())
    .then(res => {
        if(res.success) {
            alert(res.message);
        } else {
            alert("Erreur lors de la clôture.");
        }
    })
    .catch(err => console.error("Erreur détectée :", err));
});
</script>
</body>
</html>