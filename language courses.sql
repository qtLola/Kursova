DROP DATABASE language_courses_db;
CREATE DATABASE if not exists language_courses_db ;

USE language_courses_db;

CREATE TABLE if not exists teachers (
    teacher_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100) UNIQUE,
    experience_years INT,
    language VARCHAR(50),
    bio TEXT
);

CREATE TABLE if not exists courses (
    course_id INT AUTO_INCREMENT PRIMARY KEY,
    course_name VARCHAR(100) NOT NULL,
    language VARCHAR(50) NOT NULL,
    level VARCHAR(30) NOT NULL,
    teacher_id INT,
    duration_weeks INT NOT NULL,
    total_lessons INT,
    price DECIMAL(10,2) NOT NULL,
    description TEXT
);
CREATE TABLE if not exists users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    phone VARCHAR(20),
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    registration_date DATE NOT NULL
);

CREATE TABLE if not exists enrollments (
    enrollment_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    teacher_id INT,
    enrollment_date DATE NOT NULL,
    final_price DECIMAL(10,2),
    schedule_id INT,
    lessons_completed INT DEFAULT 0,
    status VARCHAR(30) DEFAULT 'active',
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (course_id) REFERENCES courses(course_id)
);



CREATE TABLE if not exists payments (
    payment_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    payment_date DATE NOT NULL,
    payment_method VARCHAR(50),
    payment_status VARCHAR(30) DEFAULT 'paid',
    enrollment_id INT,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (course_id) REFERENCES courses(course_id)
);

CREATE TABLE if not exists reviews (
    review_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    course_id INT NOT NULL,
    rating INT NOT NULL,
    comment TEXT,
    review_date DATE NOT NULL,
    FOREIGN KEY (user_id) REFERENCES users(user_id),
    FOREIGN KEY (course_id) REFERENCES courses(course_id)
);

CREATE TABLE IF NOT EXISTS admins (
    admin_id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL
);
CREATE TABLE IF NOT EXISTS course_applications (
    application_id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    first_name VARCHAR(50) NOT NULL,
    last_name VARCHAR(50) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    application_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE if not exists schedule (
    schedule_id INT AUTO_INCREMENT PRIMARY KEY,
    course_id INT NOT NULL,
    lesson_day VARCHAR(30) NOT NULL,
    start_time TIME NOT NULL,
    teacher_id INT,
    end_time TIME NOT NULL,
    format VARCHAR(30) DEFAULT 'Offline',
    FOREIGN KEY (course_id) REFERENCES courses(course_id)
);
INSERT ignore INTO courses
(course_name, language, level, duration_weeks, price, description)
VALUES

-- 🇬🇧 English
('English Beginner', 'English', 'A1', 12, 4500.00, 'Курс англійської для початківців'),
('English Intermediate', 'English', 'B1', 16, 6200.00, 'Середній рівень англійської'),
('English Advanced', 'English', 'B2', 18, 7000.00, 'Поглиблений курс англійської'),

-- 🇩🇪 German
('German Beginner', 'German', 'A1', 12, 4800.00, 'Курс німецької для початківців'),
('German Intermediate', 'German', 'B1', 14, 6000.00, 'Середній рівень німецької'),
('German Advanced', 'German', 'B2', 16, 6900.00, 'Поглиблений курс німецької'),

-- 🇵🇱 Polish
('Polish Beginner', 'Polish', 'A1', 10, 4200.00, 'Курс польської для початківців'),
('Polish Intermediate', 'Polish', 'B1', 13, 5600.00, 'Середній рівень польської'),
('Polish Advanced', 'Polish', 'B2', 16, 6400.00, 'Поглиблений курс польської');
UPDATE courses
SET total_lessons = duration_weeks * 2
WHERE course_id > 0;
INSERT ignore INTO users
(first_name, last_name, phone, email, password, registration_date)
VALUES
('Ірина', 'Коваль', '+380671000001', 'iryna.koval1@gmail.com', '12345', '2025-05-01'),
('Олег', 'Савчук', '+380671000002', 'oleh.savchuk2@gmail.com', '12345', '2025-05-02'),
('Марія', 'Шевчук', '+380671000003', 'maria.shevchuk3@gmail.com', '12345', '2025-05-03'),
('Андрій', 'Бойко', '+380671000004', 'andriy.boiko4@gmail.com', '12345', '2025-05-04'),
('Софія', 'Мельник', '+380671000005', 'sofia.melnyk5@gmail.com', '12345', '2025-05-05'),
('Віктор', 'Іванчук', '+380671000006', 'viktor.ivanchuk6@gmail.com', '12345', '2025-05-06'),
('Наталія', 'Гнатюк', '+380671000007', 'nataliia.hnatiuk7@gmail.com', '12345', '2025-05-07'),
('Дмитро', 'Кравець', '+380671000008', 'dmytro.kravets8@gmail.com', '12345', '2025-05-08'),
('Оксана', 'Петренко', '+380671000009', 'oksana.petrenko9@gmail.com', '12345', '2025-05-09'),
('Тарас', 'Козак', '+380671000010', 'taras.kozak10@gmail.com', '12345', '2025-05-10'),
('Ілона', 'Стецюк', '+380671000011', 'ilona.stetsiuk11@gmail.com', '12345', '2025-05-11'),
('Максим', 'Федорчук', '+380671000012', 'maksym.fedorchuk12@gmail.com', '12345', '2025-05-12'),
('Анастасія', 'Левицька', '+380671000013', 'anastasia.levytska13@gmail.com', '12345', '2025-05-13'),
('Роман', 'Білик', '+380671000014', 'roman.bilyk14@gmail.com', '12345', '2025-05-14'),
('Юлія', 'Мазур', '+380671000015', 'yuliia.mazur15@gmail.com', '12345', '2025-05-15'),
('Павло', 'Сорока', '+380671000016', 'pavlo.soroka16@gmail.com', '12345', '2025-05-16'),
('Катерина', 'Ткачук', '+380671000017', 'kateryna.tkachuk17@gmail.com', '12345', '2025-05-17'),
('Богдан', 'Яремчук', '+380671000018', 'bohdan.yaremchuk18@gmail.com', '12345', '2025-05-18'),
('Вероніка', 'Данилюк', '+380671000019', 'veronika.danyliuk19@gmail.com', '12345', '2025-05-19'),
('Ігор', 'Романюк', '+380671000020', 'ihor.romaniuk20@gmail.com', '12345', '2025-05-20'),
('Христина', 'Паламарчук', '+380671000021', 'khrystyna.palamarchuk21@gmail.com', '12345', '2025-05-21'),
('Владислав', 'Зінченко', '+380671000022', 'vladyslav.zinchenko22@gmail.com', '12345', '2025-05-22'),
('Дарина', 'Лисенко', '+380671000023', 'daryna.lysenko23@gmail.com', '12345', '2025-05-23'),
('Артем', 'Семенюк', '+380671000024', 'artem.semeniuk24@gmail.com', '12345', '2025-05-24'),
('Поліна', 'Руденко', '+380671000025', 'polina.rudenko25@gmail.com', '12345', '2025-05-25'),
('Євген', 'Чорний', '+380671000026', 'yevhen.chornyi26@gmail.com', '12345', '2025-05-26'),
('Марта', 'Климчук', '+380671000027', 'marta.klymchuk27@gmail.com', '12345', '2025-05-27'),
('Сергій', 'Олійник', '+380671000028', 'serhii.oliinyk28@gmail.com', '12345', '2025-05-28'),
('Назар', 'Гуменюк', '+380671000029', 'nazar.humeniuk29@gmail.com', '12345', '2025-05-29'),
('Аліна', 'Василенко', '+380671000030', 'alina.vasylenko30@gmail.com', '12345', '2025-05-30'),
('Михайло', 'Кулик', '+380671000031', 'mykhailo.kulyk31@gmail.com', '12345', '2025-05-01'),
('Валерія', 'Дорошенко', '+380671000032', 'valeriia.doroshenko32@gmail.com', '12345', '2025-05-02'),
('Олександр', 'Бондар', '+380671000033', 'oleksandr.bondar33@gmail.com', '12345', '2025-05-03'),
('Лілія', 'Тимчук', '+380671000034', 'liliia.tymchuk34@gmail.com', '12345', '2025-05-04'),
('Юрій', 'Сидоренко', '+380671000035', 'yurii.sydorenko35@gmail.com', '12345', '2025-05-05'),
('Іванна', 'Шостак', '+380671000036', 'ivanna.shostak36@gmail.com', '12345', '2025-05-06'),
('Ростислав', 'Бабій', '+380671000037', 'rostyslav.babii37@gmail.com', '12345', '2025-05-07'),
('Тетяна', 'Мороз', '+380671000038', 'tetiana.moroz38@gmail.com', '12345', '2025-05-08'),
('Ярослав', 'Пилипчук', '+380671000039', 'yaroslav.pylypchuk39@gmail.com', '12345', '2025-05-09'),
('Уляна', 'Гаврилюк', '+380671000040', 'uliana.havryliuk40@gmail.com', '12345', '2025-05-10'),
('Руслан', 'Кирилюк', '+380671000041', 'ruslan.kyryliuk41@gmail.com', '12345', '2025-05-11'),
('Сніжана', 'Вовк', '+380671000042', 'snizhana.vovk42@gmail.com', '12345', '2025-05-12'),
('Денис', 'Остапчук', '+380671000043', 'denys.ostapchuk43@gmail.com', '12345', '2025-05-13'),
('Леся', 'Микитюк', '+380671000044', 'lesia.mykytiuk44@gmail.com', '12345', '2025-05-14'),
('Степан', 'Луцик', '+380671000045', 'stepan.lutsyk45@gmail.com', '12345', '2025-05-15'),
('Марина', 'Ратушна', '+380671000046', 'maryna.ratushna46@gmail.com', '12345', '2025-05-16'),
('Володимир', 'Нечай', '+380671000047', 'volodymyr.nechai47@gmail.com', '12345', '2025-05-17'),
('Еліна', 'Павлюк', '+380671000048', 'elina.pavliuk48@gmail.com', '12345', '2025-05-18'),
('Зоряна', 'Баранюк', '+380671000049', 'zoriana.baraniuk49@gmail.com', '12345', '2025-05-19'),
('Остап', 'Грицак', '+380671000050', 'ostap.hrytsak50@gmail.com', '12345', '2025-05-20'),
('Вікторія', 'Синишин', '+380672000051', 'viktoriia.synyshyn51@gmail.com', '12345', '2025-06-01'),
('Арсен', 'Кравчук', '+380672000052', 'arsen.kravchuk52@gmail.com', '12345', '2025-06-02'),
('Людмила', 'Яцків', '+380672000053', 'liudmyla.yatskiv53@gmail.com', '12345', '2025-06-03'),
('Тимофій', 'Гринюк', '+380672000054', 'tymofii.hryniuk54@gmail.com', '12345', '2025-06-04'),
('Емма', 'Прокопчук', '+380672000055', 'emma.prokopchuk55@gmail.com', '12345', '2025-06-05'),
('Матвій', 'Ковтун', '+380672000056', 'matvii.kovtun56@gmail.com', '12345', '2025-06-06'),
('Соломія', 'Рибак', '+380672000057', 'solomiia.rybak57@gmail.com', '12345', '2025-06-07'),
('Гліб', 'Шуляр', '+380672000058', 'hlib.shuliar58@gmail.com', '12345', '2025-06-08'),
('Ангеліна', 'Мельничук', '+380672000059', 'angelina.melnychuk59@gmail.com', '12345', '2025-06-09'),
('Борис', 'Куценко', '+380672000060', 'borys.kutsenko60@gmail.com', '12345', '2025-06-10'),
('Єва', 'Литвин', '+380672000061', 'yeva.lytvyn61@gmail.com', '12345', '2025-06-11'),
('Мирослав', 'Стахів', '+380672000062', 'myroslav.stakhiv62@gmail.com', '12345', '2025-06-12'),
('Аліса', 'Назаренко', '+380672000063', 'alisa.nazarenko63@gmail.com', '12345', '2025-06-13'),
('Ян', 'Богданович', '+380672000064', 'yan.bohdanovych64@gmail.com', '12345', '2025-06-14'),
('Мілана', 'Кулик', '+380672000065', 'milana.kulyk65@gmail.com', '12345', '2025-06-15'),
('Орест', 'Головко', '+380672000066', 'orest.holovko66@gmail.com', '12345', '2025-06-16'),
('Діана', 'Буряк', '+380672000067', 'diana.buriak67@gmail.com', '12345', '2025-06-17'),
('Петро', 'Терещук', '+380672000068', 'petro.tereshchuk68@gmail.com', '12345', '2025-06-18'),
('Марта', 'Черненко', '+380672000069', 'marta.chernenko69@gmail.com', '12345', '2025-06-19'),
('Нікіта', 'Гордійчук', '+380672000070', 'nikita.hordiichuk70@gmail.com', '12345', '2025-06-20'),
('Злата', 'Мартинюк', '+380672000071', 'zlata.martyniuk71@gmail.com', '12345', '2025-06-21'),
('Василь', 'Онищенко', '+380672000072', 'vasyl.onyshchenko72@gmail.com', '12345', '2025-06-22'),
('Аміна', 'Шпак', '+380672000073', 'amina.shpak73@gmail.com', '12345', '2025-06-23'),
('Ростислава', 'Демчук', '+380672000074', 'rostyslava.demchuk74@gmail.com', '12345', '2025-06-24'),
('Тихон', 'Савка', '+380672000075', 'tykhon.savka75@gmail.com', '12345', '2025-06-25'),
('Едуард', 'Левчук', '+380672000076', 'eduard.levchuk76@gmail.com', '12345', '2025-06-26'),
('Маргарита', 'Сушко', '+380672000077', 'margaryta.sushko77@gmail.com', '12345', '2025-06-27'),
('Іван', 'Приходько', '+380672000078', 'ivan.prykhodko78@gmail.com', '12345', '2025-06-28'),
('Станіслава', 'Кириченко', '+380672000079', 'stanislava.kyrychenko79@gmail.com', '12345', '2025-06-29'),
('Давид', 'Лущак', '+380672000080', 'davyd.lushchak80@gmail.com', '12345', '2025-06-30'),
('Еліза', 'Томчук', '+380672000081', 'eliza.tomchuk81@gmail.com', '12345', '2025-06-01'),
('Артур', 'Боднар', '+380672000082', 'artur.bodnar82@gmail.com', '12345', '2025-06-02'),
('Меланія', 'Галай', '+380672000083', 'melaniia.halai83@gmail.com', '12345', '2025-06-03'),
('Святослав', 'Романишин', '+380672000084', 'svyatoslav.romanyshyn84@gmail.com', '12345', '2025-06-04'),
('Кіра', 'Петришин', '+380672000085', 'kira.petryshyn85@gmail.com', '12345', '2025-06-05'),
('Любомир', 'Ворончак', '+380672000086', 'liubomyr.voronchak86@gmail.com', '12345', '2025-06-06'),
('Ніна', 'Гуменна', '+380672000087', 'nina.humenna87@gmail.com', '12345', '2025-06-07'),
('Олексій', 'Самчук', '+380672000088', 'oleksii.samchuk88@gmail.com', '12345', '2025-06-08'),
('Влада', 'Бачинська', '+380672000089', 'vlada.bachynska89@gmail.com', '12345', '2025-06-09'),
('Марк', 'Кисіль', '+380672000090', 'mark.kysil90@gmail.com', '12345', '2025-06-10'),
('Таїсія', 'Огородник', '+380672000091', 'taisiia.ohorodnyk91@gmail.com', '12345', '2025-06-11'),
('Лев', 'Жук', '+380672000092', 'lev.zhuk92@gmail.com', '12345', '2025-06-12'),
('Каріна', 'Діденко', '+380672000093', 'karina.didenko93@gmail.com', '12345', '2025-06-13'),
('Віталій', 'Середюк', '+380672000094', 'vitalii.serediuk94@gmail.com', '12345', '2025-06-14'),
('Орися', 'Книш', '+380672000095', 'orysia.knysh95@gmail.com', '12345', '2025-06-15'),
('Теодор', 'Фіщук', '+380672000096', 'teodor.fishchuk96@gmail.com', '12345', '2025-06-16'),
('Юстина', 'Клим', '+380672000097', 'yustyna.klym97@gmail.com', '12345', '2025-06-17'),
('Ренат', 'Бублик', '+380672000098', 'renat.bublyk98@gmail.com', '12345', '2025-06-18'),
('Мирослава', 'Середа', '+380672000099', 'myroslava.sereda99@gmail.com', '12345', '2025-06-19'),
('Данило', 'Король', '+380672000100', 'danylo.korol100@gmail.com', '12345', '2025-06-20');
INSERT INTO enrollments
(user_id, course_id, enrollment_date, status)
SELECT
    user_id,
    ((user_id - 1) % 9) + 1,
    DATE_ADD('2025-05-10', INTERVAL (user_id % 20) DAY),
    'active'
FROM users;	
INSERT ignore INTO teachers 
(first_name, last_name, phone, email, experience_years, bio, language) 
VALUES
('Anna', 'Brown', '+380671111111', 'anna.brown@gmail.com', 6, 'English teacher for beginners.', 'English'),
('Emily', 'Smith', '+380671111112', 'emily.smith@gmail.com', 8, 'English speaking practice teacher.', 'English'),
('Daniel', 'Johnson', '+380671111113', 'daniel.johnson@gmail.com', 5, 'English grammar specialist.', 'English'),

('Hans', 'Muller', '+380672222221', 'hans.muller@gmail.com', 10, 'German language teacher.', 'German'),
('Laura', 'Schmidt', '+380672222222', 'laura.schmidt@gmail.com', 7, 'German communication teacher.', 'German'),
('Max', 'Becker', '+380672222223', 'max.becker@gmail.com', 6, 'German tutor for students.', 'German'),

('Anna', 'Nowak', '+380673333331', 'anna.nowak@gmail.com', 9, 'Polish language teacher.', 'Polish'),
('Kasia', 'Kowalska', '+380673333332', 'kasia.kowalska@gmail.com', 5, 'Polish tutor for beginners.', 'Polish'),
('Piotr', 'Wisniewski', '+380673333333', 'piotr.wisniewski@gmail.com', 7, 'Polish speaking practice teacher.', 'Polish');
INSERT INTO schedule (course_id, teacher_id, lesson_day, start_time, end_time, format) VALUES
-- English Beginner
(1, 1, 'Monday', '16:00:00', '17:30:00', 'Offline'),
(1, 2, 'Wednesday', '17:45:00', '19:15:00', 'Offline'),
(1, 3, 'Saturday', '09:00:00', '10:30:00', 'Online'),

-- English Intermediate
(2, 1, 'Tuesday', '16:00:00', '17:30:00', 'Offline'),
(2, 2, 'Thursday', '17:45:00', '19:15:00', 'Offline'),
(2, 3, 'Saturday', '10:45:00', '12:15:00', 'Online'),

-- English Advanced
(3, 1, 'Monday', '19:30:00', '21:00:00', 'Offline'),
(3, 2, 'Friday', '17:45:00', '19:15:00', 'Offline'),
(3, 3, 'Saturday', '12:30:00', '14:00:00', 'Online'),

-- German Beginner
(4, 4, 'Monday', '16:00:00', '17:30:00', 'Offline'),
(4, 5, 'Wednesday', '17:45:00', '19:15:00', 'Offline'),
(4, 6, 'Saturday', '09:00:00', '10:30:00', 'Online'),

-- German Intermediate
(5, 4, 'Tuesday', '16:00:00', '17:30:00', 'Offline'),
(5, 5, 'Thursday', '17:45:00', '19:15:00', 'Offline'),
(5, 6, 'Saturday', '10:45:00', '12:15:00', 'Online'),

-- German Advanced
(6, 4, 'Monday', '19:30:00', '21:00:00', 'Offline'),
(6, 5, 'Friday', '17:45:00', '19:15:00', 'Offline'),
(6, 6, 'Saturday', '12:30:00', '14:00:00', 'Online'),

-- Polish Beginner
(7, 7, 'Monday', '16:00:00', '17:30:00', 'Offline'),
(7, 8, 'Wednesday', '17:45:00', '19:15:00', 'Offline'),
(7, 9, 'Saturday', '09:00:00', '10:30:00', 'Online'),

-- Polish Intermediate
(8, 7, 'Tuesday', '16:00:00', '17:30:00', 'Offline'),
(8, 8, 'Thursday', '17:45:00', '19:15:00', 'Offline'),
(8, 9, 'Saturday', '10:45:00', '12:15:00', 'Online'),

-- Polish Advanced
(9, 7, 'Monday', '19:30:00', '21:00:00', 'Offline'),
(9, 8, 'Friday', '17:45:00', '19:15:00', 'Offline'),
(9, 9, 'Saturday', '12:30:00', '14:00:00', 'Online');

INSERT INTO payments
(user_id, course_id, amount, payment_date, payment_method)
SELECT
    enrollments.user_id,
    enrollments.course_id,
    courses.price,
    DATE_ADD(enrollments.enrollment_date, INTERVAL 1 DAY),
    CASE
        WHEN enrollments.user_id % 2 = 0 THEN 'Card'
        ELSE 'Cash'
    END
FROM enrollments
JOIN courses
ON enrollments.course_id = courses.course_id;


INSERT INTO reviews
(user_id, course_id, rating, comment, review_date)
SELECT
    enrollments.user_id,
    enrollments.course_id,
    FLOOR(4 + RAND() * 2),
    CASE
        WHEN enrollments.user_id % 5 = 0 THEN 'Дуже хороший курс'
        WHEN enrollments.user_id % 5 = 1 THEN 'Цікаві заняття та хороший викладач'
        WHEN enrollments.user_id % 5 = 2 THEN 'Зручний графік навчання'
        WHEN enrollments.user_id % 5 = 3 THEN 'Матеріал пояснюється доступно'
        ELSE 'Рекомендую цей курс'
    END,
    DATE_ADD(enrollments.enrollment_date, INTERVAL 10 DAY)
FROM enrollments;
INSERT ignore INTO admins
(username, email, password)
VALUES
('admin', 'admin@gmail.com', 'admin123');


UPDATE courses SET teacher_id = 1 WHERE course_id IN (1,2,3);

UPDATE courses SET teacher_id = 2 WHERE course_id IN (4,5,6);

UPDATE courses SET teacher_id = 3 WHERE course_id IN (7,8,9);
ALTER TABLE schedule
ADD COLUMN lesson_day_2 VARCHAR(20),
ADD COLUMN start_time_2 TIME,
ADD COLUMN end_time_2 TIME;
UPDATE schedule 
SET lesson_day_2 = 'Friday', start_time_2 = '17:45:00', end_time_2 = '19:15:00'
WHERE schedule_id = 1;


SELECT * FROM users;

SELECT * FROM teachers;

SELECT * FROM courses;

SELECT * FROM enrollments;

SELECT * FROM schedule;

SELECT * FROM payments;

SELECT * FROM reviews;

SELECT 
    users.first_name,
    users.last_name,
    courses.course_id,
courses.course_name,
    courses.language
FROM enrollments
JOIN users 
ON enrollments.user_id = users.user_id
JOIN courses
ON enrollments.course_id = courses.course_id;

SELECT 
    courses.course_name,
    courses.language,
    COUNT(enrollments.user_id) AS students_count
FROM courses
LEFT JOIN enrollments
ON courses.course_id = enrollments.course_id
GROUP BY courses.course_name, courses.language;

SELECT 
    courses.course_name,
    schedule.lesson_day,
    schedule.start_time,
    schedule.end_time
FROM schedule
JOIN courses
ON schedule.course_id = courses.course_id;

SELECT SUM(amount) AS total_income
FROM payments;

SELECT AVG(price) AS average_price
FROM courses;
