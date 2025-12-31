# Sending e-mail by calling url
App runs as docker container

## Installation
```bash
# Clone GIT repository
git clone https://github.com/tomasklement/sender.git

cd sender

# Build docker image and run
docker compose up -d --build

# Create configuration file by copying sample configuration file
cp tapo-controller/config.sample.yaml tapo-controller/config.yaml

```

## Update
```bash
# Pull latest version
git pull --rebase

# Build docker image and run
docker compose up -d --build
```

## Notes
```bash
# Refresh autoload rules
composer dump-autoload
```