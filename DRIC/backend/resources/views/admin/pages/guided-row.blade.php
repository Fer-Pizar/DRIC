<article class="guided-row" data-row>
    <input type="hidden" data-row-id name="{{ $group }}[{{ $index }}][id]" value="{{ $item['id'] ?? '' }}">
    <div class="guided-row-head"><strong>{{ $group === 'cards' ? 'Tarjeta' : 'Imagen de galería' }}</strong><div class="guided-row-actions"><button type="button" class="guided-button" data-move="up" aria-label="Subir elemento">↑</button><button type="button" class="guided-button" data-move="down" aria-label="Bajar elemento">↓</button><button type="button" class="guided-button guided-danger" data-delete-row>Quitar elemento</button></div></div>
    <div class="guided-grid">
        @foreach(['es' => 'Español', 'en' => 'English'] as $locale => $label)
            <div class="guided-copy"><h3>{{ $label }}</h3>
                @if($group === 'cards')
                    <label>Título<input name="{{ $group }}[{{ $index }}][{{ $locale }}][title]" maxlength="180" required value="{{ $item[$locale]['title'] ?? '' }}"></label>
                    <label>Descripción<textarea name="{{ $group }}[{{ $index }}][{{ $locale }}][description]" maxlength="2000" rows="3" required>{{ $item[$locale]['description'] ?? '' }}</textarea></label>
                    <label>Texto del enlace · opcional<input name="{{ $group }}[{{ $index }}][{{ $locale }}][label]" maxlength="80" value="{{ $item[$locale]['label'] ?? '' }}"></label>
                @else
                    <label>Pie de foto · opcional<input name="{{ $group }}[{{ $index }}][{{ $locale }}][caption]" maxlength="255" value="{{ $item[$locale]['caption'] ?? '' }}"></label>
                @endif
                <label>Descripción accesible de la imagen<input name="{{ $group }}[{{ $index }}][{{ $locale }}][alt]" maxlength="255" @required($group === 'gallery') value="{{ $item[$locale]['alt'] ?? '' }}"></label>
            </div>
        @endforeach
    </div>
    <div class="guided-photo" data-photo><div class="guided-photo-preview">@if(is_string($item['image'] ?? null))<img src="{{ $item['image'] }}" alt="Vista previa">@else<span>{{ $group === 'cards' ? 'Imagen opcional' : 'Selecciona una imagen' }}</span>@endif</div>
        <label>Imagen · JPG, PNG o WebP, hasta {{ round($imageLimit / 1024, 1) }} MB<input type="file" name="{{ $group }}[{{ $index }}][image]" accept="image/jpeg,image/png,image/webp" data-photo-input></label>
        @if($group === 'cards')<label class="guided-check"><input type="checkbox" name="{{ $group }}[{{ $index }}][remove_image]" value="1" data-remove-photo @checked($item['remove_image'] ?? false)> Quitar imagen de la tarjeta</label>@endif
    </div>
    @if($group === 'cards')<label>Destino del enlace · opcional<input name="{{ $group }}[{{ $index }}][url]" maxlength="1000" placeholder="https://… o /contacto" value="{{ $item['url'] ?? '' }}"></label>@endif
</article>
