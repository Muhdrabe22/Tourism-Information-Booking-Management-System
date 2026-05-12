-- ============================================================
-- KATSINA TOURISM INFORMATION & BOOKING MANAGEMENT SYSTEM
-- Database: MySQL / MariaDB
-- Version: 1.0
-- Created: 2025
-- ============================================================

CREATE DATABASE IF NOT EXISTS `katsina_tourism` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `katsina_tourism`;

-- ============================================================
-- TABLE: users
-- ============================================================
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `fullname` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL UNIQUE,
  `phone` VARCHAR(20) DEFAULT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('user','admin') DEFAULT 'user',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE: attractions
-- ============================================================
DROP TABLE IF EXISTS `attractions`;
CREATE TABLE `attractions` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(200) NOT NULL,
  `category` VARCHAR(80) NOT NULL,
  `location` VARCHAR(150) NOT NULL,
  `description` TEXT,
  `highlights` TEXT,
  `entry_fee` DECIMAL(10,2) DEFAULT 0.00,
  `opening_hours` VARCHAR(100),
  `image_url` VARCHAR(255),
  `rating` DECIMAL(3,1) DEFAULT 0.0,
  `review_count` INT(11) DEFAULT 0,
  `featured` TINYINT(1) DEFAULT 0,
  `status` ENUM('active','inactive') DEFAULT 'active',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE: hotels
-- ============================================================
DROP TABLE IF EXISTS `hotels`;
CREATE TABLE `hotels` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(200) NOT NULL,
  `location` VARCHAR(150) NOT NULL,
  `description` TEXT,
  `amenities` TEXT,
  `price_per_night` DECIMAL(10,2) NOT NULL,
  `star_rating` TINYINT(1) DEFAULT 3,
  `image_url` VARCHAR(255),
  `contact_phone` VARCHAR(30),
  `contact_email` VARCHAR(150),
  `available_rooms` INT(11) DEFAULT 10,
  `status` ENUM('active','inactive') DEFAULT 'active',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE: tour_packages
-- ============================================================
DROP TABLE IF EXISTS `tour_packages`;
CREATE TABLE `tour_packages` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `title` VARCHAR(200) NOT NULL,
  `duration` VARCHAR(80) NOT NULL,
  `destinations` TEXT NOT NULL,
  `description` TEXT,
  `inclusions` TEXT,
  `exclusions` TEXT,
  `price` DECIMAL(10,2) NOT NULL,
  `max_persons` INT(11) DEFAULT 10,
  `image_url` VARCHAR(255),
  `featured` TINYINT(1) DEFAULT 0,
  `status` ENUM('active','inactive') DEFAULT 'active',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE: bookings
-- ============================================================
DROP TABLE IF EXISTS `bookings`;
CREATE TABLE `bookings` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `booking_ref` VARCHAR(30) NOT NULL UNIQUE,
  `user_id` INT(11) DEFAULT NULL,
  `booking_type` ENUM('hotel','package','attraction') NOT NULL,
  `item_id` INT(11) NOT NULL,
  `item_name` VARCHAR(200) NOT NULL,
  `checkin_date` DATE DEFAULT NULL,
  `checkout_date` DATE DEFAULT NULL,
  `persons` INT(11) DEFAULT 1,
  `total_amount` DECIMAL(12,2) NOT NULL,
  `guest_name` VARCHAR(150) NOT NULL,
  `guest_email` VARCHAR(150) NOT NULL,
  `guest_phone` VARCHAR(30) NOT NULL,
  `special_requests` TEXT,
  `payment_method` VARCHAR(50) DEFAULT 'bank_transfer',
  `payment_status` ENUM('pending','paid','failed','refunded') DEFAULT 'pending',
  `booking_status` ENUM('confirmed','pending','cancelled','completed') DEFAULT 'confirmed',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_user` (`user_id`),
  CONSTRAINT `fk_booking_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE: reviews
-- ============================================================
DROP TABLE IF EXISTS `reviews`;
CREATE TABLE `reviews` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `user_id` INT(11) DEFAULT NULL,
  `attraction_id` INT(11) NOT NULL,
  `reviewer_name` VARCHAR(150) NOT NULL,
  `rating` TINYINT(1) NOT NULL CHECK (`rating` BETWEEN 1 AND 5),
  `comment` TEXT,
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `fk_attraction` (`attraction_id`),
  CONSTRAINT `fk_review_attraction` FOREIGN KEY (`attraction_id`) REFERENCES `attractions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- ============================================================
-- TABLE: contacts
-- ============================================================
DROP TABLE IF EXISTS `contacts`;
CREATE TABLE `contacts` (
  `id` INT(11) NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(150) NOT NULL,
  `email` VARCHAR(150) NOT NULL,
  `subject` VARCHAR(200),
  `message` TEXT NOT NULL,
  `status` ENUM('unread','read') DEFAULT 'unread',
  `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- ============================================================
-- DATA: Admin User
-- Password: admin123
-- ============================================================
INSERT INTO `users` (`fullname`, `email`, `phone`, `password`, `role`) VALUES
('Admin User', 'admin@katsinatourism.gov.ng', '08012345678', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- ============================================================
-- DATA: Attractions
-- ============================================================
INSERT INTO `attractions` (`name`, `category`, `location`, `description`, `highlights`, `entry_fee`, `opening_hours`, `image_url`, `rating`, `review_count`, `featured`) VALUES
('Gobarau Minaret', 'Historical', 'Katsina City', 'One of the oldest minarets in West Africa, the Gobarau Minaret stands as a powerful testament to the Islamic civilization that flourished in Katsina over a thousand years ago. Built in the 15th century, this five-storey mud brick structure is a symbol of Katsina\'s rich heritage and one of Nigeria\'s most important historical monuments.', 'Ancient Architecture|Islamic Heritage|Historical Tours|Photography|Guided Tours', 500.00, '8:00 AM - 6:00 PM', 'gobarau.jpg', 4.8, 245, 1),

('Katsina Emirate Palace', 'Cultural', 'Katsina City', 'The magnificent palace of the Emir of Katsina is a breathtaking architectural masterpiece that has stood for centuries. Showcasing the finest traditional Hausa-Fulani architecture, the palace is home to the royal family and reflects the grandeur of Katsina\'s emirate system. Visitors are treated to an immersive experience of royal culture, traditions, and history.', 'Royal Palace|Cultural Tours|Photography|Guided Tours|Traditional Architecture', 1000.00, '9:00 AM - 5:00 PM', 'palace.jpg', 4.9, 389, 1),

('Kusugu Well (Dan Fodio\'s Well)', 'Historical', 'Katsina City', 'This historically significant well is associated with Sheikh Usman Dan Fodio, the revered Islamic scholar and founder of the Sokoto Caliphate. The well served as an important source of water during his time in Katsina and remains a pilgrimage site for those interested in the history of Islam and the Fulani Jihad in Northern Nigeria.', 'Islamic Heritage|History|Cultural Significance|Religious Site|Pilgrimage', 200.00, '7:00 AM - 7:00 PM', 'kusugu.jpg', 4.5, 156, 0),

('Katsina Museum', 'Cultural', 'Katsina City', 'The Katsina Museum houses one of the most extensive collections of artifacts from the ancient Katsina Kingdom. From traditional weapons and royal regalia to ancient manuscripts and colonial-era documents, the museum offers a comprehensive journey through Katsina\'s history spanning several centuries. It is an essential stop for history enthusiasts.', 'Artifacts|History|Cultural Education|Guided Tours|Ancient Manuscripts', 300.00, '9:00 AM - 5:00 PM', 'museum.jpg', 4.6, 201, 1),

('Katsina Zoo', 'Nature', 'Katsina City', 'The Katsina Zoo is home to a diverse collection of wildlife including lions, giraffes, crocodiles, zebras, and various bird species native to Northern Nigeria and the wider African continent. A favourite destination for families and school trips, the zoo also runs conservation education programmes.', 'Wildlife|Family Fun|Nature|Photography|Conservation|Education', 400.00, '8:00 AM - 6:00 PM', 'zoo.jpg', 4.3, 312, 0),

('Daura Ancient City Walls', 'Historical', 'Daura LGA', 'The ancient city walls of Daura are remnants of one of the original seven Hausa states, with a history stretching back over 1,000 years. According to Hausa oral tradition, Daura is the birthplace of the Hausa people, and these walls are among the most significant archaeological sites in all of Northern Nigeria.', 'Ancient History|Hausa Heritage|Archaeological Site|Photography|Guided Tours', 300.00, 'Always Open', 'daura.jpg', 4.7, 178, 1),

('Ingawa Forest Reserve', 'Nature', 'Ingawa LGA', 'A pristine and largely untouched forest reserve offering some of the best eco-tourism experiences in Katsina State. Visitors can enjoy guided bird watching tours, nature trails through indigenous flora, and the chance to spot rare wildlife. The reserve is a sanctuary for several endangered species.', 'Eco-Tourism|Bird Watching|Nature Trails|Photography|Hiking', 500.00, '6:00 AM - 6:00 PM', 'ingawa.jpg', 4.4, 89, 0),

('Dutsin-Ma Rock Formation', 'Nature', 'Dutsin-Ma LGA', 'The spectacular natural rock formations at Dutsin-Ma offer adventurous visitors the opportunity to hike, rock climb, and enjoy panoramic views of the stunning Katsina landscape. The formations are geological wonders millions of years in the making and provide incredible photographic opportunities at sunrise and sunset.', 'Hiking|Rock Climbing|Photography|Adventure|Scenic Views|Sunset', 200.00, 'Always Open', 'dutsinma.jpg', 4.6, 134, 1),

('Katsina Central Mosque', 'Cultural', 'Katsina City', 'One of the largest and most beautiful mosques in Northern Nigeria, the Katsina Central Mosque is an architectural gem that attracts both worshippers and tourists. The mosque\'s design blends traditional Hausa architecture with Islamic art, making it a remarkable cultural landmark.', 'Islamic Architecture|Photography|Cultural Heritage|Religious Site', 0.00, 'Always Open (guided tours by arrangement)', 'mosque.jpg', 4.7, 112, 0),

('Funtua Commercial Hub', 'Cultural', 'Funtua LGA', 'Funtua is a major commercial town in Katsina State known for its vibrant markets, groundnut production history, and industrial activity. The Funtua Market is one of the largest in the region and offers a rich cultural experience for visitors interested in local trade, crafts, and cuisine.', 'Local Market|Cultural Experience|Shopping|Food|Crafts|Commerce', 0.00, '8:00 AM - 7:00 PM', 'funtua.jpg', 4.1, 67, 0);


-- ============================================================
-- DATA: Hotels
-- ============================================================
INSERT INTO `hotels` (`name`, `location`, `description`, `amenities`, `price_per_night`, `star_rating`, `image_url`, `contact_phone`, `contact_email`, `available_rooms`) VALUES
('Katsina Presidential Hotel', 'Katsina City', 'Katsina\'s premier 5-star luxury hotel offering world-class amenities, impeccable service, and a prime location in the heart of the city. Perfect for business travellers, dignitaries, and tourists seeking the finest accommodation experience in Northern Nigeria. Features elegantly appointed rooms, gourmet dining, and comprehensive conference facilities.', 'Swimming Pool|Gym|Restaurant|Bar|Conference Hall|WiFi|AC|24hr Security|Room Service|Laundry|Parking|Airport Shuttle', 45000.00, 5, 'presidential.jpg', '064-123456', 'info@presidentialhotel.com', 50),

('Dandali Guest House', 'Katsina City', 'A warm and welcoming mid-range guest house that perfectly blends traditional Hausa hospitality with modern comforts. Conveniently located near major tourist attractions, Dandali Guest House is ideal for both leisure and business travellers looking for quality accommodation without the premium price tag.', 'Restaurant|WiFi|AC|Parking|Room Service|Laundry|24hr Reception|Breakfast', 15000.00, 3, 'dandali.jpg', '064-234567', 'info@dandali.com', 30),

('Zazzau Hotel', 'Katsina City', 'A clean, comfortable and affordable hotel that caters primarily to budget-conscious business travellers and tourists. Zazzau Hotel provides all essential amenities and is within easy reach of key government offices, the central business district, and major tourist sites in Katsina City.', 'WiFi|AC|Parking|24hr Reception|Breakfast|Security|TV', 8000.00, 2, 'zazzau.jpg', '064-345678', 'info@zazzauhotel.com', 40),

('Daura Heritage Inn', 'Daura LGA', 'A unique boutique hotel celebrating the ancient heritage of Daura, one of the original seven Hausa states. Ideally situated near the famous Daura City Walls and the Daura Museum, this inn provides guests with an immersive historical experience alongside modern comforts. Cultural shows and guided heritage tours are available.', 'Restaurant|WiFi|AC|Tour Guide|Cultural Shows|Parking|Room Service', 12000.00, 3, 'daura_inn.jpg', '064-456789', 'info@daurainn.com', 20),

('Dutsin-Ma Lodge', 'Dutsin-Ma LGA', 'An eco-friendly lodge nestled at the base of the famous Dutsin-Ma Rock Formations. This nature retreat offers guests breathtaking views, hiking guides, and a genuine connection with the natural environment of Katsina State. Ideal for eco-tourists, nature lovers, and adventure seekers.', 'Restaurant|WiFi|Parking|Hiking Guides|Nature Tours|Campfire Area|Packed Lunches', 10000.00, 3, 'dutsinma_lodge.jpg', '064-567890', 'info@dutsinmalodge.com', 15),

('Katsina Grand Suites', 'Katsina City', 'An upscale 4-star hotel offering spacious suites and superior amenities for the discerning traveller. Located in a quiet, secure neighbourhood of Katsina City, the Grand Suites are perfect for extended stays, corporate travellers and families seeking both comfort and privacy.', 'Swimming Pool|Restaurant|Bar|WiFi|AC|24hr Security|Room Service|Laundry|Conference Room|Parking|Gym', 28000.00, 4, 'grand_suites.jpg', '064-678901', 'info@katsinagrandsuites.com', 35);


-- ============================================================
-- DATA: Tour Packages
-- ============================================================
INSERT INTO `tour_packages` (`title`, `duration`, `destinations`, `description`, `inclusions`, `exclusions`, `price`, `max_persons`, `image_url`, `featured`) VALUES
('Katsina Heritage Trail', '3 Days / 2 Nights', 'Gobarau Minaret|Katsina Emirate Palace|Katsina Museum|Kusugu Well|Central Mosque', 'Immerse yourself in the rich cultural and historical heritage of Katsina City with this expertly guided 3-day tour. Visit all major historical and cultural landmarks, enjoy authentic Hausa cuisine, and experience the warmth of Katsina hospitality. Led by certified professional guides, this package is perfect for history enthusiasts, students, and cultural explorers.', 'Hotel Accommodation (2 nights)|Expert Guided Tours|Breakfast & Dinner|Air-conditioned Transport|All Entry Fees|Souvenir Pack|Travel Insurance', 'Personal Expenses|Souvenirs|Lunch|International Flights', 75000.00, 15, 'heritage.jpg', 1),

('Northern Katsina Adventure', '5 Days / 4 Nights', 'Daura Ancient City Walls|Daura Museum|Ingawa Forest Reserve|Dutsin-Ma Rock Formation|Katsina Zoo', 'An exhilarating 5-day adventure tour covering the natural wonders and ancient sites of Northern Katsina State. Trek through Ingawa Forest, scale the Dutsin-Ma rocks, and walk the ancient walls of Daura. This package is designed for adventurous souls who want to explore beyond the city and discover Katsina\'s hidden natural gems.', 'Hotel & Lodge Accommodation (4 nights)|All Meals|Air-conditioned Transport|Expert Guides|All Entry Fees|Activity Gear|First Aid Kit|Travel Insurance', 'Personal Expenses|Insurance Upgrade|Tips|Alcoholic Beverages', 125000.00, 10, 'adventure.jpg', 1),

('Katsina Cultural Immersion', '7 Days / 6 Nights', 'All Major City Sites|Local Markets|Cultural Festivals|Traditional Villages|Artisan Workshops|Hausa Cooking Class', 'The ultimate Katsina experience. This comprehensive 7-day immersion package takes you deep into the culture, traditions, and daily life of the people of Katsina State. Visit artisan workshops, attend cultural performances, cook traditional Hausa dishes, and spend time in authentic village settings. Truly unforgettable.', 'Premium Hotel (6 nights)|All Meals Including Cooking Class|Air-conditioned Transport|Expert Cultural Guide|All Entry & Activity Fees|Cultural Activity Kit|Souvenir Pack|Travel Insurance|Airport Transfer', 'Personal Expenses|International Flights|Visa Fees|Alcoholic Beverages', 195000.00, 8, 'cultural.jpg', 1),

('Daura Day Trip', '1 Day', 'Daura City Walls|Daura Museum|Ancient Palace of Daura|Daura Local Market', 'A well-paced day trip to the ancient and historically significant city of Daura — widely regarded as the birthplace of Hausa civilisation. Visit the ancient city walls, the Daura Museum, and the palace, before exploring the vibrant local market for crafts and souvenirs. Comfortable transport provided from Katsina City.', 'Return Transport from Katsina City|Professional Guide|Lunch|All Entry Fees|Bottled Water', 'Personal Expenses|Dinner|Souvenirs|Snacks', 18000.00, 20, 'daura_day.jpg', 0),

('Eco-Nature Weekend Retreat', '2 Days / 1 Night', 'Ingawa Forest Reserve|Dutsin-Ma Rock Formation|Local Farms|Village Homestay', 'A refreshing 2-day weekend escape into the natural landscapes of Katsina State. Perfect for those seeking a break from city life, this eco-retreat combines bird watching, nature trails, rock climbing, and a genuine village homestay experience. Connect with nature and local communities in a meaningful and sustainable way.', 'Lodge/Homestay Accommodation (1 night)|All Meals|Transport|Hiking & Activity Gear|Bird Watching Guide|Farm Visit', 'Personal Expenses|Insurance|Tips|Alcoholic Beverages', 45000.00, 12, 'eco.jpg', 0),

('Katsina City Highlights (Half Day)', '4 Hours', 'Gobarau Minaret|Katsina Museum|Emirate Palace (exterior)|Central Market', 'A fast-paced half-day highlights tour for visitors with limited time who still want to experience the very best of Katsina City. Visit the iconic Gobarau Minaret, the Katsina Museum, and the grounds of the Emirate Palace, before finishing with a vibrant walk through the Central Market.', 'Transport|Professional Guide|All Entry Fees|Bottled Water', 'Meals|Personal Expenses|Souvenirs', 12000.00, 25, 'highlights.jpg', 0);


-- ============================================================
-- DATA: Sample Bookings
-- ============================================================
INSERT INTO `bookings` (`booking_ref`, `user_id`, `booking_type`, `item_id`, `item_name`, `checkin_date`, `checkout_date`, `persons`, `total_amount`, `guest_name`, `guest_email`, `guest_phone`, `special_requests`, `payment_method`, `payment_status`, `booking_status`) VALUES
('KTS-A1B2C3-2025', NULL, 'hotel', 1, 'Katsina Presidential Hotel', '2025-03-15', '2025-03-18', 2, 270000.00, 'Alhaji Musa Abdullahi', 'musa@example.com', '08012345678', 'Non-smoking room please', 'bank_transfer', 'paid', 'completed'),
('KTS-D4E5F6-2025', NULL, 'package', 1, 'Katsina Heritage Trail', '2025-04-10', '2025-04-12', 4, 300000.00, 'Dr. Amina Yusuf', 'amina@example.com', '08023456789', 'Vegetarian meals preferred', 'card', 'paid', 'completed'),
('KTS-G7H8I9-2025', NULL, 'attraction', 1, 'Gobarau Minaret', '2025-04-20', NULL, 3, 1500.00, 'James Thompson', 'james@example.com', '08034567890', NULL, 'cash', 'pending', 'confirmed'),
('KTS-J1K2L3-2025', NULL, 'hotel', 2, 'Dandali Guest House', '2025-05-01', '2025-05-03', 1, 30000.00, 'Fatima Ibrahim', 'fatima@example.com', '08045678901', 'Early check-in if possible', 'bank_transfer', 'paid', 'confirmed'),
('KTS-M4N5O6-2025', NULL, 'package', 2, 'Northern Katsina Adventure', '2025-05-15', '2025-05-19', 2, 250000.00, 'Chidi Okafor', 'chidi@example.com', '08056789012', 'Need extra hiking boots size 44', 'card', 'paid', 'confirmed'),
('KTS-P7Q8R9-2025', NULL, 'attraction', 2, 'Katsina Emirate Palace', '2025-06-01', NULL, 5, 5000.00, 'Hauwa Suleiman', 'hauwa@example.com', '08067890123', 'Group of students from ABU Zaria', 'cash', 'pending', 'confirmed'),
('KTS-S1T2U3-2025', NULL, 'package', 3, 'Katsina Cultural Immersion', '2025-07-05', '2025-07-11', 2, 390000.00, 'Prof. David Nwosu', 'david@example.com', '08078901234', 'Academic research trip — need detailed itinerary', 'bank_transfer', 'paid', 'confirmed');


-- ============================================================
-- DATA: Sample Reviews
-- ============================================================
INSERT INTO `reviews` (`attraction_id`, `reviewer_name`, `rating`, `comment`) VALUES
(1, 'Ibrahim Suleiman', 5, 'The Gobarau Minaret is absolutely breathtaking! A must-visit for anyone interested in West African history and Islamic architecture. Our guide was incredibly knowledgeable and brought the history to life.'),
(1, 'Ngozi Okonkwo', 5, 'I had no idea such a treasure existed in Nigeria. This place deserves far more international attention. The minaret is ancient, beautiful, and perfectly maintained.'),
(2, 'Dr. Fatima Hassan', 5, 'The Emirate Palace exceeded all my expectations. The architecture is stunning and the royal guards were courteous. An unforgettable cultural experience.'),
(2, 'James O. Thompson', 4, 'A genuinely impressive royal palace. The scale and craftsmanship are remarkable. Would recommend booking a guided tour in advance for the full experience.'),
(4, 'Aisha Bello', 5, 'The Katsina Museum is well curated and the staff are extremely helpful. I spent over two hours here and still felt I had not seen everything. Highly recommended.'),
(6, 'Ahmed Garba', 5, 'Walking along the ancient Daura city walls was a deeply moving experience. You can feel the weight of history with every step. An incredible archaeological treasure.'),
(8, 'Sarah O. Williams', 4, 'The Dutsin-Ma rocks are spectacular at sunrise. The hike up is challenging but completely worth it for the views at the top. Well-maintained trails.');

-- Update review counts and ratings
UPDATE `attractions` SET
  `review_count` = (SELECT COUNT(*) FROM `reviews` WHERE `attraction_id` = `attractions`.`id`),
  `rating` = IFNULL((SELECT ROUND(AVG(`rating`), 1) FROM `reviews` WHERE `attraction_id` = `attractions`.`id`), `rating`);


-- ============================================================
-- DATA: Sample Contact Messages
-- ============================================================
INSERT INTO `contacts` (`name`, `email`, `subject`, `message`, `status`) VALUES
('Aliyu Dangana', 'aliyu@example.com', 'Tour Package Information', 'Good day. I am planning a family trip to Katsina with my wife and three children in August. Could you please provide more details about the Katsina Heritage Trail package? We are particularly interested in whether it is suitable for children aged 8-14. Thank you.', 'unread'),
('Mrs. Grace Adeleke', 'grace@example.com', 'Hotel Recommendation', 'Hello, I will be attending a conference in Katsina in September and I am looking for a comfortable hotel close to the Government House. Could you recommend the best options available? Budget is not a major concern — I prioritise cleanliness and good service.', 'read'),
('Yusuf Al-Hassan', 'yusuf@example.com', 'Booking Assistance', 'I tried to book the Northern Katsina Adventure package for a group of 8 people but I am having some difficulty completing the booking. Please could someone contact me to assist? My phone number is 08099887766.', 'unread');
