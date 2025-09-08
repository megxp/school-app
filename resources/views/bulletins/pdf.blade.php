<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bulletin de {{ $bulletin->user->name }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.4;
            margin: 0;
            padding: 20px;
            color: #333;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 20px;
        }
        
        .school-name {
            font-size: 24px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 5px;
        }
        
        .bulletin-title {
            font-size: 18px;
            color: #34495e;
            margin-bottom: 10px;
        }
        
        .student-info {
            background-color: #ecf0f1;
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .student-info table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .student-info td {
            padding: 5px 10px;
            vertical-align: top;
        }
        
        .student-info .label {
            font-weight: bold;
            width: 30%;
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
            text-align: left;
        }
        
        .grades-table th {
            background-color: #3498db;
            color: white;
            font-weight: bold;
            text-align: center;
        }
        
        .grades-table .matiere {
            font-weight: bold;
        }
        
        .grades-table .moyenne {
            text-align: center;
            font-weight: bold;
        }
        
        .grades-table .coefficient {
            text-align: center;
        }
        
        .moyenne-generale {
            background-color: #2ecc71;
            color: white;
            padding: 15px;
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        
        .appreciation-section {
            margin-bottom: 20px;
        }
        
        .appreciation-title {
            font-size: 14px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
            border-bottom: 1px solid #bdc3c7;
            padding-bottom: 5px;
        }
        
        .appreciation-text {
            background-color: #f8f9fa;
            padding: 10px;
            border-left: 4px solid #3498db;
            font-style: italic;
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
            display: flex;
            justify-content: space-between;
            margin-top: 40px;
        }
        
        .signature-box {
            width: 30%;
            text-align: center;
            border-top: 1px solid #333;
            padding-top: 10px;
        }
        
        .excellent { color: #27ae60; }
        .bien { color: #2980b9; }
        .assez-bien { color: #f39c12; }
        .passable { color: #e67e22; }
        .insuffisant { color: #e74c3c; }
        
        @page {
            margin: 2cm;
        }
    </style>
</head>
<body>
    <!-- En-tête -->
    <div class="header">
        <div class="school-name">ÉCOLE PRIMAIRE</div>
        <div class="bulletin-title">BULLETIN SCOLAIRE</div>
        <div>{{ $bulletin->trimestre }}{{ $bulletin->trimestre == 1 ? 'er' : 'ème' }} Trimestre {{ $bulletin->annee_scolaire }}</div>
    </div>

    <!-- Informations élève -->
    <div class="student-info">
        <table>
            <tr>
                <td class="label">Nom et Prénom :</td>
                <td><strong>{{ $bulletin->user->name }}</strong></td>
                <td class="label">Classe :</td>
                <td><strong>{{ $bulletin->user->niveau }}{{ $bulletin->user->classe }}</strong></td>
            </tr>
            <tr>
                <td class="label">Date d'édition :</td>
                <td>{{ now()->format('d/m/Y') }}</td>
                @if($bulletin->rang_classe)
                <td class="label">Rang :</td>
                <td><strong>{{ $bulletin->rang_classe }}{{ $bulletin->rang_classe == 1 ? 'er' : 'ème' }}</strong></td>
                @else
                <td colspan="2"></td>
                @endif
            </tr>
        </table>
    </div>

    <!-- Moyenne générale -->
    <div class="moyenne-generale">
        MOYENNE GÉNÉRALE : {{ number_format($bulletin->moyenne_generale, 2) }}/20
        @if($bulletin->moyenne_generale >= 16)
            <span class="excellent">(Excellent)</span>
        @elseif($bulletin->moyenne_generale >= 14)
            <span class="bien">(Bien)</span>
        @elseif($bulletin->moyenne_generale >= 12)
            <span class="assez-bien">(Assez bien)</span>
        @elseif($bulletin->moyenne_generale >= 10)
            <span class="passable">(Passable)</span>
        @else
            <span class="insuffisant">(Insuffisant)</span>
        @endif
    </div>

    <!-- Tableau des notes -->
    <table class="grades-table">
        <thead>
            <tr>
                <th style="width: 25%;">MATIÈRES</th>
                <th style="width: 10%;">COEFF.</th>
                <th style="width: 15%;">MOYENNE</th>
                <th style="width: 50%;">APPRÉCIATION</th>
            </tr>
        </thead>
        <tbody>
            @foreach($bulletin->bulletinMatieres->sortBy('matiere.nom') as $bulletinMatiere)
                <tr>
                    <td class="matiere">
                        {{ $bulletinMatiere->matiere->nom }}
                        <br><small style="color: #7f8c8d;">{{ $bulletinMatiere->matiere->code }}</small>
                    </td>
                    <td class="coefficient">{{ $bulletinMatiere->matiere->coefficient_matiere }}</td>
                    <td class="moyenne">
                        @if($bulletinMatiere->moyenne_matiere !== null)
                            <span class="
                                @if($bulletinMatiere->moyenne_matiere >= 16) excellent
                                @elseif($bulletinMatiere->moyenne_matiere >= 14) bien
                                @elseif($bulletinMatiere->moyenne_matiere >= 12) assez-bien
                                @elseif($bulletinMatiere->moyenne_matiere >= 10) passable
                                @else insuffisant
                                @endif
                            ">
                                {{ number_format($bulletinMatiere->moyenne_matiere, 2) }}/20
                            </span>
                        @else
                            <span style="color: #95a5a6;">Non évalué</span>
                        @endif
                    </td>
                    <td>
                        {{ $bulletinMatiere->appreciation_matiere ?: 'Aucune appréciation' }}
                        @if($bulletinMatiere->matiere->enseignant)
                            <br><small style="color: #7f8c8d;">{{ $bulletinMatiere->matiere->enseignant->name }}</small>
                        @endif
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Appréciation générale -->
    @if($bulletin->appreciation_generale)
        <div class="appreciation-section">
            <div class="appreciation-title">APPRÉCIATION GÉNÉRALE DU CONSEIL DE CLASSE</div>
            <div class="appreciation-text">
                {{ $bulletin->appreciation_generale }}
            </div>
        </div>
    @endif

    <!-- Signatures -->
    <div class="signature-section">
        <div class="signature-box">
            <strong>Le Directeur</strong>
        </div>
        <div class="signature-box">
            <strong>Le Professeur Principal</strong>
        </div>
        <div class="signature-box">
            <strong>Signature des Parents</strong>
        </div>
    </div>

    <!-- Pied de page -->
    <div class="footer">
        Bulletin généré le {{ now()->format('d/m/Y à H:i') }} - Document officiel
    </div>
</body>
</html>
