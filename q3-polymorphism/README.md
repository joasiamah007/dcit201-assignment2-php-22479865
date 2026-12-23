## Question 3: Polymorphism (`q3-polymorphism`)

### Design Notes
* **Polymorphic dispatch:** `checkout(PaymentMethod $method, float $amount)` relies solely on `$method->getName()` and `$method->getFee($amount)` without `if`, `switch`, or `instanceof`, so PHP resolves the active payment class at runtime.
* **Open/closed extension:** Supporting a new payment type like `GiftVoucher` only requires adding a new class implementing `PaymentMethod` (and a test case in `index.php`); `PaymentMethod`, `Network`, existing payment classes, and `checkout()` stay untouched.

### Output
```text
Amount: GHS 200.00 | Method: Mobile Money (MTN - 0244123456) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 8842 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Invalid mobile money error: Phone number must be 10 digits starting with 0.
```
### AI Usage
Used an AI assistant for design guidance, PhpStorm warning checks, and README formatting; all PHP code was reviewed and verified locally via CLI.