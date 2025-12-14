<?php require_once __DIR__.'/../includes/header.php'; require_once __DIR__.'/../includes/auth.php'; require_admin(); ?>
<?php
$status = trim($_GET['status'] ?? '');
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = 20;
$offset = ($page-1)*$limit;

$conds = [];
$params = [];
$types = '';

if ($status !== '' && in_array($status, ['new', 'read', 'replied'])) {
    $conds[] = 'status = ?';
    $params[] = $status;
    $types .= 's';
}

// Check if contact_messages table exists, if not create it
$tableCheck = db()->query("SHOW TABLES LIKE 'contact_messages'");
if ($tableCheck->num_rows == 0) {
    db()->query("CREATE TABLE contact_messages (
        id INT PRIMARY KEY AUTO_INCREMENT,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        phone VARCHAR(15),
        subject VARCHAR(100) NOT NULL,
        message TEXT NOT NULL,
        status ENUM('new','read','replied') DEFAULT 'new',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    )");
}

$where = $conds ? 'WHERE ' . implode(' AND ', $conds) : '';
$sql = 'SELECT COUNT(*) as total FROM contact_messages ' . $where;
$countStmt = db()->prepare($sql);
if ($countStmt) {
    if ($types !== '') { $countStmt->bind_param($types, ...$params); }
    $countStmt->execute();
    $result = $countStmt->get_result();
    $total = $result ? $result->fetch_assoc()['total'] : 0;
} else {
    $total = 0;
}

$sql = 'SELECT * FROM contact_messages ' . $where . ' ORDER BY created_at DESC LIMIT ? OFFSET ?';
$stmt = db()->prepare($sql);
$messages = [];
if ($stmt) {
    $types2 = $types . 'ii';
    $params2 = $params;
    $params2[] = $limit;
    $params2[] = $offset;
    $stmt->bind_param($types2, ...$params2);
    $stmt->execute();
    $result = $stmt->get_result();
    $messages = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
}

$pages = max(1, (int)ceil($total/$limit));

// Handle status updates
$updateErrors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'update_status') {
    if (!verify_csrf()) { $updateErrors[] = 'Invalid request'; }
    $id = (int)($_POST['id'] ?? 0);
    $newStatus = $_POST['status'] ?? '';
    
    if (!$updateErrors && $id > 0 && in_array($newStatus, ['new', 'read', 'replied'])) {
        $up = db()->prepare('UPDATE contact_messages SET status = ? WHERE id = ?');
        if ($up) {
            $up->bind_param('si', $newStatus, $id);
            $up->execute();
            header('Location: /EstateHub/admin/contact-messages.php');
            exit;
        } else {
            $updateErrors[] = 'Database error occurred';
        }
    }
}
?>

<section class="max-w-7xl mx-auto px-4 py-10">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-bold">Contact Messages</h1>
        <div class="text-sm text-slate-400">Total: <?php echo $total; ?> messages</div>
    </div>
    
    <!-- Filter -->
    <form method="get" class="mb-6 flex gap-2">
        <select name="status" class="px-3 py-2 rounded bg-slate-700">
            <option value="">All Status</option>
            <option value="new" <?php echo $status === 'new' ? 'selected' : ''; ?>>New</option>
            <option value="read" <?php echo $status === 'read' ? 'selected' : ''; ?>>Read</option>
            <option value="replied" <?php echo $status === 'replied' ? 'selected' : ''; ?>>Replied</option>
        </select>
        <button class="px-4 py-2 rounded bg-slate-600">Filter</button>
    </form>
    
    <?php if($updateErrors){ ?><div class="mb-4 px-3 py-2 rounded bg-red-600"><?php echo e(implode(', ',$updateErrors)); ?></div><?php } ?>
    
    <!-- Messages -->
    <div class="space-y-4">
        <?php foreach($messages as $msg){ ?>
            <div class="bg-slate-800/60 rounded-lg p-4 border-l-4 <?php 
                echo $msg['status'] === 'new' ? 'border-emerald-500' : 
                    ($msg['status'] === 'read' ? 'border-yellow-500' : 'border-blue-500'); 
            ?>">
                <div class="flex items-start justify-between mb-3">
                    <div>
                        <h3 class="font-semibold text-lg"><?php echo e($msg['name']); ?></h3>
                        <div class="text-sm text-slate-400">
                            <?php echo e($msg['email']); ?>
                            <?php if($msg['phone']){ ?> • <?php echo e($msg['phone']); ?><?php } ?>
                        </div>
                        <div class="text-xs text-slate-500 mt-1">
                            <?php echo date('M j, Y g:i A', strtotime($msg['created_at'])); ?>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <span class="px-2 py-1 rounded text-xs <?php 
                            echo $msg['status'] === 'new' ? 'bg-emerald-600' : 
                                ($msg['status'] === 'read' ? 'bg-yellow-600' : 'bg-blue-600'); 
                        ?>">
                            <?php echo ucfirst($msg['status']); ?>
                        </span>
                        <form method="post" class="inline">
                            <input type="hidden" name="csrf_token" value="<?php echo csrf_token(); ?>" />
                            <input type="hidden" name="action" value="update_status" />
                            <input type="hidden" name="id" value="<?php echo $msg['id']; ?>" />
                            <select name="status" onchange="this.form.submit()" class="text-xs px-2 py-1 rounded bg-slate-700">
                                <option value="new" <?php echo $msg['status'] === 'new' ? 'selected' : ''; ?>>New</option>
                                <option value="read" <?php echo $msg['status'] === 'read' ? 'selected' : ''; ?>>Read</option>
                                <option value="replied" <?php echo $msg['status'] === 'replied' ? 'selected' : ''; ?>>Replied</option>
                            </select>
                        </form>
                    </div>
                </div>
                
                <div class="mb-3">
                    <div class="text-sm font-medium text-slate-300 mb-1">Subject: <?php echo e($msg['subject']); ?></div>
                </div>
                
                <div class="bg-slate-900/50 rounded p-3">
                    <p class="text-slate-300 whitespace-pre-wrap"><?php echo e($msg['message']); ?></p>
                </div>
                
                <div class="mt-3 flex gap-2">
                    <a href="mailto:<?php echo e($msg['email']); ?>?subject=Re: <?php echo e($msg['subject']); ?>" 
                       class="px-3 py-1 rounded bg-indigo-600 hover:bg-indigo-500 text-sm">Reply via Email</a>
                    <?php if($msg['phone']){ ?>
                        <a href="tel:<?php echo e($msg['phone']); ?>" 
                           class="px-3 py-1 rounded bg-emerald-600 hover:bg-emerald-500 text-sm">Call</a>
                    <?php } ?>
                </div>
            </div>
        <?php } ?>
        
        <?php if(empty($messages)){ ?>
            <div class="text-center py-12 text-slate-400">
                <div class="text-4xl mb-4">📭</div>
                <div>No messages found</div>
            </div>
        <?php } ?>
    </div>
    
    <!-- Pagination -->
    <?php if($pages > 1){ ?>
        <div class="flex items-center justify-center gap-2 mt-8">
            <?php for($i=1;$i<=$pages;$i++){ ?>
                <a href="?<?php echo http_build_query(['status'=>$status,'page'=>$i]); ?>" 
                   class="px-3 py-2 rounded <?php echo $i===$page?'bg-indigo-600':'bg-slate-700'; ?>">
                    <?php echo $i; ?>
                </a>
            <?php } ?>
        </div>
    <?php } ?>
</section>

<?php require_once __DIR__.'/../includes/footer.php'; ?>