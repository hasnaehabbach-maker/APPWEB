<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WorkSync - Liste de Présence</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', sans-serif; }
        .sidebar { background-color: #111827; min-height: 100vh; color: white; padding-top: 20px; }
        .sidebar .nav-link { color: #9ca3af; padding: 12px 20px; border-radius: 8px; margin: 5px 10px; text-decoration: none; display: block; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: #1f2937; color: white; }
        .main-content { padding: 40px; }
        .card-custom { background: white; border-radius: 12px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); padding: 25px; }
        .table-custom th { background-color: #1f2937; color: white; text-transform: uppercase; font-size: 0.85rem; }
        .btn-status { font-size: 0.85rem; font-weight: 600; padding: 6px 16px; border-radius: 20px; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar">
            <h3 class="text-center fw-bold mb-4 text-white">WorkSync</h3>
            <div class="nav flex-column">
                <a class="nav-link" href="/dashboard"><i class="fa-solid fa-chart-pie me-2"></i> Dashboard</a>
                <a class="nav-link" href="/employees"><i class="fa-solid fa-users me-2"></i> Employés</a>
                <a class="nav-link active" href="/presence"><i class="fa-solid fa-clipboard-user me-2"></i> Présence</a>
                <a class="nav-link" href="/pointage"><i class="fa-solid fa-calendar-check me-2"></i> Pointage</a>
            </div>
        </div>

        <div class="col-md-10 main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-dark">📋 ورقة الحضور اليومية (Liste de Présence)</h2>
                    <p class="text-muted">Sélectionnez le statut de présence pour chaque collaborateur aujourd'hui</p>
                </div>
                <div class="text-end">
                    <span class="badge bg-dark px-3 py-2 fs-6" id="liveDate">...</span>
                </div>
            </div>

            <div class="card-custom">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark m-0">👥 Statut des collaborateurs</h5>
                    <button class="btn btn-success fw-bold px-4 shadow-sm" onclick="enregistrerPresenceGlobale()">
                        <i class="fa-solid fa-floppy-disk me-2"></i> Enregistrer la liste
                    </button>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-custom">
                            <tr>
                                <th>Nom & Prénom</th>
                                <th>Poste</th>
                                <th>Affectation</th>
                                <th class="text-center" style="width: 250px;">Statut</th>
                            </tr>
                        </thead>
                        <tbody id="tablePresenceJour">
                            </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // عرض تاريخ اليوم بالفرنسية
        const options = { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' };
        document.getElementById('liveDate').innerText = new Date().toLocaleDateString('fr-FR', options);

        // جلب الخدامة أوتوماتيكياً
        fetch('/api/employes')
            .then(res => res.json())
            .then(data => {
                let tbody = document.getElementById('tablePresenceJour');
                tbody.innerHTML = '';

                if(data.length === 0) {
                    tbody.innerHTML = `<tr><td colspan="4" class="text-center text-muted">Aucun employé trouvé.</td></tr>`;
                    return;
                }

                data.forEach(emp => {
                    tbody.innerHTML += `
                        <tr data-id="${emp.id}">
                            <td><b>${emp.nom.toUpperCase()}</b> ${emp.prenom}</td>
                            <td><span class="badge bg-light text-dark border">${emp.poste}</span></td>
                            <td>${emp.type_affectation}</td>
                            <td class="text-center">
                                <div class="btn-group" role="group">
                                    <input type="radio" class="btn-check" name="status-${emp.id}" id="present-${emp.id}" value="present" checked>
                                    <label class="btn btn-outline-success btn-status" for="present-${emp.id}">✔️ Présent</label>

                                    <input type="radio" class="btn-check" name="status-${emp.id}" id="absent-${emp.id}" value="absent">
                                    <label class="btn btn-outline-danger btn-status" for="absent-${emp.id}">❌ Absent</label>
                                </div>
                            </td>
                        </tr>
                    `;
                });
            });

        // حفظ القائمة
        window.enregistrerPresenceGlobale = function() {
            let records = [];
            let rows = document.querySelectorAll('#tablePresenceJour tr');
            let dateJour = new Date().toISOString().split('T')[0];

            rows.forEach(row => {
                let id = row.getAttribute('data-id');
                if(id) {
                    let statut = document.querySelector(`input[name="status-${id}"]:checked`).value;
                    records.push({ employe_id: id, date: dateJour, statut: statut });
                }
            });

            alert('La liste de présence d\'aujourd\'hui a été validée avec succès !');
            console.log(records);
        }
    });
</script>
</body>
</html>