<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>WorkSync - Gestion des Employés</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    
    <style>
        body { background-color: #f4f6f9; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        .sidebar { background-color: #111827; min-height: 100vh; color: white; padding-top: 20px; }
        .sidebar .nav-link { color: #9ca3af; font-weight: 500; padding: 12px 20px; border-radius: 8px; margin: 5px 10px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background-color: #1f2937; color: white; }
        .main-content { padding: 40px; }
        .card-custom { background: white; border: none; border-radius: 12px; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05); padding: 25px; margin-bottom: 30px; }
        .table-custom th { background-color: #1f2937; color: white; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.5px; }
        .badge-affectation { background-color: #e0f2fe; color: #0369a1; padding: 6px 12px; border-radius: 20px; font-weight: 500; font-size: 0.85rem; }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-md-2 sidebar d-flex flex-column">
            <h3 class="text-center fw-bold mb-4 px-3 text-white">WorkSync</h3>
            <ul class="nav flex-column flex-grow-1">
                <li class="nav-item"><a class="nav-link" href="/dashboard"><i class="fa-solid fa-chart-pie me-2"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link active" href="/employees"><i class="fa-solid fa-users me-2"></i> Employés</a></li>
                <li class="nav-item"><a class="nav-link" href="/presence"><i class="fa-solid fa-table-list me-2"></i> Feuille de présence</a></li>
                <li class="nav-item"><a class="nav-link" href="/pointage"><i class="fa-solid fa-calendar-check me-2"></i> Pointage</a></li>
            </ul>
        </div>

        <div class="col-md-10 main-content">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bold text-dark">👷 Gestion des Équipes et Employés</h2>
                <div>
                    <button class="btn btn-primary me-2 px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalChef">
                        <i class="fa-solid fa-user-tie me-2"></i> Ajouter un Chef
                    </button>
                    <button class="btn btn-success px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalEmploye">
                        <i class="fa-solid fa-user-plus me-2"></i> Ajouter un Employé
                    </button>
                </div>
            </div>

            <div class="card-custom">
                <h5 class="fw-bold text-primary mb-3"><i class="fa-solid fa-star me-2"></i> Liste des Chefs d'Équipe</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-custom">
                            <tr>
                                <th>Nom & Prénom</th>
                                <th>Poste</th>
                                <th>Affectation</th>
                                <th>Taux Horaire</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody id="tableChefs"></tbody>
                    </table>
                </div>
            </div>

            <div class="card-custom">
                <h5 class="fw-bold text-success mb-3"><i class="fa-solid fa-person me-2"></i> Liste des Employés</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-custom">
                            <tr>
                                <th>Nom & Prénom</th>
                                <th>Chef Responsable</th>
                                <th>Poste Exact</th>
                                <th>Affectation</th>
                                <th>Taux Horaire</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody id="tableEmployes"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="modalChef" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title fw-bold">👤 Nouveau Chef d'Équipe</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formChef">
                <div class="modal-body p-4">
                    <div class="row mb-3">
                        <div class="col"><label class="form-label fw-semibold">Nom</label><input type="text" id="nomChef" class="form-control" required></div>
                        <div class="col"><label class="form-label fw-semibold">Prénom</label><input type="text" id="prenomChef" class="form-control" required></div>
                    </div>
                    <div class="mb-3"><label class="form-label fw-semibold">Adresse Email</label><input type="email" id="emailChef" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label fw-semibold">Poste</label><input type="text" id="posteChef" class="form-control" required></div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Affectation</label>
                        <select id="affectationChef" class="form-select" required>
                            <option value="Chantier">Chantier</option>
                            <option value="Atelier - Aluminium">Atelier - Aluminium</option>
                            <option value="Atelier - Vernis">Atelier - Vernis</option>
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label fw-semibold">Taux Horaire (DHS)</label><input type="number" id="tauxChef" class="form-control" step="0.01" required></div>
                </div>
                <div class="modal-footer border-0 p-3">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-primary">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEmploye" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold">👷 Nouvel Employé</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEmploye">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Chef Responsable</label>
                        <select id="selectChef" class="form-select" required></select>
                    </div>
                    <div class="row mb-3">
                        <div class="col"><label class="form-label fw-semibold">Nom</label><input type="text" id="nomEmp" class="form-control" required></div>
                        <div class="col"><label class="form-label fw-semibold">Prénom</label><input type="text" id="prenomEmp" class="form-control" required></div>
                    </div>
                    <div class="mb-3"><label class="form-label fw-semibold">Adresse Email</label><input type="email" id="emailEmp" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label fw-semibold">Poste Exact</label><input type="text" id="posteEmp" class="form-control" required></div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Affectation</label>
                        <select id="affectationEmp" class="form-select" required>
                            <option value="Chantier">Chantier</option>
                            <option value="Atelier - Aluminium">Atelier - Aluminium</option>
                            <option value="Atelier - Vernis">Atelier - Vernis</option>
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label fw-semibold">Taux Horaire (DHS)</label><input type="number" id="tauxEmp" class="form-control" step="0.01" required></div>
                </div>
                <div class="modal-footer border-0 p-3">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-success">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditChef" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-bold">📝 Modifier le Chef d'Équipe</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditChef">
                <input type="hidden" id="editChefId">
                <div class="modal-body p-4">
                    <div class="row mb-3">
                        <div class="col"><label class="form-label fw-semibold">Nom</label><input type="text" id="editNomChef" class="form-control" required></div>
                        <div class="col"><label class="form-label fw-semibold">Prénom</label><input type="text" id="editPrenomChef" class="form-control" required></div>
                    </div>
                    <div class="mb-3"><label class="form-label fw-semibold">Poste</label><input type="text" id="editPosteChef" class="form-control" required></div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Affectation</label>
                        <select id="editAffectationChef" class="form-select" required>
                            <option value="Chantier">Chantier</option>
                            <option value="Atelier - Aluminium">Atelier - Aluminium</option>
                            <option value="Atelier - Vernis">Atelier - Vernis</option>
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label fw-semibold">Taux Horaire (DHS)</label><input type="number" id="editTauxChef" class="form-control" step="0.01" required></div>
                </div>
                <div class="modal-footer border-0 p-3">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-warning fw-bold">Sauvegarder</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="modalEditEmploye" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 12px;">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-bold">📝 Modifier l'Employé</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEditEmploye">
                <input type="hidden" id="editEmpId">
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Chef Responsable</label>
                        <select id="editSelectChef" class="form-select" required></select>
                    </div>
                    <div class="row mb-3">
                        <div class="col"><label class="form-label fw-semibold">Nom</label><input type="text" id="editNomEmp" class="form-control" required></div>
                        <div class="col"><label class="form-label fw-semibold">Prénom</label><input type="text" id="editPrenomEmp" class="form-control" required></div>
                    </div>
                    <div class="mb-3"><label class="form-label fw-semibold">Poste Exact</label><input type="text" id="editPosteEmp" class="form-control" required></div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Affectation</label>
                        <select id="editAffectationEmp" class="form-select" required>
                            <option value="Chantier">Chantier</option>
                            <option value="Atelier - Aluminium">Atelier - Aluminium</option>
                            <option value="Atelier - Vernis">Atelier - Vernis</option>
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label fw-semibold">Taux Horaire (DHS)</label><input type="number" id="editTauxEmp" class="form-control" step="0.01" required></div>
                </div>
                <div class="modal-footer border-0 p-3">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-warning fw-bold">Sauvegarder</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let tousLesChefs = []; // لترحيل قائمة الشيفان بسهولة لخيارات التعديل

    document.addEventListener('DOMContentLoaded', function() {
        chargerChefs();
        chargerEmployes();

        // 1. Ajouter Chef
        document.getElementById('formChef').addEventListener('submit', function(e) {
            e.preventDefault();
            let data = {
                nom: document.getElementById('nomChef').value,
                prenom: document.getElementById('prenomChef').value,
                email: document.getElementById('emailChef').value,
                poste: document.getElementById('posteChef').value,
                type_affectation: document.getElementById('affectationChef').value,
                taux_horaire: document.getElementById('tauxChef').value
            };
            fetch('/api/chefs', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(data)
            }).then(() => {
                document.getElementById('formChef').reset();
                bootstrap.Modal.getInstance(document.getElementById('modalChef')).hide();
                chargerChefs();
            });
        });

        // 2. Ajouter Employé
        document.getElementById('formEmploye').addEventListener('submit', function(e) {
            e.preventDefault();
            let data = {
                chef_equipe_id: document.getElementById('selectChef').value,
                nom: document.getElementById('nomEmp').value,
                prenom: document.getElementById('prenomEmp').value,
                email: document.getElementById('emailEmp').value,
                poste: document.getElementById('posteEmp').value,
                type_affectation: document.getElementById('affectationEmp').value,
                taux_horaire: document.getElementById('tauxEmp').value
            };
            fetch('/api/employes', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(data)
            }).then(() => {
                document.getElementById('formEmploye').reset();
                bootstrap.Modal.getInstance(document.getElementById('modalEmploye')).hide();
                chargerEmployes();
            });
        });

        // 3. Soumettre Modification Chef
        document.getElementById('formEditChef').addEventListener('submit', function(e) {
            e.preventDefault();
            let id = document.getElementById('editChefId').value;
            let data = {
                nom: document.getElementById('editNomChef').value,
                prenom: document.getElementById('editPrenomChef').value,
                poste: document.getElementById('editPosteChef').value,
                type_affectation: document.getElementById('editAffectationChef').value,
                taux_horaire: document.getElementById('editTauxChef').value
            };
            fetch(`/api/chefs/${id}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(data)
            }).then(() => {
                bootstrap.Modal.getInstance(document.getElementById('modalEditChef')).hide();
                chargerChefs();
                chargerEmployes();
            });
        });

        // 4. Soumettre Modification Employé
        document.getElementById('formEditEmploye').addEventListener('submit', function(e) {
            e.preventDefault();
            let id = document.getElementById('editEmpId').value;
            let data = {
                chef_equipe_id: document.getElementById('editSelectChef').value,
                nom: document.getElementById('editNomEmp').value,
                prenom: document.getElementById('editPrenomEmp').value,
                poste: document.getElementById('editPosteEmp').value,
                type_affectation: document.getElementById('editAffectationEmp').value,
                taux_horaire: document.getElementById('editTauxEmp').value
            };
            fetch(`/api/employes/${id}`, {
                method: 'PUT',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify(data)
            }).then(() => {
                bootstrap.Modal.getInstance(document.getElementById('modalEditEmploye')).hide();
                chargerEmployes();
            });
        });

        function chargerChefs() {
            fetch('/api/chefs').then(res => res.json()).then(data => {
                tousLesChefs = data;
                let tbody = document.getElementById('tableChefs');
                let select = document.getElementById('selectChef');
                let editSelect = document.getElementById('editSelectChef');
                tbody.innerHTML = '';
                select.innerHTML = '<option value="">-- Choisir un chef --</option>';
                editSelect.innerHTML = '<option value="">-- Choisir un chef --</option>';
                
                data.forEach(chef => {
                    tbody.innerHTML += `<tr>
                        <td><b>${chef.nom.toUpperCase()}</b> ${chef.prenom}</td>
                        <td>${chef.poste}</td>
                        <td><span class="badge-affectation">${chef.type_affectation}</span></td>
                        <td class="text-success fw-bold">${chef.taux_horaire} DHS</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-warning me-1" onclick="ouvrirEditChef(${chef.id})"><i class="fa-solid fa-pen"></i></button>
                            <button class="btn btn-sm btn-outline-danger" onclick="supprimerChef(${chef.id})"><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>`;
                    select.innerHTML += `<option value="${chef.id}">${chef.nom} ${chef.prenom}</option>`;
                    editSelect.innerHTML += `<option value="${chef.id}">${chef.nom} ${chef.prenom}</option>`;
                });
            });
        }

        function chargerEmployes() {
            fetch('/api/employes').then(res => res.json()).then(data => {
                let tbody = document.getElementById('tableEmployes');
                tbody.innerHTML = '';
                data.forEach(emp => {
                    let chefNom = emp.chef_equipe ? `${emp.chef_equipe.nom} ${emp.chef_equipe.prenom}` : 'Aucun';
                    tbody.innerHTML += `<tr>
                        <td><b>${emp.nom.toUpperCase()}</b> ${emp.prenom}</td>
                        <td class="text-primary fw-semibold">${chefNom}</td>
                        <td>${emp.poste}</td>
                        <td><span class="badge-affectation">${emp.type_affectation}</span></td>
                        <td class="text-success fw-bold">${emp.taux_horaire} DHS</td>
                        <td class="text-center">
                            <button class="btn btn-sm btn-outline-warning me-1" onclick="ouvrirEditEmploye(${emp.id})"><i class="fa-solid fa-pen"></i></button>
                            <button class="btn btn-sm btn-outline-danger" onclick="supprimerEmploye(${emp.id})"><i class="fa-solid fa-trash"></i></button>
                        </td>
                    </tr>`;
                });
            });
        }

        // فتح الـ Modal ملئ ببيانات الشيف المراد تعديله
        window.ouvrirEditChef = function(id) {
            let chef = tousLesChefs.find(c => c.id == id);
            if(chef) {
                document.getElementById('editChefId').value = chef.id;
                document.getElementById('editNomChef').value = chef.nom;
                document.getElementById('editPrenomChef').value = chef.prenom;
                document.getElementById('editPosteChef').value = chef.poste;
                document.getElementById('editAffectationChef').value = chef.type_affectation;
                document.getElementById('editTauxChef').value = chef.taux_horaire;
                new bootstrap.Modal(document.getElementById('modalEditChef')).show();
            }
        }

        // فتح الـ Modal ملئ ببيانات الخدام المراد تعديله
        window.ouvrirEditEmploye = function(id) {
            fetch('/api/employes').then(res => res.json()).then(data => {
                let emp = data.find(e => e.id == id);
                if(emp) {
                    document.getElementById('editEmpId').value = emp.id;
                    document.getElementById('editSelectChef').value = emp.chef_equipe_id || '';
                    document.getElementById('editNomEmp').value = emp.nom;
                    document.getElementById('editPrenomEmp').value = emp.prenom;
                    document.getElementById('editPosteEmp').value = emp.poste;
                    document.getElementById('editAffectationEmp').value = emp.type_affectation;
                    document.getElementById('editTauxEmp').value = emp.taux_horaire;
                    new bootstrap.Modal(document.getElementById('modalEditEmploye')).show();
                }
            });
        }

        window.supprimerChef = function(id) {
            if(confirm('Supprimer ce chef ?')) {
                fetch(`/api/chefs/${id}`, { method: 'DELETE' }).then(() => { chargerChefs(); chargerEmployes(); });
            }
        }
        window.supprimerEmploye = function(id) {
            if(confirm('Supprimer cet employé ?')) {
                fetch(`/api/employes/${id}`, { method: 'DELETE' }).then(() => chargerEmployes());
            }
        }
    });
</script>
</body>
</html>