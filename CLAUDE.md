# Sender
- Sends preconfigured e-mail messages by calling url
- I use this project for training in writing clean code and testing design patterns

## Docker
- Start container: `docker compose up -d`
- Connect container: `docker exec -it sender /bin/bash`

## Commands
### Unit tests
- Run all tests: `composer test`
- Run tests in one file: `composer test <path to file>`
- Run particular test: `composer test -- --filter=<name of the test>`

## PHP Coding Style
- Opening braces go on the **same line** as the function/method/class declaration (K&R style), not on a new line.

```php
// Correct
function foo(string $bar): void {
    // ...
}

// Incorrect
function foo(string $bar): void
{
    // ...
}
```

This applies to functions, methods, classes, interfaces, traits, control structures, and closures.
