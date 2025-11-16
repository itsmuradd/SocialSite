<?php
$title = 'Posts | AuthBoard';
ob_start();

// Dark Theme (Slate/Emerald) Color Scheme variables adjusted to match layout.php
$primary_gradient = 'from-emerald-400 to-cyan-500'; // New accent gradient
$dark_card_bg = 'bg-slate-800 border border-slate-700/80';
$dark_card_hover_bg = 'hover:bg-slate-900';
$text_color = 'text-slate-300'; // Soft white for headings/names
$secondary_text_color = 'text-slate-400'; // Darker text for details
$accent_color = 'text-emerald-400'; // Primary accent color for content highlights
$like_color = 'text-red-400';
$comment_color = 'text-cyan-400'; // Secondary accent color
?>

<div class="max-w-4xl mx-auto">
    
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6 mb-12">
        <div class="text-center sm:text-left">
            <h1 class="text-4xl font-bold bg-gradient-to-r <?= $primary_gradient ?> bg-clip-text text-transparent mb-4">The Community Feed 🚀</h1>
            <p class="text-slate-400 text-base font-light">Join the discussion and see the latest updates from friends.</p>
        </div>
    </div>

    <div class="space-y-8">
        <?php if (empty($posts)): ?>
            <div class="group relative">
                <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/10 to-cyan-500/10 rounded-3xl blur opacity-0 group-hover:opacity-100 transition duration-500"></div>
                <div class="relative text-center py-20 bg-slate-800/80 backdrop-blur-sm rounded-3xl shadow-2xl border border-slate-700/60 p-12 hover:shadow-3xl transition-all duration-500">
                    <div class="w-24 h-24 bg-gradient-to-br from-emerald-500 to-cyan-600 rounded-full flex items-center justify-center mx-auto mb-8 shadow-lg">
                        <svg class="w-12 h-12 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                        </svg>
                    </div>
                    <h3 class="text-3xl font-bold text-slate-300 mb-4">It's Quiet Here... ☕</h3>
                    <p class="text-slate-400 text-lg mb-8 max-w-md mx-auto font-light">Be the first to share an update and get the conversation started!</p>
                    <a href="/posts/create" class="bg-gradient-to-r from-emerald-600 to-cyan-700 hover:from-emerald-700 hover:to-cyan-800 text-white px-8 py-4 rounded-2xl transition-all duration-300 inline-block font-semibold shadow-xl hover:shadow-2xl transform hover:-translate-y-1 border border-white/20">
                        Post Your First Update
                    </a>
                </div>
            </div>
        <?php else: ?>
            <?php foreach ($posts as $post): ?>
                <div class="group relative">
                    <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/5 to-cyan-500/5 rounded-3xl blur opacity-0 group-hover:opacity-100 transition duration-500"></div>
                    
                    <div class="relative <?= $dark_card_bg ?> rounded-3xl shadow-2xl p-6 transition-all duration-500 hover:shadow-emerald-500/10 hover:-translate-y-0.5 <?= $dark_card_hover_bg ?>">

                        <div class="mb-6">
                            <p class="text-xl font-semibold <?= $text_color ?> mb-4 leading-snug">
                                <?= htmlspecialchars($post['content']) ?>
                            </p>
                        </div>
                        
                        <?php if ($post['image']): ?>
                            <div class="mb-6 rounded-2xl overflow-hidden border border-slate-700 shadow-xl">
                                <img src="<?= htmlspecialchars($post['image']) ?>" 
                                    alt="Shared content image" 
                                    class="w-full h-auto max-h-80 object-cover transform transition-transform duration-500 group-hover:scale-[1.01] cursor-zoom-in">
                            </div>
                        <?php endif; ?>

                        <hr class="border-slate-700/50 mb-6">
                        
                        <div class="flex items-end justify-between">
                            
                            <div class="flex items-center space-x-4">
                                <div class="relative">
                                    <?php if ($post['user_profile_picture']): ?>
                                        <div class="w-10 h-10 rounded-full border-2 border-transparent ring-2 ring-offset-2 ring-offset-slate-800 ring-emerald-400/50 overflow-hidden shadow-lg">
                                            <img src="<?= htmlspecialchars($post['user_profile_picture']) ?>" 
                                                alt="User Profile" 
                                                class="w-full h-full rounded-full object-cover">
                                        </div>
                                    <?php else: ?>
                                        <div class="w-10 h-10 bg-gradient-to-br from-emerald-500 to-cyan-600 rounded-full flex items-center justify-center text-white font-bold text-sm shadow-lg">
                                            <?= strtoupper(substr($post['user_name'], 0, 1)) ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div>
                                    <h3 class="font-bold <?= $text_color ?> text-md"><?= htmlspecialchars($post['user_name']) ?></h3>
                                    <p class="<?= $secondary_text_color ?> text-xs flex items-center mt-1 font-light">
                                        <svg class="w-3 h-3 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        Posted <?= date('M j, Y', strtotime($post['created_at'])) ?>
                                    </p>
                                </div>
                            </div>
                            
                            <div class="flex items-center space-x-4">
                                
                                <button class="flex items-center space-x-1 <?= $secondary_text_color ?> hover:<?= $like_color ?> transition duration-300">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M2 10.5a1.5 1.5 0 113 0v6a1.5 1.5 0 01-3 0v-6zM6 10.333v5.43a2 2 0 001.106 1.79l.05.025A4 4 0 008.943 18h5.416a2 2 0 001.962-1.608l1.2-6A2 2 0 0015.56 8H12V4a2 2 0 00-2-2 1 1 0 00-1 1v.667a4 4 0 01-.8 2.4L6.8 7.933a4 4 0 00-.8 2.4z"/>
                                    </svg>
                                    <span class="text-sm font-medium">Like (24)</span>
                                </button>

                                <button class="flex items-center space-x-1 <?= $secondary_text_color ?> hover:<?= $comment_color ?> transition duration-300">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                                    </svg>
                                    <span class="text-sm font-medium">Reply (8)</span>
                                </button>
                                
                                <?php if ($post['user_id'] == ($_SESSION['user']['id'] ?? null)): ?>
                                <form method="POST" action="/posts/delete" class="ml-2">
                                    <input type="hidden" name="post_id" value="<?= $post['id'] ?>">
                                    <button type="submit" 
                                            onclick="return confirm('Heads up! Are you sure you want to permanently delete this post?')"
                                            class="text-slate-600 hover:text-red-500 transition-colors duration-300 p-2 rounded-xl hover:bg-slate-700">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layout.php';