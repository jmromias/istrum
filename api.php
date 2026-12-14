<?php
/**
 * iStrum API Handler
 * Responds to AJAX requests for public viewing, downloading, and admin functions.
 */

// Ensure PHP notices or HTML error outputs do not corrupt JSON payloads
ini_set('display_errors', '0');
error_reporting(E_ALL);

header('Content-Type: application/json; charset=utf-8');

register_shutdown_function(function() {
    $error = error_get_last();
    if ($error && in_array($error['type'], [E_ERROR, E_PARSE, E_CORE_ERROR, E_COMPILE_ERROR])) {
        if (!headers_sent()) {
            header('Content-Type: application/json; charset=utf-8');
            http_response_code(500);
        }
        echo json_encode([
            'success' => false,
            'message' => 'Server error: ' . $error['message']
        ]);
    }
});

session_start();

require_once __DIR__ . '/db.php';

// Helper: Check if logged in
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

// Helper: Check if logged in as admin
function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

// Helper: Require login session
function requireLogin() {
    if (!isLoggedIn()) {
        http_response_code(401);
        echo json_encode(['success' => false, 'message' => 'Unauthorized. Login required.']);
        exit;
    }
}

// Helper: Require admin session
function requireAdmin() {
    if (!isAdmin()) {
        http_response_code(403);
        echo json_encode(['success' => false, 'message' => 'Forbidden. Admin privileges required.']);
        exit;
    }
}

// Get action from URL
$action = $_GET['action'] ?? '';

switch ($action) {
    /* ──────────────────────────────────────────────────────────
       PUBLIC ENDPOINTS
       ────────────────────────────────────────────────────────── */
       
    case 'list_songs':
        try {
            $stmt = $pdo->query("SELECT id, title, category, lines_json, settings_json, updated_at FROM songs ORDER BY title ASC");
            $songs = $stmt->fetchAll();
            // Compute has_chords, key_signature, and category for each song
            foreach ($songs as &$song) {
                $lines = json_decode($song['lines_json'], true) ?: [];
                $hasChords = false;
                $firstChord = '';
                foreach ($lines as $line) {
                    if (!empty($line['words'])) {
                        foreach ($line['words'] as $word) {
                            if (!empty($word['chord']) && trim($word['chord']) !== '') {
                                $hasChords = true;
                                if (!$firstChord && preg_match('/^([A-Ga-g][#b♭♯]?)/', trim($word['chord']), $m)) {
                                    $firstChord = strtoupper(substr($m[1], 0, 1)) . substr($m[1], 1);
                                }
                            }
                        }
                    }
                }
                $settings = json_decode($song['settings_json'], true) ?: [];
                $song['has_chords'] = $hasChords;
                $keySig = $settings['keySignature'] ?? '';
                if (!$keySig && $hasChords && $firstChord) {
                    $keySig = $firstChord;
                }
                $song['key_signature'] = $keySig;
                $cat = trim($song['category'] ?? ($settings['category'] ?? ''));
                $song['category'] = ($cat === '' || strtolower($cat) === 'no category') ? '' : $cat;
                unset($song['lines_json'], $song['settings_json']);
            }
            unset($song);
            echo json_encode(['success' => true, 'data' => $songs]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;

    case 'list_categories':
        try {
            $stmt = $pdo->query("SELECT name FROM categories ORDER BY name ASC");
            $cats = $stmt->fetchAll(PDO::FETCH_COLUMN);

            // Compute counts per category
            $countsStmt = $pdo->query("SELECT IFNULL(NULLIF(category, ''), '__none__') as cat, COUNT(*) as cnt FROM songs GROUP BY cat");
            $counts = ['all' => 0, 'no_category' => 0];
            $rawCounts = $countsStmt->fetchAll();
            $total = 0;
            foreach ($rawCounts as $rc) {
                $c = (int)$rc['cnt'];
                $total += $c;
                if ($rc['cat'] === '__none__') {
                    $counts['no_category'] = $c;
                } else {
                    $counts[$rc['cat']] = $c;
                }
            }
            $counts['all'] = $total;

            echo json_encode(['success' => true, 'categories' => $cats, 'counts' => $counts]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;

    case 'get_song':
        $id = $_GET['id'] ?? '';
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'Song ID required']);
            break;
        }
        try {
            $stmt = $pdo->prepare("SELECT * FROM songs WHERE id = ?");
            $stmt->execute([$id]);
            $song = $stmt->fetch();
            if ($song) {
                $song['lines'] = json_decode($song['lines_json'], true);
                $song['settings'] = json_decode($song['settings_json'], true);
                unset($song['lines_json'], $song['settings_json']);
                echo json_encode(['success' => true, 'data' => $song]);
            } else {
                echo json_encode(['success' => false, 'message' => 'Song not found']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;

    case 'get_settings':
        try {
            $stmt = $pdo->prepare("SELECT v FROM settings WHERE k = 'site'");
            $stmt->execute();
            $row = $stmt->fetch();
            $settings = $row ? json_decode($row['v'], true) : [];
            $defaults = [
                'footer_centralized' => false,
                'global_footer' => [
                    'wmName'  => 'siirmoshii',
                    'wmMin'   => 'Music Ministry',
                    'wmGlory' => 'All Glory Belongs To God'
                ]
            ];
            if (!is_array($settings)) $settings = [];
            $settings = array_merge($defaults, $settings);
            if (!isset($settings['global_footer']) || !is_array($settings['global_footer'])) {
                $settings['global_footer'] = $defaults['global_footer'];
            } else {
                $settings['global_footer'] = array_merge($defaults['global_footer'], $settings['global_footer']);
            }
            echo json_encode(['success' => true, 'data' => $settings]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;

    case 'log_download':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'POST method required']);
            break;
        }
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        
        $song_id     = $input['song_id'] ?? '';
        $song_title  = $input['song_title'] ?? 'Unknown Song';
        $name        = trim($input['viewer_name'] ?? '');
        $church      = trim($input['viewer_church'] ?? '');
        $format      = trim($input['format'] ?? 'PDF');

        if (!$song_id || !$name || !$church) {
            echo json_encode(['success' => false, 'message' => 'Song ID, Name, and Church are required fields.']);
            break;
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO downloads (song_id, song_title, viewer_name, viewer_church, format) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$song_id, $song_title, $name, $church, $format]);
            echo json_encode(['success' => true, 'message' => 'Download logged successfully.']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Logging failed: ' . $e->getMessage()]);
        }
        break;

    case 'submit_request':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'POST method required']);
            break;
        }
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $email = trim($input['email'] ?? '');
        $message = trim($input['message'] ?? '');

        if (!$email || !$message) {
            echo json_encode(['success' => false, 'message' => 'Email and Message are required.']);
            break;
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            echo json_encode(['success' => false, 'message' => 'Invalid email address.']);
            break;
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO requests (email, message, status) VALUES (?, ?, 'pending')");
            $stmt->execute([$email, $message]);
            echo json_encode(['success' => true, 'message' => 'Request submitted successfully! We will contact you soon.']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Submission failed: ' . $e->getMessage()]);
        }
        break;

    case 'record_view':
        // Record a page view or specific hymn view
        $input = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        } else {
            $input = $_GET;
        }

        $page = trim($input['page'] ?? 'home');
        $song_id = trim($input['song_id'] ?? '');
        $song_title = trim($input['song_title'] ?? '');
        $user_agent = substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 255);

        // Get visitor IP and generate SHA-256 hash for privacy-safe tracking
        $rawIp = $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
        if (strpos($rawIp, ',') !== false) {
            $rawIp = trim(explode(',', $rawIp)[0]);
        }
        $ip_hash = hash('sha256', $rawIp . 'istrum_salt_2026');

        try {
            // Anti-spam debounce: avoid logging duplicate refreshes within 2 minutes for the same page/song & IP
            $recentStmt = $pdo->prepare("SELECT id FROM page_views WHERE ip_hash = ? AND page = ? AND (song_id = ? OR (song_id IS NULL AND ? = '')) AND viewed_at >= (NOW() - INTERVAL 2 MINUTE) LIMIT 1");
            $recentStmt->execute([$ip_hash, $page, $song_id ?: null, $song_id]);
            $isDuplicate = (bool)$recentStmt->fetchColumn();

            if (!$isDuplicate) {
                $stmt = $pdo->prepare("INSERT INTO page_views (ip_hash, user_agent, page, song_id, song_title) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$ip_hash, $user_agent, $page, $song_id ?: null, $song_title ?: null]);
            }

            // Retrieve live stats
            $total_views = (int)$pdo->query("SELECT COUNT(*) FROM page_views")->fetchColumn();
            $unique_visitors = (int)$pdo->query("SELECT COUNT(DISTINCT ip_hash) FROM page_views")->fetchColumn();
            $today_views = (int)$pdo->query("SELECT COUNT(*) FROM page_views WHERE DATE(viewed_at) = CURDATE()")->fetchColumn();

            $song_views = 0;
            if ($song_id) {
                $svStmt = $pdo->prepare("SELECT COUNT(*) FROM page_views WHERE song_id = ?");
                $svStmt->execute([$song_id]);
                $song_views = (int)$svStmt->fetchColumn();
            }

            echo json_encode([
                'success' => true,
                'total_views' => $total_views,
                'unique_visitors' => $unique_visitors,
                'today_views' => $today_views,
                'song_views' => $song_views
            ]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error recording view: ' . $e->getMessage()]);
        }
        break;

    case 'get_view_stats':
        // Lightweight public stats endpoint for the live viewer badge
        try {
            $total_views = (int)$pdo->query("SELECT COUNT(*) FROM page_views")->fetchColumn();
            $unique_visitors = (int)$pdo->query("SELECT COUNT(DISTINCT ip_hash) FROM page_views")->fetchColumn();
            $today_views = (int)$pdo->query("SELECT COUNT(*) FROM page_views WHERE DATE(viewed_at) = CURDATE()")->fetchColumn();

            echo json_encode([
                'success' => true,
                'total_views' => $total_views,
                'unique_visitors' => $unique_visitors,
                'today_views' => $today_views
            ]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error fetching view stats: ' . $e->getMessage()]);
        }
        break;

    /* ──────────────────────────────────────────────────────────
       AUTHENTICATION ENDPOINTS
       ────────────────────────────────────────────────────────── */
       
    case 'check_auth':
        echo json_encode([
            'success' => true, 
            'is_logged_in' => isLoggedIn(),
            'role' => $_SESSION['role'] ?? null,
            'username' => $_SESSION['username'] ?? null
        ]);
        break;

    case 'login':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'POST method required']);
            break;
        }
        $rawInput = file_get_contents('php://input');
        $jsonInput = json_decode($rawInput, true);
        $input = is_array($jsonInput) ? $jsonInput : $_POST;

        $username = trim($input['username'] ?? '');
        $password = $input['password'] ?? '';
        
        if ($username === '' || $password === '') {
            echo json_encode(['success' => false, 'message' => 'Please provide both username and password.']);
            break;
        }

        try {
            $stmt = $pdo->prepare("SELECT * FROM users WHERE LOWER(TRIM(username)) = LOWER(TRIM(?))");
            $stmt->execute([$username]);
            $user = $stmt->fetch();
            
            if ($user && (password_verify($password, $user['password_hash']) || password_verify(trim($password), $user['password_hash']))) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                echo json_encode(['success' => true, 'role' => $user['role'], 'message' => 'Logged in successfully!']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Incorrect username or password.']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Login error: ' . $e->getMessage()]);
        }
        break;

    case 'logout':
        $_SESSION = [];
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
        session_destroy();
        echo json_encode(['success' => true, 'message' => 'Logged out successfully!']);
        break;

    /* ──────────────────────────────────────────────────────────
       CREATOR & ADMIN PROTECTED ENDPOINTS
       ────────────────────────────────────────────────────────── */
       
    case 'list_admin_songs':
        requireLogin();
        try {
            if (isAdmin()) {
                // Admin sees all, join with users to get username
                $stmt = $pdo->query("SELECT s.id, s.title, s.category, s.lines_json, s.settings_json, s.updated_at, u.username as creator FROM songs s LEFT JOIN users u ON s.user_id = u.id ORDER BY s.title ASC");
            } else {
                // User sees only their own
                $stmt = $pdo->prepare("SELECT s.id, s.title, s.category, s.lines_json, s.settings_json, s.updated_at FROM songs s WHERE s.user_id = ? ORDER BY s.title ASC");
                $stmt->execute([$_SESSION['user_id']]);
            }
            $songs = $stmt->fetchAll();
            foreach ($songs as &$song) {
                $lines = json_decode($song['lines_json'], true) ?: [];
                $hasChords = false;
                $firstChord = '';
                foreach ($lines as $line) {
                    if (!empty($line['words'])) {
                        foreach ($line['words'] as $word) {
                            if (!empty($word['chord']) && trim($word['chord']) !== '') {
                                $hasChords = true;
                                if (!$firstChord && preg_match('/^([A-Ga-g][#b♭♯]?)/', trim($word['chord']), $m)) {
                                    $firstChord = strtoupper(substr($m[1], 0, 1)) . substr($m[1], 1);
                                }
                            }
                        }
                    }
                }
                $settings = json_decode($song['settings_json'], true) ?: [];
                $song['has_chords'] = $hasChords;
                $keySig = $settings['keySignature'] ?? '';
                if (!$keySig && $hasChords && $firstChord) {
                    $keySig = $firstChord;
                }
                $song['key_signature'] = $keySig;
                $cat = trim($song['category'] ?? ($settings['category'] ?? ''));
                $song['category'] = ($cat === '' || strtolower($cat) === 'no category') ? '' : $cat;
                unset($song['lines_json'], $song['settings_json']);
            }
            unset($song);
            echo json_encode(['success' => true, 'data' => $songs]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;

    case 'save_song':
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'POST method required']);
            break;
        }
        $input = json_decode(file_get_contents('php://input'), true);
        
        $id = $input['id'] ?? '';
        $title = trim($input['title'] ?? '');
        $lines = $input['lines'] ?? null;
        $settings = $input['settings'] ?? null;
        $category = trim($input['category'] ?? ($settings['category'] ?? ''));
        if ($category === '' || strtolower($category) === 'no category') {
            $category = null;
        }

        if (!$id || !$title || !is_array($lines)) {
            echo json_encode(['success' => false, 'message' => 'Invalid song payload data.']);
            break;
        }

        $lines_json = json_encode($lines);
        $settings_json = json_encode($settings ?: []);
        $now = time() * 1000;

        try {
            // Check if song exists
            $stmt = $pdo->prepare("SELECT user_id FROM songs WHERE id = ?");
            $stmt->execute([$id]);
            $existing = $stmt->fetch();

            if ($existing) {
                // Check permissions
                if (!isAdmin() && $existing['user_id'] != $_SESSION['user_id']) {
                    echo json_encode(['success' => false, 'message' => 'Unauthorized. You do not own this song.']);
                    break;
                }
                $stmt = $pdo->prepare("UPDATE songs SET title = ?, category = ?, lines_json = ?, settings_json = ?, updated_at = ? WHERE id = ?");
                $stmt->execute([$title, $category, $lines_json, $settings_json, $now, $id]);
                echo json_encode(['success' => true, 'message' => 'Song updated successfully.']);
            } else {
                $user_id = $_SESSION['user_id'];
                $stmt = $pdo->prepare("INSERT INTO songs (id, title, category, lines_json, settings_json, user_id, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$id, $title, $category, $lines_json, $settings_json, $user_id, $now, $now]);
                echo json_encode(['success' => true, 'message' => 'Song created successfully.']);
            }
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Save failed: ' . $e->getMessage()]);
        }
        break;

    case 'add_category':
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'POST method required']);
            break;
        }
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $name = trim($input['name'] ?? '');
        if (!$name) {
            echo json_encode(['success' => false, 'message' => 'Category name is required.']);
            break;
        }
        if (strtolower($name) === 'no category' || strtolower($name) === 'all') {
            echo json_encode(['success' => false, 'message' => 'Cannot create reserved category name.']);
            break;
        }
        try {
            $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
            $stmt->execute([$name]);
            echo json_encode(['success' => true, 'message' => "Category '{$name}' created successfully!"]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Category already exists or error: ' . $e->getMessage()]);
        }
        break;

    case 'delete_category':
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'POST method required']);
            break;
        }
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $name = trim($input['name'] ?? '');
        if (!$name) {
            echo json_encode(['success' => false, 'message' => 'Category name is required.']);
            break;
        }
        try {
            $pdo->beginTransaction();
            // Delete category
            $stmt = $pdo->prepare("DELETE FROM categories WHERE name = ?");
            $stmt->execute([$name]);
            // Move any songs in this category to No Category (NULL)
            $stmt2 = $pdo->prepare("UPDATE songs SET category = NULL WHERE category = ?");
            $stmt2->execute([$name]);
            $pdo->commit();
            echo json_encode(['success' => true, 'message' => "Category '{$name}' deleted. Assigned hymns moved to 'No Category'."]);
        } catch (PDOException $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Delete failed: ' . $e->getMessage()]);
        }
        break;

    case 'update_song_category':
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'POST method required']);
            break;
        }
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $songId = trim($input['song_id'] ?? $input['id'] ?? '');
        $category = trim($input['category'] ?? '');
        if (!$songId) {
            echo json_encode(['success' => false, 'message' => 'Song ID is required.']);
            break;
        }
        if ($category === '' || strtolower($category) === 'no category') {
            $category = null;
        }
        try {
            $stmt = $pdo->prepare("UPDATE songs SET category = ? WHERE id = ?");
            $stmt->execute([$category, $songId]);
            echo json_encode(['success' => true, 'message' => 'Hymn category updated.']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;

    case 'delete_song':
        requireLogin();
        $id = $_GET['id'] ?? '';
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'Song ID required']);
            break;
        }
        try {
            $stmt = $pdo->prepare("SELECT user_id FROM songs WHERE id = ?");
            $stmt->execute([$id]);
            $song = $stmt->fetch();
            if (!$song) {
                echo json_encode(['success' => false, 'message' => 'Song not found']);
                break;
            }
            if (!isAdmin() && $song['user_id'] != $_SESSION['user_id']) {
                echo json_encode(['success' => false, 'message' => 'Unauthorized. You do not own this song.']);
                break;
            }
            $stmt = $pdo->prepare("DELETE FROM songs WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true, 'message' => 'Song deleted successfully.']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Delete failed: ' . $e->getMessage()]);
        }
        break;

    case 'import_legacy':
        requireLogin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'POST method required']);
            break;
        }
        
        $input = json_decode(file_get_contents('php://input'), true);
        $songs = $input['songs'] ?? [];
        
        if (!is_array($songs)) {
            echo json_encode(['success' => false, 'message' => 'Invalid import songs list']);
            break;
        }

        try {
            $pdo->beginTransaction();
            $stmtCheck = $pdo->prepare("SELECT id, user_id FROM songs WHERE id = ?");
            $stmtInsert = $pdo->prepare("INSERT INTO songs (id, title, lines_json, settings_json, user_id, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmtUpdate = $pdo->prepare("UPDATE songs SET title = ?, lines_json = ?, settings_json = ?, updated_at = ? WHERE id = ?");
            
            $importedCount = 0;
            $user_id = $_SESSION['user_id'];
            
            foreach ($songs as $song) {
                $id = $song['id'] ?? '';
                $title = trim($song['title'] ?? 'Untitled Song');
                $lines = $song['lines'] ?? [];
                
                $settings = [
                    'wrapLines'      => $song['wrapLines'] ?? true,
                    'transposeSteps' => $song['transposeSteps'] ?? 0,
                    'fontSize'       => $song['fontSize'] ?? 14,
                    'chordFontSize'  => $song['chordFontSize'] ?? 12,
                    'chordColor'     => $song['chordColor'] ?? '',
                    'alignment'      => $song['alignment'] ?? 'left',
                    'orientation'    => $song['orientation'] ?? 'portrait',
                ];
                
                if (!$id || !$title) continue;

                $lines_json = json_encode($lines);
                $settings_json = json_encode($settings);
                $createdAt = $song['createdAt'] ?? (time() * 1000);
                $updatedAt = $song['updatedAt'] ?? (time() * 1000);

                $stmtCheck->execute([$id]);
                $existing = $stmtCheck->fetch();
                if ($existing) {
                    if (!isAdmin() && $existing['user_id'] != $user_id) {
                        continue;
                    }
                    $stmtUpdate->execute([$title, $lines_json, $settings_json, $updatedAt, $id]);
                } else {
                    $stmtInsert->execute([$id, $title, $lines_json, $settings_json, $user_id, $createdAt, $updatedAt]);
                }
                $importedCount++;
            }
            
            $pdo->commit();
            echo json_encode(['success' => true, 'message' => "$importedCount songs imported/synced successfully!"]);
        } catch (Exception $e) {
            $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Import failed: ' . $e->getMessage()]);
        }
        break;

    /* ──────────────────────────────────────────────────────────
       SUPER ADMIN-ONLY SYSTEM ENDPOINTS
       ────────────────────────────────────────────────────────── */
       
    case 'get_downloads':
        requireAdmin();
        try {
            $stmt = $pdo->query("SELECT * FROM downloads ORDER BY downloaded_at DESC LIMIT 500");
            $logs = $stmt->fetchAll();
            echo json_encode(['success' => true, 'data' => $logs]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;

    case 'get_page_views':
        requireAdmin();
        try {
            $stmt = $pdo->query("SELECT id, page, song_title, viewed_at FROM page_views ORDER BY viewed_at DESC LIMIT 500");
            $views = $stmt->fetchAll();
            echo json_encode(['success' => true, 'data' => $views]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;

    case 'get_stats':
        requireAdmin();
        try {
            $total_downloads = (int)$pdo->query("SELECT COUNT(*) FROM downloads")->fetchColumn();
            $total_songs = (int)$pdo->query("SELECT COUNT(*) FROM songs")->fetchColumn();
            $unique_churches = (int)$pdo->query("SELECT COUNT(DISTINCT viewer_church) FROM downloads")->fetchColumn();

            $total_views = (int)$pdo->query("SELECT COUNT(*) FROM page_views")->fetchColumn();
            $unique_visitors = (int)$pdo->query("SELECT COUNT(DISTINCT ip_hash) FROM page_views")->fetchColumn();
            $today_views = (int)$pdo->query("SELECT COUNT(*) FROM page_views WHERE DATE(viewed_at) = CURDATE()")->fetchColumn();

            $top_songs = $pdo->query("SELECT song_title, COUNT(*) as count FROM downloads GROUP BY song_id, song_title ORDER BY count DESC LIMIT 5")->fetchAll();
            $top_viewed = $pdo->query("SELECT song_title, COUNT(*) as count FROM page_views WHERE song_id IS NOT NULL AND song_title IS NOT NULL GROUP BY song_id, song_title ORDER BY count DESC LIMIT 5")->fetchAll();
            $top_formats = $pdo->query("SELECT format, COUNT(*) as count FROM downloads GROUP BY format ORDER BY count DESC")->fetchAll();

            echo json_encode([
                'success' => true,
                'data' => [
                    'total_downloads' => $total_downloads,
                    'total_songs' => $total_songs,
                    'unique_churches' => $unique_churches,
                    'total_views' => $total_views,
                    'unique_visitors' => $unique_visitors,
                    'today_views' => $today_views,
                    'top_songs' => $top_songs,
                    'top_viewed' => $top_viewed,
                    'top_formats' => $top_formats
                ]
            ]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error fetching statistics: ' . $e->getMessage()]);
        }
        break;

    case 'save_settings':
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'POST method required']);
            break;
        }
        $input = json_decode(file_get_contents('php://input'), true) ?: [];
        if (!is_array($input)) $input = [];

        $centralized = !empty($input['footer_centralized']);
        $gf = $input['global_footer'] ?? [];
        if (!is_array($gf)) $gf = [];

        $payload = [
            'footer_centralized' => $centralized,
            'global_footer' => [
                'wmName'  => trim($gf['wmName']  ?? 'siirmoshii'),
                'wmMin'   => trim($gf['wmMin']   ?? 'Music Ministry'),
                'wmGlory' => trim($gf['wmGlory'] ?? 'All Glory Belongs To God')
            ]
        ];

        try {
            $v = json_encode($payload);
            $stmt = $pdo->prepare("INSERT INTO settings (k, v) VALUES ('site', ?) ON DUPLICATE KEY UPDATE v = ?");
            $stmt->execute([$v, $v]);
            echo json_encode(['success' => true, 'message' => 'Site settings saved.', 'data' => $payload]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Save failed: ' . $e->getMessage()]);
        }
        break;

    case 'list_users':
        requireAdmin();
        try {
            $stmt = $pdo->query("SELECT id, username, role, created_at FROM users ORDER BY username ASC");
            $users = $stmt->fetchAll();
            echo json_encode(['success' => true, 'data' => $users]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;

    case 'create_user':
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'POST method required']);
            break;
        }
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $username = trim($input['username'] ?? '');
        $password = $input['password'] ?? '';
        $role     = trim($input['role'] ?? 'user');
        
        if (!$username || !$password) {
            echo json_encode(['success' => false, 'message' => 'Username and Password are required.']);
            break;
        }
        if (!in_array($role, ['admin', 'user'])) {
            echo json_encode(['success' => false, 'message' => 'Invalid role.']);
            break;
        }
        
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->fetch()) {
                echo json_encode(['success' => false, 'message' => 'Username already exists.']);
                break;
            }
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (username, password_hash, role) VALUES (?, ?, ?)");
            $stmt->execute([$username, $hash, $role]);
            echo json_encode(['success' => true, 'message' => 'User created successfully!']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Create failed: ' . $e->getMessage()]);
        }
        break;

    case 'list_requests':
        requireAdmin();
        try {
            $stmt = $pdo->query("SELECT * FROM requests ORDER BY created_at DESC");
            $requests = $stmt->fetchAll();
            echo json_encode(['success' => true, 'data' => $requests]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;

    case 'approve_request':
        requireAdmin();
        $id = $_GET['id'] ?? '';
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'Request ID required']);
            break;
        }
        try {
            $stmt = $pdo->prepare("UPDATE requests SET status = 'approved' WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true, 'message' => 'Request approved!']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Action failed: ' . $e->getMessage()]);
        }
        break;

    case 'backup_db':
        requireAdmin();
        try {
            $songs = $pdo->query("SELECT * FROM songs")->fetchAll();
            $downloads = $pdo->query("SELECT * FROM downloads")->fetchAll();
            $users = $pdo->query("SELECT id, username, password_hash, role, created_at FROM users")->fetchAll();
            $requests = $pdo->query("SELECT * FROM requests")->fetchAll();
            $categories = $pdo->query("SELECT * FROM categories")->fetchAll();
            $page_views = $pdo->query("SELECT * FROM page_views ORDER BY viewed_at DESC LIMIT 5000")->fetchAll();
            $submissions = $pdo->query("SELECT * FROM submissions ORDER BY created_at DESC")->fetchAll();
            $feedback = $pdo->query("SELECT * FROM feedback ORDER BY created_at DESC")->fetchAll();
            
            $backup = [
                'songs' => $songs,
                'downloads' => $downloads,
                'users' => $users,
                'requests' => $requests,
                'categories' => $categories,
                'page_views' => $page_views,
                'submissions' => $submissions,
                'feedback' => $feedback
            ];
            
            header('Content-Disposition: attachment; filename="istrum_backup_' . date('Ymd_His') . '.json"');
            header('Content-Type: application/json');
            echo json_encode($backup, JSON_PRETTY_PRINT);
            exit;
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Backup failed: ' . $e->getMessage()]);
        }
        break;

    case 'restore_db':
        requireAdmin();
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'POST method required']);
            break;
        }
        if (!isset($_FILES['backup_file']) || $_FILES['backup_file']['error'] !== UPLOAD_ERR_OK) {
            echo json_encode(['success' => false, 'message' => 'Please upload a valid backup JSON file.']);
            break;
        }
        
        $data = json_decode(file_get_contents($_FILES['backup_file']['tmp_name']), true);
        if (!$data || !is_array($data)) {
            echo json_encode(['success' => false, 'message' => 'Invalid backup file content.']);
            break;
        }
        
        try {
            $pdo->beginTransaction();
            
            if (isset($data['songs'])) {
                $pdo->exec("TRUNCATE TABLE songs");
                $stmt = $pdo->prepare("INSERT INTO songs (id, title, category, lines_json, settings_json, user_id, created_at, updated_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                foreach ($data['songs'] as $row) {
                    $stmt->execute([
                        $row['id'],
                        $row['title'],
                        $row['category'] ?? null,
                        $row['lines_json'],
                        $row['settings_json'],
                        $row['user_id'] ?? null,
                        $row['created_at'],
                        $row['updated_at']
                    ]);
                }
            }
            
            if (isset($data['downloads'])) {
                $pdo->exec("TRUNCATE TABLE downloads");
                $stmt = $pdo->prepare("INSERT INTO downloads (id, song_id, song_title, viewer_name, viewer_church, format, downloaded_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
                foreach ($data['downloads'] as $row) {
                    $stmt->execute([
                        $row['id'],
                        $row['song_id'],
                        $row['song_title'],
                        $row['viewer_name'],
                        $row['viewer_church'],
                        $row['format'],
                        $row['downloaded_at']
                    ]);
                }
            }
            
            if (isset($data['users'])) {
                $pdo->exec("TRUNCATE TABLE users");
                $stmt = $pdo->prepare("INSERT INTO users (id, username, password_hash, role, created_at) VALUES (?, ?, ?, ?, ?)");
                foreach ($data['users'] as $row) {
                    $stmt->execute([
                        $row['id'],
                        $row['username'],
                        $row['password_hash'],
                        $row['role'],
                        $row['created_at']
                    ]);
                }
            }
            
            if (isset($data['requests'])) {
                $pdo->exec("TRUNCATE TABLE requests");
                $stmt = $pdo->prepare("INSERT INTO requests (id, email, message, status, created_at) VALUES (?, ?, ?, ?, ?)");
                foreach ($data['requests'] as $row) {
                    $stmt->execute([
                        $row['id'],
                        $row['email'],
                        $row['message'],
                        $row['status'],
                        $row['created_at']
                    ]);
                }
            }

            if (isset($data['categories'])) {
                $pdo->exec("TRUNCATE TABLE categories");
                $stmt = $pdo->prepare("INSERT INTO categories (id, name, created_at) VALUES (?, ?, ?)");
                foreach ($data['categories'] as $row) {
                    $stmt->execute([
                        $row['id'],
                        $row['name'],
                        $row['created_at']
                    ]);
                }
            }

            if (isset($data['page_views'])) {
                $pdo->exec("TRUNCATE TABLE page_views");
                $stmt = $pdo->prepare("INSERT INTO page_views (id, ip_hash, user_agent, page, song_id, song_title, viewed_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
                foreach ($data['page_views'] as $row) {
                    $stmt->execute([
                        $row['id'],
                        $row['ip_hash'],
                        $row['user_agent'] ?? null,
                        $row['page'] ?? 'home',
                        $row['song_id'] ?? null,
                        $row['song_title'] ?? null,
                        $row['viewed_at']
                    ]);
                }
            }

            if (isset($data['submissions'])) {
                $pdo->exec("TRUNCATE TABLE submissions");
                $stmt = $pdo->prepare("INSERT INTO submissions (id, title, lyrics, contributor_name, status, created_at) VALUES (?, ?, ?, ?, ?, ?)");
                foreach ($data['submissions'] as $row) {
                    $stmt->execute([
                        $row['id'],
                        $row['title'],
                        $row['lyrics'],
                        $row['contributor_name'],
                        $row['status'] ?? 'pending',
                        $row['created_at']
                    ]);
                }
            }

            if (isset($data['feedback'])) {
                $pdo->exec("TRUNCATE TABLE feedback");
                $stmt = $pdo->prepare("INSERT INTO feedback (id, song_id, song_title, reporter_name, feedback_type, message, status, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                foreach ($data['feedback'] as $row) {
                    $stmt->execute([
                        $row['id'],
                        $row['song_id'],
                        $row['song_title'],
                        $row['reporter_name'],
                        $row['feedback_type'],
                        $row['message'],
                        $row['status'] ?? 'pending',
                        $row['created_at']
                    ]);
                }
            }
            
            $pdo->commit();
            echo json_encode(['success' => true, 'message' => 'Database restored successfully!']);
        } catch (Exception $e) {
            if ($pdo->inTransaction()) $pdo->rollBack();
            echo json_encode(['success' => false, 'message' => 'Restore failed: ' . $e->getMessage()]);
        }
        break;

    /* ──────────────────────────────────────────────────────────
       FEEDBACK ENDPOINTS
       ────────────────────────────────────────────────────────── */

    case 'submit_feedback':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'POST method required']);
            break;
        }
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $song_id = trim($input['song_id'] ?? '') ?: 'general';
        $song_title = trim($input['song_title'] ?? '') ?: 'General Website Feedback';
        $reporter = trim($input['reporter_name'] ?? '');
        $type = trim($input['feedback_type'] ?? '');
        $msg = trim($input['message'] ?? '');

        if (!$reporter || !$type || !$msg) {
            echo json_encode(['success' => false, 'message' => 'Your Name, Issue Type, and Description are required.']);
            break;
        }
        $validTypes = ['wrong_chord', 'wrong_lyrics', 'spelling', 'other'];
        if (!in_array($type, $validTypes)) {
            echo json_encode(['success' => false, 'message' => 'Invalid feedback type.']);
            break;
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO feedback (song_id, song_title, reporter_name, feedback_type, message) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$song_id, $song_title, $reporter, $type, $msg]);
            echo json_encode(['success' => true, 'message' => 'Thank you! Your issue report has been submitted to the admin team.']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Submission failed: ' . $e->getMessage()]);
        }
        break;

    case 'list_feedback':
        requireAdmin();
        try {
            $stmt = $pdo->query("SELECT * FROM feedback ORDER BY created_at DESC LIMIT 500");
            $rows = $stmt->fetchAll();
            echo json_encode(['success' => true, 'data' => $rows]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;

    case 'resolve_feedback':
        requireAdmin();
        $id = $_GET['id'] ?? '';
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'Feedback ID required']);
            break;
        }
        try {
            $stmt = $pdo->prepare("UPDATE feedback SET status = 'resolved' WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true, 'message' => 'Feedback resolved!']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Action failed: ' . $e->getMessage()]);
        }
        break;

    case 'submit_lyrics':
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            echo json_encode(['success' => false, 'message' => 'POST method required']);
            break;
        }
        $input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
        $title = trim($input['title'] ?? '');
        $lyrics = trim($input['lyrics'] ?? '');
        $name = trim($input['contributor_name'] ?? '');

        if (!$title || !$lyrics || !$name) {
            echo json_encode(['success' => false, 'message' => 'Song Title, Lyrics, and Contributor Name are required.']);
            break;
        }

        try {
            $stmt = $pdo->prepare("INSERT INTO submissions (title, lyrics, contributor_name) VALUES (?, ?, ?)");
            $stmt->execute([$title, $lyrics, $name]);
            echo json_encode(['success' => true, 'message' => 'Thank you! Your lyrics submission has been sent for admin review.']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Submission failed: ' . $e->getMessage()]);
        }
        break;

    case 'list_submissions':
        requireAdmin();
        try {
            $stmt = $pdo->query("SELECT * FROM submissions ORDER BY created_at DESC LIMIT 500");
            $rows = $stmt->fetchAll();
            echo json_encode(['success' => true, 'data' => $rows]);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
        break;

    case 'delete_submission':
        requireAdmin();
        $id = $_GET['id'] ?? '';
        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'Submission ID required']);
            break;
        }
        try {
            $stmt = $pdo->prepare("DELETE FROM submissions WHERE id = ?");
            $stmt->execute([$id]);
            echo json_encode(['success' => true, 'message' => 'Submission removed successfully.']);
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => 'Delete failed: ' . $e->getMessage()]);
        }
        break;

    default:
        http_response_code(404);
        echo json_encode(['success' => false, 'message' => 'Endpoint action not found.']);
        break;
}
