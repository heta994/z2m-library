@props([
    'name' => 'images',
    'label' => 'Upload Images',
    'maxImages' => 5,
    'maxSize' => 5,
    'existingImages' => [],
    'acceptedTypes' => ['image/jpeg', 'image/png', 'image/jpg', 'image/gif', 'image/svg+xml', 'image/webp'],
])

@php
    $uploadUrl = route('images.upload');
    $existingImagesJson = json_encode($existingImages);
@endphp

<script>
    window.imageUploadComponent = function(maxImages, maxSizeMB, uploadUrl, existingImages) {
        return {
            images: (existingImages || []).map(function(img, index) { 
                return {
                    id: 'existing-' + index,
                    url: typeof img === 'string' ? img : (img.url || img.path || ''),
                    path: typeof img === 'string' ? img : (img.path || img.url || ''),
                    name: img.name || 'Existing image',
                    preview: typeof img === 'string' ? img : (img.url || img.path || ''),
                    uploading: false
                };
            }),
            imageUrl: '',
            errors: [],
            uploading: false,
            dragover: false,
            maxImages: maxImages,
            maxSizeMB: maxSizeMB,
            uploadUrl: uploadUrl,

            handleFileSelect: function(event) {
                const files = Array.from(event.target.files);
                this.processFiles(files);
                event.target.value = '';
            },

            handleDrop: function(event) {
                this.dragover = false;
                const files = Array.from(event.dataTransfer.files);
                this.processFiles(files);
            },

            processFiles: function(files) {
                var self = this;
                this.errors = [];
                
                if (this.images.length + files.length > this.maxImages) {
                    this.errors.push('Maximum ' + this.maxImages + ' images allowed.');
                    return;
                }

                files.forEach(function(file) {
                    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
                    if (allowedTypes.indexOf(file.type) === -1) {
                        self.errors.push(file.name + ': Only JPG, PNG, and WEBP files are allowed.');
                        return;
                    }

                    if (file.size > self.maxSizeMB * 1024 * 1024) {
                        self.errors.push(file.name + ': File size must be less than ' + self.maxSizeMB + 'MB.');
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function(e) {
                        const imageData = {
                            id: 'temp-' + Date.now() + '-' + Math.random(),
                            file: file,
                            name: file.name,
                            preview: e.target.result,
                            uploading: true,
                            url: null,
                            path: null
                        };
                        
                        self.images.push(imageData);
                        self.uploadImage(imageData);
                    };
                    reader.readAsDataURL(file);
                });
            },

            uploadImage: function(imageData) {
                var self = this;
                const formData = new FormData();
                formData.append('image', imageData.file);
                
                const csrfToken = document.querySelector('meta[name="csrf-token"]');
                if (csrfToken) {
                    formData.append('_token', csrfToken.content);
                }

                fetch(this.uploadUrl, {
                    method: 'POST',
                    body: formData,
                    headers: { 'X-Requested-With': 'XMLHttpRequest' }
                })
                .then(function(response) { return response.json(); })
                .then(function(data) {
                    if (data.success) {
                        imageData.url = data.url;
                        imageData.path = data.path;
                        imageData.uploading = false;
                    } else {
                        self.errors.push(data.message || 'Upload failed');
                        self.removeImage(self.images.indexOf(imageData));
                    }
                })
                .catch(function(error) {
                    self.errors.push('Network error: ' + error.message);
                    self.removeImage(self.images.indexOf(imageData));
                });
            },

            addImageFromUrl: function() {
                if (!this.imageUrl || !this.imageUrl.trim()) return;

                if (this.images.length >= this.maxImages) {
                    this.errors.push('Maximum ' + this.maxImages + ' images allowed.');
                    return;
                }

                const imageData = {
                    id: 'url-' + Date.now(),
                    url: this.imageUrl.trim(),
                    path: this.imageUrl.trim(),
                    name: 'Image from URL',
                    preview: this.imageUrl.trim(),
                    uploading: false
                };

                this.images.push(imageData);
                this.imageUrl = '';
            },

            removeImage: function(index) {
                if (index > -1 && !this.images[index].uploading) {
                    this.images.splice(index, 1);
                }
            },

            handleImageError: function(event, index) {
                event.target.src = 'data:image/svg+xml,%3Csvg xmlns="http://www.w3.org/2000/svg" width="200" height="200"%3E%3Crect width="200" height="200" fill="%23ddd"/%3E%3Ctext x="50%25" y="50%25" text-anchor="middle" dy=".3em" fill="%23999"%3EBroken Image%3C/text%3E%3C/svg%3E';
                event.target.alt = "Image failed to load";
            }
        };
    };
</script>

<div class="space-y-3" x-data="imageUploadComponent({{ $maxImages }}, {{ $maxSize }}, '{{ $uploadUrl }}', {!! $existingImagesJson !!})">
    @if($label)
        <label class="text-sm font-medium text-[#0A1A25]">{{ $label }}</label>
    @endif

    <!-- Upload Zone -->
    <div 
        class="relative border-2 border-dashed border-[#E5E9F0] rounded-xl p-6 text-center transition hover:border-[#0B2B4A] cursor-pointer bg-gray-50/50"
        :class="{ 'border-red-300 bg-red-50/50': errors.length > 0, 'opacity-50 pointer-events-none': images.length >= maxImages }"
        @dragover.prevent="dragover = true"
        @dragleave.prevent="dragover = false"
        @drop.prevent="handleDrop($event)"
        @click="$refs.fileInput.click()"
        x-show="images.length < maxImages"
    >
        <input 
            type="file" 
            x-ref="fileInput"
            @change="handleFileSelect($event)"
            accept="image/jpeg,image/jpg,image/png,image/webp"
            class="hidden"
            multiple
        >
        <div class="pointer-events-none">
            <svg class="mx-auto h-10 w-10 text-[#0B2B4A] mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
            </svg>
            <p class="text-sm text-[#0A1A25] font-medium mb-1">Drag & drop or click to upload</p>
            <p class="text-xs text-[#6B7280]">JPG, PNG, WEBP up to {{ $maxSize }}MB</p>
            <p class="text-xs text-[#6B7280] mt-1" x-show="images.length > 0">
                (<span x-text="images.length"></span> / <span x-text="maxImages"></span> images)
            </p>
        </div>
    </div>

    <!-- URL Input -->
    <div class="space-y-2">
        <label class="text-xs text-[#6B7280]">Or add image via URL:</label>
        <div class="flex gap-2">
            <input 
                type="url" 
                x-model="imageUrl"
                @keyup.enter="addImageFromUrl()"
                placeholder="https://example.com/image.jpg"
                class="flex-1 rounded-xl border border-[#E5E9F0] px-4 py-2 text-sm text-[#0A1A25] placeholder:text-[#9AA6B6] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/20 transition disabled:opacity-50 disabled:cursor-not-allowed"
                :disabled="images.length >= maxImages || uploading"
            >
            <button 
                type="button"
                @click="addImageFromUrl()"
                class="px-4 py-2 bg-[#0B2B4A] text-white text-sm font-medium rounded-xl hover:bg-[#0A1A25] transition disabled:opacity-50 disabled:cursor-not-allowed"
                :disabled="!imageUrl || uploading || images.length >= maxImages"
            >
                Add
            </button>
        </div>
        <p class="text-xs text-[#6B7280]" x-show="images.length >= maxImages">
            Maximum {{ $maxImages }} images reached. Remove an image to add more.
        </p>
    </div>

    <!-- Error Messages -->
    <div x-show="errors.length > 0" class="space-y-1">
        <template x-for="error in errors" :key="error">
            <p class="text-xs text-red-600" x-text="error"></p>
        </template>
    </div>

    <!-- Image Previews -->
    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-3" x-show="images.length > 0">
        <template x-for="(image, index) in images" :key="image.id || index">
            <div class="relative group aspect-square rounded-lg overflow-hidden border border-[#E5E9F0] bg-gray-100">
                <!-- Thumbnail -->
                <img 
                    :src="image.preview || image.url" 
                    :alt="image.name || 'Image preview'"
                    class="w-full h-full object-cover"
                    x-on:error="handleImageError($event, index)"
                >
                
                <!-- Remove Button -->
                <button 
                    type="button"
                    @click="removeImage(index)"
                    class="absolute top-1 right-1 bg-red-500 text-white rounded-full p-1.5 opacity-0 group-hover:opacity-100 transition-opacity hover:bg-red-600"
                    :disabled="uploading"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <!-- Upload Progress -->
                <div 
                    x-show="image.uploading"
                    class="absolute inset-0 bg-black/50 flex items-center justify-center"
                >
                    <div class="text-white text-xs">
                        <div class="animate-spin rounded-full h-6 w-6 border-2 border-white border-t-transparent mx-auto mb-1"></div>
                        <span>Uploading...</span>
                    </div>
                </div>

                <!-- Image Name -->
                <div class="absolute bottom-0 left-0 right-0 bg-black/60 text-white text-xs p-1 truncate" x-text="image.name || 'Image'"></div>
            </div>
        </template>
    </div>

    <!-- Hidden Inputs for Form Submission -->
    <template x-for="(image, index) in images" :key="image.id || index">
        <input 
            type="hidden" 
            :name="'{{ $name }}[]'"
            :value="image.path || image.url"
        >
    </template>
</div>
