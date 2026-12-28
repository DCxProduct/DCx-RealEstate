@extends('layouts.user')
@section('title', __('user_valuation.title'))
@section('content')
<div class="valuation-admin adm-create-page">

@if(session('success'))<p class="va-alert" role="status">{{ session('success') }}</p>@endif
<div class="bg-white card-box dcx-list-panel border-20 va-panel">
<div class="dcx-list-heading adm-create-intro">
    <div><h1>{{ __('user_valuation.title') }}</h1><p>{{ __('user_valuation.intro') }}</p></div>
    <a href="{{ route('user.valuations.create') }}" class="member-valuation-create-btn"><i class="fa-regular fa-plus" aria-hidden="true"></i><span>{{ __('user_valuation.add_menu') }}</span></a>
</div>

<form method="get" class="va-filters"><label for="my-valuation-search">{{ __('user_valuation.search') }}</label><input class="form-control" id="my-valuation-search" name="q" maxlength="150" value="{{ request('q') }}"><button class="btn btn-outline-secondary">{{ __('user_valuation.search_button') }}</button></form>
<div class="table-responsive"><table class="va-table"><thead><tr><th>{{ __('user_valuation.case') }}</th><th>{{ __('user_valuation.address') }}</th><th>{{ __('user_valuation.rate') }}</th><th>{{ __('user_valuation.status') }}</th><th>{{ __('user_valuation.actions') }}</th></tr></thead><tbody>
@forelse($items as $item)
<tr><td>{{ $item->data['case_number'] ?: '#'.$item->id }}</td><td>{{ $item->data['address'] }}<br><small>{{ $item->data['property_type'] }}</small></td><td>${{ number_format($item->data['rate_usd_sqm'],2) }}</td><td><span class="va-status" data-status="{{ $item->status }}">{{ __('user_valuation.'.$item->status) }}</span><br><small>{{ $item->published_data !== null ? __('user_valuation.public') : __('user_valuation.private') }}</small></td><td><a class="btn btn-sm btn-outline-secondary" href="{{ route('user.valuations.edit',$item->id) }}">{{ __('user_valuation.edit') }}</a></td></tr>
@empty<tr><td colspan="5">{{ __('user_valuation.empty') }}</td></tr>@endforelse
</tbody></table></div><div class="dcx-list-footer">{{ $items->links('pagination::bootstrap-5') }}</div>
</div></div>
@endsection
