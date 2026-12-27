<?php
declare(strict_types=1);
require __DIR__ . '/_comune.php';
intestazioni_sicurezza(true);

if (Accesso::utente() !== null) {
    header('Location: /adminV1/index.php');
    exit;
}

// Chiave anti-falsificazione fresca: la pagina può essere rimasta aperta a lungo e la sessione del server scade.
if (isset($_GET['chiave'])) {
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['csrf' => Accesso::csrf()]);
    exit;
}

// Il browser manda qui il token ottenuto da Firebase: il server lo verifica e apre la sessione.
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    Accesso::controllaCsrf();
    try {
        if (!Accesso::configurato()) {
            throw new RuntimeException('Accesso non ancora configurato sul server.');
        }
        Accesso::entra((string)($_POST['token'] ?? ''));
        echo json_encode(['ok' => true]);
    } catch (Throwable $ex) {
        usleep(400000);
        http_response_code(403);
        echo json_encode(['ok' => false, 'errore' => $ex instanceof RuntimeException ? $ex->getMessage() : 'Accesso non riuscito.']);
    }
    exit;
}

$fb = cfg('firebase') ?: [];
echo adm_testa('Accesso');
?>
<div class="accesso">
  <img src="/assets/logo.svg" alt="" width="64" height="64">
  <h1>Area riservata</h1>
<?php if (!Accesso::configurato()): ?>
  <p class="avviso nota">L’accesso non è ancora configurato: sul server manca <code>config/locale.php</code> con il progetto Firebase e l’elenco di chi può entrare. I passaggi sono in <code>docs/infrastruttura.md</code>.</p>
<?php else: ?>
  <p class="aiuto">Entra con l’account Google autorizzato.</p>
  <button class="btn" id="entra" type="button">Entra con Google</button>
  <p id="esito" class="aiuto" role="status"></p>
  <script src="https://www.gstatic.com/firebasejs/10.14.1/firebase-app-compat.js"></script>
  <script src="https://www.gstatic.com/firebasejs/10.14.1/firebase-auth-compat.js"></script>
  <script>
  (function () {
    var conf = <?= json_encode(['apiKey' => (string)($fb['apiKey'] ?? ''), 'authDomain' => (string)($fb['authDomain'] ?? ''), 'projectId' => (string)($fb['projectId'] ?? '')], JSON_HEX_TAG | JSON_HEX_AMP) ?>;
    var csrf = <?= json_encode(Accesso::csrf()) ?>;
    var esito = document.getElementById('esito');
    firebase.initializeApp(conf);
    var auth = firebase.auth();
    auth.setPersistence(firebase.auth.Auth.Persistence.NONE);
    document.getElementById('entra').addEventListener('click', function () {
      esito.textContent = 'Apro la finestra di Google…';
      auth.signInWithPopup(new firebase.auth.GoogleAuthProvider()).then(function (r) {
        return r.user.getIdToken(true);
      }).then(function (token) {
        esito.textContent = 'Controllo…';
        // la chiave si richiede adesso: quella scritta nella pagina può essere scaduta
        return fetch('/adminV1/login.php?chiave=1', {credentials: 'same-origin', cache: 'no-store'}).then(function (r) { return r.json(); }).then(function (k) {
          return fetch('/adminV1/login.php', {method: 'POST', credentials: 'same-origin',
            headers: {'Content-Type': 'application/x-www-form-urlencoded'},
            body: 'csrf=' + encodeURIComponent(k.csrf || csrf) + '&token=' + encodeURIComponent(token)});
        });
      }).then(function (r) {
        return r.text().then(function (t) {
          try { return JSON.parse(t); } catch (e) { return {ok: false, errore: 'Il server ha risposto ' + r.status + (t ? ': ' + t.slice(0, 160) : '') + '. Ricarica la pagina e riprova.'}; }
        });
      }).then(function (d) {
        if (d.ok) { location.href = '/adminV1/index.php'; } else { esito.textContent = d.errore || 'Accesso non riuscito.'; auth.signOut(); }
      }).catch(function (err) { esito.textContent = 'Accesso non riuscito: ' + (err && err.code ? err.code : 'errore'); });
    });
  })();
  </script>
<?php endif; ?>
</div>
<?= adm_piede() ?>
