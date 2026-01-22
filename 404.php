<?php
/**
 * IEEE Jaffna Student Branch - 404 Not Found Page
 */

$page_title = '404 - Page Not Found';
include 'includes/header.php';
?>

<main class="min-h-screen flex items-center justify-center bg-muted pt-20">
    <div class="text-center px-4">
        <h1 class="text-8xl md:text-9xl font-bold text-primary/20 mb-4 animate-fade-in">404</h1>
        <h2 class="text-2xl md:text-3xl font-bold text-foreground mb-4 animate-fade-in-up">
            Oops! Page not found
        </h2>
        <p class="text-lg text-muted-foreground mb-8 max-w-md mx-auto animate-fade-in-up" style="animation-delay: 200ms;">
            The page you're looking for doesn't exist or has been moved.
        </p>
        <a href="index.php" 
           class="inline-flex items-center gap-2 px-6 py-3 bg-primary text-primary-foreground rounded-lg font-semibold hover:bg-primary/90 transition-all animate-fade-in-up" 
           style="animation-delay: 400ms;">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
            </svg>
            Return to Home
        </a>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
