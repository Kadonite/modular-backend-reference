# ADR-002: Inventory Aggregate Design

- **Status:** Accepted
- **Date:** 2026-11-16
- **Decision Makers:** Project maintainers
- **Related Decisions:** ADR-001

## Context

The Inventory module requires a domain model capable of managing item storage while preserving aggregate invariants.

The model must support:

- Slot-based capacity with explicit expansion.
- Stackable and unique items.
- Automatic and explicit item placement.
- Splitting, merging and swapping.
- Atomic additions and removals.
- Future storage containers and specialised inventories.

The Inventory domain must remain independent of Laravel, Eloquent and persistence infrastructure.

## Decision

Introduce an `Inventory` aggregate root responsible for maintaining the consistency of its own slot collection.

The aggregate owns its capacity, slots, version and inventory-level business rules.

### Aggregate responsibilities

The Inventory aggregate is responsible for:

- Adding and removing items.
- Moving items between slots.
- Swapping slots.
- Splitting and merging stacks.
- Increasing capacity.
- Checking available capacity.
- Maintaining slot and stack invariants.
- Recording domain events after successful mutations.

### Ownership and storage containers

An Inventory represents one independent storage container. It does not own
or reference the Character, ItemInstance or other entity associated with it.

Each storage container has its own Inventory aggregate, identity, capacity,
slot collection and version.

Examples include:

- A character's backpack.
- An equipped herb pouch.
- A bank storage container.

The association between a storage container and its owning entity is managed
outside the Inventory aggregate by the owning module and its application
workflows.

The Inventory module does not enforce ownership rules or determine the
lifecycle of its associated entity.

Consequently:

- The Inventory domain has no dependency on Character or ItemInstance.
- Inventory persistence contains no owner-specific foreign key.
- An Inventory can retain its identity when its associated entity changes
  ownership.
- Creating an Inventory and associating it with an owner are separate
  application responsibilities.

### Capacity

Inventory capacity is slot-based.

Each slot can contain at most one item stack or one unique item reference.

Capacity increases append slots. Existing slot indexes remain stable.

Capacity reduction is not supported in the initial implementation.

### Mutation semantics

All inventory mutations preserve aggregate consistency.

An operation that cannot complete must leave the aggregate unchanged.

Successful mutations increment the aggregate version exactly once.

Expected business failures from Result-returning operations are represented explicitly rather than relying on exceptions.

Invalid constructor arguments and invalid method arguments are rejected through exceptions.

### Domain events

The aggregate records one domain event for each successful business mutation.

Failed operations must not record domain events.

Events describe the business operation and contain relevant identifiers, quantities and slot indexes rather than exposing aggregate internals.

Pending domain events can be retrieved and cleared by the application layer.

### Aggregate boundary

The Inventory aggregate does not:

- Query item repositories.
- Persist itself.
- Coordinate transfers between multiple inventories.
- Associate itself with a Character, ItemInstance or other owner.
- Enforce storage-specific policies.
- Manage equipment slots.
- Manage bank ownership.
- Manage storage-item lifecycle.

These responsibilities belong to Application workflows and their respective
modules.

Storage-specific policies, such as restrictions on which items can be
stored in a particular container, are enforced by the owning module's
domain policy and application workflows before inventory mutations occur.

The Inventory aggregate receives the item information required to validate
its own invariants. It does not query other modules to obtain that information.

### Domain independence

The Inventory Domain must not depend on Laravel, Eloquent, SQL or Infrastructure implementations.

Application-layer contracts and Infrastructure implementations follow ADR-001.

## Consequences

### Positive

- Inventory invariants are enforced in one place.
- Domain logic can be tested independently.
- Persistence technology can change without changing the domain model.
- Multiple application workflows can reuse the same aggregate operations.
- Future storage types can reuse the Inventory model.
- Storage containers can be associated with different owning entities without
  introducing dependencies into the Inventory domain.
- Each storage container has an independent concurrency boundary.
- Storage-specific policies can evolve independently of the Inventory aggregate.

### Negative

- Multi-inventory operations require application-level coordination.
- The aggregate must be loaded and validated before mutation.
- The aggregate version must be used by persistence infrastructure to prevent concurrent lost updates.
- Application workflows must maintain the association between inventories
  and their owning entities.
- Storage-specific policies must be enforced consistently across all
  application workflows that modify inventory contents.

## Alternatives considered

### An Inventory service without an aggregate root

Rejected because business invariants would become distributed across application services.

### Eloquent models as the domain model

Rejected because this would couple business rules to Laravel and persistence concerns.

### One aggregate containing all character storage

Rejected because it would create unnecessarily large aggregate boundaries and concurrency contention.

## Validation

The decision is validated through:

- Unit tests for inventory invariants.
- Unit tests for every supported mutation.
- Tests proving failed operations leave state unchanged.
- Tests verifying domain event recording.
- Architecture tests preventing Domain dependencies on Laravel and Infrastructure.
- Integration tests verifying persistence and database integrity.
- Static analysis and code formatting checks.

### Completed validation

The Inventory domain and persistence implementation have been validated through:

- Unit tests covering aggregate construction and supported mutations.
- Tests verifying successful and failed mutation behaviour.
- Tests verifying domain event recording.
- Mapper tests covering aggregate reconstitution and mixed slot contents.
- Mapper integrity tests rejecting malformed persistence records.
- Repository integration tests covering persistence, optimistic concurrency and transaction rollback.
- PostgreSQL schema tests verifying database integrity constraints.
- Architecture tests enforcing domain independence.
- PHPStan static analysis with no reported errors.
- Laravel Pint formatting checks.
- Tests verifying Inventory aggregate construction and reconstitution without
  owner-specific dependencies.
- Mapper and repository tests verifying owner-independent persistence.
- Schema verification confirming the removal of the character ownership column.

Latest validation results:

| Validation | Result |
|---|---|
| Full test suite | 203 tests passed, 591 assertions |
| PostgreSQL integration suite | 12 tests passed, 47 assertions |
| PHPStan | 32/32 files, no errors |
| Pint formatting | 89 files passed |

The persistence implementation uses an Application-layer repository contract and an Infrastructure-layer Eloquent implementation, consistent with ADR-001.

Optimistic concurrency is enforced through conditional version updates. Inventory metadata and slot replacement are persisted atomically within a database transaction.

PostgreSQL constraints enforce positive inventory capacity, non-negative versions and slot indexes, and valid mutually exclusive slot contents.

The mapper validates persisted slot representations before reconstituting the domain aggregate.

## Implementation notes

The initial implementation should introduce only the domain concepts needed for the first complete Inventory use cases.

Do not introduce Bank, Equipment or generic ownership abstractions until their respective domain requirements justify them.