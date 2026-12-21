# Rheinblick IT-Portal

**IHK-Abschlussprojekt · Systemadministration**

Ein internes WordPress-Portal in einer lokalen Docker-Testumgebung. Das Projekt
zeigt, wie ich eine Anwendung bereitstelle, absichere, im Betrieb prüfe und
Daten aus einer Sicherung wiederherstelle.

[Projektstand](#projektstand) · [Architektur](#architektur) · [Testnachweise](#testnachweise) · [Lokale Demo](#lokale-demo)

![Startseite des Rheinblick-Portals: IT-Anleitungen, Anträge, Servicebetrieb und Ticketbereich](screenshots/live-demo/07_portal_startseite.png)

## Projektstand

| 3 Container-Dienste | 7 Betriebsskripte | 15 Adminfälle | 25 Systemtests | 8 Fehlerfälle |
| --- | --- | --- | --- | --- |
| Nginx, WordPress, MariaDB | 6 Bash, 1 Python | [Praxisaufgaben](daten/adminfaelle.csv) | [Testprotokoll](daten/testprotokoll.csv) | [Fehlerprotokoll](daten/fehlerprotokoll.csv) |

| Was ich umgesetzt habe | Wo es zu sehen ist |
| --- | --- |
| Eigenes Nginx-Image, Docker Compose und zwei getrennte Netze | [Compose-Datei](compose/docker-compose.yml) und [Dockerfile](compose/nginx/Dockerfile) |
| HTTPS mit interner Test-CA und automatischer HTTP-Weiterleitung | [TLS-Nachweis](textdateien/tls_pruefung.txt) |
| Einheitliches Portal-Design mit transparentem Logo | [Portalvorlage und Anleitung](portal/) |
| Healthchecks, Ressourcenlimits und Logauswertung | [Betriebsbefehle und Monatscheck](textdateien/betriebsbefehle.txt) |
| Datensicherung mit SHA256-Prüfsummen und Wiederherstellung in getrennten Test-Volumes | [Backup-Nachweis](textdateien/backup_restore_nachweis.txt) und [isolierter Restore](textdateien/restore_testumgebung_2026-12-04.txt) |

## Architektur

![Browser über HTTPS zum Nginx-Proxy. Nginx erreicht WordPress im Frontend-Netz; WordPress erreicht MariaDB im Backend-Netz. Nur Nginx hat veröffentlichte Host-Ports, nur auf Loopback.](docs/bilder/rheinblick-architektur.svg)

Nur der Proxy veröffentlicht die Ports **80 und 443**, gebunden an **127.0.0.1**.
WordPress ist mit beiden Netzen verbunden. MariaDB bleibt im Backend-Netz und
hat **keinen veröffentlichten Host-Port**. Benannte Volumes speichern die
WordPress-Dateien, die Datenbank und die Nginx-Protokolle.

## Testnachweise

| Prüfung | Beobachtung | Beleg |
| --- | --- | --- |
| Lokaler Dienststatus | Alle drei Dienste meldeten am 04.12.2026 `healthy`. | [Dienststatus](textdateien/live_demo_status.txt) |
| TLS und Weiterleitung | HTTPS mit aktiv geprüfter Test-CA gab **200** zurück. HTTP leitete mit **301** auf HTTPS um. | [TLS-Nachtest](textdateien/tls_pruefung.txt) |
| Persistenz | WordPress-Beitrag **ID 20** blieb nach dem Neustart des WordPress-Containers unverändert abrufbar. | [Persistenztest](textdateien/persistenz_nachweis.txt) |
| Isolierter Restore | **12 Tabellen und 3.436 Dateien** wiederhergestellt. Die wiederhergestellte Kopie wurde nicht im Browser getestet. | [Restore-Nachtest](textdateien/restore_testumgebung_2026-12-04.txt) |
| Kontrollierter Fehler | Der Start brach bei fehlender Secret-Datei mit **Exit-Code 1** ab, ohne Docker zu starten. | [Isolierter Nachtest T15](textdateien/t15_nachweis.txt) |

Die Ticketansicht arbeitet mit Beispieldaten im Browser. Ein Ticket ist deshalb
kein Nachweis für Datenbankpersistenz. Dafür dient der WordPress-Beitrag im Test oben.

## Lokale Demo

Die Seite läuft lokal unter `https://portal.rheinblick.test/`. Der Link ist
keine öffentliche Website. Für einen eigenen Aufbau sind Docker Desktop mit
WSL 2, Docker Compose, lokale Secret-Dateien und ein eigenes Testzertifikat
mit passendem Schlüssel nötig.

1. `compose/.env.example` nach `compose/.env` kopieren. Secret-Dateien anhand der
   Vorlagen in [`compose/secrets/`](compose/secrets/) nur lokal anlegen.
2. TLS für die eigene Testumgebung einrichten und
   `portal.rheinblick.test` auf `127.0.0.1` auflösen lassen.
   Die [TLS-Anleitung](zertifikate/anleitungen/01_tls_pruefen_und_erneuern.txt)
   erklärt, wie sich Zertifikat und Vertrauenskette prüfen lassen.
3. Im Projektordner die Konfiguration prüfen und den Stack starten:

   ```bash
   docker compose --env-file compose/.env -f compose/docker-compose.yml config --quiet
   bash skripte/01_stack_start.sh
   ```

Die [Portal-Anleitung](portal/einbau_und_demo.txt) beschreibt, wie die mitgelieferte
Oberfläche ins bestehende WordPress kommt. Zugangsdaten, private Schlüssel,
Datenbank-Dumps und Rohprotokolle gehören nicht ins Repository. Der Restore
kann laufende Daten überschreiben und sollte zuerst getrennt getestet werden.

## Projektdokumentation

[Projektübersicht und Betriebsdokumentation öffnen](dokumentation/)
