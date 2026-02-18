# AI Track – Database Tables & SQL (MySQL)

## Kitni tables banani hain? → **3 tables** (sirf tracking ke liye)

---

## 1. Table: `sites`
**Columns:**

| Column       | Type           | Nullable | Extra                    |
|-------------|----------------|----------|--------------------------|
| id          | BIGINT UNSIGNED| No       | AUTO_INCREMENT, PRIMARY KEY |
| name        | VARCHAR(255)   | No       |                          |
| domain      | VARCHAR(255)   | Yes      |                          |
| api_key     | VARCHAR(64)    | No       | UNIQUE                   |
| created_at  | TIMESTAMP      | Yes      |                          |
| updated_at  | TIMESTAMP      | Yes      |                          |

---

## 2. Table: `visitors`
**Columns:**

| Column         | Type           | Nullable | Extra                    |
|----------------|----------------|----------|--------------------------|
| id             | BIGINT UNSIGNED| No       | AUTO_INCREMENT, PRIMARY KEY |
| site_id        | BIGINT UNSIGNED| No       | FOREIGN KEY → sites(id)  |
| visitor_uuid   | VARCHAR(64)    | No       | INDEX                    |
| ip_address     | VARCHAR(45)    | Yes      | (user IP)                |
| user_agent     | TEXT           | Yes      | (browser)                |
| first_seen_at  | TIMESTAMP      | Yes      |                          |
| last_seen_at   | TIMESTAMP      | Yes      |                          |
| lead_name      | VARCHAR(255)   | Yes      | (form se auto fill)      |
| lead_email     | VARCHAR(255)   | Yes      | (form se auto fill)      |
| lead_phone     | VARCHAR(255)   | Yes      | (form se auto fill)      |
| notes          | TEXT           | Yes      |                          |
| created_at     | TIMESTAMP      | Yes      |                          |
| updated_at     | TIMESTAMP      | Yes      |                          |

**Unique:** (site_id, visitor_uuid)

---

## 3. Table: `tracking_events`
**Columns:**

| Column             | Type           | Nullable | Extra                    |
|-------------------|----------------|----------|--------------------------|
| id                | BIGINT UNSIGNED| No       | AUTO_INCREMENT, PRIMARY KEY |
| site_id           | BIGINT UNSIGNED| No       | FOREIGN KEY → sites(id)  |
| visitor_uuid      | VARCHAR(64)    | No       | INDEX                    |
| event_type        | VARCHAR(32)    | No       | (page_view, page_leave, click, search) |
| event_value       | TEXT           | Yes      |                          |
| page_url          | TEXT           | Yes      |                          |
| page_title        | VARCHAR(500)   | Yes      |                          |
| time_spent_seconds| INT UNSIGNED   | Yes      |                          |
| referrer          | TEXT           | Yes      |                          |
| created_at        | TIMESTAMP      | Yes      |                          |

**Index:** (site_id, visitor_uuid, created_at)

---

## Ready MySQL queries (order mein chalao)

Pehle database select karein, phir neeche wale queries run karein:

```sql
-- 1) Sites
CREATE TABLE sites (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    domain VARCHAR(255) NULL,
    api_key VARCHAR(64) NOT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    UNIQUE KEY sites_api_key_unique (api_key)
);

-- 2) Visitors (sites ke baad)
CREATE TABLE visitors (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    site_id BIGINT UNSIGNED NOT NULL,
    visitor_uuid VARCHAR(64) NOT NULL,
    ip_address VARCHAR(45) NULL,
    user_agent TEXT NULL,
    first_seen_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    last_seen_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    lead_name VARCHAR(255) NULL,
    lead_email VARCHAR(255) NULL,
    lead_phone VARCHAR(255) NULL,
    notes TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    KEY visitors_site_id_foreign (site_id),
    KEY visitors_visitor_uuid_index (visitor_uuid),
    UNIQUE KEY visitors_site_id_visitor_uuid_unique (site_id, visitor_uuid),
    CONSTRAINT visitors_site_id_foreign FOREIGN KEY (site_id) REFERENCES sites (id) ON DELETE CASCADE
);

-- 3) Tracking events (visitors ke baad)
CREATE TABLE tracking_events (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
    site_id BIGINT UNSIGNED NOT NULL,
    visitor_uuid VARCHAR(64) NOT NULL,
    event_type VARCHAR(32) NOT NULL,
    event_value TEXT NULL,
    page_url TEXT NULL,
    page_title VARCHAR(500) NULL,
    time_spent_seconds INT UNSIGNED NULL,
    referrer TEXT NULL,
    created_at TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
    KEY tracking_events_site_id_foreign (site_id),
    KEY tracking_events_visitor_uuid_index (visitor_uuid),
    KEY tracking_events_site_id_visitor_uuid_created_at_index (site_id, visitor_uuid, created_at),
    CONSTRAINT tracking_events_site_id_foreign FOREIGN KEY (site_id) REFERENCES sites (id) ON DELETE CASCADE
);
```

---

## Summary

| # | Table name        | Columns (count) |
|---|-------------------|------------------|
| 1 | **sites**         | 6  (id, name, domain, api_key, created_at, updated_at) |
| 2 | **visitors**      | 13 (id, site_id, visitor_uuid, ip_address, user_agent, first_seen_at, last_seen_at, lead_name, lead_email, lead_phone, notes, created_at, updated_at) |
| 3 | **tracking_events**| 10 (id, site_id, visitor_uuid, event_type, event_value, page_url, page_title, time_spent_seconds, referrer, created_at) |

**Total: 3 tables.** Order: pehle `sites`, phir `visitors`, phir `tracking_events`.

**Agar `visitors` pehle se bana hai (bina ip_address):** ye chalao:
```sql
ALTER TABLE visitors
    ADD COLUMN ip_address VARCHAR(45) NULL AFTER visitor_uuid,
    ADD COLUMN user_agent TEXT NULL AFTER ip_address;
```
