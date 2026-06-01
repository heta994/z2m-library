# Z2M Project Database Structure & Flow

This document outlines the database tables and columns organized by the project's operational flow.

---

## 1. Login & Identity Flow (Admins, Reviewers, Vendors)

This flow handles user authentication and role-based access control.

### Table: `users`
| Column | Data Type | Description |
| :--- | :--- | :--- |
| `id` | BigInt (PK) | Unique internal ID for the user. |
| `name` | String | Full name of the user. |
| `email` | String | Email address used for login (Unique). |
| `password` | String | Securely hashed password. |
| `vendor_id` | ForeignID | Links user to a specific company in the `vendors` table. |
| `email_verified_at` | Timestamp | Date/time when the user's email was verified. |

---

## 2. Part Catalog Flow (Reviewer Flow)

Reviewers use this flow to add technical data for electronic parts to the library.

### Table: `parts` (The Central Catalog)
| Column | Data Type | Description |
| :--- | :--- | :--- |
| `id` | BigInt (PK) | Primary reference ID. |
| `serial_id` | String | **Internal Entry ID** (e.g., Z2M-001). Shown to Admins. |
| `part_number` | String | The actual **Manufacturer Part Number (MPN)**. |
| `name` | String | Short name or title of the part. |
| `description` | Text | Detailed technical description. |
| `category_id` | ForeignID | Link to the main category. |
| `subcategory_id` | ForeignID | Link to the specific subcategory. |
| `status` | Enum | `draft`, `pending`, `published`, `rejected`. |
| `source_link` | String | Original URL where the part was sourced from. |
| `image_path` | String | Path to the primary display image. |

### Table: `part_manufacturers`
| Column | Data Type | Description |
| :--- | :--- | :--- |
| `part_id` | ForeignID | Link to the main part. |
| `manufacturer_name` | String | Name of the manufacturer (e.g., Samsung). |
| `manufacturer_part_number` | String | Specific MPN for this manufacturer. |
| `is_primary` | Boolean | True if this is the main manufacturer for the part. |

### Table: `part_datasheets`
| Column | Data Type | Description |
| :--- | :--- | :--- |
| `part_id` | ForeignID | Link to the main part. |
| `source_name` | String | Name of the provider (e.g., DigiKey). |
| `url` | String | Direct link to the PDF datasheet. |

---

## 3. Marketplace & Pricing Flow (Vendor Flow)

Vendors use this flow to list their own inventory and pricing for existing parts.

### Table: `vendors` (Companies)
| Column | Data Type | Description |
| :--- | :--- | :--- |
| `id` | BigInt (PK) | Unique company ID. |
| `name` | String | Official vendor/company name. |
| `brand_name` | String | Publicly displayed brand name. |
| `website` | String | Vendor's website URL. |
| `is_verified` | Boolean | Admin-approved verification status. |

### Table: `part_vendors` (Marketplace Listings)
| Column | Data Type | Description |
| :--- | :--- | :--- |
| `part_id` | ForeignID | Link to the electronic part entry. |
| `vendor_id` | ForeignID | Link to the company providing the stock. |
| `vendor_sku` | String | **Vendor SKU**: Internal ID used by the vendor. |
| `price` | Decimal | Selling price for the part. |
| `currency` | String | Currency code (e.g., USD, INR). |
| `product_url` | String | Link to the buy page on the vendor site. |
| `status` | Enum | `pending`, `approved`, `rejected`. |

---

## 4. System Organization Flow

Handles how parts are categorized and organized throughout the site.

### Table: `categories`
| Column | Data Type | Description |
| :--- | :--- | :--- |
| `id` | BigInt (PK) | Unique category ID. |
| `name` | String | Name (e.g., IC, Resistors). |

### Table: `subcategories`
| Column | Data Type | Description |
| :--- | :--- | :--- |
| `category_id` | ForeignID | Parent category link. |
| `name` | String | Subcategory name (e.g., Microcontrollers). |
| `long_name` | String | SEO friendly descriptive name. |

---

## 5. Administration & Request Flow (Admin Flow)

Handles the approval of new users and user feedback.

### Table: `role_requests`
| Column | Data Type | Description |
| :--- | :--- | :--- |
| `user_id` | ForeignID | User ID who requested the role. |
| `requested_role` | String | `reviewer` or `vendor`. |
| `status` | String | `pending`, `approved`, `rejected`. |

### Table: `part_feedback`
| Column | Data Type | Description |
| :--- | :--- | :--- |
| `part_id` | ForeignID | Part the feedback is about. |
| `user_id` | ForeignID | User who submitted feedback. |
| `content` | Text | The feedback message. |
