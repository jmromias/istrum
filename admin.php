<?php
/**
 * iStrum Admin Dashboard
 * Manage chord sheets, import legacy offline songs, and view visitor download logs.
 */
session_start();
require_once __DIR__ . '/db.php';

$loginError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['native_login'])) {
    $u = trim($_POST['username'] ?? '');
    $p = $_POST['password'] ?? '';
    if ($u !== '' && $p !== '') {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE LOWER(TRIM(username)) = LOWER(TRIM(?))");
        $stmt->execute([$u]);
        $user = $stmt->fetch();
        if ($user && (password_verify($p, $user['password_hash']) || password_verify(trim($p), $user['password_hash']))) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            header('Location: admin.php');
            exit;
        } else {
            $loginError = 'Incorrect username or password.';
        }
    } else {
        $loginError = 'Please enter both username and password.';
    }
}

$isLoggedIn = isset($_SESSION['user_id']);
$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover"/>
  <title>iStrum Admin Portal</title>
  <meta name="description" content="iStrum Admin Portal - Manage chord sheets, import hymns, and view analytics."/>
  <meta name="theme-color" content="#080808"/>
  <link rel="manifest" href="manifest.json"/>
  <link rel="icon" type="image/svg+xml" href="icons/icon.svg"/>
  <link rel="apple-touch-icon" href="icons/icon.svg"/>
  <meta name="mobile-web-app-capable" content="yes"/>
  <meta name="apple-mobile-web-app-capable" content="yes"/>
  <meta name="apple-mobile-web-app-title" content="iStrum Admin"/>
  
  <!-- CDNs for Exports -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <script src="https://unpkg.com/docx@8.5.0/build/index.js"></script>
  
  <link rel="stylesheet" href="style.css"/>
  <style>
    /* Admin custom styles */
    .admin-header-actions { display: flex; align-items: center; gap: 8px; }
    .migration-banner { background: rgba(245, 158, 11, 0.1); border: 1px solid rgba(245, 158, 11, 0.3); padding: 12px 18px; border-radius: var(--r-md); margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; }
    .migration-title { font-weight: 700; color: #fbbf24; font-size: 0.9rem; }
    .migration-desc { font-size: 0.8rem; color: var(--txt2); margin-top: 2px; }
  </style>
</head>
<body>

<!-- ══════════════════════════════════
     HEADER
     ════════════════════════════════════ -->
<header>
  <div class="header-inner">
    <a class="logo" href="index.php" title="iStrum">
      <span class="logo-wm"><span class="i">i</span><span class="s">Strum</span> <span class="badge-admin">Admin</span></span>
    </a>

    <div class="hdr-ctrls">
      <a class="btn btn-ghost hdr-portal-btn" href="index.php">🌐 Public</a>
      <button class="btn btn-ghost hdr-theme-btn" id="themeToggle" title="Toggle Theme"><span id="themeIcon">☀️</span> <span class="theme-lbl">Mode</span></button>
      <?php if ($isLoggedIn): ?>
        <button class="btn btn-danger hdr-logout-btn" id="logoutBtn" title="Logout">🚪 <span class="logout-lbl">Logout</span></button>
      <?php endif; ?>
    </div>
  </div>
</header>

<div id="app">

  <?php if (!$isLoggedIn): ?>
    <!-- ══════════════════════════════════
         ADMIN LOGIN CARD
         ════════════════════════════════════ -->
    <div class="admin-login-wrap">
      <div class="admin-login-card">
        <h1 class="login-title" style="margin-bottom: 20px;">Creator Authentication</h1>
        <div id="loginErrorMsg" style="<?php echo $loginError ? '' : 'display:none;'; ?> margin-bottom:14px; padding:10px 14px; background:rgba(239,68,68,0.12); border:1px solid rgba(239,68,68,0.3); border-radius:var(--r-sm); color:#f87171; font-size:0.85rem;">
          <?php echo htmlspecialchars($loginError); ?>
        </div>
        <form id="loginForm" method="POST" action="admin.php">
          <input type="hidden" name="native_login" value="1"/>
          <div class="form-group" style="margin-bottom: 12px; display:flex; flex-direction:column; gap:4px; text-align:left;">
            <label for="adminUser" class="form-label" style="font-weight:700; color:var(--txt-m); font-size:0.8rem;">Username</label>
            <input type="text" id="adminUser" name="username" class="form-control" placeholder="Enter Username (e.g. admin)" required spellcheck="false" autocomplete="username" autocapitalize="none" autocorrect="off" style="width:100%; padding:10px; background:rgba(255,255,255,0.02); border:1px solid var(--border); border-radius:var(--r-sm); color:var(--txt); outline:none;"/>
          </div>
          <div class="form-group" style="margin-bottom: 16px; display:flex; flex-direction:column; gap:4px; text-align:left;">
            <label for="adminPass" class="form-label" style="font-weight:700; color:var(--txt-m); font-size:0.8rem;">Password</label>
            <div style="position:relative; width:100%;">
              <input type="password" id="adminPass" name="password" class="form-control" placeholder="Enter Password" required spellcheck="false" autocomplete="current-password" autocapitalize="none" autocorrect="off" style="width:100%; padding:10px 38px 10px 10px; background:rgba(255,255,255,0.02); border:1px solid var(--border); border-radius:var(--r-sm); color:var(--txt); outline:none;"/>
              <button type="button" id="togglePassBtn" style="position:absolute; right:8px; top:50%; transform:translateY(-50%); background:none; border:none; color:var(--txt-m); cursor:pointer; padding:4px; font-size:0.9rem;" title="Show/Hide password">👁️</button>
            </div>
          </div>
          <button type="submit" id="authSubmitBtn" class="btn btn-primary" style="width:100%; padding:12px; font-size:0.9rem; margin-top:8px; font-weight:700;">Authenticate 🔑</button>
        </form>
      </div>
    </div>
    
    <script>
      const togglePassBtn = document.getElementById('togglePassBtn');
      if (togglePassBtn) {
        togglePassBtn.addEventListener('click', () => {
          const passInp = document.getElementById('adminPass');
          if (passInp.type === 'password') {
            passInp.type = 'text';
            togglePassBtn.textContent = '🔒';
          } else {
            passInp.type = 'password';
            togglePassBtn.textContent = '👁️';
          }
        });
      }

      document.getElementById('loginForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const username = document.getElementById('adminUser').value.trim();
        const password = document.getElementById('adminPass').value;
        const errBox = document.getElementById('loginErrorMsg');
        const submitBtn = document.getElementById('authSubmitBtn');
        
        if (submitBtn) submitBtn.disabled = true;
        try {
          const res = await fetch('api.php?action=login', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ username, password })
          });
          const data = await res.json();
          if (data.success) {
            window.location.reload();
          } else {
            if (errBox) {
              errBox.textContent = '❌ ' + (data.message || 'Authentication failed.');
              errBox.style.display = 'block';
            } else {
              alert('❌ Authentication failed: ' + data.message);
            }
          }
        } catch (e) {
          // Fallback to standard form submit if fetch fails
          document.getElementById('loginForm').submit();
        } finally {
          if (submitBtn) submitBtn.disabled = false;
        }
      });
    </script>
    
  <?php else: ?>
  
    <!-- ══════════════════════════════════
         ADMIN DASHBOARD (LOGGED IN)
         ════════════════════════════════════ -->
    
    <!-- Navigation Tabs -->
    <div class="admin-nav" style="margin-top: 30px;">
      <div class="admin-tabs">
        <div class="admin-tab active" data-target="songsManagerSection">Hymns Manager</div>
        <?php if ($isAdmin): ?>
          <div class="admin-tab" data-target="categoriesSection">Categories</div>
          <div class="admin-tab" data-target="analyticsSection">Analytics &amp; Downloads</div>
          <div class="admin-tab" data-target="requestsSection">Account Requests</div>
          <div class="admin-tab" data-target="feedbackSection">User Feedback</div>
          <div class="admin-tab" data-target="submissionsSection">Lyrics Submissions</div>
          <div class="admin-tab" data-target="usersSection">User Manager</div>
          <div class="admin-tab" data-target="backupSection">Backup & Restore</div>
        <?php endif; ?>
      </div>
      <div class="admin-header-actions" id="managerControls">
        <button class="btn btn-primary" id="createNewHymnBtn">New Song</button>
      </div>
    </div>

    <!-- Legacy Browser Migration Banner -->
    <div class="migration-banner hidden" id="migrationBanner">
      <div>
        <div class="migration-title">⚠️ Legacy Offline Songs Detected</div>
        <div class="migration-desc">We found <span id="legacyCount">0</span> songs saved in your browser's local storage. Would you like to sync them into the server database?</div>
      </div>
      <button class="btn btn-amber" id="triggerMigrationBtn">Sync to Database ☁️</button>
    </div>

    <!-- ── TAB 1: HYMNS MANAGER ── -->
    <section class="admin-section active" id="songsManagerSection">
      
      <!-- List of hymns (hidden when editor is open) -->
      <div id="hymnsListPanel">
        <div class="search-bar-wrap" style="max-width:100%; margin-bottom: 12px;">
          <input type="text" id="adminSearchInput" class="search-inp" placeholder="Filter songs by title..." spellcheck="false" autocomplete="off"/>
        </div>
        <!-- Category Filter Chips for Admin -->
        <div class="cat-filter-wrap" style="max-width:100%; margin-bottom: 20px;">
          <div class="cat-filter-scroll" id="adminCatFilterPills">
            <!-- Dynamically loaded -->
          </div>
        </div>
        <div class="song-grid" id="adminHymnsGrid">
          <!-- Loaded dynamically -->
          <div class="lib-empty">
            <div class="prog-spin"></div>
            <p class="lib-empty-txt">Loading your hymns library...</p>
          </div>
        </div>
      </div>

      <!-- Paste Lyrics Block (for creating a song) -->
      <div class="hero hidden" id="lyricsPastePanel">
        <h1 class="hero-title">Paste Hymn Lyrics</h1>
        <p class="hero-sub">Paste the lyrics below, choose an optional category, then click generate to place chords.</p>
        <div class="lyrics-wrap">
          <div style="margin-bottom:12px; display:flex; align-items:center; gap:8px;">
            <label style="font-size:0.82rem; font-weight:700; color:var(--txt-m);">Category:</label>
            <select id="newSongCategorySelect" class="admin-cat-select" style="min-width:180px;">
              <option value="">No Category</option>
            </select>
          </div>
          <textarea id="lyricsInput" placeholder="Enter lyrics here..." spellcheck="false"></textarea>
          <div class="input-acts">
            <button class="btn btn-primary" id="generateEditorBtn">Generate Chords Editor ✨</button>
            <button class="btn btn-ghost" id="cancelCreateBtn">Cancel</button>
          </div>
        </div>
      </div>

      <!-- Chords / Lyrics Editor Container -->
      <div id="editorContainer" class="hidden">
        <!-- Top toolbar -->
        <div class="ed-toolbar">
          <div class="ed-meta">
            <button class="btn btn-ghost" id="backToManagerBtn">← Back to List</button>
            <button class="btn btn-ghost" id="adminPrevBtn" title="Previous Song" disabled>◀ Prev</button>
            <button class="btn btn-ghost" id="adminNextBtn" title="Next Song" disabled>Next ▶</button>
            <div class="divider"></div>
            <label class="song-lbl" for="songTitleInput">Title:</label>
            <input type="text" id="songTitleInput" class="song-inp" placeholder="Untitled Song" maxlength="80"/>
            <label class="song-lbl" for="keySigInput" style="margin-left:6px;">Key:</label>
            <input type="text" id="keySigInput" class="song-inp" placeholder="C, G, etc." style="width:65px;" maxlength="10"/>
            <label class="song-lbl" for="songCategorySelect" style="margin-left:6px;">Category:</label>
            <select id="songCategorySelect" class="admin-cat-select" style="padding:4px 8px; font-size:0.78rem; max-width:140px;">
              <option value="">No Category</option>
            </select>
            <button class="btn btn-amber" style="margin-left:8px;" id="saveToDBBtn">💾 Save permanently</button>
            <div id="saveInd"><span class="save-dot"></span> Saved</div>
            <span class="last-sv" id="lastSvLabel"></span>
          </div>
          
          <div style="display:flex;gap:6px;flex-wrap:wrap;">
            <!-- Transpose Dropdown -->
            <details class="dropdown">
              <summary class="btn btn-ghost drop-btn" title="Transpose Key">🔼 Transpose ▾</summary>
              <div class="drop-content drop-left" style="min-width: 170px; padding: 10px; gap: 8px;">
                <div class="ctrl-grp" style="background:transparent; border:none; padding:0; justify-content:space-between;">
                  <span class="ctrl-lbl">Notation</span>
                  <button class="btn btn-ghost" id="flatsToggleAdmin" style="font-size:0.75rem;">Sharps</button>
                </div>
                <div class="divider" style="width:100%; height:1px; margin:4px 0;"></div>
                <div class="ctrl-grp" style="background:transparent; border:none; padding:0; justify-content:center; gap:4px;">
                  <button class="btn btn-tr" id="transposeDownAdmin">−</button>
                  <span class="tr-disp" id="transposeDisplayAdmin">±0</span>
                  <button class="btn btn-tr" id="transposeUpAdmin">+</button>
                  <button class="btn btn-ghost" id="transposeResetAdmin" style="padding:4px;font-size:.7rem;margin-left:4px;">↺</button>
                </div>
                <div style="font-size:.7rem;color:var(--txt-m);text-align:center;margin-top:2px;">Shifts the whole song's chords &amp; key</div>
              </div>
            </details>

            <!-- Format Menu Dropdown -->
            <details class="dropdown">
              <summary class="btn btn-ghost drop-btn" title="Format Options">🎨 Format ▾</summary>
              <div class="drop-content drop-left" style="min-width: 280px; padding: 12px; gap: 10px;">
                <div class="ctrl-grp" style="background:transparent; border:none; padding:0; justify-content:space-between;">
                  <span class="ctrl-lbl">Lyrics Font</span>
                  <div style="display:flex;align-items:center;background:var(--glass);border-radius:var(--r-xl);padding:2px;border:1px solid var(--border);">
                    <button class="btn btn-ghost" id="fontDec" style="padding:3px 8px;font-size:0.75rem;">A−</button>
                    <span class="fs-disp" id="fsDisp" style="width:36px;text-align:center;">14px</span>
                    <button class="btn btn-ghost" id="fontInc" style="padding:3px 8px;font-size:0.75rem;">A+</button>
                  </div>
                </div>
                <div class="ctrl-grp" style="background:transparent; border:none; padding:0; justify-content:space-between;">
                  <span class="ctrl-lbl">Chords Font</span>
                  <div style="display:flex;align-items:center;background:var(--glass);border-radius:var(--r-xl);padding:2px;border:1px solid var(--border);">
                    <button class="btn btn-ghost" id="cfontDec" style="padding:3px 8px;font-size:0.75rem;">A−</button>
                    <span class="fs-disp" id="cfsDisp" style="width:36px;text-align:center;">15px</span>
                    <button class="btn btn-ghost" id="cfontInc" style="padding:3px 8px;font-size:0.75rem;">A+</button>
                    <div class="divider" style="height:14px; margin:0 4px;"></div>
                    <input type="color" id="chordColorPicker" title="Color" value="#cba6f7" style="cursor:pointer; width:22px; height:22px; padding:0; border:1px solid rgba(168,85,247,0.5); border-radius:50%; background:transparent;" />
                    <button class="btn btn-ghost" id="resetColorBtn" style="padding:2px 4px;font-size:0.6rem;margin:0 2px;">↺</button>
                  </div>
                </div>
                <div class="ctrl-grp" style="background:transparent; border:none; padding:0; justify-content:space-between;">
                  <span class="ctrl-lbl">Alignment</span>
                  <div class="align-grp" style="background:var(--glass);border-radius:var(--r-xl);padding:2px;border:1px solid var(--border);">
                    <button class="btn btn-ghost active" id="alLeft">≡←</button>
                    <button class="btn btn-ghost" id="alCenter">≡</button>
                    <button class="btn btn-ghost" id="alRight">→≡</button>
                    <button class="btn btn-ghost" id="alJust">⇔</button>
                  </div>
                </div>
                <div class="ctrl-grp" style="background:transparent; border:none; padding:0; justify-content:space-between;">
                  <span class="ctrl-lbl">Page</span>
                  <div style="display:flex; gap:2px; background:var(--glass);border-radius:var(--r-xl);padding:2px;border:1px solid var(--border);">
                    <button class="btn btn-ghost active" id="portraitBtn">↕ Port</button>
                    <button class="btn btn-ghost" id="landscapeBtn">↔ Land</button>
                  </div>
                </div>
              </div>
            </details>

            <!-- Footer (visible button) -->
            <button class="btn btn-ghost" id="editFooterBtnTop" title="Customize Sheet Footer">🏷 Footer</button>

            <!-- Download Dropdown -->
            <details class="dropdown" id="adminDownloadDropdown">
              <summary class="btn btn-primary drop-btn" id="adminDlMainBtn" title="Download Hymn Sheet">📥 Download ▾</summary>
              <div class="drop-content drop-left" style="min-width: 175px; padding: 8px;">
                <button type="button" class="btn btn-ghost" id="adminDlPngBtn" style="width:100%; justify-content:flex-start; gap:8px;">🖼️ PNG Image</button>
                <button type="button" class="btn btn-ghost" id="adminDlPdfBtn" style="width:100%; justify-content:flex-start; gap:8px;">📄 PDF Document</button>
              </div>
            </details>

            <!-- Actions Dropdown -->
            <details class="dropdown">
              <summary class="btn btn-ghost drop-btn" title="Actions Menu">🛠 Actions ▾</summary>
              <div class="drop-content drop-left">
                <button type="button" class="btn btn-ghost" id="adminDlPngBtnAction">🖼️ Download PNG</button>
                <button type="button" class="btn btn-ghost" id="adminDlPdfBtnAction">📄 Download PDF</button>
                <button type="button" class="btn btn-ghost" id="editLyricsBtn">✏️ Edit Lyrics</button>
                <button type="button" class="btn btn-ghost" id="editFooterBtn">🏷 Customize Footer</button>
                <button type="button" class="btn btn-danger" style="background:rgba(239,68,68,0.12)" id="clearAllChordsBtn">🗑 Clear Chords</button>
                <button type="button" class="btn btn-danger" id="deleteSongBtn">🗑 Delete Song</button>
              </div>
            </details>
          </div>
        </div>

        <!-- Canvas (Editing Paper Sheet) -->
        <div class="canvas-wrap">
          <div id="editorCanvas">
            <div id="songTitleDisplay" style="display:none;"></div>
            <div id="linesContainer"></div>
          </div>
        </div>
      </div>
    </section>

    <!-- ── TAB: CATEGORIES MANAGER ── -->
    <section class="admin-section" id="categoriesSection">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; flex-wrap:wrap; gap:12px;">
        <div>
          <h2 class="section-title" style="font-family:var(--font-d); font-size:1.4rem; font-weight:700; margin:0 0 4px;">Hymn Categories</h2>
          <p class="section-desc" style="color:var(--txt2); font-size:0.85rem; margin:0;">Create, organize, or delete categories. If a category is deleted, all hymns inside it are automatically moved to <strong>No Category</strong>.</p>
        </div>
        <button class="btn btn-primary" id="openAddCategoryModalBtn">➕ Add Category</button>
      </div>
      <div class="table-responsive">
        <table class="fancy-table" id="categoriesTable">
          <thead>
            <tr>
              <th>Category Name</th>
              <th>Assigned Hymns</th>
              <th style="text-align:right;">Actions</th>
            </tr>
          </thead>
          <tbody id="categoriesTableBody">
            <tr>
              <td colspan="3" style="text-align:center; padding:32px; color:var(--txt-m);">Loading categories...</td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <!-- ── TAB 2: ANALYTICS & DOWNLOAD LOGS ── -->
    <section class="admin-section" id="analyticsSection">
      
      <!-- Metric Cards Grid -->
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon">👁️</div>
          <div class="stat-info">
            <div class="stat-val" id="statPageViews">0</div>
            <div class="stat-lbl">Total Site Views</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">👥</div>
          <div class="stat-info">
            <div class="stat-val" id="statUniqueVisitors">0</div>
            <div class="stat-lbl">Unique Visitors</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">📈</div>
          <div class="stat-info">
            <div class="stat-val" id="statTodayViews">0</div>
            <div class="stat-lbl">Views Today</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">📥</div>
          <div class="stat-info">
            <div class="stat-val" id="statDownloads">0</div>
            <div class="stat-lbl">Total Downloads</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">⛪</div>
          <div class="stat-info">
            <div class="stat-val" id="statChurches">0</div>
            <div class="stat-lbl">Active Churches</div>
          </div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">🎵</div>
          <div class="stat-info">
            <div class="stat-val" id="statSongs">0</div>
            <div class="stat-lbl">Total Chords Sheets</div>
          </div>
        </div>
      </div>

      <!-- Download logs table -->
      <h2 style="font-family:var(--font-d); font-size:1.2rem; font-weight:700; margin-bottom:16px;">Download History Log</h2>
      <div class="table-responsive">
        <table class="fancy-table" id="logsTable">
          <thead>
            <tr>
              <th>Download Date</th>
              <th>Hymn Title</th>
              <th>Viewer Name</th>
              <th>Viewer Church</th>
              <th>Format</th>
            </tr>
          </thead>
          <tbody id="logsTableBody">
            <tr>
              <td colspan="5" style="text-align:center; padding:32px; color:var(--txt-m);">Loading download statistics logs...</td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Visitor / Page views log table -->
      <h2 style="font-family:var(--font-d); font-size:1.2rem; font-weight:700; margin-top:32px; margin-bottom:16px;">Recent Site Visitors &amp; Views Log</h2>
      <div class="table-responsive">
        <table class="fancy-table" id="viewsTable">
          <thead>
            <tr>
              <th>Visited At</th>
              <th>Page / Section</th>
              <th>Hymn Viewed</th>
            </tr>
          </thead>
          <tbody id="viewsTableBody">
            <tr>
              <td colspan="3" style="text-align:center; padding:32px; color:var(--txt-m);">Loading visitor logs...</td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>
    
    <!-- ── TAB 3: ACCOUNT REQUESTS ── -->
    <section class="admin-section" id="requestsSection">
      <h2 class="section-title" style="font-family:var(--font-d); font-size:1.4rem; font-weight:700; margin-bottom:8px;">Account Access Requests</h2>
      <p class="section-desc" style="color:var(--txt2); font-size:0.85rem; margin-bottom: 20px;">Access requests submitted by visitors from the landing page. Click Approve to grant access, which will allow you to instantly generate their login details.</p>
      <div class="table-responsive">
        <table class="fancy-table">
          <thead>
            <tr>
              <th>Requested At</th>
              <th>Email Address</th>
              <th>Message / Church</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody id="requestsTableBody">
            <tr>
              <td colspan="5" style="text-align:center; padding:32px; color:var(--txt-m);">Loading requests...</td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <!-- ── TAB 4: USER MANAGER ── -->
    <section class="admin-section" id="usersSection">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; flex-wrap:wrap; gap:10px;">
        <h2 class="section-title" style="font-family:var(--font-d); font-size:1.4rem; font-weight:700; margin:0;">Registered Creators</h2>
        <button class="btn btn-primary" id="openCreateUserModalBtn">➕ Create User Account</button>
      </div>
      <p class="section-desc" style="color:var(--txt2); font-size:0.85rem; margin-bottom: 20px;">Manage creator accounts who are authorized to log in and manage their own hymns on the dashboard.</p>
      <div class="table-responsive">
        <table class="fancy-table">
          <thead>
            <tr>
              <th>User ID</th>
              <th>Username</th>
              <th>Role</th>
              <th>Registered At</th>
            </tr>
          </thead>
          <tbody id="usersTableBody">
            <tr>
              <td colspan="4" style="text-align:center; padding:32px; color:var(--txt-m);">Loading users...</td>
            </tr>
          </tbody>
        </table>
      </div>
    </section>

    <!-- ── TAB 4: USER FEEDBACK ── -->
    <section class="admin-section" id="feedbackSection">
      <h2 class="section-title" style="font-family:var(--font-d); font-size:1.4rem; font-weight:700; margin-bottom:8px;">User Feedback Reports</h2>
      <p class="section-desc" style="color:var(--txt2); font-size:0.85rem; margin-bottom: 24px;">Reports submitted by public users regarding wrong chords, lyrics errors, or spelling mistakes.</p>
      
      <div class="table-responsive">
        <table class="fancy-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Song Title</th>
              <th>Reporter</th>
              <th>Type</th>
              <th>Message</th>
              <th>Date</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody id="feedbackTableBody">
            <tr><td colspan="8" style="text-align:center; padding:20px;">Loading feedback reports...</td></tr>
          </tbody>
        </table>
      </div>
    </section>

    <!-- ── TAB: LYRICS SUBMISSIONS (WANNA HELP) ── -->
    <section class="admin-section" id="submissionsSection">
      <h2 class="section-title" style="font-family:var(--font-d); font-size:1.4rem; font-weight:700; margin-bottom:8px;">User Lyrics Submissions</h2>
      <p class="section-desc" style="color:var(--txt2); font-size:0.85rem; margin-bottom: 24px;">Lyrics contributed by public users. Click <strong>"➕ Add &amp; Input Chords"</strong> to open directly in the editor and add guitar chords!</p>
      
      <div class="table-responsive">
        <table class="fancy-table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Song Title</th>
              <th>Contributor</th>
              <th>Lyrics Preview</th>
              <th>Submitted Date</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody id="submissionsTableBody">
            <tr><td colspan="6" style="text-align:center; padding:20px;">Loading submissions...</td></tr>
          </tbody>
        </table>
      </div>
    </section>

    <!-- ── TAB 5: BACKUP & RESTORE ── -->
    <section class="admin-section" id="backupSection">
      <h2 class="section-title" style="font-family:var(--font-d); font-size:1.4rem; font-weight:700; margin-bottom:8px;">Backup & Restore Database</h2>
      <p class="section-desc" style="color:var(--txt2); font-size:0.85rem; margin-bottom: 24px;">Export database contents to a local JSON backup file or restore them from an uploaded backup JSON file.</p>
      
      <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap:20px; max-width: 750px;">
        <div class="stat-card" style="flex-direction:column; align-items:flex-start; gap:12px; padding:24px;">
          <div style="font-weight:700; color:var(--txt); font-size:1.1rem;">📥 Export Full Backup</div>
          <p style="font-size:0.8rem; color:var(--txt2); line-height:1.5;">Downloads a single JSON archive file containing all songs, downloads log, user accounts, and registration requests.</p>
          <a class="btn btn-primary" href="api.php?action=backup_db" download style="margin-top:12px; width:100%; justify-content:center; padding:12px;">Generate JSON Backup</a>
        </div>
        
        <div class="stat-card" style="flex-direction:column; align-items:flex-start; gap:12px; padding:24px;">
          <div style="font-weight:700; color:var(--txt); font-size:1.1rem;">📤 Restore Full Backup</div>
          <p style="font-size:0.8rem; color:var(--txt2); line-height:1.5; color: var(--red);">Warning: Uploading a backup will replace all current database records with the backup data.</p>
          <form id="restoreForm" style="display:flex; flex-direction:column; gap:10px; width:100%; margin-top:8px;">
            <input type="file" id="backupFileInput" accept=".json" required style="font-size:0.8rem; color:var(--txt2); background:transparent; width:100%;" />
            <button type="submit" class="btn btn-danger" style="width:100%; justify-content:center; padding:12px; font-weight:700;">Restore Database ⚠️</button>
          </form>
        </div>
      </div>
    </section>

  <?php endif; ?>

</div>

<!-- ══════════════════════════════════
     MODALS
     ════════════════════════════════════ -->

<!-- Confirm Modal Overlay -->
<div id="confirmModal" class="modal-overlay" role="dialog" aria-modal="true">
  <div class="modal-card" style="max-width:440px;">
    <div class="modal-hdr">
      <span class="modal-title" id="confirmTitle">Confirm Action</span>
    </div>
    <p class="confirm-msg" id="confirmMsg"></p>
    <div class="modal-foot">
      <button class="btn btn-ghost" id="confirmCancelBtn">Cancel</button>
      <button class="btn btn-danger" id="confirmOkBtn">Confirm</button>
    </div>
  </div>
</div>

<!-- Create User Modal Overlay -->
<div id="createUserModal" class="modal-overlay" role="dialog" aria-modal="true">
  <div class="modal-card" style="max-width: 440px;">
    <div class="modal-hdr">
      <span class="modal-title">👤 Create Creator Account</span>
      <button class="modal-close" id="createUserModalClose">×</button>
    </div>
    <form id="createUserForm" style="display:flex; flex-direction:column; gap:12px; padding:18px;">
      <div style="display:flex; flex-direction:column; gap:4px;">
        <label class="form-label" style="font-weight:700; color:var(--txt-m);">Username</label>
        <input type="text" id="newUsername" class="form-control" required placeholder="e.g. pastor1" style="width: 100%; padding: 10px; background: rgba(255,255,255,0.02); border: 1px solid var(--border); border-radius: var(--r-sm); color: var(--txt); outline: none;" />
      </div>
      <div style="display:flex; flex-direction:column; gap:4px;">
        <label class="form-label" style="font-weight:700; color:var(--txt-m);">Password</label>
        <input type="password" id="newPassword" class="form-control" required placeholder="Min 6 characters" style="width: 100%; padding: 10px; background: rgba(255,255,255,0.02); border: 1px solid var(--border); border-radius: var(--r-sm); color: var(--txt); outline: none;" />
      </div>
      <div style="display:flex; flex-direction:column; gap:4px;">
        <label class="form-label" style="font-weight:700; color:var(--txt-m);">Role</label>
        <select id="newRole" class="form-control" style="background:var(--bg-card); color:var(--txt); border:1px solid var(--border); padding:8px; border-radius:var(--r-sm); outline: none;">
          <option value="user">User (Creator)</option>
          <option value="admin">Admin (Super User)</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary" style="margin-top:12px; padding:12px; justify-content:center; font-weight: 700;">Create Account</button>
    </form>
  </div>
</div>

<!-- Create Category Modal Overlay -->
<div id="addCategoryModal" class="modal-overlay" role="dialog" aria-modal="true">
  <div class="modal-card" style="max-width: 440px;">
    <div class="modal-hdr">
      <span class="modal-title">➕ Create Hymn Category</span>
      <button class="modal-close" id="addCategoryModalClose">×</button>
    </div>
    <form id="addCategoryForm" style="display: flex; flex-direction: column; gap: 14px; padding: 18px;">
      <div style="display:flex; flex-direction:column; gap:4px;">
        <label for="newCategoryNameInput" class="form-label" style="font-weight:700; color:var(--txt-m);">Category Name</label>
        <input type="text" id="newCategoryNameInput" class="form-control" placeholder="e.g. Worship, Offertory, Youth" required spellcheck="false" style="background:var(--bg-card); color:var(--txt); border:1px solid var(--border); padding:10px; border-radius:var(--r-sm); outline: none;"/>
      </div>
      <div style="font-size:0.78rem; color:var(--txt-m); line-height:1.4;">
        ℹ️ Newly created categories will immediately be available for assigning to hymns and filtering in the library.
      </div>
      <button type="submit" class="btn btn-primary" style="margin-top:4px; padding:12px; justify-content:center; font-weight: 700;">Save Category</button>
    </form>
  </div>
</div>

<!-- Preview Submission Modal Overlay -->
<div id="previewSubmissionModal" class="modal-overlay" role="dialog" aria-modal="true">
  <div class="modal-card" style="max-width: 650px;">
    <div class="modal-hdr">
      <span class="modal-title">👁️ Lyrics Submission Preview</span>
      <button class="modal-close" id="previewSubModalClose">×</button>
    </div>
    <div style="padding: 18px 22px; display: flex; flex-direction: column; gap: 16px;">
      
      <!-- Meta Card -->
      <div style="background: var(--bg2); border: 1px solid var(--border); border-radius: var(--r-md); padding: 14px 18px;">
        <div style="display:flex; justify-content:space-between; align-items:flex-start; gap:10px; flex-wrap:wrap;">
          <div>
            <h3 id="admPrevSubTitle" style="font-family:var(--font-d); font-size:1.3rem; font-weight:800; color:var(--txt); margin:0 0 4px;">Song Title</h3>
            <div id="admPrevSubContrib" style="font-size:0.85rem; color:var(--txt-m); font-weight:600;">Contributed by: Brother John - Faith Church</div>
          </div>
          <div id="admPrevSubDate" style="font-size:0.75rem; color:var(--txt-m); background:rgba(0,0,0,0.05); padding:4px 8px; border-radius:var(--r-sm);">Date</div>
        </div>
        <div style="display:flex; gap:12px; margin-top:10px; font-size:0.78rem; color:var(--txt-m);">
          <span>📊 <strong id="admPrevSubLines">0</strong> lines</span>
          <span>📝 <strong id="admPrevSubWords">0</strong> words</span>
        </div>
      </div>

      <!-- Sheet Lyrics Box -->
      <div>
        <label class="form-label" style="font-weight:700; color:var(--txt-m); margin-bottom:6px; display:block;">Submitted Lyrics Content</label>
        <div id="admPrevSubLyricsBox" class="sub-lyr-preview-card" style="min-height: 220px; max-height: 360px; font-family:var(--font-m); line-height:1.8; white-space:pre-wrap; word-break:break-word;">
        </div>
      </div>

      <!-- Footer Buttons -->
      <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 6px; flex-wrap: wrap; gap: 8px;">
        <button type="button" class="btn btn-ghost" id="admPrevSubCopyBtn">📋 Copy Clean Lyrics</button>
        <div style="display: flex; gap: 8px;">
          <button type="button" class="btn btn-ghost" id="admPrevSubCloseBtn">Close</button>
          <button type="button" class="btn btn-primary" id="admPrevSubImportBtn">➕ Add &amp; Input Chords</button>
        </div>
      </div>

    </div>
  </div>
</div>

<!-- Customize Footer Modal Overlay -->
<div id="footerModal" class="modal-overlay" role="dialog" aria-modal="true">
  <div class="modal-card" style="max-width:440px;">
    <div class="modal-hdr">
      <span class="modal-title">🏷 Customize Sheet Footer</span>
      <button class="modal-close" id="footerCloseBtn">×</button>
    </div>
    <div class="modal-body" style="display:flex; flex-direction:column; gap:12px;">
      <!-- Centralize footer toggle -->
      <div class="footer-centralize">
        <label class="switch">
          <input type="checkbox" id="footerCentralizedChk" />
          <span class="slider"></span>
        </label>
        <div class="fc-text">
          <div class="fc-title">Centralize footer for all songs</div>
          <div class="fc-desc" id="footerModeDesc">When ON, one footer name is used on every song. When OFF, each song's footer can be edited individually (admin only).</div>
        </div>
      </div>

      <div id="footerFields">
        <div>
          <label style="display:block;margin-bottom:4px;font-size:.85rem;color:var(--txt-m);">Ministry / Owner Name</label>
          <input type="text" id="wmNameInp" class="song-inp" style="width:100%;max-width:100%;font-size:1rem;" maxlength="50" placeholder="siirmoshii">
        </div>
        <div>
          <label style="display:block;margin-bottom:4px;font-size:.85rem;color:var(--txt-m);">Sub Title</label>
          <input type="text" id="wmMinInp" class="song-inp" style="width:100%;max-width:100%;font-size:1rem;" maxlength="50" placeholder="Music Ministry">
        </div>
        <div>
          <label style="display:block;margin-bottom:4px;font-size:.85rem;color:var(--txt-m);">Tagline</label>
          <input type="text" id="wmGloryInp" class="song-inp" style="width:100%;max-width:100%;font-size:1rem;" maxlength="80" placeholder="All Glory Belongs To God">
        </div>
      </div>
      <div id="footerCentralizedNote" class="footer-note" style="display:none;">
        ✅ This footer will be applied to <strong>every song</strong> on the site.
      </div>
    </div>
    <div class="modal-foot">
      <button class="btn btn-ghost" id="footerCancelBtn">Cancel</button>
      <button class="btn btn-primary" id="footerSaveBtn">Save & Apply</button>
    </div>
  </div>
</div>

<!-- Paste Lyrics Modal Overlay -->
<div id="pasteModal" class="modal-overlay" role="dialog" aria-modal="true">
  <div class="modal-card" style="max-width:580px;">
    <div class="modal-hdr">
      <span class="modal-title">✏️ Edit Hymn Lyrics</span>
      <button class="modal-close" id="pasteClose">×</button>
    </div>
    <div class="modal-body">
      <textarea id="modalLyricsInput" placeholder="Paste your new lyrics layout here…" spellcheck="false"></textarea>
    </div>
    <div class="modal-foot">
      <button class="btn btn-ghost" id="modalCancelBtn">Cancel</button>
      <button class="btn btn-primary" id="modalApplyBtn">Re-generate Sheets ✨</button>
    </div>
  </div>
</div>

<!-- ══════════════════════════════════
     MODAL: ADMIN DOWNLOAD HYMN (PNG & PDF)
     ════════════════════════════════════ -->
<div id="adminDownloadModal" class="modal-overlay" role="dialog" aria-modal="true">
  <div class="modal-card" style="max-width: 460px;">
    <div class="modal-hdr">
      <span class="modal-title">📥 Download Hymn Sheet</span>
      <button class="modal-close" id="adminDlModalClose">×</button>
    </div>
    <form id="adminDownloadForm">
      <div class="modal-body" style="display:flex; flex-direction:column; gap:16px;">
        <div style="background:var(--glass); border:1px solid var(--border); border-radius:var(--r-md); padding:12px 14px;">
          <div style="font-size:0.75rem; color:var(--txt-m); text-transform:uppercase; font-weight:700; letter-spacing:0.05em;">Hymn Sheet</div>
          <div id="adminDlSongTitleDisp" style="font-size:1.1rem; font-weight:700; color:var(--txt); margin-top:2px;">Song Title</div>
        </div>

        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Select File Format</label>
          <div class="dl-format-grp">
            <button type="button" class="dl-format-btn active" data-format="PNG" id="adminDlFormatPng">
              <span style="font-size:1.4rem;">🖼️</span>
              <span style="font-weight:700; font-size:0.92rem;">PNG Image</span>
              <span style="font-size:0.72rem; color:var(--txt-m);">Crisp High-Res Image</span>
            </button>
            <button type="button" class="dl-format-btn" data-format="PDF" id="adminDlFormatPdf">
              <span style="font-size:1.4rem;">📄</span>
              <span style="font-weight:700; font-size:0.92rem;">PDF Document</span>
              <span style="font-size:0.72rem; color:var(--txt-m);">Print-Ready A4 PDF</span>
            </button>
          </div>
        </div>

        <div class="form-group" style="margin-bottom:0;">
          <label for="adminDlViewerName" class="form-label">Creator / User Name</label>
          <input type="text" id="adminDlViewerName" class="form-control" placeholder="e.g. Admin / Pastor" required spellcheck="false"/>
        </div>

        <div class="form-group" style="margin-bottom:0;">
          <label for="adminDlViewerChurch" class="form-label">Church / Ministry</label>
          <input type="text" id="adminDlViewerChurch" class="form-control" placeholder="e.g. Blessed Hope Bible Baptist Church" required spellcheck="false"/>
        </div>

        <div style="font-size:0.76rem; color:var(--txt-m); line-height:1.4; display:flex; align-items:center; gap:6px;">
          <span>ℹ️</span> <span>Exported sheets default to a <strong>clean white background</strong> for easy printing.</span>
        </div>
      </div>
      <div class="modal-foot">
        <button type="button" class="btn btn-ghost" id="adminDlCancelBtn">Cancel</button>
        <button type="submit" class="btn btn-primary" id="adminDlConfirmBtn" style="padding:10px 20px; font-weight:700;">Download Sheet 🚀</button>
      </div>
    </form>
  </div>
</div>

<!-- Progress Overlay -->
<div id="progressOverlay" role="status">
  <div class="prog-card">
    <div class="prog-spin"></div>
    <p class="prog-txt" id="progTxt">Processing…</p>
  </div>
</div>

<!-- Toast -->
<div id="toast" role="alert"></div>

<!-- Sticky Keyboard for Chords Editing (Mobile Friendly) -->
<div id="stickyKbd" class="sticky-kbd">
  <div id="kbdRootsView">
    <div class="kbd-title">Select Chord</div>
    <div class="kbd-row" style="margin-bottom:6px; max-width:650px; margin: 0 auto 6px auto; width:100%;">
      <div class="kbd-btn action-btn" id="kbdTypeBtn">⌨️ Type</div>
      <div class="kbd-btn action-btn" id="kbdSpaceBtn">␣ Space</div>
      <div class="kbd-btn action-btn" id="kbdDelBtn">⌫ Del</div>
      <div class="kbd-btn action-btn" id="kbdDoneBtn">✅ Done</div>
    </div>
    <div class="kbd-scroll-container">
      <div class="kbd-scroll-wrapper">
        <div class="kbd-scroll-row" id="kbdMajorsRow"></div>
        <div class="kbd-scroll-row" id="kbdMinorsRow"></div>
        <div class="kbd-scroll-row" id="kbd7thsRow"></div>
      </div>
    </div>
  </div>
</div>

<!-- ══════════════════════════════════
     JAVASCRIPT LOGIC
     ════════════════════════════════════ -->
<script>
'use strict';

<?php if ($isLoggedIn): ?>
/* ══════════════════════════════════════════════════════════
   CONSTANTS (CHORDS)
   ══════════════════════════════════════════════════════════ */
const CHROMATIC_SHARP = ['C','C#','D','D#','E','F','F#','G','G#','A','A#','B'];
const CHROMATIC_FLAT  = ['C','Db','D','Eb','E','F','Gb','G','Ab','A','Bb','B'];
const CHROMATIC = CHROMATIC_SHARP;
const SUFFIXES   = ['','m','7','m7','maj7','sus4','dim','aug'];
const FS_MIN = 10, FS_MAX = 28, FS_DEF = 14;
const CFS_DEF = 15; // Default chords font size (px)

/* ══════════════════════════════════════════════════════════
   CHORD TRANSPOSING HELPERS
   ══════════════════════════════════════════════════════════ */
function transposeChord(chord, steps) {
  if (!chord || !chord.trim()) return chord;
  if (chord.includes(' ')) {
    const parts = chord.split(/(\s+)/);
    return parts.map(p => p.trim() ? transposeSingleChord(p, steps) : p).join('');
  }
  return transposeSingleChord(chord, steps);
}

function transposeSingleChord(c, steps) {
  if (!c || !c.trim()) return c;
  const chordVal = c.trim();
  if (chordVal.includes('/')) {
    return chordVal.split('/').map(part => transposeSingleChord(part, steps)).join('/');
  }
  const match = chordVal.match(/^([A-Ga-g][#b♭♯]?)(.*)$/);
  if (!match) return c;

  const rawRoot = match[1];
  const suffix = match[2];
  const normalizedRoot = rawRoot.charAt(0).toUpperCase() + rawRoot.slice(1).replace('♭', 'b').replace('♯', '#');

  const sharpMap = {'C':0,'C#':1,'D':2,'D#':3,'E':4,'F':5,'F#':6,'G':7,'G#':8,'A':9,'A#':10,'B':11};
  const flatMap  = {'C':0,'Db':1,'D':2,'Eb':3,'E':4,'F':5,'Gb':6,'G':7,'Ab':8,'A':9,'Bb':10,'B':11};

  let idx = -1;
  if (sharpMap.hasOwnProperty(normalizedRoot)) idx = sharpMap[normalizedRoot];
  else if (flatMap.hasOwnProperty(normalizedRoot)) idx = flatMap[normalizedRoot];
  else if (normalizedRoot === 'Cb') idx = 11;
  else if (normalizedRoot === 'B#') idx = 0;
  else if (normalizedRoot === 'Fb') idx = 4;
  else if (normalizedRoot === 'E#') idx = 5;

  if (idx === -1) return c;
  const targetScale = state.useFlats ? CHROMATIC_FLAT : CHROMATIC_SHARP;
  const newIndex = ((idx + steps) % 12 + 12) % 12;
  return targetScale[newIndex] + suffix;
}

// First chord root found in the song (used as the basis for the key signature)
function firstChordRoot() {
  for (const line of state.lines) {
    if (line.words) {
      for (const w of line.words) {
        if (w.chord && w.chord.trim()) {
          const m = w.chord.trim().match(/^([A-Ga-g][#b♭♯]?)/);
          return m ? m[1] : null;
        }
      }
    }
  }
  return null;
}

// Resolve the key signature to display: explicit key or first chord root, transposed by transposeSteps
function displayKeySignature() {
  let base = (state.keySignature && state.keySignature.trim()) ? state.keySignature.trim() : (firstChordRoot() || '');
  if (!base) return '';
  return transposeChord(base, state.transposeSteps);
}

/* ══════════════════════════════════════════════════════════
   STATE
   ══════════════════════════════════════════════════════════ */
const state = {
  activeSongId:  null,
  songTitle:     '',
  lines:         [],
  wrapLines:     true,
  useFlats:      false,
  transposeSteps:0,
  isDarkMode:    true,
  fontSize:      FS_DEF,
  chordFontSize: CFS_DEF,
  chordColor:    '',
  orientation:   'portrait',
  alignment:     'left',
  wmName:        'siirmoshii',
  wmMin:         'Music Ministry',
  wmGlory:       'All Glory Belongs To God',
  keySignature:  '',
  category:      ''
};

let allHymns = []; // Local cache of library
let availableCategories = []; // Categories list
let currentAdminCategoryFilter = 'all'; // 'all', '__none__', or category name
let currentAdminSearchTerm = '';
let activeInp = null; // Currently selected chord input (desktop)
let isSaving = false; // Prevents overlapping saves
let siteSettings = null; // Global site settings (footer centralization, etc.)

/* ══════════════════════════════════════════════════════════
   TAB SWITCHING & VIEW LOADING
   ══════════════════════════════════════════════════════════ */
document.querySelectorAll('.admin-tab').forEach(tab => {
  tab.addEventListener('click', e => {
    document.querySelectorAll('.admin-tab').forEach(t => t.classList.remove('active'));
    document.querySelectorAll('.admin-section').forEach(s => s.classList.remove('active'));
    
    e.target.classList.add('active');
    const sectionId = e.target.dataset.target;
    document.getElementById(sectionId).classList.add('active');
    
    if (sectionId === 'songsManagerSection') {
      document.getElementById('managerControls').classList.remove('hidden');
      loadHymnsList();
      loadCategoriesData();
    } else {
      document.getElementById('managerControls').classList.add('hidden');
      if (sectionId === 'categoriesSection') {
        loadCategoriesData();
      } else if (sectionId === 'analyticsSection') {
        loadAnalyticsData();
      } else if (sectionId === 'requestsSection') {
        loadRequestsData();
      } else if (sectionId === 'feedbackSection') {
        loadFeedbackData();
      } else if (sectionId === 'submissionsSection') {
        loadSubmissionsData();
      } else if (sectionId === 'usersSection') {
        loadUsersData();
      }
    }
  });
});

/* ══════════════════════════════════════════════════════════
   LOGOUT
   ══════════════════════════════════════════════════════════ */
document.getElementById('logoutBtn').addEventListener('click', async () => {
  try {
    const res = await fetch('api.php?action=logout');
    const data = await res.json();
    if (data.success) {
      window.location.reload();
    }
  } catch (e) {
    toast('❌ Error connecting to server.');
  }
});

/* ══════════════════════════════════════════════════════════
   CATEGORY MANAGEMENT OPERATIONS
   ══════════════════════════════════════════════════════════ */

// Load categories list and counts
async function loadCategoriesData() {
  try {
    const res = await fetch('api.php?action=list_categories');
    const data = await res.json();
    if (data.success) {
      availableCategories = data.categories || [];
      renderCategoriesTable(availableCategories, data.counts || {});
      updateCategoryDropdowns();
      renderAdminCategoryFilterPills();
    }
  } catch (e) {
    console.warn('Error loading categories:', e);
  }
}

function updateCategoryDropdowns() {
  const sels = ['songCategorySelect', 'newSongCategorySelect'];
  sels.forEach(id => {
    const sel = document.getElementById(id);
    if (!sel) return;
    const curVal = sel.value;
    sel.innerHTML = '<option value="">No Category</option>';
    availableCategories.forEach(cat => {
      const opt = document.createElement('option');
      opt.value = cat;
      opt.textContent = cat;
      sel.appendChild(opt);
    });
    sel.value = curVal;
  });
}

function renderCategoriesTable(categories, counts) {
  const tbody = document.getElementById('categoriesTableBody');
  if (!tbody) return;
  tbody.innerHTML = '';

  if (!categories.length) {
    tbody.innerHTML = '<tr><td colspan="3" style="text-align:center; padding:32px; color:var(--txt-m);">No categories found. Click "+ Add Category" to create one.</td></tr>';
    return;
  }

  categories.forEach(cat => {
    const tr = document.createElement('tr');
    const count = counts[cat] || 0;
    
    tr.innerHTML = `
      <td style="font-weight:700; color:var(--txt);">${escapeHTML(cat)}</td>
      <td><span class="sc-tag sc-tag-cat">${count} hymn${count === 1 ? '' : 's'}</span></td>
      <td style="text-align:right;">
        <button class="btn btn-danger btn-del-cat" style="padding:5px 12px; font-size:0.8rem;">🗑 Delete</button>
      </td>
    `;

    tr.querySelector('.btn-del-cat').addEventListener('click', () => {
      showConfirm({
        title: 'Delete Category',
        msg: `Are you sure you want to delete category "${cat}"?\nAll ${count} hymn(s) currently in this category will automatically be moved to "No Category".`,
        okLabel: 'Delete & Move to No Category',
        danger: true,
        onOk: async () => {
          progress(true, 'Deleting category…');
          try {
            const res = await fetch('api.php?action=delete_category', {
              method: 'POST',
              headers: { 'Content-Type': 'application/json' },
              body: JSON.stringify({ name: cat })
            });
            const resData = await res.json();
            if (resData.success) {
              toast(`🗑 Category "${cat}" deleted! Assigned hymns moved to "No Category".`);
              loadCategoriesData();
              loadHymnsList();
            } else {
              toast('❌ ' + resData.message);
            }
          } catch (err) {
            toast('❌ Error contacting server.');
          } finally {
            progress(false);
          }
        }
      });
    });

    tbody.appendChild(tr);
  });
}

function renderAdminCategoryFilterPills() {
  const container = document.getElementById('adminCatFilterPills');
  if (!container) return;
  container.innerHTML = '';

  const allBtn = document.createElement('button');
  allBtn.type = 'button';
  allBtn.className = 'cat-pill' + (currentAdminCategoryFilter === 'all' ? ' active' : '');
  allBtn.innerHTML = `<span>All Hymns</span> <span class="cat-count">${allHymns.length}</span>`;
  allBtn.addEventListener('click', () => { currentAdminCategoryFilter = 'all'; renderAdminCategoryFilterPills(); applyAdminHymnFilters(); });
  container.appendChild(allBtn);

  const noneCount = allHymns.filter(s => !s.category || s.category.trim() === '').length;
  const noneBtn = document.createElement('button');
  noneBtn.type = 'button';
  noneBtn.className = 'cat-pill' + (currentAdminCategoryFilter === '__none__' ? ' active' : '');
  noneBtn.innerHTML = `<span>No Category</span> <span class="cat-count">${noneCount}</span>`;
  noneBtn.addEventListener('click', () => { currentAdminCategoryFilter = '__none__'; renderAdminCategoryFilterPills(); applyAdminHymnFilters(); });
  container.appendChild(noneBtn);

  availableCategories.forEach(cat => {
    const count = allHymns.filter(s => s.category && s.category.toLowerCase() === cat.toLowerCase()).length;
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'cat-pill' + (currentAdminCategoryFilter === cat ? ' active' : '');
    btn.innerHTML = `<span>${escapeHTML(cat)}</span> <span class="cat-count">${count}</span>`;
    btn.addEventListener('click', () => { currentAdminCategoryFilter = cat; renderAdminCategoryFilterPills(); applyAdminHymnFilters(); });
    container.appendChild(btn);
  });
}

function applyAdminHymnFilters() {
  const term = (currentAdminSearchTerm || '').toLowerCase().trim();
  const filtered = allHymns.filter(song => {
    const matchesSearch = !term || (song.title || '').toLowerCase().includes(term);
    if (!matchesSearch) return false;
    if (currentAdminCategoryFilter === 'all') return true;
    if (currentAdminCategoryFilter === '__none__') return !song.category || song.category.trim() === '';
    return song.category && song.category.toLowerCase() === currentAdminCategoryFilter.toLowerCase();
  });
  renderAdminGrid(filtered);
}

/* ══════════════════════════════════════════════════════════
   DATABASE API OPERATIONS (SONG MANAGER)
   ══════════════════════════════════════════════════════════ */

// Fetch lists of songs
async function loadHymnsList() {
  try {
    const res = await fetch('api.php?action=list_admin_songs');
    const data = await res.json();
    if (data.success) {
      allHymns = data.data;
      renderAdminCategoryFilterPills();
      applyAdminHymnFilters();
      updateAdminNav();
    } else {
      toast('❌ Failed loading hymns: ' + data.message);
    }
  } catch (e) {
    console.error(e);
    toast('❌ Server connection failed.');
  }
}

// Save song to database
async function saveSongToDatabase(silent = false) {
  const title = document.getElementById('songTitleInput').value.trim();
  if (!title) {
    if (!silent) toast('⚠️ A song title is required.');
    return;
  }
  
  if (!state.activeSongId) {
    state.activeSongId = uid();
  }

  const category = document.getElementById('songCategorySelect') ? document.getElementById('songCategorySelect').value.trim() : '';
  state.category = category;
  
  isSaving = true;
  if (!silent) progress(true, 'Saving song to database…');
  
  const payload = {
    id: state.activeSongId,
    title: title,
    category: category,
    lines: state.lines,
    settings: {
      wrapLines:      state.wrapLines,
      transposeSteps: state.transposeSteps,
      fontSize:       state.fontSize,
      chordFontSize:  state.chordFontSize,
      chordColor:     state.chordColor,
      alignment:      state.alignment,
      orientation:    state.orientation,
      wmName:         state.wmName,
      wmMin:          state.wmMin,
      wmGlory:        state.wmGlory,
      category:       category,
      keySignature:   document.getElementById('keySigInput') ? document.getElementById('keySigInput').value.trim() : ''
    }
  };
  
  try {
    const res = await fetch('api.php?action=save_song', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
    const data = await res.json();
    if (data.success) {
      state.songTitle = title;
      document.getElementById('songTitleDisplay').textContent = title;
      flashSaveInd();
      if (!silent) toast(`💾 "${title}" saved successfully!`);
    } else {
      if (!silent) toast('❌ Failed saving: ' + data.message);
    }
  } catch (e) {
    console.error(e);
    if (!silent) toast('❌ Error saving to server.');
  } finally {
    isSaving = false;
    if (!silent) progress(false);
  }
}

// Fetch single song details for editing
async function editSong(id) {
  progress(true, 'Loading sheet details…');
  try {
    const res = await fetch(`api.php?action=get_song&id=${encodeURIComponent(id)}`);
    const json = await res.json();
    if (json.success) {
      const song = json.data;
      
      state.activeSongId = song.id;
      state.songTitle = song.title;
      state.lines = song.lines;
      
      const s = song.settings || {};
      state.wrapLines = s.wrapLines !== undefined ? s.wrapLines : true;
      state.transposeSteps = s.transposeSteps || 0;
      state.fontSize = s.fontSize || FS_DEF;
      state.chordFontSize = s.chordFontSize || CFS_DEF;
      state.chordColor = s.chordColor || '';
      state.alignment = s.alignment || 'left';
      state.orientation = s.orientation || 'portrait';
      state.wmName = s.wmName || 'siirmoshii';
      state.wmMin = s.wmMin || 'Music Ministry';
      state.wmGlory = s.wmGlory || 'All Glory Belongs To God';
      state.keySignature = s.keySignature || '';
      state.category = song.category || s.category || '';
      
      document.getElementById('songTitleInput').value = song.title;
      document.getElementById('keySigInput').value = state.keySignature;
      if (document.getElementById('songCategorySelect')) {
        document.getElementById('songCategorySelect').value = state.category;
      }
      
      // Auto-derive key from first chord if the song has no explicit key
      if (!state.keySignature.trim()) {
        const r = firstChordRoot();
        if (r) { document.getElementById('keySigInput').value = r; state.keySignature = r; }
      }
      
      // Update formats UI
      setTrDisp(state.transposeSteps);
      applyOrientation(state.orientation);
      applyAlignment(state.alignment);
      updateFormatBarDisplays();
      
      renderEditor();
      showEditor();
      updateAdminNav();
    } else {
      toast('❌ Error loading song: ' + json.message);
    }
  } catch (e) {
    console.error(e);
    toast('❌ Failed loading song details.');
  } finally {
    progress(false);
  }
}

// Delete Song
function deleteActiveSong() {
  const title = document.getElementById('songTitleInput').value.trim() || 'this song';
  showConfirm({
    title: 'Delete Hymn Sheet',
    msg: `Are you sure you want to permanently delete "${title}"? This will remove it from the database and public site. This action is irreversible.`,
    okLabel: 'Delete Permanent',
    danger: true,
    onOk: async () => {
      progress(true, 'Deleting…');
      try {
        const res = await fetch(`api.php?action=delete_song&id=${encodeURIComponent(state.activeSongId)}`);
        const data = await res.json();
        if (data.success) {
          toast('🗑 Song successfully deleted!');
          closeEditorAndReturn();
        } else {
          toast('❌ Delete failed: ' + data.message);
        }
      } catch (e) {
        toast('❌ Error connecting to server.');
      } finally {
        progress(false);
      }
    }
  });
}

/* ══════════════════════════════════════════════════════════
   ANALYTICS API ENDPOINTS
   ══════════════════════════════════════════════════════════ */
async function loadAnalyticsData() {
  try {
    // 1. Load Stats
    const resStats = await fetch('api.php?action=get_stats');
    const dataStats = await resStats.json();
    if (dataStats.success) {
      const s = dataStats.data;
      if (document.getElementById('statPageViews')) document.getElementById('statPageViews').textContent = Number(s.total_views || 0).toLocaleString();
      if (document.getElementById('statUniqueVisitors')) document.getElementById('statUniqueVisitors').textContent = Number(s.unique_visitors || 0).toLocaleString();
      if (document.getElementById('statTodayViews')) document.getElementById('statTodayViews').textContent = Number(s.today_views || 0).toLocaleString();
      if (document.getElementById('statDownloads')) document.getElementById('statDownloads').textContent = Number(s.total_downloads || 0).toLocaleString();
      if (document.getElementById('statChurches')) document.getElementById('statChurches').textContent = Number(s.unique_churches || 0).toLocaleString();
      if (document.getElementById('statSongs')) document.getElementById('statSongs').textContent = Number(s.total_songs || 0).toLocaleString();
    }
    
    // 2. Load Downloads Log
    const resLogs = await fetch('api.php?action=get_downloads');
    const dataLogs = await resLogs.json();
    
    const tbody = document.getElementById('logsTableBody');
    tbody.innerHTML = '';
    
    if (dataLogs.success && dataLogs.data.length > 0) {
      dataLogs.data.forEach(log => {
        const tr = document.createElement('tr');
        const d = new Date(log.downloaded_at);
        const formatBadge = log.format.toLowerCase();
        
        tr.innerHTML = `
          <td>${d.toLocaleString()}</td>
          <td style="font-weight:600; color:var(--txt);">${escapeHTML(log.song_title)}</td>
          <td>${escapeHTML(log.viewer_name)}</td>
          <td>${escapeHTML(log.viewer_church)}</td>
          <td><span class="badge badge-${formatBadge}">${escapeHTML(log.format)}</span></td>
        `;
        tbody.appendChild(tr);
      });
    } else {
      tbody.innerHTML = `
        <tr>
          <td colspan="5" style="text-align:center; padding:32px; color:var(--txt-m);">No downloads registered in history logs yet.</td>
        </tr>
      `;
    }

    // 3. Load Site Visitors & Views Log
    const resViews = await fetch('api.php?action=get_page_views');
    const dataViews = await resViews.json();
    const viewsTbody = document.getElementById('viewsTableBody');
    if (viewsTbody) {
      viewsTbody.innerHTML = '';
      if (dataViews.success && dataViews.data.length > 0) {
        dataViews.data.forEach(pv => {
          const tr = document.createElement('tr');
          const d = new Date(pv.viewed_at);
          const pageLabel = pv.page === 'song' ? '<span class="badge badge-docx">Hymn View</span>' : (pv.page === 'explorer' ? '<span class="badge badge-png">Library</span>' : '<span class="badge badge-png">Home</span>');
          const hymnStr = pv.song_title ? `<span style="font-weight:600; color:var(--txt);">${escapeHTML(pv.song_title)}</span>` : '<span style="color:var(--txt-m); font-style:italic;">General Site Visit</span>';
          
          tr.innerHTML = `
            <td>${d.toLocaleString()}</td>
            <td>${pageLabel}</td>
            <td>${hymnStr}</td>
          `;
          viewsTbody.appendChild(tr);
        });
      } else {
        viewsTbody.innerHTML = `
          <tr>
            <td colspan="3" style="text-align:center; padding:32px; color:var(--txt-m);">No visitor activity recorded yet.</td>
          </tr>
        `;
      }
    }
  } catch (e) {
    console.error(e);
    toast('❌ Error loading analytics database.');
  }
}

/* ── Admin Management Tools ── */
async function loadRequestsData() {
  try {
    const res = await fetch('api.php?action=list_requests');
    const json = await res.json();
    const tbody = document.getElementById('requestsTableBody');
    tbody.innerHTML = '';
    
    if (json.success && json.data.length > 0) {
      json.data.forEach(req => {
        const tr = document.createElement('tr');
        const d = new Date(req.created_at);
        const isPending = req.status === 'pending';
        const actionBtn = isPending ? `<button class="btn btn-ghost approve-btn" data-id="${req.id}" data-email="${escapeHTML(req.email)}" style="color:var(--green); font-size:0.75rem; padding:4px 8px;">Approve Access</button>` : '<span style="color:var(--txt-m);">Approved</span>';
        const statusBadge = isPending ? '<span class="badge badge-pdf">Pending</span>' : '<span class="badge badge-png">Approved</span>';
        
        tr.innerHTML = `
          <td>${d.toLocaleString()}</td>
          <td style="font-weight:600; color:var(--txt);">${escapeHTML(req.email)}</td>
          <td>${escapeHTML(req.message)}</td>
          <td>${statusBadge}</td>
          <td>${actionBtn}</td>
        `;
        tbody.appendChild(tr);
        
        if (isPending) {
          tr.querySelector('.approve-btn').addEventListener('click', async (e) => {
            const id = e.target.dataset.id;
            const email = e.target.dataset.email;
            
            progress(true, 'Approving request…');
            try {
              const resApp = await fetch(`api.php?action=approve_request&id=${id}`);
              const jsonApp = await resApp.json();
              if (jsonApp.success) {
                toast('✅ Request approved!');
                loadRequestsData();
                
                // Prompt to create user account
                setTimeout(() => {
                  if (confirm(`Request approved successfully!\nWould you like to register a creator account for ${email} right now?`)) {
                    document.getElementById('newUsername').value = email;
                    document.getElementById('newPassword').value = Math.random().toString(36).slice(-8); // Random temp password
                    openModal('createUserModal');
                  }
                }, 400);
              } else {
                toast('❌ Failed: ' + jsonApp.message);
              }
            } catch(err) {
              console.error(err);
              toast('❌ Network error approving request.');
            } finally {
              progress(false);
            }
          });
        }
      });
    } else {
      tbody.innerHTML = `
        <tr>
          <td colspan="5" style="text-align:center; padding:32px; color:var(--txt-m);">No pending requests registered.</td>
        </tr>
      `;
    }
  } catch(e) {
    console.error(e);
    toast('❌ Error loading requests list.');
  }
}

async function loadUsersData() {
  try {
    const res = await fetch('api.php?action=list_users');
    const json = await res.json();
    const tbody = document.getElementById('usersTableBody');
    tbody.innerHTML = '';
    
    if (json.success && json.data.length > 0) {
      json.data.forEach(user => {
        const tr = document.createElement('tr');
        const d = new Date(user.created_at);
        const roleBadge = user.role === 'admin' ? '<span class="badge badge-docx">Admin</span>' : '<span class="badge badge-png">User</span>';
        
        tr.innerHTML = `
          <td>${user.id}</td>
          <td style="font-weight:600; color:var(--txt);">${escapeHTML(user.username)}</td>
          <td>${roleBadge}</td>
          <td>${d.toLocaleString()}</td>
        `;
        tbody.appendChild(tr);
      });
    } else {
      tbody.innerHTML = `
        <tr>
          <td colspan="4" style="text-align:center; padding:32px; color:var(--txt-m);">No users registered in database.</td>
        </tr>
      `;
    }
  } catch(e) {
    console.error(e);
    toast('❌ Error loading users list.');
  }
}

async function loadFeedbackData() {
  try {
    const res = await fetch('api.php?action=list_feedback');
    const json = await res.json();
    const tbody = document.getElementById('feedbackTableBody');
    if (!tbody) return;
    tbody.innerHTML = '';
    
    if (json.success && json.data.length > 0) {
      json.data.forEach(item => {
        const tr = document.createElement('tr');
        const d = new Date(item.created_at);
        const typeMap = {
          wrong_chord: '<span class="badge badge-pdf">Wrong Chord</span>',
          wrong_lyrics: '<span class="badge badge-docx">Wrong Lyrics</span>',
          spelling: '<span class="badge badge-png">Spelling</span>',
          other: '<span class="badge" style="background:rgba(255,255,255,0.1); color:var(--txt2);">Other</span>'
        };
        const typeBadge = typeMap[item.feedback_type] || item.feedback_type;
        const statusBadge = item.status === 'resolved' 
          ? '<span class="badge badge-png">Resolved</span>' 
          : '<span class="badge badge-pdf">Pending</span>';
        
        const actionBtn = item.status === 'pending'
          ? `<button class="btn btn-success btn-resolve-fb" data-id="${item.id}" style="padding:4px 8px; font-size:0.7rem;">Mark Resolved</button>`
          : '—';

        tr.innerHTML = `
          <td>${item.id}</td>
          <td style="font-weight:600; color:var(--txt);">${escapeHTML(item.song_title)}</td>
          <td>${escapeHTML(item.reporter_name)}</td>
          <td>${typeBadge}</td>
          <td style="max-width:250px; font-size:0.8rem; line-height:1.4;">${escapeHTML(item.message)}</td>
          <td>${d.toLocaleDateString()}</td>
          <td>${statusBadge}</td>
          <td>${actionBtn}</td>
        `;
        tbody.appendChild(tr);
      });

      document.querySelectorAll('.btn-resolve-fb').forEach(btn => {
        btn.addEventListener('click', async (e) => {
          const id = e.target.dataset.id;
          progress(true, 'Updating status…');
          try {
            const r = await fetch(`api.php?action=resolve_feedback&id=${id}`);
            const j = await r.json();
            if (j.success) {
              toast('✅ Feedback marked resolved!');
              loadFeedbackData();
            } else {
              toast('❌ ' + j.message);
            }
          } catch(err) {
            toast('❌ Network error.');
          } finally {
            progress(false);
          }
        });
      });
    } else {
      tbody.innerHTML = `
        <tr>
          <td colspan="8" style="text-align:center; padding:32px; color:var(--txt-m);">No feedback reports submitted yet.</td>
        </tr>
      `;
    }
  } catch(e) {
    console.error(e);
    toast('❌ Error loading feedback reports.');
  }
}

let activePreviewSub = null;

function openSubmissionPreviewModal(sub) {
  activePreviewSub = sub;
  document.getElementById('admPrevSubTitle').textContent = sub.title || 'Untitled Song';
  document.getElementById('admPrevSubContrib').textContent = 'Contributed by: ' + (sub.contributor_name || 'Public Contributor');
  document.getElementById('admPrevSubDate').textContent = new Date(sub.created_at).toLocaleString();

  const lines = sub.lyrics ? sub.lyrics.trim().split('\n') : [];
  const words = sub.lyrics ? sub.lyrics.trim().split(/\s+/).filter(Boolean) : [];
  document.getElementById('admPrevSubLines').textContent = lines.length;
  document.getElementById('admPrevSubWords').textContent = words.length;

  document.getElementById('admPrevSubLyricsBox').textContent = sub.lyrics;
  openModal('previewSubmissionModal');
}

function importSubmissionToEditor(title, lyrics) {
  state.activeSongId = null;
  state.songTitle = title;
  document.getElementById('songTitleInput').value = title;
  
  document.querySelectorAll('.admin-tab').forEach(t => t.classList.remove('active'));
  document.querySelectorAll('.admin-section').forEach(s => s.classList.remove('active'));
  
  document.querySelector('.admin-tab[data-target="songsManagerSection"]').classList.add('active');
  document.getElementById('songsManagerSection').classList.add('active');
  document.getElementById('managerControls').classList.add('hidden');

  generateEditorFromText(lyrics);
  toast(`✨ Imported "${title}" into editor! Add chords and click Save.`);
}

async function loadSubmissionsData() {
  try {
    const res = await fetch('api.php?action=list_submissions');
    const json = await res.json();
    const tbody = document.getElementById('submissionsTableBody');
    if (!tbody) return;
    tbody.innerHTML = '';

    if (json.success && json.data.length > 0) {
      json.data.forEach(sub => {
        const tr = document.createElement('tr');
        const d = new Date(sub.created_at);
        const lyricsSnippet = escapeHTML(sub.lyrics.slice(0, 80)) + (sub.lyrics.length > 80 ? '...' : '');

        tr.innerHTML = `
          <td>${sub.id}</td>
          <td style="font-weight:700; color:var(--txt);">${escapeHTML(sub.title)}</td>
          <td>${escapeHTML(sub.contributor_name)}</td>
          <td style="font-size:0.8rem; font-family:var(--font-m); max-width:220px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">${lyricsSnippet}</td>
          <td>${d.toLocaleDateString()}</td>
          <td style="display:flex; gap:6px;">
            <button class="btn btn-ghost btn-prev-sub" title="Preview full lyrics submission" style="padding:4px 10px; font-size:0.75rem;">👁️ Preview</button>
            <button class="btn btn-primary btn-import-sub" data-title="${escapeHTML(sub.title)}" data-id="${sub.id}" style="padding:4px 10px; font-size:0.75rem;">➕ Add &amp; Input Chords</button>
            <button class="btn btn-danger btn-del-sub" data-id="${sub.id}" title="Delete submission" style="padding:4px 8px; font-size:0.75rem;">🗑</button>
          </td>
        `;

        tr.querySelector('.btn-prev-sub')._sub = sub;
        tr.querySelector('.btn-import-sub')._lyrics = sub.lyrics;
        tbody.appendChild(tr);
      });

      document.querySelectorAll('.btn-prev-sub').forEach(btn => {
        btn.addEventListener('click', (e) => {
          if (e.currentTarget._sub) {
            openSubmissionPreviewModal(e.currentTarget._sub);
          }
        });
      });

      document.querySelectorAll('.btn-import-sub').forEach(btn => {
        btn.addEventListener('click', (e) => {
          const title = e.currentTarget.dataset.title;
          const lyrics = e.currentTarget._lyrics;
          importSubmissionToEditor(title, lyrics);
        });
      });

      document.querySelectorAll('.btn-del-sub').forEach(btn => {
        btn.addEventListener('click', async (e) => {
          const id = e.currentTarget.dataset.id;
          if (!confirm('Remove this lyrics submission?')) return;
          progress(true, 'Removing…');
          try {
            const r = await fetch(`api.php?action=delete_submission&id=${id}`);
            const j = await r.json();
            if (j.success) {
              toast('✅ Submission removed.');
              loadSubmissionsData();
            } else {
              toast('❌ ' + j.message);
            }
          } catch(err) {
            toast('❌ Network error.');
          } finally {
            progress(false);
          }
        });
      });

    } else {
      tbody.innerHTML = `
        <tr>
          <td colspan="6" style="text-align:center; padding:32px; color:var(--txt-m);">No lyrics submissions received yet.</td>
        </tr>
      `;
    }
  } catch(e) {
    console.error(e);
    toast('❌ Error loading lyrics submissions.');
  }
}

/* ══════════════════════════════════════════════════════════
   LEGACY LOCALSTORAGE MIGRATION
   ══════════════════════════════════════════════════════════ */
function checkLegacyLocalStorage() {
  try {
    const raw = localStorage.getItem('istrum_library');
    if (raw) {
      const songs = JSON.parse(raw);
      if (songs && songs.length > 0) {
        document.getElementById('legacyCount').textContent = songs.length;
        document.getElementById('migrationBanner').classList.remove('hidden');
      }
    }
  } catch (e) {}
}

document.getElementById('triggerMigrationBtn').addEventListener('click', async () => {
  const raw = localStorage.getItem('istrum_library');
  if (!raw) return;
  const songs = JSON.parse(raw);
  
  progress(true, 'Syncing offline library to server...');
  try {
    const res = await fetch('api.php?action=import_legacy', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({ songs })
    });
    const data = await res.json();
    if (data.success) {
      toast(data.message);
      // Clean up localStorage to prevent repeating banner
      localStorage.removeItem('istrum_library');
      localStorage.removeItem('istrum_current');
      document.getElementById('migrationBanner').classList.add('hidden');
      loadHymnsList();
    } else {
      toast('❌ Sync failed: ' + data.message);
    }
  } catch (e) {
    console.error(e);
    toast('❌ Error migrating browser library to MySQL.');
  } finally {
    progress(false);
  }
});

/* ══════════════════════════════════════════════════════════
   HYMNS LIST RENDERING (ADMIN PANEL)
   ══════════════════════════════════════════════════════════ */
function renderAdminGrid(songs) {
  const grid = document.getElementById('adminHymnsGrid');
  grid.innerHTML = '';
  
  if (!songs.length) {
    grid.innerHTML = `
      <div class="lib-empty">
        <div class="lib-empty-icon">📚</div>
        <p class="lib-empty-txt">No hymns found matching your criteria.<br>Click "New Song" to write your first hymn chords sheet.</p>
      </div>
    `;
    return;
  }
  
  songs.forEach(song => {
    const card = document.createElement('div');
    card.className = 'song-card';
    card.dataset.id = song.id;
    
    const date = new Date(parseInt(song.updated_at));
    const dateStr = date.toLocaleDateString(undefined, { year: 'numeric', month: 'short', day: 'numeric' });
    
    const chordTag = song.has_chords 
      ? '<span class="sc-tag sc-tag-chords">Chords</span>'
      : '<span class="sc-tag sc-tag-lyrics">Lyrics Only</span>';
    const keyTag = (song.has_chords && song.key_signature) 
      ? `<span class="sc-key">Key: ${escapeHTML(song.key_signature)}</span>` 
      : '';
    const catTag = song.category 
      ? `<span class="sc-tag sc-tag-cat">${escapeHTML(song.category)}</span>` 
      : '<span class="sc-tag sc-tag-none">No Category</span>';

    const creatorStr = song.creator ? `<div class="sc-meta" style="color:var(--accent); font-weight:700; margin-top:4px;">Creator: ${escapeHTML(song.creator)}</div>` : '';
    
    card.innerHTML = `
      <div>
        <div class="sc-title">${escapeHTML(song.title)}</div>
        <div class="sc-stats" style="margin-top:6px; display:flex; gap:4px; flex-wrap:wrap;">
          ${chordTag}
          ${keyTag}
          ${catTag}
        </div>
        ${creatorStr}
        <div class="sc-meta" style="margin-top:4px;">Modified: ${dateStr}</div>
      </div>
      <div class="sc-acts">
        <button class="btn btn-ghost edit-btn" style="flex:1;">✏️ Edit</button>
        <button class="btn btn-danger delete-btn" style="padding: 6px 10px;">🗑</button>
      </div>
    `;
    
    // Bind edit/delete
    card.querySelector('.edit-btn').addEventListener('click', (e) => {
      e.stopPropagation();
      editSong(song.id);
    });
    
    card.querySelector('.delete-btn').addEventListener('click', (e) => {
      e.stopPropagation();
      state.activeSongId = song.id;
      deleteActiveSong();
    });
    
    grid.appendChild(card);
  });
}

// Enable/disable the admin editor Prev / Next navigation based on list position
function updateAdminNav() {
  const prevBtn = document.getElementById('adminPrevBtn');
  const nextBtn = document.getElementById('adminNextBtn');
  if (!prevBtn || !nextBtn) return;

  if (!allHymns.length || !state.activeSongId) {
    prevBtn.disabled = true;
    nextBtn.disabled = true;
    return;
  }
  const idx = allHymns.findIndex(s => s.id === state.activeSongId);
  prevBtn.disabled = idx <= 0;
  nextBtn.disabled = idx < 0 || idx >= allHymns.length - 1;
}

/* ══════════════════════════════════════════════════════════
   INTERACTIVE EDITOR RENDERING
   ══════════════════════════════════════════════════════════ */
// Resolve the footer to display (centralized global footer or per-song)
function effectiveFooter() {
  if (siteSettings && siteSettings.footer_centralized && siteSettings.global_footer) {
    return siteSettings.global_footer;
  }
  return { wmName: state.wmName, wmMin: state.wmMin, wmGlory: state.wmGlory };
}

function renderEditor() {
  const ct = document.getElementById('linesContainer');
  ct.innerHTML = '';

  state.lines.forEach((line, li) => {
    const row = document.createElement('div');
    if (line.isEmpty || !line.words.length) {
      row.className = 'chord-line empty-line'; 
      ct.appendChild(row); 
      return;
    }
    row.className = `chord-line${state.wrapLines ? '' : ' nowrap'} al-${state.alignment}`;
    row.dataset.li = li;
    line.words.forEach((wd, wi) => row.appendChild(makeWordBlock(wd, li, wi)));
    ct.appendChild(row);
  });

  // Title in canvas
  const td = document.getElementById('songTitleDisplay');
  const tv = document.getElementById('songTitleInput').value || state.songTitle;
  td.textContent = tv; td.style.display = tv ? 'block' : 'none';

  // Footer watermark preview (reflects centralized or per-song footer)
  let wm = document.getElementById('editorWatermark');
  if (!wm) {
    wm = document.createElement('div');
    wm.id = 'editorWatermark';
    wm.className = 'view-watermark';
    document.getElementById('editorCanvas').appendChild(wm);
  }
  const f = effectiveFooter();
  wm.innerHTML =
    `<div class="wm-name">${escapeHTML(f.wmName || '')}</div>` +
    `<div class="wm-min">${escapeHTML(f.wmMin || '')}</div>` +
    `<div class="wm-glory">${escapeHTML(f.wmGlory || '')}</div>`;

  // Format UI displays
  updateFormatBarDisplays();
}

function makeWordBlock(wd, li, wi) {
  const block = document.createElement('div');
  block.className = 'word-block';

  const wrap = document.createElement('div');
  wrap.className = 'ci-wrap';

  const inp = document.createElement('input');
  inp.type = 'text'; inp.spellcheck = false; inp.autocomplete = 'off';
  inp.className = 'chord-input' + (wd.chord ? ' has-chord' : '');
  inp.value = wd.chord || '';
  inp.style.fontSize = state.chordFontSize + 'px';
  if (state.chordColor) inp.style.color = state.chordColor;
  updateChordWidth(inp, wd.text.length, (wd.chord||'').length);
  inp.dataset.li = li; inp.dataset.wi = wi;
  inp.setAttribute('aria-label', `Chord above "${wd.text}"`);
  inp.readOnly = isMobileTouch();

  inp.addEventListener('input',   onCInput);
  inp.addEventListener('focus',   onCFocus);
  inp.addEventListener('blur',    onCBlur);
  inp.addEventListener('keydown', onCKey);

  wrap.appendChild(inp);
  block.appendChild(wrap);

  const lbl = document.createElement('span');
  lbl.className = 'lyric-word';
  lbl.textContent = wd.text;
  lbl.style.fontSize = state.fontSize + 'px';
  lbl.addEventListener('click', () => inp.focus());
  block.appendChild(lbl);

  return block;
}

function updateChordWidth(inp, textLength, chordLength) {
  const fs = state.fontSize;
  const cfs = state.chordFontSize;
  const lW = textLength * (7.5 * (fs / 14));
  const cW = chordLength * (7.5 * (cfs / 12));
  inp.style.width = Math.max(30, Math.max(lW, cW) + 6) + 'px';
}

/* ── Chord editor events ── */
function cleanChordInput(val) {
  let words = val.split(' ');
  words = words.map(word => {
    let parts = word.split('/');
    parts = parts.map(part => {
      if (part === '') return '';
      let first = part.charAt(0);
      if (!/[a-gA-G]/.test(first)) {
        return part.slice(1).replace(/[hkqvwxyz]/gi, '');
      }
      first = first.toUpperCase();
      let rest = part.slice(1).replace(/[hkqvwxyz]/gi, '');
      return first + rest;
    });
    return parts.join('/');
  });
  return words.join(' ');
}

function onCInput(e) {
  const inp = e.target;
  const start = inp.selectionStart;
  const end = inp.selectionEnd;
  const originalVal = inp.value;
  const cleanedVal = cleanChordInput(originalVal);
  
  if (originalVal !== cleanedVal) {
    inp.value = cleanedVal;
    try {
      inp.setSelectionRange(start, end);
    } catch(err) {}
  }

  const li = +inp.dataset.li, wi = +inp.dataset.wi;
  state.lines[li].words[wi].chord = inp.value;
  inp.classList.toggle('has-chord', inp.value.trim().length > 0);
  
  const wLen = state.lines[li].words[wi].text.length;
  const cLen = inp.value.length;
  updateChordWidth(inp, wLen, cLen);
  
  // Auto-save debounced database updates
  triggerAutoSaveDebounced();
}

function onCFocus(e) { 
  if (isMobileTouch()) {
    showKeyboard(e.target);
  } else {
    activeInp = e.target;
  }
}

function onCBlur(e) { 
  if (isMobileTouch()) e.target.readOnly = true; 
}

function onCKey(e) {
  const inp = e.target, li = +inp.dataset.li, wi = +inp.dataset.wi;
  if (e.key === 'Escape') { hideKeyboard(); return; }
  if (e.key === 'Tab' && !e.shiftKey) { e.preventDefault(); focusNext(li, wi, 1); }
  if (e.key === 'Tab' && e.shiftKey)  { e.preventDefault(); focusNext(li, wi, -1); }
  if (e.key === 'Enter') { e.preventDefault(); focusNext(li, wi, 1); }
  if (e.key === 'ArrowRight' && inp.selectionStart === inp.value.length) { e.preventDefault(); focusNext(li, wi, 1); }
  if (e.key === 'ArrowLeft' && inp.selectionStart === 0) { e.preventDefault(); focusNext(li, wi, -1); }
  if (e.key === 'Backspace' && inp.value === '') { e.preventDefault(); focusNext(li, wi, -1); }
}

function focusNext(li, wi, d) {
  const all = [...document.querySelectorAll('.chord-input')];
  const cur = document.querySelector(`.chord-input[data-li="${li}"][data-wi="${wi}"]`);
  const nx  = all[all.indexOf(cur) + d];
  if (nx) { 
    if (isMobileTouch()) {
      showKeyboard(nx);
    } else {
      nx.focus(); nx.select(); 
    }
  }
}

/* ══════════════════════════════════════════════════════════
   VIRTUAL KEYBOARD (MOBILE EDITING)
   ══════════════════════════════════════════════════════════ */
function isMobileTouch() {
  return ('ontouchstart' in window) || (navigator.maxTouchPoints > 0);
}

function showKeyboard(inp) {
  activeInp = inp;
  document.getElementById('stickyKbd').classList.add('show');
  
  // Highlight active input
  document.querySelectorAll('.chord-input').forEach(i => i.style.background = 'transparent');
  inp.style.background = 'rgba(168,85,247,0.2)';
  
  inp.scrollIntoView({ behavior:'smooth', block:'center' });
}

function hideKeyboard() {
  document.getElementById('stickyKbd').classList.remove('show');
  if (activeInp) {
    activeInp.style.background = 'transparent';
    if (isMobileTouch()) activeInp.readOnly = true;
    activeInp = null;
  }
}

function bindKbdBtn(el, callback) {
  let touchMoved = false;
  el.addEventListener('touchstart', () => touchMoved = false, {passive: true});
  el.addEventListener('touchmove', () => touchMoved = true, {passive: true});
  el.addEventListener('touchend', (e) => {
    if (!touchMoved) {
      if (e.cancelable) e.preventDefault();
      callback(e);
    }
  });
  el.addEventListener('click', (e) => {
    callback(e);
  });
}

function applyKbdChord(chord) {
  if (!activeInp) return;
  const parts = activeInp.value.split(/(\s+)/);
  if (parts.length > 0 && parts[parts.length - 1].trim()) {
    parts[parts.length - 1] = chord;
  } else {
    parts.push(chord);
  }
  activeInp.value = parts.join('');
  
  // Update model state
  const li = +activeInp.dataset.li, wi = +activeInp.dataset.wi;
  state.lines[li].words[wi].chord = activeInp.value;
  activeInp.classList.toggle('has-chord', activeInp.value.trim().length > 0);
  
  updateChordWidth(activeInp, state.lines[li].words[wi].text.length, activeInp.value.length);
  triggerAutoSaveDebounced();
  
  activeInp.focus();
}

function initVirtualKeyboard() {
  const kbd = document.getElementById('stickyKbd');
  kbd.addEventListener('mousedown', e => e.preventDefault());

  document.addEventListener('pointerdown', (e) => {
    if (!activeInp) return;
    if (e.target.closest('#stickyKbd') || e.target.closest('.ci-wrap') || e.target.closest('.lyric-word')) return;
    hideKeyboard();
  });

  renderKeyboardRoots();

  bindKbdBtn(document.getElementById('kbdTypeBtn'), () => {
    if (!activeInp) return;
    const inp = activeInp;
    hideKeyboard();
    inp.readOnly = false;
    inp.focus();
  });
  bindKbdBtn(document.getElementById('kbdSpaceBtn'), () => {
    if (!activeInp) return;
    activeInp.value += ' ';
    
    const li = +activeInp.dataset.li, wi = +activeInp.dataset.wi;
    state.lines[li].words[wi].chord = activeInp.value;
    
    updateChordWidth(activeInp, state.lines[li].words[wi].text.length, activeInp.value.length);
    triggerAutoSaveDebounced();
    activeInp.focus();
  });
  bindKbdBtn(document.getElementById('kbdDelBtn'), () => {
    if (!activeInp) return;
    activeInp.value = activeInp.value.slice(0, -1);
    
    const li = +activeInp.dataset.li, wi = +activeInp.dataset.wi;
    state.lines[li].words[wi].chord = activeInp.value;
    activeInp.classList.toggle('has-chord', activeInp.value.trim().length > 0);
    
    updateChordWidth(activeInp, state.lines[li].words[wi].text.length, activeInp.value.length);
    triggerAutoSaveDebounced();
    activeInp.focus();
  });
  bindKbdBtn(document.getElementById('kbdDoneBtn'), hideKeyboard);
}

function renderKeyboardRoots() {
  const majR = document.getElementById('kbdMajorsRow');
  const minR = document.getElementById('kbdMinorsRow');
  const domR = document.getElementById('kbd7thsRow');
  if (!majR || !minR || !domR) return;
  majR.innerHTML = ''; minR.innerHTML = ''; domR.innerHTML = '';
  const arr = state.useFlats ? CHROMATIC_FLAT : CHROMATIC_SHARP;
  arr.forEach(root => {
    const b = document.createElement('div'); b.className = 'kbd-btn'; b.textContent = root;
    bindKbdBtn(b, () => applyKbdChord(root)); majR.appendChild(b);
  });
  arr.forEach(root => {
    const minRoot = root + 'm';
    const b = document.createElement('div'); b.className = 'kbd-btn'; b.textContent = minRoot;
    bindKbdBtn(b, () => applyKbdChord(minRoot)); minR.appendChild(b);
  });
  arr.forEach(root => {
    const domRoot = root + '7';
    const b = document.createElement('div'); b.className = 'kbd-btn'; b.textContent = domRoot;
    bindKbdBtn(b, () => applyKbdChord(domRoot)); domR.appendChild(b);
  });
}

/* ══════════════════════════════════════════════════════════
   EDITOR FLOW CONTROLS
   ══════════════════════════════════════════════════════════ */
function generateEditorFromText(text) {
  const parsed = parseLyrics(text);
  if (!parsed.length || parsed.every(l => l.isEmpty)) { toast('⚠️ Please enter some lyrics.'); return; }
  
  const old = state.lines;
  state.lines = parsed.map((line, li) => {
    if (line.isEmpty) return line;
    if (old[li] && !old[li].isEmpty) {
      line.words = line.words.map((w, wi) => ({
        ...w, chord: old[li].words[wi]?.chord || ''
      }));
    }
    return line;
  });
  
  state.transposeSteps = 0; setTrDisp(0);
  renderEditor();
  applyAlignment(state.alignment);
  showEditor();
  triggerAutoSaveDebounced();
}

function parseLyrics(raw) {
  return raw.split('\n').map(line => {
    const t = line.trimEnd();
    if (!t.trim()) return { words: [], isEmpty: true };
    return { words: t.split(/\s+/).filter(Boolean).map(w => ({ text: w, chord: '' })), isEmpty: false };
  });
}

function showEditor() {
  document.getElementById('hymnsListPanel').classList.add('hidden');
  document.getElementById('lyricsPastePanel').classList.add('hidden');
  document.getElementById('editorContainer').classList.remove('hidden');
  document.getElementById('editorContainer').classList.add('visible');
  document.getElementById('createNewHymnBtn').classList.add('hidden');
}

function closeEditorAndReturn() {
  hideKeyboard();
  document.getElementById('editorContainer').classList.remove('visible');
  document.getElementById('editorContainer').classList.add('hidden');
  document.getElementById('lyricsPastePanel').classList.add('hidden');
  document.getElementById('hymnsListPanel').classList.remove('hidden');
  document.getElementById('createNewHymnBtn').classList.remove('hidden');
  loadHymnsList();
}

/* Auto save debouncer for background DB updates */
let saveTimer = null;
function triggerAutoSaveDebounced() {
  document.getElementById('saveInd').classList.remove('on');
  clearTimeout(saveTimer);
  saveTimer = setTimeout(() => {
    saveSongToDatabase(true);
  }, 4000); // saves automatically 4 seconds after editing stops
}

function flashSaveInd() {
  const el = document.getElementById('saveInd');
  if (!el) return;
  const dot = el.querySelector('.save-dot');
  if (dot) dot.replaceWith(dot.cloneNode(true));
  el.classList.add('on');
  
  // Set last saved timestamp
  const d = new Date();
  document.getElementById('lastSvLabel').textContent = 'Last Saved: ' + d.toLocaleTimeString();
}

/* ══════════════════════════════════════════════════════════
   FORMATTING CONTROLS
   ══════════════════════════════════════════════════════════ */
function updateFormatBarDisplays() {
  document.getElementById('fsDisp').textContent = state.fontSize + 'px';
  document.getElementById('cfsDisp').textContent = state.chordFontSize + 'px';
  document.getElementById('chordColorPicker').value = state.chordColor || '#cba6f7';
}

// Adjust Sizes
document.getElementById('fontDec').addEventListener('click', () => {
  if (state.fontSize > FS_MIN) {
    state.fontSize--;
    state.chordFontSize = Math.round(state.fontSize / FS_DEF * CFS_DEF);
    updateFormatBarDisplays(); renderEditor();
    triggerAutoSaveDebounced();
  }
});
document.getElementById('fontInc').addEventListener('click', () => {
  if (state.fontSize < FS_MAX) {
    state.fontSize++;
    state.chordFontSize = Math.round(state.fontSize / FS_DEF * CFS_DEF);
    updateFormatBarDisplays(); renderEditor();
    triggerAutoSaveDebounced();
  }
});
document.getElementById('cfontDec').addEventListener('click', () => {
  if (state.chordFontSize > FS_MIN - 2) {
    state.chordFontSize--;
    updateFormatBarDisplays(); renderEditor();
    triggerAutoSaveDebounced();
  }
});
document.getElementById('cfontInc').addEventListener('click', () => {
  if (state.chordFontSize < FS_MAX) {
    state.chordFontSize++;
    updateFormatBarDisplays(); renderEditor();
    triggerAutoSaveDebounced();
  }
});

// Alignments
function applyAlignment(align) {
  state.alignment = align;
  ['alLeft','alCenter','alRight','alJust'].forEach(id => document.getElementById(id).classList.remove('active'));
  
  let activeId = 'alLeft';
  if (align === 'center') activeId = 'alCenter';
  else if (align === 'right') activeId = 'alRight';
  else if (align === 'justify') activeId = 'alJust';
  
  document.getElementById(activeId).classList.add('active');
}
document.getElementById('alLeft').addEventListener('click', () => { applyAlignment('left'); renderEditor(); triggerAutoSaveDebounced(); });
document.getElementById('alCenter').addEventListener('click', () => { applyAlignment('center'); renderEditor(); triggerAutoSaveDebounced(); });
document.getElementById('alRight').addEventListener('click', () => { applyAlignment('right'); renderEditor(); triggerAutoSaveDebounced(); });
document.getElementById('alJust').addEventListener('click', () => { applyAlignment('justify'); renderEditor(); triggerAutoSaveDebounced(); });

// Chord Colors
document.getElementById('chordColorPicker').addEventListener('input', e => {
  state.chordColor = e.target.value;
  renderEditor();
  triggerAutoSaveDebounced();
});
document.getElementById('resetColorBtn').addEventListener('click', () => {
  state.chordColor = '';
  updateFormatBarDisplays(); renderEditor();
  triggerAutoSaveDebounced();
});

// Orientation
function applyOrientation(o) {
  state.orientation = o;
  const canvas = document.getElementById('editorCanvas');
  canvas.classList.toggle('landscape', o === 'landscape');
  document.getElementById('portraitBtn').classList.toggle('active', o === 'portrait');
  document.getElementById('landscapeBtn').classList.toggle('active', o === 'landscape');
}
document.getElementById('portraitBtn').addEventListener('click', () => { applyOrientation('portrait'); triggerAutoSaveDebounced(); });
document.getElementById('landscapeBtn').addEventListener('click', () => { applyOrientation('landscape'); triggerAutoSaveDebounced(); });

// Sync title input
document.getElementById('songTitleInput').addEventListener('input', e => {
  const d = document.getElementById('songTitleDisplay');
  d.textContent = e.target.value.trim();
  d.style.display = e.target.value.trim() ? 'block' : 'none';
  triggerAutoSaveDebounced();
});

/* ══════════════════════════════════════════════════════════
   ACTIONS DROPDOWN UTILITIES
   ══════════════════════════════════════════════════════════ */
// Transpose display (admin editor)
function setTrDisp(steps) {
  const d = document.getElementById('transposeDisplayAdmin');
  if (!d) return;
  d.textContent = (steps >= 0 ? '+' : '') + steps;
  d.classList.toggle('active', steps !== 0);
}

// Apply a permanent transposition to the whole song (chords + key signature)
function transposeSong(delta) {
  const baseKey = (document.getElementById('keySigInput').value || '').trim() || (firstChordRoot() || '');
  state.lines.forEach(line => {
    if (line.words) {
      line.words.forEach(w => {
        if (w.chord && w.chord.trim()) w.chord = transposeChord(w.chord, delta);
      });
    }
  });
  if (baseKey) document.getElementById('keySigInput').value = transposeChord(baseKey, delta);
  state.keySignature = document.getElementById('keySigInput').value.trim();
  state.transposeSteps = 0;
  setTrDisp(0);
  renderEditor();
  toast('🔼 Transposed ' + (delta > 0 ? 'up ' + delta : 'down ' + Math.abs(delta)) + ' step(s)');
  triggerAutoSaveDebounced();
}

document.getElementById('transposeDownAdmin').addEventListener('click', () => transposeSong(-1));
document.getElementById('transposeUpAdmin').addEventListener('click', () => transposeSong(1));
document.getElementById('transposeResetAdmin').addEventListener('click', () => {
  // Reload the song from the database to restore its original (base) key/chords
  if (state.activeSongId) {
    editSong(state.activeSongId);
    toast('↺ Transpose reset to original');
  } else {
    toast('↺ Nothing saved yet to reset');
  }
});
document.getElementById('flatsToggleAdmin').addEventListener('click', () => {
  state.useFlats = !state.useFlats;
  document.getElementById('flatsToggleAdmin').textContent = state.useFlats ? 'Flats' : 'Sharps';
  renderEditor();
  triggerAutoSaveDebounced();
});

// Sync the key signature input into state (also auto-derive if left empty)
function syncKeySignature() {
  const inp = document.getElementById('keySigInput');
  if (!inp.value.trim()) {
    const r = firstChordRoot();
    if (r) { inp.value = r; }
  }
  state.keySignature = inp.value.trim();
}
document.getElementById('keySigInput').addEventListener('input', () => { syncKeySignature(); triggerAutoSaveDebounced(); });

// Edit Lyrics Modal triggers
document.getElementById('editLyricsBtn').addEventListener('click', () => {
  const cur = state.lines.map(l => l.isEmpty ? '' : l.words.map(w=>w.text).join(' ')).join('\n');
  document.getElementById('modalLyricsInput').value = cur;
  openModal('pasteModal');
  setTimeout(() => document.getElementById('modalLyricsInput').focus(), 80);
});
['pasteClose','modalCancelBtn'].forEach(id =>
  document.getElementById(id).addEventListener('click', () => closeModal('pasteModal')));
document.getElementById('modalApplyBtn').addEventListener('click', () => {
  const t = document.getElementById('modalLyricsInput').value.trim();
  if (!t) return toast('⚠️ Please enter lyrics.');
  closeModal('pasteModal'); 
  generateEditorFromText(t);
});

// Edit Footer Watermark triggers
function updateFooterModalMode() {
  const centralized = document.getElementById('footerCentralizedChk').checked;
  const note = document.getElementById('footerCentralizedNote');
  const fields = document.getElementById('footerFields');
  const desc = document.getElementById('footerModeDesc');
  if (centralized) {
    if (note) note.style.display = 'block';
    if (desc) desc.textContent = 'ON — one footer name is used on every song across the site.';
    if (fields) fields.querySelectorAll('input').forEach(i => i.disabled = false);
  } else {
    if (note) note.style.display = 'none';
    if (desc) desc.textContent = 'OFF — each song keeps its own footer, editable individually in the admin only.';
    if (fields) fields.querySelectorAll('input').forEach(i => i.disabled = false);
  }
}

document.getElementById('footerCentralizedChk').addEventListener('change', updateFooterModalMode);

// Top "🏷 Footer" button opens the same footer modal
document.getElementById('editFooterBtnTop').addEventListener('click', () => {
  document.getElementById('editFooterBtn').click();
});

document.getElementById('editFooterBtn').addEventListener('click', () => {
  const centralized = !!(siteSettings && siteSettings.footer_centralized);
  document.getElementById('footerCentralizedChk').checked = centralized;
  const src = centralized ? (siteSettings.global_footer || {}) : state;
  document.getElementById('wmNameInp').value  = (src.wmName  || 'siirmoshii');
  document.getElementById('wmMinInp').value   = (src.wmMin   || 'Music Ministry');
  document.getElementById('wmGloryInp').value = (src.wmGlory || 'All Glory Belongs To God');
  updateFooterModalMode();
  openModal('footerModal');
});
['footerCloseBtn','footerCancelBtn'].forEach(id =>
  document.getElementById(id).addEventListener('click', () => closeModal('footerModal')));
document.getElementById('footerSaveBtn').addEventListener('click', async () => {
  const centralized = document.getElementById('footerCentralizedChk').checked;
  const name  = document.getElementById('wmNameInp').value.trim()  || 'siirmoshii';
  const min   = document.getElementById('wmMinInp').value.trim()    || 'Music Ministry';
  const glory = document.getElementById('wmGloryInp').value.trim() || 'All Glory Belongs To God';

  if (centralized) {
    // Save a single global footer used by every song
    const payload = { footer_centralized: true, global_footer: { wmName: name, wmMin: min, wmGlory: glory } };
    try {
      const res = await fetch('api.php?action=save_settings', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(payload)
      });
      const data = await res.json();
      if (!data.success) { toast('❌ ' + data.message); return; }
      siteSettings = data.data;
      toast('🏷 Global footer centralized & saved!');
    } catch (e) {
      toast('❌ Error saving global footer.');
      return;
    }
  } else {
    // Per-song editing (admin only). Persist OFF flag + keep existing global footer as fallback.
    const keepGlobal = (siteSettings && siteSettings.global_footer) || { wmName: 'siirmoshii', wmMin: 'Music Ministry', wmGlory: 'All Glory Belongs To God' };
    try {
      await fetch('api.php?action=save_settings', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ footer_centralized: false, global_footer: keepGlobal })
      });
    } catch (e) { /* non-critical */ }
    state.wmName = name; state.wmMin = min; state.wmGlory = glory;
    siteSettings = siteSettings || {};
    siteSettings.footer_centralized = false;
    toast('🏷 Per-song footer updated!');
    triggerAutoSaveDebounced();
  }

  closeModal('footerModal');
  renderEditor();
});

// Clear Chords
document.getElementById('clearAllChordsBtn').addEventListener('click', () => {
  showConfirm({
    title: 'Clear All Chords',
    msg: 'Erase all guitar chords placed on this sheet? The lyrics will remain intact. This cannot be undone.',
    okLabel: 'Clear Chords',
    danger: true,
    onOk: () => {
      state.lines.forEach(l => l.words.forEach(w => w.chord = ''));
      renderEditor();
      toast('🧹 Cleared all sheet chords!');
      triggerAutoSaveDebounced();
    }
  });
});

// Delete song
document.getElementById('deleteSongBtn').addEventListener('click', deleteActiveSong);

/* ══════════════════════════════════════════════════════════
   NAVIGATION TRIGGERS
   ══════════════════════════════════════════════════════════ */
document.getElementById('createNewHymnBtn').addEventListener('click', () => {
  state.lines = []; state.activeSongId = null; state.songTitle = ''; state.category = '';
  document.getElementById('songTitleInput').value = '';
  document.getElementById('lyricsInput').value = '';
  if (document.getElementById('newSongCategorySelect')) document.getElementById('newSongCategorySelect').value = '';
  if (document.getElementById('songCategorySelect')) document.getElementById('songCategorySelect').value = '';
  
  document.getElementById('hymnsListPanel').classList.add('hidden');
  document.getElementById('lyricsPastePanel').classList.remove('hidden');
  document.getElementById('createNewHymnBtn').classList.add('hidden');
});

document.getElementById('cancelCreateBtn').addEventListener('click', () => {
  document.getElementById('lyricsPastePanel').classList.add('hidden');
  document.getElementById('hymnsListPanel').classList.remove('hidden');
  document.getElementById('createNewHymnBtn').classList.remove('hidden');
});

document.getElementById('generateEditorBtn').addEventListener('click', () => {
  const t = document.getElementById('lyricsInput').value.trim();
  if (!t) return toast('⚠️ Please enter some lyrics.');
  const cat = document.getElementById('newSongCategorySelect') ? document.getElementById('newSongCategorySelect').value : '';
  state.category = cat;
  if (document.getElementById('songCategorySelect')) {
    document.getElementById('songCategorySelect').value = cat;
  }
  generateEditorFromText(t);
});

// Category select listener in editor
const songCatSel = document.getElementById('songCategorySelect');
if (songCatSel) {
  songCatSel.addEventListener('change', e => {
    state.category = e.target.value;
    triggerAutoSaveDebounced();
  });
}

// Search input listener for admin hymns list
const adminSearchInput = document.getElementById('adminSearchInput');
if (adminSearchInput) {
  adminSearchInput.addEventListener('input', e => {
    currentAdminSearchTerm = e.target.value;
    applyAdminHymnFilters();
  });
}

document.getElementById('backToManagerBtn').addEventListener('click', () => {
  if (state.activeSongId) {
    saveSongToDatabase(true).then(closeEditorAndReturn);
  } else {
    closeEditorAndReturn();
  }
});

// Previous / Next song navigation in the admin editor
function adminGoTo(delta) {
  if (!state.activeSongId) return;
  const idx = allHymns.findIndex(s => s.id === state.activeSongId);
  const targetIdx = idx + delta;
  if (idx < 0 || targetIdx < 0 || targetIdx >= allHymns.length) return;
  const target = allHymns[targetIdx];
  const go = () => editSong(target.id);
  if (state.activeSongId) {
    // Save current song silently before moving on
    saveSongToDatabase(true).then(go);
  } else {
    go();
  }
}
document.getElementById('adminPrevBtn').addEventListener('click', () => adminGoTo(-1));
document.getElementById('adminNextBtn').addEventListener('click', () => adminGoTo(1));

document.getElementById('saveToDBBtn').addEventListener('click', () => saveSongToDatabase(false));

// Song search filtering
document.getElementById('adminSearchInput').addEventListener('input', e => {
  const query = e.target.value.toLowerCase().trim();
  if (query === '') {
    renderAdminGrid(allHymns);
  } else {
    const filtered = allHymns.filter(song => song.title.toLowerCase().includes(query));
    renderAdminGrid(filtered);
  }
});

/* ══════════════════════════════════════════════════════════
   ADMIN HYMN EXPORT & DOWNLOAD (PNG & PDF with White Background Default)
   ══════════════════════════════════════════════════════════ */
let adminSelectedDlFormat = 'PNG';

function openAdminDownloadModal(prefFormat = null) {
  const currentTitle = (document.getElementById('songTitleInput').value || state.songTitle || '').trim();
  if (!currentTitle || !state.lines || !state.lines.length) {
    toast('⚠️ Please create or select a song with lyrics first.');
    return;
  }
  if (prefFormat) {
    adminSelectedDlFormat = prefFormat.toUpperCase();
  }

  const pngBtn = document.getElementById('adminDlFormatPng');
  const pdfBtn = document.getElementById('adminDlFormatPdf');
  if (pngBtn && pdfBtn) {
    pngBtn.classList.toggle('active', adminSelectedDlFormat === 'PNG');
    pdfBtn.classList.toggle('active', adminSelectedDlFormat === 'PDF');
  }

  const defaultUser = '<?php echo isset($_SESSION["username"]) ? htmlspecialchars($_SESSION["username"], ENT_QUOTES) : "Admin"; ?>';
  const savedName = localStorage.getItem('istrum_admin_name') || defaultUser;
  const savedChurch = localStorage.getItem('istrum_admin_church') || 'iStrum Music Ministry';
  const nameInp = document.getElementById('adminDlViewerName');
  const churchInp = document.getElementById('adminDlViewerChurch');
  if (nameInp) nameInp.value = savedName;
  if (churchInp) churchInp.value = savedChurch;

  const titleDisp = document.getElementById('adminDlSongTitleDisp');
  if (titleDisp) titleDisp.textContent = currentTitle;

  openModal('adminDownloadModal');
}

function closeAdminDownloadModal() {
  closeModal('adminDownloadModal');
}

async function exportAdminSongSheet(format, viewerName, viewerChurch) {
  const songTitle = (document.getElementById('songTitleInput').value || state.songTitle || 'Untitled Song').trim();
  if (!songTitle || !state.lines || !state.lines.length) {
    toast('⚠️ No song loaded to download.');
    return;
  }

  progress(true, `Generating ${format} sheet with clean white layout…`);

  const isLandscape = state.orientation === 'landscape';
  const widthPx = isLandscape ? 1123 : 794;
  const fs = state.fontSize || FS_DEF;
  const cfs = state.chordFontSize || CFS_DEF;
  const chordColor = state.chordColor ? state.chordColor : '#000000';

  const exportEl = document.createElement('div');
  exportEl.className = 'istrum-export-sheet';
  exportEl.style.width = widthPx + 'px';
  exportEl.style.padding = isLandscape ? '36px 60px' : '40px 60px';

  // Title container
  const titleDiv = document.createElement('div');
  titleDiv.className = 'istrum-export-title';

  const titleText = document.createElement('span');
  titleText.textContent = songTitle;
  titleDiv.appendChild(titleText);

  const ksig = (document.getElementById('keySigInput') ? document.getElementById('keySigInput').value.trim() : '') || displayKeySignature();
  if (ksig) {
    const keyTag = document.createElement('span');
    keyTag.className = 'istrum-export-key';
    keyTag.textContent = 'Key: ' + ksig;
    titleDiv.appendChild(keyTag);
  }
  exportEl.appendChild(titleDiv);

  // Body / Lines
  const bodyDiv = document.createElement('div');
  bodyDiv.style.flex = '1';

  (state.lines || []).forEach(line => {
    if (line.isEmpty || !line.words?.length) {
      const emptyDiv = document.createElement('div');
      emptyDiv.className = 'istrum-export-empty';
      bodyDiv.appendChild(emptyDiv);
      return;
    }

    const row = document.createElement('div');
    row.className = `istrum-export-line al-${state.alignment}`;

    line.words.forEach(wd => {
      const block = document.createElement('div');
      block.className = 'istrum-export-block';

      const cs = document.createElement('span');
      cs.className = 'istrum-export-chord';
      cs.style.fontSize = cfs + 'px';
      cs.style.color = chordColor;

      const activeChord = wd.chord ? transposeChord(wd.chord, state.transposeSteps) : '';
      cs.textContent = activeChord || '\u00A0';

      const ls = document.createElement('span');
      ls.className = 'istrum-export-lyric';
      ls.style.fontSize = fs + 'px';
      ls.textContent = wd.text;

      block.appendChild(cs);
      block.appendChild(ls);
      row.appendChild(block);
    });

    bodyDiv.appendChild(row);
  });
  exportEl.appendChild(bodyDiv);

  // Watermark / Footer
  const f = effectiveFooter();
  const wmDiv = document.createElement('div');
  wmDiv.className = 'istrum-export-watermark';
  wmDiv.innerHTML = `
    <div class="istrum-export-wm-name">${escapeHTML(f.wmName || 'siirmoshii')}</div>
    <div class="istrum-export-wm-min">${escapeHTML(f.wmMin || 'Music Ministry')}</div>
    <div class="istrum-export-wm-glory">${escapeHTML(f.wmGlory || 'All Glory Belongs To God')}</div>
  `;
  exportEl.appendChild(wmDiv);

  // Mount to document for html2canvas
  document.body.appendChild(exportEl);

  try {
    const canvas = await html2canvas(exportEl, {
      scale: 2, // 2x scale for crisp HD rendering
      backgroundColor: '#ffffff',
      useCORS: true,
      logging: false,
      width: exportEl.offsetWidth,
      height: exportEl.offsetHeight,
      windowWidth: widthPx
    });

    const safeTitle = songTitle.replace(/[/\\?%*:|"<>]/g, '-').trim();

    if (format === 'PNG') {
      const imgData = canvas.toDataURL('image/png');
      const link = document.createElement('a');
      link.download = `${safeTitle}.png`;
      link.href = imgData;
      document.body.appendChild(link);
      link.click();
      document.body.removeChild(link);
      toast(`🖼️ Downloaded "${safeTitle}.png"`);
    } else {
      // PDF — STRICTLY FORCED SINGLE PAGE (1 Page Only)
      const { jsPDF } = window.jspdf || window;
      const pdf = new jsPDF({
        orientation: isLandscape ? 'landscape' : 'portrait',
        unit: 'mm',
        format: 'a4',
        compress: true
      });

      const pageWidth = isLandscape ? 297 : 210;
      const pageHeight = isLandscape ? 210 : 297;
      const margin = 10; // Safe 10mm margin

      const availWidth = pageWidth - (margin * 2); // 190mm
      const availHeight = pageHeight - (margin * 2); // 277mm

      // Compute scale ensuring 100% fit on a single page
      const scale = Math.min(availWidth / canvas.width, availHeight / canvas.height);
      const finalW = Math.floor(canvas.width * scale * 100) / 100;
      const finalH = Math.floor(canvas.height * scale * 100) / 100;

      // Perfectly center on the single page
      const posX = (pageWidth - finalW) / 2;
      const posY = (pageHeight - finalH) / 2;

      const imgData = canvas.toDataURL('image/jpeg', 0.95);
      pdf.addImage(imgData, 'JPEG', posX, posY, finalW, finalH, undefined, 'FAST');

      // STRICT ENFORCEMENT: Remove any page after page 1
      while (pdf.internal.getNumberOfPages() > 1) {
        pdf.deletePage(pdf.internal.getNumberOfPages());
      }

      pdf.save(`${safeTitle}.pdf`);
      toast(`📄 Downloaded "${safeTitle}.pdf" (1 Page Only)`);
    }

    if (viewerName) localStorage.setItem('istrum_admin_name', viewerName);
    if (viewerChurch) localStorage.setItem('istrum_admin_church', viewerChurch);

    // Asynchronously log the download to the database
    fetch('api.php?action=log_download', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        song_id: state.activeSongId || 'temp_' + Date.now(),
        song_title: songTitle,
        viewer_name: viewerName || 'Creator (Admin)',
        viewer_church: viewerChurch || 'Music Ministry',
        format: format
      })
    }).catch(e => console.warn(e));

  } catch (err) {
    console.error(err);
    toast('❌ Error generating download: ' + (err.message || err));
  } finally {
    if (exportEl && exportEl.parentNode) {
      exportEl.parentNode.removeChild(exportEl);
    }
    progress(false);
  }
}

/* ══════════════════════════════════════════════════════════
   GLOBAL UI UTILITIES
   ══════════════════════════════════════════════════════════ */
function uid() { 
  return Date.now().toString(36) + Math.random().toString(36).slice(2); 
}

function openModal(id) { document.getElementById(id).classList.add('on'); }
function closeModal(id) { document.getElementById(id).classList.remove('on'); }

function progress(show, txt='') {
  const el = document.getElementById('progressOverlay');
  document.getElementById('progTxt').textContent = txt || 'Processing…';
  el.classList.toggle('on', show);
}

let _toastTimer = null;
function toast(msg) {
  const el = document.getElementById('toast');
  el.textContent = msg;
  el.classList.add('on');
  clearTimeout(_toastTimer);
  _toastTimer = setTimeout(() => el.classList.remove('on'), 2500);
}

// Confirmation Dialog Helper
let _confirmOk = null, _confirmCancel = null;
function showConfirm({ title, msg, okLabel='Confirm', cancelLabel='Cancel', danger=false, onOk, onCancel }) {
  document.getElementById('confirmTitle').textContent = title;
  document.getElementById('confirmMsg').textContent = msg;
  const okBtn = document.getElementById('confirmOkBtn');
  okBtn.textContent = okLabel;
  okBtn.className = danger ? 'btn btn-danger' : 'btn btn-primary';
  _confirmOk     = onOk     || null;
  _confirmCancel = onCancel || null;
  openModal('confirmModal');
}
document.getElementById('confirmOkBtn').addEventListener('click', () => {
  closeModal('confirmModal');
  if (_confirmOk) _confirmOk();
});
document.getElementById('confirmCancelBtn').addEventListener('click', () => {
  closeModal('confirmModal');
  if (_confirmCancel) _confirmCancel();
});

function escapeHTML(str) {
  return str.replace(/[&<>'"]/g, 
    tag => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' }[tag] || tag)
  );
}

// Dropdown Click-Outside & Mutual Exclusion handler
document.addEventListener('click', (e) => {
  const details = document.querySelectorAll('details.dropdown');
  details.forEach(d => {
    if (!d.contains(e.target)) {
      d.removeAttribute('open');
    } else {
      const summary = d.querySelector('summary');
      if (summary && summary.contains(e.target)) {
        details.forEach(other => {
          if (other !== d) other.removeAttribute('open');
        });
      }
    }
  });
});

// Load global site settings (footer centralization, etc.)
async function fetchSiteSettings() {
  try {
    const res = await fetch('api.php?action=get_settings');
    const data = await res.json();
    if (data.success) siteSettings = data.data;
  } catch (e) {
    console.warn('Could not load site settings.', e);
  }
}

// Initial Launch checks
window.addEventListener('DOMContentLoaded', () => {
  fetchSiteSettings();
  loadHymnsList();
  checkLegacyLocalStorage();
  initVirtualKeyboard();

  // Navigation tab switching
  document.querySelectorAll('.admin-tab').forEach(tab => {
    tab.addEventListener('click', () => {
      const targetId = tab.dataset.target;
      if (!targetId) return;

      document.querySelectorAll('.admin-tab').forEach(t => t.classList.remove('active'));
      document.querySelectorAll('.admin-section').forEach(s => s.classList.remove('active'));

      tab.classList.add('active');
      const targetSec = document.getElementById(targetId);
      if (targetSec) targetSec.classList.add('active');

      const managerControls = document.getElementById('managerControls');
      if (managerControls) {
        if (targetId === 'songsManagerSection') {
          managerControls.classList.remove('hidden');
        } else {
          managerControls.classList.add('hidden');
        }
      }

      // Load specific section data
      if (targetId === 'categoriesSection') loadCategoriesData();
      if (targetId === 'analyticsSection') loadAnalyticsData();
      if (targetId === 'requestsSection') loadRequestsData();
      if (targetId === 'feedbackSection') loadFeedbackData();
      if (targetId === 'submissionsSection') loadSubmissionsData();
      if (targetId === 'usersSection') loadUsersData();
    });
  });
  
  // Theme initialization
  const isLight = document.body.classList.contains('light-mode');
  document.getElementById('themeIcon').textContent = isLight ? '🌙' : '☀️';

  // Admin download buttons & modal bindings
  const adminDlPngBtn = document.getElementById('adminDlPngBtn');
  if (adminDlPngBtn) {
    adminDlPngBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      const dd = document.getElementById('adminDownloadDropdown'); if (dd) dd.removeAttribute('open');
      openAdminDownloadModal('PNG');
    });
  }

  const adminDlPdfBtn = document.getElementById('adminDlPdfBtn');
  if (adminDlPdfBtn) {
    adminDlPdfBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      const dd = document.getElementById('adminDownloadDropdown'); if (dd) dd.removeAttribute('open');
      openAdminDownloadModal('PDF');
    });
  }

  const adminDlPngBtnAction = document.getElementById('adminDlPngBtnAction');
  if (adminDlPngBtnAction) {
    adminDlPngBtnAction.addEventListener('click', () => {
      openAdminDownloadModal('PNG');
    });
  }

  const adminDlPdfBtnAction = document.getElementById('adminDlPdfBtnAction');
  if (adminDlPdfBtnAction) {
    adminDlPdfBtnAction.addEventListener('click', () => {
      openAdminDownloadModal('PDF');
    });
  }

  const adminDlFormatPng = document.getElementById('adminDlFormatPng');
  const adminDlFormatPdf = document.getElementById('adminDlFormatPdf');
  if (adminDlFormatPng) {
    adminDlFormatPng.addEventListener('click', () => {
      adminSelectedDlFormat = 'PNG';
      adminDlFormatPng.classList.add('active');
      if (adminDlFormatPdf) adminDlFormatPdf.classList.remove('active');
    });
  }
  if (adminDlFormatPdf) {
    adminDlFormatPdf.addEventListener('click', () => {
      adminSelectedDlFormat = 'PDF';
      adminDlFormatPdf.classList.add('active');
      if (adminDlFormatPng) adminDlFormatPng.classList.remove('active');
    });
  }

  const adminDlModalClose = document.getElementById('adminDlModalClose');
  const adminDlCancelBtn = document.getElementById('adminDlCancelBtn');
  if (adminDlModalClose) adminDlModalClose.addEventListener('click', closeAdminDownloadModal);
  if (adminDlCancelBtn) adminDlCancelBtn.addEventListener('click', closeAdminDownloadModal);

  const adminDownloadForm = document.getElementById('adminDownloadForm');
  if (adminDownloadForm) {
    adminDownloadForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = document.getElementById('adminDlViewerName') ? document.getElementById('adminDlViewerName').value.trim() : '';
      const church = document.getElementById('adminDlViewerChurch') ? document.getElementById('adminDlViewerChurch').value.trim() : '';
      closeAdminDownloadModal();
      exportAdminSongSheet(adminSelectedDlFormat, name, church);
    });
  }

  // User management bindings
  const openCreateUserBtn = document.getElementById('openCreateUserModalBtn');
  if (openCreateUserBtn) {
    openCreateUserBtn.addEventListener('click', () => {
      document.getElementById('newUsername').value = '';
      document.getElementById('newPassword').value = '';
      openModal('createUserModal');
    });
  }
  const closeCreateUserBtn = document.getElementById('createUserModalClose');
  if (closeCreateUserBtn) {
    closeCreateUserBtn.addEventListener('click', () => closeModal('createUserModal'));
  }
  const createUserForm = document.getElementById('createUserForm');
  if (createUserForm) {
    createUserForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const username = document.getElementById('newUsername').value.trim();
      const password = document.getElementById('newPassword').value;
      const role = document.getElementById('newRole').value;
      progress(true, 'Creating user…');
      try {
        const res = await fetch('api.php?action=create_user', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ username, password, role })
        });
        const data = await res.json();
        if (data.success) {
          toast('✅ Account created successfully!');
          closeModal('createUserModal');
          loadUsersData();
        } else {
          alert('❌ Creation failed: ' + data.message);
        }
      } catch(err) {
        console.error(err);
        alert('❌ Network error creating user.');
      } finally {
        progress(false);
      }
    });
  }

  // Restore DB bindings
  const restoreForm = document.getElementById('restoreForm');
  if (restoreForm) {
    restoreForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (!confirm('Are you absolutely sure you want to restore the database?\nThis will OVERWRITE all current songs, download logs, users, and request files.')) return;
      const fileInp = document.getElementById('backupFileInput');
      if (!fileInp.files.length) return;
      
      const formData = new FormData();
      formData.append('backup_file', fileInp.files[0]);
      
      progress(true, 'Restoring database backup…');
      try {
        const res = await fetch('api.php?action=restore_db', {
          method: 'POST',
          body: formData
        });
        const data = await res.json();
        if (data.success) {
          alert('✅ Database restored successfully! The page will now reload.');
          window.location.reload();
        } else {
          alert('❌ Restore failed: ' + data.message);
        }
      } catch(err) {
        console.error(err);
        alert('❌ Network error restoring database.');
      } finally {
        progress(false);
      }
    });
  }

  // Category management bindings
  const openAddCatBtn = document.getElementById('openAddCategoryModalBtn');
  if (openAddCatBtn) {
    openAddCatBtn.addEventListener('click', () => {
      document.getElementById('newCategoryNameInput').value = '';
      openModal('addCategoryModal');
      setTimeout(() => document.getElementById('newCategoryNameInput').focus(), 80);
    });
  }
  const closeAddCatBtn = document.getElementById('addCategoryModalClose');
  if (closeAddCatBtn) {
    closeAddCatBtn.addEventListener('click', () => closeModal('addCategoryModal'));
  }
  const addCategoryForm = document.getElementById('addCategoryForm');
  if (addCategoryForm) {
    addCategoryForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const name = document.getElementById('newCategoryNameInput').value.trim();
      if (!name) return;
      progress(true, 'Creating category…');
      try {
        const res = await fetch('api.php?action=add_category', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ name })
        });
        const data = await res.json();
        if (data.success) {
          toast(`✅ Category "${name}" created!`);
          closeModal('addCategoryModal');
          loadCategoriesData();
          loadHymnsList();
        } else {
          toast('❌ ' + data.message);
        }
      } catch(err) {
        console.error(err);
        toast('❌ Error creating category.');
      } finally {
        progress(false);
      }
    });
  }

  // Preview Submission Modal bindings
  const previewSubModalClose = document.getElementById('previewSubModalClose');
  const admPrevSubCloseBtn = document.getElementById('admPrevSubCloseBtn');
  if (previewSubModalClose) previewSubModalClose.addEventListener('click', () => closeModal('previewSubmissionModal'));
  if (admPrevSubCloseBtn) admPrevSubCloseBtn.addEventListener('click', () => closeModal('previewSubmissionModal'));

  const admPrevSubCopyBtn = document.getElementById('admPrevSubCopyBtn');
  if (admPrevSubCopyBtn) {
    admPrevSubCopyBtn.addEventListener('click', async () => {
      if (activePreviewSub && activePreviewSub.lyrics) {
        try {
          await navigator.clipboard.writeText(activePreviewSub.lyrics);
          toast('📋 Lyrics copied to clipboard!');
        } catch (err) {
          toast('❌ Failed to copy lyrics.');
        }
      }
    });
  }

  const admPrevSubImportBtn = document.getElementById('admPrevSubImportBtn');
  if (admPrevSubImportBtn) {
    admPrevSubImportBtn.addEventListener('click', () => {
      if (activePreviewSub) {
        closeModal('previewSubmissionModal');
        importSubmissionToEditor(activePreviewSub.title, activePreviewSub.lyrics);
      }
    });
  }

  // Initial categories load
  loadCategoriesData();
});

<?php endif; ?>

// Shared Theme Toggle
document.getElementById('themeToggle').addEventListener('click', () => {
  const isLight = document.body.classList.contains('light-mode');
  document.body.classList.toggle('light-mode', !isLight);
  document.getElementById('themeIcon').textContent = isLight ? '☀️' : '🌙';
});

// Register PWA Service Worker
if ('serviceWorker' in navigator) {
  window.addEventListener('load', () => {
    navigator.serviceWorker.register('sw.js')
      .then(reg => console.log('[iStrum Admin PWA] Registered:', reg.scope))
      .catch(err => console.warn('[iStrum Admin PWA] Registration failed:', err));
  });
}
</script>

<!-- ══════════════════════════════════
     SITE FOOTER
     ════════════════════════════════════ -->
<footer class="site-footer">
  <div class="footer-inner">
    <!-- Brand / Admin Portal Col -->
    <div class="footer-col footer-brand-col">
      <div class="logo-wm" style="font-size:1.35rem; margin-bottom:4px;"><span class="i">i</span><span class="s">Strum Admin</span></div>
      <p class="footer-tagline">Helping church worship teams &amp; musicians organize and format hymns in harmony.</p>
    </div>

    <!-- Church Col -->
    <div class="footer-col footer-church-col">
      <div class="footer-col-label">Home Church</div>
      <div class="footer-church-title">Blessed Hope Baptist Church</div>
      <div class="footer-loc-desc">📍 Panay Norte, Magsingal, Ilocos Sur</div>
    </div>
  </div>

  <div class="footer-bottom">
    <div class="footer-bottom-inner">
      <span>© 2026 iStrum &nbsp;•&nbsp; All Glory Belongs to God</span>
      <span class="footer-dev-lowkey">Built with ❤️ by John Mark Romias</span>
    </div>
  </div>
</footer>

</body>
</html>
