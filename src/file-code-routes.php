<?php

if ($path === '/api/admin/file-codes' || $path === '/api/doc_router/routing/management/file-codes') {
    if ($path === '/api/admin/file-codes') {
        require_administrator($user);
    } elseif (($user['active_role'] ?? '') !== 'ovp_central_records' || !in_array('ovp_central_records', account_roles($user), true)) {
        throw new ApiException('Select the assigned OVP Central Records role to manage file codes.', 403);
    }

    require_once __DIR__ . '/DocumentFileCodes.php';
    header('Cache-Control: no-store');
    $codes = new DocumentFileCodes(database());
    if ($method === 'GET') json_response(array('data' => $codes->settings($_GET['year'] ?? null)));
    if ($method === 'PATCH') json_response(array('data' => $codes->save(request_json()), 'message' => 'File code settings saved.'));
    header('Allow: GET, PATCH');
    api_error('This request method is not supported.', 405);
}
