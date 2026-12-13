{{-- Liste compacte de fiches chercheurs (barre latérale des programmes et projets). --}}
@if (isset($members) && $members->isNotEmpty())
    <div class="mb-20">
        <strong class="d-block mb-2" style="color:var(--rs-theme-blue)">{{ $title ?? __('Chercheurs') }}</strong>
        <ul style="list-style:none;margin:0;padding:0;display:flex;flex-direction:column;gap:10px">
            @foreach ($members as $member)
                <li>
                    <a href="{{ $member->profileUrl() }}" style="display:flex;align-items:center;gap:10px;color:#000">
                        @if ($member->photoUrl())
                            <img src="{{ $member->photoUrl() }}" alt="" style="width:40px;height:40px;border-radius:50%;object-fit:cover" loading="lazy">
                        @else
                            <span aria-hidden="true" style="width:40px;height:40px;border-radius:50%;background:var(--rs-theme-blue);color:#fff;display:flex;align-items:center;justify-content:center;font-size:14px;font-weight:700;flex:0 0 40px">{{ $member->initials() }}</span>
                        @endif
                        <span><strong>{{ $member->name }}</strong>@if ($member->grade)<br><small style="color:var(--rs-text-secondary)">{{ $member->grade }}</small>@endif</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
@endif
