<div id="candidature">
    @if ($submitted)
        <div class="alert alert-success" role="status">
            Merci ! Votre candidature a bien été enregistrée. L’équipe du CREDS vous contactera si elle est retenue.
        </div>
    @elseif (! $opportunity->canReceiveApplications())
        <p class="mb-0">Les candidatures sont closes pour cette opportunité.</p>
    @else
        <form wire:submit="submit" novalidate>
            <div class="row g-3">
                <div class="col-md-6">
                    <input type="text" class="form-control" wire:model="name" placeholder="Nom complet *" maxlength="150">
                    @error('name') <p class="text-danger small mt-1" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="col-md-6">
                    <input type="email" class="form-control" wire:model="email" placeholder="E-mail *" maxlength="150">
                    @error('email') <p class="text-danger small mt-1" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="col-md-6">
                    <input type="text" class="form-control" wire:model="phone" placeholder="Téléphone" maxlength="40">
                    @error('phone') <p class="text-danger small mt-1" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="col-md-6">
                    <input type="text" class="form-control" wire:model="organisation" placeholder="Institution / organisation actuelle" maxlength="200">
                    @error('organisation') <p class="text-danger small mt-1" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="col-12">
                    <textarea class="form-control" rows="5" wire:model="message" placeholder="Lettre de motivation / message" maxlength="3000"></textarea>
                    @error('message') <p class="text-danger small mt-1" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="col-md-6">
                    <label class="small d-block mb-1">CV * (PDF, DOC, DOCX — 5 Mo max)</label>
                    <input type="file" class="form-control" wire:model="cv" accept=".pdf,.doc,.docx">
                    @error('cv') <p class="text-danger small mt-1" role="alert">{{ $message }}</p> @enderror
                </div>
                <div class="col-md-6">
                    <label class="small d-block mb-1">Autre document (facultatif)</label>
                    <input type="file" class="form-control" wire:model="document" accept=".pdf,.doc,.docx">
                    @error('document') <p class="text-danger small mt-1" role="alert">{{ $message }}</p> @enderror
                </div>
                <div style="position:absolute;left:-9999px" aria-hidden="true">
                    <input type="text" wire:model="website" tabindex="-1" autocomplete="off">
                </div>
                <div class="col-12">
                    <button type="submit" class="cp-btn cp-btn-primary" wire:loading.attr="disabled">
                        <span wire:loading.remove wire:target="submit">Envoyer ma candidature</span>
                        <span wire:loading wire:target="submit">Envoi…</span>
                    </button>
                </div>
            </div>
        </form>
    @endif
</div>
