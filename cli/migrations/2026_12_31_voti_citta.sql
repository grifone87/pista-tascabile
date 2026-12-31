-- 0.87: voti sulla prossima citta', solo totali del giorno
CREATE TABLE IF NOT EXISTS voti_citta (
  giorno DATE NOT NULL,
  citta VARCHAR(40) NOT NULL,
  lingua CHAR(2) NOT NULL DEFAULT '',
  n INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (giorno, citta, lingua)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
