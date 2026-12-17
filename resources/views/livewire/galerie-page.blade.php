<main class="bg-primary" x-data="{ photos: [], i: null, video: null }" @keydown.escape.window="i = null; video = null"
      @keydown.arrow-right.window="if (i !== null) i = (i + 1) % photos.length"
      @keydown.arrow-left.window="if (i !== null) i = (i - 1 + photos.length) % photos.length">
    @include('partials.page-breadcrumb')
    @include('partials.page-styles')

    <style>
        .gl-album{position:relative;display:block;border-radius:var(--cx-r-md);overflow:hidden;aspect-ratio:4/3;background:linear-gradient(135deg,var(--rs-theme-blue),var(--rs-theme-cyan));color:#fff;cursor:pointer;border:0;width:100%;text-align:left;padding:0}
        .gl-album img{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .5s}
        .gl-album:hover img{transform:scale(1.08)}
        .gl-album:after{content:"";position:absolute;inset:0;background:linear-gradient(180deg,transparent 35%,rgba(7,25,70,.9))}
        .gl-cap{position:absolute;left:0;right:0;bottom:0;padding:20px;z-index:2;color:#fff}
        .gl-cap h3{color:#fff;font-size:20px;margin:0 0 4px}
        .gl-cap span{font-size:13px;opacity:.9}
        .gl-masonry{column-count:3;column-gap:16px}
        @media(max-width:991px){.gl-masonry{column-count:2}}
        @media(max-width:575px){.gl-masonry{column-count:1}}
        .gl-masonry button{display:block;width:100%;margin:0 0 16px;border:0;padding:0;border-radius:var(--cx-r-sm);overflow:hidden;break-inside:avoid;cursor:zoom-in;position:relative}
        .gl-masonry img{width:100%;display:block;transition:transform .4s}
        .gl-masonry button:hover img{transform:scale(1.04)}
        .gl-vid{position:relative;border:0;padding:0;border-radius:var(--cx-r-sm);overflow:hidden;aspect-ratio:16/9;width:100%;background:#0b2a6b;cursor:pointer}
        .gl-vid img{width:100%;height:100%;object-fit:cover}
        .gl-vid i{position:absolute;inset:0;display:flex;align-items:center;justify-content:center;font-size:60px;color:#fff;background:rgba(7,25,70,.35)}
        .gl-lb{position:fixed;inset:0;background:rgba(0,0,0,.92);z-index:9999;display:flex;align-items:center;justify-content:center;padding:30px}
        .gl-lb img{max-width:100%;max-height:100%;border-radius:8px}
        .gl-lb button{position:absolute;background:rgba(255,255,255,.15);border:0;color:#fff;width:48px;height:48px;border-radius:50%;font-size:26px;cursor:pointer}
        .gl-lb .x{top:20px;right:20px}.gl-lb .p{left:20px;top:50%}.gl-lb .n{right:20px;top:50%}
        .gl-lb .count{position:absolute;bottom:20px;color:#fff;font-size:14px}
        .gl-vm{position:fixed;inset:0;background:rgba(0,0,0,.88);z-index:9999;display:flex;align-items:center;justify-content:center;padding:20px}
        .gl-vm .box{width:min(960px,100%);aspect-ratio:16/9}
        .gl-vm iframe{width:100%;height:100%;border:0;border-radius:var(--cx-r-sm)}
        .gl-back{border:0;background:none;color:var(--rs-theme-blue);font-weight:600;cursor:pointer;padding:0;margin-bottom:18px}
    </style>

    <section class="section-space">
        <div class="container">
            @if (! $current)
                <div class="row justify-content-center text-center">
                    <div class="col-xl-8">
                        <span class="cp-eyebrow">{{ $c['intro_eyebrow'] }}</span>
                        <h2 class="cp-title">{{ $c['intro_title'] }}</h2>
                        <p>{{ $c['intro_text'] }}</p>
                    </div>
                </div>

                @if ($albums->isEmpty())
                    <div class="cp-empty text-center mt-40">{{ $c['empty_text'] }}</div>
                @else
                    <div class="row g-4 mt-20">
                        @foreach ($albums as $a)
                            <div class="col-lg-4 col-md-6" wire:key="al-{{ $a->id }}">
                                <button type="button" class="gl-album" wire:click="$set('album','{{ $a->slug }}')">
                                    @if ($a->coverUrl())<img src="{{ $a->coverUrl() }}" alt="{{ $a->title }}" loading="lazy">@endif
                                    <div class="gl-cap">
                                        <h3>{{ $a->title }}</h3>
                                        <span>
                                            @if ($a->album_date){{ $a->album_date->translatedFormat('F Y') }} · @endif
                                            {{ count($a->photos ?? []) }} photo(s)@if (count($a->videos ?? [])) · {{ count($a->videos) }} vidéo(s)@endif
                                        </span>
                                    </div>
                                </button>
                            </div>
                        @endforeach
                    </div>
                @endif
            @else
                <button type="button" class="gl-back" wire:click="$set('album','')"><i class="ri-arrow-left-line"></i> {{ $c['all_albums'] }}</button>
                <h2 class="cp-title">{{ $current->title }}</h2>
                @if ($current->album_date)<p class="small">{{ $current->album_date->translatedFormat('j F Y') }}</p>@endif
                @if ($current->description)<p>{{ $current->description }}</p>@endif

                @if ($current->photos)
                    <div class="gl-masonry mt-30" x-init="photos = @js($current->photoUrls())">
                        @foreach ($current->photoUrls() as $idx => $url)
                            <button type="button" @click="photos = @js($current->photoUrls()); i = {{ $idx }}" wire:key="ph-{{ $idx }}">
                                <img src="{{ $url }}" alt="{{ $current->title }} — photo {{ $idx + 1 }}" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif

                @if ($current->videos)
                    <h3 class="cp-title mt-40 mb-20" style="font-size:24px">{{ $c['videos_title'] }}</h3>
                    <div class="row g-4">
                        @foreach ($current->videos as $v)
                            @php($yt = \App\Models\GalleryAlbum::youtubeId($v['url'] ?? null))
                            <div class="col-md-6">
                                @if ($yt)
                                    <button type="button" class="gl-vid" @click="video = '{{ $yt }}'" aria-label="{{ $v['title'] ?? __('Vidéo') }}">
                                        <img src="https://img.youtube.com/vi/{{ $yt }}/hqdefault.jpg" alt="" loading="lazy"><i class="ri-play-circle-fill"></i>
                                    </button>
                                @else
                                    <a class="cp-btn cp-btn-outline" href="{{ $v['url'] ?? '#' }}" target="_blank" rel="noopener">{{ $v['title'] ?? __('Voir la vidéo') }}</a>
                                @endif
                                @if (! empty($v['title']))<p class="mt-2 mb-0">{{ $v['title'] }}</p>@endif
                            </div>
                        @endforeach
                    </div>
                @endif
            @endif
        </div>
    </section>

    <section class="section-space-bottom">
        <div class="container">
            <div class="cp-cta text-center">
                <h2>{{ $c['cta_title'] }}</h2>
                <p>{{ $c['cta_text'] }}</p>
                <a class="cp-btn cp-btn-primary" href="{{ route('navigation.agenda') }}">{{ $c['cta_button'] }}</a>
            </div>
        </div>
    </section>

    <div class="gl-lb" x-show="i !== null" x-cloak x-transition @click.self="i = null">
        <button type="button" class="x" @click="i = null" aria-label="{{ __('Fermer') }}">{{ __('×') }}</button>
        <button type="button" class="p" @click="i = (i - 1 + photos.length) % photos.length" aria-label="{{ __('Précédente') }}">{{ __('‹') }}</button>
        <img :src="photos[i]" alt="">
        <button type="button" class="n" @click="i = (i + 1) % photos.length" aria-label="{{ __('Suivante') }}">{{ __('›') }}</button>
        <span class="count" x-text="(i + 1) + ' / ' + photos.length"></span>
    </div>

    <div class="gl-vm" x-show="video" x-cloak x-transition @click.self="video = null">
        <div class="box">
            <template x-if="video">
                <iframe :src="'https://www.youtube-nocookie.com/embed/' + video + '?autoplay=1'" allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
            </template>
        </div>
    </div>
</main>
