## Question 1: Encapsulation (`q1-encapsulation`)

### Design Notes
* **`private` vs `readonly`:** `private` blocks both reading and writing outside `StudentRecord`, protecting `$scores` from direct access. `readonly` (paired with `public`) lets callers read `$studentId` but prevents reassigning it after construction.
* **Validation vs runtime errors:** Invalid inputs like a blank name throw `InvalidArgumentException`, while bypassing encapsulation (`$student->scores`) or mutating a `readonly` property (`$student->studentId`) triggers PHP `Error` exceptions caught in `index.php`.

### CLI Output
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

### AI Usage
 AI was only used to explain PHP 8.x error messages, verify CLI/PowerShell commands, and format these documentation notes.All code was written manually.