@if(session('success'))<p class="va-alert" role="status">{{ __(session('success')) }}</p>@endif
@if($errors->any())<div class="va-alert va-errors" role="alert"><strong>{{ __('Please check the following:') }}</strong><ul>@foreach($errors->all() as $error)<li style="white-space:pre-line">{{ __($error) }}</li>@endforeach</ul></div>@endif
<nav class="va-actions va-workspace-nav mb-4" aria-label="{{ __('Valuation navigation') }}">
<div class="va-workspace-tabs">
@php
    $workspaceLinks = [
        ['admin.valuations.index','Valuations'], ['admin.valuation-boundaries.index','Boundaries'], ['admin.valuation-imports.index','Imports'],
    ];
    // Staff without both record lists still need their permitted review/publish queues.
    if (!\App\Support\AdminAccess::allowsRoute(auth('admin')->user(), 'admin.valuations.index')
        || !\App\Support\AdminAccess::allowsRoute(auth('admin')->user(), 'admin.valuation-boundaries.index')) {
        $workspaceLinks[] = ['admin.valuation-review.index','Review'];
        $workspaceLinks[] = ['admin.valuation-publication.index','Publication'];
    }
@endphp
@foreach($workspaceLinks as [$navigationRoute,$navigationLabel])
@adminRoute($navigationRoute)<a class="btn btn-sm va-workspace-tab {{ request()->routeIs(str_replace('.index', '.*', $navigationRoute)) ? 'active' : '' }}" href="{{ route($navigationRoute) }}" @if(request()->routeIs(str_replace('.index', '.*', $navigationRoute))) aria-current="page" @endif>{{ __($navigationLabel) }}</a>@endadminRoute
@endforeach
</div>
<a class="btn btn-sm btn-outline-secondary va-open-map" href="{{ route('main.valuation-map') }}" target="_blank" rel="noopener">{{ __('Open public map ↗') }}</a>
</nav>
