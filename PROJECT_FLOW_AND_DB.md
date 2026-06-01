# Project Roles, Flows, and Database Structure

This document describes the full visual flow for 4 roles and the main database structure.

---

## Roles

1. **Admin**
2. **Reviewer**
3. **Vendor**
4. **Public (Guest)**

---

## Visual Flow (Role-Based)

### 1) Admin Flow

```mermaid
flowchart TD
    A[Admin Login] --> B[Admin Dashboard]
    B --> C[Review Pending Parts]
    C --> C1[Approve Part]
    C --> C2[Reject Part]
    B --> D[Review Vendor Listings]
    D --> D1[Approve Vendor Listing]
    D --> D2[Reject Vendor Listing]
    B --> E[Manage Users/Roles]
    B --> F[Browse Parts]
    F --> G[Open Part Review]
    G --> H[Edit Part]
    H --> I[Save Updates]
```

### 2) Reviewer Flow

```mermaid
flowchart TD
    A[Reviewer Login] --> B[Reviewer Dashboard]
    B --> C[Create New Part]
    C --> D[Fill Part Details]
    D --> E[Submit for Approval]
    B --> F[Edit Own Part]
    F --> G[Resubmit for Approval]
    B --> H[View Status: Pending/Approved/Rejected]
```

### 3) Vendor Flow

```mermaid
flowchart TD
    A[Vendor Login] --> B[Vendor Dashboard]
    B --> C[Create Vendor Listing]
    C --> D[Attach to Part]
    D --> E[Submit Listing]
    B --> F[Edit Listing]
    F --> G[Resubmit Listing]
    B --> H[View Listing Status]
```

### 4) Public (Guest) Flow

```mermaid
flowchart TD
    A[Open Browse Library] --> B[Search/Filter Parts]
    B --> C[Open Part Details]
    C --> D[View Specs, Docs, Resources]
    C --> E[View Vendor Availability]
```

---

## Database Structure (Core Tables)

### Users & Roles

- **users**
  - Stores accounts for Admin/Reviewer/Vendor.
  - Vendor accounts link to `vendor_id`.
- **roles**, **model_has_roles**
  - Role assignments (Admin/Reviewer/Vendor).

### Parts (Core)

- **parts**
  - Main part data: part_number, name, description, specification, status, created_by, category_id, manufacturer_id, serial_id, etc.

### Part Details

- **part_manufacturers**
  - Multiple manufacturers per part.
- **part_images**
  - Part images (local or external).
- **part_files**
  - Uploaded files (e.g., datasheets).
- **part_datasheets**
  - Link-based datasheets.
- **part_application_resources**
  - Link-based resources (guides, schematics).
- **part_tag**
  - Pivot table linking parts ↔ tags.
- **tags**
  - Tag list for learning objectives and search.

### Vendors

- **vendors**
  - Vendor profiles.
- **part_vendors**
  - Vendor listings linked to parts (SKU, price, status).

### Categories & Manufacturers

- **categories**
  - Part categories (code/name).
- **manufacturers**
  - Manufacturer master list.

---

## Key Relationships (Quick Map)

- **parts.created_by → users.id**
- **parts.category_id → categories.id**
- **parts.manufacturer_id → manufacturers.id** (legacy/primary)
- **part_manufacturers.part_id → parts.id**
- **part_images.part_id → parts.id**
- **part_files.part_id → parts.id**
- **part_datasheets.part_id → parts.id**
- **part_application_resources.part_id → parts.id**
- **part_tag.part_id → parts.id**
- **part_tag.tag_id → tags.id**
- **part_vendors.part_id → parts.id**
- **part_vendors.vendor_id → vendors.id**

---

## Status Flow (Parts)

```mermaid
flowchart LR
    Draft --> Pending
    Pending --> Published
    Pending --> Rejected
    Rejected --> Pending
    Published --> Rejected
```

---

## Status Flow (Vendor Listings)

```mermaid
flowchart LR
    Pending --> Approved
    Pending --> Rejected
    Rejected --> Pending
    Approved --> Rejected
```

