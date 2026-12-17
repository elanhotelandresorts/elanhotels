<?php
declare(strict_types=1);
if (!defined('ELAN_ADMIN_ROUTER')) { http_response_code(403); exit('Forbidden'); }

$pageTitle = 'Leads CRM';
$action = (string) ($_GET['a'] ?? 'index');
$resorts = ResortRepository::allAdmin();
$team = UserRepository::allActiveForAssign();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    Auth::requireCsrf();
    $op = (string) ($_POST['op'] ?? '');
    $id = (int) ($_POST['id'] ?? 0);

    try {
        if ($op === 'update_workflow' && $id > 0) {
            $status = (string) ($_POST['status'] ?? 'New');
            $assignedTo = (int) ($_POST['assigned_to'] ?? 0) ?: null;
            $followUp = trim((string) ($_POST['follow_up_date'] ?? '')) ?: null;
            LeadRepository::updateWorkflow($id, $status, $assignedTo, $followUp);
            ActivityLogRepository::log((int) $currentUser['id'], (string) $currentUser['name'], 'lead_status_update', 'lead', (string) $id, "Updated lead #{$id} status to {$status}");
            Auth::flash('ok', 'Lead status & assignment updated.');
        } elseif ($op === 'add_note' && $id > 0) {
            $note = trim((string) ($_POST['note'] ?? ''));
            if ($note === '') {
                throw new InvalidArgumentException('Note cannot be empty.');
            }
            LeadRepository::addNote($id, (int) $currentUser['id'], (string) $currentUser['name'], $note);
            ActivityLogRepository::log((int) $currentUser['id'], (string) $currentUser['name'], 'lead_note_add', 'lead', (string) $id, "Added internal note to lead #{$id}");
            Auth::flash('ok', 'Internal note added.');
        }
    } catch (Throwable $e) {
        error_log('[ÉLAN LeadController] ' . $e->getMessage());
        Auth::flash('err', $e->getMessage());
    }
    header('Location: index.php?m=leads&a=view&id=' . $id);
    exit;
}

if ($action === 'view') {
    $id = (int) ($_GET['id'] ?? 0);
    $lead = LeadRepository::findById($id);
    if (!$lead) {
        Auth::flash('err', 'Lead not found.');
        header('Location: index.php?m=leads');
        exit;
    }
    $notes = LeadRepository::notesForLead($id);
    $pageTitle = 'Lead #' . $id . ' — ' . ($lead['guest_name'] ?: 'Enquiry');
    $viewFile = dirname(__DIR__) . '/views/leads/view.php';
} else {
    $filters = [
        'q' => trim((string) ($_GET['q'] ?? '')),
        'status' => trim((string) ($_GET['status'] ?? '')),
        'source' => trim((string) ($_GET['source'] ?? '')),
        'resort_id' => (int) ($_GET['resort_id'] ?? 0),
    ];
    $leads = LeadRepository::search($filters);
    $viewFile = dirname(__DIR__) . '/views/leads/index.php';
}
require dirname(__DIR__) . '/views/layout.php';
