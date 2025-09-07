<?php
namespace WBSY\CF7\Submissions;

if (!defined('ABSPATH')) exit;

/**
 * Handles exporting CF7 submissions to CSV or XLSX.
 * - If POST has submission_ids[]: exports only those (for the given form).
 * - Else: exports all submissions for the form.
 */
class Exporter {

    public function register(): void {}
}
