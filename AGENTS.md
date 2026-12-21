# AGENTS.md

Hinweise für KI-Agenten in diesem Repo. Überblick: [`README.md`](./README.md).

## Was dieses Repo ist

Die GitOps-Quelle der **Produktion** von mentolder.de. Jeder Merge nach `main` geht
ohne Zwischenstufe live. Behandle jede Änderung als Produktionsänderung.

## Feste Regeln

1. **Nie direkt nach `main` pushen, nie selbst mergen.** Änderungen nur als Branch
   und Draft-PR mit ausgefüllter PR-Vorlage. Gemergt wird nur vom Betreiber.
2. **Keine Secret-Werte** in Dateien, Commits, PR-Texten oder Logs. Secrets nur
   verschlüsselt (SOPS) unter `secrets/`. Vor jedem Commit muss
   `grep -rL '^sops:' secrets --include='*.sops.yaml'` leer sein.
3. **Eigene Images nicht überschreiben:** `ghcr.io/gekko32/{brett,website,fuehrungsfunk}`
   bauen ihre eigenen Repos. Keine Images aus fremden Registries übernehmen.
4. **Datengebundene Werte nie neu erzeugen** (Datenbank-Passwörter, Nextcloud-
   und Pocket-ID-Schlüssel, OIDC-, Signaling- und TURN-Secrets).
5. **Keine destruktiven Cluster-Aktionen** ohne ausdrückliche Anweisung des Betreibers.

## Wie eine Änderung abläuft

1. Branch von `main`, Änderung möglichst per Patch im Overlay.
2. Die Pflichtprüfung `render` am PR muss grün sein.
3. Im PR beschreiben, was sich im Cluster ändert und welche Pods neu starten.
