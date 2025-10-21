<template>
    <div class="relative" x-data="{ open: false }">
        <button
            @click="open = !open"
            class="flex items-center space-x-1 p-2 rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800"
            :aria-label="$t('Change language')"
        >
            <span class="text-sm font-medium">{{ currentLanguage.flag }} {{ currentLanguage.name }}</span>
            <svg
                class="w-4 h-4 transition-transform duration-200"
                :class="{ 'rotate-180': open }"
                fill="none"
                stroke="currentColor"
                viewBox="0 0 24 24"
            >
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        <!-- Dropdown Menu -->
        <div
            v-show="open"
            @click.away="open = false"
            class="absolute right-0 mt-2 w-48 py-2 bg-white dark:bg-gray-800 rounded-lg shadow-xl border border-gray-200 dark:border-gray-700 z-50"
        >
            <button
                v-for="language in languages"
                :key="language.code"
                @click="changeLanguage(language.code)"
                class="flex items-center w-full px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700 transition-colors duration-200"
                :class="{ 'bg-indigo-50 dark:bg-indigo-900/50 text-indigo-700 dark:text-indigo-300': language.code === currentLanguage.code }"
            >
                <span class="mr-3 text-lg">{{ language.flag }}</span>
                <span>{{ language.name }}</span>
                <span class="ml-auto text-xs text-gray-500 dark:text-gray-400 uppercase">{{ language.code }}</span>
            </button>
        </div>
    </div>
</template>

<script>
export default {
    name: 'LanguageSwitcher',
    
    data() {
        return {
            open: false,
            currentLanguage: {},
            languages: [
                { code: 'es', name: 'Español', flag: '🇪🇸' },
                { code: 'en', name: 'English', flag: '🇺🇸' },
                { code: 'fr', name: 'Français', flag: '🇫🇷' }
            ]
        }
    },

    mounted() {
        // Obtener idioma actual
        const currentLocale = document.documentElement.lang || 'es'
        this.currentLanguage = this.languages.find(lang => lang.code === currentLocale) || this.languages[0]
    },

    methods: {
        async changeLanguage(locale) {
            try {
                const response = await fetch('/settings/update-locale', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ locale })
                })

                if (response.ok) {
                    this.currentLanguage = this.languages.find(lang => lang.code === locale)
                    this.open = false
                    
                    // Recargar la página para aplicar los cambios de idioma
                    window.location.reload()
                } else {
                    throw new Error('Failed to update language')
                }
            } catch (error) {
                console.error('Error changing language:', error)
                
                // Mostrar error al usuario
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'error',
                        title: this.$t('Error'),
                        text: this.$t('Failed to change language'),
                        toast: true,
                        position: 'top-end',
                        showConfirmButton: false,
                        timer: 3000
                    })
                }
            }
        }
    }
}
</script>

<style scoped>
.rotate-180 {
    transform: rotate(180deg);
}
</style>