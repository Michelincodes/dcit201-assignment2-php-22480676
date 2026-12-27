# DCIT 201 – Assignment 2
## Object-Oriented Programming Principles in PHP

### Student Information

- **Name:** Michelle Mensah
- **Student ID:** 22480676
- **Course:** DCIT 201 – Programming I
- **Semester:** First Semester, 2026/2027 Academic Year
- **GitHub Repository:** https://github.com/Michelincodes/dcit201-assignment2-php-22480676

---

## Project Description

This assignment demonstrates the four principles of Object-Oriented Programming (OOP) using PHP:

1. Encapsulation
2. Inheritance
3. Polymorphism
4. Abstraction

Each question is contained in a separate folder.

## Requirements

- PHP 8.4 or later
- Git
- Visual Studio Code or another PHP-compatible editor

## Project Structure

```text
dcit201-assignment2-php-22480676/
│
├── q1-encapsulation/
│   ├── StudentRecord.php
│   └── index.php
│
├── q2-inheritance/
│   ├── Product.php
│   ├── FoodItem.php
│   ├── ElectronicItem.php
│   ├── SmartPhone.php
│   └── index.php
│
├── q3-polymorphism/
│   ├── Network.php
│   ├── PaymentMethod.php
│   ├── MobileMoney.php
│   ├── CardPayment.php
│   ├── CashPayment.php
│   ├── BankTransfer.php
│   └── index.php
│
├── q4-abstraction/
│   ├── Exportable.php
│   ├── Timestampable.php
│   ├── ReportExporter.php
│   ├── CsvExporter.php
│   ├── MarkdownExporter.php
│   ├── index.php
│   └── output/
│       ├── student-scores.csv
│       └── student-scores.md
│
└── README.md
```

---

# QUESTION 1: ENCAPSULATION

### Student Academic Record

The first question implements a StudentRecord class that protects student information and academic scores.

The class supports:
- Student ID validation.
- Name validation.
- Adding course scores.
- Preventing duplicate courses.
- Calculating average scores.
- Assigning grades using a match expression.

### How to run

```bash
php q1-encapsulation/index.php
```

### Program Output

```text
STUDENT ACADEMIC RECORD
========================
Student ID: 22480676
Student Name: Michelle Mensah

ADDING SCORES
bool(true)
bool(true)
bool(true)

TESTING INVALID INPUTS
Score above 100: bool(false)
Duplicate course: bool(false)
Bad course code: bool(false)

ACADEMIC RESULTS
Course count: 3
Average: 76
DCIT 201 Grade: A
MATH 223 Grade: B+
STAT 211 Grade: C
Missing course Grade: N/A

TESTING EMPTY NAME
Error: Name cannot be empty.

TESTING PRIVATE SCORES
Error: Scores cannot be accessed externally.

TESTING READONLY STUDENT ID
Error: Student ID cannot be changed.

TESTING INVALID STUDENT ID
Error: Student ID must contain exactly 8 digits.
```

### In Your README: Private vs Readonly

Private and readonly serve different purposes in PHP.

A private property can only be accessed directly within the class where it is declared. This protects the property from being accessed or modified directly from outside the class.

A readonly property can be read from outside the class if it is public, but it cannot be reassigned after initialisation.

The studentId property is public readonly because the student ID needs to be visible but must not change after the record is created.

The scores property is private because scores should only be added through the addScore() method, which validates the course code, score and duplicate entries before storing them.

---

# QUESTION 2: INHERITANCE

### Campus Shop Products

This question implements a product management system using inheritance.

The classes include:

- Product
- FoodItem
- ElectronicItem
- SmartPhone

FoodItem and ElectronicItem inherit from Product, while SmartPhone inherits from ElectronicItem.

The system demonstrates code reuse, constructor inheritance, method overriding and inheritance relationships.

### How to run

```bash
php q2-inheritance/index.php
```

### Program Output

```text
CAMPUS SHOP PRODUCTS
====================

PRODUCT SUMMARIES
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2020-01-01
Peak Milk (FD-002) - GHS 45.00 | Expiry Date: 2099-12-31
Wireless Mouse (EL-001) - GHS 85.00 | Warranty: 12 months
Samsung Galaxy A55 (EL-002) - GHS 2,500.00 | Warranty: 24 months | Storage: 256 GB

EXPIRY CHECKS
Rice expired: bool(true)
Milk expired: bool(false)

SMARTPHONE DISCOUNT
Before discount: Samsung Galaxy A55 (EL-002) - GHS 2,500.00 | Warranty: 24 months | Storage: 256 GB
After 10% discount: Samsung Galaxy A55 (EL-002) - GHS 2,250.00 | Warranty: 24 months | Storage: 256 GB

INHERITANCE TESTS
Is SmartPhone a Product? bool(true)
Is SmartPhone an ElectronicItem? bool(true)
SmartPhone's direct parent: ElectronicItem
ElectronicItem's parent: Product
```

### In Your README: Protected vs Private

The name property in Product is protected. This means it can be accessed within Product and its subclasses.

The SKU property is private. This means it can only be accessed directly inside Product.

SmartPhone can access `$this->name` because name is protected.

However, SmartPhone cannot directly access `$this->sku` because SKU is private in Product.

The getSku() method allows subclasses to retrieve the SKU without directly accessing the private property.

### Final Method Demonstration

An attempt to override getSku() in FoodItem produces a PHP fatal error because getSku() is declared final in Product.

Expected error:

```text
Fatal error: Cannot override final method Product::getSku()
```

This demonstrates that final methods cannot be overridden by child classes.

### Note on getSummary()

The assignment brief describes getSummary() as final but also requires subclasses to override it to add expiry dates and warranty information.

These requirements conflict because PHP does not permit a final method to be overridden.

The implementation allows getSummary() to be overridden to satisfy the required subclass summary functionality. The getSku() and getPrice() methods remain final.

---

# QUESTION 3: POLYMORPHISM

### Checkout Payment Methods

This question implements an online checkout system that accepts four payment methods:

1. Mobile Money
2. Card Payment
3. Cash Payment
4. Bank Transfer

The PaymentMethod interface establishes the methods that each payment class must implement.

### How to run

```bash
php q3-polymorphism/index.php
```

### Program Output

```text
ONLINE CHECKOUT SYSTEM
======================

Payment Method: MTN Mobile Money (0241234567)
Amount: GHS 200.00
Fee: GHS 2.00
Total: GHS 202.00
----------------------
Payment Method: Card ending in 3456
Amount: GHS 200.00
Fee: GHS 5.00
Total: GHS 205.00
----------------------
Payment Method: Cash
Amount: GHS 200.00
Fee: GHS 0.00
Total: GHS 200.00
----------------------
Payment Method: Bank Transfer (GCB Bank)
Amount: GHS 200.00
Fee: GHS 3.50
Total: GHS 203.50
----------------------

TOTAL FEES: GHS 10.50

INVALID MOBILE MONEY TEST
Error: Phone number must contain 10 digits starting with 0.
```

### In Your README: How Polymorphism Works

Polymorphism allows different classes to be treated through a common interface.

In this assignment, MobileMoney, CardPayment, CashPayment and BankTransfer all implement the PaymentMethod interface.

The checkout() function accepts a PaymentMethod object and calls getName() and getFee() without checking the actual class of the object.

Each payment class provides its own implementation of these methods.

Therefore, the same checkout() function produces different results depending on the payment object supplied to it.

### Supporting a New Payment Method

To add a new payment method, such as GiftVoucher, I would create a new GiftVoucher class that implements PaymentMethod.

The new class would implement getName() and getFee().

The existing checkout() function would not need to change because it already accepts objects implementing the PaymentMethod interface.

---

# QUESTION 4: ABSTRACTION

### Report Exporters

This question implements a report exporting system that produces CSV and Markdown reports.

The solution uses:

- Exportable interface
- Timestampable trait
- ReportExporter abstract class
- CsvExporter class
- MarkdownExporter class

### How to run

```bash
php q4-abstraction/index.php
```

### Program Output

```text
CSV REPORT
==========
Name,Student ID,Score
Ama,22480676,85
Kojo,22480677,72
Abena,22480678,90

Generated on 2026-12-27 22:31:20
Total records: 3

MARKDOWN REPORT
===============
# Student Lab Scores

| Name | Student ID | Score |
| --- | --- | --- |
| Ama | 22480676 | 85 |
| Kojo | 22480677 | 72 |
| Abena | 22480678 | 90 |

Generated on 2026-12-27 22:31:20
Total records: 3

SAVING REPORTS
CSV saved to: output/student-scores.csv
Markdown saved to: output/student-scores.md

ABSTRACT CLASS TEST
Error: ReportExporter cannot be instantiated.
```

### In Your README: Why Is export() Final?

The export() method is final because the general exporting process should remain the same for all exporters.

It builds the header, processes each row and generates the footer.

Making it final prevents subclasses from changing this common process.

### Why Are formatHeader() and formatRow() Abstract?

These methods are abstract because different exporters need different formatting.

CsvExporter uses commas to separate values.

MarkdownExporter uses Markdown headings and table formatting.

The subclasses must provide their own implementations of these methods.

### Interface vs Abstract Class vs Trait

An interface establishes a contract that implementing classes must follow.

The Exportable interface requires classes to implement export() and getFileExtension().

An abstract class provides a common foundation for related classes. ReportExporter implements Exportable, stores the report title and date, provides the common export process and requires subclasses to implement the formatting methods.

A trait provides reusable methods that can be included in classes without inheritance.

The Timestampable trait provides the stamp() method, which generates the report timestamp.

---

# AI TOOL DECLARATION

I used ChatGPT as an AI assistance tool during this assignment.

It was used to help explain PHP concepts, understand the assignment requirements, assist with code implementation, identify errors, debug the programs and understand the output.

I reviewed and tested the programs using PHP 8.4.29.

---

## Conclusion

This assignment demonstrates the four fundamental Object-Oriented Programming principles in PHP.

The four programs were executed and tested from the command line.