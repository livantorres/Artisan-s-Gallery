<template>
    <button
        @click="toggleTheme"
        class="p-2 rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800"
        :aria-label="currentTheme === 'dark' ? $t('Switch to light mode') : $t('Switch to dark mode')"
    >
        <!-- Icono de sol (modo oscuro) -->
        <svg
            v-show="currentTheme === 'dark'"
            class="w-5 h-5 text-yellow-400"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"
            />
        </svg>

        <!-- Icono de luna (modo claro) -->
        <svg
            v-show="currentTheme === 'light'"
            class="w-5 h-5 text-gray-700"
            fill="none"
            stroke="currentColor"
            viewBox="0 0 24 24"
        >
            <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"
            />
        </svg>
    </button>
</template>

<script>
export default {
    name: 'ThemeToggle',
    
    data() {
        return {
            currentTheme: 'light'
        }
    },

    mounted() {
        // Obtener tema actual del localStorage o preferencia del sistema
        const savedTheme = localStorage.getItem('theme')
        const systemTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'
        
        this.currentTheme = savedTheme || systemTheme
        this.applyTheme(this.currentTheme)
        
        // Escuchar cambios en la preferencia del sistema
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', (e) => {
            if (!localStorage.getItem('theme')) {
                this.currentTheme = e.matches ? 'dark' : 'light'
                this.applyTheme(this.currentTheme)
            }
        })
    },

    methods: {
        toggleTheme() {
            this.currentTheme = this.currentTheme === 'light' ? 'dark' : 'light'
            this.applyTheme(this.currentTheme)
            this.saveThemeToServer(this.currentTheme)
        },

        applyTheme(theme) {
            const html = document.documentElement
            
            if (theme === 'dark') {
                html.classList.add('dark')
            } else {
                html.classList.remove('dark')
            }
            
            localStorage.setItem('theme', theme)
        },

        async saveThemeToServer(theme) {
            try {
                const response = await fetch('/settings/update-theme', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ theme })
                })

                if (!response.ok) {
                    throw new Error('Failed to save theme preference')
                }
            } catch (error) {
                console.error('Error saving theme:', error)
            }
        }
    }
}
</script>