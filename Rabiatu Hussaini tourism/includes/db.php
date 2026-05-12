<?php
// ============================================================
// DATABASE CONFIGURATION
// Katsina Tourism Information & Booking Management System
// ============================================================
// OPTION 1 — MySQL (Recommended for production):
//   1. Open phpMyAdmin or MySQL CLI
//   2. Import the file:  database/katsina_tourism.sql
//   3. Set USE_MYSQL = true below and fill in your credentials
//
// OPTION 2 — SQLite (Zero-config, great for testing/demo):
//   1. Set USE_MYSQL = false (default)
//   2. The database file is auto-created at database/katsina_tourism.db
//   3. No setup needed — just open the site and go!
// ============================================================

define('USE_MYSQL', false);      // ← Change to true for MySQL

// MySQL credentials (only used when USE_MYSQL = true)
define('DB_HOST',    'localhost');
define('DB_PORT',    '3306');
define('DB_NAME',    'katsina_tourism');
define('DB_USER',    'root');
define('DB_PASS',    '');
define('DB_CHARSET', 'utf8mb4');

// ============================================================
// DO NOT EDIT BELOW THIS LINE
// ============================================================

function getDB() {
    static $pdo = null;
    if ($pdo !== null) return $pdo;

    if (USE_MYSQL) {
        try {
            $dsn = "mysql:host=".DB_HOST.";port=".DB_PORT.";dbname=".DB_NAME.";charset=".DB_CHARSET;
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die("
            <div style='font-family:sans-serif;padding:40px;max-width:620px;margin:60px auto;background:#fff5f5;border:2px solid #f5c6cb;border-radius:12px;'>
                <h2 style='color:#721c24;margin-top:0;'>⚠️ MySQL Connection Failed</h2>
                <p>Could not connect to the database. Please check your credentials in <code>includes/db.php</code>.</p>
                <pre style='background:#fff;padding:14px;border-radius:8px;font-size:0.85rem;border:1px solid #ddd;overflow-x:auto;'>".htmlspecialchars($e->getMessage())."</pre>
                <p><strong>Quick options:</strong></p>
                <ul style='line-height:2;'>
                    <li>Set <code>define('USE_MYSQL', false);</code> to use SQLite instantly (no setup), <em>or</em></li>
                    <li>Fix your MySQL host / user / password / database name, <em>or</em></li>
                    <li>Import <code>database/katsina_tourism.sql</code> into phpMyAdmin first</li>
                </ul>
            </div>");
        }
    } else {
        // SQLite — auto-creates the DB file and seeds it if empty
        $db_dir  = __DIR__ . '/../database';
        $db_file = $db_dir . '/katsina_tourism.db';
        if (!is_dir($db_dir)) mkdir($db_dir, 0755, true);
        try {
            $pdo = new PDO('sqlite:' . $db_file, null, null, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
            $pdo->exec('PRAGMA journal_mode=WAL;');
            $pdo->exec('PRAGMA foreign_keys=ON;');
            _sqlite_init($pdo);
        } catch (PDOException $e) {
            die("SQLite Error: " . $e->getMessage());
        }
    }
    return $pdo;
}

function _sqlite_init($pdo) {
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        fullname TEXT NOT NULL, email TEXT UNIQUE NOT NULL,
        phone TEXT, password TEXT NOT NULL, role TEXT DEFAULT 'user',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP)");

    $pdo->exec("CREATE TABLE IF NOT EXISTS attractions (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL, category TEXT NOT NULL, location TEXT NOT NULL,
        description TEXT, highlights TEXT, entry_fee REAL DEFAULT 0,
        opening_hours TEXT, image_url TEXT, rating REAL DEFAULT 0,
        review_count INTEGER DEFAULT 0, featured INTEGER DEFAULT 0,
        status TEXT DEFAULT 'active', created_at DATETIME DEFAULT CURRENT_TIMESTAMP)");

    $pdo->exec("CREATE TABLE IF NOT EXISTS hotels (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL, location TEXT NOT NULL, description TEXT,
        amenities TEXT, price_per_night REAL NOT NULL, star_rating INTEGER DEFAULT 3,
        image_url TEXT, contact_phone TEXT, contact_email TEXT,
        available_rooms INTEGER DEFAULT 10, status TEXT DEFAULT 'active',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP)");

    $pdo->exec("CREATE TABLE IF NOT EXISTS tour_packages (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        title TEXT NOT NULL, duration TEXT NOT NULL, destinations TEXT NOT NULL,
        description TEXT, inclusions TEXT, exclusions TEXT,
        price REAL NOT NULL, max_persons INTEGER DEFAULT 10, image_url TEXT,
        featured INTEGER DEFAULT 0, status TEXT DEFAULT 'active',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP)");

    $pdo->exec("CREATE TABLE IF NOT EXISTS bookings (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        booking_ref TEXT UNIQUE NOT NULL, user_id INTEGER,
        booking_type TEXT NOT NULL, item_id INTEGER NOT NULL, item_name TEXT NOT NULL,
        checkin_date TEXT, checkout_date TEXT, persons INTEGER DEFAULT 1,
        total_amount REAL NOT NULL, guest_name TEXT NOT NULL,
        guest_email TEXT NOT NULL, guest_phone TEXT NOT NULL,
        special_requests TEXT, payment_method TEXT DEFAULT 'bank_transfer',
        payment_status TEXT DEFAULT 'pending', booking_status TEXT DEFAULT 'confirmed',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP)");

    $pdo->exec("CREATE TABLE IF NOT EXISTS reviews (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        user_id INTEGER, attraction_id INTEGER NOT NULL,
        reviewer_name TEXT NOT NULL, rating INTEGER NOT NULL, comment TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP)");

    $pdo->exec("CREATE TABLE IF NOT EXISTS contacts (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL, email TEXT NOT NULL, subject TEXT,
        message TEXT NOT NULL, status TEXT DEFAULT 'unread',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP)");

    if ($pdo->query("SELECT COUNT(*) FROM users")->fetchColumn() == 0) {
        _sqlite_seed($pdo);
    }
}

function _sqlite_seed($pdo) {
    // Admin — password: admin123
    $pdo->prepare("INSERT INTO users (fullname,email,phone,password,role) VALUES (?,?,?,?,?)")
        ->execute(['Admin User','admin@katsinatourism.gov.ng','08012345678',password_hash('admin123',PASSWORD_DEFAULT),'admin']);

    $attrs = [
        ['Gobarau Minaret','Historical','Katsina City','One of the oldest minarets in West Africa, the Gobarau Minaret stands as a powerful testament to the Islamic civilization that flourished in Katsina over a thousand years ago. Built in the 15th century, this five-storey mud brick structure is a national monument and one of Nigeria\'s most prized historical landmarks.','Ancient Architecture|Islamic Heritage|Historical Tours|Photography|Guided Tours',500,'8:00 AM - 6:00 PM','gobarau.jpg',4.8,245,1],
        ['Katsina Emirate Palace','Cultural','Katsina City','The magnificent palace of the Emir of Katsina showcases the finest traditional Hausa-Fulani architecture. Home to the royal family, it reflects the grandeur of Katsina\'s emirate system and offers visitors an immersive experience of royal culture, traditions, and history spanning centuries.','Royal Palace|Cultural Tours|Photography|Guided Tours|Traditional Architecture',1000,'9:00 AM - 5:00 PM','palace.jpg',4.9,389,1],
        ["Kusugu Well (Dan Fodio's Well)",'Historical','Katsina City','This historically significant well is associated with Sheikh Usman Dan Fodio, the Islamic scholar and founder of the Sokoto Caliphate. A pilgrimage site for those interested in the history of Islam and the Fulani Jihad in Northern Nigeria.','Islamic Heritage|History|Cultural Significance|Religious Site|Pilgrimage',200,'7:00 AM - 7:00 PM','kusugu.jpg',4.5,156,0],
        ['Katsina Museum','Cultural','Katsina City','The Katsina Museum houses one of the most extensive collections of artifacts from the ancient Katsina Kingdom. Traditional weapons, royal regalia, ancient manuscripts, and colonial-era documents offer a comprehensive journey through Katsina\'s history.','Artifacts|History|Cultural Education|Guided Tours|Ancient Manuscripts',300,'9:00 AM - 5:00 PM','museum.jpg',4.6,201,1],
        ['Katsina Zoo','Nature','Katsina City','Home to lions, giraffes, crocodiles, zebras, and numerous bird species. A favourite for families and school trips, the zoo also runs conservation education programmes for young visitors.','Wildlife|Family Fun|Nature|Photography|Conservation|Education',400,'8:00 AM - 6:00 PM','zoo.jpg',4.3,312,0],
        ['Daura Ancient City Walls','Historical','Daura LGA','Remnants of one of the original seven Hausa states with over 1,000 years of history. According to Hausa oral tradition, Daura is the birthplace of the Hausa people — these walls are among Northern Nigeria\'s most significant archaeological sites.','Ancient History|Hausa Heritage|Archaeological Site|Photography|Guided Tours',300,'Always Open','daura.jpg',4.7,178,1],
        ['Ingawa Forest Reserve','Nature','Ingawa LGA','A pristine forest reserve offering eco-tourism experiences, guided bird watching, nature trails through indigenous flora, and the chance to spot rare wildlife. A sanctuary for several endangered species.','Eco-Tourism|Bird Watching|Nature Trails|Photography|Hiking',500,'6:00 AM - 6:00 PM','ingawa.jpg',4.4,89,0],
        ['Dutsin-Ma Rock Formation','Nature','Dutsin-Ma LGA','Spectacular natural rock formations offering hiking, rock climbing, and panoramic views of the stunning Katsina landscape. Geological wonders millions of years in the making — spectacular at sunrise and sunset.','Hiking|Rock Climbing|Photography|Adventure|Scenic Views|Sunset',200,'Always Open','dutsinma.jpg',4.6,134,1],
        ['Katsina Central Mosque','Cultural','Katsina City','One of the largest and most beautiful mosques in Northern Nigeria, blending traditional Hausa architecture with Islamic art. A remarkable cultural landmark attracting both worshippers and tourists.','Islamic Architecture|Photography|Cultural Heritage|Religious Site',0,'Always Open','mosque.jpg',4.7,112,0],
        ['Funtua Commercial Hub','Cultural','Funtua LGA','A major commercial town known for its vibrant markets, groundnut production history, and industrial activity. The Funtua Market is one of the largest in the region offering a rich cultural and trading experience.','Local Market|Cultural Experience|Shopping|Food|Crafts|Commerce',0,'8:00 AM - 7:00 PM','funtua.jpg',4.1,67,0],
    ];
    $s = $pdo->prepare("INSERT INTO attractions (name,category,location,description,highlights,entry_fee,opening_hours,image_url,rating,review_count,featured) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
    foreach ($attrs as $a) $s->execute($a);

    $hotels = [
        ['Katsina Presidential Hotel','Katsina City',"Katsina's premier 5-star luxury hotel offering world-class amenities and impeccable service in the heart of the city. Features elegantly appointed rooms, gourmet dining, comprehensive conference facilities, and a stunning outdoor pool.",'Swimming Pool|Gym|Restaurant|Bar|Conference Hall|WiFi|AC|24hr Security|Room Service|Laundry|Parking|Airport Shuttle',45000,5,'presidential.jpg','064-123456','info@presidentialhotel.com',50],
        ['Dandali Guest House','Katsina City','A warm and welcoming mid-range guest house blending traditional Hausa hospitality with modern comforts. Conveniently located near all major tourist attractions in Katsina City.','Restaurant|WiFi|AC|Parking|Room Service|Laundry|24hr Reception|Breakfast',15000,3,'dandali.jpg','064-234567','info@dandali.com',30],
        ['Zazzau Hotel','Katsina City','A clean, comfortable and affordable hotel for budget-conscious travellers. Within easy reach of key government offices, the central business district, and major tourist sites.','WiFi|AC|Parking|24hr Reception|Breakfast|Security|TV',8000,2,'zazzau.jpg','064-345678','info@zazzauhotel.com',40],
        ['Daura Heritage Inn','Daura LGA','A unique boutique hotel celebrating the ancient heritage of Daura. Ideally situated near the famous City Walls and Daura Museum. Cultural shows and heritage tours available for guests.','Restaurant|WiFi|AC|Tour Guide|Cultural Shows|Parking|Room Service',12000,3,'daura_inn.jpg','064-456789','info@daurainn.com',20],
        ['Dutsin-Ma Lodge','Dutsin-Ma LGA','An eco-friendly lodge at the base of the Dutsin-Ma Rock Formations. Breathtaking views, hiking guides, and a genuine connection with nature await every guest.','Restaurant|WiFi|Parking|Hiking Guides|Nature Tours|Campfire Area|Packed Lunches',10000,3,'dutsinma_lodge.jpg','064-567890','info@dutsinmalodge.com',15],
        ['Katsina Grand Suites','Katsina City','An upscale 4-star hotel offering spacious suites and superior amenities. Located in a quiet, secure neighbourhood — perfect for extended stays, corporate travellers, and families.','Swimming Pool|Restaurant|Bar|WiFi|AC|24hr Security|Room Service|Laundry|Conference Room|Parking|Gym',28000,4,'grand_suites.jpg','064-678901','info@katsinagrandsuites.com',35],
    ];
    $s = $pdo->prepare("INSERT INTO hotels (name,location,description,amenities,price_per_night,star_rating,image_url,contact_phone,contact_email,available_rooms) VALUES (?,?,?,?,?,?,?,?,?,?)");
    foreach ($hotels as $h) $s->execute($h);

    $packages = [
        ['Katsina Heritage Trail','3 Days / 2 Nights','Gobarau Minaret|Katsina Emirate Palace|Katsina Museum|Kusugu Well|Central Mosque','Immerse yourself in the rich cultural and historical heritage of Katsina City. Visit all major historical landmarks, enjoy authentic Hausa cuisine, and experience the warmth of Katsina hospitality led by certified professional guides.','Hotel Accommodation (2 nights)|Expert Guided Tours|Breakfast & Dinner|Air-conditioned Transport|All Entry Fees|Souvenir Pack|Travel Insurance','Personal Expenses|Souvenirs|Lunch|International Flights',75000,15,'heritage.jpg',1],
        ['Northern Katsina Adventure','5 Days / 4 Nights','Daura Ancient City Walls|Daura Museum|Ingawa Forest Reserve|Dutsin-Ma Rock Formation|Katsina Zoo','An exhilarating 5-day adventure covering the natural wonders and ancient sites of Northern Katsina. Trek through Ingawa Forest, scale the Dutsin-Ma rocks, and walk the ancient walls of Daura.','Hotel & Lodge Accommodation (4 nights)|All Meals|Air-conditioned Transport|Expert Guides|All Entry Fees|Activity Gear|First Aid Kit|Travel Insurance','Personal Expenses|Insurance Upgrade|Tips|Alcoholic Beverages',125000,10,'adventure.jpg',1],
        ['Katsina Cultural Immersion','7 Days / 6 Nights','All Major City Sites|Local Markets|Cultural Festivals|Traditional Villages|Artisan Workshops|Hausa Cooking Class','The ultimate Katsina experience — 7 days deep inside the culture, traditions, and daily life of Katsina State. Visit artisan workshops, attend cultural performances, cook traditional Hausa dishes, and stay in authentic village settings.','Premium Hotel (6 nights)|All Meals Including Cooking Class|Air-conditioned Transport|Expert Cultural Guide|All Entry & Activity Fees|Cultural Activity Kit|Souvenir Pack|Travel Insurance|Airport Transfer','Personal Expenses|International Flights|Visa Fees|Alcoholic Beverages',195000,8,'cultural.jpg',1],
        ['Daura Day Trip','1 Day','Daura City Walls|Daura Museum|Ancient Palace of Daura|Daura Local Market','A well-paced day trip to the ancient city of Daura — birthplace of Hausa civilisation. Visit the ancient walls, Museum, and palace, then explore the vibrant local market for crafts and souvenirs.','Return Transport from Katsina City|Professional Guide|Lunch|All Entry Fees|Bottled Water','Personal Expenses|Dinner|Souvenirs|Snacks',18000,20,'daura_day.jpg',0],
        ['Eco-Nature Weekend Retreat','2 Days / 1 Night','Ingawa Forest Reserve|Dutsin-Ma Rock Formation|Local Farms|Village Homestay','A refreshing 2-day escape into the natural landscapes of Katsina State. Combines bird watching, nature trails, rock climbing, and a genuine village homestay experience.','Lodge/Homestay Accommodation (1 night)|All Meals|Transport|Hiking & Activity Gear|Bird Watching Guide|Farm Visit','Personal Expenses|Insurance|Tips|Alcoholic Beverages',45000,12,'eco.jpg',0],
        ['Katsina City Highlights','4 Hours','Gobarau Minaret|Katsina Museum|Emirate Palace (exterior)|Central Market','A fast-paced half-day highlights tour for visitors with limited time. See the Gobarau Minaret, Museum, and Emirate Palace before a vibrant walk through the Central Market.','Transport|Professional Guide|All Entry Fees|Bottled Water','Meals|Personal Expenses|Souvenirs',12000,25,'highlights.jpg',0],
    ];
    $s = $pdo->prepare("INSERT INTO tour_packages (title,duration,destinations,description,inclusions,exclusions,price,max_persons,image_url,featured) VALUES (?,?,?,?,?,?,?,?,?,?)");
    foreach ($packages as $p) $s->execute($p);

    $bookings = [
        ['KTS-A1B2C3-2025',null,'hotel',1,'Katsina Presidential Hotel','2025-03-15','2025-03-18',2,270000,'Alhaji Musa Abdullahi','musa@example.com','08012345678','Non-smoking room','bank_transfer','paid','completed'],
        ['KTS-D4E5F6-2025',null,'package',1,'Katsina Heritage Trail','2025-04-10','2025-04-12',4,300000,'Dr. Amina Yusuf','amina@example.com','08023456789','Vegetarian meals','card','paid','completed'],
        ['KTS-G7H8I9-2025',null,'attraction',1,'Gobarau Minaret','2025-04-20',null,3,1500,'James Thompson','james@example.com','08034567890',null,'cash','pending','confirmed'],
        ['KTS-J1K2L3-2025',null,'hotel',2,'Dandali Guest House','2025-05-01','2025-05-03',1,30000,'Fatima Ibrahim','fatima@example.com','08045678901','Early check-in','bank_transfer','paid','confirmed'],
        ['KTS-M4N5O6-2025',null,'package',2,'Northern Katsina Adventure','2025-05-15','2025-05-19',2,250000,'Chidi Okafor','chidi@example.com','08056789012','Need hiking boots size 44','card','paid','confirmed'],
        ['KTS-P7Q8R9-2025',null,'attraction',2,'Katsina Emirate Palace','2025-06-01',null,5,5000,'Hauwa Suleiman','hauwa@example.com','08067890123','Group of students from ABU Zaria','cash','pending','confirmed'],
        ['KTS-S1T2U3-2025',null,'package',3,'Katsina Cultural Immersion','2025-07-05','2025-07-11',2,390000,'Prof. David Nwosu','david@example.com','08078901234','Academic research trip','bank_transfer','paid','confirmed'],
    ];
    $s = $pdo->prepare("INSERT INTO bookings (booking_ref,user_id,booking_type,item_id,item_name,checkin_date,checkout_date,persons,total_amount,guest_name,guest_email,guest_phone,special_requests,payment_method,payment_status,booking_status) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    foreach ($bookings as $b) $s->execute($b);

    $reviews = [
        [1,'Ibrahim Suleiman',5,'The Gobarau Minaret is absolutely breathtaking! A must-visit for anyone interested in West African history. Our guide was incredibly knowledgeable and brought the history to life.'],
        [1,'Ngozi Okonkwo',5,'I had no idea such a treasure existed in Nigeria. This place deserves far more international attention. Ancient, beautiful, and perfectly maintained.'],
        [2,'Dr. Fatima Hassan',5,'The Emirate Palace exceeded all my expectations. The architecture is stunning and the royal guards were courteous. Truly unforgettable.'],
        [2,'James O. Thompson',4,'A genuinely impressive royal palace. The scale and craftsmanship are remarkable. Book a guided tour in advance for the full experience.'],
        [4,'Aisha Bello',5,'The Katsina Museum is well curated and the staff are extremely helpful. I spent over two hours here and still felt I had not seen everything. Highly recommended.'],
        [6,'Ahmed Garba',5,'Walking along the ancient Daura city walls was a deeply moving experience. You can feel the weight of history with every step.'],
        [8,'Sarah O. Williams',4,'The Dutsin-Ma rocks are spectacular at sunrise. The hike is challenging but completely worth it. Well-maintained trails.'],
    ];
    $s = $pdo->prepare("INSERT INTO reviews (attraction_id,reviewer_name,rating,comment) VALUES (?,?,?,?)");
    foreach ($reviews as $r) $s->execute($r);

    $pdo->exec("INSERT INTO contacts (name,email,subject,message,status) VALUES
        ('Aliyu Dangana','aliyu@example.com','Tour Package Information','Good day. I am planning a family trip to Katsina with my wife and three children in August. Could you please provide more details about the Katsina Heritage Trail package? We are interested to know if it is suitable for children aged 8-14.','unread'),
        ('Mrs. Grace Adeleke','grace@example.com','Hotel Recommendation','Hello, I will be attending a conference in Katsina in September and looking for a comfortable hotel close to Government House. Could you recommend the best options? Budget is not a major concern.','read'),
        ('Yusuf Al-Hassan','yusuf@example.com','Booking Assistance','I tried to book the Northern Katsina Adventure package for a group of 8 but am having difficulty completing the booking. Please could someone contact me on 08099887766?','unread')");
}
