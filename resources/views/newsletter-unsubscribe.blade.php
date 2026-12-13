<x-layouts::app>
<main class="bg-primary">
    <div class="container py-5 text-center" style="max-width:640px">
        <h1 class="mb-3" style="color:#000">{{ $done ? __('Désabonnement confirmé') : __('Lien invalide') }}</h1>
        <p style="color:#000">
            {{ $done ? __('Vous ne recevrez plus la newsletter du CREDS. Vous pouvez vous réabonner à tout moment depuis la page Newsletter.') : __('Ce lien de désabonnement est invalide ou a expiré.') }}
        </p>
        <a href="{{ route('home') }}" class="btn btn-primary mt-3">{{ __('Retour à l\'accueil') }}</a>
    </div>
</main>
</x-layouts::app>
