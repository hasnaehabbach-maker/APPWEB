<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WorkSync - Pointage</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body { background-color: #f8fafc; font-family: 'Segoe UI', sans-serif; }
        .sidebar { background-color: #111827; min-height: 100vh; color: white; padding-top: 20px; }
        .sidebar .nav-link { color: #9ca3af; padding: 12px 20px; border-radius: 8px; margin: 5px 10px; text-decoration: none; display: block; font-weight: 500; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: #1f2937; color: white; }
        .main-content { padding: 40px; }
        .card-custom { background: white; border-radius: 16px; box-shadow: 0 4px 12px rgba(0,0,0,0.02); border: none; padding: 25px; }
        
        /* 📅 ستايل الرزنامة التفاعلية النقي */
        .calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 8px; text-align: center; }
        .calendar-header { font-weight: bold; color: #4b5563; text-align: center; padding-bottom: 5px; }
        .calendar-day { 
            padding: 10px; 
            text-align: center; 
            background-color: #f3f4f6; 
            border-radius: 8px; 
            cursor: pointer; 
            font-weight: 500;
            transition: all 0.2s;
        }
        .calendar-day:hover { background-color: #e5e7eb; }
        .calendar-day.active-day { background-color: #f59e0b !important; color: white !important; font-weight: bold; box-shadow: 0 4px 10px rgba(245, 158, 11, 0.3); }
        .calendar-day.empty-day { background: transparent; cursor: default; }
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
                <a class="nav-link active" href="/pointage"><i class="fa-solid fa-calendar-check me-2"></i> Pointage</a>
                <a class="nav-link" href="/rapport-paie"><i class="fa-solid fa-file-invoice-dollar me-2"></i> Rapport & Paie</a>
            </div>
        </div>

        <div class="col-md-10 main-content">
            <h2 class="fw-bold text-dark mb-4">📅 Feuille de Pointage & Présence Quotidienne</h2>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card-custom">
                        <h4 class="fw-bold text-dark text-capitalize mb-3" id="currentMonthYear">Mai 2026</h4>
                        
                        <div class="calendar-grid mb-2">
                            <div class="calendar-header">Lu</div>
                            <div class="calendar-header">Ma</div>
                            <div class="calendar-header">Me</div>
                            <div class="calendar-header">Je</div>
                            <div class="calendar-header">Ve</div>
                            <div class="calendar-header">Sa</div>
                            <div class="calendar-header">Di</div>
                        </div>
                        <div class="calendar-grid" id="calendarDays"></div>
                        <input type="hidden" id="selectedDate">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card-custom">
                        <h4 class="fw-bold text-warning mb-4"><i class="fa-solid fa-user-clock me-2"></i>Saisie des Heures</h4>
                        <form id="formPointage">
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Sélectionner l'employé</label>
                                <select id="selectEmploye" class="form-select" required>
                                    <option value="">-- Choisir un employé --</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Heures Normales de travail</label>
                                <input type="number" id="inputHN" class="form-control" value="8" min="0" max="12" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Heures Dimanche / Supplémentaires</label>
                                <input type="number" id="inputHD" class="form-control" value="0" min="0" max="8" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label text-muted small fw-bold">Déjeuner (Nombre de repas/paniers)</label>
                                <input type="number" id="inputPanier" class="form-control" value="1" min="0" max="2" required>
                            </div>
                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="checkPrime">
                                <label class="form-check-label fw-bold small text-dark" for="checkPrime">
                                    Bénéficie d'une prime de chantier
                                </label>
                            </div>
                            <button type="submit" class="btn btn-warning w-100 fw-bold py-2 text-dark shadow-sm">
                                <i class="fa-solid fa-save me-2"></i> Enregistrer le pointage
                            </button>
                        </form>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="card-custom">
                        <h4 class="fw-bold text-success mb-3"><i class="fa-solid fa-clipboard-user me-2"></i>Présences du jour</h4>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle small text-center">
                                <thead class="table-light">
                                    <tr>
                                        <th>Employé</th>
                                        <th>HN</th>
                                        <th>HD</th>
                                        <th>Panier</th>
                                    </tr>
                                </thead>
                                <tbody id="tbodyPresences">
                                    <tr>
                                        <td colspan="4" class="text-muted py-3">Aucun pointage enregistré</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    let dateActuelle = new Date();
    let annee = dateActuelle.getFullYear();
    let mois = dateActuelle.getMonth(); 

    let jourAujourdhui = dateActuelle.getDate();
    document.getElementById('selectedDate').value =
        `${annee}-${String(mois + 1).padStart(2, '0')}-${String(jourAujourdhui).padStart(2, '0')}`;

    const options = { month: 'long', year: 'numeric' };
    document.getElementById('currentMonthYear').innerText =
        dateActuelle.toLocaleDateString('fr-FR', options);

    genererCalendrier(annee, mois);

    fetch('/api/employes')
        .then(res => res.json())
        .then(data => {
            let select = document.getElementById('selectEmploye');
            // تفريغ الأوبشنز القدام باش ما يتعاودوش
            select.innerHTML = '<option value="">-- Choisir un employé --</option>';
            data.forEach(emp => {
                let opt = document.createElement('option');
                opt.value = emp.id;
                opt.innerText = `${emp.prenom} ${emp.nom}`;
                select.appendChild(opt);
            });
        })
        .catch(err => console.error('Erreur chargement employés:', err));

    chargerPointages();
});

function genererCalendrier(annee, mois) {
    let container = document.getElementById('calendarDays');
    container.innerHTML = '';

    let premierJour = new Date(annee, mois, 1).getDay();
    premierJour = premierJour === 0 ? 7 : premierJour;

    let nombreJours = new Date(annee, mois + 1, 0).getDate();
    
    let selectedDate = document.getElementById('selectedDate').value;
    let jourSelectionne = parseInt(selectedDate.split('-')[2]);

    for (let i = 1; i < premierJour; i++) {
        container.innerHTML += `<div class="calendar-day empty-day"></div>`;
    }

    for (let jour = 1; jour <= nombreJours; jour++) {
        let activeClass = (jour === jourSelectionne) ? 'active-day' : '';
        container.innerHTML += `
            <div class="calendar-day ${activeClass}"
                 onclick="selectionnerJour(this, ${annee}, ${mois + 1}, ${jour})">
                ${jour}
            </div>`;
    }
}

function selectionnerJour(element, annee, mois, jour) {
    document.querySelectorAll('.calendar-day').forEach(d => d.classList.remove('active-day'));
    element.classList.add('active-day');

    let dateStr = `${annee}-${String(mois).padStart(2, '0')}-${String(jour).padStart(2, '0')}`;
    document.getElementById('selectedDate').value = dateStr;

    chargerPointages();
}

function chargerPointages() {
    let date = document.getElementById('selectedDate').value;

    if (!date) return;

    fetch(`/api/pointages/du-jour?date=${date}`)
        .then(res => {
            if (!res.ok) throw new Error('Erreur HTTP ' + res.status);
            return res.json();
        })
        .then(data => {
            let tbody = document.getElementById('tbodyPresences');
            tbody.innerHTML = '';

            if (data.length === 0) {
                tbody.innerHTML = `<tr>
                    <td colspan="4" class="text-muted py-3">Aucun pointage enregistré</td>
                </tr>`;
                return;
            }

            data.forEach(p => {
                tbody.innerHTML += `<tr>
                    <td class="fw-bold text-dark text-start">${p.prenom} ${p.nom}</td>
                    <td><span class="badge bg-light text-dark border">${parseFloat(p.heures_normales)}h</span></td>
                    <td><span class="badge bg-warning text-dark">${parseFloat(p.heures_supplementaires)}h</span></td>
                    <td>${p.panier}</td>
                </tr>`;
            });
        })
        .catch(err => console.error('Erreur chargerPointages:', err));
}

document.getElementById('formPointage').addEventListener('submit', function (e) {
    e.preventDefault();

    let employe_id = document.getElementById('selectEmploye').value;
    let date_pointage = document.getElementById('selectedDate').value;

    if (!employe_id || !date_pointage) {
        alert('Veuillez sélectionner un employé et une date.');
        return;
    }

    let data = {
        employe_id: employe_id,
        date_pointage: date_pointage,
        heures_normales: document.getElementById('inputHN').value,
        heures_supplementaires: document.getElementById('inputHD').value,
        panier: document.getElementById('inputPanier').value,
        prime_chantier: document.getElementById('checkPrime').checked ? 1 : 0
    };

    fetch('/api/pointages/enregistrer', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            // 🌟 الطريقة الآمنة والمباشرة لجلب الـ Token بلا أخطاء
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify(data)
    })
    .then(res => {
        if (!res.ok) throw new Error('Erreur HTTP ' + res.status);
        return res.json();
    })
    .then(res => {
        if (res.success) {
            alert('✅ Le pointage a été enregistré !');
            chargerPointages(); // تحديث الجدول فوراً ف الجنب
            
            // إعادة تعيين الحقول الإضافية فقط
            document.getElementById('inputHD').value = 0;
            document.getElementById('checkPrime').checked = false;
        } else {
            alert('❌ Erreur: ' + (res.message || 'Réponse inattendue'));
        }
    })
    .catch(err => {
        console.error('Erreur fetch enregistrer:', err);
        alert('❌ Erreur lors de l\'enregistrement. Vérifiez vos connexions.');
    });
});
</script>
</body>
</html>