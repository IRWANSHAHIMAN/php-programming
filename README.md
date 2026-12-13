# 🐘 PHP Programming Notes

**DFP40443 — Full Stack Web Development | Chapter 2 (Part 1)**

Beginner-friendly Polytechnic revision notes with definitions, syntax, examples, expected outputs and tutorial solutions.

> **Study tip:** Understand the definition, memorize the syntax, then practise predicting the output.

## Table of Contents

| Topic | Section |
|---|---|
| Fundamentals | [1. Introduction](#1-introduction-to-php) · [2. Syntax](#2-basic-syntax) · [3. Variables](#3-variables-and-constants) |
| Operations | [4. Strings](#4-strings) · [5. Operators](#5-operators) |
| Programming logic | [6. Control structures](#6-control-structures) · [7. Loops](#7-loops) |
| Data and reuse | [8. Arrays](#8-arrays) · [9. Sorting](#9-array-sorting) · [10. Functions](#10-functions) |
| Web development | [11. Forms](#11-web-forms) · [12. Validation](#12-form-validation) |
| User state | [13. Cookies](#13-cookies) · [14. Sessions](#14-sessions) · [15. Login](#15-login-session) |
| Revision | [16. Tutorial solutions](#16-tutorial-solutions) · [17. Exam cheat sheet](#17-exam-cheat-sheet) · [18. Practice questions](#18-practice-questions) |

## 1. Introduction to PHP

PHP stands for **PHP: Hypertext Preprocessor**. It is a server-side scripting language used to create dynamic websites, process forms, perform calculations and manage user information.

```mermaid
flowchart LR
    A[Web browser] -->|HTTP request| B[Web server]
    B --> C[Execute PHP code]
    C -->|Generated response| A
```

**Remember:** HTML presents content; PHP processes information on the server.

### Run PHP using XAMPP (additional practical guide)

1. Start Apache in the XAMPP Control Panel.
2. Create a folder called `php-notes` inside `C:\xampp\htdocs` (default Windows installation).
3. Save a file called `index.php` in that folder.
4. Open `http://localhost/php-notes/index.php` in your browser.

## 2. Basic Syntax

```php
<?php
    echo "Hello World";
?>
```

**Output:** `Hello World`

- Start PHP code with `<?php`. The closing `?>` is optional in PHP-only files.
- Save PHP files with the `.php` extension.
- End most statements with a semicolon `;`.
- Use `echo` or `print` to display output.

### PHP inside HTML

```php
<html>
<body>
    <h1>My Website</h1>
    <?php echo "Welcome to PHP"; ?>
</body>
</html>
```

### Echo vs print

| echo | print |
|---|---|
| Displays output | Displays output |
| Can accept multiple arguments | Accepts one argument |
| Has no return value | Returns 1 |

### Comments

```php
// Single-line comment
# Another single-line comment
/* Multiple-line
   comment */
```

Comments explain code and are not executed. Most code examples below omit PHP tags for readability; add `<?php` when saving them in a PHP file.

## 3. Variables and Constants

A **variable** stores a value that can be reused and changed.

```php
$name = "Ahmad";
$age = 20;
$marks = 85.5;
echo $name;
```

**Output:** `Ahmad`

### Naming rules

| Valid | Invalid | Reason |
|---|---|---|
| `$name` | `name` | Must begin with `$` |
| `$studentName` | `$student name` | No spaces |
| `$_marks` | `$1marks` | Name cannot start with a digit |
| `$name1` | `$name@` | No ordinary special characters except underscore |

Variable names are case-sensitive: `$name` and `$Name` differ.

### Common data types (extra revision)

| Type | Meaning | Example |
|---|---|---|
| String | Text | `"Hello"` |
| Integer | Whole number | `20` |
| Float | Decimal number | `85.5` |
| Boolean | True or false | `true` |
| Array | Collection of values | `[1, 2, 3]` |
| NULL | No value | `null` |

### Constants

A **constant** is a value that cannot be changed during script execution.

```php
define("PI", 3.142);
echo PI;
```

**Output:** `3.142`

| Variable | Constant |
|---|---|
| Can change | Cannot change |
| Uses `$` | Does not use `$` |
| `$year = 2026;` | `define("YEAR", 2026);` |

## 4. Strings

A string is a sequence of characters enclosed in quotation marks.

```php
$name = "Ahmad";
echo "Hello $name"; // Hello Ahmad
echo 'Hello $name'; // Hello $name
```

| Double quotes | Single quotes |
|---|---|
| Interpolate variables | Do not interpolate variables |
| `"Hello $name"` → Hello Ahmad | `'Hello $name'` → Hello $name |

### Concatenation

Use the dot `.` to combine strings.

```php
$x = 5;
$y = 10;
echo $x + $y;       // 15
echo $x . $y;       // 510
echo "$x . $y";    // 5 . 10
echo "$x$y";       // 510
```

**Remember:** `+` adds; `.` joins. A dot inside a quoted string is ordinary text.

## 5. Operators

In `10 + 5`, `+` is the **operator**, `10` and `5` are **operands**, and the whole calculation is an **expression**.

### Arithmetic operators

| Operator | Meaning | Example | Result |
|---|---|---|---|
| `+` | Addition | `10 + 3` | 13 |
| `-` | Subtraction | `10 - 3` | 7 |
| `*` | Multiplication | `10 * 3` | 30 |
| `/` | Division | `10 / 2` | 5 |
| `%` | Modulus (remainder) | `10 % 3` | 1 |

### Assignment operators

Assume `$x = 10` before each example.

| Operator | Example | Result |
|---|---|---|
| `=` | `$x = 5` | 5 |
| `+=` | `$x += 5` | 15 |
| `-=` | `$x -= 5` | 5 |
| `*=` | `$x *= 5` | 50 |
| `/=` | `$x /= 5` | 2 |
| `%=` | `$x %= 3` | 1 |

### Comparison operators

| Operator | Meaning | Example | Result |
|---|---|---|---|
| `==` | Equal | `5 == 5` | true |
| `===` | Same value and type | `5 === "5"` | false |
| `!=` | Not equal | `5 != 3` | true |
| `>` | Greater than | `5 > 3` | true |
| `<` | Less than | `5 < 3` | false |
| `>=` | Greater than or equal | `5 >= 5` | true |
| `<=` | Less than or equal | `3 <= 5` | true |

### Logical and increment operators

| Operator | Meaning |
|---|---|
| `&&` | AND: both conditions true |
| `\|\|` | OR: at least one condition true |
| `!` | NOT: reverses condition |
| `++` | Increase by one |
| `--` | Decrease by one |

**Exam trap:** `=` assigns, `==` compares, `===` compares value and type.

## 6. Control Structures

Control structures determine the order in which instructions execute.

| Type | Purpose |
|---|---|
| Sequence | Run instructions in order |
| Selection | Make decisions |
| Looping | Repeat instructions |

### Sequence

```php
$price = 10;
$quantity = 5;
$total = $price * $quantity;
echo $total; // 50
```

### If

Executes code only when the condition is true.

```php
$marks = 80;
if ($marks >= 50) {
    echo "Pass";
}
```

**Output:** `Pass`

### If...else

```php
$num = 7;
if ($num % 2 == 0) {
    echo "Even";
} else {
    echo "Odd";
}
```

**Output:** `Odd`

### If...elseif...else (additional example)

```php
$marks = 75;
if ($marks >= 80) {
    echo "A";
} elseif ($marks >= 60) {
    echo "B";
} elseif ($marks >= 50) {
    echo "C";
} else {
    echo "Fail";
}
```

**Output:** `B` (illustrative grading thresholds, not an official grading scheme).

### Switch

Selects a matching case from several alternatives.

```php
$choice = 2;
switch ($choice) {
    case 1: echo "Add Data"; break;
    case 2: echo "View Data"; break;
    case 3: echo "Exit"; break;
    default: echo "Invalid choice";
}
```

**Output:** `View Data`

`break` exits the switch; `default` runs if no case matches.

## 7. Loops

A loop repeats a block of code.

### For loop

Usually used when the number of repetitions is known.

```php
for ($i = 1; $i <= 5; $i++) {
    echo $i . " ";
}
```

Initialization: `$i = 1`; condition: `$i <= 5`; update: `$i++`.

### While loop

Checks the condition before executing.

```php
$i = 1;
while ($i <= 5) {
    echo $i . " ";
    $i++;
}
```

### Do...while loop

Executes first, checks the condition afterwards.

```php
$i = 1;
do {
    echo $i . " ";
    $i++;
} while ($i <= 5);
```

All three examples output `1 2 3 4 5`.

| for | while | do...while |
|---|---|---|
| Usually known repetitions | Condition-controlled repetition | Must execute at least once |
| Checks first | Checks first | Checks last |
| Minimum 0 executions | Minimum 0 executions | Minimum 1 execution |

**Exam trap:** If `$i = 6` and the condition is `$i <= 5`, only do...while executes once. Remember the semicolon after its closing condition.

## 8. Arrays

An array stores multiple values in one variable. Each element has a key and a value.

### Indexed array

Uses numeric indexes; automatically assigned indexes normally begin at 0.

```php
$fruits = array("Apple", "Orange", "Mango");
echo $fruits[1]; // Orange
```

| Index | 0 | 1 | 2 |
|---|---|---|---|
| Value | Apple | Orange | Mango |

### Associative array

Uses named keys.

```php
$marks = array("Ahmad" => 80, "Ali" => 75, "Siti" => 90);
echo $marks["Siti"]; // 90
```

### Multidimensional array

Contains arrays inside another array.

```php
$students = array(
    array("Ahmad", 20, 80),
    array("Ali", 21, 75),
    array("Siti", 20, 90)
);
echo $students[1][0]; // Ali
```

| Row / Column | 0 | 1 | 2 |
|---|---|---|---|
| 0 | Ahmad | 20 | 80 |
| 1 | Ali | 21 | 75 |
| 2 | Siti | 20 | 90 |

### Foreach: accessing all elements

```php
foreach ($fruits as $fruit) {
    echo $fruit . "<br>";
}
```

Output: Apple, Orange and Mango on separate lines.

```php
foreach ($marks as $name => $value) {
    echo "$name: $value<br>";
}
```

Output:

```text
Ahmad: 80
Ali: 75
Siti: 90
```

**Remember:** Indexed = number; associative = named key; multidimensional = nested arrays.

## 9. Array Sorting

| Function | Sort by | Order | Preserves keys? |
|---|---|---|---|
| `sort()` | Value | Ascending | No |
| `rsort()` | Value | Descending | No |
| `asort()` | Value | Ascending | Yes |
| `arsort()` | Value | Descending | Yes |
| `ksort()` | Key | Ascending | Yes |
| `krsort()` | Key | Descending | Yes |

```php
$numbers = array(30, 10, 20);
sort($numbers);
echo implode(" ", $numbers); // 10 20 30
rsort($numbers);
echo implode(" ", $numbers); // 30 20 10
```

`implode()` joins array values into one string (extra helper).

```php
$prices = array("Banana" => 5, "Apple" => 8, "Mango" => 3);
asort($prices);
foreach ($prices as $fruit => $price) {
    echo "$fruit: $price<br>";
}
```

Output: Mango: 3, Banana: 5, Apple: 8 (one per line).

Using the same original array, the sorting orders are:

| Function | Order |
|---|---|
| `asort()` | Mango, Banana, Apple |
| `arsort()` | Apple, Banana, Mango |
| `ksort()` | Apple, Banana, Mango |
| `krsort()` | Mango, Banana, Apple |

**Remember:** `r` = reverse; `k` = key; `a` = preserve key association while sorting values.

## 10. Functions

A function is a reusable block of code that performs a specific task. It reduces repetition and improves readability.

### Without parameters

```php
function greeting() {
    echo "Hello";
}
greeting(); // Hello
```

### With parameters

```php
function square($a) {
    echo $a * $a;
}
square(5); // 25
square(7); // 49
```

### With return value

```php
function add($a, $b) {
    return $a + $b;
}
$total = add(14, 50);
echo $total; // 64
```

A **parameter** is a variable in the function definition; an **argument** is the actual value passed to it.

| echo | return |
|---|---|
| Displays output | Sends a result to the caller |
| Does not end the function | Ends execution of the function |

### Include and require

Both load another PHP file.

`function.php`:

```php
<?php
function calculateTotal($a, $b) {
    return $a + $b;
}
```

`main.php`:

```php
<?php
include("function.php");
echo calculateTotal(14, 50); // 64
```

| include() | require() |
|---|---|
| Warning when file cannot be loaded | Error when file cannot be loaded |
| Normally continues | Normally stops |

## 11. Web Forms

A web form collects user input and sends it to a server. The form's `action` selects the processing destination and `method` determines how data is submitted.

### Form widgets

| Widget | Purpose |
|---|---|
| Text box | Enter short text |
| Password | Mask entered characters |
| Radio button | Choose one option in a group |
| Checkbox | Choose multiple options |
| Combo box | Select from dropdown |
| Text area | Enter longer text |
| Submit | Send form data |
| Reset | Restore initial values |

### Complete HTML form (`form.html`)

```html
<form action="process.php" method="post">
    Name: <input type="text" name="username" maxlength="50" required><br>
    Password: <input type="password" name="password"><br>
    Gender:
    <input type="radio" name="gender" value="Male"> Male
    <input type="radio" name="gender" value="Female"> Female<br>
    Interests:
    <input type="checkbox" name="interests[]" value="Sport"> Sport
    <input type="checkbox" name="interests[]" value="Music"> Music<br>
    State:
    <select name="state">
        <option value="Pahang">Pahang</option>
        <option value="Johor">Johor</option>
    </select><br>
    Comment: <textarea name="comment" rows="5" cols="30"></textarea><br>
    <input type="submit" value="Submit">
    <input type="reset" value="Reset">
</form>
```

Radio buttons share a name; checkbox names ending in `[]` allow multiple selected values to be retrieved as an array.

### GET vs POST

| GET | POST |
|---|---|
| Data in URL query string | Data in request body |
| Visible in URL | Not displayed in URL |
| Uses `$_GET` | Uses `$_POST` |
| Search and filters | Form submissions |

GET example: `process.php?username=Ahmad`. POST does not itself encrypt data; use HTTPS for sensitive information.

### Retrieving form data (`process.php`)

```php
<?php
$name = $_POST["username"] ?? "";
echo "Hello " . htmlspecialchars($name, ENT_QUOTES, "UTF-8");
foreach ($_POST["interests"] ?? [] as $interest) {
    echo "<br>" . htmlspecialchars($interest, ENT_QUOTES, "UTF-8");
}
```

For GET, use `method="get"` in the form and `$_GET["username"]` in PHP. The HTML `name` must match the PHP array key. The `??` operator supplies a fallback for missing values. `htmlspecialchars()` helps display input safely in HTML.

## 12. Form Validation

Form validation checks user input against rules before processing or storing it, reducing errors and improving data quality.

| Function | Purpose |
|---|---|
| `isset()` | Checks whether a variable exists and is not null |
| `empty()` | Checks whether a value is empty or false-like |
| `trim()` | Removes surrounding whitespace |
| `is_numeric()` | Checks whether a value is numeric |
| `strlen()` | Returns string length in bytes |

```php
$name = trim($_POST["username"] ?? "");
if ($name === "") {
    echo "Name is required";
} else {
    echo "Valid input";
}
```

Always validate on the server; browser-side validation alone is insufficient.

## 13. Cookies

A cookie is a small piece of information stored in the user's browser. It can remember preferences across requests.

```mermaid
sequenceDiagram
    participant B as Browser
    participant S as Server
    B->>S: Request page
    S->>B: Response with Set-Cookie
    B->>B: Store cookie
    B->>S: Next matching request with cookie
```

### Create

```php
<?php
setcookie("user", "Ahmad", time() + 3600);
```

### Retrieve (on a subsequent request)

```php
<?php
if (isset($_COOKIE["user"])) {
    echo htmlspecialchars($_COOKIE["user"], ENT_QUOTES, "UTF-8");
}
```

### Delete

```php
<?php
setcookie("user", "", time() - 3600);
```

Use the same path/domain as when creating the cookie, if specified. Call `setcookie()` before sending page output.

| Expiry | Code |
|---|---|
| 1 minute | `time() + 60` |
| 1 hour | `time() + 3600` |
| 1 day | `time() + 86400` |
| 3 days | `time() + (3 * 86400)` |

Avoid sensitive data in cookies; validate cookie input; use appropriate Secure and HttpOnly flags.

## 14. Sessions

A session stores temporary user information on the server for use across multiple pages. The browser usually holds a session ID.

### Create

```php
<?php
session_start();
$_SESSION["username"] = "Ahmad";
```

### Retrieve

```php
<?php
session_start();
echo htmlspecialchars($_SESSION["username"] ?? "Guest", ENT_QUOTES, "UTF-8");
```

### Delete one session variable

```php
<?php
session_start();
unset($_SESSION["username"]);
```

### Destroy stored session data

```php
<?php
session_start();
$_SESSION = array();
session_destroy();
```

`session_destroy()` does not automatically delete the browser's session cookie.

### Cookies vs sessions

| Cookies | Sessions |
|---|---|
| Browser-side data | Server-side data |
| About 4 KB per cookie typically | Depends on server storage |
| Uses `setcookie()` | Uses `session_start()` |
| Uses `$_COOKIE` | Uses `$_SESSION` |
| Example: language preference | Example: login status |

## 15. Login Session

A login session maintains authentication across pages. The following is a classroom demonstration, not a production authentication system.

### `login.php`

```php
<?php
session_start();
$error = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $username = $_POST["username"] ?? "";
    $password = $_POST["password"] ?? "";
    if ($username === "azrul" && $password === "12345") {
        session_regenerate_id(true);
        $_SESSION["username"] = $username;
        header("Location: home.php");
        exit;
    }
    $error = "Invalid login credentials!";
}
?>
<form method="post">
    Username: <input type="text" name="username" required><br>
    Password: <input type="password" name="password" required><br>
    <input type="submit" value="Login">
</form>
<p><?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?></p>
```

### `home.php`

```php
<?php
session_start();
if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}
?>
<h2>Welcome, <?= htmlspecialchars($_SESSION["username"], ENT_QUOTES, "UTF-8") ?></h2>
<form action="logout.php" method="post">
    <button type="submit">Logout</button>
</form>
```

### `logout.php`

```php
<?php
session_start();
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit;
}
$_SESSION = [];
if (ini_get("session.use_cookies")) {
    $p = session_get_cookie_params();
    setcookie(session_name(), "", time() - 3600,
        $p["path"], $p["domain"], $p["secure"], $p["httponly"]);
}
session_destroy();
header("Location: login.php");
exit;
```

Test with username `azrul` and password `12345`. Incorrect credentials display an error; correct credentials redirect to the home page. Logout returns to login. Real systems require securely hashed passwords, HTTPS, CSRF protection and other security controls.

## 16. Tutorial Solutions

These worked examples follow Tutorials 1–7 in the lecture slides. Sample prices, personal details and fruit keys are illustrative choices.

### Tutorial 1 — Variables and arithmetic

```php
// Q1: First PHP page
echo "This is my first PHP page<br>";
// Q2: Quiz total and average
$total = 6 + 10 + 5;
echo "Total: $total; Average: " . ($total / 3) . "<br>";
// Q3: Receipt for five items
$items = ["Pen" => 2, "Book" => 10, "Bag" => 30, "Ruler" => 3, "Pencil" => 1];
foreach ($items as $item => $price) {
    echo "$item: RM" . number_format($price, 2) . "<br>";
}
echo "Total: RM" . number_format(array_sum($items), 2) . "<br>";
// Q4: Minutes to seconds
echo 10 * 60 . "<br>";
// Q5: Baju kurung
echo "RM" . number_format(35 * 5, 2) . "<br>";
// Q6: 30% discount
echo "RM" . number_format((109 + 69.90) * 0.70, 2) . "<br>";
// Q7: Personal details
$name = "Ahmad";
$age = 20;
echo "Name: $name<br>Age: $age";
```

Expected answers: Q2 total 21, average 7; Q3 total RM46.00; Q4 600 seconds; Q5 RM175.00; Q6 RM125.23. `number_format()` and `array_sum()` are additional helper functions.

### Tutorial 2 — Control structures

```php
// Q1
$temp = 25;
if ($temp > 50) { echo "Hot"; } else { echo "Cool"; }
// Q2
$answer = "yes";
if ($answer === "yes") { echo "I'm fine"; } else { echo "Not well"; }
// Q3
$country = "Malaysia";
switch ($country) {
    case "US": echo "Washington"; break;
    case "Malaysia": echo "Kuala Lumpur"; break;
    case "UK": echo "London"; break;
    default: echo "Unknown";
}
// Q4: 1 to 100 using three loops
for ($i = 1; $i <= 100; $i++) { echo "$i "; }
$i = 1;
while ($i <= 100) { echo "$i "; $i++; }
$i = 1;
do { echo "$i "; $i++; } while ($i <= 100);
```

Q1: Cool. Q2: I'm fine. Q3: Malaysia → Kuala Lumpur; Australia → Unknown. Q4: each loop displays 1–100.

### Tutorial 3 — Five fruits

```php
$fruits = array("Apple", "Banana", "Mango", "Orange", "Kiwi");
foreach ($fruits as $fruit) { echo "$fruit<br>"; }
$fruits = array("A" => "Apple", "B" => "Banana", "M" => "Mango",
                "O" => "Orange", "K" => "Kiwi");
foreach ($fruits as $key => $fruit) { echo "$key: $fruit<br>"; }
```

### Tutorial 4 — Sorting five fruits

```php
$fruits = ["Apple", "Banana", "Mango", "Orange", "Kiwi"];
sort($fruits);
echo implode(", ", $fruits) . "<br>";
rsort($fruits);
echo implode(", ", $fruits) . "<br>";
$fruits = ["C" => "Apple", "A" => "Banana", "E" => "Mango",
           "B" => "Orange", "D" => "Kiwi"];
asort($fruits);
foreach ($fruits as $key => $fruit) { echo "$key: $fruit<br>"; }
ksort($fruits);
foreach ($fruits as $key => $fruit) { echo "$key: $fruit<br>"; }
```

- `sort()` / `asort()`: Apple, Banana, Kiwi, Mango, Orange.
- `rsort()`: Orange, Mango, Kiwi, Banana, Apple.
- `ksort()`: Banana, Orange, Apple, Kiwi, Mango (keys A–E).

### Tutorial 5 — Functions

```php
function kmToMeter($km) { return $km * 1000; }
echo kmToMeter(10); // 10000
```

For Q2, use the `function.php` and `main.php` example in Section 10. Output: 64.

### Tutorial 6 — Cookies

Save these as separate scripts and run create, retrieve, then delete in order.

```php
// create.php
setcookie("IdNumber", "ABC123", time() + 3600);
```
```php
// retrieve.php
echo htmlspecialchars($_COOKIE["IdNumber"] ?? "Not found", ENT_QUOTES, "UTF-8");
```
```php
// delete.php
setcookie("IdNumber", "", time() - 3600);
```

Retrieve output after creation: `ABC123`.

### Tutorial 7 — Sessions

```php
// create.php
session_start();
$_SESSION["IdNumber"] = "ABC123";
```
```php
// retrieve.php
session_start();
echo $_SESSION["IdNumber"] ?? "Not found";
```
```php
// delete.php
session_start();
unset($_SESSION["IdNumber"]);
```

Retrieve output after creation: `ABC123`.

## 17. Exam Cheat Sheet

| Question keyword | Answer / syntax |
|---|---|
| Display output | `echo` |
| Store a value | `$variable = value;` |
| Fixed value | `define()` |
| Join strings | `.` |
| Remainder | `%` |
| Make decision | `if...else` |
| Menu choices | `switch` |
| Known repetitions | `for` |
| Executes at least once | `do...while` |
| Store multiple values | `array()` |
| Access every array element | `foreach` |
| Sort values ascending | `sort()` or `asort()` |
| Sort keys descending | `krsort()` |
| Reuse code | `function` |
| Send result to caller | `return` |
| Missing file: continue | `include()` |
| Missing file: normally stop | `require()` |
| Form data in URL | `$_GET` |
| Form data in request body | `$_POST` |
| Browser-side state | `$_COOKIE` |
| Server-side state | `$_SESSION` |
| Remove one session variable | `unset()` |
| Destroy stored session data | `session_destroy()` |

### Revision checklist

- [ ] PHP syntax, variables, constants and strings
- [ ] Arithmetic and conditional operators
- [ ] If, switch and all three main loops
- [ ] Three array types and foreach
- [ ] Six sorting functions
- [ ] Functions, parameters, return, include and require
- [ ] Form widgets, GET, POST and validation
- [ ] Cookie creation, retrieval and deletion
- [ ] Session creation, retrieval, deletion and login
