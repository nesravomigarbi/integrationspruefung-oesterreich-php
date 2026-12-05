<?php
require __DIR__ . '/../src/Dataset.php';
use NesraVomigarbi\IntegrationspruefungOesterreich\Dataset;
if (Dataset::naturalisations(2025, 'Österreich mit Ausland') !== 25095) exit(1);
if (count(Dataset::naturalisations(null, 'Wien')) !== 80) exit(1);
foreach (Dataset::TABLES as $t) { if (!Dataset::table($t)) exit(1); }
echo "ok\n";
