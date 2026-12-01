# Understanding and Practicing with the Tests

This project has a small PHP test runner for the genre data access code. It checks what the code does from the outside: reading genres, adding them, saving them as JSON, and assigning IDs.

## The path through the code

When the app saves a genre, the main pieces work together like this:

1. `GenreDAO` reads and writes the JSON file. Its `add()` method creates a `Genre`, appends its ID and name to the data, and saves the updated list.
2. `Genre` holds an ID and a name and exposes them through `getId()` and `getName()`.
3. The application calls the DAO through `GenreService` and `GenreController`; the API returns the resulting data as JSON.
4. `tests/run.php` exercises the DAO and checks its results with `assertSameValue()`. If an expected value differs from the actual value, it throws an error and PHP prints the failure.

The test runner gives the DAO a temporary database file. It deletes that file at the end, including when a check fails. The app's sample database is not changed by the tests.

## Run the tests

From the project root, run:

```sh
php tests/run.php
```

A successful run prints a `PASS` message. If a check fails, PHP reports the expected value and the actual value. Fix the production code and rerun the command.

## Practice: break it, then fix it

These exercises are intentional. Make one change at a time, run the test, then undo the change or apply the suggested fix. Do not edit `tests/run.php` to make a failing test pass.

### Exercise 1: assign the wrong ID

In `projet technique/backend/dao/GenreDAO.php`, temporarily change:

```php
$id = count($data) + 1;
```

to:

```php
$id = count($data) + 2;
```

Run `php tests/run.php`. The first ID check should fail because the test expects `1` but gets `2`. Restore the original line and run the tests again; they should pass.

### Exercise 2: stop saving the new genre

In the same `add()` method, temporarily comment out the `file_put_contents(...)` line. Run the tests. The test that reads the database after adding `Jazz` should fail because the saved list is still empty. Restore the line and rerun.

### Exercise 3: break the model include

At the top of `GenreDAO.php`, temporarily change the model include path from `../models/Genre.php` to a path that does not exist. Run the tests. PHP should stop with a missing-file error before any assertions run. Restore the correct path and rerun.

## What this suite does not cover yet

These tests focus on the DAO and model behavior. They do not start a web server or test browser interactions, API request validation, or the visual interface. Those would need separate integration or browser tests.
