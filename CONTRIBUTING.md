# Contributing to Randomize-Duties

Thank you for your interest in contributing!

## Development Setup

1. **Clone the repository**
   ```bash
   git clone https://github.com/coolrey3/Randomize-Duties.git
   cd Randomize-Duties
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Run the development checks**
   ```bash
   # Run tests
   composer test
   
   # Run linter
   composer lint
   
   # Run static analysis
   composer analyse
   ```

## Code Quality Standards

### Linting
We use PHP_CodeSniffer with PSR-12 standards:
```bash
composer lint        # Check code style
composer lint-fix    # Auto-fix code style issues
```

### Static Analysis
PHPStan is configured at level 5:
```bash
composer analyse
```

### Testing
PHPUnit is used for testing:
```bash
composer test
```

## Pull Request Process

1. Create a feature branch: `git checkout -b feature/your-feature-name`
2. Make your changes
3. Run all checks: `composer test && composer lint && composer analyse`
4. Commit with clear messages
5. Push and create a PR
6. Ensure CI passes

## Coding Standards

- Follow PSR-12 coding standards
- Write meaningful commit messages
- Add tests for new features
- Update documentation as needed
- Keep functions small and focused

## CI/CD

All pull requests must pass:
- ✅ PHP CodeSniffer (linting)
- ✅ PHPStan (static analysis)
- ✅ PHPUnit (tests)

The CI runs on PHP 7.4, 8.0, 8.1, and 8.2.
