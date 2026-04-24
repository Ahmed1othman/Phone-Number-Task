@extends('layouts.app')

@section('content')
    <!-- Page Header -->
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-base">
        <div>
            <h1 class="font-h1 text-on-surface">Phone Numbers Dashboard</h1>
            <p class="font-body-sm text-on-surface-variant mt-1">Manage and validate international phone numbers with
                operational precision.</p>
        </div>
    </div>

    <!-- Statistics Section -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-gutter">
        <div class="bg-white p-gutter rounded-xl border border-slate-100 card-shadow">
            <div class="flex items-center gap-base text-primary mb-2">
                <span class="material-symbols-outlined text-[20px]"
                    data-icon="format_list_bulleted">format_list_bulleted</span>
                <span class="font-label-caps text-on-surface-variant">TOTAL NUMBERS</span>
            </div>
            <div class="font-display text-on-surface">{{ $statistics['total'] }}</div>
        </div>
        <div class="bg-white p-gutter rounded-xl border border-slate-100 card-shadow">
            <div class="flex items-center gap-base text-green-600 mb-2">
                <span class="material-symbols-outlined text-[20px]" data-icon="check_circle">check_circle</span>
                <span class="font-label-caps text-on-surface-variant">VALID</span>
            </div>
            <div class="font-display text-on-surface">{{ $statistics['valid'] }}</div>
        </div>
        <div class="bg-white p-gutter rounded-xl border border-slate-100 card-shadow">
            <div class="flex items-center gap-base text-error mb-2">
                <span class="material-symbols-outlined text-[20px]" data-icon="error">error</span>
                <span class="font-label-caps text-on-surface-variant">INVALID</span>
            </div>
            <div class="font-display text-on-surface">{{ $statistics['invalid'] }}</div>
        </div>
        <div class="bg-white p-gutter rounded-xl border border-slate-100 card-shadow">
            <div class="flex items-center gap-base text-tertiary mb-2">
                <span class="material-symbols-outlined text-[20px]" data-icon="public">public</span>
                <span class="font-label-caps text-on-surface-variant">COUNTRIES</span>
            </div>
            <div class="font-display text-on-surface">{{ $countries->count() }}</div>
        </div>
        <div class="bg-white p-gutter rounded-xl border border-slate-100 card-shadow">
            <div class="flex items-center gap-base text-blue-500 mb-2">
                <span class="material-symbols-outlined text-[20px]" data-icon="trending_up">trending_up</span>
                <span class="font-label-caps text-on-surface-variant">SUCCESS RATE</span>
            </div>
            <div class="font-display text-on-surface">{{ $statistics['valid_percentage'] ?? 0 }}%</div>
        </div>
    </div>

    <!-- Filters Section -->
    <form id="filter-form" class="bg-white p-gutter rounded-xl border border-slate-100 card-shadow">
        <div class="flex flex-wrap items-end gap-gutter">
            <div class="flex-1 min-w-[240px]">
                <label class="font-label-caps text-on-surface-variant block mb-2">SEARCH NUMBERS</label>
                <div class="relative">
                    <span
                        class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-on-surface-variant text-[18px]"
                        data-icon="search">search</span>
                    <input id="search" name="search" value="{{ request('search') }}"
                        class="w-full pl-10 pr-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary font-body-sm outline-none transition-all"
                        placeholder="Search by number or ID..." type="text" />
                </div>
            </div>
            <div class="w-full md:w-auto">
                <label class="font-label-caps text-on-surface-variant block mb-2">COUNTRY</label>
                <select id="country" name="country"
                    class="w-full md:w-48 px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary font-body-sm outline-none transition-all bg-white appearance-none">
                    <option value="all">All Countries</option>
                    @foreach ($countries as $country)
                        <option value="{{ $country }}" {{ request('country') == $country ? 'selected' : '' }}>{{ $country }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="w-full md:w-auto">
                <label class="font-label-caps text-on-surface-variant block mb-2">STATE</label>
                <select id="state" name="state"
                    class="w-full md:w-48 px-4 py-2 border border-slate-200 rounded-lg focus:ring-2 focus:ring-primary focus:border-primary font-body-sm outline-none transition-all bg-white appearance-none">
                    <option value="all">All Status</option>
                    <option value="valid" {{ request('state') == 'valid' ? 'selected' : '' }}>Valid</option>
                    <option value="invalid" {{ request('state') == 'invalid' ? 'selected' : '' }}>Invalid</option>
                </select>
            </div>
            <button type="button" id="clear-filters"
                class="px-gutter py-2.5 text-on-surface-variant hover:text-on-surface font-body-sm font-semibold transition-colors flex items-center gap-base">
                <span class="material-symbols-outlined text-[18px]" data-icon="restart_alt">restart_alt</span>
                Reset Filters
            </button>
        </div>
    </form>

    <!-- Loading State -->
    <div id="loading" class="hidden text-center py-8">
        <div class="inline-flex items-center">
            <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-primary" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
            </svg>
            <span class="font-body-sm text-on-surface-variant">Loading...</span>
        </div>
    </div>

    <!-- Table Section -->
    <div class="bg-white rounded-xl border border-slate-100 card-shadow overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface sticky top-0 border-b border-slate-100">
                    <tr>
                        <th class="px-gutter py-4 font-label-caps text-on-surface-variant">PHONE NUMBER</th>
                        <th class="px-gutter py-4 font-label-caps text-on-surface-variant">COUNTRY</th>
                        <th class="px-gutter py-4 font-label-caps text-on-surface-variant text-center">COUNTRY CODE</th>
                        <th class="px-gutter py-4 font-label-caps text-on-surface-variant">STATE</th>
                        <th class="px-gutter py-4 font-label-caps text-on-surface-variant text-right">ACTIONS</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    @forelse ($phoneNumbers as $phoneNumber)
                        <tr class="hover:bg-slate-50 transition-colors group">
                            <td class="px-gutter py-4">
                                <div class="flex items-center gap-base">
                                    <span class="font-mono-data text-on-surface">{{ $phoneNumber->phone_number }}</span>
                                </div>
                            </td>
                            <td class="px-gutter py-4 font-body-sm">{{ $phoneNumber->country ?? 'Unknown' }}</td>
                            <td class="px-gutter py-4 font-mono-data text-center">{{ $phoneNumber->country_code ?? '-' }}</td>
                            <td class="px-gutter py-4">
                                @if ($phoneNumber->is_valid)
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[12px] font-semibold bg-green-50 text-green-700 ring-1 ring-inset ring-green-600/20">
                                        Valid
                                    </span>
                                @else
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[12px] font-semibold bg-red-50 text-error ring-1 ring-inset ring-red-600/20">
                                        Invalid
                                    </span>
                                @endif
                            </td>
                            <td class="px-gutter py-4 text-right">
                                <button class="p-1.5 hover:bg-slate-100 rounded-lg transition-colors">
                                    <span class="material-symbols-outlined text-on-surface-variant text-[20px]"
                                        data-icon="more_vert">more_vert</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-24 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div
                                        class="w-16 h-16 bg-surface-container-low rounded-full flex items-center justify-center mb-gutter">
                                        <span class="material-symbols-outlined text-primary text-[32px]"
                                            data-icon="search_off">search_off</span>
                                    </div>
                                    <h3 class="font-h2 text-on-surface">No phone numbers found</h3>
                                    <p class="font-body-sm text-on-surface-variant max-w-xs mt-2">We couldn't find any numbers
                                        matching your current filter criteria.</p>
                                    <button type="button" onclick="document.getElementById('clear-filters').click()"
                                        class="mt-stack-lg text-primary font-semibold font-body-sm hover:underline">Clear all
                                        filters</button>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($phoneNumbers->hasPages())
            <div class="px-gutter py-4 border-t border-slate-100 bg-surface-bright">
                {{ $phoneNumbers->links() }}
            </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const filterForm = document.getElementById('filter-form');
            const clearFiltersBtn = document.getElementById('clear-filters');
            const refreshBtn = document.getElementById('refresh-btn');
            const loading = document.getElementById('loading');

            const filterInputs = filterForm.querySelectorAll('select, input[type="text"]');
            filterInputs.forEach(input => {
                input.addEventListener('change', function () {
                    filterForm.submit();
                });
            });

            const searchInput = document.getElementById('search');
            let searchTimeout;
            searchInput.addEventListener('input', function () {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    filterForm.submit();
                }, 500);
            });

            clearFiltersBtn.addEventListener('click', function () {
                filterInputs.forEach(input => {
                    if (input.tagName === 'SELECT') {
                        input.selectedIndex = 0;
                    } else {
                        input.value = '';
                    }
                });
                filterForm.submit();
            });

            refreshBtn.addEventListener('click', function () {
                window.location.href = window.location.pathname;
            });

            filterForm.addEventListener('submit', function () {
                loading.classList.remove('hidden');
            });
        });
    </script>
@endpush