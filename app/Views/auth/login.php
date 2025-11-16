<?php
$title = 'Login | SocialSite';
ob_start();

// Define the consistent Emerald/Cyan Gradient for reusability
$emerald_cyan_gradient = 'from-emerald-500 via-cyan-500 to-emerald-400';
$dark_card_bg = 'bg-slate-900/70 backdrop-blur-lg border border-emerald-700/50';
?>
<div
    class="min-h-screen flex items-center justify-center bg-slate-900 py-12 px-4 sm:px-6 lg:px-8">
    
    <div class="max-w-md w-full"> 
        
        <div class="text-center mb-8">
            <h1 class="text-5xl font-bold text-white">Sign In to <span
                    class="bg-gradient-to-r <?= $emerald_cyan_gradient ?> bg-clip-text text-transparent">SocialSite</span>
            </h1>
            <p class="text-slate-400 text-md mt-2">Securely access your account</p>
        </div>

        <div class="group relative">
             <div class="absolute inset-0 bg-gradient-to-br from-emerald-500/10 to-cyan-400/10 rounded-2xl blur opacity-0 group-hover:opacity-100 transition duration-500 -m-1"></div>
            
            <div class="relative <?= $dark_card_bg ?> rounded-2xl shadow-2xl p-8 transition-all duration-300">
                
                <form method="POST" action="/login" class="space-y-6">
                    
                    <div class="space-y-2">
                        <label for="email" class="block text-sm font-semibold text-slate-300">Email Address</label>
                        <div class="relative">
                            <input id="email" name="email" type="email" required
                                class="w-full pl-12 pr-4 py-3 text-base border border-slate-700 rounded-xl focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 bg-slate-800 text-white transition-all duration-200 placeholder-slate-500"
                                placeholder="Enter your email">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4">
                                <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 12a4 4 0 10-8 0 4 4 0 008 0zm0 0v1.5a2.5 2.5 0 005 0V12a9 9 0 10-9 9m4.5-1.206a8.959 8.959 0 01-4.5 1.207">
                                    </path>
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="password" class="block text-sm font-semibold text-slate-300">Password</label>
                        <div class="relative">
                            <input id="password" name="password" type="password" required
                                class="w-full pl-12 pr-4 py-3 text-base border border-slate-700 rounded-xl focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 bg-slate-800 text-white transition-all duration-200 placeholder-slate-500"
                                placeholder="Enter your password">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4">
                                <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                    </path>
                                </svg>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-emerald-600 to-cyan-500 hover:from-emerald-700 hover:to-cyan-600 text-white py-3 px-4 rounded-xl font-semibold transition-all duration-300 transform hover:-translate-y-0.5 shadow-lg shadow-emerald-500/30 hover:shadow-xl active:scale-98 focus:ring-2 focus:ring-emerald-500/20">
                        Sign In
                        <svg class="w-4 h-4 inline-block ml-2 -mr-1" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 7l5 5m0 0l-5 5m5-5H6"></path>
                        </svg>
                    </button>
                </form>

                <div class="mt-6 pt-6 border-t border-slate-700 text-center">
                    <p class="text-slate-400 text-sm">
                        Don't have an account?
                        <a href="/register"
                            class="text-emerald-400 hover:text-emerald-200 font-semibold transition-colors duration-200">Sign
                            up</a>
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/../layout.php';