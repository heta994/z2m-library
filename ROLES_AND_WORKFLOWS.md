# Roles and How They Work

Brief explanation of each role and how the system behaves for them.

---

## Roles Overview

| Role        | Who uses it           | Main purpose                                      |
|------------|------------------------|---------------------------------------------------|
| **Viewer** | Anyone (no login)      | Browse parts, suggest part numbers, send feedback |
| **Reviewer** | Educators, lab staff | Add new parts to the library, submit for approval |
| **Vendor** | Sellers, distributors | Add vendor listings (SKU/availability) for parts |
| **Admin**  | Site managers         | Approve/reject parts and listings, manage users  |

A user can have more than one role (e.g. Admin + Reviewer). Permissions add up.

---

## 1. Viewer (Guest / Not logged in)

**What they can do**

- Open **Browse Library** (home), search and filter parts.
- Open any part **details page**: specs, description, documents, vendor availability.
- **Feedback**: On a part details page, click “Feedback” and send a message (name + email required for guests).
- **Suggestion**: In the header, click “Suggestion” to submit a part-number idea (e.g. “Part X doesn’t exist, please add it”). Name + email required for guests.

**What they cannot do**

- No dashboard, no “Add Part”, no “Add Vendor Part”, no admin pages.
- Cannot edit or delete anything.

**Flow**

1. Use the site without logging in.
2. Optional: Register or Log in to get a Reviewer and/or Vendor role later.

---

## 2. Reviewer

**How you become a Reviewer**

1. Log in and go to **Profile**.
2. In **Apply for a role**, click **Apply as Reviewer**.
3. Admin receives a notification and reviews your application in **Admin → Role Applications**.
4. When admin **approves**, you receive an email: *"You have been approved as a Reviewer. You can now add parts."* You can then use the Reviewer dashboard and add parts.
5. Until approved, if you open the Reviewer dashboard you see a popup: *"Admin must approve your Reviewer application first. After approval you will receive an email and can use the dashboard."*

**What they can do (after approval)**

- Everything a **Viewer** can do.
- **Reviewer dashboard**: See own parts and their status (draft, pending, approved, rejected).
- **Add Part**: Create a new part (category, name, description, images, documents, etc.) and save as draft.
- **Submit for approval**: From draft, submit the part so an admin can approve or reject.
- **Edit own part**: Change a draft or rejected part and resubmit.
- **Feedback / Suggestion**: Same as viewer; if logged in, name/email are taken from their account.

**What they cannot do**

- Cannot approve or reject parts.
- Cannot manage other users.
- Cannot access admin or vendor-only pages (unless they also have Vendor or Admin role).

**Flow (after approval)**

1. Log in → Dashboard link shows **Reviewer Dashboard**.
2. Create part → Save as draft → **Submit for approval**.
3. Admin approves or rejects (see Admin section).
4. If rejected: edit part and **Resubmit**; if approved: part appears in the public library.

---

## 3. Vendor

**How you become a Vendor**

1. Log in and go to **Profile**.
2. In **Apply for a role**, click **Apply as Vendor**.
3. Admin receives a notification and reviews in **Admin → Role Applications**.
4. When admin **approves**, you get an email: *"You have been approved as a Vendor. You can now add vendor listings."*
5. Until approved, opening the Vendor dashboard shows a popup: *"Admin must approve your Vendor application first..."*

**What they can do (after approval)**

- Everything a **Viewer** can do.
- **Vendor dashboard**: See own vendor listings and their status (pending, approved, rejected).
- **Add Vendor Part**: Choose an existing part, add their SKU/vendor info, and submit.
- **Edit own listing**: Change a pending or rejected listing and resubmit.
- **Feedback / Suggestion**: Same as viewer (with logged-in name/email if applicable).

**What they cannot do**

- Cannot create new parts (only link to existing parts).
- Cannot approve or reject anything.
- No access to admin or reviewer-only pages (unless they have those roles).

**Flow**

1. Log in → Dashboard link shows **Vendor Dashboard**.
2. **Add Vendor Part** → Select part → Enter SKU/details → Submit.
3. Admin approves or rejects the listing.
4. If rejected: edit and resubmit; if approved: listing shows under “Vendor Availability” on the part page.

---

## 4. Admin

**What they can do**

- Everything **Reviewer** and **Vendor** can do (if they have those roles).
- **Admin dashboard**: Stats, quick actions, recent parts and vendor listings.
- **Notifications**: Bell icon for new part submissions, vendor-part submissions, feedback, and suggestions. Click to go to the relevant page.
- **Pending**: Review pending parts and pending vendor listings; **Approve** or **Reject** (with optional reason).
- **Approved / Rejected**: View approved and rejected parts and vendor listings; **Re-approve** or **Re-reject** if needed.
- **Feedback**: List all part feedback; see submitter name, email, **role** (or “Guest”), message, part, date.
- **Suggestions**: List all part-number suggestions; see submitter name, email, **role** (or “Guest”), subject, message, status, date.
- **Role Applications**: List Reviewer/Vendor applications; **Approve** (adds role + sends email) or **Reject**.
- **Manage Users**: List users, assign/remove roles (admin, reviewer, vendor), delete users.
- **Review part**: Open a part review page, edit part details, then approve or reject.
- **Edit vendor listing**: Edit a vendor part and approve or reject.

**Flow**

1. Log in → Dashboard link shows **Admin**.
2. Use **Pending** (or notifications) to see new parts and vendor listings.
3. For each item: **Approve** (published/live) or **Reject** (with optional message; user can edit and resubmit).
4. Use **Feedback** and **Suggestions** to read viewer input; **Role** column shows Guest or the user’s role.
5. Use **Manage Users** to give or remove Reviewer/Vendor/Admin roles.

---

## Notifications (Admin only)

Admins receive in-app notifications when:

- A **part** is submitted for approval.
- A **vendor listing** is submitted for approval.
- Someone sends **part feedback** (from a part details page).
- Someone submits a **suggestion** (from the header “Suggestion” button).

Clicking a notification opens the right place (pending, feedback, or suggestions). “Mark all read” clears the badge.

---

## Feedback vs Suggestions

|                | Feedback              | Suggestion                |
|----------------|-----------------------|---------------------------|
| **Where**      | Part details page     | Header “Suggestion” button |
| **About**      | That specific part    | Part numbers in general (e.g. “add part X”) |
| **Admin page** | **Feedback**          | **Suggestions**           |
| **Role shown** | Yes (Guest or role)   | Yes (Guest or role)      |

Both can be submitted by anyone (guest or logged-in). For guests, name and email are required.

---

## Quick reference: Who can do what

| Action                 | Viewer | Reviewer | Vendor | Admin |
|------------------------|--------|-------------|--------|-------|
| Browse library         | ✅     | ✅          | ✅     | ✅    |
| View part details      | ✅     | ✅          | ✅     | ✅    |
| Submit feedback (part) | ✅     | ✅          | ✅     | ✅    |
| Submit suggestion      | ✅     | ✅          | ✅     | ✅    |
| Create part            | ❌     | ✅          | ❌     | ✅*   |
| Submit part for approval | ❌   | ✅          | ❌     | ✅*   |
| Add vendor listing     | ❌     | ❌          | ✅     | ✅*   |
| Submit vendor listing  | ❌     | ❌          | ✅     | ✅*   |
| Approve/reject parts   | ❌     | ❌          | ❌     | ✅    |
| Approve/reject listings| ❌     | ❌          | ❌     | ✅    |
| View feedback/suggestions | ❌  | ❌          | ❌     | ✅    |
| Manage users & roles   | ❌     | ❌          | ❌     | ✅    |

\* Admin can do reviewer/vendor actions (e.g. create part, add listing) in addition to approval and user management.

---

For database and high-level flow diagrams, see **PROJECT_FLOW_AND_DB.md**.
