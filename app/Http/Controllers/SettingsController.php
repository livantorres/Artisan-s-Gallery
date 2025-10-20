<?php

namespace App\Http\Controllers;

use App\Services\ImageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class SettingsController extends Controller
{
    public function __construct(
        private ImageService $imageService
    ) {}

    /**
     * Mostrar formulario de configuración
     */
    public function edit(): View
    {
        $user = Auth::user();
        return view('settings.edit', compact('user'));
    }

    /**
     * Actualizar configuración general del usuario
     */
    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'username' => 'required|string|alpha_dash|max:255|unique:users,username,' . $user->id,
            'email' => 'required|email|max:255|unique:users,email,' . $user->id,
            'bio' => 'nullable|string|max:1000',
            'website' => 'nullable|url|max:255',
            'instagram' => 'nullable|string|max:255',
            'twitter' => 'nullable|string|max:255',
            'linkedin' => 'nullable|string|max:255',
            'github' => 'nullable|string|max:255',
            'behance' => 'nullable|string|max:255',
            'dribbble' => 'nullable|string|max:255',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Procesar avatar si se proporciona
        if ($request->hasFile('avatar')) {
            // Eliminar avatar anterior si existe
            if ($user->avatar) {
                $this->imageService->deleteImage($user->avatar);
            }
            
            $validated['avatar'] = $this->imageService->processAvatar(
                $request->file('avatar')
            );
        }

        // Procesar enlaces sociales
        $socialLinks = [
            'website' => $validated['website'] ?? null,
            'instagram' => $validated['instagram'] ?? null,
            'twitter' => $validated['twitter'] ?? null,
            'linkedin' => $validated['linkedin'] ?? null,
            'github' => $validated['github'] ?? null,
            'behance' => $validated['behance'] ?? null,
            'dribbble' => $validated['dribbble'] ?? null,
        ];

        $validated['social_links'] = array_filter($socialLinks);

        // Eliminar campos individuales de social links
        unset($validated['website'], $validated['instagram'], $validated['twitter'], 
              $validated['linkedin'], $validated['github'], $validated['behance'], 
              $validated['dribbble']);
         /** @var User $user */
         $user = Auth::user();
        $user->update($validated);

        return redirect()->route('settings.edit')
            ->with('success', __('Settings updated successfully'));
    }

    /**
     * Actualizar tema del usuario
     */
    public function updateTheme(Request $request): JsonResponse
    {
        $request->validate([
            'theme' => 'required|in:light,dark',
        ]);

         /** @var User $user */
         $user = Auth::user();
         $user->update([
             'theme' => $request->theme,
         ]);

        return response()->json([
            'success' => true,
            'theme' => $request->theme,
        ]);
    }

    /**
     * Actualizar idioma del usuario
     */
    public function updateLocale(Request $request): JsonResponse
    {
        $request->validate([
            'locale' => 'required|in:es,en,fr',
        ]);

        
         /** @var User $user */
         $user = Auth::user();
        $user->update([
            'locale' => $request->locale,
        ]);

        // Actualizar sesión
        session(['locale' => $request->locale]);

        return response()->json([
            'success' => true,
            'locale' => $request->locale,
            'message' => __('Language updated successfully'),
        ]);
    }

    /**
     * Actualizar escala de texto
     */
    public function updateTextScale(Request $request): JsonResponse
    {
        $request->validate([
            'text_scale' => 'required|in:sm,normal,lg,xl',
        ]);
         /** @var User $user */
         $user = Auth::user();
         $user->update([
            'text_scale' => $request->text_scale,
        ]);

        return response()->json([
            'success' => true,
            'text_scale' => $request->text_scale,
        ]);
    }

    /**
     * Eliminar avatar del usuario
     */
    public function deleteAvatar(): JsonResponse
    {
        /** @var User $user */
        $user = Auth::user();

        if ($user->avatar) {
            $this->imageService->deleteImage($user->avatar);
            $user->update(['avatar' => null]);
        }

        return response()->json([
            'success' => true,
            'message' => __('Avatar deleted successfully'),
        ]);
    }
}