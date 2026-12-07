<?php
/*
Plugin Name: Rheinblick Services IT-Portal
Description: Klassisches IT-Portal im Olivgruen-Gold-Design mit Logo, IT-Grafiken, Einzelansichten und Tickets
*/

add_action("template_redirect", function () {
    if (is_admin() || wp_doing_ajax() || (defined("REST_REQUEST") && REST_REQUEST)) {
        return;
    }
    $uri = $_SERVER["REQUEST_URI"] ?? "/";
    if (strpos($uri, "/wp-login") === 0 || strpos($uri, "/wp-admin") === 0) {
        return;
    }

    // Logo direkt aus mu-plugins ausliefern, damit kein Rewrite- oder Upload-Pfad blockiert
    if (isset($_GET["rb_asset"]) && $_GET["rb_asset"] === "logo") {
        $logo_file = __DIR__ . "/rheinblick-logo.jpg";
        if (is_readable($logo_file)) {
            header("Content-Type: image/jpeg");
            header("Cache-Control: public, max-age=3600");
            while (ob_get_level()) { ob_end_clean(); } readfile($logo_file);
            exit;
        }
    }

    $page = isset($_GET["bereich"]) ? sanitize_key($_GET["bereich"]) : "home";

    $pages = [
        "home" => [
            "tag" => "Rheinblick Services GmbH · IT-Infrastruktur & Betrieb",
            "title" => "Willkommen im Rheinblick IT-Portal",
            "summary" => "Hier meldest du IT-Probleme, beantragst Zugänge und findest Anleitungen.",
            "bullets" => [
                "3-Tier-Container-Architektur: Reverse Proxy (Nginx), Portal (WordPress) und Datenbank (MariaDB).",
                "Netzwerkisolation (frontend_net und backend_net), Docker Secrets und interne Rheinblick Test-CA mit SAN.",
                "Automatisierte Betriebsskripte für Start/Stop, Health-Report, Backup/Restore sowie kontrolliertes Update/Rollback."
            ],
            "cat" => "Servicebetrieb",
            "diagram" => "stack"
        ],
        "anleitungen" => [
            "tag" => "Sicherheit & Richtlinien",
            "title" => "IT-Anleitungen & Sicherheit",
            "summary" => "Verbindliche Vorgaben für Passwortrichtlinien, Compose Secrets, SAN-TLS-Zertifikate und sichere Arbeitsplätze.",
            "bullets" => [
                "TLS-Terminierung am Reverse Proxy mit eigener Test-CA und SAN für portal.rheinblick.test.",
                "Passwörter über Docker Secrets unter /run/secrets/ statt Klartext in Konfigurationsdateien.",
                "Kein direkter Host-Port für MariaDB und strikte Trennung zwischen Frontend- und Backend-Netz."
            ],
            "cat" => "Sicherheit & TLS",
            "diagram" => "security"
        ],
        "formulare" => [
            "tag" => "Standardisierte Anträge",
            "title" => "Formulare & Anträge",
            "summary" => "Einheitliche Antrags- und Freigabeprozesse für Zugänge, Arbeitsplätze und Betriebsänderungen.",
            "bullets" => [
                "Strukturierte Bearbeitung von Zugangs- und Freigabeanfragen für alle 116 Mitarbeitenden.",
                "Nachvollziehbare Change- und Freigabedokumentation vor Eingriffen in den laufenden Stack.",
                "Wiederholbare Bereitstellung auf Basis geprüfter Compose-Dateien und Betriebsskripte."
            ],
            "cat" => "Anträge & Freigaben",
            "diagram" => "forms"
        ],
        "betrieb" => [
            "tag" => "Systemzustand & Betrieb",
            "title" => "IT-Servicebetrieb & Status",
            "summary" => "Laufender Betrieb von Reverse Proxy, Portal und Datenbank mit Healthchecks, Limits, Logs und Rollback.",
            "bullets" => [
                "Healthchecks, Neustartverhalten (unless-stopped) und Ressourcenlimits für alle drei Container.",
                "Kontrolliertes Update und Rollback über feste Image-Tags (1.0 / 1.1) mit 06_update_rollback.sh.",
                "Zustands- und Log-Auswertung über 05_health_report.sh und 07_log_report.py."
            ],
            "cat" => "Servicebetrieb",
            "diagram" => "stack"
        ],
        "tickets" => [
            "tag" => "Störung, Tickets & Datensicherung",
            "title" => "Tickets, Support (-400) & Backup",
            "summary" => "Ticket-Auswahl, Statuspflege und Neuerfassung sowie konsistente Backups mit SHA256-Prüfsummen und Restore.",
            "bullets" => [
                "Datenbank-Dump (--single-transaction), Volume-Archiv und Konfigurationssicherung mit SHA256SUMS.txt.",
                "Wiederherstellungstest über 04_restore.sh zur Einhaltung der Wiederanlaufziele.",
                "Störungsannahme unter Durchwahl -400 sowie direkt im Ticket-Bereich."
            ],
            "cat" => "Backup & Support",
            "diagram" => "backup"
        ]
    ];

    if (!isset($pages[$page])) {
        $page = "home";
    }
    $cur = $pages[$page];
    header("Content-Type: text/html; charset=utf-8");
    ?>
<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Rheinblick Services GmbH – <?php echo htmlspecialchars($cur["title"]); ?></title>
  <style>
    :root {
      --bg: #f6f2e9;
      --surface: #fffdf8;
      --olive-dark: #2c361d;
      --olive: #3a4526;
      --olive-mid: #4d5a34;
      --gold: #c7a24f;
      --gold-bright: #e5c67b;
      --text: #1f2614;
      --muted: #4b543c;
      --border: #d7ccb3;
    }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      background: var(--bg);
      color: var(--text);
      font-family: "Segoe UI", system-ui, -apple-system, sans-serif;
      font-size: 18px;
      line-height: 1.5;
    }

    /* Klassische IT-Kopfzeile */
    .topbar {
      background: linear-gradient(90deg, var(--olive-dark) 0%, var(--olive) 100%);
      border-bottom: 4px solid var(--gold);
      padding: 12px 28px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 18px;
      flex-wrap: wrap;
      position: sticky;
      top: 0;
      z-index: 60;
      box-shadow: 0 4px 14px rgba(44,54,29,0.14);
    }
    .brand {
      display: flex;
      align-items: center;
      gap: 14px;
      text-decoration: none;
    }
    .brand img {
      height: 62px;
      width: auto;
      background: var(--bg);
      border: 2px solid var(--gold);
      border-radius: 8px;
      padding: 3px 8px;
      display: block;
    }
    .brand-name { color: #fffdf8; font-size: 21px; font-weight: 800; line-height: 1.15; }
    .brand-sub { color: var(--gold-bright); font-size: 14px; font-weight: 600; }

    .nav { display: flex; gap: 8px; flex-wrap: wrap; }
    .nav a {
      text-decoration: none;
      color: #fffdf8;
      background: rgba(255,253,248,0.08);
      border: 1.5px solid rgba(229,198,123,0.65);
      border-radius: 8px;
      padding: 9px 15px;
      font-size: 16px;
      font-weight: 700;
    }
    .nav a:hover, .nav a.active {
      background: var(--gold);
      color: var(--olive-dark);
      border-color: var(--gold);
    }

    .wrap {
      max-width: 1260px;
      margin: 0 auto;
      padding: 26px 22px 52px 22px;
    }

    /* Klassischer IT-Kopfbereich mit Logo & Systemgrafik */
    .hero {
      background: linear-gradient(135deg, var(--olive-dark) 0%, var(--olive) 60%, var(--olive-mid) 100%);
      border: 2.5px solid var(--gold);
      border-radius: 16px;
      padding: 28px 32px;
      display: grid;
      grid-template-columns: 1.35fr 0.95fr;
      gap: 26px;
      align-items: center;
      margin-bottom: 24px;
      box-shadow: 0 10px 24px rgba(44,54,29,0.14);
    }
    .badge {
      display: inline-block;
      background: rgba(199,162,79,0.22);
      color: var(--gold-bright);
      border: 1.5px solid var(--gold);
      border-radius: 999px;
      padding: 5px 14px;
      font-size: 14px;
      font-weight: 700;
      margin-bottom: 10px;
    }
    .hero h1 { margin: 0 0 10px 0; color: #fffdf8; font-size: 32px; line-height: 1.2; }
    .hero p { margin: 0 0 18px 0; color: #f6f2e9; font-size: 17.5px; }

    .logo-frame {
      background: var(--bg);
      border: 3px solid var(--gold);
      border-radius: 16px;
      padding: 8px;
      text-align: center;
      box-shadow: 0 10px 22px rgba(0,0,0,0.22);
    }
    .logo-frame img {
      width: 100%;
      height: 260px;
      object-fit: cover;
      border-radius: 10px;
      display: block;
    }

    .btn-gold {
      display: inline-block;
      text-decoration: none;
      background: var(--gold);
      color: var(--olive-dark);
      border: none;
      border-radius: 9px;
      padding: 11px 18px;
      font-size: 16.5px;
      font-weight: 800;
      cursor: pointer;
    }
    .btn-gold:hover { background: var(--gold-bright); }
    .btn-cream {
      display: inline-block;
      text-decoration: none;
      background: var(--bg);
      color: var(--olive-dark);
      border: 2px solid var(--gold);
      border-radius: 9px;
      padding: 9px 17px;
      font-size: 16.5px;
      font-weight: 700;
      cursor: pointer;
    }

    /* Kennzahlenleiste */
    .kpis {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 16px;
      margin-bottom: 26px;
    }
    .kpi {
      background: var(--surface);
      border: 1.5px solid var(--border);
      border-left: 5px solid var(--gold);
      border-radius: 12px;
      padding: 15px 18px;
    }
    .kpi-v { font-size: 24px; font-weight: 800; color: var(--olive); }
    .kpi-l { font-size: 15.5px; color: var(--muted); font-weight: 600; }

    /* Klassische IT-Bereichskarten mit Bildern */
    .sec-title {
      font-size: 24px;
      font-weight: 800;
      color: var(--olive-dark);
      margin: 0 0 14px 0;
    }
    .grid-2 {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 20px;
      margin-bottom: 26px;
    }
    .card-link {
      text-decoration: none;
      color: inherit;
      background: var(--surface);
      border: 1.5px solid var(--border);
      border-top: 5px solid var(--olive);
      border-radius: 14px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      box-shadow: 0 6px 16px rgba(44,54,29,0.07);
      transition: transform 0.16s ease, border-color 0.16s ease;
    }
    .card-link:hover {
      transform: translateY(-2px);
      border-color: var(--gold);
      border-top-color: var(--gold);
    }
    .card-visual {
      background: #efe8d8;
      border-bottom: 1.5px solid var(--border);
      padding: 12px 16px;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .card-body { padding: 18px 22px 20px 22px; }
    .tag {
      display: inline-block;
      background: #efe6d0;
      color: var(--olive-dark);
      border: 1.5px solid var(--gold);
      border-radius: 999px;
      padding: 3px 12px;
      font-size: 13.5px;
      font-weight: 700;
      margin-bottom: 8px;
    }
    .card-body h3 { margin: 0 0 8px 0; font-size: 21px; color: var(--olive-dark); }
    .card-body p { margin: 0 0 12px 0; font-size: 16.5px; color: var(--muted); }
    .card-cta { font-size: 16px; font-weight: 800; color: var(--olive); }

    /* Detail- & Ticket-Bereich */
    .panel {
      background: var(--surface);
      border: 1.5px solid var(--border);
      border-top: 5px solid var(--gold);
      border-radius: 14px;
      padding: 22px 26px;
      margin-bottom: 24px;
      box-shadow: 0 6px 18px rgba(44,54,29,0.07);
    }
    .panel h2 { margin: 0 0 12px 0; font-size: 23px; color: var(--olive-dark); }
    .panel ul { margin: 8px 0 0 0; padding-left: 22px; }
    .panel li { margin-bottom: 8px; font-size: 17.5px; }

    .filters { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 14px; }
    .fbtn {
      background: var(--bg);
      color: var(--olive-dark);
      border: 1.5px solid var(--border);
      border-radius: 8px;
      padding: 7px 14px;
      font-size: 15.5px;
      font-weight: 700;
      cursor: pointer;
    }
    .fbtn.active { background: var(--olive); color: #fffdf8; border-color: var(--olive); }

    .ticket {
      background: var(--bg);
      border: 1.5px solid var(--border);
      border-left: 5px solid var(--olive);
      border-radius: 10px;
      padding: 14px 18px;
      margin-bottom: 10px;
      cursor: pointer;
    }
    .ticket.active, .ticket:hover { border-left-color: var(--gold); background: #fdfaf2; }
    .t-top { display: flex; justify-content: space-between; gap: 10px; flex-wrap: wrap; font-size: 15px; font-weight: 800; color: var(--olive); }
    .t-title { font-size: 18.5px; font-weight: 800; color: var(--olive-dark); margin: 4px 0; }
    .t-meta { font-size: 15.5px; color: var(--muted); }

    .form-grid {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 12px;
      margin-top: 16px;
      padding-top: 16px;
      border-top: 1.5px solid var(--border);
    }
    .form-grid input, .form-grid select {
      width: 100%;
      padding: 11px 14px;
      border-radius: 9px;
      border: 1.5px solid #c3b494;
      background: #fffdf8;
      font-size: 16.5px;
      color: var(--text);
    }
    .full { grid-column: 1 / -1; }

    .footer {
      background: var(--olive-dark);
      color: #f3eee2;
      border-top: 4px solid var(--gold);
      padding: 16px 28px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 14px;
      font-size: 15.5px;
    }
    .footer img {
      height: 44px;
      width: auto;
      background: var(--bg);
      border-radius: 6px;
      padding: 2px 6px;
      vertical-align: middle;
      margin-right: 10px;
    }

    @media (max-width: 960px) {
      .hero, .grid-2, .kpis, .form-grid { grid-template-columns: 1fr; }
    }
  </style>
</head>
<body>
  <header class="topbar">
    <a class="brand" href="?bereich=home">
      <svg data-rb-logo="symbol" aria-hidden="true" focusable="false" width="50" height="38" viewBox="318 54 364 275" style="display:block;flex-shrink:0;max-width:100%;margin-inline:auto;overflow:hidden"><image href="/wp-content/uploads/rheinblick-logo-transparent.png" width="1000" height="500" preserveAspectRatio="none"/></svg>
      <div>
        <div class="brand-name">Rheinblick Services GmbH</div>
        <div class="brand-sub">Docker Servicebetrieb · IT-Portal</div>
      </div>
    </a>
    <nav class="nav">
      <a class="<?php echo $page==="home"?"active":""; ?>" href="?bereich=home">Startseite</a>
      <a class="<?php echo $page==="anleitungen"?"active":""; ?>" href="?bereich=anleitungen">IT-Anleitungen</a>
      <a class="<?php echo $page==="formulare"?"active":""; ?>" href="?bereich=formulare">Formulare & Anträge</a>
      <a class="<?php echo $page==="betrieb"?"active":""; ?>" href="?bereich=betrieb">Servicebetrieb</a>
      <a class="<?php echo $page==="tickets"?"active":""; ?>" href="?bereich=tickets">Tickets & Backup</a>
    </nav>
  </header>

  <main class="wrap">
    <?php if ($page !== "home"): ?>
      <div style="margin-bottom:16px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
        <a class="btn-cream" href="?bereich=home">← Zurück zur Startseite</a>
        <span class="tag" style="margin:0;">Aktiver Bereich: <?php echo htmlspecialchars($cur["title"]); ?></span>
      </div>
    <?php endif; ?>

    <?php if ($page === "home"): ?>
<style id="rb-demo-startseite">
  section.hero.rb-demo-hero {
    display:grid; grid-template-columns:minmax(0,1.65fr) minmax(0,1fr);
    gap:clamp(20px,4vw,48px); align-items:center;
    padding:clamp(24px,5vw,56px); border:0; border-radius:20px;
    background:linear-gradient(115deg,#27321f,#405332);
    box-shadow:0 12px 30px rgba(39,50,31,.14); margin-bottom:30px;
  }
  .rb-demo-hero h1 {
    font-size:clamp(1.9rem,4vw,3rem); line-height:1.08; letter-spacing:-.025em;
    margin:.55em 0 .4em; color:#fff9e9;
  }
  .rb-demo-hero p {color:#f3efdf;font-size:1.03rem;line-height:1.55;max-width:43ch;margin-bottom:20px}
  .rb-demo-hero .badge {color:#f2dda3;background:#ffffff12;border:1px solid #ffffff27}
  .rb-demo-hero a:focus-visible, .grid-2 .card-link:focus-visible {
    outline:3px solid #b87e10; outline-offset:4px;
  }
  section.kpis {display:none!important}
  section.grid-2 {gap:18px}
  .grid-2 .card-link {border-radius:14px}
  @media(max-width:720px) {
    section.hero.rb-demo-hero {grid-template-columns:1fr}
    section.grid-2 {grid-template-columns:1fr}
  }
</style>
<?php endif; ?>
<section class="hero<?php if ($page === "home") { echo ' rb-demo-hero'; } ?>">
      <div>
        <span class="badge"><?php echo htmlspecialchars($cur["tag"]); ?></span>
        <h1><?php echo htmlspecialchars($cur["title"]); ?></h1>
        <p><?php echo htmlspecialchars($cur["summary"]); ?></p>
        <div style="display:flex;gap:12px;flex-wrap:wrap;">
          <a class="btn-gold" href="?bereich=tickets"><?php echo $page === "betrieb" ? "Zum Ticketbereich" : "IT-Ticket erstellen"; ?></a>
          <a class="btn-cream" href="?bereich=betrieb">Systemstatus ansehen</a>
        </div>
      </div>
      <div class="logo-frame" style="background:none;border:0;box-shadow:none;padding:0;text-align:center"><svg data-rb-logo="symbol" aria-hidden="true" focusable="false" width="164" height="124" viewBox="318 54 364 275" style="display:block;flex-shrink:0;max-width:100%;margin-inline:auto;overflow:hidden"><image href="/wp-content/uploads/rheinblick-logo-transparent.png" width="1000" height="500" preserveAspectRatio="none"/></svg><div data-rb-wortmarke style="margin-top:8px;color:#fff4d8;font-size:clamp(1rem,2vw,1.35rem);font-weight:750">Rheinblick Services GmbH</div><div style="margin-top:4px;color:#f5dc9a;font-size:.81rem">Consulting · Infrastruktur · Lösungen</div></div>
    </section>

    <?php if ($page === "home"): ?>
      <section class="kpis">
        <div class="kpi"><div class="kpi-v">116</div><div class="kpi-l">Mitarbeitende</div></div>
        <div class="kpi"><div class="kpi-v">3 / 3 Healthy</div><div class="kpi-l">Proxy, Portal & MariaDB</div></div>
        <div class="kpi"><div class="kpi-v">HTTPS / SAN</div><div class="kpi-l">portal.rheinblick.test</div></div>
        <div class="kpi"><div class="kpi-v">SHA256</div><div class="kpi-l">Backup & Restore</div></div>
      </section>

      <h2 class="sec-title">Was möchtest du erledigen?</h2>
      <section class="grid-2">
        <a class="card-link" href="?bereich=anleitungen">
          <div class="card-visual">
            <svg width="340" height="96" viewBox="0 0 260 72" aria-label="Sicherheit und TLS">
              <rect x="8" y="10" width="244" height="52" rx="10" fill="#fffdf8" stroke="#c7a24f" stroke-width="2"/>
              <circle cx="42" cy="36" r="16" fill="#3a4526"/>
              <path d="M36 36v-4a6 6 0 0 1 12 0v4M34 36h16v11H34z" fill="none" stroke="#e5c67b" stroke-width="2.2"/>
              <text x="72" y="33" font-family="Segoe UI, sans-serif" font-size="14" font-weight="700" fill="#2c361d">TLS 1.3 · SAN · Secrets</text>
              <text x="72" y="50" font-family="Segoe UI, sans-serif" font-size="12" fill="#4b543c">Rheinblick Test-CA & Netzschutz</text>
            </svg>
          </div>
          <div class="card-body">
            <span class="tag">Sicherheit & Richtlinien</span>
            <h3>IT-Anleitungen & Sicherheit</h3>
            <p>Passwortregeln, Compose Secrets, SAN-Zertifikate und Richtlinien für sichere Arbeitsplätze.</p>
            <div class="card-cta">Bereich öffnen →</div>
          </div>
        </a>

        <a class="card-link" href="?bereich=formulare">
          <div class="card-visual">
            <svg width="340" height="96" viewBox="0 0 260 72" aria-label="Formulare und Anträge">
              <rect x="8" y="10" width="244" height="52" rx="10" fill="#fffdf8" stroke="#c7a24f" stroke-width="2"/>
              <rect x="28" y="20" width="28" height="32" rx="4" fill="#3a4526"/>
              <line x1="34" y1="29" x2="50" y2="29" stroke="#e5c67b" stroke-width="2.2"/>
              <line x1="34" y1="36" x2="50" y2="36" stroke="#f6f2e9" stroke-width="2.2"/>
              <line x1="34" y1="43" x2="45" y2="43" stroke="#e5c67b" stroke-width="2.2"/>
              <text x="72" y="33" font-family="Segoe UI, sans-serif" font-size="14" font-weight="700" fill="#2c361d">Anträge & Freigaben</text>
              <text x="72" y="50" font-family="Segoe UI, sans-serif" font-size="12" fill="#4b543c">Zugang, Hardware & Change</text>
            </svg>
          </div>
          <div class="card-body">
            <span class="tag">Digitale Verwaltung</span>
            <h3>Formulare & Anträge</h3>
            <p>Standardisierte Anträge für Zugänge, Freigaben und Änderungen im laufenden Betrieb.</p>
            <div class="card-cta">Bereich öffnen →</div>
          </div>
        </a>

        <a class="card-link" href="?bereich=betrieb">
          <div class="card-visual">
            <svg width="340" height="96" viewBox="0 0 260 72" aria-label="3-Tier Docker Stack">
              <rect x="8" y="10" width="244" height="52" rx="10" fill="#fffdf8" stroke="#c7a24f" stroke-width="2"/>
              <rect x="22" y="22" width="54" height="28" rx="5" fill="#3a4526"/>
              <rect x="84" y="22" width="54" height="28" rx="5" fill="#4d5a34"/>
              <rect x="146" y="22" width="54" height="28" rx="5" fill="#2c361d"/>
              <text x="49" y="40" text-anchor="middle" font-family="Segoe UI, sans-serif" font-size="11" font-weight="700" fill="#fffdf8">Proxy</text>
              <text x="111" y="40" text-anchor="middle" font-family="Segoe UI, sans-serif" font-size="11" font-weight="700" fill="#fffdf8">Portal</text>
              <text x="173" y="40" text-anchor="middle" font-family="Segoe UI, sans-serif" font-size="11" font-weight="700" fill="#e5c67b">MariaDB</text>
              <text x="224" y="40" text-anchor="middle" font-family="Segoe UI, sans-serif" font-size="11" font-weight="800" fill="#3a4526">3/3 OK</text>
            </svg>
          </div>
          <div class="card-body">
            <span class="tag">Live-Betrieb</span>
            <h3>IT-Servicebetrieb & Status</h3>
            <p>3-Tier-Stack mit Healthchecks, Ressourcenlimits, Log-Auswertung und Rollback-Skript.</p>
            <div class="card-cta">Bereich öffnen →</div>
          </div>
        </a>

        <a class="card-link" href="?bereich=tickets">
          <div class="card-visual">
            <svg width="340" height="96" viewBox="0 0 260 72" aria-label="Tickets und SHA256 Backup">
              <rect x="8" y="10" width="244" height="52" rx="10" fill="#fffdf8" stroke="#c7a24f" stroke-width="2"/>
              <circle cx="42" cy="36" r="16" fill="#2c361d"/>
              <text x="42" y="41" text-anchor="middle" font-family="Segoe UI, sans-serif" font-size="12" font-weight="800" fill="#e5c67b">-400</text>
              <text x="72" y="33" font-family="Segoe UI, sans-serif" font-size="14" font-weight="700" fill="#2c361d">Tickets & SHA256-Backup</text>
              <text x="72" y="50" font-family="Segoe UI, sans-serif" font-size="12" fill="#4b543c">Support, Störung & Restore</text>
            </svg>
          </div>
          <div class="card-body">
            <span class="tag">Tickets, Hilfe & Backup</span>
            <h3>Tickets, IT-Support (-400) & Backup</h3>
            <p>Tickets auswählen, Status wechseln, neu erfassen sowie SHA256-gesicherte Backups.</p>
            <div class="card-cta">Bereich öffnen →</div>
          </div>
        </a>
      </section>
    <?php else: ?>
      <section class="panel">
        <h2>Fachliche Eckpunkte & Umsetzung</h2>
        <ul>
          <?php foreach ($cur["bullets"] as $b): ?>
            <li><?php echo htmlspecialchars($b); ?></li>
          <?php endforeach; ?>
        </ul>
      </section>
    <?php endif; ?>

    <section class="panel"<?php if ($page !== "tickets") { echo ' hidden style="display:none"'; } ?>>
      <h2>Service- & Betriebstickets (anklicken zum Auswählen)</h2>
      <div class="filters" id="rb-filters">
        <button type="button" class="fbtn active" data-st="Alle">Alle</button>
        <button type="button" class="fbtn" data-st="Offen">Offen</button>
        <button type="button" class="fbtn" data-st="In Bearbeitung">In Bearbeitung</button>
        <button type="button" class="fbtn" data-st="Erledigt">Erledigt</button>
      </div>
      <div id="rb-ticket-list"></div>
      <div id="rb-ticket-detail"></div>
      <form class="form-grid" id="rb-ticket-form">
        <input class="full" type="text" id="rb-t-title" placeholder="Neues Ticket eingeben (z. B. Backup prüfen oder Zugang beantragen)" required>
        <select id="rb-t-cat">
          <option value="Sicherheit & TLS" <?php echo $cur["cat"]==="Sicherheit & TLS"?"selected":""; ?>>Sicherheit & TLS</option>
          <option value="Anträge & Freigaben" <?php echo $cur["cat"]==="Anträge & Freigaben"?"selected":""; ?>>Anträge & Freigaben</option>
          <option value="Servicebetrieb" <?php echo $cur["cat"]==="Servicebetrieb"?"selected":""; ?>>Servicebetrieb</option>
          <option value="Backup & Support" <?php echo $cur["cat"]==="Backup & Support"?"selected":""; ?>>Backup & Support</option>
        </select>
        <select id="rb-t-prio">
          <option value="Niedrig">Priorität: Niedrig</option>
          <option value="Mittel" selected>Priorität: Mittel</option>
          <option value="Hoch">Priorität: Hoch</option>
        </select>
        <button type="submit" class="btn-gold full">Neues Ticket anlegen</button>
      </form>
    </section>
  </main>

  <footer class="footer">
    <div>
      <svg data-rb-logo="symbol" aria-hidden="true" focusable="false" width="42" height="32" viewBox="318 54 364 275" style="display:block;flex-shrink:0;max-width:100%;margin-inline:auto;overflow:hidden"><image href="/wp-content/uploads/rheinblick-logo-transparent.png" width="1000" height="500" preserveAspectRatio="none"/></svg>
      <strong>Rheinblick Services GmbH</strong> · Docker Servicebetrieb
    </div>
    <div>Support-Durchwahl: -400 · https://portal.rheinblick.test</div>
  </footer>

  <script>
    var tickets = [
      { id: "TCK-1042", title: "SAN-Zertifikat für portal.rheinblick.test prüfen", cat: "Sicherheit & TLS", prio: "Mittel", status: "Offen", who: "IT-Betrieb (-400)", note: "Browser-Vertrauensstellung der Test-CA und Weiterleitung HTTP -> HTTPS kontrollieren." },
      { id: "TCK-1045", title: "SHA256-Prüfsumme nach Backup-Lauf verifizieren", cat: "Backup & Support", prio: "Hoch", status: "In Bearbeitung", who: "Backup-Dienst", note: "Datenbank-Dump, Portal-Volume und Konfigurationsarchiv auf Vollständigkeit prüfen." },
      { id: "TCK-1048", title: "Rollback-Test mit Image-Tag 1.0 / 1.1 dokumentieren", cat: "Servicebetrieb", prio: "Niedrig", status: "Erledigt", who: "Release-Management", note: "Fehlgeschlagenes Update simulieren und sauberen Rücksprung auf stabile Version nachweisen." },
      { id: "TCK-1051", title: "Zugangsantrag neues Teammitglied (116 MA)", cat: "Anträge & Freigaben", prio: "Mittel", status: "Offen", who: "Fachabteilung", note: "Portal-Zugang und Basis-Leitfäden für neuen Arbeitsplatz freigeben." }
    ];
    var filter = "Alle";
    var selectedId = "TCK-1042";

    function ticketTitleText(value) {
      var element = document.createElement("span");
      element.textContent = value;
      return element.innerHTML;
    }

    function drawTickets() {
      var listEl = document.getElementById("rb-ticket-list");
      var detEl = document.getElementById("rb-ticket-detail");
      var shown = filter === "Alle" ? tickets : tickets.filter(function(t){ return t.status === filter; });
      var sel = tickets.find(function(t){ return t.id === selectedId; }) || shown[0] || tickets[0];

      listEl.innerHTML = shown.map(function(t) {
        var cls = (sel && t.id === sel.id) ? "ticket active" : "ticket";
        return "<div class=\"" + cls + "\" onclick=\"selectTicket(\x27" + t.id + "\x27)\">" +
          "<div class=\"t-top\"><span>" + t.id + " · " + t.cat + "</span><span>" + t.status + " · Prio: " + t.prio + "</span></div>" +
          "<div class=\"t-title\">" + ticketTitleText(t.title) + "</div>" +
          "<div class=\"t-meta\">Gemeldet von: " + t.who + "</div>" +
        "</div>";
      }).join("");

      if (sel) {
        detEl.innerHTML = "<div style=\"background:#f6f2e9;border:1.5px solid #c7a24f;border-radius:12px;padding:16px 18px;margin-top:14px;\">" +
          "<div style=\"font-size:15px;font-weight:800;color:#3a4526;\">Ausgewähltes Ticket: " + sel.id + " (" + sel.status + ")</div>" +
          "<div style=\"font-size:20px;font-weight:800;margin:6px 0;color:#2c361d;\">" + ticketTitleText(sel.title) + "</div>" +
          "<div style=\"font-size:17px;color:#4b543c;\">" + sel.note + "</div>" +
          "<div style=\"margin-top:12px;\"><button type=\"button\" class=\"btn-gold\" onclick=\"cycleStatus()\">Ticket-Status wechseln</button></div>" +
        "</div>";
      }
    }

    function selectTicket(id) { selectedId = id; drawTickets(); }
    function cycleStatus() {
      var sel = tickets.find(function(t){ return t.id === selectedId; });
      if (!sel) return;
      var order = ["Offen", "In Bearbeitung", "Erledigt"];
      sel.status = order[(order.indexOf(sel.status) + 1) % order.length];
      drawTickets();
    }

    document.querySelectorAll("#rb-filters .fbtn").forEach(function(b) {
      b.addEventListener("click", function() {
        document.querySelectorAll("#rb-filters .fbtn").forEach(function(x){ x.classList.remove("active"); });
        b.classList.add("active");
        filter = b.getAttribute("data-st");
        drawTickets();
      });
    });

    document.getElementById("rb-ticket-form").addEventListener("submit", function(e) {
      e.preventDefault();
      var title = document.getElementById("rb-t-title").value.trim();
      if (!title) return;
      var cat = document.getElementById("rb-t-cat").value;
      var prio = document.getElementById("rb-t-prio").value;
      var nid = "TCK-" + (1052 + tickets.length);
      tickets.unshift({ id: nid, title: title, cat: cat, prio: prio, status: "Offen", who: "Portal-Nutzer", note: "Neu angelegtes Ticket für " + cat + "." });
      selectedId = nid;
      filter = "Alle";
      document.getElementById("rb-t-title").value = "";
      drawTickets();
    });

    drawTickets();
  </script>
</body>
</html>
    <?php
    exit;
});
