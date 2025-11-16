<?php
$title = 'Dashboard | SocialSite';
ob_start();

// Define a deep blue/sky blue gradient for the main heading
$blue_gradient = 'from-sky-400 via-indigo-400 to-blue-500';
?>

<div class="p-6 sm:p-10 -mt-4">
    <div class="max-w-7xl mx-auto">

        <div class="flex items-center justify-between pb-10 border-b border-indigo-700 mb-10">
            <div>
                <h1 class="text-3xl font-bold bg-gradient-to-r <?= $blue_gradient ?> bg-clip-text text-transparent mb-1">Hello, <?= htmlspecialchars($user['name']) ?></h1>
                <p class="text-md text-gray-300">Your recent activity and network overview.</p>
            </div>
            <a href="/profile" class="flex items-center group">
                <div class="w-14 h-14 rounded-full overflow-hidden border-2 border-sky-400 shadow-xl group-hover:border-indigo-300 transition-colors duration-300">
                    <?php if ($user['profile_picture']): ?>
                        <img src="<?= htmlspecialchars($user['profile_picture']) ?>" 
                            alt="Profile" 
                            class="w-full h-full rounded-full object-cover">
                    <?php else: ?>
                        <div class="w-full h-full bg-indigo-600 rounded-full flex items-center justify-center text-white font-bold text-xl">
                            <?= strtoupper(substr($user['name'], 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                </div>
            </a>
        </div>
        
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-8">

                <div class="p-6 bg-slate-900 rounded-xl shadow-2xl border border-indigo-600">
                    <h2 class="text-xl font-semibold text-white mb-6">Social Metrics</h2>
                    <div class="grid grid-cols-3 gap-6 text-center">
                        
                        <div class="p-4 bg-indigo-900/70 rounded-xl border border-indigo-800 hover:border-sky-500 transition-all">
                            <svg class="w-7 h-7 text-indigo-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            <p class="text-xs text-gray-400 uppercase tracking-wider">Profile Views (7 days)</p>
                            <p class="text-2xl font-bold text-white mt-1">
                                753 
                            </p>
                        </div>

                        <div class="p-4 bg-sky-900/70 rounded-xl border border-sky-800 hover:border-sky-500 transition-all">
                            <svg class="w-7 h-7 text-sky-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.5v15m7.5-7.5h-15m6-6a9 9 0 11-12.727 0A9 9 0 0118.75 4.5z"></path></svg>
                            <p class="text-xs text-gray-400 uppercase tracking-wider">New Connections</p>
                            <p class="text-2xl font-bold text-white mt-1">
                                27
                            </p>
                        </div>

                        <div class="p-4 bg-emerald-900/70 rounded-xl border border-emerald-800 hover:border-emerald-500 transition-all">
                            <svg class="w-7 h-7 text-emerald-400 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                            <p class="text-xs text-gray-400 uppercase tracking-wider">Messages Replied</p>
                            <p class="text-2xl font-bold text-white mt-1">
                                91%
                            </p>
                        </div>
                    </div>
                </div>

                <div class="p-6 bg-slate-900 rounded-xl shadow-2xl border border-indigo-600">
                    <h2 class="text-xl font-semibold text-white mb-5">Account Details</h2>
                    
                    <div class="space-y-4">
                        
                        <div class="flex justify-between items-center py-2 border-b border-slate-700 last:border-b-0">
                            <div class="flex-1">
                                <p class="text-sm text-gray-400 font-medium">Full Name</p>
                                <p class="font-semibold text-white"><?= htmlspecialchars($user['name']) ?></p>
                            </div>
                            <a href="/profile/edit" class="text-sm text-sky-400 hover:text-sky-300 font-semibold transition-colors">Edit Profile</a>
                        </div>

                        <div class="flex justify-between items-center py-2 border-b border-slate-700 last:border-b-0">
                            <div class="flex-1">
                                <p class="text-sm text-gray-400 font-medium">Email Address</p>
                                <p class="font-semibold text-white"><?= htmlspecialchars($user['email']) ?></p>
                            </div>
                            <span class="text-sm text-emerald-400 font-semibold">Verified</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1 p-6 bg-slate-900 rounded-xl shadow-2xl border border-indigo-600">
                <h2 class="text-xl font-bold text-white mb-5">Quick Actions</h2>
                
                <div class="space-y-3">
                    
                    <a href="/posts/create" class="flex items-center justify-between p-3 rounded-lg hover:bg-indigo-800/60 transition-colors duration-300 group">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-sky-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <h3 class="font-medium text-white group-hover:text-sky-300">Create New Post</h3>
                        </div>
                        <svg class="w-4 h-4 text-gray-500 group-hover:text-sky-400 transform group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                    
                    <a href="/posts/drafts" class="flex items-center justify-between p-3 rounded-lg hover:bg-indigo-800/60 transition-colors duration-300 group">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-indigo-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2-4V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2h7l4-4z"></path>
                            </svg>
                            <h3 class="font-medium text-white group-hover:text-indigo-300">Review Drafts (4)</h3>
                        </div>
                        <svg class="w-4 h-4 text-gray-500 group-hover:text-indigo-400 transform group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>

                    <a href="/connections" class="flex items-center justify-between p-3 rounded-lg hover:bg-indigo-800/60 transition-colors duration-300 group">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-blue-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                            <h3 class="font-medium text-white group-hover:text-blue-300">Connect Center</h3>
                        </div>
                        <svg class="w-4 h-4 text-gray-500 group-hover:text-blue-400 transform group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                    
                    <a href="/settings" class="flex items-center justify-between p-3 rounded-lg hover:bg-indigo-800/60 transition-colors duration-300 group">
                        <div class="flex items-center">
                            <svg class="w-5 h-5 text-gray-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.562.344 1.25.56 1.95.56h.01"></path>
                            </svg>
                            <h3 class="font-medium text-white group-hover:text-white">Account Settings</h3>
                        </div>
                        <svg class="w-4 h-4 text-gray-500 group-hover:text-white transform group-hover:translate-x-0.5 transition-all" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/layout.php';