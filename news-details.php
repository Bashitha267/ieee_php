<?php
/**
 * IEEE Jaffna Student Branch - News Details Page
 */

require_once 'includes/hygraph.php';

$page_title = 'News Details';
$newsItem = null;
$newsId = $_GET['id'] ?? null;

// If ID is provided, find the specific news item
if ($newsId) {
    $news = get_news();
    foreach ($news as $n) {
        if ($n['id'] === $newsId) {
            $newsItem = $n;
            $page_title = $n['newheader'];
            break;
        }
    }
}

include 'includes/header.php';
?>

<main class="pt-24 pb-20">
    <div class="max-w-7xl mx-auto px-4 md:px-8">
        <?php if (!$newsItem): ?>
        <!-- News Not Found -->
        <div class="flex flex-col items-center justify-center min-h-[50vh] text-center">
            <h2 class="text-2xl font-bold mb-4">News not found</h2>
            <a href="news.php" class="text-primary hover:underline">Back to News</a>
        </div>
        <?php else: ?>
        
        <!-- Breadcrumb Navigation -->
        <div class="mb-8 flex items-center gap-2 text-sm text-muted-foreground animate-fade-in">
            <a href="news.php" class="hover:text-primary transition-colors">News</a>
            <span>/</span>
            <span class="text-foreground font-medium"><?php echo htmlspecialchars($newsItem['newheader']); ?></span>
        </div>
        
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-16">
            <!-- Left Side - Cover Image -->
            <div class="space-y-8 reveal">
                <div class="rounded-2xl overflow-hidden shadow-2xl bg-muted aspect-[4/3] lg:aspect-auto h-full max-h-[600px]">
                    <?php if (!empty($newsItem['coverImage']['url'])): ?>
                    <img src="<?php echo htmlspecialchars($newsItem['coverImage']['url']); ?>"
                         alt="<?php echo htmlspecialchars($newsItem['newheader']); ?>"
                         class="w-full h-full object-cover">
                    <?php else: ?>
                    <div class="w-full h-full bg-gradient-to-br from-primary/20 to-secondary/20 flex items-center justify-center">
                        <span class="text-6xl font-bold text-primary/30">NEWS</span>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Right Side - Details -->
            <div class="space-y-8 lg:py-8 reveal" style="animation-delay: 200ms;">
                <div class="space-y-4">
                    <h1 class="text-3xl md:text-5xl font-bold text-slate-900 font-display leading-tight">
                        <?php echo htmlspecialchars($newsItem['newheader']); ?>
                    </h1>
                </div>
                
                <div class="flex flex-col gap-4 py-6 border-y border-border">
                    <div class="flex items-center gap-4 text-slate-600">
                        <div class="p-3 rounded-lg bg-primary/10 text-primary">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-muted-foreground font-medium">Published Date</p>
                            <p class="font-semibold text-lg">
                                <?php 
                                if (!empty($newsItem['newsDate'])) {
                                    echo date('l, F j, Y', strtotime($newsItem['newsDate']));
                                } else {
                                    echo 'Date not available';
                                }
                                ?>
                            </p>
                        </div>
                    </div>
                </div>
                
                <!-- Description -->
                <div class="space-y-4">
                    <h3 class="text-2xl font-bold font-display">About This News</h3>
                    <div class="prose max-w-none text-muted-foreground leading-relaxed">
                        <?php if (!empty($newsItem['newsDescription'])): ?>
                        <p class="whitespace-pre-wrap"><?php echo nl2br(htmlspecialchars($newsItem['newsDescription'])); ?></p>
                        <?php else: ?>
                        <p>No description available for this news.</p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if (!empty($newsItem['newsUrl'])): ?>
                <div class="mt-6">
                    <a href="<?php echo htmlspecialchars($newsItem['newsUrl']); ?>" 
                       target="_blank" 
                       rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-primary text-primary-foreground font-semibold hover:bg-primary/90 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                        </svg>
                        Read More
                    </a>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
