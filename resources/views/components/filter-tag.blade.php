@props(['route', 'param', 'value', 'label', 'color' => 'secondary'])

@php
    $currentParams = request()->except([$param, 'page']);
    $currentVal = request($param);
    
    $routeParams = array_merge($currentParams, ['_filter' => 1]);
    
    if (is_array($currentVal)) {
        $newArray = array_diff($currentVal, [$value]);
        if (!empty($newArray)) {
            $routeParams[$param] = $newArray;
        }
    }
    // If not array, it means we are removing a string param like 'search', so we just don't add it to routeParams.
@endphp

<span class="badge rounded-pill bg-{{ $color }}-subtle text-{{ $color }}-emphasis border border-{{ $color }}-subtle px-3 py-2 d-flex align-items-center gap-2">
    <span class="fw-normal"><strong>{{ $label }}</strong></span>
    <a href="{{ route($route, $routeParams) }}" class="text-muted hover-danger text-decoration-none">
        <i class="bi bi-x-circle-fill"></i>
    </a>
</span>
