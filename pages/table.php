<?php
/**
 * الملف: table.php
 * الوظيفة: مستعرض أي جدول: عرض، بحث، إضافة، تعديل، حذف، وتصدير CSV.
 * الجداول: أي جدول من جداول المشروع (يُحدَّد بالمعامل ?t=).
 */
// مستعرض وبيانات أي جدول: عرض، بحث، إضافة، تعديل، حذف، تصدير
$t = (string)($_GET['t'] ?? '');
$map = all_group_tables();
if (!isset($map[$t]) || !preg_match('/^[A-Za-z_][A-Za-z0-9_]*$/', $t)) {
    http_response_code(404);
    page_start('جدول غير معروف', '', ['غير موجود' => null]);
    echo '<div class="card"><div class="card-body">الجدول المطلوب غير موجود. <a href="index.php">العودة</a></div></div>';
    page_end();
    return;
}
$gk = $map[$t];
$g  = $GROUPS[$gk];

function tbl_meta(string $t): array {
    $cols = all("SELECT COLUMN_NAME, DATA_TYPE, COLUMN_TYPE, IS_NULLABLE, COLUMN_KEY, EXTRA, COLUMN_DEFAULT
                 FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?
                 ORDER BY ORDINAL_POSITION", [$t]);
    $fks = [];
    foreach (all("SELECT COLUMN_NAME, REFERENCED_TABLE_NAME, REFERENCED_COLUMN_NAME
                  FROM information_schema.KEY_COLUMN_USAGE
                  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? AND REFERENCED_TABLE_NAME IS NOT NULL", [$t]) as $f) {
        $fks[$f['COLUMN_NAME']] = $f;
    }
    $pk = [];
    foreach ($cols as $c) { if ($c['COLUMN_KEY'] === 'PRI') { $pk[] = $c['COLUMN_NAME']; } }
    return ['cols' => $cols, 'fks' => $fks, 'pk' => $pk];
}

function label_col(string $table): string {
    static $cache = [];
    if (isset($cache[$table])) { return $cache[$table]; }
    $names = array_column(all("SELECT COLUMN_NAME FROM information_schema.COLUMNS
        WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ?
          AND DATA_TYPE IN ('varchar','char','text','tinytext','mediumtext')
        ORDER BY ORDINAL_POSITION", [$table]), 'COLUMN_NAME');
    $pref = ['name', 'title', 'username', 'room_number', 'description', 'label', 'code'];
    foreach ($pref as $p) {
        foreach ($names as $n) { if (strtolower($n) === $p) { $cache[$table] = $n; return $n; } }
    }
    if ($names) { $cache[$table] = $names[0]; return $names[0]; }
    $first = val("SELECT COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = ? ORDER BY ORDINAL_POSITION LIMIT 1", [$table]);
    $cache[$table] = (string)$first;
    return $cache[$table];
}

$meta = tbl_meta($t);
$cols = $meta['cols'];
$fks  = $meta['fks'];
$pk   = $meta['pk'];
$textCols = [];
foreach ($cols as $c) {
    if (in_array($c['DATA_TYPE'], ['varchar', 'char', 'text', 'tinytext', 'mediumtext'], true)) { $textCols[] = $c['COLUMN_NAME']; }
}

$action = (string)($_GET['action'] ?? 'list');

// ---------- حفظ ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['do'] ?? '') === 'save') {
    $data = $_POST['d'] ?? [];
    $isEdit = !empty($_POST['is_edit']);
    try {
        if ($isEdit) {
            $set = []; $vals = [];
            foreach ($cols as $c) {
                $cn = $c['COLUMN_NAME'];
                if (in_array($cn, $pk, true)) { continue; }
                if (!array_key_exists($cn, $data)) { continue; }
                $v = $data[$cn];
                $set[] = "`$cn` = ?";
                $vals[] = ($v === '') ? null : $v;
            }
            if (!$set) { throw new RuntimeException('لا توجد حقول للتعديل'); }
            $where = []; foreach ($pk as $k) { $where[] = "`$k` = ?"; $vals[] = $_POST['pk'][$k] ?? null; }
            q('UPDATE `' . $t . '` SET ' . implode(', ', $set) . ' WHERE ' . implode(' AND ', $where), $vals);
            flash('تم تحديث السجل في ' . $t, 'ok');
        } else {
            $names = []; $ph = []; $vals = [];
            foreach ($cols as $c) {
                $cn = $c['COLUMN_NAME'];
                if (strpos((string)$c['EXTRA'], 'auto_increment') !== false) { continue; }
                if (!array_key_exists($cn, $data)) { continue; }
                $v = $data[$cn];
                if ($v === '' && $c['IS_NULLABLE'] === 'YES') { $v = null; }
                if ($v === '' && $c['IS_NULLABLE'] === 'NO') { continue; }
                $names[] = "`$cn`"; $ph[] = '?'; $vals[] = $v;
            }
            if (!$names) { throw new RuntimeException('لا توجد حقول للحفظ'); }
            q('INSERT INTO `' . $t . '` (' . implode(', ', $names) . ') VALUES (' . implode(', ', $ph) . ')', $vals);
            flash('تمت إضافة سجل جديد إلى ' . $t, 'ok');
        }
        header('Location: index.php?p=table&t=' . urlencode($t));
        exit;
    } catch (Throwable $ex) {
        flash('لم يتم الحفظ: ' . $ex->getMessage(), 'err');
        header('Location: index.php?p=table&t=' . urlencode($t) . '&action=' . ($isEdit ? 'edit' : 'new'));
        exit;
    }
}

// ---------- حذف ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['do'] ?? '') === 'delete') {
    try {
        $where = []; $vals = [];
        foreach ($pk as $k) { $where[] = "`$k` = ?"; $vals[] = $_POST['pk'][$k] ?? null; }
        q('DELETE FROM `' . $t . '` WHERE ' . implode(' AND ', $where), $vals);
        flash('تم حذف السجل من ' . $t, 'ok');
    } catch (Throwable $ex) {
        flash('لم يتم الحذف: ' . $ex->getMessage(), 'err');
    }
    header('Location: index.php?p=table&t=' . urlencode($t));
    exit;
}

// ---------- تصدير CSV ----------
if ($action === 'csv') {
    $rows = all('SELECT * FROM `' . $t . '`');
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $t . '.csv"');
    echo "\xEF\xBB\xBF";
    $out = fopen('php://output', 'w');
    if ($rows) { fputcsv($out, array_keys($rows[0])); }
    foreach ($rows as $r) { fputcsv($out, array_values($r)); }
    fclose($out);
    exit;
}

$crumbs = [$g['title'] => 'index.php?p=group&g=' . urlencode($gk), $t => null];

// ---------- نموذج إضافة / تعديل ----------
if ($action === 'new' || $action === 'edit') {
    $row = [];
    if ($action === 'edit') {
        $where = []; $vals = [];
        foreach ($pk as $k) { $where[] = "`$k` = ?"; $vals[] = $_GET['k_' . $k] ?? null; }
        $row = one('SELECT * FROM `' . $t . '` WHERE ' . implode(' AND ', $where), $vals);
        if (!$row) {
            page_start($t, $gk, $crumbs, 'السجل غير موجود');
            echo '<div class="card"><div class="card-body">السجل المطلوب غير موجود. <a href="index.php?p=table&t=' . e($t) . '">رجوع</a></div></div>';
            page_end(); return;
        }
    }
    page_start(($action === 'new' ? 'إضافة سجل — ' : 'تعديل سجل — ') . $t, $gk, $crumbs, 'المجموعة: ' . $g['title']);
    ?>
    <div class="card">
      <div class="card-header">
        <h2 class="card-title"><i class="bi bi-pencil-square"></i> <?= $action === 'new' ? 'سجل جديد' : 'تعديل السجل' ?></h2>
        <a href="index.php?p=table&t=<?= e(urlencode($t)) ?>" class="btn btn-sm btn-outline-primary">رجوع للجدول</a>
      </div>
      <form method="post" action="index.php?p=table&t=<?= e(urlencode($t)) ?>">
        <div class="card-body">
          <input type="hidden" name="do" value="save">
          <input type="hidden" name="is_edit" value="<?= $action === 'edit' ? '1' : '0' ?>">
          <?php foreach ($pk as $k) { if ($action === 'edit') { echo '<input type="hidden" name="pk[' . e($k) . ']" value="' . e((string)($row[$k] ?? '')) . '">'; } } ?>
          <div class="form-grid">
          <?php
          foreach ($cols as $c) {
              $cn = $c['COLUMN_NAME'];
              $dt = $c['DATA_TYPE'];
              $isPk = in_array($cn, $pk, true);
              $auto = strpos((string)$c['EXTRA'], 'auto_increment') !== false;
              $val0 = (string)($row[$cn] ?? '');
              if ($val0 === '') {
                  $def = $c['COLUMN_DEFAULT'];
                  if ($def !== null && strtoupper((string)$def) !== 'NULL') { $val0 = (string)$def; }
              }
              $req  = ($c['IS_NULLABLE'] === 'NO' && !$isPk && $c['COLUMN_DEFAULT'] === null) ? ' <span class="req">*</span>' : '';
              $readonly = ($isPk || $auto) ? ' readonly' : '';
              $full = (in_array($dt, ['text', 'tinytext', 'mediumtext'], true)) ? ' full' : '';
              echo '<div class="' . trim($full) . '">';
              echo '<label class="form-label" for="f_' . e($cn) . '">' . e($cn) . $req;
              echo ' <span class="form-text" style="display:inline">(' . e($dt) . ')</span></label>';
              if (isset($fks[$cn])) {
                  $refT = $fks[$cn]['REFERENCED_TABLE_NAME'];
                  $refC = $fks[$cn]['REFERENCED_COLUMN_NAME'];
                  $lc = label_col($refT);
                  $opts = [];
                  try { $opts = all('SELECT `' . $refC . '` AS id, `' . $lc . '` AS lab FROM `' . $refT . '` ORDER BY `' . $lc . '`'); } catch (Throwable $ex) { }
                  echo '<select class="form-select" id="f_' . e($cn) . '" name="d[' . e($cn) . '"]">';
                  echo '<option value="">— بدون —</option>';
                  foreach ($opts as $o) {
                      $sel = ((string)$o['id'] === $val0) ? ' selected' : '';
                      echo '<option value="' . e((string)$o['id']) . '"' . $sel . '>' . e((string)$o['id'] . ' — ' . (string)$o['lab']) . '</option>';
                  }
                  echo '</select>';
              } elseif ($dt === 'enum' || $dt === 'set') {
                  preg_match_all("/'((?:[^'\\\\]|\\\\.)*)'/", $c['COLUMN_TYPE'], $m);
                  echo '<select class="form-select" id="f_' . e($cn) . '" name="d[' . e($cn) . '"]>';
                  if ($c['IS_NULLABLE'] === 'YES') { echo '<option value="">— بدون —</option>'; }
                  foreach (($m[1] ?? []) as $o) {
                      $sel = ((string)$o === $val0) ? ' selected' : '';
                      echo '<option value="' . e($o) . '"' . $sel . '>' . e($o) . '</option>';
                  }
                  echo '</select>';
              } elseif (in_array($dt, ['text', 'tinytext', 'mediumtext'], true)) {
                  echo '<textarea class="form-control" rows="3" id="f_' . e($cn) . '" name="d[' . e($cn) . '"]' . $readonly . '>' . e($val0) . '</textarea>';
              } else {
                  $type = 'text';
                  $extra = '';
                  if (in_array($dt, ['int', 'bigint', 'smallint', 'tinyint', 'mediumint'], true)) { $type = 'number'; $extra = ' step="1"'; }
                  elseif (in_array($dt, ['decimal', 'float', 'double'], true)) { $type = 'number'; $extra = ' step="0.01"'; }
                  elseif ($dt === 'date') { $type = 'date'; }
                  elseif ($dt === 'time') { $type = 'time'; }
                  elseif (in_array($dt, ['datetime', 'timestamp'], true)) { $type = 'datetime-local'; $val0 = $val0 ? str_replace(' ', 'T', substr($val0, 0, 16)) : ''; }
                  elseif ($dt === 'year') { $type = 'number'; $extra = ' step="1" min="1901" max="2155"'; }
                  echo '<input class="form-control" type="' . $type . '"' . $extra . ' id="f_' . e($cn) . '" name="d[' . e($cn) . ']" value="' . e($val0) . '"' . $readonly . '>';
              }
              echo '</div>';
          }
          ?>
          </div>
        </div>
        <div class="card-footer">
          <button class="btn btn-primary" type="submit"><i class="bi bi-check2"></i> حفظ</button>
          <a class="btn btn-outline-primary" href="index.php?p=table&t=<?= e(urlencode($t)) ?>">إلغاء</a>
        </div>
      </form>
    </div>
    <?php
    page_end();
    return;
}

// ---------- القائمة ----------
$search = trim((string)($_GET['q'] ?? ''));
$sort = (string)($_GET['sort'] ?? '');
$dir  = (strtolower((string)($_GET['dir'] ?? 'desc')) === 'asc') ? 'ASC' : 'DESC';
$page = max(1, (int)($_GET['pg'] ?? 1));
$per  = 20;

$selects = ['t.*'];
$joins = '';
$i = 0;
foreach ($fks as $col => $fk) {
    $i++;
    $lc = label_col($fk['REFERENCED_TABLE_NAME']);
    $alias = 'j' . $i;
    $selects[] = $alias . '.`' . $lc . '` AS `__fk' . $i . '`';
    $joins .= ' LEFT JOIN `' . $fk['REFERENCED_TABLE_NAME'] . '` ' . $alias
            . ' ON ' . $alias . '.`' . $fk['REFERENCED_COLUMN_NAME'] . '` = t.`' . $col . '`';
}
$where = ''; $params = [];
if ($search !== '' && $textCols) {
    $parts = [];
    foreach ($textCols as $tc) { $parts[] = 't.`' . $tc . '` LIKE ?'; $params[] = '%' . $search . '%'; }
    $where = ' WHERE (' . implode(' OR ', $parts) . ')';
}
$orderCol = $pk[0] ?? ($cols[0]['COLUMN_NAME'] ?? '');
if ($sort !== '' ) {
    foreach ($cols as $c) { if ($c['COLUMN_NAME'] === $sort) { $orderCol = $sort; } }
}
$orderSql = $orderCol ? ' ORDER BY t.`' . $orderCol . '` ' . $dir : '';
$total = 0;
try { $total = (int)val('SELECT COUNT(*) FROM `' . $t . '` t' . $joins . $where, $params); } catch (Throwable $ex) { }
$pages = max(1, (int)ceil($total / $per));
$page = min($page, $pages);
$rows = [];
try {
    $rows = all('SELECT ' . implode(', ', $selects) . ' FROM `' . $t . '` t' . $joins . $where . $orderSql
        . ' LIMIT ' . $per . ' OFFSET ' . (($page - 1) * $per), $params);
} catch (Throwable $ex) { }

page_start($t, $gk, $crumbs, 'المجموعة: ' . $g['title'] . ' — ' . num($total) . ' سجل');
?>
<div class="card">
  <div class="card-header">
    <h2 class="card-title"><i class="bi bi-table"></i> <?= e($t) ?></h2>
    <div class="filters">
      <form method="get" action="index.php" class="d-flex gap-1">
        <input type="hidden" name="p" value="table">
        <input type="hidden" name="t" value="<?= e($t) ?>">
        <input class="form-control form-control-sm" type="search" name="q" value="<?= e($search) ?>" placeholder="بحث...">
        <button class="btn btn-sm btn-outline-primary" type="submit"><i class="bi bi-search"></i></button>
      </form>
      <a class="btn btn-sm btn-outline-primary" href="index.php?p=table&t=<?= e(urlencode($t)) ?>&action=csv"><i class="bi bi-download"></i> CSV</a>
      <a class="btn btn-sm btn-primary" href="index.php?p=table&t=<?= e(urlencode($t)) ?>&action=new"><i class="bi bi-plus-lg"></i> إضافة</a>
    </div>
  </div>
  <div class="card-body p-0">
    <div class="tbl-wrap">
    <?php if (!$rows): ?>
      <div class="empty">لا توجد سجلات<?= $search !== '' ? ' مطابقة للبحث' : '' ?></div>
    <?php else: ?>
      <table class="tbl">
        <thead><tr>
          <?php
          foreach ($cols as $c) {
              $cn = $c['COLUMN_NAME'];
              $nextDir = ($sort === $cn && $dir === 'ASC') ? 'desc' : 'asc';
              echo '<th><a href="index.php?p=table&t=' . e(urlencode($t)) . '&q=' . e(urlencode($search)) . '&sort=' . e(urlencode($cn)) . '&dir=' . $nextDir . '" style="color:inherit">' . e($cn) . '</a></th>';
          }
          echo '<th>إجراءات</th></tr></thead><tbody>';
          $fkIndex = [];
          $i = 0;
          foreach ($fks as $col => $fk) { $i++; $fkIndex[$col] = '__fk' . $i; }
          foreach ($rows as $r) {
              echo '<tr>';
              foreach ($cols as $c) {
                  $cn = $c['COLUMN_NAME'];
                  $v = $r[$cn] ?? null;
                  if (isset($fkIndex[$cn])) {
                      $lab = $r[$fkIndex[$cn]] ?? null;
                      $v = ($lab !== null && $lab !== '') ? $lab . ' (' . (string)$v . ')' : $v;
                  }
                  if (is_numeric($v) && in_array($c['DATA_TYPE'], ['decimal', 'float', 'double'], true)) { $v = number_format((float)$v, 2, '.', ','); }
                  echo '<td>' . e($v === null || $v === '' ? '—' : (string)$v) . '</td>';
              }
              $qs = [];
              foreach ($pk as $k) { $qs[] = 'k_' . $k . '=' . urlencode((string)($r[$k] ?? '')); }
              $editUrl = 'index.php?p=table&t=' . urlencode($t) . '&action=edit&' . implode('&', $qs);
              echo '<td class="acts"><a class="btn btn-sm btn-outline-primary" href="' . e($editUrl) . '"><i class="bi bi-pencil"></i></a>';
              echo '<form method="post" action="index.php?p=table&t=' . e(urlencode($t)) . '" style="display:inline">';
              echo '<input type="hidden" name="do" value="delete">';
              foreach ($pk as $k) { echo '<input type="hidden" name="pk[' . e($k) . ']" value="' . e((string)($r[$k] ?? '')) . '">'; }
              echo '<button class="btn btn-sm btn-outline-danger" type="submit" data-confirm="تأكيد حذف هذا السجل من ' . e($t) . '؟"><i class="bi bi-trash"></i></button>';
              echo '</form></td></tr>';
          }
          echo '</tbody></table>';
          ?>
    <?php endif; ?>
    </div>
  </div>
  <div class="pager">
    <span class="hint">صفحة <?= num($page) ?> من <?= num($pages) ?> — <?= num($total) ?> سجل</span>
    <div class="ms-auto d-flex gap-1">
      <?php
      $baseQ = 'index.php?p=table&t=' . urlencode($t) . '&q=' . urlencode($search) . '&sort=' . urlencode($sort) . '&dir=' . strtolower($dir);
      if ($page > 1) { echo '<a class="btn btn-sm btn-outline-primary" href="' . e($baseQ . '&pg=' . ($page - 1)) . '">السابق</a>'; }
      for ($pp = max(1, $page - 2); $pp <= min($pages, $page + 2); $pp++) {
          $cls = ($pp === $page) ? 'btn btn-sm btn-primary cur' : 'btn btn-sm btn-outline-primary';
          echo '<a class="' . $cls . '" href="' . e($baseQ . '&pg=' . $pp) . '">' . $pp . '</a>';
      }
      if ($page < $pages) { echo '<a class="btn btn-sm btn-outline-primary" href="' . e($baseQ . '&pg=' . ($page + 1)) . '">التالي</a>'; }
      ?>
    </div>
  </div>
</div>
<?php page_end();
