# 0001. Use single Database with tenant_id column

Date: 2026-12-02
Status: Accepted

## Context

- I am a solo developer with no customer yet
- I expect small businesses(salons, clinics)
- Story #8 requires that tenant's data must not be visible or protected from other tenants.

## Decision

- One database, with tenant_id column on tenant-owned data
- Tables (users, bookings, services) have tenant_id

## Alternative

- One database per tenant. It completely protects or isolates data per business but costly as I need to have many database if there are many tenants and difficult to manage. Migrations must run on every tenant, so 100 tenants is 100 migrations
- One tenant one app. It also protect data but also costly because every business needs its own server and deployment, and update must be repeated for each copy.

## Consequences

- Easier: One database with tenant_id column on every tenant owned tables. It is simple and one migration set which make it easy
- Risk: if I forget the tenant_id filter on a query. I can fetch all the tenants data which fails to protect each data. I can protect it by automatic tenant scoping and adding a feature test for each resource proving that I get 404 if tenant A access tenant B data.
- Harder: If future customer want their data to be on a separate database. Migration would take time and effort. All Tenant will be affected in terms of performance when I want to backup because they share one database.
