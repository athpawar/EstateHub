<?php require_once __DIR__.'/includes/header.php'; ?>
<?php
$city = trim($_GET['city'] ?? '');
$type = trim($_GET['type'] ?? '');
$min = trim($_GET['min'] ?? '');
$max = trim($_GET['max'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 12;
$offset = ($page-1)*$limit;
$conds = [];
$params = [];
$types = '';
if ($city !== '') { $conds[] = 'city LIKE ?'; $params[] = "%$city%"; $types .= 's'; }
if ($type !== '') { $conds[] = 'property_type=?'; $params[] = $type; $types .= 's'; }
if ($min !== '' && is_numeric($min)) { $conds[] = 'main_price>=?'; $params[] = (float)$min; $types .= 'd'; }
if ($max !== '' && is_numeric($max)) { $conds[] = 'main_price<=?'; $params[] = (float)$max; $types .= 'd'; }
$conds[] = 'status=?'; $params[] = 'for_sale'; $types .= 's';
$where = implode(' AND ', $conds);
// Get total count first
$countSql = 'SELECT COUNT(*) as total FROM properties WHERE '.$where;
$countStmt = db()->prepare($countSql);
if ($types !== '') { $countStmt->bind_param($types, ...$params); }
$countStmt->execute();
$countRes = $countStmt->get_result();
$total = ($countRes && ($row=$countRes->fetch_assoc())) ? (int)$row['total'] : 0;

// Get paginated results
$sql = 'SELECT id,title,city,image_main,main_price,token_amount FROM properties WHERE '.$where.' ORDER BY created_at DESC LIMIT ? OFFSET ?';
$stmt = db()->prepare($sql);
$types2 = $types.'ii';
$params2 = $params; $params2[] = $limit; $params2[] = $offset;
$stmt->bind_param($types2, ...$params2);
$stmt->execute();
$res = $stmt->get_result();
$items = $res->fetch_all(MYSQLI_ASSOC);
$pages = max(1, (int)ceil($total/$limit));
?>
<section class="max-w-7xl mx-auto px-4 py-10">
  <h1 class="text-3xl font-bold mb-6">Properties</h1>
  <form method="get" class="grid sm:grid-cols-2 lg:grid-cols-5 gap-3 mb-6 bg-slate-800/60 p-4 rounded-xl">
    <input name="city" value="<?php echo e($city); ?>" placeholder="City" class="px-3 py-2 rounded bg-slate-700" />
    <select name="type" class="px-3 py-2 rounded bg-slate-700">
      <option value="">Type</option>
      <?php foreach(['flat','villa','plot','apartment'] as $opt){ ?>
        <option value="<?php echo $opt; ?>" <?php echo $type===$opt?'selected':''; ?>><?php echo $opt; ?></option>
      <?php } ?>
    </select>
    <input name="min" value="<?php echo e($min); ?>" placeholder="Min price" class="px-3 py-2 rounded bg-slate-700" />
    <input name="max" value="<?php echo e($max); ?>" placeholder="Max price" class="px-3 py-2 rounded bg-slate-700" />
    <button class="px-4 py-2 rounded bg-indigo-600 hover:scale-105 transition">Filter</button>
  </form>
  <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
    <?php foreach ($items as $p) { $token = compute_token_amount($p); ?>
    <a href="/EstateHub/property.php?id=<?php echo (int)$p['id']; ?>" class="group block rounded-2xl overflow-hidden bg-slate-800 border border-slate-700 hover:-translate-y-2 hover:rotate-1 hover:shadow-2xl transition duration-500">
      <div class="h-40 bg-center bg-cover" style="background-image:url('<?php echo e($p['image_main']); ?>')"></div>
      <div class="p-4 space-y-2">
        <div class="text-lg font-semibold"><?php echo e($p['title']); ?></div>
        <div class="text-slate-300"><?php echo e($p['city']); ?></div>
        <?php if (!is_logged_in()) { ?>
        <div class="relative mt-2">
          <div class="text-transparent select-none">₹<?php echo number_format((float)$p['main_price'],2); ?> • Token ₹<?php echo number_format($token,2); ?></div>
          <div class="absolute inset-0 flex items-center justify-center bg-slate-900/60 backdrop-blur-md text-sm">Login to view price & token amount</div>
        </div>
        <?php } else { ?>
        <div class="mt-2">₹<?php echo number_format((float)$p['main_price'],2); ?> • Token ₹<?php echo number_format($token,2); ?></div>
        <?php } ?>
      </div>
    </a>
    <?php } ?>
  </div>
  <div class="flex items-center justify-center gap-2 mt-8">
    <?php for($i=1;$i<=$pages;$i++){ ?>
      <a href="?<?php echo http_build_query(['city'=>$city,'type'=>$type,'min'=>$min,'max'=>$max,'page'=>$i]); ?>" class="px-3 py-2 rounded <?php echo $i===$page?'bg-indigo-600':'bg-slate-700'; ?>"><?php echo $i; ?></a>
    <?php } ?>
  </div>
</section>
<?php require_once __DIR__.'/includes/footer.php'; ?>
