@props(['src', 'alt' => '', 'emoji' => '🐾'])

{{--
    Affiche public/{{ $src }} si le fichier existe,
    sinon un visuel de remplacement (emoji sur fond dégradé).
    Pour mettre une vraie photo : déposer le fichier dans public/images/ avec le même nom.
--}}
@if (file_exists(public_path($src)))
    <img src="{{ asset($src) }}" alt="{{ $alt }}" {{ $attributes->merge(['class' => 'photo']) }} loading="lazy">
@else
    <div {{ $attributes->merge(['class' => 'photo photo-placeholder']) }} role="img" aria-label="{{ $alt }}">
        <span aria-hidden="true">{{ $emoji }}</span>
    </div>
@endif
