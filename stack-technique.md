
## Selected Stack

| Technology or practice | Purpose |
|---|---|
| Laravel 13 (PHP) | Application backend |
| MySQL | Relational database |
| Tailwind CSS | Styling and responsive design |
| Preline UI | Ready-made interface components |
| Alpine.js | Lightweight browser interactions |
| Spatie Laravel-Permission and Laravel Policies | Role and resource authorization |
| Composer and NPM | Backend and frontend dependency management |
| [Test-Driven Development (TDD)](#test-driven-development-tdd-with-laravel) | Test-first Laravel development workflow |

## 1. Selection Approach and Goals

The stack presented here is intended for **Blog des Lauréats** and our individual technical projects. It is selected to support efficient development and long-term maintainability, with each component considered against five criteria:

- **Productivity:** Deliver useful features without rebuilding common infrastructure.
- **Security:** Use established protections and apply secure practices at application boundaries.
- **Simplicity and maintainability:** Keep responsibilities clear and code approachable.
- **Performance and efficiency:** Keep response times and client-side assets appropriate to the product.
- **Ecosystem longevity:** Prefer active communities, documentation, and supported tooling.

## 2. Component Rationale

### A. Backend Framework: Laravel 13 (PHP)

**Role:** Handle HTTP routing, request validation, business logic, and data access.

- Laravel brings common application capabilities—such as sessions, caching, queues, mail, and password hashing—into one framework.
- Eloquent provides an expressive way to model relationships between articles, categories, and users. Its query builder binds values in standard queries; raw SQL still requires careful handling.
- Thin controllers and focused application or service classes keep request handling separate from reusable business rules and make those rules easier to test.
- Laravel's web middleware provides CSRF protection for applicable state-changing requests. Blade escapes `{{ }}` output by default; raw `{!! !!}` output must be used cautiously.

**Project benefit:** Reduce setup work and give the application a consistent structure without having to implement routine web features from scratch.

#### Test-Driven Development (TDD) with Laravel

TDD is a development practice, not a Laravel package. Laravel provides a convenient place to apply it through automated tests for application behavior:

1. **Red:** Write a focused test for a requirement and run it to confirm it fails for the expected reason.
2. **Green:** Add the smallest implementation that makes the test pass.
3. **Refactor:** Improve the implementation while keeping the test passing.

For example, write a test that an article can only be edited by its author or a moderator, then implement the corresponding Laravel Policy and verify both allowed and denied cases. Run the project's configured test suite (for example, with `php artisan test`) after each change. Use unit tests for focused business rules and feature tests for important HTTP flows.

**Project benefit:** Turn requirements into executable checks early and reduce regressions as application behavior changes.

### B. Database: MySQL

**Role:** Persist the application's relational data.

- MySQL's transactional guarantees apply when using a transactional storage engine such as InnoDB.
- Primary keys, foreign keys, and explicitly configured delete/update behavior help maintain relationships among categories, authors, and publications.
- Laravel migrations and indexes support repeatable schema changes and query optimization.

**Project benefit:** Provide a mature relational store with broad hosting support. Hosting and operations may still have costs.

### C. CSS Framework and Design System: Tailwind CSS with Preline UI

**Role:** Define responsive layouts and reusable visual components.

- Tailwind's utility-first approach keeps styling close to the relevant view and can reduce reliance on large, difficult-to-maintain stylesheets.
- Preline supplies ready-made patterns such as navigation, cards, dialogs, forms, and alerts. Verify component accessibility and behavior when integrating them.
- A correctly configured production build can exclude unused CSS classes. The final asset size depends on the selected components, content scanning, and build configuration; it should be measured rather than assumed.

**Project benefit:** Speed up interface development while keeping visual patterns consistent and responsive.

### D. Reactive Frontend: Alpine.js

**Role:** Add lightweight browser interactions such as dropdowns, confirmation dialogs, and filters.

- Alpine.js provides declarative behavior directly in HTML through attributes such as `x-data`, `x-on`, and `x-show`.
- Its small, local state model can complement server-rendered Blade pages without requiring a full single-page application for simple interactions.
- Keep business rules and security checks on the server; browser-side behavior is not a substitute for validation or authorization.

**Project benefit:** Make common interactions responsive without adding a separate frontend application where one is not needed.

### E. Access Control: Spatie Laravel-Permission and Laravel Policies

**Role:** Manage role-based access and authorization for individual resources.

- Spatie Laravel-Permission can assign roles such as **Laureate**, **Moderator**, and **Administrator**, along with specific permissions.
- Laravel Policies centralize authorization for model actions—for example, deciding whether an author or moderator may edit an article.
- Enforce authorization on the server for every protected action; hiding a button in the interface is not an access-control measure.

**Project benefit:** Keep role and resource authorization explicit, testable, and consistent across the application.

### F. Dependency Management: Composer and NPM

**Role:** Manage PHP and frontend dependencies.

- Composer manages PHP packages through `composer.json`; NPM manages frontend packages through `package.json`.

**Project benefit:** Make dependencies easier to install and manage consistently.

## 3. Overall Assessment

The stack combines Laravel's application structure, MySQL's relational data model, and a server-rendered interface enhanced with Tailwind CSS, Preline UI, and Alpine.js. Spatie Laravel-Permission and Laravel Policies address role and resource authorization. TDD provides a test-first workflow, while Composer and NPM manage application dependencies.

This combination is appropriate when the project benefits from a Laravel-centered backend and does not require a separate single-page frontend. Security, performance, accessibility, and operational cost still depend on implementation, configuration, testing, and deployment.
