<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use App\Repositories\ProjectRepository;
use App\Services\ImageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function __construct(
        private ProjectRepository $projectRepository,
        private ImageService $imageService
    ) {}

    /**
     * Mostrar lista de proyectos del usuario
     */
    public function index(Request $request): View
    {
        $projects = $request->user()->projects()
            ->latest()
            ->paginate(12);

        return view('projects.index', compact('projects'));
    }

    /**
     * Mostrar formulario de creación
     */
    public function create(): View
    {
        return view('projects.create');
    }

    /**
     * Almacenar nuevo proyecto
     */
    public function store(StoreProjectRequest $request): RedirectResponse
    {
        try {
            // Procesar imagen destacada
            $featuredImagePath = $this->imageService->processFeaturedImage(
                $request->file('featured_image')
            );

            // Procesar imágenes de galería
            $galleryImagesPaths = [];
            if ($request->hasFile('gallery_images')) {
                $galleryImagesPaths = $this->imageService->processGalleryImages(
                    $request->file('gallery_images')
                );
            }

            // Crear proyecto
            $project = $this->projectRepository->createProject([
                'user_id' => $request->user()->id,
                'title' => $request->title,
                'description' => $request->description,
                'featured_image' => $featuredImagePath,
                'gallery_images' => $galleryImagesPaths,
                'category' => $request->category,
                'project_url' => $request->project_url,
                'is_published' => $request->boolean('is_published', true),
            ]);

            return redirect()->route('projects.show', $project)
                ->with('success', __('Proyecto creado exitosamente'));

        } catch (\Exception $e) {
            // Limpiar imágenes subidas en caso de error
            if (isset($featuredImagePath)) {
                $this->imageService->deleteImage($featuredImagePath);
            }
            foreach ($galleryImagesPaths as $imagePath) {
                $this->imageService->deleteImage($imagePath);
            }

            return back()->with('error', __('Error al crear el proyecto'))
                ->withInput();
        }
    }

    /**
     * Mostrar proyecto específico
     */
    public function show(Project $project): View
    {
        $this->authorize('view', $project); // Esto debería funcionar ahora

        return view('projects.show', compact('project'));
    }

    /**
     * Mostrar formulario de edición
     */
    public function edit(Project $project): View
    {
        $this->authorize('update', $project);

        return view('projects.edit', compact('project'));
    }

    /**
     * Actualizar proyecto
     */
    public function update(UpdateProjectRequest $request, Project $project): RedirectResponse
    {
        $this->authorize('update', $project);

        try {
            $updateData = $request->validated();

            // Procesar nueva imagen destacada si se proporciona
            if ($request->hasFile('featured_image')) {
                // Eliminar imagen anterior
                $this->imageService->deleteImage($project->featured_image);
                
                $updateData['featured_image'] = $this->imageService->processFeaturedImage(
                    $request->file('featured_image')
                );
            }

            // Procesar nuevas imágenes de galería
            if ($request->hasFile('gallery_images')) {
                $newGalleryImages = $this->imageService->processGalleryImages(
                    $request->file('gallery_images')
                );
                
                // Combinar con imágenes existentes
                $existingImages = $project->gallery_images ?? [];
                $updateData['gallery_images'] = array_merge($existingImages, $newGalleryImages);
            }

            $this->projectRepository->updateProject($project->id, $updateData);

            return redirect()->route('projects.show', $project)
                ->with('success', __('Proyecto actualizado exitosamente'));

        } catch (\Exception $e) {
            return back()->with('error', __('Error al actualizar el proyecto'));
        }
    }

    /**
     * Eliminar proyecto
     */
    public function destroy(Project $project): JsonResponse
    {
        $this->authorize('delete', $project);

        try {
            // Eliminar imágenes del almacenamiento
            $this->imageService->deleteImage($project->featured_image);
            
            if ($project->gallery_images) {
                foreach ($project->gallery_images as $imagePath) {
                    $this->imageService->deleteImage($imagePath);
                }
            }

            $this->projectRepository->deleteProject($project->id);

            return response()->json([
                'success' => true,
                'message' => __('Proyecto eliminado exitosamente')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => __('Error al eliminar el proyecto')
            ], 500);
        }
    }

    /**
     * Eliminar imagen de la galería
     */
    public function deleteGalleryImage(Project $project, Request $request): JsonResponse
    {
        $this->authorize('update', $project);

        $imagePath = $request->input('image_path');

        if (in_array($imagePath, $project->gallery_images ?? [])) {
            $this->imageService->deleteImage($imagePath);
            
            $updatedGallery = array_filter($project->gallery_images, fn($path) => $path !== $imagePath);
            $project->update(['gallery_images' => array_values($updatedGallery)]);

            return response()->json(['success' => true]);
        }

        return response()->json(['success' => false], 400);
    }
}