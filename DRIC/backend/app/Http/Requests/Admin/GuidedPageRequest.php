<?php

namespace App\Http\Requests\Admin;

use App\Support\PagePermissionMap;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GuidedPageRequest extends FormRequest
{
    public function authorize(): bool
    {
        $page = $this->route('page');

        return $this->user()?->hasRole('Admin') || ($page && PagePermissionMap::canEditPage($this->user(), $page));
    }

    protected function prepareForValidation(): void
    {
        if (is_string($this->input('slug'))) {
            $this->merge(['slug' => strtolower(trim($this->input('slug'), ' /'))]);
        }
    }

    public function rules(): array
    {
        $page = $this->route('page');
        $reserved = ['inicio', 'presentacion', 'convenios', 'proyectos', 'becas-movilidad', 'membresias', 'noticias', 'normativas', 'informes-gestion', 'campus-life', 'contacto', 'agendar-cita', 'validar-certificado', 'internacionalizacion', 'eventos', 'admin', 'api', 'storage', 'images', 'es', 'en', 'error-preview', 'login', 'logout'];
        $rules = [
            'slug' => ['required', 'string', 'max:100', 'regex:/\A[a-z0-9]+(?:-[a-z0-9]+)*\z/', Rule::notIn($reserved), Rule::unique('pages', 'slug')->ignore($page?->id)],
            'template' => ['required', Rule::in(['institutional', 'editorial', 'cards'])],
            'status' => ['required', Rule::in(['draft', 'published', 'archived'])],
            'published_at' => ['nullable', 'date'],
            'original_status' => ['nullable', Rule::in(['draft', 'published', 'archived'])],
            'original_published_at' => ['nullable', 'date'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'show_in_menu' => ['required', 'boolean'],
            'editor_permission' => ['nullable', Rule::in(array_keys(PagePermissionMap::editablePermissions()))],
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.self::maximumUploadKilobytes()],
            'remove_hero' => ['nullable', 'boolean'],
            'cards' => ['nullable', 'array', 'max:12'],
            'cards.*.id' => ['required', 'string', 'regex:/\A[a-f0-9]{16}\z/', 'distinct'],
            'cards.*.url' => ['nullable', 'string', 'max:1000', $this->safeLink()],
            'cards.*.image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.self::maximumUploadKilobytes()],
            'cards.*.remove_image' => ['nullable', 'boolean'],
            'gallery' => ['nullable', 'array', 'max:6'],
            'gallery.*.id' => ['required', 'string', 'regex:/\A[a-f0-9]{16}\z/', 'distinct'],
            'gallery.*.image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.self::maximumUploadKilobytes()],
            'cta_url' => ['required_with:copy.es.cta_label,copy.en.cta_label', 'nullable', 'string', 'max:1000', $this->safeLink()],
        ];
        if ($page) {
            $rules['slug'][] = Rule::in([$page->slug]);
        }
        foreach (['es', 'en'] as $locale) {
            $rules["copy.$locale.title"] = ['required', 'string', 'max:180'];
            $rules["copy.$locale.description"] = ['required', 'string', 'max:1500'];
            $rules["copy.$locale.menu_label"] = ['required', 'string', 'max:80'];
            $rules["copy.$locale.body"] = ['nullable', 'string', 'max:15000'];
            $rules["copy.$locale.hero_alt"] = ['required_with:hero_image', 'nullable', 'string', 'max:255'];
            $rules["copy.$locale.cta_label"] = ['required_with:cta_url', 'nullable', 'string', 'max:80'];
            $rules["copy.$locale.cards_title"] = ['nullable', 'string', 'max:180'];
            $rules["copy.$locale.gallery_title"] = ['nullable', 'string', 'max:180'];
            $rules["cards.*.$locale.title"] = ['required', 'string', 'max:180'];
            $rules["cards.*.$locale.description"] = ['required', 'string', 'max:2000'];
            $rules["cards.*.$locale.label"] = ['nullable', 'string', 'max:80'];
            $rules["cards.*.$locale.alt"] = ['nullable', 'string', 'max:255'];
            $rules["gallery.*.$locale.alt"] = ['required', 'string', 'max:255'];
            $rules["gallery.*.$locale.caption"] = ['nullable', 'string', 'max:255'];
        }

        return $rules;
    }

    private function safeLink(): \Closure
    {
        return function ($attribute, $value, $fail): void {
            if (!is_string($value)) {
                $fail('Ingresa una dirección válida.');
                return;
            }
            $internal = preg_match('~\A/(?!/)[a-zA-Z0-9/_?&=.%#-]*\z~', $value);
            $external = filter_var($value, FILTER_VALIDATE_URL) && in_array(strtolower(parse_url($value, PHP_URL_SCHEME) ?? ''), ['https', 'http'], true) && !parse_url($value, PHP_URL_USER) && !parse_url($value, PHP_URL_PASS);
            if (!$internal && !$external) {
                $fail('Usa una dirección https:// válida o una ruta interna como /contacto.');
            }
        };
    }

    public function messages(): array
    {
        return [
            'required' => 'Completa :attribute.',
            'required_with' => 'Completa :attribute para la imagen o el enlace seleccionado.',
            'slug.regex' => 'Usa letras minúsculas sin acentos, números y guiones entre palabras.',
            'slug.unique' => 'Esta dirección ya está en uso.',
            'slug.not_in' => 'Esta dirección está reservada por el sitio.',
            'slug.in' => 'La dirección de una página creada no se puede cambiar.',
            'max' => ':attribute supera el límite permitido (:max).',
            'image' => 'Selecciona una imagen válida.',
            'mimes' => 'Usa una imagen JPG, PNG o WebP.',
        ];
    }

    public static function maximumUploadKilobytes(): int
    {
        $bytes = ini_parse_quantity(ini_get('upload_max_filesize'));

        return $bytes > 0 ? min(5120, (int) floor($bytes / 1024)) : 5120;
    }

    public function attributes(): array
    {
        $attributes = ['hero_image' => 'la imagen principal', 'template' => 'la composición', 'cards' => 'las tarjetas', 'gallery' => 'la galería', 'cta_url' => 'el destino del botón principal'];
        foreach (['es' => 'español', 'en' => 'inglés'] as $locale => $language) {
            foreach (['title' => 'el título', 'description' => 'la descripción', 'menu_label' => 'el nombre del menú', 'hero_alt' => 'la descripción accesible de la portada', 'cta_label' => 'el texto del botón', 'body' => 'el texto', 'cards_title' => 'el título de tarjetas', 'gallery_title' => 'el título de galería'] as $field => $label) {
                $attributes["copy.$locale.$field"] = "$label en $language";
            }
            foreach (['title' => 'el título', 'description' => 'la descripción', 'label' => 'el texto del enlace', 'alt' => 'la descripción accesible'] as $field => $label) {
                $attributes["cards.*.$locale.$field"] = "$label de la tarjeta en $language";
            }
            $attributes["gallery.*.$locale.alt"] = "la descripción de la imagen en $language";
        }

        return $attributes;
    }
}
