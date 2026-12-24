<?php
require_once 'includes/config.php';
$slug = $_GET['slug'] ?? '';

$allBrands = [
    'gelato-vinto' => [
        'name' => 'Gelato Vinto', 'tagline' => 'Italy\'s Finest — India\'s Favourite Gelato',
        'color' => '#E91E63', 'icon' => 'fas fa-ice-cream', 'image' => 'gelato_vinto_logo.jpeg',
        'logo' => 'gelatovinto_logo_250x@2x.avif',
        'desc' => 'Gelato Vinto, promoted by Mr. Vijay Arora and backed by leading Delhi-based entrepreneur Mr. Arjun Sharma, is one of India\'s pioneering premium Italian gelato brands. Incorporated in May 2005 as Shivram Foods Private Limited, the company manufactures and retails frozen desserts with 100% vegetarian, low-fat recipes across 15+ owned and franchisee outlets nationwide.',
        'story' => 'Gelato Vinto enjoys early mover advantage as one of the first players in India\'s high-end frozen desserts market. Mr. Vijay Arora personally attended a gelato course at the Gelato University in Italy, bringing authentic artisan techniques to the brand\'s manufacturing facility in New Delhi. The brand has earned accolades from industry legends — Lalit Nirula praised it for "redefining natural Italian ice cream culture in India." With outlets in Select City Mall, Ambience Mall Gurgaon, Mall of India Noida, Pacific Mall, Phoenix Mall Mumbai, and Inorbit Mall Mumbai, Gelato Vinto has built a loyal following among discerning consumers.',
        'features' => ['Premium Italian Gelato','48+ Flavours (up to 500)','Sorbets — 0% Fat, Dairy-Free','Gelato Cold Stone','Gelato Cakes & Sundaes','100% Vegetarian','No Preservatives','Hotel & Catering Tie-ups'],
        'highlights' => ['Made fresh daily with no preservatives','Only 3-4% fat vs ice cream\'s 10%+','Founder trained at Gelato University, Italy','Tie-ups with Hyatt Regency, The Qutab & more'],
        'menu_categories' => [
            ['Classic Gelato','Over 48 flavours — rich, smooth Italian gelato slow-churned for dense, creamy perfection.','fas fa-ice-cream'],
            ['Fruit Sorbets','100% dairy-free, 0% fat — made purely from fresh fruits and water, ideal for lactose-intolerant guests.','fas fa-lemon'],
            ['Gelato Cold Stone','Gelato combined with nuts, chocolates, fresh fruits, sauces, cakes, candies mixed on a frozen granite stone.','fas fa-mortar-pestle'],
            ['Gelato Cakes','Niche, customized gelato cakes crafted to order for special occasions and celebrations.','fas fa-cake-candles'],
            ['Sundaes & Slush','Indulgent sundae combinations and refreshing gelato slush for every palate.','fas fa-glass-whiskey'],
            ['Vegan & Sugar-Free','Specially curated range for health-conscious and vegan customers without compromising on taste.','fas fa-leaf'],
        ],
        'stats' => [['48+','Flavours'],['15+','Outlets'],['Since 2005','Est.'],['4.8★','Rating']],
        'usp' => 'What Makes Gelato Vinto Special',
        'usp_items' => [
            ['fas fa-snowflake','Artisan Process','Slow-churned with less air for denser, creamier texture — more product, less air compared to ice cream.'],
            ['fas fa-leaf','100% Natural','No preservatives, no artificial additives. Fresh fruits and natural products in every batch.'],
            ['fas fa-thermometer-half','Perfect Temperature','Served at -14°C (warmer than ice cream\'s -18°C), so true flavours shine without stinging the tongue.'],
            ['fas fa-heart','Only 3-4% Fat','Authentic gelato contains just 3-4% fat vs ice cream\'s 10%+, making it a genuinely lighter indulgence.'],
        ],
        'comparison' => [
            'title' => 'Gelato Over an Ice Cream',
            'col1' => 'Gelato', 'col2' => 'Ice Cream',
            'rows' => [
                ['Freshness', 'Made fresh daily', 'Made in large batches to be stored for months'],
                ['Preservatives', 'No preservatives', 'Additional preservatives and additives'],
                ['Ingredients', 'Fresh fruit & natural products', 'Powdered fruits and artificial ingredients'],
                ['Texture', 'Smooth and rich texture', 'True flavor can\'t be tasted due to high fat content'],
                ['Fat content', 'Only 3-4% fat', 'More than 10% fat'],
                ['Flavor', 'More than 150 flavors', 'Limited flavors'],
                ['Temperature', 'Served at a higher temperature (-14°C)', 'Served at a lower temperature stinging the tongue (-18°C)'],
                ['Over run', 'More product and less air', 'More air and lesser product']
            ]
        ],
        'testimonials' => [
            ['Has redefined natural Italian ice cream culture in India', 'Lalit Nirula, Nirulas'],
            ['Superb quality & very consistent', 'Priyanka & Robert Vadra'],
            ['Arora can take a well deserved bow', 'Sabina Seghal Saikia, Food Critic'],
            ['Made professionally, fresh daily', 'Marut Sikka, Food Consultant'],
            ['All the chocolate flavors are to die for!', 'Sandeep Gupta, Hyatt Regency'],
            ['Very superior product', 'Shatrujit Singh Tikka, Louis Vuitton'],
            ['It’s even better than what we get in Italy', 'Chiara & Daniele, Italian Embassy']
        ],
        'store_formats' => [
            ['Outlet', 'gelato/image16.png'],
            ['Kiosk', 'gelato/image17.png'],
            ['Flagship Outlet', 'gelato/image18.png']
        ],
    ],

    'moti-mahal' => [
        'name' => 'Moti Mahal', 'tagline' => 'The Legend of Indian Tandoori Since 1920',
        'color' => '#B71C1C', 'icon' => 'fas fa-fire', 'image' => 'moti-mahal-main.png',
        'logo' => 'moti-logo-resized.png',
        'desc' => 'Moti Mahal is a legendary Indian restaurant brand credited with popularizing Butter Chicken, Dal Makhani, and Tandoori Chicken worldwide. With a heritage dating back to 1920, Moti Mahal brings authentic Mughlai and Punjabi cuisine to Mahla food courts.',
        'story' => 'Born in the lanes of Peshawar and later reborn in Delhi\'s Daryaganj, Moti Mahal is where India\'s most iconic dishes were born. The brand carries forward a century-old legacy of open-flame tandoor cooking, slow-simmered dals, and rich, buttery gravies that have become the gold standard of North Indian cuisine.',
        'features' => ['Iconic Butter Chicken','Signature Dal Makhani','Live Tandoor Counter','Mughlai Classics','Century-Old Recipes','Premium Kebab Selection','Rich Curries & Gravies','Family Platters'],
        'highlights' => ['Credited with inventing Butter Chicken','Century-old authentic recipes','Live tandoor cooking experience','Heritage brand with global recognition'],
        'menu_categories' => [
            ['Signature Classics','Butter Chicken, Dal Makhani, Tandoori Chicken — the dishes that made Moti Mahal legendary.','fas fa-crown'],
            ['Tandoor Selection','Seekh Kebab, Chicken Tikka, Paneer Tikka, Malai Kebab — fresh from the clay oven.','fas fa-fire'],
            ['Rich Curries','Rogan Josh, Kadhai Paneer, Shahi Paneer, Mutton Korma — slow-cooked perfection.','fas fa-bowl-food'],
            ['Breads & Rice','Naan, Kulcha, Jeera Rice, Biryani — the perfect accompaniments.','fas fa-bread-slice'],
            ['Thali Platters','Complete meal platters with dal, curry, bread, rice, raita, and dessert.','fas fa-utensils'],
            ['Desserts','Phirni, Gulab Jamun, Rabri — traditional North Indian sweets.','fas fa-cookie'],
        ],
        'stats' => [['100+','Year Legacy'],['50+','Dishes'],['#1','Butter Chicken'],['4.7★','Rating']],
        'usp' => 'The Moti Mahal Legacy',
        'usp_items' => [
            ['fas fa-crown','Heritage Brand','A century-old legacy that invented India\'s most famous dishes.'],
            ['fas fa-fire','Live Tandoor','Traditional clay oven cooking right before your eyes.'],
            ['fas fa-scroll','Original Recipes','Authentic recipes passed down through generations.'],
            ['fas fa-award','Global Recognition','Recognized worldwide as the birthplace of Butter Chicken.'],
        ],
    ],
    'old-delhi' => [
        'name' => 'Old Delhi', 'tagline' => 'The Soul of Purani Dilli on Your Plate',
        'color' => '#795548', 'icon' => 'fas fa-mosque', 'image' => 'old-delhi-main.png',
        'logo' => 'old-delhi.png',
        'desc' => 'Old Delhi brings the iconic flavours of Chandni Chowk and Jama Masjid to your table. From legendary kebabs and nihari to paranthas and street-side chaats, every dish is a tribute to the culinary soul of Purani Dilli.',
        'story' => 'The narrow lanes of Old Delhi are home to some of India\'s most storied food traditions. Our brand captures that essence — the smoky aroma of charcoal grills, the sizzle of tawa paranthas, the rich depth of slow-cooked nihari. Every recipe is inspired by the legendary food stalls that have been serving Delhi for centuries.',
        'features' => ['Legendary Kebabs','Nihari & Nahari','Tawa Paranthas','Mughlai Biryani','Street-Style Chaat','Roomali Roti','Sheermal & Bakarkhani','Old Delhi Desserts'],
        'highlights' => ['Recipes inspired by Chandni Chowk legends','Slow-cooked overnight specialties','Authentic charcoal grill cooking','Heritage Mughlai flavour profiles'],
        'menu_categories' => [
            ['Kebab Counter','Seekh Kebab, Galouti Kebab, Kakori Kebab, Shammi Kebab — melt-in-mouth perfection.','fas fa-drumstick-bite'],
            ['Nihari & Curries','Overnight slow-cooked Nihari, Paya, Korma — rich, deeply flavoured stews.','fas fa-bowl-food'],
            ['Parantha Station','Aloo, Gobhi, Paneer, Lachha — crispy, flaky, and loaded with filling.','fas fa-bread-slice'],
            ['Biryani Pot','Authentic Old Delhi-style biryani with aromatic spices and tender meat.','fas fa-fire'],
            ['Street Chaat','Gol Gappa, Aloo Tikki, Dahi Bhalla, Papdi Chaat — tangy and irresistible.','fas fa-lemon'],
            ['Meetha','Jalebi, Rabri, Shahi Tukda, Kulfi Falooda — sweet endings, Old Delhi style.','fas fa-cookie'],
        ],
        'stats' => [['40+','Dishes'],['100%','Authentic'],['Old Delhi','Inspired'],['4.6★','Rating']],
        'usp' => 'The Old Delhi Difference',
        'usp_items' => [
            ['fas fa-mosque','Heritage Cuisine','Inspired by the legendary food lanes of Chandni Chowk and Jama Masjid.'],
            ['fas fa-clock','Slow Cooked','Nihari and stews slow-cooked overnight for unmatched depth of flavour.'],
            ['fas fa-fire-flame-curved','Charcoal Grill','Authentic charcoal-grilled kebabs for that signature smoky taste.'],
            ['fas fa-mortar-pestle','Spice Mastery','Hand-ground spice blends using traditional Old Delhi recipes.'],
        ],
    ],
    'saanwara' => [
        'name' => 'Saanwara', 'tagline' => 'Pure Vegetarian — Divine Flavours',
        'color' => '#FF6F00', 'icon' => 'fas fa-om', 'image' => 'saanwara-main.png',
        'logo' => 'saanwara.jpg',
        'desc' => 'Saanwara is a pure vegetarian brand celebrating India\'s rich tradition of sattvic and vegetarian cuisine. From royal Rajasthani thalis to comforting dal-chawal, every dish is prepared with devotion, purity, and the finest vegetarian ingredients.',
        'story' => 'Rooted in the philosophy that vegetarian food can be as rich, diverse, and satisfying as any cuisine, Saanwara offers a menu that spans India\'s vegetarian heritage. Our chefs specialize in Rajasthani, Gujarati, and Marwari cuisines, creating dishes that are both nourishing and indulgent.',
        'features' => ['100% Pure Vegetarian','Rajasthani Thali','Gujarati Specials','Fresh Sweets Counter','No Onion No Garlic Options','Jain-Friendly Menu','Traditional Recipes','Festival Specials'],
        'highlights' => ['100% pure vegetarian kitchen','Jain-friendly options available','Traditional recipes from Rajasthan & Gujarat','Festival and seasonal special menus'],
        'menu_categories' => [
            ['Royal Thalis','Complete Rajasthani and Gujarati thali platters with multiple courses.','fas fa-utensils'],
            ['Main Course','Paneer specialties, Dal Bati Churma, Gatte ki Sabzi, and more.','fas fa-bowl-food'],
            ['Breads & Rice','Bajra Roti, Missi Roti, Jeera Rice, Pulao — traditional Indian breads.','fas fa-bread-slice'],
            ['Chaat & Snacks','Kachori, Samosa, Dhokla, Khandvi — savory vegetarian snacks.','fas fa-cookie'],
            ['Sweet Counter','Ghevar, Malpua, Rasgulla, Gulab Jamun — traditional Indian sweets.','fas fa-candy-cane'],
            ['Beverages','Lassi, Chaas, Jaljeera, Masala Chai — refreshing traditional drinks.','fas fa-glass-water'],
        ],
        'stats' => [['100%','Vegetarian'],['35+','Dishes'],['Jain','Friendly'],['4.7★','Rating']],
        'usp' => 'The Saanwara Promise',
        'usp_items' => [
            ['fas fa-leaf','Pure Veg','100% vegetarian kitchen with zero cross-contamination.'],
            ['fas fa-om','Sattvic Options','No onion, no garlic options for Jain and sattvic diet followers.'],
            ['fas fa-crown','Royal Recipes','Authentic Rajasthani and Gujarati heritage recipes.'],
            ['fas fa-heart','Made with Love','Each dish prepared with devotion and the finest ingredients.'],
        ],
    ],
    'chicago-pizza' => [
        'name' => 'Chicago Pizza', 'tagline' => 'Deep Dish. Bold Flavour. Pure Indulgence.',
        'color' => '#D32F2F', 'icon' => 'fas fa-pizza-slice', 'image' => 'chicago-pizza-main.png',
        'logo' => 'chicago-pizza.png',
        'desc' => 'Chicago Pizza brings the iconic American deep-dish pizza experience to India. With thick, buttery crusts loaded with layers of mozzarella and chunky tomato sauce, every slice is a hearty, cheesy indulgence.',
        'story' => 'Inspired by the legendary pizzerias of Chicago\'s Windy City, we\'ve perfected the art of deep-dish pizza for the Indian palate. Our dough is pressed into deep pans, layered with generous amounts of cheese, premium toppings, and finished with our signature chunky tomato sauce — baked until golden and bubbling.',
        'features' => ['Deep Dish Originals','Stuffed Crust Options','Thin Crust Range','Garlic Bread & Wings','Loaded Cheese Fries','Pasta Collection','Combo Meals','Premium Ingredients'],
        'highlights' => ['Signature deep-dish pizza with thick buttery crust','Generous cheese layering with premium mozzarella','Both American and Indian fusion flavour options','Freshly baked to order — never pre-made'],
        'menu_categories' => [
            ['Deep Dish Classics','The Chicago Original, Meat Lovers, Veggie Supreme — thick, loaded, legendary.','fas fa-pizza-slice'],
            ['Stuffed Crust','Cheese-stuffed crust pizzas with premium fillings and toppings.','fas fa-cheese'],
            ['Thin Crust','Crispy thin-crust options for those who prefer a lighter bite.','fas fa-circle'],
            ['Sides','Garlic Bread, Cheesy Fries, Onion Rings, Chicken Wings.','fas fa-french-fries'],
            ['Pasta','Penne Arrabiata, Alfredo, Mac & Cheese, Lasagna.','fas fa-bowl-food'],
            ['Combos','Value combos with pizza, sides, and beverages.','fas fa-tags'],
        ],
        'stats' => [['30+','Pizza Varieties'],['Deep Dish','Specialty'],['100%','Premium'],['4.6★','Rating']],
        'usp' => 'The Chicago Pizza Edge',
        'usp_items' => [
            ['fas fa-pizza-slice','Deep Dish Masters','Authentic deep-dish pizza with thick, buttery, golden crust.'],
            ['fas fa-cheese','Loaded Cheese','Generous layers of premium mozzarella in every pizza.'],
            ['fas fa-fire','Fresh Baked','Every pizza baked fresh to order — never sitting on a shelf.'],
            ['fas fa-star','Bold Flavours','Indian fusion and international toppings for every taste.'],
        ],
    ],
    'fat-tiger' => [
        'name' => 'Fat Tiger', 'tagline' => 'Bold Asian Street Food & Bubble Tea',
        'color' => '#E65100', 'icon' => 'fas fa-dragon', 'image' => 'fat-tiger-main.png',
        'logo' => 'fat-tiger.png',
        'desc' => 'Fat Tiger is a bold Pan-Asian brand serving up street-style Asian cuisine with generous portions and explosive flavours. From loaded rice bowls and fiery noodles to signature bubble teas — it\'s Asian food with attitude.',
        'story' => 'Fat Tiger was born from a love for Asian street food culture — the bustling night markets of Bangkok, the dumpling stalls of Hong Kong, the ramen alleys of Tokyo. We bring that energy and those bold flavours to our food court, with a menu designed for the adventurous eater who loves big, bold, unapologetic flavours.',
        'features' => ['Loaded Rice Bowls','Fiery Noodles','Signature Bubble Tea','Dim Sum & Baos','Asian Wraps','Sushi Rolls','Live Wok Station','Vegan Options'],
        'highlights' => ['Bold, street-style Asian flavours','Signature bubble tea with real tapioca','Generous, loaded portions','Fresh wok-tossed dishes daily'],
        'menu_categories' => [
            ['Rice Bowls','Teriyaki, Kung Pao, Thai Basil, Korean BBQ — loaded and satisfying.','fas fa-bowl-rice'],
            ['Noodle Bar','Hakka Noodles, Pad Thai, Ramen, Dan Dan — fiery and flavourful.','fas fa-utensils'],
            ['Dim Sum & Baos','Steamed, fried, and crystal dumplings with fluffy bao buns.','fas fa-cookie'],
            ['Bubble Tea','Classic, taro, matcha, brown sugar — with real tapioca pearls.','fas fa-mug-hot'],
            ['Sushi & Rolls','California, Spicy Tuna, Veggie, Dragon rolls.','fas fa-fish'],
            ['Asian Wraps','Spring rolls, rice paper rolls, lettuce wraps.','fas fa-burrito'],
        ],
        'stats' => [['45+','Dishes'],['5','Asian Cuisines'],['#1','Bubble Tea'],['4.5★','Rating']],
        'usp' => 'Why Fat Tiger Stands Out',
        'usp_items' => [
            ['fas fa-dragon','Bold & Unapologetic','Big flavours, generous portions, street-food attitude.'],
            ['fas fa-mug-hot','Bubble Tea Kings','Signature bubble teas with real tapioca pearls and fresh ingredients.'],
            ['fas fa-fire-flame-curved','Wok Hei','High-heat wok cooking for authentic smoky Asian flavour.'],
            ['fas fa-globe-asia','Pan-Asian','Chinese, Thai, Japanese, Korean, Vietnamese — all under one roof.'],
        ],
    ],
    'dimsum-box' => [
        'name' => 'Dimsum Box', 'tagline' => 'Steamed. Fried. Irresistible.',
        'color' => '#00897B', 'icon' => 'fas fa-box', 'image' => 'dimsum-box-main.png',
        'logo' => 'dimsum-box.png',
        'desc' => 'Dimsum Box specializes in premium handcrafted dim sum, momos, and dumplings. From delicate steamed crystal har gow to crispy fried wontons — every piece is a bite-sized masterpiece.',
        'story' => 'Dim sum is one of the world\'s great culinary traditions — tiny parcels of perfection, each one handcrafted with precision. At Dimsum Box, we honour that tradition while adding exciting new flavours and fillings. Our dim sum chefs fold, pleat, and steam each piece to order, ensuring unmatched freshness.',
        'features' => ['Handcrafted Dim Sum','Steamed & Fried Momos','Crystal Dumplings','Bao Buns','Wonton Soups','Pan-Fried Gyoza','Dipping Sauce Bar','Combo Boxes'],
        'highlights' => ['Each piece handcrafted to order','Both steamed and fried options','Premium fillings and crystal wrappers','Authentic dipping sauce selection'],
        'menu_categories' => [
            ['Steamed Classics','Har Gow, Siu Mai, Crystal Dumplings, Veg Dim Sum.','fas fa-cloud'],
            ['Fried Selection','Fried Wontons, Pan-Fried Gyoza, Crispy Spring Rolls.','fas fa-fire'],
            ['Momo Station','Classic, Tandoori, Afghani, Cheese, Kurkure Momos.','fas fa-circle'],
            ['Bao Buns','Fluffy steamed buns with BBQ, Paneer, and Mushroom fillings.','fas fa-bread-slice'],
            ['Soups','Wonton Soup, Hot & Sour, Tom Yum, Clear Broth.','fas fa-mug-hot'],
            ['Combo Boxes','Curated boxes with assorted dim sum, sauce, and sides.','fas fa-box'],
        ],
        'stats' => [['30+','Varieties'],['100%','Handcrafted'],['Fresh','To Order'],['4.7★','Rating']],
        'usp' => 'The Dimsum Box Craft',
        'usp_items' => [
            ['fas fa-hand-sparkles','Handcrafted','Every single piece folded and pleated by hand for perfection.'],
            ['fas fa-cloud','Steam Fresh','Steamed to order — never reheated, never pre-made.'],
            ['fas fa-palette','Variety','30+ varieties from classic Chinese to fusion Indian dim sum.'],
            ['fas fa-droplet','Sauce Bar','Curated selection of authentic Asian dipping sauces.'],
        ],
    ],
    'advik-kerala-express' => [
        'name' => 'Advik Kerala Express', 'tagline' => 'Authentic South Indian — God\'s Own Kitchen',
        'color' => '#1B5E20', 'icon' => 'fas fa-leaf', 'image' => 'advik-kerala-express-main.png',
        'logo' => 'advik.jpg',
        'desc' => 'Advik Kerala Express brings the authentic flavours of Kerala — God\'s Own Country — to your plate. From fluffy appams and crispy dosas to rich coconut curries and traditional banana leaf meals, every dish celebrates South Indian culinary heritage.',
        'story' => 'Kerala cuisine is one of India\'s most distinctive — shaped by the Malabar coast, rich in coconut, spices, and seafood traditions. Advik Kerala Express captures this essence with recipes sourced directly from Kerala\'s home kitchens, using traditional techniques like stone grinding and slow coconut extraction.',
        'features' => ['Traditional Banana Leaf Meals','Crispy Dosas & Idlis','Kerala Fish Curry','Appam & Stew','Malabar Biryani','Coconut-Based Curries','Filter Coffee','Traditional Payasam'],
        'highlights' => ['Authentic recipes from Kerala home kitchens','Traditional stone-ground batters','Fresh coconut milk extracted daily','Banana leaf service for special meals'],
        'menu_categories' => [
            ['Kerala Meals','Traditional banana leaf meals with rice, sambar, rasam, avial, thoran, and payasam.','fas fa-leaf'],
            ['Dosa & Idli','Masala Dosa, Ghee Roast, Rava Idli, Medu Vada — South Indian breakfast staples.','fas fa-circle'],
            ['Appam & Stew','Lacy Kerala appam with vegetable stew, egg curry, and chicken stew.','fas fa-bread-slice'],
            ['Kerala Curries','Fish Curry, Prawn Masala, Avial, Olan — rich coconut-based preparations.','fas fa-fish'],
            ['Malabar Specials','Malabar Biryani, Porotta & Beef, Pathiri — Malabar coast delicacies.','fas fa-fire'],
            ['Beverages & Sweets','Filter Coffee, Payasam, Banana Fritters, Unniyappam.','fas fa-mug-hot'],
        ],
        'stats' => [['45+','Dishes'],['Kerala','Authentic'],['100%','Traditional'],['4.8★','Rating']],
        'usp' => 'The Advik Kerala Express Experience',
        'usp_items' => [
            ['fas fa-leaf','God\'s Own Kitchen','Authentic recipes from the kitchens of Kerala, India\'s spice capital.'],
            ['fas fa-mortar-pestle','Stone Ground','Traditional stone-ground batters for perfect dosas and idlis.'],
            ['fas fa-coconut','Fresh Coconut','Coconut milk and oil extracted fresh daily — never packaged.'],
            ['fas fa-seedling','Spice Heritage','Premium Malabar spices — cardamom, pepper, cloves, cinnamon.'],
        ],
    ],
    'adhira-appa' => [
        'name' => 'Adhira & Appa Coffee', 'tagline' => 'Where Coffee Meets Culture — Authentic South Indian Filter Coffee & Fusion Cafe',
        'color' => '#4E342E', 'icon' => 'fas fa-mug-hot', 'image' => 'adhira-appa-premium.png',
        'logo' => 'adhira_appa.avif',
        'desc' => 'Adhira & Appa Coffee is a premium South Indian filter coffee and fusion cafe brand, part of the EBG Group. It preserves India\'s rich coffee heritage while creating modern spaces for community and conversation, with outlets across Kochi, Nagpur, Chandigarh, Nashik, and Hyderabad.',
        'story' => 'Born from a passion to revive India\'s centuries-old filter coffee culture, Adhira & Appa Coffee sources high-quality beans from the lush plantations of Kerala, Karnataka, and Tamil Nadu. Every cup is brewed using traditional filter methods passed down through generations. Beyond coffee, the brand has pioneered a fusion menu that blends South Indian heritage with modern culinary innovation — think dosa tacos, medu vada waffles, and artisanal snacks that surprise and delight.',
        'features' => ['South Indian Filter Coffee','Dosa Tacos','Medu Vada Waffles','Artisanal Snacks','Palak Paneer Ravioli','Cold Brew Specials','Fusion Platters','Heritage Tiffin Combos'],
        'highlights' => ['Premium beans sourced from Kerala, Karnataka & Tamil Nadu plantations','Part of the EBG Group — a leading Indian conglomerate','Expanding to 100+ stores across India','Unique fusion menu blending tradition with innovation'],
        'menu_categories' => [
            ['Filter Coffee','Classic South Indian filter coffee, strong decoction, kaapi variants — brewed the traditional way.','fas fa-mug-hot'],
            ['Fusion Specials','Dosa Tacos, Medu Vada Waffles, Masala Fries — heritage flavours meet modern presentation.','fas fa-utensils'],
            ['South Indian Classics','Dosa, Idli, Vada, Upma — time-honoured recipes with premium ingredients.','fas fa-bowl-food'],
            ['Cold Brews & Iced','Cold Brew Coffee, Iced Filter Kaapi, Coffee Smoothies — for the modern palate.','fas fa-glass-water'],
            ['Artisanal Snacks','Banana Chips, Murukku, Adhirasam, Kozhukattai — curated snack platters.','fas fa-cookie'],
            ['Beverages','Sulaimani Tea, Jaggery Coffee, Fresh Lime Soda, Buttermilk.','fas fa-glass-citrus'],
        ],
        'stats' => [['5+','Cities'],['100+','Stores Planned'],['100%','Authentic'],['4.7★','Rating']],
        'usp' => 'The Adhira & Appa Experience',
        'usp_items' => [
            ['fas fa-mug-hot','Heritage Brewing','Traditional South Indian filter coffee using age-old decoction methods.'],
            ['fas fa-mountain','Plantation Sourced','Premium beans from Kerala, Karnataka & Tamil Nadu\'s finest estates.'],
            ['fas fa-lightbulb','Fusion Innovation','Dosa tacos, vada waffles — where heritage meets modern creativity.'],
            ['fas fa-store','Community Spaces','Warm, inviting cafes designed for conversation and connection.'],
        ],
    ],
    'tandoori-hut' => [
        'name' => 'Tandoori Hut', 'tagline' => 'Live Fire. Smoky Flavours. Pure Tandoor.',
        'color' => '#BF360C', 'icon' => 'fas fa-fire-burner', 'image' => 'tandoori-hut-main.png',
        'logo' => 'tandori-hut.jpg',
        'desc' => 'Tandoori Hut is dedicated entirely to the art of tandoor cooking — live clay oven grilling that produces smoky, charred, juicy kebabs, tikkas, and breads. A premium tandoor-focused brand for the true kebab lover.',
        'story' => 'The tandoor is ancient India\'s greatest culinary innovation — a cylindrical clay oven that reaches extreme temperatures, imparting a unique smoky char and juicy tenderness to everything it cooks. Tandoori Hut puts this magnificent tradition front and centre, with a live tandoor station where guests can watch master kebab-makers at work.',
        'features' => ['Live Tandoor Station','Seekh Kebabs','Chicken Tikka','Paneer Tikka','Tandoori Roti & Naan','Malai & Reshmi Kebabs','Fish Tikka','Kebab Platters'],
        'highlights' => ['Live clay oven tandoor cooking','Marinated for 8+ hours for maximum flavour','Traditional charcoal-fired tandoor','Master kebab-makers with years of expertise'],
        'menu_categories' => [
            ['Chicken Kebabs','Tandoori Chicken, Malai Tikka, Reshmi Kebab, Hariyali Tikka.','fas fa-drumstick-bite'],
            ['Seekh Kebabs','Chicken Seekh, Mutton Seekh, Paneer Seekh — minced and grilled.','fas fa-fire'],
            ['Vegetarian','Paneer Tikka, Mushroom Tikka, Soya Chaap, Tandoori Aloo.','fas fa-leaf'],
            ['Fish & Seafood','Fish Tikka, Tandoori Prawns, Amritsari Fish.','fas fa-fish'],
            ['Breads','Naan, Butter Naan, Garlic Naan, Tandoori Roti, Laccha Parantha.','fas fa-bread-slice'],
            ['Kebab Platters','Mixed kebab platters for sharing — the ultimate tandoor experience.','fas fa-plate-wheat'],
        ],
        'stats' => [['25+','Kebab Varieties'],['Live','Tandoor'],['8hr+','Marination'],['4.7★','Rating']],
        'usp' => 'The Tandoori Hut Fire',
        'usp_items' => [
            ['fas fa-fire','Charcoal Tandoor','Authentic charcoal-fired clay oven for genuine smoky flavour.'],
            ['fas fa-clock','8-Hour Marinade','Every kebab marinated for a minimum of 8 hours.'],
            ['fas fa-eye','Live Station','Watch the magic unfold at our open tandoor station.'],
            ['fas fa-award','Master Craft','Kebab masters with decades of traditional tandoor expertise.'],
        ],
    ],
    'city-veda-pav-chai' => [
        'name' => 'City Veda Pav & Chai', 'tagline' => 'Mumbai\'s Favourite — Vada Pav & Cutting Chai',
        'color' => '#F57F17', 'icon' => 'fas fa-mug-saucer', 'image' => 'city-veda-main.png',
        'logo' => 'city_vada_pav.jpg',
        'desc' => 'City Veda Pav & Chai is a tribute to Mumbai\'s iconic street food culture — the legendary Vada Pav and the ubiquitous cutting chai. Elevated from street-side to premium, every bite and sip captures the spirit of Mumbai.',
        'story' => 'In Mumbai, Vada Pav is not just food — it\'s an emotion. And cutting chai is not just tea — it\'s a way of life. City Veda takes these beloved street classics and elevates them with premium ingredients, consistent quality, and a modern presentation, while keeping the authentic soul intact.',
        'features' => ['Classic Vada Pav','Special Schezwan Pav','Cutting Chai','Masala Chai','Samosa Pav','Dabeli','Misal Pav','Bhaji Pav'],
        'highlights' => ['Authentic Mumbai-style Vada Pav','Fresh cutting chai throughout the day','Multiple pav varieties and chutneys','Premium ingredients, street-food soul'],
        'menu_categories' => [
            ['Vada Pav Range','Classic, Cheese, Schezwan, Jain, Tandoori — Mumbai\'s king of street food.','fas fa-burger'],
            ['Pav Specials','Samosa Pav, Dabeli, Bhaji Pav, Misal Pav — the pav family.','fas fa-bread-slice'],
            ['Chai Menu','Cutting Chai, Masala Chai, Ginger Chai, Sulaimani, Irani Chai.','fas fa-mug-saucer'],
            ['Snacks','Samosa, Kachori, Vada, Bhajiya — crispy fried companions.','fas fa-cookie'],
            ['Combos','Pav + Chai combos — the perfect pairing at great value.','fas fa-tags'],
            ['Specials','Seasonal and festival specials from Mumbai\'s street food culture.','fas fa-star'],
        ],
        'stats' => [['20+','Varieties'],['Mumbai','Style'],['All Day','Chai'],['4.5★','Rating']],
        'usp' => 'The City Veda Experience',
        'usp_items' => [
            ['fas fa-burger','Perfect Vada Pav','Crispy vada, fresh pav, signature garlic & tamarind chutneys.'],
            ['fas fa-mug-saucer','Cutting Chai','Authentic Mumbai cutting chai — strong, sweet, perfectly brewed.'],
            ['fas fa-heart','Mumbai Soul','Street-food authenticity with premium, hygienic execution.'],
            ['fas fa-bolt','Quick Serve','Fast, fresh, and affordable — just like Mumbai\'s best stalls.'],
        ],
    ],
    'sub-91-india' => [
        'name' => 'Sub 91 India', 'tagline' => 'India\'s Own Gourmet Submarine Sandwich',
        'color' => '#2E7D32', 'icon' => 'fas fa-hotdog', 'image' => 'sub-91-main.png',
        'logo' => 'sub91.png',
        'desc' => 'Sub 91 India brings gourmet submarine sandwiches with an Indian twist. Freshly baked artisan breads loaded with premium fillings, house-made sauces, and bold Indian-inspired flavours that make every sub a meal to remember.',
        'story' => 'Why should subs always taste American or Italian? Sub 91 India reimagines the submarine sandwich for the Indian palate — tandoori chicken subs, paneer tikka subs, keema subs, and more. Paired with our signature Indian-inspired sauces like mint mayo, achari aioli, and butter chicken drizzle.',
        'features' => ['Freshly Baked Bread','Indian Fusion Subs','Classic International','Premium Fillings','House-Made Sauces','Toasted & Fresh Options','Meal Combos','Customizable'],
        'highlights' => ['Bread baked fresh in-house daily','Unique Indian-fusion flavour combinations','7 house-made sauces including mint mayo','Generous premium fillings in every sub'],
        'menu_categories' => [
            ['Indian Fusion','Tandoori Chicken, Paneer Tikka, Keema, Butter Chicken Sub.','fas fa-pepper-hot'],
            ['Classic Range','Italian BMT, Turkey & Ham, Veggie Delight, Tuna Melt.','fas fa-hotdog'],
            ['Premium Subs','Grilled Chicken Pesto, Philly Cheesesteak, BBQ Pulled Chicken.','fas fa-crown'],
            ['Wraps','Tortilla wraps with all your favourite sub fillings.','fas fa-burrito'],
            ['Sides','Cookies, Chips, Soup of the Day, Coleslaw.','fas fa-cookie'],
            ['Combos','Sub + Side + Drink combos for great value meals.','fas fa-tags'],
        ],
        'stats' => [['25+','Sub Varieties'],['7','Sauces'],['Fresh','Baked'],['4.6★','Rating']],
        'usp' => 'The Sub 91 Difference',
        'usp_items' => [
            ['fas fa-bread-slice','Fresh Bread','Artisan bread baked fresh in-house every single day.'],
            ['fas fa-pepper-hot','Indian Fusion','Unique Indian-inspired subs you won\'t find anywhere else.'],
            ['fas fa-flask','Sauce Lab','7 house-made sauces from mint mayo to achari aioli.'],
            ['fas fa-ruler','Generous Portions','Loaded with premium fillings — no skimping, ever.'],
        ],
    ],
    'juice-guys' => [
        'name' => 'Juice Guys', 'tagline' => 'Fresh Pressed. Real Fruit. Zero Compromise.',
        'color' => '#43A047', 'icon' => 'fas fa-blender', 'image' => 'juice-guys-main.png',
        'logo' => 'juice-guys.png',
        'desc' => 'Juice Guys is a fresh juice and smoothie bar dedicated to 100% real fruit beverages with zero added sugar, no preservatives, and no artificial anything. Just pure, fresh, vibrant juices and smoothies.',
        'story' => 'In a world of packaged drinks and artificial flavours, Juice Guys is a breath of fresh air — literally. Every juice is pressed to order from fresh, seasonal fruits. Every smoothie is blended with real ingredients. We believe that if nature made it perfect, we shouldn\'t mess with it.',
        'features' => ['Cold-Pressed Juices','Fresh Smoothies','Acai Bowls','Detox Shots','Fruit Bowls','Milkshakes','No Added Sugar','100% Real Fruit'],
        'highlights' => ['Every juice pressed fresh to order','Zero added sugar or artificial flavours','Seasonal fruit specials rotate regularly','Cold-pressed for maximum nutrients'],
        'menu_categories' => [
            ['Fresh Juices','Orange, Watermelon, Pineapple, Apple, Carrot — pressed to order.','fas fa-glass-water'],
            ['Smoothies','Mango, Berry, Banana, Green Detox, Tropical — thick and creamy.','fas fa-blender'],
            ['Detox & Wellness','Wheatgrass, Amla, ABC, Green Cleanse — immunity boosters.','fas fa-heart-pulse'],
            ['Smoothie Bowls','Acai, Pitaya, Mango, Mixed Berry — topped with granola and fruits.','fas fa-bowl-food'],
            ['Milkshakes','Classic, Oreo, Nutella, Strawberry, Mango — thick and indulgent.','fas fa-glass-whiskey'],
            ['Seasonal Specials','Sugarcane, Bel Sharbat, Aam Panna — rotating seasonal drinks.','fas fa-sun'],
        ],
        'stats' => [['30+','Varieties'],['100%','Real Fruit'],['Zero','Added Sugar'],['4.8★','Rating']],
        'usp' => 'The Juice Guys Promise',
        'usp_items' => [
            ['fas fa-lemon','100% Real','Every drink made from real, whole fruits — nothing artificial.'],
            ['fas fa-ban','Zero Sugar','No added sugar, no syrups, no sweeteners — just natural sweetness.'],
            ['fas fa-clock','Fresh Pressed','Every juice pressed to order — maximum freshness and nutrients.'],
            ['fas fa-seedling','Seasonal','We celebrate seasonal fruits with rotating special menus.'],
        ],
    ],
    'indo-kulfi' => [
        'name' => 'Indo Kulfi', 'tagline' => 'India\'s Royal Frozen Dessert — Reimagined',
        'color' => '#6A1B9A', 'icon' => 'fas fa-candy-cane', 'image' => 'indo-kulfi-main.png',
        'logo' => 'indokulfi.jpg',
        'desc' => 'Indo Kulfi celebrates India\'s original frozen dessert — the rich, dense, creamy kulfi. Slow-cooked milk, infused with saffron, pistachios, and cardamom, frozen into a regal indulgence that predates ice cream by centuries.',
        'story' => 'Long before ice cream arrived in India, there was kulfi — dense, creamy, and intensely flavourful. Made by slow-cooking milk for hours until it reduces to a thick, rich base, then infused with nuts, saffron, and spices. Indo Kulfi honours this Mughal-era tradition with authentic matka kulfi, kulfi falooda, and creative modern twists.',
        'features' => ['Matka Kulfi','Kulfi Falooda','Stick Kulfi','Kulfi Sandwich','Multiple Flavours','Traditional Process','No Artificial Colours','Party Packs'],
        'highlights' => ['Milk slow-cooked for hours for rich density','Authentic matka (earthen pot) freezing','Premium Kashmiri saffron and Afghani nuts','Traditional recipes with no artificial additives'],
        'menu_categories' => [
            ['Matka Kulfi','Kesar Pista, Malai, Mango, Rose — served in traditional earthen pots.','fas fa-jar'],
            ['Kulfi Falooda','Kulfi with falooda noodles, basil seeds, rose syrup, and nuts.','fas fa-glass-whiskey'],
            ['Stick Kulfi','Convenient stick format — Chocolate, Paan, Litchi, Coconut.','fas fa-candy-cane'],
            ['Kulfi Sandwich','Kulfi slices between wafer biscuits — a delightful crunch.','fas fa-cookie'],
            ['Special Creations','Kulfi Sundae, Kulfi Shake, Kulfi with Jalebi, Rabri Kulfi.','fas fa-star'],
            ['Party Packs','Bulk kulfi packs for events, parties, and celebrations.','fas fa-box'],
        ],
        'stats' => [['15+','Flavours'],['100%','Traditional'],['Slow','Cooked'],['4.7★','Rating']],
        'usp' => 'The Indo Kulfi Heritage',
        'usp_items' => [
            ['fas fa-clock','Slow Cooked','Milk reduced for hours to achieve the signature dense, creamy texture.'],
            ['fas fa-jar','Matka Tradition','Frozen in traditional earthen pots for authentic taste and cooling.'],
            ['fas fa-gem','Premium Nuts','Real Kashmiri saffron, Afghani pistachios, and premium cardamom.'],
            ['fas fa-ban','100% Natural','No artificial colours, flavours, or preservatives — ever.'],
        ],
    ],
    'belgian-xpress-waffle' => [
        'name' => 'The Belgian Xpress Waffle', 'tagline' => 'Authentic Belgian Waffles — Express Style',
        'color' => '#4527A0', 'icon' => 'fas fa-stroopwafel', 'image' => 'belgian-xpress-waffle-main.png',
        'logo' => 'the belgian_Waffle.webp',
        'desc' => 'The Belgian Xpress Waffle brings the golden, crispy perfection of authentic Belgian waffles to Mahla food courts. Made with imported Belgian waffle mix, topped with premium chocolates, fresh fruits, and artisan sauces.',
        'story' => 'Belgium is the undisputed home of the waffle — and The Belgian Xpress brings that tradition to India. Our waffles are made with authentic Belgian batter, pressed in professional Belgian waffle irons, and served hot with an array of premium toppings from Nutella and Belgian chocolate to fresh berries and whipped cream.',
        'features' => ['Authentic Belgian Recipe','Premium Toppings','Belgian Chocolate','Fresh Fruits','Waffle Sandwiches','Bubble Waffles','Milkshake Pairing','Live Station'],
        'highlights' => ['Imported Belgian waffle mix for authentic taste','Professional Belgian waffle irons','Premium Belgian chocolate and Nutella','Made fresh to order on live station'],
        'menu_categories' => [
            ['Classic Waffles','Plain, Sugar, Butter, Cinnamon — simple Belgian perfection.','fas fa-stroopwafel'],
            ['Chocolate Loaded','Nutella, Belgian Dark, White Chocolate, Oreo — for chocoholics.','fas fa-candy-cane'],
            ['Fruit Fresh','Strawberry, Banana, Mixed Berry, Mango — with whipped cream.','fas fa-lemon'],
            ['Bubble Waffles','Hong Kong-style egg waffles with creative fillings and toppings.','fas fa-circle'],
            ['Waffle Sandwiches','Savoury waffles with cheese, chicken, and vegetables.','fas fa-burger'],
            ['Beverages','Hot Chocolate, Coffee, Milkshakes — perfect waffle companions.','fas fa-mug-hot'],
        ],
        'stats' => [['20+','Varieties'],['Belgian','Authentic'],['Fresh','To Order'],['4.8★','Rating']],
        'usp' => 'The Belgian Xpress Promise',
        'usp_items' => [
            ['fas fa-stroopwafel','Authentic Recipe','Imported Belgian waffle mix for the real deal.'],
            ['fas fa-candy-cane','Premium Chocolate','Real Belgian chocolate — Callebaut and Nutella.'],
            ['fas fa-clock','Made Fresh','Every waffle pressed fresh to order — hot and crispy.'],
            ['fas fa-palette','Creative Toppings','From classic to creative — endless topping combinations.'],
        ],
    ],
];

$brand = $allBrands[$slug] ?? null;
if (!$brand) { header('Location: brands.php'); exit; }

$currentPage = 'brands';
$pageTitle = $brand['name'] . ' — Mahla Hospitality';
$pageDesc = $brand['desc'];
require_once 'includes/header.php';
?>

<!-- Brand Hero -->
<section class="inner-hero relative" style="background: linear-gradient(135deg, #0A1628 0%, #1B2A4A 40%, <?= $brand['color'] ?>99 100%);">
    <div class="inner-hero-shapes"><div class="shape-1"></div><div class="shape-2"></div><div class="shape-3"></div></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <nav class="flex items-center gap-2 text-sm mb-6 font-accent">
            <a href="index.php" class="text-gold hover:text-gold-300 transition-colors">Home</a>
            <i class="fas fa-chevron-right text-white/30 text-[10px]"></i>
            <a href="brands.php" class="text-gold hover:text-gold-300 transition-colors">Brands</a>
            <i class="fas fa-chevron-right text-white/30 text-[10px]"></i>
            <span class="text-white/50"><?= $brand['name'] ?></span>
        </nav>
        <div class="flex items-center gap-4 mb-4">
            <?php if (!empty($brand['logo'])): ?>
            <img src="assets/images/brands/<?= $brand['logo'] ?>" alt="<?= $brand['name'] ?> Logo" class="w-16 h-16 rounded-2xl object-contain shadow-xl bg-white/10 backdrop-blur-sm p-1">
            <?php else: ?>
            <div class="w-16 h-16 rounded-2xl flex items-center justify-center text-white text-3xl shadow-xl" style="background: <?= $brand['color'] ?>;"><i class="<?= $brand['icon'] ?>"></i></div>
            <?php endif; ?>
            <div>
                <h1 class="font-heading text-3xl sm:text-4xl lg:text-5xl font-bold text-white"><?= $brand['name'] ?></h1>
                <p class="font-accent text-sm text-white/50 tracking-wider uppercase mt-1"><?= $brand['tagline'] ?></p>
            </div>
        </div>
        <!-- Quick Stats -->
        <div class="flex flex-wrap gap-4 mt-6">
            <?php foreach ($brand['stats'] as $st): ?>
            <div class="bg-white/10 backdrop-blur-md rounded-xl px-4 py-2.5 border border-white/10">
                <span class="font-accent text-xl font-bold text-white block leading-none"><?= $st[0] ?></span>
                <span class="text-white/50 text-[10px] font-accent uppercase tracking-wider"><?= $st[1] ?></span>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Brand Story -->
<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 lg:gap-20 items-center">
            <div class="gsap-reveal-left">
                <div class="rounded-2xl overflow-hidden shadow-2xl relative group">
                    <img src="assets/images/brands/<?= $brand['image'] ?>" alt="<?= $brand['name'] ?>" class="w-full h-[400px] lg:h-[480px] object-cover group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/40 to-transparent"></div>
                    <div class="absolute bottom-6 left-6 right-6 flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white shadow-xl" style="background: <?= $brand['color'] ?>;"><i class="<?= $brand['icon'] ?> text-lg"></i></div>
                        <div class="bg-white/90 backdrop-blur-sm px-4 py-2 rounded-full font-accent text-xs font-bold text-navy tracking-wider"><?= $brand['tagline'] ?></div>
                    </div>
                </div>
            </div>
            <div class="gsap-reveal-right">
                <div class="section-label font-accent text-xs font-semibold tracking-[4px] uppercase mb-3" style="color: <?= $brand['color'] ?>;">Our Story</div>
                <h2 class="font-heading text-3xl sm:text-4xl font-bold text-navy leading-tight mb-6">About <span style="color: <?= $brand['color'] ?>;"><?= $brand['name'] ?></span></h2>
                <p class="text-gray-500 leading-relaxed mb-4 text-[15px]"><?= $brand['desc'] ?></p>
                <p class="text-gray-500 leading-relaxed mb-6 text-[15px]"><?= $brand['story'] ?></p>
                <div class="grid grid-cols-2 gap-3">
                    <?php foreach ($brand['features'] as $feat): ?>
                    <div class="flex items-center gap-2"><span class="w-5 h-5 rounded-full flex items-center justify-center flex-shrink-0" style="background: <?= $brand['color'] ?>15;"><i class="fas fa-check text-[8px]" style="color: <?= $brand['color'] ?>;"></i></span><span class="text-sm text-navy font-medium"><?= $feat ?></span></div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- USP Section -->
<section class="py-16 lg:py-24 section-gradient-1">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14 gsap-reveal">
            <h2 class="font-heading text-3xl sm:text-4xl font-bold text-navy"><?= $brand['usp'] ?></h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6 gsap-stagger">
            <?php foreach ($brand['usp_items'] as $u): ?>
            <div class="gsap-child bg-white rounded-2xl p-6 shadow-sm border border-gray-50 hover:shadow-xl hover:-translate-y-3 transition-all duration-500 group text-center">
                <div class="w-14 h-14 rounded-xl flex items-center justify-center mx-auto mb-4 text-white text-lg shadow-lg group-hover:scale-110 transition-all feature-icon" style="background: <?= $brand['color'] ?>;"><i class="<?= $u[0] ?>"></i></div>
                <h5 class="font-heading text-base font-bold text-navy mb-2"><?= $u[1] ?></h5>
                <p class="text-gray-400 text-sm leading-relaxed"><?= $u[2] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Menu Categories -->
<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14 gsap-reveal">
            <div class="section-label font-accent text-xs font-semibold tracking-[4px] uppercase mb-3" style="color: <?= $brand['color'] ?>;">Menu</div>
            <h2 class="font-heading text-3xl sm:text-4xl font-bold text-navy">What We <span style="color: <?= $brand['color'] ?>;">Serve</span></h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6 gsap-stagger">
            <?php foreach ($brand['menu_categories'] as $mc): ?>
            <div class="gsap-child bg-gradient-to-br from-gray-50 to-white rounded-2xl p-6 border border-gray-100 hover:shadow-lg hover:-translate-y-2 transition-all duration-500 group">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white mb-4 shadow-lg group-hover:scale-110 transition-all feature-icon" style="background: <?= $brand['color'] ?>;"><i class="<?= $mc[2] ?>"></i></div>
                <h5 class="font-heading text-lg font-bold text-navy mb-2"><?= $mc[0] ?></h5>
                <p class="text-gray-400 text-sm leading-relaxed"><?= $mc[1] ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Highlights -->
<section class="py-16 lg:py-20 section-gradient-4 relative overflow-hidden">
    <div class="absolute top-0 right-0 w-[500px] h-[500px] rounded-full blur-[120px]" style="background: <?= $brand['color'] ?>10;"></div>
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-12 gsap-reveal">
            <h2 class="font-heading text-3xl font-bold text-white">The <span class="text-gradient-gold"><?= $brand['name'] ?></span> Experience</h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-5 gsap-stagger">
            <?php $hIcons = ['star','gem','fire','trophy']; foreach ($brand['highlights'] as $hi => $h): ?>
            <div class="gsap-child glass-card-dark rounded-2xl p-6 text-center hover:bg-white/10 hover:-translate-y-2 transition-all duration-500 group">
                <div class="w-12 h-12 rounded-xl flex items-center justify-center mx-auto mb-4 text-white text-lg group-hover:scale-110 transition-all feature-icon" style="background: <?= $brand['color'] ?>;"><i class="fas fa-<?= $hIcons[$hi] ?>"></i></div>
                <p class="text-white/70 text-sm font-medium leading-relaxed"><?= $h ?></p>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Gelato vs Ice Cream Comparison -->
<?php if (isset($brand['comparison'])): ?>
<section class="py-16 lg:py-24 relative" style="background-color: #fafbfc;">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-12 md:mb-16 gsap-reveal">
            <h2 class="font-heading text-3xl sm:text-4xl md:text-5xl font-bold mb-4" style="color: #00A0B0;"><?= $brand['comparison']['title'] ?></h2>
            <div class="w-16 h-1 mx-auto rounded-full" style="background-color: #00A0B0;"></div>
        </div>
        
        <style>
            @media (max-width: 768px) {
                .comp-table-inner { min-width: 100% !important; padding: 0 !important; }
                .comp-headers { display: none !important; }
                .comp-row { flex-direction: column !important; padding: 1.5rem 1rem !important; border-top: none !important; border-bottom: 1px solid #e2e8f0; background: #fff; margin-bottom: 1rem; border-radius: 12px; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05); }
                .comp-feature { width: 100% !important; text-align: center !important; font-size: 1.1rem !important; margin-bottom: 1rem !important; padding: 0 !important; }
                .comp-val-1, .comp-val-2 { width: 100% !important; text-align: center !important; padding: 0.5rem 0 !important; }
                .comp-val-1::before { content: "Gelato: "; color: #94a3b8; font-weight: 500; font-size: 0.9rem; margin-right: 0.25rem; }
                .comp-val-2::before { content: "Ice Cream: "; color: #94a3b8; font-weight: 500; font-size: 0.9rem; margin-right: 0.25rem; }
                .comp-table-wrapper { padding: 0 !important; background: transparent !important; box-shadow: none !important; }
            }
        </style>

        <div class="comp-table-wrapper" style="background: #ffffff; border-radius: 20px; box-shadow: 0 25px 50px rgba(0,0,0,0.04); padding: 2rem 1rem;">
            <div class="comp-table-inner" style="min-width: 700px; padding: 0 1rem;">
                
                <!-- Headers -->
                <div class="comp-headers" style="display: flex; align-items: center; margin-bottom: 1.5rem;">
                    <!-- Spacer/Feature indicator -->
                    <div style="flex: 1; padding: 0 1rem;">
                        <span style="color: #94a3b8; font-weight: bold; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.1em; font-family: 'Inter', sans-serif;">Key Attributes</span>
                    </div>
                    <!-- Gelato Header -->
                    <div style="flex: 1; text-align: center; padding: 0 1rem;">
                        <div style="background-color: #00B4C4; color: white; padding: 1rem 1rem; border-radius: 14px; font-weight: bold; font-size: 1.25rem; font-family: 'Inter', sans-serif; box-shadow: 0 12px 24px rgba(0,180,196,0.3); transform: translateY(-5px);">
                            <?= $brand['comparison']['col1'] ?>
                        </div>
                    </div>
                    <!-- Ice Cream Header -->
                    <div style="flex: 1; text-align: center; padding: 0 1rem;">
                        <div style="background-color: #A5C33A; color: white; padding: 1rem 1rem; border-radius: 14px; font-weight: bold; font-size: 1.25rem; font-family: 'Inter', sans-serif; box-shadow: 0 12px 24px rgba(165,195,58,0.3); transform: translateY(-5px);">
                            <?= $brand['comparison']['col2'] ?>
                        </div>
                    </div>
                </div>

                <!-- Comparison Rows -->
                <?php foreach ($brand['comparison']['rows'] as $i => $row): ?>
                <div class="comp-row" style="display: flex; align-items: center; padding: 1.25rem 0; border-top: 1px solid #f1f5f9; transition: background-color 0.3s;" onmouseover="if(window.innerWidth > 768) this.style.backgroundColor='#f8fafc'" onmouseout="if(window.innerWidth > 768) this.style.backgroundColor='transparent'">
                    
                    <div class="comp-feature" style="flex: 1; padding: 0 1rem; color: #1e293b; font-weight: 900; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 0.05em; font-family: 'Inter', sans-serif;">
                        <?= $row[0] ?>
                    </div>
                    
                    <div class="comp-val-1" style="flex: 1; padding: 0 1rem; text-align: center; color: #00A0B0; font-weight: bold; font-size: 1rem; font-family: 'Inter', sans-serif;">
                        <?= $row[1] ?>
                    </div>
                    
                    <div class="comp-val-2" style="flex: 1; padding: 0 1rem; text-align: center; color: #64748b; font-size: 0.95rem; font-family: 'Inter', sans-serif;">
                        <?= $row[2] ?>
                    </div>
                    
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        
    </div>
</section>
<?php endif; ?>

<!-- Testimonials -->
<?php if (isset($brand['testimonials'])): ?>
<section class="py-20 lg:py-28 relative overflow-hidden" style="background-color: #0b1120;">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        <div class="text-center mb-16 gsap-reveal">
            <span class="font-accent text-xs font-bold tracking-[6px] uppercase mb-4 block" style="color: #d4af37;">Endorsements</span>
            <h2 class="font-heading text-4xl lg:text-5xl font-black text-white">What People <span style="color: #d4af37;">Say</span></h2>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 auto-rows-min">
            <?php foreach ($brand['testimonials'] as $i => $testimonial): 
                $gradients = [
                    'linear-gradient(135deg, #1e293b, #0f172a)',
                    'linear-gradient(135deg, #312e81, #1e1b4b)',
                    'linear-gradient(135deg, #1f2937, #111827)',
                    'linear-gradient(135deg, #4c1d95, #2e1065)'
                ];
                $bg = $gradients[$i % count($gradients)];
            ?>
            <div class="relative rounded-3xl p-8 shadow-2xl overflow-hidden hover:-translate-y-2 transition-transform duration-300" style="background: <?= $bg ?>; border: 1px solid rgba(255,255,255,0.05);">
                <i class="fas fa-quote-right absolute -top-4 -right-2 text-8xl" style="color: rgba(255,255,255,0.03);"></i>
                <div class="relative z-10 flex flex-col h-full justify-between gap-6">
                    <p class="font-heading text-lg text-white leading-relaxed tracking-wide">"<?= $testimonial[0] ?>"</p>
                    
                    <div class="flex items-center gap-4 mt-auto">
                        <div class="w-12 h-12 rounded-full flex items-center justify-center text-xl shadow-lg border" style="background: rgba(255,255,255,0.1); color: #d4af37; border-color: rgba(255,255,255,0.1);">
                            <i class="fas fa-user"></i>
                        </div>
                        <div>
                            <div class="font-accent font-bold text-sm tracking-wide text-white"><?= explode(',', $testimonial[1])[0] ?></div>
                            <?php if(strpos($testimonial[1], ',') !== false): ?>
                            <div class="font-accent text-xs uppercase" style="color: #94a3b8; margin-top: 2px;"><?= trim(substr($testimonial[1], strpos($testimonial[1], ',') + 1)) ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Outlets / Formats -->
<?php if (isset($brand['store_formats'])): ?>
<section class="py-16 lg:py-24 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-14 gsap-reveal">
            <h2 class="font-heading text-3xl sm:text-4xl font-bold text-navy">Store Formats</h2>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            <?php foreach ($brand['store_formats'] as $format): ?>
            <div class="rounded-3xl overflow-hidden shadow-2xl group relative bg-gray-50">
                <div class="h-64 overflow-hidden">
                    <img src="assets/images/brands/<?= $format[1] ?>" alt="<?= $format[0] ?>" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                </div>
                <div class="p-6 text-center absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/90 to-transparent pt-12">
                    <h3 class="font-heading text-2xl font-bold text-white"><?= $format[0] ?></h3>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- CTA -->
<section class="py-20 relative overflow-hidden" style="background: linear-gradient(135deg, <?= $brand['color'] ?>, #0A1628);">
    <div class="absolute top-0 right-0 w-80 h-80 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/2"></div>
    <div class="absolute bottom-0 left-0 w-60 h-60 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/2"></div>
    <div class="max-w-4xl mx-auto px-4 text-center relative z-10 gsap-reveal">
        <h2 class="font-heading text-3xl sm:text-4xl font-bold text-white mb-5">Visit <?= $brand['name'] ?> Today</h2>
        <p class="text-white/60 text-lg mb-8 max-w-xl mx-auto">Available at all Mahla Hospitality food court locations. Find the nearest store and experience the magic.</p>
        <div class="flex flex-wrap justify-center gap-4">
            <a href="contact.php" class="magnetic-btn inline-flex items-center gap-3 px-8 py-4 bg-white text-navy font-accent font-bold text-sm rounded-full hover:shadow-xl transition-all duration-300"><i class="fas fa-map-marker-alt"></i> Find a Location</a>
            <a href="brands.php" class="magnetic-btn inline-flex items-center gap-3 px-8 py-4 border-2 border-white/30 text-white font-accent font-bold text-sm rounded-full hover:bg-white/10 transition-all duration-300"><i class="fas fa-utensils"></i> Other Brands</a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
