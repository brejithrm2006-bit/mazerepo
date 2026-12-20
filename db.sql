-- Import into a new, empty database selected in phpMyAdmin.
SET NAMES utf8mb4;

CREATE TABLE services (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(100) NOT NULL,
  en_title VARCHAR(255) NOT NULL,
  en_description TEXT NOT NULL,
  image_path VARCHAR(255) DEFAULT NULL,
  sort_order INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


ALTER TABLE services
  ADD COLUMN ar_title VARCHAR(255) NULL AFTER en_title,
  ADD COLUMN ar_description TEXT NULL AFTER en_description;

ALTER TABLE services
  ADD COLUMN media_json TEXT NULL;

CREATE TABLE contracts (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(100) NOT NULL,
  en_title VARCHAR(255) NOT NULL,
  en_description TEXT NOT NULL,
  image_path VARCHAR(255) DEFAULT NULL,
  media_json TEXT DEFAULT NULL,
  sort_order INT DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE about_sections (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(50) NOT NULL UNIQUE,
  title VARCHAR(255) DEFAULT NULL,
  content TEXT DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE about_stats (
  id INT AUTO_INCREMENT PRIMARY KEY,
  label VARCHAR(100) NOT NULL,
  value_display VARCHAR(50) NOT NULL,
  description VARCHAR(255) DEFAULT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE about_images (
  id INT AUTO_INCREMENT PRIMARY KEY,
  section_slug VARCHAR(50) NOT NULL,
  slot_key VARCHAR(50) NOT NULL,
  primary_image VARCHAR(255) DEFAULT NULL,
  hover_image VARCHAR(255) DEFAULT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  UNIQUE KEY uq_slot_key (slot_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO about_images (section_slug, slot_key, sort_order, is_active, primary_image, hover_image)
VALUES 
  ('commitment', 'commitment_1', 1, 1, '', ''),
  ('commitment', 'commitment_2', 2, 1, '', ''),
  ('commitment', 'commitment_3', 3, 1, '', '');



-- Main sections for Insights page
CREATE TABLE insights_sections (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(50) NOT NULL UNIQUE,      -- 'hero','featured_intro'
  title VARCHAR(255) DEFAULT NULL,
  content TEXT DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Featured article block
CREATE TABLE insights_featured (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  category VARCHAR(100) DEFAULT NULL,
  published_at DATE DEFAULT NULL,
  read_minutes INT DEFAULT NULL,
  summary TEXT DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Recent / other articles
CREATE TABLE insights_articles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  category_slug VARCHAR(50) NOT NULL,    -- safety, sustainability, technology, business, design, workforce
  category_label VARCHAR(100) NOT NULL,  -- "Safety", "Technology", etc.
  published_at DATE DEFAULT NULL,
  read_minutes INT DEFAULT NULL,
  excerpt TEXT DEFAULT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Optional diagonal image gallery (like About)
CREATE TABLE insights_images (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slot_key VARCHAR(50) NOT NULL,
  primary_image VARCHAR(255) DEFAULT NULL,
  hover_image VARCHAR(255) DEFAULT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  UNIQUE KEY uq_insights_slot (slot_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


INSERT INTO insights_sections (slug, title, content) VALUES
('hero',
 'Expert perspectives on construction and engineering.',
 'Read articles, thought leadership, and analysis from our team on safety, technology, sustainability, and market trends in construction.');

INSERT INTO insights_featured (title, category, published_at, read_minutes, summary)
VALUES (
 '5 Essential Construction Safety Practices for 2026',
 'Safety',
 '2026-01-10',
 5,
 'Safety is paramount on every site. This article explores current protocols and technologies that help reduce workplace incidents and improve overall project outcomes.'
);

INSERT INTO insights_articles (title, category_slug, category_label, published_at, read_minutes, excerpt, sort_order) VALUES
('The Rise of Sustainable Building Materials','sustainability','Sustainability','2026-01-05',7,'Eco‑friendly materials are reshaping construction. Discover new products and their impact on cost, performance, and regulatory compliance.',1),
('How BIM is Revolutionizing Project Management','technology','Technology','2025-12-28',6,'Building Information Modeling (BIM) improves coordination, clash detection, and documentation across all project stakeholders.',2),
('Navigating Rising Material Costs in Construction','business','Business','2025-12-20',8,'Learn strategies for managing volatility, securing supply, and protecting margins without reducing quality.',3),
('Top 10 Design Trends in Commercial Construction','design','Design','2025-12-15',5,'From flexible workspaces to biophilic design, see how modern concepts are changing offices and mixed‑use developments.',4),
('Addressing the Skilled Labor Shortage','workforce','Workforce','2025-12-10',6,'Explore solutions such as training programs, automation, and new recruitment strategies for the construction workforce.',5);

INSERT INTO insights_images (slot_key, sort_order) VALUES
('diagonal_1',1),
('diagonal_2',2),
('diagonal_3',3),
('diagonal_4',4);


-- Static text/content for contact page
CREATE TABLE contact_sections (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(50) NOT NULL UNIQUE,      -- 'hero','form_intro','note','visit_note'
  title VARCHAR(255) DEFAULT NULL,
  content TEXT DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Static contact details (phone/email/address)
CREATE TABLE contact_details (
  id INT AUTO_INCREMENT PRIMARY KEY,
  label VARCHAR(100) NOT NULL,           -- 'phone','email','office'
  value TEXT NOT NULL,
  extra TEXT DEFAULT NULL,               -- e.g. "Mon–Fri, 8:00 AM – 6:00 PM"
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Contact form submissions
CREATE TABLE contact_messages (
  id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(150) NOT NULL,
  email VARCHAR(200) NOT NULL,
  phone VARCHAR(50) NOT NULL,
  company VARCHAR(200) DEFAULT NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE contact_social_links (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  label VARCHAR(50) NOT NULL,     -- 'whatsapp', 'facebook', 'instagram'
  url   VARCHAR(255) NOT NULL,    -- full URL or phone for WA
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
             ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY uniq_label (label)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


INSERT INTO contact_sections (slug, title, content) VALUES
('hero', 'Get in touch with our team.',
 'We are here to answer your questions and discuss your upcoming projects. Fill out the form and our team will respond as soon as possible.'),
('form_intro', 'Send us a message',
 'Share your project details or questions and we will get back to you within one business day.'),
('note', NULL,
 'This form sends your message directly to our team. Your details are kept confidential.'),
('visit_note', NULL,
 'Visits by appointment to ensure access and proper site coordination.');

INSERT INTO contact_details (label, value, extra) VALUES
('phone', '+968-0000 0000', 'Monday – Friday, 8:00 AM – 6:00 PM'),
('email', 'info@muadhalzadjali.com', NULL),
('office', 'Behind Grand Muttrah, Ruwi\nMuscat, 112, Sultanate of Oman', NULL);

INSERT INTO contact_social_links (label, url, is_active) VALUES
('whatsapp',  '', 0),
('facebook',  '', 0),
('instagram', '', 0);



CREATE TABLE industry_sections (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(50) NOT NULL UNIQUE,      -- 'hero','trend_1','trend_2','trend_3','trend_4',
                                         -- 'forecast_2026','forecast_2027','forecast_2028',
                                         -- 'metrics','regions_intro'
  title VARCHAR(255) DEFAULT NULL,
  content TEXT DEFAULT NULL,
  extra JSON DEFAULT NULL,               -- optional: for structured stuff later
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


INSERT INTO industry_sections (slug, title, content) VALUES
('hero',
 'Trends, forecasts, and opportunities in construction.',
 'Stay informed about construction market growth, technology adoption, sustainability, and labor dynamics shaping the sector.'),

('trend_1',
 '+5–7% Market Growth',
 'The construction industry is projected to grow by 5–7% annually over the next five years, driven by infrastructure investment and housing demand.'),

('trend_2',
 '65% Technology Adoption',
 'Digital tools including BIM, drones, AI, and IoT are increasingly used for project planning, monitoring, and quality control.'),

('trend_3',
 '↑40% Sustainable Building',
 'Green building and higher‑efficiency projects are becoming standard considerations in many commercial developments.'),

('trend_4',
 '12% Labor Market Gap',
 'Ongoing skilled labor shortages are encouraging automation, training programs, and more competitive wages.'),

('forecast_2026',
 '2026 – Infrastructure Investment',
 'Government and private spending on roads, utilities, and public works is expected to accelerate.'),

('forecast_2027',
 '2027 – Smart Buildings',
 'IoT and smart systems in commercial and residential assets move toward mainstream adoption.'),

('forecast_2028',
 '2028 – Modular Construction',
 'Prefabricated and modular methods continue to gain share for faster, cost‑effective delivery.'),

('metrics',
 'Key Market Indicators',
 'Construction Spending (2026): $1.8T
Housing Starts: 1.5M units / year
Employment: 7.6M workers
Figures are illustrative, showing how market size, activity, and employment can trend upward in a growing sector.'),

('regions_intro',
 'Regional Activity Snapshot',
 'Construction activity varies by region and project type, with different growth drivers in each area.

High‑growth regions – strong residential and commercial development pipelines.
Urban centers – focus on mixed‑use projects, transport links, and infrastructure upgrades.
Industrial zones – demand for logistics, warehousing, and manufacturing facilities.');


CREATE TABLE ask_sections (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(50) NOT NULL UNIQUE,
  title VARCHAR(255) NOT NULL DEFAULT '',
  content TEXT NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
             ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- The public question form does not collect email; retain NOT NULL and supply its omitted value.
CREATE TABLE ask_questions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(255) DEFAULT NULL,
  email VARCHAR(255) NOT NULL DEFAULT '',
  question TEXT NOT NULL,
  is_published_faq TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE ask_faqs (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  question_text TEXT NOT NULL,
  answer_text   TEXT NOT NULL,
  source_question_id INT UNSIGNED DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  display_order INT UNSIGNED NOT NULL DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
             ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_ask_faqs_source
    FOREIGN KEY (source_question_id) REFERENCES ask_questions(id)
    ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


INSERT INTO ask_sections (slug, title, content) VALUES
('hero', '', ''),
('form_intro', '', '');

INSERT INTO ask_faqs (question_text, answer_text, display_order) VALUES
('What safety measures do you implement on your construction sites?',
 'We prioritize safety through comprehensive training programs, regular site inspections, and adherence to industry best practices to ensure a secure working environment for all personnel.', 1),
('How do you incorporate sustainability into your projects?',
 'Sustainability is integrated through the use of eco-friendly materials, energy-efficient designs, and waste reduction strategies to minimize environmental impact throughout the construction process.', 2),
('What technologies do you use to enhance project management?',
 'We leverage advanced technologies such as Building Information Modeling (BIM), drones for site monitoring, and project management software to improve coordination, efficiency, and communication across all stakeholders.', 3);



CREATE TABLE about_owner_popup (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    is_active TINYINT(1) NOT NULL DEFAULT 0,         -- 1 = show popup, 0 = hide
    owner_name VARCHAR(150) NOT NULL DEFAULT '',     -- e.g. "Muadh Al Zadjali"
    owner_title VARCHAR(200) NOT NULL DEFAULT '',    -- e.g. "Founder & Managing Director"
    photo_url VARCHAR(255) NOT NULL DEFAULT '',      -- path to photo (uploaded via admin)
    short_tagline VARCHAR(255) NOT NULL DEFAULT '',  -- brief line shown in the small bubble
    full_message TEXT NOT NULL,                      -- long message shown in animated popup
    updated_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO about_owner_popup
(is_active, owner_name, owner_title, photo_url, short_tagline, full_message)
VALUES
(0, '', '', '', '', '');


-- Table for location settings (single row, id=1)
CREATE TABLE location_settings (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    office_address TEXT NOT NULL,
    office_city VARCHAR(100) NOT NULL,
    office_postal VARCHAR(50) NOT NULL,
    office_country VARCHAR(100) NOT NULL,
    phone VARCHAR(100) NOT NULL,
    email VARCHAR(190) NOT NULL,
    business_hours TEXT NOT NULL,
    map_query VARCHAR(255) NOT NULL,        -- used in Google Maps search URL
    service_areas TEXT NOT NULL,            -- one bullet per line
    directions_text TEXT NOT NULL,
    need_directions_text TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO location_settings (
    office_address, office_city, office_postal, office_country,
    phone, email, business_hours, map_query,
    service_areas, directions_text, need_directions_text
) VALUES (
    'Behind Grand Muttrah, Ruwi',
    'Muscat',
    '112',
    'Sultanate of Oman',
    '+968-0000 0000',
    'info@muadhalzadjali.com',
    'Monday – Friday: 8:00 AM – 6:00 PM\nSaturday: 9:00 AM – 2:00 PM\nSunday: Closed',
    'Muadh+Al+Zadjali+Engineering+Ruwi+Muscat',
    "Greater Muscat Region – commercial, residential, and infrastructure works.\nSurrounding towns – residential developments and facility upgrades.\nIndustrial zones – specialized services for warehouses and plants.",
    'Use your preferred maps application and search for “Muadh Al Zadjali Engineering & Cont. Enterprises, Ruwi, Muscat” for turn‑by‑turn directions.',
    'Contact our office and our team will help you coordinate a visit, arrange a site inspection, or schedule a meeting.'
);

-- Site-wide branding managed from the admin dashboard.
CREATE TABLE IF NOT EXISTS site_settings (
  id TINYINT UNSIGNED PRIMARY KEY,
  powered_by_name VARCHAR(150) NOT NULL DEFAULT '',
  powered_by_url VARCHAR(2048) NOT NULL DEFAULT '',
  updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
