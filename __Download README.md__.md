# DCIT 201 Programming I - Assignment 2

**Name:** Steilove Ohene-sabi  
**Student ID:** 22469192  
**University:** University of Ghana, Department of Computer Science  
**Academic year:** 2026/2027, First Semester  
**Repository:** https://github.com/osteilove-hub/dcit201-assignment2-php-22469192

This assignment covers the four OOP principles in PHP: encapsulation, inheritance, polymorphism and abstraction. Each question has its own folder and `index.php` test file.

## How to run

Use PHP 8.1 or newer. Open a terminal in the repository's main folder. Run each question separately:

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

If PHP is not in PATH on Windows, use `C:\php\php.exe index.php` instead of `php index.php` (if PHP was extracted to `C:\php`).

## Question 1: Encapsulation (Student Academic Record)

`StudentRecord` keeps the course scores private. New scores must go through `addScore()`, which checks the course code, score range and duplicates.

**Private vs readonly:** `private` controls who can access a property. `readonly` prevents changing a property after it has been initialized.

**Why is `$studentId` public and readonly?** Other code needs to read the student's ID, but the ID should not change once the record is created.

**Why is `$scores` private?** Other code should not add or change scores without going through the validation in `addScore()`.

### Test output

```text
[Paste the actual output from q1-encapsulation/index.php here]
```

## Question 2: Inheritance (Campus Shop Products)

`Product` stores the common product details. `FoodItem`, `ElectronicItem` and `SmartPhone` add their own details while reusing the parent methods.

**Why can `SmartPhone` use `$this->name` but not `$this->sku`?** `$name` is `protected`, so child classes can access it. `$sku` is `private` in `Product`, so child classes must use `getSku()` instead.

### Trying to override `getSku()`

This method can be temporarily added inside `FoodItem`:

```php
public function getSku(): string
{
    return "CHANGED";
}
```

**Actual PHP error:**

```text
[Paste the error from running the invalid override here]
```

`getSku()` is declared `final` in `Product`, so a child class cannot override it. Remove the invalid method after testing.

### Test output

```text
[Paste the actual output from q2-inheritance/index.php here]
```

## Question 3: Polymorphism (Checkout Payment Methods)

The `checkout()` function takes a `PaymentMethod` object and calls its `getName()` and `getFee()` methods. Mobile money, card, cash and bank transfer each calculate fees differently, so the output changes depending on the object passed in. `checkout()` itself does not need to check the payment type.

**What if I add gift vouchers?** I would create a `GiftVoucher` class that implements `PaymentMethod` and provides `getName()` and `getFee()`. I could then add a gift voucher object to the test array. I would **not** need to change the `checkout()` function.

### Test output

```text
[Paste the actual output from q3-polymorphism/index.php here]
```

## Question 4: Abstraction (Report Exporters)

Both exporters follow the same steps: make a header, format the rows and add a footer. They just use different formats.

**Why is `export()` final?** It keeps the main export steps the same for every exporter. Child classes cannot replace that process.

**Why are `formatHeader()` and `formatRow()` abstract?** CSV and Markdown need different formatting, so each child class must provide its own version.

**Interface, abstract class and trait:**

- `Exportable` is an **interface** that says what methods an exporter must have.
- `ReportExporter` is an **abstract class** that shares the main export code and leaves the formatting to its children.
- `Timestampable` is a **trait** that provides the reusable `stamp()` method.

The test also tries to create a `ReportExporter` directly inside a `try/catch`. Because it is abstract, PHP rejects that attempt.

### Test output

```text
[Paste the actual output from q4-abstraction/index.php here]
```

### Generated report files

Running Question 4 should create these files. Both must be committed to GitHub:

```text
q4-abstraction/output/student_scores.csv
q4-abstraction/output/student_scores.md
```

## Before submission

- Replace all output and error placeholders with the actual results from your computer.
- Check that every PHP file begins with `<?php` and `declare(strict_types=1);`, and has the required name, ID and question comment.
- Make at least five meaningful Git commits and push them.
- Check that the repository is public in a private browser window.
- Download the GitHub ZIP, check the README and all four folders, and submit it to Sakai.
