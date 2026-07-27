-- Varahi Infratech Database
-- Host: localhost
-- Server version: 8.0.30
-- PHP Version: 8.2

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- --------------------------------------------------------
-- Table structure for `admins`
-- --------------------------------------------------------

CREATE TABLE `admins` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','admin') NOT NULL DEFAULT 'admin',
  `status` tinyint NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Dumping data for table `admins`
-- Password: admin@123 (change after first login)
-- --------------------------------------------------------

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `role`, `status`, `created_at`) VALUES
(1, 'Super Admin', 'admin@varahiinfratech.com', '$2y$10$mbBpvrP9yXDtzYBrstZod.O/S1JDfkeUWSlxov//sew5fZShUdY1a', 'super_admin', 1, '2024-01-01 00:00:00');

-- --------------------------------------------------------
-- Table structure for `projects`
-- --------------------------------------------------------

CREATE TABLE `projects` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category` enum('residential','commercial','industrial','interior','fabrication') NOT NULL DEFAULT 'residential',
  `location` varchar(255) DEFAULT NULL,
  `completion_date` date DEFAULT NULL,
  `scope_of_work` text,
  `description` text,
  `featured` tinyint NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `category` (`category`),
  KEY `featured` (`featured`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `project_images`
-- --------------------------------------------------------

CREATE TABLE `project_images` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `project_id` int UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `project_id` (`project_id`),
  CONSTRAINT `project_images_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `enquiries`
-- --------------------------------------------------------

CREATE TABLE `enquiries` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `service` varchar(100) DEFAULT NULL,
  `project_location` varchar(255) DEFAULT NULL,
  `message` text,
  `status` enum('new','read','resolved') NOT NULL DEFAULT 'new',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `settings`
-- --------------------------------------------------------

CREATE TABLE `settings` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text,
  PRIMARY KEY (`id`),
  UNIQUE KEY `setting_key` (`setting_key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Dumping data for table `settings`
-- --------------------------------------------------------

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`) VALUES
(1, 'site_name', 'Varahi Infratech'),
(2, 'site_email', 'info@varahiinfratech.com'),
(3, 'site_phone', '+91 9741355129'),
(4, 'site_phone_2', '+91 8660297326'),
(5, 'site_address', 'Malleshpalya, Bangalore - 560075'),
(6, 'admin_email_1', 'info@varahiinfratech.com'),
(7, 'admin_email_2', 'contact@varahiinfratech.com'),
(8, 'working_hours', 'Monday - Saturday: 9:00 AM - 6:30 PM'),
(9, 'google_map', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3888.123!2d77.654!3d12.945!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTLCsDU2JzQyLjAiTiA3N8KwMzknMTQuNCJF!5e0!3m2!1sen!2sin!4v1'),
(10, 'meta_title', 'Varahi Infratech - Trusted Construction & Infrastructure Company in Bangalore'),
(11, 'meta_description', 'Varahi Infratech is a trusted construction and infrastructure company in Bangalore offering residential, commercial, industrial, interior, and fabrication solutions.'),
(12, 'whatsapp_number', '919741355129'),
(13, 'facebook_url', '#'),
(14, 'instagram_url', '#'),
(15, 'linkedin_url', '#'),
(16, 'youtube_url', '#');

-- --------------------------------------------------------
-- Sample data for projects
-- --------------------------------------------------------

INSERT INTO `projects` (`id`, `title`, `slug`, `category`, `location`, `completion_date`, `scope_of_work`, `description`, `featured`) VALUES
(1, 'Luxury Residential Villa', 'luxury-residential-villa', 'residential', 'Whitefield, Bangalore', '2024-06-15', 'Complete construction including foundation, structure, electrical, plumbing, interiors, and landscaping.', 'A 3,200 sq ft luxury villa with modern architecture, premium finishes, and sustainable design elements.', 1),
(2, 'Commercial Office Complex', 'commercial-office-complex', 'commercial', 'Electronic City, Bangalore', '2024-03-20', 'Structural construction, facade work, MEP installations, and interior fit-out.', 'A 40,000 sq ft Grade A commercial office building with state-of-the-art amenities and green building certification.', 1),
(3, 'Industrial Warehouse', 'industrial-warehouse', 'industrial', 'Hosur Road, Bangalore', '2024-09-10', 'Steel structure fabrication, foundation work, roofing, and electrical installations.', 'A 25,000 sq ft industrial warehouse with high bay storage, loading docks, and automated systems.', 1),
(4, 'Modern Interior Design', 'modern-interior-design', 'interior', 'Koramangala, Bangalore', '2024-05-30', 'Full interior design and execution including false ceiling, flooring, wall cladding, and furniture.', 'Contemporary 2 BHK apartment interior with minimalist design, smart home features, and custom furniture.', 1),
(5, 'MS Structure Fabrication', 'ms-structure-fabrication', 'fabrication', 'Peenya Industrial Area, Bangalore', '2024-08-15', 'Design, fabrication, and erection of MS structure including mezzanine floor, stairs, and railings.', 'Complete MS steel structure fabrication for a manufacturing facility with load capacity of 500 tons.', 0);

-- Note: Upload actual project images in uploads/projects/ folder via admin panel

COMMIT;
