<?php
require_once 'inc/notes.inc.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($currentNote['title']) ?> — Digital Garden</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,400;0,600;1,400&family=JetBrains+Mono:wght@400;500&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="script.js">
    <link rel="stylesheet" href="css/style.css">
</head>

<body>

    <!-- SIDEBAR -->
    <aside class="sidebar">
        <div class="sidebar-header">
            <div class="site-name">🏛️ Pillars of Encapsulation</div>
            <div class="site-tagline">A digital commonplace book</div>
        </div>

        <div class="search-box">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="11" cy="11" r="8" />
                <path d="m21 21-4.35-4.35" />
            </svg>
            Search notes...
        </div>

        <nav class="nav-section">
            <div class="nav-label">Notes</div>
            <?php foreach ($notes as $key => $note): ?>
                <a href="?note=<?= $key ?>" class="nav-item <?= $key === $currentKey ? 'active' : '' ?>">
                    <span class="item-icon">📄</span><?= htmlspecialchars($note['title']) ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <nav class="nav-section" style="margin-top: auto; border-top: 1px solid var(--border);">
            <div class="nav-label">Tags</div>
            <?php
            $allTags = [];
            foreach ($notes as $n) $allTags = array_merge($allTags, $n['tags']);
            $allTags = array_unique($allTags);
            foreach ($allTags as $tag):
            ?>
                <a href="#" class="nav-item"><span class="item-icon">#</span><?= htmlspecialchars($tag) ?></a>
            <?php endforeach; ?>
        </nav>
    </aside>

    <!-- MAIN -->
    <div class="content-area">
        <main class="note-pane">
            <div class="note-header">
                <div class="note-tags">
                    <?php foreach ($currentNote['tags'] as $tag): ?>
                        <span class="tag">#<?= htmlspecialchars($tag) ?></span>
                    <?php endforeach; ?>
                </div>
                <h1 class="note-title"><?= htmlspecialchars($currentNote['title']) ?></h1>
                <div class="note-meta">Last modified: <?= date('Y-m-d') ?> · <?= count($currentNote['links']) ?> outgoing · <?= count($currentNote['backlinks']) ?> incoming</div>
            </div>

            <hr class="divider">

            <div class="note-body">
                <?= $currentNote['content'] ?>
            </div>

            <?php if (!empty($currentNote['backlinks'])): ?>
                <div class="backlinks-section">
                    <div class="backlinks-title">Linked references (<?= count($currentNote['backlinks']) ?>)</div>
                    <?php foreach ($currentNote['backlinks'] as $blKey):
                        $bl = $notes[$blKey];
                    ?>
                        <a href="?note=<?= $blKey ?>" class="backlink-item">
                            <span class="bl-title"><?= htmlspecialchars($bl['title']) ?></span>
                            <span class="bl-excerpt"><?= implode(', ', array_map(fn($t) => '#' . $t, $bl['tags'])) ?></span>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </main>

        <!-- RIGHT PANEL -->
        <aside class="right-panel">
            <div class="panel-section">
                <div class="panel-label">Local Graph</div>
                <canvas id="graph-canvas"></canvas>
            </div>
            <div class="panel-section">
                <div class="panel-label">On this page</div>
                <?php
                preg_match_all('/<h([23])[^>]*>(.*?)<\/h\1>/i', $currentNote['content'], $headings, PREG_SET_ORDER);
                foreach ($headings as $h):
                    $level = $h[1];
                    $text = strip_tags($h[2]);
                ?>
                    <a href="#" class="outline-item <?= $level == 3 ? 'h3' : '' ?>"><?= htmlspecialchars($text) ?></a>
                <?php endforeach; ?>
            </div>
            <div class="panel-section">
                <div class="panel-label">Linked Notes</div>
                <?php foreach ($currentNote['links'] as $lk): if (isset($notes[$lk])): ?>
                        <a href="?note=<?= $lk ?>" class="backlink-item" style="margin-bottom:6px">
                            <span class="bl-title" style="font-size:12px"><?= htmlspecialchars($notes[$lk]['title']) ?></span>
                        </a>
                <?php endif;
                endforeach; ?>
            </div>
        </aside>
    </div>

    <script>
        const NOTES_DATA = <?= json_encode(array_map(
                                fn($k, $n) => ['id' => $k, 'title' => $n['title'], 'links' => $n['links']],
                                array_keys($notes),
                                array_values($notes)
                            ), JSON_UNESCAPED_UNICODE) ?>;
        const CURRENT_NOTE = '<?= $currentKey ?>';
    </script>
    <script src="script.js"></script>
</body>

</html>