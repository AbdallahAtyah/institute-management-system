<?php
/**
 * الملف: groups.php
 * الوظيفة: تعريف مجموعات الجداول العشر: الاسم والوصف والأيقونة والجداول والمؤشرات والمخططات.
 * الجداول: كل جداول قاعدة البيانات موزّعة على المجموعات.
 */
// مجموعات الجداول: كل مجموعة لها لوحة تحكم خاصة
$GROUPS = [
    'students' => [
        'title' => 'الطلاب',
        'desc'  => 'بيانات الطلاب والتسجيل والحضور والأنشطة',
        'icon'  => 'bi-people',
        'color' => '#0ea5e9',
        'tables' => ['Student', 'Schedule', 'Schedule_Details', 'Attendance', 'Enrolls_in_Course', 'Participates_in'],
        'kpis' => [
            ['label' => 'إجمالي الطلاب', 'sql' => 'SELECT COUNT(*) FROM Student', 'icon' => 'bi-people-fill', 'tile' => 'primary', 'link' => 'Student'],
            ['label' => 'سجلات الحضور', 'sql' => 'SELECT COUNT(*) FROM Attendance', 'icon' => 'bi-calendar-check', 'tile' => 'success', 'link' => 'Attendance'],
            ['label' => 'تسجيلات في المواد', 'sql' => 'SELECT COUNT(*) FROM Enrolls_in_Course', 'icon' => 'bi-journal-check', 'tile' => 'info', 'link' => 'Enrolls_in_Course'],
            ['label' => 'جداول دراسية', 'sql' => 'SELECT COUNT(*) FROM Schedule', 'icon' => 'bi-table', 'tile' => 'warning', 'link' => 'Schedule'],
        ],
        'charts' => [
            ['title' => 'توزيع الطلاب على الأقسام', 'type' => 'doughnut',
             'sql' => 'SELECT d.name AS label, COUNT(s.student_id) AS v FROM Department d LEFT JOIN Student s ON s.dept_id = d.dept_id GROUP BY d.dept_id, d.name ORDER BY v DESC'],
            ['title' => 'الحضور حسب الحالة', 'type' => 'bar',
             'sql' => "SELECT `status` AS label, COUNT(*) AS v FROM Attendance GROUP BY `status` ORDER BY v DESC"],
        ],
        'recent' => ['title' => 'أحدث الطلاب المسجلين', 'table' => 'Student',
            'sql' => 'SELECT s.student_code, s.name, d.name AS dept, s.phone, s.email FROM Student s LEFT JOIN Department d ON d.dept_id = s.dept_id ORDER BY s.student_id DESC LIMIT 8',
            'cols' => ['student_code' => 'الكود', 'name' => 'الاسم', 'dept' => 'القسم', 'phone' => 'الهاتف', 'email' => 'البريد']],
    ],

    'staff' => [
        'title' => 'هيئة التدريس والموظفون',
        'desc'  => 'الموظفون والأكاديميون والإداريون والصلاحيات الوظيفية',
        'icon'  => 'bi-person-video3',
        'color' => '#198754',
        'tables' => ['Employee', 'Academic', 'Doctor', 'Teaching_Assistant', 'Administrative', 'Secretary_General', 'Dean', 'HR', 'Student_Affairs', 'Financial_Affairs', 'IT', 'Security', 'Responsible_for'],
        'kpis' => [
            ['label' => 'إجمالي الموظفين', 'sql' => 'SELECT COUNT(*) FROM Employee', 'icon' => 'bi-person-badge', 'tile' => 'primary', 'link' => 'Employee'],
            ['label' => 'أعضاء أكاديميون', 'sql' => 'SELECT COUNT(*) FROM Academic', 'icon' => 'bi-mortarboard', 'tile' => 'success', 'link' => 'Academic'],
            ['label' => 'إداريون', 'sql' => 'SELECT COUNT(*) FROM Administrative', 'icon' => 'bi-briefcase', 'tile' => 'info', 'link' => 'Administrative'],
            ['label' => 'معيدون', 'sql' => 'SELECT COUNT(*) FROM Teaching_Assistant', 'icon' => 'bi-person-workspace', 'tile' => 'warning', 'link' => 'Teaching_Assistant'],
        ],
        'charts' => [
            ['title' => 'الموظفون حسب المسمى الوظيفي', 'type' => 'bar',
             'sql' => 'SELECT job_title AS label, COUNT(*) AS v FROM Employee GROUP BY job_title ORDER BY v DESC LIMIT 8'],
            ['title' => 'متوسط الرواتب حسب الدرجة العلمية', 'type' => 'bar',
             'sql' => 'SELECT a.degree AS label, ROUND(AVG(e.salary)) AS v FROM Academic a JOIN Employee e ON e.employee_id = a.academic_id GROUP BY a.degree'],
        ],
        'recent' => ['title' => 'أحدث الموظفين', 'table' => 'Employee',
            'sql' => 'SELECT name, job_title, phone, salary, hire_date FROM Employee ORDER BY hire_date DESC LIMIT 8',
            'cols' => ['name' => 'الاسم', 'job_title' => 'الوظيفة', 'phone' => 'الهاتف', 'salary' => 'الراتب', 'hire_date' => 'تاريخ التعيين']],
    ],

    'academics' => [
        'title' => 'المواد والأقسام',
        'desc'  => 'الأقسام والمواد الدراسية وربطها بالجداول وأعضاء التدريس',
        'icon'  => 'bi-journal-bookmark',
        'color' => '#7c3aed',
        'tables' => ['Department', 'Course', 'Includes_in', 'Teaches_in', 'Instructs', 'Conducts'],
        'kpis' => [
            ['label' => 'الأقسام', 'sql' => 'SELECT COUNT(*) FROM Department', 'icon' => 'bi-diagram-3', 'tile' => 'primary', 'link' => 'Department'],
            ['label' => 'المواد الدراسية', 'sql' => 'SELECT COUNT(*) FROM Course', 'icon' => 'bi-journal-bookmark-fill', 'tile' => 'success', 'link' => 'Course'],
            ['label' => 'إجمالي الساعات المعتمدة', 'sql' => 'SELECT COALESCE(SUM(credit_hours),0) FROM Course', 'icon' => 'bi-clock-history', 'tile' => 'info', 'link' => 'Course'],
            ['label' => 'ربط مادة بجدول', 'sql' => 'SELECT COUNT(*) FROM Includes_in', 'icon' => 'bi-link-45deg', 'tile' => 'warning', 'link' => 'Includes_in'],
        ],
        'charts' => [
            ['title' => 'عدد المواد في كل قسم', 'type' => 'bar',
             'sql' => 'SELECT d.name AS label, COUNT(c.course_id) AS v FROM Department d LEFT JOIN Course c ON c.dept_id = d.dept_id GROUP BY d.dept_id, d.name ORDER BY v DESC'],
            ['title' => 'الساعات المعتمدة لكل مادة', 'type' => 'bar',
             'sql' => 'SELECT name AS label, credit_hours AS v FROM Course ORDER BY credit_hours DESC, name LIMIT 10'],
        ],
        'recent' => ['title' => 'المواد الدراسية', 'table' => 'Course',
            'sql' => 'SELECT c.name, d.name AS dept, c.credit_hours FROM Course c LEFT JOIN Department d ON d.dept_id = c.dept_id ORDER BY c.course_id',
            'cols' => ['name' => 'المادة', 'dept' => 'القسم', 'credit_hours' => 'الساعات']],
    ],

    'exams' => [
        'title' => 'الامتحانات',
        'desc'  => 'جدول الامتحانات وطلبات الطلاب واعتمادها',
        'icon'  => 'bi-clipboard-check',
        'color' => '#dc2626',
        'tables' => ['Exam', 'Exam_Request'],
        'kpis' => [
            ['label' => 'إجمالي الامتحانات', 'sql' => 'SELECT COUNT(*) FROM Exam', 'icon' => 'bi-clipboard-check-fill', 'tile' => 'primary', 'link' => 'Exam'],
            ['label' => 'طلبات معلقة', 'sql' => "SELECT COUNT(*) FROM Exam_Request WHERE `status` = 'Pending'", 'icon' => 'bi-hourglass-split', 'tile' => 'warning', 'link' => 'Exam_Request'],
            ['label' => 'طلبات مقبولة', 'sql' => "SELECT COUNT(*) FROM Exam_Request WHERE `status` = 'Approved'", 'icon' => 'bi-check2-circle', 'tile' => 'success', 'link' => 'Exam_Request'],
            ['label' => 'طلبات مرفوضة', 'sql' => "SELECT COUNT(*) FROM Exam_Request WHERE `status` = 'Rejected'", 'icon' => 'bi-x-circle', 'tile' => 'info', 'link' => 'Exam_Request'],
        ],
        'charts' => [
            ['title' => 'الطلبات حسب الحالة', 'type' => 'doughnut',
             'sql' => "SELECT `status` AS label, COUNT(*) AS v FROM Exam_Request GROUP BY `status`"],
            ['title' => 'الامتحانات حسب النوع', 'type' => 'bar',
             'sql' => 'SELECT exam_type AS label, COUNT(*) AS v FROM Exam GROUP BY exam_type'],
        ],
        'recent' => ['title' => 'أحدث طلبات الامتحان', 'table' => 'Exam_Request',
            'sql' => 'SELECT r.request_id, s.name AS student, r.reason, r.`status`, r.request_date FROM Exam_Request r LEFT JOIN Student s ON s.student_id = r.student_id ORDER BY r.request_id DESC LIMIT 8',
            'cols' => ['request_id' => '#', 'student' => 'الطالب', 'reason' => 'السبب', 'status' => 'الحالة', 'request_date' => 'التاريخ']],
    ],

    'finance' => [
        'title' => 'المالية',
        'desc'  => 'الرسوم والغرامات والمرتجعات والرواتب',
        'icon'  => 'bi-cash-coin',
        'color' => '#0891b2',
        'tables' => ['Financial_Transaction'],
        'kpis' => [
            ['label' => 'إجمالي المحصّل', 'sql' => "SELECT COALESCE(SUM(amount),0) FROM Financial_Transaction WHERE type IN ('رسوم','غرامة')", 'icon' => 'bi-cash-stack', 'tile' => 'success', 'link' => 'Financial_Transaction', 'fmt' => 'money'],
            ['label' => 'إجمالي المرتجعات', 'sql' => "SELECT COALESCE(SUM(amount),0) FROM Financial_Transaction WHERE type = 'مرتجع'", 'icon' => 'bi-arrow-return-left', 'tile' => 'warning', 'link' => 'Financial_Transaction', 'fmt' => 'money'],
            ['label' => 'عدد العمليات', 'sql' => 'SELECT COUNT(*) FROM Financial_Transaction', 'icon' => 'bi-receipt', 'tile' => 'primary', 'link' => 'Financial_Transaction'],
            ['label' => 'الرواتب الشهرية', 'sql' => 'SELECT COALESCE(SUM(salary),0) FROM Employee', 'icon' => 'bi-wallet2', 'tile' => 'info', 'link' => 'Employee', 'fmt' => 'money'],
        ],
        'charts' => [
            ['title' => 'التحصيل الشهري (2026)', 'type' => 'line',
             'sql' => "SELECT DATE_FORMAT(txn_date,'%Y-%m') AS label, SUM(CASE WHEN type='مرتجع' THEN -amount ELSE amount END) AS v FROM Financial_Transaction WHERE YEAR(txn_date)=2026 GROUP BY label ORDER BY label"],
            ['title' => 'العمليات حسب النوع', 'type' => 'doughnut',
             'sql' => 'SELECT type AS label, COUNT(*) AS v FROM Financial_Transaction GROUP BY type'],
        ],
        'recent' => ['title' => 'آخر العمليات المالية', 'table' => 'Financial_Transaction',
            'sql' => 'SELECT t.txn_id, t.description, t.type, e.name AS emp, t.amount, t.txn_date FROM Financial_Transaction t LEFT JOIN Employee e ON e.employee_id = t.employee_id ORDER BY t.txn_date DESC, t.txn_id DESC LIMIT 8',
            'cols' => ['txn_id' => '#', 'description' => 'البيان', 'type' => 'النوع', 'emp' => 'الموظف', 'amount' => 'المبلغ', 'txn_date' => 'التاريخ']],
    ],

    'training' => [
        'title' => 'التدريب والشهادات',
        'desc'  => 'الدورات التدريبية وتسجيل الطلاب وإصدار الشهادات',
        'icon'  => 'bi-award',
        'color' => '#b45309',
        'tables' => ['Training', 'Certificate', 'Enrolls_in_Training', 'Receives'],
        'kpis' => [
            ['label' => 'الدورات التدريبية', 'sql' => 'SELECT COUNT(*) FROM Training', 'icon' => 'bi-easel', 'tile' => 'primary', 'link' => 'Training'],
            ['label' => 'الشهادات الصادرة', 'sql' => 'SELECT COUNT(*) FROM Certificate', 'icon' => 'bi-award-fill', 'tile' => 'success', 'link' => 'Certificate'],
            ['label' => 'المسجلون في التدريب', 'sql' => 'SELECT COUNT(*) FROM Enrolls_in_Training', 'icon' => 'bi-person-plus', 'tile' => 'info', 'link' => 'Enrolls_in_Training'],
            ['label' => 'شهادات مستلمة', 'sql' => 'SELECT COUNT(*) FROM Receives', 'icon' => 'bi-envelope-check', 'tile' => 'warning', 'link' => 'Receives'],
        ],
        'charts' => [
            ['title' => 'المسجلون في كل دورة', 'type' => 'bar',
             'sql' => 'SELECT t.title AS label, COUNT(e.student_id) AS v FROM Training t LEFT JOIN Enrolls_in_Training e ON e.training_id = t.training_id GROUP BY t.training_id, t.title'],
            ['title' => 'الشهادات حسب الدورة', 'type' => 'bar',
             'sql' => 'SELECT t.title AS label, COUNT(c.certificate_id) AS v FROM Training t LEFT JOIN Certificate c ON c.training_id = t.training_id GROUP BY t.training_id, t.title'],
        ],
        'recent' => ['title' => 'أحدث الشهادات', 'table' => 'Certificate',
            'sql' => 'SELECT c.title, c.issue_date, t.title AS training FROM Certificate c LEFT JOIN Training t ON t.training_id = c.training_id ORDER BY c.issue_date DESC LIMIT 8',
            'cols' => ['title' => 'الشهادة', 'issue_date' => 'تاريخ الإصدار', 'training' => 'الدورة']],
    ],

    'facilities' => [
        'title' => 'المباني والقاعات',
        'desc'  => 'المعهد والمباني والقاعات والمدرجات والمعامل والملاعب',
        'icon'  => 'bi-building',
        'color' => '#4f46e5',
        'tables' => ['Institute', 'Building', 'Classroom', 'Halls', 'Auditorium', 'Control', 'Laboratories', 'Workshops', 'Stadium', 'Sports_Activity'],
        'kpis' => [
            ['label' => 'المباني', 'sql' => 'SELECT COUNT(*) FROM Building', 'icon' => 'bi-building', 'tile' => 'primary', 'link' => 'Building'],
            ['label' => 'القاعات', 'sql' => 'SELECT COUNT(*) FROM Classroom', 'icon' => 'bi-door-open', 'tile' => 'success', 'link' => 'Classroom'],
            ['label' => 'إجمالي السعة', 'sql' => 'SELECT COALESCE(SUM(capacity),0) FROM Classroom', 'icon' => 'bi-people', 'tile' => 'info', 'link' => 'Classroom'],
            ['label' => 'الأنشطة الرياضية', 'sql' => 'SELECT COUNT(*) FROM Sports_Activity', 'icon' => 'bi-trophy', 'tile' => 'warning', 'link' => 'Sports_Activity'],
        ],
        'charts' => [
            ['title' => 'سعة القاعات لكل مبنى', 'type' => 'bar',
             'sql' => 'SELECT b.name AS label, COALESCE(SUM(c.capacity),0) AS v FROM Building b LEFT JOIN Classroom c ON c.building_id = b.building_id GROUP BY b.building_id, b.name'],
            ['title' => 'أنواع القاعات', 'type' => 'doughnut',
             'sql' => "SELECT 'قاعات' AS label, COUNT(*) AS v FROM Halls UNION ALL SELECT 'مدرجات', COUNT(*) FROM Auditorium UNION ALL SELECT 'معامل', COUNT(*) FROM Laboratories UNION ALL SELECT 'ورش', COUNT(*) FROM Workshops UNION ALL SELECT 'غرف تحكم', COUNT(*) FROM Control"],
        ],
        'recent' => ['title' => 'القاعات', 'table' => 'Classroom',
            'sql' => 'SELECT c.room_number, c.`floor`, c.capacity, b.name AS building FROM Classroom c LEFT JOIN Building b ON b.building_id = c.building_id ORDER BY c.classroom_id',
            'cols' => ['room_number' => 'رقم القاعة', 'floor' => 'الدور', 'capacity' => 'السعة', 'building' => 'المبنى']],
    ],

    'library' => [
        'title' => 'المكتبة',
        'desc'  => 'المكتبة وأمناؤها والكتب وقاعات المطالعة والإعارة',
        'icon'  => 'bi-book',
        'color' => '#0f766e',
        'tables' => ['Library', 'Librarian', 'Book', 'Library_Room', 'Book_Loan'],
        'kpis' => [
            ['label' => 'عناوين الكتب', 'sql' => 'SELECT COUNT(*) FROM Book', 'icon' => 'bi-book-half', 'tile' => 'primary', 'link' => 'Book'],
            ['label' => 'نسخ متاحة', 'sql' => 'SELECT COALESCE(SUM(available),0) FROM Book', 'icon' => 'bi-check2-square', 'tile' => 'success', 'link' => 'Book'],
            ['label' => 'إعارات نشطة', 'sql' => "SELECT COUNT(*) FROM Book_Loan WHERE returned_at IS NULL", 'icon' => 'bi-arrow-left-right', 'tile' => 'warning', 'link' => 'Book_Loan'],
            ['label' => 'قاعات المكتبة', 'sql' => 'SELECT COUNT(*) FROM Library_Room', 'icon' => 'bi-door-open-fill', 'tile' => 'info', 'link' => 'Library_Room'],
        ],
        'charts' => [
            ['title' => 'الكتب حسب التصنيف', 'type' => 'doughnut',
             'sql' => "SELECT COALESCE(category,'غير مصنف') AS label, COUNT(*) AS v FROM Book GROUP BY category"],
            ['title' => 'النسخ المتاحة لكل كتاب', 'type' => 'bar',
             'sql' => 'SELECT title AS label, available AS v FROM Book ORDER BY available DESC LIMIT 10'],
        ],
        'recent' => ['title' => 'أحدث الإعارات', 'table' => 'Book_Loan',
            'sql' => 'SELECT l.loan_id, b.title AS book, s.name AS student, l.loaned_at, l.due_at, l.returned_at FROM Book_Loan l LEFT JOIN Book b ON b.book_id = l.book_id LEFT JOIN Student s ON s.student_id = l.student_id ORDER BY l.loan_id DESC LIMIT 8',
            'cols' => ['loan_id' => '#', 'book' => 'الكتاب', 'student' => 'الطالب', 'loaned_at' => 'الإعارة', 'due_at' => 'الاستحقاق', 'returned_at' => 'الإرجاع']],
    ],

    'cafeteria' => [
        'title' => 'الكافيتريا',
        'desc'  => 'الكافيتريا وقائمة المأكولات والمشروبات والأسعار',
        'icon'  => 'bi-cup-hot',
        'color' => '#ea580c',
        'tables' => ['Cafeteria', 'Food_Drink'],
        'kpis' => [
            ['label' => 'الكافيتريات', 'sql' => 'SELECT COUNT(*) FROM Cafeteria', 'icon' => 'bi-shop', 'tile' => 'primary', 'link' => 'Cafeteria'],
            ['label' => 'الأصناف', 'sql' => 'SELECT COUNT(*) FROM Food_Drink', 'icon' => 'bi-cup-straw', 'tile' => 'success', 'link' => 'Food_Drink'],
            ['label' => 'متوسط السعر', 'sql' => 'SELECT COALESCE(ROUND(AVG(price),2),0) FROM Food_Drink', 'icon' => 'bi-tag', 'tile' => 'info', 'link' => 'Food_Drink', 'fmt' => 'money'],
            ['label' => 'أعلى سعر', 'sql' => 'SELECT COALESCE(MAX(price),0) FROM Food_Drink', 'icon' => 'bi-graph-up', 'tile' => 'warning', 'link' => 'Food_Drink', 'fmt' => 'money'],
        ],
        'charts' => [
            ['title' => 'أسعار الأصناف', 'type' => 'bar',
             'sql' => 'SELECT name AS label, price AS v FROM Food_Drink ORDER BY price DESC'],
            ['title' => 'الأصناف لكل كافيتريا', 'type' => 'doughnut',
             'sql' => 'SELECT c.name AS label, COUNT(f.food_id) AS v FROM Cafeteria c LEFT JOIN Food_Drink f ON f.cafeteria_id = c.cafeteria_id GROUP BY c.cafeteria_id, c.name'],
        ],
        'recent' => ['title' => 'قائمة الأسعار', 'table' => 'Food_Drink',
            'sql' => 'SELECT f.name, f.price, c.name AS cafe FROM Food_Drink f LEFT JOIN Cafeteria c ON c.cafeteria_id = f.cafeteria_id ORDER BY f.price DESC',
            'cols' => ['name' => 'الصنف', 'price' => 'السعر', 'cafe' => 'الكافيتريا']],
    ],

    'users' => [
        'title' => 'المستخدمون والصلاحيات',
        'desc'  => 'حسابات الدخول وربطها بالطلاب والموظفين والأدوار',
        'icon'  => 'bi-shield-lock',
        'color' => '#475569',
        'tables' => ['User_Account'],
        'kpis' => [
            ['label' => 'إجمالي الحسابات', 'sql' => 'SELECT COUNT(*) FROM User_Account', 'icon' => 'bi-person-circle', 'tile' => 'primary', 'link' => 'User_Account'],
            ['label' => 'حسابات طلاب', 'sql' => "SELECT COUNT(*) FROM User_Account WHERE `role` = 'Student'", 'icon' => 'bi-mortarboard', 'tile' => 'success', 'link' => 'User_Account'],
            ['label' => 'حسابات هيئة تدريس', 'sql' => "SELECT COUNT(*) FROM User_Account WHERE `role` = 'Doctor'", 'icon' => 'bi-person-video3', 'tile' => 'info', 'link' => 'User_Account'],
            ['label' => 'حسابات إدارية', 'sql' => "SELECT COUNT(*) FROM User_Account WHERE `role` = 'Admin'", 'icon' => 'bi-shield-check', 'tile' => 'warning', 'link' => 'User_Account'],
        ],
        'charts' => [
            ['title' => 'الحسابات حسب الدور', 'type' => 'doughnut',
             'sql' => 'SELECT `role` AS label, COUNT(*) AS v FROM User_Account GROUP BY `role`'],
        ],
        'recent' => ['title' => 'الحسابات', 'table' => 'User_Account',
            'sql' => "SELECT account_id, username, `role`, student_id, employee_id FROM User_Account ORDER BY account_id",
            'cols' => ['account_id' => '#', 'username' => 'اسم المستخدم', 'role' => 'الدور', 'student_id' => 'طالب', 'employee_id' => 'موظف']],
    ],
];

function group_of_table(string $t): ?string {
    global $GROUPS;
    foreach ($GROUPS as $k => $g) { if (in_array($t, $g['tables'], true)) { return $k; } }
    return null;
}
function all_group_tables(): array {
    global $GROUPS;
    $out = [];
    foreach ($GROUPS as $k => $g) { foreach ($g['tables'] as $t) { $out[$t] = $k; } }
    return $out;
}
