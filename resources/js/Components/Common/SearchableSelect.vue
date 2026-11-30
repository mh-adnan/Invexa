<script setup lang="ts">
import { ref, computed, onMounted, onUnmounted, watch, nextTick } from 'vue'
import { ChevronDown, Check, Search, X } from 'lucide-vue-next'
import { onClickOutside } from '@vueuse/core'

interface Option {
    [key: string]: any
}

const props = withDefaults(defineProps<{
    modelValue: string | number | null | undefined
    options: Option[]
    placeholder?: string
    labelKey?: string
    valueKey?: string
    disabled?: boolean
    required?: boolean
    error?: string
    class?: string
}>(), {
    placeholder: 'Select an option',
    labelKey: 'name',
    valueKey: 'id',
    disabled: false,
    required: false
})

const emit = defineEmits<{
    (e: 'update:modelValue', value: string | number | null | undefined): void
    (e: 'change', value: string | number | null | undefined): void
}>()

const isOpen = ref(false)
const searchQuery = ref('')
const containerRef = ref<HTMLElement | null>(null)
const dropdownRef = ref<HTMLElement | null>(null)
const listRef = ref<HTMLElement | null>(null)
const highlightedIndex = ref(-1)

// Close dropdown when clicking outside
onClickOutside(containerRef, (event) => {
    // Also ignore if clicking inside the teleported dropdown
    if (dropdownRef.value && dropdownRef.value.contains(event.target as Node)) {
        return
    }
    isOpen.value = false
})

// Filtered options based on search
const filteredOptions = computed(() => {
    if (!searchQuery.value) return props.options
    const query = searchQuery.value.toLowerCase()
    return props.options.filter(option => {
        const label = typeof option === 'object' ? String(option[props.labelKey]) : String(option)
        return label.toLowerCase().includes(query)
    })
})

// Selected option object
const selectedOption = computed(() => {
    return props.options.find(option => {
        const value = typeof option === 'object' ? String(option[props.valueKey]) : String(option)
        return value === String(props.modelValue)
    })
})

const toggleDropdown = () => {
    if (props.disabled) return
    isOpen.value = !isOpen.value
    if (isOpen.value) {
        highlightedIndex.value = filteredOptions.value.findIndex(opt => {
            const value = typeof opt === 'object' ? String(opt[props.valueKey]) : String(opt)
            return value === String(props.modelValue)
        })
        if (highlightedIndex.value === -1) highlightedIndex.value = 0

        nextTick(() => {
            const input = dropdownRef.value?.querySelector('input')
            input?.focus()
        })
    } else {
        searchQuery.value = ''
    }
}

const selectOption = (option: any) => {
    const value = typeof option === 'object' ? option[props.valueKey] : option
    emit('update:modelValue', value)
    emit('change', value)
    isOpen.value = false
    searchQuery.value = ''
}

const clearSelection = (e: MouseEvent) => {
    e.stopPropagation()
    emit('update:modelValue', null)
    emit('change', null)
}

// Keyboard Navigation
const handleKeyDown = (e: KeyboardEvent) => {
    if (!isOpen.value) {
        if (e.key === 'Enter' || e.key === 'ArrowDown' || e.key === 'ArrowUp') {
            toggleDropdown()
        }
        return
    }

    switch (e.key) {
        case 'ArrowDown':
            e.preventDefault()
            highlightedIndex.value = (highlightedIndex.value + 1) % filteredOptions.value.length
            scrollToHighlighted()
            break
        case 'ArrowUp':
            e.preventDefault()
            highlightedIndex.value = (highlightedIndex.value - 1 + filteredOptions.value.length) % filteredOptions.value.length
            scrollToHighlighted()
            break
        case 'Enter':
            e.preventDefault()
            if (filteredOptions.value[highlightedIndex.value]) {
                selectOption(filteredOptions.value[highlightedIndex.value])
            }
            break
        case 'Escape':
            isOpen.value = false
            break
    }
}

const scrollToHighlighted = () => {
    nextTick(() => {
        const list = listRef.value
        if (!list) return
        const highlightedElement = list.children[highlightedIndex.value] as HTMLElement
        if (highlightedElement) {
            const listRect = list.getBoundingClientRect()
            const elementRect = highlightedElement.getBoundingClientRect()

            if (elementRect.bottom > listRect.bottom) {
                list.scrollTop += elementRect.bottom - listRect.bottom
            } else if (elementRect.top < listRect.top) {
                list.scrollTop -= listRect.top - elementRect.top
            }
        }
    })
}

// Reset search when modal closes
watch(isOpen, (val) => {
    if (!val) searchQuery.value = ''
})
</script>

<template>
    <div ref="containerRef" class="relative group" :class="props.class" @keydown="handleKeyDown">
        <!-- Trigger -->
        <div
            @click="toggleDropdown"
            :class="[
                'w-full px-4 py-2.5 bg-white dark:bg-slate-900 border rounded-2xl text-sm flex items-center justify-between cursor-pointer transition-all duration-200 outline-none',
                isOpen ? 'ring-4 ring-indigo-500/10 border-indigo-500 shadow-sm' : 'border-slate-200 dark:border-slate-700 hover:border-slate-300 dark:hover:border-slate-600',
                disabled ? 'opacity-50 cursor-not-allowed bg-slate-50 dark:bg-slate-800' : 'active:scale-[0.99]',
                error ? 'border-red-500 ring-red-500/10' : ''
            ]"
            tabindex="0"
        >
            <div class="flex-1 truncate">
                <span v-if="selectedOption" class="text-slate-900 dark:text-slate-100 font-medium">
                    <slot name="label" :option="selectedOption">
                        {{ selectedOption[labelKey] }}
                    </slot>
                </span>
                <span v-else class="text-slate-400 font-normal">
                    {{ placeholder }}
                </span>
            </div>

            <div class="flex items-center ml-2 border-l border-slate-100 dark:border-slate-800 pl-2">
                <button
                    v-if="selectedOption && !disabled && !required"
                    type="button"
                    @click="clearSelection"
                    class="p-1 mr-1 text-slate-400 hover:text-red-500 rounded-full hover:bg-red-50 dark:hover:bg-red-900/20 transition-all"
                >
                    <X class="w-3.5 h-3.5" />
                </button>
                <ChevronDown
                    class="w-4 h-4 text-slate-400 transition-transform duration-300"
                    :class="{ 'rotate-180': isOpen }"
                />
            </div>
        </div>

        <!-- Dropdown Menu -->
        <Teleport to="body">
            <div
                v-if="isOpen"
                ref="dropdownRef"
                class="fixed z-[9999] bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-700 rounded-2xl shadow-2xl overflow-hidden animate-in fade-in zoom-in-95 slide-in-from-top-2 duration-200 backdrop-blur-xl"
                :style="{
                    width: containerRef?.offsetWidth + 'px',
                    top: containerRef?.getBoundingClientRect().bottom + 8 + 'px',
                    left: containerRef?.getBoundingClientRect().left + 'px'
                }"
            >
                <!-- Search Input -->
                <div class="p-3 border-b border-slate-50 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/50">
                    <div class="relative">
                        <Search class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400" />
                        <input
                            v-model="searchQuery"
                            type="text"
                            class="w-full pl-9 pr-4 py-2 bg-white dark:bg-slate-950 border border-slate-200 dark:border-slate-700 rounded-xl text-sm focus:ring-2 focus:ring-indigo-500/20 focus:border-indigo-500 border-none shadow-sm transition-all placeholder-slate-400 text-slate-900 dark:text-white"
                            placeholder="Search..."
                            @click.stop
                        >
                    </div>
                </div>

                <!-- Options List -->
                <ul ref="listRef" class="max-h-64 overflow-y-auto py-2 scrollbar-thin scrollbar-thumb-slate-200 dark:scrollbar-thumb-slate-700">
                    <li v-if="filteredOptions.length === 0" class="px-4 py-8 text-sm text-slate-400 text-center flex flex-col items-center gap-2">
                        <Search class="w-8 h-8 opacity-20" />
                        <span>No matches found</span>
                    </li>
                    <li
                        v-for="(option, index) in filteredOptions"
                        :key="typeof option === 'object' ? option[valueKey] : option"
                        @click="selectOption(option)"
                        @mouseenter="highlightedIndex = index"
                        :class="[
                            'px-4 py-2.5 text-sm cursor-pointer flex items-center justify-between transition-colors mx-2 rounded-xl mb-0.5 last:mb-0',
                            (typeof option === 'object' ? modelValue == option[valueKey] : modelValue == option)
                                ? 'bg-indigo-50 dark:bg-indigo-900/30 text-indigo-600 dark:text-indigo-400 font-semibold'
                                : (highlightedIndex === index ? 'bg-slate-100 dark:bg-slate-800 text-slate-900 dark:text-slate-100' : 'text-slate-600 dark:text-slate-400')
                        ]"
                    >
                        <div class="flex flex-col">
                            <slot name="option" :option="option">
                                <span>{{ typeof option === 'object' ? option[labelKey] : option }}</span>
                                <span v-if="typeof option === 'object' && (option.code || option.sku)" class="text-[10px] text-slate-400 uppercase tracking-wider font-bold">
                                    {{ option.code || option.sku }}
                                </span>
                            </slot>
                        </div>
                        <Check v-if="(typeof option === 'object' ? modelValue == option[valueKey] : modelValue == option)" class="w-4 h-4" />
                    </li>
                </ul>
            </div>
        </Teleport>

        <!-- Hidden input for native form compatibility/validation -->
        <input
            type="hidden"
            :value="modelValue"
            :name="$attrs.name as string"
            :required="required"
        />

        <!-- Error message -->
        <p v-if="error" class="mt-1.5 text-xs font-medium text-red-500 animate-in fade-in slide-in-from-top-1">
            {{ error }}
        </p>
    </div>
</template>

<style scoped>
.scrollbar-thin::-webkit-scrollbar {
    width: 6px;
}
.scrollbar-thin::-webkit-scrollbar-track {
    background: transparent;
}
.scrollbar-thin::-webkit-scrollbar-thumb {
    border-radius: 10px;
}
</style>
