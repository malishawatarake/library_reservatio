# FutureLib: AI-Powered Library Seat Reservation System

FutureLib is a modern, full-stack resource management web application that eliminates manual booking inefficiencies, prevents double-bookings, and leverages logic-programming AI to intelligently recommend library study spaces based on student preferences.

The system features a decoupled, client-server architecture combining a responsive web interface with a relational database and a standalone knowledge-based expert engine.

---

## 🚀 System Architecture & Core Technology Stack

FutureLib is built across three core architectural layers, ensuring strict data integrity and real-time reasoning capabilities:

* **Front-End User Experience (UI):** Built using **HTML5** and **CSS3** with a futuristic layout. It includes a dynamic, interactive visual seat grid and a native **JavaScript** countdown session timer to manage user windows in real-time.
* **Back-End Application Logic:** Powered by **PHP 8.x** running on an **Apache Server (via XAMPP)**. PHP serves as the primary gatekeeper, orchestrating role-based security, state sessions (`session_start()`), administrative command workflows, and data processing.
* **AI Inference Engine (The Brains):** Utilizing **SWI-Prolog**. Instead of traditional, hard-coded conditional branches, the system offloads resource-matching logic to a declarative logic programming environment.
* **Database Management Tier:** Supported by a **MySQL Relational Database**, managing schema records for users, physical seat assets, and live configuration limits.

---

## 🛠️ The Architectural Bridge: How It Works

Because logic programming engines (Prolog) and relational databases (MySQL) speak fundamentally different languages, this project utilizes a custom-engineered backend script acting as a live data translator.



### The Data Life Cycle:
1. **Administrative Creation:** An administrator deploys a seating asset via the command dashboard, designating its properties (e.g., *Quiet Zone, Social Zone, Near Window, Power Outlets*). This state change is instantly written into the MySQL `SEAT` table.
2. **Dynamic Serialization:** When a query is initiated, the backend script reads the raw relational records from MySQL and dynamically serializes them into declarative Prolog facts.
3. **The Logic Notepad (`dynamic_rules.pl`):** These freshly generated facts are compiled and appended in real-time to a local file called `dynamic_rules.pl`. This file serves as the active snapshot of the library's physical layout.
4. **Heuristic Evaluation:** When a student requests a seat matching specific environmental preferences, the system commands the SWI-Prolog inference engine to cross-examine `dynamic_rules.pl` via **Pattern Matching** and **Automatic Backtracking**, instantly returning the mathematically ideal seat ID back to the web portal.

---

## 🔒 Security & Data Integrity Features

* **Defense-In-Depth Account Control:** To eliminate seat-hoarding and ghost bookings, user identity validation is enforced at both the application layer (PHP active sessions restrict accounts to one lease at a time) and the storage layer.
* **Relational Constraints:** A strict **MySQL Unique Constraint** is embedded directly into the `student_code` schema column. This structural barrier makes it architecturally impossible for duplicate identities to hijack multiple physical units simultaneously.

---

## 💻 Database Initialization & Reset Protocols

To deploy this environment from a clean state or clear data logs generated during testing phases, execute the following SQL sequences within your database management panel (`phpMyAdmin`):

### Clear Logs and Reset Primaries
This protocol clears active transaction records and rewires the table's auto-increment counter back to its initial seed value, ensuring fresh seat deployments begin perfectly at Unit #1:

```sql
-- Step 1: Safely empty the child table first to avoid foreign key constraints
DELETE FROM RESERVATION;

-- Step 2: Empty the parent seat asset table
DELETE FROM SEAT;

-- Step 3: Reset the table's internal counter seed back to 1
ALTER TABLE SEAT AUTO_INCREMENT = 1;
