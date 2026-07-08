# Web Mirroring (MVP)

---

##  Présentation du Projet

Ce projet implémente un prototype fonctionnel (MVP) permettant de projeter en temps réel le flux vidéo d'un écran émetteur  vers une interface de réception (SmartTV / PC) sans nécessiter l'installation d'une application native, en passant uniquement par un navigateur Web.

L'architecture est découplée et se compose :
1. D'un **Backend PHP (API REST)** pour la distribution et la synchronisation des jetons de session.
2. D'un **Frontend HTML5 / JavaScript (WebRTC)** s'appuyant sur la bibliothèque **PeerJS** pour le streaming de pair à pair (P2P) à ultra-basse latence.

---

##  Architecture et Cinématique de Flux

1. **Génération de Session :** Le Récepteur (`index.html`) interroge le backend PHP (`api/session.php`) pour obtenir un identifiant unique de salon (`Session_ID`).
2. **Appairage QR Code :** Une ancre visuelle (QR Code) est générée à l'écran du récepteur contenant l'URL de l'émetteur cible (`mobile.html?room=Session_ID`).
3. **Connexion P2P :** Le scan du QR Code connecte l'émetteur au récepteur via le cloud de signalisation PeerJS, initiant le flux vidéo direct.
4. **Coupure Automatisée :** L'arrêt du partage par l'émetteur ferme proprement la connexion WebRTC, réaffichant instantanément le QR Code d'attente sur le récepteur.

---

##  Contrainte Environnementale Importante (Sécurité OS)

En raison des politiques de sécurité strictes et des bacs à sable (*Sandbox*) des systèmes d'exploitation mobiles (Android & iOS), l'API native `navigator.mediaDevices.getDisplayMedia()` y est bloquée ou restreinte au seul onglet actif (levant une exception `NotAllowedError`). 

Pour valider l'intégralité de la chaîne logique logicielle, **la démonstration technique s'effectue via une procédure de validation croisée de PC à PC (Desktop-to-Desktop)**.

---

## 📂 Structure du Dépôt

```text
├── api/
│   └── session.php      # API REST PHP (Génération et gestion des jetons CORS)
├── index.html           # Interface Récepteur (Affichage QR Code & Lecteur Vidéo)
├── mobile.html          # Interface Émetteur (Capture d'écran & Émission WebRTC)
└── README.md            # Documentation du projet