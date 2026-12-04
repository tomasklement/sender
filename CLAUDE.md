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
- Follow **PSR-12**; it is enforced by `composer cs` (fix automatically with `composer cbf`).
- Run `composer cs` and `composer stan` after changing PHP code.
