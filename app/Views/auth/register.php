<?php
$title = 'Register | AuthBoard';
ob_start();

// Define the consistent Emerald/Cyan Gradient for reusability (Matches Dark Theme)
$emerald_cyan_gradient = 'from-emerald-500 via-cyan-500 to-emerald-400';
// Updated card background to use Slate/Emerald borders
$dark_card_bg = 'bg-slate-900/70 backdrop-blur-lg border border-emerald-700/50';
?>

<div class="min-h-screen flex items-center justify-center bg-slate-900 py-12 px-4 sm:px-6 lg:px-8">
    
    <div class="max-w-md w-full">
        
        <div class="group relative">
             <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/10 to-cyan-400/10 rounded-3xl blur opacity-0 group-hover:opacity-100 transition duration-500 -m-1"></div>

            <div class="relative <?= $dark_card_bg ?> rounded-3xl shadow-2xl p-8 sm:p-10 transition-all duration-300">
                
                <div class="text-center mb-10">
                    <h1 class="text-4xl font-extrabold bg-gradient-to-r <?= $emerald_cyan_gradient ?> bg-clip-text text-transparent mb-2">
                        Create Your Account
                    </h1>
                    <p class="text-slate-400 text-lg">Join the community in a few simple steps.</p>
                </div>

                <form method="POST" action="/register" class="space-y-6">
                    
                    <div class="space-y-2">
                        <label for="name" class="block text-sm font-semibold text-slate-300">Full Name</label>
                        <div class="relative">
                            <input id="name" name="name" type="text" required
                                class="w-full px-4 py-3 text-base border border-slate-700 rounded-xl focus:ring-2 focus:ring-emerald-400/30 focus:border-emerald-400 bg-slate-800 text-white transition-all duration-200 placeholder-slate-500"
                                placeholder="Enter your full name">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-semibold text-slate-300">Email Address</label>
                        <div class="relative">
                            <input id="email" name="email" type="email" required
                                class="w-full px-4 py-3 text-base border border-slate-700 rounded-xl focus:ring-2 focus:ring-emerald-400/30 focus:border-emerald-400 bg-slate-800 text-white transition-all duration-200 placeholder-slate-500"
                                placeholder="Enter your email">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="password" class="block text-sm font-semibold text-slate-300">Password</label>
                        <div class="relative">
                            <input id="password" name="password" type="password" required
                                class="w-full px-4 py-3 text-base border border-slate-700 rounded-xl focus:ring-2 focus:ring-emerald-400/30 focus:border-emerald-400 bg-slate-800 text-white transition-all duration-200 placeholder-slate-500"
                                placeholder="Create a secure password">
                            <div class="absolute inset-y-0 right-0 flex items-center pr-3">
                                <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <button type="submit"
                        class="w-full bg-gradient-to-r from-emerald-500 via-cyan-500 to-emerald-400 hover:from-emerald-600 hover:to-cyan-600 text-white py-3 px-4 rounded-xl font-semibold transition-all duration-300 transform hover:-translate-y-0.5 shadow-lg shadow-emerald-500/30 hover:shadow-xl active:scale-98 focus:ring-2 focus:ring-emerald-500/20">
                        Create Account
                    </button>
                </form>

                <div class="mt-8 pt-6 border-t border-slate-700 text-center">
                    <p class="text-slate-400 text-sm">
                        Already have an account?
                        <a href="/login" class="text-emerald-400 hover:text-emerald-300 font-semibold transition-colors duration-200">Sign in</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layout.php';