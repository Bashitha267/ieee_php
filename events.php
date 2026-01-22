<?php
/**
 * IEEE Jaffna Student Branch - Events Page
 * SEO Optimized
 */

require_once 'includes/hygraph.php';

// Page-specific SEO
$page_title = 'Events';
$page_description = "Explore upcoming and past events organized by IEEE Student Branch University of Jaffna. Technical workshops, seminars, hackathons, and networking events for engineering students in Sri Lanka.";
$page_keywords = "IEEE Events Jaffna, Technical Workshops Sri Lanka, Engineering Seminars, Hackathons Jaffna, Student Events University of Jaffna, Technology Conferences Sri Lanka, IEEE Workshops, Coding Events, STEM Events Northern Province";

$events = get_events();

include 'includes/header.php';
?>

<main class="pt-24 pb-20">
    <div class="max-w-7xl mx-auto px-4 md:px-8">
        <!-- Header -->
        <div class="flex flex-col items-center mb-16 text-center">
            <h1 class="text-2xl md:text-4xl font-bold text-slate-900 font-display mt-4 mb-2 animate-fade-in-up">
                Our Events
            </h1>
            <div class="w-16 mx-auto border-b-4 border-blue-600"></div>
        </div>
        
        <?php if (empty($events)): ?>
        <div class="text-center py-16">
            <p class="text-muted-foreground">No events available at the moment.</p>
        </div>
        <?php else: ?>
        <!-- Events Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            <?php foreach ($events as $index => $event): ?>
            <div class="group bg-slate-50 rounded-2xl overflow-hidden border border-slate-200 transition-all duration-300 hover:shadow-2xl hover:border-primary/30 cursor-pointer card-hover reveal"
                 onclick="window.location.href='event-details.php?id=<?php echo urlencode($event['id']); ?>'"
                 style="animation-delay: <?php echo $index * 100; ?>ms;">
                
                <div class="relative h-64 overflow-hidden img-zoom">
                    <img src="<?php echo htmlspecialchars($event['coverImage']['url'] ?? ''); ?>"
                         alt="<?php echo htmlspecialchars($event['title']); ?>"
                         class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent opacity-80"></div>
                    <div class="absolute bottom-4 left-4 right-4 text-white">
                        <h2 class="text-2xl font-bold">
                            <?php echo htmlspecialchars($event['title']); ?>
                        </h2>
                    </div>
                </div>
                
                <div class="p-6">
                    <div class="flex flex-col gap-4">
                        <div class="flex items-center gap-3 text-slate-600">
                            <svg class="w-5 h-5 text-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span>
                                <?php 
                                if (!empty($event['date'])) {
                                    echo date('F j, Y', strtotime($event['date']));
                                } else {
                                    echo 'Date not available';
                                }
                                ?>
                            </span>
                        </div>
                        
                        <button class="mt-4 px-6 py-2.5 rounded-lg border border-primary/20 text-primary font-semibold hover:bg-primary hover:text-white transition-all duration-300">
                            More Details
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
