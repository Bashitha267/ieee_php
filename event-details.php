<?php
/**
 * IEEE Jaffna Student Branch - Event Details Page
 */

require_once 'includes/hygraph.php';

$page_title = 'Event Details';
$event = null;
$eventId = $_GET['id'] ?? null;

// If ID is provided, find the specific event
if ($eventId) {
    $events = get_events();
    foreach ($events as $e) {
        if ($e['id'] === $eventId) {
            $event = $e;
            $page_title = $e['title'];
            break;
        }
    }
}

include 'includes/header.php';
?>

<main class="pt-24 pb-20">
    <div class="max-w-7xl mx-auto px-4 md:px-8">
        <?php if (!$event): ?>
        <!-- Event Not Found -->
        <div class="flex flex-col items-center justify-center min-h-[50vh] text-center">
            <h2 class="text-2xl font-bold mb-4">Event not found</h2>
            <a href="events.php" class="text-primary hover:underline">Back to Events</a>
        </div>
        <?php else: ?>
        
        <!-- Breadcrumb Navigation -->
        <div class="mb-8 flex items-center gap-2 text-sm text-muted-foreground animate-fade-in">
            <a href="events.php" class="hover:text-primary transition-colors">Events</a>
            <span>/</span>
            <span class="text-foreground font-medium"><?php echo htmlspecialchars($event['title']); ?></span>
        </div>
        
        <div class="flex flex-col md:grid lg:grid-cols-2 gap-12 lg:gap-16">
            <!-- Left Side - Cover Image -->
            <div class="space-y-8 reveal">
                <div class="rounded-2xl overflow-hidden shadow-2xl bg-muted aspect-[4/3] lg:aspect-auto h-full max-h-[600px]">
                    <img src="<?php echo htmlspecialchars($event['coverImage']['url'] ?? ''); ?>"
                         alt="<?php echo htmlspecialchars($event['title']); ?>"
                         class="w-full h-full object-cover">
                </div>
            </div>
            
            <!-- Right Side - Details -->
            <div class="space-y-8 lg:py-8 reveal" style="animation-delay: 200ms;">
                <div class="space-y-4 mb-8">
                    <h1 class="text-3xl md:text-5xl font-bold text-slate-900 font-display leading-tight">
                        <?php echo htmlspecialchars($event['title']); ?>
                    </h1>
                    <div class="flex items-center gap-2">
                        <p class="text-md text-slate-700">
                            <?php 
                            if (!empty($event['date'])) {
                                echo date('F j, Y', strtotime($event['date']));
                            }
                            ?>
                        </p>
                    </div>
                </div>
                
                <!-- Description -->
                <div class="space-y-4">
                    <div class="prose max-w-none text-muted-foreground leading-relaxed">
                        <?php if (!empty($event['description'])): ?>
                        <p><?php echo nl2br(htmlspecialchars($event['description'])); ?></p>
                        <?php else: ?>
                        <p>No description available for this event.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Photo Gallery -->
        <?php if (!empty($event['otherImages'])): ?>
        <div class="mt-20 space-y-8 reveal" style="animation-delay: 400ms;">
            <div class="flex items-center gap-4">
                <h2 class="text-3xl font-bold font-display">Photo Gallery</h2>
                <div class="h-px flex-1 bg-border"></div>
            </div>
            
            <div class="gallery-grid">
                <?php foreach ($event['otherImages'] as $index => $img): ?>
                <div class="gallery-item">
                    <img src="<?php echo htmlspecialchars($img['url']); ?>"
                         alt="<?php echo htmlspecialchars($event['title']); ?> gallery image <?php echo $index + 1; ?>">
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <?php endif; ?>
    </div>
</main>

<?php include 'includes/footer.php'; ?>
