# Software Requirements Specification (SRS)

## ZAFFICO Corporate Website and Content Management System

| Item | Detail |
| --- | --- |
| Document version | 1.0 (Draft) |
| Date | 20 November 2026 |
| Status | For review |
| Prepared for | Zambia Forestry and Forest Industries Corporation Limited (ZAFFICO) |
| Technology | Laravel 13, PHP 8.3, PostgreSQL, Filament, Tailwind CSS 4 |

### Revision history

| Version | Date | Author | Changes |
| --- | --- | --- | --- |
| 1.0 | 2026-11-20 | Development team | Initial draft |

---

## 1. Introduction

### 1.1 Purpose

This document specifies the functional and non-functional requirements of the ZAFFICO corporate website and its administrative Content Management System (CMS). It is the reference for the development team, project stakeholders, testers, and the staff who will maintain the system's content.

### 1.2 Scope

The system has two parts in a single Laravel application:

1. **Public website**: a website open to everyone that presents ZAFFICO, its products and services, news, a photo and video gallery, the board and management team, and downloadable documents.
2. **Admin CMS**: a password-protected panel at `/admin` where authorised ZAFFICO staff create, edit, publish, and delete website content without writing code.

**In scope:** news and announcements, products and product categories, gallery albums (images and videos), team profiles, downloadable documents, admin user management, static About and Contact pages.

**Out of scope for version 1.0:** e-commerce or online payments, tender and procurement management, careers and job applications, editable static pages, homepage slider management, contact form storage, multi-language content, customer accounts on the public site. These can be added in later versions.

### 1.3 Definitions and abbreviations

| Term | Meaning |
| --- | --- |
| CMS | Content Management System |
| Admin | An authorised ZAFFICO staff member with access to the CMS |
| Visitor | Any member of the public using the website |
| Slug | A URL-friendly identifier made from a title, e.g. `pine-poles` |
| Published | Content that is visible on the public website |
| Draft | Content saved in the CMS but not visible to visitors |
| Filament | An open-source admin panel framework for Laravel |
| SEO | Search Engine Optimisation |

### 1.4 References

- Laravel documentation: <https://laravel.com/docs>
- Filament documentation: <https://filamentphp.com/docs>
- Tailwind CSS documentation: <https://tailwindcss.com/docs>
- IEEE 830 Recommended Practice for Software Requirements Specifications

### 1.5 Document overview

Section 2 describes the system as a whole. Section 3 lists the detailed functional requirements. Section 4 lists the non-functional requirements. Section 5 covers data requirements, and Section 6 covers external interfaces. Section 7 defines acceptance criteria.

---

## 2. Overall description

### 2.1 Product perspective

This is a new system that replaces or supplements any existing ZAFFICO web presence. It is a self-contained Laravel web application backed by a PostgreSQL database, with uploaded files stored on the server's file system (with the option to move them to cloud object storage later).

```mermaid
flowchart LR
    Visitor -->|HTTPS| PublicSite[Public Website]
    Admin -->|HTTPS + login| CMS["Admin CMS (/admin)"]
    PublicSite --> App[Laravel Application]
    CMS --> App
    App --> DB[(PostgreSQL)]
    App --> Files[File Storage]
```

### 2.2 Product functions (summary)

- Present company information (About, Contact).
- Publish and list news articles and announcements.
- Showcase products and services grouped by category.
- Display photo and video gallery albums.
- Show board and management team profiles.
- Provide downloadable documents such as annual reports and policies.
- Let admins manage all of the above content through a CMS.
- Let administrators manage CMS user accounts.

### 2.3 User classes and characteristics

| User class | Description | Technical skill | Access |
| --- | --- | --- | --- |
| Visitor | Customers, partners, investors, job seekers, the general public | Any | Public website only |
| Content Editor (Admin) | ZAFFICO communications or marketing staff | Basic computer literacy | CMS: manage content |
| Super Admin | ICT staff responsible for the system | Intermediate | CMS: manage content and admin users |

### 2.4 Operating environment

- **Server:** Linux or Windows server with PHP 8.3+, PostgreSQL 15+, a web server (Nginx or Apache), and Composer and Node.js for building.
- **Client:** current versions of Chrome, Edge, Firefox, and Safari on desktop and mobile.

### 2.5 Design and implementation constraints

- The system must be built with the Laravel framework (version 13).
- The CMS must be built with Filament.
- The database must be PostgreSQL.
- The front end must use Blade templates and Tailwind CSS.
- The system must follow ZAFFICO brand guidelines (logo, colours, typography) when supplied.

### 2.6 Assumptions and dependencies

- ZAFFICO will provide brand assets, initial content, product details, team photos, and documents.
- ZAFFICO will provide hosting and a domain name, plus an SSL certificate.
- Videos will be hosted externally (for example YouTube) and embedded by URL, to save server storage and bandwidth.

---

## 3. Functional requirements

Priorities: **High** = must have for launch, **Medium** = should have, **Low** = nice to have.

### 3.1 Public website

#### 3.1.1 Global layout and navigation

| ID | Requirement | Priority |
| --- | --- | --- |
| FR-PUB-01 | Every page shall show a header with the ZAFFICO logo and main navigation: Home, About, Products, News, Gallery, Team, Downloads, Contact. | High |
| FR-PUB-02 | Every page shall show a footer with contact details, quick links, social media links, and copyright. | High |
| FR-PUB-03 | Navigation shall collapse into a mobile menu on small screens. | High |
| FR-PUB-04 | Each page shall set a page title and meta description for SEO. | Medium |

#### 3.1.2 Home page

| ID | Requirement | Priority |
| --- | --- | --- |
| FR-HOME-01 | The home page shall show a hero section with a headline, a short introduction, and a call to action. | High |
| FR-HOME-02 | The home page shall show products marked as "featured". | High |
| FR-HOME-03 | The home page shall show the three most recent published news articles. | High |
| FR-HOME-04 | The home page shall show a short About summary with a link to the About page. | Medium |

#### 3.1.3 About and Contact (static)

| ID | Requirement | Priority |
| --- | --- | --- |
| FR-STAT-01 | The About page shall present company background, vision, mission, and core values. | High |
| FR-STAT-02 | The Contact page shall show the physical address, phone numbers, email addresses, and an embedded map. | High |
| FR-STAT-03 | Static page content is maintained by developers in version 1.0, not through the CMS. | High |

#### 3.1.4 News

| ID | Requirement | Priority |
| --- | --- | --- |
| FR-NEWS-01 | The News page shall list published articles, newest first, with cover image, title, date, and excerpt. | High |
| FR-NEWS-02 | The list shall be paginated (9 articles per page). | High |
| FR-NEWS-03 | Each article shall have its own page at `/news/{slug}` showing the full content. | High |
| FR-NEWS-04 | Articles that are drafts or have a future publish date shall not be visible. | High |
| FR-NEWS-05 | Article pages shall show links to other recent articles. | Low |

#### 3.1.5 Products and services

| ID | Requirement | Priority |
| --- | --- | --- |
| FR-PROD-01 | The Products page shall list all active products with image, name, and summary. | High |
| FR-PROD-02 | Visitors shall be able to filter products by category. | High |
| FR-PROD-03 | Each product shall have a detail page at `/products/{slug}` with full description and image. | High |
| FR-PROD-04 | Product detail pages shall include a call to action linking to the Contact page. | Medium |

#### 3.1.6 Gallery

| ID | Requirement | Priority |
| --- | --- | --- |
| FR-GAL-01 | The Gallery page shall list albums with cover image and title. | High |
| FR-GAL-02 | Each album page shall show its images and videos in a grid. | High |
| FR-GAL-03 | Clicking an image shall open it in a larger view (lightbox). | Medium |
| FR-GAL-04 | Video items shall be shown as embedded players from the stored video URL. | Medium |

#### 3.1.7 Team

| ID | Requirement | Priority |
| --- | --- | --- |
| FR-TEAM-01 | The Team page shall show two sections: Board of Directors and Management. | High |
| FR-TEAM-02 | Each profile shall show photo, name, and position, in the order set by admins. | High |
| FR-TEAM-03 | Visitors shall be able to view a member's biography (for example in an expandable panel or modal). | Medium |

#### 3.1.8 Downloads

| ID | Requirement | Priority |
| --- | --- | --- |
| FR-DOC-01 | The Downloads page shall list published documents grouped by category. | High |
| FR-DOC-02 | Each entry shall show title, category, publish date, file type, and file size. | High |
| FR-DOC-03 | Visitors shall be able to download or open each document. | High |

### 3.2 Admin CMS

#### 3.2.1 Authentication and access

| ID | Requirement | Priority |
| --- | --- | --- |
| FR-AUTH-01 | The CMS shall be at `/admin` and require email and password login. | High |
| FR-AUTH-02 | Only users marked as admins shall be able to access the CMS. | High |
| FR-AUTH-03 | Admins shall be able to log out and reset a forgotten password by email. | High |
| FR-AUTH-04 | Sessions shall expire after a period of inactivity (default 120 minutes). | Medium |
| FR-AUTH-05 | Super Admins shall be able to create, edit, deactivate, and delete admin users. | High |
| FR-AUTH-06 | Content Editors shall not be able to manage admin users. | Medium |

#### 3.2.2 Dashboard

| ID | Requirement | Priority |
| --- | --- | --- |
| FR-DASH-01 | After login, admins shall see a dashboard with counts of news articles, products, albums, team members, and documents. | Medium |
| FR-DASH-02 | The dashboard shall list the five most recently updated news articles. | Low |

#### 3.2.3 Common content management behaviour

These apply to every content type below.

| ID | Requirement | Priority |
| --- | --- | --- |
| FR-CMS-01 | Admins shall be able to create, view, edit, and delete records. | High |
| FR-CMS-02 | Lists shall support search, sorting, and pagination. | High |
| FR-CMS-03 | Required fields shall be validated, with clear error messages. | High |
| FR-CMS-04 | Slugs shall be generated automatically from the title or name, editable, and unique. | High |
| FR-CMS-05 | Deleting a record shall require confirmation. | High |
| FR-CMS-06 | Uploaded images shall be limited to JPG, PNG, and WebP, with a maximum of 5 MB each. | High |
| FR-CMS-07 | Where a display order matters, admins shall be able to reorder records by drag and drop. | Medium |

#### 3.2.4 Manage news

| ID | Requirement | Priority |
| --- | --- | --- |
| FR-CNEWS-01 | Fields: title, slug, excerpt, body (rich text with headings, lists, links, images), cover image, publish date, published status. | High |
| FR-CNEWS-02 | Admins shall be able to save an article as a draft or publish it. | High |
| FR-CNEWS-03 | Admins shall be able to schedule an article by setting a future publish date. | Medium |
| FR-CNEWS-04 | The news list shall be filterable by published or draft status. | Medium |

#### 3.2.5 Manage products and categories

| ID | Requirement | Priority |
| --- | --- | --- |
| FR-CPROD-01 | Admins shall be able to manage product categories (name, slug). | High |
| FR-CPROD-02 | Product fields: category, name, slug, summary, description (rich text), image, featured flag, active flag, display order. | High |
| FR-CPROD-03 | A category that still contains products shall not be deletable. | Medium |

#### 3.2.6 Manage gallery

| ID | Requirement | Priority |
| --- | --- | --- |
| FR-CGAL-01 | Album fields: title, slug, description, cover image, published flag. | High |
| FR-CGAL-02 | Within an album, admins shall be able to add items of type image (uploaded file) or video (YouTube or Vimeo URL), each with an optional caption. | High |
| FR-CGAL-03 | Admins shall be able to upload several images at once. | Medium |
| FR-CGAL-04 | Admins shall be able to reorder items within an album. | Medium |
| FR-CGAL-05 | Deleting an album shall delete its items and their files. | High |

#### 3.2.7 Manage team

| ID | Requirement | Priority |
| --- | --- | --- |
| FR-CTEAM-01 | Fields: name, position, group (Board or Management), photo, biography, display order, active flag. | High |
| FR-CTEAM-02 | Admins shall be able to reorder members within each group. | Medium |

#### 3.2.8 Manage documents

| ID | Requirement | Priority |
| --- | --- | --- |
| FR-CDOC-01 | Fields: title, category (for example Annual Report, Policy, Brochure, Other), file, publish date, published flag. | High |
| FR-CDOC-02 | Allowed file types: PDF, DOCX, XLSX; maximum size 20 MB. | High |
| FR-CDOC-03 | The system shall record the file size and type automatically on upload. | Medium |
| FR-CDOC-04 | Replacing or deleting a document shall remove the old file from storage. | Medium |

---

## 4. Non-functional requirements

### 4.1 Performance

| ID | Requirement |
| --- | --- |
| NFR-PERF-01 | Public pages shall load in under 3 seconds on a typical 4G mobile connection. |
| NFR-PERF-02 | Images shall be served at sensible sizes and lazy-loaded below the fold. |
| NFR-PERF-03 | The system shall support at least 200 concurrent visitors without noticeable slowdown. |

### 4.2 Security

| ID | Requirement |
| --- | --- |
| NFR-SEC-01 | The site shall be served only over HTTPS in production. |
| NFR-SEC-02 | Passwords shall be hashed with bcrypt (Laravel default). |
| NFR-SEC-03 | All forms shall be protected against CSRF; all output shall be escaped against XSS. |
| NFR-SEC-04 | Login attempts shall be rate-limited to block brute-force attacks. |
| NFR-SEC-05 | Uploads shall be validated by type and size and stored outside executable paths. |
| NFR-SEC-06 | In production, `APP_DEBUG` shall be `false` and secrets shall never be committed to version control. |

### 4.3 Usability and accessibility

| ID | Requirement |
| --- | --- |
| NFR-USE-01 | The public site shall be fully responsive (mobile, tablet, desktop). |
| NFR-USE-02 | The public site should meet WCAG 2.1 Level AA where practical (alt text, contrast, keyboard navigation). |
| NFR-USE-03 | A content editor with basic computer skills shall be able to publish a news article after less than 30 minutes of training. |

### 4.4 Reliability and availability

| ID | Requirement |
| --- | --- |
| NFR-REL-01 | Target availability: 99.5% per month, excluding planned maintenance. |
| NFR-REL-02 | The database and uploaded files shall be backed up at least daily, with backups kept for 30 days. |
| NFR-REL-03 | Errors shall be logged to Laravel's log for diagnosis. |

### 4.5 Maintainability

| ID | Requirement |
| --- | --- |
| NFR-MAIN-01 | Code shall follow Laravel conventions and be formatted with Laravel Pint. |
| NFR-MAIN-02 | Database changes shall be made only through migrations. |
| NFR-MAIN-03 | Core public pages and publishing rules shall be covered by automated feature tests. |
| NFR-MAIN-04 | Source code shall be kept in a Git repository. |

### 4.6 SEO

| ID | Requirement |
| --- | --- |
| NFR-SEO-01 | URLs shall be clean and readable, using slugs. |
| NFR-SEO-02 | The site shall provide `sitemap.xml` and `robots.txt`. |
| NFR-SEO-03 | News and product pages shall include Open Graph tags for social media sharing. |

---

## 5. Data requirements

### 5.1 Entity relationship overview

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email
        string password
        boolean is_admin
        boolean is_super_admin
    }
    NEWS_POSTS {
        bigint id PK
        string title
        string slug
        text excerpt
        text body
        string cover_image
        timestamp published_at
        boolean is_published
    }
    PRODUCT_CATEGORIES {
        bigint id PK
        string name
        string slug
    }
    PRODUCTS {
        bigint id PK
        bigint product_category_id FK
        string name
        string slug
        text summary
        text description
        string image
        boolean is_featured
        boolean is_active
        int sort_order
    }
    GALLERY_ALBUMS {
        bigint id PK
        string title
        string slug
        text description
        string cover_image
        boolean is_published
    }
    GALLERY_ITEMS {
        bigint id PK
        bigint gallery_album_id FK
        string type
        string image_path
        string video_url
        string caption
        int sort_order
    }
    TEAM_MEMBERS {
        bigint id PK
        string name
        string position
        string group
        string photo
        text bio
        int sort_order
        boolean is_active
    }
    DOCUMENTS {
        bigint id PK
        string title
        string category
        string file_path
        string mime_type
        bigint file_size
        timestamp published_at
        boolean is_published
    }
    PRODUCT_CATEGORIES ||--o{ PRODUCTS : contains
    GALLERY_ALBUMS ||--o{ GALLERY_ITEMS : contains
```

See [technical-design.md](technical-design.md) for the full data dictionary.

### 5.2 Data retention

- Content stays until an admin deletes it.
- Deleting a record also deletes its uploaded files.

---

## 6. External interface requirements

### 6.1 User interfaces

- **Public site:** custom design in Blade and Tailwind CSS that follows ZAFFICO branding.
- **CMS:** Filament's standard admin interface, with the ZAFFICO logo and brand colour applied.

### 6.2 Software interfaces

| Interface | Purpose |
| --- | --- |
| PostgreSQL | Main data store |
| Local or S3-compatible storage | Uploaded images and documents |
| SMTP mail server | Admin password-reset emails |
| YouTube / Vimeo | Embedded gallery videos |
| Google Maps embed | Map on the Contact page |

### 6.3 Communication interfaces

- HTTPS (TLS 1.2+) for all traffic.

---

## 7. Acceptance criteria

The system is accepted for launch when:

1. All **High** priority functional requirements are implemented and pass user acceptance testing with ZAFFICO staff.
2. A content editor can create, publish, edit, and delete each content type without developer help.
3. Draft and scheduled content never appears on the public site.
4. The public site passes manual checks on Chrome, Edge, Firefox, and Safari, on both mobile and desktop.
5. Automated tests pass.
6. Production security settings are confirmed (HTTPS, debug off, strong admin passwords, backups configured).

---

## 8. Future enhancements (post version 1.0)

- Tenders and procurement notices
- Careers and online job applications
- CMS-editable static pages and homepage slider
- Contact form with messages stored in the CMS
- Multi-language support
- Role-based permissions with finer control (for example Filament Shield)
- Analytics dashboard
