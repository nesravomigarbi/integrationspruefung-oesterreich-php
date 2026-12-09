# integrationspruefung-oesterreich

Data package from **[Integrationsprüfung (integrationspruefung.at)](https://integrationspruefung.at/)**, an independent site that explains the ÖIF Integrationsprüfung A2/B1 and the Austrian Staatsbürgerschaftstest and has free practice tests. Austrian naturalisation statistics (Statistik Austria, 1946-2026), ÖIF integration exam A2/B1 pass rates and Staatsbürgerschaftstest rules as CSV.

Interactive practice tool built on this dataset: [Integrationsprüfung](https://integrationspruefung.at/)

Data package for the dataset *Austrian Citizenship Test and ÖIF Integration Exam: Official Rules, Pass Rates 2017–2025 and Naturalisation Statistics 1946–2026* (version 1.0.0).

- **Source repository:** https://github.com/nesravomigarbi/integrationspruefung-oesterreich-2026
- **License:** CC BY 4.0 (see `LICENSE`)
- **DOI:** [![DOI](https://zenodo.org/badge/DOI/10.5281/zenodo.25002137.svg)](https://doi.org/10.5281/zenodo.25002137) [10.5281/zenodo.25002137](https://doi.org/10.5281/zenodo.25002137) (all versions: [10.5281/zenodo.25002136](https://doi.org/10.5281/zenodo.25002136))
- **Zenodo:** https://zenodo.org/records/25002137

It bundles Statistik Austria naturalisation tables (every year since 1946 by Bundesland, the naturalisation rate since 1991, quarters to Q3 2026, legal basis, former nationality, age and sex, § 58c cases), ÖIF integration exam A2 and B1 attempts and passes 2017–2023 by Bundesland and the official pass rates 2023–2025 (parliamentary answers 14962/AB and 5212/AB), and the rules of the Staatsbürgerschaftstest (StbP-V) and the StbG.

## Install

```bash
composer require nesravomigarbi/integrationspruefung-oesterreich
```

## Usage

```php
use NesraVomigarbi\IntegrationspruefungOesterreich\Dataset;

Dataset::naturalisations(2025, 'Österreich mit Ausland');   // 25095
Dataset::table('oeif_integrationspruefung_erfolgsquote_2023_2025'); // any CSV as an array of rows
```

`table(name)` returns any bundled CSV; every value is a string exactly as in the CSV files. `naturalisations()` reads `einbuergerungen_1946_2025_bundesland`: without `jahr` it returns rows, with `jahr` and `gebiet` it returns one number.

## Tables

- `einbuergerungen_1946_2025_bundesland`
- `einbuergerungen_2025_rechtsgrund_bundesland`
- `einbuergerungen_2025_staatsangehoerigkeit_bundesland`
- `einbuergerungen_58c_staatsangehoerigkeit_2021_2025`
- `einbuergerungen_alter_geschlecht_2014_2025`
- `einbuergerungen_inland_merkmale_2014_2025`
- `einbuergerungen_quartal_2002_2026_bundesland`
- `einbuergerungen_rechtsgrund_2014_2025`
- `einbuergerungen_staatsangehoerigkeit_2014_2025`
- `einbuergerungsrate_1991_2025_bundesland`
- `oeif_integrationspruefung_antritte_2017_2023q1_bundesland`
- `oeif_integrationspruefung_erfolgsquote_2023_2025`
- `quellen`
- `regeln_staatsbuergerschaftstest_integrationspruefung`

Column descriptions and sources are in the [dataset README](https://github.com/nesravomigarbi/integrationspruefung-oesterreich-2026#readme).

## Sources

STATISTIK AUSTRIA, Statistik der Einbürgerungen (neu_Einbuergerungen.ods, press releases of 18 Feb 2026 and 11 Nov 2026); Anfragebeantwortungen 14962/AB (XXVII. GP) and 5212/AB (XXVIII. GP); Staatsbürgerschaftsprüfungs-Verordnung and Staatsbürgerschaftsgesetz 1985 (RIS); ÖIF Prüfungsordnung A2–B1 01/2024. The package is independent and not affiliated with any Austrian authority.

## Citation

> Vomigarbi, N. (2026). Austrian Citizenship Test and ÖIF Integration Exam: Official Rules, Pass Rates 2017–2025 and Naturalisation Statistics 1946–2026 (Version 1.0.0) [Data set]. Zenodo. https://doi.org/10.5281/zenodo.25002137

## Also available on

- [Zenodo (DOI 10.5281/zenodo.25002137)](https://doi.org/10.5281/zenodo.25002137)
- [Mendeley Data (DOI 10.17632/b7hvz2n8v2.1)](https://doi.org/10.17632/b7hvz2n8v2.1)
- [Hugging Face](https://huggingface.co/datasets/examen-civique-test/integrationspruefung-oesterreich-2026)
- [Kaggle](https://www.kaggle.com/datasets/nesravomigarbi/austria-naturalisations-19462026-and-if-exam)
- [GitHub](https://github.com/nesravomigarbi/integrationspruefung-oesterreich-2026)
- [DoltHub](https://www.dolthub.com/repositories/examen-civique-test/integrationspruefung-at-2026)
- [Wikidata (Q142394741)](https://www.wikidata.org/wiki/Q142394741)
- [Tableau Public](https://public.tableau.com/app/profile/nesra.vomigarbi/viz/Austrianaturalisations20102025Integrationsprfungdataset/Sheet1)
- [Datawrapper](https://datawrapper.dwcdn.net/Vk6EM/1/)
- [Flourish](https://public.flourish.studio/visualisation/31161675/)

Interactive practice tool built on this dataset: [Integrationsprüfung](https://integrationspruefung.at/)
