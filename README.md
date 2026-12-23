# DCIT 201 — Assignment 2 (PHP)

- **Name:** Asiamah Joseph Owereko
- **Student ID:** 22479865
- **Repository:** https://github.com/Joasiamah007/dcit201-assignment2-php-22479865

## How to Run Each Question

Run from the repository root:

```powershell
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php
```

## Question 1: Encapsulation (`q1-encapsulation`)

### Design Notes

- **Why `$scores` is `private`:** Protects grade integrity by blocking direct external reads or writes, forcing all entries through validation (score `0–100`, valid course code format, no duplicates).
- **Why `studentId` is `readonly`:** Prevents reassignment after construction while preserving safe read access.
- **Validation errors vs. PHP errors:** Validation failures (empty name, out-of-range score, duplicate/malformed code) are handled as domain/return checks, whereas accessing a `private` property or mutating a `readonly` property throws a PHP `Error`.

### Output

```text
Name: Asiamah Joseph Owereko
ID: 22479865
Average before scores: 0
Add DCIT 201 (85): yes
Add DCIT 203 (72.5): yes
Add DCIT 205 (105): no
Add DCIT 201 duplicate: no
Add DCIT201 bad format: no
Courses: 2
Average: 78.75
DCIT 201 grade: A
DCIT 203 grade: B
STAT 201 grade: N/A
Empty name error: Name cannot be empty.
Private property error: Cannot access private property StudentRecord::$scores
Readonly property error: Cannot modify readonly property StudentRecord::$studentId
```

## Question 2: Inheritance (`q2-inheritance`)

### Design Notes

- **Shared base class (`Product`):** Centralizes common catalog fields and formatting (`name`, `sku`, `price`, `formatPrice()`), keeping `FoodItem`, `ElectronicItem`, and `SmartPhone` free of duplicated code.
- **Overriding vs. extending:** `FoodItem` and `ElectronicItem` override `describe()` to append domain details (`expiryDate` or `warrantyMonths`), while `SmartPhone` extends `ElectronicItem` and calls `parent::describe()` to add `storageGb`.

### Output

```text
Fresh Milk 1L (FD-002) - GHS 28.00 | Expires: 2026-12-01
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-15
Campus Laptop (EL-101) - GHS 4500.00 | Warranty: 12 months
Pixel 9a (EL-205) - GHS 3800.00 | Warranty: 24 months | Storage: 256GB
Expired food isExpired: yes
Valid food isExpired: no
After 10% discount: Pixel 9a (EL-205) - GHS 3420.00 | Warranty: 24 months | Storage: 256GB
SmartPhone instanceof Product: yes
SmartPhone instanceof ElectronicItem: yes
get_parent_class(SmartPhone): ElectronicItem
get_parent_class(ElectronicItem): Product
```

## Question 3: Polymorphism (`q3-polymorphism`)

### Design Notes

- **Polymorphic dispatch:** `checkout(PaymentMethod $method, float $amount)` relies solely on `$method->getName()` and `$method->getFee($amount)` without `if`, `switch`, or `instanceof`, so PHP resolves the active payment class at runtime.
- **Open/closed extension:** Supporting a new payment type like `GiftVoucher` only requires adding a new class implementing `PaymentMethod` (and a test case in `index.php`); `PaymentMethod`, `Network`, existing payment classes, and `checkout()` stay untouched.

### Output

```text
Amount: GHS 200.00 | Method: Mobile Money (MTN - 0244123456) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 8842 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid mobile money error: Phone number must be 10 digits starting with 0.
```

## Question 4: Abstraction (`q4-abstraction`)

### Design Notes

- **Template method (`final export()` vs. abstract steps):** `export()` is `final` to lock the export workflow (header → rows → footer) so subclasses cannot alter the execution order. `formatHeader()` and `formatRow()` are `abstract` to force each exporter to define its own layout.
- **Interface vs. Abstract Class vs. Trait:**
  - `Exportable` (interface) defines the public contract (`export()` and `getFileExtension()`) for anything that can be exported, including `saveReport()`.
  - `ReportExporter` (abstract class) holds shared state (`$title`, `$date`), implements `Exportable`, provides the template method and default footer, and prevents direct instantiation.
  - `Timestampable` (trait) supplies the reusable `stamp()` helper horizontally without forcing inheritance chains.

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

## AI Usage

Used an AI assistant for design guidance, PhpStorm checks, and README formatting; all code were done manually and exports were verified via CLI.
