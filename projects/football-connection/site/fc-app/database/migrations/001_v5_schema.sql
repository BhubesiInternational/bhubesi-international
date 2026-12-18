-- Football Connection platform database (SQLite)
PRAGMA foreign_keys = ON;

CREATE TABLE IF NOT EXISTS users (
  id INTEGER PRIMARY KEY,
  email TEXT NOT NULL UNIQUE,
  hash TEXT NOT NULL DEFAULT '',
  pwv INTEGER NOT NULL DEFAULT 0,
  name TEXT NOT NULL DEFAULT '',
  dob TEXT NOT NULL DEFAULT '',
  phone TEXT NOT NULL DEFAULT '',
  whatsapp TEXT NOT NULL DEFAULT '',
  city TEXT NOT NULL DEFAULT '',
  club TEXT NOT NULL DEFAULT '',
  status TEXT NOT NULL DEFAULT 'unverified',   -- unverified, guardian_pending, active, suspended, removed, invited
  staff_role TEXT NOT NULL DEFAULT '',         -- '', owner, editor, moderator
  is_minor INTEGER NOT NULL DEFAULT 0,
  guardian_name TEXT NOT NULL DEFAULT '',
  guardian_email TEXT NOT NULL DEFAULT '',
  guardian_phone TEXT NOT NULL DEFAULT '',
  guardian_consent_at TEXT NOT NULL DEFAULT '',
  popia_consent_at TEXT NOT NULL DEFAULT '',
  updates_opt_in INTEGER NOT NULL DEFAULT 0,
  member_code TEXT NOT NULL DEFAULT '',
  delete_requested_at TEXT NOT NULL DEFAULT '',
  created TEXT NOT NULL,
  last_login TEXT NOT NULL DEFAULT '',
  pw_changed TEXT NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS branches (
  id INTEGER PRIMARY KEY,
  name TEXT NOT NULL,
  slug TEXT NOT NULL UNIQUE,
  club TEXT NOT NULL DEFAULT 'Orlando Pirates',
  region TEXT NOT NULL DEFAULT '',
  city TEXT NOT NULL DEFAULT '',
  meeting_place TEXT NOT NULL DEFAULT '',
  meeting_time TEXT NOT NULL DEFAULT '',
  about TEXT NOT NULL DEFAULT '',
  whatsapp_link TEXT NOT NULL DEFAULT '',
  status TEXT NOT NULL DEFAULT 'pending',      -- pending, active, inactive
  created_by INTEGER,
  created TEXT NOT NULL
);

-- One account can hold several approved roles (Q6)
CREATE TABLE IF NOT EXISTS roles (
  id INTEGER PRIMARY KEY,
  user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  role TEXT NOT NULL,                          -- supporter, member, branch_exec, business, partner, legend
  branch_id INTEGER REFERENCES branches(id) ON DELETE CASCADE,
  profile_id INTEGER,
  status TEXT NOT NULL DEFAULT 'pending',      -- pending, approved, rejected, ended
  detail TEXT NOT NULL DEFAULT '',             -- applicant's note (e.g. position, CIPC number)
  decided_by TEXT NOT NULL DEFAULT '',
  decided_at TEXT NOT NULL DEFAULT '',
  decision_note TEXT NOT NULL DEFAULT '',
  created TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS profiles (
  id INTEGER PRIMARY KEY,
  user_id INTEGER REFERENCES users(id) ON DELETE SET NULL,
  type TEXT NOT NULL,                          -- member, legend, business, partner
  slug TEXT NOT NULL UNIQUE,
  display_name TEXT NOT NULL,
  nickname TEXT NOT NULL DEFAULT '',
  headline TEXT NOT NULL DEFAULT '',
  bio TEXT NOT NULL DEFAULT '',
  city TEXT NOT NULL DEFAULT '',
  club TEXT NOT NULL DEFAULT '',
  position TEXT NOT NULL DEFAULT '',
  years_active TEXT NOT NULL DEFAULT '',
  honours TEXT NOT NULL DEFAULT '',
  organisation TEXT NOT NULL DEFAULT '',
  cipc TEXT NOT NULL DEFAULT '',
  website TEXT NOT NULL DEFAULT '',
  whatsapp_public TEXT NOT NULL DEFAULT '',
  avatar TEXT NOT NULL DEFAULT '',
  status TEXT NOT NULL DEFAULT 'draft',        -- draft, pending, published, hidden
  verified INTEGER NOT NULL DEFAULT 0,
  managed_by_fc INTEGER NOT NULL DEFAULT 0,
  approved_by_subject TEXT NOT NULL DEFAULT '',-- legend/family approval of the text (date + by whom)
  research_note TEXT NOT NULL DEFAULT '',
  views INTEGER NOT NULL DEFAULT 0,
  created TEXT NOT NULL,
  updated TEXT NOT NULL DEFAULT ''
);

CREATE TABLE IF NOT EXISTS opportunities (
  id INTEGER PRIMARY KEY,
  profile_id INTEGER REFERENCES profiles(id) ON DELETE CASCADE,
  user_id INTEGER REFERENCES users(id) ON DELETE SET NULL,
  title TEXT NOT NULL,
  category TEXT NOT NULL,                      -- trial, job, sponsorship, partnership, event, volunteer
  description TEXT NOT NULL DEFAULT '',
  location TEXT NOT NULL DEFAULT '',
  deadline TEXT NOT NULL DEFAULT '',
  status TEXT NOT NULL DEFAULT 'open',         -- open, closed, removed
  created TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS listings (
  id INTEGER PRIMARY KEY,
  profile_id INTEGER REFERENCES profiles(id) ON DELETE CASCADE,
  user_id INTEGER REFERENCES users(id) ON DELETE SET NULL,
  title TEXT NOT NULL,
  category TEXT NOT NULL DEFAULT '',
  description TEXT NOT NULL DEFAULT '',
  price_text TEXT NOT NULL DEFAULT '',
  area TEXT NOT NULL DEFAULT '',
  status TEXT NOT NULL DEFAULT 'active',       -- active, paused, removed
  created TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS quotes (
  id INTEGER PRIMARY KEY,
  listing_id INTEGER REFERENCES listings(id) ON DELETE CASCADE,
  from_user INTEGER REFERENCES users(id) ON DELETE SET NULL,
  message TEXT NOT NULL,
  status TEXT NOT NULL DEFAULT 'new',          -- new, replied, closed
  created TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS branch_posts (
  id INTEGER PRIMARY KEY,
  branch_id INTEGER NOT NULL REFERENCES branches(id) ON DELETE CASCADE,
  user_id INTEGER REFERENCES users(id) ON DELETE SET NULL,
  kind TEXT NOT NULL DEFAULT 'notice',         -- notice, event
  title TEXT NOT NULL,
  body TEXT NOT NULL DEFAULT '',
  event_date TEXT NOT NULL DEFAULT '',
  location TEXT NOT NULL DEFAULT '',
  members_only INTEGER NOT NULL DEFAULT 1,
  created TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS memorials (
  id INTEGER PRIMARY KEY,
  slug TEXT NOT NULL UNIQUE,
  name TEXT NOT NULL,
  kind TEXT NOT NULL DEFAULT 'supporter',      -- supporter, legend, executive, collective, other
  club TEXT NOT NULL DEFAULT '',
  branch TEXT NOT NULL DEFAULT '',
  born TEXT NOT NULL DEFAULT '',
  passed TEXT NOT NULL DEFAULT '',             -- YYYY-MM-DD when known (anniversaries)
  passed_text TEXT NOT NULL DEFAULT '',
  tribute TEXT NOT NULL DEFAULT '',
  photo TEXT NOT NULL DEFAULT '',
  status TEXT NOT NULL DEFAULT 'nominated',    -- nominated, approved, hidden, declined
  family_ok INTEGER NOT NULL DEFAULT 0,
  submitted_by INTEGER REFERENCES users(id) ON DELETE SET NULL,
  submitter_name TEXT NOT NULL DEFAULT '',
  submitter_email TEXT NOT NULL DEFAULT '',
  submitter_phone TEXT NOT NULL DEFAULT '',
  relationship TEXT NOT NULL DEFAULT '',
  evidence TEXT NOT NULL DEFAULT '',
  decided_by TEXT NOT NULL DEFAULT '',
  decided_at TEXT NOT NULL DEFAULT '',
  decision_note TEXT NOT NULL DEFAULT '',
  created TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS memorial_messages (
  id INTEGER PRIMARY KEY,
  memorial_id INTEGER NOT NULL REFERENCES memorials(id) ON DELETE CASCADE,
  user_id INTEGER REFERENCES users(id) ON DELETE SET NULL,
  name TEXT NOT NULL,
  message TEXT NOT NULL DEFAULT '',
  candle INTEGER NOT NULL DEFAULT 1,
  status TEXT NOT NULL DEFAULT 'pending',      -- pending, approved, rejected
  ip TEXT NOT NULL DEFAULT '',
  created TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS rights (
  id INTEGER PRIMARY KEY,
  user_id INTEGER REFERENCES users(id) ON DELETE SET NULL,
  title TEXT NOT NULL,
  asset_type TEXT NOT NULL,
  usage_scope TEXT NOT NULL DEFAULT '',
  territory TEXT NOT NULL DEFAULT '',
  description TEXT NOT NULL DEFAULT '',
  file TEXT NOT NULL DEFAULT '',
  status TEXT NOT NULL DEFAULT 'submitted',    -- submitted, in_review, cleared, rejected
  reviewer_notes TEXT NOT NULL DEFAULT '',
  reviewed_by TEXT NOT NULL DEFAULT '',
  reviewed_at TEXT NOT NULL DEFAULT '',
  created TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS documents (
  id INTEGER PRIMARY KEY,
  user_id INTEGER NOT NULL REFERENCES users(id) ON DELETE CASCADE,
  label TEXT NOT NULL,
  file TEXT NOT NULL,
  created TEXT NOT NULL
);

CREATE TABLE IF NOT EXISTS badges (
  id INTEGER PRIMARY KEY,
  name TEXT NOT NULL,
  tier TEXT NOT NULL DEFAULT 'bronze',
  description TEXT NOT NULL DEFAULT ''
);
CREATE TABLE IF NOT EXISTS profile_badges (
  id INTEGER PRIMARY KEY,
  profile_id INTEGER NOT NULL REFERENCES profiles(id) ON DELETE CASCADE,
  badge_id INTEGER NOT NULL REFERENCES badges(id) ON DELETE CASCADE,
  awarded_by TEXT NOT NULL DEFAULT '',
  created TEXT NOT NULL,
  UNIQUE(profile_id, badge_id)
);

CREATE TABLE IF NOT EXISTS tokens (
  hash TEXT PRIMARY KEY,
  purpose TEXT NOT NULL,                       -- verify, guardian, reset, invite, setup
  email TEXT NOT NULL,
  expires INTEGER NOT NULL
);
CREATE TABLE IF NOT EXISTS attempts (
  k TEXT PRIMARY KEY,
  n INTEGER NOT NULL,
  last INTEGER NOT NULL
);
CREATE TABLE IF NOT EXISTS activity (
  id INTEGER PRIMARY KEY,
  t TEXT NOT NULL,
  who TEXT NOT NULL,
  ip TEXT NOT NULL,
  action TEXT NOT NULL,
  detail TEXT NOT NULL DEFAULT ''
);
CREATE TABLE IF NOT EXISTS meta (k TEXT PRIMARY KEY, v TEXT NOT NULL);

CREATE INDEX IF NOT EXISTS ix_roles_user ON roles(user_id);
CREATE INDEX IF NOT EXISTS ix_roles_branch ON roles(branch_id, role, status);
CREATE INDEX IF NOT EXISTS ix_profiles_type ON profiles(type, status);
CREATE INDEX IF NOT EXISTS ix_mem_status ON memorials(status, passed);
CREATE INDEX IF NOT EXISTS ix_msgs ON memorial_messages(memorial_id, status);
