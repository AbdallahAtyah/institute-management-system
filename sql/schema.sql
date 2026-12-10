-- نظام إدارة المعهد — المخطط الموحّد (MySQL / MariaDB)
-- يجمع مخطط MySQL (46 جدولاً) مع مخطط SQL Server (38 جدولاً) في قاعدة واحدة

CREATE TABLE IF NOT EXISTS Institute (
  institute_id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  location VARCHAR(150),
  phone VARCHAR(20)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Department (
  dept_id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL UNIQUE,
  head_name VARCHAR(100),
  `level` VARCHAR(50),
  description VARCHAR(300)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Cafeteria (
  cafeteria_id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  location VARCHAR(150),
  working_hours VARCHAR(50)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Library (
  library_id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  location VARCHAR(150),
  capacity INT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Secretary_General (
  sg_id VARCHAR(20) PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(20),
  email VARCHAR(100) UNIQUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Stadium (
  stadium_id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  capacity INT,
  location VARCHAR(150)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Building (
  building_id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  location VARCHAR(150),
  floors_count INT,
  institute_id INT,
  CONSTRAINT fk_building_institute FOREIGN KEY (institute_id) REFERENCES Institute(institute_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Food_Drink (
  food_id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  price DECIMAL(8,2),
  item_type VARCHAR(30),
  cafeteria_id INT,
  CONSTRAINT fk_food_cafeteria FOREIGN KEY (cafeteria_id) REFERENCES Cafeteria(cafeteria_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Librarian (
  librarian_id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(20),
  shift VARCHAR(20),
  library_id INT UNIQUE,
  CONSTRAINT fk_librarian_library FOREIGN KEY (library_id) REFERENCES Library(library_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Student (
  student_id INT PRIMARY KEY AUTO_INCREMENT,
  student_code VARCHAR(30) NOT NULL UNIQUE,
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(20),
  email VARCHAR(100) UNIQUE,
  national_id VARCHAR(20) UNIQUE,
  gender VARCHAR(10),
  birth_date DATE,
  address VARCHAR(200),
  enrollment_date DATE,
  dept_id INT,
  institute_id INT,
  CONSTRAINT fk_student_dept FOREIGN KEY (dept_id) REFERENCES Department(dept_id),
  CONSTRAINT fk_student_institute FOREIGN KEY (institute_id) REFERENCES Institute(institute_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Dean (
  dean_id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  phone VARCHAR(20),
  email VARCHAR(100) UNIQUE,
  section VARCHAR(100),
  appointment_date DATE,
  institute_id INT UNIQUE,
  CONSTRAINT fk_dean_institute FOREIGN KEY (institute_id) REFERENCES Institute(institute_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Course (
  course_id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  course_code VARCHAR(20),
  credit_hours INT,
  dept_id INT,
  CONSTRAINT fk_course_dept FOREIGN KEY (dept_id) REFERENCES Department(dept_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Sports_Activity (
  activity_id INT PRIMARY KEY AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  activity_type VARCHAR(60),
  activity_date DATE,
  stadium_id INT,
  CONSTRAINT fk_activity_stadium FOREIGN KEY (stadium_id) REFERENCES Stadium(stadium_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Schedule (
  schedule_id INT PRIMARY KEY AUTO_INCREMENT,
  term VARCHAR(30),
  academic_year VARCHAR(20),
  student_id INT,
  CONSTRAINT fk_schedule_student FOREIGN KEY (student_id) REFERENCES Student(student_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Classroom (
  classroom_id INT PRIMARY KEY AUTO_INCREMENT,
  room_number VARCHAR(20),
  `floor` INT,
  capacity INT,
  building_id INT,
  UNIQUE KEY uq_room (room_number, building_id),
  CONSTRAINT fk_classroom_building FOREIGN KEY (building_id) REFERENCES Building(building_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Schedule_Details (
  detail_id INT PRIMARY KEY AUTO_INCREMENT,
  `day` VARCHAR(15),
  start_time TIME,
  end_time TIME,
  schedule_id INT,
  classroom_id INT,
  CONSTRAINT fk_sd_schedule FOREIGN KEY (schedule_id) REFERENCES Schedule(schedule_id),
  CONSTRAINT fk_sd_classroom FOREIGN KEY (classroom_id) REFERENCES Classroom(classroom_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Employee (
  employee_id INT PRIMARY KEY AUTO_INCREMENT,
  national_id VARCHAR(20) UNIQUE,
  name VARCHAR(100) NOT NULL,
  email VARCHAR(100) UNIQUE,
  phone VARCHAR(20),
  salary DECIMAL(10,2),
  hire_date DATE,
  job_title VARCHAR(100),
  institute_id INT,
  CONSTRAINT fk_employee_institute FOREIGN KEY (institute_id) REFERENCES Institute(institute_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Administrative (
  admin_id INT PRIMARY KEY,
  sg_id VARCHAR(20),
  office_name VARCHAR(100),
  description VARCHAR(250),
  CONSTRAINT fk_admin_employee FOREIGN KEY (admin_id) REFERENCES Employee(employee_id) ON DELETE CASCADE,
  CONSTRAINT fk_admin_sg FOREIGN KEY (sg_id) REFERENCES Secretary_General(sg_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Security (
  security_id INT PRIMARY KEY,
  shift VARCHAR(30),
  CONSTRAINT fk_security_employee FOREIGN KEY (security_id) REFERENCES Employee(employee_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS IT (
  it_id INT PRIMARY KEY,
  specialty VARCHAR(100),
  CONSTRAINT fk_it_admin FOREIGN KEY (it_id) REFERENCES Administrative(admin_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Financial_Affairs (
  fin_id INT PRIMARY KEY,
  CONSTRAINT fk_fin_admin FOREIGN KEY (fin_id) REFERENCES Administrative(admin_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Student_Affairs (
  student_affairs_id INT PRIMARY KEY,
  office_location VARCHAR(100),
  CONSTRAINT fk_sa_admin FOREIGN KEY (student_affairs_id) REFERENCES Administrative(admin_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS HR (
  hr_id INT PRIMARY KEY,
  section VARCHAR(100),
  CONSTRAINT fk_hr_admin FOREIGN KEY (hr_id) REFERENCES Administrative(admin_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Academic (
  academic_id INT PRIMARY KEY,
  degree VARCHAR(50),
  specialization VARCHAR(100),
  dept_id INT,
  CONSTRAINT fk_academic_employee FOREIGN KEY (academic_id) REFERENCES Employee(employee_id) ON DELETE CASCADE,
  CONSTRAINT fk_academic_dept FOREIGN KEY (dept_id) REFERENCES Department(dept_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Doctor (
  doctor_id INT PRIMARY KEY,
  academic_rank VARCHAR(50),
  CONSTRAINT fk_doctor_academic FOREIGN KEY (doctor_id) REFERENCES Academic(academic_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Teaching_Assistant (
  ta_id INT PRIMARY KEY,
  graduation_year YEAR,
  doctor_id INT,
  CONSTRAINT fk_ta_academic FOREIGN KEY (ta_id) REFERENCES Academic(academic_id) ON DELETE CASCADE,
  CONSTRAINT fk_ta_doctor FOREIGN KEY (doctor_id) REFERENCES Doctor(doctor_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Halls (
  hall_id INT PRIMARY KEY,
  seats_count INT,
  CONSTRAINT fk_halls_classroom FOREIGN KEY (hall_id) REFERENCES Classroom(classroom_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Auditorium (
  auditorium_id INT PRIMARY KEY,
  stage_size VARCHAR(50),
  CONSTRAINT fk_aud_classroom FOREIGN KEY (auditorium_id) REFERENCES Classroom(classroom_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Control (
  control_id INT PRIMARY KEY,
  equipment VARCHAR(100),
  CONSTRAINT fk_control_classroom FOREIGN KEY (control_id) REFERENCES Classroom(classroom_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Laboratories (
  lab_id INT PRIMARY KEY,
  devices_count INT,
  lab_type VARCHAR(50),
  CONSTRAINT fk_lab_classroom FOREIGN KEY (lab_id) REFERENCES Classroom(classroom_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Workshops (
  workshop_id INT PRIMARY KEY,
  specialization VARCHAR(100),
  equipment_count INT,
  CONSTRAINT fk_workshop_classroom FOREIGN KEY (workshop_id) REFERENCES Classroom(classroom_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Exam (
  exam_id INT PRIMARY KEY AUTO_INCREMENT,
  exam_type VARCHAR(50),
  exam_date DATE,
  start_time TIME,
  duration INT,
  course_id INT,
  student_affairs_id INT,
  CONSTRAINT fk_exam_sa FOREIGN KEY (student_affairs_id) REFERENCES Student_Affairs(student_affairs_id),
  CONSTRAINT fk_exam_course FOREIGN KEY (course_id) REFERENCES Course(course_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Exam_Request (
  request_id INT PRIMARY KEY AUTO_INCREMENT,
  request_date DATE,
  reason VARCHAR(255),
  `status` VARCHAR(30),
  student_id INT,
  exam_id INT,
  CONSTRAINT fk_req_student FOREIGN KEY (student_id) REFERENCES Student(student_id),
  CONSTRAINT fk_req_exam FOREIGN KEY (exam_id) REFERENCES Exam(exam_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Training (
  training_id INT PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(100),
  start_date DATE,
  end_date DATE,
  hr_id INT,
  CONSTRAINT fk_training_hr FOREIGN KEY (hr_id) REFERENCES HR(hr_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Certificate (
  certificate_id INT PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(100),
  issue_date DATE,
  certificate_number VARCHAR(40),
  training_id INT,
  hr_id INT,
  CONSTRAINT fk_cert_training FOREIGN KEY (training_id) REFERENCES Training(training_id),
  CONSTRAINT fk_cert_hr FOREIGN KEY (hr_id) REFERENCES HR(hr_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS User_Account (
  account_id INT PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `role` VARCHAR(30) NOT NULL,
  created_at DATETIME,
  student_id INT UNIQUE,
  employee_id INT UNIQUE,
  CONSTRAINT fk_user_student FOREIGN KEY (student_id) REFERENCES Student(student_id),
  CONSTRAINT fk_user_employee FOREIGN KEY (employee_id) REFERENCES Employee(employee_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Attendance (
  attendance_id INT PRIMARY KEY AUTO_INCREMENT,
  att_date DATE,
  att_time TIME,
  `status` VARCHAR(30),
  course_id INT,
  employee_id INT,
  student_id INT,
  CONSTRAINT fk_att_employee FOREIGN KEY (employee_id) REFERENCES Employee(employee_id),
  CONSTRAINT fk_att_student FOREIGN KEY (student_id) REFERENCES Student(student_id),
  CONSTRAINT fk_att_course FOREIGN KEY (course_id) REFERENCES Course(course_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Enrolls_in_Course (
  student_id INT NOT NULL,
  course_id INT NOT NULL,
  enrolled_at DATE,
  PRIMARY KEY (student_id, course_id),
  CONSTRAINT fk_eic_student FOREIGN KEY (student_id) REFERENCES Student(student_id),
  CONSTRAINT fk_eic_course FOREIGN KEY (course_id) REFERENCES Course(course_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Participates_in (
  student_id INT NOT NULL,
  activity_id INT NOT NULL,
  PRIMARY KEY (student_id, activity_id),
  CONSTRAINT fk_pi_student FOREIGN KEY (student_id) REFERENCES Student(student_id),
  CONSTRAINT fk_pi_activity FOREIGN KEY (activity_id) REFERENCES Sports_Activity(activity_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Includes_in (
  course_id INT NOT NULL,
  schedule_id INT NOT NULL,
  PRIMARY KEY (course_id, schedule_id),
  CONSTRAINT fk_ii_course FOREIGN KEY (course_id) REFERENCES Course(course_id),
  CONSTRAINT fk_ii_schedule FOREIGN KEY (schedule_id) REFERENCES Schedule(schedule_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Enrolls_in_Training (
  student_id INT NOT NULL,
  training_id INT NOT NULL,
  PRIMARY KEY (student_id, training_id),
  CONSTRAINT fk_eit_student FOREIGN KEY (student_id) REFERENCES Student(student_id),
  CONSTRAINT fk_eit_training FOREIGN KEY (training_id) REFERENCES Training(training_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Receives (
  student_id INT NOT NULL,
  certificate_id INT NOT NULL,
  PRIMARY KEY (student_id, certificate_id),
  CONSTRAINT fk_rcv_student FOREIGN KEY (student_id) REFERENCES Student(student_id),
  CONSTRAINT fk_rcv_cert FOREIGN KEY (certificate_id) REFERENCES Certificate(certificate_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Instructs (
  academic_id INT NOT NULL,
  training_id INT NOT NULL,
  PRIMARY KEY (academic_id, training_id),
  CONSTRAINT fk_ins_academic FOREIGN KEY (academic_id) REFERENCES Academic(academic_id),
  CONSTRAINT fk_ins_training FOREIGN KEY (training_id) REFERENCES Training(training_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Conducts (
  exam_id INT NOT NULL,
  academic_id INT NOT NULL,
  PRIMARY KEY (exam_id, academic_id),
  CONSTRAINT fk_con_exam FOREIGN KEY (exam_id) REFERENCES Exam(exam_id),
  CONSTRAINT fk_con_academic FOREIGN KEY (academic_id) REFERENCES Academic(academic_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Responsible_for (
  security_id INT NOT NULL,
  building_id INT NOT NULL,
  PRIMARY KEY (security_id, building_id),
  CONSTRAINT fk_rf_security FOREIGN KEY (security_id) REFERENCES Security(security_id),
  CONSTRAINT fk_rf_building FOREIGN KEY (building_id) REFERENCES Building(building_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Teaches_in (
  academic_id INT NOT NULL,
  classroom_id INT NOT NULL,
  PRIMARY KEY (academic_id, classroom_id),
  CONSTRAINT fk_ti_academic FOREIGN KEY (academic_id) REFERENCES Academic(academic_id),
  CONSTRAINT fk_ti_classroom FOREIGN KEY (classroom_id) REFERENCES Classroom(classroom_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ===== جداول مدمجة من مشروع المكتبة/الكافيتريا ومن مخطط SQL Server =====

CREATE TABLE IF NOT EXISTS Book (
  book_id INT PRIMARY KEY AUTO_INCREMENT,
  title VARCHAR(150) NOT NULL,
  author VARCHAR(100),
  isbn VARCHAR(30),
  category VARCHAR(60),
  copies INT DEFAULT 1,
  available INT DEFAULT 1,
  library_id INT,
  CONSTRAINT fk_book_library FOREIGN KEY (library_id) REFERENCES Library(library_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Library_Room (
  room_id INT PRIMARY KEY AUTO_INCREMENT,
  room_no VARCHAR(20),
  capacity INT,
  room_type VARCHAR(40),
  library_id INT,
  CONSTRAINT fk_lr_library FOREIGN KEY (library_id) REFERENCES Library(library_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Book_Loan (
  loan_id INT PRIMARY KEY AUTO_INCREMENT,
  book_id INT,
  student_id INT,
  loaned_at DATE,
  due_at DATE,
  returned_at DATE,
  CONSTRAINT fk_bl_book FOREIGN KEY (book_id) REFERENCES Book(book_id),
  CONSTRAINT fk_bl_student FOREIGN KEY (student_id) REFERENCES Student(student_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS Financial_Transaction (
  txn_id INT PRIMARY KEY AUTO_INCREMENT,
  description VARCHAR(200),
  type VARCHAR(30) NOT NULL,
  amount DECIMAL(10,2) NOT NULL,
  txn_date DATE NOT NULL,
  student_id INT,
  employee_id INT,
  CONSTRAINT fk_txn_student FOREIGN KEY (student_id) REFERENCES Student(student_id),
  CONSTRAINT fk_txn_employee FOREIGN KEY (employee_id) REFERENCES Employee(employee_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
