<?php
//   'Product name' => ['Category', shortest shelf life, longest shelf life],
//
// exact name is added, its expiration date is picked at random between the two
// numbers, counted from today. Use null, null for products that never expire.
// The name must be spelled the same as the item you add (capital letters do not matter).
//
// Pictures: save one picture per product in  images/products/  using the file name
// that the item's details window shows (for example canned-tuna-155-g.jpg).
// Every item with the same name uses the same picture.
// ---------------------------------------------------------------------------
function product_catalog(): array {
    return [
        // PANTRY - EVERY CATEGORIES TO AH

        'Jasmine Rice (1 kg)' => ['Pantry', 12, 24],
        'Sinandomeng Rice (5 kg)' => ['Pantry', 12, 24],
        'Brown Rice (1 kg)' => ['Pantry', 6, 12],
        'Eggs (12 pcs)' => ['Pantry', 1, 2],
        'All-Purpose Flour (1 kg)' => ['Pantry', 6, 12],
        'White Sugar (1 kg)' => ['Pantry', null, null],
        'Brown Sugar (500 g)' => ['Pantry', 12, 24],
        'Iodized Salt (250 g)' => ['Pantry', 36, 60],
        'Cooking Oil (1 L)' => ['Pantry', 12, 18],
        'Cornstarch (250 g)' => ['Pantry', 18, 24],
        'Baking Powder (100 g)' => ['Pantry', 12, 18],
        'Spaghetti Pasta (500 g)' => ['Pantry', 18, 24],
        'Elbow Macaroni (400 g)' => ['Pantry', 18, 24],
        'Pancit Canton Noodles (500 g)' => ['Pantry', 12, 24],
        'Instant Mami Noodles (70 g)' => ['Pantry', 6, 12],
        'Peanut Butter (350 g)' => ['Pantry', 9, 12],
        'Breadcrumbs (200 g)' => ['Pantry', 6, 12],
        'Oatmeal (500 g)' => ['Pantry', 12, 18],
        'Canned Corn (425 g)' => ['Pantry', 24, 36],
        'Canned Mushrooms (400 g)' => ['Pantry', 24, 36],

        // SAUCES & SEASONING

        'Soy Sauce (1 L)' => ['Sauces & Seasoning', 18, 24],
        'Vinegar (750 ml)' => ['Sauces & Seasoning', 24, 36],
        'Fish Sauce (350 ml)' => ['Sauces & Seasoning', 18, 24],
        'Banana Ketchup (320 g)' => ['Sauces & Seasoning', 12, 18],
        'Tomato Ketchup (320 g)' => ['Sauces & Seasoning', 12, 18],
        'Mayonnaise (470 ml)' => ['Sauces & Seasoning', 6, 12],
        'Tomato Sauce (250 g)' => ['Sauces & Seasoning', 18, 24],
        'Tomato Paste (150 g)' => ['Sauces & Seasoning', 18, 24],
        'Oyster Sauce (510 g)' => ['Sauces & Seasoning', 12, 18],
        'Sweet Chili Sauce (300 ml)' => ['Sauces & Seasoning', 12, 18],
        'Hot Sauce (150 ml)' => ['Sauces & Seasoning', 18, 24],
        'Magic Sarap (8 g)' => ['Sauces & Seasoning', 12, 18],
        'Sinigang Mix (44 g)' => ['Sauces & Seasoning', 12, 18],
        'Chicken Bouillon Cubes (60 g)' => ['Sauces & Seasoning', 18, 24],
        'Beef Bouillon Cubes (60 g)' => ['Sauces & Seasoning', 18, 24],
        'Ground Black Pepper (50 g)' => ['Sauces & Seasoning', 24, 36],
        'Garlic Powder (100 g)' => ['Sauces & Seasoning', 24, 36],
        'Onion Powder (100 g)' => ['Sauces & Seasoning', 24, 36],
        'Paprika Powder (50 g)' => ['Sauces & Seasoning', 24, 36],
        'Mustard (200 g)' => ['Sauces & Seasoning', 12, 18],

        // MEAT & GROUND

        'Chicken Breast (500 g)' => ['Meat & Ground', 3, 6],
        'Chicken Thigh (500 g)' => ['Meat & Ground', 3, 6],
        'Whole Chicken (1 kg)' => ['Meat & Ground', 3, 6],
        'Ground Chicken (500 g)' => ['Meat & Ground', 3, 4],
        'Pork Liempo (500 g)' => ['Meat & Ground', 3, 6],
        'Pork Kasim (500 g)' => ['Meat & Ground', 3, 6],
        'Pork Chop (500 g)' => ['Meat & Ground', 3, 6],
        'Ground Pork (500 g)' => ['Meat & Ground', 3, 4],
        'Beef Sirloin (500 g)' => ['Meat & Ground', 6, 12],
        'Ground Beef (500 g)' => ['Meat & Ground', 3, 4],
        'Pork Longganisa (500 g)' => ['Meat & Ground', 2, 3],
        'Pork Hotdog (500 g)' => ['Meat & Ground', 2, 3],
        'Chicken Nuggets (400 g)' => ['Meat & Ground', 6, 12],
        'Bangus (500 g)' => ['Meat & Ground', 2, 3],
        'Tilapia (500 g)' => ['Meat & Ground', 2, 3],
        'Galunggong (500 g)' => ['Meat & Ground', 2, 3],
        'Tuyo (250 g)' => ['Meat & Ground', 3, 6],
        'Daing na Bangus (500 g)' => ['Meat & Ground', 2, 3],
        'Shrimp (500 g)' => ['Meat & Ground', 3, 6],
        'Squid (500 g)' => ['Meat & Ground', 3, 6],
        'Canned Tuna (155 g)' => ['Meat & Ground', 36, 60],
        'Sardines in Tomato Sauce (155 g)' => ['Meat & Ground', 24, 36],

        // FRUITS & VEGETABLES

        'Red Onion (500 g)' => ['Fruits & Vegetables', 1, 2],
        'Garlic (250 g)' => ['Fruits & Vegetables', 1, 3],
        'Tomato (500 g)' => ['Fruits & Vegetables', 0, 1],
        'Potato (1 kg)' => ['Fruits & Vegetables', 1, 3],
        'Carrots (500 g)' => ['Fruits & Vegetables', 1, 2],
        'Cabbage (1 pc)' => ['Fruits & Vegetables', 0, 1],
        'Eggplant (500 g)' => ['Fruits & Vegetables', 0, 1],
        'Kangkong (1 bundle)' => ['Fruits & Vegetables', 0, 1],
        'Pechay (1 bundle)' => ['Fruits & Vegetables', 0, 1],
        'String Beans (250 g)' => ['Fruits & Vegetables', 0, 1],
        'Okra (250 g)' => ['Fruits & Vegetables', 0, 1],
        'Squash (1 kg)' => ['Fruits & Vegetables', 1, 2],
        'Sayote (500 g)' => ['Fruits & Vegetables', 0, 1],
        'Cucumber (500 g)' => ['Fruits & Vegetables', 0, 1],
        'Lettuce (250 g)' => ['Fruits & Vegetables', 0, 1],
        'Green Bell Pepper (250 g)' => ['Fruits & Vegetables', 0, 1],
        'Ginger (250 g)' => ['Fruits & Vegetables', 1, 2],
        'Chili Pepper (100 g)' => ['Fruits & Vegetables', 0, 1],
        'Banana (1 kg)' => ['Fruits & Vegetables', 0, 1],
        'Mango (1 kg)' => ['Fruits & Vegetables', 0, 1],
        'Apple (4 pcs)' => ['Fruits & Vegetables', 1, 2],
        'Orange (4 pcs)' => ['Fruits & Vegetables', 1, 2],
        'Pineapple (1 pc)' => ['Fruits & Vegetables', 0, 1],
        'Papaya (1 pc)' => ['Fruits & Vegetables', 0, 1],
        'Watermelon (1 pc)' => ['Fruits & Vegetables', 0, 1],
        'Calamansi (500 g)' => ['Fruits & Vegetables', 0, 1],
        'Avocado (3 pcs)' => ['Fruits & Vegetables', 0, 1],
        'Grapes (500 g)' => ['Fruits & Vegetables', 0, 1],

        // BEVERAGES

        'Fresh Milk (1 L)' => ['Beverages', 0, 1],
        'UHT Milk (250 ml)' => ['Beverages', 6, 9],
        'Chocolate Milk (200 ml)' => ['Beverages', 6, 9],
        'Condensed Milk (390 g)' => ['Beverages', 18, 24],
        'Evaporated Milk (370 ml)' => ['Beverages', 12, 18],
        'Powdered Milk (300 g)' => ['Beverages', 18, 24],
        'Bear Brand Powdered Milk (320 g)' => ['Beverages', 18, 24],
        'Birch Tree Milk Powder (300 g)' => ['Beverages', 18, 24],
        'Milo Chocolate Drink (300 g)' => ['Beverages', 18, 24],
        'Ovaltine Chocolate Drink (300 g)' => ['Beverages', 18, 24],
        'Energen Cereal Drink (40 g)' => ['Beverages', 12, 18],
        'Coffee 3-in-1 (20 g)' => ['Beverages', 18, 24],
        'Instant Coffee (100 g)' => ['Beverages', 24, 36],
        'Orange Juice (1 L)' => ['Beverages', 6, 12],
        'Apple Juice (1 L)' => ['Beverages', 6, 12],
        'Mango Juice (1 L)' => ['Beverages', 6, 12],
        'Powdered Juice (25 g)' => ['Beverages', 12, 24],
        'Bottled Water (500 ml)' => ['Beverages', 12, 24],
        'Drinking Water (5 L)' => ['Beverages', 6, 12],
        'Cola Soft Drink (1.5 L)' => ['Beverages', 6, 9],
        'Lemon-Lime Soda (1.5 L)' => ['Beverages', 6, 9],
        'Pandesal (10 pcs)' => ['Beverages', 0, 1],
        'Sliced Bread (400 g)' => ['Beverages', 0, 1],
        'Cheese Bread (6 pcs)' => ['Beverages', 0, 1],

        // PERSONAL CARE

        'Safeguard Soap (135 g)' => ['Personal Care', 36, 60],
        'Dove Beauty Bar (135 g)' => ['Personal Care', 24, 36],
        'Bioderm Soap (135 g)' => ['Personal Care', 24, 36],
        'Palmolive Shampoo (180 ml)' => ['Personal Care', 24, 36],
        'Head & Shoulders Shampoo (170 ml)' => ['Personal Care', 24, 36],
        'Sunsilk Shampoo (180 ml)' => ['Personal Care', 24, 36],
        'Cream Silk Conditioner (180 ml)' => ['Personal Care', 24, 36],
        'Palmolive Conditioner (180 ml)' => ['Personal Care', 24, 36],
        'Colgate Toothpaste (150 g)' => ['Personal Care', 24, 36],
        'Closeup Toothpaste (120 g)' => ['Personal Care', 24, 36],
        'Oral-B Toothbrush (1 pc)' => ['Personal Care', null, null],
        'Colgate Toothbrush (1 pc)' => ['Personal Care', null, null],
        'Rexona Deodorant (50 ml)' => ['Personal Care', 24, 36],
        'Nivea Deodorant (50 ml)' => ['Personal Care', 24, 36],
        "Johnson's Baby Powder (100 g)" => ['Personal Care', 24, 36],
        "Johnson's Baby Oil (125 ml)" => ['Personal Care', 24, 36],
        'Nivea Body Lotion (200 ml)' => ['Personal Care', 24, 36],
        'Vaseline Petroleum Jelly (100 ml)' => ['Personal Care', 36, 60],
        'Cetaphil Cleanser (125 ml)' => ['Personal Care', 24, 36],
        'Cotton     (100 pcs)' => ['Personal Care', null, null],
        'Facial Tissue (100 sheets)' => ['Personal Care', null, null],
        'Sanitary Napkins (8 pcs)' => ['Personal Care', 36, 60],
        'Feminine Wash (150 ml)' => ['Personal Care', 24, 36],
        'Disposable Diapers (10 pcs)' => ['Personal Care', 36, 60],

        // HOUSEHOLD

        'Ariel Powder Detergent (1 kg)' => ['Household', 24, 36],
        'Tide Powder Detergent (1 kg)' => ['Household', 24, 36],
        'Surf Powder Detergent (1 kg)' => ['Household', 24, 36],
        'Laundry Bar Soap (400 g)' => ['Household', 24, 36],
        'Joy Dishwashing Liquid (485 ml)' => ['Household', 24, 36],
        'Axion Dishwashing Paste (400 g)' => ['Household', 24, 36],
        'Zonrox Bleach (1 L)' => ['Household', 6, 12],
        'Downy Fabric Conditioner (900 ml)' => ['Household', 24, 36],
        'Champion Fabric Conditioner (800 ml)' => ['Household', 24, 36],
        'Mr. Clean Floor Cleaner (1 L)' => ['Household', 24, 36],
        'Lysol Disinfectant Spray (350 g)' => ['Household', 24, 36],
        'Baygon Insect Spray (600 ml)' => ['Household', 24, 36],
        'Garbage Bags (10 pcs)' => ['Household', null, null],
        'Scotch-Brite Sponge (3 pcs)' => ['Household', null, null],
        'Steel Wool Scrubber (3 pcs)' => ['Household', null, null],
        'Paper Towels (2 rolls)' => ['Household', null, null],
        'Toilet Paper (4 rolls)' => ['Household', null, null],
        'Aluminum Foil (10 m)' => ['Household', null, null],
        'Plastic Food Wrap (30 m)' => ['Household', null, null],
        'Hand Soap Refill (450 ml)' => ['Household', 24, 36],
        'Air Freshener (320 ml)' => ['Household', 24, 36],
        'Mosquito Coil (10 pcs)' => ['Household', 24, 36],
        'Dishwashing Gloves (1 pair)' => ['Household', null, null],
        'Posporo (1 box)' => ['Household', null, null],
        'Candles (6 pcs)' => ['Household', null, null],

        // SNACKS & TREATS

        'Potato Chips (100 g)' => ['Snacks & Treats', 4, 6],
        'Cheese Rings (100 g)' => ['Snacks & Treats', 4, 6],
        'Corn Chips (100 g)' => ['Snacks & Treats', 4, 6],
        'Chocolate Bar (45 g)' => ['Snacks & Treats', 9, 12],
        'Fudgee Barr (10 pcs)' => ['Snacks & Treats', 6, 9],
        'Oreo Cookies (133 g)' => ['Snacks & Treats', 9, 12],
        'Cream-O Cookies (133 g)' => ['Snacks & Treats', 9, 12],
        'SkyFlakes Crackers (250 g)' => ['Snacks & Treats', 9, 12],
        'Fita Crackers (200 g)' => ['Snacks & Treats', 9, 12],
        'Graham Crackers (200 g)' => ['Snacks & Treats', 9, 12],
        'Peanuts (100 g)' => ['Snacks & Treats', 6, 12],
        'Popcorn (100 g)' => ['Snacks & Treats', 6, 12],
        'Marshmallows (150 g)' => ['Snacks & Treats', 6, 12],
        'Wafer Sticks (150 g)' => ['Snacks & Treats', 6, 9],
        'Gummy Candies (100 g)' => ['Snacks & Treats', 9, 12],
        'Hard Candies (150 g)' => ['Snacks & Treats', 18, 24],
        'Jelly Cups (6 pcs)' => ['Snacks & Treats', 6, 12],
        'Ice Cream (1 L)' => ['Snacks & Treats', 2, 4],
        'Potato Fries (500 g)' => ['Snacks & Treats', 6, 12],
        'Cheese Spread (165 g)' => ['Snacks & Treats', 6, 12],

        // OTHERS

        'AA Batteries (4 pcs)' => ['Others', 60, 120],
        'AAA Batteries (4 pcs)' => ['Others', 60, 120],
        'LED Light Bulb (9 W)' => ['Others', null, null],
        'Disposable Lighter (1 pc)' => ['Others', null, null],
        'Adhesive Tape (1 roll)' => ['Others', 24, 60],
        'Super Glue (3 g)' => ['Others', 12, 24],
        'Ballpoint Pen (1 pc)' => ['Others', null, null],
        'Notebook (1 pc)' => ['Others', null, null],
        'Face Masks (10 pcs)' => ['Others', 36, 60],
        'Rubbing Alcohol 70% (500 ml)' => ['Others', 24, 36],
        'Hand Sanitizer (100 ml)' => ['Others', 24, 36],
        'Insect Repellent Lotion (50 ml)' => ['Others', 24, 36],
        'Shoe Polish (40 g)' => ['Others', 24, 36],
        'Reusable Shopping Bag (1 pc)' => ['Others', null, null],
        'Umbrella (1 pc)' => ['Others', null, null],
    ];
}


function product_key(string $name): string {
    $key = strtolower(preg_replace('/\s+/', ' ', trim($name)));
    return $key;
}

function product_lookup(string $name): ?array {
    $key = product_key($name);

    foreach (product_catalog() as $pname => $info) {
        if (product_key($pname) === $key) {
            return [
                'category' => $info[0],
                'min' => $info[1],
                'max' => $info[2]
            ];
        }
    }

    return null;
}

function product_slug(string $name): string {
    // Remove measurements in parentheses, such as (155 g), (1 kg), or (250 ml)
    $name = preg_replace('/\s*\([^)]*\)/', '', $name);

    return trim(
        preg_replace('/[^a-z0-9]+/', '-', strtolower(trim($name))),
        '-'
    );
}

function product_image(string $name): string {
    $slug = product_slug($name);

    if ($slug === '') return '';

    foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
        $rel = 'Images/products/' . $slug . '.' . $ext;

        if (is_file(__DIR__ . '/../' . $rel)) {
            return $rel;
        }
    }

    return '';
}

function random_expiration(string $name): ?string {
    $p = product_lookup($name);

    if (!$p || $p['min'] === null || $p['max'] === null) {
        return null;
    }

    $days = random_int(
        (int)$p['min'] * 30,
        (int)$p['max'] * 30
    );

    $date = new DateTime(
        'today',
        new DateTimeZone('Asia/Manila')
    );

    return $date->modify("+{$days} days")->format('Y-m-d');
}
