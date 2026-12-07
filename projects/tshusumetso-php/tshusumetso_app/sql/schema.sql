-- Tshusumetso website and client portal: MySQL 5.7+ / MariaDB 10.3+ schema.
-- Import once in cPanel → phpMyAdmin → (your database) → Import. Safe to re-run: every table is created only if missing.

SET NAMES utf8mb4;

-- People who can sign in to the portal. role: client, credit_analyst or admin.
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  email VARCHAR(160) NOT NULL,
  full_name VARCHAR(160) NOT NULL DEFAULT '',
  password_hash VARCHAR(255) NULL,
  role ENUM('client','credit_analyst','admin') NOT NULL DEFAULT 'client',
  status ENUM('invited','active','disabled') NOT NULL DEFAULT 'invited',
  email_verified_at DATETIME NULL,
  totp_secret TEXT NULL,             -- encrypted with app_key
  totp_enabled_at DATETIME NULL,
  totp_last_step BIGINT NULL,        -- last accepted time step, so a code cannot be replayed
  recovery_codes TEXT NULL,          -- JSON list of hashed one-time codes
  failed_logins INT UNSIGNED NOT NULL DEFAULT 0,
  locked_until DATETIME NULL,
  last_login_at DATETIME NULL,
  password_changed_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY users_email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Single-use links and codes: invitations, password resets and email verification. Only hashes are stored.
CREATE TABLE IF NOT EXISTS auth_tokens (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id INT UNSIGNED NOT NULL,
  type ENUM('invite','reset','verify') NOT NULL,
  token_hash CHAR(64) NOT NULL,
  expires_at DATETIME NOT NULL,
  used_at DATETIME NULL,
  attempts INT UNSIGNED NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY auth_tokens_lookup (token_hash),
  KEY auth_tokens_user (user_id, type),
  CONSTRAINT auth_tokens_user_fk FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS rate_limits (
  bucket CHAR(64) NOT NULL PRIMARY KEY,
  hits INT UNSIGNED NOT NULL DEFAULT 0,
  reset_at DATETIME NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A client file: one per client organisation, linked to the client's portal login by email.
-- stage: onboarding → verification → committee → approved | declined
CREATE TABLE IF NOT EXISTS clients (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  company_name VARCHAR(200) NOT NULL,
  registration_number VARCHAR(80) NOT NULL DEFAULT '',
  client_user_email VARCHAR(160) NOT NULL,
  signatory_name VARCHAR(160) NOT NULL DEFAULT '',
  signatory_email VARCHAR(160) NOT NULL DEFAULT '',
  signatory_capacity VARCHAR(160) NOT NULL DEFAULT '',
  stage ENUM('onboarding','verification','committee','approved','declined') NOT NULL DEFAULT 'onboarding',
  gates TEXT NOT NULL,               -- JSON: [{gate, status, notes, updated_date}] for gates 0..7
  self_registered TINYINT(1) NOT NULL DEFAULT 0,
  onboarding_request_id INT UNSIGNED NULL,
  submitted_for_verification_at DATETIME NULL,
  closed_at DATETIME NULL,          -- engagement closed: capital deployed or rejected and all parties satisfied
  closed_outcome VARCHAR(20) NULL,   -- deployed, rejected or withdrawn (CLOSE_OUTCOMES)
  closed_by_email VARCHAR(160) NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY clients_user (client_user_email),
  KEY clients_stage (stage)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- The portal's onboarding pack (company profile, ownership, contacts, projects, stakeholders, risks, conflicts).
CREATE TABLE IF NOT EXISTS onboarding (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  client_id INT UNSIGNED NOT NULL,
  data MEDIUMTEXT NOT NULL,          -- JSON
  status ENUM('draft','submitted') NOT NULL DEFAULT 'draft',
  submitted_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY onboarding_client (client_id),
  CONSTRAINT onboarding_client_fk FOREIGN KEY (client_id) REFERENCES clients (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Each client's own mutual NDA and non-circumvention agreement, signed electronically. Wording: content/agreements/.
CREATE TABLE IF NOT EXISTS agreements (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  client_id INT UNSIGNED NOT NULL,
  agreement_type ENUM('mutual_nda','non_circumvention') NOT NULL,
  reference VARCHAR(40) NOT NULL,    -- random and unique to this client's agreement, e.g. NDA-2026-7K4QM2XD
  status ENUM('pending','signed') NOT NULL DEFAULT 'pending',
  purpose VARCHAR(600) NOT NULL DEFAULT '',  -- this client's engagement, set by staff
  term_months INT UNSIGNED NOT NULL DEFAULT 36,
  confidentiality_years INT UNSIGNED NOT NULL DEFAULT 5,
  non_circumvention_months INT UNSIGNED NOT NULL DEFAULT 0,
  terms_text MEDIUMTEXT NULL,        -- the exact wording the client signed, with this client's details filled in
  terms_sha256 CHAR(64) NOT NULL DEFAULT '',  -- fingerprint of terms_text
  template_version VARCHAR(20) NOT NULL DEFAULT '',  -- which version of content/agreements/*.txt was used
  signatory_name VARCHAR(200) NOT NULL DEFAULT '',
  signatory_capacity VARCHAR(200) NOT NULL DEFAULT '',
  signatory_email VARCHAR(160) NOT NULL DEFAULT '',
  signature VARCHAR(200) NOT NULL DEFAULT '',
  signed_at DATETIME NULL,
  effective_until DATETIME NULL,
  signer_ip VARCHAR(45) NOT NULL DEFAULT '',
  signer_user_agent VARCHAR(300) NOT NULL DEFAULT '',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY agreements_client_type (client_id, agreement_type),
  UNIQUE KEY agreements_reference (reference),
  CONSTRAINT agreements_client_fk FOREIGN KEY (client_id) REFERENCES clients (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Due diligence documents. Files are kept outside public_html (tshusumetso_app/storage/uploads) and are
-- deleted when the pack is released to the credit committee.
CREATE TABLE IF NOT EXISTS documents (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  client_id INT UNSIGNED NOT NULL,
  title VARCHAR(200) NOT NULL,
  category VARCHAR(40) NOT NULL,
  stored_name VARCHAR(80) NOT NULL,
  file_name VARCHAR(300) NOT NULL,
  mime_type VARCHAR(120) NOT NULL DEFAULT '',
  file_size BIGINT UNSIGNED NOT NULL DEFAULT 0,
  sha256 CHAR(64) NOT NULL DEFAULT '',
  uploaded_by_email VARCHAR(160) NOT NULL DEFAULT '',
  status ENUM('pending','verified','rejected') NOT NULL DEFAULT 'pending',
  review_notes TEXT NULL,
  reviewer_email VARCHAR(160) NOT NULL DEFAULT '',
  reviewed_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY documents_client (client_id),
  KEY documents_status (status),
  CONSTRAINT documents_client_fk FOREIGN KEY (client_id) REFERENCES clients (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- A pack released to the credit committee, and the committee's decision.
CREATE TABLE IF NOT EXISTS credit_submissions (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  client_id INT UNSIGNED NOT NULL,
  reference VARCHAR(40) NOT NULL,     -- random, e.g. CC-2026-7K4QM2XD: reveals nothing about other clients
  company_name VARCHAR(200) NOT NULL,
  submitted_by_email VARCHAR(160) NOT NULL DEFAULT '',
  submitted_at DATETIME NOT NULL,
  status ENUM('submitted','in_review','approved','declined','referred') NOT NULL DEFAULT 'submitted',
  documents_count INT UNSIGNED NOT NULL DEFAULT 0,
  documents_summary TEXT NULL,       -- JSON [{title, category}]
  gates_snapshot TEXT NULL,          -- JSON
  purge_status ENUM('pending','complete') NOT NULL DEFAULT 'pending',
  purge_at DATETIME NULL,
  purge_summary VARCHAR(300) NOT NULL DEFAULT '',
  decision_notes TEXT NULL,
  decided_by_email VARCHAR(160) NOT NULL DEFAULT '',
  decided_at DATETIME NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY credit_submissions_reference (reference),
  KEY credit_submissions_client (client_id),
  CONSTRAINT credit_submissions_client_fk FOREIGN KEY (client_id) REFERENCES clients (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- The audit trail: every action in the portal.
CREATE TABLE IF NOT EXISTS activity (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  client_id INT UNSIGNED NULL,
  actor_email VARCHAR(160) NOT NULL DEFAULT '',
  actor_name VARCHAR(160) NOT NULL DEFAULT '',
  actor_role VARCHAR(20) NOT NULL DEFAULT '',
  action VARCHAR(200) NOT NULL,
  detail VARCHAR(500) NOT NULL DEFAULT '',
  ip VARCHAR(45) NOT NULL DEFAULT '',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY activity_client (client_id, created_at),
  KEY activity_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Website: the contact form.
CREATE TABLE IF NOT EXISTS web_enquiries (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  reference VARCHAR(24) NOT NULL,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(160) NOT NULL,
  organisation VARCHAR(160) NOT NULL DEFAULT '',
  message TEXT NOT NULL,
  source_page VARCHAR(120) NOT NULL DEFAULT '',
  status ENUM('new','in_progress','closed') NOT NULL DEFAULT 'new',
  handled_by_email VARCHAR(160) NOT NULL DEFAULT '',
  staff_notes TEXT NULL,
  ip VARCHAR(45) NOT NULL DEFAULT '',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY web_enquiries_reference (reference),
  KEY web_enquiries_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Website: the client onboarding form.
CREATE TABLE IF NOT EXISTS onboarding_requests (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  reference VARCHAR(24) NOT NULL,
  entity_type VARCHAR(20) NOT NULL,
  legal_name VARCHAR(160) NOT NULL,
  trading_name VARCHAR(160) NOT NULL DEFAULT '',
  reg_number VARCHAR(60) NOT NULL DEFAULT '',
  vat_number VARCHAR(40) NOT NULL DEFAULT '',
  physical_address VARCHAR(400) NOT NULL,
  postal_address VARCHAR(400) NOT NULL DEFAULT '',
  contact_person VARCHAR(120) NOT NULL,
  position VARCHAR(120) NOT NULL DEFAULT '',
  email VARCHAR(160) NOT NULL,
  mobile VARCHAR(40) NOT NULL,
  website_url VARCHAR(200) NOT NULL DEFAULT '',
  industry VARCHAR(200) NOT NULL DEFAULT '',
  referred_by VARCHAR(160) NOT NULL DEFAULT '',
  services TEXT NOT NULL,            -- JSON list
  project_name VARCHAR(160) NOT NULL,
  sector VARCHAR(200) NOT NULL,
  sector_other VARCHAR(160) NOT NULL DEFAULT '',
  project_stage VARCHAR(30) NOT NULL,
  funding_amount VARCHAR(40) NOT NULL DEFAULT '',
  funding_currency VARCHAR(10) NOT NULL DEFAULT 'ZAR',
  countries TEXT NOT NULL,           -- JSON list
  country_other VARCHAR(160) NOT NULL DEFAULT '',
  funders VARCHAR(300) NOT NULL DEFAULT '',
  timeline VARCHAR(160) NOT NULL DEFAULT '',
  summary TEXT NULL,
  docs_ready TEXT NULL,              -- JSON list
  terms_ack TINYINT(1) NOT NULL DEFAULT 0,
  consent TINYINT(1) NOT NULL DEFAULT 0,
  signature_name VARCHAR(120) NOT NULL,
  signed_date DATE NOT NULL,
  status ENUM('new','reviewing','invited','declined') NOT NULL DEFAULT 'new',
  reviewed_by_email VARCHAR(160) NOT NULL DEFAULT '',
  staff_notes TEXT NULL,
  client_id INT UNSIGNED NULL,       -- set when the request is turned into a portal invitation
  ip VARCHAR(45) NOT NULL DEFAULT '',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  UNIQUE KEY onboarding_requests_reference (reference),
  KEY onboarding_requests_status (status)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
