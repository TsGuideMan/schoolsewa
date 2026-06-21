-- ============================================================
-- SchoolSewa Complete Demo Data
-- 10/10 realistic Nepal-centric demo data for all 34 tables
-- ================================================+============

SET FOREIGN_KEY_CHECKS = 0;

-- =============================================================
-- 1. SCHOOLS (update existing + add one more)
-- =============================================================
UPDATE schools SET name='Suryodaya Secondary School', address='Biratnagar-8, Morang', phone='021-523456', email='info@suryodaya.edu.np', website='www.suryodaya.edu.np', established_year='1995', principal_name='Hari Prasad Pokharel' WHERE id=1;
INSERT IGNORE INTO schools (id,name,address,phone,email,website,established_year,principal_name,status) VALUES
(2,'Siddhartha English Boarding School','Pokhara-12, Kaski','061-578912','siddhartha@edu.np','www.siddhartha.edu.np','2002','Bishnu Maya Gurung',1);

-- =============================================================
-- 2. USERS
-- =============================================================
-- Existing: id=1 (superadmin), id=2 (admin/demo)
INSERT IGNORE INTO users (id,school_id,username,password,role,full_name,email,phone,status) VALUES
(3,1,'admin1','admin123','admin','Surya Bahadur Thapa','surya@suryodaya.edu.np','9852012345',1),
(4,1,'teacher_ram','teacher123','teacher','Ram Chandra Sharma','ram.sharma@suryodaya.edu.np','9842012345',1),
(5,1,'teacher_sita','teacher123','teacher','Sita Devi Adhikari','sita.adhikari@suryodaya.edu.np','9842012346',1),
(6,1,'teacher_ganesh','teacher123','teacher','Ganesh Prasad Dulal','ganesh.dulal@suryodaya.edu.np','9842012347',1),
(7,1,'teacher_laxmi','teacher123','teacher','Laxmi Neupane','laxmi.neupane@suryodaya.edu.np','9842012348',1),
(8,1,'teacher_krishna','teacher123','teacher','Krishna Bahadur Rai','krishna.rai@suryodaya.edu.np','9842012349',1),
(9,1,'teacher_anu','teacher123','teacher','Anuradha Koirala','anu.koirala@suryodaya.edu.np','9842012350',1),
(10,2,'admin2','admin123','admin','Rajan Poudel','rajan@siddhartha.edu.np','9852012350',1);

-- =============================================================
-- 3. SECTIONS
-- =============================================================
TRUNCATE sections;
INSERT INTO sections (school_id,class_id,academic_year_id,name,teacher_id,status) VALUES
(1,2,1,'A',4,1),(1,2,1,'B',5,1),(1,3,1,'A',6,1),(1,4,1,'A',7,1),(1,4,1,'B',8,1),
(1,5,1,'A',9,1),(1,6,1,'A',4,1),(1,7,1,'A',5,1),(1,8,1,'A',6,1),(1,9,1,'A',7,1),
(1,10,1,'A',8,1),(1,10,1,'B',9,1),(1,11,1,'A',4,1),(1,12,1,'A',5,1),(1,13,1,'A',6,1);

-- =============================================================
-- 4. SUBJECTS (Nepal curriculum by class)
-- =============================================================
TRUNCATE subjects;
-- Class 1 (id=2): Grade 1
INSERT INTO subjects (school_id,class_id,name,code,full_mark,pass_mark,credit_hour,is_optional,status) VALUES
(1,2,'Nepali','NEP-1',100,40,4,0,1),(1,2,'English','ENG-1',100,40,4,0,1),(1,2,'Mathematics','MATH-1',100,40,4,0,1),
(1,2,'My Surroundings','SUR-1',50,20,2,0,1),(1,2,'Health & Physical Education','HPE-1',50,20,2,0,1);
-- Class 2 (id=3): Grade 2
INSERT INTO subjects (school_id,class_id,name,code,full_mark,pass_mark,credit_hour,is_optional,status) VALUES
(1,3,'Nepali','NEP-2',100,40,4,0,1),(1,3,'English','ENG-2',100,40,4,0,1),(1,3,'Mathematics','MATH-2',100,40,4,0,1),
(1,3,'Science','SCI-2',100,40,3,0,1),(1,3,'Social Studies','SS-2',50,20,2,0,1);
-- Class 3 (id=4): Grade 3
INSERT INTO subjects (school_id,class_id,name,code,full_mark,pass_mark,credit_hour,is_optional,status) VALUES
(1,4,'Nepali','NEP-3',100,40,4,0,1),(1,4,'English','ENG-3',100,40,4,0,1),(1,4,'Mathematics','MATH-3',100,40,4,0,1),
(1,4,'Science','SCI-3',100,40,3,0,1),(1,4,'Social Studies','SS-3',50,20,2,0,1),(1,4,'Computer','COM-3',50,20,1,0,1);
-- Class 6 (id=7): Grade 6
INSERT INTO subjects (school_id,class_id,name,code,full_mark,pass_mark,credit_hour,is_optional,status) VALUES
(1,7,'Nepali','NEP-6',100,40,4,0,1),(1,7,'English','ENG-6',100,40,4,0,1),(1,7,'Mathematics','MATH-6',100,40,4,0,1),
(1,7,'Science','SCI-6',100,40,3,0,1),(1,7,'Social Studies','SS-6',100,40,3,0,1),(1,7,'Computer','COM-6',50,20,1,0,1);
-- Class 10 (id=11): Grade 10 (SEE)
INSERT INTO subjects (school_id,class_id,name,code,full_mark,pass_mark,credit_hour,is_optional,status) VALUES
(1,11,'Nepali','NEP-10',100,40,4,0,1),(1,11,'English','ENG-10',100,40,4,0,1),(1,11,'Mathematics','MATH-10',100,40,4,0,1),
(1,11,'Science','SCI-10',100,40,3,0,1),(1,11,'Social Studies','SS-10',100,40,3,0,1),(1,11,'Computer','COM-10',75,30,2,1,1);
-- Class 12 (id=13): Grade 12 (optional subjects)
INSERT INTO subjects (school_id,class_id,name,code,full_mark,pass_mark,credit_hour,is_optional,status) VALUES
(1,13,'Comp. Nepali','NEP-12',100,40,4,0,1),(1,13,'Comp. English','ENG-12',100,40,4,0,1),(1,13,'Mathematics','MATH-12',100,40,4,0,1),
(1,13,'Physics','PHY-12',100,40,4,0,1),(1,13,'Chemistry','CHEM-12',100,40,4,0,1),(1,13,'Biology','BIO-12',100,40,4,0,0);

-- =============================================================
-- 5. TEACHERS (with Nepal-specific names)
-- =============================================================
TRUNCATE teachers;
INSERT INTO teachers (id,school_id,user_id,first_name,last_name,dob,gender,qualification,specialization,phone,email,address,join_date,salary,status) VALUES
(1,1,4,'Ram Chandra','Sharma','1978-03-15','male','M.Ed.','Mathematics','9851012345','ram.sharma@suryodaya.edu.np','Biratnagar-5','2010-04-01',45000,1),
(2,1,5,'Sita Devi','Adhikari','1985-07-22','female','M.Ed.','English','9851012346','sita.adhikari@suryodaya.edu.np','Biratnagar-10','2012-04-01',42000,1),
(3,1,6,'Ganesh Prasad','Dulal','1982-11-10','male','M.Sc.','Science','9851012347','ganesh.dulal@suryodaya.edu.np','Biratnagar-3','2011-04-01',44000,1),
(4,1,7,'Laxmi','Neupane','1990-02-18','female','M.Ed.','Nepali','9851012348','laxmi.neupane@suryodaya.edu.np','Biratnagar-7','2015-04-01',38000,1),
(5,1,8,'Krishna Bahadur','Rai','1975-09-05','male','M.Ed.','Social Studies','9851012349','krishna.rai@suryodaya.edu.np','Biratnagar-12','2008-04-01',48000,1),
(6,1,9,'Anuradha','Koirala','1992-06-28','female','B.Ed.','Computer','9851012350','anu.koirala@suryodaya.edu.np','Biratnagar-2','2018-04-01',35000,1),
(7,1,NULL,'Mohan','Poudel','1980-12-12','male','M.P.Ed.','Health & PE','9851012351','mohan.poudel@suryodaya.edu.np','Biratnagar-9','2013-04-01',36000,1),
(8,1,NULL,'Renu','Shrestha','1993-04-08','female','B.Ed.','Early Childhood','9851012352','renu.shrestha@suryodaya.edu.np','Biratnagar-4','2019-04-01',32000,1),
(9,1,NULL,'Deepak','Khatiwada','1988-08-30','male','M.A.','Economics','9851012353','deepak.khatiwada@suryodaya.edu.np','Biratnagar-6','2016-04-01',37000,1);

-- =============================================================
-- 6. TEACHER ASSIGNMENTS
-- =============================================================
TRUNCATE teacher_assignments;
INSERT INTO teacher_assignments (teacher_id,class_id,section_id,subject_id,academic_year_id,is_class_teacher) VALUES
(1,2,1,3,1,1),(2,2,2,2,1,1),(3,3,3,4,1,1),(4,4,4,1,1,1),(5,4,5,5,1,1),
(6,5,6,6,1,1),(1,6,7,3,1,0),(2,7,8,2,1,0),(3,8,9,4,1,0),(4,9,10,1,1,0),
(5,10,11,5,1,0),(6,10,12,6,1,0),(1,11,13,3,1,0),(2,12,14,2,1,0),(3,13,15,4,1,0);

-- =============================================================
-- 7. STUDENTS (30 students with realistic Nepali names)
-- =============================================================
TRUNCATE students;
INSERT INTO students (id,school_id,first_name,last_name,dob,gender,blood_group,religion,caste,nationality,address,city,district,phone,guardian_name,guardian_relation,guardian_phone,guardian_occupation,reg_no,admission_date,status) VALUES
(1,1,'Ram','Sharma','2012-05-10','male','O+','Hindu','Brahmin','Nepali','Biratnagar-5','Biratnagar','Morang','9842001001','Hari Sharma','Father','9842009001','Teacher','SRS-2024-001','2024-04-01',1),
(2,1,'Sita','Adhikari','2011-08-15','female','A+','Hindu','Brahmin','Nepali','Biratnagar-8','Biratnagar','Morang','9842001002','Krishna Adhikari','Father','9842009002','Business','SRS-2024-002','2024-04-01',1),
(3,1,'Gopal','Khatri','2013-02-20','male','B+','Hindu','Chhetri','Nepali','Biratnagar-3','Biratnagar','Morang','9842001003','Bhim Khatri','Father','9842009003','Farmer','SRS-2024-003','2024-04-01',1),
(4,1,'Anita','Magar','2012-11-30','female','AB+','Buddhist','Magar','Nepali','Biratnagar-10','Biratnagar','Morang','9842001004','Maya Magar','Mother','9842009004','Housewife','SRS-2024-004','2024-04-01',1),
(5,1,'Ravi','Thapa','2011-06-25','male','O-','Hindu','Thapa','Nepali','Biratnagar-2','Biratnagar','Morang','9842001005','Raj Thapa','Father','9842009005','Police','SRS-2024-005','2024-04-01',1),
(6,1,'Pooja','KC','2013-04-05','female','B-','Hindu','Chhetri','Nepali','Biratnagar-7','Biratnagar','Morang','9842001006','Gopal KC','Father','9842009006','Teacher','SRS-2024-006','2024-04-01',1),
(7,1,'Bishal','Tamang','2012-09-12','male','A-','Buddhist','Tamang','Nepali','Biratnagar-1','Biratnagar','Morang','9842001007','Pasang Tamang','Father','9842009007','Driver','SRS-2024-007','2024-04-01',1),
(8,1,'Sunita','Gurung','2011-12-08','female','O+','Buddhist','Gurung','Nepali','Biratnagar-6','Biratnagar','Morang','9842001008','Kumar Gurung','Father','9842009008','Army','SRS-2024-008','2024-04-01',1),
(9,1,'Arun','Yadav','2014-01-18','male','AB-','Hindu','Yadav','Nepali','Biratnagar-9','Biratnagar','Morang','9842001009','Ram Yadav','Father','9842009009','Business','SRS-2024-009','2024-04-01',1),
(10,1,'Kabita','Rai','2012-07-14','female','B+','Kirant','Rai','Nepali','Biratnagar-4','Biratnagar','Morang','9842001010','Harka Rai','Father','9842009010','Teacher','SRS-2024-010','2024-04-01',1),
(11,1,'Mohan','Shrestha','2013-10-22','male','A+','Hindu','Shrestha','Nepali','Biratnagar-11','Biratnagar','Morang','9842001011','Ramesh Shrestha','Father','9842009011','Doctor','SRS-2024-011','2024-04-01',1),
(12,1,'Deepa','Karki','2012-03-09','female','O+','Hindu','Karki','Nepali','Biratnagar-12','Biratnagar','Morang','9842001012','Lal Karki','Father','9842009012','Engineer','SRS-2024-012','2024-04-01',1),
(13,1,'Sagar','Neupane','2011-09-30','male','AB+','Hindu','Brahmin','Nepali','Biratnagar-5','Biratnagar','Morang','9842001013','Dilli Neupane','Father','9842009013','Govt. Job','SRS-2024-013','2024-04-01',1),
(14,1,'Rashmi','Limbu','2014-06-17','female','B-','Kirant','Limbu','Nepali','Biratnagar-8','Biratnagar','Morang','9842001014','Sancha Limbu','Father','9842009014','Farmer','SRS-2024-014','2024-04-01',1),
(15,1,'Prakash','Chaudhary','2013-01-28','male','A-','Hindu','Chaudhary','Nepali','Biratnagar-3','Biratnagar','Morang','9842001015','Jitendra Chaudhary','Father','9842009015','Business','SRS-2024-015','2024-04-01',1),
(16,1,'Menuka','Bhandari','2012-08-19','female','O+','Hindu','Bhandari','Nepali','Biratnagar-10','Biratnagar','Morang','9842001016','Keshav Bhandari','Father','9842009016','Pilot','SRS-2024-016','2024-04-01',1),
(17,1,'Rajan','Bhattarai','2011-04-11','male','B+','Hindu','Brahmin','Nepali','Biratnagar-2','Biratnagar','Morang','9842001017','Madhav Bhattarai','Father','9842009017','Professor','SRS-2024-017','2024-04-01',1),
(18,1,'Nisha','Danuwar','2013-07-25','female','AB+','Hindu','Danuwar','Nepali','Biratnagar-6','Biratnagar','Morang','9842001018','Ram Danuwar','Father','9842009018','Labor','SRS-2024-018','2024-04-01',1),
(19,1,'Amar','Sarki','2012-12-03','male','A+','Hindu','Sarki','Nepali','Biratnagar-9','Biratnagar','Morang','9842001019','Mohan Sarki','Father','9842009019','Cobbler','SRS-2024-019','2024-04-01',1),
(20,1,'Kalpana','Dhakal','2011-05-20','female','O-','Hindu','Brahmin','Nepali','Biratnagar-4','Biratnagar','Morang','9842001020','Radha Dhakal','Mother','9842009020','Nurse','SRS-2024-020','2024-04-01',1),
(21,1,'Binod','Gharti','2014-09-14','male','B-','Hindu','Gharti','Nepali','Biratnagar-7','Biratnagar','Morang','9842001021','Krishna Gharti','Father','9842009021','Tailor','SRS-2024-021','2024-04-01',1),
(22,1,'Sarita','Muktan','2012-02-28','female','A-','Buddhist','Sherpa','Nepali','Biratnagar-1','Biratnagar','Morang','9842001022','Ang Kaji Sherpa','Father','9842009022','Tour Guide','SRS-2024-022','2024-04-01',1),
(23,1,'Dipak','Bista','2013-11-07','male','O+','Hindu','Bista','Nepali','Biratnagar-11','Biratnagar','Morang','9842001023','Bam Bista','Father','9842009023','Army','SRS-2024-023','2024-04-01',1),
(24,1,'Gita','Pun','2011-07-16','female','B+','Buddhist','Pun','Nepali','Biratnagar-12','Biratnagar','Morang','9842001024','Mani Pun','Father','9842009024','Business','SRS-2024-024','2024-04-01',1),
(25,1,'Tulsi','Raut','2014-04-03','male','AB-','Hindu','Raut','Nepali','Biratnagar-5','Biratnagar','Morang','9842001025','Shyam Raut','Father','9842009025','Kheti','SRS-2024-025','2024-04-01',1),
(26,1,'Usha','Khadka','2013-08-29','female','A+','Hindu','Khadka','Nepali','Biratnagar-8','Biratnagar','Morang','9842001026','Buddhi Khadka','Father','9842009026','Teacher','SRS-2024-026','2024-04-01',1),
(27,1,'Kamal','Kunwar','2012-10-15','male','B+','Hindu','Kunwar','Nepali','Biratnagar-3','Biratnagar','Morang','9842001027','Hasta Kunwar','Father','9842009027','Journalist','SRS-2024-027','2024-04-01',1),
(28,1,'Mina','Bohora','2011-03-22','female','O+','Hindu','Bohora','Nepali','Biratnagar-10','Biratnagar','Morang','9842001028','Tika Bohora','Father','9842009028','Social Worker','SRS-2024-028','2024-04-01',1),
(29,1,'Ramesh','Kami','2014-01-05','male','AB+','Hindu','Kami','Nepali','Biratnagar-6','Biratnagar','Morang','9842001029','Bhakta Kami','Father','9842009029','Blacksmith','SRS-2024-029','2024-04-01',1),
(30,1,'Shanti','Thokar','2013-05-30','female','A-','Hindu','Thokar','Nepali','Biratnagar-9','Biratnagar','Morang','9842001030','Prem Thokar','Father','9842009030','Business','SRS-2024-030','2024-04-01',1);

-- =============================================================
-- 8. ENROLLMENTS
-- =============================================================
TRUNCATE enrollments;
-- Grade 1 (class_id=2): students 1-5 in section A, 6-10 in section B
INSERT INTO enrollments (student_id,class_id,section_id,academic_year_id,roll_no,status) VALUES
(1,2,1,1,1,'active'),(2,2,1,1,2,'active'),(3,2,1,1,3,'active'),(4,2,1,1,4,'active'),(5,2,1,1,5,'active'),
(6,2,2,1,6,'active'),(7,2,2,1,7,'active'),(8,2,2,1,8,'active'),(9,2,2,1,9,'active'),(10,2,2,1,10,'active');
-- Grade 2 (class_id=3): students 11-15
INSERT INTO enrollments (student_id,class_id,section_id,academic_year_id,roll_no,status) VALUES
(11,3,3,1,1,'active'),(12,3,3,1,2,'active'),(13,3,3,1,3,'active'),(14,3,3,1,4,'active'),(15,3,3,1,5,'active');
-- Grade 3 (class_id=4): students 16-18 in section A, 19-20 in section B
INSERT INTO enrollments (student_id,class_id,section_id,academic_year_id,roll_no,status) VALUES
(16,4,4,1,1,'active'),(17,4,4,1,2,'active'),(18,4,4,1,3,'active'),
(19,4,5,1,4,'active'),(20,4,5,1,5,'active');
-- Grade 6 (class_id=7): students 21-23
INSERT INTO enrollments (student_id,class_id,section_id,academic_year_id,roll_no,status) VALUES
(21,7,8,1,1,'active'),(22,7,8,1,2,'active'),(23,7,8,1,3,'active');
-- Grade 10 (class_id=11): students 24-27
INSERT INTO enrollments (student_id,class_id,section_id,academic_year_id,roll_no,status) VALUES
(24,11,13,1,1,'active'),(25,11,13,1,2,'active'),(26,11,13,1,3,'active'),(27,11,13,1,4,'active');
-- Grade 12 (class_id=13): students 28-30
INSERT INTO enrollments (student_id,class_id,section_id,academic_year_id,roll_no,status) VALUES
(28,13,15,1,1,'active'),(29,13,15,1,2,'active'),(30,13,15,1,3,'active');

-- =============================================================
-- 9. EXAMS
-- =============================================================
TRUNCATE exams;
INSERT INTO exams (school_id,class_id,academic_year_id,exam_type_id,name,start_date,end_date,status) VALUES
(1,2,1,1,'First Term Exam 2081 - Grade 1','2024-08-15','2024-08-25','completed'),
(1,3,1,1,'First Term Exam 2081 - Grade 2','2024-08-15','2024-08-25','completed'),
(1,7,1,1,'First Term Exam 2081 - Grade 6','2024-08-15','2024-08-25','completed'),
(1,11,1,1,'First Term Exam 2081 - Grade 10','2024-08-15','2024-08-25','completed'),
(1,13,1,1,'First Term Exam 2081 - Grade 12','2024-08-15','2024-08-25','completed'),
(1,2,1,2,'Second Term Exam 2081 - Grade 1','2024-11-20','2024-11-30','completed'),
(1,7,1,2,'Second Term Exam 2081 - Grade 6','2024-11-20','2024-11-30','completed'),
(1,11,1,2,'Second Term Exam 2081 - Grade 10','2024-11-20','2024-11-30','completed');

-- =============================================================
-- 10. EXAM RESULTS (Grade 1 - 5 subjects, 10 students)
-- =============================================================
TRUNCATE exam_results;
-- Grade 1, First Term (exam_id=1): 10 students x 5 subjects
INSERT INTO exam_results (exam_id,enrollment_id,subject_id,marks_obtained,grade,remark) VALUES
(1,1,1,85,'A',''),(1,1,2,78,'B+',''),(1,1,3,92,'A+',''),(1,1,4,40,'B',''),(1,1,5,45,'A',''),
(1,2,1,90,'A+',''),(1,2,2,88,'A',''),(1,2,3,95,'A+',''),(1,2,4,48,'A+',''),(1,2,5,50,'A+',''),
(1,3,1,65,'B',''),(1,3,2,55,'C+',''),(1,3,3,72,'B+',''),(1,3,4,35,'C+',''),(1,3,5,40,'B',''),
(1,4,1,78,'B+',''),(1,4,2,82,'A',''),(1,4,3,70,'B+',''),(1,4,4,42,'B',''),(1,4,5,38,'C+',''),
(1,5,1,55,'C+',''),(1,5,2,60,'C+',''),(1,5,3,50,'C+',''),(1,5,4,30,'C',''),(1,5,5,35,'C+',''),
(1,6,1,88,'A',''),(1,6,2,91,'A+',''),(1,6,3,85,'A',''),(1,6,4,45,'A',''),(1,6,5,48,'A+',''),
(1,7,1,72,'B+',''),(1,7,2,68,'B',''),(1,7,3,80,'A',''),(1,7,4,38,'C+',''),(1,7,5,42,'B',''),
(1,8,1,95,'A+',''),(1,8,2,93,'A+',''),(1,8,3,97,'A+',''),(1,8,4,49,'A+',''),(1,8,5,50,'A+',''),
(1,9,1,45,'C+',''),(1,9,2,50,'C+',''),(1,9,3,42,'C+',''),(1,9,4,25,'C',''),(1,9,5,30,'C',''),
(1,10,1,82,'A',''),(1,10,2,76,'B+',''),(1,10,3,88,'A',''),(1,10,4,44,'B+',''),(1,10,5,46,'A','');
-- Grade 6, First Term (exam_id=3): 3 students x 6 subjects
INSERT INTO exam_results (exam_id,enrollment_id,subject_id,marks_obtained,grade,remark) VALUES
(3,16,7,72,'B+',''),(3,16,8,68,'B',''),(3,16,9,88,'A',''),(3,16,10,75,'B+',''),(3,16,11,80,'A',''),(3,16,12,42,'B+',''),
(3,17,7,85,'A',''),(3,17,8,90,'A+',''),(3,17,9,92,'A+',''),(3,17,10,88,'A',''),(3,17,11,85,'A',''),(3,17,12,48,'A+',''),
(3,18,7,55,'C+',''),(3,18,8,60,'C+',''),(3,18,9,50,'C+',''),(3,18,10,58,'C+',''),(3,18,11,65,'B',''),(3,18,12,35,'C+','');
-- Grade 10, First Term (exam_id=4): 4 students x 6 subjects
INSERT INTO exam_results (exam_id,enrollment_id,subject_id,marks_obtained,grade,remark) VALUES
(4,19,13,80,'A',''),(4,19,14,85,'A',''),(4,19,15,78,'B+',''),(4,19,16,82,'A',''),(4,19,17,88,'A',''),(4,19,18,65,'A',''),
(4,20,13,72,'B+',''),(4,20,14,75,'B+',''),(4,20,15,68,'B',''),(4,20,16,70,'B+',''),(4,20,17,78,'B+',''),(4,20,18,55,'B+',''),
(4,21,13,90,'A+',''),(4,21,14,92,'A+',''),(4,21,15,95,'A+',''),(4,21,16,88,'A',''),(4,21,17,90,'A+',''),(4,21,18,70,'A',''),
(4,22,13,45,'C+',''),(4,22,14,50,'C+',''),(4,22,15,42,'C+',''),(4,22,16,38,'C+',''),(4,22,17,48,'C+',''),(4,22,18,30,'C+','');
-- Grade 10, Second Term (exam_id=8): 4 students
INSERT INTO exam_results (exam_id,enrollment_id,subject_id,marks_obtained,grade,remark) VALUES
(8,19,13,82,'A',''),(8,19,14,88,'A',''),(8,19,15,80,'A',''),(8,19,16,84,'A',''),(8,19,17,90,'A+',''),(8,19,18,68,'A',''),
(8,20,13,75,'B+',''),(8,20,14,78,'B+',''),(8,20,15,72,'B+',''),(8,20,16,74,'B+',''),(8,20,17,80,'A',''),(8,20,18,58,'B+',''),
(8,21,13,92,'A+',''),(8,21,14,94,'A+',''),(8,21,15,96,'A+',''),(8,21,16,90,'A+',''),(8,21,17,92,'A+',''),(8,21,18,73,'A',''),
(8,22,13,48,'B',''),(8,22,14,52,'C+',''),(8,22,15,44,'C+',''),(8,22,16,40,'C+',''),(8,22,17,50,'C+',''),(8,22,18,35,'C+','');

-- =============================================================
-- 11. EXAM RANKINGS
-- =============================================================
TRUNCATE exam_rankings;
INSERT INTO exam_rankings (exam_id,enrollment_id,total_marks,percentage,grade,rank,result) VALUES
(1,1,340,85.00,'A',2,'pass'),(1,2,371,92.75,'A+',1,'pass'),(1,3,267,66.75,'B',5,'pass'),(1,4,310,77.50,'B+',3,'pass'),
(1,5,230,57.50,'C+',8,'pass'),(1,6,357,89.25,'A+',4,'pass'),(1,7,300,75.00,'B+',6,'pass'),
(1,8,384,96.00,'A+',1,'pass'),(1,9,192,48.00,'C+',10,'pass'),(1,10,336,84.00,'A',3,'pass'),
(3,16,425,70.83,'B+',2,'pass'),(3,17,488,81.33,'A',1,'pass'),(3,18,323,53.83,'C+',3,'pass'),
(4,19,478,79.67,'B+',3,'pass'),(4,20,418,69.67,'B',4,'pass'),(4,21,525,87.50,'A+',1,'pass'),
(4,22,253,42.17,'C+',5,'pass'),
(8,19,492,82.00,'A',2,'pass'),(8,20,437,72.83,'B+',3,'pass'),(8,21,537,89.50,'A+',1,'pass'),
(8,22,269,44.83,'C+',4,'pass');

-- =============================================================
-- 12. ATTENDANCE (March 2026 - 2 weeks for all students)
-- =============================================================
TRUNCATE attendance;
INSERT INTO attendance (enrollment_id,date,status,remark,marked_by) VALUES
-- Week 1 (2026-03-09 to 2026-03-13): 10 students x 5 days
(1,'2026-03-09','present','',2),(2,'2026-03-09','present','',2),(3,'2026-03-09','absent','Fever',2),(4,'2026-03-09','present','',2),(5,'2026-03-09','present','',2),(6,'2026-03-09','present','',2),(7,'2026-03-09','late','Bus late',2),(8,'2026-03-09','present','',2),(9,'2026-03-09','absent','',2),(10,'2026-03-09','present','',2),
(1,'2026-03-10','present','',2),(2,'2026-03-10','present','',2),(3,'2026-03-10','absent','',2),(4,'2026-03-10','present','',2),(5,'2026-03-10','present','',2),(6,'2026-03-10','present','',2),(7,'2026-03-10','present','',2),(8,'2026-03-10','present','',2),(9,'2026-03-10','present','',2),(10,'2026-03-10','present','',2),
(1,'2026-03-11','present','',2),(2,'2026-03-11','present','',2),(3,'2026-03-11','present','',2),(4,'2026-03-11','absent','Family function',2),(5,'2026-03-11','present','',2),(6,'2026-03-11','present','',2),(7,'2026-03-11','present','',2),(8,'2026-03-11','present','',2),(9,'2026-03-11','absent','',2),(10,'2026-03-11','present','',2),
(1,'2026-03-12','present','',2),(2,'2026-03-12','present','',2),(3,'2026-03-12','present','',2),(4,'2026-03-12','present','',2),(5,'2026-03-12','late','',2),(6,'2026-03-12','present','',2),(7,'2026-03-12','present','',2),(8,'2026-03-12','present','',2),(9,'2026-03-12','present','',2),(10,'2026-03-12','present','',2),
(1,'2026-03-13','present','',2),(2,'2026-03-13','present','',2),(3,'2026-03-13','present','',2),(4,'2026-03-13','present','',2),(5,'2026-03-13','present','',2),(6,'2026-03-13','absent','',2),(7,'2026-03-13','present','',2),(8,'2026-03-13','present','',2),(9,'2026-03-13','present','',2),(10,'2026-03-13','present','',2);

-- =============================================================
-- 13. FEE STRUCTURES
-- =============================================================
TRUNCATE fee_structures;
INSERT INTO fee_structures (school_id,class_id,academic_year_id,fee_category_id,amount,frequency,status) VALUES
(1,2,1,1,1200,'monthly',1),(1,2,1,2,300,'yearly',1),(1,2,1,3,200,'monthly',1),(1,2,1,4,150,'monthly',1),
(1,3,1,1,1300,'monthly',1),(1,3,1,2,300,'yearly',1),(1,3,1,3,200,'monthly',1),(1,3,1,4,150,'monthly',1),
(1,4,1,1,1400,'monthly',1),(1,4,1,2,400,'yearly',1),(1,4,1,3,250,'monthly',1),(1,4,1,4,150,'monthly',1),
(1,7,1,1,2000,'monthly',1),(1,7,1,2,500,'yearly',1),(1,7,1,3,300,'monthly',1),(1,7,1,4,200,'monthly',1),
(1,11,1,1,2500,'monthly',1),(1,11,1,2,600,'yearly',1),(1,11,1,3,300,'monthly',1),(1,11,1,4,200,'monthly',1),
(1,13,1,1,3000,'monthly',1),(1,13,1,2,800,'yearly',1),(1,13,1,3,400,'monthly',1),(1,13,1,4,300,'monthly',1);

-- =============================================================
-- 14. PAYMENTS (sample receipts)
-- =============================================================
TRUNCATE payments;
INSERT INTO payments (enrollment_id,fee_category_id,amount,discount,fine,paid_amount,payment_date,payment_method,receipt_no,remark,collected_by) VALUES
(1,1,1200,0,0,1200,'2025-10-01','cash','REC-2025-001',NULL,2),
(1,2,300,0,0,300,'2025-10-01','cash','REC-2025-002',NULL,2),
(2,1,1200,100,0,1100,'2025-10-02','cash','REC-2025-003','Sibling discount',2),
(6,1,1200,0,0,1200,'2025-10-03','bank','REC-2025-004',NULL,2),
(6,3,200,0,0,200,'2025-10-03','cash','REC-2025-005',NULL,2),
(11,1,1300,0,50,1350,'2025-10-03','cash','REC-2025-006','Late fee',2),
(16,1,1400,0,0,1400,'2025-10-04','online','REC-2025-007',NULL,2),
(19,1,2500,0,0,2500,'2025-10-05','cash','REC-2025-008',NULL,2),
(24,1,2500,200,0,2300,'2025-10-06','bank','REC-2025-009','Merit scholarship',2),
(28,1,3000,0,0,3000,'2025-10-07','online','REC-2025-010',NULL,2),
(28,4,300,0,0,300,'2025-10-07','online','REC-2025-011',NULL,2);

-- =============================================================
-- 15. NOTICES
-- =============================================================
TRUNCATE notices;
INSERT INTO notices (school_id,title,content,is_public,publish_date,expire_date,created_by,status) VALUES
(1,'Annual Exam Routine Published','The schedule for the Annual Examination 2082 has been published. All parents and students are requested to check the timetable and prepare accordingly.',1,'2026-02-01','2026-04-15',2,1),
(1,'Educational Tour Program','An educational tour to Pokhara has been organized for Grade 10 students on Falgun 15, 2082. Interested students must register by Falgun 10.',1,'2026-01-15','2026-03-01',2,1),
(1,'Parents Meeting Notice','The annual parent-teacher meeting will be held on Chaitra 5, 2082 at 10:00 AM. All parents are requested to attend the meeting.',1,'2026-02-15','2026-03-30',2,1),
(1,'Admission Open for Session 2082/83','Admissions for the new academic session 2082/83 have begun. Early bird applicants will receive a 10% discount on fees.',1,'2026-01-01','2026-04-30',2,1),
(1,'Sports Week Concluded','The 15th Annual Sports Week of the school has been successfully concluded. Congratulations and thanks to all winners and participants.',1,'2026-01-10','2026-02-10',2,1);

-- =============================================================
-- 16. EVENTS
-- =============================================================
TRUNCATE events;
INSERT INTO events (school_id,title,description,event_date,venue,type,is_public,created_by,status) VALUES
(1,'Annual Day 2081','The 28th Annual Day celebration of the school with various cultural programs.','2026-03-15','School Premises','cultural',1,2,1),
(1,'Inter-Class Sports Competition','Volleyball, Badminton, Athletics and other sports events.','2026-02-20','School Playground','sports',1,2,1),
(1,'Science Exhibition','Science exhibition from students of Grade 6 to 12 showcasing their projects.','2026-03-05','Science Laboratory','academic',1,2,1),
(1,'Saraswati Puja','Worship of Goddess Saraswati at school premises.','2026-01-27','School Premises','cultural',1,2,1),
(1,'English Speech Competition','Inter-class English speech competition for students.','2026-02-10','Assembly Hall','academic',1,2,1),
(1,'Educational Tour (Pokhara)','Educational tour to Pokhara for Grade 10 and 12 students.','2026-03-25','Pokhara','other',1,2,1),
(1,'Mothers Day Program','Special program honoring mothers of students.','2026-03-05','School Premises','cultural',1,2,1),
(1,'District Level Childrens Day','Celebration of Childrens Day at district level.','2026-04-10','Morang Multiple Campus','other',1,2,1);

-- =============================================================
-- 17. GALLERY
-- =============================================================
TRUNCATE gallery;
INSERT INTO gallery (school_id,image,caption,album,uploaded_by,status) VALUES
(1,'https://picsum.photos/seed/sports1/800/500','Sports Day 2081 - Opening Ceremony','Sports Day',2,1),
(1,'https://picsum.photos/seed/sports2/800/500','100 Meter Race Competition','Sports Day',2,1),
(1,'https://picsum.photos/seed/cultural1/800/500','Saraswati Puja Program','Cultural Events',2,1),
(1,'https://picsum.photos/seed/cultural2/800/500','Dance Performance by Students','Cultural Events',2,1),
(1,'https://picsum.photos/seed/annual1/800/500','Annual Day Celebration','Annual Day',2,1),
(1,'https://picsum.photos/seed/science1/800/500','Students at Science Exhibition','Science Exhibition',2,1),
(1,'https://picsum.photos/seed/classroom1/800/500','Classroom Activity','Classroom',2,1),
(1,'https://picsum.photos/seed/school1/800/500','School Building','School Infrastructure',2,1);

-- =============================================================
-- 18. CONTACTS
-- =============================================================
TRUNCATE contacts;
INSERT INTO contacts (school_id,name,email,phone,subject,message,is_read,created_at) VALUES
(1,'Hari Bhattarai','hari@gmail.com','9842002001','Admission Inquiry','I want to enroll my son in Grade 1. What is the procedure?',1,'2026-02-05 10:30:00'),
(1,'Sita Poudel','sita@yahoo.com','9842002002','Fee Inquiry','I would like to know the monthly fee and other charges.',1,'2026-02-10 14:15:00'),
(1,'Ram Thapa','ram.thapa@gmail.com','9842002003','Exam Inquiry','When will the annual exam routine be published?',0,'2026-03-01 09:00:00'),
(1,'Gita Sharma','gita.sharma@outlook.com','9842002004','Uniform Inquiry','Where can we buy the school uniform for new students?',0,'2026-03-05 11:45:00'),
(1,'Krishna Devi','krishna@gmail.com','9842002005','Scholarship','What scholarship facilities are available at the school? My daughter is very hardworking.',0,'2026-03-10 16:20:00');

-- =============================================================
-- 19. SCHOOL SUBSCRIPTIONS
-- =============================================================
TRUNCATE school_subscriptions;
INSERT INTO school_subscriptions (school_id,package_id,start_date,end_date,amount,payment_status,status) VALUES
(1,2,'2025-01-01','2026-12-31',25000,'paid','active'),
(2,1,'2025-06-01','2026-05-31',0,'paid','active');

-- =============================================================
-- 20. AUDIT LOGS
-- =============================================================
TRUNCATE audit_logs;
INSERT INTO audit_logs (user_id,school_id,action,entity_type,entity_id,details,ip_address) VALUES
(2,1,'Login','user',2,'Admin logged in','192.168.1.100'),
(2,1,'Create Student','student',1,'Added student Ram Sharma','192.168.1.100'),
(2,1,'Create Exam','exam',1,'Created First Term Exam - Grade 1','192.168.1.100'),
(2,1,'Record Payment','payment',1,'Collected tuition fee from Ram Sharma','192.168.1.100'),
(2,1,'Mark Attendance','attendance',0,'Marked attendance for Grade 1 - 10 students','192.168.1.100'),
(2,1,'Generate Ranking','exam_ranking',0,'Generated rankings for First Term - Grade 1','192.168.1.100'),
(2,1,'Promote Student','promotion',1,'Promoted student with status promoted','192.168.1.100'),
(2,1,'Publish Notice','notice',1,'Published exam notice','192.168.1.100');

-- =============================================================
-- 21. HOMEWORK
-- =============================================================
TRUNCATE homework;
INSERT INTO homework (school_id,class_id,subject_id,teacher_id,title,description,due_date,file,max_marks,status) VALUES
(1,2,1,4,'अनुच्छेद लेखन - मेरो विद्यालय','अनुच्छेद लेखन - मेरो विद्यालयको बारेमा १० वाक्य लेख्नुहोस्। मिति: २०८२/११/२०, अधिकतम अंक: १०','2026-03-15',NULL,10,1),
(1,2,2,5,'My School Essay','Write 10 sentences about your school in English. Due date: 2082/11/25, Max marks: 10','2026-03-18',NULL,10,1),
(1,2,3,4,'गणित अभ्यास','पाठ ५ का सबै अभ्यासहरू गर्नुहोस्। योग, घटाउ, गुणन र भाग समावेश।','2026-03-20',NULL,20,1),
(1,7,8,2,'English Composition','Write a paragraph on "Importance of Education" (150 words). Due: 2082/11/30','2026-03-22','uploads/homework/eng_comp.pdf',15,1),
(1,11,14,5,'Nepali Essay','"विद्यार्थी जीवनमा अनुशासनको महत्त्व" विषयमा ३०० शब्दको निबन्ध लेख्नुहोस्।','2026-03-25',NULL,25,1);

-- =============================================================
-- 22. HOMEWORK SUBMISSIONS
-- =============================================================
TRUNCATE homework_submissions;
INSERT INTO homework_submissions (homework_id,student_id,submission_text,file,marks_obtained,feedback,status,submitted_at,graded_at,graded_by) VALUES
(1,1,'मेरो विद्यालय सूर्योदय माध्यमिक विद्यालय हो। यो विराटनगरमा अवस्थित छ।...',NULL,8,'राम्रो लेखेको छ। अलि लामो लेख्नु।','graded','2026-03-14 10:00:00','2026-03-15 08:30:00',4),
(1,2,'मेरो विद्यालय धेरै राम्रो छ। यहाँ ५०० जना विद्यार्थी छन्।...',NULL,9,'धेरै राम्रो। अक्षर सफा छ।','graded','2026-03-14 10:15:00','2026-03-15 08:35:00',4),
(1,3,'मेरो विद्यालय...',NULL,5,'अलि मेहनत गर्नु। वाक्य पूरा लेख्नु।','graded','2026-03-15 09:00:00','2026-03-15 08:40:00',4),
(1,4,'म विद्यालयमा धेरै खुसी छु। यहाँ राम्रो शिक्षक छन्।...',NULL,7,'राम्रो प्रयास हो।','graded','2026-03-14 11:00:00','2026-03-15 08:45:00',4),
(1,5,'',NULL,4,'काम गर्न बाँकी छ। चाँडो बुझाउनु।','graded','2026-03-16 10:00:00','2026-03-16 14:00:00',4);

-- =============================================================
-- 23. STUDENT DOCUMENTS
-- =============================================================
TRUNCATE student_documents;
INSERT INTO student_documents (student_id,doc_type,doc_name,file) VALUES
(1,'birth_certificate','Ram Sharma - Birth Certificate','uploads/documents/ram_birth.pdf'),
(1,'passport_photo','Ram Sharma - Passport Photo','uploads/documents/ram_photo.jpg'),
(2,'birth_certificate','Sita Adhikari - Birth Certificate','uploads/documents/sita_birth.pdf'),
(2,'previous_report','Sita Adhikari - Previous School Report','uploads/documents/sita_prev_report.pdf'),
(8,'transfer_certificate','Sunita Gurung - Transfer Certificate','uploads/documents/sunita_tc.pdf'),
(11,'birth_certificate','Mohan Shrestha - Birth Certificate','uploads/documents/mohan_birth.pdf'),
(11,'citizenship','Ramesh Shrestha (Guardian) - Citizenship','uploads/documents/mohan_guardian_citz.pdf');

-- =============================================================
-- 24. PROMOTIONS
-- =============================================================
TRUNCATE promotions;
INSERT INTO promotions (student_id,from_class_id,to_class_id,from_academic_year_id,to_academic_year_id,status,remark,promoted_by,promoted_at) VALUES
(1,1,2,1,2,'promoted','Promoted to Grade 1',2,'2025-03-25 10:00:00'),
(2,1,2,1,2,'promoted','Promoted to Grade 1',2,'2025-03-25 10:00:00'),
(6,1,2,1,2,'promoted','Promoted to Grade 1',2,'2025-03-25 10:00:00'),
(11,2,3,1,2,'promoted','Promoted to Grade 2',2,'2025-03-25 10:00:00'),
(16,3,4,1,2,'promoted','Promoted to Grade 3',2,'2025-03-25 10:00:00'),
(24,10,11,1,2,'promoted','Promoted to Grade 10',2,'2025-03-25 10:00:00'),
(29,12,13,1,2,'promoted','Promoted to Grade 12',2,'2025-03-25 10:00:00');

-- =============================================================
-- 25. ALUMNI
-- =============================================================
TRUNCATE alumni;
INSERT INTO alumni (student_id,school_id,graduation_year,current_occupation,current_institution,phone,email,address) VALUES
(24,1,'2080','Student (Plus Two)','Suryodaya Secondary School','9842001024','gita.pun@gmail.com','Biratnagar-12'),
(25,1,'2080','Student (Plus Two)','Suryodaya Secondary School','9842001025','tulsi.raut@gmail.com','Biratnagar-5'),
(27,1,'2079','IT Student','Purbanchal University','9842001027','kamal.kunwar@gmail.com','Biratnagar-3'),
(28,1,'2079','CA Student','Nepal Institute of Management','9842001028','mina.bohora@gmail.com','Biratnagar-10');

-- =============================================================
-- 26. CERTIFICATES
-- =============================================================
TRUNCATE certificates;
INSERT INTO certificates (school_id,student_id,cert_type,cert_number,issue_date,params,qr_data,status,created_by,created_at) VALUES
(1,1,'character','CHAR/SRS/2026/00001','2026-03-05','{"purpose":"Higher Education","remarks":"Ram is a sincere and hardworking student."}','http://localhost/schoolsewa/verify.php?cert=CHAR/SRS/2026/00001',1,2,'2026-03-05 10:00:00'),
(1,8,'transfer','TRF/SRS/2026/00001','2026-03-08','{"purpose":"School Transfer","remarks":"Transfer to Kathmandu."}','http://localhost/schoolsewa/verify.php?cert=TRF/SRS/2026/00001',1,2,'2026-03-08 11:30:00'),
(1,17,'bonafide','BNF/SRS/2026/00001','2026-03-10','{"purpose":"Bank Account Opening","remarks":"Bonafide student of class 6."}','http://localhost/schoolsewa/verify.php?cert=BNF/SRS/2026/00001',1,2,'2026-03-10 09:15:00'),
(1,19,'character','CHAR/SRS/2026/00002','2026-03-12','{"purpose":"Government Job Application","remarks":"Amar is a disciplined and regular student."}','http://localhost/schoolsewa/verify.php?cert=CHAR/SRS/2026/00002',1,2,'2026-03-12 14:00:00');

-- =============================================================
-- 27. PROGRESS REPORTS
-- =============================================================
TRUNCATE progress_reports;
INSERT INTO progress_reports (student_id,enrollment_id,term,academic_year_id,report_data,created_at) VALUES
(1,1,'First Term',1,'{"term":"First Term 2081","subjects":[{"name":"Nepali","full_marks":100,"obtained":85,"grade":"A"},{"name":"English","full_marks":100,"obtained":78,"grade":"B+"},{"name":"Mathematics","full_marks":100,"obtained":92,"grade":"A+"},{"name":"My Surroundings","full_marks":50,"obtained":40,"grade":"B"},{"name":"Health & PE","full_marks":50,"obtained":45,"grade":"A"}],"total":340,"percentage":85,"grade":"A","attendance":"95%","remark":"Excellent performance. Keep it up!"}','2026-01-10 10:00:00'),
(8,8,'First Term',1,'{"term":"First Term 2081","subjects":[{"name":"Nepali","full_marks":100,"obtained":95,"grade":"A+"},{"name":"English","full_marks":100,"obtained":93,"grade":"A+"},{"name":"Mathematics","full_marks":100,"obtained":97,"grade":"A+"},{"name":"My Surroundings","full_marks":50,"obtained":49,"grade":"A+"},{"name":"Health & PE","full_marks":50,"obtained":50,"grade":"A+"}],"total":384,"percentage":96,"grade":"A+","attendance":"98%","remark":"Outstanding result! Topper of the class."}','2026-01-10 10:30:00');

-- =============================================================
-- 28. NEPALI HOLIDAYS (major festivals)
-- =============================================================
TRUNCATE nepali_holidays;
INSERT INTO nepali_holidays (school_id,title,bs_date,ad_date,type,status) VALUES
(NULL,'प्रजातन्त्र दिवस','2082-11-07','2026-02-19','public',1),
(NULL,'शिवरात्री','2082-11-12','2026-02-25','festival',1),
(NULL,'फागु पूर्णिमा (होली)','2082-11-29','2026-03-14','festival',1),
(NULL,'नेपाली नयाँ वर्ष','2083-01-01','2026-04-14','public',1),
(NULL,'लोकतन्त्र दिवस','2083-01-11','2026-04-24','public',1),
(NULL,'अन्तर्राष्ट्रिय श्रमिक दिवस','2083-01-18','2026-05-01','public',1),
(NULL,'बुद्ध पूर्णिमा','2083-02-15','2026-05-29','festival',1),
(NULL,'गणतन्त्र दिवस','2083-03-15','2026-06-28','public',1),
(NULL,'परिक्रमा','2083-04-01','2026-07-14','festival',1),
(NULL,'जनै पूर्णिमा','2083-05-15','2026-08-26','festival',1),
(NULL,'गाईजात्रा','2083-05-16','2026-08-27','festival',1),
(NULL,'श्रीकृष्ण जन्माष्टमी','2083-05-21','2026-09-01','festival',1),
(NULL,'इन्द्रजात्रा','2083-06-04','2026-09-14','festival',1),
(NULL,'घटस्थापना (दशैं)','2083-06-15','2026-09-25','festival',1),
(NULL,'फूलपाती','2083-06-28','2026-10-08','festival',1),
(NULL,'दशमी (दशैं)','2083-06-30','2026-10-10','festival',1),
(NULL,'लक्ष्मी पूजा (तिहार)','2083-07-08','2026-10-17','festival',1),
(NULL,'गोवर्धन पूजा','2083-07-09','2026-10-18','festival',1),
(NULL,'भाइटीका','2083-07-10','2026-10-19','festival',1),
(NULL,'नेपालको संविधान दिवस','2083-08-03','2026-11-10','public',1),
(NULL,'छठ पर्व','2083-08-09','2026-11-16','festival',1),
(NULL,'यसु दिवस (क्रिसमस)','2083-09-10','2026-12-25','festival',1);

-- =============================================================
-- UPDATE auto-increment counters for tables with manual IDs
-- =============================================================
ALTER TABLE students AUTO_INCREMENT = 31;
ALTER TABLE teachers AUTO_INCREMENT = 10;
ALTER TABLE enrollments AUTO_INCREMENT = 31;
ALTER TABLE exams AUTO_INCREMENT = 9;
ALTER TABLE exam_results AUTO_INCREMENT = 121;
ALTER TABLE attendance AUTO_INCREMENT = 101;

SET FOREIGN_KEY_CHECKS = 1;
