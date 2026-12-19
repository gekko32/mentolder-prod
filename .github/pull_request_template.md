<!-- Prüfliste vor dem Zusammenführen. Nicht Zutreffendes mit "entfällt" und kurzem Grund markieren. -->

## Was und warum

<!-- Aufgabe/Fund-Nummer, Spezifikation, in zwei, drei Sätzen -->

## Prüfliste

- [ ] Pflichtprüfung (render) grün
- [ ] Gegenprobe: Die neue Prüfung schlägt bei einem absichtlichen Fehler an (oder: entfällt, Grund)
- [ ] Unabhängiger Prüfdurchlauf (Prüfagent, nicht die bauende Sitzung) gelaufen, Ergebnis als Kommentar an diesem PR; Funde eingebaut oder als eigene Aufgabe festgehalten
- [ ] Nebenfunde als eigene Aufgabe eingetragen, nicht mitrepariert
- [ ] Keine Zugangsdaten, Tokens oder Personendaten in Änderung, Testdaten, PR-Text und Kommentaren (Repo ist öffentlich)
- [ ] Keine neuen Verbindungen nach außen (Schriften, CDNs, Zähler, Update-Abfragen, Telemetrie), oder sie sind hier genannt und freigegeben
- [ ] Secrets nur verschlüsselt eingecheckt, keine Werte im Klartext
- [ ] Neue oder geänderte Images genannt und per Digest gepinnt
- [ ] Keine neuen Rechte (privileged, hostPath, hostNetwork, Capabilities, ClusterRole) ohne Begründung hier
- [ ] Neustarts und Unterbrechungen angekündigt, Rückweg beschrieben
- [ ] Eintrag ins Änderungsprotokoll vorbereitet
- [ ] Nach dem Ausrollen im Cluster geprüft (Rollout, Einstellung wirksam)

## Freigabe

Zusammengeführt wird erst nach ausdrücklicher Freigabe des Betreibers.
