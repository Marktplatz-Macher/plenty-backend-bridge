# Eigene Artikel-UI

> **Achtung, nur für Administratoren.** Eine veröffentlichte Maske gilt sofort für alle Nutzer des Systems. Teste neue Fassungen zuerst in einem Testsystem. Ohne Gewähr und ohne Support.

Dieses Plugin fügt einen Menüpunkt unter **Start » Individuelles Backend** hinzu, über den man individuelle Inhalte anzeigen kann.

## Unterschiede zum Original (felixries/plenty-backend-bridge)

Diese Fassung ist bereinigt:

- Kein Werbebanner und keine Abfrage von `felixries.de` beim Öffnen der Seite.
- Keine Werbe-Benachrichtigungen mehr im Backend (der Listener auf neue Aufträge ist entfernt).
- Keine Google-Fonts: es werden keine Schriften von Google geladen.
- Keine `bundleUrl` mehr: die Maske wird nur noch aus dem gespeicherten Code geladen, den ein Administrator veröffentlicht hat. Code von fremden Servern wird nicht nachgeladen.
- `PlentyBridge.fetchRest` akzeptiert nur relative Pfade der eigenen REST-API. Der Zugriffs-Token wird nie an fremde Server geschickt.

Wichtig: Veröffentlichter Code läuft mit den Rechten jedes Nutzers, der die Seite öffnet. Code vor dem Veröffentlichen lesen oder prüfen lassen.

## Lizenz

Die Änderungen von Marktplatz-Macher sind proprietär: alle Rechte vorbehalten, Weitergabe und Verkauf durch Dritte sind nicht erlaubt. Der ursprüngliche Code von Felix Ries steht weiter unter der MIT-Lizenz. Details in [LICENSE.md](LICENSE.md).
