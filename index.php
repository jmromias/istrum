<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover"/>
  <title>iStrum – Public Hymn Explorer</title>
  <meta name="description" content="Browse, transpose, and view chords and lyrics for church hymns. Made for beginner musicians and worship teams."/>
  <meta name="theme-color" content="#ffffff"/>
  <link rel="manifest" href="manifest.json"/>
  <link rel="icon" type="image/svg+xml" href="icons/icon.svg"/>
  <link rel="apple-touch-icon" href="icons/icon.svg"/>
  <meta name="mobile-web-app-capable" content="yes"/>
  <meta name="apple-mobile-web-app-capable" content="yes"/>
  <meta name="apple-mobile-web-app-status-bar-style" content="default"/>
  <meta name="apple-mobile-web-app-title" content="iStrum"/>

  <!-- CDNs for Exports (PNG & PDF) -->
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

  <link rel="stylesheet" href="style.css"/>
</head>
<body class="light-mode">

<!-- ══════════════════════════════════
     HEADER
     ════════════════════════════════════ -->
<header>
  <div class="header-inner">
    <a class="logo" href="#home" title="iStrum">
      <span class="logo-wm"><span class="i">i</span><span class="s">Strum</span></span>
    </a>

    <div class="hdr-ctrls">
      <a class="btn btn-ghost hdr-portal-btn" href="admin.php">Creator Portal</a>
      <button class="btn btn-ghost hdr-theme-btn" id="themeToggle" title="Toggle Theme"><span id="themeIcon">Dark</span> <span class="theme-lbl">Mode</span></button>
    </div>
  </div>
</header>

<!-- ══════════════════════════════════
     MAIN CONTAINER
     ════════════════════════════════════ -->
<div id="app">

  <!-- ══ LANDING PAGE (4 Sections) ══ -->
  <div id="landingView">

    <!-- ─── SECTION 1: Hero + Bible Verses ─── -->
    <section class="landing-sec" id="landingSec1">
      <!-- Floating Bible verse badges -->
      <div class="bible-verse-float bv-left">
        <span class="bv-ref">Psalm 96:1</span>
        <p class="bv-text">"O sing unto the LORD a new song: sing unto the LORD, all the earth."</p>
        <span class="bv-kjv">KJV</span>
      </div>
      <div class="bible-verse-float bv-right">
        <span class="bv-ref">Ephesians 5:19</span>
        <p class="bv-text">"Speaking to yourselves in psalms and hymns and spiritual songs, singing and making melody in your heart to the Lord."</p>
        <span class="bv-kjv">KJV</span>
      </div>

      <!-- Centre Hero -->
      <div class="landing-hero-center">
        <div class="landing-badge">Music Ministry Tool</div>
        <h1 class="hero-title landing-h1">iStrum Chords</h1>
        <p class="hero-sub">Organize &amp; Arrange Hymns for Your Church</p>
        <p class="landing-intro">
          A digital tool built for Christian music ministries — helping worship teams, praise leaders, and church musicians keep their chord sheets organized, formatted, and ready for every service.
        </p>
        <div style="display:flex; gap:12px; justify-content:center; flex-wrap:wrap; margin-top:32px;">
          <a class="btn btn-primary" href="#explorer" style="padding:14px 28px; font-size:1rem; font-weight:700;">Explore Chord Library</a>
          <a class="btn btn-ghost" href="admin.php" style="padding:14px 28px; font-size:1rem;">Creator Portal</a>
        </div>
        <!-- Scroll hint -->
        <div class="scroll-hint" onclick="document.getElementById('landingSec2').scrollIntoView({behavior:'smooth'})">↓ Learn More</div>
      </div>

      <!-- Bottom Bible verse (center) -->
      <div class="bible-verse-center">
        <span class="bv-ref">Psalm 150:6</span>
        <p class="bv-text">&ldquo;Let every thing that hath breath praise the LORD. Praise ye the LORD.&rdquo;</p>
        <span class="bv-kjv">— KJV</span>
      </div>
    </section>

    <!-- ─── SECTION 2: For Music Ministry + Instruments + Interactive Chord Studio ─── -->
    <section class="landing-sec" id="landingSec2">
      <div class="landing-sec-inner">
        <div class="landing-badge">Built for the Church</div>
        <h2 class="landing-sec-title">For God&rsquo;s Music Ministry</h2>
        <p class="landing-sec-desc">
          iStrum Chords was created to help fellow Christians <strong>automate and organize</strong> their lyrics and chord arrangements — without the hassle of manual formatting or scattered paper sheets.
          Whether your ministry plays guitar, piano, or ukulele, iStrum makes sure your entire congregation is playing from the same sheet.
        </p>

        <!-- Features grid -->
        <div class="features-grid">
          <div class="feature-card">
            <div class="feat-title">Chord Editor</div>
            <p class="feat-desc">Assign guitar chords directly above each word of a lyric line — instantly, interactively.</p>
          </div>
          <div class="feature-card">
            <div class="feat-title">Auto Transpose</div>
            <p class="feat-desc">Shift keys up or down on the fly. No music theory needed — just pick your preferred key.</p>
          </div>
          <div class="feature-card">
            <div class="feat-title">Beginner Friendly</div>
            <p class="feat-desc">Basic chords for beginners. Perfect for those just learning to play for worship.</p>
          </div>
          <div class="feature-card">
            <div class="feat-title">Church Library</div>
            <p class="feat-desc">Build your church's own private chord library, accessible to your worship team.</p>
          </div>
        </div>

        <!-- Instruments illustration -->
        <div class="instruments-wrap">
          <p class="instruments-label">Perfect for chord-based instruments</p>
          <div class="instrument-cards">
            <div class="instrument-card" id="cardGuitar" style="--delay:0s; cursor:pointer;" title="Click to view Guitar chords">
              <div class="instr-name">Guitar</div>
              <div class="instr-sub">Acoustic &amp; Electric</div>
            </div>
            <div class="instrument-card featured" id="cardPiano" style="--delay:0.2s; cursor:pointer;" title="Click to view Piano chords">
              <div class="instr-name">Piano</div>
              <div class="instr-sub">Keys &amp; Keyboard</div>
            </div>
            <div class="instrument-card" id="cardUkulele" style="--delay:0.4s; cursor:pointer;" title="Click to view Ukulele chords">
              <div class="instr-name">Ukulele</div>
              <div class="instr-sub">Soprano &amp; Concert</div>
            </div>
          </div>
        </div>

        <!-- ─── Interactive Basic Chord Charts (Guitar, Piano, Ukulele) ─── -->
        <div class="chord-studio-card" id="chordStudioCard">
          <div style="margin-bottom:18px;">
            <div class="landing-badge" style="margin-bottom:8px;">Interactive Studio</div>
            <h3 style="font-family:var(--font-d); font-size:1.4rem; font-weight:800; color:var(--txt); margin-bottom:6px;">Basic Chords for Beginners</h3>
            <p style="font-size:0.85rem; color:var(--txt2); max-width:540px; margin:0 auto;">
              Explore interactive chord diagrams, finger placements, and audio playback for the core chords used in church worship hymns.
            </p>
          </div>

          <!-- Instrument Switcher Tabs -->
          <div class="cs-instrument-tabs" role="tablist">
            <button class="cs-tab-btn active" id="tabGuitar" data-instr="guitar" type="button">🎸 Guitar</button>
            <button class="cs-tab-btn" id="tabUkulele" data-instr="ukulele" type="button">🪕 Ukulele</button>
            <button class="cs-tab-btn" id="tabPiano" data-instr="piano" type="button">🎹 Piano</button>
          </div>

          <!-- Chord Selection Pills -->
          <div class="cs-pills-wrap" id="csPillsWrap">
            <button class="cs-chord-pill active" data-chord="C" type="button">C</button>
            <button class="cs-chord-pill" data-chord="G" type="button">G</button>
            <button class="cs-chord-pill" data-chord="Am" type="button">Am</button>
            <button class="cs-chord-pill" data-chord="Em" type="button">Em</button>
            <button class="cs-chord-pill" data-chord="D" type="button">D</button>
            <button class="cs-chord-pill" data-chord="F" type="button">F</button>
            <button class="cs-chord-pill" data-chord="Dm" type="button">Dm</button>
            <button class="cs-chord-pill" data-chord="A" type="button">A</button>
            <button class="cs-chord-pill" data-chord="E" type="button">E</button>
            <button class="cs-chord-pill" data-chord="Bm" type="button">Bm</button>
            <button class="cs-chord-pill" data-chord="F#m" type="button">F#m</button>
            <button class="cs-chord-pill" data-chord="C7" type="button">C7</button>
            <button class="cs-chord-pill" data-chord="G7" type="button">G7</button>
            <button class="cs-chord-pill" data-chord="D7" type="button">D7</button>
            <button class="cs-chord-pill" data-chord="A7" type="button">A7</button>
            <button class="cs-chord-pill" data-chord="E7" type="button">E7</button>
          </div>

          <!-- Main Interactive Display Grid -->
          <div class="cs-display-grid">
            <!-- Diagram (Left) -->
            <div class="cs-diagram-container" id="csDiagramContainer">
              <!-- SVG diagram rendered dynamically -->
            </div>

            <!-- Chord Info & Audio (Right) -->
            <div class="cs-info-card">
              <div class="cs-chord-header">
                <div class="cs-chord-name" id="csChordName">C Major</div>
                <div class="cs-instrument-badge" id="csInstrumentBadge">🎸 Guitar Diagram</div>
              </div>

              <div class="cs-notes-row">
                <span class="cs-notes-label">Chord Notes:</span>
                <div class="cs-notes-badges" id="csNotesBadges">
                  <span class="cs-note-pill">C</span>
                  <span class="cs-note-pill">E</span>
                  <span class="cs-note-pill">G</span>
                </div>
              </div>

              <div class="cs-guide-text" id="csGuideText">
                Ring finger on 5th string (3rd fret), Middle on 4th string (2nd fret), Index on 2nd string (1st fret). Open 3rd and 1st strings.
              </div>

              <div class="cs-actions-row">
                <button class="btn-play-chord" id="btnPlayChord" type="button" title="Listen to synthesized chord">
                  <span>🔊</span> Play Chord Sound
                </button>
                <a class="btn-explore-key" id="btnExploreKey" href="#explorer" title="Find hymns in this key">
                  <span>🎵</span> Hymns in this Key
                </a>
              </div>
            </div>
          </div>
        </div>

        <div style="text-align:center; margin-top:40px;">
          <a class="btn btn-primary" href="#explorer" style="padding:12px 24px; font-size:0.9rem; font-weight:700;">Explore Hymn Library</a>
        </div>

        <div style="text-align:center; margin-top:24px;">
          <div class="scroll-hint" onclick="document.getElementById('landingSec3').scrollIntoView({behavior:'smooth'})">↓ About the Developer</div>
        </div>
      </div>
    </section>

    <!-- ─── SECTION 3: Developer Dedication ─── -->
    <section class="landing-sec dedication-sec" id="landingSec3">
      <div class="landing-sec-inner" style="max-width:720px;">
        <div class="landing-badge">To God Be the Glory</div>
        <h2 class="landing-sec-title">A Tool Born from Faith</h2>

        <div class="dedication-card">
          <div class="dedication-quote">
            &ldquo;This is dedicated to God&nbsp;— for His Music Ministry. May every chord played and every lyric sung bring glory to His name alone.&rdquo;
          </div>
          <div class="dedication-author">— The Developer</div>
        </div>

        <p class="landing-sec-desc" style="margin-top:28px;">
          iStrum Chords is a free, open-hearted tool developed by a fellow church musician who wanted to make worship preparation simpler and more organized for local congregations everywhere.
          If this tool has blessed your ministry, share it with a fellow believer.
        </p>

        <!-- Request Access -->
        <div class="request-card" style="margin-top:40px;">
          <h3 class="request-title">Request a Creator Account</h3>
          <p class="request-desc">Do you want to organize your own church hymns and chord sheets? Submit a request below and we will contact you once your account is approved.</p>
          <form id="requestForm" style="display:flex; flex-direction:column; gap:12px; text-align:left;">
            <div style="display:flex; flex-direction:column; gap:4px;">
              <label style="font-size:0.78rem; font-weight:700; color:var(--txt-m);">Your Email Address</label>
              <input type="email" id="reqEmail" placeholder="e.g. pastor@church.org" required style="width:100%; padding:12px; background:rgba(0,0,0,0.02); border:1px solid var(--border); border-radius:var(--r-md); color:var(--txt); outline:none; font-size:0.9rem;" />
            </div>
            <div style="display:flex; flex-direction:column; gap:4px;">
              <label style="font-size:0.78rem; font-weight:700; color:var(--txt-m);">Message &amp; Church Name</label>
              <textarea id="reqMessage" placeholder="Tell us about your church or ministry..." required rows="3" style="width:100%; padding:12px; background:rgba(0,0,0,0.02); border:1px solid var(--border); border-radius:var(--r-md); color:var(--txt); outline:none; font-size:0.9rem; resize:vertical;"></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="margin-top:8px; padding:12px; justify-content:center; width:100%; font-weight:700;">Submit Request</button>
          </form>
        </div>
      </div>
    </section>

  </div><!-- end #landingView -->

  <!-- Hymns Explorer List View -->
  <section class="hero hidden" id="explorerView" style="padding: 24px 0 32px;">
    <!-- Explorer Controls & Search Bar -->
    <div class="explorer-controls" style="max-width:680px; margin:0 auto 12px;">
      <div class="search-bar-wrap" style="flex:1; margin:0;">
        <input type="text" id="searchInput" class="search-inp" placeholder="Type to search hymns by title..." spellcheck="false" autocomplete="off"/>
      </div>
      <div class="view-toggle-grp">
        <button class="view-toggle-btn active" id="viewGridBtn">Grid</button>
        <button class="view-toggle-btn" id="viewListBtn">List</button>
      </div>
      <span id="songCountLabel" class="song-count-label" style="font-size:0.8rem; color:var(--txt-m); font-weight:600; padding: 4px 8px;"></span>
    </div>

    <!-- Category Filter Chips -->
    <div class="cat-filter-wrap">
      <div class="cat-filter-scroll" id="catFilterPills">
        <!-- Dynamically populated category chips: All, No Category, Praise, Worship, etc. -->
      </div>
    </div>

    <!-- Hymns Grid -->
    <div class="song-grid" id="hymnsGrid">
      <div class="lib-empty">
        <div class="prog-spin"></div>
        <p class="lib-empty-txt">Loading hymns from database...</p>
      </div>
    </div>

    <!-- Hymns List (names only) -->
    <div class="song-list hidden" id="hymnsList"></div>

    <!-- Wanna Help Contribute Lyrics Section -->
    <div class="wanna-help-card">
      <div class="landing-badge" style="margin-bottom:10px;">Community Contribution</div>
      <h3 class="wanna-help-title">Wanna Help Us Add More Songs?</h3>
      <p class="wanna-help-desc">
        Can't find a hymn or song in our library? You can help us by searching for any missing song online, copying its lyrics, arranging the line spacing cleanly, and submitting it below! Once submitted, the admin will check it, add the chords, and publish it for everyone to use.
      </p>
      <button class="btn btn-primary" id="openSubmitLyricsBtn" style="padding:12px 24px; font-weight:700; font-size:0.9rem;">Submit Song Lyrics</button>
    </div>
  </section>

  <!-- Hymn Clean View Portal -->
  <div id="editorContainer" class="hidden">
    <!-- Top toolbar -->
    <div class="ed-toolbar">
      <div class="ed-meta">
        <button class="btn btn-ghost" id="backToExplorerBtn">← Back to Explorer</button>
        <div class="divider"></div>
        <span class="song-lbl" style="font-weight:700; color:var(--txt); font-size:1rem;" id="activeSongTitle">Song Title</span>
        <span id="chordBannerTag"></span>
      </div>
      
      <div style="display:flex;gap:6px;flex-wrap:wrap;align-items:center;">
        <!-- Key Signature Display -->
        <span id="keySigDisplay" class="key-sig-viewer" style="display:none;">Key: C</span>

        <!-- Song Navigation Arrows -->
        <div class="song-nav-arrows">
          <button class="btn-nav" id="prevSongBtn" title="Previous Song" disabled>Prev</button>
          <button class="btn-nav" id="nextSongBtn" title="Next Song" disabled>Next</button>
        </div>

        <div class="divider" style="height:20px; margin:0 2px;"></div>

        <!-- Format Menu Dropdown -->
        <details class="dropdown">
          <summary class="btn btn-ghost drop-btn" title="Format Options">View Style ▾</summary>
          <div class="drop-content drop-left" style="min-width: 280px; padding: 12px; gap: 10px;">
            <!-- Lyrics Font -->
            <div class="ctrl-grp" style="background:transparent; border:none; padding:0; justify-content:space-between;">
              <span class="ctrl-lbl">Lyrics Font</span>
              <div style="display:flex;align-items:center;background:var(--glass);border-radius:var(--r-xl);padding:2px;border:1px solid var(--border);">
                <button class="btn btn-ghost" id="fontDec" style="padding:3px 8px;font-size:0.75rem;">A−</button>
                <span class="fs-disp" id="fsDisp" style="width:36px;text-align:center;">14px</span>
                <button class="btn btn-ghost" id="fontInc" style="padding:3px 8px;font-size:0.75rem;">A+</button>
              </div>
            </div>
            <!-- Chords Font & Color -->
            <div class="ctrl-grp" style="background:transparent; border:none; padding:0; justify-content:space-between;">
              <span class="ctrl-lbl">Chords Font</span>
              <div style="display:flex;align-items:center;background:var(--glass);border-radius:var(--r-xl);padding:2px;border:1px solid var(--border);">
                <button class="btn btn-ghost" id="cfontDec" style="padding:3px 8px;font-size:0.75rem;">A−</button>
                <span class="fs-disp" id="cfsDisp" style="width:36px;text-align:center;">15px</span>
                <button class="btn btn-ghost" id="cfontInc" style="padding:3px 8px;font-size:0.75rem;">A+</button>
                <div class="divider" style="height:14px; margin:0 4px;"></div>
                <input type="color" id="chordColorPicker" title="Color" value="#000000" style="cursor:pointer; width:22px; height:22px; padding:0; border:1px solid var(--border); border-radius:50%; background:transparent;" />
                <button class="btn btn-ghost" id="resetColorBtn" style="padding:2px 4px;font-size:0.6rem;margin:0 2px;">↺</button>
              </div>
            </div>
            <!-- Alignment -->
            <div class="ctrl-grp" style="background:transparent; border:none; padding:0; justify-content:space-between;">
              <span class="ctrl-lbl">Alignment</span>
              <div class="align-grp" style="background:var(--glass);border-radius:var(--r-xl);padding:2px;border:1px solid var(--border);">
                <button class="btn btn-ghost active" id="alLeft">≡←</button>
                <button class="btn btn-ghost" id="alCenter">≡</button>
                <button class="btn btn-ghost" id="alRight">→≡</button>
                <button class="btn btn-ghost" id="alJust">⇔</button>
              </div>
            </div>
            <!-- Page Props -->
            <div class="ctrl-grp" style="background:transparent; border:none; padding:0; justify-content:space-between;">
              <span class="ctrl-lbl">Page</span>
              <div style="display:flex; gap:2px; background:var(--glass);border-radius:var(--r-xl);padding:2px;border:1px solid var(--border);">
                <button class="btn btn-ghost active" id="portraitBtn">↕ Port</button>
                <button class="btn btn-ghost" id="landscapeBtn">↔ Land</button>
              </div>
            </div>
          </div>
        </details>

        <!-- Transpose Dropdown -->
        <details class="dropdown">
          <summary class="btn btn-ghost drop-btn" title="Transpose Key">Transpose ▾</summary>
          <div class="drop-content drop-left" style="min-width: 160px; padding: 8px;">
            <div class="ctrl-grp" style="background:transparent; border:none; padding:0; justify-content:space-between;">
              <span class="ctrl-lbl">Notation</span>
              <button class="btn btn-ghost" id="flatsToggle" style="font-size:0.75rem;">Sharps</button>
            </div>
            <div class="divider" style="width:100%; height:1px; margin:4px 0;"></div>
            <div class="ctrl-grp" style="background:transparent; border:none; padding:0; justify-content:center; gap:4px;">
              <button class="btn btn-tr" id="transposeDown">−</button>
              <span class="tr-disp" id="transposeDisplay">±0</span>
              <button class="btn btn-tr" id="transposeUp">+</button>
              <button class="btn btn-ghost" id="transposeReset" style="padding:4px;font-size:.7rem;margin-left:4px;">↺</button>
            </div>
          </div>
        </details>

        <!-- Download Dropdown -->
        <details class="dropdown" id="downloadDropdown">
          <summary class="btn btn-primary drop-btn" id="downloadMainBtn" title="Download Hymn Sheet">📥 Download ▾</summary>
          <div class="drop-content drop-left" style="min-width: 175px; padding: 8px;">
            <button type="button" class="btn btn-ghost" id="dlPngBtn" style="width:100%; justify-content:flex-start; gap:8px;">🖼️ PNG Image</button>
            <button type="button" class="btn btn-ghost" id="dlPdfBtn" style="width:100%; justify-content:flex-start; gap:8px;">📄 PDF Document</button>
          </div>
        </details>

        <!-- Report Issue Button -->
        <button class="btn btn-ghost" id="reportIssueBtn" title="Report wrong chords, lyrics, or spelling">Report Issue</button>
      </div>
    </div>

    <!-- Canvas (Clean View Paper) -->
    <div class="canvas-wrap">
      <div id="editorCanvas">
        <div id="viewSheet">
          <!-- Song content rendered here -->
        </div>
      </div>
    </div>
  </div>

</div>

<!-- ══════════════════════════════════
     MODAL: FEEDBACK REPORT
     ════════════════════════════════════ -->
<div id="feedbackOverlay" class="modal-overlay" role="dialog" aria-modal="true">
  <div class="modal-card" style="max-width: 500px;">
    <div class="modal-hdr">
      <span class="modal-title">⚠️ Report an Issue / Feedback</span>
      <button class="modal-close" id="fbClose">×</button>
    </div>
    <form id="feedbackForm">
      <div class="modal-body" style="display:flex; flex-direction:column; gap:16px;">
        <p style="font-size:0.85rem; color:var(--txt2); line-height:1.5; margin:0;">
          Found a wrong chord, lyrics error, or spelling mistake? Let us know so the music ministry team can fix it!
        </p>

        <!-- Dynamic Song Context Box -->
        <div id="fbSongContext" style="background:var(--bg2); border:1px solid var(--border); border-radius:var(--r-md); padding:10px 14px; font-size:0.85rem; display:flex; align-items:center; gap:10px;">
          <span style="font-size:1.2rem;">🎵</span>
          <div style="flex:1; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
            <span style="color:var(--txt-m); font-size:0.72rem; display:block; font-weight:700; text-transform:uppercase; letter-spacing:0.5px;">Regarding Hymn:</span>
            <strong id="fbSongTitleDisp" style="color:var(--txt); font-size:0.95rem;">General Website Feedback</strong>
          </div>
        </div>

        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Issue Category</label>
          <div class="fb-type-grp">
            <button type="button" class="fb-type-btn active" data-type="wrong_chord">🎸 Wrong Chord</button>
            <button type="button" class="fb-type-btn" data-type="wrong_lyrics">📝 Wrong Lyrics</button>
            <button type="button" class="fb-type-btn" data-type="spelling">🔤 Spelling Error</button>
            <button type="button" class="fb-type-btn" data-type="other">💬 Other Feedback</button>
          </div>
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label for="fbName" class="form-label">Your Name / Church</label>
          <input type="text" id="fbName" class="form-control" placeholder="e.g. Juan Dela Cruz - Grace Baptist" required spellcheck="false"/>
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label for="fbMessage" class="form-label">Describe the Issue</label>
          <textarea id="fbMessage" class="form-control" placeholder="e.g. In Verse 2 line 3, chord above 'grace' should be Em instead of Am..." required rows="4" style="resize:vertical; font-size:0.85rem; line-height:1.5;"></textarea>
        </div>
      </div>
      <div class="modal-foot">
        <button type="button" class="btn btn-ghost" id="fbCancelBtn">Cancel</button>
        <button type="submit" class="btn btn-primary">Submit Report</button>
      </div>
    </form>
  </div>
</div>

<!-- ══════════════════════════════════
     MODAL: SUBMIT SONG LYRICS (WANNA HELP)
     ════════════════════════════════════ -->
<div id="submitLyricsOverlay" class="modal-overlay" role="dialog" aria-modal="true">
  <div class="modal-card" style="max-width: 620px;">
    <div class="modal-hdr">
      <span class="modal-title">Submit Song Lyrics</span>
      <button class="modal-close" id="subLyrClose">×</button>
    </div>

    <!-- Mode Switcher Tabs -->
    <div style="padding: 0 16px 10px;">
      <div class="sub-lyr-tabs" role="tablist">
        <button type="button" class="sub-lyr-tab-btn active" id="subLyrTabEdit">✏️ Input Lyrics</button>
        <button type="button" class="sub-lyr-tab-btn" id="subLyrTabPreview">👁️ Preview Sheet</button>
      </div>
    </div>

    <form id="submitLyricsForm">
      <!-- Edit Mode View -->
      <div id="subLyrEditView" class="modal-body" style="display:flex; flex-direction:column; gap:16px;">
        <p style="font-size:0.85rem; color:var(--txt2); line-height:1.5; margin:0;">
          Search for a song that is missing in our list, copy its lyrics, arrange line spacing cleanly, and submit it! The admin will review it and add the guitar chords.
        </p>
        <div class="form-group" style="margin-bottom:0;">
          <label for="subLyrTitle" class="form-label">Song Title</label>
          <input type="text" id="subLyrTitle" class="form-control" placeholder="e.g. Amazing Grace" required spellcheck="false"/>
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <label for="subLyrName" class="form-label">Your Name / Church</label>
          <input type="text" id="subLyrName" class="form-control" placeholder="e.g. John Doe - Grace Church" required spellcheck="false"/>
        </div>
        <div class="form-group" style="margin-bottom:0;">
          <div style="display:flex; justify-content:space-between; align-items:center;">
            <label for="subLyrContent" class="form-label">Song Lyrics (Line by line with verse spacing)</label>
            <span id="subLyrCharCount" style="font-size:0.75rem; color:var(--txt-m);">0 lines</span>
          </div>
          <textarea id="subLyrContent" class="form-control" placeholder="Paste lyrics here line by line with clear verse spacing..." required rows="7" style="resize:vertical; font-family:var(--font-m); font-size:0.85rem; line-height:1.6;"></textarea>
        </div>
      </div>

      <!-- Preview Mode View -->
      <div id="subLyrPreviewView" class="modal-body hidden" style="display:flex; flex-direction:column; gap:14px;">
        <div class="sub-lyr-preview-card">
          <div class="sub-lyr-preview-header">
            <div class="sub-lyr-preview-title" id="prevDispTitle">Song Title</div>
            <div class="sub-lyr-preview-contrib" id="prevDispContrib">Contributed by: —</div>
          </div>
          <div class="sub-lyr-preview-body" id="prevDispBody">
            No lyrics entered yet. Switch to "Input Lyrics" tab to type or paste the song lyrics.
          </div>
        </div>
        <div class="sub-lyr-stats-badge" id="prevDispStats">
          <span>📊 Lines: <strong id="prevLineCount">0</strong></span>
          <span>📝 Words: <strong id="prevWordCount">0</strong></span>
        </div>
      </div>

      <div class="modal-foot" style="display:flex; justify-content:space-between; align-items:center;">
        <button type="button" class="btn btn-ghost" id="subLyrToggleBtn">👁️ Preview</button>
        <div style="display:flex; gap:8px;">
          <button type="button" class="btn btn-ghost" id="subLyrCancelBtn">Cancel</button>
          <button type="submit" class="btn btn-primary" id="subLyrSubmitBtn">Submit Lyrics</button>
        </div>
      </div>
    </form>
  </div>
</div>

<!-- ══════════════════════════════════
     MODAL: DOWNLOAD HYMN (PNG & PDF)
     ════════════════════════════════════ -->
<div id="downloadModal" class="modal-overlay" role="dialog" aria-modal="true">
  <div class="modal-card" style="max-width: 460px;">
    <div class="modal-hdr">
      <span class="modal-title">📥 Download Hymn Sheet</span>
      <button class="modal-close" id="dlModalClose">×</button>
    </div>
    <form id="downloadForm">
      <div class="modal-body" style="display:flex; flex-direction:column; gap:16px;">
        <div style="background:var(--glass); border:1px solid var(--border); border-radius:var(--r-md); padding:12px 14px;">
          <div style="font-size:0.75rem; color:var(--txt-m); text-transform:uppercase; font-weight:700; letter-spacing:0.05em;">Hymn Sheet</div>
          <div id="dlSongTitleDisp" style="font-size:1.1rem; font-weight:700; color:var(--txt); margin-top:2px;">Song Title</div>
        </div>

        <div class="form-group" style="margin-bottom:0;">
          <label class="form-label">Select File Format</label>
          <div class="dl-format-grp">
            <button type="button" class="dl-format-btn active" data-format="PNG" id="dlFormatPng">
              <span style="font-size:1.4rem;">🖼️</span>
              <span style="font-weight:700; font-size:0.92rem;">PNG Image</span>
              <span style="font-size:0.72rem; color:var(--txt-m);">Crisp High-Res Image</span>
            </button>
            <button type="button" class="dl-format-btn" data-format="PDF" id="dlFormatPdf">
              <span style="font-size:1.4rem;">📄</span>
              <span style="font-weight:700; font-size:0.92rem;">PDF Document</span>
              <span style="font-size:0.72rem; color:var(--txt-m);">Print-Ready A4 PDF</span>
            </button>
          </div>
        </div>

        <div class="form-group" style="margin-bottom:0;">
          <label for="dlViewerName" class="form-label">Your Name</label>
          <input type="text" id="dlViewerName" class="form-control" placeholder="e.g. Juan Dela Cruz" required spellcheck="false"/>
        </div>

        <div class="form-group" style="margin-bottom:0;">
          <label for="dlViewerChurch" class="form-label">Church / Ministry</label>
          <input type="text" id="dlViewerChurch" class="form-control" placeholder="e.g. Blessed Hope Bible Baptist Church" required spellcheck="false"/>
        </div>

        <div style="font-size:0.76rem; color:var(--txt-m); line-height:1.4; display:flex; align-items:center; gap:6px;">
          <span>ℹ️</span> <span>Exported sheets default to a <strong>clean white background</strong> for easy printing.</span>
        </div>
      </div>
      <div class="modal-foot">
        <button type="button" class="btn btn-ghost" id="dlCancelBtn">Cancel</button>
        <button type="submit" class="btn btn-primary" id="dlConfirmBtn" style="padding:10px 20px; font-weight:700;">Download Sheet 🚀</button>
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

<!-- Toast Alert -->
<div id="toast" role="alert"></div>

<!-- ══════════════════════════════════
     JAVASCRIPT LOGIC
     ════════════════════════════════════ -->
<script>
'use strict';

// Surface any uncaught JS error to the toast (helps diagnose live issues)
window.addEventListener('error', (e) => {
  const t = document.getElementById('toast');
  if (t) { t.textContent = '⚠️ JS Error: ' + (e.message || 'unknown'); t.classList.add('show'); }
});

/* ══════════════════════════════════════════════════════════
   CONSTANTS
   ══════════════════════════════════════════════════════════ */
const CHROMATIC_SHARP = ['C','C#','D','D#','E','F','F#','G','G#','A','A#','B'];
const CHROMATIC_FLAT  = ['C','Db','D','Eb','E','F','Gb','G','Ab','A','Bb','B'];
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

/* ══════════════════════════════════════════════════════════
   STATE
   ══════════════════════════════════════════════════════════ */
const state = {
  id:            '',
  title:         '',
  lines:         [],
  hasChords:     false,
  keySignature:  '',
  wrapLines:     true,
  useFlats:      false,
  transposeSteps:0,
  isDarkMode:    false,
  fontSize:      FS_DEF,
  chordFontSize: CFS_DEF,
  chordColor:    '',
  orientation:   'portrait',
  alignment:     'left',
  wmName:        'siirmoshii',
  wmMin:         'Music Ministry',
  wmGlory:       'All Glory Belongs To God'
};

let allHymns = []; // Caches the hymn explorer list
let explorerViewMode = 'grid'; // 'grid' or 'list'
let selectedFbType = 'wrong_chord';
let siteSettings = null; // Global site settings (footer centralization, etc.)

// Load global site settings (used for centralized footer)
async function fetchSiteSettings() {
  try {
    const res = await fetch('api.php?action=get_settings');
    const data = await res.json();
    if (data.success) siteSettings = data.data;
  } catch (e) {
    console.warn('Could not load site settings.', e);
  }
}

// Resolve the footer to display (centralized global footer or per-song)
function effectiveFooter() {
  if (siteSettings && siteSettings.footer_centralized && siteSettings.global_footer) {
    return siteSettings.global_footer;
  }
  return { wmName: state.wmName, wmMin: state.wmMin, wmGlory: state.wmGlory };
}

// First chord root found in the song (basis for the key signature)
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
   DATABASE INTERACTIONS & CATEGORIES
   ══════════════════════════════════════════════════════════ */

let availableCategories = [];
let currentCategoryFilter = 'all'; // 'all', '__none__', or category name
let currentSearchTerm = '';

// Fetch all categories and counts
async function fetchCategories() {
  try {
    const res = await fetch('api.php?action=list_categories');
    const data = await res.json();
    if (data.success) {
      availableCategories = data.categories || [];
      renderCategoryFilterPills();
    }
  } catch (e) {
    console.warn('Could not load categories.', e);
  }
}

// Render dynamic category filter chips
function renderCategoryFilterPills() {
  const container = document.getElementById('catFilterPills');
  if (!container) return;
  container.innerHTML = '';

  // 1. "All Hymns" pill
  const allBtn = document.createElement('button');
  allBtn.type = 'button';
  allBtn.className = 'cat-pill' + (currentCategoryFilter === 'all' ? ' active' : '');
  const totalCount = allHymns.length;
  allBtn.innerHTML = `<span>All Hymns</span> <span class="cat-count">${totalCount}</span>`;
  allBtn.addEventListener('click', () => setCategoryFilter('all'));
  container.appendChild(allBtn);

  // 2. "No Category" pill
  const noneCount = allHymns.filter(s => !s.category || s.category.trim() === '').length;
  const noneBtn = document.createElement('button');
  noneBtn.type = 'button';
  noneBtn.className = 'cat-pill' + (currentCategoryFilter === '__none__' ? ' active' : '');
  noneBtn.innerHTML = `<span>No Category</span> <span class="cat-count">${noneCount}</span>`;
  noneBtn.addEventListener('click', () => setCategoryFilter('__none__'));
  container.appendChild(noneBtn);

  // 3. Registered categories
  availableCategories.forEach(cat => {
    const count = allHymns.filter(s => s.category && s.category.toLowerCase() === cat.toLowerCase()).length;
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'cat-pill' + (currentCategoryFilter === cat ? ' active' : '');
    btn.innerHTML = `<span>${escapeHTML(cat)}</span> <span class="cat-count">${count}</span>`;
    btn.addEventListener('click', () => setCategoryFilter(cat));
    container.appendChild(btn);
  });
}

function setCategoryFilter(cat) {
  currentCategoryFilter = cat;
  renderCategoryFilterPills();
  applyHymnFilters();
}

function applyHymnFilters() {
  const term = (currentSearchTerm || '').toLowerCase().trim();
  const filtered = allHymns.filter(song => {
    // 1. Search title match
    const matchesSearch = !term || (song.title || '').toLowerCase().includes(term);
    if (!matchesSearch) return false;

    // 2. Category match
    if (currentCategoryFilter === 'all') return true;
    if (currentCategoryFilter === '__none__') return !song.category || song.category.trim() === '';
    return song.category && song.category.toLowerCase() === currentCategoryFilter.toLowerCase();
  });

  renderHymnsGrid(filtered);
  renderHymnsList(filtered);
  updateSongCount(filtered.length);
}

// Load available songs list
async function fetchHymnsList() {
  try {
    const res = await fetch('api.php?action=list_songs');
    const data = await res.json();
    if (data.success) {
      allHymns = data.data;
      renderCategoryFilterPills();
      applyHymnFilters();
    } else {
      toast('❌ Failed to load hymns from database.');
    }
  } catch (e) {
    console.error(e);
    toast('❌ Error connecting to database.');
  }
}

// Load individual song data
async function selectSong(id) {
  progress(true, 'Fetching chords…');
  try {
    const res = await fetch(`api.php?action=get_song&id=${encodeURIComponent(id)}`);
    const json = await res.json();
    if (json.success) {
      const song = json.data;
      
      state.id = song.id;
      state.title = song.title;
      state.lines = Array.isArray(song.lines) ? song.lines : [];
      
      const s = song.settings || {};
      state.wrapLines = s.wrapLines !== undefined ? s.wrapLines : true;
      state.transposeSteps = s.transposeSteps || 0;
      state.fontSize = s.fontSize || FS_DEF;
      state.chordFontSize = s.chordFontSize || CFS_DEF;
      state.chordColor = s.chordColor || '';
      state.alignment = s.alignment || 'left';
      state.orientation = s.orientation || 'portrait';
      // Per-song footer (used when footer is not centralized)
      state.wmName = s.wmName || 'siirmoshii';
      state.wmMin = s.wmMin || 'Music Ministry';
      state.wmGlory = s.wmGlory || 'All Glory Belongs To God';
      state.keySignature = s.keySignature || '';

      // If footer is centralized globally, override with the site-wide footer
      if (siteSettings && siteSettings.footer_centralized && siteSettings.global_footer) {
        const gf = siteSettings.global_footer;
        state.wmName  = gf.wmName  || state.wmName;
        state.wmMin   = gf.wmMin   || state.wmMin;
        state.wmGlory = gf.wmGlory || state.wmGlory;
      }
      
      // Detect if song has chords
      state.hasChords = false;
      for (const line of state.lines) {
        if (line.words) {
          for (const w of line.words) {
            if (w.chord) { state.hasChords = true; break; }
          }
        }
        if (state.hasChords) break;
      }
      
      const titleEl = document.getElementById('activeSongTitle');
      if (titleEl) titleEl.textContent = state.title;
      
      // Show chord banner tag
      const bannerEl = document.getElementById('chordBannerTag');
      if (bannerEl) {
        if (state.hasChords) {
          bannerEl.className = 'viewer-chord-banner has-chords';
          bannerEl.textContent = 'Has Chords';
        } else {
          bannerEl.className = 'viewer-chord-banner no-chords';
          bannerEl.textContent = 'Lyrics Only';
        }
      }
      
      // Show key signature (auto-derived from first chord if not set, and transposed live)
      const keySigEl = document.getElementById('keySigDisplay');
      const k = displayKeySignature();
      if (k) {
        keySigEl.textContent = 'Key: ' + k;
        keySigEl.style.display = '';
      } else {
        keySigEl.style.display = 'none';
      }
      
      // Update nav arrows
      updateNavArrows();
      
      // Update UI elements
      setTrDisp(state.transposeSteps);
      applyOrientation(state.orientation);
      applyAlignment(state.alignment);
      updateFormatBarDisplays();
      
      renderViewMode();
      
      // Switch view
      showView('viewer');
      window.location.hash = '#song-' + id;

      // Record hymn view for viewer counter
      recordPageView('song', song.id, song.title);
    } else {
      toast('❌ Song could not be loaded: ' + json.message);
    }
  } catch (e) {
    console.error(e);
    toast('❌ Error loading song details: ' + (e && e.message ? e.message : e));
  } finally {
    progress(false);
  }
}

/* ══════════════════════════════════════════════════════════
   ANALYTICS (BACKGROUND TRACKING FOR SUPERADMIN)
   ══════════════════════════════════════════════════════════ */
async function recordPageView(page = 'home', songId = null, songTitle = null) {
  try {
    const payload = { page, song_id: songId, song_title: songTitle };
    await fetch('api.php?action=record_view', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    });
  } catch (e) {
    // Silent fail in case of offline / network hiccup
  }
}

/* ══════════════════════════════════════════════════════════
   RENDERING
   ══════════════════════════════════════════════════════════ */

function updateSongCount(count) {
  const el = document.getElementById('songCountLabel');
  if (el) {
    el.textContent = count + ' song' + (count !== 1 ? 's' : '');
  }
}

// Render songs list cards (Grid view)
function renderHymnsGrid(songs) {
  const grid = document.getElementById('hymnsGrid');
  grid.innerHTML = '';
  
  if (!songs.length) {
    grid.innerHTML = `
      <div class="lib-empty">
        <div class="lib-empty-icon">📚</div>
        <p class="lib-empty-txt">No hymns found matching your criteria.<br>Try choosing another category or clearing your search.</p>
      </div>
    `;
    return;
  }
  
  songs.forEach(song => {
    const card = document.createElement('div');
    card.className = 'song-card';
    card.dataset.id = song.id;
    card.addEventListener('click', () => selectSong(song.id));
    
    // Tags
    const chordTag = song.has_chords 
      ? '<span class="sc-tag sc-tag-chords">Chords</span>'
      : '<span class="sc-tag sc-tag-lyrics">Lyrics Only</span>';
    const keyTag = (song.has_chords && song.key_signature) 
      ? `<span class="sc-key">Key: ${escapeHTML(song.key_signature)}</span>` 
      : '';
    const catTag = song.category 
      ? `<span class="sc-tag sc-tag-cat">${escapeHTML(song.category)}</span>` 
      : '<span class="sc-tag sc-tag-none">No Category</span>';

    card.innerHTML = `
      <div>
        <div class="sc-title">${escapeHTML(song.title)}</div>
      </div>
      <div class="sc-stats">
        ${chordTag}
        ${keyTag}
        ${catTag}
        <span class="sc-stat" style="background:var(--glass-h); color:var(--txt2); border:1px solid var(--border);">View →</span>
      </div>
    `;
    grid.appendChild(card);
  });
}

// Render songs list (names only)
function renderHymnsList(songs) {
  const list = document.getElementById('hymnsList');
  list.innerHTML = '';
  
  if (!songs.length) {
    list.innerHTML = '<div class="lib-empty" style="padding:24px;"><p class="lib-empty-txt">No hymns found matching your criteria.</p></div>';
    return;
  }
  
  songs.forEach((song, idx) => {
    const item = document.createElement('div');
    item.className = 'song-list-item';
    item.addEventListener('click', () => selectSong(song.id));
    
    const chordTag = song.has_chords 
      ? '<span class="sc-tag sc-tag-chords">Chords</span>'
      : '<span class="sc-tag sc-tag-lyrics">Lyrics</span>';
    const keyTag = (song.has_chords && song.key_signature) 
      ? `<span class="sc-key">Key: ${escapeHTML(song.key_signature)}</span>` 
      : '';
    const catTag = song.category 
      ? `<span class="sc-tag sc-tag-cat">${escapeHTML(song.category)}</span>` 
      : '<span class="sc-tag sc-tag-none">No Category</span>';
    
    item.innerHTML = `
      <span class="sli-num">${idx + 1}.</span>
      <span class="sli-title">${escapeHTML(song.title)}</span>
      <span class="sli-tags">${chordTag}${keyTag}${catTag}</span>
    `;
    list.appendChild(item);
  });
}

// Render chords + lyrics paper
function renderViewMode() {
  const sheet = document.getElementById('viewSheet');
  sheet.innerHTML = '';
  const fs = state.fontSize;
  const cfs = state.chordFontSize;

  const viewBody = document.createElement('div');
  viewBody.className = 'view-body';

  // Title
  if (state.title) {
    const te = document.createElement('div');
    te.className = 'view-song-title'; 
    te.textContent = state.title;
    viewBody.appendChild(te);
  }

  // Lines
  (state.lines || []).forEach(line => {
    if (line.isEmpty || !line.words?.length) {
      const sp = document.createElement('div'); 
      sp.className = 'view-empty'; 
      viewBody.appendChild(sp); 
      return;
    }
    
    const row = document.createElement('div');
    row.className = `view-line al-${state.alignment}`;

    line.words.forEach(wd => {
      const bl = document.createElement('div'); 
      bl.className = 'view-block';
      
      const cs = document.createElement('span');
      cs.className = 'view-chord' + (!wd.chord ? ' empty' : '');
      cs.style.fontSize = cfs + 'px';
      if (state.chordColor) cs.style.color = state.chordColor;
      
      // Transpose
      const activeChord = wd.chord ? transposeChord(wd.chord, state.transposeSteps) : '';
      cs.textContent = activeChord || '\u00A0';
      
      const ls = document.createElement('span');
      ls.className = 'view-lyric'; 
      ls.style.fontSize = fs + 'px';
      ls.textContent = wd.text;
      
      bl.appendChild(cs); 
      bl.appendChild(ls); 
      row.appendChild(bl);
    });
    viewBody.appendChild(row);
  });

  sheet.appendChild(viewBody);
  sheet.appendChild(makeWatermark());

  // Keep the key signature display in sync (after transpose / load)
  const ksig = displayKeySignature();
  const ksigEl = document.getElementById('keySigDisplay');
  if (ksigEl) {
    if (ksig) { ksigEl.textContent = 'Key: ' + ksig; ksigEl.style.display = ''; }
    else { ksigEl.style.display = 'none'; }
  }
}

// Build the watermark / footer element shown at the bottom of the sheet
function makeWatermark() {
  const f = effectiveFooter();
  const wrap = document.createElement('div');
  wrap.className = 'view-watermark';
  wrap.innerHTML = `
    <div class="wm-name">${escapeHTML(f.wmName || '')}</div>
    <div class="wm-min">${escapeHTML(f.wmMin || '')}</div>
    <div class="wm-glory">${escapeHTML(f.wmGlory || '')}</div>
  `;
  return wrap;
}

/* ══════════════════════════════════════════════════════════
   UI HELPERS
   ══════════════════════════════════════════════════════════ */
function escapeHTML(str) {
  if (str === null || str === undefined) return '';
  return String(str).replace(/[&<>'"]/g,
    tag => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' }[tag] || tag)
  );
}

let toastTimer = null;
function toast(msg) {
  const t = document.getElementById('toast');
  if (!t) return;
  t.textContent = msg;
  t.classList.add('show');
  if (toastTimer) clearTimeout(toastTimer);
  toastTimer = setTimeout(() => t.classList.remove('show'), 3200);
}

function progress(show, msg) {
  const ov = document.getElementById('progressOverlay');
  if (!ov) return;
  if (msg) { const p = document.getElementById('progTxt'); if (p) p.textContent = msg; }
  ov.style.display = show ? 'flex' : 'none';
}

// Switch between landing / explorer / song-viewer
function showView(name) {
  const landing = document.getElementById('landingView');
  const explorer = document.getElementById('explorerView');
  const viewer = document.getElementById('editorContainer');
  if (landing) landing.classList.toggle('hidden', name !== 'home');
  if (explorer) explorer.classList.toggle('hidden', name !== 'explorer');
  if (viewer) {
    // #editorContainer is revealed by the .visible class (see style.css), not by removing .hidden
    viewer.classList.toggle('visible', name === 'viewer');
    viewer.classList.toggle('hidden', name !== 'viewer');
  }
  if (name === 'viewer') window.scrollTo({ top: 0, behavior: 'smooth' });
}

function applyOrientation(o) {
  state.orientation = o;
  const canvas = document.getElementById('editorCanvas');
  if (canvas) canvas.classList.toggle('landscape', o === 'landscape');
  const p = document.getElementById('portraitBtn');
  const l = document.getElementById('landscapeBtn');
  if (p) p.classList.toggle('active', o === 'portrait');
  if (l) l.classList.toggle('active', o === 'landscape');
}

function applyAlignment(align) {
  state.alignment = align;
  ['alLeft', 'alCenter', 'alRight', 'alJust'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.classList.remove('active');
  });
  let activeId = 'alLeft';
  if (align === 'center') activeId = 'alCenter';
  else if (align === 'right') activeId = 'alRight';
  else if (align === 'justify') activeId = 'alJust';
  const a = document.getElementById(activeId);
  if (a) a.classList.add('active');
}

function setTrDisp(steps) {
  const d = document.getElementById('transposeDisplay');
  if (d) {
    d.textContent = (steps >= 0 ? '+' : '') + steps;
    d.classList.toggle('active', steps !== 0);
  }
}

function updateFormatBarDisplays() {
  const fs = document.getElementById('fsDisp');
  const cfs = document.getElementById('cfsDisp');
  const cp = document.getElementById('chordColorPicker');
  if (fs) fs.textContent = state.fontSize + 'px';
  if (cfs) cfs.textContent = state.chordFontSize + 'px';
  if (cp) cp.value = state.chordColor || '#000000';
}

function updateNavArrows() {
  const prev = document.getElementById('prevSongBtn');
  const next = document.getElementById('nextSongBtn');
  if (!prev || !next) return;
  const idx = allHymns.findIndex(s => s.id === state.id);
  prev.disabled = idx <= 0;
  next.disabled = idx < 0 || idx >= allHymns.length - 1;
}

// Apply the current transpose (live, non-destructive) to the displayed chords
function applyTranspose(steps) {
  state.transposeSteps = steps;
  setTrDisp(steps);
  renderViewMode();
}

function resetTranspose() {
  state.transposeSteps = 0;
  setTrDisp(0);
  renderViewMode();
}

function toggleFlats() {
  state.useFlats = !state.useFlats;
  const btn = document.getElementById('flatsToggle');
  if (btn) btn.textContent = state.useFlats ? 'Flats' : 'Sharps';
  renderViewMode();
}

function toggleMode() {
  const isLight = document.body.classList.contains('light-mode');
  document.body.classList.toggle('light-mode', !isLight);
  const icon = document.getElementById('themeIcon');
  if (icon) icon.textContent = isLight ? '🌙' : '☀️';
  state.isDarkMode = isLight;
}

/* ══════════════════════════════════════════════════════════
   HYMN EXPORT & DOWNLOAD (PNG & PDF with White Background Default)
   ══════════════════════════════════════════════════════════ */
let selectedDlFormat = 'PNG';

function openDownloadModal(prefFormat = null) {
  if (!state.title || !state.lines || !state.lines.length) {
    toast('⚠️ Please select a hymn first.');
    return;
  }
  if (prefFormat) {
    selectedDlFormat = prefFormat.toUpperCase();
  }

  // Format buttons UI
  const pngBtn = document.getElementById('dlFormatPng');
  const pdfBtn = document.getElementById('dlFormatPdf');
  if (pngBtn && pdfBtn) {
    pngBtn.classList.toggle('active', selectedDlFormat === 'PNG');
    pdfBtn.classList.toggle('active', selectedDlFormat === 'PDF');
  }

  // Pre-fill cached visitor info
  const savedName = localStorage.getItem('istrum_viewer_name') || '';
  const savedChurch = localStorage.getItem('istrum_viewer_church') || '';
  const nameInp = document.getElementById('dlViewerName');
  const churchInp = document.getElementById('dlViewerChurch');
  if (nameInp) nameInp.value = savedName;
  if (churchInp) churchInp.value = savedChurch;

  const titleDisp = document.getElementById('dlSongTitleDisp');
  if (titleDisp) titleDisp.textContent = state.title;

  const modal = document.getElementById('downloadModal');
  if (modal) {
    modal.classList.remove('hidden');
    modal.classList.add('open', 'on');
  }
}

function closeDownloadModal() {
  const modal = document.getElementById('downloadModal');
  if (modal) {
    modal.classList.remove('open', 'on');
    modal.classList.add('hidden');
  }
}

async function logDownloadToDB(songId, songTitle, viewerName, viewerChurch, format) {
  try {
    await fetch('api.php?action=log_download', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify({
        song_id: songId,
        song_title: songTitle,
        viewer_name: viewerName,
        viewer_church: viewerChurch,
        format: format
      })
    });
  } catch (e) {
    console.warn('Could not log download statistics.', e);
  }
}

async function exportSongSheet(format, viewerName, viewerChurch) {
  if (!state.title || !state.lines.length) return;

  progress(true, `Generating ${format} sheet with clean white layout…`);

  // Build off-screen clean white-background sheet element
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
  titleText.textContent = state.title;
  titleDiv.appendChild(titleText);

  const ksig = displayKeySignature();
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
      scale: 2, // 2x scale for crisp high-DPI rendering
      backgroundColor: '#ffffff',
      useCORS: true,
      logging: false,
      width: exportEl.offsetWidth,
      height: exportEl.offsetHeight,
      windowWidth: widthPx
    });

    const safeTitle = (state.title || 'Hymn').replace(/[/\\?%*:|"<>]/g, '-').trim();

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

    // Remember visitor info in localStorage
    if (viewerName) localStorage.setItem('istrum_viewer_name', viewerName);
    if (viewerChurch) localStorage.setItem('istrum_viewer_church', viewerChurch);

    // Asynchronously log the download to the database
    logDownloadToDB(state.id, state.title, viewerName || 'Public Visitor', viewerChurch || 'General', format);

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
   SEARCH / FILTER
   ══════════════════════════════════════════════════════════ */
function filterHymns(q) {
  currentSearchTerm = q || '';
  applyHymnFilters();
}

/* ══════════════════════════════════════════════════════════
   ROUTING (hash based)
   ══════════════════════════════════════════════════════════ */
function handleHash() {
  const h = window.location.hash;
  if (h.startsWith('#song-')) {
    const id = h.slice(6);
    if (id && id !== state.id) selectSong(id);
  } else if (h === '#explorer') {
    showView('explorer');
  } else {
    showView('home');
  }
}
window.addEventListener('hashchange', handleHash);

/* ══════════════════════════════════════════════════════════
   EVENT WIRING + INIT
   ══════════════════════════════════════════════════════════ */
document.addEventListener('DOMContentLoaded', () => {
  const $ = id => document.getElementById(id);

  // Theme toggle
  const themeBtn = $('themeToggle');
  if (themeBtn) themeBtn.addEventListener('click', toggleMode);

  // Explorer view toggle (Grid / List)
  const gBtn = $('viewGridBtn');
  const lBtn = $('viewListBtn');
  if (gBtn) gBtn.addEventListener('click', () => {
    explorerViewMode = 'grid';
    gBtn.classList.add('active'); if (lBtn) lBtn.classList.remove('active');
    $('hymnsGrid').classList.remove('hidden');
    $('hymnsList').classList.add('hidden');
  });
  if (lBtn) lBtn.addEventListener('click', () => {
    explorerViewMode = 'list';
    lBtn.classList.add('active'); if (gBtn) gBtn.classList.remove('active');
    $('hymnsList').classList.remove('hidden');
    $('hymnsGrid').classList.add('hidden');
  });

  // Search
  const search = $('searchInput');
  if (search) search.addEventListener('input', e => filterHymns(e.target.value));

  // Back to explorer
  const back = $('backToExplorerBtn');
  if (back) back.addEventListener('click', () => { window.location.hash = '#explorer'; });

  // Prev / Next song
  const prev = $('prevSongBtn');
  const next = $('nextSongBtn');
  if (prev) prev.addEventListener('click', () => {
    const idx = allHymns.findIndex(s => s.id === state.id);
    if (idx > 0) selectSong(allHymns[idx - 1].id);
  });
  if (next) next.addEventListener('click', () => {
    const idx = allHymns.findIndex(s => s.id === state.id);
    if (idx >= 0 && idx < allHymns.length - 1) selectSong(allHymns[idx + 1].id);
  });

  // Font size controls
  const fd = $('fontDec'); if (fd) fd.addEventListener('click', () => {
    if (state.fontSize > FS_MIN) { state.fontSize--; state.chordFontSize = Math.round(state.fontSize / FS_DEF * CFS_DEF); updateFormatBarDisplays(); renderViewMode(); }
  });
  const fi = $('fontInc'); if (fi) fi.addEventListener('click', () => {
    if (state.fontSize < FS_MAX) { state.fontSize++; state.chordFontSize = Math.round(state.fontSize / FS_DEF * CFS_DEF); updateFormatBarDisplays(); renderViewMode(); }
  });
  const cfd = $('cfontDec'); if (cfd) cfd.addEventListener('click', () => {
    if (state.chordFontSize > FS_MIN - 2) { state.chordFontSize--; updateFormatBarDisplays(); renderViewMode(); }
  });
  const cfi = $('cfontInc'); if (cfi) cfi.addEventListener('click', () => {
    if (state.chordFontSize < FS_MAX) { state.chordFontSize++; updateFormatBarDisplays(); renderViewMode(); }
  });

  // Chord color
  const cp = $('chordColorPicker'); if (cp) cp.addEventListener('input', e => { state.chordColor = e.target.value; renderViewMode(); });
  const rc = $('resetColorBtn'); if (rc) rc.addEventListener('click', () => { state.chordColor = ''; updateFormatBarDisplays(); renderViewMode(); });

  // Alignment
  ['left', 'center', 'right', 'justify'].forEach(a => {
    const map = { left: 'alLeft', center: 'alCenter', right: 'alRight', justify: 'alJust' };
    const el = $(map[a]);
    if (el) el.addEventListener('click', () => { applyAlignment(a); renderViewMode(); });
  });

  // Orientation
  const pb = $('portraitBtn'); if (pb) pb.addEventListener('click', () => applyOrientation('portrait'));
  const lb = $('landscapeBtn'); if (lb) lb.addEventListener('click', () => applyOrientation('landscape'));

  // Transpose
  const td = $('transposeDown'); if (td) td.addEventListener('click', () => applyTranspose(state.transposeSteps - 1));
  const tu = $('transposeUp'); if (tu) tu.addEventListener('click', () => applyTranspose(state.transposeSteps + 1));
  const tr = $('transposeReset'); if (tr) tr.addEventListener('click', resetTranspose);
  const ft = $('flatsToggle'); if (ft) ft.addEventListener('click', toggleFlats);

  // Download buttons & modal bindings
  const dlPngBtn = $('dlPngBtn');
  if (dlPngBtn) {
    dlPngBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      const dd = $('downloadDropdown'); if (dd) dd.removeAttribute('open');
      openDownloadModal('PNG');
    });
  }

  const dlPdfBtn = $('dlPdfBtn');
  if (dlPdfBtn) {
    dlPdfBtn.addEventListener('click', (e) => {
      e.stopPropagation();
      const dd = $('downloadDropdown'); if (dd) dd.removeAttribute('open');
      openDownloadModal('PDF');
    });
  }

  const dlFormatPng = $('dlFormatPng');
  const dlFormatPdf = $('dlFormatPdf');
  if (dlFormatPng) {
    dlFormatPng.addEventListener('click', () => {
      selectedDlFormat = 'PNG';
      dlFormatPng.classList.add('active');
      if (dlFormatPdf) dlFormatPdf.classList.remove('active');
    });
  }
  if (dlFormatPdf) {
    dlFormatPdf.addEventListener('click', () => {
      selectedDlFormat = 'PDF';
      dlFormatPdf.classList.add('active');
      if (dlFormatPng) dlFormatPng.classList.remove('active');
    });
  }

  const dlModalClose = $('dlModalClose');
  const dlCancelBtn = $('dlCancelBtn');
  if (dlModalClose) dlModalClose.addEventListener('click', closeDownloadModal);
  if (dlCancelBtn) dlCancelBtn.addEventListener('click', closeDownloadModal);

  const downloadForm = $('downloadForm');
  if (downloadForm) {
    downloadForm.addEventListener('submit', (e) => {
      e.preventDefault();
      const name = $('dlViewerName') ? $('dlViewerName').value.trim() : '';
      const church = $('dlViewerChurch') ? $('dlViewerChurch').value.trim() : '';
      closeDownloadModal();
      exportSongSheet(selectedDlFormat, name, church);
    });
  }

  // Dropdown Click-Outside handler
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

  // Modals helper functions
  function openModalById(id) {
    const el = $(id);
    if (el) {
      el.classList.remove('hidden');
      el.classList.add('open', 'on');
    }
  }

  function closeModalById(id) {
    const el = $(id);
    if (el) {
      el.classList.remove('open', 'on');
      el.classList.add('hidden');
    }
  }

  // 1. Submit Lyrics Modal (Wanna Help)
  const openSubmitLyricsBtn = $('openSubmitLyricsBtn');
  if (openSubmitLyricsBtn) {
    openSubmitLyricsBtn.addEventListener('click', () => {
      openModalById('submitLyricsOverlay');
      setSubmitLyricsMode('edit');
      const titleInp = $('subLyrTitle');
      if (titleInp) titleInp.focus();
    });
  }
  const subLyrClose = $('subLyrClose');
  const subLyrCancelBtn = $('subLyrCancelBtn');
  if (subLyrClose) subLyrClose.addEventListener('click', () => closeModalById('submitLyricsOverlay'));
  if (subLyrCancelBtn) subLyrCancelBtn.addEventListener('click', () => closeModalById('submitLyricsOverlay'));

  const submitLyricsOverlay = $('submitLyricsOverlay');
  if (submitLyricsOverlay) {
    submitLyricsOverlay.addEventListener('click', (e) => {
      if (e.target === submitLyricsOverlay) closeModalById('submitLyricsOverlay');
    });
  }

  // Submit Lyrics Live Preview Logic
  const subLyrTabEdit = $('subLyrTabEdit');
  const subLyrTabPreview = $('subLyrTabPreview');
  const subLyrEditView = $('subLyrEditView');
  const subLyrPreviewView = $('subLyrPreviewView');
  const subLyrToggleBtn = $('subLyrToggleBtn');

  function updateSubmitLyricsPreview() {
    const title = $('subLyrTitle') ? $('subLyrTitle').value.trim() : '';
    const name = $('subLyrName') ? $('subLyrName').value.trim() : '';
    const lyrics = $('subLyrContent') ? $('subLyrContent').value : '';

    const titleEl = $('prevDispTitle');
    const contribEl = $('prevDispContrib');
    const bodyEl = $('prevDispBody');
    const lineCountEl = $('prevLineCount');
    const wordCountEl = $('prevWordCount');
    const charCountEl = $('subLyrCharCount');

    const lines = lyrics.trim() ? lyrics.trim().split('\n') : [];
    const words = lyrics.trim() ? lyrics.trim().split(/\s+/).filter(Boolean) : [];

    if (titleEl) titleEl.textContent = title || 'Untitled Hymn';
    if (contribEl) contribEl.textContent = name ? `Contributed by: ${name}` : 'Contributed by: Public Musician';
    
    if (bodyEl) {
      if (lyrics.trim()) {
        bodyEl.textContent = lyrics;
      } else {
        bodyEl.innerHTML = '<span style="color:var(--txt-m); font-style:italic;">No lyrics entered yet. Switch back to "Input Lyrics" tab to enter or paste the song lyrics.</span>';
      }
    }

    if (lineCountEl) lineCountEl.textContent = lines.length;
    if (wordCountEl) wordCountEl.textContent = words.length;
    if (charCountEl) charCountEl.textContent = `${lines.length} lines • ${words.length} words`;
  }

  function setSubmitLyricsMode(mode) {
    if (mode === 'preview') {
      updateSubmitLyricsPreview();
      if (subLyrTabPreview) subLyrTabPreview.classList.add('active');
      if (subLyrTabEdit) subLyrTabEdit.classList.remove('active');
      if (subLyrPreviewView) subLyrPreviewView.classList.remove('hidden');
      if (subLyrEditView) subLyrEditView.classList.add('hidden');
      if (subLyrToggleBtn) subLyrToggleBtn.textContent = '✏️ Edit Lyrics';
    } else {
      if (subLyrTabEdit) subLyrTabEdit.classList.add('active');
      if (subLyrTabPreview) subLyrTabPreview.classList.remove('active');
      if (subLyrEditView) subLyrEditView.classList.remove('hidden');
      if (subLyrPreviewView) subLyrPreviewView.classList.add('hidden');
      if (subLyrToggleBtn) subLyrToggleBtn.textContent = '👁️ Preview';
    }
  }

  if (subLyrTabEdit) subLyrTabEdit.addEventListener('click', () => setSubmitLyricsMode('edit'));
  if (subLyrTabPreview) subLyrTabPreview.addEventListener('click', () => setSubmitLyricsMode('preview'));
  if (subLyrToggleBtn) {
    subLyrToggleBtn.addEventListener('click', () => {
      const isPreview = subLyrPreviewView && !subLyrPreviewView.classList.contains('hidden');
      setSubmitLyricsMode(isPreview ? 'edit' : 'preview');
    });
  }

  const subLyrContent = $('subLyrContent');
  if (subLyrContent) subLyrContent.addEventListener('input', updateSubmitLyricsPreview);
  const subLyrTitle = $('subLyrTitle');
  if (subLyrTitle) subLyrTitle.addEventListener('input', updateSubmitLyricsPreview);
  const subLyrName = $('subLyrName');
  if (subLyrName) subLyrName.addEventListener('input', updateSubmitLyricsPreview);

  const submitLyricsForm = $('submitLyricsForm');
  if (submitLyricsForm) {
    submitLyricsForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const title = $('subLyrTitle') ? $('subLyrTitle').value.trim() : '';
      const contributor_name = $('subLyrName') ? $('subLyrName').value.trim() : '';
      const lyrics = $('subLyrContent') ? $('subLyrContent').value.trim() : '';

      if (!title || !contributor_name || !lyrics) {
        toast('⚠️ Please fill out all required fields.');
        return;
      }

      const submitBtn = submitLyricsForm.querySelector('button[type="submit"]');
      if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = 'Submitting…'; }
      progress(true, 'Sending lyrics submission to admin…');

      try {
        const res = await fetch('api.php?action=submit_lyrics', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            title: title,
            contributor_name: contributor_name,
            lyrics: lyrics
          })
        });
        const data = await res.json();
        if (data.success) {
          toast('✅ ' + (data.message || 'Thank you! Your lyrics submission has been sent for admin review.'));
          submitLyricsForm.reset();
          updateSubmitLyricsPreview();
          setSubmitLyricsMode('edit');
          closeModalById('submitLyricsOverlay');
        } else {
          toast('❌ ' + (data.message || 'Submission failed.'));
        }
      } catch (err) {
        console.error(err);
        toast('❌ Error connecting to server: ' + err.message);
      } finally {
        if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = 'Submit Lyrics'; }
        progress(false);
      }
    });
  }

  // 2. Feedback Modal (Report an Issue)
  let activeFbType = 'wrong_chord';
  const fbTypeBtns = document.querySelectorAll('.fb-type-btn');
  fbTypeBtns.forEach(btn => {
    btn.addEventListener('click', () => {
      fbTypeBtns.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');
      activeFbType = btn.dataset.type || 'wrong_chord';
    });
  });

  function openFeedbackModal() {
    const isViewingSong = Boolean(state.id && state.title);
    const currentTitle = isViewingSong ? state.title : 'General Website Feedback';
    
    const songTitleDisp = $('fbSongTitleDisp');
    if (songTitleDisp) songTitleDisp.textContent = currentTitle;

    // Pre-fill name from storage
    const savedName = localStorage.getItem('istrum_viewer_name') || '';
    const nameInp = $('fbName');
    if (nameInp && !nameInp.value) nameInp.value = savedName;

    // Reset feedback type default
    activeFbType = isViewingSong ? 'wrong_chord' : 'other';
    fbTypeBtns.forEach(btn => {
      btn.classList.toggle('active', btn.dataset.type === activeFbType);
    });

    openModalById('feedbackOverlay');
    const msgInp = $('fbMessage');
    if (msgInp) setTimeout(() => msgInp.focus(), 80);
  }

  const reportIssueBtn = $('reportIssueBtn');
  if (reportIssueBtn) reportIssueBtn.addEventListener('click', () => openFeedbackModal());

  const footerReportIssueBtn = $('footerReportIssueBtn');
  if (footerReportIssueBtn) footerReportIssueBtn.addEventListener('click', () => openFeedbackModal());

  const fbClose = $('fbClose');
  const fbCancelBtn = $('fbCancelBtn');
  if (fbClose) fbClose.addEventListener('click', () => closeModalById('feedbackOverlay'));
  if (fbCancelBtn) fbCancelBtn.addEventListener('click', () => closeModalById('feedbackOverlay'));

  const feedbackOverlay = $('feedbackOverlay');
  if (feedbackOverlay) {
    feedbackOverlay.addEventListener('click', (e) => {
      if (e.target === feedbackOverlay) closeModalById('feedbackOverlay');
    });
  }

  const feedbackForm = $('feedbackForm');
  if (feedbackForm) {
    feedbackForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const reporter_name = $('fbName') ? $('fbName').value.trim() : '';
      const message = $('fbMessage') ? $('fbMessage').value.trim() : '';
      const isViewingSong = Boolean(state.id && state.title);
      const song_id = isViewingSong ? state.id : 'general';
      const song_title = isViewingSong ? state.title : 'General Website Feedback';

      if (!reporter_name || !message) {
        toast('⚠️ Please provide your name and describe the issue.');
        return;
      }

      // Remember visitor name
      localStorage.setItem('istrum_viewer_name', reporter_name);

      const submitBtn = feedbackForm.querySelector('button[type="submit"]');
      if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = 'Submitting…'; }
      progress(true, 'Sending report to admin team…');

      try {
        const res = await fetch('api.php?action=submit_feedback', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            song_id: song_id,
            song_title: song_title,
            reporter_name: reporter_name,
            feedback_type: activeFbType,
            message: message
          })
        });
        const data = await res.json();
        if (data.success) {
          toast('✅ ' + (data.message || 'Thank you! Your feedback has been received.'));
          feedbackForm.reset();
          closeModalById('feedbackOverlay');
        } else {
          toast('❌ ' + (data.message || 'Submission failed.'));
        }
      } catch (err) {
        console.error(err);
        toast('❌ Error connecting to server: ' + err.message);
      } finally {
        if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = 'Submit Report'; }
        progress(false);
      }
    });
  }

  // 3. Creator Account Request Form
  const requestForm = $('requestForm');
  if (requestForm) {
    requestForm.addEventListener('submit', async (e) => {
      e.preventDefault();
      const email = $('reqEmail') ? $('reqEmail').value.trim() : '';
      const message = $('reqMessage') ? $('reqMessage').value.trim() : '';

      if (!email || !message) {
        toast('⚠️ Please enter your email and message.');
        return;
      }

      const submitBtn = requestForm.querySelector('button[type="submit"]');
      if (submitBtn) { submitBtn.disabled = true; submitBtn.textContent = 'Submitting…'; }
      progress(true, 'Submitting account request…');

      try {
        const res = await fetch('api.php?action=submit_request', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ email, message })
        });
        const data = await res.json();
        if (data.success) {
          toast('✅ ' + (data.message || 'Request submitted successfully!'));
          requestForm.reset();
        } else {
          toast('❌ ' + (data.message || 'Submission failed.'));
        }
      } catch (err) {
        console.error(err);
        toast('❌ Error connecting to server: ' + err.message);
      } finally {
        if (submitBtn) { submitBtn.disabled = false; submitBtn.textContent = 'Submit Request'; }
        progress(false);
      }
    });
  }

  // Global ESC key to close any modal
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeModalById('submitLyricsOverlay');
      closeModalById('feedbackOverlay');
      closeDownloadModal();
    }
  });

  // Initial load
  fetchSiteSettings().then(() => fetchHymnsList().then(() => fetchCategories()));
  progress(false);
  handleHash();
  recordPageView(window.location.hash.startsWith('#explorer') ? 'explorer' : 'home');

  /* ══════════════════════════════════════════════════════════
     INTERACTIVE CHORD CHART STUDIO (Guitar, Ukulele, Piano)
     ══════════════════════════════════════════════════════════ */
  const CHORD_STUDIO_DB = {
    'C': {
      name: 'C Major',
      notes: ['C', 'E', 'G'],
      guitar: {
        frets: [-1, 3, 2, 0, 1, 0],
        fingers: ['x', 3, 2, 'o', 1, 'o'],
        pitches: ['C3', 'E3', 'G3', 'C4', 'E4'],
        guide: 'Ring finger on 5th string (3rd fret), Middle on 4th string (2nd fret), Index on 2nd string (1st fret). Open 3rd and 1st strings.'
      },
      ukulele: {
        frets: [0, 0, 0, 3],
        fingers: ['o', 'o', 'o', 3],
        pitches: ['G4', 'C4', 'E4', 'C5'],
        guide: 'Ring finger on 1st string (3rd fret). Play open 4th (G), 3rd (C), and 2nd (E) strings.'
      },
      piano: {
        keys: ['C4', 'E4', 'G4'],
        pitches: ['C4', 'E4', 'G4'],
        guide: 'Root note C4, Major third E4, and Perfect fifth G4.'
      }
    },
    'G': {
      name: 'G Major',
      notes: ['G', 'B', 'D'],
      guitar: {
        frets: [3, 2, 0, 0, 0, 3],
        fingers: [2, 1, 'o', 'o', 'o', 3],
        pitches: ['G2', 'B2', 'D3', 'G3', 'B3', 'G4'],
        guide: 'Middle on 6th string (3rd fret), Index on 5th string (2nd fret), Ring on 1st string (3rd fret). Open 4th, 3rd, and 2nd strings.'
      },
      ukulele: {
        frets: [0, 2, 3, 2],
        fingers: ['o', 1, 3, 2],
        pitches: ['G4', 'D4', 'G4', 'B4'],
        guide: 'Index on 3rd string (2nd fret), Ring on 2nd string (3rd fret), Middle on 1st string (2nd fret).'
      },
      piano: {
        keys: ['G4', 'B4', 'D5'],
        pitches: ['G4', 'B4', 'D5'],
        guide: 'Root note G4, Major third B4, and Perfect fifth D5.'
      }
    },
    'Am': {
      name: 'A Minor',
      notes: ['A', 'C', 'E'],
      guitar: {
        frets: [-1, 0, 2, 2, 1, 0],
        fingers: ['x', 'o', 2, 3, 1, 'o'],
        pitches: ['A2', 'E3', 'A3', 'C4', 'E4'],
        guide: 'Middle on 4th string (2nd fret), Ring on 3rd string (2nd fret), Index on 2nd string (1st fret).'
      },
      ukulele: {
        frets: [2, 0, 0, 0],
        fingers: [2, 'o', 'o', 'o'],
        pitches: ['A4', 'C4', 'E4', 'A4'],
        guide: 'Middle finger on 4th string (2nd fret). Very easy single-finger beginner chord!'
      },
      piano: {
        keys: ['A4', 'C5', 'E5'],
        pitches: ['A4', 'C5', 'E5'],
        guide: 'Root note A4, Minor third C5, and Perfect fifth E5.'
      }
    },
    'Em': {
      name: 'E Minor',
      notes: ['E', 'G', 'B'],
      guitar: {
        frets: [0, 2, 2, 0, 0, 0],
        fingers: ['o', 2, 3, 'o', 'o', 'o'],
        pitches: ['E2', 'B2', 'E3', 'G3', 'B3', 'E4'],
        guide: 'Middle on 5th string (2nd fret), Ring on 4th string (2nd fret). Strum all 6 strings.'
      },
      ukulele: {
        frets: [0, 4, 3, 2],
        fingers: ['o', 3, 2, 1],
        pitches: ['G4', 'E4', 'G4', 'B4'],
        guide: 'Staircase shape: Index on 1st string (2nd fret), Middle on 2nd string (3rd fret), Ring on 3rd string (4th fret).'
      },
      piano: {
        keys: ['E4', 'G4', 'B4'],
        pitches: ['E4', 'G4', 'B4'],
        guide: 'Root note E4, Minor third G4, and Perfect fifth B4.'
      }
    },
    'D': {
      name: 'D Major',
      notes: ['D', 'F#', 'A'],
      guitar: {
        frets: [-1, -1, 0, 2, 3, 2],
        fingers: ['x', 'x', 'o', 1, 3, 2],
        pitches: ['D3', 'A3', 'D4', 'F#4'],
        guide: 'Index on 3rd string (2nd fret), Ring on 2nd string (3rd fret), Middle on 1st string (2nd fret).'
      },
      ukulele: {
        frets: [2, 2, 2, 0],
        fingers: [1, 2, 3, 'o'],
        pitches: ['A4', 'D4', 'F#4', 'A4'],
        guide: 'Barre or group fingers 1, 2, and 3 on 2nd fret of 4th, 3rd, and 2nd strings.'
      },
      piano: {
        keys: ['D4', 'F#4', 'A4'],
        pitches: ['D4', 'F#4', 'A4'],
        guide: 'Root note D4, Major third F#4, and Perfect fifth A4.'
      }
    },
    'F': {
      name: 'F Major',
      notes: ['F', 'A', 'C'],
      guitar: {
        frets: [1, 3, 3, 2, 1, 1],
        fingers: [1, 3, 4, 2, 1, 1],
        pitches: ['F2', 'C3', 'F3', 'A3', 'C4', 'F4'],
        guide: 'Barre 1st fret with Index. Ring on 5th string (3rd fret), Pinky on 4th string (3rd fret), Middle on 3rd string (2nd fret).'
      },
      ukulele: {
        frets: [2, 0, 1, 0],
        fingers: [2, 'o', 1, 'o'],
        pitches: ['A4', 'C4', 'F4', 'A4'],
        guide: 'Middle on 4th string (2nd fret), Index on 2nd string (1st fret). Open 3rd and 1st strings.'
      },
      piano: {
        keys: ['F4', 'A4', 'C5'],
        pitches: ['F4', 'A4', 'C5'],
        guide: 'Root note F4, Major third A4, and Perfect fifth C5.'
      }
    },
    'Dm': {
      name: 'D Minor',
      notes: ['D', 'F', 'A'],
      guitar: {
        frets: [-1, -1, 0, 2, 3, 1],
        fingers: ['x', 'x', 'o', 2, 3, 1],
        pitches: ['D3', 'A3', 'D4', 'F4'],
        guide: 'Index on 1st string (1st fret), Middle on 3rd string (2nd fret), Ring on 2nd string (3rd fret).'
      },
      ukulele: {
        frets: [2, 2, 1, 0],
        fingers: [2, 3, 1, 'o'],
        pitches: ['A4', 'D4', 'F4', 'A4'],
        guide: 'Index on 2nd string (1st fret), Middle on 4th string (2nd fret), Ring on 3rd string (2nd fret).'
      },
      piano: {
        keys: ['D4', 'F4', 'A4'],
        pitches: ['D4', 'F4', 'A4'],
        guide: 'Root note D4, Minor third F4, and Perfect fifth A4.'
      }
    },
    'A': {
      name: 'A Major',
      notes: ['A', 'C#', 'E'],
      guitar: {
        frets: [-1, 0, 2, 2, 2, 0],
        fingers: ['x', 'o', 1, 2, 3, 'o'],
        pitches: ['A2', 'E3', 'A3', 'C#4', 'E4'],
        guide: 'Index, Middle, and Ring grouped together on 2nd fret of 4th, 3rd, and 2nd strings.'
      },
      ukulele: {
        frets: [2, 1, 0, 0],
        fingers: [2, 1, 'o', 'o'],
        pitches: ['A4', 'C#4', 'E4', 'A4'],
        guide: 'Middle on 4th string (2nd fret), Index on 3rd string (1st fret). Open 2nd and 1st strings.'
      },
      piano: {
        keys: ['A4', 'C#5', 'E5'],
        pitches: ['A4', 'C#5', 'E5'],
        guide: 'Root note A4, Major third C#5, and Perfect fifth E5.'
      }
    },
    'E': {
      name: 'E Major',
      notes: ['E', 'G#', 'B'],
      guitar: {
        frets: [0, 2, 2, 1, 0, 0],
        fingers: ['o', 2, 3, 1, 'o', 'o'],
        pitches: ['E2', 'B2', 'E3', 'G#3', 'B3', 'E4'],
        guide: 'Middle on 5th string (2nd fret), Ring on 4th string (2nd fret), Index on 3rd string (1st fret).'
      },
      ukulele: {
        frets: [4, 4, 4, 2],
        fingers: [2, 3, 4, 1],
        pitches: ['B4', 'E4', 'G#4', 'B4'],
        guide: 'Index on 1st string (2nd fret), remaining three fingers on 4th fret of 4th, 3rd, and 2nd strings.'
      },
      piano: {
        keys: ['E4', 'G#4', 'B4'],
        pitches: ['E4', 'G#4', 'B4'],
        guide: 'Root note E4, Major third G#4, and Perfect fifth B4.'
      }
    },
    'Bm': {
      name: 'B Minor',
      notes: ['B', 'D', 'F#'],
      guitar: {
        frets: [-1, 2, 4, 4, 3, 2],
        fingers: ['x', 1, 3, 4, 2, 1],
        pitches: ['B2', 'F#3', 'B3', 'D4', 'F#4'],
        guide: 'Barre 2nd fret from 5th string down. Ring on 4th string (4th fret), Pinky on 3rd string (4th fret), Middle on 2nd string (3rd fret).'
      },
      ukulele: {
        frets: [4, 2, 2, 2],
        fingers: [4, 1, 1, 1],
        pitches: ['B4', 'D4', 'F#4', 'B4'],
        guide: 'Barre 2nd fret across 1st, 2nd, and 3rd strings with Index, Ring on 4th string (4th fret).'
      },
      piano: {
        keys: ['B4', 'D5', 'F#5'],
        pitches: ['B4', 'D5', 'F#5'],
        guide: 'Root note B4, Minor third D5, and Perfect fifth F#5.'
      }
    },
    'F#m': {
      name: 'F# Minor',
      notes: ['F#', 'A', 'C#'],
      guitar: {
        frets: [2, 4, 4, 2, 2, 2],
        fingers: [1, 3, 4, 1, 1, 1],
        pitches: ['F#2', 'C#3', 'F#3', 'A3', 'C#4', 'F#4'],
        guide: 'Full barre on 2nd fret with Index, Ring on 5th string (4th fret), Pinky on 4th string (4th fret).'
      },
      ukulele: {
        frets: [2, 1, 2, 0],
        fingers: [2, 1, 3, 'o'],
        pitches: ['A4', 'C#4', 'F#4', 'A4'],
        guide: 'Middle on 4th string (2nd fret), Index on 3rd string (1st fret), Ring on 2nd string (2nd fret).'
      },
      piano: {
        keys: ['F#4', 'A4', 'C#5'],
        pitches: ['F#4', 'A4', 'C#5'],
        guide: 'Root note F#4, Minor third A4, and Perfect fifth C#5.'
      }
    },
    'C7': {
      name: 'C Dominant 7th',
      notes: ['C', 'E', 'G', 'Bb'],
      guitar: {
        frets: [-1, 3, 2, 3, 1, 0],
        fingers: ['x', 3, 2, 4, 1, 'o'],
        pitches: ['C3', 'E3', 'Bb3', 'C4', 'E4'],
        guide: 'Standard C major shape plus Pinky on 3rd string (3rd fret).'
      },
      ukulele: {
        frets: [0, 0, 0, 1],
        fingers: ['o', 'o', 'o', 1],
        pitches: ['G4', 'C4', 'E4', 'Bb4'],
        guide: 'Index finger on 1st string (1st fret). Very easy 1-finger blues/gospel chord!'
      },
      piano: {
        keys: ['C4', 'E4', 'G4', 'A#4'],
        pitches: ['C4', 'E4', 'G4', 'A#4'],
        guide: 'Root C4, Major 3rd E4, Perfect 5th G4, and Minor 7th Bb4 (A#4).'
      }
    },
    'G7': {
      name: 'G Dominant 7th',
      notes: ['G', 'B', 'D', 'F'],
      guitar: {
        frets: [3, 2, 0, 0, 0, 1],
        fingers: [3, 2, 'o', 'o', 'o', 1],
        pitches: ['G2', 'B2', 'D3', 'G3', 'B3', 'F4'],
        guide: 'Index on 1st string (1st fret), Middle on 5th string (2nd fret), Ring on 6th string (3rd fret).'
      },
      ukulele: {
        frets: [0, 2, 1, 2],
        fingers: ['o', 2, 1, 3],
        pitches: ['G4', 'D4', 'F4', 'B4'],
        guide: 'Index on 2nd string (1st fret), Middle on 3rd string (2nd fret), Ring on 1st string (2nd fret).'
      },
      piano: {
        keys: ['G4', 'B4', 'D5', 'F5'],
        pitches: ['G4', 'B4', 'D5', 'F5'],
        guide: 'Root G4, Major 3rd B4, Perfect 5th D5, and Minor 7th F5.'
      }
    },
    'D7': {
      name: 'D Dominant 7th',
      notes: ['D', 'F#', 'A', 'C'],
      guitar: {
        frets: [-1, -1, 0, 2, 1, 2],
        fingers: ['x', 'x', 'o', 2, 1, 3],
        pitches: ['D3', 'A3', 'C4', 'F#4'],
        guide: 'Index on 2nd string (1st fret), Middle on 3rd string (2nd fret), Ring on 1st string (2nd fret).'
      },
      ukulele: {
        frets: [2, 0, 2, 0],
        fingers: [2, 'o', 3, 'o'],
        pitches: ['A4', 'C4', 'F#4', 'A4'],
        guide: 'Middle on 4th string (2nd fret), Ring on 2nd string (2nd fret). Open 3rd and 1st strings.'
      },
      piano: {
        keys: ['D4', 'F#4', 'A4', 'C5'],
        pitches: ['D4', 'F#4', 'A4', 'C5'],
        guide: 'Root D4, Major 3rd F#4, Perfect 5th A4, and Minor 7th C5.'
      }
    },
    'A7': {
      name: 'A Dominant 7th',
      notes: ['A', 'C#', 'E', 'G'],
      guitar: {
        frets: [-1, 0, 2, 0, 2, 0],
        fingers: ['x', 'o', 2, 'o', 3, 'o'],
        pitches: ['A2', 'E3', 'G3', 'C#4', 'E4'],
        guide: 'Middle on 4th string (2nd fret), Ring on 2nd string (2nd fret). Open 5th, 3rd, and 1st strings.'
      },
      ukulele: {
        frets: [0, 1, 0, 0],
        fingers: ['o', 1, 'o', 'o'],
        pitches: ['G4', 'C#4', 'E4', 'A4'],
        guide: 'Index finger on 3rd string (1st fret). Open 4th, 2nd, and 1st strings.'
      },
      piano: {
        keys: ['A4', 'C#5', 'E5', 'G5'],
        pitches: ['A4', 'C#5', 'E5', 'G5'],
        guide: 'Root A4, Major 3rd C#5, Perfect 5th E5, and Minor 7th G5.'
      }
    },
    'E7': {
      name: 'E Dominant 7th',
      notes: ['E', 'G#', 'B', 'D'],
      guitar: {
        frets: [0, 2, 0, 1, 0, 0],
        fingers: ['o', 2, 'o', 1, 'o', 'o'],
        pitches: ['E2', 'B2', 'D3', 'G#3', 'B3', 'E4'],
        guide: 'Middle on 5th string (2nd fret), Index on 3rd string (1st fret). All other strings open.'
      },
      ukulele: {
        frets: [1, 2, 0, 2],
        fingers: [1, 2, 'o', 3],
        pitches: ['G#4', 'D4', 'E4', 'B4'],
        guide: 'Index on 4th string (1st fret), Middle on 3rd string (2nd fret), Ring on 1st string (2nd fret).'
      },
      piano: {
        keys: ['E4', 'G#4', 'B4', 'D5'],
        pitches: ['E4', 'G#4', 'B4', 'D5'],
        guide: 'Root E4, Major 3rd G#4, Perfect 5th B4, and Minor 7th D5.'
      }
    }
  };

  let curStudioInstr = 'guitar';
  let curStudioChord = 'C';
  let _studioAudioCtx = null;

  const NOTE_FREQS = {
    'E2': 82.41, 'F2': 87.31, 'F#2': 92.50, 'G2': 98.00, 'G#2': 103.83, 'A2': 110.00, 'A#2': 116.54, 'B2': 123.47,
    'C3': 130.81, 'C#3': 138.59, 'D3': 146.83, 'D#3': 155.56, 'E3': 164.81, 'F3': 174.61, 'F#3': 185.00, 'G3': 196.00, 'G#3': 207.65, 'A3': 220.00, 'A#3': 233.08, 'B3': 246.94,
    'C4': 261.63, 'C#4': 277.18, 'D4': 293.66, 'D#4': 311.13, 'E4': 329.63, 'F4': 349.23, 'F#4': 369.99, 'G4': 392.00, 'G#4': 415.30, 'A4': 440.00, 'A#4': 466.16, 'B4': 493.88,
    'C5': 523.25, 'C#5': 554.37, 'D5': 587.33, 'D#5': 622.25, 'E5': 659.25, 'F5': 698.46, 'F#5': 739.99, 'G5': 783.99, 'G#5': 830.61, 'A5': 880.00, 'A#5': 932.33, 'B5': 987.77
  };

  function playStudioChord() {
    const AudioCtx = window.AudioContext || window.webkitAudioContext;
    if (!AudioCtx) return;
    if (!_studioAudioCtx) _studioAudioCtx = new AudioCtx();
    if (_studioAudioCtx.state === 'suspended') _studioAudioCtx.resume();

    const chord = CHORD_STUDIO_DB[curStudioChord];
    if (!chord) return;

    const instData = chord[curStudioInstr] || chord.guitar;
    const pitches = instData.pitches || chord.piano.keys || [];
    const now = _studioAudioCtx.currentTime;

    pitches.forEach((p, idx) => {
      const freq = NOTE_FREQS[p];
      if (!freq) return;

      const osc = _studioAudioCtx.createOscillator();
      const gain = _studioAudioCtx.createGain();

      if (curStudioInstr === 'guitar') {
        osc.type = 'triangle';
        const noteTime = now + idx * 0.038;
        gain.gain.setValueAtTime(0.0001, noteTime);
        gain.gain.exponentialRampToValueAtTime(0.32, noteTime + 0.015);
        gain.gain.exponentialRampToValueAtTime(0.0001, noteTime + 1.6);
        osc.frequency.setValueAtTime(freq, noteTime);
        osc.connect(gain);
        gain.connect(_studioAudioCtx.destination);
        osc.start(noteTime);
        osc.stop(noteTime + 1.7);
      } else if (curStudioInstr === 'ukulele') {
        osc.type = 'sine';
        const noteTime = now + idx * 0.026;
        gain.gain.setValueAtTime(0.0001, noteTime);
        gain.gain.exponentialRampToValueAtTime(0.38, noteTime + 0.01);
        gain.gain.exponentialRampToValueAtTime(0.0001, noteTime + 1.2);
        osc.frequency.setValueAtTime(freq, noteTime);
        osc.connect(gain);
        gain.connect(_studioAudioCtx.destination);
        osc.start(noteTime);
        osc.stop(noteTime + 1.3);
      } else {
        // Piano
        osc.type = 'sine';
        const noteTime = now;
        gain.gain.setValueAtTime(0.0001, noteTime);
        gain.gain.exponentialRampToValueAtTime(0.28, noteTime + 0.02);
        gain.gain.exponentialRampToValueAtTime(0.0001, noteTime + 1.8);
        osc.frequency.setValueAtTime(freq, noteTime);
        osc.connect(gain);
        gain.connect(_studioAudioCtx.destination);
        osc.start(noteTime);
        osc.stop(noteTime + 1.9);
      }
    });
  }

  function renderGuitarSVG(guitarData) {
    const frets = guitarData.frets || [-1,0,0,0,0,0];
    const fingers = guitarData.fingers || ['x','o','o','o','o','o'];
    const stringNames = ['E', 'A', 'D', 'G', 'B', 'E'];
    const numStrings = 6;
    const startX = 36;
    const stringSpacing = 24;
    const nutY = 56;
    const fretSpacing = 36;
    const numFrets = 4;

    let svg = `<svg viewBox="0 0 192 240" width="100%" height="100%" style="max-height:240px;" xmlns="http://www.w3.org/2000/svg">`;
    svg += `<rect x="${startX - 6}" y="${nutY}" width="${(numStrings - 1) * stringSpacing + 12}" height="${numFrets * fretSpacing}" rx="4" fill="rgba(128,128,128,0.06)"/>`;
    svg += `<line x1="${startX - 6}" y1="${nutY}" x2="${startX + (numStrings - 1) * stringSpacing + 6}" y2="${nutY}" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>`;

    for (let f = 1; f <= numFrets; f++) {
      const y = nutY + f * fretSpacing;
      svg += `<line x1="${startX - 4}" y1="${y}" x2="${startX + (numStrings - 1) * stringSpacing + 4}" y2="${y}" stroke="currentColor" stroke-opacity="0.3" stroke-width="1.5"/>`;
    }

    for (let s = 0; s < numStrings; s++) {
      const x = startX + s * stringSpacing;
      const strokeW = 1 + (numStrings - 1 - s) * 0.4;
      svg += `<line x1="${x}" y1="${nutY}" x2="${x}" y2="${nutY + numFrets * fretSpacing}" stroke="currentColor" stroke-opacity="0.75" stroke-width="${strokeW}"/>`;
      
      const fretVal = frets[s];
      if (fretVal === -1) {
        svg += `<text x="${x}" y="36" text-anchor="middle" font-size="12" font-weight="800" fill="currentColor" opacity="0.6">✕</text>`;
      } else if (fretVal === 0) {
        svg += `<circle cx="${x}" cy="32" r="5" fill="none" stroke="currentColor" stroke-width="1.8" opacity="0.85"/>`;
      }

      if (fretVal > 0 && fretVal <= numFrets) {
        const dotY = nutY + (fretVal - 0.5) * fretSpacing;
        const fingerNum = fingers[s] || '';
        svg += `<circle cx="${x}" cy="${dotY}" r="9.5" fill="currentColor"/>`;
        if (fingerNum && typeof fingerNum === 'number') {
          svg += `<text x="${x}" y="${dotY + 3.5}" text-anchor="middle" font-size="10" font-weight="900" fill="var(--bg)">${fingerNum}</text>`;
        }
      }

      svg += `<text x="${x}" y="226" text-anchor="middle" font-size="11" font-weight="700" fill="currentColor" opacity="0.5" font-family="var(--font-m)">${stringNames[s]}</text>`;
    }

    svg += `</svg>`;
    return svg;
  }

  function renderUkuleleSVG(ukuData) {
    const frets = ukuData.frets || [0,0,0,0];
    const fingers = ukuData.fingers || ['o','o','o','o'];
    const stringNames = ['G', 'C', 'E', 'A'];
    const numStrings = 4;
    const startX = 46;
    const stringSpacing = 32;
    const nutY = 56;
    const fretSpacing = 36;
    const numFrets = 4;

    let svg = `<svg viewBox="0 0 192 240" width="100%" height="100%" style="max-height:240px;" xmlns="http://www.w3.org/2000/svg">`;
    svg += `<rect x="${startX - 6}" y="${nutY}" width="${(numStrings - 1) * stringSpacing + 12}" height="${numFrets * fretSpacing}" rx="4" fill="rgba(128,128,128,0.06)"/>`;
    svg += `<line x1="${startX - 6}" y1="${nutY}" x2="${startX + (numStrings - 1) * stringSpacing + 6}" y2="${nutY}" stroke="currentColor" stroke-width="5" stroke-linecap="round"/>`;

    for (let f = 1; f <= numFrets; f++) {
      const y = nutY + f * fretSpacing;
      svg += `<line x1="${startX - 4}" y1="${y}" x2="${startX + (numStrings - 1) * stringSpacing + 4}" y2="${y}" stroke="currentColor" stroke-opacity="0.3" stroke-width="1.5"/>`;
    }

    for (let s = 0; s < numStrings; s++) {
      const x = startX + s * stringSpacing;
      svg += `<line x1="${x}" y1="${nutY}" x2="${x}" y2="${nutY + numFrets * fretSpacing}" stroke="currentColor" stroke-opacity="0.75" stroke-width="2"/>`;

      const fretVal = frets[s];
      if (fretVal === -1) {
        svg += `<text x="${x}" y="36" text-anchor="middle" font-size="12" font-weight="800" fill="currentColor" opacity="0.6">✕</text>`;
      } else if (fretVal === 0) {
        svg += `<circle cx="${x}" cy="32" r="5" fill="none" stroke="currentColor" stroke-width="1.8" opacity="0.85"/>`;
      }

      if (fretVal > 0 && fretVal <= numFrets) {
        const dotY = nutY + (fretVal - 0.5) * fretSpacing;
        const fingerNum = fingers[s] || '';
        svg += `<circle cx="${x}" cy="${dotY}" r="9.5" fill="currentColor"/>`;
        if (fingerNum && typeof fingerNum === 'number') {
          svg += `<text x="${x}" y="${dotY + 3.5}" text-anchor="middle" font-size="10" font-weight="900" fill="var(--bg)">${fingerNum}</text>`;
        }
      }

      svg += `<text x="${x}" y="226" text-anchor="middle" font-size="11" font-weight="700" fill="currentColor" opacity="0.5" font-family="var(--font-m)">${stringNames[s]}</text>`;
    }

    svg += `</svg>`;
    return svg;
  }

  function renderPianoSVG(pianoData) {
    const activeKeys = pianoData.keys || ['C4', 'E4', 'G4'];
    const whiteKeys = [
      { id: 'C4', note: 'C' }, { id: 'D4', note: 'D' }, { id: 'E4', note: 'E' }, { id: 'F4', note: 'F' },
      { id: 'G4', note: 'G' }, { id: 'A4', note: 'A' }, { id: 'B4', note: 'B' },
      { id: 'C5', note: 'C' }, { id: 'D5', note: 'D' }, { id: 'E5', note: 'E' }, { id: 'F5', note: 'F' },
      { id: 'G5', note: 'G' }, { id: 'A5', note: 'A' }, { id: 'B5', note: 'B' }
    ];
    const blackKeys = [
      { id: 'C#4', wIndex: 0, note: 'C#' }, { id: 'D#4', wIndex: 1, note: 'D#' },
      { id: 'F#4', wIndex: 3, note: 'F#' }, { id: 'G#4', wIndex: 4, note: 'G#' }, { id: 'A#4', wIndex: 5, note: 'A#' },
      { id: 'C#5', wIndex: 7, note: 'C#' }, { id: 'D#5', wIndex: 8, note: 'D#' },
      { id: 'F#5', wIndex: 10, note: 'F#' }, { id: 'G#5', wIndex: 11, note: 'G#' }, { id: 'A#5', wIndex: 12, note: 'A#' }
    ];

    const keyW = 20;
    const keyH = 110;
    const bKeyW = 12;
    const bKeyH = 68;
    const startX = 16;
    const startY = 24;

    let svg = `<svg viewBox="0 0 312 170" width="100%" height="100%" style="max-height:220px;" xmlns="http://www.w3.org/2000/svg">`;

    whiteKeys.forEach((wk, i) => {
      const x = startX + i * keyW;
      const isActive = activeKeys.includes(wk.id);
      const fill = isActive ? 'currentColor' : 'var(--bg2)';
      const stroke = 'var(--border)';
      svg += `<rect x="${x}" y="${startY}" width="${keyW}" height="${keyH}" rx="3" fill="${fill}" stroke="${stroke}" stroke-width="1.2"/>`;
      if (isActive) {
        svg += `<circle cx="${x + keyW/2}" cy="${startY + keyH - 16}" r="5" fill="var(--bg)"/>`;
        svg += `<text x="${x + keyW/2}" y="${startY + keyH - 13}" text-anchor="middle" font-size="8" font-weight="900" fill="currentColor">${wk.note}</text>`;
      }
      svg += `<text x="${x + keyW/2}" y="${startY + keyH + 18}" text-anchor="middle" font-size="9" font-weight="700" fill="currentColor" opacity="0.4" font-family="var(--font-m)">${wk.note}</text>`;
    });

    blackKeys.forEach(bk => {
      const x = startX + bk.wIndex * keyW + (keyW - bKeyW / 2);
      const isActive = activeKeys.includes(bk.id);
      const fill = isActive ? 'currentColor' : '#1a1a1a';
      const stroke = isActive ? 'var(--bg)' : '#000';
      svg += `<rect x="${x}" y="${startY}" width="${bKeyW}" height="${bKeyH}" rx="2" fill="${fill}" stroke="${stroke}" stroke-width="1.2"/>`;
      if (isActive) {
        svg += `<circle cx="${x + bKeyW/2}" cy="${startY + bKeyH - 12}" r="3.8" fill="var(--bg)"/>`;
      }
    });

    svg += `</svg>`;
    return svg;
  }

  function updateChordStudio() {
    const chord = CHORD_STUDIO_DB[curStudioChord] || CHORD_STUDIO_DB['C'];
    const inst = curStudioInstr;

    const chordNameEl = $('csChordName');
    if (chordNameEl) chordNameEl.textContent = chord.name;

    const instBadgeEl = $('csInstrumentBadge');
    if (instBadgeEl) {
      if (inst === 'guitar') instBadgeEl.textContent = '🎸 6-String Guitar';
      else if (inst === 'ukulele') instBadgeEl.textContent = '🪕 4-String Ukulele';
      else instBadgeEl.textContent = '🎹 Piano Keyboard';
    }

    const notesWrap = $('csNotesBadges');
    if (notesWrap) {
      notesWrap.innerHTML = chord.notes.map(n => `<span class="cs-note-pill">${n}</span>`).join('');
    }

    const guideEl = $('csGuideText');
    if (guideEl) {
      const instData = chord[inst] || chord.guitar;
      guideEl.textContent = instData.guide || '';
    }

    const exploreBtn = $('btnExploreKey');
    if (exploreBtn) {
      exploreBtn.onclick = (e) => {
        e.preventDefault();
        const rootKey = curStudioChord.replace('m', '').replace('7', '');
        const searchBox = $('searchInput');
        if (searchBox) {
          searchBox.value = rootKey;
          filterHymns();
        }
        document.getElementById('explorer')?.scrollIntoView({ behavior: 'smooth' });
      };
    }

    const diagramWrap = $('csDiagramContainer');
    if (diagramWrap) {
      if (inst === 'guitar') diagramWrap.innerHTML = renderGuitarSVG(chord.guitar);
      else if (inst === 'ukulele') diagramWrap.innerHTML = renderUkuleleSVG(chord.ukulele);
      else diagramWrap.innerHTML = renderPianoSVG(chord.piano);
    }
  }

  // Instrument switcher click handlers
  ['tabGuitar', 'tabUkulele', 'tabPiano'].forEach(tid => {
    const btn = $(tid);
    if (btn) {
      btn.addEventListener('click', () => {
        document.querySelectorAll('.cs-tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        curStudioInstr = btn.dataset.instr;
        updateChordStudio();
        playStudioChord();
      });
    }
  });

  // Instrument illustration cards click handlers
  const cardMap = [
    { cardId: 'cardGuitar', tabId: 'tabGuitar', instr: 'guitar' },
    { cardId: 'cardPiano', tabId: 'tabPiano', instr: 'piano' },
    { cardId: 'cardUkulele', tabId: 'tabUkulele', instr: 'ukulele' }
  ];
  cardMap.forEach(({ cardId, tabId, instr }) => {
    const c = $(cardId);
    if (c) {
      c.addEventListener('click', () => {
        document.querySelectorAll('.cs-tab-btn').forEach(b => b.classList.remove('active'));
        const tab = $(tabId);
        if (tab) tab.classList.add('active');
        curStudioInstr = instr;
        updateChordStudio();
        playStudioChord();
        document.getElementById('chordStudioCard')?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      });
    }
  });

  // Chord pills click handlers
  const pills = document.querySelectorAll('.cs-chord-pill');
  pills.forEach(p => {
    p.addEventListener('click', () => {
      pills.forEach(b => b.classList.remove('active'));
      p.classList.add('active');
      curStudioChord = p.dataset.chord;
      updateChordStudio();
      playStudioChord();
    });
  });

  // Play button click handler
  const playBtn = $('btnPlayChord');
  if (playBtn) {
    playBtn.addEventListener('click', () => {
      playStudioChord();
    });
  }

  // Initial render of chord studio
  updateChordStudio();

  // Register PWA Service Worker
  if ('serviceWorker' in navigator) {
    window.addEventListener('load', () => {
      navigator.serviceWorker.register('sw.js')
        .then(reg => {
          console.log('[iStrum PWA] Registered:', reg.scope);
          reg.update();
        })
        .catch(err => console.warn('[iStrum PWA] Registration failed:', err));
    });
  }
});
</script>

<!-- ══════════════════════════════════
     SITE FOOTER
     ════════════════════════════════════ -->
<footer class="site-footer">
  <div class="footer-inner">
    <!-- Brand / Ministry Col -->
    <div class="footer-col footer-brand-col">
      <div class="logo-wm" style="font-size:1.35rem; margin-bottom:4px;"><span class="i">i</span><span class="s">Strum</span></div>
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
    <div class="footer-bottom-inner" style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
      <span>© 2026 iStrum &nbsp;•&nbsp; All Glory Belongs to God</span>
      <div style="display:flex; gap:16px; align-items:center;">
        <button type="button" id="footerReportIssueBtn" class="btn btn-ghost" style="padding:4px 10px; font-size:0.75rem; color:var(--txt-m);" title="Report a chord/lyric error or send feedback">⚠️ Report Issue / Feedback</button>
        <span class="footer-dev-lowkey">Built with ❤️ by John Mark Romias</span>
      </div>
    </div>
  </div>
</footer>

</body>
</html>