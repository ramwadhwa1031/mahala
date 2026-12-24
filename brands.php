<?php
$currentPage = 'brands';
$pageTitle = 'Our Brands — Mahla Hospitality Food Court';
$pageDesc = 'Discover our curated portfolio of 15 food brands delivering diverse cuisines and exceptional quality.';
require_once 'includes/header.php';
?>

<section class="inner-hero relative" style="background: linear-gradient(135deg, #0A1628 0%, #1B2A4A 35%, #F59E0B 100%);">
    <div class="inner-hero-shapes"><div class="shape-1"></div><div class="shape-2"></div><div class="shape-3"></div></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <nav class="flex items-center gap-2 text-sm mb-6 font-accent">
            <a href="index.php" class="text-gold hover:text-gold-300 transition-colors">Home</a>
            <i class="fas fa-chevron-right text-white/30 text-[10px]"></i>
            <span class="text-white/50">Our Brands</span>
        </nav>
        <h1 class="font-heading text-4xl sm:text-5xl lg:text-6xl font-bold text-white">Our <span class="text-gradient-gold">Brand Portfolio</span></h1>
        <p class="text-white/60 text-lg mt-4 max-w-xl">15 exceptional brands, a world of flavours — all under one premium roof.</p>
    </div>
</section>

<!-- Overview Cards -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-16 relative z-20">
        <div class="gsap-reveal grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-10 gap-3">
            <?php
            $brandCards = [
                ['Gelato Vinto','gelato-vinto','fas fa-ice-cream','#E91E63','gelatovinto_logo_250x@2x.avif'],
                ['Moti Mahal','moti-mahal','fas fa-fire','#B71C1C','moti-logo-resized.png'],
                ['Old Delhi','old-delhi','fas fa-mosque','#795548','old-delhi.png'],
                ['Saanwara','saanwara','fas fa-om','#FF6F00','saanwara.jpg'],
                ['Chicago Pizza','chicago-pizza','fas fa-pizza-slice','#D32F2F','chicago-pizza.png'],
                ['Fat Tiger','fat-tiger','fas fa-dragon','#E65100','fat-tiger.png'],
                ['Dimsum Box','dimsum-box','fas fa-box','#00897B','dimsum-box.png'],
                ['Advik Kerala Express','advik-kerala-express','fas fa-leaf','#1B5E20','advik.jpg'],
                ['Adhira & Appa Coffee','adhira-appa','fas fa-mug-hot','#4E342E','adhira_appa.avif'],
                ['Tandoori Hut','tandoori-hut','fas fa-fire-burner','#BF360C','tandori-hut.jpg'],
                ['City Veda Pav & Chai','city-veda-pav-chai','fas fa-mug-saucer','#F57F17','city_vada_pav.jpg'],
                ['Sub 91 India','sub-91-india','fas fa-hotdog','#2E7D32','sub91.png'],
                ['Juice Guys','juice-guys','fas fa-blender','#43A047','juice-guys.png'],
                ['Indo Kulfi','indo-kulfi','fas fa-candy-cane','#6A1B9A','indokulfi.jpg'],
                ['The Belgian Xpress Waffle','belgian-xpress-waffle','fas fa-stroopwafel','#4527A0','the belgian_Waffle.webp'],
            ];
            foreach ($brandCards as $bc): ?>
            <a href="brand.php?slug=<?= $bc[1] ?>" class="bg-white rounded-xl p-3 shadow-lg hover:shadow-xl hover:-translate-y-2 transition-all duration-300 text-center border border-gray-50 group">
                <?php if ($bc[4]): ?>
                <img src="assets/images/brands/<?= $bc[4] ?>" alt="<?= $bc[0] ?>" class="w-10 h-10 rounded-lg object-contain mx-auto mb-2 group-hover:scale-110 transition-all">
                <?php else: ?>
                <div class="w-10 h-10 rounded-lg flex items-center justify-center mx-auto mb-2 text-white shadow-md group-hover:scale-110 transition-all feature-icon" style="background: <?= $bc[3] ?>;"><i class="<?= $bc[2] ?> text-sm"></i></div>
                <?php endif; ?>
                <span class="font-accent font-semibold text-[10px] text-navy group-hover:text-primary transition-colors leading-tight block"><?= $bc[0] ?></span>
            </a>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Detailed Brand List -->
<section class="py-10 lg:py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14 gsap-reveal">
            <div class="section-label font-accent text-xs font-semibold tracking-[4px] uppercase text-primary mb-3">Our Portfolio</div>
            <h2 class="font-heading text-3xl sm:text-4xl font-bold text-navy">Our <span class="text-gradient-gold">15 Brands</span></h2>
            <p class="text-gray-400 mt-3 max-w-2xl mx-auto">From legendary heritage cuisine to innovative modern concepts — discover every brand in the Mahla Hospitality family.</p>
        </div>
        <div class="space-y-20">
            <?php
            $brandsDetailed = [
                ['Gelato Vinto','Premium Italian Gelato','gelato-vinto-main.png','gelato-vinto','#E91E63','fas fa-ice-cream','Promoted by Mr. Vijay Arora, Gelato Vinto is India\'s pioneering premium gelato brand since 2005. Made fresh daily with 48+ flavours, 100% vegetarian, only 3-4% fat.',['48+ Flavours','100% Vegetarian','No Preservatives','Since 2005'],'gelatovinto_logo_250x@2x.avif'],
                ['Moti Mahal','Legendary Indian Tandoori','moti-mahal-main.png','moti-mahal','#B71C1C','fas fa-fire','The legendary brand credited with inventing Butter Chicken and Dal Makhani. A century-old heritage of authentic Mughlai & Punjabi cuisine.',['Butter Chicken Origin','Century-Old Legacy','Live Tandoor','Global Heritage'],'moti-logo-resized.png'],
                ['Old Delhi','Heritage Mughlai Cuisine','old-delhi-main.png','old-delhi','#795548','fas fa-mosque','Capturing the culinary soul of Chandni Chowk — legendary kebabs, overnight-cooked nihari, tawa paranthas, and heritage Mughlai flavours.',['Chandni Chowk Style','Overnight Specialties','Charcoal Grill','Street Chaat'],'old-delhi.png'],
                ['Saanwara','Pure Vegetarian Cuisine','saanwara-main.png','saanwara','#FF6F00','fas fa-om','Pure vegetarian brand celebrating India\'s sattvic cuisine — Rajasthani thalis, Gujarati specials, and Jain-friendly options.',['100% Vegetarian','Jain Friendly','Rajasthani Thali','Festival Specials'],'saanwara.jpg'],
                ['Chicago Pizza','Deep Dish Pizza','chicago-pizza-main.png','chicago-pizza','#D32F2F','fas fa-pizza-slice','Iconic American deep-dish pizzas with thick buttery crusts, generous cheese, and chunky tomato sauce. Bold, cheesy, indulgent.',['Deep Dish Signature','Premium Mozzarella','Stuffed Crust','Fresh Baked'],'chicago-pizza.png'],
                ['Fat Tiger','Pan-Asian Street Food','fat-tiger-main.png','fat-tiger','#E65100','fas fa-dragon','Bold Pan-Asian street food — loaded rice bowls, fiery noodles, signature bubble teas. Asian food with attitude.',['5 Asian Cuisines','Bubble Tea','Live Wok','Loaded Bowls'],'fat-tiger.png'],
                ['Dimsum Box','Handcrafted Dim Sum','dimsum-box-main.png','dimsum-box','#00897B','fas fa-box','Premium handcrafted dim sum, momos & dumplings — steamed, fried, and crystal. Each piece a bite-sized masterpiece.',['Handcrafted','Crystal Dumplings','Momo Station','Combo Boxes'],'dimsum-box.png'],
                ['Advik Kerala Express','Authentic South Indian','advik-kerala-express-main.png','advik-kerala-express','#1B5E20','fas fa-leaf','God\'s Own Kitchen — authentic Kerala cuisine with banana leaf meals, appams, dosas, and rich coconut curries.',['Banana Leaf Meals','Kerala Curries','Filter Coffee','Stone Ground'],'advik.jpg'],
                ['Adhira & Appa Coffee','South Indian Filter Coffee & Fusion','adhira-appa-premium.png','adhira-appa','#4E342E','fas fa-mug-hot','Redefining India\'s traditional filter coffee culture with a modern twist. A premium cafe concept blending plantation-sourced beans with innovative South Indian fusion food.',['Authentic Filter Coffee','Medu Vada Waffles','Dosa Tacos','Plantation Sourced'],'adhira_appa.avif'],
                ['Tandoori Hut','Premium Tandoor Cuisine','tandoori-hut-main.png','tandoori-hut','#BF360C','fas fa-fire-burner','Dedicated to the art of tandoor cooking — smoky, charred kebabs, tikkas, and breads from a live clay oven.',['Live Tandoor','8hr Marination','Seekh Kebabs','Kebab Platters'],'tandori-hut.jpg'],
                ['City Veda Pav & Chai','Mumbai Street Food','city-veda-main.png','city-veda-pav-chai','#F57F17','fas fa-mug-saucer','Mumbai\'s iconic Vada Pav and cutting chai, elevated to premium. Street-food soul, premium execution.',['Vada Pav','Cutting Chai','Dabeli','Misal Pav'],'city_vada_pav.jpg'],
                ['Sub 91 India','Gourmet Submarines','sub-91-main.png','sub-91-india','#2E7D32','fas fa-hotdog','India\'s own gourmet submarine sandwich — fusion subs with tandoori, paneer tikka, and 7 house-made sauces.',['Indian Fusion','Fresh Bread','7 Sauces','Premium Fillings'],'sub91.png'],
                ['Juice Guys','Fresh Juice Bar','juice-guys-main.png','juice-guys','#43A047','fas fa-blender','100% real fruit juices and smoothies — cold-pressed, zero sugar, no artificial anything.',['Cold Pressed','Zero Sugar','Real Fruit','Smoothie Bowls'],'juice-guys.png'],
                ['Indo Kulfi','Traditional Indian Kulfi','indo-kulfi-main.png','indo-kulfi','#6A1B9A','fas fa-candy-cane','India\'s royal frozen dessert — slow-cooked milk, Kashmiri saffron, Afghani pistachios. Predates ice cream by centuries.',['Matka Kulfi','Slow Cooked','Kulfi Falooda','Premium Nuts'],'indokulfi.jpg'],
                ['The Belgian Xpress Waffle','Belgian Waffles','belgian-xpress-waffle-main.png','belgian-xpress-waffle','#4527A0','fas fa-stroopwafel','Authentic Belgian waffles with imported mix, premium chocolates, fresh fruits, and artisan toppings.',['Belgian Authentic','Premium Chocolate','Bubble Waffles','Fresh to Order'],'the belgian_Waffle.webp'],
            ];
            foreach ($brandsDetailed as $i => $bd): $rev = $i%2!==0; ?>
            <div class="gsap-reveal grid lg:grid-cols-2 gap-10 lg:gap-16 items-center">
                <div class="<?= $rev ? 'lg:order-2' : '' ?>">
                    <div class="relative rounded-2xl overflow-hidden shadow-2xl group">
                        <img src="assets/images/brands/<?= $bd[2] ?>" alt="<?= $bd[0] ?>" class="w-full h-80 lg:h-96 object-cover group-hover:scale-105 transition-transform duration-700">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/50 to-transparent"></div>
                        <?php if ($bd[8]): ?>
                        <div class="absolute top-4 left-4"><img src="assets/images/brands/<?= $bd[8] ?>" alt="<?= $bd[0] ?> Logo" class="w-12 h-12 rounded-xl shadow-xl object-contain bg-white/10 backdrop-blur-sm p-1"></div>
                        <?php else: ?>
                        <div class="absolute top-4 left-4 w-12 h-12 rounded-xl flex items-center justify-center text-white text-lg shadow-xl" style="background: <?= $bd[4] ?>;"><i class="<?= $bd[5] ?>"></i></div>
                        <?php endif; ?>
                        <div class="absolute bottom-6 left-6"><span class="bg-white/90 backdrop-blur-md px-4 py-2 rounded-full font-accent text-xs font-semibold text-navy tracking-wider"><?= $bd[1] ?></span></div>
                    </div>
                </div>
                <div class="<?= $rev ? 'lg:order-1' : '' ?>">
                    <span class="font-accent text-xs font-semibold tracking-[3px] uppercase" style="color: <?= $bd[4] ?>;">Brand <?= str_pad($i+1,2,'0',STR_PAD_LEFT) ?></span>
                    <h3 class="font-heading text-3xl sm:text-4xl font-bold text-navy mt-2 mb-4"><?= $bd[0] ?></h3>
                    <p class="text-gray-500 leading-relaxed mb-6"><?= $bd[6] ?></p>
                    <div class="grid grid-cols-2 gap-3 mb-6">
                        <?php foreach ($bd[7] as $ft): ?>
                        <div class="flex items-center gap-2"><span class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0" style="background: <?= $bd[4] ?>15;"><i class="fas fa-check text-[8px]" style="color: <?= $bd[4] ?>;"></i></span><span class="text-sm text-navy font-medium"><?= $ft ?></span></div>
                        <?php endforeach; ?>
                    </div>
                    <a href="brand.php?slug=<?= $bd[3] ?>" class="magnetic-btn inline-flex items-center gap-3 px-7 py-3 text-white font-accent font-semibold text-sm rounded-full hover:shadow-lg transition-all duration-300" style="background: <?= $bd[4] ?>;">
                        Explore <?= $bd[0] ?> <i class="fas fa-arrow-right text-xs"></i>
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="relative py-16 overflow-hidden" style="background: linear-gradient(135deg, #C41E3A, #F59E0B);">
    <div class="max-w-4xl mx-auto px-4 text-center relative z-10 gsap-reveal">
        <h2 class="font-heading text-3xl sm:text-4xl font-bold text-white mb-5">Partner With Us</h2>
        <p class="text-white/70 mb-8">Interested in bringing our brands to your venue? Let's talk.</p>
        <a href="contact.php" class="magnetic-btn inline-flex items-center gap-3 px-8 py-4 bg-white text-primary font-accent font-bold text-sm rounded-full hover:shadow-xl transition-all duration-300"><i class="fas fa-handshake"></i> Get in Touch</a>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
