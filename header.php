-- ============================================================
-- Victoria Visa Consultants CRM Database
-- ============================================================
CREATE DATABASE IF NOT EXISTS victoria_crm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE victoria_crm;

CREATE TABLE IF NOT EXISTS employees (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','manager','agent') DEFAULT 'agent',
    avatar VARCHAR(10) DEFAULT '',
    status ENUM('active','inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lead_id VARCHAR(50),
    full_name VARCHAR(150) NOT NULL,
    email VARCHAR(150),
    phone VARCHAR(30),
    nationality VARCHAR(80),
    passport_number VARCHAR(50),
    education VARCHAR(100),
    visa_type ENUM('visit_visa','tourist_visa','study_visa','work_visa','family_reunion','business_conference_visa','transit_visa') DEFAULT 'visit_visa',
    destination VARCHAR(80),
    pipeline ENUM('New Lead','Contacted','Consultation Booked','Documents Submitted','Application Submitted','Approved','Rejected') DEFAULT 'New Lead',
    lead_quality ENUM('Hot Lead','Warm Lead','Cold Lead','') DEFAULT '',
    call_status VARCHAR(50),
    status VARCHAR(50),
    previous_visa ENUM('yes','no') DEFAULT 'no',
    platform VARCHAR(30),
    assigned_to INT,
    follow_up_date DATE,
    comments TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (assigned_to) REFERENCES employees(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS notes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    author_id INT,
    note TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE,
    FOREIGN KEY (author_id) REFERENCES employees(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS documents (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT NOT NULL,
    doc_name VARCHAR(150) NOT NULL,
    status ENUM('Pending','Received','N/A') DEFAULT 'Pending',
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    client_id INT,
    client_name VARCHAR(150),
    agent_id INT,
    appt_date DATE NOT NULL,
    appt_time TIME NOT NULL,
    type VARCHAR(80),
    status ENUM('Upcoming','Completed','Cancelled') DEFAULT 'Upcoming',
    notes TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE SET NULL,
    FOREIGN KEY (agent_id) REFERENCES employees(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    client_id INT,
    assigned_to INT,
    due_date DATE,
    priority ENUM('High','Medium','Low') DEFAULT 'Medium',
    status ENUM('Pending','Completed') DEFAULT 'Pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE SET NULL,
    FOREIGN KEY (assigned_to) REFERENCES employees(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS email_campaigns (
    id INT AUTO_INCREMENT PRIMARY KEY,
    campaign_name VARCHAR(150) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    body TEXT NOT NULL,
    recipients_filter VARCHAR(100) DEFAULT 'all',
    sent_count INT DEFAULT 0,
    opens INT DEFAULT 0,
    clicks INT DEFAULT 0,
    responses INT DEFAULT 0,
    sent_by INT,
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (sent_by) REFERENCES employees(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS email_templates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    template_name VARCHAR(100) NOT NULL,
    subject VARCHAR(255) NOT NULL,
    body TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS email_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    campaign_id INT,
    client_id INT,
    recipient_email VARCHAR(150),
    recipient_name VARCHAR(150),
    subject VARCHAR(255),
    status ENUM('Sent','Failed','Bounced') DEFAULT 'Sent',
    sent_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (campaign_id) REFERENCES email_campaigns(id) ON DELETE SET NULL,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE SET NULL
);

-- password = "password" (bcrypt)
INSERT INTO employees (full_name, email, password, role, avatar) VALUES
('Administrator','admin@victoriavisa.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','admin','AD'),
('Essy Njoroge','essy@victoriavisa.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','agent','ES'),
('Maggy Wambua','maggy@victoriavisa.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','agent','MA'),
('Nasra Ahmed','nasra@victoriavisa.com','$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi','agent','NA');

INSERT INTO clients (lead_id,full_name,email,phone,nationality,passport_number,visa_type,destination,pipeline,lead_quality,call_status,status,previous_visa,platform,assigned_to,follow_up_date,comments) VALUES
('l:1497561161990808','Kelu Elsy','awuonawuon@gmail.com','+254724843423','Kenyan','A1234567','visit_visa','Australia','Contacted','Warm Lead','Answered','Follow up','no','ig',2,'2026-04-06','His friend is in Australia. Will ask for an invitation'),
('l:1260025135835181','Stacyy Joy Zighe','sharrifnoor0@gmail.com','+254723339549','Kenyan','B2345678','family_reunion','Australia','New Lead','','Unanswered','','no','fb',NULL,NULL,''),
('l:1551810505911659','Anne Nduta','gurukulsonu@gmail.com','+254786182373','Kenyan','C3456789','visit_visa','Canada','Contacted','','Answered','','yes','fb',2,NULL,'WhatsApp'),
('l:1273098621457778','Sharrif Noor','eastglowtrading@gmail.com','+263772676154','Zimbabwean','D4567890','tourist_visa','Australia','New Lead','','Unanswered','','no','fb',NULL,NULL,''),
('l:959340883128523','Jeffrey Hudson','kaltumaabdi300@gmail.com','+254703131711','Kenyan','E5678901','visit_visa','UK','Consultation Booked','','Mteja','Follow up','yes','ig',3,NULL,'WhatsApp'),
('l:941473065142200','Kiplangat Gabriel','ismaelabdinoor@gmail.com','+254722656510','Kenyan','F6789012','tourist_visa','USA','Contacted','Cold Lead','Answered','','no','fb',2,NULL,''),
('l:932966466196706','Claris Ayiera Wambunya','jacobwamalwa9318@yahoo.com','+254703661400','Kenyan','G7890123','tourist_visa','Schengen','Documents Submitted','Cold Lead','Answered','Follow up','no','fb',2,NULL,'Interested waiting for his passport'),
('l:2203409807062210','Marther Nyabeki','paulnguithi976@gmail.com','+254716329204','Kenyan','H8901234','visit_visa','Canada','Contacted','Warm Lead','Answered','Follow up','no','fb',2,NULL,'Call later'),
('l:1685465905824047','Erick Munene Gitonga','bensonimbwaga@yahoo.com','+254720991970','Kenyan','I9012345','study_visa','USA','Application Submitted','Warm Lead','Answered','Follow up','no','fb',2,'2026-04-06',''),
('l:1403287411567644','Ndoro Onesimo','machariajay9@gmail.com','+254783587370','Kenyan','J0123456','visit_visa','Australia','Consultation Booked','Warm Lead','Answered','Follow up','no','ig',2,'2026-04-07',''),
('l:1996017727961555','Roy Kangogo','kipsgifton@gmail.com','+254727605101','Kenyan','K1234567','visit_visa','Schengen','Contacted','Cold Lead','Answered','Follow up','no','ig',2,'2026-04-09',''),
('l:2006633833253109','George M. Muhia','millahneema7@gmail.com','+254112870035','Kenyan','L2345678','study_visa','UK','New Lead','','Answered','','no','ig',2,NULL,''),
('l:4323797474614906','Susan Njuguna','monicanyangweso453@gmail.com','+254742429715','Kenyan','M3456789','study_visa','UK','New Lead','','Unanswered','','no','fb',NULL,NULL,''),
('l:1090425210815491','Kelvin Baya','marginjoro07@gmail.com','+254745592698','Kenyan','N4567890','study_visa','USA','New Lead','','Unanswered','','no','fb',NULL,NULL,''),
('l:4284331955137890','Griffin Imbwaga','eddylaurent0143@gmail.com','+254708695285','Kenyan','O5678901','study_visa','Canada','New Lead','','Mteja','Not Converted','no','ig',3,NULL,'NOT PICKING'),
('l:1648692716280728','Mwangi Boniface','mwangiboniface.bm@gmail.com','+254711918535','Kenyan','P6789012','visit_visa','Canada','New Lead','','Mteja','Not Converted','no','fb',3,NULL,'UNREACHABLE'),
('l:822703696928142','Abdulrahman Kassim Musa','benawrashray@gmail.com','+254722528639','Kenyan','Q7890123','family_reunion','Schengen','Consultation Booked','','Answered','Not Converted','no','ig',3,NULL,'TO CALL BACK LATER'),
('l:976855035303730','Naftary Githinji','lrineokola@yahoo.com','+254727099922','Kenyan','R8901234','tourist_visa','Schengen','Documents Submitted','Warm Lead','Answered','Follow up','yes','fb',2,NULL,'Denied before Germany visa'),
('l:1980996045827434','Asha Farida Changawa','edwardm616@gmail.com','+254734295324','Kenyan','S9012345','study_visa','USA','Consultation Booked','','Answered','Follow up','no','fb',2,NULL,'J1 visa Call back'),
('l:1148346900698489','Paul Nguithi','munenee1987@gmail.com','+254726375608','Kenyan','T0123456','business_conference_visa','USA','New Lead','','Mteja','','no','ig',2,NULL,''),
('extra-1','Philip Otieno','dhoof37@gmail.com','+254716120137','Kenyan','U1234567','study_visa','UK','Consultation Booked','Warm Lead','Answered','','no','organic',4,'2026-04-29','Student visa'),
('extra-2','Ann Ngugi','kangogoroy@gmail.com','+254720807482','Kenyan','V2345678','work_visa','Europe','Contacted','','Answered','Follow up','no','organic',4,'2026-05-04','Looking for EUR work visa'),
('extra-3','Ismail Noor Abdi','yieri2002@yahoo.com','+254722369069','Kenyan','W3456789','visit_visa','UK','Application Submitted','Warm Lead','Answered','Follow up','yes','fb',2,NULL,''),
('extra-4','Salome Saurei','viatabeth@gmail.com','+254111230317','Kenyan','X4567890','study_visa','USA','New Lead','','Busy','','no','ig',2,NULL,''),
('extra-5','David Esir','usherzeal9@gmail.com','+254739737186','Kenyan','Y5678901','study_visa','Australia','Approved','','Mteja','','yes','fb',2,NULL,''),
('extra-6','Rose Njeri Muchoki','enirual321@gmail.com','+254708549219','Kenyan','Z6789012','visit_visa','USA','Rejected','','Answered','','no','ig',2,NULL,'');

INSERT INTO email_templates (template_name,subject,body) VALUES
('New Lead Welcome','Welcome to Victoria Visa Consultants','Dear {{name}},\n\nThank you for your interest in Victoria Visa Consultants! We are excited to help you achieve your travel and immigration goals.\n\nOur expert team is ready to guide you through every step of your visa application.\n\nPlease reply to schedule your free consultation.\n\nBest regards,\nVictoria Visa Consultants Team'),
('Australia Promo','🌏 Start Your Australian Dream Today!','Dear {{name}},\n\nAustralia is calling!\n\n✅ Tourist Visa\n✅ Study Visa\n✅ Family Reunion Visa\n\nBook a FREE consultation today!\n\nVictoria Visa Consultants'),
('Follow Up','Following Up on Your Visa Application','Dear {{name}},\n\nWe wanted to follow up on your visa inquiry. Slots are limited — contact us today!\n\nVictoria Visa Team'),
('Document Checklist','Your Document Checklist — Action Required','Dear {{name}},\n\nPlease prepare:\n📋 Passport\n📋 Bank statements (3 months)\n📋 Employment letter\n📋 Travel insurance\n📋 Passport photos\n\nBest regards,\nVictoria Visa Consultants'),
('Visa Approved','🎉 Congratulations! Your Visa is Approved!','Dear {{name}},\n\nYour visa has been APPROVED! 🎉\n\nPlease visit our office to collect your documents.\n\nVictoria Visa Consultants'),
('Schengen Campaign','🇪🇺 Explore Europe with a Schengen Visa!','Dear {{name}},\n\nExplore 26 countries with one visa!\n\n⭐ Expert processing\n⭐ High approval rates\n⭐ Fast turnaround\n\nVictoria Visa Consultants');

INSERT INTO appointments (client_id,client_name,agent_id,appt_date,appt_time,type,status) VALUES
(1,'Kelu Elsy',2,'2026-06-12','10:00:00','Consultation','Upcoming'),
(22,'Ann Ngugi',4,'2026-06-13','14:00:00','Document Review','Upcoming'),
(21,'Philip Otieno',4,'2026-06-15','11:00:00','Application Review','Upcoming'),
(19,'Asha Farida Changawa',2,'2026-06-10','09:00:00','Consultation','Completed');

INSERT INTO tasks (title,client_id,assigned_to,due_date,priority,status) VALUES
('Call Kelu Elsy about Australian invitation letter',1,2,'2026-06-11','High','Pending'),
('Send document checklist to Ann Ngugi',22,4,'2026-06-11','Medium','Pending'),
('Follow up with Asha Farida - J1 visa callback',19,2,'2026-06-12','High','Pending'),
('Review Claris Wambunya passport documents',7,2,'2026-06-13','Medium','Pending'),
('Update rejected visa notes - Rose Muchoki',26,2,'2026-06-10','Low','Completed');

INSERT INTO notes (client_id,author_id,note) VALUES
(1,2,'Called client, very interested. Friend is already in Australia and will send invitation.'),
(7,2,'Client is waiting for new passport before we can proceed with Schengen application.'),
(18,2,'Previously denied Germany Schengen visa. Need stronger financial documentation.'),
(19,2,'Client interested in J1 exchange visitor visa. Needs to call back with more details.');
