<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulletin de {{ $bulletin->user->name }}</title>
    <style>
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        
        .header {
            text-align: center;
            border-bottom: 3px solid #2c3e50;
            padding-bottom: 20px;
            margin-bottom: 30px;
        }
        
        .school-logo {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .school-info {
            font-size: 10px;
            color: #7f8c8d;
            margin-bottom: 15px;
        }
        
        .bulletin-title {
            font-size: 18px;
            font-weight: bold;
            color: #e74c3c;
            margin-bottom: 10px;
        }
        
        .student-info {
            background-color: #ecf0f1;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .student-info table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .student-info td {
            padding: 5px 10px;
            border: none;
        }
        
        .student-info .label {
            font-weight: bold;
            width: 30%;
            color: #2c3e50;
        }
        
        .grades-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        .grades-table th,
        .grades-table td {
            border: 1px solid #bdc3c7;
            padding: 8px;
            text-align: center;
        }
        
        .grades-table th {
            background-color: #3498db;
            color: white;
            font-weight: bold;
            font-size: 11px;
        }
        
        .grades-table td {
            font-size: 11px;
        }
        
        .subject-name {
            text-align: left !important;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .grade-excellent {
            background-color: #d5f4e6;
            color: #27ae60;
            font-weight: bold;
        }
        
        .grade-good {
            background-color: #fef9e7;
            color: #f39c12;
            font-weight: bold;
        }
        
        .grade-average {
            background-color: #fdf2e9;
            color: #e67e22;
        }
        
        .grade-poor {
            background-color: #fadbd8;
            color: #e74c3c;
        }
        
        .summary-section {
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        
        .summary-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .summary-table td {
            padding: 8px;
            border-bottom: 1px solid #dee2e6;
        }
        
        .summary-label {
            font-weight: bold;
            width: 40%;
            color: #2c3e50;
        }
        
        .summary-value {
            font-weight: bold;
            color: #e74c3c;
        }
        
        .appreciation {
            background-color: #e8f5e8;
            border-left: 4px solid #27ae60;
            padding: 15px;
            margin-bottom: 15px;
        }
        
        .appreciation h4 {
            margin: 0 0 10px 0;
            color: #27ae60;
            font-size: 14px;
        }
        
        .appreciation p {
            margin: 0;
            font-style: italic;
            line-height: 1.5;
        }
        
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #7f8c8d;
            border-top: 1px solid #bdc3c7;
            padding-top: 15px;
        }
        
        .signature-section {
            margin-top: 40px;
            display: flex;
            justify-content: space-between;
        }
        
        .signature-box {
            width: 45%;
            text-align: center;
            border-top: 1px solid #bdc3c7;
            padding-top: 10px;
        }
        
        .validation-info {
            background-color: #e8f5e8;
            border: 1px solid #27ae60;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 11px;
        }
        
        .validation-info .label {
            font-weight: bold;
            color: #27ae60;
        }
        
        @page {
            margin: 2cm;
        }
    </style>
</head>
<body>
    <!-- En-tête -->
    <div class="header">
        <div class="school-logo">ÉCOLE PRIMAIRE EXCELLENCE</div>
        <div class="school-info">
            123 Avenue de l'Éducation, Ville • Tél: +225 XX XX XX XX • Email: contact@ecole-excellence.ci
        </div>
        <div class="bulletin-title">BULLETIN SCOLAIRE</div>
        <div style="font-size: 12px; color: #7f8c8d;">
            {{ $bulletin->trimestre }} Trimestre - Année Scolaire {{ $bulletin->annee_scolaire }}
        </div>
    </div>

    <!-- Informations de validation -->
    @if($bulletin->statut === 'valide' || $bulletin->statut === 'verrouille')
        <div class="validation-info">
            <div><span class="label">Statut:</span> {{ $bulletin->statut_libelle }}</div>
            @if($bulletin->validateur)
                <div><span class="label">Validé par:</span> {{ $bulletin->validateur->name }}</div>
            @endif
            @if($bulletin->date_validation)
                <div><span class="label">Date de validation:</span> {{ $bulletin->date_validation->format('d/m/Y à H:i') }}</div>
            @endif
        </div>
    @endif

    <!-- Informations de l'élève -->
    <div class="student-info">
        <table>
            <tr>
                <td class="label">Nom et Prénoms:</td>
                <td>{{ $bulletin->user->name }}</td>
                <td class="label">Classe:</td>
                <td>{{ $bulletin->user->niveau }} {{ $bulletin->user->classe }}</td>
            </tr>
            <tr>
                <td class="label">Matricule:</td>
                <td>{{ $bulletin->user->id }}</td>
                <td class="label">Année de naissance:</td>
                <td>{{ $bulletin->user->created_at->format('Y') }}</td>
            </tr>
        </table>
    </div>

    <!-- Tableau des notes -->
    <table class="grades-table">
        <thead>
            <tr>
                <th rowspan="2">MATIÈRES</th>
                <th rowspan="2">ENSEIGNANT</th>
                <th colspan="3">ÉVALUATIONS</th>
                <th rowspan="2">MOYENNE</th>
                <th rowspan="2">COEFF.</th>
                <th rowspan="2">TOTAL</th>
                <th rowspan="2">APPRÉCIATION</th>
            </tr>
            <tr>
                <th>DS</th>
                <th>INTER.</th>
                <th>EXAMEN</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalPoints = 0;
                $totalCoefficients = 0;
            @endphp
            
            @foreach($bulletin->bulletinMatieres as $bulletinMatiere)
                @php
                    $matiere = $bulletinMatiere->matiere;
                    $moyenne = $bulletinMatiere->moyenne;
                    $coefficient = $matiere->coefficient ?? 1;
                    $total = $moyenne * $coefficient;
                    $totalPoints += $total;
                    $totalCoefficients += $coefficient;
                    
                    // Déterminer la classe CSS pour la moyenne
                    $gradeClass = '';
                    if ($moyenne >= 16) {
                        $gradeClass = 'grade-excellent';
                    } elseif ($moyenne >= 14) {
                        $gradeClass = 'grade-good';
                    } elseif ($moyenne >= 10) {
                        $gradeClass = 'grade-average';
                    } else {
                        $gradeClass = 'grade-poor';
                    }
                @endphp
                
                <tr>
                    <td class="subject-name">{{ $matiere->nom }}</td>
                    <td>{{ $matiere->enseignant->name ?? 'Non assigné' }}</td>
                    <td>-</td>
                    <td>-</td>
                    <td>-</td>
                    <td class="{{ $gradeClass }}">{{ number_format($moyenne, 2) }}</td>
                    <td>{{ $coefficient }}</td>
                    <td>{{ number_format($total, 2) }}</td>
                    <td style="font-size: 10px;">{{ $bulletinMatiere->appreciation ?? '-' }}</td>
                </tr>
            @endforeach
            
            <!-- Ligne de total -->
            <tr style="background-color: #34495e; color: white; font-weight: bold;">
                <td colspan="5">TOTAUX</td>
                <td>{{ number_format($bulletin->moyenne_generale, 2) }}</td>
                <td>{{ $totalCoefficients }}</td>
                <td>{{ number_format($totalPoints, 2) }}</td>
                <td>-</td>
            </tr>
        </tbody>
    </table>

    <!-- Résumé et statistiques -->
    <div class="summary-section">
        <table class="summary-table">
            <tr>
                <td class="summary-label">Moyenne générale de l'élève:</td>
                <td class="summary-value">{{ number_format($bulletin->moyenne_generale, 2) }}/20</td>
                <td class="summary-label">Rang dans la classe:</td>
                <td class="summary-value">
                    @if($bulletin->rang_classe)
                        {{ $bulletin->rang_classe }}{{ $bulletin->rang_classe == 1 ? 'er' : 'e' }}
                    @else
                        Non calculé
                    @endif
                </td>
            </tr>
            <tr>
                <td class="summary-label">Moyenne de la classe:</td>
                <td class="summary-value">
                    @if($bulletin->moyenne_classe)
                        {{ number_format($bulletin->moyenne_classe, 2) }}/20
                    @else
                        Non calculée
                    @endif
                </td>
                <td class="summary-label">Effectif de la classe:</td>
                <td class="summary-value">{{ $bulletin->user->classe_effectif ?? 'N/A' }}</td>
            </tr>
        </table>
    </div>

    <!-- Appréciations -->
    @if($bulletin->appreciation_generale)
        <div class="appreciation">
            <h4>Appréciation générale du conseil de classe:</h4>
            <p>{{ $bulletin->appreciation_generale }}</p>
        </div>
    @endif

    @if($bulletin->commentaire_validation && ($bulletin->statut === 'valide' || $bulletin->statut === 'verrouille'))
        <div class="appreciation">
            <h4>Commentaire de validation:</h4>
            <p>{{ $bulletin->commentaire_validation }}</p>
        </div>
    @endif

    <!-- Signatures -->
    <div class="signature-section">
        <div class="signature-box">
            <strong>Le Directeur</strong><br><br><br>
            _____________________
        </div>
        <div class="signature-box">
            <strong>Signature des Parents</strong><br><br><br>
            _____________________
        </div>
    </div>

    <!-- Pied de page -->
    <div class="footer">
        <p>Bulletin généré le {{ now()->format('d/m/Y à H:i') }}</p>
        <p>Ce document est confidentiel et ne peut être reproduit sans autorisation.</p>
    </div>
</body>
</html>
