<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forkaqy | Premium Leather Care</title>
    
    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/favicon.ico') }}" type="image/x-icon">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Poppins:wght@400;600&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #B31A1A;
            --secondary-color: #1A1A1A;
            --accent-color: #D4AF37;
            --text-light: #FFFFFF;
            --text-dark: #333333;
            --transition-speed: 0.5s;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body, html {
            height: 100%;
            overflow: hidden;
            font-family: 'Poppins', sans-serif;
            background-color: var(--secondary-color);
        }
        
        .splash-container {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            background: linear-gradient(135deg, var(--secondary-color) 0%, #2A2A2A 100%);
            z-index: 9999;
            overflow: hidden;
        }
        
        .splash-content {
            text-align: center;
            position: relative;
            z-index: 2;
        }
        
        .logo-container {
            position: relative;
            margin-bottom: 2rem;
            transform: scale(0.8);
            opacity: 0;
            animation: logoIntro 1.5s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        
        @keyframes logoIntro {
            0% {
                transform: scale(0.8) translateY(20px);
                opacity: 0;
            }
            100% {
                transform: scale(1) translateY(0);
                opacity: 1;
            }
        }
        
        .logo-img {
            width: 180px;
            height: auto;
            filter: drop-shadow(0 4px 12px rgba(0, 0, 0, 0.3));
        }
        
        .welcome-text {
            font-family: 'Playfair Display', serif;
            font-size: 2.5rem;
            color: var(--text-light);
            margin-bottom: 1.5rem;
            opacity: 0;
            transform: translateY(20px);
            animation: textFadeIn 1s 0.8s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        
        @keyframes textFadeIn {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .tagline {
            font-size: 1.1rem;
            color: rgba(255, 255, 255, 0.8);
            max-width: 500px;
            margin: 0 auto 2.5rem;
            opacity: 0;
            animation: textFadeIn 1s 1s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        
        .loading-bar {
            width: 200px;
            height: 3px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 3px;
            overflow: hidden;
            margin: 0 auto;
            opacity: 0;
            animation: textFadeIn 0.5s 1.2s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        
        .loading-progress {
            height: 100%;
            width: 0;
            background: linear-gradient(90deg, var(--primary-color) 0%, var(--accent-color) 100%);
            border-radius: 3px;
            transition: width 2.5s ease-out;
        }
        
        .background-pattern {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0.03;
            background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.4'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
            z-index: 1;
        }
        
        .copyright {
            position: absolute;
            bottom: 20px;
            left: 0;
            width: 100%;
            text-align: center;
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.5);
            opacity: 0;
            animation: textFadeIn 0.5s 1.5s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }
        
        /* Responsive adjustments */
        @media (max-width: 768px) {
            .welcome-text {
                font-size: 2rem;
            }
            
            .tagline {
                font-size: 1rem;
                padding: 0 20px;
            }
            
            .logo-img {
                width: 150px;
            }
        }
    </style>
</head>
<body>
    <div class="splash-container">
        <!-- Subtle background pattern -->
        <div class="background-pattern"></div>
        
        <div class="splash-content">
            <div class="logo-container">
                <img src="{{ asset('images/logo.png') }}" alt="Forkaqy Logo" class="logo-img">
            </div>
            
            <h1 class="welcome-text">Premium Leather Care</h1>
            <p class="tagline">Crafting timeless elegance for your finest leather goods</p>
            
            <div class="loading-bar">
                <div class="loading-progress" id="loadingBar"></div>
            </div>
        </div>
        
        <div class="copyright">
            &copy; {{ date('Y') }} Forkaqy. All rights reserved.
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Animate loading bar
            const loadingBar = document.getElementById('loadingBar');
            loadingBar.style.width = '100%';
            
            // Redirect after animation completes
            setTimeout(function() {
                window.location.href = "{{ route('landing') }}";
            }, 3000);
            
            // Add a fallback in case the animation doesn't complete
            setTimeout(function() {
                if (!window.location.href.includes('landing')) {
                    window.location.href = "{{ route('landing') }}";
                }
            }, 4000);
            
            // Add keyboard/mouse event to skip splash if needed
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    window.location.href = "{{ route('landing') }}";
                }
            });
            
            document.addEventListener('click', function() {
                window.location.href = "{{ route('landing') }}";
            });
        });
    </script>
</body>
</html>