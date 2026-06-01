@props(['imageUrl' => null, 'imageSource' => null, 'hideLabel' => false])

<div class="space-y-4">
    <!-- File Upload Section -->
    <div class="space-y-2">
        @if(!$hideLabel)
            <label class="text-sm font-bold text-[#4E5A66] uppercase tracking-tight">Upload Image</label>
        @endif
        
        <input type="file" 
               id="image-upload-input-simple" 
               name="image" 
               accept="image/jpeg,image/jpg,image/png,image/webp" 
               class="hidden">
        
        <div id="image-upload-box-simple" 
             class="relative border-2 border-dashed border-[#E5E9F0] rounded-xl p-6 text-center hover:border-[#0B2B4A] transition cursor-pointer bg-gray-50/50">
            
            <!-- Placeholder -->
            <div id="image-upload-placeholder-simple" class="{{ $imageUrl ? 'hidden' : '' }} pointer-events-none">
                <svg class="mx-auto h-8 w-8 text-[#0B2B4A] mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                </svg>
                <p class="text-xs text-[#0A1A25] font-medium mb-1">Click to upload, drag & drop, or paste image</p>
                <p class="text-xs text-[#6B7280]">JPG, PNG, WEBP up to 5MB</p>
            </div>

            <!-- Preview Image -->
            <img id="image-preview-simple" 
                 src="{{ $imageUrl ?? '' }}" 
                 alt="Preview" 
                 class="{{ $imageUrl ? '' : 'hidden' }} max-w-full max-h-64 mx-auto rounded-lg object-contain">
                 
            <div id="file-name-display" class="hidden mt-2 text-xs text-gray-500 truncate"></div>
        </div>
    </div>
    
    <!-- Separator -->
    <div class="relative">
        <div class="absolute inset-0 flex items-center" aria-hidden="true">
            <div class="w-full border-t border-gray-200"></div>
        </div>
        <div class="relative flex justify-center">
            <span class="px-2 bg-white text-xs text-gray-500 uppercase tracking-wide">Or Paste URL</span>
        </div>
    </div>
    
    <!-- URL Input Section -->
    <div class="space-y-2">
        @if(!$hideLabel)
            <label class="text-sm font-bold text-[#4E5A66] uppercase tracking-tight">Image URL</label>
        @endif
        <div class="flex gap-2">
             <input type="url" 
                    id="image-url-input" 
                    name="image_url" 
                    value="{{ $imageSource === 'url' ? $imageUrl : '' }}"
                    placeholder="https://example.com/image.jpg"
                    class="flex-1 rounded-xl border border-[#E5E9F0] px-4 py-2 text-sm text-[#0A1A25] placeholder:text-[#9AA6B6] focus:border-[#0B2B4A] focus:ring-2 focus:ring-[#0B2B4A]/20 transition">
             <button type="button" 
                     id="preview-url-btn" 
                     class="px-4 py-2 bg-[#F3F4F6] text-[#4B5563] font-medium rounded-xl hover:bg-[#E5E7EB] transition text-sm">
                Preview
             </button>
        </div>
        <p class="text-xs text-[#6B7280]">Use this for external images hosted elsewhere.</p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('image-upload-input-simple');
    const uploadBox = document.getElementById('image-upload-box-simple');
    const placeholder = document.getElementById('image-upload-placeholder-simple');
    const preview = document.getElementById('image-preview-simple');
    const fileNameDisplay = document.getElementById('file-name-display');
    const urlInput = document.getElementById('image-url-input');
    const previewUrlBtn = document.getElementById('preview-url-btn');

    if (!fileInput || !uploadBox) return;

    // --- Helper Functions ---
    function showPreview(src, filename = null) {
        preview.src = src;
        preview.classList.remove('hidden');
        placeholder.classList.add('hidden');
        
        if (filename) {
            fileNameDisplay.textContent = filename;
            fileNameDisplay.classList.remove('hidden');
        } else {
            fileNameDisplay.classList.add('hidden');
        }
    }

    // --- File Input Events ---
    // Trigger file input on box click
    uploadBox.addEventListener('click', function() {
        fileInput.click();
    });

    fileInput.addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (!file) return;

        // Reset URL input if file is selected (File takes priority)
        urlInput.value = '';

        const reader = new FileReader();
        reader.onload = function(e) {
            showPreview(e.target.result, file.name);
        };
        reader.readAsDataURL(file);
    });

    // --- Drag & Drop ---
    ;['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        uploadBox.addEventListener(eventName, preventDefaults, false);
    });

    function preventDefaults(e) {
        e.preventDefault();
        e.stopPropagation();
    }

    ;['dragenter', 'dragover'].forEach(eventName => {
        uploadBox.addEventListener(eventName, highlight, false);
    });

    ;['dragleave', 'drop'].forEach(eventName => {
        uploadBox.addEventListener(eventName, unhighlight, false);
    });

    function highlight(e) {
        uploadBox.classList.add('border-[#0B2B4A]', 'bg-blue-50/50');
    }

    function unhighlight(e) {
        uploadBox.classList.remove('border-[#0B2B4A]', 'bg-blue-50/50');
    }

    uploadBox.addEventListener('drop', handleDrop, false);

    function handleDrop(e) {
        const dt = e.dataTransfer;
        const files = dt.files;
        
        if (files.length > 0) {
            fileInput.files = files;
            // Trigger change event manually
            const event = new Event('change');
            fileInput.dispatchEvent(event);
        }
    }

    // --- Paste from Clipboard (Image Data) ---
    document.addEventListener('paste', function(e) {
        const items = e.clipboardData.items;
        
        for (let i = 0; i < items.length; i++) {
            if (items[i].type.indexOf('image') !== -1) {
                const file = items[i].getAsFile();
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(file);
                fileInput.files = dataTransfer.files;
                
                // Clear URL if pasting image file
                if(urlInput) urlInput.value = '';
                
                const event = new Event('change');
                fileInput.dispatchEvent(event);
                
                // Scroll to upload box to show feedback
                uploadBox.scrollIntoView({ behavior: 'smooth', block: 'center' });
                break;
            }
        }
    });

    // --- URL Input Events ---
    previewUrlBtn.addEventListener('click', function() {
        const url = urlInput.value.trim();
        if (url) {
            // Reset file input
            fileInput.value = '';
            fileNameDisplay.textContent = '';
            fileNameDisplay.classList.add('hidden');
            
            showPreview(url);
            
            // Handle error
            preview.onerror = function() {
                // Only alert if we tried to load something
                if (preview.src && preview.src !== window.location.href) {
                     // Don't alert blocking, just hide?
                     // alert('Could not load image from URL.');
                     preview.classList.add('hidden');
                     placeholder.classList.remove('hidden');
                }
            };
        }
    });
    
    // Auto-preview URL on paste in input
    urlInput.addEventListener('paste', function() {
        setTimeout(function() {
            previewUrlBtn.click();
        }, 100);
    });
});
</script>
