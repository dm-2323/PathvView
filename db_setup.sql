-- Career Counseling Database Setup
-- Run this SQL in phpMyAdmin

CREATE DATABASE IF NOT EXISTS career_counseling;
USE career_counseling;

-- =============================================
-- USERS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    age INT DEFAULT NULL,
    education VARCHAR(100) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =============================================
-- ADMINS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Insert default admin (password: admin123)
INSERT INTO admins (username, password, full_name) VALUES
('admin', '$2y$10$8K1p/a0dL1LXMIgoEDFrwOfMQMOyMOSY2uG6dOOXR5MClEcJZZIHy', 'System Admin');

-- =============================================
-- TRAIT CATEGORIES
-- =============================================
CREATE TABLE IF NOT EXISTS trait_categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL UNIQUE,
    label VARCHAR(100) NOT NULL,
    description TEXT,
    icon VARCHAR(50) DEFAULT NULL
) ENGINE=InnoDB;

INSERT INTO trait_categories (name, label, description, icon) VALUES
('analytical', 'Analytical Thinking', 'Ability to analyze complex problems and data', '🔬'),
('creative', 'Creativity', 'Imagination, artistic ability, and innovation', '🎨'),
('social', 'Social Skills', 'Communication, empathy, and teamwork', '🤝'),
('technical', 'Technical Aptitude', 'Comfort with technology, systems, and tools', '💻'),
('leadership', 'Leadership', 'Decision-making, management, and influence', '👑'),
('organizational', 'Organization', 'Planning, structure, and attention to detail', '📋'),
('scientific', 'Scientific Curiosity', 'Research, experimentation, and discovery', '🧪'),
('entrepreneurial', 'Entrepreneurial Spirit', 'Risk-taking, innovation, and business sense', '🚀');

-- =============================================
-- QUESTIONS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS questions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question_text TEXT NOT NULL,
    question_order INT NOT NULL DEFAULT 0,
    category VARCHAR(50) DEFAULT 'general',
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO questions (question_text, question_order, category) VALUES
('When faced with a complex problem, what is your first instinct?', 1, 'problem_solving'),
('Which type of project excites you the most?', 2, 'interests'),
('How do you prefer to work?', 3, 'work_style'),
('Which subject did you enjoy most in school?', 4, 'academics'),
('What motivates you in a career?', 5, 'motivation'),
('How do you handle pressure and deadlines?', 6, 'temperament'),
('Which activity sounds most appealing for a weekend?', 7, 'personality'),
('What role do you naturally take in a group?', 8, 'social_role'),
('Which skill would you most like to develop?', 9, 'growth'),
('How important is creativity in your ideal job?', 10, 'values'),
('What kind of impact do you want your career to have?', 11, 'purpose'),
('Which work environment appeals to you most?', 12, 'environment');

-- =============================================
-- OPTIONS TABLE
-- =============================================
CREATE TABLE IF NOT EXISTS options (
    id INT AUTO_INCREMENT PRIMARY KEY,
    question_id INT NOT NULL,
    option_text VARCHAR(255) NOT NULL,
    option_order INT DEFAULT 0,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Q1: Problem solving
INSERT INTO options (question_id, option_text, option_order) VALUES
(1, 'Break it down into smaller parts and analyze each one', 1),
(1, 'Brainstorm creative and unconventional solutions', 2),
(1, 'Discuss it with others to get different perspectives', 3),
(1, 'Look for a technological solution or tool to help', 4);

-- Q2: Project type
INSERT INTO options (question_id, option_text, option_order) VALUES
(2, 'A data analysis project that uncovers hidden patterns', 1),
(2, 'Designing a brand identity or creative campaign', 2),
(2, 'Organizing a community event or social initiative', 3),
(2, 'Building a website or app from scratch', 4);

-- Q3: Work style
INSERT INTO options (question_id, option_text, option_order) VALUES
(3, 'Independently with deep focus time', 1),
(3, 'In a creative studio with flexible hours', 2),
(3, 'In a team with lots of collaboration', 3),
(3, 'Remotely with digital tools and systems', 4);

-- Q4: Favorite subject
INSERT INTO options (question_id, option_text, option_order) VALUES
(4, 'Mathematics or Science', 1),
(4, 'Art, Music, or Literature', 2),
(4, 'History, Psychology, or Sociology', 3),
(4, 'Computer Science or Engineering', 4);

-- Q5: Career motivation
INSERT INTO options (question_id, option_text, option_order) VALUES
(5, 'Solving challenging intellectual problems', 1),
(5, 'Expressing myself and creating something new', 2),
(5, 'Helping people and making a difference', 3),
(5, 'Building things and seeing them work', 4);

-- Q6: Handling pressure
INSERT INTO options (question_id, option_text, option_order) VALUES
(6, 'I create a logical plan and follow it step by step', 1),
(6, 'I thrive under pressure — it fuels my creativity', 2),
(6, 'I lean on my team and communicate openly', 3),
(6, 'I stay calm and use tools to stay organized', 4);

-- Q7: Weekend activity
INSERT INTO options (question_id, option_text, option_order) VALUES
(7, 'Reading a research paper or learning something new', 1),
(7, 'Visiting an art gallery or working on a creative project', 2),
(7, 'Volunteering or spending time with friends', 3),
(7, 'Tinkering with gadgets or coding a personal project', 4);

-- Q8: Group role
INSERT INTO options (question_id, option_text, option_order) VALUES
(8, 'The strategist who plans and analyzes', 1),
(8, 'The idea person who thinks outside the box', 2),
(8, 'The mediator who keeps everyone connected', 3),
(8, 'The doer who executes and builds', 4);

-- Q9: Skill development
INSERT INTO options (question_id, option_text, option_order) VALUES
(9, 'Data analysis and critical thinking', 1),
(9, 'Design thinking and visual communication', 2),
(9, 'Public speaking and emotional intelligence', 3),
(9, 'Programming and technical architecture', 4);

-- Q10: Creativity importance
INSERT INTO options (question_id, option_text, option_order) VALUES
(10, 'Not very — I prefer logic and structure', 1),
(10, 'Extremely — creativity is my core strength', 2),
(10, 'Moderately — I like creative collaboration', 3),
(10, 'I prefer technical creativity and problem-solving', 4);

-- Q11: Career impact
INSERT INTO options (question_id, option_text, option_order) VALUES
(11, 'Advancing knowledge and research', 1),
(11, 'Inspiring people through art and stories', 2),
(11, 'Directly improving people\'s lives', 3),
(11, 'Innovating technology for the future', 4);

-- Q12: Work environment
INSERT INTO options (question_id, option_text, option_order) VALUES
(12, 'A quiet lab or research facility', 1),
(12, 'A vibrant studio or co-working space', 2),
(12, 'A school, hospital, or community center', 3),
(12, 'A tech startup or innovation hub', 4);

-- =============================================
-- OPTION TRAITS (scoring map)
-- =============================================
CREATE TABLE IF NOT EXISTS option_traits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    option_id INT NOT NULL,
    trait_category_id INT NOT NULL,
    score INT NOT NULL DEFAULT 1,
    FOREIGN KEY (option_id) REFERENCES options(id) ON DELETE CASCADE,
    FOREIGN KEY (trait_category_id) REFERENCES trait_categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Map options to traits (option_id, trait_category_id, score)
-- Trait IDs: 1=analytical, 2=creative, 3=social, 4=technical, 5=leadership, 6=organizational, 7=scientific, 8=entrepreneurial

-- Q1 options
INSERT INTO option_traits (option_id, trait_category_id, score) VALUES
(1, 1, 3), (1, 6, 2),
(2, 2, 3), (2, 8, 2),
(3, 3, 3), (3, 5, 2),
(4, 4, 3), (4, 1, 1);

-- Q2 options
INSERT INTO option_traits (option_id, trait_category_id, score) VALUES
(5, 1, 3), (5, 7, 2),
(6, 2, 3), (6, 8, 1),
(7, 3, 3), (7, 5, 2),
(8, 4, 3), (8, 2, 1);

-- Q3 options
INSERT INTO option_traits (option_id, trait_category_id, score) VALUES
(9, 1, 2), (9, 7, 2),
(10, 2, 3), (10, 8, 1),
(11, 3, 3), (11, 5, 1),
(12, 4, 3), (12, 6, 1);

-- Q4 options
INSERT INTO option_traits (option_id, trait_category_id, score) VALUES
(13, 1, 3), (13, 7, 3),
(14, 2, 3), (14, 3, 1),
(15, 3, 3), (15, 5, 1),
(16, 4, 3), (16, 1, 2);

-- Q5 options
INSERT INTO option_traits (option_id, trait_category_id, score) VALUES
(17, 1, 3), (17, 7, 2),
(18, 2, 3), (18, 8, 1),
(19, 3, 3), (19, 5, 1),
(20, 4, 3), (20, 6, 1);

-- Q6 options
INSERT INTO option_traits (option_id, trait_category_id, score) VALUES
(21, 6, 3), (21, 1, 2),
(22, 2, 2), (22, 8, 3),
(23, 3, 3), (23, 5, 2),
(24, 4, 2), (24, 6, 2);

-- Q7 options
INSERT INTO option_traits (option_id, trait_category_id, score) VALUES
(25, 7, 3), (25, 1, 2),
(26, 2, 3), (26, 3, 1),
(27, 3, 3), (27, 5, 1),
(28, 4, 3), (28, 8, 1);

-- Q8 options
INSERT INTO option_traits (option_id, trait_category_id, score) VALUES
(29, 1, 2), (29, 5, 3),
(30, 2, 3), (30, 8, 2),
(31, 3, 3), (31, 5, 1),
(32, 4, 3), (32, 6, 2);

-- Q9 options
INSERT INTO option_traits (option_id, trait_category_id, score) VALUES
(33, 1, 3), (33, 7, 1),
(34, 2, 3), (34, 3, 1),
(35, 3, 3), (35, 5, 2),
(36, 4, 3), (36, 1, 1);

-- Q10 options
INSERT INTO option_traits (option_id, trait_category_id, score) VALUES
(37, 1, 3), (37, 6, 2),
(38, 2, 3), (38, 8, 1),
(39, 3, 2), (39, 2, 2),
(40, 4, 3), (40, 2, 1);

-- Q11 options
INSERT INTO option_traits (option_id, trait_category_id, score) VALUES
(41, 7, 3), (41, 1, 2),
(42, 2, 3), (42, 3, 1),
(43, 3, 3), (43, 5, 2),
(44, 4, 3), (44, 8, 2);

-- Q12 options
INSERT INTO option_traits (option_id, trait_category_id, score) VALUES
(45, 7, 3), (45, 1, 2),
(46, 2, 3), (46, 8, 1),
(47, 3, 3), (47, 5, 1),
(48, 4, 3), (48, 8, 2);

-- =============================================
-- CAREER PATHS
-- =============================================
CREATE TABLE IF NOT EXISTS career_paths (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL UNIQUE,
    description TEXT NOT NULL,
    icon VARCHAR(10) DEFAULT '💼',
    avg_salary VARCHAR(50) DEFAULT NULL,
    growth_outlook VARCHAR(50) DEFAULT NULL,
    education_needed VARCHAR(100) DEFAULT NULL,
    key_skills TEXT DEFAULT NULL,
    resources TEXT DEFAULT NULL,
    roadmap JSON DEFAULT NULL,
    top_institutes JSON DEFAULT NULL,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

INSERT INTO career_paths (title, slug, description, icon, avg_salary, growth_outlook, education_needed, key_skills, resources, roadmap, top_institutes) VALUES
('Software Engineer', 'software-engineer', 'Design, develop, and maintain software applications. Software engineers build the digital products and systems that power modern life, from mobile apps to cloud infrastructure.', '💻', '₹8,00,000 - ₹35,00,000', 'Very High (25%+)', 'Bachelor\'s in CS or related', 'Programming, Algorithms, System Design, Problem Solving, Git', 'freeCodeCamp.org, LeetCode, CS50 by Harvard', '["Complete 10+2 with Physics, Chemistry, and Mathematics (PCM).", "Appear for national level entrance exams like JEE Main, JEE Advanced, or BITSAT.", "Pursue a B.Tech or B.E. in Computer Science or Information Technology.", "Build a strong foundation in Data Structures, Algorithms, and at least one programming language (Java/Python/C++).", "Undertake internships and personal projects to build a strong portfolio.", "Participate in competitive programming and contribute to Open Source projects."]', '["Indian Institutes of Technology (IITs)", "National Institutes of Technology (NITs)", "BITS Pilani", "IIIT Hyderabad", "Delhi Technological University (DTU)"]'),

('Data Scientist', 'data-scientist', 'Extract insights from complex datasets using statistics, machine learning, and visualization. Data scientists drive critical business decisions with evidence-based analysis.', '📊', '₹10,00,000 - ₹45,00,000', 'Very High (35%+)', 'Bachelor\'s/Master\'s in Data Science, Stats, or CS', 'Python, R, SQL, Machine Learning, Statistics, Data Visualization', 'Kaggle, DataCamp, Coursera Data Science Specialization', '["Complete 10+2 with a focus on Mathematics.", "Earn a Bachelor\'s degree in Computer Science, Statistics, Mathematics, or Economics.", "Learn Python or R, SQL, and data visualization tools like Tableau or PowerBI.", "Master Statistical concepts and Machine Learning algorithms.", "Pursue a Master\'s degree (M.Tech/MS) or specialized certifications in Data Science/Analytics.", "Build projects using real-world datasets from platforms like Kaggle."]', '["Indian Statistical Institute (ISI) Kolkata", "IIT Madras (BS in Data Science)", "IIM Calcutta (Post Graduate Programme in Business Analytics)", "IIT Bombay", "Indian School of Business (ISB) Hyderabad"]'),

('UX/UI Designer', 'ux-ui-designer', 'Create intuitive, beautiful digital experiences. UX/UI designers research user needs and craft interfaces that are both functional and delightful.', '🎨', '₹6,00,000 - ₹25,00,000', 'High (13%)', 'Bachelor\'s in Design, HCI, or related', 'Figma, User Research, Prototyping, Visual Design, Wireframing', 'Interaction Design Foundation, Nielsen Norman Group, Dribbble', '["Complete 10+2 in any stream (Art/Science/Commerce).", "Appear for design entrance exams like UCEED or NID DAT.", "Pursue a Bachelor\'s in Design (B.Des) focusing on Interaction Design or Visual Communication.", "Learn industry-standard tools like Figma, Adobe XD, and Sketch.", "Study user psychology, color theory, and typography.", "Build a strong portfolio on Behance or Dribbble showcasing case studies."]', '["National Institute of Design (NID)", "Industrial Design Centre (IDC), IIT Bombay", "IIT Guwahati (Department of Design)", "Srishti Manipal Institute of Art, Design and Technology", "NIFT (National Institute of Fashion Technology)"]'),

('Clinical Psychologist', 'clinical-psychologist', 'Help individuals navigate mental health challenges through therapy, assessment, and evidence-based interventions. Psychologists make a profound difference in people\'s wellbeing.', '🧠', '₹4,00,000 - ₹15,00,000', 'High (14%)', 'Doctorate in Psychology (PsyD/PhD)', 'Active Listening, Empathy, CBT, Assessment, Research', 'APA Resources, Psychology Today, Coursera Psychology Courses', '["Complete 10+2 preferably with Psychology as a subject.", "Earn a Bachelor\'s degree (B.A./B.Sc.) in Psychology.", "Complete a Master\'s degree (M.A./M.Sc.) in Clinical Psychology.", "Pursue an M.Phil in Clinical Psychology from an RCI (Rehabilitation Council of India) recognized institute.", "Register as a Clinical Psychologist with the RCI.", "Consider a Ph.D. for advanced research and specialize in specific therapies (CBT, DBT)."]', '["NIMHANS, Bangalore", "Tata Institute of Social Sciences (TISS), Mumbai", "University of Delhi (DU)", "Ambedkar University, Delhi", "CIP (Central Institute of Psychiatry), Ranchi"]'),

('Marketing Manager', 'marketing-manager', 'Develop strategies to promote products and brands. Marketing managers blend creativity with analytics to reach audiences and drive business growth.', '📣', '₹7,00,000 - ₹30,00,000', 'Moderate (10%)', 'Bachelor\'s in Marketing or Business', 'Digital Marketing, SEO, Analytics, Content Strategy, Brand Management', 'HubSpot Academy, Google Digital Garage, Moz', '["Complete 10+2 in any stream (Commerce/Science/Humanities).", "Earn a Bachelor\'s degree in Business (BBA/BMS) or any other field.", "Appear for MBA entrance exams like CAT, XAT, SNAP, or NMAT.", "Pursue an MBA or PGDM with a specialization in Marketing.", "Gain experience through sales or marketing internships.", "Stay updated with Digital Marketing trends and SEO/SEM certifications."]', '["Indian Institutes of Management (IIM Ahmedabad, Bangalore, Calcutta)", "XLRI, Jamshedpur", "FMS, Delhi University", "MICA, Ahmedabad (Specialized for Marketing/Communication)", "SPJIMR, Mumbai"]'),

('Research Scientist', 'research-scientist', 'Push the boundaries of human knowledge through systematic investigation. Research scientists work in labs, universities, and R&D departments to discover breakthroughs.', '🔬', '₹6,00,000 - ₹22,00,000', 'High (17%)', 'Master\'s/PhD in a scientific field', 'Research Methods, Data Analysis, Scientific Writing, Lab Skills', 'ResearchGate, Google Scholar, Nature.com', '["Complete 10+2 with Science stream (PCM/PCB).", "Earn a Bachelor\'s degree (B.Sc./B.Stat/B.Math) in your field of interest.", "Pursue a Master\'s degree (M.Sc.) with a focus on research.", "Qualify for Junior Research Fellowship (JRF) through exams like CSIR-NET or GATE.", "Enroll in a Ph.D. program and conduct original research.", "Publish papers in international journals and collaborate with global research bodies."]', '["Indian Institute of Science (IISc), Bangalore", "Tata Institute of Fundamental Research (TIFR), Mumbai", "IISERs (Indian Institutes of Science Education and Research)", "Bhabha Atomic Research Centre (BARC)", "IIT Bombay / Delhi"]'),

('Entrepreneur / Startup Founder', 'entrepreneur', 'Build your own business from an idea to reality. Entrepreneurs identify market opportunities and create innovative solutions with calculated risk-taking.', '🚀', 'Variable (₹0 - Unlimited)', 'High', 'No formal requirement, MBA helpful', 'Business Planning, Fundraising, Leadership, Networking, Adaptability', 'Y Combinator Startup School, Indie Hackers, TechCrunch', '["Complete 10+2 and pursue a degree in any field (Engineering and Business are common).", "Analyze market problems and find innovative solutions.", "Develop a Minimum Viable Product (MVP).", "Learn about business models, fundraising, and team management.", "Network with mentors and fellow entrepreneurs through startup events.", "Apply for incubation programs at institutes or private accelerators."]', '["CIIE, IIM Ahmedabad", "FITT, IIT Delhi", "Society for Innovation and Entrepreneurship (SINE), IIT Bombay", "ISB (Indian School of Business)", "T-Hub, Hyderabad"]'),

('Teacher / Educator', 'teacher-educator', 'Shape the next generation by making complex ideas accessible and inspiring curiosity. Educators work in schools, universities, and ed-tech platforms.', '📚', '₹3,00,000 - ₹12,00,000', 'Steady (5%)', 'Bachelor\'s in Education or subject area', 'Communication, Patience, Curriculum Design, Mentoring', 'Khan Academy, Edutopia, Coursera for Campus', '["Complete 10+2 in your preferred stream.", "Earn a Bachelor\'s degree in your chosen subject.", "Pursue a Bachelor of Education (B.Ed.).", "Clear CTET (Central Teacher Eligibility Test) or State TET exams.", "Complete a Master\'s degree in your subject to teach higher secondary classes.", "Pursue an M.Ed. or Ph.D. in Education to become a teacher trainer or lecturer."]', '["CIE (Central Institute of Education), Delhi University", "Tata Institute of Social Sciences (TISS)", "RIEs (Regional Institutes of Education)", "Jamia Millia Islamia, New Delhi", "Banaras Hindu University (BHU)"]'),

('Product Manager', 'product-manager', 'Bridge the gap between business, technology, and design to ship products users love. Product managers define the vision and strategy for digital products.', '🎯', '₹12,00,000 - ₹50,00,000', 'High (15%)', 'Bachelor\'s in Business, CS, or related', 'Strategy, User Stories, Roadmapping, Agile, Stakeholder Management', 'Product School, Mind the Product, Lenny\'s Newsletter', '["Complete 10+2 and earn a degree in Engineering or Business.", "Gain 2-4 years of experience in Software Engineering, Design, or Marketing.", "Transition into Associate Product Manager (APM) roles or pursue an MBA.", "Learn about Agile methodology, User Stories, and Product Roadmapping.", "Master analytical tools (Google Analytics, Mixpanel) and design basics.", "Build side projects to showcase your ability to take a product from idea to launch."]', '["Indian School of Business (ISB)", "IIM Bangalore / Ahmedabad", "Product School (Global, but popular in India)", "FMS Delhi", "IIT Bombay (Management programs)"]'),

('Graphic Designer', 'graphic-designer', 'Communicate ideas visually through typography, imagery, and layout. Graphic designers create everything from brand identities to social media content.', '✏️', '₹4,00,000 - ₹15,00,000', 'Moderate (3%)', 'Bachelor\'s in Graphic Design or Fine Arts', 'Adobe Creative Suite, Typography, Color Theory, Branding, Layout', 'Behance, Canva Design School, Skillshare', '["Complete 10+2 in any stream.", "Appear for entrance exams for design colleges.", "Pursue a B.Des or a Diploma in Graphic Design/Fine Arts.", "Master tools like Adobe Photoshop, Illustrator, and InDesign.", "Study typography, layout design, and brand aesthetics.", "Work on freelance projects and build a diverse portfolio showcasing different styles."]', '["National Institute of Design (NID)", "NIFT (National Institute of Fashion Technology)", "Sir J. J. Institute of Applied Art, Mumbai", "Pearl Academy", "Srishti Manipal"]');


-- =============================================
-- CAREER TRAITS (maps careers to traits with weights)
-- =============================================
CREATE TABLE IF NOT EXISTS career_traits (
    id INT AUTO_INCREMENT PRIMARY KEY,
    career_path_id INT NOT NULL,
    trait_category_id INT NOT NULL,
    weight DECIMAL(3,2) NOT NULL DEFAULT 1.00,
    FOREIGN KEY (career_path_id) REFERENCES career_paths(id) ON DELETE CASCADE,
    FOREIGN KEY (trait_category_id) REFERENCES trait_categories(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Career trait mappings (career_id, trait_id, weight)
-- 1=Software Engineer
INSERT INTO career_traits (career_path_id, trait_category_id, weight) VALUES
(1, 4, 0.35), (1, 1, 0.30), (1, 6, 0.20), (1, 2, 0.15);

-- 2=Data Scientist
INSERT INTO career_traits (career_path_id, trait_category_id, weight) VALUES
(2, 1, 0.35), (2, 7, 0.25), (2, 4, 0.25), (2, 6, 0.15);

-- 3=UX/UI Designer
INSERT INTO career_traits (career_path_id, trait_category_id, weight) VALUES
(3, 2, 0.35), (3, 3, 0.25), (3, 4, 0.20), (3, 1, 0.20);

-- 4=Clinical Psychologist
INSERT INTO career_traits (career_path_id, trait_category_id, weight) VALUES
(4, 3, 0.40), (4, 7, 0.20), (4, 1, 0.20), (4, 5, 0.20);

-- 5=Marketing Manager
INSERT INTO career_traits (career_path_id, trait_category_id, weight) VALUES
(5, 2, 0.25), (5, 3, 0.25), (5, 8, 0.25), (5, 5, 0.25);

-- 6=Research Scientist
INSERT INTO career_traits (career_path_id, trait_category_id, weight) VALUES
(6, 7, 0.35), (6, 1, 0.30), (6, 6, 0.20), (6, 4, 0.15);

-- 7=Entrepreneur
INSERT INTO career_traits (career_path_id, trait_category_id, weight) VALUES
(7, 8, 0.35), (7, 5, 0.25), (7, 2, 0.20), (7, 3, 0.20);

-- 8=Teacher
INSERT INTO career_traits (career_path_id, trait_category_id, weight) VALUES
(8, 3, 0.35), (8, 5, 0.25), (8, 6, 0.20), (8, 2, 0.20);

-- 9=Product Manager
INSERT INTO career_traits (career_path_id, trait_category_id, weight) VALUES
(9, 5, 0.30), (9, 1, 0.25), (9, 3, 0.25), (9, 4, 0.20);

-- 10=Graphic Designer
INSERT INTO career_traits (career_path_id, trait_category_id, weight) VALUES
(10, 2, 0.40), (10, 4, 0.25), (10, 3, 0.20), (10, 8, 0.15);

-- =============================================
-- USER RESULTS
-- =============================================
CREATE TABLE IF NOT EXISTS user_results (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT DEFAULT NULL,
    session_id VARCHAR(100) DEFAULT NULL,
    career_1_id INT DEFAULT NULL,
    career_1_score DECIMAL(5,2) DEFAULT 0,
    career_2_id INT DEFAULT NULL,
    career_2_score DECIMAL(5,2) DEFAULT 0,
    career_3_id INT DEFAULT NULL,
    career_3_score DECIMAL(5,2) DEFAULT 0,
    trait_scores JSON DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
    FOREIGN KEY (career_1_id) REFERENCES career_paths(id) ON DELETE SET NULL,
    FOREIGN KEY (career_2_id) REFERENCES career_paths(id) ON DELETE SET NULL,
    FOREIGN KEY (career_3_id) REFERENCES career_paths(id) ON DELETE SET NULL
) ENGINE=InnoDB;

-- =============================================
-- RESULT DETAILS (per question answers)
-- =============================================
CREATE TABLE IF NOT EXISTS result_details (
    id INT AUTO_INCREMENT PRIMARY KEY,
    result_id INT NOT NULL,
    question_id INT NOT NULL,
    option_id INT NOT NULL,
    FOREIGN KEY (result_id) REFERENCES user_results(id) ON DELETE CASCADE,
    FOREIGN KEY (question_id) REFERENCES questions(id) ON DELETE CASCADE,
    FOREIGN KEY (option_id) REFERENCES options(id) ON DELETE CASCADE
) ENGINE=InnoDB;
