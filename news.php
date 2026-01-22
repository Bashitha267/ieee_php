<?php
/**
 * IEEE Jaffna Student Branch - News Page
 * SEO Optimized
 */

require_once 'includes/hygraph.php';

// Page-specific SEO
$page_title = 'News';
$page_description = "Latest news and updates from IEEE Student Branch University of Jaffna. Stay informed about achievements, announcements, and technological developments from our engineering community in Sri Lanka.";
$page_keywords = "IEEE News Jaffna, University of Jaffna Updates, Engineering News Sri Lanka, Student Branch Announcements, Technology Updates Jaffna, IEEE Sri Lanka News, Student Achievements, Technical Updates Northern Province";

$news = get_news();

include 'includes/header.php';
?>

<main class="pt-24 pb-20">
    <div class="max-w-7xl mx-auto px-4 md:px-8">
        <!-- Header -->
        <div class="flex flex-col items-center mb-16 text-center">
            <h1 class="text-2xl md:text-4xl font-bold text-slate-900 font-display mt-4 mb-2 animate-fade-in-up">
                Latest News
            </h1>
            <div class="w-16 mx-auto border-b-4 border-blue-600"></div>
        </div>
        
        <?php if (empty($news)): ?>
        <div class="text-center py-16">
            <p class="text-muted-foreground">No news available at the moment.</p>
        </div>
        <?php else: ?>
        <!-- News Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($news as $index => $item): ?>
            <article class="group bg-slate-50 rounded-2xl overflow-hidden border border-slate-200 transition-all duration-300 hover:shadow-2xl hover:border-primary/30 cursor-pointer card-hover reveal"
                     onclick="window.location.href='news-details.php?id=<?php echo urlencode($item['id']); ?>'"
                     style="animation-delay: <?php echo $index * 100; ?>ms;">
                
                <!-- Cover Image -->
                <div class="relative h-52 overflow-hidden img-zoom">
                    <?php if (!empty($item['coverImage']['url'])): ?>
                    <img src="<?php echo htmlspecialchars($item['coverImage']['url']); ?>"
                         alt="<?php echo htmlspecialchars($item['newheader']); ?>"
                         class="w-full h-full object-cover">
                    <?php else: ?>
                    <div class="w-full h-full bg-gradient-to-br from-primary/20 to-secondary/20 flex items-center justify-center">
                        <span class="text-4xl font-bold text-primary/30">NEWS</span>
                    </div>
                    <?php endif; ?>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
                </div>
                
                <!-- Content -->
                <div class="p-6">
                    <!-- Date -->
                    <div class="flex items-center gap-2 text-slate-500 text-sm mb-3">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                        <span>
                            <?php 
                            if (!empty($item['newsDate'])) {
                                echo date('F j, Y', strtotime($item['newsDate']));
                            } else {
                                echo 'Date not available';
                            }
                            ?>
                        </span>
                    </div>
                    
                    <!-- Title -->
                    <h3 class="font-display font-bold text-xl text-slate-900 mb-3 line-clamp-2 group-hover:text-primary transition-colors">
                        <?php echo htmlspecialchars($item['newheader']); ?>
                    </h3>
                    
                    <!-- Description -->
                    <p class="text-slate-600 text-sm line-clamp-3 mb-4">
                        <?php echo htmlspecialchars($item['newsDescription'] ?? 'No description available.'); ?>
                    </p>
                    
                    <!-- View More Button -->
                    <button class="mt-2 text-primary font-semibold text-sm hover:underline">
                        View More →
                    </button>
                </div>
            </article>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</main>

<style>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>

<?php include 'includes/footer.php'; ?>
