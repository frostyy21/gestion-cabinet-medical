<?php
// Chaque page = [modèle, titre, colonnes affichées dans les listes déroulantes, champs]
// Champ = [libellé, type, règles, options]
use App\Models\{Patient, Medecin, Disponibilite, RendezVous, Consultation, Medicament, Ordonnance, DetailOrdonnance};

$nom = ['Nom', 'text', 'required|max:100'];
$prenom = ['Prénom', 'text', 'required|max:100'];
$debut = ['Début', 'time', 'required|date_format:H:i'];
$fin = ['Fin', 'time', 'required|date_format:H:i|after:heure_debut'];
return [
  'rendez-vous' => [RendezVous::class, 'Rendez-vous', ['date_rdv', 'heure_debut'], [
    'date_rdv' => ['Date', 'date', 'required|date'],
    'heure_debut' => $debut,
    'heure_fin' => $fin,
    'id_patient' => ['Patient', 'patients', 'required'],
    'id_medecin' => ['Médecin', 'medecins', 'required'],
    'motif' => ['Motif', 'select', 'required|max:255', ['Consultation générale', 'Contrôle / Suivi', 'Urgence', 'Renouvellement d’ordonnance', 'Certificat médical', 'Vaccination', 'Autre']],
    'statut' => ['Statut', 'select', 'required|in:prévu,terminé,annulé', ['prévu', 'terminé', 'annulé']]
  ]],
  'patients' => [Patient::class, 'Patients', ['nom', 'prenom'], [
    'nom' => $nom,
    'prenom' => $prenom,
    'CIN' => ['CIN', 'text', 'required|max:20|unique:patient,CIN'],
    'date_naissance' => ['Naissance', 'date', 'required|date|before:today'],
    'telephone' => ['Téléphone', 'text', 'required|max:20'],
    'email' => ['Email', 'email', 'nullable|email'],
    'adresse' => ['Adresse', 'textarea', 'nullable|max:255']
  ]],
  'medecins' => [Medecin::class, 'Médecins', ['nom', 'prenom'], [
    'nom' => $nom,
    'prenom' => $prenom,
    'specialite' => ['Spécialité', 'select', 'required|max:100', ['Médecine générale', 'Cardiologie', 'Dermatologie', 'Pédiatrie', 'Gynécologie', 'Ophtalmologie', 'ORL', 'Neurologie', 'Psychiatrie', 'Dentisterie']],
    'telephone' => ['Téléphone', 'text', 'required|max:20'],
    'email' => ['Email', 'email', 'required|email|unique:medecin,email']
  ]],
  'disponibilites' => [Disponibilite::class, 'Disponibilités', ['date_disponibilite'], [
    'id_medecin' => ['Médecin', 'medecins', 'required'],
    'date_disponibilite' => ['Date', 'date', 'required|date'],
    'heure_debut' => $debut,
    'heure_fin' => $fin
  ]],
  'consultations' => [Consultation::class, 'Consultations', ['date_consultation', 'diagnostic'], [
    'id_rdv' => ['Rendez-vous', 'rendez-vous', 'required|unique:consultation,id_rdv'],
    'date_consultation' => ['Date', 'date', 'required|date'],
    'diagnostic' => ['Diagnostic', 'textarea', 'required'],
    'observations' => ['Observations', 'textarea', 'nullable']
  ]],
  'medicaments' => [Medicament::class, 'Médicaments', ['nom_medicament', 'dosage'], [
    'nom_medicament' => $nom,
    'forme' => ['Forme', 'text', 'required|max:50'],
    'dosage' => ['Dosage', 'text', 'required|max:50']
  ]],
  'ordonnances' => [Ordonnance::class, 'Ordonnances', ['id_ordonnance', 'date_ordonnance'], [
    'id_consultation' => ['Consultation', 'consultations', 'required'],
    'date_ordonnance' => ['Date', 'date', 'required|date'],
    'recommandations' => ['Recommandations', 'textarea', 'nullable']
  ]],
  'details' => [DetailOrdonnance::class, 'Lignes d’ordonnance', ['id_detail'], [
    'id_ordonnance' => ['Ordonnance', 'ordonnances', 'required'],
    'id_medicament' => ['Médicament', 'medicaments', 'required'],
    'posologie' => ['Posologie', 'text', 'required|max:255'],
    'duree_traitement' => ['Durée', 'text', 'required|max:100']
  ]],
];
