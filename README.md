### Refactor Order Processing Module
Refactored the Order Processing module to improve code readability, maintainability, and adherence to SOLID principles and clean code practices.

**Changes made:**

- Extracted responsibilities into separate classes, keeping `OrderProcessor` as an orchestrator responsible for coordinating order processing, price calculation, and email notifications.
- Extracted invoice generation into a dedicated `OrderInvoice` class.
- Replaced arrays with dedicated objects for managing orders and logs.
- Replaced magic numbers with named constants.
- Renamed unclear variables and methods with more descriptive names.
- Replaced repeated conditional statements with Enums for handling fixed types using the **Replace Type Code with Class** refactoring technique.
- Applied the **Replace Type Code with Strategy** technique to handle different business logic, such as discount calculation based on customer type.
- Extracted shipping price calculation into a separate class.
- Replaced numeric error return values (`-1`, `-2`) with Exceptions for better error handling.
- Changed methods that are only used internally within their classes to `private` to improve encapsulation.
**Goal:**

Improve separation of concerns, reduce coupling, eliminate code duplication, and make the module easier to extend, test, and maintain.
