@php
    $selectedPermissions = is_array($selectedPermissions ?? null) ? $selectedPermissions : [];
    $permissionModules = \App\Support\AdminAccess::modules();
    $combinedGroups = ['land_price_map', 'geo_locations'];
    $permissionMenus = array_filter($permissionModules, fn ($definition) => !in_array($definition['group'], $combinedGroups, true));
    $permissionMenus['land_price_map'] = ['group'=>'land_price_map', 'label'=>'Land Price Map', 'description'=>'Manage the records, boundaries and workflow available inside Land Price Map.'];
    $permissionMenus['geo_locations'] = ['group'=>'geo_locations', 'label_key'=>'geo_locations.title', 'description'=>'View, create and update provinces, districts, communes and villages.'];
    $permissionGroups = config('admin_navigation');
@endphp
<section class="adm-permission-editor" aria-labelledby="permission-heading">
    <input type="hidden" name="permission_schema" value="2">
    <div class="adm-permission-heading"><div><h2 id="permission-heading">{{ __('Permissions') }}</h2></div><div class="adm-permission-tools"><button type="button" data-permissions-select="all">{{ __('Select all') }}</button><button type="button" data-permissions-select="none">{{ __('Clear all') }}</button></div></div>
    @error('permissions')<p class="adm-permission-error" role="alert">{{ $message }}</p>@enderror
    <div class="adm-permission-menus">
        @foreach($permissionGroups as $group => [$groupLabel, $menuOrder])
        <section class="adm-permission-menu-group" data-permission-group="{{ $group }}" aria-label="{{ $groupLabel }}">
            <div class="adm-permission-menu-grid">
            @foreach($menuOrder as $module)
                @php
                    $definition = $permissionMenus[$module];
                    $permissionLabel = isset($definition['label_key']) ? __($definition['label_key']) : __($definition['label']);
                    $isCombined = in_array($module, $combinedGroups, true);
                    $actions = $isCombined ? [] : \App\Support\AdminAccess::actions($module);
                    $actionScopes = [];
                    if ($isCombined) {
                        foreach ($permissionModules as $member => $memberDefinition) {
                            if ($memberDefinition['group'] !== $module) continue;
                            foreach (\App\Support\AdminAccess::actions($member) as $memberAction => $memberLabel) {
                                $action = $memberAction === 'edit' ? 'update' : $memberAction;
                                $actions[$action] = $memberLabel;
                                $actionScopes[$action][] = $member.'.'.$memberAction;
                            }
                        }
                    }
                @endphp
                <article class="adm-permission-menu" data-permission-module="{{ $module }}" @if($isCombined) data-permission-combined @endif aria-labelledby="permission-menu-{{ $module }}">
                    <header><div><h4 id="permission-menu-{{ $module }}" data-permission-label>{{ $permissionLabel }}</h4></div><span class="adm-permission-action-count">{{ count($actions) }} {{ count($actions) === 1 ? __('action') : __('actions') }}</span></header>
                    <label class="adm-permission-menu-all"><input type="checkbox" class="adm-permission-row-toggle" aria-label="{{ __('All permissions for :menu', ['menu' => $permissionLabel]) }}"><span>{{ __('All actions') }}</span><small data-permission-module-count>0 / {{ count($actions) }} {{ __('selected') }}</small></label>
                    <div class="adm-permission-action-grid" role="group" aria-label="{{ __(':menu actions', ['menu' => $permissionLabel]) }}">
                    @foreach($actions as $action => $actionLabel)
                        @php $actionSelected = $isCombined ? collect($actionScopes[$action])->every(fn ($permission) => \App\Support\AdminAccess::permitsSelection($selectedPermissions, ...explode('.', $permission, 2))) : \App\Support\AdminAccess::permitsSelection($selectedPermissions, $module, $action); @endphp
                        <label class="adm-permission-action"><input type="checkbox" @unless($isCombined) name="permissions[]" @endunless value="{{ $module.'.'.$action }}" data-permission-action="{{ $action }}" aria-label="{{ __($actionLabel).' '.$permissionLabel }}" @checked($actionSelected)><span>{{ __($actionLabel) }}</span></label>
                    @endforeach
                    </div>
                    @if($isCombined)
                    <div hidden>
                        @foreach($actionScopes as $action => $permissionsForAction)
                            @foreach($permissionsForAction as $permission)
                            <input type="checkbox" name="permissions[]" value="{{ $permission }}" data-permission-scope="{{ $action }}" @checked(\App\Support\AdminAccess::permitsSelection($selectedPermissions, ...explode('.', $permission, 2)))>
                            @endforeach
                        @endforeach
                    </div>
                    <p class="adm-permission-scope-note" data-permission-scope-note hidden>{{ $module === 'geo_locations' ? 'Partially selected actions apply to some location levels. Selecting an action applies it to all four levels.' : 'Partially selected actions apply to some features in this menu. Selecting an action applies it wherever supported.' }}</p>
                    @endif
                </article>
            @endforeach
            </div>
        </section>
        @endforeach
    </div>
    <div class="adm-permission-summary"><span><strong data-permission-count>0</strong> {{ __('actions selected') }}</span><span>{{ __('Only supported actions are listed.') }}</span></div>
</section>
