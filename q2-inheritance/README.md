## Question 2: Inheritance (`q2-inheritance`)
## Output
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
`SmartPhone` can use `$this->name` because it is `protected` on `Product`, so subclasses inherit access. It cannot use `$this->sku` because it is `private` to `Product`; use `getSku()` instead.

Overriding `getSku()` in `FoodItem` gives:

```text
Fatal error: Cannot override final method Product::getSku() in ...\q2-inheritance\FoodItem.php on line ...