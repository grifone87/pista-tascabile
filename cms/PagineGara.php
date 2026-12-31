<?php
declare(strict_types=1);

/** HTML delle pagine vive: classifiche per pista e sfida della settimana. */
final class PagineGara
{
    public const CARTELLA = [
        'classifiche' => ['it' => 'classifiche', 'en' => 'leaderboards', 'de' => 'bestenlisten'],
        'sfida' => ['it' => 'sfida-della-settimana', 'en' => 'weekly-challenge', 'de' => 'wochen-challenge'],
    ];
    private const GRUPPI = ['citta' => ['Città vere', 'Real cities', 'Echte Städte'], 'mondo' => ['Piste del mondo', 'World tracks', 'Strecken der Welt'], 'base' => ['Piste scuola', 'School tracks', 'Schulstrecken']];
    private const T = [
        'home' => ['Inizio', 'Home', 'Start'],
        'cl_voce' => ['Classifiche', 'Leaderboards', 'Bestenlisten'],
        'cl_titolo' => ['Classifiche slot car: i giri migliori per pista · Italy Slot Car', 'Slot car leaderboards: best laps track by track · Italy Slot Car', 'Slotcar-Bestenlisten: die besten Runden je Strecke · Italy Slot Car'],
        'cl_descr' => ['I tempi veri dei giocatori di Italy Slot Car: il giro migliore su ognuna delle %d piste in scala 1:32, con soprannome e auto. Aggiornate ogni dieci minuti.',
            'Real times from Italy Slot Car players: the best lap on each of the %d tracks at 1:32 scale, with nickname and car. Updated every ten minutes.',
            'Echte Zeiten der Spieler von Italy Slot Car: die beste Runde auf jeder der %d Strecken im Maßstab 1:32, mit Spitzname und Auto. Alle zehn Minuten aktualisiert.'],
        'cl_h1' => ['Classifiche', 'Leaderboards', 'Bestenlisten'],
        'cl_intro' => ['Qui ci sono solo tempi veri: il giro migliore di ogni giocatore, pista per pista, così come lo registra il gioco. Per entrare basta fare un giro e scegliere un soprannome a fine gara.',
            'Only real times here: every player\'s best lap, track by track, exactly as the game records it. To get in, set a lap and pick a nickname at the end of the race.',
            'Hier stehen nur echte Zeiten: die beste Runde jedes Spielers, Strecke für Strecke, so wie das Spiel sie speichert. Zum Mitmachen fährst du eine Runde und wählst am Ende des Rennens einen Spitznamen.'],
        'cl_attesa' => ['In attesa di sfidanti', 'Waiting for challengers', 'Wartet auf Herausforderer'],
        'cl_attesa_d' => ['Nessuno ha ancora un tempo qui. Il primo posto è libero.', 'Nobody has a time here yet. First place is open.', 'Hier hat noch niemand eine Zeit. Platz eins ist frei.'],
        'cl_aperte' => ['Piste ancora senza tempi', 'Tracks still without times', 'Strecken noch ohne Zeiten'],
        'cl_con' => ['Piste con tempi', 'Tracks with times', 'Strecken mit Zeiten'],
        'cl_guasto' => ['In questo momento non riusciamo a leggere i tempi dal gioco. Riprova tra qualche minuto.', 'We cannot read the times from the game right now. Please try again in a few minutes.', 'Im Moment können wir die Zeiten nicht aus dem Spiel lesen. Bitte versuche es in ein paar Minuten noch einmal.'],
        'cl_agg' => ['Tempi letti dal gioco alle %s (ora italiana). Si aggiornano ogni dieci minuti.', 'Times read from the game at %s (Italian time). They update every ten minutes.', 'Zeiten aus dem Spiel gelesen um %s (italienische Zeit). Aktualisierung alle zehn Minuten.'],
        'cl_regole' => ['Vale un tempo per giocatore, il suo migliore. Nelle città l\'assetto è uguale per tutti e conta solo la guida. Dalla versione 0.56 le città hanno le salite vere e le loro classifiche sono ripartite da zero (Sestri Levante con la 0.60). Con la 0.86 riparte anche Napoli, che ha un giro nuovo. Le piste costruite da te non hanno classifica.',
            'One time per player counts, their best. In the cities the setup is the same for everyone and only driving counts. Since version 0.56 the cities have their real slopes and their leaderboards restarted from zero (Sestri Levante with 0.60). With 0.86 Naples restarts too, on a new lap. Tracks you build yourself have no leaderboard.',
            'Es zählt eine Zeit pro Spieler, die beste. In den Städten ist die Abstimmung für alle gleich, und es zählt nur das Fahren. Seit Version 0.56 haben die Städte ihre echten Steigungen, ihre Bestenlisten begannen bei null (Sestri Levante mit 0.60). Mit 0.86 beginnt auch Neapel neu, auf einer neuen Runde. Selbst gebaute Strecken haben keine Bestenliste.'],
        'pos' => ['Pos.', 'Pos.', 'Platz'], 'pilota' => ['Pilota', 'Driver', 'Fahrer'], 'tempo' => ['Tempo', 'Time', 'Zeit'], 'auto' => ['Auto', 'Car', 'Auto'], 'distacco' => ['Distacco', 'Gap', 'Abstand'], 'data' => ['Data', 'Date', 'Datum'],
        'gioca' => ['Gioca questa pista', 'Play this track', 'Diese Strecke spielen'],
        'scheda' => ['Scheda della pista', 'Track page', 'Seite der Strecke'],
        'sf_voce' => ['Sfida', 'Challenge', 'Challenge'],
        'sf_titolo' => ['Sfida della settimana slot car: pista, auto e regole · Italy Slot Car', 'Weekly slot car challenge: track, car and rules · Italy Slot Car', 'Slotcar-Challenge der Woche: Strecke, Auto und Regeln · Italy Slot Car'],
        'sf_descr' => ['La sfida della settimana di Italy Slot Car: stessa pista e stessa auto per tutti, tre giri, medaglie sul tempo. Pista di oggi, regole, giri migliori e albo.',
            'The Italy Slot Car weekly challenge: same track and same car for everyone, three laps, medals on time. This week\'s track, rules, best laps and roll of honour.',
            'Die Wochen-Challenge von Italy Slot Car: gleiche Strecke und gleiches Auto für alle, drei Runden, Medaillen nach Zeit. Strecke der Woche, Regeln, beste Runden und Ehrentafel.'],
        'sf_h1' => ['Sfida della settimana', 'Weekly challenge', 'Challenge der Woche'],
        'sf_intro' => ['Ogni lunedì il gioco sceglie una delle città e un\'auto, uguali per tutti. Hai tre giri, da solo in pista, per prendere una medaglia.',
            'Every Monday the game picks one of the cities and one car, the same for everyone. You get three laps, alone on track, to earn a medal.',
            'Jeden Montag wählt das Spiel eine der Städte und ein Auto, für alle gleich. Du hast drei Runden, allein auf der Bahn, um eine Medaille zu holen.'],
        'sf_pista' => ['Pista', 'Track', 'Strecke'], 'sf_auto' => ['Auto, uguale per tutti', 'Car, same for everyone', 'Auto, für alle gleich'], 'sf_giri' => ['Giri', 'Laps', 'Runden'],
        'sf_chiude' => ['Chiude', 'Closes', 'Endet'],
        'sf_chiude_v' => ['domenica a mezzanotte (%s)', 'Sunday at midnight (%s)', 'Sonntag um Mitternacht (%s)'],
        'sf_manca' => ['manca 1 giorno', '1 day left', 'noch 1 Tag'], 'sf_mancano' => ['mancano %d giorni', '%d days left', 'noch %d Tage'],
        'sf_regole_t' => ['Le regole', 'The rules', 'Die Regeln'],
        'sf_regole' => [
            ['Pista e auto le sceglie il gioco e cambiano ogni lunedì. L\'auto è in prestito: non serve averla.', 'Si corre da soli, per tre giri. Conta il tempo totale.', 'Oro se resti entro il 4% dal tempo di riferimento, argento entro il 10%, bronzo entro il 18%.',
                'Puoi riprovare quante volte vuoi: vale la medaglia migliore della settimana. Se hai un soprannome, il tuo tempo va in classifica.', 'Nelle città l\'assetto è uguale per tutti.', 'La sfida si apre nel gioco quando arrivi al livello 5. La trovi nella schermata iniziale.'],
            ['The game picks the track and the car, and they change every Monday. The car is on loan: you do not need to own it.', 'You race alone, for three laps. Total time is what counts.', 'Gold if you stay within 4% of the reference time, silver within 10%, bronze within 18%.',
                'You can retry as often as you like: your best medal of the week counts. If you have a nickname, your time goes on the leaderboard.', 'In the cities the setup is the same for everyone.', 'The challenge unlocks in the game when you reach level 5. You find it on the opening screen.'],
            ['Strecke und Auto wählt das Spiel, sie wechseln jeden Montag. Das Auto ist geliehen: Du musst es nicht besitzen.', 'Du fährst allein, drei Runden lang. Es zählt die Gesamtzeit.', 'Gold, wenn du innerhalb von 4 % der Referenzzeit bleibst, Silber innerhalb von 10 %, Bronze innerhalb von 18 %.',
                'Du kannst es beliebig oft versuchen: Es zählt deine beste Medaille der Woche. Mit Spitznamen kommt deine Zeit in die Bestenliste.', 'In den Städten ist die Abstimmung für alle gleich.', 'Die Challenge öffnet sich im Spiel, wenn du Stufe 5 erreichst. Du findest sie auf dem Startbildschirm.'],
        ],
        'sf_cl_t' => ['Classifica della sfida', 'Challenge leaderboard', 'Bestenliste der Challenge'],
        'sf_cl_d' => ['Il tempo totale sui tre giri di chi ha corso la sfida questa settimana con un soprannome. Vale il tempo migliore di ognuno.',
            'The total three-lap time of everyone who took the challenge this week with a nickname. Each player\'s best time counts.',
            'Die Gesamtzeit über drei Runden aller, die diese Woche mit Spitznamen an der Challenge teilgenommen haben. Es zählt die beste Zeit jedes Spielers.'],
        'medaglia' => ['Medaglia', 'Medal', 'Medaille'],
        'medaglie' => [['', 'Bronzo', 'Argento', 'Oro'], ['', 'Bronze', 'Silver', 'Gold'], ['', 'Bronze', 'Silber', 'Gold']],
        'sf_tre' => ['3 giri', '3 laps', '3 Runden'], 'sf_uno' => ['giro singolo', 'single lap', 'Einzelrunde'],
        'sf_giri_t' => ['I giri migliori di questa settimana', 'This week\'s best laps', 'Die besten Runden dieser Woche'],
        'sf_giri_d' => ['Sono i giri singoli più veloci fatti da lunedì su questa pista, con qualsiasi auto, da chi ha migliorato il proprio record. Il tempo sui tre giri della sfida per ora resta sul tuo dispositivo.',
            'These are the fastest single laps set since Monday on this track, in any car, by players who improved their own record. The three-lap challenge time stays on your device for now.',
            'Das sind die schnellsten Einzelrunden seit Montag auf dieser Strecke, mit beliebigem Auto, von Spielern, die ihren eigenen Rekord verbessert haben. Die Zeit über die drei Challenge-Runden bleibt vorerst auf deinem Gerät.'],
        'sf_albo_t' => ['Albo delle settimane', 'Roll of honour', 'Ehrentafel'],
        'sf_albo_d' => ['Il vincitore di ogni settimana chiusa: il miglior tempo sui tre giri della sfida.', 'The winner of each closed week: the best three-lap challenge time.', 'Der Sieger jeder abgeschlossenen Woche: die beste Zeit über die drei Challenge-Runden.'],
        'sf_albo_vuoto' => ['L\'albo comincia con la prima settimana chiusa: il primo nome arriva lunedì.', 'The roll of honour starts with the first closed week: the first name arrives on Monday.', 'Die Ehrentafel beginnt mit der ersten abgeschlossenen Woche: Der erste Name kommt am Montag.'],
        'sf_nessuno' => ['Nessun giro registrato', 'No lap recorded', 'Keine Runde gespeichert'],
        'sf_settimana' => ['Settimana', 'Week', 'Woche'],
        'sf_entra' => ['Entra nella sfida', 'Take the challenge', 'Zur Challenge'],
        'ct_t' => ['Classifica del mese tra le città', 'This month\'s ranking of the cities', 'Monatswertung der Städte'],
        'ct_d' => ['Nel gioco scegli la città per cui corri: ogni giro pulito le porta un punto, al massimo 30 al giorno. Qui vedi solo i totali di ogni città, mai i singoli piloti. Vale la media dei punti per pilota, e le città con almeno tre piloti stanno davanti. Si riparte da zero il primo del mese.',
            'In the game you choose the city you race for: every clean lap brings it a point, 30 a day at most. Here you only see each city\'s totals, never single drivers. Points per driver decide the order, and cities with at least three drivers come first. It restarts from zero on the first of the month.',
            'Im Spiel wählst du die Stadt, für die du fährst: Jede saubere Runde bringt ihr einen Punkt, höchstens 30 am Tag. Hier siehst du nur die Summen jeder Stadt, nie einzelne Fahrer. Es zählen die Punkte pro Fahrer, und Städte mit mindestens drei Fahrern stehen vorn. Am Monatsersten beginnt alles bei null.'],
        'ct_vuoto' => ['Questo mese nessuna città ha ancora punti. La prima che ne porta uno va in testa.', 'No city has points yet this month. The first one to score takes the lead.', 'In diesem Monat hat noch keine Stadt Punkte. Die erste, die einen holt, führt.'],
        'ct_citta' => ['Città', 'City', 'Stadt'], 'ct_punti' => ['Punti', 'Points', 'Punkte'], 'ct_piloti' => ['Piloti', 'Drivers', 'Fahrer'], 'ct_media' => ['Punti per pilota', 'Points per driver', 'Punkte pro Fahrer'],
        'im_t' => ['Impresa comune della settimana', 'Weekly team goal', 'Gemeinsames Wochenziel'],
        'im_d' => ['I giri puliti di tutti i giocatori in questa città si sommano verso un traguardo unico. Se ci arriviamo, chi ha dato almeno 10 giri prende lo stesso premio.',
            'Every player\'s clean laps in this city add up towards one shared target. If we get there, everyone who gave at least 10 laps receives the same reward.',
            'Die sauberen Runden aller Spieler in dieser Stadt zählen auf ein gemeinsames Ziel hin. Wird es erreicht, bekommt jeder mit mindestens 10 Runden dieselbe Belohnung.'],
        'im_stato' => ['%s giri puliti su %s', '%s clean laps out of %s', '%s saubere Runden von %s'],
        'im_fatta' => ['Traguardo raggiunto!', 'Target reached!', 'Ziel erreicht!'],
        'sf_classifica' => ['Classifica completa di questa pista', 'Full leaderboard for this track', 'Ganze Bestenliste dieser Strecke'],
    ];

    private static function t(string $k, string $lg): mixed
    {
        return self::T[$k][array_search($lg, ['it', 'en', 'de'], true) ?: 0];
    }

    public static function url(string $pagina, string $lg): string
    {
        return cfg('url') . '/' . $lg . '/' . self::CARTELLA[$pagina][$lg] . '/';
    }

    private static function cornice(string $pagina, string $lg, string $corpo): string
    {
        $alt = [];
        foreach (cfg('lingue') as $l) {
            $alt[$l] = self::url($pagina, $l);
        }
        $voce = self::t($pagina === 'sfida' ? 'sf_h1' : 'cl_voce', $lg);
        $ld = ['@context' => 'https://schema.org', '@type' => 'BreadcrumbList', 'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => self::t('home', $lg), 'item' => cfg('url') . '/' . $lg . '/'],
            ['@type' => 'ListItem', 'position' => 2, 'name' => $voce, 'item' => $alt[$lg]]]];
        $pre = $pagina === 'sfida' ? 'sf' : 'cl';
        $extra = "\n  <link rel=\"stylesheet\" href=\"/assets/css/piste.css?v=" . e(cfg('versione')) . '">' . Pagine::ld($ld);
        return Pagine::testa($lg, self::t($pre . '_titolo', $lg), sprintf(self::t($pre . '_descr', $lg), count(Gara::dati()['piste'])), $alt[$lg], $alt, '', 'website', $extra)
            . Pagine::barra($lg, $alt)
            . '<main class="contenitore piste gara"><nav class="briciole" aria-label="breadcrumb"><ol><li><a href="/' . $lg . '/">' . e(self::t('home', $lg))
            . '</a></li><li><span aria-current="page">' . e($voce) . '</span></li></ol></nav>' . $corpo . '</main>' . Pagine::piede($lg);
    }

    private static function nome(array $p, string $lg): string
    {
        return $p['nomi'][array_search($lg, ['it', 'en', 'de'], true) ?: 0];
    }

    private static function scheda(array $p, string $lg): string
    {
        return '/' . $lg . '/' . Gara::dati()['cartella'][$lg] . '/' . $p['file'][array_search($lg, ['it', 'en', 'de'], true) ?: 0] . '.html';
    }

    private static function ancora(array $p): string
    {
        return trim(preg_replace('/-+/', '-', substr($p['chiave'], 0, -4)), '-');
    }

    /** @param array<int,array<string,mixed>> $righe */
    private static function tabella(array $righe, string $lg, int $quante = 10, bool $medaglie = false): string
    {
        $i = array_search($lg, ['it', 'en', 'de'], true) ?: 0;
        $h = '<div class="tempi-scorri"><table class="tempi"><thead><tr><th>' . e(self::t('pos', $lg)) . '</th><th>' . e(self::t('pilota', $lg)) . '</th><th>' . e(self::t('tempo', $lg))
            . '</th><th>' . e(self::t('distacco', $lg)) . '</th><th>' . e(self::t('auto', $lg)) . '</th><th>' . e(self::t($medaglie ? 'medaglia' : 'data', $lg)) . '</th></tr></thead><tbody>';
        $primo = $righe[0]['tempo'];
        foreach (array_slice($righe, 0, $quante) as $k => $r) {
            $dist = $k === 0 ? '' : '+' . ($lg === 'en' ? sprintf('%.3f', $r['tempo'] - $primo) : str_replace('.', ',', sprintf('%.3f', $r['tempo'] - $primo)));
            $h .= '<tr' . ($k === 0 ? ' class="primo"' : '') . '><td>' . ($k + 1) . '</td><td>' . e($r['nome']) . '</td><td><b>' . e(Gara::tempoLeggibile((float)$r['tempo'], $lg)) . '</b></td><td>' . $dist
                . '</td><td>' . e(Gara::nomeAuto((string)$r['auto'])) . '</td><td>' . ($medaglie ? e(self::T['medaglie'][$i][(int)($r['medaglia'] ?? 0)]) : ($r['quando'] > 0 ? e(data_leggibile(gmdate('Y-m-d H:i:s', (int)$r['quando']), $lg)) : '')) . '</td></tr>';
        }
        return $h . '</tbody></table></div>';
    }

    private static function ora(int $istante): string
    {
        return (new DateTimeImmutable('@' . $istante))->setTimezone(new DateTimeZone(Gara::FUSO))->format('H:i');
    }

    public static function classifiche(string $lg): string
    {
        $i = array_search($lg, ['it', 'en', 'de'], true) ?: 0;
        $dati = Gara::dati();
        $t = Gara::tempi();
        $c = '<h1>' . e(self::t('cl_h1', $lg)) . '</h1><p class="guida piste-intro">' . e(self::t('cl_intro', $lg)) . '</p>';
        if ($t === null) {
            $c .= '<p class="avviso">' . e(self::t('cl_guasto', $lg)) . '</p>';
        }
        $per = [];
        foreach ($dati['piste'] as $p) {
            $per[$p['preset']] = $p;
        }
        $con = $senza = '';
        foreach ($dati['ordine'] as $n) {
            $p = $per[$n];
            $righe = $t['piste'][$p['chiave']] ?? [];
            $nome = self::nome($p, $lg);
            if ($righe) {
                $con .= '<section class="classifica" id="' . e(self::ancora($p)) . '"><div class="classifica-testa">' . $p['mini'] . '<div><h3>' . e($nome) . '</h3><p>' . e(self::GRUPPI[$p['gruppo']][$i]) . ' · '
                    . ($lg === 'en' ? $p['metri'] : str_replace('.', ',', (string)$p['metri'])) . ' m · <a href="' . e(self::scheda($p, $lg)) . '">' . e(self::t('scheda', $lg)) . '</a></p></div></div>'
                    . self::tabella($righe, $lg) . '</section>';
            } elseif ($t !== null) {
                $senza .= '<a class="pista-scheda" id="' . e(self::ancora($p)) . '" href="' . e(self::scheda($p, $lg)) . '">' . $p['mini'] . '<span class="pista-nome">' . e($nome) . '</span><span class="pista-dati"><i class="diff d1">'
                    . e(self::t('cl_attesa', $lg)) . '</i></span></a>';
            }
        }
        if ($con !== '') {
            $c .= '<section class="piste-gruppo"><h2>' . e(self::t('cl_con', $lg)) . '</h2>' . $con . '</section>';
        }
        if ($senza !== '') {
            $c .= '<section class="piste-gruppo"><h2>' . e(self::t('cl_aperte', $lg)) . '</h2><p class="guida">' . e(self::t('cl_attesa_d', $lg)) . '</p><div class="piste-griglia">' . $senza . '</div></section>';
        }
        $c .= self::citta($lg);
        $c .= '<p class="fonti">' . e(self::t('cl_regole', $lg)) . ($t !== null ? ' ' . e(sprintf(self::t('cl_agg', $lg), self::ora((int)$t['quando']))) : '') . '</p>';
        return self::cornice('classifiche', $lg, $c);
    }

    /** Classifica del mese tra le città: solo totali per città. */
    private static function citta(string $lg): string
    {
        $righe = Gara::cittaDelMese();
        $h = '<section class="piste-gruppo" id="citta"><h2>' . e(self::t('ct_t', $lg)) . '</h2><p class="guida">' . e(self::t('ct_d', $lg)) . '</p>';
        if (!$righe) {
            return $h . '<p class="attesa">' . e(self::t('ct_vuoto', $lg)) . '</p></section>';
        }
        $nomi = [];
        foreach (Gara::dati()['piste'] as $p) {
            $nomi[['sestri-levante-nos' => 'sestri', 'roma-san-pietro-nos' => 'sanpietro'][$p['chiave']] ?? explode('-', $p['chiave'])[0]] = self::nome($p, $lg);
        }
        $h .= '<div class="tempi-scorri"><table class="tempi"><thead><tr><th>' . e(self::t('pos', $lg)) . '</th><th>' . e(self::t('ct_citta', $lg)) . '</th><th>' . e(self::t('ct_media', $lg))
            . '</th><th>' . e(self::t('ct_punti', $lg)) . '</th><th>' . e(self::t('ct_piloti', $lg)) . '</th></tr></thead><tbody>';
        foreach ($righe as $k => $r) {
            $media = number_format($r['media'], 1, $lg === 'en' ? '.' : ',', '');
            $h .= '<tr' . ($k === 0 ? ' class="primo"' : '') . '><td>' . ($k + 1) . '</td><td>' . e($nomi[$r['citta']] ?? $r['citta']) . '</td><td><b>' . $media . '</b></td><td>' . $r['punti'] . '</td><td>' . $r['piloti'] . '</td></tr>';
        }
        return $h . '</tbody></table></div></section>';
    }

    /** Barra dell'impresa comune della settimana. */
    private static function impresa(string $lg): string
    {
        $i = Gara::impresa();
        $giri = (int)($i['giri'] ?? 0);
        $parte = min(100, (int)round($giri * 100 / max(1, $i['traguardo'])));
        $punto = $lg === 'en' ? ',' : '.';
        return '<section class="piste-gruppo" id="impresa"><h2>' . e(self::t('im_t', $lg)) . '</h2><p class="guida">' . e(self::t('im_d', $lg)) . '</p>'
            . '<div class="impresa" role="img" aria-label="' . e(sprintf(self::t('im_stato', $lg), $giri, $i['traguardo'])) . '"><span style="width:' . $parte . '%"></span></div>'
            . '<p class="impresa-stato"><b>' . e(sprintf(self::t('im_stato', $lg), number_format($giri, 0, '', $punto), number_format($i['traguardo'], 0, '', $punto))) . '</b>'
            . ($giri >= $i['traguardo'] ? ' · ' . e(self::t('im_fatta', $lg)) : '') . '</p></section>';
    }

    public static function sfida(string $lg): string
    {
        $s = Gara::sfida();
        $p = $s['pista'];
        $nome = self::nome($p, $lg);
        $giorni = (int)ceil(($s['fine'] - time()) / 86400);
        $fine = data_leggibile(gmdate('Y-m-d H:i:s', $s['fine'] - 3600), $lg);
        $dati = [[self::t('sf_pista', $lg), '<a href="' . e(self::scheda($p, $lg)) . '">' . e($nome) . '</a>'], [self::t('sf_auto', $lg), e($s['auto'])], [self::t('sf_giri', $lg), '3'],
            [self::t('sf_chiude', $lg), e(sprintf(self::t('sf_chiude_v', $lg), $fine)) . '<br><small>' . e($giorni <= 1 ? self::t('sf_manca', $lg) : sprintf(self::t('sf_mancano', $lg), $giorni)) . '</small>']];
        $c = '<p class="occhiello">' . e(self::t('sf_settimana', $lg)) . ' ' . ($s['settimana'] % 100) . '</p><h1>' . e(self::t('sf_h1', $lg)) . ': ' . e($nome) . '</h1><p class="guida piste-intro">' . e(self::t('sf_intro', $lg)) . '</p>'
            . '<div class="pista-corpo"><figure class="pista-mappa">' . str_replace('class="mini"', 'class="mappa"', $p['mini']) . '</figure><div class="pista-lato"><dl class="pista-numeri">';
        foreach ($dati as [$a, $b]) {
            $c .= '<div><dt>' . e($a) . '</dt><dd>' . $b . '</dd></div>';
        }
        $c .= '</dl><a class="btn btn-grande" href="/gioca/?pista=' . e(self::ancora($p)) . '">' . e(self::t('sf_entra', $lg)) . '</a></div></div>';
        $c .= '<section class="pista-testo testo"><h2>' . e(self::t('sf_regole_t', $lg)) . '</h2><ol>';
        foreach (self::t('sf_regole', $lg) as $r) {
            $c .= '<li>' . e($r) . '</li>';
        }
        $c .= '</ol></section>';
        $veri = Gara::classificaSfida($s);
        $giri = $veri ?? Gara::giriDellaSettimana($s);
        $c .= '<section class="piste-gruppo"><h2>' . e(self::t($veri !== null ? 'sf_cl_t' : 'sf_giri_t', $lg)) . '</h2><p class="guida">' . e(self::t($veri !== null ? 'sf_cl_d' : 'sf_giri_d', $lg)) . '</p>';
        if ($giri === null) {
            $c .= '<p class="avviso">' . e(self::t('cl_guasto', $lg)) . '</p>';
        } elseif (!$giri) {
            $c .= '<p class="attesa"><i class="diff d1">' . e(self::t('cl_attesa', $lg)) . '</i> ' . e(self::t('cl_attesa_d', $lg)) . '</p>';
        } else {
            $c .= self::tabella($giri, $lg, 20, $veri !== null);
        }
        $c .= '<p><a href="/' . $lg . '/' . self::CARTELLA['classifiche'][$lg] . '/#' . e(self::ancora($p)) . '">' . e(self::t('sf_classifica', $lg)) . '</a></p></section>';
        $c .= self::impresa($lg);
        $albo = Gara::albo();
        $c .= '<section class="piste-gruppo"><h2>' . e(self::t('sf_albo_t', $lg)) . '</h2><p class="guida">' . e(self::t('sf_albo_d', $lg)) . '</p>';
        if (!$albo) {
            $c .= '<p class="attesa">' . e(self::t('sf_albo_vuoto', $lg)) . '</p>';
        } else {
            $c .= '<div class="tempi-scorri"><table class="tempi"><thead><tr><th>' . e(self::t('sf_settimana', $lg)) . '</th><th>' . e(self::t('sf_pista', $lg)) . '</th><th>' . e(self::t('pilota', $lg)) . '</th><th>'
                . e(self::t('tempo', $lg)) . '</th><th>' . e(self::t('auto', $lg)) . '</th></tr></thead><tbody>';
            foreach ($albo as $r) {
                $pp = Gara::pistaPerChiave((string)$r['pista']);
                $c .= '<tr><td>' . ((int)$r['settimana'] % 100) . ' / ' . intdiv((int)$r['settimana'], 100) . '</td><td>' . e($pp ? self::nome($pp, $lg) : (string)$r['pista']) . '</td>';
                $c .= $r['nome'] !== null
                    ? '<td>' . e((string)$r['nome']) . '</td><td><b>' . e(Gara::tempoLeggibile((float)$r['tempo'], $lg)) . '</b> <small class="tenue">' . e(self::t((int)($r['giri'] ?? 1) === 3 ? 'sf_tre' : 'sf_uno', $lg)) . '</small></td><td>' . e(Gara::nomeAuto((string)$r['auto'])) . '</td></tr>'
                    : '<td colspan="3" class="tenue">' . e(self::t('sf_nessuno', $lg)) . '</td></tr>';
            }
            $c .= '</tbody></table></div>';
        }
        $c .= '</section>';
        return self::cornice('sfida', $lg, $c);
    }
}
