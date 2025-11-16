<?php
$title = 'Profile | AuthBoard';
ob_start();

$success = $_SESSION['success'] ?? null;
$error = $_SESSION['error'] ?? null;

// Clear the messages after displaying
unset($_SESSION['success']);
unset($_SESSION['error']);

// Mock user data if not passed in the scope (needed for presentation)
if (!isset($user)) {
    $user = [
        'id' => 1001,
        'name' => 'Jane Doe',
        'email' => 'jane.doe@example.com',
        'created_at' => '2023-11-16 08:00:00',
        'profile_picture' => '/assets/img/default-avatar.jpg' // Example path
    ];
}

// Define the consistent Emerald/Cyan Gradient for reusability
$emerald_cyan_gradient = 'from-emerald-500 via-cyan-500 to-emerald-400';
$dark_card_bg = 'bg-slate-900/70 backdrop-blur-lg border border-emerald-700/50';
?>

<div class="min-h-screen bg-slate-900 py-12 px-4 sm:px-6 lg:px-8">

    <div class="max-w-7xl mx-auto">
        <div class="mb-12 text-center">
            <h1 class="text-5xl font-bold bg-gradient-to-r <?= $emerald_cyan_gradient ?> bg-clip-text text-transparent mb-4">Account Settings</h1>
            <p class="text-slate-400 text-xl font-light">Manage your profile, security, and account preferences.</p>
        </div>

        <?php if ($success || $error): ?>
            <?php 
                // Updated Color Variables for Alerts
                $is_success = $success !== null;
                $message = $is_success ? $success : $error;
                $bg_from = $is_success ? 'from-green-800/40' : 'from-red-800/40';
                $bg_to = $is_success ? 'to-emerald-900/40' : 'to-pink-900/40';
                $border = $is_success ? 'border-green-600/50' : 'border-red-600/50';
                $text_color = $is_success ? 'text-green-300' : 'text-red-300';
                $status_text_color = $is_success ? 'text-green-200' : 'text-red-200';
                $status = $is_success ? 'Success!' : 'Error!';
                $icon = $is_success ? '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>' : '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>';
                $icon_bg_from = $is_success ? 'from-green-500' : 'from-red-500';
                $icon_bg_to = $is_success ? 'to-emerald-600' : 'to-pink-600';
            ?>
            <div class="mb-8 p-4 sm:p-6 <?= $bg_from ?> <?= $bg_to ?> border <?= $border ?> rounded-2xl <?= $text_color ?> backdrop-blur-sm shadow-lg max-w-4xl mx-auto">
                <div class="flex items-center">
                    <div class="w-10 h-10 bg-gradient-to-br <?= $icon_bg_from ?> <?= $icon_bg_to ?> rounded-xl flex items-center justify-center mr-4 shadow-sm">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><?= $icon ?></svg>
                    </div>
                    <div>
                        <p class="font-semibold text-base sm:text-lg <?= $status_text_color ?>"><?= $status ?></p>
                        <p class="text-sm sm:text-base"><?= htmlspecialchars($message) ?></p>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-1 space-y-8">
                
                <div class="group relative">
                    <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/10 to-emerald-400/10 rounded-3xl blur opacity-0 group-hover:opacity-100 transition duration-500 -m-1"></div>
                    <div class="relative <?= $dark_card_bg ?> p-6 rounded-3xl shadow-2xl lg:sticky lg:top-8">
                        <h3 class="text-xl font-bold text-white mb-6 flex items-center">
                            <svg class="w-6 h-6 mr-2 text-cyan-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                            Account Overview
                        </h3>

                        <div class="space-y-4">
                            <div class="p-4 bg-slate-800/60 rounded-xl border border-emerald-700/30">
                                <p class="text-xs text-slate-400 font-medium">Member Since</p>
                                <p class="font-bold text-white text-base"><?= date('M j, Y', strtotime($user['created_at'] ?? 'now')) ?></p>
                            </div>
                            <div class="p-4 bg-slate-800/60 rounded-xl border border-cyan-700/30">
                                <p class="text-xs text-slate-400 font-medium">Account ID</p>
                                <p class="font-bold text-white text-base">#<?= $user['id'] ?></p>
                            </div>
                            <div class="p-4 bg-slate-800/60 rounded-xl border border-emerald-700/30">
                                <p class="text-xs text-slate-400 font-medium">Status</p>
                                <p class="font-bold text-emerald-400 text-base flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    Active
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="group relative flex flex-col" id="profile-picture-section">
                    <div class="absolute inset-0 bg-gradient-to-br from-cyan-500/10 to-emerald-400/10 rounded-3xl blur opacity-0 group-hover:opacity-100 transition duration-500 -m-1"></div>
                    <div class="relative <?= $dark_card_bg ?> p-8 rounded-3xl shadow-2xl transition-all duration-500 flex-1">
                        <div class="flex items-center mb-8">
                            <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 via-cyan-500 to-emerald-400 rounded-2xl flex items-center justify-center mr-4 shadow-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-white">Profile Picture</h2>
                                <p class="text-slate-400 font-light">Update your profile image</p>
                            </div>
                        </div>
                        
                        <form method="POST" action="/profile/picture" enctype="multipart/form-data" class="w-full" id="profilePictureForm">
                            <div class="space-y-6">
                                <div>
                                    <label for="profile_picture" class="block text-base font-semibold text-slate-300 mb-4 sr-only">
                                        Upload new profile picture
                                    </label>
                                    <div class="border-2 border-dashed border-slate-600 rounded-2xl p-6 hover:border-emerald-400 transition-all duration-300 bg-slate-800/60 cursor-pointer group/upload">
                                        <input type="file" 
                                                id="profile_picture" 
                                                name="profile_picture" 
                                                accept="image/jpeg,image/png,image/gif,image/webp"
                                                class="hidden"
                                                required>
                                        <div class="text-center group-hover/upload:scale-105 transition-transform duration-300">
                                            <svg class="w-12 h-12 text-slate-400 mx-auto mb-3 group-hover/upload:text-emerald-400 transition-colors duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                                            </svg>
                                            <p class="text-white font-semibold text-lg">Click to upload image</p>
                                            <p class="text-sm text-slate-400 font-light mt-2">JPEG, PNG, GIF, WebP (Max 5MB)</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <button type="submit" 
                                        class="w-full bg-gradient-to-r from-emerald-500 via-cyan-500 to-emerald-400 hover:from-emerald-600 hover:via-cyan-600 hover:to-emerald-500 text-white py-4 px-6 rounded-2xl font-bold text-lg transition-all duration-300 transform hover:-translate-y-1 shadow-xl shadow-emerald-500/30 hover:shadow-2xl border border-white/20 group/button">
                                    <svg class="w-6 h-6 inline mr-3 group-hover/button:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                    </svg>
                                    Update Picture
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>

            <div class="lg:col-span-2 space-y-10">

                <div class="group relative flex flex-col" id="profile-info-section">
                    <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/10 via-cyan-500/10 to-emerald-400/10 rounded-3xl blur opacity-0 group-hover:opacity-100 transition duration-500 -m-1"></div>
                    <div class="relative <?= $dark_card_bg ?> p-8 rounded-3xl shadow-2xl hover:shadow-2xl transition-all duration-500 flex-1">
                        <div class="flex items-center mb-8">
                            <div class="w-12 h-12 bg-gradient-to-br from-emerald-500 via-cyan-500 to-emerald-400 rounded-2xl flex items-center justify-center mr-4 shadow-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <h2 class="text-2xl font-bold text-white">Personal Details</h2>
                                <p class="text-slate-400 font-light">Update your full name and email address</p>
                            </div>
                        </div>
                        
                        <form method="POST" action="/profile/update" class="space-y-8">
                            <div class="group/field">
                                <label for="name" class="block text-base font-semibold text-slate-300 mb-4">Full Name</label>
                                <div class="relative">
                                    <input type="text" 
                                            id="name" 
                                            name="name" 
                                            value="<?= htmlspecialchars($user['name']) ?>" 
                                            required
                                            class="w-full px-6 py-4 text-lg border-2 border-slate-700 rounded-2xl focus:ring-4 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all duration-300 bg-slate-800/60 backdrop-blur-sm shadow-sm hover:shadow-md group-hover/field:border-emerald-500 text-white placeholder-slate-500">
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-4">
                                        <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="group/field">
                                <label for="email" class="block text-base font-semibold text-slate-300 mb-4">Email Address</label>
                                <div class="relative">
                                    <input type="email" 
                                            id="email" 
                                            name="email" 
                                            value="<?= htmlspecialchars($user['email']) ?>" 
                                            required
                                            class="w-full px-6 py-4 text-lg border-2 border-slate-700 rounded-2xl focus:ring-4 focus:ring-cyan-500/20 focus:border-cyan-500 transition-all duration-300 bg-slate-800/60 backdrop-blur-sm shadow-sm hover:shadow-md group-hover/field:border-cyan-500 text-white placeholder-slate-500">
                                    <div class="absolute inset-y-0 right-0 flex items-center pr-4">
                                        <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                        </svg>
                                    </div>
                                </div>
                            </div>
                            
                            <button type="submit" 
                                    class="w-full bg-gradient-to-r from-emerald-500 via-cyan-500 to-emerald-400 hover:from-emerald-600 hover:via-cyan-600 hover:to-emerald-500 text-white py-4 px-6 rounded-2xl font-bold 
                                    text-lg transition-all duration-300 transform hover:-translate-y-1 shadow-xl shadow-emerald-500/30 hover:shadow-2xl border border-white/20 group/button ">
                                <svg class="w-6 h-6 inline mr-3 group-hover/button:scale-110 transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                Update Profile
                            </button>
                        </form>
                    </div>
                </div>

                </div>
        </div>
    </div>
</div>

<script>
// File validation and preview logic is kept the same
document.getElementById('profilePictureForm').addEventListener('submit', function(e) {
    const fileInput = document.getElementById('profile_picture');
    const file = fileInput.files[0];
    
    if (!file) {
        e.preventDefault();
        alert('Please select a profile picture.');
        return;
    }
    
    // Check file size (5MB max)
    if (file.size > 5 * 1024 * 1024) {
        e.preventDefault();
        alert('File size must be less than 5MB.');
        return;
    }
    
    // Check file type
    const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!allowedTypes.includes(file.type)) {
        e.preventDefault();
        alert('Please select a valid image file (JPEG, PNG, GIF, or WebP).');
        return;
    }
});

// Click to upload for profile picture
document.querySelector('.group\\/upload').addEventListener('click', function() {
    document.getElementById('profile_picture').click();
});

// File input change handler
document.getElementById('profile_picture').addEventListener('change', function(e) {
    if (this.files && this.files[0]) {
        const fileName = this.files[0].name;
        // Updated text color to match the new scheme
        const uploadContentDiv = this.closest('.group\\/upload').querySelector('div');
        if (uploadContentDiv) {
            uploadContentDiv.innerHTML = `
                <svg class="w-12 h-12 text-emerald-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <p class="text-white font-semibold text-lg">File selected</p>
                <p class="text-sm text-slate-400 font-light mt-2">${fileName}</p>
            `;
        }
    }
});
</script>

<?php
$content = ob_get_clean();
include __DIR__ . '/../layout.php';