# 🚀 Quick Start — Patterns Zone

## 🎯 Running the project

### 1. Check ports
```bash
make check-ports
```

### 2. Start the PHP version
```bash
# Full setup
make dev-setup

# Or step by step
make build
make up-php
make install
```

### 3. Access the services
- **PHP Web**: http://localhost:8000
- **Database**: localhost:3307 (alternative port)
- **Redis**: localhost:6379
- **Nginx**: http://localhost:8080 (alternative port)

## 🔧 Useful commands

```bash
# Basics
make help          # Help
make up-php        # Start PHP
make down          # Stop
make logs          # Logs
make status        # Status

# Development
make demo          # Demo
make test          # Tests
make web           # Open browser
make shell-php     # Enter the container

# Code quality
make cs-check      # Check code style
make cs-fix        # Fix code style
```

## 🐳 Docker commands

```bash
# Direct Docker commands
docker-compose -f docker-compose.yml -f docker-compose.local.yml up -d
docker-compose -f docker-compose.yml -f docker-compose.local.yml down
docker-compose -f docker-compose.yml -f docker-compose.local.yml logs -f
```

## 🎯 What's next?

1. **Explore the patterns** — open http://localhost:8000
2. **Run the demo** — `make demo`
3. **Read the code** — everything is in `php/src/`

## 🆘 Troubleshooting

### Port already in use?
```bash
# Check which ports are occupied
make check-ports

# Use alternative ports
export PHP_PORT=9000
export DB_PORT=3308
make up-php
```

### Docker issues?
```bash
# Clean Docker resources
make clean

# Rebuild the images
make build
```

### Need help?
- 📖 README.md — full documentation
- 🐛 Issues — report problems
- 💬 Discussions — discussions

---

**🎉 Done! You can now explore the design patterns!**
