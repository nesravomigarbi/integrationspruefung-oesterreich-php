<?php
declare(strict_types=1);

namespace NesraVomigarbi\IntegrationspruefungOesterreich;

use InvalidArgumentException;

/** Austrian naturalisation statistics (Statistik Austria, 1946-2026), ÖIF integration exam A2/B1 pass rates and Staatsbürgerschaftstest rules as CSV. */
final class Dataset
{
    public const VERSION = '1.0.0';
    public const HOMEPAGE = 'https://integrationspruefung.at/';
    public const MAIN_TABLE = 'einbuergerungen_1946_2025_bundesland';
    public const TABLES = ['einbuergerungen_1946_2025_bundesland', 'einbuergerungen_2025_rechtsgrund_bundesland', 'einbuergerungen_2025_staatsangehoerigkeit_bundesland', 'einbuergerungen_58c_staatsangehoerigkeit_2021_2025', 'einbuergerungen_alter_geschlecht_2014_2025', 'einbuergerungen_inland_merkmale_2014_2025', 'einbuergerungen_quartal_2002_2026_bundesland', 'einbuergerungen_rechtsgrund_2014_2025', 'einbuergerungen_staatsangehoerigkeit_2014_2025', 'einbuergerungsrate_1991_2025_bundesland', 'oeif_integrationspruefung_antritte_2017_2023q1_bundesland', 'oeif_integrationspruefung_erfolgsquote_2023_2025', 'quellen', 'regeln_staatsbuergerschaftstest_integrationspruefung'];

    /** @var array<string, list<array<string, string>>> */
    private static array $cache = [];

    public static function rawCsv(string $name): string
    {
        $name = preg_replace('/\.csv$/', '', $name);
        if (!in_array($name, self::TABLES, true)) {
            throw new InvalidArgumentException("unknown table: $name");
        }
        return (string) file_get_contents(__DIR__ . '/../data/' . $name . '.csv');
    }

    /** @return list<array<string, string>> */
    public static function table(string $name): array
    {
        $name = preg_replace('/\.csv$/', '', $name);
        if (!isset(self::$cache[$name])) {
            $fh = fopen('php://memory', 'r+');
            fwrite($fh, self::rawCsv($name));
            rewind($fh);
            $head = fgetcsv($fh, 0, ',', '"', '');
            $rows = [];
            while (($r = fgetcsv($fh, 0, ',', '"', '')) !== false) {
                if ($r === [null]) { continue; }
                $rows[] = array_combine($head, array_pad($r, count($head), ''));
            }
            fclose($fh);
            self::$cache[$name] = $rows;
        }
        return self::$cache[$name];
    }

    /** @return int|null|list<array<string, string>> */
    public static function naturalisations(?int $jahr = null, ?string $gebiet = null)
    {
        $rows = array_values(array_filter(self::table(self::MAIN_TABLE), static function (array $r) use ($jahr, $gebiet): bool {
            return ($jahr === null || $r['jahr'] === (string) $jahr) && ($gebiet === null || $r['gebiet'] === $gebiet);
        }));
        if ($jahr !== null && $gebiet !== null) {
            return ($rows !== [] && $rows[0]['einbuergerungen'] !== '') ? (int) $rows[0]['einbuergerungen'] : null;
        }
        return $rows;
    }
}
