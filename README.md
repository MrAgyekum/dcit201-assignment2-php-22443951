# DCIT 201 Assignment 2: OOP Principles in PHP
Name: Agyekum Ohene Daniel

Student ID: 22443951

Repository: https://github.com/MrAgyekum/dcit201-assignment2-php-22443951



## Question 1: Encapsulation

### How to run


cd q1-encapsulation
php index.php
```

### Output


Record: 22443951 - Ama Mensah
Average with no scores: 0
Add DCIT 201 = 85: true
Add DCIT 203 = 72.5: true
Add MATH 223 = 44: true
Add DCIT 205 = 101: false
Add DCIT 201 again: false
Add dcit201 (bad format): false
Courses: 3
Score for DCIT 201: 85
Average: 67.17
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for MATH 223: F
Grade for STAT 111: N/A
Caught: Name cannot be empty
Caught: Student ID must be exactly 8 digits
Caught: Cannot access private property StudentRecord::$scores
Caught: Cannot modify readonly property StudentRecord::$studentId
```

### In your README

`private` controls **who** can access a property: only code inside the class. `readonly` controls **how often** it can be written: once, after which it cannot be changed.

`$studentId` is `public` so other code can read it, and `readonly` so nobody can change it. `$scores` is `private` because it may only change through `addScore()`, which checks the course code, the score range and duplicates. It cannot be `readonly` because scores are added after the record is created.

## Question 2: Inheritance

### How to run

cd q2-inheritance
php index.php
```

### Output


Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-12-01
Electric Kettle (EL-001) - GHS 180.00 | Warranty: 12 months
Galaxy A15 (PH-001) - GHS 2000.00 | Warranty: 24 months | Storage: 128GB
FD-001 expired? No
FD-002 expired? Yes
After 10% discount:
Galaxy A15 (PH-001) - GHS 1800.00 | Warranty: 24 months | Storage: 128GB
New price: GHS 1800.00
SmartPhone instanceof Product: true
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product


### In your README

SmartPhone` can use `$this->name` because `$name` is `protected`, which subclasses may access. `$sku` is `private` to `Product`, so only code written in Product` can use it. `SmartPhone` can still read it through `getSku()`.

Error from overriding `getSku()` in `FoodItem`:


PHP Fatal error:  Cannot override final method Product::getSku() in FoodItem.php on line 25


getSku()` is declared `final` in `Product`, so no subclass is allowed to replace it.

## Question 3: Polymorphism

### How to run


cd q3-polymorphism
php index.php
```

### Output


Amount: GHS 200.00 | Method: MTN Mobile Money | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0
```

### In your README

`checkout()` only relies on the `PaymentMethod` interface. It calls `getName()` and `getFee()`, and PHP runs the version belonging to the actual object passed in. Each class answers differently, so the result changes while `checkout()` stays the same.

To support a gift voucher, I would add one class, such as `GiftVoucher implements PaymentMethod`, with its own `getName()` and `getFee()`. I would not need to change `checkout()`, the interface or the other payment classes.

## Question 4: Abstraction

### How to run


cd q4-abstraction
php index.php
```

### Output


ID,Name,Score
22000001,Ama Mensah,85
22000002,Kofi Boateng,72
22000003,Efua Arthur,64
Records: 3 | Generated on 2026-12-28

Saved: output/lab-scores.csv

# Lab Scores

| ID | Name | Score |
| --- | --- | --- |
| 22000001 | Ama Mensah | 85 |
| 22000002 | Kofi Boateng | 72 |
| 22000003 | Efua Arthur | 64 |

Records: 3 | Generated on 2026-12-28

Saved: output/lab-scores.md

Caught: Cannot instantiate abstract class ReportExporter


### In your README

`export()` is `final` because the steps (header, rows, footer) must be the same for every report. `formatHeader()` and `formatRow()` are `abstract` because each format does them differently, so every subclass must supply its own.

- The **interface** `Exportable` says what an exporter can do. `saveReport()` depends only on this.
- The **abstract class** `ReportExporter` holds the shared data and the shared export steps, and cannot be instantiated.
- The **trait** `Timestampable` is a reusable piece of code (`stamp()`) that any class can use, whether or not it is related to reports.
