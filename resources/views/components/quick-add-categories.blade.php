{{-- Quick Add Categories Component: satu baris tombol pill seragam emerald lembut --}}
@props(['categories'])

<div class="d-flex flex-wrap gap-2 quick-add-row">
    @foreach ($categories as $category)
        <button class="btn quick-add-pill rounded-pill" type="button"
            onclick="openInstitusiModal('{{ $category['key'] }}', '{{ $category['label'] }}', '{{ $category['color'] }}')">
            <i class="fas fa-plus"></i>
            @if (!empty($category['icon']))
                <i class="fas fa-{{ $category['icon'] }}"></i>
            @endif
            {{ $category['label'] }}
        </button>
    @endforeach

    <button class="btn quick-add-pill rounded-pill" type="button" onclick="openGratisModal()">
        <i class="fas fa-plus"></i>
        <i class="fas fa-gift"></i>
        Gratis
    </button>
</div>
