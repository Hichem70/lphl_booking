<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Schéma Base de Données</title>
    <style>
        body { font-family: DejaVu Sans; font-size: 12px; }
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #000; padding: 6px; text-align: center; }
        th { background-color: #f0f0f0; }
        .relation { color: blue; font-weight: bold; }
    </style>
</head>
<body>

<h2 style="text-align:center;">Schéma Base de Données lphl_db</h2>

<table>
    <thead>
        <tr>
            <th>Table</th>
            <th>Champs</th>
            <th>Relations</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>niveaux</td>
            <td>id, nom</td>
            <td class="relation">1 → * classes, 1 → * dates_exams</td>
        </tr>
        <tr>
            <td>classes</td>
            <td>id, nom, niveau_id</td>
            <td class="relation">* ↔ * enseignants, 1 → * reservations</td>
        </tr>
        <tr>
            <td>enseignants (users)</td>
            <td>id, first_name, last_name, matricule, password</td>
            <td class="relation">* ↔ * classes, 1 → * reservations</td>
        </tr>
        <tr>
            <td>dates_exams</td>
            <td>id, date_exam, niveau_id</td>
            <td class="relation">1 → * reservations</td>
        </tr>
        <tr>
            <td>reservations</td>
            <td>id, user_id, classe_id, date_exam_id</td>
            <td>-</td>
        </tr>
        <tr>
            <td>matieres</td>
            <td>id, nom</td>
            <td>-</td>
        </tr>
    </tbody>
</table>

</body>
</html>
