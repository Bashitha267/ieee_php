<?php
/**
 * IEEE Jaffna Student Branch - Home Page
 * SEO Optimized Homepage
 */

require_once 'includes/hygraph.php';

// Page-specific SEO
$page_title = null; // Use default site title for homepage
$page_description = "Welcome to IEEE Student Branch at University of Jaffna, Sri Lanka. Join the world's largest technical professional organization. Discover events, workshops, and opportunities in Computer Science, Electrical Engineering, and Technology.";
$page_keywords = "IEEE University of Jaffna, IEEE Student Branch Sri Lanka, Jaffna University Engineering Society, Technical Events Jaffna, Computer Science Society, Electrical Engineering Sri Lanka, Technology Workshops, IEEE Sri Lanka Section, Student Engineers Jaffna, Northern Province Tech Community, STEM Education Sri Lanka, Engineering Students Jaffna, Innovation Hub Sri Lanka, IEEE Chapters, WIE, CIS, CS, RAS, PES, ComSoc";

// Fetch data from Hygraph
$slideshow = get_slideshow();
$events = get_events();
$news = get_news();

// Flatten slideshow data to individual slides
$slides = [];
foreach ($slideshow as $post) {
    if (!empty($post['sideshowImages'])) {
        foreach ($post['sideshowImages'] as $img) {
            $slides[] = [
                'image' => $img['url'],
                'title' => $post['title'] ?? '',
                'tagline' => $post['tagline'] ?? '',
                'uniname' => $post['uniname'] ?? ''
            ];
        }
    }
}

// Get featured items (first 3)
$featuredEvents = array_slice($events, 0, 3);
$featuredNews = array_slice($news, 0, 3);

// Chapters data
$chapters = [
    ['id' => 1, 'name' => 'CIS', 'logo' => 'https://res.cloudinary.com/dnfbik3if/image/upload/v1768919094/cis_b_bg_rmo94v.png', 'link' => 'https://society.jfn.ac.lk/cis/', 'class' => 'object-cover w-full h-44'],
    ['id' => 2, 'name' => 'WIE', 'logo' => 'https://res.cloudinary.com/dnfbik3if/image/upload/v1768919316/IEEE_WIE_SBAG_Logo_d35vc6.png', 'link' => 'https://sites.google.com/univ.jfn.ac.lk/wie-uoj/home', 'class' => 'object-contain w-52 h-32'],
    ['id' => 3, 'name' => 'CS', 'logo' => 'https://res.cloudinary.com/dnfbik3if/image/upload/v1768919407/csblack_kayl0w.png', 'link' => 'https://www.linkedin.com/company/ieeecsuoj/', 'class' => 'object-contain w-52 h-32'],
    ['id' => 4, 'name' => 'ComSoc', 'logo' => 'https://res.cloudinary.com/dnfbik3if/image/upload/v1768919731/Untitled_design_cftouc.png', 'link' => 'https://web.facebook.com/ieeecomsocsbcuoj/', 'class' => 'object-contain w-52 h-32'],
    ['id' => 5, 'name' => 'RAS', 'logo' => 'https://res.cloudinary.com/dnfbik3if/image/upload/v1768919780/ras_b3cbgr.png', 'link' => 'https://www.linkedin.com/company/ieeerasuoj/', 'class' => 'object-contain w-52 h-32'],
    ['id' => 6, 'name' => 'PES', 'logo' => 'https://res.cloudinary.com/dnfbik3if/image/upload/v1768919839/pes_vp54yu.png', 'link' => 'https://www.eng.jfn.ac.lk/ieee-pes/', 'class' => 'object-contain w-52 h-32'],
];

include 'includes/header.php';
?>

<main>
    <!-- Hero Slider Section -->
    <?php if (!empty($slides)): ?>
    <section id="hero-slider" class="hero-slider">
        <!-- Slides -->
        <?php foreach ($slides as $index => $slide): ?>
        <div class="hero-slide <?php echo $index === 0 ? 'active' : ''; ?>">
            <div class="hero-slide-bg" style="background-image: url('<?php echo htmlspecialchars($slide['image']); ?>')"></div>
            <div class="hero-slide-overlay"></div>
            
            <!-- Content -->
            <div class="relative z-10 h-full flex flex-col items-center justify-center text-center px-4 max-w-5xl mx-auto mt-10">
                <h1 class="text-3xl sm:text-5xl md:text-8xl font-bold text-white mb-2 animate-fade-in-up">
                    <?php echo htmlspecialchars($slide['title']); ?>
                </h1>
                
                <?php if (!empty($slide['uniname'])): ?>
                <span class="text-lg sm:text-2xl md:text-5xl font-bold text-white mb-4 animate-fade-in-up delay-1">
                    <?php echo htmlspecialchars($slide['uniname']); ?>
                </span>
                <?php endif; ?>
                
                <?php if (!empty($slide['tagline'])): ?>
                <p class="text-base sm:text-lg md:text-xl text-white/90 font-light italic max-w-xs sm:max-w-xl animate-fade-in-up delay-2">
                    <?php echo htmlspecialchars($slide['tagline']); ?>
                </p>
                <?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
        
        <!-- Navigation Arrows -->
        <button class="slide-nav-btn prev" aria-label="Previous slide">
            <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
        <button class="slide-nav-btn next" aria-label="Next slide">
            <svg class="w-6 h-6 md:w-8 md:h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
        
        <!-- Slide Indicators -->
        <div class="slide-indicators">
            <?php foreach ($slides as $index => $slide): ?>
            <button class="slide-indicator <?php echo $index === 0 ? 'active' : ''; ?>" aria-label="Go to slide <?php echo $index + 1; ?>"></button>
            <?php endforeach; ?>
        </div>
    </section>
    <?php endif; ?>
    
    <!-- Vision & Mission Section -->
    <section class="relative min-h-[80vh] flex items-center overflow-hidden">
        <!-- Background Image with Overlay -->
        <div class="absolute inset-0 z-0" style="background-image: url('https://res.cloudinary.com/dnfbik3if/image/upload/v1768918544/WhatsApp_Image_2026-01-20_at_19.39.59_-_Edited_otvxgj.jpg'); background-size: cover; background-position: center;">
            <div class="absolute inset-0 bg-black/50 backdrop-blur-[2px]"></div>
        </div>
        
        <div class="max-w-7xl mx-auto px-4 md:px-8 relative z-10 py-16 md:py-24">
            <div class="grid lg:grid-cols-2">
                <!-- Left side empty for background visibility on desktop -->
                <div class="hidden lg:block"></div>
                
                <!-- Right side content -->
                <div class="flex flex-col gap-8 md:gap-12 lg:pl-12 reveal">
                    <!-- Vision Section -->
                    <div class="space-y-4 md:space-y-6">
                        <div class="inline-block px-4 py-1.5 md:px-5 md:py-1.5 rounded-full bg-primary/20 border border-primary/30 text-primary-foreground text-xs md:text-sm font-bold uppercase tracking-[0.2em] font-display">
                            Our Vision
                        </div>
                        
                        <p class="text-lg md:text-2xl text-slate-100 leading-relaxed max-w-2xl font-display font-medium tracking-tight">
                            Become a remarkable student branch dedicated to empowering technological leaders by encouraging and facilitating students to attain the highest achievements by developing their skills.
                        </p>
                    </div>
                    
                    <!-- Divider -->
                    <div class="w-16 md:w-24 h-1 md:h-1.5 bg-gradient-to-r from-primary via-secondary to-transparent rounded-full opacity-60"></div>
                    
                    <!-- Mission Section -->
                    <div class="space-y-4 md:space-y-6">
                        <div class="inline-block px-4 py-1.5 md:px-5 md:py-1.5 rounded-full bg-secondary/20 border border-secondary/30 text-secondary-foreground text-xs md:text-sm font-bold uppercase tracking-[0.2em] font-display">
                            Our Mission
                        </div>
                        
                        <p class="text-base md:text-xl text-slate-200 leading-relaxed max-w-2xl font-display font-normal">
                            Foster technological innovation and excellence for the benefit of humanity and promote the theory as well as the practice of all aspects of Computer Science, Computer Engineering, Information Communication Technology, Electrical and Electronics Engineering.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Chapters Section -->
    <section class="py-16 bg-white">
        <div class="md:px-16">
            <div class="section-title">
                <h2>Our Chapters and Affinity Groups</h2>
                <div class="w-32 mx-auto border-b-4 border-blue-700 mt-1"></div>
            </div>
            
            <div class="flex flex-col md:flex-row items-center justify-between gap-1 md:gap-6">
                <?php foreach ($chapters as $index => $chapter): ?>
                <div class="w-full md:w-auto flex items-center justify-center gap-1 reveal" style="animation-delay: <?php echo $index * 100; ?>ms;">
                    <a href="<?php echo htmlspecialchars($chapter['link']); ?>" target="_blank" rel="noopener noreferrer"
                       class="group relative p-4 rounded-xl transition-all duration-500 hover:scale-125">
                        <img src="<?php echo htmlspecialchars($chapter['logo']); ?>" 
                             alt="<?php echo htmlspecialchars($chapter['name']); ?>"
                             class="mb-4 md:mb-0 md:h-64 opacity-100 transition-all duration-300 <?php echo $chapter['class']; ?>">
                        <div class="absolute inset-0 rounded-xl transition-all duration-300"></div>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    
    <!-- Events Section -->
    <section class="p-1 bg-white">
        <div class="max-w-7xl mx-auto px-4 md:px-8">
            <div class="section-title">
                <h2>Events</h2>
                <div class="section-title-underline"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($featuredEvents as $index => $event): ?>
                <div class="group cursor-pointer reveal" style="animation-delay: <?php echo $index * 200; ?>ms;">
                    <a href="event-details.php?id=<?php echo urlencode($event['id']); ?>">
                        <!-- Image -->
                        <div class="relative aspect-[4/3] rounded-xl overflow-hidden mb-4 img-zoom">
                            <img src="<?php echo htmlspecialchars($event['coverImage']['url'] ?? ''); ?>"
                                 alt="<?php echo htmlspecialchars($event['title']); ?>"
                                 class="w-full h-full object-cover">
                        </div>
                        <!-- Title -->
                        <h3 class="text-lg md:text-xl text-center font-bold text-slate-900 font-display group-hover:text-primary transition-colors">
                            <?php echo htmlspecialchars($event['title']); ?>
                        </h3>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="flex justify-center mt-16">
                <a href="events.php" class="btn-primary group">
                    View More Events
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>
    
    <!-- News Section -->
    <section class="p-4 bg-white">
        <div class="max-w-7xl mx-auto px-4 md:px-8">
            <div class="section-title mt-14 md:mt-20">
                <h2>News</h2>
                <div class="section-title-underline"></div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <?php foreach ($featuredNews as $index => $item): ?>
                <div class="group cursor-pointer reveal" style="animation-delay: <?php echo $index * 200; ?>ms;">
                    <a href="news-details.php?id=<?php echo urlencode($item['id']); ?>">
                        <!-- Image -->
                        <div class="relative aspect-[4/3] rounded-xl overflow-hidden mb-4 img-zoom">
                            <?php if (!empty($item['coverImage']['url'])): ?>
                            <img src="<?php echo htmlspecialchars($item['coverImage']['url']); ?>"
                                 alt="<?php echo htmlspecialchars($item['newheader']); ?>"
                                 class="w-full h-full object-cover">
                            <?php else: ?>
                            <div class="w-full h-full bg-gradient-to-br from-primary/20 to-secondary/20 flex items-center justify-center">
                                <span class="text-4xl font-bold text-primary/30">NEWS</span>
                            </div>
                            <?php endif; ?>
                        </div>
                        <!-- Title -->
                        <h3 class="text-lg md:text-xl text-center font-bold text-slate-900 font-display group-hover:text-primary transition-colors">
                            <?php echo htmlspecialchars($item['newheader']); ?>
                        </h3>
                    </a>
                </div>
                <?php endforeach; ?>
            </div>
            
            <div class="flex justify-center mt-16 mb-20 md:mb-20">
                <a href="news.php" class="btn-primary group">
                    View More News
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/>
                    </svg>
                </a>
            </div>
        </div>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
