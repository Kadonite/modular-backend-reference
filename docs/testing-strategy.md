# Testing Strategy

## Test Doubles and Mocking

### Chosen Library: Mockery

The project uses **Mockery 1.6.15** as its standard library for creating test doubles.

Mockery is the single approved mocking library across the project. PHPUnit's built-in Mock Builder must not be used.

### Rationale

Both Mockery and PHPUnit's Mock Builder provide the functionality required for unit testing. Mockery was selected because it offers:

- A fluent and expressive expectation API.
- Flexible argument matching and validation.
- Support for mocks, stubs and spies.
- A consistent approach to testing interactions between application services and their dependencies.

The decision is primarily about consistency and maintainability rather than a claim that PHPUnit's implementation is technically inferior.

### Project Conventions

1. Use Mockery when a test requires a mock, stub or spy.
2. Do not use PHPUnit's Mock Builder methods, including `createMock()`, `createStub()`, `expects()` or `willReturn()`.
3. Do not introduce additional mocking libraries.
4. Prefer real domain objects and test fixtures wherever practical.
5. Use mocks to isolate external dependencies and verify interactions, not to reproduce or test domain logic.

### Example

The following demonstrates the preferred approach when testing an application use case:

```php
$repository = Mockery::mock(InventoryRepository::class);

$repository->shouldReceive('create')
    ->once()
    ->with(Mockery::type(Inventory::class))
    ->andReturn(Result::success(null));
```

This defines the expected interaction with the repository without requiring a real persistence implementation.

### What Not To Do

Do not use PHPUnit's Mock Builder:

```php
$repository = $this->createMock(InventoryRepository::class);

$repository->expects($this->once())
    ->method('create')
    ->willReturn(Result::success(null));
```

Although valid PHPUnit code, this approach is not permitted under the project's testing conventions.

### Guiding Principle

**Prefer testing real behaviour over mocked behaviour.**

Mocks should be used selectively to isolate dependencies and verify application-level interactions. Domain logic should primarily be tested using real domain objects and their public behaviour.