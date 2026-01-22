<?php
/**
 * IEEE Jaffna Student Branch - Newsletter Page
 * SEO Optimized
 */

require_once 'includes/hygraph.php';

// Page-specific SEO
$page_title = 'Newsletters';
$page_description = "Read our newsletters from IEEE Student Branch University of Jaffna. Quarterly publications featuring technical articles, event highlights, and student achievements from Sri Lanka's leading engineering community.";
$page_keywords = "IEEE Newsletter Jaffna, Student Branch Publications, Engineering Magazine Sri Lanka, Technical Articles Jaffna, IEEE Publications, Student Writing, Technology Newsletter Sri Lanka";

$newsletters = get_newsletters();

include 'includes/header.php';
?>

<main class="pt-24 pb-20">
    <div class="max-w-7xl mx-auto px-4 md:px-8">
        <!-- Header -->
        <div class="flex flex-col items-center mb-16 text-center">
            <h1 class="text-2xl md:text-4xl font-bold text-slate-900 font-display mt-4 mb-2 animate-fade-in-up">
                Newsletters
            </h1>
            <div class="w-16 mx-auto border-b-4 border-blue-600"></div>
        </div>
        
        <?php if (empty($newsletters)): ?>
        <div class="text-center py-16">
            <p class="text-muted-foreground">No newsletters available at the moment.</p>
        </div>
        <?php else: ?>
        <!-- Newsletters Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($newsletters as $index => $newsletter): ?>
            <div class="group bg-slate-50 rounded-2xl overflow-hidden border border-slate-200 transition-all duration-300 hover:shadow-2xl hover:border-primary/30 cursor-pointer card-hover reveal"
                 <?php if (!empty($newsletter['letterPdf']['url'])): ?>
                 onclick="window.open('<?php echo htmlspecialchars($newsletter['letterPdf']['url']); ?>', '_blank')"
                 <?php endif; ?>
                 style="animation-delay: <?php echo $index * 100; ?>ms;">
                
                <div class="relative h-fit w-auto overflow-hidden img-zoom">
                    <?php if (!empty($newsletter['coverpage']['url'])): ?>
                    <img src="<?php echo htmlspecialchars($newsletter['coverpage']['url']); ?>"
                         alt="<?php echo htmlspecialchars($newsletter['title']); ?>"
                         class="object-contain">
                    <?php else: ?>
                    <div class="aspect-[3/4] bg-gradient-to-br from-primary/20 to-secondary/20 flex items-center justify-center">
                        <svg class="w-20 h-20 text-primary/30" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                    </div>
                    <?php endif; ?>
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-80"></div>
                    <div class="absolute bottom-4 left-4 right-4 text-white">
                        <h2 class="text-2xl font-bold">
                            <?php echo htmlspecialchars($newsletter['title']); ?>
                        </h2>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="flex flex-col gap-4">
                        <button class="flex items-center justify-center gap-2 mt-4 px-6 py-2.5 rounded-lg border border-primary/20 text-primary font-semibold hover:bg-primary hover:text-white transition-all duration-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            View Newsletter
                        </button>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
