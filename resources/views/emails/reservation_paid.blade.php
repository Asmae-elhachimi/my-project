<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Confirmation Réservation</title>
</head>

<body style="margin:0;padding:0;background:#f3f4f6;font-family:Arial;">

<div style="max-width:650px;margin:30px auto;background:#ffffff;border-radius:12px;overflow:hidden;box-shadow:0 5px 20px rgba(0,0,0,0.08);">

    {{-- HEADER --}}
    <div style="background:#3b82f6;padding:20px;text-align:center;color:white;">
        <h2 style="margin:0;">KARIM LUX CAR</h2>
        <p style="margin:5px 0 0;">Confirmation de réservation</p>
    </div>

    {{-- BODY --}}
    <div style="padding:25px;">

        <h3 style="margin-top:0;color:#111827;">
            Bonjour {{ $reservation->client->prenom }} {{ $reservation->client->nom }} 👋
        </h3>

        <p style="color:#374151;">
            Votre réservation a été confirmée avec succès ✔
        </p>

        {{-- CLIENT CARD --}}
        <div style="background:#f9fafb;padding:15px;border-radius:10px;margin-top:15px;">
            <h4>👤 Client</h4>
            <p><b>Nom:</b> {{ $reservation->client->nom }}</p>
            <p><b>Prénom:</b> {{ $reservation->client->prenom }}</p>
            <p><b>Email:</b> {{ $reservation->client->email }}</p>
            <p><b>Téléphone:</b> {{ $reservation->client->telephone }}</p>
        </div>

        {{-- VOITURE CARD --}}
        <div style="background:#f9fafb;padding:15px;border-radius:10px;margin-top:15px;">
            <h4> Véhicule</h4>
            <p><b>Marque:</b> {{ $reservation->vehicule->marque }}</p>
            <p><b>Modèle:</b> {{ $reservation->vehicule->modele }}</p>
            <p><b>Prix/jour:</b> {{ $reservation->vehicule->prix_min }} DH</p>
        </div>

        {{-- RESERVATION --}}
        <div style="background:#f9fafb;padding:15px;border-radius:10px;margin-top:15px;">
            <h4>Réservation</h4>
            <p><b>Début:</b> {{ $reservation->date_debut }}</p>
            <p><b>Fin:</b> {{ $reservation->date_fin }}</p>
            <p><b>Statut:</b> {{ $reservation->statut }}</p>
        </div>

        <p style="text-align:center;margin-top:20px;color:#16a34a;font-weight:bold;">
            Merci pour votre confiance 
        </p>

    </div>

    {{-- FOOTER --}}
    <div style="background:#111827;color:#9ca3af;text-align:center;padding:15px;font-size:12px;">
        © {{ date('Y') }} Location Voitures - Tous droits réservés
    </div>

</div>

</body>
</html>