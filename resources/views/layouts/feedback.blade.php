<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>@yield('title', __('feedback.title') ) | DDUDCB</title>
    <link rel="shortcut icon" href="{{ asset('assets/favicon/favicon.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/flag-icons/6.6.4/css/flag-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    @vite(['resources/css/feedback.css'])

    <style>
        :root {
    --primary-color: #2563eb;
    --primary-dark: #1d4ed8;
    --secondary-color: #64748b;
    --accent-color: #f1f5f9;
    --text-primary: #1e293b;
    --text-secondary: #475569;
    --border-color: #e2e8f0;
    --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
    --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
    --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
    --radius: 12px;
}

body {
    font-family: 'Inter', sans-serif;
    background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
    min-height: 100vh;
    display: flex;
    flex-direction: column;
    color: var(--text-primary);
    line-height: 1.6;
}

/* Header Styles */
.navbar {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(20px);
    border-bottom: 1px solid var(--border-color);
    padding: 1rem 0;
    box-shadow: var(--shadow-sm);
}

.navbar-brand {
    font-weight: 700;
    font-size: 1.5rem;
    color: var(--primary-color);
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

/* Language Switcher */
.language-switcher .dropdown-toggle {
    background: transparent;
    border: 1.5px solid var(--border-color);
    color: var(--text-primary);
    border-radius: 8px;
    padding: 0.5rem 1rem;
    font-weight: 500;
    transition: all 0.2s ease;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.language-switcher .dropdown-toggle:hover {
    border-color: var(--primary-color);
    background-color: var(--accent-color);
}

.language-dropdown {
    border: 1px solid var(--border-color);
    border-radius: var(--radius);
    box-shadow: var(--shadow-lg);
    padding: 0.5rem;
}

.language-option {
    padding: 0.75rem 1rem;
    border-radius: 6px;
    color: var(--text-primary);
    text-decoration: none;
    display: block;
    transition: all 0.2s ease;
    margin-bottom: 0.25rem;
}

.language-option:hover {
    background-color: var(--accent-color);
    color: var(--primary-color);
    text-decoration: none;
}

.language-option:last-child {
    margin-bottom: 0;
}

/* Main Content */
main {
    flex: 1;
    padding: 2rem 0;
}

/* Card Styles */
.card {
    border: none;
    border-radius: var(--radius);
    background: #ffffff;
    box-shadow: var(--shadow-md);
    overflow: hidden;
}

.card-header {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    color: white;
    font-weight: 600;
    font-size: 1.1rem;
    text-align: center;
    padding: 1.5rem;
    border: none;
}

.card-body {
    padding: 2rem;
}

/* Employee Info Section */
.employee-profile {
    text-align: center;
    padding: 2rem;
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    border-radius: var(--radius);
    margin-bottom: 2rem;
}

.employee-photo {
    width: 120px;
    height: 120px;
    border-radius: 50%;
    object-fit: cover;
    border: 4px solid white;
    box-shadow: var(--shadow-md);
    margin-bottom: 1.5rem;
}

.employee-info {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1rem;
    text-align: left;
}

.info-item {
    padding: 0.75rem;
    background: white;
    border-radius: 8px;
    border: 1px solid var(--border-color);
}

.info-label {
    font-size: 0.875rem;
    color: var(--text-secondary);
    font-weight: 500;
    margin-bottom: 0.25rem;
}

.info-value {
    font-weight: 600;
    color: var(--text-primary);
}

/* Form Styles */
.form-label {
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 0.75rem;
}

.form-control, .form-control-lg {
    border: 1.5px solid var(--border-color);
    border-radius: 8px;
    padding: 0.75rem 1rem;
    font-size: 0.95rem;
    transition: all 0.2s ease;
}

.form-control:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

/* Enhanced Star Rating */
.stars-container {
    display: flex;
    justify-content: center;
    align-items: center;
    margin: 2rem 0;
}

.stars {
    display: flex;
    justify-content: center;
    gap: 1rem;
    margin: 0;
}

.star {
    font-size: 4rem;
    color: #e2e8f0;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
}

.star:hover {
    color: #fbbf24;
    transform: scale(1.2);
}

.star.selected {
    color: #f59e0b;
    transform: scale(1.1);
}

/* Buttons */
.btn-custom {
    background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
    color: white;
    border: none;
    border-radius: 8px;
    padding: 0.875rem 2rem;
    font-weight: 600;
    font-size: 1rem;
    transition: all 0.2s ease;
}

.btn-custom:hover {
    transform: translateY(-1px);
    box-shadow: var(--shadow-md);
    color: white;
}

/* Alerts */
.alert {
    border: none;
    border-radius: 8px;
    padding: 1rem 1.5rem;
    margin-bottom: 1.5rem;
}

/* Footer */
footer {
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(10px);
    border-top: 1px solid var(--border-color);
    color: var(--text-secondary);
    text-align: center;
    padding: 1.5rem;
    margin-top: auto;
}

/* Responsive Design - Fixed dropdown positioning */
@media (max-width: 768px) {
    .navbar {
        position: relative;
        z-index: 1030;
    }
    
    .language-switcher {
        position: relative;
    }
    
    .language-switcher .dropdown-menu {
        position: absolute !important;
        top: 100% !important;
        left: auto !important;
        right: 0 !important;
        transform: none !important;
        width: 200px;
        margin-top: 0.5rem;
        z-index: 1060;
    }
    
    /* Ensure dropdown stays within viewport */
    .language-switcher .dropdown-menu {
        max-height: 300px;
        overflow-y: auto;
    }
    
    .card-body {
        padding: 1.5rem;
    }
    
    .stars {
        gap: 0.5rem;
    }
    
    .star {
        font-size: 3rem;
    }
    
    .employee-info {
        grid-template-columns: 1fr;
    }
    
    .employee-photo {
        width: 100px;
        height: 100px;
    }
}

/* Enhanced RTL Support */
[dir="rtl"] .employee-info {
    text-align: right;
}

[dir="rtl"] .info-item {
    text-align: right;
}

[dir="rtl"] .stars {
    flex-direction: row-reverse;
}

/* For very small screens, adjust dropdown positioning */
@media (max-width: 576px) {
    .language-switcher .dropdown-menu {
        right: 0 !important;
        left: auto !important;
        width: 180px;
    }
    
    .navbar-brand {
        font-size: 1.25rem;
    }
    
    .language-switcher .dropdown-toggle {
        padding: 0.4rem 0.8rem;
        font-size: 0.9rem;
    }
}
    </style>
</head>
<body>

<!-- Navigation Header -->
<nav class="navbar navbar-expand-lg">
    <div class="container d-flex justify-content-between align-items-center">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('scanner.index') }}">
    <img src="{{ asset('assets/images/logo.png') }}" alt="Logo" style="height: 35px; width: auto; margin-right: 8px;">
    {{ __('feedback.header') }}
</a>


        <!-- Language Switcher (always visible on small screens) -->
        <div class="language-switcher">
            <div class="dropdown">
                <button class="dropdown-toggle d-flex align-items-center" id="languageDropdown" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    {{ __('feedback.languages.' . app()->getLocale()) }}
                </button>
                <ul class="dropdown-menu dropdown-menu-end language-dropdown" aria-labelledby="languageDropdown">
                    <li><a class="language-option" href="{{ route('language.switch', 'en') }}">{{ __('feedback.languages.en') }}</a></li>
                    <li><a class="language-option" href="{{ route('language.switch', 'am') }}">{{ __('feedback.languages.am') }}</a></li>
                    <li><a class="language-option" href="{{ route('language.switch', 'om') }}">{{ __('feedback.languages.om') }}</a></li>
                    <li><a class="language-option" href="{{ route('language.switch', 'so') }}">{{ __('feedback.languages.so') }}</a></li>
                </ul>
            </div>
        </div>
    </div>
</nav>

<!-- Main Content -->
<main class="container">
    @yield('content')
</main>

<!-- Footer -->
<footer>
    <div class="container text-center py-3">
    &copy; {{ date('Y') }} {{ __('feedback.footer') }} |
    Developed by 
    <a href="https://linkedin.com/in/yeabsira-asaminew" target="_blank" rel="noopener noreferrer"
       style="text-decoration: none; color: #0077b5; font-weight: bold;">
        Yeabsira A.
    </a>
</div>

</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')
</body>
</html>