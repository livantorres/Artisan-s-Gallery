<footer class="bg-gray-50 dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700">
    <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <!-- Brand -->
            <div class="col-span-1">
                <h3 class="text-lg font-bold text-indigo-600 dark:text-indigo-400 mb-4">
                    Artisan's Gallery
                </h3>
                <p class="text-gray-600 dark:text-gray-400 text-sm">
                    {{ __('Showcase your creative work and build your online portfolio.') }}
                </p>
            </div>

            <!-- Platform -->
            <div>
                <h4 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-4">
                    {{ __('Platform') }}
                </h4>
                <ul class="space-y-2">
                    @auth
                    <li><a href="{{ route('dashboard') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white text-sm">{{ __('Dashboard') }}</a></li>
                    <li><a href="{{ route('projects.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white text-sm">{{ __('Projects') }}</a></li>
                    <li><a href="{{ route('public.profile', Auth::user()->username) }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white text-sm">{{ __('My Profile') }}</a></li>
                    @else
                    <li><a href="{{ route('login') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white text-sm">{{ __('Login') }}</a></li>
                    <li><a href="{{ route('register') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white text-sm">{{ __('Register') }}</a></li>
                    @endauth
                </ul>
            </div>

            <!-- Support -->
            <div>
                <h4 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-4">
                    {{ __('Support') }}
                </h4>
                <ul class="space-y-2">
                    <li><a href="#" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white text-sm">{{ __('Help Center') }}</a></li>
                    <li><a href="#" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white text-sm">{{ __('Contact Us') }}</a></li>
                    <li><a href="#" class="text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white text-sm">{{ __('Privacy Policy') }}</a></li>
                </ul>
            </div>

            <!-- Languages & Themes -->
            <div>
                <h4 class="text-sm font-semibold text-gray-900 dark:text-white uppercase tracking-wider mb-4">
                    {{ __('Preferences') }}
                </h4>
                <div class="space-y-2">
                    <div class="flex items-center space-x-2">
                        <span class="text-gray-600 dark:text-gray-400 text-sm">{{ __('Language') }}:</span>
                        <span class="text-sm font-medium">{{ app()->getLocale() === 'es' ? 'Español' : (app()->getLocale() === 'en' ? 'English' : 'Français') }}</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-gray-600 dark:text-gray-400 text-sm">{{ __('Theme') }}:</span>
                        <span class="text-sm font-medium">{{ Auth::check() && Auth::user()->theme === 'dark' ? __('Dark') : __('Light') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-8 pt-8 border-t border-gray-200 dark:border-gray-700">
            <p class="text-center text-gray-500 dark:text-gray-400 text-sm">
                &copy; {{ date('Y') }} Artisan's Gallery. {{ __('All rights reserved.') }}
            </p>
        </div>
    </div>
</footer>