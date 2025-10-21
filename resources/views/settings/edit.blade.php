<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Settings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div x-data="settings()" class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                        <!-- Sidebar Navigation -->
                        <div class="lg:col-span-1">
                            <nav class="space-y-1">
                                <button @click="activeSection = 'profile'" 
                                        :class="{
                                            'text-indigo-700 dark:text-indigo-300 bg-indigo-50 dark:bg-indigo-900/50': activeSection === 'profile',
                                            'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 hover:bg-gray-50 dark:hover:bg-gray-700': activeSection !== 'profile'
                                        }"
                                        class="w-full text-left group flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors duration-200">
                                    <svg class="mr-3 h-6 w-6" :class="{
                                        'text-indigo-500 dark:text-indigo-400': activeSection === 'profile',
                                        'text-gray-400 group-hover:text-gray-500 dark:group-hover:text-gray-300': activeSection !== 'profile'
                                    }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                    </svg>
                                    {{ __('Profile') }}
                                </button>
                                
                                <button @click="activeSection = 'appearance'" 
                                        :class="{
                                            'text-indigo-700 dark:text-indigo-300 bg-indigo-50 dark:bg-indigo-900/50': activeSection === 'appearance',
                                            'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 hover:bg-gray-50 dark:hover:bg-gray-700': activeSection !== 'appearance'
                                        }"
                                        class="w-full text-left group flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors duration-200">
                                    <svg class="mr-3 h-6 w-6" :class="{
                                        'text-indigo-500 dark:text-indigo-400': activeSection === 'appearance',
                                        'text-gray-400 group-hover:text-gray-500 dark:group-hover:text-gray-300': activeSection !== 'appearance'
                                    }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                                    </svg>
                                    {{ __('Appearance') }}
                                </button>
                                
                                <button @click="activeSection = 'accessibility'" 
                                        :class="{
                                            'text-indigo-700 dark:text-indigo-300 bg-indigo-50 dark:bg-indigo-900/50': activeSection === 'accessibility',
                                            'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 hover:bg-gray-50 dark:hover:bg-gray-700': activeSection !== 'accessibility'
                                        }"
                                        class="w-full text-left group flex items-center px-3 py-2 text-sm font-medium rounded-md transition-colors duration-200">
                                    <svg class="mr-3 h-6 w-6" :class="{
                                        'text-indigo-500 dark:text-indigo-400': activeSection === 'accessibility',
                                        'text-gray-400 group-hover:text-gray-500 dark:group-hover:text-gray-300': activeSection !== 'accessibility'
                                    }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 100 4m0-4v2m0-6V4"/>
                                    </svg>
                                    {{ __('Accessibility') }}
                                </button>
                            </nav>
                        </div>

                        <!-- Content Area -->
                        <div class="lg:col-span-3">
                            <!-- Profile Settings -->
                            <div x-show="activeSection === 'profile'" class="space-y-6">
                                <h3 class="text-lg font-medium text-gray-900 dark:text-white">{{ __('Profile Information') }}</h3>
                                
                                <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    @method('PUT')
                                    
                                    <div class="space-y-6">
                                        <!-- Avatar -->
                                        <div x-data="avatarUpload()">
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                                {{ __('Profile Photo') }}
                                            </label>
                                            <div class="flex items-center space-x-6">
                                                <div class="shrink-0">
                                                    <img id="avatar-preview" 
                                                         src="{{ $user->avatar_url }}" 
                                                         alt="{{ $user->name }}"
                                                         class="h-20 w-20 rounded-full border-2 border-gray-300 dark:border-gray-600 object-cover">
                                                </div>
                                                <div class="flex space-x-4">
                                                    <div>
                                                        <input type="file" 
                                                               id="avatar" 
                                                               name="avatar" 
                                                               accept="image/*"
                                                               class="hidden"
                                                               @change="previewAvatar($el)">
                                                        <button type="button" 
                                                                @click="$el.previousElementSibling.click()"
                                                                class="px-4 py-2 border border-gray-300 dark:border-gray-600 rounded-md shadow-sm text-sm font-medium text-gray-700 dark:text-gray-300 bg-white dark:bg-gray-800 hover:bg-gray-50 dark:hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800">
                                                            {{ __('Change') }}
                                                        </button>
                                                    </div>
                                                    @if($user->avatar)
                                                        <button type="button" 
                                                                @click="deleteAvatar()"
                                                                class="px-4 py-2 border border-red-300 dark:border-red-600 rounded-md shadow-sm text-sm font-medium text-red-700 dark:text-red-300 bg-white dark:bg-gray-800 hover:bg-red-50 dark:hover:bg-red-900/20 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 dark:focus:ring-offset-gray-800">
                                                            {{ __('Remove') }}
                                                        </button>
                                                    @endif
                                                </div>
                                            </div>
                                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                                {{ __('JPG, PNG or WebP. Max size 2MB.') }}
                                            </p>
                                        </div>

                                        <!-- Name -->
                                        <div>
                                            <x-input-label for="name" :value="__('Name')" />
                                            <x-text-input id="name" name="name" type="text" 
                                                          class="mt-1 block w-full" 
                                                          :value="old('name', $user->name)" required />
                                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                                        </div>

                                        <!-- Username -->
                                        <div>
                                            <x-input-label for="username" :value="__('Username')" />
                                            <x-text-input id="username" name="username" type="text" 
                                                          class="mt-1 block w-full" 
                                                          :value="old('username', $user->username)" required />
                                            <x-input-error :messages="$errors->get('username')" class="mt-2" />
                                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                                {{ __('Your unique username for your public profile URL.') }}
                                            </p>
                                        </div>

                                        <!-- Email -->
                                        <div>
                                            <x-input-label for="email" :value="__('Email')" />
                                            <x-text-input id="email" name="email" type="email" 
                                                          class="mt-1 block w-full" 
                                                          :value="old('email', $user->email)" required />
                                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                                        </div>

                                        <!-- Bio -->
                                        <div>
                                            <x-input-label for="bio" :value="__('Bio')" />
                                            <textarea id="bio" name="bio" rows="4"
                                                      class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                                                      placeholder="{{ __('Tell us about yourself...') }}">{{ old('bio', $user->bio) }}</textarea>
                                            <x-input-error :messages="$errors->get('bio')" class="mt-2" />
                                        </div>

                                        <!-- Social Links -->
                                        <div>
                                            <x-input-label :value="__('Social Links')" />
                                            <div class="mt-4 space-y-4">
                                                @foreach(['website', 'instagram', 'twitter', 'linkedin', 'github', 'behance', 'dribbble'] as $platform)
                                                    <div>
                                                        <label for="{{ $platform }}" class="block text-sm font-medium text-gray-700 dark:text-gray-300 capitalize mb-1">
                                                            {{ $platform }}
                                                        </label>
                                                        <x-text-input :id="$platform" :name="$platform" type="url" 
                                                                      class="block w-full" 
                                                                      :value="old($platform, $user->getSocialLink($platform))" 
                                                                      :placeholder="__('Enter your :platform URL', ['platform' => $platform])" />
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>

                                        <!-- Actions -->
                                        <div class="flex justify-end pt-6">
                                            <button type="submit" 
                                                    class="px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 focus:bg-indigo-700 active:bg-indigo-800 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                                                {{ __('Save Changes') }}
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            </div>

                            <!-- Appearance Settings -->
                            <div x-show="activeSection === 'appearance'" class="space-y-6">
                                <h3 class="text-lg font-medium text-gray-900 dark:text-white">{{ __('Appearance Settings') }}</h3>
                                
                                <div class="space-y-6">
                                    <!-- Theme -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-4">
                                            {{ __('Theme') }}
                                        </label>
                                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                            <button type="button" 
                                                    @click="updateTheme('light')"
                                                    :class="{
                                                        'border-indigo-500 dark:border-indigo-400 bg-indigo-50 dark:bg-indigo-900/20': currentTheme === 'light',
                                                        'border-gray-200 dark:border-gray-700 hover:border-indigo-500 dark:hover:border-indigo-400': currentTheme !== 'light'
                                                    }"
                                                    class="theme-option flex flex-col items-center p-4 border-2 rounded-lg transition-colors duration-200">
                                                <div class="w-full h-32 bg-white border border-gray-300 rounded-md mb-3 overflow-hidden">
                                                    <div class="h-4 bg-gray-200 mb-2"></div>
                                                    <div class="p-2 space-y-1">
                                                        <div class="h-2 bg-gray-100 rounded"></div>
                                                        <div class="h-2 bg-gray-100 rounded w-3/4"></div>
                                                    </div>
                                                </div>
                                                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ __('Light') }}</span>
                                            </button>
                                            
                                            <button type="button" 
                                                    @click="updateTheme('dark')"
                                                    :class="{
                                                        'border-indigo-500 dark:border-indigo-400 bg-indigo-50 dark:bg-indigo-900/20': currentTheme === 'dark',
                                                        'border-gray-200 dark:border-gray-700 hover:border-indigo-500 dark:hover:border-indigo-400': currentTheme !== 'dark'
                                                    }"
                                                    class="theme-option flex flex-col items-center p-4 border-2 rounded-lg transition-colors duration-200">
                                                <div class="w-full h-32 bg-gray-900 border border-gray-700 rounded-md mb-3 overflow-hidden">
                                                    <div class="h-4 bg-gray-800 mb-2"></div>
                                                    <div class="p-2 space-y-1">
                                                        <div class="h-2 bg-gray-700 rounded"></div>
                                                        <div class="h-2 bg-gray-700 rounded w-3/4"></div>
                                                    </div>
                                                </div>
                                                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ __('Dark') }}</span>
                                            </button>
                                        </div>
                                    </div>

                                    <!-- Language -->
                                    <div x-data="languageSwitcher()">
                                        <label for="language-select" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                            {{ __('Language') }}
                                        </label>
                                        <div class="relative">
                                            <select x-model="currentLanguage" 
                                                    @change="changeLanguage($event.target.value)"
                                                    class="border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500 w-full md:w-64">
                                                <option value="es" {{ $user->locale === 'es' ? 'selected' : '' }}>Español</option>
                                                <option value="en" {{ $user->locale === 'en' ? 'selected' : '' }}>English</option>
                                                <option value="fr" {{ $user->locale === 'fr' ? 'selected' : '' }}>Français</option>
                                            </select>
                                        </div>
                                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                                            {{ __('Choose your preferred language.') }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Accessibility Settings -->
                            <div x-show="activeSection === 'accessibility" class="space-y-6">
                                <h3 class="text-lg font-medium text-gray-900 dark:text-white">{{ __('Accessibility Settings') }}</h3>
                                
                                <div class="space-y-6">
                                    <!-- Text Size -->
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-4">
                                            {{ __('Text Size') }}
                                        </label>
                                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                            @foreach(['sm' => __('Small'), 'normal' => __('Normal'), 'lg' => __('Large'), 'xl' => __('Extra Large')] as $size => $label)
                                                <button type="button" 
                                                        @click="updateTextScale('{{ $size }}')"
                                                        :class="{
                                                            'border-indigo-500 dark:border-indigo-400 bg-indigo-50 dark:bg-indigo-900/20': currentTextScale === '{{ $size }}',
                                                            'border-gray-200 dark:border-gray-700 hover:border-indigo-500 dark:hover:border-indigo-400': currentTextScale !== '{{ $size }}'
                                                        }"
                                                        class="text-size-option flex flex-col items-center p-4 border-2 rounded-lg transition-colors duration-200">
                                                    <div class="text-{{ $size === 'sm' ? 'sm' : ($size === 'lg' ? 'lg' : ($size === 'xl' ? 'xl' : 'base')) }} font-medium text-gray-900 dark:text-white mb-2">
                                                        Aa
                                                    </div>
                                                    <span class="text-sm font-medium text-gray-900 dark:text-white">{{ $label }}</span>
                                                </button>
                                            @endforeach
                                        </div>
                                    </div>

                                    <!-- High Contrast -->
                                    <div class="flex items-center justify-between">
                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                                                {{ __('High Contrast Mode') }}
                                            </label>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                                {{ __('Increase color contrast for better visibility.') }}
                                            </p>
                                        </div>
                                        <button type="button" 
                                                x-data="{ highContrast: false }"
                                                @click="highContrast = !highContrast; $dispatch('high-contrast-changed', highContrast)"
                                                :class="{
                                                    'bg-indigo-600': highContrast,
                                                    'bg-gray-200 dark:bg-gray-700': !highContrast
                                                }"
                                                class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                            <span class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out"
                                                  :class="{
                                                    'translate-x-5': highContrast,
                                                    'translate-x-0': !highContrast
                                                  }"></span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        // Configuración principal
        document.addEventListener('alpine:init', () => {
            Alpine.data('settings', () => ({
                activeSection: 'profile',
                currentTheme: '{{ Auth::user()->theme }}',
                currentTextScale: '{{ Auth::user()->text_scale }}',
                
                init() {
                    // Aplicar escala de texto actual
                    this.applyTextScale(this.currentTextScale);
                    
                    // Escuchar evento de alto contraste
                    this.$el.addEventListener('high-contrast-changed', (e) => {
                        this.toggleHighContrast(e.detail);
                    });
                },
                
                async updateTheme(theme) {
                    this.currentTheme = theme;
                    this.applyTheme(theme);
                    await this.saveThemeToServer(theme);
                },
                
                applyTheme(theme) {
                    const html = document.documentElement;
                    if (theme === 'dark') {
                        html.classList.add('dark');
                    } else {
                        html.classList.remove('dark');
                    }
                    localStorage.setItem('theme', theme);
                },
                
                async saveThemeToServer(theme) {
                    try {
                        const response = await fetch('{{ route("settings.update-theme") }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({ theme })
                        });
                    } catch (error) {
                        console.error('Error saving theme:', error);
                    }
                },
                
                async updateTextScale(size) {
                    this.currentTextScale = size;
                    this.applyTextScale(size);
                    await this.saveTextScaleToServer(size);
                },
                
                applyTextScale(size) {
                    const scale = size === 'sm' ? '0.875' : 
                                 size === 'lg' ? '1.125' : 
                                 size === 'xl' ? '1.25' : '1';
                    document.documentElement.style.setProperty('--text-scale', scale);
                },
                
                async saveTextScaleToServer(size) {
                    try {
                        const response = await fetch('{{ route("settings.update-text-scale") }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({ text_scale: size })
                        });
                    } catch (error) {
                        console.error('Error saving text scale:', error);
                    }
                },
                
                toggleHighContrast(enabled) {
                    if (enabled) {
                        document.documentElement.classList.add('high-contrast');
                    } else {
                        document.documentElement.classList.remove('high-contrast');
                    }
                }
            }));
            
            // Upload de avatar
            Alpine.data('avatarUpload', () => ({
                previewAvatar(input) {
                    if (input.files && input.files[0]) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            document.getElementById('avatar-preview').src = e.target.result;
                        };
                        reader.readAsDataURL(input.files[0]);
                    }
                },
                
                async deleteAvatar() {
                    try {
                        const response = await fetch('{{ route("settings.delete-avatar") }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json',
                            },
                        });

                        const data = await response.json();

                        if (data.success) {
                            document.getElementById('avatar-preview').src = '{{ $user->avatar_url }}';
                            Swal.fire('Success!', data.message, 'success');
                        }
                    } catch (error) {
                        Swal.fire('Error!', 'Failed to delete avatar', 'error');
                    }
                }
            }));
            
            // Selector de idioma
            Alpine.data('languageSwitcher', () => ({
                currentLanguage: '{{ $user->locale }}',
                
                async changeLanguage(locale) {
                    try {
                        const response = await fetch('{{ route("settings.update-locale") }}', {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json',
                            },
                            body: JSON.stringify({ locale })
                        });

                        if (response.ok) {
                            window.location.reload();
                        }
                    } catch (error) {
                        console.error('Error changing language:', error);
                    }
                }
            }));
        });

        // Inicializar tema al cargar la página
        document.addEventListener('DOMContentLoaded', function() {
            const currentTheme = localStorage.getItem('theme') || '{{ Auth::user()->theme }}';
            if (currentTheme === 'dark') {
                document.documentElement.classList.add('dark');
            }
            
            // Aplicar escala de texto
            const textScale = '{{ Auth::user()->text_scale }}';
            const scaleValue = textScale === 'sm' ? '0.875' : 
                             textScale === 'lg' ? '1.125' : 
                             textScale === 'xl' ? '1.25' : '1';
            document.documentElement.style.setProperty('--text-scale', scaleValue);
        });
    </script>
    @endpush

    <style>
        .high-contrast {
            filter: contrast(1.5);
        }
        
        :root {
            --text-scale: {{ $user->text_scale === 'sm' ? '0.875' : ($user->text_scale === 'lg' ? '1.125' : ($user->text_scale === 'xl' ? '1.25' : '1')) }};
        }
        
        html {
            font-size: calc(1rem * var(--text-scale));
        }
    </style>
</x-app-layout>