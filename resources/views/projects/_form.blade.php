<div class="space-y-6">
    <!-- Title -->
    <div>
        <x-input-label for="title" :value="__('Project Title')" />
        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" 
                      :value="old('title', $project->title ?? '')" 
                      placeholder="{{ __('Enter project title') }}" required />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    <!-- Description -->
    <div>
        <x-input-label for="description" :value="__('Project Description')" />
        <textarea id="description" name="description" rows="6" 
                  class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm"
                  placeholder="{{ __('Tell us about your project...') }}" 
                  required>{{ old('description', $project->description ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('description')" class="mt-2" />
    </div>

    <!-- Category -->
    <div>
        <x-input-label for="category" :value="__('Project Category')" />
        <select id="category" name="category" 
                class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm" required>
            <option value="">{{ __('Select category') }}</option>
            <option value="Design" {{ old('category', $project->category ?? '') == 'Design' ? 'selected' : '' }}>Design</option>
            <option value="Photography" {{ old('category', $project->category ?? '') == 'Photography' ? 'selected' : '' }}>Photography</option>
            <option value="Development" {{ old('category', $project->category ?? '') == 'Development' ? 'selected' : '' }}>Development</option>
            <option value="Art" {{ old('category', $project->category ?? '') == 'Art' ? 'selected' : '' }}>Art</option>
            <option value="Illustration" {{ old('category', $project->category ?? '') == 'Illustration' ? 'selected' : '' }}>Illustration</option>
            <option value="Other" {{ old('category', $project->category ?? '') == 'Other' ? 'selected' : '' }}>Other</option>
        </select>
        <x-input-error :messages="$errors->get('category')" class="mt-2" />
    </div>

    <!-- Featured Image -->
    <div>
        <x-input-label for="featured_image" :value="__('Featured Image')" />
        <input type="file" id="featured_image" name="featured_image" 
               class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-400
                      file:mr-4 file:py-2 file:px-4
                      file:rounded-md file:border-0
                      file:text-sm file:font-semibold
                      file:bg-indigo-50 file:text-indigo-700 dark:file:bg-indigo-900 dark:file:text-indigo-300
                      hover:file:bg-indigo-100 dark:hover:file:bg-indigo-800"
               accept="image/*">
        <x-input-error :messages="$errors->get('featured_image')" class="mt-2" />
        
        <!-- Preview -->
        <div id="featured-image-preview" class="mt-2">
            @if(isset($project) && $project->featured_image)
                <img src="{{ asset('storage/' . $project->featured_image) }}" 
                     class="w-full h-48 object-cover rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600">
            @else
                <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-8 text-center">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">{{ __('No image selected') }}</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Gallery Images -->
    <div>
        <x-input-label for="gallery_images" :value="__('Gallery Images')" />
        <input type="file" id="gallery_images" name="gallery_images[]" 
               class="mt-1 block w-full text-sm text-gray-500 dark:text-gray-400
                      file:mr-4 file:py-2 file:px-4
                      file:rounded-md file:border-0
                      file:text-sm file:font-semibold
                      file:bg-indigo-50 file:text-indigo-700 dark:file:bg-indigo-900 dark:file:text-indigo-300
                      hover:file:bg-indigo-100 dark:hover:file:bg-indigo-800"
               multiple accept="image/*">
        <x-input-error :messages="$errors->get('gallery_images')" class="mt-2" />
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ __('Maximum 10 images') }}</p>
        
        <!-- Gallery Preview -->
        <div id="gallery-preview" class="mt-2 flex flex-wrap gap-2">
            @if(isset($project) && $project->gallery_images)
                @foreach($project->gallery_images as $image)
                    <div class="relative group">
                        <img src="{{ asset('storage/' . $image) }}" 
                             class="w-24 h-24 object-cover rounded-lg border-2 border-gray-300 dark:border-gray-600">
                    </div>
                @endforeach
            @endif
        </div>
    </div>

    <!-- Project URL -->
    <div>
        <x-input-label for="project_url" :value="__('Project URL')" />
        <x-text-input id="project_url" name="project_url" type="url" class="mt-1 block w-full" 
                      :value="old('project_url', $project->project_url ?? '')" 
                      placeholder="{{ __('Enter project URL') }}" />
        <x-input-error :messages="$errors->get('project_url')" class="mt-2" />
    </div>

    <!-- Published Status -->
    <div class="flex items-center">
        <input id="is_published" name="is_published" type="checkbox" 
               class="rounded border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:bg-gray-900"
               {{ old('is_published', isset($project) ? $project->is_published : true) ? 'checked' : '' }}>
        <x-input-label for="is_published" :value="__('Publish project')" class="ms-2" />
    </div>
</div>