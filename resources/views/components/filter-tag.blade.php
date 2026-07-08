@props(['route' => null, 'param' => null, 'value' => null, 'label', 'color' => 'secondary', 'theme' => null, 'removeUrl' => null])

@php
    $bgColor = $theme ?? $color;
    
    if ($removeUrl) {
        $finalUrl = $removeUrl;
    } else {
        $currentParams = request()->except([$param, 'page']);
        $currentVal = request($param);
        
        $routeParams = array_merge($currentParams, ['_filter' => 1]);
        
        if (is_array($currentVal)) {
            $newArray = array_diff($currentVal, [$value]);
            if (!empty($newArray)) {
                $routeParams[$param] = $newArray;
            }
        }
        $finalUrl = route($route, $routeParams);
    }
@endphp

<span class="badge rounded-pill bg-{{ $bgColor }}-subtle text-{{ $bgColor }}-emphasis border border-{{ $bgColor }}-subtle px-3 py-2 d-flex align-items-center gap-2">
    <span class="fw-normal"><strong>{!! $label !!}</strong></span>
    <a href="{{ $finalUrl }}" class="text-muted hover-danger text-decoration-none">
        <i class="bi bi-x-circle-fill"></i>
    </a>
</span>
