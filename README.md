# Sender

A lightweight PHP application that sends preconfigured HTML emails triggered by an HTTP request. Designed to be called from home automation systems, scripts, or any tool capable of making an HTTP GET request.

## How it works

Each notification is defined by a YAML config file. Calling the endpoint with the notification name and an authorization token triggers the corresponding email to be sent.

```bash
curl -H 'Authorization: Bearer your_token' 'http://localhost:8080/?n=motion_detected'
```

| Parameter | Description |
|-----------|-------------|
| `n` | Notification name (matches the `name` field in the YAML config) |

Any additional query parameters are available as `{{CUSTOM}}` placeholders in the email content.

## Setup

### 1. Start the container

```bash
docker compose up -d
```

The app is served on `http://localhost:8080`.

### 2. Create the auth plugin

Copy the sample and edit it with your token logic:

```bash
cp plugin/AuthSample.php plugin/Auth.php
```

The plugin must return a callable that instantiates an `AuthenticatorInterface`. It receives the request headers:

```php
return function (RequestHeaders $headers): AuthenticatorInterface {
    return new Auth($headers);
};
```

The sample checks a token sent in the `Authorization` header (`(new BearerToken($headers))->getValue()`):

```bash
curl -H 'Authorization: Bearer sample_token' 'http://localhost:8080/?n=motion_detected'
```

Any other header is available via `$headers->getHeaderByName('X-Some-Header')`.

### 3. Create notification configs

Copy the sample config and fill in the details:

```bash
cp config/sample.yaml config/my_notification.yaml
```

```yaml
name: motion_detected
sender:
  name: "Notification Service"
  email: "noreply@example.com"
recipients:
  - email: "you@example.com"
    name: "Your Name"       # optional
subject: "Motion detected at {{DATE}} {{TIME}}"
header: "Motion Detected"
body: "At {{TIME}} the camera detected motion."
time-format: "H:i:s"        # optional, default: H:i:s
date-format: "Y-m-d"        # optional, default: Y-m-d
timezone: "Europe/Prague"   # optional, default: UTC
template: "default.html"    # optional, default: default.html
```

### 4. Trigger a notification

```bash
curl -H 'Authorization: Bearer your_token' 'http://localhost:8080/?n=motion_detected'
```

## Placeholders

Use these in `subject`, `header`, and `body` fields:

| Placeholder | Value |
|-------------|-------|
| `{{DATE}}` | Current date (formatted by `date-format`, in the `timezone` time zone) |
| `{{TIME}}` | Current time (formatted by `time-format`, in the `timezone` time zone) |
| `{{CUSTOM}}` | Value of the `custom` URL query parameter |

Any query parameter beyond `n` and `p` is accessible as `{{PARAMETER_NAME}}` (uppercased).

## Email templates

HTML templates live in the `template/` directory. The default template wraps `{{HEADER}}` and `{{BODY}}` in a simple centered layout. Add your own `.html` files there and reference them by filename in the config.

## Directory structure

```
config/         Notification YAML configs (one file = one notification)
plugin/         Auth.php — authentication plugin (you create this)
template/       HTML email templates
public/         Web root (index.php entry point)
src/            Application source code
tests/          PHPUnit tests
```

## Development

**Connect to the container:**
```bash
docker exec -it sender /bin/bash
```

**Run tests:**
```bash
composer test
composer test tests/Model/Config/LoaderTest.php
composer test -- --filter=testGetNotificationConfigSuccess
```

**Static analysis:**
```bash
composer stan
```

**Code style:**
```bash
composer cs    # check
composer cbf   # fix
```

## Production image

The `prod` stage of the `Dockerfile` (the default target) bakes the code and production-only dependencies into the image:

```bash
docker build -t sender:prod .
```

- Apache listens on port **8080** and runs as `www-data`, not root.
- `mail()` goes through `msmtp -t`; mount your SMTP configuration as `/etc/msmtprc`.
- `config/` (notifications) and `plugin/Auth.php` are not part of the image; mount them from outside.
- The access log goes to the container output (`docker logs`). It contains request URLs, but not the `Authorization` header with the token.

For development, `compose.yaml` builds the `dev` stage (`target: dev`) and mounts the source from the host.

### Deployment

Every push to `main` publishes the image as `ghcr.io/tomasklement/sender:latest` (see `.github/workflows/docker.yml`).

On the server, put `compose.prod.yaml` next to your `config/`, `plugin/Auth.php` and `msmtprc`, then start the container:

```bash
docker compose -f compose.prod.yaml up -d
```

To update to a newer image:

```bash
docker compose -f compose.prod.yaml pull && docker compose -f compose.prod.yaml up -d
```

The container listens only on `127.0.0.1:8080` and speaks plain HTTP. Put a reverse proxy with HTTPS in front of it, so the token is never sent unencrypted. With [Caddy](https://caddyserver.com/) running on the server, this is enough (the certificate is obtained automatically):

```
sender.example.com {
    reverse_proxy 127.0.0.1:8080
}
```

## Requirements

- Docker
- A mail server accessible from the container (for production use)
