<?php
// Client documents: upload checks, private storage, removal and staff download.

declare(strict_types=1);

const DOC_CATEGORIES = ['Company registration', 'Tax', 'B-BBEE', 'Financials', 'Ownership', 'Project evidence', 'Insurance', 'Other'];

const DOC_EXTENSIONS = [
    'pdf' => ['application/pdf'],
    'png' => ['image/png'],
    'jpg' => ['image/jpeg'],
    'jpeg' => ['image/jpeg'],
    'doc' => ['application/msword', 'application/vnd.ms-office', 'application/CDFV2', 'application/x-ole-storage'],
    'docx' => ['application/vnd.openxmlformats-officedocument.wordprocessingml.document', 'application/zip', 'application/octet-stream'],
    'xlsx' => ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/zip', 'application/octet-stream'],
    'csv' => ['text/csv', 'text/plain', 'application/csv', 'text/x-comma-separated-values'],
];

const DOC_STATUS_LABELS = ['pending' => 'Awaiting review', 'verified' => 'Verified', 'rejected' => 'Query raised'];

function upload_dir(): string
{
    $dir = STORAGE . '/uploads';
    if (!is_dir($dir)) mkdir($dir, 0750, true);
    return $dir;
}

function documents_editable(array $client): bool
{
    return in_array($client['stage'], ['onboarding', 'verification'], true);
}

function upload_document(array $user, array $client, array $file, string $title, string $category): void
{
    if (!documents_editable($client)) abort(409, 'Documents can only be added while the file is at onboarding or verification.');
    if (!in_array($category, DOC_CATEGORIES, true)) abort(422, 'Choose a document category.');
    $max = (int) config('portal.max_upload_mb', 20) * 1024 * 1024;
    $err = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);
    if ($err === UPLOAD_ERR_NO_FILE) abort(422, 'Choose a file to upload.');
    if ($err === UPLOAD_ERR_INI_SIZE || $err === UPLOAD_ERR_FORM_SIZE || ($file['size'] ?? 0) > $max) {
        abort(422, 'That file is larger than ' . config('portal.max_upload_mb', 20) . ' MB.');
    }
    if ($err !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) abort(422, 'The upload did not complete. Please try again.');

    $original = mb_substr(basename(str_replace('\\', '/', (string) $file['name'])), 0, 250);
    $ext = strtolower(pathinfo($original, PATHINFO_EXTENSION));
    if (!isset(DOC_EXTENSIONS[$ext])) abort(422, 'Upload a PDF, image (PNG or JPG), Word, Excel or CSV file.');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']) ?: 'application/octet-stream';
    if (!in_array($mime, DOC_EXTENSIONS[$ext], true)) abort(422, 'That file does not look like a .' . $ext . ' file. Please check it and try again.');

    $stored = bin2hex(random_bytes(16)) . '.' . $ext;
    $target = upload_dir() . '/' . $stored;
    if (!move_uploaded_file($file['tmp_name'], $target)) abort(500, 'The file could not be saved. Please try again.');
    chmod($target, 0640);
    $title = trim($title) !== '' ? mb_substr(trim($title), 0, 200) : mb_substr(pathinfo($original, PATHINFO_FILENAME), 0, 200);
    db_insert('documents', [
        'client_id' => $client['id'],
        'title' => $title,
        'category' => $category,
        'stored_name' => $stored,
        'file_name' => $original,
        'mime_type' => $mime,
        'file_size' => filesize($target),
        'sha256' => hash_file('sha256', $target),
        'uploaded_by_email' => $user['email'],
    ]);
    log_activity((int) $client['id'], $user, 'Uploaded a document', "{$title} ({$category})");
}

function find_document(int $id): array
{
    $doc = db_one('SELECT * FROM documents WHERE id = ?', [$id]);
    if (!$doc) abort(404, 'That document does not exist, or was removed when the pack went to the credit committee.');
    return $doc;
}

function delete_document_file(array $doc): void
{
    $path = upload_dir() . '/' . basename($doc['stored_name']);
    if (is_file($path)) unlink($path);
}

function remove_document(array $user, array $client, array $doc): void
{
    if (!documents_editable($client)) abort(409, 'Documents can only be removed while the file is at onboarding or verification.');
    if (!is_staff($user) && $doc['status'] === 'verified') abort(409, 'A verified document cannot be removed. Contact your credit analyst.');
    delete_document_file($doc);
    db_run('DELETE FROM documents WHERE id = ?', [$doc['id']]);
    log_activity((int) $client['id'], $user, 'Removed a document', $doc['title']);
}

/** Send the file to staff. Clients cannot download files back once uploaded. */
function stream_document(array $doc): never
{
    $path = upload_dir() . '/' . basename($doc['stored_name']);
    if (!is_file($path)) abort(404, 'The file is missing from storage.');
    $inline = in_array($doc['mime_type'], ['application/pdf', 'image/png', 'image/jpeg'], true) && query_str('download', 1) !== '1';
    $name = preg_replace('/[^\w.\- ]+/u', '_', $doc['file_name']);
    header('Content-Type: ' . ($inline ? $doc['mime_type'] : 'application/octet-stream'));
    header('Content-Length: ' . filesize($path));
    header('Content-Disposition: ' . ($inline ? 'inline' : 'attachment') . '; filename="' . $name . '"; filename*=UTF-8\'\'' . rawurlencode($doc['file_name']));
    header('Cache-Control: private, no-store');
    header("Content-Security-Policy: default-src 'none'; img-src 'self'; style-src 'unsafe-inline'; sandbox");
    readfile($path);
    exit;
}
