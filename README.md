# DCIT 201 Programming I - Assignment 2

**Name:** Steilove Ohene-sabi  
**Student ID:** 22469192  
**University:** University of Ghana, Department of Computer Science  
**Academic Year:** 2026/2027, First Semester  
**Repository:** https://github.com/osteilove-hub/dcit201-assignment2-php-22469192

This assignment covers encapsulation, inheritance, polymorphism and abstraction in PHP. Each question is in a separate folder and has an `index.php` test program.

## How to run

Use PHP 8.1 or newer. Open a terminal in the main repository folder. Run each question separately:

```powershell
cd q1-encapsulation
php index.php
cd ..
cd q2-inheritance
php index.php
cd ..
cd q3-polymorphism
php index.php
cd ..
cd q4-abstraction
php index.php
```

If `php` isn't on PATH, use the full path to your `php.exe` instead. On my computer, the command is:

```powershell
& "C:\Users\HP\Downloads\php-8.6.1-Win32-vs18-x64\php.exe" index.php
```

## Question 1: Encapsulation (Student Academic Record)

The `StudentRecord` class keeps course scores private. Scores are added through `addScore()`, which checks the course code, score range and duplicates.

**Private vs readonly:** `private` means the property cannot be accessed directly from outside its class. `readonly` means the property cannot be changed after it is initialized.

**Why is `$studentId` public and readonly?** The ID needs to be readable, but it should not be changed after creating the record.

**Why is `$scores` private?** Scores should only be added through `addScore()` so that invalid scores and duplicate courses are rejected.

### Test output

```text
===== STUDENT ACADEMIC RECORD TEST =====

Student ID: 22469192
Student Name: Steilove Ohene-sabi

1. Adding Valid Scores:
DCIT 201: Added
DCIT 202: Added
DCIT 203: Added

2. Score Above 100:
Rejected

3. Duplicate Course:
Rejected

4. Invalid Course Code:
Rejected

5. Average Score:
Average: 76.33

6. Course Grades:
DCIT 201: A
DCIT 202: B+
DCIT 203: C+
DCIT 999: N/A

7. Empty Name Test:
Caught error: Student name cannot be empty.

8. Private Scores Test:
Caught error: Cannot access private property StudentRecord::$scores

9. Readonly Student ID Test:
Caught error: Cannot modify readonly property StudentRecord::$studentId

===== FINAL RECORD DETAILS =====
Name: Steilove Ohene-sabi
Student ID: 22469192
Number of Courses: 3
Average Score: 76.33
```

## Question 2: Inheritance (Campus Shop Products)

The `Product` class contains the details shared by all products. `FoodItem`, `ElectronicItem` and `SmartPhone` inherit these details and add their own information.

**Why can `SmartPhone` access `$this->name` but not `$this->sku`?** `$name` is `protected`, so child classes can use it. `$sku` is `private` in `Product`, so child classes cannot access it directly. They can call `getSku()` instead.

### Attempt to override `getSku()`

For this test, add the following method temporarily inside `FoodItem`:

```php
public function getSku(): string
{
    return "CHANGED";
}
```

**PHP error from this test:**

```text
[PASTE YOUR ACTUAL ERROR HERE AFTER RUNNING THE TEST]
```

**Explanation:** `getSku()` is declared `final` in `Product`, so `FoodItem` cannot replace it with another version. The invalid method must be removed after recording the error.

### Test output

```text
===== CAMPUS SHOP PRODUCTS =====

1. Product Details:
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2027-05-10
Fresh Milk (FD-002) - GHS 25.00 | Expiry Date: 2026-12-20
HP Laptop (EL-001) - GHS 4,500.00 | Warranty: 12 months
Samsung Galaxy A15 (SP-001) - GHS 2,500.00 | Warranty: 12 months | Storage: 128GB

2. Expiry Date Tests:
Rice expired? No
Milk expired? Yes

3. Smartphone Discount:
Before discount: Samsung Galaxy A15 (SP-001) - GHS 2,500.00 | Warranty: 12 months | Storage: 128GB
After 10% discount: Samsung Galaxy A15 (SP-001) - GHS 2,250.00 | Warranty: 12 months | Storage: 128GB

4. Inheritance Tests:
Is SmartPhone a Product? Yes
SmartPhone's direct parent: ElectronicItem
```

## Question 3: Polymorphism (Checkout Payment Methods)

The `checkout()` function accepts any object that implements `PaymentMethod`. It calls `getName()` and `getFee()` on that object. Each payment class has its own fee, so the results are different even though `checkout()` stays the same.

**What if I wanted to add gift vouchers?** I would create a `GiftVoucher` class that implements `PaymentMethod` and defines `getName()` and `getFee()`. I could then use it in the payments array. I would not need to change `checkout()`.

### Test output

```text
===== CHECKOUT PAYMENT SYSTEM =====

Amount: GHS 200.00 | Method: Mobile Money (MTN) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card Payment (****5678) | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash Payment | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total Fees: GHS 10.50

===== INVALID PHONE NUMBER TEST =====
Error caught: Invalid mobile money phone number.
```

## Question 4: Abstraction (Report Exporters)

The report exporters follow the same steps: create a header, format the rows and add a footer. The CSV and Markdown exporters use different formatting.

**Why is `export()` final?** Every exporter should follow the same main process. Making `export()` final stops child classes from changing those steps.

**Why are `formatHeader()` and `formatRow()` abstract?** CSV and Markdown format their data differently, so each exporter needs to provide its own methods.

**Interface, abstract class and trait:**

- `Exportable` is an **interface** that lists the methods exporters must provide.
- `ReportExporter` is an **abstract class** that contains the shared exporting process.
- `Timestampable` is a **trait** that provides the reusable `stamp()` method.

The test also tries to create a `ReportExporter` directly. PHP rejects it because it is an abstract class, and the error is caught.

### Test output

```text
===== CSV EXPORT =====
Name,Course,Score
Ama Mensah,DCIT 201,85
Kofi Asante,DCIT 201,75
Abena Owusu,DCIT 201,90
Records: 3 | Generated on 2026-12-27

===== MARKDOWN EXPORT =====
# Student Scores

| Name | Course | Score |
| --- | --- | --- |
| Ama Mensah | DCIT 201 | 85 |
| Kofi Asante | DCIT 201 | 75 |
| Abena Owusu | DCIT 201 | 90 |
Records: 3 | Generated on 2026-12-27

===== SAVED FILES =====
output/student_scores.csv
output/student_scores.md

===== ABSTRACT CLASS TEST =====
Error caught: Cannot instantiate abstract class ReportExporter
```

### Generated files

The program saves these two files, which must also be committed to GitHub:

```text
q4-abstraction/output/student_scores.csv
q4-abstraction/output/student_scores.md
```
