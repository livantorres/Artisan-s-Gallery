<template>
    <div class="image-upload">
        <!-- Input de archivo oculto -->
        <input
            :id="inputId"
            :ref="inputRef"
            type="file"
            :accept="accept"
            :multiple="multiple"
            class="hidden"
            @change="handleFileSelect"
        />

        <!-- Área de dropzone -->
        <div
            class="border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg p-6 text-center transition-colors duration-200"
            :class="{
                'border-indigo-500 bg-indigo-50 dark:bg-indigo-900/20': isDragging,
                'hover:border-gray-400 dark:hover:border-gray-500': !isDragging && !hasFiles
            }"
            @click="triggerFileInput"
            @dragover="handleDragOver"
            @dragleave="handleDragLeave"
            @drop="handleDrop"
        >
            <!-- Icono y texto -->
            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>

            <div class="mt-2">
                <p class="text-sm text-gray-600 dark:text-gray-400">
                    <span class="font-medium text-indigo-600 dark:text-indigo-400 hover:text-indigo-500 cursor-pointer">
                        {{ $t('Click to upload') }}
                    </span>
                    {{ $t('or drag and drop') }}
                </p>
                <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">
                    {{ acceptDescription }}
                </p>
            </div>
        </div>

        <!-- Vista previa de imágenes -->
        <div v-if="previews.length > 0" class="mt-4 grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
            <div
                v-for="(preview, index) in previews"
                :key="index"
                class="relative group"
            >
                <img
                    :src="preview.url"
                    :alt="preview.file.name"
                    class="w-full h-24 object-cover rounded-lg border-2 border-gray-300 dark:border-gray-600"
                />
                <button
                    type="button"
                    class="absolute -top-2 -right-2 bg-red-500 text-white p-1 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-200"
                    @click="removePreview(index)"
                >
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
                <div class="absolute bottom-0 left-0 right-0 bg-black bg-opacity-50 text-white text-xs p-1 truncate">
                    {{ preview.file.name }}
                </div>
            </div>
        </div>

        <!-- Lista de archivos seleccionados -->
        <div v-if="files.length > 0" class="mt-4 space-y-2">
            <div
                v-for="(file, index) in files"
                :key="index"
                class="flex items-center justify-between p-3 bg-gray-50 dark:bg-gray-800 rounded-lg"
            >
                <div class="flex items-center space-x-3">
                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <div>
                        <p class="text-sm font-medium text-gray-900 dark:text-white truncate max-w-xs">
                            {{ file.name }}
                        </p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            {{ formatFileSize(file.size) }}
                        </p>
                    </div>
                </div>
                <button
                    type="button"
                    class="text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300"
                    @click="removeFile(index)"
                >
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    name: 'ImageUpload',
    
    props: {
        inputId: {
            type: String,
            default: 'file-upload'
        },
        inputRef: {
            type: String,
            default: 'fileInput'
        },
        accept: {
            type: String,
            default: 'image/*'
        },
        multiple: {
            type: Boolean,
            default: false
        },
        maxFiles: {
            type: Number,
            default: 10
        },
        maxSize: {
            type: Number,
            default: 5 * 1024 * 1024 // 5MB
        }
    },

    data() {
        return {
            files: [],
            previews: [],
            isDragging: false
        }
    },

    computed: {
        hasFiles() {
            return this.files.length > 0
        },

        acceptDescription() {
            if (this.accept === 'image/*') {
                return this.$t('PNG, JPG, GIF up to 5MB')
            }
            return this.$t('Allowed files:') + ' ' + this.accept
        }
    },

    methods: {
        triggerFileInput() {
            this.$refs[this.inputRef]?.click()
        },

        handleFileSelect(event) {
            const selectedFiles = Array.from(event.target.files)
            this.processFiles(selectedFiles)
        },

        handleDragOver(event) {
            event.preventDefault()
            this.isDragging = true
        },

        handleDragLeave(event) {
            event.preventDefault()
            this.isDragging = false
        },

        handleDrop(event) {
            event.preventDefault()
            this.isDragging = false
            
            const droppedFiles = Array.from(event.dataTransfer.files)
            this.processFiles(droppedFiles)
        },

        processFiles(fileList) {
            const validFiles = fileList.filter(file => {
                // Validar tipo de archivo
                if (!file.type.startsWith('image/')) {
                    this.showError(this.$t('Invalid file type. Please select an image.'))
                    return false
                }

                // Validar tamaño
                if (file.size > this.maxSize) {
                    this.showError(this.$t('File too large. Maximum size is 5MB.'))
                    return false
                }

                return true
            })

            // Validar número máximo de archivos
            if (this.files.length + validFiles.length > this.maxFiles) {
                this.showError(this.$t(`Maximum ${this.maxFiles} files allowed.`))
                return
            }

            // Agregar archivos válidos
            validFiles.forEach(file => {
                this.files.push(file)
                
                // Crear vista previa para imágenes
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader()
                    reader.onload = (e) => {
                        this.previews.push({
                            url: e.target.result,
                            file: file
                        })
                    }
                    reader.readAsDataURL(file)
                }
            })

            // Emitir evento para el componente padre
            this.$emit('files-selected', this.files)
        },

        removeFile(index) {
            this.files.splice(index, 1)
            this.previews.splice(index, 1)
            this.$emit('files-updated', this.files)
        },

        removePreview(index) {
            this.removeFile(index)
        },

        formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes'
            
            const k = 1024
            const sizes = ['Bytes', 'KB', 'MB', 'GB']
            const i = Math.floor(Math.log(bytes) / Math.log(k))
            
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i]
        },

        showError(message) {
            // Usar SweetAlert2 para mostrar errores
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: this.$t('Error'),
                    text: message,
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 4000
                })
            } else {
                alert(message)
            }
        },

        clearFiles() {
            this.files = []
            this.previews = []
            this.$emit('files-updated', this.files)
        }
    }
}
</script>

<style scoped>
.image-upload {
    transition: all 0.3s ease;
}

.drag-over {
    @apply border-indigo-500 bg-indigo-50 dark:bg-indigo-900/20;
}
</style>