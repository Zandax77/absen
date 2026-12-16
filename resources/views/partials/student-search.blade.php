@once
<style>
    /* Responsive Student Search Combobox */
    .student-search-wrapper {
        position: relative;
    }
    .student-search-input-group {
        position: relative;
        display: flex;
        align-items: center;
    }
    .student-search-icon {
        position: absolute;
        left: 14px;
        color: #94a3b8;
        pointer-events: none;
        z-index: 4;
    }
    .student-search-input {
        padding-left: 40px;
        padding-right: 40px;
        font-size: 1rem;
        border-radius: 10px;
        min-height: 46px;
    }
    .student-search-clear {
        position: absolute;
        right: 10px;
        background: transparent;
        border: none;
        color: #94a3b8;
        padding: 4px 8px;
        line-height: 1;
        border-radius: 6px;
        display: none;
        z-index: 4;
    }
    .student-search-clear:hover {
        color: #475569;
        background-color: #f1f5f9;
    }
    .student-search-clear.visible {
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .student-search-dropdown {
        position: absolute;
        top: calc(100% + 6px);
        left: 0;
        right: 0;
        z-index: 1060;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(15, 23, 42, 0.12);
        max-height: 240px;
        overflow-y: auto;
        display: none;
    }
    .student-search-dropdown.show {
        display: block;
    }
    .student-option {
        width: 100%;
        text-align: left;
        background: transparent;
        border: none;
        border-bottom: 1px solid #f1f5f9;
        padding: 10px 14px;
        min-height: 44px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        font-size: 0.95rem;
        color: #334155;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .student-option:last-child {
        border-bottom: none;
    }
    .student-option:hover,
    .student-option.active {
        background-color: #eff6ff;
        color: #1d4ed8;
    }
    .student-option.selected {
        background-color: #dbeafe;
        font-weight: 600;
        color: #1e40af;
    }
    .student-search-empty {
        padding: 16px 14px;
        text-align: center;
        color: #94a3b8;
        font-size: 0.9rem;
        display: none;
    }
    @media (max-width: 575.98px) {
        .student-search-dropdown {
            max-height: 38vh;
        }
        .student-option {
            padding: 12px 14px;
            font-size: 0.95rem;
        }
    }
</style>
@endonce

<div class="{{ $wrapperClass ?? 'mb-4' }}">
    <label for="studentSearchInput" class="{{ $labelClass ?? 'form-label fw-semibold small text-muted text-uppercase' }}">
        {{ $label ?? 'Cari Nama Siswa' }}
    </label>
    <input type="hidden" name="nis" id="selectedNis">
    <div class="student-search-wrapper" id="studentSearchWrapper">
        <div class="student-search-input-group">
            <i class="bi bi-search student-search-icon"></i>
            <input
                type="text"
                id="studentSearchInput"
                class="form-control form-control-lg border-light-subtle student-search-input"
                placeholder="Ketik nama atau NIS siswa..."
                autocomplete="off"
                aria-autocomplete="list"
                aria-expanded="false"
                aria-controls="studentSearchDropdown"
            >
            <button type="button" class="student-search-clear" id="studentSearchClear" aria-label="Hapus pencarian">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>
        <div class="invalid-feedback" id="studentSearchError">
            Silakan pilih nama siswa dari daftar.
        </div>
        <div class="student-search-dropdown" id="studentSearchDropdown" role="listbox">
            @foreach ($students as $isi)
                <button
                    type="button"
                    class="student-option"
                    role="option"
                    data-nis="{{$isi['nis']}}"
                    data-nama="{{$isi['nama']}}"
                >
                    <span class="text-truncate">{{$isi['nama']}}</span>
                    <small class="text-muted flex-shrink-0">{{$isi['nis']}}</small>
                </button>
            @endforeach
            <div class="student-search-empty" id="studentSearchEmpty">
                Siswa tidak ditemukan
            </div>
        </div>
    </div>
</div>

@once
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const wrapper = document.getElementById('studentSearchWrapper');
        if (!wrapper) return;

        const form = wrapper.closest('form');
        const modalEl = wrapper.closest('.modal');
        const searchInput = document.getElementById('studentSearchInput');
        const selectedNisInput = document.getElementById('selectedNis');
        const clearBtn = document.getElementById('studentSearchClear');
        const errorFeedback = document.getElementById('studentSearchError');
        const dropdown = document.getElementById('studentSearchDropdown');
        const emptyState = document.getElementById('studentSearchEmpty');
        const options = Array.from(dropdown.querySelectorAll('.student-option'));

        let activeIndex = -1;

        function getVisibleOptions() {
            return options.filter((opt) => opt.style.display !== 'none');
        }

        function openDropdown() {
            dropdown.classList.add('show');
            searchInput.setAttribute('aria-expanded', 'true');
        }

        function closeDropdown() {
            dropdown.classList.remove('show');
            searchInput.setAttribute('aria-expanded', 'false');
            activeIndex = -1;
            options.forEach((opt) => opt.classList.remove('active'));
        }

        function updateClearButton() {
            if (searchInput.value.trim().length > 0) {
                clearBtn.classList.add('visible');
            } else {
                clearBtn.classList.remove('visible');
            }
        }

        function filterOptions(query) {
            const normalized = query.trim().toLowerCase();
            let visibleCount = 0;

            options.forEach((opt) => {
                const nama = (opt.dataset.nama || '').toLowerCase();
                const nis = (opt.dataset.nis || '').toLowerCase();
                const matches = !normalized || nama.includes(normalized) || nis.includes(normalized);
                opt.style.display = matches ? 'flex' : 'none';
                opt.classList.remove('active');
                if (matches) visibleCount++;
            });

            emptyState.style.display = visibleCount === 0 ? 'block' : 'none';
            activeIndex = -1;
        }

        function clearError() {
            searchInput.classList.remove('is-invalid');
            errorFeedback.classList.remove('d-block');
        }

        function showError() {
            searchInput.classList.add('is-invalid');
            errorFeedback.classList.add('d-block');
        }

        function selectOption(opt) {
            const nis = opt.dataset.nis || '';
            const nama = opt.dataset.nama || '';

            selectedNisInput.value = nis;
            searchInput.value = nama;
            clearError();

            options.forEach((item) => item.classList.toggle('selected', item === opt));
            updateClearButton();
            closeDropdown();
        }

        function resetSearch() {
            selectedNisInput.value = '';
            searchInput.value = '';
            clearError();
            options.forEach((opt) => {
                opt.classList.remove('selected', 'active');
                opt.style.display = 'flex';
            });
            emptyState.style.display = options.length === 0 ? 'block' : 'none';
            updateClearButton();
            closeDropdown();
        }

        searchInput.addEventListener('focus', () => {
            filterOptions(selectedNisInput.value ? '' : searchInput.value);
            openDropdown();
        });

        searchInput.addEventListener('input', () => {
            selectedNisInput.value = '';
            options.forEach((opt) => opt.classList.remove('selected'));
            clearError();
            filterOptions(searchInput.value);
            updateClearButton();
            openDropdown();
        });

        searchInput.addEventListener('keydown', (e) => {
            const visible = getVisibleOptions();

            if (e.key === 'ArrowDown') {
                e.preventDefault();
                if (!dropdown.classList.contains('show')) {
                    openDropdown();
                }
                if (visible.length === 0) return;
                activeIndex = (activeIndex + 1) % visible.length;
                visible.forEach((opt, idx) => opt.classList.toggle('active', idx === activeIndex));
                visible[activeIndex].scrollIntoView({ block: 'nearest' });
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                if (!dropdown.classList.contains('show') || visible.length === 0) return;
                activeIndex = (activeIndex - 1 + visible.length) % visible.length;
                visible.forEach((opt, idx) => opt.classList.toggle('active', idx === activeIndex));
                visible[activeIndex].scrollIntoView({ block: 'nearest' });
            } else if (e.key === 'Enter' && dropdown.classList.contains('show')) {
                if (activeIndex >= 0 && visible[activeIndex]) {
                    e.preventDefault();
                    selectOption(visible[activeIndex]);
                } else if (visible.length === 1) {
                    e.preventDefault();
                    selectOption(visible[0]);
                }
            } else if (e.key === 'Escape') {
                closeDropdown();
            }
        });

        options.forEach((opt) => {
            opt.addEventListener('click', () => selectOption(opt));
        });

        clearBtn.addEventListener('click', () => {
            resetSearch();
            searchInput.focus();
            openDropdown();
        });

        document.addEventListener('click', (e) => {
            if (!wrapper.contains(e.target)) {
                closeDropdown();
            }
        });

        if (form) {
            form.addEventListener('submit', (e) => {
                if (!selectedNisInput.value.trim()) {
                    e.preventDefault();
                    showError();
                    searchInput.focus();
                    openDropdown();
                }
            });
        }

        if (modalEl) {
            modalEl.addEventListener('hidden.bs.modal', resetSearch);
        }
    });
</script>
@endonce
