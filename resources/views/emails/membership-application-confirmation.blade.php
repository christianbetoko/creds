<p>{{ __('Bonjour :name,', ['name' => $application->first_name]) }}</p>

<p>
    {{ __('Nous avons bien reçu votre demande d’affiliation au Centre de Recherche en Environnement et Développement Social (CREDS/ASBL).') }}
</p>

<p>
    {{ __('Votre dossier sera examiné par les instances compétentes. Cette confirmation ne vaut pas acceptation de votre demande.') }}
</p>

<p>{{ __('Numéro de suivi de votre dossier :') }} <strong>{{ $trackingNumber }}</strong></p>

<p>{{ __('Vous trouverez en pièce jointe un reçu PDF avec le récapitulatif de votre candidature et son QR code de suivi.') }}</p>

<p>{{ __('Cordialement,') }}<br>{{ __('L’équipe du CREDS') }}</p>
