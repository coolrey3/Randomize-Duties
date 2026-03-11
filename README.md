# Randomize-Duties

![CI Status](https://github.com/coolrey3/Randomize-Duties/workflows/CI/badge.svg)

A PHP web application to randomize closing and opening duty assignments for employees.

## Features

- Randomize task assignments to employees
- Simple checkbox selection for present employees
- Clean, styled interface
- Fair distribution of tasks

## Requirements

- PHP 7.4 or higher
- Composer (for dependency management)

## Installation

1. Clone the repository:
   ```bash
   git clone https://github.com/coolrey3/Randomize-Duties.git
   cd Randomize-Duties
   ```

2. Install dependencies:
   ```bash
   composer install
   ```

3. Serve with PHP built-in server:
   ```bash
   php -S localhost:8000
   ```

4. Open in browser: `http://localhost:8000`

## Development

### Running Tests
```bash
composer test
```

### Code Quality Checks
```bash
# Linting (PSR-12)
composer lint

# Auto-fix linting issues
composer lint-fix

# Static analysis
composer analyse
```

### Tech Stack
- **Language:** PHP 7.4+
- **Testing:** PHPUnit 9.5
- **Linting:** PHP_CodeSniffer (PSR-12)
- **Static Analysis:** PHPStan (Level 5)
- **CI/CD:** GitHub Actions

## Contributing

See [CONTRIBUTING.md](CONTRIBUTING.md) for development setup and guidelines.

## ChangeLog

### Current Version
- Does not filter employees marked as present (known issue)
- Basic randomization working

### Tech Debt Improvements (2026-03-11)
- ✅ Added Composer dependency management
- ✅ Added PHPUnit test framework with sample tests
- ✅ Added PHP_CodeSniffer for linting (PSR-12)
- ✅ Added PHPStan for static analysis
- ✅ Added GitHub Actions CI pipeline
- ✅ Added .gitignore for proper version control
- ✅ Added CONTRIBUTING.md with development guidelines

## License

MIT
