<?php

declare(strict_types=1);

Session::role_include('admin');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET') {
    redirect('/admin/logs', 303);
}

function table(): array
{
    $draw = max(0, (int) ($_GET['draw'] ?? 0));
    $start = max(0, (int) ($_GET['start'] ?? 0));
    $length = (int) ($_GET['length'] ?? 10);
    $length = $length < 1 ? 10 : min($length, 100);
    $searchInput = $_GET['search'] ?? [];
    $search = is_array($searchInput) && is_string($searchInput['value'] ?? null)
        ? trim($searchInput['value'])
        : '';

    $where = '';
    $bindings = [];
    if ($search !== '') {
        $where = ' WHERE (a.type ILIKE :search_type
            OR a.label ILIKE :search_label
            OR a.detail ILIKE :search_detail)';
        $term = '%' . $search . '%';
        $bindings = [':search_type' => $term, ':search_label' => $term, ':search_detail' => $term];
    }

    $total = (int) DB::fetch(DB::query('SELECT COUNT(*) AS total FROM v_admin_activity'))['total'];
    $filtered = (int) DB::fetch(DB::query('SELECT COUNT(*) AS total FROM v_admin_activity a' . $where, $bindings))['total'];
    $orderColumns = [1 => 'a.type', 2 => 'a.label', 3 => 'a.detail', 4 => 'a.happened_at'];
    $orderIndex = (int) ($_GET['order'][0]['column'] ?? 0);
    $order = $orderColumns[$orderIndex] ?? 'a.happened_at';
    $direction = strtolower((string) ($_GET['order'][0]['dir'] ?? 'desc')) === 'asc' ? 'ASC' : 'DESC';
    $orderSql = $order === 'a.happened_at'
        ? "a.happened_at {$direction}"
        : "{$order} {$direction}, a.happened_at DESC";
    $orderSql .= ', a.type ASC, a.detail ASC';
    $rows = DB::query(
        "SELECT a.type, a.label, a.detail, a.happened_at
         FROM v_admin_activity a{$where}
         ORDER BY {$orderSql} LIMIT :limit OFFSET :offset",
        [...$bindings, ':limit' => $length, ':offset' => $start],
        'fetchAll'
    );

    return [
        'draw' => $draw,
        'recordsTotal' => $total,
        'recordsFiltered' => $filtered,
        'data' => $rows,
    ];
}

function handle(): void
{
    $query = $_GET['query'] ?? 'table';

    try {
        if ($query === 'table') {
            response_json(table(), 200);
        } else {
            throw new InvalidArgumentException('Query log tidak valid.');
        }
    } catch (InvalidArgumentException $error) {
        response_json(['error' => $error->getMessage()], 400);
    } catch (Throwable $error) {
        error_log($error->getMessage());
        response_json(['error' => 'Terjadi kesalahan server.'], 500);
    }
}

handle();
