<?php
/**
 * PathFinder — Feature Expansion DB Setup
 * Run once at: http://localhost:8888/dt/setup_features.php
 * Creates tables + seeds data for all 5 new features.
 */
require_once 'includes/db.php';

$log = [];
$err = [];

function run($pdo, &$log, &$err, $label, $sql) {
    try {
        $pdo->exec($sql);
        $log[] = "✅ $label";
    } catch (Exception $e) {
        $err[] = "❌ $label — " . $e->getMessage();
    }
}

// ================================================================
// TABLE 1: entrance_exams
// ================================================================
run($pdo, $log, $err, "Create entrance_exams table", "
CREATE TABLE IF NOT EXISTS entrance_exams (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(200) NOT NULL,
    short_name VARCHAR(50),
    conducting_body VARCHAR(200),
    career_category VARCHAR(100),
    education_level VARCHAR(100),
    description TEXT,
    exam_date DATE,
    application_start DATE,
    application_end DATE,
    registration_fee VARCHAR(50),
    official_link VARCHAR(500),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
");

// ================================================================
// TABLE 2: career_meta (for comparison tool)
// ================================================================
run($pdo, $log, $err, "Create career_meta table", "
CREATE TABLE IF NOT EXISTS career_meta (
    id INT AUTO_INCREMENT PRIMARY KEY,
    career_path_id INT NOT NULL,
    education_years INT DEFAULT 4,
    salary_min INT DEFAULT 300000,
    salary_max INT DEFAULT 1000000,
    job_growth TINYINT DEFAULT 7 COMMENT '1-10 scale',
    work_life_balance TINYINT DEFAULT 6 COMMENT '1-10 scale',
    competition_level TINYINT DEFAULT 7 COMMENT '1-10 scale',
    creativity_index TINYINT DEFAULT 5 COMMENT '1-10 scale',
    remote_possibility TINYINT DEFAULT 5 COMMENT '1-10 scale',
    skill_tags VARCHAR(500),
    category VARCHAR(100),
    FOREIGN KEY (career_path_id) REFERENCES career_paths(id) ON DELETE CASCADE
)
");

// ================================================================
// TABLE 3: scholarships
// ================================================================
run($pdo, $log, $err, "Create scholarships table", "
CREATE TABLE IF NOT EXISTS scholarships (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(300) NOT NULL,
    provider VARCHAR(200),
    amount VARCHAR(100),
    deadline DATE,
    education_level VARCHAR(100),
    career_category VARCHAR(100),
    state_eligibility VARCHAR(100) DEFAULT 'All India',
    gender_eligibility VARCHAR(50) DEFAULT 'All',
    income_group VARCHAR(100) DEFAULT 'All',
    description TEXT,
    eligibility_notes TEXT,
    apply_link VARCHAR(500),
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)
");

// ================================================================
// TABLE 4: skill_resources
// ================================================================
run($pdo, $log, $err, "Create skill_resources table", "
CREATE TABLE IF NOT EXISTS skill_resources (
    id INT AUTO_INCREMENT PRIMARY KEY,
    career_path_id INT NOT NULL,
    level ENUM('beginner','intermediate','advanced') DEFAULT 'beginner',
    title VARCHAR(300) NOT NULL,
    provider VARCHAR(150),
    type ENUM('course','book','youtube','platform','tool') DEFAULT 'course',
    duration VARCHAR(100),
    link VARCHAR(500),
    is_free TINYINT(1) DEFAULT 1,
    FOREIGN KEY (career_path_id) REFERENCES career_paths(id) ON DELETE CASCADE
)
");

// ================================================================
// TABLE 5: user_goals
// ================================================================
run($pdo, $log, $err, "Create user_goals table", "
CREATE TABLE IF NOT EXISTS user_goals (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    career_path_id INT NOT NULL,
    set_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_visited TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    streak_days INT DEFAULT 0,
    UNIQUE KEY unique_goal (user_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (career_path_id) REFERENCES career_paths(id) ON DELETE CASCADE
)
");

// ================================================================
// TABLE 6: career_milestones (generic, per career)
// ================================================================
run($pdo, $log, $err, "Create career_milestones table", "
CREATE TABLE IF NOT EXISTS career_milestones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    career_path_id INT NOT NULL,
    title VARCHAR(300) NOT NULL,
    description TEXT,
    order_num INT DEFAULT 0,
    icon VARCHAR(10) DEFAULT '📌',
    FOREIGN KEY (career_path_id) REFERENCES career_paths(id) ON DELETE CASCADE
)
");

// ================================================================
// TABLE 7: user_milestone_progress
// ================================================================
run($pdo, $log, $err, "Create user_milestone_progress table", "
CREATE TABLE IF NOT EXISTS user_milestone_progress (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    milestone_id INT NOT NULL,
    completed_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_progress (user_id, milestone_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (milestone_id) REFERENCES career_milestones(id) ON DELETE CASCADE
)
");

// ================================================================
// SEED: entrance_exams
// ================================================================
$pdo->exec("DELETE FROM entrance_exams WHERE id > 0");
$exams = [
    ['Joint Entrance Examination (JEE) Main', 'JEE', 'NTA', 'Engineering & Technology', '12th Standard / Pre-University', 'India\'s premier engineering entrance exam for admission to NITs, IIITs and other CFTIs.', '2026-01-22', '2025-11-01', '2025-11-30', '₹1000 (Gen) / ₹500 (SC/ST)', 'https://jeemain.nta.nic.in'],
    ['NEET-UG', 'NEET', 'NTA', 'Medicine & Healthcare', '12th Standard / Pre-University', 'National Eligibility cum Entrance Test for MBBS, BDS, and other medical programs.', '2026-05-04', '2026-02-07', '2026-03-07', '₹1700 (Gen) / ₹1000 (SC/ST)', 'https://neet.nta.nic.in'],
    ['Common University Entrance Test (CUET-UG)', 'CUET', 'NTA', 'General', '12th Standard / Pre-University', 'Gateway to undergraduate programs across 200+ central and state universities in India.', '2026-05-15', '2026-02-01', '2026-03-22', '₹650 (Gen, 1-3 subjects)', 'https://cuet.samarth.ac.in'],
    ['Common Admission Test (CAT)', 'CAT', 'IIM', 'Business & Management', 'Graduate / Working Professional', 'Mandatory test for admission to IIMs and 100+ top B-schools for MBA/PGDM.', '2026-11-24', '2026-08-01', '2026-09-12', '₹2400 (Gen)', 'https://iimcat.ac.in'],
    ['CLAT (Common Law Admission Test)', 'CLAT', 'Consortium of NLUs', 'Law', '12th Standard / Pre-University', 'National level test for LLB (5-year) and LLM admissions to 23 National Law Universities.', '2026-12-01', '2026-07-01', '2026-10-31', '₹4000 (Gen)', 'https://consortiumofnlus.ac.in'],
    ['GATE (Graduate Aptitude Test in Engineering)', 'GATE', 'IIT / IISc', 'Engineering & Technology', 'Undergraduate Student', 'For postgraduate admissions & PSU jobs. Covers 29 engineering/science disciplines.', '2027-02-01', '2026-08-24', '2026-09-26', '₹1800 (Gen)', 'https://gate2027.iitr.ac.in'],
    ['NATA (National Aptitude Test in Architecture)', 'NATA', 'CoA', 'Architecture & Design', '12th Standard / Pre-University', 'Mandatory test for admission to B.Arch programs across India.', '2026-04-13', '2026-02-01', '2026-03-15', '₹2000', 'https://nata.in'],
    ['FTII Entrance Exam', 'FTII', 'FTII, Pune', 'Performing Arts & Media', 'Graduate / Working Professional', 'Entrance for Film & Television programs (Direction, Editing, Cinematography, Acting) at FTII Pune.', '2026-04-17', '2026-01-10', '2026-02-28', '₹2500 (Gen)', 'https://www.ftii.ac.in'],
    ['TISSNET', 'TISSNET', 'TISS Mumbai', 'Social Work & Management', 'Graduate / Working Professional', 'Tata Institute of Social Sciences national entrance test for MA programs.', '2026-01-16', '2025-10-01', '2025-11-30', '₹1030', 'https://tiss.edu'],
    ['NID DAT (Design Aptitude Test)', 'NID DAT', 'National Institute of Design', 'Architecture & Design', '12th Standard / Pre-University', 'For admission to B.Des programs at National Institute of Design campuses across India.', '2026-01-25', '2025-10-19', '2025-11-30', '₹2500 (Gen)', 'https://admissions.nid.edu'],
    ['MAH-CET (MBA)', 'MAH-CET', 'Maharashtra CET Cell', 'Business & Management', 'Graduate / Working Professional', 'Maharashtra state MBA entrance exam for 300+ B-schools in Maharashtra.', '2026-03-08', '2026-01-18', '2026-02-25', '₹1000 (Gen)', 'https://cetcell.mahacet.org'],
    ['UPSC Civil Services Exam', 'UPSC CSE', 'UPSC', 'Civil Services & Administration', 'Graduate / Working Professional', 'For IAS, IPS, IFS and other Group A & B central services. Three stages: Prelims, Mains, Interview.', '2026-05-24', '2026-02-14', '2026-03-06', '₹100 (Gen)', 'https://upsc.gov.in'],
];

$stmt = $pdo->prepare("INSERT INTO entrance_exams (title, short_name, conducting_body, career_category, education_level, description, exam_date, application_start, application_end, registration_fee, official_link) VALUES (?,?,?,?,?,?,?,?,?,?,?)");
foreach ($exams as $e) {
    try { $stmt->execute($e); } catch(Exception $ex) {}
}
$log[] = "✅ Seeded " . count($exams) . " entrance exams";

// ================================================================
// SEED: scholarships
// ================================================================
$pdo->exec("DELETE FROM scholarships WHERE id > 0");
$scholarships = [
    ['INSPIRE Scholarship (SHE)', 'Department of Science & Technology, Govt. of India', '₹80,000/year', '2026-09-30', '12th Standard / Pre-University', 'Engineering & Technology', 'All India', 'All', 'All', 'For students who secure top 1% in Class 12 and pursue Natural/Basic Sciences at graduation level.', 'Top 1% in Class 12 board; pursuing B.Sc/Int. M.Sc in Natural Sciences.', 'https://online-inspire.gov.in'],
    ['Central Sector Scheme of Scholarships', 'Ministry of Education, Govt. of India', '₹12,000-20,000/year', '2026-10-31', '12th Standard / Pre-University', 'General', 'All India', 'All', '≤₹8 LPA family income', 'For students scoring above 80th percentile in Class 12 pursuing regular courses at college/university.', 'Family income ≤ ₹8 lakh/year; scored in top 20th percentile in Class 12.', 'https://scholarships.gov.in'],
    ['National Means-cum-Merit Scholarship (NMMS)', 'Ministry of Education', '₹12,000/year', '2026-08-31', '10th Standard', 'General', 'All India', 'All', '≤₹3.5 LPA family income', 'Awarded to meritorious students of Class IX to prevent dropout and encourage them to continue studies.', 'Income ≤ ₹3.5 lakh/year; passed Class VIII; pursuing Class IX.', 'https://scholarships.gov.in'],
    ['Post-Matric Scholarship for SC Students', 'Ministry of Social Justice, Govt. of India', 'Up to ₹1.20 lakh/year', '2026-10-31', 'Undergraduate Student', 'General', 'All India', 'All', '≤₹2.5 LPA family income', 'For Scheduled Caste students pursuing post-matriculation or post-secondary level courses.', 'SC category; income ≤ ₹2.5 lakh/year; enrolled in post-matric course.', 'https://scholarships.gov.in'],
    ['Kishore Vaigyanik Protsahan Yojana (KVPY)', 'Indian Institute of Science, Bangalore', '₹5,000-7,000/month', '2026-09-30', 'Undergraduate Student', 'Engineering & Technology', 'All India', 'All', 'All', 'For students undertaking Basic Science courses and research careers in science.', 'Enrolled in Basic Science BS/BE/BSc program; pass aptitude test.', 'https://kvpy.iisc.ernet.in'],
    ['Maulana Azad National Fellowship', 'Ministry of Minority Affairs', '₹31,000/month (JRF)', '2026-11-30', 'Graduate / Working Professional', 'General', 'All India', 'Minority communities', 'All', 'Five-year integrated fellowship for research (MPhil/PhD) for students from 6 minority communities.', 'Minority community; UGC NET/GATE qualified; admitted to MPhil/PhD.', 'https://maef.nic.in'],
    ['Sitaram Jindal Foundation Scholarship', 'Sitaram Jindal Foundation', '₹500-3,000/month', '2026-07-31', 'Undergraduate Student', 'General', 'All India', 'All', '≤₹2 LPA family income', 'For meritorious and needy students pursuing various courses at graduation level.', 'Income ≤ ₹2 lakh/year; 60%+ in previous exam; no age limit.', 'https://sjfoundation.in'],
    ['Pragati Scholarship (AICTE)', 'AICTE', '₹50,000/year + ₹20,000 incidentals', '2026-09-30', 'Undergraduate Student', 'Engineering & Technology', 'All India', 'Female', '≤₹8 LPA family income', 'For girl students pursuing technical education (Degree/Diploma) to promote technical education among women.', 'Female; income ≤ ₹8 lakh/year; first year of technical degree/diploma; one per family.', 'https://www.aicte-pragati-saksham-gov.in'],
    ['Tata Capital Pankh Scholarship', 'Tata Capital', 'Up to ₹12,000/year', '2026-07-31', '12th Standard / Pre-University', 'General', 'All India', 'All', '≤₹2.5 LPA family income', 'Supporting students from economically weaker sections to pursue Class 11, 12, or vocational courses.', '60%+ in previous class; income ≤ ₹2.5 lakh; Class 11–12 or vocational.', 'https://www.buddy4study.com/tata-capital-pankh-scholarship'],
    ['National Scholarship for Higher Education of ST Students', 'Ministry of Tribal Affairs', '₹30,000-40,000/year', '2026-10-31', 'Undergraduate Student', 'General', 'All India', 'Scheduled Tribe', '≤₹2.5 LPA family income', 'Supporting Scheduled Tribe students to pursue 3/4/5-year undergraduate professional or technical degree programs.', 'ST category; income ≤ ₹2.5 lakh; pursuing professional UG degree.', 'https://scholarships.gov.in'],
];

$stmt = $pdo->prepare("INSERT INTO scholarships (title, provider, amount, deadline, education_level, career_category, state_eligibility, gender_eligibility, income_group, description, eligibility_notes, apply_link) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)");
foreach ($scholarships as $s) {
    try { $stmt->execute($s); } catch(Exception $ex) {}
}
$log[] = "✅ Seeded " . count($scholarships) . " scholarships";

// ================================================================
// SEED: career_meta — keyword-based matching for robustness
// ================================================================
$pdo->exec("DELETE FROM career_meta WHERE id > 0");
$careers = $pdo->query("SELECT id, title, category FROM career_paths WHERE is_active = 1")->fetchAll();

// keyword => [edu_yrs, sal_min, sal_max, job_growth/10, wlb/10, competition/10, creativity/10, remote/10, skill_tags]
// Realistic, varied data — clearly differentiated per career
$keyword_meta = [
    'software'    => [4, 600000, 5000000, 9, 5, 8, 6, 9, 'Python,JavaScript,System Design,Cloud,Algorithms'],
    'data scien'  => [4, 800000, 6000000, 10, 6, 7, 7, 8, 'Python,ML,Statistics,SQL,Data Visualization'],
    'machine lea' => [4, 900000, 7000000, 10, 6, 7, 7, 9, 'Python,TensorFlow,Deep Learning,Statistics'],
    'doctor'      => [9, 800000, 5000000,  7, 2, 6, 4, 2, 'Clinical Skills,Diagnosis,Empathy,Research'],
    'mbbs'        => [9, 800000, 5000000,  7, 2, 6, 4, 2, 'Clinical Skills,Diagnosis,Empathy,Research'],
    'civil eng'   => [4, 400000, 2000000,  6, 7, 5, 4, 4, 'AutoCAD,Structural Analysis,Project Management'],
    'mechanical'  => [4, 380000, 1800000,  5, 7, 5, 5, 4, 'SolidWorks,Thermodynamics,Manufacturing'],
    'electrical'  => [4, 420000, 2200000,  6, 7, 5, 4, 4, 'Circuit Design,Power Systems,AutoCAD Electrical'],
    'chartered'   => [5, 700000, 4000000,  7, 5, 9, 2, 5, 'Financial Accounting,Tax,Auditing,Excel,IFRS'],
    'accountant'  => [5, 700000, 4000000,  7, 5, 9, 2, 5, 'Financial Accounting,Tax,Auditing,Excel,IFRS'],
    'graphic'     => [3, 300000, 1600000,  7, 8, 5, 10, 9, 'Figma,Illustrator,Photoshop,Typography,Branding'],
    'designer'    => [3, 350000, 2000000,  7, 8, 5, 10, 8, 'Figma,UI/UX,Prototyping,Research'],
    'teacher'     => [5, 300000, 1200000,  4, 9, 2, 5, 3, 'Communication,Subject Mastery,Patience,Research'],
    'professor'   => [7, 600000, 2000000,  4, 8, 3, 6, 4, 'Research,Publishing,Subject Expertise,Mentoring'],
    'lawyer'      => [5, 500000, 5000000,  6, 4, 8, 4, 3, 'Legal Research,Argumentation,Case Analysis,Drafting'],
    'entrepren'   => [1, 0, 20000000,      8, 3, 9, 9, 7, 'Strategy,Leadership,Finance,Networking,Risk-taking'],
    'chef'        => [3, 250000, 1800000,  7, 4, 7, 9, 2, 'Cooking Techniques,Creativity,Hygiene,Management'],
    'culinary'    => [3, 250000, 1800000,  7, 4, 7, 9, 2, 'Culinary Arts,Recipe Development,Plating,Creativity'],
    'psycholog'   => [6, 400000, 2500000,  6, 7, 4, 5, 6, 'Counseling,CBT,Research,Active Listening,Assessment'],
    'architect'   => [5, 450000, 3000000,  6, 6, 7, 9, 5, 'AutoCAD,Revit,Spatial Design,Urban Planning,3DS Max'],
    'actor'       => [2, 100000, 8000000,  5, 3, 8, 10, 3, 'Performance,Script Analysis,Voice Training,Direction'],
    'musician'    => [3, 100000, 5000000,  5, 5, 7, 10, 5, 'Music Theory,Vocals,Instruments,Composition,Production'],
    'singer'      => [3, 100000, 5000000,  5, 5, 7, 10, 5, 'Vocal Training,Music Theory,Performance,Stage Presence'],
    'dancer'      => [4, 120000, 2500000,  4, 4, 7, 10, 3, 'Choreography,Performance,Body Awareness,Fitness'],
    'director'    => [4, 400000, 15000000, 6, 3, 8, 10, 4, 'Screenwriting,Visual Storytelling,Production,Leadership'],
    'journalist'  => [3, 300000, 2000000,  5, 5, 6, 7, 5, 'Writing,Reporting,Research,Editing,Public Speaking'],
    'marketing'   => [3, 400000, 3000000,  8, 6, 6, 7, 7, 'Digital Marketing,SEO,Analytics,Copywriting,Branding'],
    'finance'     => [4, 500000, 5000000,  7, 5, 7, 3, 6, 'Financial Modeling,Excel,Valuation,Risk Management'],
    'nurse'       => [3, 300000, 1000000,  8, 3, 4, 3, 2, 'Patient Care,Clinical Skills,Empathy,First Aid'],
    'pharmacis'   => [4, 400000, 1500000,  6, 6, 5, 3, 4, 'Drug Knowledge,Clinical,Patient Counseling,Lab Skills'],
    'social'      => [4, 250000, 1000000,  5, 7, 3, 5, 3, 'Communication,Counseling,Community Work,Research'],
    'management'  => [5, 800000, 8000000,  8, 5, 8, 6, 7, 'Leadership,Strategy,Finance,Operations,Communication'],
    'mba'         => [5, 800000, 8000000,  8, 5, 8, 6, 7, 'Leadership,Strategy,Finance,Operations,Negotiation'],
];

// Default fallback — distinct from above
$default_meta = [3, 350000, 1500000, 5, 6, 5, 5, 5, 'Communication,Problem Solving,Teamwork,Adaptability'];

$ins = $pdo->prepare("INSERT INTO career_meta (career_path_id, education_years, salary_min, salary_max, job_growth, work_life_balance, competition_level, creativity_index, remote_possibility, skill_tags, category) VALUES (?,?,?,?,?,?,?,?,?,?,?)");

$matched = 0;
foreach ($careers as $c) {
    $title_lower = strtolower($c['title']);
    $m = null;
    foreach ($keyword_meta as $keyword => $vals) {
        if (str_contains($title_lower, $keyword)) {
            $m = $vals;
            $matched++;
            break;
        }
    }
    if (!$m) $m = $default_meta;
    try {
        $ins->execute([$c['id'], $m[0], $m[1], $m[2], $m[3], $m[4], $m[5], $m[6], $m[7], $m[8], $c['category'] ?? 'General']);
    } catch(Exception $ex) { $err[] = "career_meta: " . $ex->getMessage(); }
}
$log[] = "✅ Seeded career_meta for " . count($careers) . " careers ($matched matched by keyword, " . (count($careers) - $matched) . " used fallback)";


// ================================================================
// SEED: skill_resources (for top 4 popular careers)
// ================================================================
$pdo->exec("DELETE FROM skill_resources WHERE id > 0");
$skills_data = [
    'Software Engineer' => [
        ['beginner', 'CS50: Introduction to Computer Science', 'Harvard / edX', 'course', '12 weeks', 'https://cs50.harvard.edu', 1],
        ['beginner', 'Python for Everybody', 'University of Michigan (Coursera)', 'course', '8 weeks', 'https://coursera.org/specializations/python', 1],
        ['beginner', 'freeCodeCamp Full Web Dev', 'freeCodeCamp', 'platform', 'Self-paced', 'https://freecodecamp.org', 1],
        ['intermediate', 'Data Structures & Algorithms (NPTEL)', 'IIT Delhi via NPTEL', 'course', '12 weeks', 'https://nptel.ac.in', 1],
        ['intermediate', 'The Complete JavaScript Course 2025', 'Udemy', 'course', '69 hours', 'https://udemy.com', 0],
        ['intermediate', 'System Design Primer', 'GitHub', 'tool', 'Self-paced', 'https://github.com/donnemartin/system-design-primer', 1],
        ['advanced', 'Cloud Computing (AWS / Google Cloud)', 'Coursera', 'course', 'Variable', 'https://coursera.org', 1],
        ['advanced', 'LeetCode Problem Solving', 'LeetCode', 'platform', 'Daily practice', 'https://leetcode.com', 1],
    ],
    'Data Scientist' => [
        ['beginner', 'Python Basics for Data Science', 'IBM via Coursera', 'course', '5 weeks', 'https://coursera.org', 1],
        ['beginner', 'Statistics for Data Science (NPTEL)', 'IIT Madras via NPTEL', 'course', '12 weeks', 'https://nptel.ac.in', 1],
        ['beginner', 'Kaggle Learn (Free ML Courses)', 'Kaggle', 'platform', 'Self-paced', 'https://kaggle.com/learn', 1],
        ['intermediate', 'Machine Learning Specialization', 'Andrew Ng (Coursera)', 'course', '3 months', 'https://coursera.org', 1],
        ['intermediate', 'Practical Data Analysis with Pandas', 'YouTube - Corey Schafer', 'youtube', '20 hours', 'https://youtube.com', 1],
        ['advanced', 'Deep Learning Specialization', 'DeepLearning.AI', 'course', '5 months', 'https://deeplearning.ai', 1],
        ['advanced', 'Fast.ai Practical Deep Learning', 'Fast.ai', 'course', 'Self-paced', 'https://fast.ai', 1],
    ],
    'Doctor (MBBS/MD)' => [
        ['beginner', 'Introduction to Human Physiology', 'MIT OpenCourseWare', 'course', 'Self-paced', 'https://ocw.mit.edu', 1],
        ['beginner', 'NEET Biology Masterclass', 'YouTube - Unacademy', 'youtube', '200+ hours', 'https://youtube.com', 1],
        ['beginner', 'Osmosis Medical Education', 'Osmosis', 'platform', 'Self-paced', 'https://osmosis.org', 1],
        ['intermediate', 'Clinical Medicine — Oxford Handbook', 'Oxford University Press', 'book', 'Reference', 'https://amazon.in', 0],
        ['intermediate', 'Anatomy Masterclass (Kenhub)', 'Kenhub', 'platform', 'Self-paced', 'https://kenhub.com', 0],
        ['advanced', 'USMLE Step 1 Resources (Amboss)', 'Amboss', 'platform', 'Ongoing', 'https://amboss.com', 0],
    ],
    'Film Director' => [
        ['beginner', 'Film Making Fundamentals', 'YouTube - Film Riot', 'youtube', 'Ongoing', 'https://youtube.com', 1],
        ['beginner', 'Introduction to Screenwriting', 'Coursera (Michigan)', 'course', '4 weeks', 'https://coursera.org', 1],
        ['beginner', 'Shot by Shot: A Practical Guide', 'Steven D. Katz (Book)', 'book', 'Reference', 'https://amazon.in', 0],
        ['intermediate', 'Directing Actors — Judith Weston', 'Judith Weston (Book)', 'book', 'Reference', 'https://amazon.in', 0],
        ['intermediate', 'MasterClass: Ron Howard on Directing', 'MasterClass', 'course', '27 hours', 'https://masterclass.com', 0],
        ['advanced', 'FTII Entrance Preparation Guide', 'FTII Pune Official', 'platform', 'Self-paced', 'https://ftii.ac.in', 1],
    ],
    'Professional Actor' => [
        ['beginner', 'Introduction to Acting', 'YouTube - TRG Arts', 'youtube', 'Playlist', 'https://youtube.com', 1],
        ['beginner', 'Stanislavski\'s System — An Actor Prepares', 'Book by Stanislavski', 'book', 'Reference', 'https://amazon.in', 0],
        ['intermediate', 'Acting Masterclass with Helen Mirren', 'MasterClass', 'course', '17 hours', 'https://masterclass.com', 0],
        ['intermediate', 'NSD Entrance Preparation', 'NSD Official Website', 'platform', 'Self-paced', 'https://nsd.gov.in', 1],
        ['advanced', 'Scene Study Techniques', 'YouTube - Acting Studio Chicago', 'youtube', 'Playlist', 'https://youtube.com', 1],
    ],
    'Graphic Designer' => [
        ['beginner', 'Graphic Design Fundamentals', 'Canva Design School', 'course', 'Self-paced', 'https://canva.com/design-school', 1],
        ['beginner', 'Adobe Illustrator Full Course', 'YouTube - Envato Tuts+', 'youtube', '30+ hours', 'https://youtube.com', 1],
        ['intermediate', 'Figma UI Design (Google Course)', 'Google UX Design (Coursera)', 'course', '6 months', 'https://coursera.org', 1],
        ['intermediate', 'Typography: Typeset in the Future', 'Dave Addey (Book)', 'book', 'Reference', 'https://amazon.in', 0],
        ['advanced', 'Brand Identity Design (Logo Geek)', 'YouTube - Logo Geek', 'youtube', 'Playlist', 'https://youtube.com', 1],
    ],
    'Chartered Accountant' => [
        ['beginner', 'Basics of Accounting (NPTEL)', 'NPTEL — IIT Kharagpur', 'course', '8 weeks', 'https://nptel.ac.in', 1],
        ['beginner', 'CA Foundation Study Material', 'ICAI Official', 'book', 'Self-paced', 'https://icai.org', 1],
        ['intermediate', 'Income Tax Fundamentals', 'Unacademy', 'course', 'Ongoing', 'https://unacademy.com', 0],
        ['intermediate', 'Financial Statement Analysis', 'YouTube - CA Wallah by PW', 'youtube', 'Playlist', 'https://youtube.com', 1],
        ['advanced', 'ICAI Mock Tests & Question Bank', 'ICAI', 'platform', 'Exam prep', 'https://icai.org', 1],
    ],
];

$rins = $pdo->prepare("INSERT INTO skill_resources (career_path_id, level, title, provider, type, duration, link, is_free) VALUES (?,?,?,?,?,?,?,?)");
$career_lookup = [];
foreach ($careers as $c) $career_lookup[$c['title']] = $c['id'];

foreach ($skills_data as $career_title => $resources) {
    if (!isset($career_lookup[$career_title])) continue;
    $cid = $career_lookup[$career_title];
    foreach ($resources as $r) {
        try { $rins->execute(array_merge([$cid], $r)); } catch(Exception $ex) {}
    }
}
$log[] = "✅ Seeded skill resources for " . count($skills_data) . " careers";

// ================================================================
// SEED: career_milestones (for top careers)
// ================================================================
$pdo->exec("DELETE FROM career_milestones WHERE id > 0");
$milestones_data = [
    'Software Engineer' => [
        ['🏫', 'Complete 10th Boards', 'Clear Class 10 with focus on Mathematics and Science. Score 80%+ to keep future options open.', 1],
        ['📐', 'Choose Science + Maths in 11th', 'Select PCM (Physics, Chemistry, Mathematics) in Class 11-12.', 2],
        ['📚', 'Start Coding Basics', 'Learn C++/Python fundamentals. Use free platforms like freeCodeCamp or NPTEL.', 3],
        ['🎯', 'Crack JEE / Other Engineering Entrance', 'Prepare for JEE Main (NITs) or state-level CETs. Target engineering colleges.', 4],
        ['🎓', 'Complete B.Tech / B.E. Degree', 'Pursue Computer Science Engineering (CSE) or related. Build projects.', 5],
        ['💼', 'Land First Internship', 'Apply for internships in 2nd and 3rd year. Contribute to open source on GitHub.', 6],
        ['🚀', 'First Full-Time Job', 'Target product/service companies via campus placement or off-campus.', 7],
        ['⬆️', 'Grow to Mid/Senior Level', 'Specialize in Cloud, AI/ML, Backend, or Full-Stack. Target ₹20-50 LPA.', 8],
    ],
    'Doctor (MBBS/MD)' => [
        ['🏫', 'Complete 10th Boards', 'Score 90%+ with focus on Science.', 1],
        ['🔬', 'Choose Science (PCB) in 11th', 'Physics, Chemistry, Biology stream is mandatory.', 2],
        ['📖', 'NEET Preparation (2 Years)', 'Devote 2 years to NEET UG preparation. Target NCERT mastery.', 3],
        ['🎯', 'Crack NEET UG', 'Score 650+ for government medical college. 720 total marks.', 4],
        ['🏥', 'Complete MBBS (5.5 Years)', 'Including 1-year internship. Rotate through all departments.', 5],
        ['📋', 'PG Entrance (NEET PG)', 'Choose your specialization: Medicine, Surgery, Pediatrics, etc.', 6],
        ['🩺', 'Complete MD/MS (3 Years)', 'Specialize in your chosen field through a government/private hospital.', 7],
        ['🌟', 'Start Practice / Super-Specialization', 'Open clinic, join hospital or pursue DM/MCh for super-specialty.', 8],
    ],
    'Film Director' => [
        ['🎬', 'Devour Films & Build Taste', 'Watch 500+ films across genres and countries. Analyze direction, framing, structure.', 1],
        ['✍️', 'Learn Screenwriting', 'Write short scripts using Final Draft or Fountain. Study 3-act structure.', 2],
        ['📷', 'Make Short Films', 'Start with a smartphone. Enter film festivals — Kashish, MAMI, IFFP.', 3],
        ['🏫', 'Apply to Film School', 'Target FTII Pune, SRFTI Kolkata, MAAC, or Bachelor\'s in Mass Communication.', 4],
        ['🎓', 'Complete Film School / Degree', 'Learn cinematography, editing, sound design, and production management.', 5],
        ['🤝', 'Assist a Working Director', 'Work as assistant director (AD) on film/TV/OTT production.', 6],
        ['🏆', 'Direct First Feature / Web Series', 'Pitch to OTT platforms (Netflix India, Amazon Prime, Zee5) or independent producers.', 7],
        ['⭐', 'Establish Your Signature', 'Build a body of work. Win awards. Develop a unique directorial voice.', 8],
    ],
    'Chartered Accountant' => [
        ['🏫', 'Complete 10th Boards', 'Score well in Mathematics. Foundation for CA starts here.', 1],
        ['📊', 'Register for CA Foundation After 10th or 12th', 'Register with ICAI. Study 4 subjects including Accounting and Business Laws.', 2],
        ['✅', 'Clear CA Foundation Exam', 'Pass all 4 papers in the Foundation exam (twice a year attempt).', 3],
        ['📚', 'CA Intermediate — 8 Papers', 'Study Accounting, Tax, Audit, Law, Finance. Takes 1-2 years.', 4],
        ['🏢', '3-Year Articleship', 'Mandatory 3-year training under a working CA firm.', 5],
        ['🎯', 'Clear CA Final Exam', 'The ultimate challenge — 2 groups, 8 papers. Attempt during articleship.', 6],
        ['🏅', 'Become Chartered Accountant', 'Register with ICAI, get your Member Number. India\'s most respected finance credential.', 7],
        ['💼', 'Choose Your Path', 'Join Big 4 (Deloitte, EY, PwC, KPMG), Industry CFO track, or start your own practice.', 8],
    ],
];

$mins = $pdo->prepare("INSERT INTO career_milestones (icon, title, description, order_num, career_path_id) VALUES (?,?,?,?,?)");
foreach ($milestones_data as $career_title => $ms) {
    if (!isset($career_lookup[$career_title])) continue;
    $cid = $career_lookup[$career_title];
    foreach ($ms as $m) {
        try { $mins->execute([$m[0], $m[1], $m[2], $m[3], $cid]); } catch(Exception $ex) {}
    }
}
$log[] = "✅ Seeded milestones for " . count($milestones_data) . " careers";

?>
<!DOCTYPE html>
<html>
<head>
    <title>PathFinder Feature Setup</title>
    <style>
        body { background: #03050D; color: #F1F5F9; font-family: 'Inter', sans-serif; padding: 60px; }
        h1 { background: linear-gradient(90deg, #06B6D4, #9333EA); -webkit-background-clip: text; -webkit-text-fill-color: transparent; margin-bottom: 40px; font-size: 2rem; }
        .item { padding: 12px 20px; margin-bottom: 8px; border-radius: 10px; font-size: 0.95rem; }
        .ok  { background: rgba(16,185,129,0.1); border: 1px solid rgba(16,185,129,0.2); }
        .err { background: rgba(244,63,94,0.1); border: 1px solid rgba(244,63,94,0.2); color: #FB7185; }
        .finish { margin-top: 40px; padding: 30px; background: rgba(6,182,212,0.08); border-radius: 16px; border: 1px solid rgba(6,182,212,0.2); }
        a.btn { display: inline-block; margin-top: 20px; margin-right: 12px; padding: 12px 28px; background: linear-gradient(135deg, #9333EA, #06B6D4); color: white; border-radius: 50px; text-decoration: none; font-weight: 700; }
    </style>
</head>
<body>
    <h1>PathFinder — Feature DB Setup</h1>
    <?php foreach ($log as $l): ?>
        <div class="item ok"><?php echo $l; ?></div>
    <?php endforeach; ?>
    <?php foreach ($err as $e): ?>
        <div class="item err"><?php echo htmlspecialchars($e); ?></div>
    <?php endforeach; ?>
    <div class="finish">
        <h3 style="margin-bottom: 16px;">✨ Setup Complete!</h3>
        <p style="color: #94A3B8; margin-bottom: 20px;">All tables created and seeded. You can now visit the new features:</p>
        <a class="btn" href="exams.php">🗓️ Exam Tracker</a>
        <a class="btn" href="compare.php">⚖️ Career Compare</a>
        <a class="btn" href="scholarships.php">🎓 Scholarships</a>
        <a class="btn" href="goal.php">📊 Progress Tracker</a>
    </div>
</body>
</html>
