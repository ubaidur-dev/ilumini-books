





@php

$groupedPermissions = $groupedPermissions
    ->map(fn($modules) => $modules->filter(fn($perms, $key) => !empty($key)))
    ->filter(fn($modules) => $modules->isNotEmpty());

$groupColors = [
    'general'         => ['tab' => 'text-info',     'border' => 'border-info',     'badge' => 'bg-info',              'head' => 'bg-info bg-opacity-10'],
    'user management' => ['tab' => 'text-primary',   'border' => 'border-primary',  'badge' => 'bg-primary',           'head' => 'bg-primary bg-opacity-10'],
    'cms builder'     => ['tab' => 'text-success',   'border' => 'border-success',  'badge' => 'bg-success',           'head' => 'bg-success bg-opacity-10'],
    'ecommerce'       => ['tab' => 'text-warning',   'border' => 'border-warning',  'badge' => 'bg-warning text-dark', 'head' => 'bg-warning bg-opacity-10'],
    'inventory'       => ['tab' => 'text-danger',    'border' => 'border-danger',   'badge' => 'bg-danger',            'head' => 'bg-danger bg-opacity-10'],
    'settings'        => ['tab' => 'text-secondary', 'border' => 'border-secondary','badge' => 'bg-secondary',         'head' => 'bg-secondary bg-opacity-10'],
    'data management' => ['tab' => 'text-dark',      'border' => 'border-dark',     'badge' => 'bg-dark',              'head' => 'bg-dark bg-opacity-10'],
    'other'           => ['tab' => 'text-muted',     'border' => 'border-secondary','badge' => 'bg-secondary',         'head' => 'bg-light'],
];


$allPermTotal   = $groupedPermissions->flatMap(fn($m) => $m->flatten())->count();
$allPermChecked = $groupedPermissions->flatMap(fn($m) => $m->flatten())
                    ->filter(fn($p) => in_array($p->id, $activePermIds))->count();
@endphp

<div class="card mb-4">
    <div class="card-header bg-light d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h6 class="mb-0"><i class="fas fa-key me-2 text-primary"></i>Assign Permissions</h6>

        
        <div class="form-check form-switch mb-0 d-flex align-items-center gap-2">
            <input class="form-check-input" type="checkbox" role="switch"
                   id="masterCheckAll"
                   style="width:2.5em; height:1.25em; cursor:pointer;"
                   {{ $allPermChecked === $allPermTotal && $allPermTotal > 0 ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold mb-0" for="masterCheckAll" style="cursor:pointer;">
                Check All
            </label>
        </div>
    </div>

    @error('permissions')
        <div class="alert alert-danger m-3 mb-0">{{ $message }}</div>
    @enderror

    <div class="card-body pb-2">

        
        <ul class="nav nav-tabs mb-4" id="groupTabs" role="tablist">
            @foreach($groupedPermissions as $group => $modules)
                @php
                    $colors         = $groupColors[$group] ?? $groupColors['other'];
                    $groupSlug      = Str::slug($group, '_');
                    $isFirst        = $loop->first;
                    $totalInGroup   = $modules->flatten()->count();
                    $checkedInGroup = $modules->flatten()
                                        ->filter(fn($p) => in_array($p->id, $activePermIds))->count();
                @endphp
                <li class="nav-item" role="presentation">
                    <button class="nav-link d-flex align-items-center gap-2 {{ $isFirst ? 'active' : '' }} {{ $colors['tab'] }}"
                            id="tab-{{ $groupSlug }}"
                            data-bs-toggle="tab"
                            data-bs-target="#pane-{{ $groupSlug }}"
                            type="button" role="tab">
                        <span class="text-capitalize fw-semibold">{{ $group }}</span>
                        <span class="badge {{ $colors['badge'] }} rounded-pill tab-group-counter"
                              data-group="{{ $groupSlug }}">
                            {{ $checkedInGroup }}/{{ $totalInGroup }}
                        </span>
                    </button>
                </li>
            @endforeach
        </ul>

        
        <div class="tab-content" id="groupTabsContent">
            @foreach($groupedPermissions as $group => $modules)
                @php
                    $colors    = $groupColors[$group] ?? $groupColors['other'];
                    $groupSlug = Str::slug($group, '_');
                    $isFirst   = $loop->first;

                    $groupTotal   = $modules->flatten()->count();
                    $groupChecked = $modules->flatten()
                                      ->filter(fn($p) => in_array($p->id, $activePermIds))->count();
                @endphp
                <div class="tab-pane fade {{ $isFirst ? 'show active' : '' }}"
                     id="pane-{{ $groupSlug }}"
                     role="tabpanel">

                    
                    <div class="d-flex justify-content-end mb-3">
                        <div class="form-check form-switch mb-0 d-flex align-items-center gap-2">
                            <input class="form-check-input group-check-all" type="checkbox" role="switch"
                                   id="grpChk-{{ $groupSlug }}"
                                   data-group="{{ $groupSlug }}"
                                   style="width:2.2em; height:1.1em; cursor:pointer;"
                                   {{ $groupChecked === $groupTotal && $groupTotal > 0 ? 'checked' : '' }}>
                            <label class="form-check-label small fw-semibold mb-0"
                                   for="grpChk-{{ $groupSlug }}"
                                   style="cursor:pointer;">
                                Check All in <span class="text-capitalize">{{ $group }}</span>
                            </label>
                        </div>
                    </div>

                    <div class="row g-3">
                        @foreach($modules as $moduleKey => $permissions)
                            @php
                                $moduleSlug   = Str::slug($moduleKey, '_');
                                $displayName  = $permissions->first()->display_name ?? ucfirst($moduleKey);
                                $checkedCount = $permissions->filter(fn($p) => in_array($p->id, $activePermIds))->count();
                                $totalCount   = $permissions->count();
                            @endphp
                            <div class="col-sm-6 col-md-4 col-lg-3">
                                <div class="card h-100 border {{ $colors['border'] }} module-card"
                                     data-group="{{ $groupSlug }}"
                                     data-module="{{ $moduleSlug }}">

                                    <div class="card-header {{ $colors['head'] }} py-2 d-flex justify-content-between align-items-center">
                                        <span class="fw-semibold small">{{ $displayName }}</span>
                                        <span class="badge {{ $colors['badge'] }} rounded-pill module-counter"
                                              data-module="{{ $moduleSlug }}" data-group="{{ $groupSlug }}">
                                            {{ $checkedCount }}/{{ $totalCount }}
                                        </span>
                                    </div>

                                    <div class="card-body p-3">
                                        
                                        <div class="d-flex align-items-center justify-content-end mb-2">
                                            <div class="form-check form-switch mb-0 d-flex align-items-center gap-1">
                                                <input class="form-check-input module-check-all" type="checkbox" role="switch"
                                                       id="modChk-{{ $moduleSlug }}"
                                                       data-module="{{ $moduleSlug }}"
                                                       data-group="{{ $groupSlug }}"
                                                       style="width:1.8em; height:0.95em; cursor:pointer;"
                                                       {{ $checkedCount === $totalCount && $totalCount > 0 ? 'checked' : '' }}>
                                                <label class="form-check-label" style="font-size:11px; cursor:pointer;"
                                                       for="modChk-{{ $moduleSlug }}">Check All</label>
                                            </div>
                                        </div>

                                        <hr class="my-2">

                                        @foreach($permissions as $permission)
                                            <div class="form-check mb-1">
                                                <input class="form-check-input perm-checkbox perm-mod-{{ $moduleSlug }} perm-grp-{{ $groupSlug }}"
                                                       type="checkbox"
                                                       name="permissions[]"
                                                       value="{{ $permission->id }}"
                                                       id="perm-{{ $permission->id }}"
                                                       {{ in_array($permission->id, $activePermIds) ? 'checked' : '' }}>
                                                <label class="form-check-label small" for="perm-{{ $permission->id }}">
                                                    {{ ucwords(str_replace('_', ' ', $permission->name)) }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</div>

@once
@push('custom-script')
<script>
$(function () {

    

    function updateModuleCounter(moduleSlug, groupSlug) {
        const $boxes  = $(`.perm-mod-${moduleSlug}`);
        const checked = $boxes.filter(':checked').length;
        const total   = $boxes.length;

        
        $(`.module-counter[data-module="${moduleSlug}"]`).text(`${checked}/${total}`);

        
        const $modSwitch = $(`#modChk-${moduleSlug}`);
        $modSwitch.prop('checked', checked === total && total > 0);
        $modSwitch.prop('indeterminate', checked > 0 && checked < total);

        if (groupSlug) updateGroupCounter(groupSlug);
    }

    function updateGroupCounter(groupSlug) {
        const $boxes  = $(`.perm-grp-${groupSlug}`);
        const checked = $boxes.filter(':checked').length;
        const total   = $boxes.length;

        
        $(`.tab-group-counter[data-group="${groupSlug}"]`).text(`${checked}/${total}`);

        
        const $grpSwitch = $(`#grpChk-${groupSlug}`);
        $grpSwitch.prop('checked', checked === total && total > 0);
        $grpSwitch.prop('indeterminate', checked > 0 && checked < total);

        updateMasterCounter();
    }

    function updateMasterCounter() {
        const $all    = $('.perm-checkbox');
        const checked = $all.filter(':checked').length;
        const total   = $all.length;
        const $master = $('#masterCheckAll');
        $master.prop('checked', checked === total && total > 0);
        $master.prop('indeterminate', checked > 0 && checked < total);
    }

    

    $('#masterCheckAll').on('change', function () {
        const on = $(this).prop('checked');
        $('.perm-checkbox').prop('checked', on);
        $('.module-card').each(function () {
            updateModuleCounter($(this).data('module'), $(this).data('group'));
        });
    });

    

    $(document).on('change', '.group-check-all', function () {
        const group = $(this).data('group');
        const on    = $(this).prop('checked');
        $(`.perm-grp-${group}`).prop('checked', on);
        $('.module-card[data-group="' + group + '"]').each(function () {
            updateModuleCounter($(this).data('module'), group);
        });
    });

    

    $(document).on('change', '.module-check-all', function () {
        const mod   = $(this).data('module');
        const group = $(this).data('group');
        const on    = $(this).prop('checked');
        $(`.perm-mod-${mod}`).prop('checked', on);
        updateModuleCounter(mod, group);
    });

    

    $(document).on('change', '.perm-checkbox', function () {
        const cls   = $(this).attr('class') || '';
        const mod   = (cls.match(/perm-mod-([\w-]+)/) || [])[1];
        const group = (cls.match(/perm-grp-([\w-]+)/) || [])[1];
        if (mod) updateModuleCounter(mod, group);
    });

    

    $('.module-card').each(function () {
        updateModuleCounter($(this).data('module'), $(this).data('group'));
    });
});
</script>
@endpush
@endonce
