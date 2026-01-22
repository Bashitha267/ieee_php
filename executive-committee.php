<?php
/**
 * IEEE Jaffna Student Branch - Executive Committee Page
 * SEO Optimized
 */

require_once 'includes/hygraph.php';

// Page-specific SEO
$page_title = 'Executive Committee';
$page_description = "Meet the Executive Committee of IEEE Student Branch University of Jaffna. Our dedicated team of student leaders driving technological innovation and professional development in Sri Lanka.";
$page_keywords = "IEEE Executive Committee Jaffna, Student Leaders University of Jaffna, IEEE Board Members Sri Lanka, Engineering Student Leaders, IEEE Jaffna Team, Student Branch Officers, Technology Leaders Sri Lanka";

$staff = get_staff();

include 'includes/header.php';
?>

<main class="pt-20 md:pt-24">
    <!-- Hero Section -->
    <section class="mt-10">
        <div class="max-w-7xl mx-auto px-4 md:px-8 text-center">
            <h1 class="font-display text-2xl md:text-4xl font-bold mb-3 animate-fade-in-up">
                Executive Committee
            </h1>
        </div>
        <div class="w-64 mx-auto border-b-4 border-blue-600"></div>
    </section>
    
    <!-- Team Grid -->
    <section class="py-16 md:py-24 px-4 md:px-8">
        <div class="max-w-7xl mx-auto">
            <?php if (empty($staff)): ?>
            <div class="text-center py-16">
                <p class="text-muted-foreground">No committee members available at the moment.</p>
            </div>
            <?php else: ?>
            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($staff as $index => $member): ?>
                <div class="group reveal" style="animation-delay: <?php echo $index * 100; ?>ms;">
                    <div class="bg-card rounded-2xl overflow-hidden border border-border staff-card hover:shadow-xl">
                        <!-- Avatar -->
                        <div class="aspect-square bg-gradient-to-br from-primary/20 to-secondary/30 relative overflow-hidden">
                            <?php if (!empty($member['profilePicture']['url'])): ?>
                            <img src="<?php echo htmlspecialchars($member['profilePicture']['url']); ?>"
                                 alt="<?php echo htmlspecialchars($member['name']); ?>"
                                 class="w-full h-full object-cover">
                            <?php else: ?>
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div class="staff-avatar-placeholder">
                                    <span class="text-4xl font-display font-bold text-primary-foreground">
                                        <?php echo strtoupper(substr($member['name'] ?? 'M', 0, 1)); ?>
                                    </span>
                                </div>
                            </div>
                            <?php endif; ?>
                            
                            <!-- Decorative elements -->
                            <div class="absolute top-4 right-4 w-16 h-16 bg-secondary/20 rounded-full blur-xl"></div>
                            <div class="absolute bottom-4 left-4 w-20 h-20 bg-primary/20 rounded-full blur-xl"></div>
                        </div>
                        
                        <!-- Info -->
                        <div class="p-6 text-center">
                            <h3 class="font-display font-semibold text-xl text-foreground mb-1">
                                <?php echo htmlspecialchars($member['name']); ?>
                            </h3>
                            <p class="text-secondary font-medium mb-1">
                                <?php echo htmlspecialchars($member['post'] ?? ''); ?>
                            </p>
                            <p class="text-muted-foreground text-sm mb-4">
                                <?php echo htmlspecialchars($member['department'] ?? ''); ?>
                            </p>
                            
                            <!-- Social Links -->
                            <div class="flex justify-center gap-3">
                                <?php if (!empty($member['email'])): ?>
                                <a href="mailto:<?php echo htmlspecialchars($member['email']); ?>"
                                   class="w-10 h-10 rounded-lg bg-muted hover:bg-primary hover:text-primary-foreground flex items-center justify-center transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </a>
                                <?php endif; ?>
                                
                                <?php if (!empty($member['linkdn'])): ?>
                                <a href="<?php echo htmlspecialchars($member['linkdn']); ?>"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="w-10 h-10 rounded-lg bg-muted hover:bg-secondary hover:text-secondary-foreground flex items-center justify-center transition-colors">
                                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                                        <path d="M16 8a6 6 0 016 6v7h-4v-7a2 2 0 00-2-2 2 2 0 00-2 2v7h-4v-7a6 6 0 016-6zM2 9h4v12H2zM4 6a2 2 0 110-4 2 2 0 010 4z"/>
                                    </svg>
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
