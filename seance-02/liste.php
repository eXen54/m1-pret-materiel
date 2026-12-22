<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    </ head>

<body>
    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="liste.html">Gestion Prêts</a>
            <ul class="navbar-nav">
                <li class="nav-item"><a class="nav-link active" href="liste.html">equipements /</a></li>
                <li class="nav-item"><a class="nav-link" href="formulaire.html">nouveau</a></li>
            </ul>
        </div>
    </nav>

    <main class="container my-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h1 class="h3 mb-0">equipement</h1>
            <a href="formulaire.html" class="btn btn-primary">(+) Nouveau prêt</a>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Références</th>
                        <th>Désignation</th>
                        <th>Etat</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td><code>EQ-001</code></td>
                        <td>Vidéo-projecteurs Epson ABCD-X51</td>
                        <td><span class="badge bg-success">Disponible</span></td>
                        <td class="text-end">
                            <a href="detail.html" class="btn btn-sm btn-outline-primary">Voir</a>
                        </td>
                    </tr>
                    <tr>
                        <td><code>EQ-002</code></td>
                        <td>Ordinateur portable ASus</td>
                        <td><span class="badge bg-warning ">En pret</span></td>
                        <td class="text-end">
                            <a href="detail.html" class="btn btn-sm btn-outline-primary">Voir</a>
                        </td>
                    </tr>
                    <tr>
                        <td><code>EQ-004</code></td>
                        <td>Appareil photo Canon EOS 2000D</td>
                        <td><span class="badge bg-success">Disponible</span></td>
                        <td class="text-end">
                            <a href="detail.html" class="btn btn-sm btn-outline-primary">Voir</a>
                        </td>
                    </tr>
                    <tr>
                        <td><code>EQ-004</code></td>
                        <td>Trépied Compact</td>
                        <td><span class="badge bg-success">Disponible</span></td>
                        <td class="text-end">
                            <a href="detail.html" class="btn btn-sm btn-outline-primary">Voir</a>
                        </td>
                    </tr>
                    <tr>
                        <td><code>EQ-005</code></td>
                        <td>JBL Max</td>
                        <td><span class="badge bg-danger">Tsaiko</span></td>
                        <td class="text-end">
                            <a href="detail.html" class="btn btn-sm btn-outline-primary">Voir</a>
                        </td>
                    </tr>
                    <tr>
                        <td><code>EQ-006</code></td>
                        <td>Tablette iPad 18 Pro Max </td>
                        <td><span class="badge bg-success">Disponible</span></td>
                        <td class="text-end">
                            <a href="detail.html" class="btn btn-sm btn-outline-primary">Voir</a>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
<footer>
    <p>© 2026 ITUniversity</p>
</footer>
</ html>