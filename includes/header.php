<?php
/**
 * Header Component
 * Navigation and site header with mobile responsive menu
 * SEO Optimized for IEEE Student Branch University of Jaffna
 */

// Get current page for active state
$current_page = basename($_SERVER['PHP_SELF'], '.php');

// SEO Configuration
$site_name = "IEEE Student Branch - University of Jaffna";
$site_description = isset($page_description) ? $page_description : "IEEE Student Branch at the University of Jaffna, Sri Lanka. Join the world's largest technical professional organization. Empowering future engineers, technologists, and innovators through workshops, events, and networking opportunities.";
$site_keywords = isset($page_keywords) ? $page_keywords : "IEEE, IEEE Student Branch, University of Jaffna, Jaffna University, Sri Lanka IEEE, Engineering Society, Technology Society, Computer Science Sri Lanka, Electrical Engineering, Electronics Engineering, ICT Sri Lanka, Student Organization, Technical Events, Engineering Workshops, Innovation Sri Lanka, STEM Education, IEEE Sri Lanka Section, Professional Development, Student Engineers, Tech Community Jaffna, Northern Province Technology";
$page_full_title = isset($page_title) ? $page_title . ' | ' . $site_name : $site_name . ' | Advancing Technology for Humanity';
$canonical_url = isset($canonical_url) ? $canonical_url : '';
$og_image = isset($og_image) ? $og_image : 'assets/images/logo.png';
?>
<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Primary SEO Meta Tags -->
    <title><?php echo htmlspecialchars($page_full_title); ?></title>
    <meta name="title" content="<?php echo htmlspecialchars($page_full_title); ?>">
    <meta name="description" content="<?php echo htmlspecialchars($site_description); ?>">
    <meta name="keywords" content="<?php echo htmlspecialchars($site_keywords); ?>">
    <meta name="author" content="IEEE Student Branch - University of Jaffna">
    <meta name="robots" content="index, follow">
    <meta name="language" content="English">
    <meta name="revisit-after" content="7 days">
    <meta name="geo.region" content="LK-41">
    <meta name="geo.placename" content="Jaffna">
    <meta name="geo.position" content="9.6615;80.0255">
    <meta name="ICBM" content="9.6615, 80.0255">
    
    <!-- Canonical URL -->
    <?php if ($canonical_url): ?>
    <link rel="canonical" href="<?php echo htmlspecialchars($canonical_url); ?>">
    <?php endif; ?>
    
    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?php echo htmlspecialchars($site_name); ?>">
    <meta property="og:title" content="<?php echo htmlspecialchars($page_full_title); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($site_description); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($og_image); ?>">
    <meta property="og:locale" content="en_US">
    
    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($page_full_title); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($site_description); ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($og_image); ?>">
    
    <!-- Additional SEO Meta Tags -->
    <meta name="theme-color" content="#1949A5">
    <meta name="msapplication-TileColor" content="#1949A5">
    <meta name="apple-mobile-web-app-title" content="IEEE UoJ">
    <meta name="application-name" content="IEEE Student Branch">
    
    <!-- Structured Data (JSON-LD) for Organization -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "EducationalOrganization",
        "name": "IEEE Student Branch - University of Jaffna",
        "alternateName": ["IEEE UoJ", "IEEE Jaffna", "IEEE SB UoJ"],
        "description": "IEEE Student Branch at the University of Jaffna, Sri Lanka - part of the world's largest technical professional organization dedicated to advancing technology for humanity.",
        "url": "https://ieee.univ.jfn.ac.lk",
        "logo": "https://ieee.univ.jfn.ac.lk/assets/images/logo.png",
        "image": "https://ieee.univ.jfn.ac.lk/assets/images/logo.png",
        "email": "ieeesb@univ.jfn.ac.lk",
        "telephone": "+94-21-221-8194",
        "address": {
            "@type": "PostalAddress",
            "streetAddress": "Department of Computer Science, University of Jaffna",
            "addressLocality": "Jaffna",
            "addressRegion": "Northern Province",
            "postalCode": "40000",
            "addressCountry": "LK"
        },
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": "9.6615",
            "longitude": "80.0255"
        },
        "parentOrganization": {
            "@type": "Organization",
            "name": "IEEE",
            "url": "https://www.ieee.org"
        },
        "memberOf": [
            {
                "@type": "Organization",
                "name": "University of Jaffna",
                "url": "https://www.jfn.ac.lk"
            },
            {
                "@type": "Organization", 
                "name": "IEEE Sri Lanka Section",
                "url": "https://ieee.lk"
            }
        ],
        "sameAs": [
            "https://web.facebook.com/IEEESBUoJ",
            "https://www.linkedin.com/company/ieeesbuoj/",
            "https://www.instagram.com/ieeesbuoj/",
            "https://www.tiktok.com/ieesbuoj"
        ],
        "areaServed": {
            "@type": "Country",
            "name": "Sri Lanka"
        },
        "knowsAbout": [
            "Computer Science",
            "Electrical Engineering",
            "Electronics Engineering",
            "Information Technology",
            "Robotics",
            "Artificial Intelligence",
            "Power Engineering",
            "Communications Engineering"
        ]
    }
    </script>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Tailwind Configuration -->
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        border: 'hsl(214.3, 31.8%, 85%)',
                        input: 'hsl(214.3, 31.8%, 91.4%)',
                        ring: 'hsl(217, 91%, 30%)',
                        background: 'hsl(210, 20%, 98%)',
                        foreground: 'hsl(220, 60%, 12%)',
                        primary: {
                            DEFAULT: 'hsl(217, 91%, 30%)',
                            foreground: 'hsl(0, 0%, 100%)'
                        },
                        secondary: {
                            DEFAULT: 'hsl(200, 100%, 45%)',
                            foreground: 'hsl(0, 0%, 100%)'
                        },
                        muted: {
                            DEFAULT: 'hsl(210, 20%, 94%)',
                            foreground: 'hsl(220, 20%, 45%)'
                        },
                        accent: {
                            DEFAULT: 'hsl(195, 100%, 50%)',
                            foreground: 'hsl(220, 60%, 12%)'
                        },
                        card: {
                            DEFAULT: 'hsl(0, 0%, 100%)',
                            foreground: 'hsl(220, 60%, 12%)'
                        },
                        ieee: {
                            blue: 'hsl(217, 91%, 30%)',
                            'light-blue': 'hsl(200, 100%, 45%)',
                            cyan: 'hsl(195, 100%, 50%)',
                            navy: 'hsl(220, 60%, 12%)'
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                        display: ['Plus Jakarta Sans', 'Inter', 'system-ui', 'sans-serif']
                    },
                    animation: {
                        'fade-in': 'fadeIn 0.5s ease-out',
                        'fade-in-up': 'fadeInUp 0.6s ease-out',
                        'slide-in': 'slideIn 0.3s ease-out',
                        'scale-in': 'scaleIn 0.5s ease-out'
                    },
                    keyframes: {
                        fadeIn: {
                            '0%': { opacity: '0' },
                            '100%': { opacity: '1' }
                        },
                        fadeInUp: {
                            '0%': { opacity: '0', transform: 'translateY(30px)' },
                            '100%': { opacity: '1', transform: 'translateY(0)' }
                        },
                        slideIn: {
                            '0%': { opacity: '0', height: '0' },
                            '100%': { opacity: '1', height: 'auto' }
                        },
                        scaleIn: {
                            '0%': { opacity: '0', transform: 'scale(0.9)' },
                            '100%': { opacity: '1', transform: 'scale(1)' }
                        }
                    }
                }
            }
        }
    </script>
    
    <!-- Custom Styles -->
    <link rel="stylesheet" href="assets/css/styles.css">
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="assets/images/logo.png">
    <link rel="apple-touch-icon" href="assets/images/logo.png">
</head>
<body class="bg-background text-foreground font-sans antialiased">
    <!-- Header Navigation -->
    <header id="main-header" class="fixed top-0 left-0 right-0 z-50 backdrop-blur-md bg-card/80 border-b border-border/50 shadow-lg transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 md:px-8">
            <div class="flex items-center justify-between h-16 md:h-20">
                <!-- Logo -->
                <a href="index.php" class="flex items-center gap-3 group">
                    <img src="assets/images/logo.png" alt="IEEE Jaffna Logo" class="h-10 md:h-12 w-auto transition-transform group-hover:scale-105">
                </a>
                
                <!-- Desktop Navigation -->
                <nav class="hidden md:flex items-center gap-1">
                    <?php
                    $navLinks = [
                        ['name' => 'Home', 'path' => 'index'],
                        ['name' => 'News', 'path' => 'news'],
                        ['name' => 'Events', 'path' => 'events'],
                        ['name' => 'Executive Committee', 'path' => 'executive-committee'],
                        ['name' => 'News Letter', 'path' => 'newsletter'],
                    ];
                    
                    foreach ($navLinks as $link):
                        $isActive = $current_page === $link['path'];
                    ?>
                    <a href="<?php echo $link['path']; ?>.php" 
                       class="px-4 py-2 rounded-lg font-medium transition-all duration-200 <?php echo $isActive ? 'bg-primary text-primary-foreground' : 'text-foreground hover:bg-muted'; ?>">
                        <?php echo $link['name']; ?>
                    </a>
                    <?php endforeach; ?>
                    
                    <a href="https://www.ieee.org" target="_blank" rel="noopener noreferrer" 
                       class="ml-4 px-4 py-2 rounded-lg border border-primary text-primary font-medium hover:bg-primary hover:text-primary-foreground transition-all duration-200">
                        Join IEEE
                    </a>
                </nav>
                
                <!-- Mobile Menu Toggle -->
                <button id="mobile-menu-toggle" class="md:hidden p-2 rounded-lg hover:bg-muted transition-colors" aria-label="Toggle menu">
                    <svg id="menu-icon" class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    <svg id="close-icon" class="w-6 h-6 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>
        
        <!-- Mobile Navigation -->
        <div id="mobile-menu" class="md:hidden hidden bg-card border-t border-border">
            <nav class="flex flex-col p-4 gap-2">
                <?php foreach ($navLinks as $link):
                    $isActive = $current_page === $link['path'];
                ?>
                <a href="<?php echo $link['path']; ?>.php" 
                   class="px-4 py-3 rounded-lg font-medium transition-all <?php echo $isActive ? 'bg-primary text-primary-foreground' : 'text-foreground hover:bg-muted'; ?>">
                    <?php echo $link['name']; ?>
                </a>
                <?php endforeach; ?>
                
                <a href="https://www.ieee.org" target="_blank" rel="noopener noreferrer" 
                   class="mt-2 px-4 py-3 rounded-lg border border-primary text-primary font-medium text-center hover:bg-primary hover:text-primary-foreground transition-all">
                    Join IEEE
                </a>
            </nav>
        </div>
    </header>
