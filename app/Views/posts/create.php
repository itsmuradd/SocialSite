<?php
$title = 'New Idea | AuthBoard';
ob_start();

// Define the consistent Emerald/Cyan Gradient for reusability (Matches Dark Theme)
$soft_blue_gradient = 'from-emerald-500 via-cyan-500 to-emerald-400';
// Updated card background to use Slate/Emerald borders
$dark_card_bg = 'bg-slate-900/70 backdrop-blur-lg border border-emerald-700/50';
?>

<div class="py-12 px-4 sm:px-6 lg:px-8">

    <div class="max-w-4xl mx-auto">
        <header class="mb-10 text-center">
            <h1 class="text-4xl font-bold bg-gradient-to-r <?= $soft_blue_gradient ?> bg-clip-text text-transparent mb-2">Share Your Thoughts</h1>
            <p class="text-slate-400 text-lg font-light">Create a new post for the community feed.</p>
        </header>

        <div class="group relative">
            <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/10 via-cyan-500/10 to-emerald-400/10 rounded-3xl blur opacity-0 group-hover:opacity-100 transition duration-500 -m-1"></div>
            
            <form action="/posts/store" method="POST" enctype="multipart/form-data" 
            class="relative <?= $dark_card_bg ?> rounded-3xl shadow-2xl p-8 sm:p-10 transition-all duration-500 space-y-8"
            id="createPostForm">
                
                <div class="space-y-4">
                    <h2 class="text-xl font-bold text-white flex items-center mb-4">
                        <svg class="w-6 h-6 mr-3 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                        Your Message
                    </h2>
                    
                    <div class="group/content-field">
                        <label for="content" class="sr-only">Post Content</label>
                        <textarea 
                            id="content" 
                            name="content" 
                            class="w-full px-6 py-5 text-lg border-2 border-slate-700 rounded-2xl focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-300 resize-none shadow-sm hover:shadow-md bg-slate-800/60 backdrop-blur-sm placeholder-slate-500 text-white group-focus-within/content-field:border-emerald-400 group-focus-within/content-field:shadow-lg overflow-hidden min-h-48"
                            placeholder="What's on your mind? Start typing here..."
                            required
                            oninput="autoExpand(this)"
                        ></textarea>
                        
                        <div class="flex justify-between items-center mt-3 text-sm">
                            <span class="font-light text-slate-500">Minimum 10 characters recommended.</span>
                          
                        </div>
                    </div>
                </div>

                <div class="border-t border-slate-700"></div>

                <div class="space-y-4">
                    <h2 class="text-xl font-bold text-white flex items-center mb-4">
                        <svg class="w-6 h-6 mr-3 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                        Visuals (Optional)
                    </h2>
                    <div class="border-2 border-dashed border-slate-700 rounded-2xl p-8 text-center hover:border-emerald-400 transition-all duration-300 bg-slate-800/50 cursor-pointer group/upload" id="uploadArea">
                        <input 
                            type="file" 
                            id="image" 
                            name="image" 
                            accept="image/jpeg,image/png,image/gif,image/webp"
                            class="hidden"
                            onchange="previewImage(this)"
                        >
                        
                        <div id="uploadContent" class="group-hover/upload:scale-105 transition-transform duration-300">
                            <div class="w-16 h-16 bg-gradient-to-br <?= $soft_blue_gradient ?> rounded-xl flex items-center justify-center mx-auto mb-4 shadow-lg group-hover/upload:scale-110 transition-transform duration-300">
                                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <p class="text-white mb-2 font-semibold text-xl">Drag & Drop or Click to Upload Image</p>
                            <p class="text-sm text-slate-400 font-light">Max size: 10MB | Formats: PNG, JPG, GIF</p>
                        </div>

                        <div id="imagePreview" class="hidden mt-6">
                            <img id="preview" class="max-w-full max-h-80 w-auto rounded-xl mx-auto shadow-xl border-4 border-slate-700 object-cover">
                            <p id="fileName" class="text-base text-slate-300 font-medium mt-4"></p>
                            <button type="button" onclick="removeImage()" class="mt-4 bg-red-600 hover:bg-red-700 text-white px-5 py-2 rounded-lg transition-colors duration-300 font-semibold shadow-md flex items-center mx-auto">
                                <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                Clear Image
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-4 pt-4">
                    <button type="submit" 
                            class="flex-1 flex items-center justify-center bg-gradient-to-r from-emerald-600 via-cyan-600 to-emerald-500 hover:from-emerald-700 hover:via-cyan-700 hover:to-emerald-600 text-white px-8 py-4 rounded-2xl transition-all duration-300 font-bold text-lg shadow-xl shadow-emerald-500/30 hover:shadow-2xl transform hover:-translate-y-1 border border-white/20 group/submit">
                        Post to Timeline
                    </button>
                    <a href="/posts" 
                        class="flex-1 flex items-center justify-center bg-slate-700 hover:bg-slate-600 text-white px-8 py-4 rounded-2xl transition-colors duration-300 font-bold text-lg text-center shadow-md hover:shadow-lg transform hover:-translate-y-0.5 border border-slate-600">
                        Cancel and Go Back
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// --- JS FUNCTIONS (UNCHANGED) ---
function autoExpand(field) {
    // Reset height to auto to determine the correct scroll height
    field.style.height = 'auto'; 
    
    // Set the new height to the content's scroll height
    field.style.height = (field.scrollHeight) + 'px';
}

function updateCharCount(charCount) {
    const charCountElement = document.getElementById('charCount');
    charCountElement.textContent = charCount + ' characters';
    
    if (charCount < 10) {
        charCountElement.className = 'font-medium bg-red-900/50 text-red-400 px-3 py-1 rounded-lg shadow-sm border border-red-700/50';
    } else if (charCount > 500) {
        charCountElement.className = 'font-medium bg-cyan-900/50 text-cyan-400 px-3 py-1 rounded-lg shadow-sm border border-cyan-700/50';
    } else {
        charCountElement.className = 'font-medium bg-emerald-900/50 text-emerald-400 px-3 py-1 rounded-lg shadow-sm border border-emerald-700/50';
    }
}

document.getElementById('content').addEventListener('input', function() {
    autoExpand(this); 
    updateCharCount(this.value.length);
});

window.addEventListener('load', function() {
    const contentField = document.getElementById('content');
    if (contentField) {
        autoExpand(contentField);
        updateCharCount(contentField.value.length);
    }
});

function previewImage(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];

        if (file.size > 10 * 1024 * 1024) {
            alert('File size exceeds the 10MB limit.');
            removeImage();
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview').src = e.target.result;
            document.getElementById('fileName').textContent = file.name;
            document.getElementById('imagePreview').classList.remove('hidden');
            document.getElementById('uploadContent').classList.add('hidden');
        }
        reader.readAsDataURL(file);
    }
}

function removeImage() {
    document.getElementById('image').value = '';
    document.getElementById('preview').src = '';
    document.getElementById('fileName').textContent = '';
    document.getElementById('imagePreview').classList.add('hidden');
    document.getElementById('uploadContent').classList.remove('hidden');
}

document.getElementById('uploadArea').addEventListener('click', function(e) {
    if (e.target.tagName !== 'BUTTON' && !e.target.closest('button')) {
        document.getElementById('image').click();
    }
});
</script>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layout.php';