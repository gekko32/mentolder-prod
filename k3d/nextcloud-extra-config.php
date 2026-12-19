<?php
$CONFIG = [
    // Reverse proxy — trust in-cluster pod/service CIDRs (RFC1918)
    'trusted_proxies' => [
        '10.0.0.0/8',
        '172.16.0.0/12',
        '192.168.0.0/16',
        '127.0.0.1/32',
        // 15.11.2026: notify-push ruft Nextcloud über http://localhost auf, das als ::1 ankommt.
        '::1/128',
    ],
    'forwarded_for_headers' => ['HTTP_X_FORWARDED_FOR'],

    // Pretty URLs — route bare app paths (e.g. /apps/spreed/ for Talk) through
    // index.php so they don't 403 against the physical app directory. The image
    // entrypoint regenerates .htaccess via `occ maintenance:update:htaccess` on
    // init, picking up this value, so the rewrite survives a pod rebuild.
    'htaccess.RewriteBase' => '/',

    // Memcache
    'memcache.local'       => '\\OC\\Memcache\\APCu',
    'memcache.distributed' => '\\OC\\Memcache\\Redis',
    'memcache.locking'     => '\\OC\\Memcache\\Redis',
    'redis' => [
        'host'    => 'nextcloud-redis',
        'port'    => 6379,
        'timeout' => 1.5,
        'dbindex' => 0,
    ],

    // 14.12.2026 (F89, A83): Abmeldung nach 60 Min. ohne Aktivität, für alle Konten.
    // auto_logout meldet auch ab, wenn ein offener Tab die Sitzung per Keepalive verlängern würde.
    'session_lifetime' => 3600,
    'auto_logout'      => true,

    // 14.12.2026 (A83, K9): neue Konten ohne Nextcloud-Beispieldateien und -Vorlagen.
    'skeletondirectory' => '',
    'templatedirectory' => '',

    // 14.12.2026 (A83, Handtest B8): nach der Anmeldung direkt in die Dateiliste statt ins Dashboard,
    // ohne Handbuch-Links und ohne öffentliche Profilseite. Gilt für alle Konten.
    'defaultapp'           => 'files',
    'knowledgebaseenabled' => false,
    'profile.enabled'      => false,

    // 14.12.2026 (A83, F93): keine App-Passwörter unter Einstellungen → Sicherheit (sonst Zugriff ohne
    // Pocket ID und ohne 60-Min.-Abmeldung). Nextcloud-Programme für PC/Handy holen ihr Passwort
    // weiter über die Anmeldung im Browser (Login Flow), die prüft diesen Schalter nicht.
    'auth_can_create_app_token' => false,

    // 19.12.2026 (F172, Gerald: „erstmal dicht machen“): Nextcloud spricht nicht mehr von sich aus nach außen:
    // keine Verbindungstests ins Internet, keine Update-Abfrage bei updates.nextcloud.com, kein App-Store
    // (apps.nextcloud.com), kein Lookup-Server für Freigaben. Folge: Store-Apps (Talk, Kalender, …)
    // bekommen keine Updates mehr, bis ein bewusstes Update-Fenster sie öffnet (AUFGABEN.md, F172/F173).
    'has_internet_connection' => false,
    'updatechecker'           => false,
    'appstoreenabled'         => false,
    'lookup_server'           => '',
    // Keine Link-Vorschau: sonst ruft der Server jede in Talk/Text eingefügte fremde Adresse ab.
    'reference_opengraph'     => false,
    // Föderation (Freigaben an/von fremden Servern) und Apps wie weather_status/survey_client werden
    // per occ abgeschaltet, ihr Zustand liegt in der Datenbank (Befehle im Änderungsprotokoll, F172).

    // Admin warnings
    'default_phone_region'     => 'DE',
    'maintenance_window_start' => 1,
    'serverid'                 => 'workspace-nc-01',
    'log_rotate_size'          => 104857600,
];
