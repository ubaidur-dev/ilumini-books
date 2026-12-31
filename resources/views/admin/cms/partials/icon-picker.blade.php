








<div class="icon-picker" data-icon-picker>
    <input type="text" class="form-control form-control-sm mb-2 icon-picker-search"
        placeholder="Search icons… (e.g. heart, gift, star)">
    <div class="icon-picker-grid">
        @foreach ($field->options as $option)
            <label class="icon-picker-option" data-icon-name="{{ strtolower($option->option_value) }}">
                <input type="radio" class="icon-picker-radio" name="fields[{{ $field->id }}]"
                    value="{{ $option->option_label }}"
                    {{ (string) $selectedValue === (string) $option->option_label ? 'checked' : '' }}>
                <span class="icon-picker-box">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" width="22" height="22" aria-hidden="true">
                        {!! $iconLibrary[$option->option_value] ?? '' !!}
                    </svg>
                </span>
                <span class="icon-picker-label">{{ $option->option_value }}</span>
            </label>
        @endforeach
    </div>
    <p class="icon-picker-empty text-muted small mb-0" hidden>No icons match that search.</p>
</div>

@once
    @push('custom-script')
        <style>
            .icon-picker-grid { display: flex; flex-wrap: wrap; gap: 8px; }
            .icon-picker-option {
                display: flex; flex-direction: column; align-items: center; gap: 4px;
                width: 72px; padding: 8px 4px; border: 1px solid #dee2e6; border-radius: 8px;
                cursor: pointer; font-size: 11px; text-align: center; color: #495057; margin: 0;
            }
            .icon-picker-option:hover { border-color: #6c757d; }
            .icon-picker-radio { position: absolute; opacity: 0; width: 0; height: 0; }
            .icon-picker-radio:checked + .icon-picker-box { background: #cfe2ff; border-radius: 6px; }
            .icon-picker-radio:checked ~ .icon-picker-label { font-weight: 600; color: #0d6efd; }
            .icon-picker-box { display: flex; align-items: center; justify-content: center; width: 34px; height: 34px; }
        </style>
        <script>
            document.querySelectorAll('[data-icon-picker]').forEach(function (picker) {
                var search = picker.querySelector('.icon-picker-search');
                var options = picker.querySelectorAll('.icon-picker-option');
                var empty = picker.querySelector('.icon-picker-empty');
                search.addEventListener('input', function () {
                    var term = this.value.trim().toLowerCase();
                    var visibleCount = 0;
                    options.forEach(function (opt) {
                        var match = !term || opt.dataset.iconName.indexOf(term) !== -1;
                        opt.style.display = match ? '' : 'none';
                        if (match) visibleCount++;
                    });
                    empty.hidden = visibleCount !== 0;
                });
            });
        </script>
    @endpush
@endonce
