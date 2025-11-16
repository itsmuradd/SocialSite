<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'AuthBoard' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        // New Dark Theme Palette: Slate with Emerald Accent
                        primary: {
                            50: '#f8fafc',   // slate-50 (for contrast)
                            100: '#f1f5f9',  // slate-100 (for contrast)
                            500: '#10b981',  // emerald-500 (bright accent)
                            600: '#059669',  // emerald-600 (bright accent)
                            700: '#065f46',  // emerald-700
                            800: '#1e293b',  // slate-800 (dark navy)
                            900: '#0f172a',  // slate-900 (deepest dark)
                        },
                        // Secondary Accent for security/success/live status
                        secondary: {
                            50: '#f0fdf4',   // emerald-50
                            100: '#dcfce7',  // emerald-100
                            500: '#10b981',  // emerald-500
                            600: '#059669',  // emerald-600
                            700: '#047857',  // emerald-700
                        }
                    },
                    backgroundImage: {
                        // Main BG: Deep slate gradient
                        'gradient-primary': 'linear-gradient(135deg, #0f172a 0%, #1e293b 100%)', // slate-900 to slate-800
                        // Accent BG: Emerald to Teal
                        'gradient-secondary': 'linear-gradient(135deg, #059669 0%, #06b6d4 100%)', // emerald-600 to cyan-500
                        // Dark glass BG: Darkest slate to slightly lighter slate
                        'gradient-light': 'linear-gradient(135deg, #334155 0%, #1e293b 100%)', // slate-700 to slate-800
                    }
                }
            }
        }
    </script>
    <style>
        /* Reverting the glass effect to standard dark mode styling for simplicity */
        .glass-nav {
            /* Now just a solid dark color */
            background-color: #0f172a; /* slate-900 */
            border-bottom: 1px solid #1e293b; /* slate-800 */
            backdrop-filter: none;
            -webkit-backdrop-filter: none;
        }

        /* Standardized transparent button for dark theme */
        .dark-button {
            background-color: rgba(255, 255, 255, 0.1);
            color: #f1f5f9; /* slate-100 */
            transition: background-color 0.2s;
        }
        
        .dark-button:hover {
            background-color: rgba(255, 255, 255, 0.15);
        }

        body {
            font-family: 'Inter', sans-serif;
            /* Simple, deep dark background */
            background-color: #0f172a; /* slate-900 */
            background-image: none;
        }

        /* Simplified content block styling for minimal dark mode */
        .dark-content-block {
            background-color: #1e293b; /* slate-800 */
            border-radius: 0.75rem; /* rounded-xl */
            border: 1px solid #334155; /* slate-700 */
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -2px rgba(0, 0, 0, 0.06);
        }
    </style>
    <link rel="stylesheet" href="/assets/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen">
    <?php if (!empty($_SESSION['user'])): ?>
        <nav class="glass-nav shadow-lg sticky top-0 z-50">
            <div class="max-w-7xl mx-auto px-6">
                <div class="flex justify-between items-center h-20">
                    <div class="flex items-center space-x-12">
                        <div class="flex items-center space-x-3 group">
                            <span class="text-2xl font-bold text-white shadow-sm">SocialSite</span>
                        </div>

                        <div class="hidden lg:flex space-x-8">
                            <a href="/dashboard"
                                class="relative text-slate-400 hover:text-white transition-all duration-300 font-semibold py-2 group/nav">
                                <span class="relative z-10">Dashboard</span>
                                <div
                                    class="absolute bottom-0 left-0 w-0 h-1 bg-emerald-500 group-hover/nav:w-full transition-all duration-300 rounded-full">
                                </div>
                            </a>
                            <a href="/posts"
                                class="relative text-slate-400 hover:text-white transition-all duration-300 font-semibold py-2 group/nav">
                                <span class="relative z-10">Timeline</span>
                                <div
                                    class="absolute bottom-0 left-0 w-0 h-1 bg-emerald-500 group-hover/nav:w-full transition-all duration-300 rounded-full">
                                </div>
                            </a>
                            <a href="/posts/create"
                                class="relative text-slate-400 hover:text-white transition-all duration-300 font-semibold py-2 group/nav">
                                <span class="relative z-10">Post</span>
                                <div
                                    class="absolute bottom-0 left-0 w-0 h-1 bg-emerald-500 group-hover/nav:w-full transition-all duration-300 rounded-full">
                                </div>
                            </a>
                        </div>
                    </div>

                    <div class="flex items-center space-x-6">
                        <div class="flex items-center space-x-4 group">
                            <div class="hidden md:block text-right">
                                <p class="text-xl font-bold text-white shadow-sm">
                                    <a href="/profile">
                                        <?= htmlspecialchars($_SESSION['user']['name'] ?? 'User') ?></p>
                                </a>
                            </div>
                        </div>

                        <div class="flex items-center space-x-3">
                            <a href="/logout"
                                class="bg-gradient-to-r from-emerald-600 to-cyan-500 hover:from-emerald-700 hover:to-cyan-600 text-white px-5 py-2.5 rounded-xl transition-all duration-300 transform hover:-translate-y-0.5 shadow-lg shadow-emerald-500/30 hover:shadow-xl active:scale-98 font-semibold text-sm">
                                Logout
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
    <?php endif; ?>

    <div class="mx-auto px-6 py-8">
        <main class="min-h-[calc(100vh-200px)]">
            <?= $content ?? '' ?>
        </main>

        <footer class="dark-content-block mt-16 pt-12 pb-8 rounded-2xl">
            <div class="max-w-7xl mx-auto px-6">

                <div
                    class="flex flex-col md:flex-row md:justify-between md:items-start border-b border-slate-700/50 pb-10 mb-8">

                    <div class="mb-8 md:mb-0">
                        <div class="flex items-center justify-center md:justify-start mb-4">
                            <div
                                class="w-12 h-12 bg-gradient-primary rounded-lg flex items-center justify-center mr-3 shadow-xl border border-slate-700/50">
                                <span class="text-white font-black text-xl">SC</span>
                            </div>
                            <span class="text-xl font-bold tracking-wider text-white">SocailSite</span>
                        </div>
                        <p class="text-slate-400 max-w-sm text-center md:text-left font-light">
                            A modern authentication and social platform. Secure, Reliable, Professional.
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-8 sm:gap-12 text-center md:text-left">

                        <div>
                            <h4 class="text-lg font-semibold text-white mb-4">Platform</h4>
                            <ul class="space-y-3 text-sm text-slate-400">
                                <li class="hover:text-emerald-400 transition-colors"><a href="#">Dashboard</a></li>
                                <li class="hover:text-emerald-400 transition-colors"><a href="#">Community</a></li>
                                <li class="hover:text-emerald-400 transition-colors"><a href="#">Features</a></li>
                            </ul>
                        </div>

                        <div>
                            <h4 class="text-lg font-semibold text-white mb-4">Support</h4>
                            <ul class="space-y-3 text-sm text-slate-400">
                                <li class="hover:text-cyan-400 transition-colors"><a href="#">Contact Us</a></li>
                                <li class="hover:text-cyan-400 transition-colors"><a href="#">Privacy Policy</a></li>
                                <li class="hover:text-cyan-400 transition-colors"><a href="#">Terms of Service</a></li>
                            </ul>
                        </div>
                    </div>

                </div>

                <div class="text-center pt-4">
                    <p class="text-slate-500 text-sm">
                        &copy; <?= date('Y') ?> SocialSite. All rights reserved.
                    </p>
                </div>

            </div>
        </footer>
    </div>
</body>

</html>