## Question 4: Abstraction (`q4-abstraction`)

### Design Notes
* **Template method (`final export()` vs. abstract steps):** `export()` is `final` to lock the export workflow (header → rows → footer) so subclasses cannot alter the execution order. `formatHeader()` and `formatRow()` are `abstract` to force each exporter to define its own layout.
* **Interface vs. Abstract Class vs. Trait:**
    * `Exportable` (interface) defines the public contract (`export()` and `getFileExtension()`) for anything that can be exported, including `saveReport()`.
    * `ReportExporter` (abstract class) holds shared state (`$title`, `$date`), implements `Exportable`, provides the template method and default footer, and prevents direct instantiation.
    * `Timestampable` (trait) supplies the reusable `stamp()` helper horizontally without forcing inheritance chains.

### Output
```text
=== CSV Export ===
"Student","Score","Grade"
"Ama Mensah","88","A"
"Kwesi Boateng","76","B+"
"Efua Owusu","92","A"
# Records: 3 | Generated on 2026-12-23
Saved to: output/lab-scores.csv

=== Markdown Export ===
## DCIT 201 Lab Scores

| Student | Score | Grade |
| --- | --- | --- |
| Ama Mensah | 88 | A |
| Kwesi Boateng | 76 | B+ |
| Efua Owusu | 92 | A |

*Records: 3 | Generated on 2026-12-23*
Saved to: output/lab-scores.md

Instantiation check: Cannot instantiate abstract class ReportExporter
```

### AI Usage
Used an AI assistant for design guidance, PhpStorm warning checks, and README formatting; all PHP code and generated exports were done manually.