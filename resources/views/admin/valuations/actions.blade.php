@php
    $itemPrefix = 'admin.'.($kind === 'records' ? 'valuations' : 'valuation-boundaries').'.';
    $workflowActions = [];
    if ($item->trashed()) {
        $workflowActions[] = [$itemPrefix.'restore', ['id'=>$item->id], 'Restore', 'bi-arrow-counterclockwise'];
    } else {
        if (in_array($item->status, ['draft', 'rejected'])) {
            $workflowActions[] = [$itemPrefix.'submit', ['id'=>$item->id], 'Submit for review', 'bi-send'];
        }
        if ($item->status === 'pending_review') {
            $workflowActions[] = ['admin.valuation-review.review', ['kind'=>$kind, 'id'=>$item->id], 'Approve review', 'bi-check2-circle'];
        }
        if ($item->status === 'reviewed') {
            $workflowActions[] = ['admin.valuation-publication.publish', ['kind'=>$kind, 'id'=>$item->id], 'Publish', 'bi-cloud-arrow-up'];
        }
        if ($item->published_data !== null) {
            $workflowActions[] = ['admin.valuation-publication.unpublish', ['kind'=>$kind, 'id'=>$item->id], 'Unpublish', 'bi-eye-slash'];
        }
    }
    $workflowActions = array_values(array_filter($workflowActions, fn ($action) => \App\Support\AdminAccess::allowsRoute(auth('admin')->user(), $action[0])));
    $primaryAction = null;
    if ($workflowActions && $workflowActions[0][0] !== 'admin.valuation-publication.unpublish') {
        $primaryAction = array_shift($workflowActions);
    }
    $canArchive = !$item->trashed() && \App\Support\AdminAccess::allowsRoute(auth('admin')->user(), $itemPrefix.'archive');
    $compactActions = $compactActions ?? false;
    $compactLinks = $compactActions && !($hideLinks ?? false) && (
        \App\Support\AdminAccess::allowsRoute(auth('admin')->user(), $itemPrefix.'show')
        || (!$item->trashed() && \App\Support\AdminAccess::allowsRoute(auth('admin')->user(), $itemPrefix.'edit'))
    );
@endphp
<div class="va-record-actions">
@if(!($hideLinks ?? false) && !$compactActions)
    @adminRoute($itemPrefix.'show')<a class="btn btn-sm btn-outline-secondary" href="{{ route($itemPrefix.'show',['id'=>$item->id]) }}"><i class="bi bi-eye" aria-hidden="true"></i><span>{{ __('View') }}</span></a>@endadminRoute
    @unless($item->trashed())@adminRoute($itemPrefix.'edit')<a class="btn btn-sm btn-outline-primary" href="{{ route($itemPrefix.'edit',['id'=>$item->id]) }}"><i class="bi bi-pencil-square" aria-hidden="true"></i><span>{{ __('Edit') }}</span></a>@endadminRoute @endunless
@endif
@if($primaryAction && !$compactActions)
    @php [$primaryRoute, $primaryParameters, $primaryLabel, $primaryIcon] = $primaryAction; @endphp
    <form class="va-primary-action" method="post" action="{{ route($primaryRoute,$primaryParameters) }}">
        @csrf<input type="hidden" name="version" value="{{ $item->version }}">
        <button class="btn btn-sm btn-primary" type="submit"><i class="bi {{ $primaryIcon }}" aria-hidden="true"></i><span>{{ __($primaryLabel) }}</span></button>
    </form>
@endif
@if($workflowActions || $canArchive || ($compactActions && $primaryAction) || $compactLinks)
    <div class="dropdown va-more-actions">
        <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="{{ $compactActions ? __('Actions') : __('More actions') }} for {{ $kind === 'records' ? __('valuation') : __('boundary') }} #{{ $item->id }}"><span>{{ $compactActions ? __('Actions') : __('More actions') }}</span></button>
        <ul class="dropdown-menu dropdown-menu-end va-action-menu">
            @if($compactActions && !($hideLinks ?? false))
            @adminRoute($itemPrefix.'show')<li><a class="dropdown-item" href="{{ route($itemPrefix.'show',['id'=>$item->id]) }}"><i class="bi bi-eye" aria-hidden="true"></i><span>{{ __('View') }}</span></a></li>@endadminRoute
            @unless($item->trashed())@adminRoute($itemPrefix.'edit')<li><a class="dropdown-item" href="{{ route($itemPrefix.'edit',['id'=>$item->id]) }}"><i class="bi bi-pencil-square" aria-hidden="true"></i><span>{{ __('Edit') }}</span></a></li>@endadminRoute @endunless
            @endif
            @if($workflowActions || ($compactActions && $primaryAction))<li><h6 class="dropdown-header">{{ __('Workflow') }}</h6></li>@endif
            @if($compactActions && $primaryAction)
            @php [$primaryRoute, $primaryParameters, $primaryLabel, $primaryIcon] = $primaryAction; @endphp
            <li><form method="post" action="{{ route($primaryRoute,$primaryParameters) }}">
                @csrf<input type="hidden" name="version" value="{{ $item->version }}">
                <button class="dropdown-item" type="submit"><i class="bi {{ $primaryIcon }}" aria-hidden="true"></i><span>{{ __($primaryLabel) }}</span></button>
            </form></li>
            @endif
            @foreach($workflowActions as [$actionRoute, $actionParameters, $actionLabel, $actionIcon])
            <li><form method="post" action="{{ route($actionRoute,$actionParameters) }}" @if($actionLabel === 'Unpublish') onsubmit="return confirm({{ json_encode(__('Withdraw this item from the public map?')) }})" @endif>
                @csrf<input type="hidden" name="version" value="{{ $item->version }}">
                <button class="dropdown-item" type="submit"><i class="bi {{ $actionIcon }}" aria-hidden="true"></i><span>{{ __($actionLabel) }}</span></button>
            </form></li>
            @endforeach
            @if($canArchive)
            @if($workflowActions || $compactLinks || ($compactActions && $primaryAction))<li><hr class="dropdown-divider"></li>@endif
            <li><form method="post" action="{{ route($itemPrefix.'archive',['id'=>$item->id]) }}" onsubmit="return confirm({{ json_encode(__('Move this item to Trash? It will be hidden from the public map. You can restore it later as a draft.')) }})">
                @csrf @method('DELETE')<input type="hidden" name="version" value="{{ $item->version }}">
                <button class="dropdown-item va-archive-action" type="submit"><i class="bi bi-trash" aria-hidden="true"></i><span>{{ __('Delete') }}</span></button>
            </form></li>
            @endif
        </ul>
    </div>
@endif
</div>
