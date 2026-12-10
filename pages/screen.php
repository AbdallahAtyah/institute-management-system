<?php
/**
 * الملف: screen.php
 * الوظيفة: الشاشات الجاهزة بتبويبات: المالية، المكتبة والكافيتريا، الموظفون وهيئة التدريس (عرض/إضافة/حذف).
 * الجداول: Financial_Transaction, Library, Librarian, Library_Room, Book, Book_Loan, Cafeteria, Food_Drink, Employee, Doctor, Teaching_Assistant, Administrative, HR, Security, Dean, Department.
 */
// شاشات المشروع: الشاشات الجاهزة من ملفات المشروع الأصلي، موصولة بقاعدة البيانات الحقيقية
$s = (string)($_GET['s'] ?? '');
$tabKey = (string)($_GET['tab'] ?? '');

$SCREENS = [
    'financial' => [
        'title' => 'المالية',
        'desc'  => 'الرسوم والغرامات والمرتجعات — شاشة المالية من ملف financial.html',
        'icon'  => 'bi-cash-coin',
        'group' => 'finance',
    ],
    'library' => [
        'title' => 'المكتبة والكافيتريا',
        'desc'  => 'شاشة المكتبة والكافيتريا بتابات، من مشروع library_cafeteria_project',
        'icon'  => 'bi-book',
        'group' => 'library',
    ],
    'employees' => [
        'title' => 'الموظفون وهيئة التدريس',
        'desc'  => 'شاشة الموظفين بتابات لكل نوع، من مشروع Institute_API',
        'icon'  => 'bi-people',
        'group' => 'staff',
    ],
];

if (!isset($SCREENS[$s])) {
    http_response_code(404);
    page_start('شاشة غير معروفة', '', ['غير موجود' => null]);
    echo '<div class="card"><div class="card-body">الشاشة المطلوبة غير موجودة. <a href="index.php">العودة</a></div></div>';
    page_end();
    return;
}
$SC = $SCREENS[$s];

// ---------------------------------------------------------------- التبويبات
function screen_tabs_financial(): array {
    return [[
        'key'   => 'txn',
        'label' => 'العمليات المالية',
        'table' => 'Financial_Transaction',
        'pk'    => 'txn_id',
        'list'  => "SELECT t.txn_id, t.description, t.type, t.amount, t.txn_date,
                           e.name AS emp, s.name AS student
                    FROM Financial_Transaction t
                    LEFT JOIN Employee e ON e.employee_id = t.employee_id
                    LEFT JOIN Student s ON s.student_id = t.student_id
                    ORDER BY t.txn_date DESC, t.txn_id DESC LIMIT 60",
        'cols'  => ['txn_id' => '#', 'description' => 'البيان', 'type' => 'النوع', 'amount' => 'المبلغ',
                    'txn_date' => 'التاريخ', 'emp' => 'الموظف', 'student' => 'الطالب'],
        'form'  => [
            ['col' => 'type', 'label' => 'نوع العملية', 'options' => ['رسوم', 'غرامة', 'مرتجع'], 'req' => 1],
            ['col' => 'amount', 'label' => 'المبلغ (ج.م)', 'type' => 'number', 'req' => 1],
            ['col' => 'txn_date', 'label' => 'التاريخ', 'type' => 'date', 'req' => 1],
            ['col' => 'description', 'label' => 'البيان'],
            ['col' => 'employee_id', 'label' => 'الموظف المسؤول', 'fk' => ['Employee', 'employee_id', 'name']],
            ['col' => 'student_id', 'label' => 'الطالب', 'fk' => ['Student', 'student_id', 'name']],
        ],
        'tags' => ['type' => ['رسوم' => 'tag-fees', 'غرامة' => 'tag-fine', 'مرتجع' => 'tag-refund']],
    ]];
}

function screen_tabs_library(): array {
    return [
        [
            'key' => 'library', 'label' => 'المكتبة', 'table' => 'Library', 'pk' => 'library_id',
            'list' => 'SELECT library_id, name, location, capacity FROM Library ORDER BY library_id',
            'cols' => ['library_id' => '#', 'name' => 'الاسم', 'location' => 'الموقع', 'capacity' => 'السعة'],
            'form' => [
                ['col' => 'name', 'label' => 'اسم المكتبة', 'req' => 1],
                ['col' => 'location', 'label' => 'الموقع'],
                ['col' => 'capacity', 'label' => 'السعة', 'type' => 'number'],
            ],
        ],
        [
            'key' => 'librarians', 'label' => 'أمناء المكتبة', 'table' => 'Librarian', 'pk' => 'librarian_id',
            'list' => 'SELECT l.librarian_id, l.name, l.shift, l.phone, lib.name AS library
                       FROM Librarian l LEFT JOIN Library lib ON lib.library_id = l.library_id ORDER BY l.librarian_id',
            'cols' => ['librarian_id' => '#', 'name' => 'الاسم', 'shift' => 'الوردية', 'phone' => 'الهاتف', 'library' => 'المكتبة'],
            'form' => [
                ['col' => 'name', 'label' => 'الاسم', 'req' => 1],
                ['col' => 'shift', 'label' => 'الوردية', 'options' => ['صباحي', 'مسائي', 'ليلي']],
                ['col' => 'phone', 'label' => 'الهاتف'],
                ['col' => 'library_id', 'label' => 'المكتبة', 'fk' => ['Library', 'library_id', 'name']],
            ],
        ],
        [
            'key' => 'rooms', 'label' => 'قاعات المكتبة', 'table' => 'Library_Room', 'pk' => 'room_id',
            'list' => 'SELECT r.room_id, r.room_no, r.capacity, r.room_type, lib.name AS library
                       FROM Library_Room r LEFT JOIN Library lib ON lib.library_id = r.library_id ORDER BY r.room_id',
            'cols' => ['room_id' => '#', 'room_no' => 'رقم القاعة', 'capacity' => 'السعة', 'room_type' => 'النوع', 'library' => 'المكتبة'],
            'form' => [
                ['col' => 'room_no', 'label' => 'رقم القاعة', 'req' => 1],
                ['col' => 'capacity', 'label' => 'السعة', 'type' => 'number'],
                ['col' => 'room_type', 'label' => 'النوع', 'options' => ['مذاكرة', 'كمبيوتر', 'اجتماعات', 'قراءة']],
                ['col' => 'library_id', 'label' => 'المكتبة', 'fk' => ['Library', 'library_id', 'name']],
            ],
        ],
        [
            'key' => 'books', 'label' => 'الكتب', 'table' => 'Book', 'pk' => 'book_id',
            'list' => 'SELECT book_id, title, author, isbn, category, copies, available FROM Book ORDER BY book_id',
            'cols' => ['book_id' => '#', 'title' => 'العنوان', 'author' => 'المؤلف', 'isbn' => 'ISBN',
                       'category' => 'التصنيف', 'copies' => 'النسخ', 'available' => 'المتاح'],
            'form' => [
                ['col' => 'title', 'label' => 'العنوان', 'req' => 1],
                ['col' => 'author', 'label' => 'المؤلف'],
                ['col' => 'isbn', 'label' => 'ISBN'],
                ['col' => 'category', 'label' => 'التصنيف'],
                ['col' => 'copies', 'label' => 'عدد النسخ', 'type' => 'number'],
                ['col' => 'available', 'label' => 'المتاح', 'type' => 'number'],
                ['col' => 'library_id', 'label' => 'المكتبة', 'fk' => ['Library', 'library_id', 'name']],
            ],
        ],
        [
            'key' => 'loans', 'label' => 'الإعارة', 'table' => 'Book_Loan', 'pk' => 'loan_id',
            'list' => 'SELECT l.loan_id, b.title AS book, s.name AS student, l.loaned_at, l.due_at, l.returned_at
                       FROM Book_Loan l LEFT JOIN Book b ON b.book_id = l.book_id
                       LEFT JOIN Student s ON s.student_id = l.student_id ORDER BY l.loan_id DESC',
            'cols' => ['loan_id' => '#', 'book' => 'الكتاب', 'student' => 'الطالب', 'loaned_at' => 'الإعارة',
                       'due_at' => 'الاستحقاق', 'returned_at' => 'الإرجاع'],
            'form' => [
                ['col' => 'book_id', 'label' => 'الكتاب', 'fk' => ['Book', 'book_id', 'title'], 'req' => 1],
                ['col' => 'student_id', 'label' => 'الطالب', 'fk' => ['Student', 'student_id', 'name'], 'req' => 1],
                ['col' => 'loaned_at', 'label' => 'تاريخ الإعارة', 'type' => 'date'],
                ['col' => 'due_at', 'label' => 'تاريخ الاستحقاق', 'type' => 'date'],
                ['col' => 'returned_at', 'label' => 'تاريخ الإرجاع', 'type' => 'date'],
            ],
        ],
        [
            'key' => 'cafeteria', 'label' => 'الكافيتريا', 'table' => 'Cafeteria', 'pk' => 'cafeteria_id',
            'list' => 'SELECT cafeteria_id, name, location, working_hours FROM Cafeteria ORDER BY cafeteria_id',
            'cols' => ['cafeteria_id' => '#', 'name' => 'الاسم', 'location' => 'الموقع', 'working_hours' => 'ساعات العمل'],
            'form' => [
                ['col' => 'name', 'label' => 'اسم الكافيتريا', 'req' => 1],
                ['col' => 'location', 'label' => 'الموقع'],
                ['col' => 'working_hours', 'label' => 'ساعات العمل'],
            ],
        ],
        [
            'key' => 'food', 'label' => 'المأكولات والمشروبات', 'table' => 'Food_Drink', 'pk' => 'food_id',
            'list' => 'SELECT f.food_id, f.name, f.price, f.item_type, c.name AS cafe
                       FROM Food_Drink f LEFT JOIN Cafeteria c ON c.cafeteria_id = f.cafeteria_id
                       ORDER BY f.price DESC',
            'cols' => ['food_id' => '#', 'name' => 'الصنف', 'price' => 'السعر', 'item_type' => 'النوع', 'cafe' => 'الكافيتريا'],
            'form' => [
                ['col' => 'name', 'label' => 'اسم الصنف', 'req' => 1],
                ['col' => 'price', 'label' => 'السعر', 'type' => 'number'],
                ['col' => 'item_type', 'label' => 'النوع', 'options' => ['مأكولات', 'مشروبات']],
                ['col' => 'cafeteria_id', 'label' => 'الكافيتريا', 'fk' => ['Cafeteria', 'cafeteria_id', 'name']],
            ],
        ],
    ];
}

function screen_tabs_employees(): array {
    return [
        [
            'key' => 'employees', 'label' => 'الموظفون', 'table' => 'Employee', 'pk' => 'employee_id',
            'list' => 'SELECT employee_id, name, job_title, phone, salary, hire_date FROM Employee ORDER BY employee_id DESC LIMIT 60',
            'cols' => ['employee_id' => '#', 'name' => 'الاسم', 'job_title' => 'الوظيفة', 'phone' => 'الهاتف',
                       'salary' => 'الراتب', 'hire_date' => 'تاريخ التعيين'],
            'form' => [
                ['col' => 'name', 'label' => 'الاسم', 'req' => 1],
                ['col' => 'job_title', 'label' => 'المسمى الوظيفي'],
                ['col' => 'phone', 'label' => 'الهاتف'],
                ['col' => 'email', 'label' => 'البريد الإلكتروني'],
                ['col' => 'salary', 'label' => 'الراتب', 'type' => 'number'],
                ['col' => 'hire_date', 'label' => 'تاريخ التعيين', 'type' => 'date'],
                ['col' => 'national_id', 'label' => 'الرقم القومي'],
            ],
        ],
        [
            'key' => 'doctors', 'label' => 'الأطباء', 'table' => 'Doctor', 'pk' => 'doctor_id',
            'list' => "SELECT d.doctor_id, e.name, a.specialization, d.academic_rank, dep.name AS dept
                       FROM Doctor d JOIN Academic a ON a.academic_id = d.doctor_id
                       JOIN Employee e ON e.employee_id = d.doctor_id
                       LEFT JOIN Department dep ON dep.dept_id = a.dept_id ORDER BY e.name",
            'cols' => ['doctor_id' => '#', 'name' => 'الاسم', 'specialization' => 'التخصص',
                       'academic_rank' => 'الدرجة', 'dept' => 'القسم'],
            'form' => [
                ['col' => 'doctor_id', 'label' => 'الأكاديمي', 'fk' => ['Academic', 'academic_id', 'specialization'], 'req' => 1],
                ['col' => 'academic_rank', 'label' => 'الدرجة العلمية', 'options' => ['Professor', 'Associate Professor', 'Lecturer']],
            ],
        ],
        [
            'key' => 'assistants', 'label' => 'المعيدون', 'table' => 'Teaching_Assistant', 'pk' => 'ta_id',
            'list' => "SELECT t.ta_id, e.name, t.graduation_year, e2.name AS supervisor
                       FROM Teaching_Assistant t JOIN Academic a ON a.academic_id = t.ta_id
                       JOIN Employee e ON e.employee_id = t.ta_id
                       LEFT JOIN Doctor d ON d.doctor_id = t.doctor_id
                       LEFT JOIN Employee e2 ON e2.employee_id = d.doctor_id ORDER BY e.name",
            'cols' => ['ta_id' => '#', 'name' => 'الاسم', 'graduation_year' => 'سنة التخرج', 'supervisor' => 'المشرف'],
            'form' => [
                ['col' => 'ta_id', 'label' => 'الأكاديمي', 'fk' => ['Academic', 'academic_id', 'specialization'], 'req' => 1],
                ['col' => 'graduation_year', 'label' => 'سنة التخرج', 'type' => 'number'],
                ['col' => 'doctor_id', 'label' => 'المشرف', 'fk' => ['Doctor', 'doctor_id', 'academic_rank']],
            ],
        ],
        [
            'key' => 'admins', 'label' => 'الإداريون', 'table' => 'Administrative', 'pk' => 'admin_id',
            'list' => "SELECT a.admin_id, e.name, a.office_name, e.job_title
                       FROM Administrative a JOIN Employee e ON e.employee_id = a.admin_id ORDER BY a.admin_id",
            'cols' => ['admin_id' => '#', 'name' => 'الاسم', 'office_name' => 'المكتب', 'job_title' => 'الوظيفة'],
            'form' => [
                ['col' => 'admin_id', 'label' => 'الموظف', 'fk' => ['Employee', 'employee_id', 'name'], 'req' => 1],
                ['col' => 'office_name', 'label' => 'اسم المكتب'],
                ['col' => 'description', 'label' => 'الوصف'],
            ],
        ],
        [
            'key' => 'hr', 'label' => 'الموارد البشرية', 'table' => 'HR', 'pk' => 'hr_id',
            'list' => "SELECT h.hr_id, e.name, h.section FROM HR h JOIN Employee e ON e.employee_id = h.hr_id ORDER BY h.hr_id",
            'cols' => ['hr_id' => '#', 'name' => 'الاسم', 'section' => 'القسم'],
            'form' => [
                ['col' => 'hr_id', 'label' => 'الموظف', 'fk' => ['Employee', 'employee_id', 'name'], 'req' => 1],
                ['col' => 'section', 'label' => 'القسم'],
            ],
        ],
        [
            'key' => 'security', 'label' => 'الأمن', 'table' => 'Security', 'pk' => 'security_id',
            'list' => "SELECT s.security_id, e.name, s.shift FROM Security s JOIN Employee e ON e.employee_id = s.security_id ORDER BY s.security_id",
            'cols' => ['security_id' => '#', 'name' => 'الاسم', 'shift' => 'الوردية'],
            'form' => [
                ['col' => 'security_id', 'label' => 'الموظف', 'fk' => ['Employee', 'employee_id', 'name'], 'req' => 1],
                ['col' => 'shift', 'label' => 'الوردية', 'options' => ['Morning', 'Evening', 'Night']],
            ],
        ],
        [
            'key' => 'deans', 'label' => 'العمداء', 'table' => 'Dean', 'pk' => 'dean_id',
            'list' => 'SELECT dean_id, name, section, email, phone FROM Dean ORDER BY dean_id',
            'cols' => ['dean_id' => '#', 'name' => 'الاسم', 'section' => 'القطاع', 'email' => 'البريد', 'phone' => 'الهاتف'],
            'form' => [
                ['col' => 'name', 'label' => 'الاسم', 'req' => 1],
                ['col' => 'section', 'label' => 'القطاع'],
                ['col' => 'email', 'label' => 'البريد الإلكتروني'],
                ['col' => 'phone', 'label' => 'الهاتف'],
                ['col' => 'appointment_date', 'label' => 'تاريخ بداية المنصب', 'type' => 'date'],
            ],
        ],
    ];
}

$TABS = ($s === 'financial') ? screen_tabs_financial()
      : (($s === 'library') ? screen_tabs_library() : screen_tabs_employees());

if ($tabKey === '') { $tabKey = $TABS[0]['key']; }
$TAB = null;
foreach ($TABS as $t) { if ($t['key'] === $tabKey) { $TAB = $t; } }
if ($TAB === null) { $TAB = $TABS[0]; }

$backUrl = 'index.php?p=screen&s=' . urlencode($s) . '&tab=' . urlencode($TAB['key']);

// ---------------------------------------------------------------- حفظ
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['do'] ?? '') === 'screen_save') {
    $names = []; $ph = []; $vals = []; $missing = [];
    foreach ($TAB['form'] as $f) {
        $col = $f['col'];
        $v = trim((string)($_POST['f'][$col] ?? ''));
        if ($v === '' && !empty($f['req'])) { $missing[] = $f['label']; }
        if ($v === '') { continue; }
        $names[] = '`' . $col . '`'; $ph[] = '?'; $vals[] = $v;
    }
    if ($missing) {
        flash('ناقص: ' . implode('، ', $missing), 'err');
    } else {
        try {
            if (!$names) { throw new RuntimeException('لا توجد بيانات'); }
            q('INSERT INTO `' . $TAB['table'] . '` (' . implode(', ', $names) . ') VALUES (' . implode(', ', $ph) . ')', $vals);
            flash('تمت الإضافة في ' . $TAB['table'], 'ok');
        } catch (Throwable $ex) {
            flash('لم تتم الإضافة: ' . $ex->getMessage(), 'err');
        }
    }
    header('Location: ' . $backUrl);
    exit;
}

// ---------------------------------------------------------------- حذف
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['do'] ?? '') === 'screen_delete') {
    try {
        q('DELETE FROM `' . $TAB['table'] . '` WHERE `' . $TAB['pk'] . '` = ?', [$_POST['pk'] ?? null]);
        flash('تم الحذف من ' . $TAB['table'], 'ok');
    } catch (Throwable $ex) {
        flash('لم يتم الحذف: ' . $ex->getMessage(), 'err');
    }
    header('Location: ' . $backUrl);
    exit;
}

page_start($SC['title'], $SC['group'], [$SC['title'] => null], $SC['desc']);

// ---------------------------------------------------------------- لمسة الشاشة المالية
if ($s === 'financial') {
    $kpis = [
        ['label' => 'إجمالي الرسوم', 'sql' => "SELECT COALESCE(SUM(amount),0) FROM Financial_Transaction WHERE type='رسوم'", 'icon' => 'bi-cash-stack', 'tile' => 'success', 'fmt' => 'money'],
        ['label' => 'إجمالي الغرامات', 'sql' => "SELECT COALESCE(SUM(amount),0) FROM Financial_Transaction WHERE type='غرامة'", 'icon' => 'bi-exclamation-triangle', 'tile' => 'warning', 'fmt' => 'money'],
        ['label' => 'إجمالي المرتجعات', 'sql' => "SELECT COALESCE(SUM(amount),0) FROM Financial_Transaction WHERE type='مرتجع'", 'icon' => 'bi-arrow-return-left', 'tile' => 'primary', 'fmt' => 'money'],
        ['label' => 'صافي التحصيل', 'sql' => "SELECT COALESCE(SUM(CASE WHEN type='مرتجع' THEN -amount ELSE amount END),0) FROM Financial_Transaction", 'icon' => 'bi-graph-up-arrow', 'tile' => 'info', 'fmt' => 'money'],
    ];
    kpi_grid($kpis);
    $monthly = all("SELECT DATE_FORMAT(txn_date,'%Y-%m') AS label,
                           SUM(CASE WHEN type='رسوم' THEN amount ELSE 0 END) AS v
                    FROM Financial_Transaction GROUP BY label ORDER BY label");
    echo '<div class="row g-3"><div class="col-lg-12">';
    chart_card('fin-monthly', 'الرسوم المحصّلة شهرياً', 'line', 'Financial_Transaction', 'chart-sm');
    add_chart('fin-monthly', 'line', $monthly, '#0ea5e9');
    echo '</div></div>';
}

// ---------------------------------------------------------------- التبويبات — بنفس شكل ملف المكتبة والكافيتريا
if (count($TABS) > 1) {
echo '<div class="tabs">';
foreach ($TABS as $t) {
    $cls = ($t['key'] === $TAB['key']) ? 'on' : '';
    echo '<a class="' . $cls . '" href="index.php?p=screen&s=' . e(urlencode($s)) . '&tab=' . e(urlencode($t['key'])) . '">' . e($t['label']) . '</a>';
}
echo '</div>';
}

// ---------------------------------------------------------------- نموذج الإضافة
echo '<div class="card"><div class="card-body">';
echo '<h3 class="screen-h3">' . e($TAB['table']) . ' — ' . e($TAB['label']) . '</h3>';
echo '<form method="post" action="' . e($backUrl) . '">';
echo '<input type="hidden" name="do" value="screen_save">';
echo '<div class="form-grid">';
foreach ($TAB['form'] as $f) {
    $col = $f['col'];
    $id = 'sf_' . e($col);
    echo '<div><label class="form-label" for="' . $id . '">' . e($f['label']) . (!empty($f['req']) ? ' <span class="req">*</span>' : '') . '</label>';
    if (isset($f['options'])) {
        echo '<select class="form-select" id="' . $id . '" name="f[' . e($col) . ']">';
        if (empty($f['req'])) { echo '<option value="">— بدون —</option>'; }
        foreach ($f['options'] as $o) { echo '<option value="' . e($o) . '">' . e($o) . '</option>'; }
        echo '</select>';
    } elseif (isset($f['fk'])) {
        [$ft, $fp, $fl] = $f['fk'];
        $opts = [];
        try { $opts = all('SELECT `' . $fp . '` AS id, `' . $fl . '` AS lab FROM `' . $ft . '` ORDER BY `' . $fl . '`'); } catch (Throwable $ex) { }
        echo '<select class="form-select" id="' . $id . '" name="f[' . e($col) . ']">';
        echo '<option value="">— بدون —</option>';
        foreach ($opts as $o) { echo '<option value="' . e((string)$o['id']) . '">' . e((string)$o['id'] . ' — ' . (string)$o['lab']) . '</option>'; }
        echo '</select>';
    } else {
        $type = $f['type'] ?? 'text';
        $extra = ($type === 'number') ? ' step="0.01"' : '';
        echo '<input class="form-control" type="' . e($type) . '"' . $extra . ' id="' . $id . '" name="f[' . e($col) . ']">';
    }
    echo '</div>';
}
echo '</div><div class="mt-3 d-flex gap-2">';
echo '<button class="btn btn-primary" type="submit"><i class="bi bi-plus-lg"></i> حفظ</button>';
echo '<a class="btn btn-outline-primary" href="index.php?p=table&t=' . e(urlencode($TAB['table'])) . '">فتح الجدول كامل</a>';
echo '</div></form></div></div>';

// ---------------------------------------------------------------- الجدول
$rows = [];
$err = '';
try { $rows = all($TAB['list']); } catch (Throwable $ex) { $err = $ex->getMessage(); }
echo '<div class="card mt-3"><div class="card-header"><h2 class="card-title"><i class="bi bi-table"></i> ' . e($TAB['label']) . '</h2>';
echo '<span class="hint">' . num(count($rows)) . ' سجل</span></div><div class="card-body p-0"><div class="tbl-wrap">';
if ($err !== '') {
    echo '<div class="alert alert-err m-3">' . e($err) . '</div>';
} elseif (!$rows) {
    echo '<div class="empty">مفيش بيانات لسه</div>';
} else {
    echo '<table class="tbl"><thead><tr>';
    foreach ($TAB['cols'] as $lab) { echo '<th>' . e($lab) . '</th>'; }
    echo '<th></th></tr></thead><tbody>';
    $tags = $TAB['tags'] ?? [];
    foreach ($rows as $r) {
        echo '<tr>';
        foreach (array_keys($TAB['cols']) as $k) {
            $v = $r[$k] ?? null;
            $cls = '';
            if (isset($tags[$k][(string)$v])) { $cls = ' class="tag ' . $tags[$k][(string)$v] . '"'; }
            if ($v === null || $v === '') { $v = '—'; }
            echo '<td><span' . $cls . '>' . e((string)$v) . '</span></td>';
        }
        echo '<td class="acts"><form method="post" action="' . e($backUrl) . '" style="display:inline">';
        echo '<input type="hidden" name="do" value="screen_delete">';
        echo '<input type="hidden" name="pk" value="' . e((string)($r[$TAB['pk']] ?? '')) . '">';
        echo '<button class="btn btn-sm btn-outline-danger" type="submit" data-confirm="تأكيد الحذف من ' . e($TAB['table']) . '؟"><i class="bi bi-trash"></i></button>';
        echo '</form></td></tr>';
    }
    echo '</tbody></table>';
}
echo '</div></div></div>';

page_end();
