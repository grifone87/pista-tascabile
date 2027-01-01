<?php
// Le migration girano solo quando c'è un task nuovo (cms/fronte.php): questo fa creare le tabelle doni_attesa e scaricamenti.
return fn(Database $db, Articoli $a): string => 'doni_attesa ' . ($db->tabellaEsiste('doni_attesa') ? 'ok' : 'manca') . ', scaricamenti ' . ($db->tabellaEsiste('scaricamenti') ? 'ok' : 'manca');
