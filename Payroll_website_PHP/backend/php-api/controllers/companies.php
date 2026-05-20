<?php
// Companies controller - handles /api/companies/*

if (empty($action) && $method === 'GET') {
    requireAuth();
    $rows = fetchAll("SELECT * FROM companies WHERE is_active = 1");
    jsonResponse(['companies' => $rows]);
}

if (empty($action) && $method === 'POST') {
    requireAuth();
    $data = getJsonInput();
    if (!$data || empty($data['name'])) jsonError('Company name is required');
    executeSQL("INSERT INTO companies (name, pan, tan, gstin, address, city, state, pincode, phone, email) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)", [$data['name'], $data['pan'] ?? null, $data['tan'] ?? null, $data['gstin'] ?? null, $data['address'] ?? null, $data['city'] ?? null, $data['state'] ?? null, $data['pincode'] ?? null, $data['phone'] ?? null, $data['email'] ?? null]);
    $cId = lastInsertId();
    $comp = fetchOne("SELECT * FROM companies WHERE id = ?", [$cId]);
    jsonResponse(['message' => 'Company created successfully', 'company' => $comp], 201);
}

if ($id && $method === 'GET') {
    requireAuth();
    $comp = fetchOne("SELECT * FROM companies WHERE id = ?", [$id]);
    if (!$comp) jsonError('Company not found', 404);
    jsonResponse(['company' => $comp]);
}

if ($id && $method === 'PUT') {
    requireAuth();
    $comp = fetchOne("SELECT * FROM companies WHERE id = ?", [$id]);
    if (!$comp) jsonError('Company not found', 404);
    $data = getJsonInput();
    if (!$data) jsonError('Request body is required');
    $updatable = ['name', 'pan', 'tan', 'gstin', 'address', 'city', 'state', 'pincode', 'phone', 'email', 'is_active'];
    $updates = []; $params = [];
    foreach ($updatable as $f) {
        if (array_key_exists($f, $data)) { $updates[] = "$f = ?"; $params[] = $data[$f]; }
    }
    if (!empty($updates)) { $params[] = $id; executeSQL("UPDATE companies SET " . implode(', ', $updates) . " WHERE id = ?", $params); }
    $comp = fetchOne("SELECT * FROM companies WHERE id = ?", [$id]);
    jsonResponse(['message' => 'Company updated successfully', 'company' => $comp]);
}

if ($id && $action === 'locations' && $method === 'GET') {
    requireAuth();
    $rows = fetchAll("SELECT * FROM locations WHERE company_id = ? AND is_active = 1", [$id]);
    jsonResponse(['locations' => $rows]);
}

if ($id && $action === 'locations' && $method === 'POST') {
    requireAuth();
    $data = getJsonInput();
    if (!$data || empty($data['name'])) jsonError('Location name is required');
    executeSQL("INSERT INTO locations (company_id, name, address, city, state, pincode, pf_registration, esi_registration, pt_registration) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)", [$id, $data['name'], $data['address'] ?? null, $data['city'] ?? null, $data['state'] ?? null, $data['pincode'] ?? null, $data['pf_registration'] ?? null, $data['esi_registration'] ?? null, $data['pt_registration'] ?? null]);
    $locId = lastInsertId();
    $loc = fetchOne("SELECT * FROM locations WHERE id = ?", [$locId]);
    jsonResponse(['message' => 'Location created successfully', 'location' => $loc], 201);
}

if (!isset($resource)) jsonError('Not Found', 404);
