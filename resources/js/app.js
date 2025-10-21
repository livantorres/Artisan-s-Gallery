import './bootstrap';

// Inicializar cuando el DOM esté listo
document.addEventListener('DOMContentLoaded', function() {
    initializeTheme();
    setupImagePreview('featured_image', 'featured-image-preview');
    setupGalleryUpload();
    setupImageModal();
    setupLanguageSwitcher();
    
    // Configurar eliminación con SweetAlert
    const deleteButtons = document.querySelectorAll('.delete-btn');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const form = this.closest('form');
            
            Swal.fire({
                title: '¿Estás seguro?',
                text: "Esta acción no se puede deshacer",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Sí, eliminar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    if (this.classList.contains('ajax-delete')) {
                        deleteWithAjax(form);
                    } else {
                        form.submit();
                    }
                }
            });
        });
    });
});

// Manejo de temas
function initializeTheme() {
    const themeToggle = document.getElementById('theme-toggle');
    const currentTheme = localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');

    // Aplicar tema actual
    document.documentElement.classList.toggle('dark', currentTheme === 'dark');

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const isDark = document.documentElement.classList.contains('dark');
            const newTheme = isDark ? 'light' : 'dark';
            
            document.documentElement.classList.toggle('dark', !isDark);
            localStorage.setItem('theme', newTheme);
            
            // Actualizar en servidor si el usuario está autenticado
            updateThemeOnServer(newTheme);
        });
    }
}

// Vista previa de imágenes
function setupImagePreview(inputId, previewId) {
    const input = document.getElementById(inputId);
    const preview = document.getElementById(previewId);

    if (input && preview) {
        input.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = `
                        <div class="relative">
                            <img src="${e.target.result}" class="w-full h-48 object-cover rounded-lg border-2 border-dashed border-gray-300 dark:border-gray-600">
                            <button type="button" onclick="clearImagePreview('${inputId}', '${previewId}')" class="absolute top-2 right-2 bg-red-500 text-white p-1 rounded-full hover:bg-red-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        </div>
                    `;
                }
                reader.readAsDataURL(file);
            }
        });
    }
}

// Limpiar vista previa
function clearImagePreview(inputId, previewId) {
    const input = document.getElementById(inputId);
    const preview = document.getElementById(previewId);
    
    if (input) input.value = '';
    if (preview) preview.innerHTML = `
        <div class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-8 text-center">
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">No image selected</p>
        </div>
    `;
}

// Modal para imágenes de galería
function setupImageModal() {
    const images = document.querySelectorAll('.gallery-image');
    const modal = document.getElementById('image-modal');
    const modalImg = document.getElementById('modal-image');
    const closeBtn = document.querySelector('.modal-close');

    images.forEach(img => {
        img.addEventListener('click', () => {
            if (modal && modalImg) {
                modal.classList.remove('hidden');
                modalImg.src = img.src;
                modalImg.alt = img.alt;
            }
        });
    });

    closeBtn?.addEventListener('click', () => {
        modal?.classList.add('hidden');
    });

    modal?.addEventListener('click', (e) => {
        if (e.target === modal) {
            modal.classList.add('hidden');
        }
    });
}

// Manejo de galería de imágenes
function setupGalleryUpload() {
    const galleryInput = document.getElementById('gallery_images');
    const galleryPreview = document.getElementById('gallery-preview');

    if (galleryInput && galleryPreview) {
        galleryInput.addEventListener('change', function(e) {
            const files = Array.from(e.target.files);
            
            files.forEach(file => {
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const previewItem = document.createElement('div');
                        previewItem.className = 'relative group';
                        previewItem.innerHTML = `
                            <img src="${e.target.result}" class="w-24 h-24 object-cover rounded-lg border-2 border-gray-300 dark:border-gray-600">
                            <button type="button" class="absolute -top-2 -right-2 bg-red-500 text-white p-1 rounded-full opacity-0 group-hover:opacity-100 transition-opacity" onclick="this.parentElement.remove()">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                            </button>
                        `;
                        galleryPreview.appendChild(previewItem);
                    };
                    reader.readAsDataURL(file);
                }
            });
        });
    }
}

// Actualizar tema en servidor
async function updateThemeOnServer(theme) {
    try {
        const response = await fetch('/settings/update-theme', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ theme })
        });
    } catch (error) {
        console.error('Error updating theme:', error);
    }
}

// Manejo de cambio de idioma
function setupLanguageSwitcher() {
    const languageLinks = document.querySelectorAll('a[data-locale]');
    
    languageLinks.forEach(link => {
        link.addEventListener('click', async (e) => {
            e.preventDefault();
            const locale = link.getAttribute('data-locale');
            
            try {
                const response = await fetch('/settings/update-locale', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ locale })
                });

                if (response.ok) {
                    window.location.reload();
                }
            } catch (error) {
                console.error('Error updating language:', error);
            }
        });
    });
}

// Función para eliminar con AJAX
async function deleteWithAjax(form) {
    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                'X-Requested-With': 'XMLHttpRequest',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ _method: 'DELETE' })
        });

        const data = await response.json();

        if (data.success) {
            Swal.fire('Eliminado!', data.message, 'success').then(() => {
                window.location.reload();
            });
        } else {
            Swal.fire('Error!', data.message, 'error');
        }
    } catch (error) {
        Swal.fire('Error!', 'Error de conexión', 'error');
    }
}

// Hacer funciones disponibles globalmente
window.clearImagePreview = clearImagePreview;
window.setupImagePreview = setupImagePreview;