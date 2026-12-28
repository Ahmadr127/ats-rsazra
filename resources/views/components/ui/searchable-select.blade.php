@props([
    'name',
    'options' => collect(),
    'selected' => null,
    'placeholder' => 'Cari...',
    'allLabel' => 'Semua',
])

@php
    $normalizedOptions = collect($options)->map(fn ($option) => [
        'id' => (string) data_get($option, 'id', ''),
        'label' => (string) data_get($option, 'label', ''),
    ])->values();
    $selectedValue = $selected !== null && $selected !== '' ? (string) $selected : '';
    $selectedLabel = $selectedValue !== ''
        ? ($normalizedOptions->firstWhere('id', $selectedValue)['label'] ?? $allLabel)
        : $allLabel;
@endphp

<div
    x-data="{
        open: false,
        search: '',
        value: @js($selectedValue),
        selectedLabel: @js($selectedLabel),
        allLabel: @js($allLabel),
        options: @js($normalizedOptions),
        get filtered() {
            const q = this.search.toLowerCase().trim();
            if (!q) return this.options;
            return this.options.filter(o => o.label.toLowerCase().includes(q));
        },
        choose(option) {
            this.value = option ? option.id : '';
            this.selectedLabel = option ? option.label : this.allLabel;
            this.search = '';
            this.open = false;
        },
        clear() {
            this.choose(null);
        },
    }"
    class="relative"
    @keydown.escape.window="open = false"
>
    <input type="hidden" name="{{ $name }}" :value="value">

    <button
        type="button"
        @click="open = !open; if (open) $nextTick(() => $refs.searchInput.focus())"
        class="w-full flex items-center justify-between gap-2 text-xs border border-gray-200 rounded-md px-2.5 py-1.5 bg-white focus:outline-none focus:ring-2 focus:ring-primary/30"
    >
        <span class="truncate text-left" :class="value ? 'text-gray-800' : 'text-gray-500'" x-text="selectedLabel"></span>
        <svg class="w-3.5 h-3.5 text-gray-400 shrink-0 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
        </svg>
    </button>

    <div
        x-show="open"
        x-transition
        @click.outside="open = false; search = ''"
        class="absolute z-20 mt-1 w-full min-w-[220px] bg-white border border-gray-200 rounded-md shadow-lg"
        style="display: none;"
    >
        <div class="p-2 border-b border-gray-100">
            <input
                x-ref="searchInput"
                type="text"
                x-model="search"
                placeholder="{{ $placeholder }}"
                class="w-full text-xs border border-gray-200 rounded px-2 py-1.5 focus:outline-none focus:ring-2 focus:ring-primary/30"
            >
        </div>
        <div class="max-h-52 overflow-y-auto py-1">
            <button
                type="button"
                @click="clear()"
                class="w-full text-left px-3 py-2 text-xs hover:bg-gray-50 transition-colors"
                :class="value === '' ? 'text-primary font-medium bg-primary/5' : 'text-gray-600'"
            >
                {{ $allLabel }}
            </button>
            <template x-for="option in filtered" :key="option.id">
                <button
                    type="button"
                    @click="choose(option)"
                    class="w-full text-left px-3 py-2 text-xs hover:bg-gray-50 transition-colors"
                    :class="value === option.id ? 'text-primary font-medium bg-primary/5' : 'text-gray-700'"
                >
                    <span x-text="option.label"></span>
                </button>
            </template>
            <div x-show="filtered.length === 0" class="px-3 py-2 text-xs text-gray-400">Tidak ada hasil.</div>
        </div>
    </div>
</div>
