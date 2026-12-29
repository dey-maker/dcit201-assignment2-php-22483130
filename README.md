// David Ackom Hayford | 22483130 | https://github.com/dey-maker/dcit201-assignment2-php-22483130
How to Run Each Question

Ensure PHP 8.1 or higher is installed (php -v), then open a terminal in the root project directory and run each question from its folder:
bash
 Question 1: Encapsulation
cd q1-encapsulation
php index.php

 Question 2: Inheritance
cd ../q2-inheritance
php index.php

Question 3: Polymorphism
cd ../q3-polymorphism
php index.php

 Question 4: Abstraction
cd ../q4-abstraction
php index.php

=== Question 1: Student Academic Record ===

Student: Kwame Mensah (ID: 22483130)

Adding DCIT 201 (84.5): Added
Adding DCIT 203 (72.0): Added
Adding MATH 223 (61.5): Added

Adding score > 100 (DCIT 205, 105): Rejected
Adding duplicate course (DCIT 201, 90): Rejected
Adding badly formatted code (dcit201, 80): Rejected

Courses Recorded: 3
Average Score: 72.67
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for STAT 201 (unregistered): N/A

Empty name caught: Student name cannot be empty.
Private $scores access caught: Cannot access private property StudentRecord::$scores
Readonly $studentId modification caught: Cannot modify readonly property StudentRecord::$studentId

=== Question 2: Campus Shop Products ===

Ideal Milk 170g (FD-001) - GHS 18.50 | Expires: 2026-12-10
Jasmine Rice 5kg (FD-002) - GHS 120.00 | Expires: 2027-06-15
Binatone Electric Kettle (EL-101) - GHS 250.00 | Warranty: 12 months
Samsung Galaxy A55 (SP-201) - GHS 4500.00 | Warranty: 24 months | Storage: 256GB

Is FD-001 expired on 2026-12-28? Yes
Is FD-002 expired on 2026-12-28? No

After 10% discount:
Samsung Galaxy A55 (SP-201) - GHS 4050.00 | Warranty: 24 months | Storage: 256GB

Is $phone an instance of Product? Yes
Direct parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product

=== Question 3: Checkout Payment Methods ===

Method: MTN Mobile Money (0244123456)       | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Method: Card (**** 0366)                    | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Method: Cash                                | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Method: Bank Transfer (GCB Bank)            | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees across all methods: GHS 10.50

Invalid MobileMoney caught: Phone number must be 10 digits starting with 0.

=== Question 4: Report Exporters ===

--- CSV Export ---
Student ID,Name,Lab 1,Lab 2
22483130,Kwame Mensah,85,90
22483131,Ama Serwaa,78,82
22483132,Kofi Boateng,91,88
Total records: 3 | Generated on 2026-12-28

--- Markdown Export ---
# DCIT 201 Lab Scores

| Student ID | Name | Lab 1 | Lab 2 |
| --- | --- | --- | --- |
| 22483130 | Kwame Mensah | 85 | 90 |
| 22483131 | Ama Serwaa | 78 | 82 |
| 22483132 | Kofi Boateng | 91 | 88 |

*Total records: 3 | Generated on 2026-12-28*

Saved CSV report to: output/lab_scores.csv
Saved Markdown report to: output/lab_scores.md

Abstract class instantiation caught: Cannot instantiate abstract class ReportExporter


Conceptual Questions

Question 1: Encapsulation
Difference between private and readonly, and why studentId is public readonly while scores is private:
private vs. readonly:private controls visibility—only methods inside StudentRecord can read or modify the property. readonly controls mutability—once assigned in the constructor, the value can never be overwritten again, even by methods inside the same class.
Why studentID is public readonly: A student's ID needs to be read freely by external code (such as transcripts or grade reports) without needing a getter, while remaining strictly immutable after creation.
 Why scores is private: Course scores need to be added dynamically over time as assessments are graded, and every addition must pass validation rules (valid course code format, 0–100 score range, and no duplicate courses). Making scores private forces all updates to go through addScore().


Question 2: Inheritance
Why SmartPhone can use this->name but not this->sku:
In Product, name is declared protected, which grants direct access to Product and all of its subclasses (ElectronicItem and SmartPhone). In contrast, sku is declared private, making it visible exclusively within Product itself; subclasses must call $this->getSku() to read it.

Intentional Override Error on getSku() in FoodItem:
text
Fatal error: Cannot override final method Product::getSku() in C:\Users\HP\Documents\dcit201-assignment2-php-22483130\q2-inheritance\FoodItem.php on line 30
Explanation: getSku() is marked final in Product. Declaring a method final locks its implementation so no child class can override or alter how a product's SKU is retrieved, causing PHP to reject the script at compile time with a fatal error.



Question 3: Polymorphism
How checkout() gives a different result for each object although its code never changes:
checkout() type-hints its parameter against the PaymentMethod interface rather than any concrete class. Through runtime polymorphism (dynamic dispatch), PHP checks the actual object passed into method at runtime and executes that specific class's implementation of getName() and getFee().

What to add and what not to change to support a new payment type (e.g., a gift voucher):
What to add:Create a new GiftVoucher class that implements PaymentMethod and provides its own getName() and getFee(float $amount)` methods.
What not to change: You do not need to modify PaymentMethod, any existing payment class (MobileMoney, CardPayment, CashPayment, BankTransfer), or the checkout() function itself.


Question 4: Abstraction
Why export() is final while formatHeader() and formatRow() are abstract:
This follows the Template Method design pattern. export() is final  to lock the high-level export workflow (header, rows, footer) so subclasses cannot alter or break the sequence. formatHeader() and formatRow() are abstract because each output format (CSV vs. Markdown) formats columns and rows differently, requiring each subclass to provide its own formatting implementation.

Comparing the roles of the interface, abstract class, and trait:
Exportable (Interface): Defines the public contract (export() and getFileExtension()) that external consumers like saveReport() depend on, independent of internal implementation details.
ReportExporter (Abstract Class): Holds shared state ($title, $date), enforces the invariant export() algorithm, and provides shared footer formatting while leaving format-specific steps abstract for subclasses.
Timestampable (Trait):Provides horizontal code reuse by supplying the stamp() helper method to ReportExporter without consuming single-inheritance limits.
AI usage
I used Google Gemini to explain conceptual answers and errors during the coding section
