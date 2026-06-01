# PartNumber (Library) - Unified Project Documentation

This document is the single source of truth for the PartNumber library project.  
It consolidates architecture, role behavior, workflows, routes, schema, storage, and operations.

---

## 1) Project Overview

PartNumber is a Laravel-based electronics parts library with:

- Public browsing/search/filter of published parts.
- Reviewer-driven part curation and submission.
- Vendor-driven listing/marketplace contribution for existing parts.
- Admin moderation, approvals, role governance, and user management.

Primary entry points:

- Web app routes: `routes/web.php`
- Authentication routes: `routes/auth.php`
- Main app bootstrap and exception behavior: `bootstrap/app.php`

---

## 2) System Architecture

### Module Responsibilities

- **Catalog module**: `app/Http/Controllers/PartController.php`
  - Public browse/search/filter.
  - Part details and feedback submission.
  - Part create/edit/update/submit flows (role-gated).
  - CSV/PDF export and download endpoints.

- **Admin governance module**: `app/Http/Controllers/AdminController.php`
  - Pending/approved/rejected queues for parts and vendor listings.
  - Approve/reject/re-approve/re-reject actions.
  - Role request approvals/rejections.
  - User role management and contributor-related tools.

- **Reviewer module**: `app/Http/Controllers/ReviewerController.php`
  - Reviewer dashboard, suggestion/feedback handling, part authoring/edit/resubmit.

- **Vendor module**: `app/Http/Controllers/VendorController.php`, `app/Http/Controllers/VendorPartController.php`
  - Vendor dashboard and vendor listing CRUD tied to existing parts.

- **Role request module**: `app/Http/Controllers/RoleRequestController.php`
  - Reviewer/vendor application submission and admin notifications.

### High-Level Architecture Diagram

```mermaid
flowchart LR
    publicUser[PublicUser]
    reviewerUser[ReviewerUser]
    vendorUser[VendorUser]
    adminUser[AdminUser]

    partController[PartController]
    reviewerController[ReviewerController]
    vendorController[VendorController]
    vendorPartController[VendorPartController]
    adminController[AdminController]
    roleRequestController[RoleRequestController]

    partsModel[PartModel]
    partVendorsModel[PartVendorModel]
    roleRequestsModel[RoleRequestModel]
    suggestionsModel[SuggestionModel]
    feedbackModel[PartFeedbackModel]
    usersModel[UserModel]

    publicUser --> partController
    reviewerUser --> reviewerController
    reviewerUser --> partController
    vendorUser --> vendorController
    vendorUser --> vendorPartController
    adminUser --> adminController
    reviewerUser --> roleRequestController
    vendorUser --> roleRequestController

    partController --> partsModel
    reviewerController --> partsModel
    vendorPartController --> partVendorsModel
    adminController --> partsModel
    adminController --> partVendorsModel
    adminController --> roleRequestsModel
    adminController --> suggestionsModel
    adminController --> feedbackModel
    roleRequestController --> roleRequestsModel
    roleRequestController --> usersModel
```

---

## 3) Role and Permission Model

Canonical role naming in this project:

- `admin`
- `reviewer`
- `vendor`
- public users (guest or authenticated without reviewer/vendor/admin role)

Role assignment and checks are implemented with Spatie Permission plus route middleware constraints.

Key role gates:

- Reviewer dashboard access: `allow.reviewer.dashboard` middleware alias.
- Vendor dashboard access: `allow.vendor.dashboard` middleware alias.
- Admin section access: `role:admin`.
- Reviewer creation/edit paths typically allow `role:reviewer|admin`.
- Vendor listing CRUD typically allows `role:vendor|admin`.

### Role Capabilities (Practical)

- **Public**
  - Browse parts, view details, submit feedback/suggestions.

- **Reviewer**
  - Create/edit/submit parts for approval.
  - Work from reviewer dashboard.

- **Vendor**
  - Create/edit vendor listings for existing parts.
  - Work from vendor dashboard.

- **Admin**
  - Approve/reject parts and vendor listings.
  - Manage users/roles and role applications.
  - Manage feedback/suggestions and moderation flows.

---

## 4) End-to-End Workflows

### 4.1 Part Lifecycle

```mermaid
flowchart LR
    draftPart[DraftPart]
    pendingPart[PendingPart]
    publishedPart[PublishedPart]
    rejectedState[RejectedStateFlag]

    draftPart --> pendingPart
    pendingPart --> publishedPart
    pendingPart --> rejectedState
    rejectedState --> draftPart
    publishedPart --> rejectedState
```

Notes:

- Schema enum for `parts.status` is `draft|pending|published`.
- Rejection is represented by timestamps/reason fields (`rejected_at`, `rejection_reason`, and re-review fields), not by an explicit `rejected` enum value.

### 4.2 Vendor Listing Lifecycle

```mermaid
flowchart LR
    draftListing[DraftListing]
    pendingListing[PendingListing]
    approvedListing[ApprovedListing]
    rejectedListingFlag[RejectedListingFlag]

    draftListing --> pendingListing
    pendingListing --> approvedListing
    pendingListing --> rejectedListingFlag
    rejectedListingFlag --> pendingListing
    approvedListing --> rejectedListingFlag
```

Notes:

- Schema enum for `part_vendors.status` is `draft|pending|approved`.
- Rejection metadata exists in additional fields and business logic, similar to parts.

### 4.3 Role Application Flow

1. Authenticated user applies as reviewer or vendor via `RoleRequestController@store`.
2. Admin reviews applications in admin role request pages.
3. On approval:
   - Role is assigned.
   - Vendor profile can be created for vendor applications.
   - User receives role approval email.
4. On rejection:
   - Request status updated and optional rejection reason captured.

### 4.4 Feedback and Suggestion Flow

- Public or logged-in users submit:
  - Feedback on specific parts.
  - Suggestions for new parts.
- Admin/reviewer workflows consume these signals for curation and moderation.

---

## 5) Route Map

Route source: `routes/web.php`

- **Public**
  - `/`, `/parts`, part details, download/export endpoints, feedback submit, suggestions submit.

- **Reviewer zone** (`/reviewer/*`)
  - Middleware: `auth`, `verified`, `allow.reviewer.dashboard`
  - Reviewer dashboard and part management endpoints.

- **Vendor zone** (`/vendor/*`)
  - Middleware: `auth`, `verified`, `allow.vendor.dashboard`
  - Vendor dashboard/library endpoints.

- **Vendor listing CRUD zone**
  - Middleware: `auth`, `verified`, `role:vendor|admin`
  - Vendor part creation/edit/update/toggle/delete.

- **Admin zone** (`/admin/*`)
  - Middleware: `auth`, `verified`, `role:admin`
  - Full moderation and management area.

- **Authenticated common**
  - Notifications, profile, role request submission, my submissions.

Storage route note:

- Active storage-serving route is `storage.serve` (`/storage/{path}` closure in `routes/web.php`).

---

## 6) Data Model (Authoritative)

Authoritative schema source: `database/migrations/*`.

### 6.1 Core Domain Tables

- `parts`
- `part_images`
- `part_files`
- `part_manufacturers`
- `part_datasheets`
- `part_application_resources`
- `part_vendors`
- `categories`
- `subcategories`
- `manufacturers`
- `tags`
- `part_tag` (pivot)
- `vendors`
- `part_feedback`
- `suggestions`
- `role_requests`
- `part_dismissals`
- `vendor_part_dismissals`

### 6.2 Identity and Platform Tables

- `users`
- `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions` (Spatie)
- `notifications`
- `sessions`
- `password_reset_tokens`
- Queue/cache system tables: `jobs`, `job_batches`, `failed_jobs`, `cache`, `cache_locks`
- `migrations`

### 6.3 Key Relationships

- `parts.created_by -> users.id`
- `parts.category_id -> categories.id`
- `parts.subcategory_id -> subcategories.id`
- `parts.manufacturer_id -> manufacturers.id` (legacy primary manufacturer link)
- `part_images.part_id -> parts.id`
- `part_files.part_id -> parts.id`
- `part_manufacturers.part_id -> parts.id`
- `part_datasheets.part_id -> parts.id`
- `part_application_resources.part_id -> parts.id`
- `part_tag.part_id -> parts.id`
- `part_tag.tag_id -> tags.id`
- `part_vendors.part_id -> parts.id`
- `part_vendors.vendor_id -> vendors.id`
- `role_requests.user_id -> users.id`
- `part_feedback.part_id -> parts.id`
- `suggestions.user_id -> users.id` (nullable)

### 6.4 Status Dictionaries

- `parts.status`: `draft`, `pending`, `published`
- `part_vendors.status`: `draft`, `pending`, `approved`
- `part_images.status`: `pending`, `approved`, `rejected`
- `role_requests.status`: string values used as `pending`, `approved`, `rejected`
- `suggestions.status`: `new`, `read`, `closed`

---

## 7) Storage and Media Handling

Main storage configuration: `config/filesystems.php`.

- `public` disk root is dynamically selected by `getPublicStorageRoot()`:
  - symlink mode: `storage/app/public`
  - direct-public mode: `public/storage`
- Public URL base for storage files is `APP_URL/storage`.

Important settings:

- `local` disk serves private files from `storage/app/private`.
- `local.serve` is set to `false` to avoid conflicting `/storage/*` route behavior.

Media behavior:

- Part image URL resolution is centralized in `app/Models/PartImage.php` and `app/Models/Part.php`.
- Supports:
  - uploaded local images,
  - external image URLs,
  - legacy path cleanup,
  - fallback filesystem scans.

---

## 8) Notifications, Mail, and Background Operations

### Notifications (`app/Notifications`)

Examples include:

- Part submission/approval/rejection notifications.
- Vendor listing submission/approval/rejection notifications.
- Feedback and suggestion notifications.
- Role application notifications.

### Mail (`app/Mail`)

Examples include:

- Role approval emails.
- Part approval and update emails.
- Vendor-related approval emails.
- Invitation and onboarding mails.

### Queue/Background

- Queue infrastructure is present (`jobs`, `job_batches`, `failed_jobs`).
- Queue connection and behavior depend on environment configuration.

---

## 9) Operational Commands

Custom Artisan commands are in `app/Console/Commands`.

- `storage:diagnose`
- `storage:migrate-to-public`
- `images:link-existing`
- `images:fix-paths`
- `images:fix-database-paths`
- `parts:map-images`
- `migrate:sync-records`

Typical use:

- Diagnose storage configuration issues.
- Migrate/normalize media location and records.
- Repair malformed or legacy image paths.
- Sync migration records when schema exists but migration table is out of sync.

---

## 10) Known Constraints and Troubleshooting

### 10.1 Known Schema vs Runtime Discrepancies

- Business/UI language often uses "rejected" states for parts and vendor listings, but:
  - `parts.status` enum does not include `rejected`.
  - `part_vendors.status` enum does not include `rejected`.
  - Rejection is tracked using timestamp/reason fields and workflow logic.

### 10.2 Documentation Mismatch Corrections Applied in This File

- `role_requests` uses column `role`, not `requested_role`.
- `part_feedback` uses column `message`, not `content`.
- Canonical role term is `reviewer` (historical `contributor` was renamed in migration).

### 10.3 Common Runtime Issues

- **403 on `/storage/...` files**
  - Verify route handling (`storage.serve` expected).
  - Verify file exists under active public disk root.
  - Verify `local.serve=false` to prevent private disk route collision.

- **Missing image thumbnails**
  - Check `part_images.path` integrity.
  - Run media repair commands (`images:*`, `parts:map-images`) as needed.

- **Role dashboard access denied**
  - Verify role assignment in Spatie tables.
  - Check pending role request status and custom middleware behavior.

---

## 11) Recommended Documentation Governance

- Keep this file as the canonical project document.
- Treat migrations, route definitions, and model logic as source-of-truth.
- When business behavior changes, update:
  1. schema/migrations (if needed),
  2. code,
  3. this document in the same change.

